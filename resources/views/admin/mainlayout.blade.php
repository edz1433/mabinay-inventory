@if(isset(Auth::user()->username))
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Mabinay GSO Inventory</title><!--@ yield('title') -->
  {{-- Favico --}}
  <link rel="icon" href="{{ url('Uploads/Images/gso.png') }}" type="image">
  {{-- Google Font: Source Sans Pro --}}
  {{-- <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback"> --}}
  {{-- Font Awesome --}}
  <link rel="stylesheet" href="{{ url('dist/css/font-awesome.min.css') }}">
  <link rel="stylesheet" href="{{ url('plugins/fontawesome-free/css/all.min.css') }}">
  {{-- Ionicons --}}
  {{-- <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css"> --}}
  <!-- Bootstrap 4 -->
<script src="{{ url('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  {{-- Tempusdominus Bootstrap 4 --}}
  <link rel="stylesheet" href="{{ url('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
  <!-- Select2 -->
  <link rel="stylesheet" href="{{ url('plugins/select2/css/select2.min.css') }}">
  <link rel="stylesheet" href="{{ url('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="{{ url('plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
  <!-- Toastr -->
  <link rel="stylesheet" href="{{ url('plugins/toastr/toastr.min.css') }}">
  {{-- iCheck --}}
  <link rel="stylesheet" href="{{ url('plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  {{-- JQVMap --}}
  <link rel="stylesheet" href="{{ url('plugins/jqvmap/jqvmap.min.css') }}">
  {{-- Theme style --}}
  <link rel="stylesheet" href="{{ url('dist/css/adminlte.min.css') }}">
  {{-- overlayScrollbars --}}
  <link rel="stylesheet" href="{{ url('plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
  {{-- Daterange picker --}}
  <link rel="stylesheet" href="{{ url('plugins/daterangepicker/daterangepicker.css') }}">
  {{-- summernote --}}
  <link rel="stylesheet" href="{{ url('plugins/summernote/summernote-bs4.min.css') }}">
  {{-- validation --}}
  <script src="{{ url('plugins/jquery-validation/jquery.validate.min.js') }}"></script>
  <script src="{{ url('plugins/jquery-validation/additional-methods.min.js') }}"></script>
  {{-- DataTables --}}
  <link rel="stylesheet" href="{{ url('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ url('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ url('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">

</head>
<body class="hold-transition sidebar-mini layout-fixed" onload="noBack();">
<div class="wrapper">

  {{-- Preloader --}}
  {{-- <div class="preloader flex-column justify-content-center align-items-center"> --}}
    {{-- <img class="animation__shake" src="../dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60"> --}}
  {{-- </div> --}}

  {{-- Navbar --}}
  <nav class="main-header navbar navbar-expand navbar-light bg-navy">
    {{-- Left navbar links --}}
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars text-light"></i></a>
      </li>
    </ul>

    {{-- Right navbar links --}}
    <ul class="navbar-nav ml-auto te">
      {{-- Profile Dropdown Menu --}}
      <li class="nav-item dropdown ">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="fas fa-user-circle fa-lg text-light"></i> 
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-address-card text-navy"></i> Profile
          </a>
          <div class="dropdown-divider"></div>
          <a href="{{ route('logout') }}" class="dropdown-item">
            <i class="fas fa-sign-out-alt text-navy"></i> Log-Out
          </a>
          <div class="dropdown-divider"></div>
        </div>
      </li>
    </ul>
  </nav>
  {{-- /.navbar --}}

  {{-- Main Sidebar Container --}}
  <aside class="main-sidebar sidebar-dark-primary elevation-4 bg-navy">
   
    {{-- Sidebar --}}
    <div class="sidebar bg-navy">
      {{-- Sidebar user panel (optional) --}}
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ url('/Uploads/User/') }}/{{ auth()->user()->profile }}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">{{ auth()->user()->fname }} {{ auth()->user()->lname }}</a>
        
        </div>
      </div>

      {{-- Sidebar Menu --}}
      @section('navbar')
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          {{-- Add icons to the links using the .nav-icon class --}}
          <li class="nav-item menu">
            
            <a href="{{ route('dashboard') }}" class="nav-link @if ($nav == 'dashboard') {{ 'active' }} @endif">
            
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
          </li>
          <li class="nav-item menu">
            <a href="{{ route('user') }}" class="nav-link @if ($nav == 'user') {{ 'active' }} @endif">
              <i class="nav-icon fas fa-users"></i>
              <p>
                User
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
          </li>
          <li class="nav-item @if ($nav == 'property') {{ 'menu-open' }} @endif">
            <a class="nav-link @if ($nav == 'property') {{ 'active' }} @endif">
              <i class="nav-icon fas fa-list"></i>
              <p>
                Property Type
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item" hidden>
                <a href="#" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>SPHV</p>
                </a>
              </li>
              <li class="nav-item" hidden>
                <a href="#" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>SPLV</p>
                </a>
              </li>
              @foreach($properties as $pro)
              <li class="nav-item">
                <a href="{{ url('admin/property', ['id' => $pro->id]) }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{ $pro->abbreviation }}</p>
                </a>
              </li>
              @endforeach
            </ul>
          </li>
          <li class="nav-item menu">
            <a href="{{ route('items') }}" class="nav-link @if ($nav == 'items') {{ 'active' }} @endif">
              <i class="nav-icon fas fa-table"></i>
              <p>
                Items
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
          </li>
          <li class="nav-item menu">
            <a href="{{ route('offices') }}" class="nav-link @if ($nav == 'offices') {{ 'active' }} @endif">
              <i class="nav-icon fas fa-building"></i>
              <p>
                Offices
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
          </li>
          <li class="nav-item menu">
            <a href="{{ route('inventory') }}" class="nav-link @if ($nav == 'purchases') {{ 'active' }} @endif">
              <i class="nav-icon fas fa-shopping-cart"></i>
              <p>
                Inventory
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
          </li>
          <li class="nav-item menu">
            <a href="#" class="nav-link @if ($nav == 'settings') {{ 'active' }} @endif">
              <i class="nav-icon fas fa-gear fa-spin"></i>
              <p>
                Settings
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
          </li>
        </ul>
      </nav>
      @show
      {{-- /.sidebar-menu --}}
    </div>
    {{-- /.sidebar --}}
  </aside>

  @yield('content')
  @include('admin.modals')
{{-- ./wrapper --}}
{{-- jQuery --}}
<script src="{{ url('plugins/jquery/jquery.min.js') }}"></script>
{{-- jQuery UI 1.11.4 --}}
{{-- Select2 --}}
<script src="{{ url('plugins/select2/js/select2.full.min.js') }}"></script>
<script src="{{ url('plugins/jquery-ui/jquery-ui.min.js') }}"></script>
{{-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip --}}
{{-- Bootstrap 4 --}}
<script src="{{ url('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
{{-- ChartJS --}}
<script src="{{ url('plugins/chart.js/Chart.min.js') }}"></script>
{{-- Sparkline --}}
<script src="{{ url('plugins/sparklines/sparkline.js') }}"></script>
{{-- JQVMap --}}
<script src="{{ url('plugins/jqvmap/jquery.vmap.min.js') }}"></script>
<script src="{{ url('plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
{{-- jQuery Knob Chart --}}
<script src="{{ url('plugins/jquery-knob/jquery.knob.min.js') }}"></script>
{{-- daterangepicker --}}
<script src="{{ url('plugins/moment/moment.min.js') }}"></script>
<script src="{{ url('plugins/daterangepicker/daterangepicker.js') }}"></script>
{{-- Tempusdominus Bootstrap 4 --}}
<script src="{{ url('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
{{-- Summernote --}}
<script src="{{ url('plugins/summernote/summernote-bs4.min.js') }}"></script>
{{-- overlayScrollbars --}}
{{-- DataTables  & Plugins --}}
<script src="{{ url('plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ url('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ url('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ url('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ url('plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ url('plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ url('plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ url('plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ url('plugins/pdfmake/vfs_fonts.js') }}"></script>
<script src="{{ url('plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ url('plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ url('plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
<script src="{{ url('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<!-- bs-custom-file-input -->
<script src="{{ url('plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<!-- SweetAlert2 -->
<script src="{{ url('plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<!-- Toastr -->
<script src="{{ url('plugins/toastr/toastr.min.js') }}"></script>
{{-- jquery-validation --}}
<script src="{{ url('plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ url('plugins/jquery-validation/additional-methods.min.js') }}"></script>
{{-- AdminLTE App --}}
<script src="{{ url('dist/js/adminlte.js') }}"></script>
<script src="{{ url('dist/js/pages/dashboard.js') }}"></script>
@endif

@include('../script.admin_inventory_script')
@include('../script.main_script')
@include('../script.admin_user_script')
@include('../script.admin_property_script')
@include('../script.admin_items_script')
@include('../script.admin_offices_script')

</body>
</html>
