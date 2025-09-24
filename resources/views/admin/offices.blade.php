@extends('Admin.mainlayout')
@section('title')
Mabinay Offices 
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
            <li class="breadcrumb-item active">Offices</li>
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
            <button class="btn btn bg-navy" data-toggle="modal" data-target="#offices-form">
              <i class="fa fa-building"></i>
            </button>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="example1" class="table table-bordered table-hover">
              <thead>
              <tr>
                <th width="10" class="align-center">No.</th>
                <th>Office Code</th>
                <th>Office Name</th>
                <th>Accountable Officer</th>
                <th>Action</th>
              </tr>
              </thead>
              <tbody>
              @php $no = 1; @endphp
              @foreach ($offices as $off)
              <tr id="tr-{{ $off->id }}">
                <td>{{ $no++ }}</td>
                <td>{{ $off->office_code }}</td>
                <td>{{ $off->office_name }} ({{ $off->abbreviation }})</td>
                <td>{{ $off->office_officer }}</td>
                <td>
                  <button id="offices_edit" class="btn btn-primary" value="{{ encrypt($off->id) }}"><i class="fas fa-edit"></i></button>
                  <button value="{{ encrypt($off->id) }}" class="btn btn-danger offices-delete"><i class="fas fa-trash"></i></button>
                </td>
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
