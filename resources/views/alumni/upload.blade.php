<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Upload Data Alumni
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        {{ $errors->first() }}
                    </div>
                @endif

                <p class="mb-4 text-gray-600">
                    Upload file Excel alumni (.xlsx / .xls). Pastikan kolom header:
                    <strong>nama_lengkap, nim, angkatan, program_studi, fakultas</strong>
                </p>

                <form method="POST" action="{{ route('alumni.upload.post') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <input type="file" name="file" accept=".xlsx,.xls,.csv"
                               class="block w-full border border-gray-300 rounded px-3 py-2">
                    </div>
                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                        Upload & Import
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>