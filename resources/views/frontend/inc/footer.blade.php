<footer class="site-footer border-top">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 mb-5 mb-lg-0">
        <div class="row">
          <div class="col-md-12">
            <h3 class="footer-heading mb-4">Menü</h3>
          </div>
          <div class="col-md-6 col-lg-6">
            <ul class="list-unstyled">
              <li><a href="{{ route('anasayfa') }}">Ana sayfa</a></li>
              <li><a href="{{ route('hakkimizda') }}">Hakkımızda</a></li>
              <li><a href="{{ route('urunlerimiz') }}">Ürünlerimiz</a></li>
              <li><a href="{{ route('iletisim') }}">İletişim</a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-6">
        <div class="block-5 mb-5">
          <h3 class="footer-heading mb-4">İletişim Bilgileri</h3>
          <ul class="list-unstyled">
            <li class="address">{{ $ayarlar['Adres'] ?? '' }}</li>
            <li class="phone">
              <a href="tel://{{ $ayarlar['Telefon numarası'] ?? '' }}">
                {{ $ayarlar['Telefon numarası'] ?? '' }}
              </a>
            </li>
            <li class="email">{{ $ayarlar['Mail Adresi'] ?? '' }}</li>
          </ul>
        </div>
      </div>
    </div>
    <div class="row pt-5 mt-5 text-center">
      <div class="col-md-12">
        <p>
          Cem Söylemezoğlu
        </p>
      </div>
    </div>
  </div>
</footer>
