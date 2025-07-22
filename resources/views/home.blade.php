@extends('layouts.app')

@section('content')
<!-- Hero Parallax Section -->
<section class="relative h-screen w-full overflow-hidden">
    <!-- Parallax background layers -->
    <div class="absolute inset-0">
        <!-- Far background -->
        <!-- <div class="absolute inset-0 bg-[url('https://picsum.photos/id/1018/1920/1080')] bg-cover bg-center" data-speed="0.2"></div> -->
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/gallery/back.png') }}');" data-speed="0.2"></div>

        <!-- Mid background -->
        <!-- <div class="absolute inset-0 bg-[url('https://picsum.photos/id/1015/1920/1080')] bg-cover bg-center mix-blend-multiply opacity-80" data-speed="0.5"></div> -->
        <div class="absolute inset-0 bg-cover bg-center mix-blend-multiply opacity-90" style="background-image: url('{{ asset('images/gallery/back.png') }}');" data-speed="0.5"></div>

        <!-- Foreground gradient overlay -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/30 to-black/90" data-speed="0.8"></div>   
    </div>
    <!-- Content Wrapper -->
    <div class="relative z-10 flex flex-col items-center justify-center h-full text-center px-4 fade-in">
        <h1 class="text-5xl lg:text-7xl font-black font-display bg-gradient-to-r from-orange-400 via-pink-500 to-purple-600 bg-clip-text text-transparent mb-6 animate-float">
            Experience Authentic Flavors
        </h1>
        <p class="text-lg lg:text-2xl text-gray-300 max-w-2xl mb-8">
            We blend tradition, flavor, and convenience into every roti — so no matter where life takes you, home is just a bite away.
        </p>
        <a href="#menu" class="btn-hover-lift bg-gradient-to-r from-orange-500 to-pink-600 text-white px-8 py-4 rounded-full font-semibold text-lg shadow-lg">
            Browse Menu
        </a>
    </div>
    <!-- Scroll indicator -->
    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex flex-col items-center">
        <span class="text-gray-300 text-sm mb-2">Scroll</span>
        <svg class="w-6 h-6 text-gray-300 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-24 bg-[#0e0e0e] fade-in">
    <div class="max-w-5xl mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold text-white mb-6">Our Story</h2>
        <p class="text-gray-400 text-lg leading-relaxed max-w-3xl mx-auto">
            At Desi Abroad Co., we believe no journey should mean leaving your favorite flavors behind. What started in maa ke haath ka kitchen as a few lovingly packed theplas for trips abroad has now become a movement to carry ghar ka swaad across borders.

            <br>

            Whether you're catching flights, chasing dreams, or just missing home, our passport-ready theplas are made to travel with you — fresh, homemade, and full of desi magic.

        <p>From India with love, one thepla at a time. 🌍❤️</p>
        </p>
    </div>
</section>

