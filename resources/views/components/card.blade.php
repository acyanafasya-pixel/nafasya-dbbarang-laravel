@props(['judul', 'tanggal', 'deskripsi'])

<div class="card mb-4 overflow-hidden">
    <div style="height: 6px;"></div>
    <div class="card-body p-4">
        <span style="background: #FFE5EC; color: #FF5D8F; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold;">{{ $tanggal }}</span>
        <h5 class="card-title mt-3" style="font-family: 'Playfair Display', serif; font-size: 22px; color: #4A2C3A;">{{ $judul }}</h5>
        <p class="card-text" style="color: #7A5A6A; font-size: 14.5px;">{{ $deskripsi }}</p>
    </div>
</div>