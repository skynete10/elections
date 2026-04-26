@extends('layouts.app')

@section('content')
<style>
    /* Increase font size */
    .custom-control-label {
      font-size: 20px;
    }

    /* Increase switch button size */
    .custom-control-input {
      width: 40px;
      height: 24px;
    }
  </style>
<section dir="rtl">
  <!-- Registration Form with Picture Upload -->
  <!-- Registration Form with Picture Upload -->
  <!-- Registration Form with Picture Upload -->
  <div class="container mt-5" style="text-align: right;">
  <h1 class="mb-4">إعدادات</h1>
  <div class="dropdown-divider"></div>
  <!-- Switch buttons -->
  <div class="custom-control custom-switch mb-3">
    <input type="checkbox" class="custom-control-input" id="sett_idcard" name="input_sett_idcard" checked>
    <label class="custom-control-label" for="sett_idcard">تفعيل البطاقة الشخصية</label>
  </div>
  
  <div class="custom-control custom-switch mb-3">
    <input type="checkbox" class="custom-control-input" id="sett_resetusercode" name="input_sett_resetusercode">
    <label class="custom-control-label" for="sett_resetusercode">تفعيل إعادة تنشيط رمز الناخب من صفحة المرشد</label>
  </div>
</div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
  $('#sett_idcard').change(function() {
   
   var sett_name_var = $(this).attr('id');
   var sett_value_var = $(this).prop('checked');
   savesettings(sett_name_var,sett_value_var);
});
$('#sett_resetusercode').change(function() {
 
   var sett_name_var = $(this).attr('id');
   var sett_value_var = $(this).prop('checked');
   savesettings(sett_name_var,sett_value_var);
});
function savesettings(sett_name,sett_value){
  var postData = {};

postData['sett_name'] = sett_name;
postData['sett_value'] = sett_value;



const url = '/savesettings';

fetch(url, {
   method: 'POST',
   headers: {
       'Content-Type': 'application/json',
       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
   },
   body: JSON.stringify(postData)
})
.then(response => {
   if (response.ok) {
       
   }
})
.then(data => {
   console.log('Response:', data);
})
.catch(error => {
   console.error('Error:', error);
});
  
}
 
</script>
@if ($settings)
@foreach ($settings as $settingOBJ)
<script>
  var sett_idcard='{{$settingOBJ->settings_name}}';
  var settvalue='{{$settingOBJ->settings_value}}';
 
  
  $("#" + sett_idcard).prop("checked", settvalue == 1);
  
</script>
@endforeach
@endif

@endsection