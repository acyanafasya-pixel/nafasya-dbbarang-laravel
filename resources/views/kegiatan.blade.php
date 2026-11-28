@extends('layouts.app')
@section('title', 'Kegiatan - Nafasya')
@section('content')
<div class="text-center py-4">
    <h1 style="font-size: 40px;">Jurnal Kegiatan PKL</h1>
    <p style="color: #7A5A6A;">jurnal PKL di Mechatron Robotic School</p>
</div>

<div class="row">
    @foreach($kegiatans as $k)
        <div class="col-md-6">
            <x-card :judul="$k['judul']" :tanggal="$k['tanggal']" :deskripsi="$k['deskripsi']" />
        </div>
    @endforeach
</div>
@endsection