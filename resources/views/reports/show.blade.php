<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Laporan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-8 text-gray-900">
                    <a href="{{ route('dashboard') }}" class="text-blue-600 font-bold hover:underline">
                        &laquo; Kembali
                    </a>
                    
                    <div class="mt-8 border-t border-gray-100 pt-8">
                        <h1 class="text-3xl font-black text-gray-900 mb-8">
                            Detail Laporan: {{ $report->judul ?? 'Judul Tidak Ada' }}
                        </h1>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                            <div class="space-y-8">
                                <div>
                                    <h4 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Isi Laporan:</h4>
                                    <p class="text-lg text-gray-700 leading-relaxed text-justify">
                                        {{ $report->deskripsi ?? 'Deskripsi tidak ditemukan' }}
                                    </p>
                                </div>

                                <div>
                                    <h4 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Lokasi:</h4>
                                    <p class="text-xl font-bold text-gray-900">
                                        {{ $report->lokasi ?? 'Lokasi tidak ditemukan' }}
                                    </p>
                                </div>

                                <div>
                                    <h4 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Status:</h4>
                                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-bold">
                                        {{ $report->status }}
                                    </span>
                                </div>
                            </div>

<div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
    <h4 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-4">Lampiran Bukti:</h4>
    
    @if($report->file_pendukung)
        <div class="rounded-xl overflow-hidden shadow-lg border border-white">
            {{-- Tambahkan folder /uploads/ sebelum nama file --}}
            <img src="{{ asset('storage/uploads/' . $report->file_pendukung) }}" 
                 class="w-full h-auto" 
                 alt="Bukti Laporan">
        </div>
    @else
        <div class="py-12 text-center text-gray-400 italic bg-white rounded-xl border border-dashed border-gray-200">
            Tidak ada lampiran foto/video.
        </div>
    @endif
</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
