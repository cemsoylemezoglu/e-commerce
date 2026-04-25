<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Urun;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Urun::with('kategori')->get();
        return view('backend.pages.product.index', compact('products'));
    }

    public function create()
    {
        $kategoriler = Kategori::all();
        return view('backend.pages.product.edit', compact('kategoriler'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'resim' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'isim' => 'required|string|min:3',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'kisa_yazi' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'beden' => 'nullable|string|max:50',
            'renk' => 'nullable|string|max:50',
            'adet' => 'nullable|integer|min:0',
            'status' => 'required|in:0,1',
            'icerik' => 'required|string|min:5',
        ]);

        if ($request->hasFile('resim')) {
            $image = $request->file('resim');
            $filename = time() . '-' . Str::slug($validated['isim']) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('img/urunler'), $filename);
            $validated['resim'] = $filename;
        }

        $validated['slug'] = Str::slug($validated['isim']);

        Urun::create($validated);

        return redirect()->route('panel.product.index')->with('success', 'Ürün başarıyla eklendi.');
    }

    public function edit($id)
    {
        $product = Urun::findOrFail($id);
        $kategoriler = Kategori::all();
        return view('backend.pages.product.edit', compact('product', 'kategoriler'));
    }

    public function update(Request $request, $id)
    {
        $product = Urun::findOrFail($id);

        $validated = $request->validate([
            'resim' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'isim' => 'required|string|min:3',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'kisa_yazi' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'beden' => 'nullable|string|max:50',
            'renk' => 'nullable|string|max:50',
            'adet' => 'nullable|integer|min:0',
            'status' => 'required|in:0,1',
            'icerik' => 'required|string|min:5',
        ]);

        if ($request->hasFile('resim')) {
            if ($product->resim && file_exists(public_path('img/urunler/' . $product->resim))) {
                unlink(public_path('img/urunler/' . $product->resim));
            }
            $image = $request->file('resim');
            $filename = time() . '-' . Str::slug($validated['isim']) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('img/urunler'), $filename);
            $validated['resim'] = $filename;
        }

        $validated['slug'] = Str::slug($validated['isim']);

        $product->update($validated);

        return redirect()->route('panel.product.index')->with('success', 'Ürün başarıyla güncellendi.');
    }

    public function destroy(Request $request)
    {
        $product = Urun::findOrFail($request->id);

        if ($product->resim && file_exists(public_path('img/urunler/' . $product->resim))) {
            unlink(public_path('img/urunler/' . $product->resim));
        }

        $product->delete();

        return response()->json(['error' => false, 'message' => 'Ürün başarıyla silindi.']);
    }

    public function status(Request $request)
    {
        try {
            $newStatus = $request->statu == 1 ? '1' : '0';
            Urun::where('id', $request->id)->update(['status' => $newStatus]);

            return response()->json(['success' => true, 'status' => $newStatus]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Durum güncellenirken bir hata oluştu!'], 500);
        }
    }
}
