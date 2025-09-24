@extends('Admin.mainlayout')
@section('title')
Mabinay purchases 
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
            <li class="breadcrumb-item active"><a href="#">Inventory</a></li>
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
            <button class="btn btn bg-navy" data-toggle="modal" data-target="#purchases-form">
              <i class="fa fa-plus"> Add New</i>
            </button>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <div class="form-group">
              <form action="{{ route('inventorySearch') }}" method="POST">
                @csrf
                  <div class="form-row">
                    <!-- Check if the property session variable exists -->
                    <div class="col-sm-2">
                      <select id="property" name="property"  class="form-control select2" data-placeholder="Select Property" style="width: 100%;">
                        <option>All</option>
                        @foreach ($propertiesall as $prop)
                            <option value="{{ $prop->id }}" {{ session()->has('property') && session('property') == $prop->id ? 'selected' : '' }}>
                                {{ $prop->id == 3 ? 'PAR' : $prop->abbreviation }}
                            </option>
                        @endforeach
                      </select>
                    </div>
                    
                    <div class="col-sm-2">
                      <input type="date" id="date1" name="date1" onchange="dateRange(this.value)" value="{{ session()->has('date1') ? session('date1') : '' }}" class="form-control">
                    </div>
                    
                    <div class="col-sm-2">
                      <input type="date" id="date2" name="date2" onchange="dateRange1(this.value)" value="{{ session()->has('date2') ? session('date2') : '' }}"  class="form-control">
                    </div>

                    <div class="col-sm-2 btn-group">
                        <button type="submit" name="btn-setsessions" class="btn btn-primary">
                            <i class="fas fa-search" style="color: #fff"></i> Search
                        </button>
                        @if(session()->has('property') && session('property') <= 2)
                        <a class="btn btn-success" data-toggle="modal" data-target="#print-form1">
                            <i class="fas fa-print" style="color: #fff"></i> Print
                        </a>

                        @elseif(session()->has('property') && session('property') == 3)
                        <div class="dropdown">
                          <button class="btn btn-success dropdown-toggle" style="width: 140px;" type="button" id="printDropdownButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-print" style="color: #fff"></i> Print
                          </button>
                          <div class="dropdown-menu" aria-labelledby="printDropdownButton">
                            <!-- Dropdown items -->
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#print-form1">FORM 1</a>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#print-form2">FORM 2</a>
                          </div>
                        </div>
                        @elseif(!session()->has('property') || session('property') == "All")
                        <a class="btn btn-secondary" style="pointer-events: none;" data-toggle="modal" data-target="#print-form1">
                          <i class="fas fa-print" style="color: #fff"></i> Print
                        </a>
                        @endif
                    </div>

                  </div>
              </form>
          </div>
            <table id="example1" class="table table-bordered table-hover">
              <thead>
              <tr>
                <th width="10" class="align-center"></th>
                <th width="10" class="align-center">No.</th>
                <th>Property Type</th>
                <th>Office</th>
                <th>Item Number</th>
                <th>Item Description</th>
                <th>Serial Number</th>
                <th>Item Price</th>
                <th>Qty</th>
                <th>Total Cost</th>
                <th>Property number</th>
                <th>Date Acquired</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
              </thead>
              <tbody>
              @php $no = 1; @endphp
              @foreach ($purchases as $purchase)
              <tr id="tr-{{ $purchase->id }}">
                <td><input id="{{ $purchase->id }}" type="checkbox" onchange="printCheck(this.id, this.value)" title="check to include in print form" name="print_check" class="form-control" @if($purchase->print_stat == 1) {{"checked";}} @endif></td>
                <td>{{ $no++ }}</td>
                <td>{{ $purchase->abbreviation }}</td>
                <td>{{ $purchase->office_abbreviation }}</td>
                <td>{{ $purchase->item_number }}</td>
                <td>{{ $purchase->item_descrip }}</td>
                <td>
                  @if($purchase->serial_number != 0)
                  {{ $purchase->serial_number }}</td>
                  @endif
                <td class="text-red">{{ number_format($purchase->item_cost, 2) }}</td>
                <td>{{ $purchase->qty }}</td>
                <td class="text-red">{{ number_format($purchase->total_cost, 2) }}</td>
                <td>{{ $purchase->property_no_generated }}</td>
                <td>{{ date('M d, Y', strtotime($purchase->date_acquired)) }}</td>
                <td>@if($purchase->status == "Good Condition") <span class="badge badge-success">{{ $purchase->status }}</span>@else  <span class="badge badge-warning">{{ $purchase->status }}</span> @endif</td>

                <td>
                  <button class="btn btn-info" id="{{ $purchase->id }}" data-toggle="modal" data-target="#inventory-stat" onclick="inventoryStat(this.id)"><i class="fas fa-exclamation-circle"></i></button>
                  <button onclick="printInventory(this.value)" class="btn btn-success" value="{{ $purchase->id }}"><i class="fas fa-print"></i></button>
                  {{-- <button id="purchases_edit" class="btn btn-primary" value="{{ $purchase->id }}"><i class="fas fa-edit"></i></button> --}}
                  <button value="{{ $purchase->id }}" class="btn btn-danger  purchases-delete"><i class="fas fa-trash"></i></button>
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
