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
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: .75rem;
    }
    .page-title {
        font-size: 1.45rem;
        font-weight: 700;
        color: #1a3a6b;
        display: flex;
        align-items: center;
        gap: .5rem;
        margin: 0;
    }
    .page-title i { color: #0d6efd; font-size: 1.2rem; }

    /* ── Summary cards ── */
    .summary-row {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.75rem;
        flex-wrap: wrap;
    }
    .summary-card {
        flex: 1 1 120px;
        background: #fff;
        border-radius: .85rem;
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        gap: .85rem;
        box-shadow: 0 2px 10px rgba(13,110,253,.08);
        border: 1px solid #dce8ff;
    }
    .summary-card .sc-icon {
        width: 44px; height: 44px;
        border-radius: .65rem;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .sc-blue  { background: #dbeafe; color: #1d4ed8; }
    .sc-green { background: #dcfce7; color: #15803d; }
    .sc-amber { background: #fef9c3; color: #a16207; }
    .summary-card .sc-body { line-height: 1.25; }
    .summary-card .sc-value { font-size: 1.35rem; font-weight: 700; color: #1a3a6b; }
    .summary-card .sc-label { font-size: .78rem; color: #6b7280; }

    /* ── Table card ── */
    .table-card {
        background: #fff;
        border-radius: 1rem;
        box-shadow: 0 4px 20px rgba(13,110,253,.08);
        border: 1px solid #dce8ff;
        overflow: hidden;
    }
    .table-card-header {
        padding: 1rem 1.25rem .75rem;
        border-bottom: 1px solid #eef4ff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .6rem;
    }
    .table-card-title {
        font-size: 1rem;
        font-weight: 700;
        color: #1a3a6b;
        margin: 0;
        display: flex;
        align-items: center;
        gap: .4rem;
    }

    /* ── Search ── */
    .search-wrapper {
        position: relative;
        min-width: 230px;
    }
    .search-wrapper .search-icon {
        position: absolute;
        right: .85rem; top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: .85rem;
        pointer-events: none;
    }
    .search-wrapper input {
        padding-right: 2.3rem;
        border-radius: 2rem;
        border: 1.5px solid #dce8ff;
        font-size: .88rem;
        height: 38px;
        background: #f8faff;
        color: #1a3a6b;
        transition: border-color .18s, box-shadow .18s;
    }
    .search-wrapper input:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13,110,253,.12);
        background: #fff;
        outline: none;
    }

    /* ── Table ── */
    #dtprofiles { width: 100%; border-collapse: collapse; }
    #dtprofiles thead tr {
        background: linear-gradient(135deg, #1d4ed8 0%, #0d6efd 100%);
    }
    #dtprofiles thead th {
        color: #fff;
        font-size: .88rem;
        font-weight: 600;
        padding: .85rem 1rem;
        border: none;
        text-align: right;
        white-space: nowrap;
    }
    #dtprofiles tbody tr {
        border-bottom: 1px solid #f0f4ff;
        transition: background .15s;
    }
    #dtprofiles tbody tr:last-child { border-bottom: none; }
    #dtprofiles tbody tr:hover { background: #f5f8ff; }
    #dtprofiles tbody td {
        padding: .75rem 1rem;
        font-size: .88rem;
        color: #374151;
        vertical-align: middle;
        text-align: right;
    }

    /* ── Badges ── */
    .badge-type {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: .28rem .7rem;
        border-radius: 2rem;
        font-size: .78rem;
        font-weight: 600;
    }
    .badge-fardi  { background: #dbeafe; color: #1d4ed8; }
    .badge-lawah  { background: #f3e8ff; color: #7c3aed; }

    .badge-count {
        display: inline-block;
        min-width: 26px;
        padding: .18rem .55rem;
        border-radius: 2rem;
        font-size: .8rem;
        font-weight: 600;
        text-align: center;
    }
    .bc-rounds     { background: #fef9c3; color: #a16207; }
    .bc-candidates { background: #dcfce7; color: #15803d; }
    .bc-voters     { background: #dbeafe; color: #1d4ed8; }

    /* ── Action buttons ── */
    .btn-action {
        width: 32px; height: 32px;
        border-radius: .45rem;
        border: none;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: .8rem;
        cursor: pointer;
        transition: opacity .15s, transform .12s;
    }
    .btn-action:hover { opacity: .85; transform: scale(1.08); }
    .btn-edit   { background: #dbeafe; color: #1d4ed8; }
    .btn-delete { background: #fee2e2; color: #dc2626; }

    /* ── Empty state ── */
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #9ca3af;
    }
    .empty-state i { font-size: 3rem; margin-bottom: .75rem; color: #dce8ff; }

    /* ── Modal ── */
    #confirmDeleteModal .modal-content {
        border-radius: 1rem;
        border: none;
        box-shadow: 0 20px 60px rgba(0,0,0,.18);
    }
    #confirmDeleteModal .modal-header {
        background: linear-gradient(135deg, #dc2626, #ef4444);
        border-radius: 1rem 1rem 0 0;
        padding: 1.1rem 1.5rem;
        border: none;
    }
    #confirmDeleteModal .modal-title { color: #fff; font-weight: 700; }
    #confirmDeleteModal .close { color: rgba(255,255,255,.8); text-shadow: none; opacity: 1; }
    #confirmDeleteModal .close:hover { color: #fff; }
    #confirmDeleteModal .modal-body {
        padding: 1.5rem;
        font-size: .95rem;
        color: #374151;
        display: flex;
        align-items: center;
        gap: .75rem;
    }
    #confirmDeleteModal .modal-body i { font-size: 1.6rem; color: #f59e0b; }
    #confirmDeleteModal .modal-footer { border-color: #f0f4ff; padding: .85rem 1.25rem; }
</style>

<section dir="rtl">
<div class="page-wrapper">
<div class="container-fluid" style="max-width:1100px;">

    {{-- Page header --}}
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-vote-yea"></i>
            العمليات الانتخابية
        </h1>
    </div>

    {{-- Summary cards --}}
    <div class="summary-row">
        <div class="summary-card">
            <div class="sc-icon sc-blue"><i class="fas fa-layer-group"></i></div>
            <div class="sc-body">
                <div class="sc-value">{{ $Elections->count() }}</div>
                <div class="sc-label">عدد العمليات</div>
            </div>
        </div>
        <div class="summary-card">
            <div class="sc-icon sc-green"><i class="fas fa-users"></i></div>
            <div class="sc-body">
                <div class="sc-value">{{ array_sum($candidatesCounts) }}</div>
                <div class="sc-label">إجمالي المرشحين</div>
            </div>
        </div>
        <div class="summary-card">
            <div class="sc-icon sc-amber"><i class="fas fa-id-card"></i></div>
            <div class="sc-body">
                <div class="sc-value">{{ array_sum($votersCounts) }}</div>
                <div class="sc-label">إجمالي الناخبين</div>
            </div>
        </div>
    </div>

    {{-- Table card --}}
    <div class="table-card">
        <div class="table-card-header">
            <h2 class="table-card-title">
                <i class="fas fa-list-alt" style="color:#0d6efd;"></i>
                لائحة العمليات
            </h2>
            <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="searchInput" class="form-control" placeholder="بحث..." autocomplete="off" autofocus>
            </div>
        </div>

        <div class="table-responsive">
            <table id="dtprofiles">
                <thead>
                    <tr>
                        <th>اسم العملية</th>
                        <th>تاريخ الإطلاق</th>
                        <th>النوع</th>
                        <th>الجولات</th>
                        <th>المرشحون</th>
                        <th>الناخبون</th>
                        <th style="display:none;">election_code</th>
                        <th style="width:80px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($Elections as $election)
                    <tr>
                        <td><strong>{{ $election->election_name }}</strong></td>
                        <td>{{ $election->election_date }}</td>
                        <td>
                            @if($election->election_type == 1)
                                <span class="badge-type badge-fardi"><i class="fas fa-user fa-xs"></i> فردية</span>
                            @elseif($election->election_type == 2)
                                <span class="badge-type badge-lawah"><i class="fas fa-list fa-xs"></i> لوائح</span>
                            @endif
                        </td>
                        <td><span class="badge-count bc-rounds">{{ $electionCodesCount[$election->election_code] ?? 0 }}</span></td>
                        <td><span class="badge-count bc-candidates">{{ $candidatesCounts[$election->election_code] ?? 0 }}</span></td>
                        <td><span class="badge-count bc-voters">{{ $votersCounts[$election->election_code] ?? 0 }}</span></td>
                        <td style="display:none;">{{ $election->election_code }}</td>
                        <td>
                            <div style="display:flex;gap:.4rem;justify-content:center;">
                                <button type="button" class="btn-action btn-edit"
                                    onclick="callEditForm('{{ $election->election_code }}')"
                                    title="تعديل">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn-action btn-delete"
                                    data-toggle="modal" data-target="#confirmDeleteModal"
                                    data-eleccode="{{ $election->election_code }}"
                                    title="مسح">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fas fa-inbox d-block"></i>
                                لا توجد عمليات انتخابية
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
</div>
</section>

{{-- Delete confirmation modal --}}
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true" dir="rtl">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">
                    <i class="fas fa-trash-alt me-1"></i> مسح العملية الانتخابية
                </h5>
                <button type="button" class="close ml-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <i class="fas fa-exclamation-triangle"></i>
                هل أنت متأكد من رغبتك في مسح هذه العملية الانتخابية؟ لا يمكن التراجع عن هذا الإجراء.
            </div>
            <form id="modal_delete_form" action="/deleteelection" method="post">
                @csrf
                <input type="hidden" id="modal_election_code" name="modal_election_code">
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash-alt"></i> مسح
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $('#confirmDeleteModal').on('shown.bs.modal', function (e) {
        $('#modal_election_code').val($(e.relatedTarget).data('eleccode'));
    });

    $(document).ready(function () {
        $('#searchInput').on('keyup', function () {
            var q = $(this).val().toLowerCase();
            $('#dtprofiles tbody tr').filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(q) > -1);
            });
        });
    });

    function callEditForm(electioncode) {
        var url = '{{ route("editelectionmanager", ":electioncode") }}';
        window.location.href = url.replace(':electioncode', electioncode);
    }
</script>
@endsection
