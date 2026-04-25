<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">

    <li class="nav-item">
      <a class="nav-link" href="{{route('panel.dashboard')}}">
        <span class="menu-icon">🏠</span>
        <span class="menu-title">Ana Sayfa</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#slider-basic" aria-expanded="false" aria-controls="slider-basic">
        <span class="menu-icon">🖼️</span>
        <span class="menu-title">Slider Kısmı</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="slider-basic">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="{{route('panel.slider.index')}}">Slider</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route('panel.slider.ekle')}}">Slider Ekleme</a></li>
        </ul>
      </div>
    </li>

    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#kategori-basic" aria-expanded="false" aria-controls="kategori-basic">
        <span class="menu-icon">📁</span>
        <span class="menu-title">Kategori Kısmı</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="kategori-basic">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="{{route('panel.kategori.index')}}">Kategori</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route('panel.kategori.create')}}">Kategori Ekleme</a></li>
        </ul>
      </div>
    </li>

    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#users-basic" aria-expanded="false" aria-controls="users-basic">
        <span class="menu-icon">👥</span>
        <span class="menu-title">Kullanıcı Yönetimi</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="users-basic">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="{{route('panel.users.index')}}">Kullanıcılar</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route('panel.users.create')}}">Yeni Kullanıcı</a></li>
        </ul>
      </div>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="{{route('panel.hakkimizda.index')}}">
        <span class="menu-icon">ℹ️</span>
        <span class="menu-title">Hakkımızda</span>
      </a>
    </li>


    <li class="nav-item">
      <a class="nav-link" href="{{route('panel.contact.index')}}">
        <span class="menu-icon">📧</span>
        <span class="menu-title">İletişim Kutusu</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="{{route('panel.setting.index')}}">
        <span class="menu-icon">⚙️</span>
        <span class="menu-title">Ayar Kutusu</span>
      </a>
    </li>


  <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#urun-basic" aria-expanded="false" aria-controls="urun-basic">
        <span class="menu-icon">🛍️</span>
        <span class="menu-title">ürün Kısmı</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="urun-basic">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="{{route('panel.product.index')}}">ürün</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route('panel.product.create')}}">ürün Ekleme</a></li>
        </ul>
      </div>
    </li>




  </ul>
</nav>
