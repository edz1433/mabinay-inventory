<style>
  .modal-xxl {
    max-width: 1500px;
  }

  @media (min-width: 1500px) {
    .modal-xxl .modal-dialog {
      max-width: 1500px;
    }
  }
</style>
<!-- user-add-form -->
@if ($nav == 'user') 
<div class="modal fade" id="user-form">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-8">
            <div class="card card-navy">
              <div class="card-header">
                <h3 class="card-title">USER FORM</small></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="userForm" action="{{ route('user-store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                  <div class="form-group">
                    <input type="text" name="fname" style="text-transform: capitalize;" class="form-control" placeholder="Enter First Name">
                  </div>
                  <div class="form-group">
                    <input type="text" name="lname" style="text-transform: capitalize;" class="form-control" placeholder="Enter Last Name">
                  </div>
                  <div class="form-group">
                    <select name="role" class="form-control select2" data-placeholder="Select Role" style="width: 100%;">
                      <option value=""></option>
                      <option>Administrator</option>
                      <option>Staff</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <input type="text" name="username" class="form-control" id="exampleInputEmail1" placeholder="Username">
                  </div>
                  <div class="form-group">
                    <input type="password" name="password" class="form-control" id="exampleInputPassword1" placeholder="Password">
                  </div>
                  <div class="form-group">
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" name="profile" class="custom-file-input" id="exampleInputFile" onchange="previewImage(event)"  accept="image/*">
                        <label class="custom-file-label" for="exampleInputFile">Select Profile</label>
                      </div>
                      <div class="input-group-append">
                        <span class="input-group-text">Upload</span>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer text-left">
                  <button type="submit" class="btn btn-success"><li class="fas fa-save"></li> SAVE</button>
                </div>
              </form>
            </div>
          </div>
          <div class="col-4">
            <img id="image-preview" src="{{ url('/Uploads/Images/profile.jpg') }}" alt="" width="100%" height="250">
          </div>
        </div>
      </div>
      <div class="modal-footer justify-content-between">
      </div>
    </div>
  </div>
</div>
@endif
<!-- end user-form -->
@if ($nav == 'items') 
<!-- item-add-form -->
<div class="modal fade" id="items-form">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <div class="card card-navy">
              <div class="card-header">
                <h3 class="card-title">ITEM</small></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="itemsForm" action="{{ route('items-store') }}" method="POST">
                @csrf
                <div class="card-body">
                  <div class="form-group">
                    <input type="text" name="item_description" style="text-transform: capitalize;" class="form-control" placeholder="Enter Item Description">
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-success"><li class="fas fa-save"></li> SAVE</button>
                </div>
              </form>
            </div>
        </div>
      <div class="modal-footer justify-content-between">
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-items-form">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <div class="card card-navy">
              <div class="card-header">
                <h3 class="card-title">ITEM EDIT</small></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="itemsFormEdit" action="{{ route('items-update') }}" method="POST">
                @csrf
                <div class="card-body">
                  <div class="form-group">
                    <input type="hidden" id="items_id" name="items_id">
                    <input type="text" id="items_desc" name="item_description" style="text-transform: capitalize;" class="form-control" placeholder="Enter Item Name">
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-success"><li class="fas fa-save"></li> SAVE</button>
                </div>
              </form>
            </div>
        </div>
      <div class="modal-footer justify-content-between">
      </div>
    </div>
  </div>
</div>
<!-- end item-form -->
@endif
@if ($nav == 'offices') 
<!-- offices-add-form -->
<div class="modal fade" id="offices-form">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <div class="card card-navy">
              <div class="card-header">
                <h3 class="card-title">OFFICES FORM</small></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="officesForm" action="{{ route('offices-store') }}" method="POST">
                @csrf
                <div class="card-body">
                  <div class="form-group">
                    <input type="number" name="office_code" style="text-transform: capitalize;" class="form-control" placeholder="Enter Office Code">
                  </div>
                  <div class="form-group">
                    <input type="text"  name="office_name" style="text-transform: capitalize;" class="form-control" placeholder="Enter Office Name">
                  </div>
                  <div class="form-group">
                    <input type="text"  name="abbreviation" style="text-transform: capitalize;" class="form-control" placeholder="Enter Abbreviation">
                  </div>
                  <div class="form-group">
                    <input type="text"  name="office_officer" style="text-transform: capitalize;" class="form-control" placeholder="Enter Accountable Officer">
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-success"><li class="fas fa-save"></li> SAVE</button>
                </div>
              </form>
            </div>
        </div>
      <div class="modal-footer justify-content-between">
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-offices-form">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <div class="card card-navy">
              <div class="card-header">
                <h3 class="card-title">OFFICES EDIT FORM</small></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="officesFormEdit" action="{{ route('offices-update') }}" method="POST">
                @csrf
                <div class="card-body">
                  <div class="card-body">
                    <div class="form-group">
                      <input type="hidden" id="office_id" name="office_id" style="text-transform: capitalize;" class="form-control">
                      <input type="number" id="office_code"  name="office_code" style="text-transform: capitalize;" class="form-control" placeholder="Enter Office Code">
                    </div>
                    <div class="form-group">
                      <input type="text" id="office_name" name="office_name" style="text-transform: capitalize;" class="form-control" placeholder="Enter Office Name">
                    </div>
                    <div class="form-group">
                      <input type="text" id="abbreviation" name="abbreviation" style="text-transform: capitalize;" style="text-transform: uppercase;" class="form-control" placeholder="Abbreviation">
                    </div>
                    <div class="form-group">
                      <input type="text" id="office_officer" name="office_officer" style="text-transform: capitalize;" class="form-control" placeholder="Enter Accountable Officer">
                    </div>
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-success"><li class="fas fa-save"></li> Update</button>
                </div>
              </form>
            </div>
        </div>
      <div class="modal-footer justify-content-between">
      </div>
    </div>
  </div>
</div>
<!-- offices add-form -->
@endif

@if ($nav == 'property') 
<!-- property-add-form -->
<div class="modal fade" id="property-form">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <div class="card card-navy">
              <div class="card-header">
                <h3 class="card-title">{{ $pr->abbreviation }} FORM</small></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="categoryForm" action="{{ route('property-store') }}" method="POST">
                @csrf
                <div class="card-body">
                  <div class="form-group">
                    <div class="form-group">
                      <label for="">Categories</label>
                      <input type="hidden" name="property_id" value="{{  $pr->id }}">
                      <select id="category" name="category_id" class="form-control select2" data-placeholder="Select Category" style="width: 100%;" onchange="concatenateValue(this)">
                        <option value=""></option>
                        @foreach ($categories as $cat)
                          <option value="{{ $cat->cat_code }}">{{ $cat->cat_code }} {{ $cat->cat_name }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="form-group">
                      <label for="">Account Number : <span class="text-muted">0-00-00-000</span></label>
                      <input type="text" id="account_number" name="account_number" pattern="[0-9]-[0-9][0-9]-[0-9][0-9]-[0-9][0-9][0-9]" value="{{ $pr->default_code }}-{{ $pr->property_code }}-" class="form-control" style="text-transform: capitalize;" placeholder="Enter Category Name" onkeyup="extractLastThree()" oninput="updateInputValue(this, '{{ $pr->default_code }}-{{ $pr->property_code }}-')">
                      <input type="hidden" id="code" name="code">
                    </div>
                    <div class="form-group">
                      <label for="">Account title</label>
                      <input type="text" id="account_title" name="account_title" class="form-control" style="text-transform: capitalize;" placeholder="Enter Account Title">
                    </div>
                    <div class="form-group">
                      <label for="">Description</label>
                      <div class="form-group">
                        <textarea class="form-control" id="description" name="description" rows="3" style="text-transform: capitalize;" placeholder="Enter Description" oninput="this.value = addCommas(this.value)"></textarea>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-success"><li class="fas fa-save"></li> SAVE</button>
                </div>
              </form>
            </div>
        </div>
      <div class="modal-footer justify-content-between">
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-property-form">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <div class="card card-navy">
              <div class="card-header">
                <h3 class="card-title">PROPERTY EDIT FORM</small></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="propertyFormEdit" action="{{ route('property-update') }}" method="POST">
                @csrf
                <div class="card-body">
                  <div class="form-group">
                    <div class="form-group">
                      <label for="">Categories</label>
                      <input type="hidden" id="property_id" name="property_id">
                      <select id="catcode" name="category_id" class="form-control select2" data-placeholder="Select Category" style="width: 100%;" onchange="concatenateValue(this)">
                        <option value=""></option>
                        @foreach ($categories as $cat)
                          <option value="{{ $cat->cat_code }}">{{ $cat->cat_code }} {{ $cat->cat_name }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="form-group">
                      <label for="">Account Number : <span class="text-muted">0-00-00-000</span></label>
                      <input type="text" id="account_number_id" name="account_number" pattern="[0-9]-[0-9][0-9]-[0-9][0-9]-[0-9][0-9][0-9]" class="form-control" style="text-transform: capitalize;" placeholder="Enter Category Name" onkeyup="extractLastThree1()" oninput="updateInputValue(this, '{{ $pr->default_code }}-{{ $pr->property_code }}-')">
                      <input type="hidden" id="code_edit" name="code">
                    </div>
                    <div class="form-group">
                      <label for="">Account title</label>
                      <input type="text" id="account_title_id" id="account_title" name="account_title" class="form-control" style="text-transform: capitalize;" placeholder="Enter Account Title">
                    </div>
                    <div class="form-group">
                      <label for="">Description</label>
                      <div class="form-group">
                        <textarea class="form-control" id="description_id" id="description" name="description" rows="3" style="text-transform: capitalize;" placeholder="Enter Description" oninput="this.value = addCommas(this.value)"></textarea>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-success"><li class="fas fa-save"></li> SAVE</button>
                </div>
              </form>
            </div>
        </div>
      <div class="modal-footer justify-content-between">
      </div>
    </div>
  </div>
</div>
<!-- end property-form -->
@endif

@if ($nav == 'purchases') 
<!-- purchases-add-form -->
<div class="modal fade" id="purchases-form">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <div class="card card-navy">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-exclamation-circle"></i> Inventory</small></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="purchasesForm" action="{{ route('purchases-store') }}" method="POST">
                @csrf
                <div class="card-body">
                  <div class="form-group">
                    <div class="form-group">
                      {{-- <input type="hidden" name="purchases_id" value="{{  $pr->id }}"> --}}
                      <select id="office_id" name="office_id" class="form-control select2" data-placeholder="Select Office" style="width: 100%;">
                        <option value=""></option>
                        @foreach ($offices as $off)
                          <option value="{{ $off->id }}">{{ $off->office_name  }} ({{ $off->abbreviation }})</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="form-group">
                      {{-- <input type="hidden" name="purchases_id" value="{{  $pr->id }}"> --}}
                      <select id="item_id" name="item_id" class="form-control select2" data-placeholder="Select Item" style="width: 100%;">
                        <option value=""></option>
                        @foreach ($items as $it)
                          <option value="{{ $it->id }}">{{ $it->item_description  }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="form-group">
                      <input type="text" id="item_descrip" name="item_descrip" placeholder="Item Description" class="form-control">
                    </div>
                    <div class="form-group">
                      <input type="text" id="serial_number" name="serial_number" placeholder="Serial Number" class="form-control">
                    </div>
                    <div class="form-group">
                      <input type="date" name="date_aquired" class="form-control" required>
                    </div>
                    <div class="form-group">
                      {{-- <input type="hidden" name="purchases_id" value="{{  $pr->id }}"> --}}
                      <select id="unit" name="unit" class="form-control select2" data-placeholder="Select Unit" style="width: 100%;">
                        <option value=""></option>
                          <option>pc</option>
                          <option>set</option>
                          <option>bot</option>
                          <option>pack</option>
                          <option>boxe</option>
                          <option>liter</option>
                          <option>ream</option>
                          <option>bag</option>
                          <option>cu.m</option>
                          <option>kg</option>
                          <option>book</option>
                          <option>sachet</option>
                          <option>bundle</option>
                          <option>pair</option>
                          <option>set</option>
                          <option>roll</option>
                          <option>length</option>
                          <option>gallon</option>
                          <option>sack</option>
                          <option>unit</option>
                          <option>jar</option>
                          <option>pack</option>
                          <option>bottle</option>
                          <option>pail</option>
                          <option>vial</option>
                          <option>dozen</option>
                          <option>meter</option>
                          <option>hundred</option>
                      </select>
                    </div>
                    <div class="form-group">
                      <input type="number" min="1" id="qty" name="qty" oninput="emptyItemCost()" placeholder="Item Qty" class="form-control">
                    </div>
                    <div class="form-group">
                      <input type="text" id="item_cost" name="item_cost"  oninput="showhide(this.value)" pattern="^\d{1,3}(,\d{3})*(\.\d{1,2})?$" placeholder="Item Price" class="form-control">
                    </div>
                    <div class="form-group">
                      <input type="text" id="total_cost" name="total_cost" placeholder="total Cost" class="form-control" readonly>
                    </div>
                    <div id="pnumber" class="form-group">
                    </div>
                    <div id="category-div" class="form-group">
                      <select id="category_id" name="category_id" class="form-control select2" data-placeholder="Select Category" style="width: 100%;">
                        <option value=""></option>
                        @foreach ($categories as $cat)
                          <option value="{{ $cat->cat_code }}">{{ $cat->cat_code  }} - {{ $cat->cat_name  }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div id="account-div" class="form-group">
                      <select id="account_title" name="properties_id" class="form-control select2" data-placeholder="Select Account Title" style="width: 100%;">
                        
                      </select>
                    </div> 
                    <div id="description-div" class="form-group">
                      <select id="description" name="description" class="form-control select2" data-placeholder="Select Description" style="width: 100%;">
                        <option value=""></option>
                        <option value="-1">Others</option>
                      </select>
                      
                      <input style="margin-top: 3px;" type="text" id="other_description" name="other_description" placeholder="Others" class="form-control">
                    </div>

                    <div class="form-group">
                    </div>

                  </div>
                </div>
                <!-- /.card-body -->
                <div class="modal-footer justify-content-right">
                  <button class="btn btn-success" type="submit"><li class="fa fa-save"></li> Save</button>
                  <button class="btn btn-danger" data-dismiss="modal"><li class="fa fa-close"></li> Close</button>
                </div>
              </form>
            </div>
        </div>
      <div class="modal-footer justify-content-between">
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="print-">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-body">
        
      </div>
      <div class="modal-footer justify-content-right">
        <button class="btn btn-success"><li class="fa fa-save"></li> Save</button>
        <button class="btn btn-danger" data-dismiss="modal"><li class="fa fa-close"></li> Close</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="print-forms" >
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-body">
     
      </div>
      <div class="modal-footer justify-content-right">
        <button class="btn btn-success" onclick="printContent()"><li class="fa fa-print"></li> Print</button>
        <button class="btn btn-danger" data-dismiss="modal"><li class="fa fa-close"></li> Close</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="print-form1" >
  <div class="modal-dialog modal-xxl">
    <div class="modal-content">
      <div class="modal-body">
        @if(session()->has('property') && session('property') == 3)
          @include('admin.print_inventory_ppe')
        @elseif(session()->has('property') && session('property') == 1 || session('property') == 2)
          @include('admin.print_inventory_splvhv')
        @elseif(session()->has('property') && session('property') == "50K+")
          @include('admin.print_inventory_fiftythouplus')
        @endif
      </div>
      <div class="modal-footer justify-content-right">
        <button class="btn btn-success" onclick="printContent1()"><li class="fa fa-print"></li> Print</button>
        <button class="btn btn-danger" data-dismiss="modal"><li class="fa fa-close"></li> Close</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="print-form2" >
  <div class="modal-dialog modal-xxl">
    <div class="modal-content">
      <div class="modal-body">
          @include('admin.print_inventory_fiftythouplus')
      </div>
      <div class="modal-footer justify-content-right">
        <button class="btn btn-success" onclick="printContent2()"><li class="fa fa-print"></li> Print</button>
        <button class="btn btn-danger" data-dismiss="modal"><li class="fa fa-close"></li> Close</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="inventory-stat">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-body">
        <div class="card card-navy">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-exclamation-circle"></i> Inventory Status</small></h3>
            </div>
            <form id="purchasesForm" action="{{ route('update-status') }}" method="POST">
                @csrf
              <div class="card-body">
                <div class="card">
                      <input type="text" id="inventory_id" name="inventory_id" class="form-control" hidden>
                    </div>
                    <div class="form-group">
                      <input type="text" id="date_stat" name="date_stat" value="{{ date("Y-m-d") }}" class="form-control" hidden>
                    </div>
                    <div class="form-group">
                      {{-- <input type="hidden" name="purchases_id" value="{{  $pr->id }}"> --}}
                      <select id="inventory_stat" name="inventory_stat" class="form-control select2" data-placeholder="Select Status" style="width: 100%;">
                        <option value=""></option>
                        <option>Good Condition</option>
                        <option>Unserviceable</option>
                        <option>Destroyed</option>
                        <option>Deffective</option>
                        <option>Damaged</option>
                        <option>Lost</option>
                      </select>
                    </div>
            </div>
            <div class="modal-footer justify-content-right">
              <button class="btn btn-success" type="submit"><li class="fa fa-save"></li> Save</button>
              <button class="btn btn-danger" data-dismiss="modal"><li class="fa fa-close"></li> Close</button>
            </div>
          </form>
        </div>
    </div>
  </div>
</div>
<!-- end property-form -->
@endif

