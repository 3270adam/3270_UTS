@extends('layouts.app')
@section('content')
<body class="bg-gray-100 h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md text-center">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Navigasi Halaman</h1>
        
        <div class="space-y-4 flex flex-col">
            <a href="/bantuan" class="bg-purple-500 hover:bg-black text-white font-semibold py-3 px-6 rounded-lg transition">
                Halaman Bantuan
            </a>

            <a href="/katalog" class="bg-purple-500 hover:bg-black text-white font-semibold py-3 px-6 rounded-lg transition">
                Lihat Katalog
            </a>

            <a href="/profil" class="bg-purple-500 hover:bg-purple-600 text-white font-semibold py-3 px-6 rounded-lg transition">
                Profil Saya
            </a>
        </div>
    </div>

</body>
@endsection