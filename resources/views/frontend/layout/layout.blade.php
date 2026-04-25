<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Eticaret sitem</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Mukta:300,400,700">
    <link rel="stylesheet" href="{{ asset('fonts/icomoon/style.css') }}">

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @yield('head')
  </head>
  <body>

  <div class="site-wrap">

    @include('frontend/inc/header')

    @yield('content')

    @include('frontend/inc/footer')

  </div>

  <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
  <script src="{{ asset('js/jquery-ui.js') }}"></script>
  <script src="{{ asset('js/popper.min.js') }}"></script>
  <script src="{{ asset('js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
  <script src="{{ asset('js/aos.js') }}"></script>
  @yield('customjs')
  @yield('scripts')
  <script src="{{ asset('js/main.js') }}"></script>

  <script>
  $(document).ready(function() {
      // Favori sayısını yükle
      favoriSayisiniGuncelle();

      function favoriSayisiniGuncelle() {
          $.ajax({
              url: "{{ route('favori.sayi') }}",
              type: "GET",
              success: function(response) {
                  if (response.success) {
                      $('#favori-sayi').text(response.sayi);
                  } else {
                      $('#favori-sayi').text('0');
                  }
              },
              error: function() {
                  $('#favori-sayi').text('0');
              }
          });
      }

      // Global olarak erişilebilir yapmak için yazdım
      window.favoriSayisiniGuncelle = favoriSayisiniGuncelle;
  });
  </script>

  </body>
</html>
