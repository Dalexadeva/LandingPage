@extends('layouts.app')

@section('content')
<div class="container mx-auto py-20">
  <h1 class="text-4xl font-bold mb-10 text-center text-blue-600">Our Products</h1>
  <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">
    @foreach($products as $product)
      <div class="bg-white shadow-md rounded-lg overflow-hidden hover:shadow-xl transition">
        <img src="{{ $product['image'] }}" alt="{{ $product['title'] }}" class="h-48 w-full object-contain bg-gray-100 p-4">
        <div class="p-4">
          <h2 class="font-semibold text-lg truncate">{{ $product['title'] }}</h2>
          <p class="text-blue-600 font-bold">${{ $product['price'] }}</p>
          <a href="{{ route('products.show', $product['id']) }}" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">View</a>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection
