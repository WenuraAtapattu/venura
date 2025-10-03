<div>
    <div class="bg-white">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between items-center py-6 md:flex-row">
                <h1 class="text-2xl font-bold text-gray-900">Products</h1>
                <div class="mt-4 w-full md:mt-0 md:w-auto">
                    <input 
                        type="text" 
                        wire:model.debounce.300ms="search"
                        placeholder="Search products..." 
                        class="px-4 py-2 w-full rounded-md border border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>
            </div>

            <div class="flex flex-col md:flex-row">
                <!-- Filters -->
                <div class="pr-4 w-full md:w-1/4">
                    <div class="space-y-4">
                        <!-- Category Filter -->
                        <div>
                            <h3 class="font-medium text-gray-900">Category</h3>