<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function list(Request $request)
    {
        $request->validate([
            'keyword'  => 'nullable|string',
            'sort_by'  => 'nullable|string|in:nama_produk,harga,stok',
            'sort_dir' => 'nullable|string|in:asc,desc',
            'start'    => 'required|integer|min:0',
            'limit'    => 'required|integer|min:1|max:100',
        ]);

        $keyword = $request->input('keyword');
        $sortBy  = $request->input('sort_by');
        $sortDir = $request->input('sort_dir', 'asc');
        $start   = (int) $request->input('start', 0);
        $limit   = (int) $request->input('limit', 10);

        $query = Produk::query();

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_produk', 'like', "%{$keyword}%")
                  ->orWhere('kategori', 'like', "%{$keyword}%");
            });
        }

        $count = (clone $query)->count();

        if ($sortBy) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $produk = $query->skip($start)->take($limit)->get();

        return response()->json([
            'count'  => $count,
            'produk' => $produk,
        ]);
    }
}
