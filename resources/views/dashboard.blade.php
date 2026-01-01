@extends('layouts.app')

@section('title', 'Home - PT Karmand Mitra Andalan')

@section('content')
    <!-- Hero Section -->
    <section
        class="relative h-screen flex items-center justify-center bg-gradient-to-br from-primary to-secondary overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0 bg-pattern"></div>
        </div>

        <div class="relative z-10 text-center text-white px-4" data-aos="fade-up">
            <h1 class="text-5xl md:text-7xl font-black mb-6 leading-tight">
                {{ \App\Models\SiteSetting::get('hero_title', 'PT Karmand Mitra Andalan') }}
            </h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto font-light">
                {{ \App\Models\SiteSetting::get('hero_subtitle', 'Solusi Terpercaya untuk Kebutuhan Anda') }}
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('product.index') }}"
                    class="bg-white text-primary px-8 py-4 rounded-full font-bold text-lg hover:bg-secondary hover:text-white transition transform hover:scale-105">
                    Lihat Produk Kami
                </a>
                <a href="{{ route('contact.index') }}"
                    class="border-2 border-white text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-white hover:text-primary transition transform hover:scale-105">
                    Hubungi Kami
                </a>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div data-aos="fade-right">
                    <img src="{{ \App\Models\SiteSetting::get('about_image', asset('images/about-placeholder.jpg')) }}"
                        alt="About Karmand" class="rounded-2xl shadow-2xl">
                </div>
                <div data-aos="fade-left">
                    <h2 class="text-4xl font-black text-primary mb-6">Tentang Kami</h2>
                    <div class="prose prose-lg">
                        {!! \App\Models\SiteSetting::get('about_content', '<p>PT Karmand Mitra Andalan adalah perusahaan yang berkomitmen memberikan solusi terbaik untuk kebutuhan Anda.</p>') !!}
                    </div>
                    <a href="{{ route('contact.index') }}"
                        class="inline-block mt-6 bg-secondary text-white px-8 py-3 rounded-full font-bold hover:bg-primary transition">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services/Features Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-4xl font-black text-primary mb-4">Layanan Kami</h2>
                <p class="text-xl text-gray-600">Solusi lengkap untuk kebutuhan bisnis Anda</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2"
                    data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-4">Kualitas Terjamin</h3>
                    <p class="text-gray-600">Produk berkualitas tinggi dengan standar internasional untuk kepuasan
                        pelanggan.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2"
                    data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-4">Pengiriman Cepat</h3>
                    <p class="text-gray-600">Sistem distribusi yang efisien untuk memastikan produk sampai tepat waktu.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2"
                    data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-4">Dukungan 24/7</h3>
                    <p class="text-gray-600">Tim customer service yang siap membantu Anda kapan saja dibutuhkan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    @if($featuredProducts->count() > 0)
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-4xl font-black text-primary mb-4">Produk Unggulan</h2>
                    <p class="text-xl text-gray-600">Pilihan terbaik untuk kebutuhan Anda</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($featuredProducts as $product)
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:-translate-y-2"
                            data-aos="fade-up">
                            <div class="relative h-64 overflow-hidden">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    class="w-full h-full object-cover hover:scale-110 transition duration-500">
                                @if($product->is_featured)
                                    <span
                                        class="absolute top-4 right-4 bg-secondary text-white px-3 py-1 rounded-full text-sm font-bold">Featured</span>
                                @endif
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-primary mb-2">{{ $product->name }}</h3>
                                <p class="text-gray-600 mb-4 line-clamp-2">{{ $product->description }}</p>
                                <a href="{{ route('product.show', $product->slug) }}"
                                    class="inline-block bg-secondary text-white px-6 py-2 rounded-full font-bold hover:bg-primary transition">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('product.index') }}"
                        class="inline-block bg-primary text-white px-8 py-3 rounded-full font-bold hover:bg-secondary transition">
                        Lihat Semua Produk
                    </a>
                </div>
            </div>
        </section>
    @endif

    <!-- Portfolio Section -->
    @if($portfolios->count() > 0)
        <section class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-4xl font-black text-primary mb-4">Portfolio Kami</h2>
                    <p class="text-xl text-gray-600">Proyek-proyek yang telah kami kerjakan</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($portfolios as $portfolio)
                        <a href="{{ route('portfolio.show', $portfolio->slug) }}"
                            class="group relative h-96 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition"
                            data-aos="zoom-in">
                            <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-primary via-transparent to-transparent opacity-80">
                            </div>
                            <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                                <h3 class="text-2xl font-bold mb-2">{{ $portfolio->title }}</h3>
                                <p class="text-sm opacity-90">{{ $portfolio->category }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Latest Blog -->
    @if($blogs->count() > 0)
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-4xl font-black text-primary mb-4">Blog Terbaru</h2>
                    <p class="text-xl text-gray-600">Informasi dan artikel terkini</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($blogs as $blog)
                        <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition"
                            data-aos="fade-up">
                            <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}"
                                class="w-full h-48 object-cover">
                            <div class="p-6">
                                <div class="flex items-center text-sm text-gray-500 mb-3">
                                    <span>{{ $blog->published_at->format('d M Y') }}</span>
                                    <span class="mx-2">•</span>
                                    <span>{{ $blog->category }}</span>
                                </div>
                                <h3 class="text-xl font-bold text-primary mb-3 line-clamp-2">{{ $blog->title }}</h3>
                                <p class="text-gray-600 mb-4 line-clamp-3">{{ $blog->excerpt }}</p>
                                <a href="{{ route('blog.show', $blog->slug) }}"
                                    class="text-secondary font-bold hover:text-primary transition">
                                    Baca Selengkapnya →
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-primary to-secondary">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="zoom-in">
            <h2 class="text-4xl font-black text-white mb-6">Siap Bekerja Sama dengan Kami?</h2>
            <p class="text-xl text-white mb-8 opacity-90">Hubungi kami sekarang untuk mendiskusikan kebutuhan Anda</p>
            <a href="{{ route('contact.index') }}"
                class="inline-block bg-white text-primary px-10 py-4 rounded-full font-bold text-lg hover:bg-secondary hover:text-white transition transform hover:scale-105">
                Hubungi Kami Sekarang
            </a>
        </div>
    </section>
@endsection