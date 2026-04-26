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
        .hiddenRow {
    padding: 0 !important;
}
    </style>
<section dir="rtl">
<!-- Table with MDBootstrap DataTables -->
<div class="container mt-5" >
    <h2 style="text-align: right;">لائحة مجموعات الناخبين</h2>
    <div class="row">
    <div class="d-flex justify-content-between align-items-center col-md-12">
      <div class="md-form m-0 col-md-12">
          <input type="text" id="searchInput" class="form-control" placeholder="بحث" autocomplete="off"> 
      </div>
    </div>
    </div>
    <div class="container">
	<div class="col-md-12">
    	<div class="panel panel-default">
				
        <div class="panel-body">
					<table class="table table-condensed table-striped">
    <thead>
        <tr >
					
          <th>اسم المجموعة</th>
          <th>عدد الأعضاء</th>
          <th>المرشد</th>
          <th></th>
        </tr>
    </thead>

    <tbody>
        <tr data-toggle="collapse" data-target="#demo1" class="accordion-toggle">
          
       
            <td>عين المريسة</td>
            <td>23</td>
            <td>محمد الدقدوقي</td>
            <td class="p-2">
                        <button type="button" class="btn btn-primary 
                        btn-sm clear-btn m-1"><i class="fas fa-eye"></i></button>
                    </td>
        </tr>
			
        <tr>
            <td colspan="12" class="hiddenRow">
							<div class="accordian-body collapse" id="demo1"> 
              <table class="table table-striped">
                      <thead>
                        <tr class="info">
													<th>1</th>
													<th>2</th>
													<th>3</th>		
													<th>4</th>	
													<th>5</th>	
													<th>6</th>	
												</tr>
											</thead>	
								  		
											<tbody>
												
                        <tr data-toggle="collapse"  class="accordion-toggle" 
                        data-target="#demo10">
													<td> <a href="#">1</a></td>
													<td>2</td>
													<td>3</td>
													<td> 4</td>
													<td> 5</td>
													<td class="p-2">
                        <button type="button" class="btn btn-primary 
                        btn-sm clear-btn m-1"><i class="fas fa-eye"></i></button>
                    </td>
												</tr>
												
												 <tr>
            <td colspan="12" class="hiddenRow">
							<div class="accordian-body collapse" id="demo10"> 
              <table class="table table-striped">
                      <thead>
                  
                      </thead>
                      <tbody>
                        <tr>
													<td> 1</td>
													<td> 2</td>
													<td> 3</td>
													<td> 4</td>
													<td> 5</td>
													<td>
															<a href="#" class="btn btn-default btn-sm">
                  							<i class="glyphicon glyphicon-cog"></i>
															</a>
													</td>
												</tr>
                      </tbody>
               	</table>
              
              </div> 
          </td>
        </tr>
																										
                       
												
														
                       
								
               
                      </tbody>
               	</table>
              
              </div> 
          </td>
        </tr>
      
      
			
      
    </tbody>
</table>
            </div>
        
          </div> 
        
      </div>
	</div>
       
  </div>
  <!-- Initialize MDBootstrap DataTables -->
  <script>
    new DataTable('#dtprofiles', {
    layout: {
        topStart: {
            buttons: ['copy', 'excel', 'pdf', 'colvis']
        }
    }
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