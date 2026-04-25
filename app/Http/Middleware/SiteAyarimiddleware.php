<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\SiteAyar;
use App\Models\Kategori;

class SiteAyarimiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

    $ayarlar= SiteAyar::pluck('veri', 'isim')->toArray();

    $kategoriler = Kategori::where('status', '1')->with('altkategoriler')->withCount('items')->get();




    view()->share(['ayarlar'=>$ayarlar,'kategoriler'=>$kategoriler]);



        return $next($request);
    }
}
