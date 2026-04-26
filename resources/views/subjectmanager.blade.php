@extends('layouts.app')

@section('content')

<section dir="rtl">
  <!-- Registration Form with Picture Upload -->
  <!-- Registration Form with Picture Upload -->
  <!-- Registration Form with Picture Upload -->
  <div class="container mt-5">
    <div class="row" style="font-size: 18px;">
      <div class="col-md-6" style="text-align: right;">
        <h2>إضافة موضوع</h2>
        <div class="dropdown-divider"></div>
        <form id="usermanagerform" action="/savesubjectinfo" method="post" enctype="multipart/form-data">
          @csrf
          <input type="hidden" id="input_subject_code" name="input_subject_code" class="form-control" autocomplete="off" value="">
          <div class="form-group">
            <label for="fullname">عنوان الموضوع*</label>
            <input type="text" class="form-control" id="input_subjecttitle" name="input_subjecttitle" required oninvalid="this.setCustomValidity('أدخل عنوان الموضوعphp artisan ')" oninput="this.setCustomValidity('')">
          </div>
          <div class="form-group">
            <label for="address">معلومات عن الموضوع</label>
            <textarea class="form-control" id="input_desc" name="input_desc"></textarea>
          </div>
          
      </div>
      <div class="col-md-6 text-center" id="profilePicture" data-path="{{ public_path('profile_picture') }}">
          <h2>إضافة صورة</h2>
          <div class="dropdown-divider"></div>
          <label class="btn btn-secondary btn-sm" style="font-size: 18px;">
            <i class="fas fa-upload"></i> تحميل صورة
            <input type="file" id="subject_picture" name="subject_picture" style="display:none;" accept="image/*" onchange="previewImage(this)" />
          </label>
          <p class="mt-2">الصيغ المدعومة: JPG، PNG، GIF</p>

          <!-- Picture Preview -->
          <div id="image-preview" class="mt-3"></div>
        </div>
      
      <button type="submit" class="btn btn-primary">حفظ المعلومات</button>
      <!-- Clear Button -->
      <button type="button" class="btn btn-secondary ml-2" onclick="clearForm()">مسح</button>
      </form>
    </div>
  </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
  $(document).ready(function() {
    // Get the current date
    var currentDate = new Date();

    // Format the date as "YYYY-MM-DD" (required by the date input)
    var formattedDate = currentDate.toISOString().split('T')[0];

    // Set the default date for the input
    $('#input_age').val(formattedDate);
  });

  function previewImage(input) {
    var preview = document.getElementById('image-preview');
    preview.innerHTML = '';

    if (input.files && input.files[0]) {
      var reader = new FileReader();

      reader.onload = function(e) {
        var img = document.createElement('img');
        img.src = e.target.result;
        img.className = 'img-fluid';
        img.style.maxWidth = '200px'; // Set the maximum width to 100px
        preview.appendChild(img);
      };

      reader.readAsDataURL(input.files[0]);
    }
  }

  function clearForm() {

    var form = document.getElementById('usermanagerform');
    form.reset();
    document.getElementById('image-preview').innerHTML = '';
    var currentDate = new Date();

    // Format the date as "YYYY-MM-DD" (required by the date input)
    var formattedDate = currentDate.toISOString().split('T')[0];

    // Set the default date for the input
    $('#input_age').val(formattedDate);
    $('#input_fullname').focus();
  }
</script>

@endsection