@extends('layouts.app')
@section('title', 'Daftar Surat Masuk')
@section('content')
<h1>Daftar Surat Masuk</h1>
<table border="1" cellpadding="6">
    <tr>
        <th>Nomor</th>
        <th>Tanggal</th>
        <th>Pengirim</th>
        <th>Perihal</th>
        <th>Aksi</th>
    </tr>
    @forelse ($suratMasuk as $surat)
    <tr>
        <td>{{ $surat->nomor_surat }}</td>
        <td>{{ $surat->tanggal }}</td>
        <td>{{ $surat->pengirim }}</td>
        <td>{{ $surat->perihal }}</td>
        <td><a href="{{ route('surat-masuk.show', $surat->id) }}">Detail</a></td>
    </tr>
    @empty
    <tr><td colspan="5">Belum ada data.</td></tr>
    @endforelse
</table>
@endsection