@if ($nav = 'user') 
<script>
  $(document).on('click', '.user-delete', function(e){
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
              url: "{{ route('user-delete', ":id") }}".replace(':id', id),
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
  function previewImage(event) {
    var input = event.target;
    var preview = document.getElementById('image-preview');

    if (input.files && input.files[0]) {
      var reader = new FileReader();

      reader.onload = function (e) {
        preview.setAttribute('src', e.target.result);
      }

      reader.readAsDataURL(input.files[0]);
    }
  }

    $(function () {
    // $.validator.setDefaults({
    //   submitHandler: function () {
    //     alert( "Form successful submitted!" );
    //   }
    // });
    $('#userForm').validate({
      rules: {
        fname: {
          required: true,
        },
        lname: {
          required: true,
        },
        role: {
          required: true,
        },
        username: {
          required: true,
          minlength: 6
        },
        password: {
          required: true,
          minlength: 6
        },
        profile: {
          required: true,
        },
      },
      messages: {
        fname: {
          required: "Please enter a first name",
        },
        lname: {
          required: "Please enter a last name",
        },
        role: {
          required: "Please select a role",
        },
        username: {
          required: "Please provide a username",
          minlength: "Your username must be at least 6 characters long"
        },
        password: {
          required: "Please provide a password",
          minlength: "Your password must be at least 6 characters long"
        },
        profile: {
          required: "Please select a profile",
        },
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
  function previewImage(event) {
    var input = event.target;
    var preview = document.getElementById('image-preview');

    if (input.files && input.files[0]) {
      var reader = new FileReader();

      reader.onload = function (e) {
        preview.setAttribute('src', e.target.result);
      }

      reader.readAsDataURL(input.files[0]);
    }
  }
</script>
@endif