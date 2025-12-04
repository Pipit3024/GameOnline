<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Cart;
use App\Models\Kategori;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Query produk (dengan filter search + kategori)
        $query = Produk::query()->with('kategori'); // eager load relasi kategori

        // 1. Filter pencarian (nama atau deskripsi)
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // 2. Filter kategori
        if ($kategoriId = $request->query('kategori')) {
            $query->where('kategori_id', $kategoriId);
        }

        // Ambil produk (urutkan dari yang terbaru)
        $produk = $query->latest()->get();

        // Ambil semua kategori (untuk tampilan filter)
        $kategori = Kategori::orderBy('nama')->get();

        // Ambil keranjang user yang login
        $cart = Cart::with('produk')
            ->where('user_id', auth()->id())
            ->get();

        // SweetAlert selamat datang (hanya muncul sekali setelah login)
        if (!session()->has('welcome_shown')) {
            session(['welcome' => 'Selamat datang kembali di Lentera Gamestore!']);
            session(['welcome_shown' => true]);
        }

        return view('user.dashboard', compact('produk', 'kategori', 'cart'));
    }
}
