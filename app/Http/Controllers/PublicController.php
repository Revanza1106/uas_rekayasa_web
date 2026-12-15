<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_produk', 'like', "%{$q}%")
                    ->orWhere('kategori', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $produks = $query->latest()->paginate(9)->withQueryString();
        $kategoris = Produk::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');
        $totalProduk = Produk::count();
        $totalStok = Produk::sum('stok');

        return view('public.home', compact('produks', 'kategoris', 'totalProduk', 'totalStok'));
    }
}
