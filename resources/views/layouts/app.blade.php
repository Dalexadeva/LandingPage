<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MyShop</title>
  <!-- TailwindCSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    html { scroll-behavior: smooth; }
  </style>
</head>
<body class="bg-gray-50 text-gray-900">

  <!-- Navbar -->
  <nav class="fixed top-0 w-full bg-blue-600 text-white shadow-md p-2 z-50">
    <div class="container mx-auto flex justify-between items-center px-6 py-4">
      <a href="/" class="text-2xl font-bold">MyShop</a>
      <div class="space-x-6">
        <a href="/#home" class="hover:text-gray-200">Home</a>
        <a href="/#about" class="hover:text-gray-200">About</a>
        <a href="/#contact" class="hover:text-gray-200">Contact</a>
        <a href="{{ route('products.index') }}" class="hover:text-gray-200">Products</a>
      </div>
    </div>
  </nav>

  <main class="pt-0">
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="bg-blue-600 text-white text-center py-4 p-2 mt-10">
    <p>© 2025 MyShop. All rights reserved.</p>
  </footer>

</body>
</html>
