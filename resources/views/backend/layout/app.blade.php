<!DOCTYPE html>
<html lang="tr">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>SÖYLEMEZOĞLU PANEL</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="{{asset('backend')}}/vendors/feather/feather.css">
  <link rel="stylesheet" href="{{asset('backend')}}/vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="{{asset('backend')}}/vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="{{asset('backend')}}/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
  <link rel="stylesheet" href="{{asset('backend')}}/vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" type="text/css" href="{{asset('backend')}}/js/select.dataTables.min.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->

  <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
  <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/alertify.min.css"/>
  <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/themes/bootstrap.min.css"/>
  <link rel="stylesheet" href="{{asset('backend')}}/css/vertical-layout-light/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="{{asset('backend')}}/images/favicon.png" />
   <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
  @include('backend.inc.header')
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_sidebar.html -->
    @include('backend.inc.sidebar')
      <!-- partial -->
      <div class="main-panel">

       <div class="content-wrapper">

      @yield('content')
       </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->

        @include('backend.inc.footer')
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  <!-- plugins:js -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script> <!--jquery kodu-->
    <script src="{{asset('backend')}}/vendors/js/vendor.bundle.base.js"></script>

  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="{{asset('backend')}}/vendors/chart.js/Chart.min.js"></script>
  <script src="{{asset('backend')}}/vendors/datatables.net/jquery.dataTables.js"></script>
  <script src="{{asset('backend')}}/vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
  <script src="{{asset('backend')}}/js/dataTables.select.min.js"></script>

  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="{{asset('backend')}}/js/off-canvas.js"></script>
  <script src="{{asset('backend')}}/js/hoverable-collapse.js"></script>
  <script src="{{asset('backend')}}/js/template.js"></script>
  <script src="{{asset('backend')}}/js/settings.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="{{asset('backend')}}/js/dashboard.js"></script>
  <script src="{{asset('backend')}}/js/Chart.roundedBarCharts.js"></script>
  <!-- End custom js for this page-->

 <script src="{{asset('backend')}}/js/file-upload.js"></script>



<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
<script src="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/alertify.min.js"></script>

@yield('customjs')

</body>

</html>

