<br> <br>
   <!DOCTYPE html>
   <html lang="en">
   <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/edit.css') }}">
    <title>Document</title>
   </head>
   <style>
    .container-btn-file {
    display: flex;
    position: relative;
    justify-content: center;
    align-items: center;
    background-color: #22526b;
    color: #fff;
    border-style: none;
    padding: 1em 2em;
    border-radius: 0.5em;
    overflow: hidden;
    z-index: 1;
    box-shadow: 4px 8px 10px -3px rgba(0, 0, 0, 0.356);
    transition: all 250ms;
  }
  .container-btn-file input[type="file"] {
    position: absolute;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
  }
  .container-btn-file::before {
    content: "";
    position: absolute;
    height: 100%;
    width: 0;
    border-radius: 0.5em;
    background-color: #233e68;
    z-index: -1;
    transition: all 350ms;
  }
  .container-btn-file:hover::before {
    width: 100%;
  }
    </style>
   <body>
    <!-- resources/views/menus/edit.blade.php -->
    <div class="container">
        <h1>Edit Menu</h1>

        <form action="{{ route('menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ $menu->nama }}" required>
            </div>
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ $menu->deskripsi }}</textarea>
            </div>
            <div class="form-group">
                <label for="harga">Harga</label>
                <input type="number" name="harga" class="form-control" step="1000.00" value="{{ $menu->harga }}" required>
            </div>
            <div class="form-group">
                <label for="stok">Stok</label>
                <input type="number" name="stok" class="form-control" step="1.00" value="{{ $menu->stok }}" required>
            </div>
            <div class="form-group">
                <label for="gambar">Gambar</label>
                @if($menu->gambar)
                    <div>
                        <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}" style="width: 50px;height:50px;">
                    </div>
                @endif
                <button class="container-btn-file">
                    Upload Gambar
                        <input type="file" class="form-control @error('gambar') is-invalid @enderror" name="gambar" accept="image/*" onchange="previewImage(event)" />
                </button>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Edit</button>
        </form>
    </div>
   </body>
   </html>
