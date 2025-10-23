@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-amber-100 via-white to-amber-50 px-4 py-20">

    {{-- Card utama --}}
    <div class="w-full max-w-sm">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-amber-400/10 to-amber-200/30 py-8 text-center border-b border-amber-200">
            <h2 class="text-2xl font-extrabold text-amber-600 drop-shadow-sm">Daftar Akun</h2>
            <p class="text-gray-600 text-sm mt-1">
                Bergabunglah dengan <span class="text-amber-600 font-semibold">MyPortfolio</span> ✨
            </p>
        </div>

        {{-- Form --}}
        <div class="p-4">
            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                {{-- Nama --}}
                <div>
                    <label class="block mb-2 text-[13px] text-gray-700">Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Masukkan nama lengkap"
                        class="w-full px-4 py-3 rounded-xl border transition-all duration-200 focus:outline-none placeholder-amber-500 text-black"
                        style="border-color: rgba(235,188,106,1); font-size:12px;"
                        onfocus="this.style.boxShadow='0 0 0 3px rgba(245,158,11,0.6)';"
                        onblur="this.style.boxShadow='none';"
                        required>
                </div>

                {{-- Email --}}
                <div class="mt-3">
                    <label class="block mb-2 text-[13px] text-gray-700">Alamat Email</label>
                    <input type="email" name="email" placeholder="Masukkan alamat email"
                        class="w-full px-4 py-3 rounded-xl border transition-all duration-200 focus:outline-none placeholder-amber-500 text-black"
                        style="border-color: rgba(235,188,106,1); font-size:12px;"
                        onfocus="this.style.boxShadow='0 0 0 3px rgba(245,158,11,0.6)';"
                        onblur="this.style.boxShadow='none';"
                        required>
                </div>

                {{-- Password --}}
                <div class="mt-3">
                    <label class="block mb-2 text-[13px] text-gray-700">Kata Sandi</label>
                    <div class="flex items-center rounded-xl border transition-all duration-200 focus-within:ring-2"
                        style="border-color: rgba(235,188,106,1); box-shadow:none;">
                        <input type="password" id="password" name="password" placeholder="Masukkan kata sandi"
                            class="w-full px-4 py-3 rounded-xl focus:outline-none bg-transparent placeholder-amber-500 text-black"
                            style="font-size:12px;"
                            required>
                        <button type="button" onclick="togglePassword('password', this)"
                            class="p-2 mr-2 text-gray-500 hover:text-amber-500 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="orange" class="w-5 h-5 pointer-events-none transition-colors duration-200">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19
                                       c-4.478 0-8.268-2.943-9.542-7
                                       a9.977 9.977 0 012.226-3.592
                                       m2.592-2.226A9.977 9.977 0 0112 5
                                       c4.478 0 8.268 2.943 9.542 7
                                       a9.958 9.958 0 01-4.042 4.58M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Ulangi Password --}}
                <div class="mt-3">
                    <label class="block mb-2 text-[13px] text-gray-700">Ulangi Kata Sandi</label>
                    <div class="flex items-center rounded-xl border transition-all duration-200 focus-within:ring-2"
                        style="border-color: rgba(235,188,106,1); box-shadow:none;">
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi"
                            class="w-full px-4 py-3 rounded-xl focus:outline-none bg-transparent placeholder-amber-500 text-black"
                            style="font-size:12px;"
                            required>
                        <button type="button" onclick="togglePassword('password_confirmation', this)"
                            class="p-2 mr-2 text-gray-500 hover:text-amber-500 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="orange" class="w-5 h-5 pointer-events-none transition-colors duration-200">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19
                                       c-4.478 0-8.268-2.943-9.542-7
                                       a9.977 9.977 0 012.226-3.592
                                       m2.592-2.226A9.977 9.977 0 0112 5
                                       c4.478 0 8.268 2.943 9.542 7
                                       a9.958 9.958 0 01-4.042 4.58M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="mt-3">
                    <button type="submit"
                        class="w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold py-3 rounded-xl 
                               shadow-md transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg 
                               focus:outline-none focus:ring-2 focus:ring-amber-300/70">
                        Daftar Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script toggle password --}}
<script>
function togglePassword(id, el) {
    const input = document.getElementById(id);
    const isHidden = input.type === "password";

    input.type = isHidden ? "text" : "password";

    el.innerHTML = isHidden
        ? `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                 stroke="orange" class="w-5 h-5 transition-colors duration-200">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                     d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                     d="M2.458 12C3.732 7.943 7.523 5 
                        12 5c4.478 0 8.268 2.943 
                        9.542 7-1.274 4.057-5.064 7-9.542 
                        7-4.477 0-8.268-2.943-9.542-7z" />
           </svg>`
        : `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                 stroke="orange" class="w-5 h-5 transition-colors duration-200">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                     d="M13.875 18.825A10.05 10.05 0 0112 19
                        c-4.478 0-8.268-2.943-9.542-7a9.977 
                        9.977 0 012.226-3.592m2.592-2.226A9.977 
                        9.977 0 0112 5c4.478 0 8.268 2.943 
                        9.542 7a9.958 9.958 0 01-4.042 
                        4.58M3 3l18 18" />
           </svg>`;
}
</script>
@endsection
