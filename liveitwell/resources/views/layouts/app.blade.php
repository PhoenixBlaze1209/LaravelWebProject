<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'My Store')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#101820] text-white font-sans">

<!-- Navbar -->
<header class="bg-[#101820] shadow sticky top-0 z-50">
  <div class="container mx-auto flex justify-between items-center p-4">
    
    <!-- Logo -->
    <div class="flex items-center space-x-3">
  
      <span class="text-2xl font-bold text-[#FEE715]">Live It Well</span>
    </div>

    <!-- Desktop Nav -->
    <nav class="hidden md:flex space-x-8">
      <a href="#home" class="relative text-white hover:text-[#FEE715] transition">
        Home
        <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-[#FEE715] transition-all duration-300 group-hover:w-full"></span>
      </a>
      <a href="#products" class="relative text-white hover:text-[#FEE715] transition">
        Products
        <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-[#FEE715] transition-all duration-300 group-hover:w-full"></span>
      </a>
      <a href="#testimonials" class="relative text-white hover:text-[#FEE715] transition">
        Testimonials
        <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-[#FEE715] transition-all duration-300 group-hover:w-full"></span>
      </a>
      <a href="#contact" class="relative text-white hover:text-[#FEE715] transition">
        Contact Us
        <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-[#FEE715] transition-all duration-300 group-hover:w-full"></span>
      </a>
    </nav>

    <!-- Mobile Menu Button -->
    <button id="menu-btn" class="md:hidden text-[#FEE715] text-3xl">
      ☰
    </button>
  </div>

  <!-- Mobile Nav -->
  <nav id="mobile-menu" class="hidden md:hidden bg-[#101820] flex flex-col items-center space-y-4 py-6">
    <a href="#home" class="text-white hover:text-[#FEE715]">Home</a>
    <a href="#products" class="text-white hover:text-[#FEE715]">Products</a>
    <a href="#testimonials" class="text-white hover:text-[#FEE715]">Testimonials</a>
    <a href="#contact" class="text-white hover:text-[#FEE715]">Contact Us</a>
  </nav>
</header>

<script>
  // Toggle Mobile Menu
  const menuBtn = document.getElementById("menu-btn");
  const mobileMenu = document.getElementById("mobile-menu");

  menuBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
  });
</script>

    <main>
        @yield('content')
    </main>

    <footer class="bg-[#101820] text-center p-6 border-t border-gray-700 mt-12">
        <p>&copy; {{ date('Y') }} LiveItWell. All rights reserved.</p>
    </footer>

</body>
</html>
