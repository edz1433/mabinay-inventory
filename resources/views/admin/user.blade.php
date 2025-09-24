@extends('Admin.mainlayout')
@section('title')
Mabinay GSO-Inventory
@endsection

@section('content')
<!-- Main content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active">User</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header text-right">
            <button class="btn btn- bg-navy" data-toggle="modal" data-target="#user-form">
              <i class="fas fa-user-plus"></i>
            </button>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="example2" class="table table-bordered table-hover">
              <thead>
              <tr>
                <th>Profile</th>
                <th>Full Name</th>
                <th>Role</th>
                <th>Username</th>
                <th>Action</th>
              </tr>
              </thead>
              <tbody>
              @foreach ($users as $u)
              <tr id="tr-{{ $u->id  }}">
                <td><img src="{{ url('/Uploads/User') }}/{{$u->profile }}" alt="" width="50" height="50"></td>
                <td>{{ $u->fname }} {{ $u->lname }}</td>
                <td>{{ $u->role }}</td>
                <td>{{ $u->username }}</td>
                <td><button value="{{ $u->id }}" class="btn btn-danger  user-delete"><i class="fas fa-trash"></i></button></td>
              </tr>
              @endforeach
            </table>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </div>
  <!-- /.container-fluid -->
</section>
@endsection
