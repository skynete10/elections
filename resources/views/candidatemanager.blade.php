@extends('layouts.app')

@section('content')
<style>
    /* ── Page ── */
    .page-wrapper {
        background: #f0f4ff;
        min-height: calc(100vh - 62px);
        padding: 2rem 1rem 3rem;
    }

    /* ── Page header ── */
    .page-title {
        font-size: 1.45rem;
        font-weight: 700;
        color: #1a3a6b;
        display: flex;
        align-items: center;
        gap: .5rem;
        margin-bottom: 1.5rem;
    }
    .page-title i { color: #0d6efd; }

    /* ── Card ── */
    .form-card {
        background: #fff;
        border-radius: 1rem;
        box-shadow: 0 4px 20px rgba(13,110,253,.08);
        border: 1px solid #dce8ff;
        margin-bottom: 1.25rem;
    }
    .form-card-header {
        padding: .9rem 1.25rem;
        border-bottom: 1px solid #eef4ff;
        display: flex;
        align-items: center;
        gap: .45rem;
        font-size: .95rem;
        font-weight: 700;
        color: #1a3a6b;
    }
    .form-card-header i { color: #0d6efd; }
    .form-card-body { padding: 1.25rem; }

    /* ── Labels / inputs ── */
    .form-label-rtl {
        display: block;
        font-size: .85rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: .35rem;
    }
    .form-control-styled {
        border: 1.5px solid #dce8ff;
        border-radius: .6rem;
        font-size: .88rem;
        color: #1a3a6b;
        background: #f8faff;
        height: 40px;
        transition: border-color .18s, box-shadow .18s;
    }
    .form-control-styled:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13,110,253,.12);
        background: #fff;
        outline: none;
    }

    /* Select2 overrides */
    .select2-container .select2-selection--single {
        height: 40px !important;
        border: 1.5px solid #dce8ff !important;
        border-radius: .6rem !important;
        background: #f8faff !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 40px !important;
        color: #1a3a6b;
        font-size: .88rem;
        padding-right: 10px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #0d6efd !important;
        box-shadow: 0 0 0 3px rgba(13,110,253,.12) !important;
    }

    /* ── Search bar ── */
    .search-wrapper { position: relative; }
    .search-wrapper .search-icon {
        position: absolute;
        right: .85rem; top: 50%;
        transform: translateY(-50%);
        color: #9ca3af; font-size: .85rem; pointer-events: none;
    }
    .search-wrapper input {
        padding-right: 2.3rem;
        border-radius: 2rem;
        border: 1.5px solid #dce8ff;
        font-size: .88rem;
        height: 38px;
        background: #f8faff;
        color: #1a3a6b;
        width: 100%;
        transition: border-color .18s, box-shadow .18s;
    }
    .search-wrapper input:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13,110,253,.12);
        background: #fff; outline: none;
    }

    /* ── DataTables ── */
    .dt-card {
        border-radius: .85rem;
        border: 1px solid #dce8ff;
        overflow: hidden;
    }
    .dt-card-title {
        background: linear-gradient(135deg, #1d4ed8 0%, #0d6efd 100%);
        color: #fff;
        font-size: .88rem;
        font-weight: 700;
        padding: .65rem 1rem;
        text-align: center;
    }

    #dataTable1 thead th,
    #dataTable2 thead th,
    #dataTable_modal1 thead th,
    #dataTable_modal2 thead th {
        font-size: .8rem;
        font-weight: 600;
        background: #eef4ff;
        color: #1a3a6b;
        padding: .6rem .75rem;
        border-bottom: 2px solid #dce8ff;
        text-align: center;
    }
    #dataTable1 tbody tr,
    #dataTable2 tbody tr,
    #dataTable_modal1 tbody tr,
    #dataTable_modal2 tbody tr {
        border-bottom: 1px solid #f0f4ff;
        transition: background .15s;
    }
    #dataTable1 tbody tr:hover,
    #dataTable_modal1 tbody tr:hover { background: #f5f8ff; }
    #dataTable1 tbody td,
    #dataTable2 tbody td,
    #dataTable_modal1 tbody td,
    #dataTable_modal2 tbody td {
        font-size: .83rem;
        color: #374151;
        padding: .55rem .75rem;
        vertical-align: middle;
        text-align: center;
    }
    #dataTable1 tbody tr { cursor: pointer; }

    /* Pagination */
    .pagination .page-item.active .page-link,
    div.dataTables_wrapper div.dataTables_paginate ul.pagination .page-item.active .page-link:focus,
    .pagination .page-item.active .page-link:hover {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
    .page-link { color: #0d6efd; font-size: .82rem; }
    .dataTables_filter { display: none; }

    /* ── Buttons ── */
    .btn-save {
        background: linear-gradient(135deg, #1d4ed8, #0d6efd);
        color: #fff;
        border: none;
        border-radius: .6rem;
        padding: .55rem 1.4rem;
        font-size: .88rem;
        font-weight: 600;
        transition: opacity .18s, transform .12s;
    }
    .btn-save:hover { opacity: .88; transform: translateY(-1px); color: #fff; }
    .btn-clear {
        background: #f0f4ff;
        color: #1a3a6b;
        border: 1.5px solid #dce8ff;
        border-radius: .6rem;
        padding: .55rem 1.2rem;
        font-size: .88rem;
        font-weight: 600;
        transition: background .18s;
    }
    .btn-clear:hover { background: #dce8ff; color: #1a3a6b; }

    .btn-add-list {
        background: #0d6efd;
        color: #fff;
        border: none;
        border-radius: 2rem;
        padding: .35rem .85rem;
        font-size: .82rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        transition: opacity .15s;
    }
    .btn-add-list:hover { opacity: .85; color: #fff; }

    /* ── Modal ── */
    #listmodal .modal-content {
        border-radius: 1rem;
        border: none;
        box-shadow: 0 20px 60px rgba(0,0,0,.18);
    }
    #listmodal .modal-header {
        background: linear-gradient(135deg, #1d4ed8, #0d6efd);
        border-radius: 1rem 1rem 0 0;
        padding: 1rem 1.5rem;
        border: none;
    }
    #listmodal .modal-title { color: #fff; font-weight: 700; }
    #listmodal .close { color: rgba(255,255,255,.8); text-shadow: none; opacity: 1; }
    #listmodal .close:hover { color: #fff; }
    #listmodal .modal-body { padding: 1.25rem; }
    #listmodal .modal-footer { border-color: #eef4ff; }

    .modal-form-label {
        font-size: .85rem;
        font-weight: 600;
        color: #374151;
        display: block;
        margin-bottom: .3rem;
    }
</style>

<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>

<section dir="rtl">
<div class="page-wrapper">
<div class="container-fluid" style="max-width:1200px;">

    <h1 class="page-title"><i class="fas fa-user-edit"></i> إضافة / تعديل مرشحين</h1>

    <form id="candidatesmanagerform" action="/savecandidateinfo" method="post" enctype="multipart/form-data">
        @csrf
        <input type="hidden" id="input_election_type"    name="input_election_type"    value="">
        <input type="hidden" id="input_candidates_codes" name="input_candidates_codes" value="">
        <input type="hidden" id="input_all_profiles"     name="input_all_profiles"     value="">

        {{-- Election selects card --}}
        <div class="form-card">
            <div class="form-card-header">
                <i class="fas fa-vote-yea"></i> بيانات العملية الانتخابية
            </div>
            <div class="form-card-body">
                <div class="row">
                    <div class="col-md-5 mb-3">
                        <label class="form-label-rtl" for="select_election">اسم العملية الانتخابية *</label>
                        <select name="select_election" id="select_election" class="js-example-basic-single form-control form-control-styled" style="width:100%;">
                            @if($Elections)
                                @foreach ($Elections as $election)
                                    <option value="{{ $election->election_code }}">{{ $election->election_name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label-rtl" for="selectelectionround">رقم الجولة</label>
                        <select name="selectelectionround" id="selectelectionround" class="js-example-basic-single form-control form-control-styled" style="width:100%;"></select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Candidates tables card --}}
        <div class="form-card">
            <div class="form-card-header">
                <i class="fas fa-users"></i> اختيار المرشحين
            </div>
            <div class="form-card-body">

                {{-- Search + add-list button --}}
                <div class="d-flex align-items-center gap-2 mb-3" style="gap:.6rem;">
                    <div class="search-wrapper flex-grow-1">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="searchInput" placeholder="بحث..." autocomplete="off">
                    </div>
                    <div id="btn_add_list" hidden>
                        <button type="button" class="btn-add-list" onclick="showlistmodal();">
                            <i class="fas fa-plus"></i> إضافة لائحة
                        </button>
                    </div>
                </div>

                <div class="row">
                    {{-- Table 1: available --}}
                    <div class="col-md-6 mb-3">
                        <div class="dt-card">
                            <div class="dt-card-title" id="tab1">اختيار الأسماء</div>
                            <div class="table-responsive">
                                <table id="dataTable1" class="table table-sm mb-0" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>الإسم</th>
                                            <th>رقم الهاتف</th>
                                            <th>profile code</th>
                                            <th>candidate_status</th>
                                            <th>selected_candidates</th>
                                            <th></th>
                                            <th>win number</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Table 2: selected --}}
                    <div class="col-md-6 mb-3">
                        <div class="dt-card">
                            <div class="dt-card-title" id="tab2">الأسماء المختارة</div>
                            <div class="table-responsive">
                                <table id="dataTable2" class="table table-sm mb-0" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>اسم المرشح</th>
                                            <th>رقم الهاتف</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Action buttons --}}
                <div class="d-flex" style="gap:.6rem; margin-top:.5rem;">
                    <button type="button" class="btn-save" onclick="submitform();">
                        <i class="fas fa-save"></i> حفظ المعلومات
                    </button>
                    <button type="button" class="btn-clear" onclick="clearForm()">
                        <i class="fas fa-eraser"></i> مسح
                    </button>
                </div>

            </div>
        </div>

    </form>

</div>
</div>
</section>

{{-- List modal --}}
<div class="modal fade" id="listmodal" tabindex="-1" role="dialog" aria-labelledby="listmodalLabel" aria-hidden="true" dir="rtl">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="listmodalLabel">
                    <i class="fas fa-list-alt"></i> إضافة / تعديل لائحة
                </h5>
                <button type="button" class="close ml-0" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="inputlistcode"      name="inputlistcode">
                <input type="hidden" id="inputprofilescodes" name="inputprofilescodes">
                <input type="hidden" id="inputelectioncode"  name="inputelectioncode">
                <input type="hidden" id="inputelectionround" name="inputelectionround">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="modal-form-label">اسم اللائحة *</label>
                        <input type="text" id="inputlistname" name="inputlistname" class="form-control form-control-styled" autocomplete="off" required>
                    </div>
                    <div class="col-md-4">
                        <label class="modal-form-label">العدد المطلوب للفوز *</label>
                        <input type="number" id="inputwinnumber" name="inputwinnumber" class="form-control form-control-styled" value="1" required>
                    </div>
                </div>

                {{-- Modal search --}}
                <div class="search-wrapper mb-3">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInputmodal" placeholder="بحث في الأسماء..." autocomplete="off">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="dt-card">
                            <div class="dt-card-title">اختيار الأسماء</div>
                            <div class="table-responsive">
                                <table id="dataTable_modal1" class="table table-sm mb-0" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>الإسم</th>
                                            <th>رقم الهاتف</th>
                                            <th>profile code</th>
                                            <th>candidate_status</th>
                                            <th>اللائحة</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="dt-card">
                            <div class="dt-card-title">الأسماء المختارة</div>
                            <div class="table-responsive">
                                <table id="dataTable_modal2" class="table table-sm mb-0" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>اسم المرشح</th>
                                            <th>رقم الهاتف</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex" style="gap:.6rem;">
                    <button type="button" class="btn-save" onclick="savecandidateslist();">
                        <i class="fas fa-save"></i> حفظ اللائحة
                    </button>
                    <button type="button" class="btn-clear" onclick="clearmodalform()">
                        <i class="fas fa-eraser"></i> مسح
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script>
    var datatable1_dataset = [];
    var datatable2_dataset = [];
    var datatable_dataset_modal1 = [];
    var datatable_dataset_modal2 = [];
    var table_modal1 = null;
    var table_modal2 = null;

    let progressBar = document.querySelector('.progress-bar');
    let loadingContainer = document.querySelector('.loading-container');

    $('#listmodal').on('shown.bs.modal', function(e) {
        datatable_dataset_modal1.length = 0;
        datatable_dataset_modal2.length = 0;
        createdatatablemodals();
        var array_prf_codes = [];
        var prf_codes = $('#inputprofilescodes').val();
        if (prf_codes != '') {
            array_prf_codes = JSON.parse(prf_codes);
        }
        var electioncode = $('#select_election').select2().val();
        fetch('/getProfiles/' + electioncode)
            .then(response => response.json())
            .then(data => {
                var profiles = data;
                profiles.sort(function(a, b) {
                    var aIn = array_prf_codes.find(i => i.profile_code === a.profile_code);
                    var bIn = array_prf_codes.find(i => i.profile_code === b.profile_code);
                    if (aIn && !bIn) return -1;
                    if (!aIn && bIn) return 1;
                    return 0;
                });
                profiles.forEach(function(item) {
                    datatable_dataset_modal1.push(['', item.full_name, item.mobile, item.profile_code, '1', item.group_name]);
                });
                $('#dataTable_modal1').DataTable().clear().rows.add(datatable_dataset_modal1).draw();
                $('#dataTable_modal1').DataTable().rows().every(function() {
                    var rowData = this.data();
                    var isExists = array_prf_codes.some(i => i.profile_code === rowData[3]);
                    if (isExists) {
                        datatable_dataset_modal2.push([rowData[1], rowData[2], rowData[3]]);
                        $(this.node()).find('input[type="checkbox"]').prop('checked', true);
                    }
                });
                $('#inputelectioncode').val($('#select_election').val());
                $('#inputelectionround').val($('#selectelectionround').val());
                $('#dataTable_modal2').DataTable().clear().rows.add(datatable_dataset_modal2).draw();
                $('#inputlistname').focus();
            })
            .catch(error => console.error('Error fetching data:', error));
    });

    $(document).ready(function() {
        var table1 = $('#dataTable1').DataTable({
            data: datatable1_dataset,
            searching: true,
            lengthChange: false,
            info: false,
            dom: 'rtp',
            language: {
                paginate: { next: "الصفحة القادمة", previous: "الصفحة السابقة" },
                emptyTable: "لا توجد معلومات"
            },
            rowReorder: true,
            columnDefs: [
                { className: 'dt-center', targets: '_all' },
                { targets: [3, 4, 5, 7], visible: false },
                { targets: 0, render: function(data, type) { return type === 'display' ? '<input type="checkbox">' : data; } },
                { targets: 6, render: function(data, type) { return type === 'display' ? '<i class="fa fa-eye"></i>' : data; } }
            ]
        });

        var table2 = $('#dataTable2').DataTable({
            data: datatable2_dataset,
            searching: false,
            lengthChange: false,
            info: false,
            dom: 'rtp',
            language: {
                paginate: { next: "الصفحة القادمة", previous: "الصفحة السابقة" },
                emptyTable: "لا توجد معلومات"
            },
            rowReorder: true,
            columnDefs: [
                { className: 'dt-center', targets: '_all' },
                { targets: [2], visible: false }
            ]
        });

        $('#select_election').select2({
            placeholder: 'اختيار عملية إنتخابية',
            allowClear: true,
            language: { noResults: function() { return 'لا يوجد نتائج'; } }
        });

        var electioncode = $('#select_election').select2().val();
        fetchdata(electioncode, 0);

        $('#select_election').on('change', function() {
            fetchdata($(this).select2().val(), 0);
        });

        $('#searchInput').on('keyup', function() {
            table1.search($(this).val()).draw();
        });

        $('#searchInputmodal').on('keyup', function() {
            if (table_modal1) table_modal1.search($(this).val()).draw();
        });
    });

    function clearForm() {
        var form = document.getElementById('usermanagerform');
        if (form) form.reset();
    }

    function submitform() {
        var candidates_data = [];
        $('#dataTable2').DataTable().rows().every(function() {
            candidates_data.push(this.data()[2]);
        });
        $('#input_candidates_codes').val(JSON.stringify(candidates_data));
        $('#candidatesmanagerform').submit();
    }

    $('#selectelectionround').change(function() {
        fetchdata($('#select_election').select2().val(), $(this).select2().val());
    });

    function fetchdata(electioncode, roundnumber) {
        showOverlay();
        datatable2_dataset.length = 0;
        $('#dataTable2').DataTable().clear().rows.add(datatable2_dataset).draw();
        let progress = 0, success_var = 0;
        progressBar.style.width = 0;
        loadingContainer.style.display = 'block';
        let interval = setInterval(() => {
            progress += Math.random() * 50;
            if (success_var == 1) {
                clearInterval(interval);
                loadingContainer.style.display = 'none';
                hideOverlay();
            } else {
                progressBar.style.width = progress + '%';
                progressBar.setAttribute('aria-valuenow', progress);
            }
        }, 500);

        fetch('/electioninfo/' + electioncode + '/' + roundnumber)
            .then(response => response.json())
            .then(data => {
                var election_type = data.election_type;
                var candidates_array = data.candidates;
                var election_rounds_array = data.election_rounds;

                if ($('#selectelectionround').children().length == 0) {
                    $.each(election_rounds_array, function(index, option) {
                        $('#selectelectionround').append('<option value="' + option.round_number + '">الجولة ' + numToWordsAR_M(option.round_number) + '</option>');
                    });
                }

                $('#input_election_type').val(election_type);
                datatable1_dataset.length = 0;
                $('#inputprofilescodes').val('');

                if (election_type == 1) {
                    $('#tab1').text("اختيار الأسماء");
                    $('#tab2').text("الأسماء المختارة");
                    $("#dataTable1 thead tr:eq(0) th:eq(2)").text("رقم الهاتف");
                    $("#dataTable2 thead tr:eq(0) th:eq(1)").text("رقم الهاتف");
                    $('#btn_add_list').attr('hidden', true);
                    $('#searchInput').attr('placeholder', 'بحث في الأسماء...');
                    $('#dataTable1').DataTable().column(6).visible(false);
                    if (candidates_array.length > 0) {
                        candidates_array.forEach(function(item) {
                            datatable1_dataset.push(['', item.full_name, item.mobile, item.profile_code, item.candidate_status, '', '']);
                        });
                    }
                } else {
                    $('#tab1').text("اللوائح");
                    $('#tab2').text("اللوائح المختارة");
                    $("#dataTable1 thead tr:eq(0) th:eq(2)").text("عدد الأعضاء");
                    $("#dataTable2 thead tr:eq(0) th:eq(1)").text("عدد الأعضاء");
                    $('#btn_add_list').attr('hidden', false);
                    $('#searchInput').attr('placeholder', 'بحث في اللوائح...');
                    var candidatestochoose = data.candidatestochoose;
                    if (candidates_array.length > 0) {
                        candidates_array.forEach(function(item) {
                            datatable1_dataset.push(['', item.group_name, item.count_candidates, item.group_code, '1', JSON.stringify(candidatestochoose[item.group_code]), '', item.win_number]);
                        });
                    }
                }

                $('#dataTable1').DataTable().clear().rows.add(datatable1_dataset).draw();
                $('#dataTable1').DataTable().rows().every(function() {
                    var rowData = this.data();
                    if (rowData[4] != '') {
                        datatable2_dataset.push([rowData[1], rowData[2], rowData[3]]);
                        $(this.node()).find('input[type="checkbox"]').prop('checked', true);
                    } else {
                        $(this.node()).find('input[type="checkbox"]').prop('checked', false);
                    }
                });
                $('#dataTable2').DataTable().clear().rows.add(datatable2_dataset).draw();
                $('#dataTable1').find('input[type="checkbox"]').each(function() {
                    $(this).prop('checked', true);
                });
                success_var = 1;
            })
            .catch(error => console.error('Error fetching data:', error));
    }

    $('#dataTable1').on('change', 'tbody td:first-child input[type="checkbox"]', function() {
        var row = $('#dataTable1').DataTable().row($(this).closest('tr'));
        var rowData = row.data();
        var new_row = [rowData[1], rowData[2], rowData[3]];
        if ($(this).is(':checked')) {
            datatable2_dataset.push(new_row);
        } else {
            for (var i = datatable2_dataset.length - 1; i >= 0; i--) {
                if (datatable2_dataset[i][2] == new_row[2]) datatable2_dataset.splice(i, 1);
            }
        }
        $('#dataTable2').DataTable().clear().rows.add(datatable2_dataset).draw();
    });

    $('#dataTable_modal1').on('change', 'tbody td:first-child input[type="checkbox"]', function() {
        var row = $('#dataTable_modal1').DataTable().row($(this).closest('tr'));
        var rowData = row.data();
        var new_row = [rowData[1], rowData[2], rowData[3]];
        if ($(this).is(':checked')) {
            datatable_dataset_modal2.push(new_row);
        } else {
            for (var i = datatable_dataset_modal2.length - 1; i >= 0; i--) {
                if (datatable_dataset_modal2[i][2] == new_row[2]) datatable_dataset_modal2.splice(i, 1);
            }
        }
        $('#dataTable_modal2').DataTable().clear().rows.add(datatable_dataset_modal2).draw();
    });

    $('#dataTable1').on('click', 'tbody td:last-child', function() {
        var rowData = $('#dataTable1').DataTable().row($(this).closest('tr').index()).data();
        $('#inputlistcode').val(rowData[3]);
        $('#inputprofilescodes').val(rowData[5]);
        $('#inputlistname').val(rowData[1]);
        $('#inputwinnumber').val(rowData[7]);
        $('#listmodal').modal('show');
    });

    function clearmodal() {
        $('#inputlistcode').val('');
        $('#inputprofilescodes').val('');
        $('#inputlistname').val('');
    }

    function clearmodalform() { clearmodal(); }

    function showlistmodal() {
        clearmodal();
        $('#listmodal').modal('show');
    }

    function createdatatablemodals() {
        if (table_modal1 == null) {
            table_modal1 = $('#dataTable_modal1').DataTable({
                pageLength: 6,
                data: datatable_dataset_modal1,
                searching: true,
                lengthChange: false,
                info: false,
                dom: 'rtp',
                language: {
                    paginate: { next: "الصفحة القادمة", previous: "الصفحة السابقة" },
                    emptyTable: "لا توجد معلومات"
                },
                rowReorder: true,
                columnDefs: [
                    { className: 'dt-center', targets: '_all' },
                    { targets: [3, 4], visible: false },
                    { targets: 0, render: function(data, type) { return type === 'display' ? '<input type="checkbox">' : data; } }
                ]
            });
        }
        if (table_modal2 == null) {
            table_modal2 = $('#dataTable_modal2').DataTable({
                pageLength: 6,
                data: datatable_dataset_modal2,
                searching: false,
                lengthChange: false,
                info: false,
                dom: 'rtp',
                language: {
                    paginate: { next: "الصفحة القادمة", previous: "الصفحة السابقة" },
                    emptyTable: "لا توجد معلومات"
                },
                rowReorder: true,
                columnDefs: [
                    { className: 'dt-center', targets: '_all' },
                    { targets: [2], visible: false }
                ]
            });
        }
    }

    function savecandidateslist() {
        var hashMapJson = {
            listcode:     $('#inputlistcode').val(),
            listname:     $('#inputlistname').val(),
            winnumber:    $('#inputwinnumber').val(),
            electioncode: $('#inputelectioncode').val(),
            round_number: $('#inputelectionround').val(),
            listmembers:  datatable_dataset_modal2,
        };
        fetch('/savecandidatelist', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            body: JSON.stringify(hashMapJson)
        })
        .then(r => { if (!r.ok) alert('Network response was not ok'); return r.json(); })
        .then(() => {
            $('#listmodal').modal('hide');
            fetchdata($('#select_election').select2().val(), 0);
        })
        .catch(error => alert('There was a problem with your fetch operation: ' + error));
    }

    function numToWordsAR_M(num = 0) {
        if (num == 0) return "صفر";
        let n, N, o = "", l = false, W = " و", m = "مائة",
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
            let s = S[P], h = ~~(n / 100), u = (N = n % 100) % 10, t = ~~(N / 10), H = "", wN = "";
            if (h) {
                if (h > 2) H = T[h].slice(0, (h == 8 ? -2 : -1)) + m;
                else if (h == 1) H = m;
                else H = m.slice(0, -1) + (s && !N ? "تا" : "تان");
            }
            if (N > 19) wN = T[u] + (u ? W : "") + (t == 2 ? "عشر" : T[t].slice(0, (t == 8 ? -2 : -1))) + "ون";
            else if (N > 10) wN = (u == 1 ? "أحد" : (u == 2 ? "اثنا" : T[u])) + " عشر";
            else wN = T[N];
            let w = H + (h && N ? W : "") + wN;
            if (!s) return w;
            if (N > 2) return w + " " + (N > 10 ? s + "ًا" : (P < 3 ? [, "آلاف", "ملايين"][P] : S[P] + "ات"));
            if (!N) return w + " " + s;
            w = (h ? H + W : "") + s;
            return (N == 1) ? w : w + "ان";
        }
    }
</script>

@endsection
