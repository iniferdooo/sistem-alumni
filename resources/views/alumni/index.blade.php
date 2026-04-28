<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Alumni
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Stats --}}
            <div class="grid grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-4 rounded shadow text-center">
                    <div class="text-3xl font-bold text-gray-800">{{ number_format($total) }}</div>
                    <div class="text-gray-500">Total Alumni</div>
                </div>
                <div class="bg-white p-4 rounded shadow text-center">
                    <div class="text-3xl font-bold text-blue-600">{{ number_format($ditemukan) }}</div>
                    <div class="text-gray-500">Data Ditemukan</div>
                </div>
                <div class="bg-white p-4 rounded shadow text-center">
                    <div class="text-3xl font-bold text-green-600">{{ $coverage }}%</div>
                    <div class="text-gray-500">Coverage</div>
                </div>
                <div class="bg-white p-4 rounded shadow text-center">
                    <div class="text-3xl font-bold text-purple-600">{{ $accuracy }}%</div>
                    <div class="text-gray-500">Accuracy</div>
                </div>
            </div>

            {{-- Tombol Upload --}}
<div class="mb-4 flex gap-2">
    <a href="{{ route('alumni.upload') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Upload Excel
    </a>
    <a href="{{ route('alumni/ditemukan') }}"
       class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        📊 Data Ditemukan
    </a>
</div>

            {{-- Tabel --}}
            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIM</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Angkatan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prodi</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($alumni as $a)
                        <tr>
<td class="px-4 py-3 text-sm">
    <a href="{{ route('alumni.show', $a->id) }}" class="text-blue-600 hover:underline">
        {{ $a->nama_lengkap }}
    </a>
</td>
                            <td class="px-4 py-3 text-sm">{{ $a->nim }}</td>
                            <td class="px-4 py-3 text-sm">{{ $a->angkatan }}</td>
                            <td class="px-4 py-3 text-sm">{{ $a->program_studi }}</td>
                            <td class="px-4 py-3 text-sm">
    @if($a->enrichment && ($a->enrichment->linkedin_url || $a->enrichment->instagram_url || $a->enrichment->email || $a->enrichment->tempat_kerja))
        @if($a->enrichment->status_verifikasi == 'terverifikasi')
            <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">✓ Terverifikasi</span>
        @else
            <span style="background:#fef9c3;color:#854d0e;padding:2px 8px;border-radius:4px;font-size:12px">Ada Data</span>
        @endif
    @else
        <span class="px-2 py-1 bg-gray-100 text-gray-500 rounded text-xs">Belum</span>
    @endif
</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-400">
                                Belum ada data. Silakan upload Excel terlebih dahulu.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4">
                    {{ $alumni->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>