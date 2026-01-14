
<div class="card card-primary">
              <div class="card-header" style="background: #7A2021;">
                <h3 class="card-title">Declaration</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="quickForm" action="{{route('declaration')}}" method="post">
              {!! csrf_field() !!}
                <div class="card-body">
                  
                  <div class="form-group mb-0">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" name="terms" class="custom-control-input" id="exampleCheck1" required>
                      <label class="custom-control-label" for="exampleCheck1">I, do hearby declare that the information furnished above are true to the best fo my knowledge and belief.If any information found to be falsed, it will leade to the rejection of my registration and forfeit my registration fee.</label>
                    </div>
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary" style="background: #B22222; border-color:#B22222;">Submit Application</button>
                </div>


              </form>
</div>
<!-- /.card -->



<script>
$(function () {
  $.validator.setDefaults({
    submitHandler: function () {
      alert( "Form successful submitted!" );
    }
  });
  $('#quickForm').validate({
    rules: {
      terms: {
        required: true
      },
    },
    messages: {
      terms: "Please accept our terms"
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