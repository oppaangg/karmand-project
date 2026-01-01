<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PT Karmand Mitra Andalan')</title>
    <meta name="description" content="@yield('meta_description', 'PT Karmand Mitra Andalan - Company Profile')">
    
    <!-- Google Analytics -->
    @if($gaId = \App\Models\SiteSetting::get('google_analytics_id'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $gaId }}');
    </script>
    @endif
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        :root {
            --primary: #05374E;
            --secondary: #02CECB;
            --white: #FFFFFF;
            --black: #000000;
        }
        
        body {
            font-family: 'Nunito', sans-serif;
        }
        
        .bg-primary { background-color: var(--primary); }
        .bg-secondary { background-color: var(--secondary); }
        .text-primary { color: var(--primary); }
        .text-secondary { color: var(--secondary); }
        .border-primary { border-color: var(--primary); }
        .border-secondary { border-color: var(--secondary); }
        
        .hover-secondary:hover { background-color: var(--secondary); }
        .hover-primary:hover { background-color: var(--primary); }
    </style>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
</head>
<body class="antialiased">
    <!-- Navigation -->
    <nav class="bg-white shadow-md fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <img src="{{ asset('images/logo-karmand.png') }}" alt="Karmand Logo" class="h-12">
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-primary hover:text-secondary font-semibold transition">Home</a>
                    <a href="{{ route('portfolio.index') }}" class="text-primary hover:text-secondary font-semibold transition">Portfolio</a>
                    <a href="{{ route('blog.index') }}" class="text-primary hover:text-secondary font-semibold transition">Blog</a>
                    <a href="{{ route('career.index') }}" class="text-primary hover:text-secondary font-semibold transition">Karir</a>
                    <a href="{{ route('product.index') }}" class="text-primary hover:text-secondary font-semibold transition">Katalog Produk</a>
                    <a href="{{ route('contact.index') }}" class="bg-secondary text-white px-6 py-2 rounded-full hover:bg-primary transition font-bold">Hubungi Kami</a>
                </div>
                
                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-primary focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-primary hover:bg-gray-100 font-semibold">Home</a>
                <a href="{{ route('portfolio.index') }}" class="block px-3 py-2 text-primary hover:bg-gray-100 font-semibold">Portfolio</a>
                <a href="{{ route('blog.index') }}" class="block px-3 py-2 text-primary hover:bg-gray-100 font-semibold">Blog</a>
                <a href="{{ route('career.index') }}" class="block px-3 py-2 text-primary hover:bg-gray-100 font-semibold">Karir</a>
                <a href="{{ route('product.index') }}" class="block px-3 py-2 text-primary hover:bg-gray-100 font-semibold">Katalog Produk</a>
                <a href="{{ route('contact.index') }}" class="block px-3 py-2 text-secondary hover:bg-gray-100 font-bold">Hubungi Kami</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-primary text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <img src="{{ asset('images/logo-karmand-white.png') }}" alt="Karmand Logo" class="h-12 mb-4">
                    <p class="text-sm">{{ \App\Models\SiteSetting::get('company_description', 'PT Karmand Mitra Andalan') }}</p>
                </div>
                
                <div>
                    <h4 class="font-bold mb-4">Menu</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-secondary">Home</a></li>
                        <li><a href="{{ route('portfolio.index') }}" class="hover:text-secondary">Portfolio</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-secondary">Blog</a></li>
                        <li><a href="{{ route('career.index') }}" class="hover:text-secondary">Karir</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li>{{ \App\Models\SiteSetting::get('contact_address', 'Alamat') }}</li>
                        <li>Tel: {{ \App\Models\SiteSetting::get('contact_phone', '-') }}</li>
                        <li>Email: {{ \App\Models\SiteSetting::get('contact_email', '-') }}</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        @if($fb = \App\Models\SiteSetting::get('social_facebook'))
                        <a href="{{ $fb }}" target="_blank" class="hover:text-secondary">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        @endif
                        
                        @if($ig = \App\Models\SiteSetting::get('social_instagram'))
                        <a href="{{ $ig }}" target="_blank" class="hover:text-secondary">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm">
                <p>&copy; {{ date('Y') }} PT Karmand Mitra Andalan. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
        
        // Mobile Menu Toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
    
    @stack('scripts')
</body>
</html>