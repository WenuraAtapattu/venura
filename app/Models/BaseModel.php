<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;
use Jenssegers\Mongodb\Eloquent\HybridRelations;

class BaseModel extends Model
{
    use SoftDeletes, HybridRelations;
    
    /**
     * Indicates if the model should be synced to MongoDB
     *
     * @var bool
     */
    protected $syncToMongoDB = true;
    
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'deleted_at',
    ];
    
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
    
    /**
     * The "booting" method of the model.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        
        static::saved(function ($model) {
            if ($model->syncToMongoDB) {
                $model->syncToMongoDB();
            }
        });
        
        static::deleted(function ($model) {
            if ($model->syncToMongoDB) {
                $model->deleteFromMongoDB();
            }
        });
    }
    
    /**
     * Get the corresponding MongoDB model
     * 
     * @return \Jenssegers\Mongodb\Eloquent\Model|null
     */
    public function getMongoModel()
    {
        if (property_exists($this, 'mongoModel') && class_exists($this->mongoModel)) {
            $mongoModel = new $this->mongoModel();
            
            // If the model exists in MongoDB, load it
            if ($this->exists) {
                $mongoModel = $mongoModel->where('mysql_id', $this->getKey())->first();
                
                if (!$mongoModel) {
                    $mongoModel = new $this->mongoModel();
                    $mongoModel->mysql_id = $this->getKey();
                }
            }
            
            return $mongoModel;
        }
        
        return null;
    }
    
    /**
     * Sync the model to MongoDB
     * 
     * @return bool
     */
    public function syncToMongoDB()
    {
        $mongoModel = $this->getMongoModel();
        
        if ($mongoModel) {
            try {
                // Convert model to array and remove unwanted attributes
                $attributes = $this->attributesToArray();
                
                // Remove timestamps as they'll be handled by MongoDB
                unset($attributes['created_at'], $attributes['updated_at'], $attributes['deleted_at']);
                
                // Set the attributes on the MongoDB model
                $mongoModel->fill($attributes);
                
                // Ensure the MySQL ID is set for reference
                $mongoModel->mysql_id = $this->getKey();
                
                return $mongoModel->save();
            } catch (\Exception $e) {
                Log::error('Failed to sync to MongoDB: ' . $e->getMessage());
                return false;
            }
        }
        
        return false;
    }
    
    /**
     * Delete the corresponding MongoDB document
     * 
     * @return bool
     */
    public function deleteFromMongoDB()
    {
        $mongoModel = $this->getMongoModel();
        
        if ($mongoModel && $mongoModel->exists) {
            try {
                return $mongoModel->delete();
            } catch (\Exception $e) {
                Log::error('Failed to delete from MongoDB: ' . $e->getMessage());
                return false;
            }
        }
        
        return false;
    }
    
    /**
     * Get the name of the "created at" column.
     *
     * @return string
     */
    public function getCreatedAtColumn()
    {
        return 'created_at';
    }
    
    /**
     * Get the name of the "updated at" column.
     *
     * @return string
     */
    public function getUpdatedAtColumn()
    {
        return 'updated_at';
    }
    
    /**
     * Get the name of the "deleted at" column.
     *
     * @return string
     */
    public function getDeletedAtColumn()
    {
        return 'deleted_at';
    }
}
