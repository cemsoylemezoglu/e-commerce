<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SliderController extends Controller
{

public function index(){
$sliders=Slider::all();
return view('backend.pages.slider.index',compact('sliders'));

}


public function ekle(){

return view('backend.pages.slider.edit');

}


public function edit(string $id){

$slider=Slider::where('id',$id)->first();
return view('backend.pages.slider.edit',compact('slider'));

}


public function olustur(Request $request){

 $validatedData = $request->validate([
        'resim' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'isim' => 'required|string|min:3',
        'icerik' => 'required|string|min:5',
        'link' => 'required',
        'status' => 'required|in:"1","0"'
    ], [
        'resim.required' => 'Resim alanı zorunludur.',
        'resim.image' => 'Yüklenen dosya bir resim olmalıdır.',
        'resim.mimes' => 'Resim jpg, jpeg veya png formatında olmalıdır.',
        'resim.max' => 'Resim boyutu en fazla 2MB olabilir.',

        'isim.required' => 'İsim alanı zorunludur.',
        'isim.min' => 'İsim en az 3 karakter olmalıdır.',

        'icerik.required' => 'İçerik alanı zorunludur.',
        'icerik.min' => 'İçerik en az 5 karakter olmalıdır.',

        'link.required' => 'Link alanı zorunludur.',


        'status.required' => 'Durum alanı zorunludur.',
        'status.in' => 'Durum yalnızca aktif veya pasif olabilir.'
    ]);

    if ($request->hasFile('resim')) {
        $resim = $request->file('resim');
        $dosyaAdi = time() . '-' . Str::slug($request->isim) . '.' . $resim->getClientOriginalExtension();
        $resim->move(public_path('img/slider'), $dosyaAdi);
        $validatedData['resim'] = $dosyaAdi;
    }

    $slider = Slider::create($validatedData);

    return back()->withSuccess('Slider başarıyla eklendi.');

}


public function guncelle(Request $request, $id)
{
    $slider = Slider::findOrFail($id);

    $validatedData = $request->validate([
        'resim' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'isim' => 'nullable|string|min:3',
        'icerik' => 'nullable|string|min:5',
        'link' => 'nullable',
        'status' => 'required|in:1,0'
    ], [
        'resim.image' => 'Yüklenen dosya bir resim olmalıdır.',
        'resim.mimes' => 'Resim jpg, jpeg veya png formatında olmalıdır.',
        'resim.max' => 'Resim boyutu en fazla 2MB olabilir.',


        'isim.min' => 'İsim en az 3 karakter olmalıdır.',


        'icerik.min' => 'İçerik en az 5 karakter olmalıdır.',





    ]);

    if ($request->hasFile('resim')) {
        // Eski resmi silmek için yazdım
        if ($slider->resim && file_exists(public_path('img/slider/' . $slider->resim))) {
            unlink(public_path('img/slider/' . $slider->resim));
        }

        $resim = $request->file('resim');
        $dosyaAdi = time() . '-' . Str::slug($request->isim) . '.' . $resim->getClientOriginalExtension();
        $resim->move(public_path('img/slider'), $dosyaAdi);
        $validatedData['resim'] = $dosyaAdi;
    }

    $slider->update($validatedData);

    return back()->withSuccess('Slider başarıyla güncellendi.');
}


public function sil(Request $request)
{
    $slider=Slider::where('id',$request->id)->firstOrFail();


    if ($slider->resim && file_exists(public_path('img/slider/' . $slider->resim))) {
        unlink(public_path('img/slider/' . $slider->resim));
    }


    $slider->delete();

    return response(['error'=>false,'message'=>'Başarıyla Silindi.']);
}


public function status(Request $request)
    {
        try {

            $newStatus = ($request->statu === 'true') ? '1' : '0';


            Slider::where('id', $request->id)->update(['status' => $newStatus]);


            return response()->json(['success' => true, 'status' => $newStatus]);

        } catch (\Exception $e) {

            return response()->json(['error' => 'Durum güncellenirken bir hata oluştu!'], 500);
        }
    }


}
