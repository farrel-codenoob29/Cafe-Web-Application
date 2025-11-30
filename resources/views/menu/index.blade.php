<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Menu') }}
        </h2>
    </x-slot>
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
    <div class="container">
        <h1>Menu List</h1>
        <button type="button" class="tambah_tombol">
            <span class="tambah__teks">Tambah Menu</span>
            <a href="{{ route('menu.create') }}" style="text-align: center;"><span class="tambah__icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" viewBox="0 0 24 24" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" height="24" fill="none" class="svg_tambah"><line y2="19" y1="5" x2="12" x1="12"></line><line y2="12" y1="12" x2="19" x1="5"></line></svg></span></a>
        </button>

        <table class="table mt-4">
            <thead>
                <tr>
                    <th style="text-align: center">Nama</th>
                    <th style="text-align: center">Deskripsi</th>
                    <th style="text-align: center">Harga</th>
                    <th style="text-align: center">Stok</th>
                    <th style="text-align: center">Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($menus as $menu)
                    <tr>
                        <td style="text-align: center;">{{ $menu->nama}}</td>
                        <td style="text-align: center;">{{ $menu->deskripsi }}</td>
                        <td style="text-align: center;">Rp{{ $menu->harga }}</td>
                        <td style="text-align: center;">{{ $menu->stok }}</td>
                        <td>
                            @if($menu->gambar)
                            <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}" class="img-fluid">
                            @endif
                        </td>
                        <td>
                            <button class="Btn"> Edit

                                <a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-warning btn-sm" style="text-align: center;"><svg class="svg" viewBox="0 0 512 512">
                                  <path d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1v32c0 8.8 7.2 16 16 16h32zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z"></path></svg></a>
                              </button>
                              <br>
                            <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                  <button class="nonselect" type="submit" onclick="return confirm('Yakin?')"><span class="text">Hapus</span><span class="icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M24 20.188l-8.315-8.209 8.2-8.282-3.697-3.697-8.212 8.318-8.31-8.203-3.666 3.666 8.321 8.24-8.206 8.313 3.666 3.666 8.237-8.318 8.285 8.203z"></path></svg></span></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
</x-app-layout>
