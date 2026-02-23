<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LuxeStore | Premium E-commerce</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS (CDN for preview, replace with Vite/Compiled CSS in production) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2D3436', // Deep Slate
                        secondary: '#636E72', // Soft Gray
                        accent: '#AD8B73', // Muted Earth/Gold
                        surface: '#F9F7F2', // Warm Ivory/Cream
                        success: '#55A08D', // Sage Green
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .product-card:hover .product-action {
            transform: translateY(0);
            opacity: 1;
        }
        .custom-scrollbar::-webkit-scrollbar {
            height: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #AD8B73;
            border-radius: 10px;
        }
    </style>
</head>
<body class="bg-surface text-primary font-sans antialiased">

    <!-- Top Announcement Bar -->
    <div class="bg-primary text-white py-2 px-4 text-center text-xs tracking-widest uppercase">
        Complimentary shipping on orders over $150. <a href="#" class="underline decoration-accent underline-offset-4">Shop Now</a>
    </div>

    <!-- Navigation -->
    <nav class="sticky top-0 z-50 glass-nav border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <span class="text-2xl font-bold tracking-tighter uppercase italic">Luxe<span class="text-accent italic">Store</span></span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#" class="text-sm font-medium hover:text-accent transition">New Arrivals</a>
                    <a href="#" class="text-sm font-medium hover:text-accent transition">Collections</a>
                    <a href="#" class="text-sm font-medium hover:text-accent transition">Men</a>
                    <a href="#" class="text-sm font-medium hover:text-accent transition">Women</a>
                    <a href="#" class="text-sm font-medium hover:text-accent transition">Sale</a>
                </div>

                <!-- Icons & Auth -->
                <div class="flex items-center space-x-2 sm:space-x-5">
                    <!-- Search Icon -->
                    <button class="p-2 hover:bg-gray-50 rounded-full transition text-secondary hover:text-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>

                    <!-- User Auth Dropdown/Links (SSO Optimized) -->
                    <div class="hidden md:flex items-center border-x border-gray-100 px-4">
                        @auth
                            <div class="flex items-center space-x-3 group cursor-pointer relative">
                                <div class="w-8 h-8 rounded-full bg-accent/20 flex items-center justify-center text-accent overflow-hidden border border-accent/30">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                                </div>
                                <span class="text-sm font-semibold truncate max-w-[100px]">{{ Auth::user()->name }}</span>
                                
                                <!-- Dropdown Menu -->
                                <div class="absolute right-0 top-full pt-4 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                                    <div class="bg-white shadow-xl rounded-2xl border border-gray-100 w-48 overflow-hidden py-2">
                                        <a href="/profile" class="block px-4 py-2 text-sm hover:bg-surface hover:text-accent transition">My Profile</a>
                                        <a href="/orders" class="block px-4 py-2 text-sm hover:bg-surface hover:text-accent transition">Orders</a>
                                        <hr class="my-1 border-gray-50">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-red-50 transition">Sign Out</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="flex items-center space-x-2 bg-primary text-white text-xs font-bold px-6 py-2.5 rounded-full hover:bg-black transition uppercase tracking-wider">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                <span>Login</span>
                            </a>
                        @endauth
                    </div>

                    <!-- Cart Icon -->
                    <a href="#" class="p-2 hover:bg-gray-50 rounded-full transition relative text-secondary hover:text-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span class="absolute top-1 right-1 h-4 w-4 bg-accent text-white text-[9px] font-bold flex items-center justify-center rounded-full">3</span>
                    </a>

                    <!-- Mobile Toggle -->
                    <button class="md:hidden p-2 text-primary">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative bg-[#EAE7E2] overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center py-12 md:py-24">
                <div class="w-full md:w-1/2 z-10 space-y-6 text-center md:text-left">
                    <span class="text-accent font-semibold tracking-widest uppercase text-sm block">Spring Summer 2026</span>
                    <h1 class="text-5xl md:text-7xl font-bold leading-tight text-primary">
                        Elevate Your <br> <span class="text-accent italic font-light">Everyday</span> Essentials
                    </h1>
                    <p class="text-secondary text-lg max-w-md mx-auto md:mx-0">
                        Curated collection of premium apparel designed for the modern individual. Ethical, sustainable, and timeless.
                    </p>
                    <div class="pt-4 flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4 justify-center md:justify-start">
                        <a href="#" class="bg-primary text-white px-10 py-4 rounded-full font-medium hover:bg-black transition text-center shadow-xl shadow-gray-200">Shop Collection</a>
                        <a href="#" class="border border-primary px-10 py-4 rounded-full font-medium hover:bg-primary hover:text-white transition text-center">View Lookbook</a>
                    </div>
                </div>
                <div class="w-full md:w-1/2 mt-12 md:mt-0 relative flex justify-center">
                    <div class="w-72 h-96 md:w-[400px] md:h-[550px] bg-white rounded-t-full overflow-hidden shadow-2xl rotate-3 transform transition hover:rotate-0 duration-700">
                        <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&q=80&w=800" alt="Model" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute -bottom-6 -left-6 md:left-10 w-32 h-32 md:w-48 md:h-48 bg-accent rounded-full flex items-center justify-center p-4 text-white text-center animate-pulse">
                        <span class="text-xs md:text-sm font-bold uppercase tracking-tighter">Up to 40% Off New Season</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Categories Section -->
    <section class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-10">
            <div>
                <h2 class="text-3xl font-bold">Shop by Category</h2>
                <div class="h-1 w-12 bg-accent mt-2"></div>
            </div>
            <a href="#" class="text-sm font-semibold border-b-2 border-primary pb-1 hover:text-accent hover:border-accent transition">Explore All</a>
        </div>
        
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-8">
            @php
                $categories = [
                    ['name' => 'Apparel', 'img' => 'https://images.unsplash.com/photo-1445205170230-053b83016050'],
                    ['name' => 'Accessories', 'img' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30'],
                    ['name' => 'Footwear', 'img' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff'],
                    ['name' => 'Lifestyle', 'img' => 'https://images.unsplash.com/photo-1511499767390-a7335b71b11a']
                ];
            @endphp
            @foreach($categories as $cat)
            <div class="group cursor-pointer relative overflow-hidden rounded-2xl h-64 md:h-80">
                <img src="{{ $cat['img'] }}?auto=format&fit=crop&q=80&w=600" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 grayscale group-hover:grayscale-0" alt="{{ $cat['name'] }}">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-6">
                    <div class="text-white">
                        <h3 class="text-xl font-bold">{{ $cat['name'] }}</h3>
                        <p class="text-xs opacity-0 group-hover:opacity-100 transition duration-300">View {{ $cat['name'] }} &rarr;</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Trending Products -->
    <section class="bg-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-primary mb-4">Featured Highlights</h2>
                <p class="text-secondary max-w-2xl mx-auto">The pieces everyone is talking about this week. Designed for comfort, made to last.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                @php
                    $products = [
                        ['title' => 'Structured Wool Coat', 'price' => '$289.00', 'img' => 'https://images.unsplash.com/photo-1539106609512-7159c4bee581'],
                        ['title' => 'Cashmere Crewneck', 'price' => '$145.00', 'img' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27'],
                        ['title' => 'Tailored Chinos', 'price' => '$110.00', 'img' => 'https://images.unsplash.com/photo-1473966968600-fa804b86967b'],
                        ['title' => 'Silk Slip Dress', 'price' => '$195.00', 'img' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8']
                    ];
                @endphp
                @foreach($products as $product)
                <div class="group product-card relative">
                    <div class="relative aspect-[3/4] overflow-hidden rounded-3xl bg-surface">
                        <img src="{{ $product['img'] }}?auto=format&fit=crop&q=80&w=600" class="w-full h-full object-cover transition group-hover:scale-105 duration-500" alt="{{ $product['title'] }}">
                        
                        <!-- Badges -->
                        <div class="absolute top-4 left-4">
                            <span class="bg-white px-3 py-1 text-[10px] font-bold uppercase rounded-full shadow-sm">New</span>
                        </div>

                        <!-- Hover Actions -->
                        <div class="absolute bottom-4 left-4 right-4 translate-y-4 opacity-0 product-action transition duration-300">
                            <button class="w-full bg-primary text-white py-3 rounded-xl font-medium flex items-center justify-center space-x-2 hover:bg-black">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>Quick Add</span>
                            </button>
                        </div>
                    </div>
                    <div class="mt-4 flex justify-between">
                        <div>
                            <h3 class="text-sm font-medium text-primary group-hover:text-accent transition">{{ $product['title'] }}</h3>
                            <p class="text-xs text-secondary mt-1">Winter Collection</p>
                        </div>
                        <p class="text-sm font-bold text-primary">{{ $product['price'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Value Propositions -->
    <section class="py-16 bg-[#F3F4F6]">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="flex items-start space-x-4 p-6 bg-white rounded-2xl">
                <div class="p-3 bg-surface rounded-xl">
                    <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <h4 class="font-bold">Sustainably Sourced</h4>
                    <p class="text-sm text-secondary mt-1">100% organic cotton and recycled materials only.</p>
                </div>
            </div>
            <div class="flex items-start space-x-4 p-6 bg-white rounded-2xl">
                <div class="p-3 bg-surface rounded-xl">
                    <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold">Next Day Delivery</h4>
                    <p class="text-sm text-secondary mt-1">Free overnight shipping for all premium members.</p>
                </div>
            </div>
            <div class="flex items-start space-x-4 p-6 bg-white rounded-2xl">
                <div class="p-3 bg-surface rounded-xl">
                    <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold">2-Year Warranty</h4>
                    <p class="text-sm text-secondary mt-1">We stand by our quality with a lifetime promise.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary text-white pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 border-b border-white/10 pb-16">
                <div class="space-y-6">
                    <span class="text-2xl font-bold tracking-tighter uppercase italic">Luxe<span class="text-accent italic">Store</span></span>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Redefining the standard of luxury basics since 2012. Our mission is to provide quality that transcends seasons.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-8 h-8 flex items-center justify-center rounded-full bg-white/10 hover:bg-accent transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h5 class="font-bold mb-6">Shopping</h5>
                    <ul class="space-y-4 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition">New Arrivals</a></li>
                        <li><a href="#" class="hover:text-white transition">Most Popular</a></li>
                        <li><a href="#" class="hover:text-white transition">Size Guide</a></li>
                        <li><a href="#" class="hover:text-white transition">Gift Cards</a></li>
                    </ul>
                </div>

                <div>
                    <h5 class="font-bold mb-6">Company</h5>
                    <ul class="space-y-4 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition">About Us</a></li>
                        <li><a href="#" class="hover:text-white transition">Sustainability</a></li>
                        <li><a href="#" class="hover:text-white transition">Careers</a></li>
                        <li><a href="#" class="hover:text-white transition">Store Locator</a></li>
                    </ul>
                </div>

                <div>
                    <h5 class="font-bold mb-6">Join the Community</h5>
                    <p class="text-sm text-gray-400 mb-4">Subscribe for early access and styling tips.</p>
                    <div class="relative">
                        <input type="email" placeholder="email@address.com" class="w-full bg-white/5 border border-white/10 rounded-full px-5 py-3 text-sm focus:outline-none focus:border-accent">
                        <button class="absolute right-2 top-2 bg-accent text-white px-4 py-1.5 rounded-full text-xs font-bold uppercase">Join</button>
                    </div>
                </div>
            </div>
            
            <div class="pt-10 flex flex-col md:flex-row justify-between items-center text-xs text-gray-500">
                <p>&copy; 2026 LuxeStore International. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition">Terms of Service</a>
                    <a href="#" class="hover:text-white transition">Cookies</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>