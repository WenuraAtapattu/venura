@extends('admin.layout')

@section('title', $product->name)
@section('header', 'Product Details: ' . $product->name)

@section('content')
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
            <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    {{ $product->name }}
                    <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                        {{ $product->status === 'active' ? 'bg-green-100 text-green-800' : 
                           ($product->status === 'draft' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                        {{ ucfirst($product->status) }}
                    </span>
                </h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                    {{ $product->short_description }}
                </p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.products.edit', $product) }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="-ml-1 mr-2 h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.793.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                    </svg>
                    Edit
                </a>
                <a href="{{ route('admin.products.index') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    Back to Products
                </a>
            </div>
        </div>

        <!-- Product Tabs -->
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                <a href="#" class="border-indigo-500 text-indigo-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Overview
                </a>
                <a href="#inventory" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Inventory
                </a>
                <a href="#shipping" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Shipping
                </a>
                <a href="#media" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Media
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="px-4 py-5 sm:px-6">
            <div class="grid grid-cols-1 gap-y-8 gap-x-4 sm:grid-cols-3">
                <!-- Left Column -->
                <div class="sm:col-span-2 space-y-8">
                    <!-- Product Images -->
                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Product Images</h4>
                        @if($product->images->count() > 0)
                            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                                @foreach($product->images as $image)
                                    <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg bg-gray-200">
                                        <img src="{{ $image->getUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center">
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="flex justify-center items-center bg-gray-100 rounded-lg p-12">
                                <p class="text-gray-500">No images available</p>
                            </div>
                        @endif
                    </div>

                    <!-- Description -->
                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Description</h4>
                        <div class="prose max-w-none text-gray-500">
                            {!! $product->description ?: '<p class="text-gray-400 italic">No description provided.</p>' !!}
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-8">
                    <!-- Pricing -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Pricing</h4>
                        <dl class="space-y-4">
                            <div class="flex items-center justify-between">
                                <dt class="text-sm font-medium text-gray-500">Price</dt>
                                <dd class="text-sm font-medium text-gray-900">₹{{ number_format($product->price, 2) }}</dd>
                            </div>
                            @if($product->compare_at_price > $product->price)
                                <div class="flex items-center justify-between">
                                    <dt class="text-sm font-medium text-gray-500">Compare at price</dt>
                                    <dd class="text-sm font-medium text-gray-500 line-through">₹{{ number_format($product->compare_at_price, 2) }}</dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-sm font-medium text-gray-500">You save</dt>
                                    <dd class="text-sm font-medium text-green-600">
                                        ₹{{ number_format($product->compare_at_price - $product->price, 2) }}
                                        ({{ round((($product->compare_at_price - $product->price) / $product->compare_at_price) * 100) }}%)
                                    </dd>
                                </div>
                            @endif
                            <div class="flex items-center justify-between">
                                <dt class="text-sm font-medium text-gray-500">Cost per item</dt>
                                <dd class="text-sm text-gray-900">
                                    {{ $product->cost_per_item ? '₹' . number_format($product->cost_per_item, 2) : 'Not set' }}
                                </dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-sm font-medium text-gray-500">Profit margin</dt>
                                <dd class="text-sm {{ $product->cost_per_item && $product->price > $product->cost_per_item ? 'text-green-600' : 'text-gray-900' }}">
                                    @if($product->cost_per_item && $product->price > 0)
                                        {{ round((($product->price - $product->cost_per_item) / $product->price) * 100) }}%
                                    @else
                                        N/A
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Product Status -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Product Status</h4>
                        <dl class="space-y-4">
                            <div class="flex items-center justify-between">
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="flex items-center">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $product->status === 'active' ? 'bg-green-100 text-green-800' : 
                                           ($product->status === 'draft' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                </dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-sm font-medium text-gray-500">Visibility</dt>
                                <dd class="text-sm text-gray-900">
                                    {{ $product->status === 'active' ? 'Visible' : 'Hidden' }}
                                </dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-sm font-medium text-gray-500">Featured</dt>
                                <dd class="text-sm text-gray-900">
                                    {{ $product->featured ? 'Yes' : 'No' }}
                                </dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-sm font-medium text-gray-500">Published</dt>
                                <dd class="text-sm text-gray-900">
                                    {{ $product->published_at ? $product->published_at->format('M j, Y H:i') : 'Not published' }}
                                </dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-sm font-medium text-gray-500">Created</dt>
                                <dd class="text-sm text-gray-900" title="{{ $product->created_at->toDayDateTimeString() }}">
                                    {{ $product->created_at->diffForHumans() }}
                                </dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-sm font-medium text-gray-500">Updated</dt>
                                <dd class="text-sm text-gray-900" title="{{ $product->updated_at->toDayDateTimeString() }}">
                                    {{ $product->updated_at->diffForHumans() }}
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Product Organization -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Product Organization</h4>
                        <dl class="space-y-4">
                            <div class="flex items-start justify-between">
                                <dt class="text-sm font-medium text-gray-500">Category</dt>
                                <dd class="text-sm text-gray-900 text-right">
                                    {{ $product->category ? $product->category->name : 'Uncategorized' }}
                                </dd>
                            </div>
                            <div class="flex items-start justify-between">
                                <dt class="text-sm font-medium text-gray-500">SKU</dt>
                                <dd class="text-sm text-gray-900 font-mono">
                                    {{ $product->sku ?: 'Not set' }}
                                </dd>
                            </div>
                            <div class="flex items-start justify-between">
                                <dt class="text-sm font-medium text-gray-500">Barcode</dt>
                                <dd class="text-sm text-gray-900">
                                    {{ $product->barcode ?: 'Not set' }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Section -->
    <div id="inventory" class="mt-8 bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Inventory</h3>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">Inventory and stock information.</p>
        </div>
        <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
            <dl class="sm:divide-y sm:divide-gray-200">
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Quantity in stock</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        {{ $product->quantity }} {{ $product->quantity == 1 ? 'item' : 'items' }}
                        @if($product->quantity <= $product->stock_warning)
                            <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                Low Stock
                            </span>
                        @endif
                    </dd>
                </div>
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Inventory tracking</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        {{ $product->track_quantity ? 'Tracked' : 'Not tracked' }}
                    </dd>
                </div>
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Low stock threshold</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        {{ $product->stock_warning }} {{ $product->stock_warning == 1 ? 'item' : 'items' }}
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Shipping Section -->
    <div id="shipping" class="mt-8 bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Shipping</h3>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">Shipping details and dimensions.</p>
        </div>
        <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
            <dl class="sm:divide-y sm:divide-gray-200">
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Requires shipping</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        {{ $product->requires_shipping ? 'Yes' : 'No' }}
                    </dd>
                </div>
                @if($product->requires_shipping)
                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Weight</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            {{ $product->weight ? $product->weight . ' kg' : 'Not set' }}
                        </dd>
                    </div>
                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Dimensions</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            @if($product->length && $product->width && $product->height)
                                {{ $product->length }} × {{ $product->width }} × {{ $product->height }} cm
                            @else
                                Not set
                            @endif
                        </dd>
                    </div>
                @endif
            </dl>
        </div>
    </div>

    <!-- Media Section -->
    <div id="media" class="mt-8 bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
            <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">Media</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Product images and media files.</p>
            </div>
            <button type="button" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Add Media
            </button>
        </div>
        <div class="border-t border-gray-200 px-4 py-5 sm:p-6">
            @if($product->images->count() > 0)
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                    @foreach($product->images as $image)
                        <div class="group relative">
                            <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg bg-gray-200">
                                <img src="{{ $image->getUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center group-hover:opacity-75">
                            </div>
                            <div class="mt-2 flex justify-between">
                                <div class="text-sm text-gray-700 truncate">
                                    {{ $image->file_name }}
                                </div>
                                <button type="button" class="text-gray-400 hover:text-red-500">
                                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No images</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Get started by uploading a new image.
                    </p>
                    <div class="mt-6">
                        <button type="button" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            New Image
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="mt-8 flex justify-end space-x-3">
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            <svg class="-ml-1 mr-2 h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
            </svg>
            Back to Products
        </a>
        <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.793.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
            </svg>
            Edit Product
        </a>
    </div>

    @push('scripts')
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({ behavior: 'smooth' });
                    
                    // Update URL without page reload
                    history.pushState(null, null, targetId);
                }
            });
        });
    </script>
    @endpush
@endsection