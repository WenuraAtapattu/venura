<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="relative">
        <a href="{{ route('products.show', $product) }}">
            <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/placeholder.png') }}" 
                 alt="{{ $product->name }}"
                 class="w-full h-48 object-cover">
        </a>
        @if($product->is_new)
            <span class="absolute top-2 right-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                New
            </span>
        @endif
        @if($product->is_featured)
            <span class="absolute top-2 left-2 bg-yellow-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                Featured
            </span>
        @endif
    </div>
    
    <div class="p-4">
        <h3 class="text-lg font-semibold text-gray-800 mb-1">
            <a href="{{ route('products.show', $product) }}" class="hover:text-blue-600">
                {{ $product->name }}
            </a>
        </h3>
        
        <div class="flex items-center mb-2">
            <div class="flex items-center text-yellow-400">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= $product->rating)
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                        </svg>
                    @else
                        <svg class="w-4 h-4 fill-current text-gray-300" viewBox="0 0 20 20">
                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                        </svg>
                    @endif
                @endfor
            </div>
            <span class="text-gray-600 text-sm ml-2">({{ $product->reviews_count }})</span>
        </div>
        
        <div class="flex items-center justify-between">
            <span class="text-lg font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
            
            @if($product->in_stock > 0)
                <span class="text-sm text-green-600">In Stock ({{ $product->in_stock }})</span>
            @else
                <span class="text-sm text-red-600">Out of Stock</span>
            @endif
        </div>
        
        <div class="mt-4">
            <button @click="addToCart({{ $product->id }})" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-150 ease-in-out"
                    :disabled="isAddingToCart">
                <span x-show="!isAddingToCart">Add to Cart</span>
                <span x-show="isAddingToCart">Adding...</span>
            </button>
        </div>
    </div>
</div>
