<script>
  $('#account-div').hide();
  $('#description-div').hide();
  $('#other_description').hide();
  $('#category-div').hide();
  function showhide(val) {
  
  const costid = document.getElementById("item_cost");
  var num = parseFloat(val.replace(/[^\d\.]/g, ''));
  var formatted = num.toLocaleString('en-US');
  document.getElementById('item_cost').value = formatted;
  var qty = document.getElementById('qty').value;
  if (qty === "") {
    qty = 1;
  }

  var val = parseFloat(formatted.replace(/[^\d\.]/g, ''));
  var valWithoutCommas = val.toString().replace(/,/g, "");
  var totalcost = valWithoutCommas * qty;

  document.getElementById("total_cost").value=totalcost.toLocaleString();
  const propertyNumberContainer = document.getElementById("pnumber");
  costid.addEventListener("keyup", function() {

    propertyNumberContainer.innerHTML = "";

    if (valWithoutCommas > 5000 && valWithoutCommas <= 50000) {
      const newSelect = document.createElement("select");
      const option1 = document.createElement("option");
      newSelect.className = "form-control select2";
      newSelect.setAttribute("name", "property_id");
      newSelect.setAttribute("id", "property_id");
      option1.value = "1";
      option1.text = "Semi Expandable Property High Value (SPHV)";
      newSelect.add(option1);
      
      const label = document.createElement("label");
      label.textContent = "Property Type";
      propertyNumberContainer.appendChild(label);
      propertyNumberContainer.appendChild(newSelect);

      $('#account-div').hide();
      $('#category-div').hide();
      $('#description-div').hide();
    }

    if (valWithoutCommas >= 1 && valWithoutCommas <= 5000) {
      const newSelect = document.createElement("select");
      const option1 = document.createElement("option");
      newSelect.className = "form-control select2";
      newSelect.setAttribute("name", "property_id");
      newSelect.setAttribute("id", "property_id");
      option1.value = "2";
      option1.text = "Semi Expandable Property Low Value (SPLV)";
      newSelect.add(option1);
      
      const label = document.createElement("label");
      label.textContent = "Property Type";
      propertyNumberContainer.appendChild(label);
      propertyNumberContainer.appendChild(newSelect);

      $('#account-div').hide();
      $('#category-div').hide();
      $('#description-div').hide();
    }

    if (valWithoutCommas > 50000 && valWithoutCommas <= 9999999) {
      const newSelect = document.createElement("select");
      const option1 = document.createElement("option");
      newSelect.setAttribute("id", "property_select");

      newSelect.className = "form-control select2";
      newSelect.setAttribute("name", "property_id");
      newSelect.setAttribute("id", "property_id");
      option1.value = "3";
      option1.text = "Property, Plant & Equipment (PPE)";
      newSelect.add(option1);

      const label = document.createElement("label");
      label.textContent = "Property Type";
      propertyNumberContainer.appendChild(label);
      propertyNumberContainer.appendChild(newSelect);

      $('#account-div').show();
      $('#category-div').show();
      $('#description-div').show();
    }

  });
 
}
</script>

<script>
  function emptyItemCost() {
    var qty = document.getElementById('item_cost').value="";
  }
</script>
<script>
  $(document).ready(function() {

    $('#category_id').on('change', function() {
      var categoryId = $(this).val();
      if (categoryId) {
        $.ajax({
          url: "{{ route('categories', ':id') }}".replace(':id', categoryId),
          type: "GET",
          success: function(response) {
            console.log(response);
            $('#account_title').empty();
            $('#account_title').append("<option value=''></option>");
            $('#account_title').append(response.options);
          }
        });
      }
    });

    $('#account_title').on('change', function() {
      var propertiesID = $(this).val();
      if (propertiesID) {
        $.ajax({
          url: "{{ route('descriptions', ':id') }}".replace(':id', propertiesID),
          type: "GET",
          success: function(response) {
            console.log(response);
            $('#description').empty();
            $('#description').append("<option value=''></option>");
            $('#description').append(response.options);
            $('#description').append("<option value='-1'>Others</option>");
          }
        });
      }
    });
    
    $('#description').on('change', function() {
        if (this.value == '-1') {
            $('#other_description').show();
        } else {
            $('#other_description').hide();
        }
    });

  });

