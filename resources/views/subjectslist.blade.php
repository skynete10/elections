@extends('layouts.app')

@section('content')
<style>
        /* Custom CSS for DataTable header font weight */
  #dtprofiles thead th {
    font-weight: bold;
    font-size: 20px;
  }

  #dtprofiles tbody td {
    font-size: 14px;
  }

  /* Custom CSS to change font size of modal body */
  #confirmDeleteModal {
    font-size: 16px;
    /* Adjust the font size as needed */
  }

  .tooltip-inner {
    max-width: 350px;
    /* the minimum width */
  }
    </style>
<section dir="rtl">
<!-- Table with MDBootstrap DataTables -->
<div class="container mt-5" >
    <h2 style="text-align: right;">لائحة المواضيع</h2>
    <div class="row">
    <div class="d-flex justify-content-between align-items-center col-md-12">
      <div class="md-form m-0 col-md-6">
          <input type="text" id="searchInput" class="form-control" placeholder="بحث" autocomplete="off"> 
      </div>
      
    </div>
      
      
    </div>
    <div class="datatable" data-mdb-datatable-init data-mdb-striped="true" data-mdb-bordered="true" data-mdb-full-pagination="true" data-mdb-selectable="true" data-mdb-sm="true">

    <table id="dtprofiles" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th>عنوان الموضوع</th>
                <th>معلومات</th>
                <th>الصورة</th>
                <th style="display:none;">profile_code</th>
                <th></th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @if($Subjects)
            @foreach ($Subjects as $subject)
            <tr>
                <td>{{ $subject->title }}</td>
                <td>{{ $subject->description }}</td>
                @if($subject->picture)
            <td class="p-2"><img class="m-1" src="{{ URL('../profile_picture/'.$subject->picture) }}" alt="Profile Picture" data-bs-toggle="tooltip"
             title="{{ URL('profile_picture/'.$subject->picture) }}" width="20"></td>
            @else
            <td class="p-1"></td>
            @endif
                <td  style="display:none;">{{ $subject->subject_code }}</th>
                <td class="p-2">
                        <button type="button" class="btn btn-primary btn-sm edit-btn m-1"><i class="fas fa-edit"></i></button>
                    </td>
                    <td class="p-2">
                        <button type="button" class="btn btn-danger btn-sm clear-btn m-1"><i class="fas fa-trash"></i></button>
                    </td>
            </tr>
            @endforeach
            @endif
        </tbody>
        
    </table>
    </div>
  </div>
  <!-- Initialize MDBootstrap DataTables -->
  <script>
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    })
    $('#confirmDeleteModal').on('shown.bs.modal', function(e) {
      var profile_code_var = $(e.relatedTarget).data('prfcode');
      $('#modal_profile_code').val(profile_code_var);

    });
    $(document).ready(function () {
      $('#searchInput').on('keyup', function () {
        var searchText = $(this).val().toLowerCase();
        $('tbody tr').each(function () {
          var rowData = $(this).text().toLowerCase();
          if (rowData.indexOf(searchText) === -1) {
            $(this).hide();
          } else {
            $(this).show();
          }
        });
      });
    });
    function confirmDelete() {
      if (confirm('Are you sure you want to delete this row?')) {
        // Implement your delete logic here
        alert('Delete button clicked');
      }
    }
  </script>
  
@endsection