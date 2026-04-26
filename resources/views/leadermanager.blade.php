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
                <h2>إضافة مرشد</h2>
                <div class="dropdown-divider"></div>
                <form id="leadermanagerform" action="/saveleaderinfo" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="input_profile_code" name="input_profile_code" class="form-control" autocomplete="off" value="">
                    <input type="hidden" id="input_voters_codes" name="input_voters_codes" class="form-control" autocomplete="off" value="">
                    <!-- Searchable Select Input -->
                    <div class="form-group">
                        <label for="fullname">اسم العملية الإنتخابية*</label>
                        <select name="Select Dropdown" id="selectTest" class="js-example-basic-single form-control">
                            @if($Elections)
                            @foreach ($Elections as $election)
                            <option value="{{ $election->election_code }}">{{ $election->election_name }}</option>
                            @endforeach
                            @endif

                        </select>
                    </div>

                    <!-- Searchable Select Input -->
                    <div class="form-group">
                        <label for="fullname">اسم المرشد*</label>
                        <select name="Select Dropdown" id="selectleader" class="js-example-basic-single form-control">
                            @if($Profiles)
                            @foreach ($Profiles as $profile)
                            <option value="{{ $profile->profile_code }}">{{ $profile->full_name }}</option>
                            @endforeach
                            @endif

                        </select>
                    </div>

                    <!-- Searchable Select Input -->
                    <div class="dropdown-divider"></div>

<div class="container mt-4">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="input-group mb-3">
                                    <input type="text" id="searchInput" class="form-control" placeholder="بحث في الأسماء">
                                    <div class="input-group-prepend" data-toggle="modal" data-target="#listmodal" hidden id="btn_add_list">
                                        <span class="input-group-text btn-primary rounded-pill mr-2"><i class="fa fa-plus"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
          <label for="fullname">اسم المجموعة</label>
          <select  name ="Select Dropdown" id="select_voter_group" 
          class="js-example-basic-single form-control">
          <option value=""></option>
          @if($Groups)
                            @foreach ($Groups as $group)
                            <option value="{{ $group->voter_group_name }}">{{ $group->voter_group_name }}</option>
                            @endforeach
                            @endif
    </select>
