<?php

namespace App\Models\MongoDB;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Jenssegers\Mongodb\Eloquent\HybridRelations;
use Jenssegers\Mongodb\Eloquent\Model as Eloquent;

class BaseModel extends Eloquent
{
    use SoftDeletes, HybridRelations;
    
    /**
     * The database connection name for MongoDB
     *
     * @var string
     */
    protected $connection = 'mongodb';
    
    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = '_id';
    
    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';
    
    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;
    
    /**
     * The storage format of the model's date columns.
     *
     * @var string
     */
    protected $dateFormat = 'Y-m-d H:i:s';
    
    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at'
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
     * Sync the model with MySQL when it's created or updated
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        
        static::saved(function ($model) {
            $model->syncToMySQL();
        });
        
        static::deleted(function ($model) {
            $model->deleteFromMySQL();
        });
    }
    
    /**
     * Sync the model to MySQL
     *
     * @return bool
     */
    public function syncToMySQL()
    {
        if (method_exists($this, 'getMySQLModel')) {
            $mysqlModel = $this->getMySQLModel();
            
            if ($mysqlModel) {
                $mysqlModel->fill($this->attributesToArray());
                
                // Handle special fields
                if (isset($this->mysql_id)) {
                    $mysqlModel->id = $this->mysql_id;
                }
                
                return $mysqlModel->save();
            }
        }
        
        return false;
    }
    
    /**
     * Delete the corresponding MySQL model
     *
     * @return bool|null
     */
    public function deleteFromMySQL()
    {
        if (method_exists($this, 'getMySQLModel')) {
            $mysqlModel = $this->getMySQLModel();
            
            if ($mysqlModel) {
                return $mysqlModel->delete();
            }
        }
        
        return false;
    }
}
