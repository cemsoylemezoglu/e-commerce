<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Urun;


class KartController extends Controller
{

public function index(){

$cartItem=session('cart',[]);
$totalprice=0;
foreach ($cartItem as $cart) {
   $totalprice += $cart['price'] * $cart['qty'];
}


return view('frontend.pages.sepet',compact('cartItem','totalprice'));

}

public function ekle(Request $request){
$productId=$request->urun_id;
$qty=$request->qty ?? 1;
$beden=$request->beden;
$urun=Urun::find($productId);
if(empty($urun)){
    return back()->withErrors('Ürün bulunamadı!!!');
}

$cartItem=session('cart',[]);

if(array_key_exists($productId,$cartItem)){
$cartItem[$productId]['qty'] += $qty;

}else{
$cartItem[$productId]=[
'resim'=>$urun->resim,
'name'=>$urun->isim,
'price'=>$urun->price,
'qty'=>$qty,
'beden'=>$beden,
];
}

session(['cart'=>$cartItem]);
return back()->withSuccess('Ürün Başarılı bir şekilde sepete eklendi!');



}


public function sil(Request $request ){

$productId=$request->urun_id;
$cartItem=session('cart',[]);

if(array_key_exists($productId,$cartItem)){
    unset($cartItem[$productId]);

}

session(['cart'=>$cartItem]);
return back()->withSuccess('Ürün Başarılı bir şekilde silindi!');



}

public function guncelle(Request $request){
    $productId = $request->urun_id;
    $qty = $request->qty;
    
    $cartItem = session('cart', []);
    
    if(array_key_exists($productId, $cartItem)){
        $cartItem[$productId]['qty'] = $qty;
        session(['cart' => $cartItem]);
        
        // Toplam fiyatı hesapla
        $totalprice = 0;
        foreach ($cartItem as $cart) {
           $totalprice += $cart['price'] * $cart['qty'];
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Sepet güncellendi',
            'totalprice' => $totalprice,
            'itemTotal' => $cartItem[$productId]['price'] * $qty
        ]);
    }
    
    return response()->json([
        'success' => false,
        'message' => 'Ürün bulunamadı'
    ]);
}

public function checkout(){
    $cartItem = session('cart', []);
    
    if(empty($cartItem)){
        return redirect()->route('sepet')->withErrors('Sepetiniz boş!');
    }
    
    $totalprice = 0;
    foreach ($cartItem as $cart) {
       $totalprice += $cart['price'] * $cart['qty'];
    }
    
    return view('frontend.pages.checkout', compact('cartItem', 'totalprice'));
}

}
