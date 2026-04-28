<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Alumni: {{ $alumni->nama_lengkap }}
            </h2>
            <a href="{{ route('alumni.index') }}" class="text-blue-600 hover:underline text-sm">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div style="background:#dcfce7;color:#166534;padding:12px 16px;border-radius:8px">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Info Dasar --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="font-bold text-lg mb-4 text-gray-700">Informasi Dasar</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><span class="text-gray-500">Nama:</span> <strong>{{ $alumni->nama_lengkap }}</strong></div>
                    <div><span class="text-gray-500">NIM:</span> {{ $alumni->nim }}</div>
                    <div><span class="text-gray-500">Angkatan:</span> {{ $alumni->angkatan }}</div>
                    <div><span class="text-gray-500">Prodi:</span> {{ $alumni->program_studi }}</div>
                    <div><span class="text-gray-500">Fakultas:</span> {{ $alumni->fakultas }}</div>
                    <div><span class="text-gray-500">Tanggal Lulus:</span> {{ $alumni->tanggal_lulus }}</div>
                </div>
            </div>

            {{-- Status Verifikasi --}}
            @if($alumni->enrichment)
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-lg text-gray-700">Status Verifikasi</h3>
                    <form method="POST" action="{{ route('alumni.verify', $alumni->id) }}">
                        @csrf
                        <div class="flex gap-2">
                            <select name="status" class="border rounded px-3 py-1 text-sm">
                                <option value="belum" {{ $alumni->enrichment->status_verifikasi == 'belum' ? 'selected' : '' }}>Belum</option>
                                <option value="terverifikasi" {{ $alumni->enrichment->status_verifikasi == 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                                <option value="tidak_valid" {{ $alumni->enrichment->status_verifikasi == 'tidak_valid' ? 'selected' : '' }}>Tidak Valid</option>
                            </select>
                            <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
                <div class="text-sm text-gray-500">
                    Sumber: {{ $alumni->enrichment->sumber_data }} | 
                    Diproses: {{ $alumni->enrichment->enriched_at }}
                </div>
            </div>
            @endif

            {{-- Form Enrichment --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="font-bold text-lg mb-4 text-gray-700">Data Enrichment (8 Field)</h3>
                
                <form method="POST" action="{{ route('alumni.enrichment.update', $alumni->id) }}">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">

                        {{-- Field 1: Sosmed Pribadi --}}
                        <div>
                            <label class="text-xs text-gray-500 font-medium">LinkedIn URL</label>
                            <input type="text" name="linkedin_url"
                                value="{{ $alumni->enrichment->linkedin_url ?? '' }}"
                                class="w-full border rounded px-3 py-2 text-sm mt-1"
                                placeholder="https://linkedin.com/in/...">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 font-medium">Instagram URL</label>
                            <input type="text" name="instagram_url"
                                value="{{ $alumni->enrichment->instagram_url ?? '' }}"
                                class="w-full border rounded px-3 py-2 text-sm mt-1"
                                placeholder="https://instagram.com/...">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 font-medium">Facebook URL</label>
                            <input type="text" name="facebook_url"
                                value="{{ $alumni->enrichment->facebook_url ?? '' }}"
                                class="w-full border rounded px-3 py-2 text-sm mt-1"
                                placeholder="https://facebook.com/...">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 font-medium">TikTok URL</label>
                            <input type="text" name="tiktok_url"
                                value="{{ $alumni->enrichment->tiktok_url ?? '' }}"
                                class="w-full border rounded px-3 py-2 text-sm mt-1"
                                placeholder="https://tiktok.com/@...">
                        </div>

                        {{-- Field 2 & 3: Kontak --}}
                        <div>
                            <label class="text-xs text-gray-500 font-medium">Email</label>
                            <input type="text" name="email"
                                value="{{ $alumni->enrichment->email ?? '' }}"
                                class="w-full border rounded px-3 py-2 text-sm mt-1"
                                placeholder="email@domain.com">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 font-medium">No HP</label>
                            <input type="text" name="no_hp"
                                value="{{ $alumni->enrichment->no_hp ?? '' }}"
                                class="w-full border rounded px-3 py-2 text-sm mt-1"
                                placeholder="08xxxxxxxxxx">
                        </div>

                        {{-- Field 4, 5, 6, 7: Pekerjaan --}}
                        <div>
                            <label class="text-xs text-gray-500 font-medium">Tempat Kerja</label>
                            <input type="text" name="tempat_kerja"
                                value="{{ $alumni->enrichment->tempat_kerja ?? '' }}"
                                class="w-full border rounded px-3 py-2 text-sm mt-1"
                                placeholder="Nama perusahaan/instansi">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 font-medium">Posisi/Jabatan</label>
                            <input type="text" name="posisi_jabatan"
                                value="{{ $alumni->enrichment->posisi_jabatan ?? '' }}"
                                class="w-full border rounded px-3 py-2 text-sm mt-1"
                                placeholder="Manager, Direktur, dll">
                        </div>
                        <div class="col-span-2">
                            <label class="text-xs text-gray-500 font-medium">Alamat Kerja</label>
                            <input type="text" name="alamat_kerja"
                                value="{{ $alumni->enrichment->alamat_kerja ?? '' }}"
                                class="w-full border rounded px-3 py-2 text-sm mt-1"
                                placeholder="Alamat lengkap tempat kerja">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 font-medium">Tipe Pekerjaan</label>
                            <select name="tipe_pekerjaan" class="w-full border rounded px-3 py-2 text-sm mt-1">
                                <option value="Tidak Diketahui" {{ ($alumni->enrichment->tipe_pekerjaan ?? '') == 'Tidak Diketahui' ? 'selected' : '' }}>Tidak Diketahui</option>
                                <option value="PNS" {{ ($alumni->enrichment->tipe_pekerjaan ?? '') == 'PNS' ? 'selected' : '' }}>PNS</option>
                                <option value="Swasta" {{ ($alumni->enrichment->tipe_pekerjaan ?? '') == 'Swasta' ? 'selected' : '' }}>Swasta</option>
                                <option value="Wirausaha" {{ ($alumni->enrichment->tipe_pekerjaan ?? '') == 'Wirausaha' ? 'selected' : '' }}>Wirausaha</option>
                            </select>
                        </div>

                        {{-- Field 8: Sosmed Tempat Kerja --}}
                        <div>
                            <label class="text-xs text-gray-500 font-medium">Sosmed Tempat Kerja</label>
                            <input type="text" name="sosmed_tempat_kerja"
                                value="{{ $alumni->enrichment->sosmed_tempat_kerja ?? '' }}"
                                class="w-full border rounded px-3 py-2 text-sm mt-1"
                                placeholder="LinkedIn/IG perusahaan">
                        </div>

                    </div>

                    <div class="mt-4 flex gap-2">
                        <button type="submit"
                            class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 text-sm">
                            Simpan Data
                        </button>
                        @if($alumni->enrichment && $alumni->enrichment->linkedin_url)
                            <a href="{{ $alumni->enrichment->linkedin_url }}" target="_blank"
                               class="bg-blue-100 text-blue-700 px-4 py-2 rounded text-sm hover:bg-blue-200">
                                Buka LinkedIn →
                            </a>
                        @endif
                        @if($alumni->enrichment && $alumni->enrichment->instagram_url)
                            <a href="{{ $alumni->enrichment->instagram_url }}" target="_blank"
                               class="bg-pink-100 text-pink-700 px-4 py-2 rounded text-sm hover:bg-pink-200">
                                Buka Instagram →
                            </a>
                        @endif
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>