<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight uppercase">
                Daftar Laporan Saya
            </h2>
            <a href="{{ route('reports.create') }}" 
               style="background-color: #1e40af !important; color: #ffffff !important; padding: 10px 20px; border-radius: 8px; font-weight: bold; text-decoration: none; display: inline-flex; align-items: center;">
                <span style="margin-right: 8px;">+</span> LAPORAN BARU
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-400 text-emerald-700 rounded-r-xl shadow-sm">
                    <span class="font-bold">Berhasil!</span> {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-xl shadow-gray-100 sm:rounded-3xl overflow-hidden border border-gray-100">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100">
                            <th class="px-8 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Judul Laporan</th>
                            <th class="px-8 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Tanggal Melapor</th>
                            <th class="px-8 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-widest">Lokasi</th>
                            <th class="px-8 py-5 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">Status</th>
                            <th class="px-8 py-5 text-center text-xs font-bold text-gray-400 uppercase tracking-widest">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($reports as $report)
                        <tr class="hover:bg-indigo-50/30 transition-colors duration-200">
                            <td class="px-8 py-5">
                                <div class="font-bold text-gray-800 text-base uppercase tracking-tight">{{ $report->judul }}</div>
                            </td>
                            <td class="px-8 py-5 text-sm text-gray-500 font-medium">
                                {{ $report->created_at->format('d M Y') }}
                            </td>
                            <td class="px-8 py-5 text-sm text-gray-600 font-medium">
                                {{ $report->lokasi }}
                            </td>
                            <td class="px-8 py-5 text-center">
                                @php
                                    $badgeStyle = match($report->status) {
                                        'Diajukan' => 'bg-blue-50 text-blue-600 border-blue-100',
                                        'Diproses' => 'bg-amber-50 text-amber-600 border-amber-100',
                                        'Selesai' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                        default => 'bg-gray-50 text-gray-600 border-gray-100'
                                    };
                                @endphp
                                <span class="px-4 py-1.5 rounded-full text-[11px] font-black uppercase tracking-wider border {{ $badgeStyle }}">
                                    {{ $report->status }}
                                </span>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex justify-center items-center space-x-6">
                                    <a href="{{ route('reports.show', $report->id) }}" class="inline-flex items-center text-indigo-500 hover:text-indigo-700 transition-transform hover:scale-110" title="Detail">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>

                                    <a href="{{ route('reports.edit', $report->id) }}" class="inline-flex items-center text-amber-500 hover:text-amber-700 transition-transform hover:scale-110" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>

                                    <form action="{{ route('reports.destroy', $report->id) }}" method="POST" onsubmit="return confirm('Hapus laporan ini?')" class="inline-flex m-0 p-0">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center text-rose-500 hover:text-rose-700 transition-transform hover:scale-110 p-0 m-0 border-none bg-transparent leading-none" title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center text-gray-400">
                                    <span class="text-5xl mb-4 text-gray-300 font-black">?</span>
                                    <p class="font-medium">Belum ada laporan yang Anda buat.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
