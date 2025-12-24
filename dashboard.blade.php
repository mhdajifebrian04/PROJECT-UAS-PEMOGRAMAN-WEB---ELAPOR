<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-blue-500">
                    <p class="text-sm font-medium text-gray-500 uppercase">Total Laporan</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $reports->count() }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-yellow-500">
                    <p class="text-sm font-medium text-gray-500 uppercase">Sedang Diproses</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $reports->where('status', 'Diproses')->count() }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-green-500">
                    <p class="text-sm font-medium text-gray-500 uppercase">Selesai</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $reports->where('status', 'Selesai')->count() }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 p-6">
                <div class="text-gray-900">
                    <h3 class="text-lg font-bold mb-2">Halo, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-600">Anda dapat memantau status laporan Anda atau membuat laporan baru melalui menu laporan.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
