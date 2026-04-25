<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\Kategori;
use App\Models\Hakkimizda;

class Anasayfa extends Controller
{
    public function anasayfafonks(){
         $slider=Slider::where('status','1')->first();
         $title="Ana sayfa";

        $hakkimiz=Hakkimizda::where('id','1')->first();
        return view('frontend.pages.index',compact('slider','title','hakkimiz'));
    }




}
