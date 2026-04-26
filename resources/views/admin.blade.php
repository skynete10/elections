@extends('layouts.app')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@section('content')
<!-- Page Content -->
<style>
  
  #pageMessages {
    text-align: right;
    position: relative;
    bottom: 15px;
    right: 15px;
    width: 100%;
  }

  #dataTable1 thead th {
    font-weight: bold;
    font-size: 20px;
  }

  #dataTable1 tbody td {
    font-size: 14px;
  }


  .tooltip-inner {
    max-width: 350px;
    /* the minimum width */
  }

  .pagination .page-item.active .page-link {
    background-color: #0d6efd;
  }

  div.dataTables_wrapper div.dataTables_paginate ul.pagination .page-item.active .page-link:focus {
    background-color: #0d6efd;
  }

  .pagination .page-item.active .page-link:hover {
    background-color: #0d6efd;
  }

  .dataTables_filter {
    display: none;
  }

  .rotate {
    animation: spin 1s linear infinite;
  }
</style>
<div id="pageMessages">

</div>
<div class="container mt-5" style="text-align: right;">

</div>

<section dir="rtl">
  <div class="container mt-5">
    <h2 style="text-align: right;">إطلاق عملية إنتخابية</h2>
    <!-- Search Bar with Icon -->
    <div class="input-group md-form mt-3">
      <div class="input-group rounded">
        <input type="search" id="searchInput" class="form-control rounded" placeholder="بحث" aria-label="بحث" aria-describedby="search-addon" autocomplete="off">
        <button class="btn btn-primary" type="button" id="search-addon">
          <i class="fas fa-search"></i>
        </button>
      </div>
    </div>
    <table id="dtelections" class="table table-striped table-bordered table-sm" cellspacing="0" width="100%">
      <thead>
        <tr>
          <th style="display:none" class="text-center">election_code</th>
          <th class="text-center">اسم العملية</th>
          <th class="text-center">تاريخ الإطلاق</th>
          <th class="text-center">الحالة</th>
          <th class="text-center">الإطلاق</th>
          <th class="text-center" style="display:none;"></th>
        </tr>
      </thead>
      <tbody>
        @if ($Elections)
        @foreach ($Elections as $election)
        <?php
        $ElectionRoundsHashMap_Obj = $ElectionRoundsHashMap[$election['election_code']];
        $rowspanvar = sizeof($ElectionRoundsHashMap_Obj);
        $isChecked = $election['election_status'];
        $isstatusdisabled = false;
        if (isset($ElectionRoundsHashMap_Obj)) {
          foreach ($ElectionRoundsHashMap_Obj as $ElectionRoundsHashMap_Obj_var) {
            $roundstatus = $ElectionRoundsHashMap_Obj_var->round_status;
            if ($roundstatus != 0) {
              $isstatusdisabled = true;
              break;
            }
          }
        }
        ?>
        <tr>
          <td style="display:none">{{$election['election_code']}}</th>
          <td>{{$election['election_name']}}</td>
          <td>{{$election['election_date']}}</td>
          <td id="activate_td_{{$loop->index}}">
            <!-- Switch Toggle Button -->
            <div class="custom-control custom-switch mb-0">
              <input type="checkbox" class="custom-control-input input_election_status_{{$loop->index}}" id="input_election_status_{{$loop->index}}" name="input_election_status" onchange="showconfirmupdatestatus(this);" @if($isChecked) checked @endif @if($isstatusdisabled) disabled @endif>
              <label class="custom-control-label" for="input_election_status_{{$loop->index}}">مفعلة</label>
            </div>
          </td>

          <td id="round_td_{{$loop->index}}">
            <?php
            $counter_var = 0;
            $oldroundstatus = 0;
            if (isset($ElectionRoundsHashMap_Obj)) {
              foreach ($ElectionRoundsHashMap_Obj as $ElectionRoundsHashMap_Obj_var) {
                $islaunched = false;
                $isfinished = false;
                $isdisabled = true;
                $round_number = $ElectionRoundsHashMap_Obj_var->round_number;
                $roundstatus = $ElectionRoundsHashMap_Obj_var->round_status;


                if (($counter_var == 0) and ($isChecked) and ($roundstatus != 2)) {
                  $isdisabled = false;
                }
                if (($roundstatus == 1) or ($oldroundstatus == 2) and ($roundstatus != 2)) {
                  $isdisabled = false;
                }

                if ($roundstatus == 1) {
                  $islaunched = true;
                }
                if ($roundstatus == 2) {
                  $isfinished = true;
                }
                $oldroundstatus = $roundstatus;
            ?>

                <!-- Switch Toggle Button -->
                <div class="custom-control custom-switch mb-0">
                  <div>
                    <input type="hidden" id="input_election_round_{{$loop->index}}_{{$counter_var}}" value="{{$ElectionRoundsHashMap_Obj_var->round_number}}" />
                    <div class="row" id="row_div_{{$loop->index}}_{{$counter_var}}">
                      <div class="col-md-6">
                        <div class="custom-control custom-switch" id="startelection">
                          <input type="checkbox" class="custom-control-input" id="input_election_status_{{$loop->index}}_{{$counter_var}}" name="input_election_round_{{$loop->index}}_{{$counter_var}}" onchange="updateLaunchstatus(this);" @if($islaunched) checked @endif @>
                          <label class="custom-control-label" for="input_election_status_{{$loop->index}}_{{$counter_var}}">الجولة {{$ElectionRoundsHashMap_Obj_var->round_number}}</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="custom-control custom-switch" id="endelection">
                          <input type="checkbox" class="custom-control-input" id="input_election_launch_{{$loop->index}}_{{$counter_var}}_2" name="input_election_launch_{{$loop->index}}_{{$counter_var}}_2" onchange="finishElectionRound(this);" @if($isfinished) checked @endif>
                          <label class="custom-control-label" for="input_election_launch_{{$loop->index}}_{{$counter_var}}_2">إنهاء</label>
                        </div>
                      </div>
                      <input type="hidden" id="round_status_{{$loop->index}}_{{$counter_var}}" value="{{$isdisabled}}" />
                    </div>
                  </div>

                </div>
            <?php $counter_var++;
              }
            }  ?>
          </td>
          <td style="display:none;">{{$election_users_exists}}</td>
        </tr>
        @endforeach
        @endif

      </tbody>
    </table>
  </div>
  <div class="container mt-4">

    <!-- Charts Row -->
    <div class="row mb-4">

      <div class="col-md-6" style="text-align:right;">
        <div class="card">
          <div class="card-body">
            @if($current_election)
            <?php $electioncode = $current_election->election_code; ?>
            <h5 class="card-title">العملية الإنتخابية : {{$current_election->election_name}}/
              <span>العدد الكلي : </span>
              <span id="votespan"></span>
            </h5>
            @else
            <?php $electioncode = ''; ?>
            <h5 class="card-title"></h5>
            @endif
            <canvas id="votechart" width="300" height="300"></canvas>
          </div>
        </div>
      </div>

      <!-- Bar Chart -->
      <div class="col-md-6" style="text-align:right;">
        <div class="card">
          <div class="card-body">
            @if($current_election)
            <?php $electioncode = $current_election->election_code; ?>
            <h5 class="card-title">العملية الإنتخابية : {{$current_election->election_name}} /
              <span>العدد الكلي : </span>
              <span id="loginspan"></span>
            </h5>
            <h5 class="card-title">عدد المرشحين :
              <span id="candidatesspan"></span>/
              <span>عدد الناخبين :</span>
              <span id="votersspan"></span>
            </h5>

            @else
            <?php $electioncode = ''; ?>
            <h5 class="card-title"></h5>
            @endif
            <canvas id="loginchart" width="300" height="300"></canvas>
          </div>
        </div>
      </div>
      <div>
      
      </div>
    </div>
    <div>
    @include('admin_voters_state')
  </div>
  </div>
  <!-- Modal -->
  <div class="modal fade " id="datamodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" dir="rtl">
    <div class="modal-dialog modal-xl" role="document" style="width: 70%;">
      <div class="modal-content">
        <div class="alert alert-success" role="alert" id="successMessage" style="display: none;text-align:right;">
          <p style="font-size:18px;"></p>

        </div>
        <div class="modal-header">

          <input type="date" class="form-control rounded" id="loggedinfilterdate" />

          <button class="btn btn-primary mt-0" type="button" id="btn_filterloggedin">
            <i class="fas fa-filter"></i>
          </button>
          <button class="btn btn-danger mt-0" type="button" id="btn_clearfilterloggedin">
            <i class="fas fa-times-circle"></i>
          </button>

        </div>
        <div class="text-right" id="allnumber">
          <h5 class="card-title">
            <span>العدد الكلي : </span>
            <span id="modal_allloggedusers"></span>
            <span>/</span>
            <span>عدد المسجلين الجدد: </span>
            <span id="modal_newloggedusers"></span>
          </h5>
        </div>
        
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12">
              <div class="input-group mb-3">
                <input type="text" id="searchInputmodal" class="form-control" placeholder="بحث في الأسماء" autocomplete="off">

              </div>
            </div>

          </div>
          <!-- DataTable -->
          <div class="datatable1" data-mdb-datatable-init data-mdb-striped="true" data-mdb-bordered="true" data-mdb-full-pagination="true" data-mdb-selectable="true" data-mdb-sm="true">
            <table id="dataTable1" class="table table-striped table-bordered table-sm" style="width:100%">
              <thead class="text-center">
                <tr>
                  <th class="text-center">الناخب</th>
                  <th class="text-center">المرشد</th>
                  <th class="text-center">الهاتف</th>
                  <th class="text-center">الرمز</th>
                  <th class="text-center">تسجيل الدخول</th>
                  <th class="text-center">تسجيل الخروج</th>
                  <th class="text-center">التصويت</th>
                  <th class="text-center">تاريخ الدخول</th>
                  <th class="text-center">prf_code</th>
                  <th class="text-center"></th>
                </tr>
              </thead>
              <tbody class="text-center">
              </tbody>
            </table>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
          <button type="button" class="btn btn-primar" id="exportBtn">Excel</button>
        </div>

      </div>
    </div>
  </div>
 
  <!-- Modal -->
  <div class="modal fade" id="confirmupdatestatus" tabindex="-1" role="dialog" 
  aria-labelledby="confirmModalLabel" aria-hidden="true" dir="rtl">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close ml-0" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body text-right">
          الترميز قد فعل سابقا, هل تريد ترميز الكل من جديد؟
        </div>
        <form id="modal_delete_form" action="/deleteuser" method="post">
          @csrf
          <input type="hidden" id="modal_profile_code" name="modal_profile_code" class="form-control" autocomplete="off">
          <div class="modal-footer ">
            <button type="button" id="no_recoding" class="btn btn-secondary" data-dismiss="modal">ترميز الأسماء الجديدة</button>
            <button type="button" id="recoding" class="btn btn-primary">إعادة الترميز</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- MDBootstrap JS and Popper.js -->
  <script src="https://cdn.jsdelivr.net/npm/mdbootstrap@4.19.1/js/mdb.min.js" integrity="sha384-rGIQNa4XjtoK9dlLj8p01b2dHl2Rz5LvUyRVVFFpX5zEx/kouLYb5C6HPLFXEfn3" crossorigin="anonymous"></script>
  <!-- jQuery -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <!-- Bootstrap JS -->
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.23/js/dataTables.bootstrap4.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.0/xlsx.full.min.js"></script>


  <!-- Custom Script for Charts -->
  <script>
    var index = -1;
    var datevar = new Date();
    var click_var = -1;
    var datatable1_dataset = [];
    var table1 = null;
    let progressBar = document.querySelector('.progress-bar');
    let loadingContainer = document.querySelector('.loading-container');

    $(document).ready(function() {



      var table = $('#dtelections').DataTable({
        searching: false, // Disable search box
        lengthChange: false, // Disable length change feature
        language: {
          "sInfo": "عرض _START_ إلى _END_ من أصل _TOTAL_",
          "paginate": {
            "next": "الصفحة القادمة",
            "previous": "الصفحة السابقة"
          },
          "emptyTable": "لا توجد معلومات"
        }
      });

      $('#exportBtn').click(function() {
        var tabData = [];
        var rowDataOBJ = ['الناخب', 'المرشد', 'هاتف', 'رمز',
          'تسجيل الدخول', 'تسجيل الخروج', 'تاريخ الدخول'
        ];
        tabData.push(rowDataOBJ);
        $('#dataTable1').DataTable().rows().every(function() {
          var rowData = this.data();
          var rowDataOBJ = [rowData[0], rowData[1], rowData[2], rowData[3],
            rowData[4], rowData[5], rowData[7]
          ];
          tabData.push(rowDataOBJ);


        });


        exportToExcel(tabData, "loggedin");
      });
      $('#searchInput').on('keyup', function() {
        var searchText = $(this).val().toLowerCase();

        $('#dtelections tbody tr').filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(searchText) > -1);
        });
      });

      $('#searchInputmodal').on('keyup', function() {

        $('#dataTable1').DataTable().search($(this).val()).draw();
      });


      // Initialize DataTable
      var table1 = $('#dataTable1').DataTable({
        data: datatable1_dataset,
        searching: true, // Disable search box
        lengthChange: false, // Disable length change feature
        "aaSorting": [
          [1, "asc"],
          [5, "asc"],
          [7, "desc"]
        ],
        "info": false,
        "dom": 'rtp',
        language: {
          "paginate": {
            "next": "الصفحة القادمة",
            "previous": "الصفحة السابقة"
          },
          "emptyTable": "لا توجد معلومات",

        },
        rowReorder: true,
        columnDefs: [{
            className: 'dt-center',
            targets: '_all'
          }, {
            orderable: true,
            className: 'reorder',
            targets: [0, 1, 2, 3, 4, 5, 6, 7]
          },
          {
            orderable: false,
            targets: '_all'
          }, {
            targets: 9,
            render: function(data, type, row, meta) {
              if (type === 'display') {
                return '<i class="fa fa-refresh" aria-hidden="true" id="refreshIcon"></i>';
              }
              return data;
            }
          }
        ]
      });

      $('#dataTable1').on('click', 'tbody td:last-child', function() {
        // Get the row index
        var rowIndex = $('#dataTable1').DataTable().row($(this).closest('tr')).index();
       
        // Get the data for the clicked row
        var rowData = $('#dataTable1').DataTable().row(rowIndex).data();
        
        // Log or do something with the row data
        // Example: Open a modal with row details
        var prf_code = rowData[8];

        resetusercode(prf_code,rowIndex);
      });

      $('#btn_filterloggedin').on('click', function() {

        fetchdata(index, click_var, new Date($('#loggedinfilterdate').val()));
      });
      $('#btn_clearfilterloggedin').on('click', function() {

        fetchdata(index, click_var, '');
      });

    });

    function exportToExcel(data, filename) {
      var wb = XLSX.utils.book_new();
      var ws = XLSX.utils.aoa_to_sheet(data);
      // Define style for header row (first row)
      var firstRowStyle = {
        font: {
          bold: true
        }, // Make font bold
        fill: {
          fgColor: {
            rgb: "FFFF00"
          }
        } // Set background color (yellow)
      };

      // Apply style to cells in the first row
      for (var i = 0; i < data[0].length; i++) {
        var cellRef = XLSX.utils.encode_cell({
          r: 0,
          c: i
        }); // Get cell reference
        ws[cellRef].s = firstRowStyle; // Apply style
      }
      XLSX.utils.book_append_sheet(wb, ws, "Sheet1");
      XLSX.writeFile(wb, filename + ".xlsx");
    }

    function resetusercode(prfcode,rowIndex) {
      var refreshIcon = document.getElementById('refreshIcon');
      $('#refreshIcon').addClass("rotate");

      axios.put('/resetusercode/' + prfcode)
        .then(response => {
          $('#refreshIcon').removeClass("rotate");
          showalert('تم تفعيل الرمز', 1, 2000);
          // Find the row where column 8 (index 7) has the value 'prfcode'
          
          if (rowIndex !== -1) {
            
            $('#dataTable1').DataTable().cell(rowIndex, 5).data('نعم').draw();
          }
        })
        .catch(error => {
          alert(error); // Output any errors
          // Handle error if needed
        });
    }

    function showalert(messagevar, alertvar, timeout) {
      if (alertvar == 1) {
        $("#successMessage").removeClass("alert-danger").addClass("alert-success");
      } else {
        $("#successMessage").removeClass("alert-success").addClass("alert-danger");
      }
      $("#successMessage").text(messagevar);
      $("#successMessage").show();

      setTimeout(function() {
        $("#successMessage").hide();
      }, timeout); // 5000 milliseconds = 5 seconds
    }

    function showconfirmupdatestatus(senderobj) {
      //var checkanotherelecactive=checkifanotherelectionisactive();
      var checkanotherelecactive=0;
      if(checkanotherelecactive==0){
      sender_g_var = senderobj;
      var election_status = $('#' + senderobj.id).prop('checked') ? '1' : '0';

      if (election_status == 1) {

        var electionstatusvar = senderobj.closest('tr').cells[5].textContent;

        if (electionstatusvar == 1) {
          $("#confirmupdatestatus").modal('show');
        } else {

          updatestatus(sender_g_var, 0);
        }
      } else {
        updatestatus(sender_g_var, 0);
      }
    }
    }
    $('#no_recoding').on('click', function() {

      updatestatus(sender_g_var, 0);
    });
    $('#recoding').on('click', function() {
      updatestatus(sender_g_var, 1);
    });
    //==================================
    function enabledisablelauncher() {
      $("#dtelections tr").slice(1).each(function(index) {
        var tdobj = $('#round_td_' + index);

        var divs = tdobj.find('div').filter('[id*="row_div_"]'); // Find the two divs within the td

        divs.each(function() {
          
          var checkboxes_status = $(this).find('input[type="checkbox"]').filter('[id*="input_election_status"]');
          var checkboxes_launch = $(this).find('input[type="checkbox"]').filter('[id*="input_election_launch"]');

          var hiddenobj = $(this).find('input[type="hidden"]').filter('[id*="round_status_"]'); // Find checkboxes within each div
          var isdisabled = hiddenobj.val(); // Output the ID of each checkbox


          checkboxes_launch.each(function() {
            if (isdisabled == 1) {
              $(this).prop('disabled', true); // Disable the current checkbox
            } else {
              $(this).prop('disabled', false); // enable the current checkbox
            }
          });
          checkboxes_status.each(function(index) {
            if (isdisabled == 1) {
              $(this).prop('disabled', true); // Disable the current checkbox
            } else {
              $(this).prop('disabled', false); // enable the current checkbox
            }
            var checkbox = checkboxes_status.eq(index); // Get checkbox at current index
            var checkboxes_launchOBJ = checkboxes_launch.eq(index);
            var isChecked = checkbox.prop('checked');

            if (isChecked) {
              checkboxes_launchOBJ.prop('disabled', false);
            } else {
              checkboxes_launchOBJ.prop('disabled', true);
            }
          });
        });
      });
    }



    function enabledisablelauncher() {
      $("#dtelections tr").slice(1).each(function(index) {
        var tdobj = $('#round_td_' + index);

        var divs = tdobj.find('div').filter('[id*="row_div_"]'); // Find the two divs within the td

        divs.each(function() {
          var checkboxes_status = $(this).find('input[type="checkbox"]').filter('[id*="input_election_status"]');
          var checkboxes_launch = $(this).find('input[type="checkbox"]').filter('[id*="input_election_launch"]');

          var hiddenobj = $(this).find('input[type="hidden"]').filter('[id*="round_status_"]'); // Find checkboxes within each div
          var isdisabled = hiddenobj.val(); // Output the ID of each checkbox


          checkboxes_launch.each(function() {
            if (isdisabled == 1) {
              $(this).prop('disabled', true); // Disable the current checkbox
            } else {
              $(this).prop('disabled', false); // enable the current checkbox
            }
          });
          checkboxes_status.each(function(index) {

            if (isdisabled == 1) {
              $(this).prop('disabled', true); // Disable the current checkbox
            } else {
              $(this).prop('disabled', false); // enable the current checkbox
            }
            var checkbox = checkboxes_status.eq(index); // Get checkbox at current index
            var checkboxes_launchOBJ = checkboxes_launch.eq(index);
            var isChecked = checkbox.prop('checked');

            if (isChecked) {
              checkboxes_launchOBJ.prop('disabled', false);
            } else {
              checkboxes_launchOBJ.prop('disabled', true);
            }
          });
        });
      });
    }

    enabledisablelauncher();

    function updatestatus(senderobj, codingvar) {

      var election_code = senderobj.closest('tr').cells[0].textContent;
      var rowIndex = $('#dtelections tr').index(senderobj.closest('tr')) - 1;
      var election_status = $('#' + senderobj.id).prop('checked') ? '1' : '0';
      var tdobj = $('#round_td_' + rowIndex);


      showOverlay();
      let progress = 0;
      let success_var = 0;
      progressBar.style.width = 0;
      loadingContainer.style.display = 'block'; // Show the loading container
      let interval = setInterval(() => {
        progress += Math.random() * 50;
        if (success_var == 1) {
          senderobj.closest('tr').cells[5].textContent = "1";
          clearInterval(interval);
          loadingContainer.style.display = 'none'; // Hide the loading container when loading is complete

          hideOverlay();
          // Reload the page
          location.reload();

        } else {
          progressBar.style.width = progress + '%';
          progressBar.setAttribute('aria-valuenow', progress);
        }
      }, 500);

      axios.put('/updatestatus/' + election_code + '/' + election_status + '/' + codingvar)
        .then(response => {

          //$("#successMessage").show();
          createAlert('', 'تم إضافة الرميز بنجاح', '', 'success', true, true, 'pageMessages');
          success_var = 1;
          $("#confirmupdatestatus").modal('hide');
          enabledisablelauncher();
        })
        .catch(error => {
          console.error('Error:', error); // Output any errors
          // Handle error if needed
        });

      if (election_status == 1) {
        senderobj.closest('tr').cells[5].textContent = "1";
        tdobj.find('input[type="checkbox"]').prop('disabled', false);
      } else {
        senderobj.closest('tr').cells[5].textContent = "0";

        tdobj.find('input[type="checkbox"]').prop('disabled', true);
      }
    }
    //==========================================

    //============update election status
    function updateLaunchstatus(senderobj) {
      showOverlay();
      let progress = 0;
      let success_var = 0;
      progressBar.style.width = 0;
      loadingContainer.style.display = 'block'; // Show the loading container
      let interval = setInterval(() => {
        progress += Math.random() * 50;
        if (success_var == 1) {
          senderobj.closest('tr').cells[5].textContent = "1";
          clearInterval(interval);
          loadingContainer.style.display = 'none'; // Hide the loading container when loading is complete

          hideOverlay();
          // Reload the page
          location.reload();

        } else {
          progressBar.style.width = progress + '%';
          progressBar.setAttribute('aria-valuenow', progress);
        }
      }, 500);
      var election_code = senderobj.closest('tr').cells[0].textContent.trim();
      var rowIndex = $('table tr').index(senderobj.closest('tr')) - 1;
      var isactive = $('#input_election_status_' + rowIndex).prop('checked');

      if (isactive) {
        var election_status = $('#' + senderobj.id).prop('checked') ? '1' : '0';
        var election_round = $('#' + senderobj.name).val();

        axios.put('/updateLaunchstatus/' + election_code + '/' + election_round + '/' + election_status)
          .then(response => {
            success_var = 1;
            // console.log(response.data); // Output the response data
            // Handle success if needed
          })
          .catch(error => {
            console.error('Error:', error); // Output any errors
            // Handle error if needed
          });
      } else {
        alert("العملية الانتخابية غير مفعلة")
      }

    }

    function finishElectionRound(senderobj) {
      showOverlay();
      let progress = 0;
      let success_var = 0;
      progressBar.style.width = 0;
      loadingContainer.style.display = 'block'; // Show the loading container
      let interval = setInterval(() => {
        progress += Math.random() * 50;
        if (success_var == 1) {
          senderobj.closest('tr').cells[5].textContent = "1";
          clearInterval(interval);
          loadingContainer.style.display = 'none'; // Hide the loading container when loading is complete

          hideOverlay();


        } else {
          progressBar.style.width = progress + '%';
          progressBar.setAttribute('aria-valuenow', progress);
        }
      }, 500);
      var isChecked = senderobj.checked;
      if (isChecked) {
        var election_code = senderobj.closest('tr').cells[0].textContent.trim();
        var rowIndex = $('table tr').index(senderobj.closest('tr')) - 1;
        var isactive = $('#input_election_status_' + rowIndex).prop('checked');
        if (isactive) {


          axios.put('/genearteresults/' + election_code)
            .then(response => {

              // Handle success if needed
              //$('#input_election_launch_' + rowIndex).prop('disabled', true);
              success_var = 1;
              // Reload the page
              location.reload();
            })
            .catch(error => {
              alert(error);
              // Handle error if needed
            });
        } else {
          alert("العملية الانتخابية غير مفعلة")
        }
      } else {
        success_var = 1;
      }
    }

    function fetchdata(indexvar, clickvar, datevar) {

      showOverlay();
      datatable1_dataset.length = 0;
      $('#dataTable1').DataTable().clear().rows.add(datatable1_dataset).draw();
      let progress = 0;
      let success_var = 0;
      progressBar.style.width = 0;
      loadingContainer.style.display = 'block'; // Show the loading container
      let interval = setInterval(() => {
        progress += Math.random() * 50;
        if (success_var == 1) {

          clearInterval(interval);
          loadingContainer.style.display = 'none'; // Hide the loading container when loading is complete

          hideOverlay();


        } else {
          progressBar.style.width = progress + '%';
          progressBar.setAttribute('aria-valuenow', progress);
        }
      }, 500);

      if (clickvar == 1) {
        $('#allnumber').hide();
        $('#dataTable1').DataTable().column(4).visible(false);
        $('#dataTable1').DataTable().column(5).visible(false);
        $('#dataTable1').DataTable().column(6).visible(true);
        $('#dataTable1').DataTable().column(7).visible(false);
        $('#dataTable1').DataTable().column(8).visible(false);
        $('#dataTable1').DataTable().column(9).visible(false);
      } else {
        $('#allnumber').show();
        $('#dataTable1').DataTable().column(4).visible(true);
        $('#dataTable1').DataTable().column(5).visible(true);
        $('#dataTable1').DataTable().column(6).visible(false);
        $('#dataTable1').DataTable().column(7).visible(true);
        $('#dataTable1').DataTable().column(8).visible(false);
        $('#dataTable1').DataTable().column(9).visible(true);
      }
      $('#dataTable1').DataTable().clear().rows.add(datatable1_dataset).draw();
      var datetosend = '0';
      if (datevar != '') {
        datetosend = datevar.toISOString().split('T')[0];
      }

      fetch('/getvotersbyelection/{{$electioncode}}/' + indexvar + '/' + clickvar + '/' + datetosend)
        .then(response => response.json()) // Parse the JSON response
        .then(data => {

          var voters_arr = Object.values(data[0]);

          voters_arr.forEach(function(item) {
            var logintime = item.loggedin_datetime !== null ? item.loggedin_datetime : '';

            var new_row = [item.voter_name, item.leader_name, item.mobile, item.usercode, item.loggedin, item.loggedout, item.votestatus, logintime, item.prf_code, ''];

            datatable1_dataset.push(new_row);
          });

          $('#dataTable1').DataTable().clear().rows.add(datatable1_dataset).draw();
          //==================================================
          var groupedData = {};
          $('#dataTable1').DataTable().rows().every(function() {
            // Get data for the current row
            var data = this.data();

            // Get the value of the first column
            var firstColumnValue = data[0];

            // Check if the value exists in the grouped data
            if (!groupedData[firstColumnValue]) {
              // If not, create a new array for it
              groupedData[firstColumnValue] = [];
            }

            // Push the row data into the corresponding group
            groupedData[firstColumnValue].push(data);
          });
          //===========================================================
          var rowCount = Object.keys(groupedData).length;
          $('#modal_allloggedusers').empty().append(rowCount);
          if (datevar != '') {
            $('#modal_newloggedusers').empty().append(data[1]);
          } else {
            $('#modal_newloggedusers').empty().append(rowCount);
          }

          if ($('#datamodal').is(':hidden')) {
            $('#datamodal').modal('show');
          }
          success_var = 1;
        })
        .catch(error => {
          console.error('Error fetching data:', error);
        });
    }


    function showdatamodal(indexvar, clickvar) {
      var currentDate = new Date();

      // Format the date as "YYYY-MM-DD" (required by the date input)
      var formattedDate = currentDate.toISOString().split('T')[0];

      // Set the default date for the input
      $('#loggedinfilterdate').val(formattedDate);
      fetchdata(indexvar, clickvar, datevar);
      $('#searchInput').val('');

    }

    function fetchDataAndUpdateloginChart() {

      fetch('/loggedinperc/{{$electioncode}}')
        .then(response => response.json()) // Parse the JSON response
        .then(data => {
          var datalogobj = data;
          $('#loginspan').text(datalogobj[0]['allprofiles'][0]);
          $('#candidatesspan').text(datalogobj[0]['candidates'][0]);
          $('#votersspan').text(datalogobj[0]['voters'][1]);
          // Update the chart with new data
          login_chart.data.datasets[0].data = datalogobj[0]['login'];
          login_chart.data.labels = [datalogobj[0]['login'][0] + ' : عدد الذين لم يسجلوا الدخول', datalogobj[0]['login'][1] + ' : عدد الذين سجلوا الدخول'];
          login_chart.update();
        })
        .catch(error => {
          console.error('Error fetching data:', error);
        });
    }

    var loginchart_ctx = document.getElementById('loginchart').getContext('2d');

    // Create the chart
    var login_chart = new Chart(loginchart_ctx, {
      type: 'doughnut', // Set the chart type to 'doughnut' for circular chart
      data: {
        labels: ['عدد الذين لم يسجلوا الدخول', 'عدد الذين سجلوا الدخول'],
        datasets: [{
          label: 'نسبة تسجيل الدخول',
          backgroundColor: [
            'rgba(255, 99, 132, 0.5)', // Red
            'rgba(54, 162, 235, 0.5)', // Blue
            'rgba(255, 206, 86, 0.5)', // Yellow
          ],
          borderColor: [
            'rgba(255, 99, 132, 1)', // Red
            'rgba(54, 162, 235, 1)', // Blue
            'rgba(255, 206, 86, 1)', // Yellow
          ],
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true
          }
        },
        plugins: {
          legend: {
            onClick: function(event, legendItem) {
              // Show value of the clicked label
              index = legendItem.index;
              var dataset = this.chart.data.datasets[0];
              var value = dataset.data[index];
              click_var = 2;
              showdatamodal(index, click_var);
              // Prevent default behavior (hiding labels)
              event.stopPropagation();
            }
          }
        },
        onClick: function(event, elements) {
          if (elements.length) {
            index = elements[0].index;
            var dataset = this.data.datasets[0];
            var value = dataset.data[index];
            click_var = 2;
            showdatamodal(index, click_var);
          }
        }
      }
    });







    function fetchDataAndUpdatevoteChart() {

      fetch('/votersperc/{{$electioncode}}')
        .then(response => response.json()) // Parse the JSON response
        .then(data => {
          $('#votespan').text(data[0] + data[1]);
          // Update the chart with new data
          electionvotes_chart.data.datasets[0].data = data;
          electionvotes_chart.data.labels = [data[0] + ' : عدد الذين لم صوتوا', data[1] + ' : عدد الذين صوتوا'];
          electionvotes_chart.update();
        })
        .catch(error => {
          console.error('Error fetching data:', error);
        });
    }



    var electionvoteschart_ctx = document.getElementById('votechart').getContext('2d');

    // Create the chart
    var electionvotes_chart = new Chart(electionvoteschart_ctx, {
      type: 'doughnut', // Set the chart type to 'doughnut' for circular chart
      data: {
        labels: ['عدد الذين لم صوتوا', 'عدد الذين صوتوا'],
        datasets: [{
          label: 'نسبة التصويت',
          backgroundColor: [
            'rgba(255, 99, 132, 0.5)', // Red
            'rgba(54, 162, 235, 0.5)', // Blue
          ],
          borderColor: [
            'rgba(255, 99, 132, 1)', // Red
            'rgba(54, 162, 235, 1)', // Blue
          ],
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true
          }
        },
        plugins: {
          legend: {
            onClick: function(event, legendItem) {
              // Show value of the clicked label
              index = legendItem.index;
              var dataset = this.chart.data.datasets[0];
              var value = dataset.data[index];
              click_var = 1;
              showdatamodal(index, click_var);
              // Prevent default behavior (hiding labels)
              event.stopPropagation();
            }
          }
        },
        onClick: function(event, elements) {
          if (elements.length) {
            index = elements[0].index;
            var dataset = this.data.datasets[0];
            var value = dataset.data[index];
            click_var = 1;
            showdatamodal(index, click_var);
          }
        }
      }
    });

    $(document).ready(function() {
      // Define the function to be executed asynchronously
      fetchDataAndUpdatevoteChart();
      fetchDataAndUpdateloginChart();
      /// Call the asyncFunction every 5 seconds using setInterval
      setInterval(fetchDataAndUpdatevoteChart, 10000); // 5000 milliseconds = 5 seconds
      setInterval(fetchDataAndUpdateloginChart, 10000); // 5000 milliseconds = 5 seconds
    });
    //fetchDataAndUpdatevoteChart();
    // fetchDataAndUpdateloginChart();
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

    function checkifanotherelectionisactive(){
      
      $("#dtelections tr").slice(1).each(function(index) {
        var tdobj = $('#round_td_' + index);
        var divs = tdobj.find('div').filter('[id*="row_div_"]'); // Find the two divs within the td  
        divs.each(function() {
          
          var checkboxes_status = $(this).find('input[type="checkbox"][class*="input_election_status"]');
         
          checkboxes_status.each(function(index) {
           
            var checkbox = checkboxes_status.eq(index); // Get checkbox at current index
            var isChecked = checkbox.prop('checked');
          
            if (isChecked) {
              return 1;
            }
            return 0;
          });
        });
      });
    }
  </script>
  @endsection