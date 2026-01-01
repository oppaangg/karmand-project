@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-primary rounded-md p-3">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h2 class="text-gray-600 text-sm">Total Produk</h2>
                <p class="text-2xl font-bold text-primary">{{ $stats['products'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-secondary rounded-md p-3">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h2 class="text-gray-600 text-sm">Total Portfolio</h2>
                <p class="text-2xl font-bold text-primary">{{ $stats['portfolios'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-primary rounded-md p-3">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h2 class="text-gray-600 text-sm">Total Blog</h2>
                <p class="text-2xl font-bold text-primary">{{ $stats['blogs'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0 bg-secondary rounded-md p-3">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h2 class="text-gray-600 text-sm">Lowongan Aktif</h2>
                <p class="text-2xl font-bold text-primary">{{ $stats['careers'] }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold text-primary mb-4">Blog Terbaru</h3>
        <div class="space-y-4">
            @foreach($recentBlogs as $blog)
            <div class="flex items-center justify-between border-b pb-3">
                <div>
                    <h4 class="font-semibold">{{ $blog->title }}</h4>
                    <p class="text-sm text-gray-500">{{ $blog->created_at->format('d M Y') }}</p>
                </div>
                <a href="{{ route('admin.blogs.edit', $blog) }}" class="text-secondary hover:text-primary">Edit</a>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold text-primary mb-4">Produk Terbaru</h3>
        <div class="space-y-4">
            @foreach($recentProducts as $product)
            <div class="flex items-center justify-between border-b pb-3">
                <div>
                    <h4 class="font-semibold">{{ $product->name }}</h4>
                    <p class="text-sm text-gray-500">{{ $product->created_at->format('d M Y') }}</p>
                </div>
                <a href="{{ route('admin.products.edit', $product) }}" class="text-secondary hover:text-primary">Edit</a>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection