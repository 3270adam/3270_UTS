@extends('layouts.app')
@section('content')
<main class="container mx-auto px-4 pb-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-2xl transition-shadow duration-300 group">
                <div class="h-48 bg-purple-200 flex items-center justify-center relative">
                    <i class="fas fa-laptop text-64px text-purple-500 text-6xl group-hover:scale-110 transition-transform"></i>
                    <span class="absolute top-4 right-4 bg-purple-600 text-white text-xs px-3 py-1 rounded-full">Baru</span>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Laptop Ultra Pro</h3>
                    <p class="text-gray-600 text-sm mb-4">Performa tinggi untuk produktivitas tanpa batas dengan layar OLED.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-purple-700 font-bold text-xl">Rp 15.000.000</span>
                        <button class="bg-purple-700 text-white p-2 rounded-lg hover:bg-purple-800 transition">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-2xl transition-shadow duration-300 group">
                <div class="h-48 bg-purple-300 flex items-center justify-center">
                    <i class="fas fa-headphones text-white text-6xl group-hover:scale-110 transition-transform"></i>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Wireless Headphone</h3>
                    <p class="text-gray-600 text-sm mb-4">Suara jernih dengan fitur noise-canceling terbaik di kelasnya.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-purple-700 font-bold text-xl">Rp 2.500.000</span>
                        <button class="bg-purple-700 text-white p-2 rounded-lg hover:bg-purple-800 transition">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-2xl transition-shadow duration-300 group">
                <div class="h-48 bg-purple-100 flex items-center justify-center">
                    <i class="fas fa-mobile-alt text-purple-400 text-6xl group-hover:scale-110 transition-transform"></i>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Smartphone X-Gen</h3>
                    <p class="text-gray-600 text-sm mb-4">Abadikan momen dengan kamera 108MP dan baterai tahan lama.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-purple-700 font-bold text-xl">Rp 8.999.000</span>
                        <button class="bg-purple-700 text-white p-2 rounded-lg hover:bg-purple-800 transition">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </main>
@endsection