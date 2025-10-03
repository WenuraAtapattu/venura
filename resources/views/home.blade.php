<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Home</title>
    <!-- Include your CSS and JS files here -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    @include('layouts.navigation')

    <main class="container mx-auto px-4 py-8">
        <!-- Hero Section -->
        <section class="mb-16">
            <div class="bg-blue-600 text-white rounded-lg p-8 md:p-12">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Welcome to Our Store</h1>
                <p class="text-xl mb-8">Discover amazing products at great prices</p>
                <a href="{{ route('products.index') }}" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-50 transition duration-200">
                    Shop Now
                </a>
            </div>
        </section>

        <!-- Featured Products -->
        @if($featuredProducts->isNotEmpty())
        <section class="mb-16">
            <h2 class="text-2xl font-bold mb-6">Featured Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    @include('products.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
        @endif

        <!-- New Arrivals -->
        @if($newArrivals->isNotEmpty())
        <section class="mb-16">
            <h2 class="text-2xl font-bold mb-6">New Arrivals</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($newArrivals as $product)
                    @include('products.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
        @endif

        <!-- Bestsellers -->
        @if($bestsellers->isNotEmpty())
        <section class="mb-16">
            <h2 class="text-2xl font-bold mb-6">Bestsellers</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($bestsellers as $product)
                    @include('products.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
        @endif
    </main>

    @include('layouts.footer')
</body>
</html>
