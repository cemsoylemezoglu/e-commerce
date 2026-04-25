<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favori;
use App\Models\Urun;
use Illuminate\Support\Facades\Auth;

class FavoriController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['sayi']);
    }

    public function ekle(Request $request)
    {
        $urun_id = $request->urun_id;
        $user_id = Auth::id();

        // Ürün var mı kontrol et
        $urun = Urun::find($urun_id);
        if (!$urun) {
            return response()->json([
                'success' => false,
                'message' => 'Ürün bulunamadı'
            ]);
        }

        // Zaten favorilerde var mı kontrol et
        $mevcutFavori = Favori::where('user_id', $user_id)
                              ->where('urun_id', $urun_id)
                              ->first();

        if ($mevcutFavori) {
            return response()->json([
                'success' => false
            ]);
        }

        // Favorilere ekle
        Favori::create([
            'user_id' => $user_id,
            'urun_id' => $urun_id
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    public function cikar(Request $request)
    {
        $urun_id = $request->urun_id;
        $user_id = Auth::id();

        $favori = Favori::where('user_id', $user_id)
                        ->where('urun_id', $urun_id)
                        ->first();

        if ($favori) {
            $favori->delete();
            return response()->json([
                'success' => true
            ]);
        }

        return response()->json([
            'success' => false
        ]);
    }

    public function index()
    {
        $favoriUrunler = Auth::user()->favoriUrunler()->paginate(12);
        return view('frontend.pages.favoriler', compact('favoriUrunler'));
    }

    public function kontrol(Request $request)
    {
        $urun_id = $request->urun_id;
        $user_id = Auth::id();

        $favori = Favori::where('user_id', $user_id)
                        ->where('urun_id', $urun_id)
                        ->first();

        return response()->json([
            'success' => true,
            'favori' => $favori ? true : false
        ]);
    }

    public function sayi()
    {
        if (Auth::check()) {
            $favoriSayisi = Auth::user()->favoriUrunler()->count();
            return response()->json([
                'success' => true,
                'sayi' => $favoriSayisi
            ]);
        }
        
        return response()->json([
            'success' => false,
            'sayi' => 0
        ]);
    }
}
