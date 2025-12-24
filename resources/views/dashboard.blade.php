<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard E-Lapor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4 text-gray-700">Selamat Datang, {{ Auth::user()->name }}!</h3>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                        
                        <div style="background-color: #eff6ff; border: 1px solid #bfdbfe; padding: 20px; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                            <p style="color: #1e40af; font-weight: bold; margin: 0; font-size: 14px; text-transform: uppercase;">Total Laporan Saya</p>
                            <h1 style="font-size: 3rem; font-weight: bold; margin: 10px 0; color: #1e3a8a;">{{ $count ?? 0 }}</h1>
                            <a href="{{ route('reports.index') }}" style="color: #2563eb; font-size: 14px; text-decoration: underline; font-weight: 600;">
                                Lihat Riwayat Laporan &raquo;
                            </a>
                        </div>

                        <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; padding: 20px; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: center; align-items: flex-start;">
                            <p style="font-weight: bold; color: #166534; margin-bottom: 8px;">Ada Keluhan Baru?</p>
                            <p style="font-size: 13px; color: #15803d; margin-bottom: 15px;">Laporkan segera masalah di sekitar Anda agar segera ditangani.</p>
                            
                            <a href="{{ route('reports.create') }}" 
                               style="background-color: #22c55e; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; display: inline-block; transition: background 0.3s; text-align: center;">
                                + BUAT LAPORAN SEKARANG
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
