<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hakkimizda;
use App\Models\Kategori;
use App\Models\Urun;



class SayfaControlu extends Controller
{

public function hakkimizdafonks(){
 $hakkimiz=Hakkimizda::where('id','1')->first();

 return view('frontend.pages.hakkimizda',compact('hakkimiz'));

}


public function iletisimfonks(){

return view('frontend.pages.iletisim');

}


public function urunlerimizfonks(Request $request,$slug=null){
$category= request()->segment(1) ?? null;

    $bedens = !empty($request->beden) ? explode(',', $request->beden) : null;
    $renks = !empty($request->renk) ? explode(',',$request->renk) : null;
    $startprice=$request->min ?? null;
    $endprice=$request->max ?? null;
    $order=$request->order ?? 'id';
    $sort=$request->sort ?? 'desc';

    $urunler = Urun::where('status','1')->select(['id','isim','slug','beden','renk','price','kategori_id','resim'])
    ->where(function($q) use ($bedens,$renks,$startprice,$endprice){
        if(!empty($bedens)){
       $q->whereIn('beden',$bedens);
        }
        if(!empty($renks)){
       $q->whereIn('renk',$renks);
        }

    if ($startprice !== null && $endprice !== null) {
        $q->where('price', '>=', $startprice);
        $q->where('price', '<=', $endprice);
    }

    })->with('kategori:id,isim,slug,cat_ust')
    ->whereHas('kategori', function($q) use ($category,$slug){
        // Ana kategori kontrolü (erkek, kadın, çocuk)
        if(!empty($category) && in_array($category, ['erkek', 'kadin', 'cocuk'])){
            $anaKategori = Kategori::where('slug', $category)->first();
            if($anaKategori){
                if(!empty($slug)){
                    // Alt kategori kontrolü - slug ile kategori bul
                    $altKategori = Kategori::where('slug', $slug)->first();
                    if($altKategori){
                        $q->where('kategori_id', $altKategori->id);
                    }
                } else {
                    // Ana kategoriye ait tüm ürünler (ana kategori + alt kategoriler)
                    $q->where(function($subQ) use ($anaKategori){
                        $subQ->where('kategori_id', $anaKategori->id)
                              ->orWhereIn('kategori_id', Kategori::where('cat_ust', $anaKategori->id)->pluck('id'));
                    });
                }
            }
        } elseif(!empty($slug)){
            // Sadece slug varsa o kategoriye ait ürünler
            $kategori = Kategori::where('slug', $slug)->first();
            if($kategori){
                $q->where('kategori_id', $kategori->id);
            }
        }
        return $q;
    })->orderBy($order,$sort)->paginate(21);

if($request->ajax()){
 $view=view('frontend.ajax.productList',compact('urunler'))->render();
return response(['data'=> $view,'paginate'=>(string) $urunler->withQueryString()->links('pagination::bootstrap-4')]);
}

// Sadece dolu bedenleri getir
$bedenlisteleme = Urun::where('status','1')
    ->whereNotNull('beden')
    ->where('beden', '!=', '')
    ->groupBy('beden')
    ->pluck('beden')
    ->toArray();

// Sadece dolu renkleri getir
$renkler = Urun::where('status','1')
    ->whereNotNull('renk')
    ->where('renk', '!=', '')
    ->groupBy('renk')
    ->pluck('renk')
    ->toArray();

$maxprice = Urun::max('price');



$anakategoriler = Kategori::where('status', '1')->where('cat_ust',null)->get();

// Her ana kategori için toplam ürün sayısını hesapla (ana kategori + alt kategoriler)
foreach($anakategoriler as $kategori) {
    $toplamUrun = Urun::where('status', '1')
        ->whereHas('kategori', function($q) use ($kategori) {
            $q->where('id', $kategori->id)
              ->orWhere('cat_ust', $kategori->id);
        })->count();
    
    $kategori->items_count = $toplamUrun;
}

// Sadece ürünü olan kategorileri filtrele
$anakategoriler = $anakategoriler->filter(function($kategori) {
    return $kategori->items_count > 0;
});
return view('frontend.pages.urunlerimiz',compact('urunler','anakategoriler','maxprice','bedenlisteleme','renkler'));

}


public function urundetayfonks($slug){

$urunler= Urun::where('slug',$slug)->where('status','1')->firstOrFail();
$urunlerim= Urun::where('id','!=',$urunler->id)
->where('kategori_id',$urunler->kategori_id)
->where('status','1')
->limit(6)
->get();
return view('frontend.pages.urundetay',compact('urunler','urunlerim'));

}




public function indirimurunfonks(){

 return view('frontend.pages.urunlerimiz');

}





}
