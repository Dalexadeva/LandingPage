@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section id="home" class="min-h-screen flex items-center justify-center bg-gradient-to-r from-blue-600 to-blue-400 text-white relative overflow-hidden">
  <div class="text-center z-10 animate-fade-in-up">
    <h1 class="text-5xl md:text-6xl font-extrabold mb-4">Discover Amazing Products</h1>
    <p class="text-lg md:text-xl mb-6">Shop the latest trends with unbeatable prices</p>
    <a href="{{ route('products.index') }}" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold shadow hover:bg-gray-100 transition">Shop Now</a>
  </div>
  <!-- Decorative Circles -->
  <div class="absolute -top-20 -left-20 w-72 h-72 bg-blue-300 rounded-full opacity-30 animate-pulse"></div>
  <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-white rounded-full opacity-20 animate-ping"></div>
</section>

<!-- Best Seller Picks -->
<section id="highlight" class="py-20 container mx-auto text-center">
  <h2 class="text-4xl font-bold mb-12 text-blue-600">Best Seller Picks</h2>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    @foreach($bestProducts as $product)
      <div class="bg-white shadow-lg rounded-lg p-6 hover:shadow-xl transition transform hover:-translate-y-2">
        <img src="{{ $product['image'] }}" class="h-40 mx-auto mb-4 object-contain" alt="{{ $product['title'] }}">
        <h3 class="font-semibold text-lg mb-2 truncate">{{ $product['title'] }}</h3>
        <p class="text-blue-600 font-bold mb-2">${{ $product['price'] }}</p>
        <a href="{{ route('products.show', $product['id']) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">View More</a>
      </div>
    @endforeach
  </div>
</section>

<!-- About Section -->
<section id="about" class="py-20 bg-gray-50">
  <div class="container mx-auto text-center animate-fade-in">
    <h2 class="text-4xl font-bold mb-6 text-blue-600">About Us</h2>
    <p class="max-w-2xl mx-auto text-lg text-gray-700">
      At <span class="font-bold text-blue-600">MyShop</span>, we believe in quality and trust. Our mission is to deliver products that enhance your lifestyle and provide value for every penny spent.
    </p>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-20 bg-gradient-to-r from-blue-100 to-blue-200">
  <div class="container mx-auto text-center">
    <h2 class="text-4xl font-bold mb-6 text-blue-600">Contact Us</h2>
    <form id="contactForm" class="max-w-md mx-auto space-y-4 bg-white p-6 rounded-lg shadow-lg animate-fade-in-up">
      <input type="text" id="name" placeholder="Name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400" required>
      <input type="email" id="email" placeholder="Email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400" required>
      <textarea id="message" placeholder="Message" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400" required></textarea>
      <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">Send</button>
    </form>
  </div>
</section>

<!-- Script untuk notifikasi -->
<script>
  document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault(); // cegah reload page
    let name = document.getElementById('name').value;
    let email = document.getElementById('email').value;
    let message = document.getElementById('message').value;

    if(name && email && message) {
      alert(`📩 Thank you, ${name}! Your message has been sent.`);
      // reset form
      document.getElementById('contactForm').reset();
    } else {
      alert("⚠️ Please fill in all fields before sending.");
    }
  });
</script>

