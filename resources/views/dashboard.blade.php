<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Selamat Datang di Dashboard Menu') }}
        </h2>
    </x-slot>

    <br><br>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="../css/ceses.css">
    <title>Document</title>
</head>
<body>
    <div class="menu-cards">
        @foreach(App\Models\Menu::all() as $menu)
        <div class="card">
            <div class="card-image">
                <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}">
            </div>
            <div class="card-content">
                <h5 class="card-title">{{ $menu->nama }}</h5>
                <p class="card-description">{{ $menu->deskripsi }}</p>
                <p class="card-price"><strong>Harga:</strong> Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                <p class="card-stock"><strong>Stok:</strong> {{ $menu->stok }}</p>
                <form action="{{ route('cart.add', $menu->id) }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <label for="jumlah-{{ $menu->id }}">Jumlah:</label>
                        <input type="number" name="jumlah" id="jumlah-{{ $menu->id }}" min="1" max="{{ $menu->stok }}" required>
                    </div>
                    <br>
                    <button type="submit" class="button">
                    <span class="button__text">Tambah ke Keranjang</span>
                    <span class="button__icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" viewBox="0 0 24 24" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" height="24" fill="none" class="svg"><line y2="19" y1="5" x2="12" x1="12"></line><line y2="12" y1="12" x2="19" x1="5"></line></svg></span>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    <br>
    @section('scripts')
    <script>
                    e.preventDefault(); // Mencegah reload halaman

                    const formData = new FormData(form);
                    const actionUrl = form.getAttribute('action');

                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', actionUrl);
                    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest'); // Tambahkan header untuk identifikasi AJAX
                    xhr.onload = function () {
                        console.log("XHR Response:", xhr.responseText); // Tambahkan log untuk melihat respons
                        if (xhr.status === 200) {
                            const response = JSON.parse(xhr.responseText);
                            if (response.success) {
                                // Redirect ke halaman baru dengan hasil pembelian
                                window.location.href = `/hasil_pembelian?menu=${encodeURIComponent(response.menu.nama)}&jumlah=${response.jumlah}&gambar=${encodeURIComponent(response.menu.gambar)}&message=${encodeURIComponent(response.message)}`;
                            } else {
                                alert('Ada kesalahan saat memproses pesanan. Silakan coba lagi.');
                            }
                        } else {
                            alert('Ada kesalahan saat memproses pesanan. Silakan coba lagi.');
                        }
                    };
                    xhr.send(formData);
    </script>
    @endsection
</body>
</html>
</x-app-layout>
