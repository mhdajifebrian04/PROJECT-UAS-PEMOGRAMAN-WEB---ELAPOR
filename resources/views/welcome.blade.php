<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>E-Lapor | Sistem Pelaporan Masyarakat</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <script src="https://cdn.tailwindcss.com"></script>
        
        <style>
            body { font-family: 'Poppins', sans-serif; }
            
            @keyframes blob {
                0% { transform: translate(0px, 0px) scale(1); }
                33% { transform: translate(30px, -50px) scale(1.1); }
                66% { transform: translate(-20px, 20px) scale(0.9); }
                100% { transform: translate(0px, 0px) scale(1); }
            }
            .animate-blob {
                animation: blob 7s infinite;
            }
            .animation-delay-2000 {
                animation-delay: 2s;
            }
        </style>
    </head>
    <body class="antialiased bg-gray-50 text-gray-900">
        
        <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    <div class="flex items-center">
<div class="bg-blue-600 text-white p-2 rounded-lg mr-3 shadow-lg shadow-blue-200">
    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
    </svg>
</div>
<div class="flex flex-col leading-tight">
    <span class="text-2xl font-black text-gray-800 tracking-tighter italic uppercase">E-LAPOR</span>
    <span class="text-[10px] font-bold text-blue-600 uppercase tracking-widest">Layanan Aspirasi</span>
</div>
                    </div>
                    
                    <div class="flex items-center space-x-6">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="font-bold text-gray-600 hover:text-blue-600 transition">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="font-bold text-gray-600 hover:text-blue-600 transition">Masuk</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200 active:scale-95">Daftar</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <div class="relative overflow-hidden pt-16 pb-32">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="lg:grid lg:grid-cols-12 lg:gap-12 items-center">
                    
                    <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-6 lg:text-left">
                        <span class="inline-block px-4 py-1.5 mb-6 text-xs font-black tracking-widest text-blue-700 uppercase bg-blue-100 rounded-full">
                            Suara Anda, Perubahan Kita
                        </span>
                        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-6xl leading-tight">
                            Layanan Pengaduan <br/> 
                            <span class="text-blue-600 underline decoration-blue-200">Online Masyarakat</span>
                        </h1>
                        <p class="mt-6 text-lg text-gray-500 leading-relaxed">
                            Laporkan masalah di sekitar Anda dengan mudah, aman, dan cepat. Kami memastikan setiap aspirasi Anda didengar oleh instansi yang tepat.
                        </p>
                        
                        <div class="mt-10 sm:flex sm:justify-center lg:justify-start space-x-0 sm:space-x-4">
                            <a href="{{ route('register') }}" class="w-full sm:w-auto flex items-center justify-center px-8 py-4 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition shadow-xl shadow-blue-200 transform hover:-translate-y-1">
                                Buat Laporan Sekarang
                            </a>
                        </div>

                        <div class="mt-12 flex items-center space-x-8 border-t border-gray-100 pt-8">
                            <div>
                                <p class="text-2xl font-bold text-gray-900 italic">Terintegrasi</p>
                                <p class="text-sm text-gray-500 font-medium tracking-wide">Pemerintah Pusat & Daerah</p>
                            </div>
                            <div class="h-10 w-px bg-gray-200"></div>
                            <div>
                                <p class="text-2xl font-bold text-gray-900 italic">Aman</p>
                                <p class="text-sm text-gray-500 font-medium tracking-wide">Enkripsi Data Pelapor</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-16 sm:mt-24 lg:mt-0 lg:col-span-6 relative">
                        <div class="absolute -top-10 -left-10 w-72 h-72 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob"></div>
                        <div class="absolute -bottom-10 -right-10 w-72 h-72 bg-indigo-200 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob animation-delay-2000"></div>

                        <div class="relative bg-white border border-gray-100 rounded-[2.5rem] p-10 shadow-2xl">
                            <h3 class="text-xl font-extrabold text-gray-800 mb-10 flex items-center">
                                <span class="bg-blue-600 text-white w-2 h-8 rounded-full mr-4"></span>
                                Alur Kerja Pelaporan
                            </h3>

                            <div class="space-y-10">
                                <div class="flex items-start relative">
                                    <div class="absolute left-5 top-10 h-10 w-0.5 bg-gray-100"></div>
                                    <div class="flex-shrink-0 h-10 w-10 rounded-xl bg-blue-600 flex items-center justify-center font-bold text-white shadow-lg shadow-blue-100 z-10">1</div>
                                    <div class="ml-6">
                                        <h4 class="text-md font-bold text-gray-800">Tulis Laporan</h4>
                                        <p class="text-sm text-gray-500 mt-1">Masukkan judul, lokasi, dan isi laporan dengan detail.</p>
                                    </div>
                                </div>

                                <div class="flex items-start relative">
                                    <div class="absolute left-5 top-10 h-10 w-0.5 bg-gray-100"></div>
                                    <div class="flex-shrink-0 h-10 w-10 rounded-xl bg-blue-50 border-2 border-blue-100 flex items-center justify-center font-bold text-blue-600 z-10">2</div>
                                    <div class="ml-6">
                                        <h4 class="text-md font-bold text-gray-800">Verifikasi & Teruskan</h4>
                                        <p class="text-sm text-gray-500 mt-1">Sistem akan memverifikasi laporan Anda untuk ditindaklanjuti.</p>
                                    </div>
                                </div>

                                <div class="flex items-start relative">
                                    <div class="absolute left-5 top-10 h-10 w-0.5 bg-gray-100"></div>
                                    <div class="flex-shrink-0 h-10 w-10 rounded-xl bg-blue-50 border-2 border-blue-100 flex items-center justify-center font-bold text-blue-600 z-10">3</div>
                                    <div class="ml-6">
                                        <h4 class="text-md font-bold text-gray-800">Tindak Lanjut</h4>
                                        <p class="text-sm text-gray-500 mt-1">Instansi terkait akan memberikan respon dan penanganan.</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <div class="flex-shrink-0 h-10 w-10 rounded-xl bg-emerald-500 flex items-center justify-center font-bold text-white shadow-lg shadow-emerald-100">✓</div>
                                    <div class="ml-6">
                                        <h4 class="text-md font-bold text-gray-800">Selesai</h4>
                                        <p class="text-sm text-gray-500 mt-1">Laporan Anda terselesaikan. Terima kasih atas kontribusinya!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <footer class="bg-white border-t border-gray-100 py-12">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
                <p class="text-gray-400 font-medium italic text-sm">
                    &copy; {{ date('Y') }} E-Lapor UAS Project. Dibuat dengan &hearts; untuk Masyarakat.
                </p>
            </div>
        </footer>

    </body>
</html>