</div>
                        </div>
                        <div class="row">
                            <!-- First DataTable -->
                            <div class="col-md-6">
                                <table id="dataTable1" class="table table-striped table-bordered table-sm">
                                    <thead>
                                        <tr style="width: 10px;">
                                            <th colspan="4" class="text-center" style="font-size:18px;" id="tab1">اختيار الأسماء</th>
                                        </tr>
                                        <tr style="font-weight: bold;">
                                            <th class="text-center"></th>
                                            <th class="text-center">اسم الناخب</th>
                                            <th class="text-center">رقم الهاتف</th>
                                            <th class="text-center">المجموعة</th>
                                            <th class="text-center"></th>
                                            <th class="text-center"></th>
                                           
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
                                            <th colspan="3" class="text-center" style="font-size:18px;" id="tab2">الأسماء المختارة</th>
                                        </tr>
                                        <tr class="text-center" style="font-weight: bold;">
                                            <th>اسم الناخب</th>
                                            <th>رقم الهاتف</th>
                                            <th>المجموعة</th>
                                            <th></th>
                                            <th></th>
                                            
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

            <button type="button" class="btn btn-primary" onclick="submitform();">حفظ المعلومات</button>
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


    fetchvotersdata();


    $('#select_voter_group').on('change', function() {
        var selectedValue = $(this).val(); // Get the selected value
        $('#dataTable1').DataTable().column(3).search(selectedValue).draw();
    });

    $(document).ready(function() {

        $('#selectleader').change(function() {
            fetchvotersdata();
        });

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
                },
                {
                    "targets": [4,5],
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
                    "targets": [3,4],
                    "visible": false

                }
            ]
        });
        

    });

    function fetchvotersdata() {
        datatable2_dataset.length = 0;
       
        //showOverlay();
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
        // Handle the change event here
        var election_code = $('#selectTest').val();
        var leader_code = $('#selectleader').val();
        // Clear existing options
        //$('#select_voter_group').empty();
        // Make a GET request to fetch data from Laravel route
        fetch('/getvotersbyleader/'+election_code+'/' + leader_code)
            .then(response => response.json()) // Parse the JSON response
            .then(data => {
                //$('#input_voter_group').val(data.voter_group_code);
                
                var profiles_array = data.allfreeprofiles;
                var voters_rel_leader = data.voters_rel_leader;
                datatable1_dataset.length = 0;
                profiles_array.forEach(function(item) {
                    var new_row = ['',item.full_name, item.mobile,item.voter_group_name,item.voter_group_code, item.profile_code];
                    datatable1_dataset.push(new_row);
                });
                $('#dataTable1').DataTable().clear().rows.add(datatable1_dataset).draw();
                // Iterate through each row of the DataTable
                $('#dataTable1').DataTable().rows().every(function() {
                    var rowData = this.data();
                    if (rowData && rowData.length > 0) {
                        var name = rowData[1];
                        var mobile = rowData[2];
                        var group_name = rowData[3];
                        var group_code = rowData[4];
                        var profilecode = rowData[5];
                        
                        if ($.inArray(profilecode, voters_rel_leader) !== -1) {
                        var new_row2 = [name, mobile,group_name,group_code, profilecode];
                        datatable2_dataset.push(new_row2);
                        // Find and check the checkbox in the current row
                            $(this.node()).find('input[type="checkbox"]').prop('checked', true);
                        }else{
                            $(this.node()).find('input[type="checkbox"]').prop('checked', false); 
                        }
                    }
                });
                $('#dataTable2').DataTable().clear().rows.add(datatable2_dataset).draw();
                success_var = 1;
            })
            .catch(error => {
                console.error('Error fetching data:', error);
            });
        
    }

    
    // Initialize Select2 for the searchable dropdown with custom "No results found" phrase
    $('#selectTest').select2({
        placeholder: 'اختيار عملية إنتخابية',
        allowClear: true,
        language: {
            noResults: function() {
                return 'لا يوجد نتائج';
            }
        }
    });
    $('#selectleader').select2({
        placeholder: 'اختيار اسم',
        allowClear: true,
        language: {
            noResults: function() {
                return 'لا يوجد نتائج';
            }
        }
    });
    $('#select_voter_group').select2({
        placeholder: 'اختيار مجموعة',
        allowClear: true,
        language: {
            noResults: function() {
                return 'لا يوجد نتائج';
            }
        }
    });

    function clearForm() {
        $('#dataTable1 tbody').empty();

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

   
     // Handle checkbox change event using event delegation
     $('#dataTable1').on('change', 'tbody td:first-child input[type="checkbox"]', function() {
        // Get the data object for the clicked row
        var row = $('#dataTable1').DataTable().row($(this).closest('tr'));
        var rowData = row.data();
        var name = rowData[1];
        var mobile = rowData[2];
        var group_code = rowData[4];
        var group_name = rowData[3];
        var profilecode = rowData[5];
        var isChecked = $(this).is(':checked');
        var rowindex = row.index();
        var new_row = [name, mobile,group_name,group_code, profilecode];
       
        if (isChecked) {
            datatable2_dataset.push(new_row);
        } else {
           
            for (var i = datatable2_dataset.length - 1; i >= 0; i--) {
                if (datatable2_dataset[i][4] == new_row[4]) {
                    datatable2_dataset.splice(i, 1);
                }
            }
           
        }

        $('#dataTable2').DataTable().clear().rows.add(datatable2_dataset).draw();
    });

    $('#searchInput').on('keyup', function() {
        
        $('#dataTable1').DataTable().search($(this).val()).draw();
    });

    function submitform(){
        var voters_data = [];
        var voters_data_detail=[];
        // Iterate over each row in the DataTable
        $('#dataTable2').DataTable().rows().every(function(index, element) {
            var rowData = this.data();
            var voter_code=rowData[4];
            var voter_group_code=rowData[3];
            
            voters_data.push({ voter_code: voter_code, voter_group_code: voter_group_code });
        });
        var hashMapJson = {
            "electioncode": $('#selectTest').select2().val(),
            "leader_code": $('#selectleader').select2().val(),
            "voters": JSON.stringify(voters_data)
        };
        // Convert formData array to JSON string
        var jsonData = JSON.stringify(hashMapJson);
        // Set the value of a hidden input field in the form
        $('#input_voters_codes').val(jsonData);
        $('#leadermanagerform').submit();
    }
</script>

@endsection