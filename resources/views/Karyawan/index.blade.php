@extends('layouts.main')

@section('content')
<div class="px-6 py-6">

    <h2 class="text-2xl font-semibold mb-4">Data Karyawan</h2>

    <!-- SEARCH -->
    <form method="GET" class="mb-4 flex gap-2">
        <input 
            type="text" 
            name="search" 
            value="{{ request('search') }}"
            placeholder="Cari nama / divisi..."
            class="border px-3 py-2 rounded w-64"
        >
        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Cari
        </button>
    </form>

    <!-- BUTTON TAMBAH -->
    <a href="{{ route('karyawan.create') }}"
       class="bg-red-500 text-white px-4 py-2 rounded flex items-center gap-2 hover:bg-green-600 w-fit mb-4">
        <i class="fa fa-plus"></i> Tambah Karyawan
    </a>

    <!-- CARD -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        @forelse ($karyawan as $k)
            <div class="bg-white p-4 rounded-xl shadow hover:shadow-lg transition">
                
                <h3 class="text-lg font-bold">
                    {{ $k->nama }}
                </h3>

                <p class="text-sm text-gray-600">
                    Email: {{ $k->email }}
                </p>

                <p class="text-sm text-gray-600">
                    Jabatan: {{ $k->jabatan->nama_jabatan ?? '-' }}
                </p>

                <p class="text-sm text-gray-600">
                    Divisi: {{ $k->divisi->nama_divisi ?? '-' }}
                </p>

                <div class="mt-3 flex gap-2">
                    
                    <!-- EDIT -->
                    <a href="{{ route('karyawan.edit', $k->id) }}"
                       class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                        Edit
                    </a>

                    <!-- DELETE -->
                    <form action="{{ route('karyawan.destroy', $k->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                            Hapus
                        </button>
                    </form>

                </div>

            </div>

        @empty
            <p class="text-purple-500 mt-4">Data tidak ditemukan 😢</p>
        @endforelse

    </div>

</div>
@endsection