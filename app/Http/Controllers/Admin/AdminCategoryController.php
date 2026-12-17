<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $categories = Kategori::withCount('cicekler')->orderBy('ad')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ad' => ['required', 'string', 'max:100', 'unique:kategoriler,ad'],
            'aciklama' => ['nullable', 'string', 'max:500'],
        ], [
            'ad.required' => 'Kategori adı zorunludur.',
            'ad.unique' => 'Bu isimde bir kategori zaten var.',
        ]);

        $baseSlug = Str::slug($validated['ad']) ?: 'kategori';
        $slug = $baseSlug;
        $i = 1;
        while (Kategori::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        Kategori::create([
            'ad' => trim($validated['ad']),
            'slug' => $slug,
            'aciklama' => $validated['aciklama'] ?? null,
        ]);

        return back()->with('success', 'Kategori başarıyla eklendi.');
    }

    public function update(Request $request, Kategori $category)
    {
        $validated = $request->validate([
            'ad' => ['required', 'string', 'max:100', 'unique:kategoriler,ad,' . $category->id],
            'aciklama' => ['nullable', 'string', 'max:500'],
        ], [
            'ad.required' => 'Kategori adı zorunludur.',
            'ad.unique' => 'Bu isimde başka bir kategori var.',
        ]);

        $category->update([
            'ad' => trim($validated['ad']),
            'aciklama' => $validated['aciklama'] ?? null,
        ]);

        return back()->with('success', 'Kategori güncellendi.');
    }

    public function destroy(Kategori $category)
    {
        if ($category->cicekler()->count() > 0) {
            return back()->with('error', 'Bu kategoriye bağlı ürünler bulunduğu için silinemez.');
        }

        $category->delete();

        return back()->with('success', 'Kategori silindi.');
    }
}
