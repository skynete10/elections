@extends('layouts.app')

@section('content')

<style>
    /* Custom CSS for DataTable header font weight */
   #dataTable1 thead th,
    #dataTable2 thead th {
        font-weight: bold;
        font-size: 20px;
    }

    #dataTable1 tbody td,
    #dataTable2 tbody td {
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
<!-- Include Select2 CSS -->
<link href="//cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.css" rel="stylesheet" />
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.full.js"></script>
<section dir="rtl">
    <!-- Registration Form with Picture Upload -->
    <!-- Registration Form with Picture Upload -->
    <!-- Registration Form with Picture Upload -->
    <div class="container mt-5">
        <div class="row" style="font-size: 18px;">
            <div class="col-md-12" style="text-align: right;">
                <h2>إضافة مجموعة ناخبين</h2>
                <div class="dropdown-divider"></div>
                <form id="votergroupmanagerform" action="/savevotergroup" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="input_voters_group" name="input_voters_group" class="form-control" autocomplete="off" value="">
                    <!-- Searchable Select Input -->
                    <div class="form-group">
                        <label for="fullname">اسم العملية الإنتخابية*</label>
                        <select name="Select Dropdown" id="select_election" class="js-example-basic-single form-control">
                            @if($Elections)
                            @foreach ($Elections as $election)
                            <option value="{{ $election->election_code }}">{{ $election->election_name }}</option>
                            @endforeach
                            @endif

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="fullname">اسم المجموعة*</label>
                        <input type="text" class="form-control" id="input_voter_group_name" name="input_voter_group_name" required oninvalid="this.setCustomValidity('أدخل اسم المجموعة')" oninput="this.setCustomValidity('')">
                    </div>

                    <div class="container mt-4">
                        <input type="text" id="sharedSearch" class="form-control mb-3" placeholder="بحث في الأسماء">
                        <!-- Switch Toggle Button -->
                        <div class="input-group ">
                            <div class="input-group">
                                <div class="custom-control custom-switch mb-2 col-md-1">
                                    <input type="checkbox" class="custom-control-input" id="input_voters_male" name="input_voters_male" checked onchange="filterTable();">
                                    <label class="custom-control-label" for="input_voters_male">ذكر</label>
                                </div>

                                <div class="custom-control custom-switch mb-0 col-md-1">
                                    <input type="checkbox" class="custom-control-input" id="input_voters_female" name="input_voters_female" checked onchange="filterTable();">
                                    <label class="custom-control-label" for="input_voters_female">أنثى</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <!-- First DataTable -->
                            <div class="col-md-6">
                                <table id="dataTable1" class="table table-striped table-bordered table-sm">
                                    <thead>
                                        <tr style="width: 10px;">
                                            <th colspan="5" class="text-center" style="font-size:18px;" id="tab1">اختيار الأسماء</th>
                                        </tr>
                                        <tr style="font-weight: bold;">
                                        <th></th>
                                            <th>الإسم</th>
                                            <th>الجنس</th>
                                            <th>رقم الهاتف</th>
                                            <th>المجموعة</th>
                                            <th ></th>
                                           
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Table 1 body content will be inserted here -->
                                    </tbody>
                                </table>
                            </div>

                            <!-- Second DataTable -->
                            <div class="col-md-6">
                                <table id="dataTable2" class="table table-striped table-bordered table-sm">
                                    <thead>
                                        <tr style="width: 10px;">
                                            <th colspan="4" class="text-center" style="font-size:18px;" id="tab2">الأسماء المختارة</th>
                                        </tr>
                                        <tr class="text-center" style="font-weight: bold;">
                                        <th>اسم الناخبين</th>
                                            <th>الجنس</th>
                                            <th>رقم الهاتف</th>
                                            <th ></th>
                                            
                                            
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <!-- Add more rows as needed -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

            </div>

            <button type="button" class="btn btn-primary" onclick="savevotersgroup()">حفظ المعلومات</button>
            <!-- Clear Button -->
            <button type="button" class="btn btn-secondary ml-2" onclick="clearForm()">مسح</button>
            </form>
        </div>
    </div>
</section>


