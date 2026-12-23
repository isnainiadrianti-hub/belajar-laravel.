@extends('layouts.app')
@section('title', 'Tambah Surat Masuk')
@section('content')
<h1>Tambah Surat Masuk</h1>

<form action="{{ route('surat-masuk.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <p>
        <label>Nomor Surat</label><br>
        <input type="text" name="nomor_surat" value="{{ old('nomor_surat') }}">
        @error('nomor_surat') <span style="color:red">{{ $message }}</span> @enderror
    </p>
    <p>
        <label>Tanggal</label><br>
        <input type="date" name="tanggal" value="{{ old('tanggal') }}">
        @error('tanggal') <span style="color:red">{{ $message }}</span> @enderror
    </p>
    <p>
        <label>Pengirim</label><br>
        <input type="text" name="pengirim" value="{{ old('pengirim') }}">
        @error('pengirim') <span style="color:red">{{ $message }}</span> @enderror
    </p>
    <p>
        <label>Perihal</label><br>
        <input type="text" name="perihal" value="{{ old('perihal') }}">
        @error('perihal') <span style="color:red">{{ $message }}</span> @enderror
    </p>
    <p>
        <label>Keterangan</label><br>
        <textarea name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
        @error('keterangan') <span style="color:red">{{ $message }}</span> @enderror
    </p>
    <p>
        <label>Kategori</label><br>
        <select name="category_id">
            <option value="">-- Tanpa kategori --</option>
            @foreach ($categories as $kategori)
                <option value="{{ $kategori->id }}"
                    @selected(old('category_id') == $kategori->id)>
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>
        @error('category_id') <span style="color:red">{{ $message }}</span> @enderror
    </p>
    <p>
        <label>Lampiran (PDF/JPG/PNG, maks. 2 MB)</label><br>
        <input type="file" name="lampiran" accept=".pdf,.jpg,.jpeg,.png">
        @error('lampiran') <span style="color:red">{{ $message }}</span> @enderror
    </p>
    <button type="submit">Simpan</button>
    <a href="{{ route('surat-masuk.index') }}">Batal</a>
</form>
@endsection