</script>
    
<script>
  $(function () {
    // $.validator.setDefaults({
    //   submitHandler: function () {
    //     alert( "Form successful submitted!" );
    //   }
    // });
    $('#purchasesForm').validate({
      rules: {
        office_id: {
          required: true,
        },
        item_id: {
          required: true,
        },
        item_descrip: {
          required: true,
        },
        serial_number: {
          required: true,
        },
        unit: {
          required: true,
        },
        item_cost: {
          required: true,
        },
        qty: {
          required: true,
        },
        category_id: {
          required: true,
        },
        properties_id: {
          required: true,
        },
        description: {
          required: true,
        },
        other_description: {
          required: true,
        },
      },
      messages: {
        office_id: {
          required: "Please select option",
        },
        item_id: {
          required: "Please select option",
        },
        item_descrip: {
          required: "Please item description",
        },
        serial_number: {
          required: "Please enter serial number",
        },
        unit: {
          required: "Please select option",
        },
        item_cost: {
          required: "Please enter item cost",
        },
        item_cost: {
          required: "Please enter qty",
        },
        category_id: {
          required: "Please select option",
        },
        properties_id: {
          required: "Please select option",
        },
        description: {
          required: "Please select option",
        },
        other_description: {
          required: "Please select option",
        }

      },
      
      errorElement: 'span',
      errorPlacement: function (error, element) {
        error.addClass('invalid-feedback');
        element.closest('.form-group').append(error);
      },
      highlight: function (element, errorClass, validClass) {
        $(element).addClass('is-invalid');
      },
      unhighlight: function (element, errorClass, validClass) {
        $(element).removeClass('is-invalid');
      }
    });
  });
</script>
<script>
  $(document).on('click', '.purchases-delete', function(e){
      var id = $(this).val();
      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
      });

      Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to revert this!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
      if (result.isConfirmed) {
          $.ajax({
              type: "GET",
              url: "{{ route('purchases-delete', ":id") }}".replace(':id', id),
              success: function (response) {  
                  $("#tr-"+id).delay(1000).fadeOut();
                  Swal.fire({
                  title:'Deleted!',
                  text:'Successfully Deleted!',
                  type:'success',
                  icon: 'warning',
                  showConfirmButton: false,
                  timer: 1000
                  
                  })
              }
          });
      }
      })
  });
</script>
<script>
function printInventory(purchase_id) {
    $.ajax({
        url: "{{ route('printInventory', ':id') }}".replace(':id', purchase_id),
        method: 'GET',
        success: function(response) {
            // Set the content of the modal body to the HTML response
            $('#print-forms .modal-body').html('<div id="print-content">' + response + '</div>');

            // Show the modal
            $('#print-forms').modal('show');    
        }
    });
}

function printCheck(id, val) {
    $.ajax({
        url: "{{ route('printCheck') }}",
        method: 'GET',
        data: {
            id: id
        },
        success: function(response) {
            // Handle the success response here
        }
    });
}

function printContent() {
  var printContents = document.querySelector('#print-forms .modal-body').innerHTML;
  var originalContents = document.body.innerHTML;
  document.body.innerHTML = printContents;
  window.print();
  document.body.innerHTML = originalContents;
}

function printContent1() {
  var printContents = document.querySelector('#print-form1 .modal-body').innerHTML;
  var originalContents = document.body.innerHTML;
  document.body.innerHTML = printContents;
  window.print();
  document.body.innerHTML = originalContents;
}

function printContent2() {
  var printContents = document.querySelector('#print-form2 .modal-body').innerHTML;
  var originalContents = document.body.innerHTML;
  document.body.innerHTML = printContents;
  window.print();
  document.body.innerHTML = originalContents;
}

window.onafterprint = function() {
  window.location.reload(true);
};

function dateRange(val){
  $("#date2").val(val);
  $("#date2").attr("min", val);
}

function inventoryStat(id){
  document.getElementById("inventory_id").value=id;
}

function dateRange1(val){
  var date1 = document.getElementById("date1").value;
  if(date1 == ""){
    document.getElementById("date1").value=val;
  }
  $("#date2").attr("min", val);
}
</script>


