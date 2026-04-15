@extends('layouts.main')

@section('content')
    <div class="px-3 py-4">
        <h2 class="text-2xl font-semibold">Edit Data Karyawan</h2>
    </div>
    
    <div class="px-3 pb-3">
        <a href="{{ route('karyawan') }}" class="text-lg text-blue-600 font-base">Kembali</a>
    </div>

    <form action="{{ route('karyawan.update', ['id' => $karyawan->id ])}}" method="POST" class="mx-auto p-6">
        @csrf
        <input name="_method" type="hidden" value="PUT">

        @if ($errors->any())
            <div class="mb-4 text-sm text-red-600">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-5">
            <label for="nama" class="block text-sm font-medium text-slate-700 mb-2">Nama</label>
            <input type="text" name="nama" id="nama" placeholder="Masukkan nama karyawan" class="w-full px-4 py-2 border border-blue-300 rounded-md" required
                   value="{{ old('nama', $karyawan->nama) }}">
        </div>

        <div class="mb-5">
            <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email</label>
            <input type="email" name="email" id="email" placeholder="Masukkan email karyawan" class="w-full px-4 py-2 border border-blue-300 rounded-md" required
                   value="{{ old('email', $karyawan->email) }}">
        </div>

        <div class="mb-5">
            <label for="jabatan_id" class="block text-sm font-medium text-slate-700 mb-2">Jabatan</label>
            <select name="jabatan_id" id="jabatan_id" class="w-full px-4 py-2 border border-blue-300 rounded-md" required>
                <option value="">Pilih Jabatan</option>
                @foreach ($jabatan as $item)
                    <option value="{{ $item->id }}" {{ old('jabatan_id', $karyawan->jabatan_id) == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_jabatan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-6 mt-2">
            <label for="divisi_id" class="block text-sm font-medium text-slate-700 mb-2">Divisi</label>
            <select name="divisi_id" id="divisi_id" class="w-full px-4 py-2 border border-blue-300 rounded-md" required>
                <option value="">Pilih Divisi</option>
                @foreach ($divisi as $item)
                    <option value="{{ $item->id }}" {{ old('divisi_id', $karyawan->divisi_id) == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_divisi }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md cursor-pointer">
            Edit Karyawan
        </button>
    </form>
@endsection