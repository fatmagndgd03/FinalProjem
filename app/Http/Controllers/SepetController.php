<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cicek;

class SepetController extends Controller
{
    // Sepet Görüntüle
    public function index()
    {
        $sepet = session()->get('sepet', []);
        $toplamFiyat = 0;

        foreach ($sepet as $urun) {
            $toplamFiyat += $urun['fiyat'] * $urun['adet'];
        }

        return view('sepet', compact('sepet', 'toplamFiyat'));
    }

    // Sepete Ekle
    public function add(Request $request)
    {
        $id = $request->id;
        $urun = Cicek::where('aktif_mi', true)->findOrFail($id);

        if ($urun->stok <= 0) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Bu ürün stokta kalmamıştır.'], 422);
            }
            return redirect()->back()->with('error', 'Bu ürün stokta kalmamıştır.');
        }

        $sepet = session()->get('sepet', []);
        $mevcutAdet = isset($sepet[$id]) ? (int) $sepet[$id]['adet'] : 0;

        if ($mevcutAdet + 1 > $urun->stok) {
            $msg = 'Bu üründen en fazla ' . $urun->stok . ' adet ekleyebilirsiniz.';
            if ($request->ajax()) {
                return response()->json(['error' => $msg], 422);
            }
            return redirect()->back()->with('error', $msg);
        }

        if (isset($sepet[$id])) {
            $sepet[$id]['adet'] = $mevcutAdet + 1;
            $sepet[$id]['slug'] = $urun->slug;
            $sepet[$id]['fiyat'] = $urun->fiyat;
            $sepet[$id]['fotograf'] = $urun->fotograf_yolu;
        } else {
            $sepet[$id] = [
                'ad' => $urun->ad,
                'slug' => $urun->slug,
                'adet' => 1,
                'fiyat' => $urun->fiyat,
                'fotograf' => $urun->fotograf_yolu,
            ];
        }

        session()->put('sepet', $sepet);

        if ($request->ajax()) {
            return response()->json([
                'success' => 'Ürün sepete eklendi!',
                'cartCount' => count($sepet),
            ]);
        }

        return redirect()->back()->with('success', 'Ürün sepete eklendi!');
    }

    // Ürün Adedi Güncelle
    public function update(Request $request)
    {
        $id = $request->id;
        $adet = (int) $request->adet;

        if ($id && $adet >= 1) {
            $sepet = session()->get('sepet', []);
            if (isset($sepet[$id])) {
                $urun = Cicek::find($id);
                if (!$urun || $urun->stok <= 0) {
                    unset($sepet[$id]);
                    session()->put('sepet', $sepet);
                    return redirect()->route('sepet.index')->with('error', 'Ürün stokta kalmadığı için sepetten çıkarıldı.');
                }

                if ($adet > $urun->stok) {
                    $sepet[$id]['adet'] = $urun->stok;
                    session()->put('sepet', $sepet);
                    return redirect()->route('sepet.index')->with('error', 'Stokta en fazla ' . $urun->stok . ' adet bulunuyor. Adet güncellendi.');
                }

                $sepet[$id]['adet'] = min($adet, 99);
                $sepet[$id]['slug'] = $urun->slug;
                session()->put('sepet', $sepet);
                session()->flash('success', 'Sepet güncellendi');
            }
        }

        return redirect()->route('sepet.index');
    }

    // Sepetten Sil
    public function remove(Request $request)
    {
        if ($request->id) {
            $sepet = session()->get('sepet', []);
            if (isset($sepet[$request->id])) {
                unset($sepet[$request->id]);
                session()->put('sepet', $sepet);
            }
            session()->flash('success', 'Ürün sepetten silindi');
        }
        return redirect()->route('sepet.index');
    }
}
