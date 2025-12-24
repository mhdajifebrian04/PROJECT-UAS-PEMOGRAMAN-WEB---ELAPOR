<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Laporan Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                    <h3 class="font-bold text-lg">Riwayat Pengaduan</h3>
                    <a href="{{ route('reports.create') }}" 
                       style="background-color: #2563eb; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold;">
                        + Buat Laporan Baru
                    </a>
                </div>

                @if(session('success'))
                    <div style="background-color: #d1fae5; border: 1px solid #10b981; color: #065f46; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                        {{ session('success') }}
                    </div>
                @endif

                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background-color: #f3f4f6; text-align: left;">
                            <th style="border: 1px solid #d1d5db; padding: 12px;">Judul</th>
                            <th style="border: 1px solid #d1d5db; padding: 12px;">Lokasi</th>
                            <th style="border: 1px solid #d1d5db; padding: 12px;">Status</th>
                            <th style="border: 1px solid #d1d5db; padding: 12px;">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reports as $report)
                        <tr>
                            <td style="border: 1px solid #d1d5db; padding: 12px;">{{ $report->judul }}</td>
                            <td style="border: 1px solid #d1d5db; padding: 12px;">{{ $report->lokasi }}</td>
                            <td style="border: 1px solid #d1d5db; padding: 12px;">
                                <span style="background-color: #fef3c7; color: #92400e; padding: 4px 8px; border-radius: 12px; font-size: 12px;">
                                    {{ $report->status }}
                                </span>
                            </td>
                            <td style="border: 1px solid #d1d5db; padding: 12px;">{{ $report->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="border: 1px solid #d1d5db; padding: 20px; text-align: center; color: #6b7280;">
                                Belum ada laporan yang dikirim.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
