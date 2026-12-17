<?php

namespace App\Http\Controllers;

use App\Models\Cicek;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CicekKontrolcu extends Controller
{
    private function applyFilters($query, Request $request)
    {
        if ($request->filled('q')) {
            $term = trim($request->q);
            $query->where(function ($sub) use ($term) {
                $sub->where('ad', 'like', '%' . $term . '%')
                    ->orWhere('aciklama', 'like', '%' . $term . '%');
            });
        }

        switch ($request->get('sort')) {
            case 'price_asc':
                $query->orderBy('fiyat', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('fiyat', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('ad', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        return $query;
    }

    /**
     * Ana Sayfayı ve Çiçek Listesini gösterir.
     */
    public function index(Request $request)
    {
        $query = Cicek::where('aktif_mi', true)->with('kategori');
        $products = $this->applyFilters($query, $request)->paginate(12)->withQueryString();

        $userFavorites = [];
        if (Auth::check()) {
            $userFavorites = Auth::user()->favorites()->pluck('cicekler.id')->toArray();
        }

        return view('anasayfa', compact('products', 'userFavorites'));
    }

    /**
     * Ürün detay sayfasını gösterir.
     */
    public function show($slug)
    {
        $product = Cicek::where('slug', $slug)->where('aktif_mi', true)->firstOrFail();

        $isFavorite = false;
        if (Auth::check()) {
            $isFavorite = Auth::user()->favorites()->where('cicekler.id', $product->id)->exists();
        }

        return view('urun-detay', compact('product', 'isFavorite'));
    }

    /**
     * Kategoriye göre ürünleri listeler.
     */
    public function category(Request $request, $slug)
    {
        $category = Kategori::where('slug', $slug)->firstOrFail();
        $query = Cicek::where('kategori_id', $category->id)->where('aktif_mi', true);
        $products = $this->applyFilters($query, $request)->paginate(12)->withQueryString();

        $userFavorites = [];
        if (Auth::check()) {
            $userFavorites = Auth::user()->favorites()->pluck('cicekler.id')->toArray();
        }

        return view('kategori', compact('products', 'category', 'userFavorites'));
    }
}
