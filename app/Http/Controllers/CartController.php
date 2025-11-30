<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Auth;
use Illuminate\Http\Request;
use App\Models\Menu;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', auth()->id())->with('menu')->get();
        return view('menu.index', compact('cartItems'));
    }


    public function cart()
    {
        $userId = Auth::id(); // Mendapatkan ID pengguna yang sedang login
        $cartItems = Cart::where('user_id', $userId)->with('menu')->get(); // Pastikan 'menu' dimuat

        return view('menu.cart', compact('cartItems'));
    }

    // Menambahkan item ke keranjang


    public function checkout(Request $request)
{
    // Ambil data keranjang dan total harga dari session
    $cart = session()->get('cart', []);
    $total = session()->get('total_harga', 0);  // Pastikan ini mengambil nilai yang benar

    // Cek apakah cart kosong
    if (empty($cart)) {
        return redirect()->route('menu.index')->with('error', 'Keranjang Anda kosong!');
    }

    // Simpan informasi keranjang ke session 'order' dan total harga untuk ditampilkan di struk
    session()->flash('order', $cart);  // Gunakan flash untuk memastikan data hanya tersedia pada redirect
    session()->flash('total_harga', $total);  // Gunakan flash untuk total harga

    // Update stok menu yang dibeli
    foreach ($cart as $item) {
        $menu = Menu::findOrFail($item['menu_id']);
        $menu->stok -= $item['jumlah'];
        $menu->save();
    }

    // Kosongkan keranjang setelah checkout
    session()->forget(['cart']);

    // Redirect ke halaman hasil pembelian dengan pesan sukses
    return redirect()->route('hasil_pembelian')->with('success', 'Pembelian berhasil!');
}


public function addToCart(Request $request, $id)
{
    $menu = Menu::findOrFail($id);

    // Validasi jumlah yang dipesan
    $request->validate([
        'jumlah' => 'required|integer|min:1|max:' . $menu->stok,
    ]);

    // Ambil data keranjang yang ada di session, jika tidak ada maka buat array baru
    $cart = session()->get('cart', []);
    $total = session()->get('total_harga', 0);

    // Jika menu sudah ada di keranjang, tambahkan jumlahnya
    if (isset($cart[$id])) {
        $cart[$id]['jumlah'] += $request->jumlah;
    } else {
        // Jika menu belum ada di keranjang, tambahkan menu baru
        $cart[$id] = [
            'menu_id' => $menu->id,
            'menu_nama' => $menu->nama,
            'jumlah' => $request->jumlah,
            'harga' => $menu->harga,
            'gambar' => $menu->gambar
        ];
    }

    // Hitung total harga
    $total += $request->jumlah * $menu->harga;

    // Simpan data ke session
    session()->put('cart', $cart);
    session()->put('total_harga', $total);  // Pastikan total harga disimpan
    session()->save();  // Simpan session secara eksplisit

    return redirect()->route('menu.cart')->with('success', 'Menu berhasil ditambahkan ke keranjang!');
}


public function removeItem($id)
{
    // Ambil data keranjang dari session
    $cart = session('cart', []);

    // Cek apakah item ada di dalam keranjang
    if (isset($cart[$id])) {
        // Hapus item dari keranjang
        unset($cart[$id]);
        // Update session cart
        session()->put('cart', $cart);
    }

    // Hitung ulang total harga setelah penghapusan
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['jumlah'] * $item['harga'];
    }

    // Simpan total harga baru ke session
    session()->put('total_harga', $total);

    // Redirect kembali ke halaman cart dengan pesan sukses
    return redirect()->route('menu.cart')->with('success', 'Item berhasil dihapus dari keranjang!');
}


}
