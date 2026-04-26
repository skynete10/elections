<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ config('app.name', 'Laravel') }}</title>

  <!-- Bootstrap CSS CDN -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <!-- Font Awesome CSS CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  <!-- MDBootstrap CSS CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.19.1/css/mdb.min.css">
  <!-- MDBootstrap DataTables CSS CDN -->

  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">



  <!-- jQuery CDN -->

  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>



</head>

<body>
  <style>
   
    .btn-circle.btn-xl {
      width: 70px;
      height: 70px;
      padding: 10px 16px;
      border-radius: 35px;
      font-size: 24px;
      line-height: 1.33;
    }

    .btn-circle {
      width: 30px;
      height: 30px;
      padding: 6px 0px;
      border-radius: 15px;
      text-align: center;
      font-size: 12px;
      line-height: 1.42857;
    }

    .card-img-top {
      height: 140px;
      width: 140px;
    }

    #id_cardmodal input[type="text"] {
      font-size: 18px;
      font-weight: bold;
    }

    #idcardtable1 tr td,
    #idcardworkat tr td,
    #residencetable tr td,
    #idcardtable2 tr td {
      font-size: 15px;
      font-weight: bold;
    }

    /* Media query for mobile devices */
    @media (max-width: 767px) {
      .modal-dialog {
        width: 100% !important;
        /* Override Bootstrap's default width */
        max-width: 100% !important;
        /* Ensure the modal doesn't exceed the viewport width */
      }

      #id_cardmodal input[type="text"],
      #id_cardmodal label:not(.lblidcardtitle),
      #id_cardmodal select,
      #id_cardmodal input[type="date"],
      #id_cardmodal input[type="number"] {
        font-size: 10px;
      }

      #id_cardmodal td,
      #id_cardmodal th {
        padding: 0px;
      }

    }

    .lblidcardtitle {
      font-size: 25px;
    }




    /* Custom styling for tables */
    .custom-table {
      background-color: #e6e8eb;
      /* Light gray background */
    }


    #pageMessages {
      position: fixed;
      bottom: 15px;
      right: 15px;
      width: 100%;
    }

    .alert {
      position: relative;
      font-size: 18px;
      text-align: right;
    }

    .alert .close {
      position: absolute;
      top: 5px;
      right: 5px;
      font-size: 1em;
    }

    .alert .fa {
      margin-right: .3em;
    }

    #overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      /* Semi-transparent black overlay */
      z-index: 9999;
      /* Ensure overlay is on top of everything */
      display: none;
      /* Initially hidden */
    }

    .no_drop {
      cursor: no-drop;
    }

    .custom-label {
      display: inline-block;
      padding: 0.25rem 0.5rem;
      border-radius: 0.25rem;
      font-size: 0.875rem;
      font-weight: 500;
      color: #fff;
      background-color: #6c757d;
    }

    .navbar-nav {
      font-size: 18px;
      /* Adjust the font size as needed */
    }

    .navbar-brand img {
      border-radius: 50%;
    }

    /* Custom CSS for DataTable header font weight */
    #dtcandidates thead th,
    #dtcandidateslist thead th {
      font-weight: bold;
      font-size: 16px;
    }

    #dtcandidates tbody td,
    #dtcandidateslist tbody td {
      font-size: 16px;
    }

    td {
      border: 1px solid #dddddd;
      text-align: center;
      vertical-align: middle;
    }

    .election-toggle {
      position: relative;
      display: inline-block;
      width: 60px;
      /* Adjusted width */
      height: 24px;
      /* Adjusted height */
    }

    .election-toggle input {
      display: none;
    }

    .election-toggle-slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      transition: .4s;
      border-radius: 24px;
      /* Adjusted border-radius */
    }

    .election-toggle-slider:before {
      position: absolute;
      content: "";
      height: 18px;
      /* Adjusted height */
      width: 18px;
      /* Adjusted width */
      left: 3px;
      /* Adjusted position */
      bottom: 3px;
      /* Adjusted position */
      background-color: white;
      transition: .4s;
      border-radius: 50%;
    }

    input:checked+.election-toggle-slider {
      background-color: #2196F3;
    }

    input:checked+.election-toggle-slider:before {
      -webkit-transform: translateX(36px);
      /* Adjusted translation */
      -ms-transform: translateX(36px);
      /* Adjusted translation */
      transform: translateX(36px);
      /* Adjusted translation */
    }

    /* Rounded sliders */
    .election-toggle-slider.round {
      border-radius: 24px;
      /* Adjusted border-radius */
    }

    .election-toggle-slider.round:before {
      border-radius: 50%;
    }

    .highlight {
      background-color: lightblue;
    }

    /* Adjust row height */
    #dtcandidates tbody tr {
      line-height: 0.7rem;
      /* Adjust the value as needed */
    }

    #dtcandidates.disabled-overlay {
      pointer-events: all;
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: transparent;
    }
  </style>
  <!-- Overlay -->
  <div id="overlay"></div>
  <div class="loading-container" style="display:none;">
    <div class="progress">
      <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
  </div>
  <div id="pageMessages">

  </div>


  <?php
     $sett_id_var=false;
     if($setting==null){
      $sett_id_var=true;
     }
      
     if(isset($setting->settings_value)){
      
       if($setting->settings_value=='1'){
        $sett_id_var=true;
       }
      }
     ?>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <a class="navbar-brand" href="{{ route('home') }}">
    
      @if($users)
      @if($users->picture)
      <img src="{{ URL('../profile_picture/' . $users->picture) }}" alt="Profile Picture" width="30" height="30" class="d-inline-block align-top">
      @else
      <img src="{{ URL('images/logo.webp') }}" alt="Profile Picture" width="30" height="30" class="d-inline-block align-top">
      @endif
      {{$users->full_name}}
      @endif
    </a>
    <a class="navbar-brand" href="{{ route('leaderdash') }}">
      @if($isleader)
      <span>أفراد المجموعة</span>
      @endif
    </a>
   
    


      <!-- Logout Icon -->
      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('logout', ['profile_code' => $users->profile_code])}}">
            <i class="fas fa-sign-out-alt"></i> خروج
          </a>
        </li>
      </ul>
    
  </nav>

  <div class="loading-container" style="display:none;">
    <div class="progress">
      <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
  </div>
  <main class="py-4">
    @yield('content')
  </main>


  <script src="https://cdnjs.cloudflare.com/ajax/libs/js-sha3/0.8.0/sha3.min.js"></script>

  <!-- Bootstrap JS and Popper.js CDN -->

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

  <!-- Font Awesome JS CDN -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>

  <!-- MDBootstrap JS CDN -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.19.1/js/mdb.min.js"></script>
