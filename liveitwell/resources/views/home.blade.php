@extends('layouts.app')

@section('title', 'Welcome to MyStore')

@section('content')

<!-- Hero / Featured Product -->
<section id="home" class="relative bg-[#101820] text-white py-20 overflow-hidden">
    <div class="container mx-auto flex flex-col md:flex-row items-center">
        <div class="md:w-1/2 space-y-6">
            <h1 class="text-5xl font-extrabold leading-tight">
                Discover <span class="text-[#FEE715]">Quality</span> Products
            </h1>
            <p class="text-gray-300 text-lg">
                Shop the latest and greatest items at affordable prices. Elevate your lifestyle with our curated collection.
            </p>
            <button class="bg-[#FEE715] text-[#101820] px-8 py-3 rounded-full shadow-lg hover:scale-105 transform transition">
                Shop Now
            </button>
        </div>
        <div class="md:w-1/2 mt-10 md:mt-0">
            <img src="{{asset('images/solo_leveling.jpg')}}" class="rounded-2xl shadow-2xl hover:scale-105 transition" alt="Featured Product">
        </div>
    </div>

    <!-- background circle -->
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-[#FEE715] rounded-full mix-blend-overlay opacity-20 blur-3xl"></div>
</section>

<!-- Products Grid -->
<section id="products" class="container mx-auto py-20">
    <h2 class="text-4xl font-bold text-center mb-12 text-[#FEE715]">Our Products</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
        @foreach($products as $product)
        <div class="bg-white text-[#101820] p-6 rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition">
            <img src="{{ asset($product['image']) }}" class="mx-auto mb-6 rounded-lg h-48 object-cover" alt="{{ $product['name'] }}">
            <h3 class="text-xl font-semibold">{{ $product['name'] }}</h3>
            <p class="text-gray-600 my-2">{{ $product['description'] }}</p>
            <div class="flex justify-between items-center mt-4">
                <span class="text-lg font-bold text-[#101820]">₱{{ number_format($product['price'], 2) }}</span>
                
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Testimonials -->
<section id="testimonials" class="bg-gradient-to-r from-[#101820] to-gray-900 py-20">
    <div class="container mx-auto">
        <h2 class="text-4xl font-bold text-center mb-12 text-[#FEE715]">What Our Customers Say</h2>
        <div class="grid md:grid-cols-2 gap-10">
            <div class="bg-white p-8 rounded-2xl shadow-lg flex gap-6 items-start hover:shadow-2xl transition">
                <img src="{{ asset('images/C.png') }}" 
     class="w-20 h-20 object-cover rounded-full shadow-md" 
     alt="User">

                <div>
                    <p class="text-gray-700 italic">"This 3D printed Squid Game mask is incredibly well-made. The detail is amazing, and it looks exactly like the one from the show. The quality of the print is superb no flaws or imperfections. It fits comfortably and is surprisingly durable. I've already gotten tons of compliments while wearing it! Highly recommend for any Squid Game fan. It's a perfect addition to any costume or collection."</p>
                    <span class="block mt-4 font-bold text-black">- Customer</span>
                </div>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-lg flex gap-6 items-start hover:shadow-2xl transition">
                <img src="{{ asset('images/C.png') }}" 
     class="w-20 h-20 object-cover rounded-full shadow-md" 
     alt="User">

                <div>
                    <p class="text-gray-700 italic">"WOW!!! ANG GANDA NG MASK NA ITO! LIKE THE REAL SQUID GAME! (Costume and gun is not included) Tip: You can ask to spray paint the shape and the mask. I recommend this other than craft 3d because this has faster shipping. I bought 3 masks, and scam yun, but ito tootoong ito at maganda, this is the best"</p>
                    <span class="block mt-4 font-bold 12 text-black">- Customer</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section id="contact" class="container mx-auto py-20">
    <h2 class="text-4xl font-bold mb-10 text-center text-[#FEE715]">Get In Touch</h2>
    <div class="grid md:grid-cols-2 gap-10">
        <!-- Contact Info -->
        <div class="space-y-6 text-gray-300">
            <h3 class="text-2xl font-bold text-white">We’d love to hear from you!</h3>
            <p>Whether you have a question about products, orders, or anything else, our team is ready to help.</p>
            <div>
                <p><strong>Email: </strong>liveitwell15@gmail.com</p>
                <p><strong>Phone: </strong>+63 </p>
                <p><strong>Facebook:</strong><a href="https://www.facebook.com/Liv3itWell"> Liv3itWell</a></p>
            </div>
        </div>

        <!-- Contact Form -->
        <form action="{{ route('contact.send') }}" method="POST" class="bg-white p-8 rounded-2xl shadow-lg space-y-6">
            @csrf
            <div>
                <label class="block text-gray-700">Name</label>
                <input type="text" name="name" class="w-full mt-2 p-3 border rounded-lg" required>
            </div>
            <div>
                <label class="block text-gray-700">Email</label>
                <input type="email" name="email" class="w-full mt-2 p-3 border rounded-lg" required>
            </div>
            <div>
                <label class="block text-gray-700">Message</label>
                <textarea name="message" rows="4" class="w-full mt-2 p-3 border rounded-lg" required></textarea>
            </div>
            <button type="submit" class="w-full bg-[#FEE715] text-[#101820] py-3 rounded-lg font-bold hover:bg-yellow-400 transition">
                Send Message
            </button>
        </form>
    </div>
</section>

@endsection
