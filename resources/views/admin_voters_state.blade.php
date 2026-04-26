<style>
     /* Define your animation here */
  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  /* Define animation class */
  .refresh-animation {
    animation: spin 1s linear infinite;
  }

         .green-check {
      color: green;
    }
         .red-x {
      color: red;
    }
</style>
<div class="datatable" data-mdb-datatable-init data-mdb-striped="true" data-mdb-bordered="true" data-mdb-full-pagination="true" data-mdb-selectable="true" data-mdb-sm="true">
    <table id="dataTable_leader_1" class="table table-striped table-bordered table-sm" style="width:100%">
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

<script>
      var datatableleader_1_dataset = [];
    $(document).ready(function() {
        // Get the current date
        var currentDate = new Date();
        var formattedDateTime = currentDate.toISOString().slice(0, 10);
      
        var tableleader_1 = $('#dataTable_leader_1').DataTable({
            data: datatableleader_1_dataset,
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
                }, {
                    orderable: true,
                    className: 'reorder',
                    targets: [0, 1, 2]
                }, {
                    "targets": [3, 6],
                    "visible": false

                }, {
                    "targets": [5],
                    "visible": true

                },
                {
                    orderable: false,
                    targets: '_all'
                }, {
                    targets: 4,
                    render: function(data, type, row, meta) {

                        if (row[3] == '1') {
                            return '<i class="fas fa-check green-check"></i>';
                        } else {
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
        
        fetchdataleader(formattedDateTime);
       
        $('#dataTable_leader_1').on('click', 'tbody td:last-child', function() {
        // Get the row index
        startAnimation(this);
        var rowIndexleader = $('#dataTable_leader_1').DataTable().row($(this).closest('tr')).index();
       
        // Get the data for the clicked row
        var rowDataleader = $('#dataTable_leader_1').DataTable().row(rowIndexleader).data();
        
        // Log or do something with the row data
        // Example: Open a modal with row details
        var prf_codeleader = rowDataleader[6];
      alert(prf_codeleader);
        resetusercode(prf_codeleader,rowIndexleader);
      });

    });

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

    function fetchdataleader(senderobj) {
        datatableleader_1_dataset.length = 0;
        datevar = senderobj;
        
        electioncode = '{{$electioncode}}';
        $('#dataTable_leader_1').DataTable().clear().rows.add(datatableleader_1_dataset).draw();

        fetch('/getvotersforleaderinfo/' + datevar + '/' + electioncode)
            .then(response => response.json()) // Parse the JSON response
            .then(data => {
                var voters_arr = data;

                voters_arr.forEach(function(voter, index) {

                    var new_row = [voter['voter_name'], voter['loggedin'],
                        voter['votestatus'], voter['isconnected'], '', '', voter['profile_code']
                    ];

                    datatableleader_1_dataset.push(new_row);
                });

                $('#dataTable_leader_1').DataTable().clear().rows.add(datatableleader_1_dataset).draw();
            })
            .catch(error => {
                console.error('Error fetching data:', error);
            });
    }
</script>