</body>
<section dir="rtl">


  <div class="container mt-5 ">

    <div class="container mt-4" style="text-align: center;">
      <span class="custom-label">
        <h4 class="text-xl">@if($electionobj)
          العملية الإنتخابية :
          {{$electionobj->election_name}}
          @endif
        </h4>
        <h5 class="text-xl" id="round_count">
        </h5>
      </span>
    </div>

    <div class="row">

      <div class="col-6 d-flex" style="text-align: right;">
        <button class="btn @if(!$results_exists) btn-text-muted @else btn-secondary @endif btn-sm no_drop" style="font-size: 16px;" onclick="showguestresults();" id="btn_results" @if(!$results_exists) disabled @endif>
          @if(!$results_exists) لم تصدر النتائج بعد @else النتائج @endif</button>
      </div>
      @if(!$isvotedbefore)
      <div class="col-6">
        <button class="btn btn-primary btn-sm" style="font-size: 16px;" onclick="showsubmitmodal();" id="btn_vote">تصويت</button>
      </div>
      @endif
    </div>

    <div class="dropdown-divider"></div>
    <div class="container mt-5">
      <table id="dtcandidateslist" class="table">
        <thead class="text-center">
          <tr>
            <th>اللائحة</th>
            <th>المرشحين</th>
            <th>للفوز</th>
            <th>المختارين</th>
            <th style="display:none;">candidate_list_code</th>


          </tr>
        </thead>
        <tbody class="text-center">
          @if($candidate_groups)
          @foreach ($candidate_groups as $candidate_groupobj)
          <?php
          $resvar = 0;
          if (isset($results_exists[$candidate_groupobj->group_code])) {
            $resvar = $results_exists[$candidate_groupobj->group_code];
          }
          if($candidate_groupobj->win_number-$resvar>0){
          ?>
          <tr>
            <th>{{$candidate_groupobj->group_name}}</th>
            <th>{{$candidate_groupobj->candidates_number}}</th>
            <th>{{$candidate_groupobj->win_number-$resvar}}</th>
            <th>0</th>
            <th style="display:none;">{{$candidate_groupobj->group_code}}</th>


          </tr>
          <?php }?>
          @endforeach
          @endif
        </tbody>

      </table>
      <h4>
        <div class="container mt-5" style="display:none;">
          @if($candidates)
          <div style="display: flex; justify-content: space-between;">
            <span id="candidatenumber">عدد المرشحين : {{sizeof($candidates)}}</span>
            <span id="listwinnumber">العدد المطلوب للفوز: {{sizeof($candidates)}}</span>
          </div>
          @endif
        </div>
      </h4>
      <div class="row">
        <div class="col-md-12">
          <div class="input-group mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="بحث في الأسماء" autocomplete="off">

          </div>
        </div>

      </div>
      <div class="row" style="display:none;">
        <div class="col-md-12">
          <label for="combobox" class="form-label" style="display:block; width:x; height:y; text-align:right;font-size: 18px;font-weight: bold;">اختيار لائحة</label>
          <select id="election_list_combo" class="mdb-select form-control">
            @if($candidate_groups)
            @foreach ($candidate_groups as $candidate_groupobj)
            <?php
          $resvar = 0;
          if (isset($results_exists[$candidate_groupobj->group_code])) {
            $resvar = $results_exists[$candidate_groupobj->group_code];
          }
          if($candidate_groupobj->win_number-$resvar>0){
          ?>
            <option value="{{$candidate_groupobj->group_code}}">{{$candidate_groupobj->group_name}}</option>
            <?php }?>
            @endforeach
            @endif
          </select>
        </div>
      </div>
    </div>
    <table id="dtcandidates" class="table">
      <thead class="text-center">
        <tr>
          <th>الإسم</th>
          <th class="d-none d-sm-table-cell">الجنس</th>
          <th class="d-none d-sm-table-cell">العنوان</th>
          <th style="display:none;">الصورة</th>
          <th style="display:none;">الملفات</th>
          <th @if(!$sett_id_var) style="display:none;" @endif>بطاقة تعريفية</th>
          <th style="display:none;">profile_code</th>


        </tr>
      </thead>
      <tbody class="text-center">

      </tbody>

    </table>

  </div>
  <div class="modal fade " id="vote_submit_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" dir="rtl">
    <div class="modal-dialog modal-xl" role="document" style="width: 100%;">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">الموافقة على التصويت</h5>
          <h5 class="modal-title" id="leadergrouptitle"></h5>
          <input type="hidden" id="input_leadername" name="input_leadername" class="form-control" autocomplete="off" value="">
          <input type="hidden" id="input_groupname" name="input_groupname" class="form-control" autocomplete="off" value="">

          <button type="button" class="close ml-0" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>

        </div>
        <div class="modal-body">

          <!-- First DataTable -->
          <div class="container mt-4">

            <div class="row">
              <!-- First DataTable -->
              <div class="col-md-12">
                <table id="datatable_vote_modal" class="table table-striped table-bordered table-sm">
                  <thead>

                    <tr class="text-center" style="font-weight: bold;">
                      <th>اللائحة</th>
                      <th>اسم المرشح</th>
                      <th style="display: none;">عدد المختارين</th>

                    </tr>
                  </thead>
                  <tbody>

                    <!-- Add more rows as needed -->
                  </tbody>
                </table>
              </div>

            </div>
            <div class="modal-footer ">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">عودة</button>
              @if($isvoter)
              <button type="button" class="btn btn-primary" onclick="submitVotes();" id="btn_sendvote">تصويت</button>
              @endif
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade " id="promptdialog" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" dir="rtl">
    <div class="modal-dialog modal-xl" role="document" style="width: 70%;">
      <div class="modal-dialog">
        <div class="modal-content">

          <div class="modal-body">
            <!-- Alert message prompt content -->
            <div class="alert alert-warning" role="alert" id="alert_message">

            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>

          </div>

        </div>
      </div>
    </div>
  </div>
  <div class="modal fade " id="id_cardmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" dir="rtl">
    <form id="idcardmanagerform" action="/saveprofileextrainfo" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" id="idcard_input_profile_code" name="idcard_input_profile_code" class="form-control" autocomplete="off" value="">
      <input type="hidden" id="idcard_alldata" name="idcard_alldata" class="form-control" autocomplete="off" value="">
      <div class="modal-dialog modal-xl" role="document" style="width: 60%;">
        <div class="modal-content">
          <div class="modal-body">
            <!-- CSS only -->
            <button type="button" class="btn btn-info btn-circle" id="btn_idcard_clear" onclick="resetidcardcomp();"><i class="fa fa-arrows-rotate"></i>

            </button>
            <button type="button" class="btn btn-info btn-circle" id="btn_idcard_edit" onclick="showeditidcardcomp();"><i class="fa fa-edit"></i>
            </button>
            <button type="submit" class="btn btn-success btn-circle " id="btn_idcard_success"><i class="fa fa-check"></i>
            </button>
            <button type="button" class="btn btn-danger btn-circle" id="btn_idcard_close" data-bs-dismiss="modal"><i class="fa fa-remove"></i>
            </button>

            <div class="row align-items-center">
              <div class="col-md-4 text-center">
                <div>
                  <div id="image-preview" class="mt-3">
                    <img src="path_to_your_image.jpg" class="rounded-circle card-img-top mt-3 img-fluid" id="idcard_picture">
                  </div>

                </div>

                <label class="btn btn-secondary btn-sm" style="font-size: 18px;" id="lblimageidcard">
                  <i class="fas fa-upload"></i> تحميل صورة
                  <input type="file" id="profile_picture" name="profile_picture" style="display:none;" accept="image/*" onchange="previewImage(this)" />
                </label>

                <p class="mt-2" id="lblidcardbtnimage">الصيغ المدعومة: JPG، PNG، GIF</p>
              </div>
              <div class="col-md-4">
                <div class="container" style="text-align: center;">
                  <label class="lblidcardtitle">بطاقة تعريفية للمرشح</label>
                </div>
              </div>
            </div>
            <div class="dropdown-divider"></div>
            <div class="row">
              <div class="col">

                <div class="container">
                  <div class="row">
                    <div class="col-md-12">
                      <table class="table custom-table" style="table-layout: fixed;" id="idcardtable1">

                        <tbody>
                          <tr>
                            <td style="border-bottom: none;text-align: right;width:50%">
                              <label class="text-xs" id="idcard_lbl_fullname"></label>
                              <input type="text" class="form-control " id="idcard_input_fullname" name="idcard_input_fullname" placeholder="الاسم الثلاثي" required autocomplete="off" style="display: none;">
                            </td>

                          </tr>
                          <tr>
                            <td style="width:50%"><label>المواليد: </label>
                              <label id="idcard_lbl_age" style="font-weight: lighter;">age</label>
                              <input type="date" id="idcard_input_age" name="idcard_input_age" style="display: none;" class="form-control">
                            </td>
                            <td style="width:30%">
                              <label>الجنسية: </label>
                              <label id="idcard_lbl_nationality" style="font-weight: lighter;"></label>
                              <input type="text" class="form-control" id="idcard_input_nationality" name="idcard_input_nationality" style="display: none;">

                            </td>
                            <td style="width:20%">
                              <label>الفئة: </label>
                              <label id="idcard_lbl_category" style="font-weight: lighter;"></label>
                              <select id="idcard_input_category" name="idcard_input_category" class="mdb-select form-control">

                              </select>
                            </td>
                          </tr>
                          <!-- More rows if needed -->
                        </tbody>
                      </table>
                    </div>
                    <div class="col-md-12">
                      <table class="table table-bordered" style="table-layout: fixed;" id="idcardtable2">
                        <tbody>
                          <tr>
                            <td>
                              <label>الوضع الاجتماعي: </label>
                              <label id="idcard_lbl_social_situation" style="font-weight: lighter;"></label>
                              <select id="idcard_input_social_situation" name="idcard_input_social_situation" class="mdb-select form-control">

                              </select>
                            </td>
                            <td>
                              <label>عدد الأولاد <span id="lblchilnbhint">(_/_/)</span> : </label>
                              <label id="idcard_lbl_children" style="font-weight: lighter;"></label>
                              <input type="text" class="form-control" id="idcard_input_children" name="idcard_input_children" placeholder="عدد الأولاد" autocomplete="off" style="display: none;">
                            </td>
                            <td>
                              <label>سنة الولادة: </label>
                              <label id="idcard_lbl_children_age" style="font-weight: lighter;"></label>
                              <input type="text" class="form-control" id="idcard_input_children_age" name="idcard_input_children_age" placeholder="أعمارهم" autocomplete="off" style="display: none;">
                            </td>
                          </tr>

                          <!-- More rows if needed -->
                        </tbody>
                      </table>
                    </div>
                    <div class="col-md-12">
                      <table class="table table-bordered" id="residencetable">
                        <tbody>
                          <tr>
                            <td rowspan="2" style="width:120px; height:20px;"><label>السكن الحالي</label></td>
                            <td colspan="2" style="width:150px; height:20px">
                              <label id="idcard_lbl_residence" style="font-weight: lighter;"></label>
                              <input type="text" class="form-control" id="idcard_input_residence" name="idcard_input_residence" placeholder="السكن الحالي" autocomplete="off" style="display: none;">
                            </td>

                          </tr>

                          <!-- More rows if needed -->
                        </tbody>
                      </table>
                    </div>
                    <div class="col-md-12">
                      <table class="table table-bordered" style="table-layout: fixed;" id="idcardtable2">
                        <tbody>
                          <tr>
                            <td>
                              <label>التعليم: </label>
                              <label id="idcard_lbl_education" style="font-weight: lighter;"></label>
                              <input type="text" class="form-control" id="idcard_input_education" name="idcard_input_education" placeholder="التعليم" autocomplete="off" style="display: none;">
                            </td>
                            <td>
                              <label>العمل الحالي: </label>
                              <label id="idcard_lbl_current_work" style="font-weight: lighter;"></label>
                              <input type="text" class="form-control" id="idcard_input_current_work" name="idcard_input_current_work" placeholder="العمل الحالي" autocomplete="off" style="display: none;">
                            </td>
                          </tr>

                          <!-- More rows if needed -->
                        </tbody>
                      </table>
                    </div>
                    <div class="col-md-12">
                      <table class="table table-bordered" style="table-layout: fixed;" id="idcardtable2">
                        <tbody>
                          <tr>
                            <td><label>تاريخ الانتساب للجمعية: </label></td>
                            <td>
                              <label id="idcard_lbl_joiningdate" style="font-weight: lighter;">joiningdate</label>
                              <input type="date" id="idcard_input_joiningdate" name="idcard_input_joiningdate" style="display: none;" class="form-control">
                            </td>
                            </td>
                          </tr>
                          <!-- More rows if needed -->
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
                <div class="col-md-12">
                  <table class="table table-bordered" style="table-layout: fixed;" id="idcardworkat">
                    <thead>
                      <tr class="custom-table">
                        <td colspan="4">
                          <label>تاريخ العمل في الجمعية</label>
                        </td>
                      </tr>
                      <tr class="text-center custom-table" style="font-weight: bold;">
                        <th style="font-weight: bold;"><label>من<label></th>
                        <th style="font-weight: bold;"><label>إلى<label></th>
                        <th style="font-weight: bold;"><label>طبيعة العمل في الجمعية<label></th>
                        <td class="p-2">
                          <button type="button" class="btn btn-primary btn-sm m-1" id="add_row_work">
                            <i class="fas fa-add"></i></button>
                        </td>
                      </tr>
                    </thead>
                    <tbody>

                    </tbody>
                  </table>
                </div>
                <div class="col-md-12">
                  <table class="table table-bordered" style="table-layout: fixed;" id="idcardtable2">
                    <tbody>
                      <tr>
                        <td><label>معرّفون:<label></td>
                        <td>
                          <label id="idcard_lbl_identifiers" style="font-weight: lighter;">identifiers</label>
                          <input type="text" class="form-control" id="idcard_input_identifiers" name="idcard_input_identifiers" placeholder="معرّفون" autocomplete="off" style="display: none;">
                        </td>
                      </tr>
                      <!-- More rows if needed -->
                    </tbody>
                  </table>
                </div>
                <div class="col-md-12">
                  <table class="table table-bordered" style="table-layout: fixed;" id="idcardtable2">
                    <tbody>
                      <tr>
                        <td rowspan="2"><label>كلمة من المرشح عن الجمعية: <label></td>
                        <td>
                          <label id="idcard_lbl_word_about_association" style="font-weight: lighter;">word_about_association</label>
                          <input type="text" class="form-control" id="idcard_input_word_about_association" name="idcard_input_word_about_association" placeholder="كلمة من المرشح عن الجمعية" autocomplete="off" style="display: none;">
                        </td>
                      </tr>
                      <!-- More rows if needed -->
                    </tbody>
                  </table>
                </div>

              </div>
            </div>

          </div>
        </div>
    </form>
  </div>
  </div>
  </div>
