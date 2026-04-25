<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{

    public function index()
    {
        $kategoriler = Kategori::with('ustKategori')->get();
        return view('backend.pages.kategori.index', compact('kategoriler'));
    }

    public function create()
    {
        // Sadece ana kategorileri (cat_ust = null) göster
        $anaKategoriler = Kategori::whereNull('cat_ust')->get();
        $kategori = null;
        return view('backend.pages.kategori.edit', compact('anaKategoriler', 'kategori'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'resim' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'isim' => 'required|string|min:3',
            'icerik' => 'required|string|min:5',
            'status' => 'required|in:1,0',
            'cat_ust' => 'nullable|exists:kategoris,id',
        ], [
            'resim.image' => 'Yüklenen dosya bir resim olmalıdır.',
            'resim.mimes' => 'Resim jpg, jpeg veya png formatında olmalıdır.',
            'resim.max' => 'Resim boyutu en fazla 2MB olabilir.',
            'isim.required' => 'İsim alanı zorunludur.',
            'isim.min' => 'İsim en az 3 karakter olmalıdır.',
            'icerik.required' => 'İçerik alanı zorunludur.',
            'icerik.min' => 'İçerik en az 5 karakter olmalıdır.',
            'status.required' => 'Durum alanı zorunludur.',
            'status.in' => 'Durum yalnızca aktif veya pasif olabilir.',
            'cat_ust.exists' => 'Seçilen ana kategori geçersiz.',
        ]);

        if ($request->hasFile('resim')) {
            $resim = $request->file('resim');
            $dosyaAdi = time() . '-' . Str::slug($request->isim) . '.' . $resim->getClientOriginalExtension();
            $resim->move(public_path('img/kategori'), $dosyaAdi);
            $validatedData['resim'] = $dosyaAdi;
        }

        Kategori::create($validatedData);

        return redirect()->route('panel.kategori.index')->withSuccess('Kategori başarıyla eklendi.');
    }

    public function edit(string $id)
    {
        $kategori = Kategori::findOrFail($id);

        // Sadece ana kategorileri göster
        $anaKategoriler = Kategori::whereNull('cat_ust')->get();
        
        return view('backend.pages.kategori.edit', compact('kategori', 'anaKategoriler'));
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $validatedData = $request->validate([
            'resim' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'isim' => 'required|string|min:3',
            'icerik' => 'required|string|min:5',
            'status' => 'required|in:1,0',
            'cat_ust' => 'nullable|exists:kategoris,id',
        ], [
            'resim.image' => 'Yüklenen dosya bir resim olmalıdır.',
            'resim.mimes' => 'Resim jpg, jpeg veya png formatında olmalıdır.',
            'resim.max' => 'Resim boyutu en fazla 2MB olabilir.',
            'isim.required' => 'İsim alanı zorunludur.',
            'isim.min' => 'İsim en az 3 karakter olmalıdır.',
            'icerik.required' => 'İçerik alanı zorunludur.',
            'icerik.min' => 'İçerik en az 5 karakter olmalıdır.',
            'cat_ust.exists' => 'Seçilen ana kategori geçersiz.',
        ]);

        if ($request->hasFile('resim')) {
            if ($kategori->resim && file_exists(public_path('img/kategori/' . $kategori->resim))) {
                unlink(public_path('img/kategori/' . $kategori->resim));
            }
            $resim = $request->file('resim');
            $dosyaAdi = time() . '-' . Str::slug($request->isim ?? $kategori->isim) . '.' . $resim->getClientOriginalExtension();
            $resim->move(public_path('img/kategori'), $dosyaAdi);
            $validatedData['resim'] = $dosyaAdi;
        }

        $kategori->update($validatedData);

        return redirect()->route('panel.kategori.index')->withSuccess('Kategori başarıyla güncellendi.');
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        $kategori = Kategori::findOrFail($id);

        // Alt kategorilerde ürün var mı kontrol et
        $urunSayisi = $kategori->items()->count();
        if ($urunSayisi > 0) {
            return response()->json([
                'error' => true,
                'message' => 'Bu kategoride ' . $urunSayisi . ' ürün bulunuyor. Önce ürünleri silin veya başka kategoriye taşıyın.'
            ]);
        }

        // Alt kategorileri var mı kontrol et
        $altKategoriSayisi = $kategori->altkategoriler()->count();
        if ($altKategoriSayisi > 0) {
            return response()->json([
                'error' => true,
                'message' => 'Bu kategorinin ' . $altKategoriSayisi . ' alt kategorisi var. Önce alt kategorileri silin.'
            ]);
        }

        if ($kategori->resim && file_exists(public_path('img/kategori/' . $kategori->resim))) {
            unlink(public_path('img/kategori/' . $kategori->resim));
        }

        $kategori->delete();

        return response()->json(['error' => false, 'message' => 'Kategori başarıyla silindi.']);
    }

    public function status(Request $request)
    {
        try {
            $kategori = Kategori::findOrFail($request->id);

            // Ana veya alt kategori fark etmez, tüm kategorilerde durumu güncelle
            $newStatus = ($request->statu === 'true') ? '1' : '0';
            $kategori->update(['status' => $newStatus]);

            return response()->json(['success' => true, 'status' => $newStatus]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Durum güncellenirken bir hata oluştu!'], 500);
        }
    }
}
