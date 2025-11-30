    <br> <br>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link rel="stylesheet" href="{{ asset('css/tambah.css') }}">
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
    <div class="container">
        <h1>Tambah Menu Baru</h1>

        <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label for="price">Harga</label>
                <input type="number" name="harga" class="form-control"  value="" step="1000.00" required>
            </div>
            <div class="form-group">
                <label for="stok">Stok</label>
                <input type="number" name="stok" class="form-control" min="0" max="100" value="0" step="1.00" required>
            </div>
            <div class="form-group mb-3">
                <label class="font-weight-bold">Gambar</label>
                <button class="container-btn-file">
                    Upload Gambar
                        <input type="file" class="form-control @error('gambar') is-invalid @enderror" name="gambar" accept="image/*" onchange="previewImage(event)" />
                </button>


                 <!-- Preview gambar -->
            <div class="img-preview mt-2">
                <img id="imagePreview" src="" alt="Preview Gambar" style="display:none; width: 100%; max-height: 300px; object-fit: cover; border: 1px solid #ccc; border-radius: 4px;">
            </div>

                <!-- error message untuk image -->
                @error('gambar')
                    <div class="alert alert-danger mt-2">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary mt-3">Tambah</button>
        </form>
    </div>
    <script>
        function previewImage(event) {
            const imagePreview = document.getElementById('imagePreview');
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    imagePreview.src = e.target.result; // Set preview image source to file reader result
                    imagePreview.style.display = 'block'; // Tampilkan gambar preview
                };

                reader.readAsDataURL(file); // Membaca file sebagai URL data
            } else {
                imagePreview.src = ''; // Reset src jika tidak ada file
                imagePreview.style.display = 'none'; // Sembunyikan gambar preview
            }
        }
        </script>
    </body>
    </html>