</section>
<!-- Include jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!-- Include Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>

<script>
  var g_ssocial_situation = ['', 'عازب', 'متزوج', 'أرمل', 'مطلق'];
  var g_education = ['ثانوي', 'جامعي'];
  var json_obj_array = [];
  var count_round = "{{$count_round}}";
  if (count_round > 0) {
    $('#round_count').text("(الجولة " + numToWordsAR_M(count_round) + ")");
  }



  var sum_win_number = 0;
  var group_win_number_arr = [];
  var group_win_counter = 0;
  var g_rowIndex = 0;
  // Simulate loading progress
  let progressBar = document.querySelector('.progress-bar');
  let loadingContainer = document.querySelector('.loading-container');
  $('#dtcandidateslist tbody tr:first').addClass('highlight');

  var app_aeskey = "{{env('APP_AESKEY')}}";
  var app_aesiv = "{{env('APP_AESIV')}}";
  var encrypteduser_code = CryptoJS.AES.encrypt(CryptoJS.enc.Utf8.parse("{{$users->user_code}}"), app_aeskey, {
    iv: app_aesiv,
    mode: CryptoJS.mode.CBC,
    padding: CryptoJS.pad.Pkcs7
  });
  // Initialize MDB select
  var hashMapJson = {
    "usercode": "{{$users->user_code}}",
    "electioncode": "{{$electioncode}}",
    "round_number": "{{$count_round}}",
    "info": {}
  };
  $('#election_list_combo option').each(function() {
    var group_code = $(this).val(); // Get the value of the option
    //hashMapJson[group_code] = [];
  });

  
  fetchdata($('#election_list_combo').val());
  var json_obj_array = [];
  $(document).ready(function() {
    //json_obj_array = [];
    resetidcardcomp();
    $('#id_cardmodal').on('hidden.bs.modal', function(e) {
      // Your jQuery function to execute when modal is closed
      resetidcardcomp();
      // You can add your code here
    });
    $('#election_list_combo').change(function() {

      fetchdata($('#election_list_combo').val());

    });

    $('#dtcandidateslist tbody').on('click', 'tr', function(e) {



      // Check if the clicked element has the class 'exclude-cell' or not
      if (!$(e.target).hasClass('exclude-cell')) {
        // Remove 'highlight' class from all other rows
        $('#dtcandidateslist tbody tr').removeClass('highlight');
        // Get the row index
        g_rowIndex = $(this).closest('tr').index();
        var $row = $('#dtcandidateslist tbody').find('tr').eq(g_rowIndex);
        var selectedValue = $row.find('th').eq(4).text();

        if (hashMapJson["info"][selectedValue] != null) {
          json_obj_array = hashMapJson["info"][selectedValue];
        } else {
          json_obj_array = [];
        }
        // Toggle 'highlight' class for the clicked row
        $(this).toggleClass('highlight');
        var cellValue = $(this).find('th').eq(4).text();
        fetchdata(cellValue);
      }
    });


    $('#dtcandidates tbody').on('click', 'tr', function(e) {

      var isvotedbefore = '{{$isvotedbefore}}';
      //alert($(e.target).hasClass('exclude-cell'));
      var $row = $('#dtcandidateslist tbody').find('tr').eq(g_rowIndex);
      // Get the index of the clicked cell within its row
      var tdindexclicked = $(e.target).closest('td').index();
      if (isvotedbefore != true) {

        if (tdindexclicked != 3 && tdindexclicked != 4 && tdindexclicked != 6) {
          if ($(e.target).hasClass('exclude-cell') == false) {
            var selectedValue = $row.find('th').eq(4).text();
            //var group_win_number_var = group_win_number_arr[selectedValue];
            var group_win_number_var = $row.find('th').eq(2).text();
            var cellValue = $(this).find('td').eq(5).text();


            if ($(this).hasClass('highlight')) {
              // Find the index of the value in the array
              var index = json_obj_array.indexOf(cellValue);
              // If the value is found, remove it from the array
              if (index !== -1) {
                //hashMap[selectedValue].splice(index, 1);
                json_obj_array.splice(index, 1);

                hashMapJson["info"][selectedValue] = json_obj_array;
              }
              $(this).removeClass('highlight');
              reorderTableRows();
              group_win_counter--;
            } else {
              if (group_win_counter < group_win_number_var) {
                group_win_counter++;
                json_obj_array.push(cellValue);

                hashMapJson["info"][selectedValue] = json_obj_array;
                //hashMap[selectedValue].push(cellValue);
                var row = $(this).hide();
                $(row).addClass('highlight');
                $(row).prependTo('#dtcandidates tbody')
                $(row).fadeIn("slow");
              } else {
                //alert("عدد المرشحين في هذه اللائحة تخطى المطلوب");
                // showalert("عدد المرشحين في هذه اللائحة تخطى المطلوب",2,1000);
                createAlert('', 'عدد المرشحين في هذه اللائحة تخطى المطلوب', '', 'danger', true, true, 'pageMessages');

              }
            }
            $row.find('th').eq(3).text(group_win_counter);

            //alert(hashMap[selectedValue]);
          }
        }
      }
    });


  });
  $(".sendButton .close").click(function() {
    $(".alert").hide('medium');
  });

  // Function to check if a URL returns a valid image
  function imageExists(url, callback) {
    var img = new Image();
    img.onload = function() {
      callback(true);
    };
    img.onerror = function() {
      callback(false);
    };
    img.src = url;
  }

  function formatDate(date) {
    var year = date.getFullYear();
    var month = ('0' + (date.getMonth() + 1)).slice(-2); // Adding 1 because getMonth() returns 0-based index
    var day = ('0' + date.getDate()).slice(-2);
    return year + '-' + month + '-' + day;
  }

  function fetchidcard(prfcode) {
    var electioncode = "{{$electioncode}}";
    let progress = 0;
    let success_var = 0;
    progressBar.style.width = 0;
    loadingContainer.style.display = 'block'; // Show the loading container
    let interval = setInterval(() => {
      progress += Math.random() * 50;
      if (success_var == 1) {
        clearInterval(interval);
        loadingContainer.style.display = 'none'; // Hide the loading container when loading is complete
      } else {
        progressBar.style.width = progress + '%';
        progressBar.setAttribute('aria-valuenow', progress);
      }
    }, 500);
    fetch('/getidcard/' + prfcode + '/' + electioncode)
      .then(response => response.json()) // Parse the JSON response
      .then(data => {

        var data_idcard = data.idcard;
        var data_elections_lists = data.elections_lists;
        // Populate options dynamically
        $.each(data_elections_lists, function(index, data_elections_listObj) {
          $('#idcard_input_category').append($('<option>', {
            value: data_elections_listObj.group_name,
            text: data_elections_listObj.group_name
          }));
        });

        var imageUrl = "../profile_picture/" + data_idcard.picture;
        imageExists(imageUrl, function(exists) {
          if (exists) {
            $('#idcard_picture').attr('src', imageUrl);
          } else {
            // Picture does not exist, set a fallback image
            $('#idcard_picture').attr('src', "../images/noimage.png");
          }
        });

        //$('#idcard_picture').attr('src', "../profile_picture/" + data.picture ? "../profile_picture/" + data.picture : "../images/noimage.jpg");
        $('#idcard_input_profile_code').val(data_idcard.profile_code);
        $('#idcard_lbl_fullname').text(data_idcard.full_name);
        $('#idcard_input_fullname').val(data_idcard.full_name);
        //===================================birth date
        var dateObj = new Date(data_idcard.age);
        let datevar = dateObj.toLocaleDateString('ar-EG-u-nu-latn', {
          weekday: 'long',
          year: 'numeric',
          month: 'short',
          day: 'numeric'
        });

        var formattedDate = formatDate(dateObj);
        $('#idcard_lbl_age').text(datevar);
        $('#idcard_input_age').val(formattedDate);

        //======================================
        var desired_nationality = (data_idcard.nationality !== null) ? data_idcard.nationality : '';
        $('#idcard_lbl_nationality').text(desired_nationality);
        $("#idcard_input_nationality").val(desired_nationality);

        //======================================
        $('#idcard_lbl_category').text(data_idcard.category);
        $('#idcard_input_category').val(data_idcard.category);
        //======================================
        var desired_social = (data_idcard.social_situation !== null) ? data_idcard.social_situation : '';
        var selectedOptionText = $("#idcard_input_social_situation").find("option[value='" + desired_social + "']").text();
        $('#idcard_lbl_social_situation').text(selectedOptionText);
        $("#idcard_input_social_situation").find("option[value='" + desired_social + "']").prop("selected", true);
        //======================================
        $('#idcard_lbl_children').text(data_idcard.children);
        $('#idcard_input_children').val(data_idcard.children);
        //======================================
        $('#idcard_lbl_children_age').text(data_idcard.children_age);
        $('#idcard_input_children_age').val(data_idcard.children_age);
        //======================================
        $('#idcard_lbl_residence').text(data_idcard.residence);
        $('#idcard_input_residence').val(data_idcard.residence);
        //======================================
        $('#idcard_lbl_education').text(data_idcard.education);
        $('#idcard_input_education').val(data_idcard.education);
        //======================================
        $('#idcard_lbl_current_work').text(data_idcard.current_work);
        $('#idcard_input_current_work').val(data_idcard.current_work);

        //===================================joiningdate
        $('#idcard_lbl_joiningdate').text('');
        $('#idcard_input_joiningdate').val('');

        if (data_idcard.joiningdate != null) {

          var joiningdateObj = new Date(data_idcard.joiningdate);
          let joiningdatevar = joiningdateObj.toLocaleDateString('ar-EG-u-nu-latn', {
            weekday: 'long',
            year: 'numeric',
            month: 'short',
            day: 'numeric'
          });
          var formattedDate = formatDate(joiningdateObj);
          $('#idcard_lbl_joiningdate').text(joiningdatevar);
          $('#idcard_input_joiningdate').val(formattedDate);
        }
        //========================work_at_association
        $('#idcardworkat tbody').empty();

       
        var parsedData = JSON.parse(data_idcard.work_at_association);
       
        if(parsedData!=null){
        parsedData.sort(function(a, b) {
          if (a.to_year < b.to_year) {
            return 1; // Descending order for field1
          } else if (a.to_year > b.to_year) {
            return -1; // Ascending order for field1
          } else {
            // If field1 values are equal, sort by field2
            if (a.from_year < b.from_year) {
              return 1; // Descending order for field2
            } else if (a.from_year > b.from_year) {
              return -1; // Ascending order for field2
            } else {
              return 0;
            }
          }
        });
      }

        $.each(parsedData, function(index, item) {
          // Create a new row for each item
          var newRow = '<tr class="text-center" style="font-weight: bold;">' +
            '<td>' +
            '<label id="lbl_from_year[]" style="font-weight: lighter;" class="lblworkat">' + item.from_year + '</label>' +
            '<input type="number" class="form-control inputworkat" name="input_from_year[]" placeholder="من تاريخ"  style="display: none;" value="' + item.from_year + '">' +
            '</td>' +
            '<td>' +
            '<label id="lbl_to_year[]" style="font-weight: lighter;" class="lblworkat">' + item.to_year + '</label>' +
            '<input type="number" class="form-control inputworkat" name="input_to_year[]" placeholder="إلى تاريخ" style="display: none;" value="' + item.to_year + '">' +
            '</td>' +
            '<td>' +
            '<label id="lbl_work_description[]" style="font-weight: lighter;" class="lblworkat">' + item.work_description + '</label>' +
            '<input type="text" class="form-control inputworkat" name="work_description[]" place="طبيعة العمل في الجمعية" style="display: none;" value="' + item.work_description + '">' +
            '</td>' +
            '<td class="p-3">' +
            '<button type="button" class="btn btn-danger btn-sm clear-btn m-1 removeRowBtn" data-toggle="modal" data-target="#confirmDeleteModal" style="display:none;">' +
            '<i class="fas fa-trash"></i>' +
            '</button>' +
            '</td>' +
            '</tr>';
          $('#idcardworkat tbody').append(newRow);

        });

        //=====================identifiers
        var resultString = "";
        if (data_idcard.identifiers != null) {
          var identifiersArray = data_idcard.identifiers.split("/");
          for (var i = 0; i < identifiersArray.length; i++) {
            // Append the current element to the result string

            resultString += identifiersArray[i];

            // Add a comma if it's not the last element
            if (i < identifiersArray.length - 1) {
              resultString += "/";
            }
          }
        }

        $('#idcard_lbl_identifiers').text(resultString);
        $('#idcard_input_identifiers').val(resultString);
        //=====================
        $('#idcard_lbl_word_about_association').text(data_idcard.word_about_association);
        $('#idcard_input_word_about_association').val(data_idcard.word_about_association);

        var session_profile_code = '{{session("profile_code","")}}';
        if (session_profile_code == prfcode) {
          $('#btn_idcard_edit').show();
          $('#btn_idcard_success').show();
          $('#idcardbtnimage').show();
          $('#btn_idcard_clear').show();
          $('#lblidcardbtnimage').show();
        } else {
          $('#btn_idcard_edit').hide();
          $('#btn_idcard_success').hide();
          $('#idcardbtnimage').hide();
          $('#btn_idcard_clear').hide();
          $('#lblidcardbtnimage').hide();
        }

        $('#idcardworkat tr').each(function() {
          $(this).find('td:last-child').hide();
        });
        $('#idcardworkat tr td:first').attr('colspan', '3');

        $('#id_cardmodal').modal('show');
        success_var = 1;
      })
      .catch(error => {
        console.error('Error fetching data:', error);
      });
  }

  function showeditidcardcomp() {
    $('#idcard_lbl_fullname').show();
    $('#idcard_input_fullname').hide();

    $('#idcard_lbl_age').hide();
    $('#idcard_input_age').show();

    $('#idcard_lbl_nationality').hide();
    $('#idcard_input_nationality').show();

    $('#idcard_lbl_category').hide();
    $('#idcard_input_category').show();

    $('#idcard_lbl_social_situation').hide();
    $('#idcard_input_social_situation').show();

    $('#idcard_lbl_children').hide();
    $('#idcard_input_children').show();

    $('#idcard_lbl_children_age').hide();
    $('#idcard_input_children_age').show();

    $('#idcard_lbl_residence').hide();
    $('#idcard_input_residence').show();

    $('#idcard_lbl_education').hide();
    $('#idcard_input_education').show();

    $('#idcard_lbl_current_work').hide();
    $('#idcard_input_current_work').show();

    $('#idcard_lbl_joiningdate').hide();
    $('#idcard_input_joiningdate').show();

    $('#idcard_lbl_identifiers').hide();
    $('#idcard_input_identifiers').show();

    $('#idcard_lbl_word_about_association').hide();
    $('#idcard_input_word_about_association').show();
    $('#lbl_from_year').hide();

    $('.lblworkat').hide();
    $('.inputworkat').show();



    $('#add_row_work').show();
    $('.removeRowBtn').show();
    $('#lblimageidcard').show();
    $('#lblidcardbtnimage').show();
    $('#lblchilnbhint').show();

    $('#idcardworkat tr').each(function() {
      $(this).find('td:last-child').show();
    });
    $('#idcardworkat tr td:first').attr('colspan', '4');

  }

  function resetidcardcomp() {
    $('#idcard_lbl_fullname').show();
    $('#idcard_input_fullname').hide();

    $('#idcard_lbl_age').show();
    $('#idcard_input_age').hide();

    $('#idcard_lbl_nationality').show();
    $('#idcard_input_nationality').hide();

    $('#idcard_lbl_category').show();
    $('#idcard_input_category').hide();

    $('#idcard_lbl_social_situation').show();
    $('#idcard_input_social_situation').hide();

    $('#idcard_lbl_children').show();
    $('#idcard_input_children').hide();

    $('#idcard_lbl_children_age').show();
    $('#idcard_input_children_age').hide();

    $('#idcard_lbl_residence').show();
    $('#idcard_input_residence').hide();

    $('#idcard_lbl_education').show();
    $('#idcard_input_education').hide();

    $('#idcard_lbl_current_work').show();
    $('#idcard_input_current_work').hide();

    $('#idcard_lbl_joiningdate').show();
    $('#idcard_input_joiningdate').hide();

    $('#idcard_lbl_identifiers').show();
    $('#idcard_input_identifiers').hide();

    $('#idcard_lbl_word_about_association').show();
    $('#idcard_input_word_about_association').hide();

    $('.lblworkat').show();
    $('.inputworkat').hide();

    $('#idcardworkat tbody tr#bsh_delete').remove();

    $('#add_row_work').hide();
    $('.removeRowBtn').hide();
    $('#lblimageidcard').hide();
    $('#lblidcardbtnimage').hide();
    $('#lblchilnbhint').hide();

    $('#idcardworkat tr').each(function() {
      $(this).find('td:last-child').hide();
    });
    $('#idcardworkat tr td:first').attr('colspan', '3');

    var form = document.getElementById('idcardmanagerform');
    form.reset();
  }

  $('#searchInput').on('keyup', function() {
    var searchText = $(this).val().toLowerCase();

    $('#dtcandidates tbody tr').filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(searchText) > -1);
    });
  });

  function fetchdata(groupcode) {

    $('#dtcandidates tr:gt(0)').remove();
    group_win_counter = 0;
    var groupcode = groupcode;
    var round_number = "{{$count_round}}";
    var electioncode = "{{$electioncode}}";
    var json_obj_var = hashMapJson["info"][groupcode];
    let progress = 0;
    let success_var = 0;
    progressBar.style.width = 0;
    loadingContainer.style.display = 'block'; // Show the loading container
    let interval = setInterval(() => {
      progress += Math.random() * 50;
      if (success_var == 1) {
        clearInterval(interval);
        loadingContainer.style.display = 'none'; // Hide the loading container when loading is complete
      } else {
        progressBar.style.width = progress + '%';
        progressBar.setAttribute('aria-valuenow', progress);
      }
    }, 500);

    fetch('/candidatemanager/' + electioncode + '/' + groupcode + '/' + round_number)
      .then(response => response.json()) // Parse the JSON response
      .then(data => {

        var candidates_arr = data.candidates;
        group_win_number_arr = data.group_win_number;
        sum_win_number = data.sum_win_number;


        $('#candidatenumber').text("عدد المرشحين : " + candidates_arr.length);
        $('#listwinnumber').text("العدد المطلوب للفوز: " + group_win_number_arr[groupcode]);


        $('#dtcandidates tbody').empty(); // Clear the tbody
        candidates_arr.forEach(function(candidate, index) {
          var sex_arr = ['ذكر', 'أنثى'];

          var newRow = '<tr class="text-center">' +
            '<td>' + candidate.full_name + '</td>' +
            '<td class="d-none d-sm-table-cell">' + sex_arr[candidate.sex - 1] + '</td>' +
            '<td class="d-none d-sm-table-cell">' + candidate.address + '</td>' +
            '<td class="p-3 exclude-cell" style="display:none;"><a target="_blank" href="../profile_picture/' + candidate.picture +
            '"  class="exclude-cell" onclick="return openProfilePicture(`profile_picture/' + candidate.picture + '`)"><i class="fas fa-file-image exclude-cell" ></i></a></td>' +
            '<td class="p-3 exclude-cell" style="display:none;"><a target="_blank" href="../profile_attachment/' + candidate.attachment +
            '" class="exclude-cell" onclick="return openProfilePicture(`profile_attachment/' + candidate.attachment + '`)"><i class="fas fa-file-pdf exclude-cell" style="color: red;"></i></a></td>' +
            '<td style="display:none;">' + candidate.profile_code + '</td>' +
            '<td class="p-2" @if(!$sett_id_var) style="display:none;" @endif>' +
            '<button type="button" class="btn btn-primary btn-sm clear-btn m-1" onclick="showidcardmodal(`' + candidate.profile_code + '`)" >' +
            '<i class="fa fa-address-card"></i></button>' +
            '</td>'
          '</tr>';


          $('#dtcandidates').append(newRow);
        });



        $('#dtcandidates tbody tr').each(function(index, element) {
          var cellValue = $(this).find('td').eq(5).text();
          // Access each <tr> element
          if (json_obj_var != undefined || json_obj_var != null) {

            var index = json_obj_var.indexOf(cellValue);
            // If the value is found, remove it from the array
            if (index !== -1) {
              group_win_counter++;
              var row = $(this).hide();
              $(row).addClass('highlight');
              $(row).prependTo('#dtcandidates tbody')
              $(row).fadeIn("slow");
            }
          }
        });
        success_var = 1;
      })
      .catch(error => {
        console.error('Error fetching data:', error);
      });
  }

  function showidcardmodal(prfcode) {
    $('#idcard_picture').attr('src', "../images/noimage.png");
    fetchidcard(prfcode);
  }

  function reorderTableRows() {
    var $table = $('#dtcandidates');
    var $tbody = $table.find('tbody');
    var $rows = $tbody.find('tr').get();

    $rows.sort(function(a, b) {
      var keyA = $(a).hasClass('highlight');
      var keyB = $(b).hasClass('highlight');

      if (keyA === keyB) return 0;
      return keyA ? -1 : 1; // Move highlighted rows to the top
    });

    $tbody.empty();

    $.each($rows, function(index, row) {
      $tbody.append(row);
    });
  }

  function checkIfCandidatesChoosen() {
    var $table = $('#dtcandidates');
    var $tbody = $table.find('tbody');
    var $rows = $tbody.find('tr').get();
    var count = 0;
    for (var i = 0; i < $rows.length; i++) {
      if ($rows[i].classList.contains("highlight")) {
        count++;
      }
    }
    return count;
  }


  function showsubmitmodal() {


    $('#datatable_vote_modal tbody').empty();
    // Loop through the elements in the 'info' array
    showOverlay();
    // Make a POST request with JSON data
    let progress = 0;
    let success_var = 0;
    progressBar.style.width = 0;
    loadingContainer.style.display = 'block'; // Show the loading container
    let interval = setInterval(() => {
      progress += Math.random() * 50;
      if (success_var == 1) {
        hideOverlay();
        clearInterval(interval);
        loadingContainer.style.display = 'none'; // Hide the loading container when loading is complete
      } else {
        progressBar.style.width = progress + '%';
        progressBar.setAttribute('aria-valuenow', progress);

      }
    }, 500);

    var hashMapJson_str = JSON.stringify(hashMapJson);

    fetch('/getvoterschoosen/' + hashMapJson_str)
      .then(response => response.json()) // Parse the JSON response
      .then(data => {
        $.each(data, function(index, dataObj) {
          var listname = dataObj.listname;
          var candidateslist = dataObj.full_name;
          var choosenlist = "";
          var newRow = '<tr class="text-center">' +
            '<td>' + listname + '</td>' +
            '<td>' + candidateslist + '</td>' +
            '<td style="display: none;">' + choosenlist + '</td>' +
            '</tr>';
          $('#datatable_vote_modal').append(newRow);
        });
        success_var = 1;
      })
      .catch(error => {
        console.error('Error fetching data:', error);
      });



    $("#vote_submit_modal").modal("show");

  }

  function submitVotes() {
    showOverlay();
    // Make a POST request with JSON data
    let progress = 0;
    let success_var = 0;
    progressBar.style.width = 0;
    loadingContainer.style.display = 'block'; // Show the loading container
    let interval = setInterval(() => {
      progress += Math.random() * 50;
      if (success_var == 1) {
        hideOverlay();
        clearInterval(interval);
        loadingContainer.style.display = 'none'; // Hide the loading container when loading is complete
      } else {
        progressBar.style.width = progress + '%';
        progressBar.setAttribute('aria-valuenow', progress);

      }
    }, 500);
    $("#vote_submit_modal").modal("hide");
    var usercode = '{{$users->user_code}}';
    var electioncode = "{{$electioncode}}";
    var round_count = "{{$count_round}}";
    fetch('/getvoterstatus/' + usercode + '/' + electioncode + '/' + round_count)
      .then(response => response.json()) // Parse the JSON response
      .then(data => {
        success_var = 1;
        var voterstatus = data;

        if (voterstatus > 0) {
          //showalert("لقد تم تسجيل صوتك بنجاح. الرجاء الإنتظار ريثما تنتهي عملية الإقتراع",2);

        } else {
          var election_status = "{{$count_round_status}}";
          if (election_status == 0) {
            //showalert("هذه العملية ليست مطلقة",2,5000);
            createAlert('', 'هذه العملية ليست مطلقة', '', 'danger', true, true, 'pageMessages');
          } else {
            $list_count = sum_win_number;

            var validatevote = checkIfCandidatesChoosen();

            fetch('/savevote', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                body: JSON.stringify(hashMapJson)
              })
              .then(function(response) {
                if (!response.ok) {
                  alert('Network response was not ok');
                }
                return response.json();
              })
              .then(function(data) {

                //$('#btn_vote').attr("hidden", true);
                $('#dtcandidates tbody').off('click', 'tr');
                success_var = 1;

                // Disable the button with the specified ID
                $('#btn_vote').prop('disabled', true);
                //window.location.href = "{{ route('logout', ['profile_code' => $users->profile_code])}}";

                //showalert("لقد تم تسجيل صوتك بنجاح. الرجاء الإنتظار ريثما تنتهي عملية الإقتراع",2,5000);
                createAlert('', 'لقد تم تسجيل صوتك بنجاح. الرجاء الإنتظار ريثما تنتهي عملية الإقتراع', '', 'success', true, true, 'pageMessages');
              })
              .catch(function(error) {
                hideOverlay();
                alert(error);
              });
          }
        }
      })
      .catch(error => {
        hideOverlay();
        alert(error);
      });


  }

  function openProfilePicture(url) {

    var newWindow;
    var xhr = new XMLHttpRequest();
    xhr.open('HEAD', url, true);
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4) {
        if (xhr.status === 200) {
          // URL exists, open it in a new window
          newWindow = window.open(url, '_blank');
          // Close the new window after 5 seconds
          setTimeout(function() {
            newWindow.close();
          }, 5000);
        } else {
          // URL doesn't exist, show an alert message
          //alert('الملف ليس موجود');
          showalert("الملف ليس موجود", 2, 5000);
          //createAlert('','','','danger',true,true,'pageMessages');
          createAlert('', 'الملف ليس موجود', '', 'danger', true, true, 'pageMessages');
        }
      }
    };
    xhr.send();
    return false; // Prevent the default link behavior
  }

  function numToWordsAR_M(num = 0) {
    if (num == 0) return "صفر";
    let n, N, o = "",
      l = false,
      W = " و",
      m = "مائة",
      L = (num = "0".repeat((num += "").length * 2 % 3) + num).length,
      S = [, "ألف", "مليون", "مليار", "ترليون", "كوادرليون"],
      T = ["", "الأولى", "الثانية", "الثالثة", "الرابعة", "خمسة", "ستة", "سبعة", "ثمانية", "تسعة", "عشرة"];
    for (let D = L; D > 0; D -= 3) {
      n = +num.substring(L - D, L - D + 3);
      l = !+num.substring(L - D + 3);
      n && (o += $(D / 3 - 1), l || (o += "" + W));
    }
    return o;

    function $(P) {
      let s = S[P],
        h = ~~(n / 100),
        u = (N = n % 100) % 10,
        t = ~~(N / 10),
        H = "",
        wN = "";
      if (h) {
        if (h > 2) H = T[h].slice(0, (h == 8 ? -2 : -1)) + m;
        else if (h == 1) H = m;
        else H = m.slice(0, -1) + (s && !N ? "تا" : "تان");
      }
      if (N > 19) wN = T[u] + (u ? W : "") + (t == 2 ? "عشر" : T[t].slice(0, (t == 8 ? -2 : -1))) + "ون";
      else if (N > 10) wN = (u == 1 ? "أحد" : (u == 2 ? "اثنا" : T[u])) + " عشر";
      else if (N > 2 || !N) wN = T[N];
      else wN = T[N];
      let w = H + (h && N ? W : "") + wN;
      if (!s) return w;
      if (N > 2) return w + " " + (N > 10 ? s + "ًا" : (P < 3 ? [, "آلاف", "ملايين"][P] : S[P] + "ات"));
      if (!N) return w + " " + s;
      w = (h ? H + W : "") + s;
      return (N == 1) ? w : w + "ان";
    }
  }

  function handleButtonClick() {
    var button = document.getElementById('btn_results');
    if (button.disabled) {
      //alert('لم تصدر النتائج بعد');
      showalert("لم تصدر النتائج بعد", 2, 5000);
      createAlert('', 'لم تصدر النتائج بعد', '', 'danger', true, true, 'pageMessages');

    } else {
      showguestresults();
    }
  }

  function showguestresults() {
    var url = '{{ route("guestresults", ":eleccode") }}';
    url = url.replace(':eleccode', '{{$electioncode}}');
    window.location.href = url;


  }

  // Show overlay
  function showOverlay() {
    $('#overlay').show();
  }

  // Hide overlay
  function hideOverlay() {
    $('#overlay').hide();
  }

  function createAlert(title, summary, details, severity, dismissible, autoDismiss, appendToId) {

    var iconMap = {
      info: "fa fa-info-circle",
      success: "fa fa-thumbs-up",
      warning: "fa fa-exclamation-triangle",
      danger: "fa ffa fa-exclamation-circle"
    };

    var iconAdded = false;

    var alertClasses = ["alert", "animated", "flipInX"];

    alertClasses.push("alert-" + severity.toLowerCase());


    if (dismissible) {
      alertClasses.push("alert-dismissible");
    }

    var msgIcon = $("<i />", {
      "class": iconMap[severity] // you need to quote "class" since it's a reserved keyword
    });

    var msg = $("<div />", {
      "class": alertClasses.join(" ") // you need to quote "class" since it's a reserved keyword
    });

    if (title) {
      var msgTitle = $("<h4 />", {
        html: title
      }).appendTo(msg);

      if (!iconAdded) {
        msgTitle.prepend(msgIcon);
        iconAdded = true;
      }
    }

    if (summary) {
      var msgSummary = $("<strong />", {
        html: summary
      }).appendTo(msg);

      if (!iconAdded) {
        msgSummary.prepend(msgIcon);
        iconAdded = true;
      }
    }

    if (details) {
      var msgDetails = $("<p />", {
        html: details
      }).appendTo(msg);

      if (!iconAdded) {
        msgDetails.prepend(msgIcon);
        iconAdded = true;
      }
    }


    if (dismissible) {
      var msgClose = $("<span />", {
        "class": "close", // you need to quote "class" since it's a reserved keyword
        "data-dismiss": "alert",
        html: "<i class='fa fa-times-circle'></i>"
      }).appendTo(msg);
    }

    $('#' + appendToId).prepend(msg);

    if (autoDismiss) {
      setTimeout(function() {
        msg.addClass("flipOutX");
        setTimeout(function() {
          msg.remove();
        }, 1000);
      }, 5000);
    }
  }
  $(document).ready(function() {
    // Clear existing options
    $('#idcard_input_social_situation').empty();
    resetidcardcomp();

    // Populate select with options from g_ssocial_situation array
    for (var i = 0; i < g_ssocial_situation.length; i++) {
      $('#idcard_input_social_situation').append($('<option>', {
        value: i,
        text: g_ssocial_situation[i]
      }));
    }
    // Array of countries with English names as values and Arabic names as text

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
        // Check if it's a mobile device
        if (window.innerWidth <= 767) {
          img.style.maxWidth = '50px'; // Set the maximum width to 50px for mobile
        } else {
          img.style.maxWidth = '100px'; // Set the maximum width to 100px for other devices
        }
        preview.appendChild(img);
      };

      reader.readAsDataURL(input.files[0]);
    }
  }

  $('#add_row_work').click(function() {
    var rowCount = $('#idcardworkat tbody tr').length + 1;
    if (rowCount <= 6) {
      var newRow = '<tr class="text-center" style="font-weight: bold;" id="bsh_delete">' +
        '<td>' +
        '<input type="number" class="form-control inputworkat" name="input_from_year[]" placeholder="من تاريخ" >' +
        '</td>' +
        '<td>' +
        '<input type="number" class="form-control inputworkat" name="input_to_year[]" placeholder="إلى تاريخ" >' +
        '</td>' +
        '<td>' +
        '<input type="text" class="form-control inputworkat" name="work_description[]" place="طبيعة العمل في الجمعية" >' +
        '</td>' +
        '<td class="p-3">' +
        '<button type="button" class="btn btn-danger btn-sm clear-btn m-1 removeRowBtn" data-toggle="modal" data-target="#confirmDeleteModal">' +
        '<i class="fas fa-trash"></i>' +
        '</button>' +
        '</td>' +
        '</tr>';
      $('#idcardworkat tbody').append(newRow);
    }
  });
  // Attach click event handler to the remove button
  $('#idcardworkat').on('click', '.removeRowBtn', function() {

    // Get the index of the clicked row
    var rowIndex = $(this).closest('tr').index();

    // Remove the row from the table
    $(this).closest('tr').remove();

    // Optional: Update row indices if needed
    // $('#myTable tbody tr').each(function(index) {
    //     $(this).find('td:first').text(index + 1);
    // });
  });

  function getBase64(file) {
    return new Promise((resolve, reject) => {
      const reader = new FileReader();
      reader.readAsDataURL(file);
      reader.onload = () => resolve(reader.result);
      reader.onerror = error => reject(error);
    });
  }
</script>

</html>