<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SiteAyar;
use Illuminate\Http\Request;

class SettingController extends Controller
{



public function index(){
$settings=SiteAyar::get();
return view('backend.pages.setting.index',compact('settings'));

}







public function edit($id){
$setting=SiteAyar::where('id',$id)->first();
return view('backend.pages.setting.edit',compact('setting'));

}






public function guncelle(Request $request, $id)
    {

        $request->validate([

             'veri'=>'required|string|max:255'
        ]);

        SiteAyar::where('id', $id)->update([

             'veri' => $request->veri
        ]);

        return redirect()->route('panel.setting.index')->with('success', 'İletişim bilgisi başarıyla güncellendi.');
    }






}
