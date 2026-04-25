 <header class="site-navbar" role="banner">
      <div class="site-navbar-top">
        <div class="container">
          <div class="row align-items-center">

            <div class="col-6 col-md-4 order-2 order-md-1 site-search-icon text-left">
              <!-- Arama kısmı kaldırıldı -->
            </div>

            <div class="col-12 mb-3 mb-md-0 col-md-4 order-1 order-md-2 text-center">
              <div class="site-logo">
                <a href="{{route('anasayfa')}}" class="js-logo-clone">söylemezoğlu</a>
              </div>
            </div>

            <div class="col-6 col-md-4 order-3 order-md-3 text-right">
              <div class="site-top-icons">
                <ul>
                  @auth
                    <li class="dropdown">
                      <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <span class="icon icon-person"></span>
                        <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                      </a>
                      <ul class="dropdown-menu">
                        <li>
                          <a class="dropdown-item" href="{{ route('cikis') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Çıkış Yap
                          </a>
                          <form id="logout-form" action="{{ route('cikis') }}" method="GET" style="display: none;">
                          </form>
                        </li>
                      </ul>
                    </li>
                  @else
                    <li><a href="{{ route('login') }}"><span class="icon icon-person"></span><span class="d-none d-md-inline"> Giriş</span></a></li>
                  @endauth
                  <li>
                    <a href="{{ route('favoriler') }}" class="site-favorites">
                      <span class="icon icon-heart-o"></span>
                      <span class="count" id="favori-sayi">0</span>
                    </a>
                  </li>
                  <li>
                    <a href="{{route('sepet')}}" class="site-cart">
                      <span class="icon icon-shopping_cart"></span>
                      <span class="count">{{ session()->has('cart') ? count(session('cart')) : 0 }}</span>

                    </a>
                  </li>
                  <li class="d-inline-block d-md-none ml-md-0"><a href="#" class="site-menu-toggle js-menu-toggle"><span class="icon-menu"></span></a></li>
                </ul>
              </div>
            </div>

          </div>
        </div>
      </div>
      <nav class="site-navigation text-right text-md-center" role="navigation">
        <div class="container">
          <ul class="site-menu js-clone-nav d-none d-md-block">
            <li class="active"><a href="{{route('anasayfa')}}">Ana sayfa</a></li>
            <li class="has-children ">
              <a href="#">Kategoriler</a>
              <ul class="dropdown">


{{--  @if (!empty($kategoriler) && $kategoriler->count() > 0)
    @foreach ($kategoriler as $kategori)
        @if ($kategori->cat_ust == null)
            <li class="has-children">
                <a href="#">{{ $kategori->isim }}</a>
                <ul class="dropdown">
                    @foreach ($kategoriler as $altkategori)
                        @if ($kategori->id == $altkategori->cat_ust)
                            @php
                                // Üst kategori ismine göre route belirle
                                if (strtolower($kategori->isim) == 'erkek') {
                                    $routeName = 'erkekgiyim';
                                } elseif (strtolower($kategori->isim) == 'kadın' || strtolower($kategori->isim) == 'Kadın') {
                                    $routeName = 'kadingiyim';
                                } elseif (strtolower($kategori->isim) == 'çocuk' || strtolower($kategori->isim) == 'Çocuk') {
                                    $routeName = 'cocukgiyim';
                                } else {
                                    $routeName = 'urunlerimiz';
                                }
                            @endphp
                            <li>
                                <a href="{{ route($routeName, ['slug' => $altkategori->slug]) }}">
                                    {{ $altkategori->isim }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </li>
        @endif
    @endforeach
@endif  --}}















         @if (!empty($kategoriler) && $kategoriler->count() > 0)
    @foreach ($kategoriler->where('cat_ust', null) as $kategori)

        <li class="has-children">
            <a href="{{ url($kategori->slug ) }}">{{ $kategori->isim }}</a>
            <ul class="dropdown">
                @foreach ($kategori->altkategoriler as $altkategori)
                    <li>
                        <a href="{{ url($kategori->slug . '/' . $altkategori->slug) }}">{{ $altkategori->isim }}</a>
                    </li>
                @endforeach
            </ul>
        </li>

    @endforeach
@endif








              {{--<li><a href="#">Menu One</a></li>
                <li><a href="#">Menu Two</a></li>
                <li><a href="#">Menu Three</a></li>
                <li class="has-children">
                  <a href="#">Sub Menu</a>
                  <ul class="dropdown">
                    <li><a href="#">Menu One</a></li>
                    <li><a href="#">Menu Two</a></li>
                    <li><a href="#">Menu Three</a></li>
                  </ul>
                </li>--}}
              </ul>
            </li>
            <li>
              <a href="{{route('hakkimizda')}}">Hakkımızda</a>

            </li>
            <li><a href="{{route('urunlerimiz')}}">Ürünlerimiz</a></li>

            <li><a href="{{route('iletisim')}}">İletişim</a></li>
          </ul>
        </div>
      </nav>
    </header>


