@extends('layouts.app')

@section('title', 'Portfolio - MyPortfolio')

@section('content')
<section class="relative h-40 md:h-48 flex flex-col justify-center items-center text-center overflow-hidden py-6">
    <div class="absolute inset-0 bg-gradient-to-r from-amber-500 via-pink-500 
    to-indigo-500 animate-gradient-x opacity-80"></div>
</section>

{{-- Search & Filter --}}
<div class="container mx-auto px-6 py-10">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">🎨 Koleksi Portfolio</h2> <input type="text" placeholder="Cari karya..."
            class="border rounded-full px-4 py-2 w-64 focus:outline-none focus:ring-2 focus:ring-amber-500">
    </div>

    {{-- Portfolio Grid --}}
    <div class="grid gap-8 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
        @for ($i = 1; $i <= 8; $i++)
            <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition transform hover:-translate-y-1">
            {{-- Thumbnail --}}
            <div class="relative">
                <img src="https://source.unsplash.com/random/800x600?sig={{ $i }}"
                    alt="Portfolio {{ $i }}"
                    class="rounded-t-2xl w-full h-48 object-cover">
                <span class="absolute bottom-2 right-2 bg-black/70 text-white text-xs px-2 py-1 rounded">
                    {{ rand(1,10) }}:{{ rand(10,59) }}
                </span>
            </div>

            {{-- Info --}}
            <div class="flex space-x-3 p-4">
                {{-- Avatar --}}
                <img src="https://i.pravatar.cc/100?img={{ $i }}"
                    alt="avatar"
                    class="w-10 h-10 rounded-full object-cover ring-2 ring-amber-500/30">

                {{-- Text --}}
                <div class="flex flex-col">
                    <h3 class="font-semibold text-gray-800 leading-tight hover:text-amber-600 transition line-clamp-2">
                        Judul Portfolio {{ $i }}
                    </h3>
                    <p class="text-sm text-gray-600">User {{ $i }}</p>
                    <p class="text-xs text-gray-400">
                        {{ rand(1,99) }}rb views • {{ rand(1,10) }} hari lalu
                    </p>
                </div>
            </div>
    </div>
    @endfor
</div>

@endsection