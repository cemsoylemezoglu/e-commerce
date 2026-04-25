<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Urun;
use App\Models\Kategori;
use App\Models\Contact;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

public function index(){
    $toplamUrun = Urun::count();
    $toplamKullanici = User::where('is_admin', 0)->count();
    $toplamKategori = Kategori::count();
    $toplamMesaj = Contact::count();

    return view('backend.pages.index', compact('toplamUrun', 'toplamKullanici', 'toplamKategori', 'toplamMesaj'));
}

}
