@extends('layouts.app')
@section('title', 'Kontak - Nafasya')
@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-6">
        <div class="card p-4">
            <h2 class="text-center">message me</h2>
            <p class="text-center" style="color: #7A5A6A;">want to ask tentang pkl aku? send message to here!</p>
            <form>
                <input type="text" class="form-control mb-3" placeholder="Nama Kamu" style="border-radius: 15px; padding: 12px;">
                <input type="email" class="form-control mb-3" placeholder="Email Kamu" style="border-radius: 15px; padding: 12px;">
                <textarea class="form-control mb-3" rows="4" placeholder="Pesan..." style="border-radius: 15px;"></textarea>
                <button class="btn btn-pink w-100">Kirim Pesan</button>
            </form>
        </div>
    </div>
</div>
@endsection