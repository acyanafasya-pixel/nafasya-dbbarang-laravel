@extends('layouts.app')
@section('title', 'Beranda - Nafasya')
@section('content')
<div class="text-center py-5">
    <span style="background: #FFE5EC; color: #FF5D8F; padding: 8px 20px; border-radius: 30px; font-size: 13px; font-weight: 600;">LAPORAN PKL XI PPLG </span>
    <h1 class="mt-4" style="font-size: 52px; line-height: 1.1;">hai everyone, aku <span style="color: #FF5D8F;">nafasya</span><br>PKL mechatron robotic school</h1>
    <a href="{{ route('kegiatan') }}" class="btn btn-pink mt-3">lihat kegiatan</a>
</div>
@endsection