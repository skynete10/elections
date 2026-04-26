@extends('layouts.app')

@section('content')
<style>
    /* Custom CSS for DataTable header font weight */
    #dtleaders thead th {
        font-weight: bold;
        font-size: 20px;
    }

    #dtleaders tbody td {
        font-size: 14px;
    }

    #dtleaders td {
      text-align: center;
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

    #printtable {
        border-collapse: collapse;
        width: 100%;
        border: 2px solid black;
        /* Add border to the table */
    }

    #printtable th,
    td {
        border: 1px solid black;
        /* Add border to table cells */
        padding: 8px;
        text-align: left;
    }
</style>
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.0/xlsx.full.min.js"></script>

<section dir="rtl">
    @if($election)
    <?php $election_name=$election->election_name;?>
    @else
    <?php $election_name='';?>
    @endif
    <!-- Table with MDBootstrap DataTables -->
    <div class="container mt-5">
        <h2 style="text-align: right;">لائحة المرشدين/مجموعات الناخبين</h2>
        <div class="row">
            <div class="d-flex justify-content-between align-items-center col-md-12">
                <div class="md-form m-0 col-md-8">
                    <input type="text" id="searchInput" class="form-control" placeholder="بحث" autocomplete="off">
                </div>
                <button type="button"  class="btn btn-success
                 btn-lg clear-btn m-1" onclick="printleaders();">
                 <i class="fas fa-print" style="font-size: 24px;"></i></button>
                 
                 <button type="button"  class="btn btn-primary
                 btn-lg clear-btn m-1" id="exportBtn">
                 <i class="fas fa-file-excel" style="font-size: 24px;"></i></button>
            </div>
            

        </div>
        <div class="form-group">
                      
                        <select name="Select Dropdown" id="selectTest" class="js-example-basic-single form-control">
                            @if($Elections)
                            @foreach ($Elections as $election)
                            <option value="{{ $election->election_code }}">{{ $election->election_name }}</option>
                            @endforeach
                            @endif

                        </select>
                    </div>
        <div class="datatable" data-mdb-datatable-init data-mdb-striped="true" data-mdb-bordered="true" data-mdb-full-pagination="true" data-mdb-selectable="true" data-mdb-sm="true">

            <table id="dtleaders" class="table table-striped table-bordered table-sm" style="width:100%">
                <thead class="text-center">
                    <tr>
                        <th class="text-center">المرشد</th>
                        <th class="text-center">رقم الهاتف</th>
                        <th class="text-center d-none d-sm-table-cell">عدد الأعضاء</th>
                        <th class="text-center d-none d-sm-table-cell">الرمز</th>
                        <th class="text-center"></th>
                        <th class="text-center"></th>
                    </tr>

                </thead>

                <tbody>
                    
                </tbody>
            </table>
        </div>
        <!-- Hidden container to hold the printable content -->
        <div id="printContainer"></div>
        <!-- Modal -->
        <div class="modal fade " id="leader_members_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" dir="rtl">
            <div class="modal-dialog modal-xl" role="document" style="width: 50%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">لائحة الناخبين</h5>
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
                                <div class="col-md-12">
                                    <div class="input-group mb-3">
                                        <input type="text" id="inputsearch" class="form-control" placeholder="بحث في الأسماء">
                                        <div class="input-group-prepend" data-toggle="modal" data-target="#exampleModal" hidden id="btn_add_list">
                                            <span class="input-group-text btn-primary rounded-pill mr-2"><i class="fa fa-plus"></i></span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <!-- First DataTable -->
                                <div class="col-md-12">
                                    <table id="dataTable_modal1" class="table table-striped table-bordered table-sm">
                                        <thead>

                                            <tr class="text-center" style="font-weight: bold;">
                                                <th><input type="checkbox" class="filled-in chk-col-red chk-md" id="leadervotercheckbox"></th>
                                                <th>الإسم</th>
                                                <th>رقم الهاتف</th>
                                                <th>المجموعة</th>
                                                <th>العنوان</th>
                                                <th>رمز التعريف</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <!-- Add more rows as needed -->
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                            <div class="modal-footer ">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                <button type="submit" class="btn btn-primary" onclick="printuserscodes();">طباعة</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- Initialize MDBootstrap DataTables -->
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
        <script>
            var datatable1_dataset = [];
            let progressBar = document.querySelector('.progress-bar');
            let loadingContainer = document.querySelector('.loading-container');
            
            $("#leadervotercheckbox").change(function() {
                // Check if the leader checkbox is checked
                
                if ($(this).prop("checked")) {
                    // If checked, check all TR checkboxes
                    $("#dataTable_modal1 tr input[type='checkbox']").prop("checked", true);
                } else {
                    // If unchecked, clear all TR checkboxes
                    $("#dataTable_modal1 tr input[type='checkbox']").prop("checked", false);
                }
            });

            function showvoters(leadername, leaderinfo) {

                $('#dataTable_modal1 tbody').empty();
                var voters = leaderinfo;
                var leader = leadername;
                if (voters == '') {
                    alert("لا يوجد مرشحين");
                } else {
                    // Parse the JSON string to convert it into an object
                    var infoArray = JSON.parse(voters);

                    // Access the array within the object

                    $('#leadergrouptitle').text("مجموعة المرشد : " + leader);
                    $('#input_leadername').val(leader);

                    infoArray.forEach(function(element) {

                        var newRow = '<tr class="text-center">' +
                            '<th><input type="checkbox" class="filled-in chk-col-red chk-md" id="customCheckbox2" ></th>' +
                            '<th>' + element.full_name + '</th>' +
                            '<th>' + element.mobile + '</th>' +
                            '<th></th>' +
                            '<th>' + (element.address !== null ? element.address : '') + '</th>' +
                            '<th>' + element.user_code + '</th>' +
                            '</tr>';
                        $('#dataTable_modal1').append(newRow);
                    });
                    $("#dataTable_modal1 tr input[type='checkbox']").prop("checked", true);
                    $('#leader_members_modal').modal('show');
                }
            }


            $(document).ready(function() {
                $('#searchInput').on('keyup', function() {
                    var searchText = $(this).val().toLowerCase();

                    $('tbody tr').each(function() {
                        var rowData = $(this).text().toLowerCase();
                        if (rowData.indexOf(searchText) === -1) {
                            $(this).hide();
                        } else {
                            $(this).show();
                        }
                    });
                });

                var table = $('#dtleaders').DataTable({
                    data: datatable1_dataset,
                    searching: false, // Disable search box
                    lengthChange: false, // Disable length change feature
                    language: {
                        "sInfo": "عرض _START_ إلى _END_ من أصل _TOTAL_",
                        "paginate": {
                            "next": "الصفحة القادمة",
                            "previous": "الصفحة السابقة"
                        },
                        "emptyTable": "لا توجد معلومات",

                    },
                    rowReorder: true,
                    columnDefs: [{
                            orderable: true,
                            className: 'reorder',
                            targets: [0, 1, 2]
                        },
                        {
                            orderable: false,
                            targets: '_all'
                        },
                        {
                    "targets": [4],
                    "visible": false

                },
                        {
                    targets: 5,
                    render: function(data, type, row, meta) {
                        if (type === 'display') {
                            return '<i class="fa fa-eye" aria-hidden="true"></i>';
                        }
                        return data;
                    }
                }
                    ]
                });
                function exportToExcel(data, filename) {
    var wb = XLSX.utils.book_new();
    var ws = XLSX.utils.aoa_to_sheet(data);
    // Define style for header row (first row)
    var firstRowStyle = {
        font: { bold: true }, // Make font bold
        fill: { fgColor: { rgb: "FFFF00" } } // Set background color (yellow)
    };

    // Apply style to cells in the first row
    for (var i = 0; i < data[0].length; i++) {
        var cellRef = XLSX.utils.encode_cell({ r: 0, c: i }); // Get cell reference
        ws[cellRef].s = firstRowStyle; // Apply style
    }
    XLSX.utils.book_append_sheet(wb, ws, "Sheet1");
    XLSX.writeFile(wb, filename + ".xlsx");
}

$("#exportBtn").click(function() {
     var tabData = [];
     var rowDataOBJ = ['المرشد', 'هاتف المرشد', 'رمز المرشد',
           'الناخب','رمز الناخب'];
         tabData.push(rowDataOBJ);
     $('#dtleaders').DataTable().rows().every(function() {
         var rowData = this.data();
         var usersdata = JSON.parse(rowData[4]);
        
         
         usersdata.forEach(function(obj, index) {
            var rowDataOBJ = [rowData[0], rowData[1], rowData[3],obj.full_name,obj.user_code];
            tabData.push(rowDataOBJ);
         });
         
     });
    

     exportToExcel(tabData, "users");
 });
   


            });

            fetchvotersbyelections();

            function confirmDelete() {
                if (confirm('Are you sure you want to delete this row?')) {
                    // Implement your delete logic here
                    alert('Delete button clicked');
                }
            }

            $('#inputsearch').on('keyup', function() {
                let value = $(this).val().toLowerCase();
                $('#dataTable_modal1 tbody tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });


          
            function printleaders(){
                let selectedData = [];
                $('#dtleaders').DataTable().rows().every(function() {
                 var rowData = this.data();
                        let name = rowData[0];
                        let mobile = rowData[1];
                        let usercode = rowData[3];
                        selectedData.push({
                            name,
                            mobile,
                            usercode
                        });
                 });
                


              
                    let printContent = `
                <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

                <div class="container" style="text-align: right;">
                    <div class="row">
                      
                        <div class="col">
                        <h5> لائحة المرشدين للعملية الانتخابية  : {{$election_name}}</h5>
                            <table class="table table-bordered" style="text-align: right;">
                                <thead class="thead-dark">
                                  
                                    <tr>
                                        <th>الرمز</th>
                                        <th>الهاتف</th>
                                        <th>الاسم</th>
                                    </tr>
                                </thead>
                                <tbody>
            `;
                    selectedData.forEach(data => {
                        printContent += `
                    <tr>
                        <td>${data.usercode}</td>
                        <td>${data.mobile}</td>
                        <td>${data.name}</td>
                    </tr>
                `;
                    });
                    printContent += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;

           // Specify the dimensions of the window
let windowWidth = 800;
let windowHeight = 800;

// Calculate the position to center the window on the screen
let screenWidth = window.screen.width;
let screenHeight = window.screen.height;

let windowLeft = (screenWidth - windowWidth) / 2;
let windowTop = (screenHeight - windowHeight) / 2;

// Open a new window with the specified dimensions and centered position
var printWindow = window.open('', '', `width=${windowWidth}, height=${windowHeight}, left=${windowLeft}, top=${windowTop}`);

            printWindow.document.write('<html><head><title>DIV Contents</title>');
            printWindow.document.write('</head><body >');
            printWindow.document.write(printContent);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
           // printWindow.print();
                
            }

            function printuserscodes() {
            
                let selectedData = [];
               
                $('#dataTable_modal1').DataTable().rows().every(function() {
                 var rowData = this.data();
                
                        let name = rowData[1];
                        let mobile = rowData[2];
                        let usercode = rowData[5];
                        selectedData.push({
                            name,
                            mobile,
                            usercode
                        });
                 });


                if (selectedData.length > 0) {
                    let printContent = `
                <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

                <div class="container" style="text-align: right;">
                    <div class="row">
                      
                        <div class="col">
                        <h5> المرشد : ` + $('#input_leadername').val() + `</h5>
                       
                        
                            <table class="table table-bordered" style="text-align: right;">
                                <thead class="thead-dark">
                                  
                                    <tr>
                                        <th>الرمز</th>
                                        <th>الهاتف</th>
                                        <th>الاسم</th>
                                    </tr>
                                </thead>
                                <tbody>
            `;
                    selectedData.forEach(data => {
                        printContent += `
                    <tr>
                        <td>${data.usercode}</td>
                        <td>${data.mobile}</td>
                        <td>${data.name}</td>
                    </tr>
                `;
                    });
                    printContent += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;
                   
                    // Specify the dimensions of the window
let windowWidth = 800;
let windowHeight = 800;

// Calculate the position to center the window on the screen
let screenWidth = window.screen.width;
let screenHeight = window.screen.height;

let windowLeft = (screenWidth - windowWidth) / 2;
let windowTop = (screenHeight - windowHeight) / 2;

// Open a new window with the specified dimensions and centered position
var printWindow = window.open('', '', `width=${windowWidth}, height=${windowHeight}, left=${windowLeft}, top=${windowTop}`);

                    printWindow.document.write(printContent);
                    printWindow.document.close();
                    //printWindow.print();
                } else {
                    alert("لم يتم اختيار الاسماء");
                }
            }
            $('#selectTest').change(function() {
                fetchvotersbyelections();
             });

        function fetchvotersbyelections(){
            datatable1_dataset.length = 0;
       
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
            var election_code = $('#selectTest').val();
            fetch('/getvotersbyelectioncode/'+election_code)
            .then(response => response.json()) // Parse the JSON response
            .then(data => {
                
                var leaders_array = data;
                
                datatable1_dataset.length = 0;
                leaders_array.forEach(function(item) {
                    var leadername = item['full_name'];
                    var full_names_json = item['full_names_json'];
                    var new_row = [leadername, item['mobile'],item['leader_counts_members'],
                    item['user_code'],full_names_json,''];
                    datatable1_dataset.push(new_row);
                });
              
                $('#dtleaders').DataTable().clear().rows.add(datatable1_dataset).draw();
             
                success_var = 1;
            })
            .catch(error => {
                console.error('Error fetching data:', error);
            });
        }

        $('#dtleaders').on('click', 'tbody td:last-child', function() {
        // Get the row index
        //var rowIndex = $(this).closest('tr').index();
        var rowIndex = $('#dtleaders').DataTable().row($(this).closest('tr')).index();
       
        // Get the data for the clicked row
        var rowData = $('#dtleaders').DataTable().row(rowIndex).data();
        
        //alert(rowData[0]+','+rowData[4]);
        showvoters(rowData[0],rowData[4])
    });
        </script>
        @endsection