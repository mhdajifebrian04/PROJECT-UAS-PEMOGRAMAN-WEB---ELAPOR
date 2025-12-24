<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-50 text-gray-900">
        
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-black text-gray-800 tracking-tight uppercase">Masuk ke Akun</h1>
            <p class="mt-2 text-gray-500 font-medium italic">E-Lapor: Layanan Aspirasi Masyarakat</p>
        </div>

        <div class="w-full sm:max-w-md px-8 py-10 bg-white shadow-2xl shadow-gray-200 rounded-[2.5rem] border border-gray-100">
            
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-6">
                    <label for="email" class="block font-bold text-sm text-gray-700 mb-2 tracking-wide">Alamat Email</label>
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                           class="block w-full px-5 py-4 bg-gray-50 border-gray-200 text-gray-900 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 rounded-2xl transition duration-200" 
                           placeholder="nama@email.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block font-bold text-sm text-gray-700 tracking-wide">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a class="text-xs font-bold text-blue-600 hover:text-blue-800 transition" href="{{ route('password.request') }}">
                                Lupa sandi?
                            </a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password" 
                           class="block w-full px-5 py-4 bg-gray-50 border-gray-200 text-gray-900 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 rounded-2xl transition duration-200" 
                           placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center mb-8">
                    <input id="remember_me" type="checkbox" name="remember" class="w-5 h-5 rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 transition cursor-pointer">
                    <span class="ms-3 text-sm font-semibold text-gray-500">Ingat saya</span>
                </div>

                <div class="mb-6">
                    <button type="submit" 
                            style="background-color: #2563eb; color: white; width: 100%; padding: 1.25rem; border-radius: 1rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; border: none; cursor: pointer; display: block; box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.4);"
                            class="hover:bg-blue-700 transition duration-200 active:scale-95">
                        Masuk Sekarang
                    </button>
                </div>

                <div class="mt-10 text-center border-t border-gray-100 pt-8">
                    <p class="text-sm text-gray-500 font-medium">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-blue-600 font-extrabold hover:text-blue-800 transition underline underline-offset-4">Daftar Akun Baru</a>
                    </p>
                </div>
            </form>
        </div>

        <a href="/" class="mt-10 text-sm font-bold text-gray-400 hover:text-blue-600 transition-all flex items-center group">
            <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Beranda
        </a>
    </div>
</x-guest-layout>
