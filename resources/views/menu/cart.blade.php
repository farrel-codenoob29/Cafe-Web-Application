<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/ceses.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
    <title>Document</title>
</head>
<style>
    /* cekot button */
.cekot {
    width: 130px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: rgb(15, 15, 15);
    border: none;
    color: white;
    font-weight: 600;
    gap: 8px;
    cursor: pointer;
    box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.103);
    position: relative;
    overflow: hidden;
    transition-duration: .3s;
  }

  .svgIcon {
    width: 16px;
  }

  .svgIcon path {
    fill: white;
  }

  .cekot::before {
    width: 130px;
    height: 130px;
    position: absolute;
    content: "";
    background-color: white;
    border-radius: 50%;
    left: -100%;
    top: 0;
    transition-duration: .3s;
    mix-blend-mode: difference;
  }

  .cekot:hover::before {
    transition-duration: .3s;
    transform: translate(100%,-50%);
    border-radius: 0;
  }

  .cekot:active {
    transform: translate(5px,5px);
    transition-duration: .3s;
  }

</style>
<body>
    <div class="container">
        <h2>Keranjang Belanja</h2>
        <table class="table">
            <thead>
                <tr>
                    <th style="text-align: center;color:white  ;">Nama Menu</th>
                    <th style="text-align: center;color:white  ;">Jumlah</th>
                    <th style="text-align: center;color:white  ;">Harga Satuan</th>
                    <th style="text-align: center;color:white  ;">Total Harga</th>
                    <th style="text-align: center;color:white  ;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if(session('cart') && count(session('cart')) > 0)
                    @foreach (session('cart') as $id => $item)
                        <tr>
                            <td style="text-align: center">
                                {{ isset($item['menu_nama']) ? $item['menu_nama'] : 'Nama Tidak Tersedia' }}
                            </td>
                            <td style="text-align: center">{{ isset($item['jumlah']) ? $item['jumlah'] : 'Jumlah Tidak Tersedia' }}</td>
                            <td style="text-align: center">Rp {{ isset($item['harga']) ? number_format($item['harga'], 0, ',', '.') : 'Harga Tidak Tersedia' }}</td>
                            <td style="text-align: center">Rp {{ isset($item['jumlah']) && isset($item['harga']) ? number_format($item['jumlah'] * $item['harga'], 0, ',', '.') : 'Total Tidak Tersedia' }}</td>
                            <td style="text-align: center">
                                <a href="{{ route('cart.remove', $id) }}" class="btn btn-danger btn-sm">Batalkan</a>
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="3"><strong>Total Harga:</strong></td>
                        <td style="text-align: center"><strong>Rp {{ number_format(session('total_harga'), 0, ',', '.') }}</strong></td>
                    </tr>
                @else
                    <tr>
                        <td colspan="4">Keranjang Anda kosong!</td>
                    </tr>
                @endif
            </tbody>

        </table>
        <a href="{{ route('checkout') }}" class="btn btn-success">Check Out</a>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali ke Dashboard Menu</a>
    </div>
</body>
</html>


