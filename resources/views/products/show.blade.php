@extends('layouts.app')

@section('content')
<div class="container mx-auto py-20">
  <div class="flex flex-col md:flex-row gap-10 bg-white p-6 shadow-lg rounded-lg">
    <img src="{{ $product['image'] }}" alt="{{ $product['title'] }}" class="w-full md:w-1/3 object-contain bg-gray-100 p-6 rounded-lg">
    <div>
      <h1 class="text-4xl font-bold mb-4 text-blue-600">{{ $product['title'] }}</h1>
      <p class="text-2xl text-gray-800 font-bold mb-4">${{ $product['price'] }}</p>
      <p class="mb-6 text-gray-700">{{ $product['description'] }}</p>
      <a href="{{ route('products.index') }}" class="bg-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300">← Back to Products</a>
    </div>
  </div>
</div>
@endsection
