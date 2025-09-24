@extends('Admin.mainlayout')
@section('title')
Item List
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
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item">Property</li>
            @foreach($properties1 as $pr)
            <li class="breadcrumb-item active"><a href="">{{ $pr->property_name }}</a></li>
            @endforeach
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
            <button class="btn btn bg-navy" data-toggle="modal" data-target="#property-form">
              <i class="fa fa-plus"> {{ $pr->abbreviation }} FORM</i>
            </button>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="example1" class="table table-bordered table-hover">
              <thead>
              <tr>
                <th width="10" class="align-center">No.</th>
                <th>Category</th>
                <th>Account Title</th>
                <th>Account Number</th>
                <th>Description</th>
                <th>Action</th>
              </tr>
              </thead>
              <tbody>
              @php $no = 1; @endphp
              @foreach ($pros as $pro)
              <tr id="tr-{{ $pro->id  }}">
                <td>{{ $no++ }}</td>
                <td>{{ $pro->cat_name }}</td>
                <td>{{ $pro->account_title }}</td>
                <td>{{ $pro->account_number }}</td>
                <td>{{ $pro->description }}</td>
                <td>
                  <button id="property_edit" class="btn btn-primary" value="{{ $pro->id }}"><i class="fas fa-edit"></i></button>
                  <button value="{{ $pro->id }}" class="btn btn-danger property-delete"><i class="fas fa-trash"></i></button>
                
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
