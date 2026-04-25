<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Hakkimizda;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HakkımızdaController extends Controller
{

public function index(){
 $hakkimizda=Hakkimizda::where('id',1)->first();

return view('backend.pages.hakkimizda.index',compact('hakkimizda'));
}

public function update(Request $request, $id = 1)
{
    $hakkimizda = Hakkimizda::find($id);

    if ($request->hasFile('resim')) {

        if ($hakkimizda && $hakkimizda->resim && file_exists(public_path('img/hakkimizda/' . $hakkimizda->resim))) {
            unlink(public_path('img/hakkimizda/' . $hakkimizda->resim));
        }

        $resim = $request->file('resim');
        $dosyaAdi = time() . '-' . Str::slug($request->baslik) . '.' . $resim->getClientOriginalExtension();
        $resim->move(public_path('img/hakkimizda'), $dosyaAdi);
        $resimAdi = $dosyaAdi;
    } else {
        $resimAdi = $hakkimizda->resim ?? null;
    }

    Hakkimizda::updateOrCreate(
        ['id' => $id],
        [
            'baslik' => $request->baslik,
            'icerik' => $request->icerik,
            'resim' => $resimAdi,

            'text1_icon' => $request->text1_icon,
            'text1' => $request->text1,
            'text1_icerik' => $request->text1_icerik,

            'text2_icon' => $request->text2_icon,
            'text2' => $request->text2,
            'text2_icerik' => $request->text2_icerik,

            'text3_icon' => $request->text3_icon,
            'text3' => $request->text3,
            'text3_icerik' => $request->text3_icerik,
        ]
    );

    return redirect()->back()->with('success', 'Hakkımızda bilgileri güncellendi.');
}



}
