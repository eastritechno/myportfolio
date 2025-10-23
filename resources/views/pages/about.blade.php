@extends('layouts.app')

@section('title', 'Tentang Aplikasi - MyPortfolio')

@section('content')
<section class="relative h-40 md:h-48 flex flex-col justify-center items-center text-center overflow-hidden py-6">
    <div class="absolute inset-0 bg-gradient-to-r from-amber-500 via-pink-500 
    to-indigo-500 animate-gradient-x opacity-80"></div>
</section>
{{-- About Content --}}
<section class="py-20 bg-white">
    <div class="container mx-auto px-6 md:px-12 text-center md:text-left">
        <div class="max-w-4xl mx-auto space-y-8 leading-relaxed">
            <h2 class="text-3xl font-bold text-gray-800 mb-4 text-center md:text-left">
                💡 Tentang <span class="text-amber-600">EaS Tritech</span>
            </h2>
            
            <p class="text-gray-700 text-lg">
                <strong>MyPortfolio</strong> adalah aplikasi yang dirancang dan dikembangkan oleh 
                <span class="text-amber-600 font-semibold">EaS Tritech</span>, sebuah perusahaan rintisan yang baru berdiri dan tengah berkembang di bidang teknologi digital. 
                Perusahaan ini berfokus pada pengembangan solusi web yang modern, efisien, dan berorientasi pada kebutuhan kreator serta profesional masa kini.
            </p>

            <p class="text-gray-700 text-lg">
                <span class="text-amber-600 font-semibold">EaS Tritech</span> didirikan pada tahun <strong>2025</strong> oleh seorang 
                programmer tunggal yang memiliki semangat tinggi untuk menciptakan produk teknologi yang bermanfaat. 
                Dengan komitmen terhadap kualitas dan inovasi, EaS Tritech berupaya menghadirkan platform digital 
                yang membantu pengguna menampilkan karya terbaik mereka ke dunia.
            </p>

            <p class="text-gray-700 text-lg">
                Meskipun dimulai dari langkah kecil, visi kami besar — 
                menjadi perusahaan teknologi independen yang mampu berkontribusi dalam memperluas ekosistem digital di Indonesia, 
                serta mendukung para kreator untuk tumbuh dan dikenal lebih luas.
            </p>
        </div>
    </div>
</section>

{{-- Vision & Mission --}}
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-6 md:px-12 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-12">🚀 Visi & Misi Kami</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl shadow p-8 hover:shadow-lg transition">
                <h3 class="font-semibold text-xl text-amber-600 mb-3">Visi</h3>
                <p class="text-gray-700 leading-relaxed">
                    Menjadi perusahaan pengembang aplikasi digital yang berfokus pada inovasi, 
                    kemudahan akses, dan dampak positif bagi masyarakat digital global.
                </p>
            </div>
            <div class="bg-white rounded-2xl shadow p-8 hover:shadow-lg transition">
                <h3 class="font-semibold text-xl text-amber-600 mb-3">Misi</h3>
                <ul class="text-gray-700 text-left list-disc list-inside leading-relaxed">
                    <li>Menghadirkan produk digital yang elegan, efisien, dan mudah digunakan.</li>
                    <li>Mendukung kreator lokal untuk memamerkan karya mereka secara profesional.</li>
                    <li>Terus berinovasi dalam teknologi untuk menciptakan solusi yang relevan dengan perkembangan zaman.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

@endsection