<!-- Include Select2 JS -->
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script>
    var datatable1_dataset = [];
    var datatable2_dataset = [];
    // Simulate loading progress
    let progressBar = document.querySelector('.progress-bar');
    let loadingContainer = document.querySelector('.loading-container');
    // Initialize Select2 for the searchable dropdown with custom "No results found" phrase
    $('#select_election').select2({
        placeholder: 'اختيار عملية إنتخابية',
        allowClear: true,
        language: {
            noResults: function() {
                return 'لا يوجد نتائج';
            }
        }
    });
    $('#selectLeader').select2({
        placeholder: 'اختيار معرف',
        allowClear: true,
        language: {
            noResults: function() {
                return 'لا يوجد نتائج';
            }
        }
    });

    var table1 = $('#dataTable1').DataTable({
            data: datatable1_dataset,
            searching: false, // Disable search box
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
                },
                {
                    "targets": [5],
                    "visible": false

                },
                {
                    targets: 0,
                    render: function(data, type, row, meta) {
                        if (type === 'display') {
                            return '<input type="checkbox">';
                        }
                        return data;
                    }
                }
            ]
        });
        //============
        var table2 = $('#dataTable2').DataTable({
            data: datatable2_dataset,
            searching: false, // Disable search box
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
                },
                {
                    "targets": [3],
                    "visible": false

                }
            ]
        });

        var electioncode = $('#select_election').select2().val();
        
        // Fetch data from  API
        fetchdata(electioncode);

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

    $('#sharedSearch').on('keyup', function() {
        
        $('#dataTable1').DataTable().search($(this).val()).draw();
        });

    function savevotersgroup(){
       
       var voters_group_data = [];
       // Iterate over each row in the DataTable
       $('#dataTable2').DataTable().rows().every(function(index, element) {
           var rowData = this.data();
           voters_group_data.push(rowData[3]);
       });
       
       var hashMapJson = {
           "electioncode": $('#select_election').val(),
           "voter_group_name": $('#input_voter_group_name').val(),
           "votersgroup": JSON.stringify(voters_group_data),
       };
       // Convert formData array to JSON string
       var jsonData = JSON.stringify(hashMapJson);
       
       // Set the value of a hidden input field in the form
       $('#input_voters_group').val(jsonData);
       
       $('#votergroupmanagerform').submit();
   }

    // Function to filter table by name
  function filterTable() {
    var input, filter, table, tr, td, i, txtValue;
    var isChecked_male = $('#input_voters_male').prop('checked');
    var isChecked_female = $('#input_voters_female').prop('checked');
    if((isChecked_male==true)&&(isChecked_female==true)){
        filter = '';
    }
    if((isChecked_male==false)&&(isChecked_female==false)){
        filter = 0;
    }
    if((isChecked_male==true)&&(isChecked_female==false)){
        filter = 1;
    }
    if((isChecked_male==false)&&(isChecked_female==true)){
        filter = 2;
    }
    table = document.getElementById("dataTable1");
    tr = table.getElementsByTagName("tr");
   
    // Loop through all table rows, and hide those who don't match the search query
    for (i = 0; i < tr.length; i++) {
      td = tr[i].getElementsByTagName("td")[6]; // Change index to the desired column (0-based index)
      if (td) {
        txtValue = td.textContent || td.innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1) {
          tr[i].style.display = "";
        } else {
          tr[i].style.display = "none";
        }
      }
    }
  }

  function fetchdata(electioncode) {
       // showOverlay();
        datatable2_dataset.length = 0;
        $('#dataTable2').DataTable().clear().rows.add(datatable2_dataset).draw();
        let progress = 0;
        let success_var = 0;
        progressBar.style.width = 0;
        loadingContainer.style.display = 'block'; // Show the loading container
        let interval = setInterval(() => {
            progress += Math.random() * 50;
            if (success_var == 1) {
                
                clearInterval(interval);
                loadingContainer.style.display = 'none'; // Hide the loading container when loading is complete
                
                //hideOverlay();


            } else {
                progressBar.style.width = progress + '%';
                progressBar.setAttribute('aria-valuenow', progress);
            }
        }, 500);
       
        fetch('/voterprofilesforgroups/' + electioncode)
            .then(response => response.json()) // Parse the JSON response
            .then(data => {
                var profiles_array = data;
                
                datatable1_dataset.length = 0;
                profiles_array.forEach(function(item) {
                       var sex = item.sex == 1 ? 'ذكر' : 'أنثى';
                        var new_row = ['', item.full_name,sex, item.mobile, item.voter_group_name, item.profile_code,''];
                        datatable1_dataset.push(new_row);
                    });

                $('#dataTable1').DataTable().clear().rows.add(datatable1_dataset).draw();
                // Iterate through each row of the DataTable
                $('#dataTable1').DataTable().rows().every(function() {
                    var rowData = this.data();
                    if (rowData[4] != '') {
                        var name = rowData[1];
                        var sex = rowData[2] == 1 ? 'ذكر' : 'أنثى';
                        var mobile = rowData[3];
                        var profilecode = rowData[3];
                        var new_row2 = [name,sex, mobile, profilecode];
                        //datatable2_dataset.push(new_row2);
                        // Find and check the checkbox in the current row
                       // $(this.node()).find('input[type="checkbox"]').prop('checked', true);
                    }
                });
                $('#dataTable2').DataTable().clear().rows.add(datatable2_dataset).draw();
                // Loop through each checkbox and check it
                $('#dataTable1').find('input[type="checkbox"]').each(function() {
                    //$(this).prop('checked', true);
                });
                success_var = 1;
            })
            .catch(error => {
                console.error('Error fetching data:', error);
            });


    }

    // Handle checkbox change event using event delegation
    $('#dataTable1').on('change', 'tbody td:first-child input[type="checkbox"]', function() {
        // Get the data object for the clicked row
        var row = $('#dataTable1').DataTable().row($(this).closest('tr'));
        var rowData = row.data();
        var name = rowData[1];
        var sex = rowData[2] == 1 ? 'ذكر' : 'أنثى';
        var mobile = rowData[3];
        var profilecode = rowData[5];
        var isChecked = $(this).is(':checked');
        var rowindex = row.index();
        var new_row = [name,sex, mobile, profilecode];
        if (isChecked) {
            datatable2_dataset.push(new_row);
        } else {
            for (var i = datatable2_dataset.length - 1; i >= 0; i--) {
                if (datatable2_dataset[i][2] == new_row[2]) {
                    datatable2_dataset.splice(i, 1);
                }
            }
        }

        $('#dataTable2').DataTable().clear().rows.add(datatable2_dataset).draw();
    });

    $('#select_election').on('change', function() {
            var electioncode = $(this).select2().val();

            // Fetch data from  API
            fetchdata(electioncode);
        });
</script>

@endsection