<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data Alumni Ditemukan
            </h2>
            <a href="{{ route('alumni.index') }}" class="text-blue-600 hover:underline text-sm">
                ← Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Stats --}}
            <div class="grid grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-4 rounded shadow text-center">
                    <div class="text-3xl font-bold text-gray-800">{{ number_format($total) }}</div>
                    <div class="text-gray-500 text-sm">Total Alumni</div>
                </div>
                <div class="bg-white p-4 rounded shadow text-center">
                    <div class="text-3xl font-bold text-blue-600">{{ number_format($ditemukan) }}</div>
                    <div class="text-gray-500 text-sm">Data Ditemukan</div>
                </div>
                <div class="bg-white p-4 rounded shadow text-center">
                    <div class="text-3xl font-bold text-green-600">{{ $coverage }}%</div>
                    <div class="text-gray-500 text-sm">Coverage</div>
                </div>
                <div class="bg-white p-4 rounded shadow text-center">
                    <div class="text-3xl font-bold text-purple-600">{{ $accuracy }}%</div>
                    <div class="text-gray-500 text-sm">Accuracy</div>
                </div>
            </div>

            {{-- Tabel --}}
            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prodi</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">LinkedIn</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Instagram</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tempat Kerja</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Posisi</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($alumni as $a)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3">
                                <a href="{{ route('alumni.show', $a->id) }}" class="text-blue-600 hover:underline font-medium">
                                    {{ $a->nama_lengkap }}
                                </a>
                            </td>
                            <td class="px-3 py-3 text-gray-600">{{ $a->program_studi }}</td>
                            <td class="px-3 py-3">
                                @if($a->enrichment->linkedin_url)
                                    <a href="{{ $a->enrichment->linkedin_url }}" target="_blank"
                                       style="color:#0077b5;font-weight:bold">LinkedIn ↗</a>
                                @else
                                    <span class="text-gray-300">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-3">
                                @if($a->enrichment->instagram_url)
                                    <a href="{{ $a->enrichment->instagram_url }}" target="_blank"
                                       style="color:#e1306c;font-weight:bold">IG ↗</a>
                                @else
                                    <span class="text-gray-300">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-gray-600">
                                {{ $a->enrichment->email ?? '-' }}
                            </td>
                            <td class="px-3 py-3 text-gray-600">
                                {{ $a->enrichment->tempat_kerja ?? '-' }}
                            </td>
                            <td class="px-3 py-3 text-gray-600">
                                {{ $a->enrichment->posisi_jabatan ?? '-' }}
                            </td>
                            <td class="px-3 py-3">
                                @if($a->enrichment->status_verifikasi == 'terverifikasi')
                                    <span style="background:#dcfce7;color:#166534;padding:2px 8px;border-radius:4px;font-size:11px">✓ Verified</span>
                                @elseif($a->enrichment->status_verifikasi == 'tidak_valid')
                                    <span style="background:#fee2e2;color:#991b1b;padding:2px 8px;border-radius:4px;font-size:11px">✗ Invalid</span>
                                @else
                                    <span style="background:#fef9c3;color:#854d0e;padding:2px 8px;border-radius:4px;font-size:11px">Belum Cek</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-400">
                                Belum ada data yang ditemukan.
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