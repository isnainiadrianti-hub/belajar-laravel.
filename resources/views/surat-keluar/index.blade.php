@extends('layouts.app')
@section('title', 'Daftar Surat Keluar')
@section('content')
<h1>Daftar Surat Keluar</h1>
<table border="1" cellpadding="6">
    <tr>
        <th>Nomor</th>
        <th>Tanggal</th>
        <th>Tujuan</th>
        <th>Perihal</th>
        <th>Aksi</th>
    </tr>
    @forelse ($suratKeluar as $surat)
    <tr>
        <td>{{ $surat->nomor_surat }}</td>
        <td>{{ $surat->tanggal }}</td>
        <td>{{ $surat->tujuan }}</td>
        <td>{{ $surat->perihal }}</td>
        <td><a href="{{ route('surat-keluar.show', $surat->id) }}">Detail</a></td>
    </tr>
    @empty
    <tr><td colspan="5">Belum ada data.</td></tr>
    @endforelse
</table>
@endsection