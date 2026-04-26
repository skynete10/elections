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
       /* Customize the back arrow color */
    .back-arrow {
      color: #6c757d; /* Gray color */
    }
    /* Additional styles */
    .arrow-container {
      
      padding-top: 15px; /* Add some padding for spacing */
    }
       /* Define your animation here */
  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  /* Define animation class */
  .refresh-animation {
    animation: spin 1s linear infinite;
  }
             #pageMessages {
      position: fixed;
      bottom: 15px;
      right: 15px;
      width: 100%;
    }
         .green-check {
      color: green;
    }
         .red-x {
      color: red;
    }
         .active-circle {
      display: inline-block;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background-color: green;
      margin-right: 5px; /* Adjust as needed */
    }
    .disactive-circle {
      display: inline-block;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background-color: red;
      margin-right: 5px; /* Adjust as needed */
    }
         .navbar-nav {
         font-size: 18px;
         /* Adjust the font size as needed */
         }
         .navbar-brand img {
         border-radius: 50%;
         }
         /* Custom CSS for DataTable header font weight */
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
      </style>
      <!-- Navbar -->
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
      <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
         <a class="navbar-brand" href="{{ route('guesthome') }}">
        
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
         <span >أفراد المجموعة</span>
         @endif
         </a>
         <!-- Toggle button for mobile -->
         <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
         <span class="navbar-toggler-icon"></span>
         </button>
         <!-- Navbar links -->
         <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Logout Icon -->
            <ul class="navbar-nav ml-auto">
               <li class="nav-item">
                  <a class="nav-link" href="{{ route('logout', ['profile_code' => $users->profile_code])}}">
                  <i class="fas fa-sign-out-alt"></i> خروج
                  </a>
               </li>
            </ul>
         </div>
      </nav>
  <!-- Back arrow -->
  <div class="container arrow-container">
  <a href="{{ route('guesthome') }}">
    <i class="fas fa-arrow-left fa-2x back-arrow"></i>
  </a>
</div>
      <div class="loading-container" style="display:none;">
         <div class="progress">
            <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
         </div>
      </div>
      <div id="pageMessages">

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
      <!-- Table with MDBootstrap DataTables -->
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
      <div class="dropdown-divider"></div>
      <div class="container mt-5">
        
         <div class="modal-header">

<input type="date" class="form-control rounded" id="input_filter_date" name="input_filter_date" onchange="fetchdata(this.value)"/>

<button class="btn btn-primary mt-0" type="button" id="btnrefreshleaderdash">
  <i class="fas fa-refresh"></i>
</button>


</div>
         <div class="datatable" data-mdb-datatable-init data-mdb-striped="true" data-mdb-bordered="true" data-mdb-full-pagination="true" data-mdb-selectable="true" data-mdb-sm="true">
            <table id="dataTable1" class="table table-striped table-bordered table-sm" style="width:100%">
               <thead class="text-center">
                  <tr>
                     <th class="text-center">الناخب</th>
                     <th class="text-center">تسجيل الدخول</th>
                     <th class="text-center">التصويت</th>
                     <th class="text-center"></th>
                     <th class="text-center"></th>
                     <th class="text-center"></th>
                     <th class="text-center">prf_code</th>
                  </tr>
               </thead>
               <tbody class="text-center">
               </tbody>
            </table>
         </div>
      </div>
   </section>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
   <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
   <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
   <script>
          var sett_id_var = @if(empty($sett_id_var)) false @else {!! json_encode($sett_id_var) !!} @endif;
      
      var datatable1_dataset = [];
      
       $(document).ready(function() {
             // Get the current date
             var currentDate = new Date();
             
      
             // Format the date and time as "YYYY-MM-DDTHH:MM" (required by the datetime-local input)
             var formattedDateTime = currentDate.toISOString().slice(0, 10);
         
             // Set the default date and time for the input
             $('#input_filter_date').val(formattedDateTime);
      
      
             var table1 = $('#dataTable1').DataTable({
                 data: datatable1_dataset,
                 searching: true, // Disable search box
                 lengthChange: false, // Disable length change feature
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
                     },{
            orderable: true,
            className: 'reorder',
            targets: [0, 1, 2]
          },{
                    "targets": [3,6],
                    "visible": false

                },{
                    "targets": [5],
                    "visible": sett_id_var

                },
          {
            orderable: false,
            targets: '_all'
          }, {
            targets: 4,
            render: function(data, type, row, meta) {
              
              if (row[3]=='1') {
                return '<i class="fas fa-check green-check"></i>';
              }else{
               return '<i class="fas fa-times red-x"></i>';
              }
              return data;
            }
          }, {
            targets: 5,
            render: function(data, type, row, meta) {
              
              if (type === 'display') {
                return '<i class="fa fa-refresh" aria-hidden="true" id="refreshIcon" ></i>';
              }
              return data;
            }
          }
                 ]
             });
      
             fetchdata($('#input_filter_date').val());
             //setInterval(fetchdata($('#input_filter_date').val()), 10000); // 5000 milliseconds = 5 seconds
      
             $('#btnrefreshleaderdash').click(function() {
               fetchdata($('#input_filter_date').val());
             });
            });


            $('#dataTable1').on('click', 'tbody td:last-child', function() {
        // Get the row index
        startAnimation(this);
        var rowIndex = $('#dataTable1').DataTable().row($(this).closest('tr')).index();
       
        // Get the data for the clicked row
        var rowData = $('#dataTable1').DataTable().row(rowIndex).data();
        
        // Log or do something with the row data
        // Example: Open a modal with row details
        var prf_code = rowData[6];

        resetusercode(prf_code,rowIndex);
      });
      
       function fetchdata(senderobj){
         
           
        
             datatable1_dataset.length = 0;
             datevar=senderobj;
             
             electioncode='{{$electionobj->election_code}}';
             $('#dataTable1').DataTable().clear().rows.add(datatable1_dataset).draw();
          
           fetch('/getvotersforleaderinfo/' + datevar+'/'+electioncode )
             .then(response => response.json()) // Parse the JSON response
             .then(data => {
               var voters_arr = data;
               
               voters_arr.forEach(function(voter, index) {
               
                   var new_row = [voter['voter_name'], voter['loggedin'],
                   voter['votestatus'],voter['isconnected'],'','',voter['profile_code']];
                 
                   datatable1_dataset.push(new_row);
                 });
                 
                 $('#dataTable1').DataTable().clear().rows.add(datatable1_dataset).draw();
             })
             .catch(error => {
               console.error('Error fetching data:', error);
             });
       }

       function resetusercode(prfcode,rowIndex) {
      var refreshIcon = document.getElementById('refreshIcon');
      $('#refreshIcon').addClass("rotate");

      axios.put('/resetusercode/' + prfcode)
        .then(response => {
          $('#refreshIcon').removeClass("rotate");
          createAlert('', 'تم تفعيل الرمز', '', 'success', true, true, 'pageMessages');
          stopAnimation();
          // Find the row where column 8 (index 7) has the value 'prfcode'
         
        })
        .catch(error => {
          alert(error); // Output any errors
          // Handle error if needed
        });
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
function startAnimation(icon) {
    // Add animation class to the clicked icon
    $(icon).addClass('refresh-animation');

    // Remove animation class after a delay
    setTimeout(function() {
      $(icon).removeClass('refresh-animation');
    }, 1000); // Adjust the delay as needed
  }
  function stopAnimation(icon) {
  // Remove animation class
  $(icon).removeClass('refresh-animation');
}
   </script>
</html>