<!-- Menu Section with Horizontal Scroll Cards -->
<section id="menu" class="relative py-24 bg-[#141414] overflow-x-hidden fade-in">
    <div class="max-w-6xl mx-auto px-4 mb-12 text-center">
        <h2 class="text-4xl font-bold text-white mb-4">Signature Dishes</h2>
        <p class="text-gray-400 max-w-2xl mx-auto">Each dish is crafted with authentic spices and premium ingredients.</p>
    </div>
    <div class="relative flex space-x-8 overflow-x-scroll no-scrollbar px-8" id="menu-scroll">
        <div class="min-w-[280px] max-w-[280px] glass-effect rounded-xl shadow-xl transform hover:scale-105 transition-all duration-500">
            <img src="{{ asset('images/roti.jpg') }}" alt="roti" class="rounded-t-xl w-full h-56 object-cover" />
            <div class="p-4">
                <h3 class="text-white font-semibold mb-2">Roti</h3>
                <p class="text-gray-300 text-sm">Soft, wholesome flatbread that pairs perfectly with every Indian meal.</p>
            </div>
        </div>
        <div class="min-w-[280px] max-w-[280px] glass-effect rounded-xl shadow-xl transform hover:scale-105 transition-all duration-500">
            <img src="{{ asset('images/poori.jpg') }}" alt="poori" class="rounded-t-xl w-full h-56 object-cover" />
            <div class="p-4">
                <h3 class="text-white font-semibold mb-2">Poori</h3>
                <p class="text-gray-300 text-sm">Deep-fried golden puffs of joy, crispy outside and fluffy inside.</p>
            </div>
        </div>
        <div class="min-w-[280px] max-w-[280px] glass-effect rounded-xl shadow-xl transform hover:scale-105 transition-all duration-500">
            <img src="{{ asset('images/gluten-free-roti.jpg') }}" alt="gluten-free-roti" class="rounded-t-xl w-full h-56 object-cover" />
            <div class="p-4">
                <h3 class="text-white font-semibold mb-2">Gluten Free Roti</h3>
                <p class="text-gray-300 text-sm">Light, nutritious flatbread made without wheat — gentle on the tummy, big on taste.</p>
            </div>
        </div>
        <div class="min-w-[280px] max-w-[280px] glass-effect rounded-xl shadow-xl transform hover:scale-105 transition-all duration-500">
            <img src="{{ asset('images/multigrain-roti.jpg') }}" alt="multigrain-roti" class="rounded-t-xl w-full h-56 object-cover" />
            <div class="p-4">
                <h3 class="text-white font-semibold mb-2">MultiGrain Roti</h3>
                <p class="text-gray-300 text-sm">A hearty blend of grains packed into one nutritious, flavorful flatbread.</p>
            </div>
        </div>
        <div class="min-w-[280px] max-w-[280px] glass-effect rounded-xl shadow-xl transform hover:scale-105 transition-all duration-500">
            <img src="{{ asset('images/plain-paratha.jpg') }}" alt="plain-paratha" class="rounded-t-xl w-full h-56 object-cover" />
            <div class="p-4">
                <h3 class="text-white font-semibold mb-2">Plain Paratha</h3>
                <p class="text-gray-300 text-sm"> Flaky, pan-fried layers of deliciousness with a comforting homemade feel.</p>
            </div>
        </div>
        <div class="min-w-[280px] max-w-[280px] glass-effect rounded-xl shadow-xl transform hover:scale-105 transition-all duration-500">
            <img src="{{ asset('images/garlic-thepla.jpg') }}" alt="garlic-thepla" class="rounded-t-xl w-full h-56 object-cover" />
            <div class="p-4">
                <h3 class="text-white font-semibold mb-2">Garlic Thepla</h3>
                <p class="text-gray-300 text-sm"> Spiced flatbread infused with garlic goodness — bold, zesty, and travel-ready.</p>
            </div>
        </div>
        <div class="min-w-[280px] max-w-[280px] glass-effect rounded-xl shadow-xl transform hover:scale-105 transition-all duration-500">
            <img src="{{ asset('images/ghee-roti.jpg') }}" alt="ghee-roti" class="rounded-t-xl w-full h-56 object-cover" />
            <div class="p-4">
                <h3 class="text-white font-semibold mb-2">Ghee Roti</h3>
                <p class="text-gray-300 text-sm">Classic roti brushed with desi ghee for that rich, melt-in-your-mouth finish.</p>
            </div>
        </div>
        <div class="min-w-[280px] max-w-[280px] glass-effect rounded-xl shadow-xl transform hover:scale-105 transition-all duration-500">
            <img src="{{ asset('images/methi-thepla.jpg') }}" alt="methi-thepla" class="rounded-t-xl w-full h-56 object-cover" />
            <div class="p-4">
                <h3 class="text-white font-semibold mb-2">Methi Thepla</h3>
                <p class="text-gray-300 text-sm">Traditional Gujarati flatbread with fresh fenugreek leaves and earthy spices — perfect on the go.</p>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Section with CSS Scroll Animations -->
<section id="gallery" class="py-24 bg-[#0e0e0e] fade-in">
    <div class="max-w-6xl mx-auto px-4 text-center mb-12">
        <h2 class="text-4xl font-bold text-white">Gallery</h2>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto px-4">
        <div class="overflow-hidden rounded-xl group transform hover:scale-105 transition-all duration-500">
            <img src="{{ asset('images/gallery/1.png') }}" alt="1" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
        </div>
        <div class="overflow-hidden rounded-xl group transform hover:scale-105 transition-all duration-500">
            <img src="{{ asset('images/gallery/2.png') }}" alt="2" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
        </div>
        <div class="overflow-hidden rounded-xl group transform hover:scale-105 transition-all duration-500">
            <img src="{{ asset('images/gallery/3.png') }}" alt="3" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
        </div>
        <div class="overflow-hidden rounded-xl group transform hover:scale-105 transition-all duration-500">
            <img src="{{ asset('images/gallery/4.png') }}" alt="4" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
        </div>
        <div class="overflow-hidden rounded-xl group transform hover:scale-105 transition-all duration-500">
            <img src="{{ asset('images/gallery/5.png') }}" alt="5" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
        </div>
        <div class="overflow-hidden rounded-xl group transform hover:scale-105 transition-all duration-500">
            <img src="{{ asset('images/gallery/6.png') }}" alt="6" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
        </div>
    </div>
</section>

@endsection
