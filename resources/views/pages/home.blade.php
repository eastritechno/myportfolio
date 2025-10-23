@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
{{-- Hero Section --}}
<section class="relative h-screen flex flex-col justify-center items-center text-center overflow-hidden">
    {{-- Animated gradient background --}}
    <div class="absolute inset-0 bg-gradient-to-r from-amber-500 via-pink-500 to-indigo-500 animate-gradient-x opacity-70"></div>

    {{-- Floating circles --}}
    <div class="absolute inset-0">
        <div class="w-72 h-72 bg-white/10 rounded-full blur-3xl absolute -top-20 -left-20 animate-pulse"></div>
        <div class="w-96 h-96 bg-amber-200/20 rounded-full blur-3xl absolute bottom-10 right-10 animate-ping"></div>
    </div>

    {{-- Hero Content --}}
    <div class="text-white">
        <h1 class="text-5xl md:text-6xl font-extrabold mb-4 drop-shadow-lg">
            Tunjukkan <span class="text-amber-300">Karya Terbaikmu</span>
        </h1>
        <p class="text-lg md:text-xl mb-8 max-w-2xl mx-auto opacity-90">
            Bangun portfolio profesional, tampilkan bakatmu kepada dunia, dan jadilah inspirasi bagi banyak orang.
        </p>
        <div class="flex justify-center space-x-4">
            <a href="/register" class="bg-white text-amber-600 font-semibold px-8 py-3 rounded-lg hover:bg-gray-100 transition">
                Buat Portfolio Saya 🚀
            </a>
        </div>
    </div>
</section>

{{-- About Section --}}
<section class="py-20 bg-white">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-6 text-gray-800">Kenapa Memilih <span class="text-amber-600">MyPortfolio</span>?</h2>
        <p class="text-gray-600 max-w-2xl mx-auto mb-10">
            Kami membantu kreator, desainer, fotografer, developer, dan profesional lainnya menampilkan karya terbaik mereka dengan tampilan elegan dan mudah diakses.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-gray-50 p-8 rounded-2xl shadow hover:shadow-lg transition">
                <div class="text-amber-600 text-4xl mb-4">💎</div>
                <h3 class="font-semibold text-xl mb-2">Desain Elegan</h3>
                <p class="text-gray-600">Tampilan bersih dan profesional yang membuat karyamu menonjol.</p>
            </div>
            <div class="bg-gray-50 p-8 rounded-2xl shadow hover:shadow-lg transition">
                <div class="text-amber-600 text-4xl mb-4">⚡</div>
                <h3 class="font-semibold text-xl mb-2">Cepat & Responsif</h3>
                <p class="text-gray-600">Dibangun dengan teknologi modern agar tampil optimal di semua perangkat.</p>
            </div>
            <div class="bg-gray-50 p-8 rounded-2xl shadow hover:shadow-lg transition">
                <div class="text-amber-600 text-4xl mb-4">🌍</div>
                <h3 class="font-semibold text-xl mb-2">Terhubung Global</h3>
                <p class="text-gray-600">Bagikan portfolio-mu dan temukan kolaborasi baru dari seluruh dunia.</p>
            </div>
        </div>
    </div>
</section>

{{-- Featured Portfolio Section --}}
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-10 text-gray-800">Karya Unggulan</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @for ($i = 1; $i <= 3; $i++)
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition">
                <img src="https://source.unsplash.com/600x400/?art,design,{{ $i }}" alt="Portfolio {{ $i }}" class="w-full h-56 object-cover">
                <div class="p-6 text-left">
                    <h3 class="font-semibold text-xl mb-2 text-gray-800">Karya Profesional {{ $i }}</h3>
                    <p class="text-gray-600 text-sm mb-4">Karya visual modern dengan nuansa profesional.</p>
                    <a href="/portfolio" class="text-amber-600 font-semibold hover:underline">Lihat Selengkapnya →</a>
                </div>
        </div>
        @endfor
    </div>
    </div>
</section>

@endsection