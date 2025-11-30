<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // Menampilkan daftar menu
    public function index()
    {
        $menus = Menu::all();
        $title = 'Delete User!';
        $text = "Are you sure you want to delete?";
        confirmDelete($title, $text);
 // Ambil semua data menu dari database
        return view('menu.index', compact('menus')); // Kirim data menu ke view
    }

    // Menampilkan form untuk menambah menu
    public function create()
    {
        return view('menu.create'); // Tampilkan view untuk menambah menu
    }

    // Menyimpan data menu baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $menuData = $request->all(); // Ambil semua data dari request

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('images', 'public'); // Simpan gambar
            $menuData['gambar'] = $path; // Tambahkan path gambar ke data menu
        }

        Menu::create($menuData); // Simpan data menu ke database

        return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan.'); // Redirect dengan pesan sukses
    }

    // Menampilkan form untuk mengedit menu
    public function edit($id)
    {
        $menu = Menu::findOrFail($id); // Ambil data menu berdasarkan ID
        return view('menu.edit', compact('menu')); // Kirim data menu ke view
    }

    // Memperbarui data menu
    public function update(Request $request, Menu $menu)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'harga' => 'required|numeric',
        'stok' => 'required|numeric|min:0',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $menuData = $request->except('gambar');

    if ($request->hasFile('gambar')) {
        // Hapus gambar lama jika ada
        if ($menu->gambar) {
            Storage::disk('public')->delete($menu->gambar);
        }

        $image = $request->file('gambar');
        $filename = time() . '.' . $image->getClientOriginalExtension();
        $path = storage_path('app/public/images/' . $filename); // Path untuk menyimpan gambar

        // Ubah ukuran gambar
        list($width, $height) = getimagesize($image); // Dapatkan dimensi gambar asli
        $newWidth = 135; // Lebar baru
        $newHeight = 135; // Tinggi baru

        // Buat gambar baru dengan ukuran yang ditentukan
        $src = imagecreatefromjpeg($image); // Buat gambar dari file JPEG
        if ($image->getClientOriginalExtension() == 'png') {
            $src = imagecreatefrompng($image);
        } elseif ($image->getClientOriginalExtension() == 'gif') {
            $src = imagecreatefromgif($image);
        }

        $dst = imagecreatetruecolor($newWidth, $newHeight); // Gambar dengan ukuran baru

        // Resize gambar
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        // Simpan gambar yang sudah diubah ukurannya
        imagejpeg($dst, $path); // Simpan sebagai JPEG
        imagedestroy($src); // Hapus gambar sumber dari memori
        imagedestroy($dst); // Hapus gambar yang sudah diubah ukuran dari memori

        $menuData['gambar'] = 'images/' . $filename; // Simpan path ke database
    }

    $menu->update($menuData);

    return redirect()->route('menu.index')->with('success', 'Menu berhasil diupdate.');
}

    // Menghapus data menu
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id); // Ambil data menu berdasarkan ID
        // Hapus gambar dari storage jika ada
        if ($menu->gambar) {
            Storage::disk('public')->delete($menu->gambar); // Hapus gambar dari storage
        }
        $menu->delete(); // Hapus data menu dari database

        return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus.'); // Redirect dengan pesan sukses
    }

    public function order(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        // Validasi jumlah
        $request->validate([
            'jumlah' => 'required|integer|min:1|max:' . $menu->stok,
        ]);

        // Kurangi stok
        $menu->stok -= $request->jumlah;
        $menu->save(); // Simpan perubahan stok

        // Simpan informasi ke dalam sesi
        session()->flash('success', 'Pembelian berhasil!');
        session()->flash('menu', $menu->nama);
        session()->flash('jumlah', $request->jumlah);
        session()->flash('harga', $menu->harga);
        session()->flash('total', $menu->harga * $request->jumlah);
        session()->flash('gambar', $menu->gambar); // Simpan gambar

        // Redirect ke halaman struk
        return redirect()->route('hasil_pembelian');
    }

}
