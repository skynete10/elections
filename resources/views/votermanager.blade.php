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

    /* ── Cards ── */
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

    /* ── Search ── */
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
    #dataTable2 thead th {
        font-size: .8rem;
        font-weight: 600;
        background: #eef4ff;
        color: #1a3a6b;
        padding: .6rem .75rem;
        border-bottom: 2px solid #dce8ff;
        text-align: center;
    }
    #dataTable1 tbody tr,
    #dataTable2 tbody tr {
        border-bottom: 1px solid #f0f4ff;
        transition: background .15s;
    }
    #dataTable1 tbody tr:hover { background: #f5f8ff; cursor: pointer; }
    #dataTable1 tbody td,
    #dataTable2 tbody td {
        font-size: .83rem;
        color: #374151;
        padding: .55rem .75rem;
        vertical-align: middle;
        text-align: center;
    }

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
        cursor: pointer;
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
        cursor: pointer;
    }
    .btn-clear:hover { background: #dce8ff; color: #1a3a6b; }
</style>

<link href="//cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.css" rel="stylesheet" />
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.full.js"></script>

<section dir="rtl">
<div class="page-wrapper">
<div class="container-fluid" style="max-width:1200px;">

    <h1 class="page-title"><i class="fas fa-id-card"></i> إضافة ناخبين</h1>

    <form id="votermanagerform" action="/savevoterinfo" method="post" enctype="multipart/form-data">
        @csrf
        <input type="hidden" id="input_election"     name="input_election"     value="">
        <input type="hidden" id="input_voters_codes" name="input_voters_codes" value="">

        {{-- Election select card --}}
        <div class="form-card">
            <div class="form-card-header">
                <i class="fas fa-vote-yea"></i> بيانات العملية الانتخابية
            </div>
            <div class="form-card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label-rtl" for="select_election">اسم العملية الانتخابية *</label>
                        <select name="select_election" id="select_election" class="js-example-basic-single form-control form-control-styled" style="width:100%;">
                            @if($Elections)
                                @foreach ($Elections as $election)
                                    <option value="{{ $election->election_code }}">{{ $election->election_name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Voters tables card --}}
        <div class="form-card">
            <div class="form-card-header">
                <i class="fas fa-users"></i> اختيار الناخبين
            </div>
            <div class="form-card-body">

                {{-- Search --}}
                <div class="search-wrapper mb-3">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" placeholder="بحث في الأسماء..." autocomplete="off">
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
                                            <th></th>
                                            <th></th>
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
                                            <th>الإسم</th>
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
                    <button type="button" class="btn-save" onclick="savevoterinfo();">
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

<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script>
    var datatable1_dataset = [];
    var datatable2_dataset = [];

    let progressBar      = document.querySelector('.progress-bar');
    let loadingContainer = document.querySelector('.loading-container');

    $(document).ready(function() {
        $('#select_election').select2({
            placeholder: 'اختيار عملية إنتخابية',
            allowClear: true,
            language: { noResults: function() { return 'لا يوجد نتائج'; } }
        });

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
                { targets: [3, 4], visible: false },
                { targets: 0, render: function(data, type) { return type === 'display' ? '<input type="checkbox">' : data; } }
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

        fetchdata($('#select_election').select2().val());

        $('#select_election').on('change', function() {
            fetchdata($(this).select2().val());
        });

        $('#searchInput').on('keyup', function() {
            $('#dataTable1').DataTable().search($(this).val()).draw();
        });
    });

    function fetchdata(electioncode) {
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

        fetch('/voterprofiles/' + electioncode)
            .then(response => response.json())
            .then(data => {
                datatable1_dataset.length = 0;
                data.forEach(function(item) {
                    datatable1_dataset.push(['', item.full_name, item.mobile, item.profile_code, item.voter_status]);
                });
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
                success_var = 1;
            })
            .catch(error => console.error('Error fetching data:', error));
    }

    function clearForm() {
        var form = document.getElementById('votermanagerform');
        if (form) form.reset();
    }

    $('#dataTable1').on('change', 'tbody td:first-child input[type="checkbox"]', function() {
        var row     = $('#dataTable1').DataTable().row($(this).closest('tr'));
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

    function savevoterinfo() {
        var voters_data = [];
        $('#dataTable2').DataTable().rows().every(function() {
            voters_data.push(this.data()[2]);
        });
        $('#input_voters_codes').val(JSON.stringify({
            electioncode: $('#select_election').select2().val(),
            voters: JSON.stringify(voters_data)
        }));
        $('#votermanagerform').submit();
    }
</script>

@endsection
