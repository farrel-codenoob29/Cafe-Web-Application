<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<style>
    /* CSS untuk Tampilan Minimalis dan Elegan */
body {
    font-family: Arial, sans-serif;
    background-color: #f8f9fa;
    color: #333;
    margin: 0;
    padding: 0;
}

.container {
    max-width: 600px;
    margin: 20px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

h2 {
    font-size: 24px;
    margin-bottom: 20px;
    color: #333;
    text-align: center;
}

.alert {
    background-color: #e9f7ef;
    border: 1px solid #c3e6cb;
    border-radius: 4px;
    padding: 15px;
    color: #155724;
    margin-bottom: 20px;
}

.alert p {
    margin: 0;
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

.table th,
.table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.table th {
    background-color: #f1f1f1;
    font-weight: bold;
    color: #333;
}

.table tr:hover {
    background-color: #f9f9f9;
}

.btn {
    display: inline-block;
    padding: 10px 15px;
    font-size: 14px;
    color: #fff;
    text-align: center;
    border-radius: 4px;
    text-decoration: none;
    transition: background-color 0.3s;
}

.btn-primary {
    background-color: #007bff;
    border: none;
}

.btn-primary:hover {
    background-color: #0056b3;
}

</style>
<body>
    <div class="container">
        <h2>Struk Pembelian</h2>
        <div class="alert alert-success">
            <p><strong>Status:</strong> {{ session('success') }}</p>

            @if(session('order'))
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Menu</th>
                            <th style="text-align: center">Jumlah</th>
                            <th style="text-align: center">Harga Satuan</th>
                            <th>Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (session('order') as $id => $item)
                            <tr>
                                <td>{{ $item['menu_nama'] }}</td>
                                <td style="text-align: center">{{ $item['jumlah'] }}</td>
                                <td style="text-align: center">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item['jumlah'] * $item['harga'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="3"><strong>Total:</strong></td>
                            <td><strong>Rp {{ number_format(session('total_harga'), 0, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            @else
                <p>Keranjang Anda kosong.</p>
            @endif
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali ke Dashboard Menu</a>
    </div>
</body>
</html>


