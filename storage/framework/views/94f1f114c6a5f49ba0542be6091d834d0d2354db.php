

<?php $__env->startSection('title', 'Report | Leave Report'); ?>

<?php $__env->startPush('css'); ?>
  <!-- JQuery DataTable Css -->
    <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2 ">
    <div>
      <h1><i class="fa fa-th-list"></i> Leave Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Leave report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
  
    
  <div class="table-bg mt-2 p-2 row ">
    <ul class="nav nav-pills my-2 px-1" id="pills-tab" role="tablist">
      <li class="nav-item" role="presentation">
        <a class="nav-link active text-dark" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">Employee General Report</a>
      </li>
      <li class="nav-item" role="presentation">
        <a class="nav-link text-dark" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">Employee Leave Status</a>
      </li>
    </ul>
  </div>
    

    <div class="tab-content" id="pills-tabContent">
      <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
        <form action="" method="post" id="searchForm" >
            <?php echo csrf_field(); ?>
            <div class="table-bg px-4 row mb-0 mt-3">
                <div class="form-check col-md-3 mb-3 px-2">
                    <input type="checkbox" checked="true" name="from_date" value="01-01-<?php echo e(date('Y')); ?>" class="form-check-input ms-0 ml-1" id="from_date_box" onchange="from_date_boxf()">
                    <label class="form-check-label ms-1 ml-4 font-weight-bold" for="from_date_box">From Date:</label>
                    <input type="text" class="from_date form-control" placeholder="Please Enter From Date" autocomplete="off" name="from_dateX" value="01-01-<?php echo e(date('Y')); ?>" id="from_date" required="true" >
                </div>
                <div class="from-group col-md-3 mb-3 px-2">
                    <label for="" class="font-weight-bold mb-0">To Date:</label>
                    <input type="text" class="to_date form-control " id="to_date" name="to_date" value="<?php echo e(date('d-m-Y', strtotime(' + 1 days'))); ?>" >
                </div>
                <div class="form-check col-md-2 mb-3 px-2">
                    <input type="checkbox" name="leave_cat_id" class="form-check-input ml-1 ms-0" id="leave_cat_id_box" onchange="leave_cat_id_boxf()">
                    <label class="form-check-label mr-0 ml-4 ms-1 font-weight-bold" for="leave_cat_id_box">Leave Category:</label>
                    <select class="form-control" id="leave_cat_id" onchange="leave_cat_idf(value)" >
                      <option value="">Select Leave Category</option>
                      <?php $__currentLoopData = $leave_cat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($data->leave_cat_id); ?>"><?php echo e($data->cat_name); ?></option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="form-check col-md-2 mb-3 px-2">
                    <input type="checkbox" name="emp_id" class="form-check-input ml-1 ms-0" id="empid_box" onchange="emp_id_boxf()">
                    <label class="form-check-label mr-0 ml-4 ms-1 font-weight-bold" for="empid_box">Employee:</label>
                    <select class="form-control" id="emp_id" onchange="emp_idf(value)" >
                      <option value="">Select Employee</option>
                      <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($data->emp_id); ?>"><?php echo e($data->first_name); ?> <?php echo e($data->middle_name); ?> <?php echo e($data->last_name); ?></option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="form-check col-md-2 mb-3 px-2">
                    <input type="checkbox" name="status" class="form-check-input ml-1 ms-0" id="status_box" onchange="status_boxf()">
                    <label class="form-check-label mr-0 ml-4 ms-1 font-weight-bold" for="status_box">Leave Status:</label>
                    <select class="form-control" id="status" onchange="statusf(value)" >
                      <option value="">Select Leave Status</option>
                        <option value="1">Approved</option>
                        <option value="0">Pending Approve</option>
                    </select>
                </div>
            </div>
        </form>

        <div class="table-bg mt-3 row default">
          <div class="col-md-12">
            <table class="table table-hover table-bordered table-striped text-dark" id="leaveTable">
              <thead class="text-center font-weight-bold bg-primary" >                
                <th class="align-middle px-1" >SL#</th>
                <th class="align-middle px-1" >Name</th>
                <th class="align-middle px-1" >Purpose</th>
                <th class="align-middle px-1" >Leave Date</th>
                <th class="align-middle px-1" >Total Leave</th>
                <th class="align-middle px-1" >Address</th>
                <th class="align-middle px-1" >Category</th>
                <th class="align-middle px-1" >Status</th>   
                <th class="align-middle px-1" >Actions</th>   
              </thead>
              <tbody class="result_show">
                <?php $__currentLoopData = $leaves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>            
                  <tr>                      
                    <td class="align-middle px-1 text-center"><?php echo e(++$key); ?></td>
                    <?php if(isset($data->employee)): ?>
                      <td class="align-middle px-1 text-center"><?php echo e($data->employee->first_name); ?> <?php echo e($data->employee->middle_name); ?> <?php echo e($data->employee->last_name); ?></td>
                    <?php else: ?>
                      <td class="align-middle px-1 text-center"><?php echo e($data->user_id); ?></td>
                    <?php endif; ?>
                    <td class="align-middle px-1 text-center text-capitalize"><?php echo e($data->purpose_of_leave); ?></td>
                    <td class="align-middle px-1 text-center"><?php echo e(date('d F, Y', strtotime($data->from_date))); ?> <span class="font-weight-bold"> to </span> <?php echo e(date('d F, Y', strtotime($data->to_date))); ?></td>
                    <td class="align-middle px-1 text-center"><?php echo e($data->total_leave); ?></td>
                    <td class="align-middle px-1 text-capitalize text-center" > <?php echo e($data->destination_address); ?> </td>
                    <td class="align-middle px-1 text-capitalize text-center" > <?php echo e($data->leave_cat->cat_name); ?> </td>
                    <?php if(isset($data->approve_by)): ?>
                      <td class="align-middle px-1 text-center bg-success bg-primary font-weight-bold">Approved</td>
                    <?php else: ?>
                      <td class="align-middle px-1 text-center bg-danger text-white bg-gradient font-weight-bold">Pending Approve</td>
                    <?php endif; ?>
                    <td class="align-middle px-1 text-center" >
                      <?php if($data->approve_by == null && Auth::user()->user_type == 'management'): ?>
                        <button class="btn btn-sm btn-primary mt-1" onclick="approvef('<?php echo e($data->leave_id); ?>')"  style="font-size: 10px;" >Approve</button>
                      <?php else: ?>
                        ---
                      <?php endif; ?>
                    </td>              
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>          
              </tbody>
            </table>
            
          </div>
        </div>
      </div>

      <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
        <form action="" method="post" id="searchFormEmp" >
            <?php echo csrf_field(); ?>
            <div class="table-bg row mb-0 mt-3">
                <div class="form-check col-md-3 mb-3 px-2">
                    <input checked="true" type="checkbox" name="from_date" value="01-01-<?php echo e(date('Y')); ?>" class="form-check-input ms-0 ml-1 emp_from_date_box" id="emp_from_date_box" onchange="emp_from_date_boxf()">
                    <label class="form-check-label ms-1 ml-4 font-weight-bold" for="emp_from_date_box">From Date:</label>
                    <input type="text" class="from_date form-control" placeholder="Please Enter From Date" autocomplete="off" name="from_dateX" value="01-01-<?php echo e(date('Y')); ?>" id="emp_from_date" required="true" >
                </div>
                <div class="from-group col-md-3 mb-3 px-2">
                    <label for="" class="font-weight-bold mb-0">To Date:</label>
                    <input type="text" class="to_date form-control emp_to_date" name="to_date" id="emp_to_date" value="<?php echo e(date('d-m-Y', strtotime(' + 1 days'))); ?>" >
                </div>
                <div class="form-check col-md-3 mb-3 px-2">
                    <input type="checkbox" name="emp_id" class="form-check-input ml-1 ms-0" id="emp_empid_box" onchange="emp_emp_id_boxf()">
                    <label class="form-check-label mr-0 ml-4 ms-1 font-weight-bold" for="emp_empid_box">Employee:</label>
                    <select class="form-control" id="emp_emp_id" onchange="emp_emp_idf(value)" >
                      <option value="">Select Employee</option>
                      <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($data->emp_id); ?>"><?php echo e($data->first_name); ?> <?php echo e($data->middle_name); ?> <?php echo e($data->last_name); ?></option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="form-check col-md-3 mb-3 px-2">
                    <input type="checkbox" name="status" class="form-check-input ml-1 ms-0" id="emp_status_box" onchange="emp_status_boxf()">
                    <label class="form-check-label mr-0 ml-4 ms-1 font-weight-bold" for="emp_status_box">Employee Status:</label>
                    <select class="form-control" id="emp_status" onchange="emp_statusf(value)" >
                      <option value="">Select Employee Status</option>
                        <option value="2">All Employee</option>
                        <option value="1">Active Employee</option>
                        <option value="0">Inactive Employee</option>
                    </select>
                </div>
            </div>
        </form>

        <div class="table-bg mt-3 row default">
          <div class="col-md-12">
            <h5 class="bg-primary text-white text-center d-block py-2 leave-title" >All Active Employee Leave Category Report From 01-01-<?php echo e(date('Y')); ?> To <?php echo e(date('d-m-Y')); ?></h5>
            <table class="table table-hover table-bordered " >
              <thead class="text-center font-weight-bold bg-primary" >                
                  <th class="align-middle py-1" >SL#</th>
                  <th class="align-middle py-1" >Name</th>
                  <th class="align-middle p-0" >
                    <table class="table m-0 p-0" style="background: none;">
                      <thead>
                        <tr>
                          <th colspan="3" >Total Leave</th>
                        </tr>
                        <tr>
                          <th style="width: <?php echo e(100/3); ?>%; ">Total</th>
                          <th style="width: <?php echo e(100/3); ?>%; ">Used</th>
                          <th style="width: <?php echo e(100/3); ?>%; ">Remaining</th>
                        </tr>
                      </thead>
                    </table>
                  </th>
                  <?php $__currentLoopData = $leave_cat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th class="align-middle p-0" >
                      <table class="table m-0 p-0" style="background: none;">
                        <thead>
                          <tr>
                            <th colspan="3" class="text-capitalize" ><?php echo e($data->cat_name); ?></th>
                          </tr>
                          <tr>
                            <th style="width: <?php echo e(100/3); ?>%; ">Total</th>
                            <th style="width: <?php echo e(100/3); ?>%; ">Used</th>
                            <th style="width: <?php echo e(100/3); ?>%; ">Remaining</th>
                          </tr>
                        </thead>
                      </table>
                    </th>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <th class="align-middle py-1" >Actions</th>   
              </thead>
              <tbody class="emp_result_show">
                <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php
                    $company_id = Auth::user()->company_id;
                    $leave = App\Model\Leave_application::where('company_id', $company_id)->where('user_id', $emp->emp_id)->whereYear('from_date', date('Y'))->whereNotNull('approve_by')->sum('total_leave');
                    $cat_total = App\Model\Leave_category::where('company_id', $company_id)->where('status', 1)->sum('total_day');
                    $unuse_leave = $cat_total - $leave;
                  ?>
                  <tr>                      
                    <td class="align-middle text-center py-1"><?php echo e(++$key); ?></td>
                    <td class="align-middle py-1"><?php echo e($emp->first_name); ?> <?php echo e($emp->middle_name); ?> <?php echo e($emp->last_name); ?></td>
                    <td class="align-middle p-0">
                      <table class="table p-0 m-0" style="background: none;">
                        <tbody>
                          <tr>
                            <td style="width: <?php echo e(100/3); ?>%; "><?php echo e($cat_total); ?></td>
                            <td style="width: <?php echo e(100/3); ?>%; "><?php echo e($leave); ?></td>
                            <td style="width: <?php echo e(100/3); ?>%; "><?php echo e($unuse_leave); ?></td>
                          </tr>
                        </tbody>
                      </table>
                    </td>
                    <?php $__currentLoopData = $leave_cat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php
                        $cat_leave = App\Model\Leave_application::where('company_id', $company_id)->where('user_id', $emp->emp_id)->whereYear('from_date', date('Y'))->where('leave_cat_id', $data->leave_cat_id)->whereNotNull('approve_by')->sum('total_leave');
                        $unuse_cat_leave = $data->total_day - $cat_leave;
                      ?>
                      <td class="align-middle p-0" >  
                        <table class="table p-0 m-0" style="background: none;">
                          <tbody>
                            <tr>
                              <td style="width: <?php echo e(100/3); ?>%; "><?php echo e($data->total_day); ?></td>
                              <td style="width: <?php echo e(100/3); ?>%; "><?php echo e($cat_leave); ?></td>
                              <td style="width: <?php echo e(100/3); ?>%; "><?php echo e($unuse_cat_leave); ?></td>
                            </tr>
                          </tbody>
                        </table>
                      </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <td class="align-middle text-center py-1" >
                      <button class="btn btn-sm btn-primary mt-1" onclick="detailsf(id)" id="<?php echo e($emp->emp_id); ?>" style="font-size: 10px;" >Details</button>
                      <button class="btn btn-sm btn-secondary mt-1" onclick="printf(id)" id="<?php echo e($emp->emp_id); ?>" style="font-size: 10px;" >Print</button>
                    </td>              
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>          
              </tbody>
            </table>
            
          </div>
        </div>
      </div>
      
    </div>
      


        
    <div class="modal fade" id="details" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalCenterTitle">Employee leave Details</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <h5 class="bg-primary text-white text-center py-2 emp_name_date"></h5>
            <div class="row details_result">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
        

  

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
  <!-- Jquery DataTable Plugin Js -->
  <script src="<?php echo e(asset('/js/jquery.dataTables.min.js')); ?>"></script>
  <script src="<?php echo e(asset('/js/bootstrap-datepicker.js')); ?>"></script>
  <script type="text/javascript" charset="utf-8">

    // $('table').dataTable({searching: false, paging: false, info: false});
    $('#leaveTable').DataTable({searching: false, "pageLength": 100});

    var token = $('#token').val();

    $('.from_date').datepicker({
        format: 'dd-mm-yyyy',
    });

    $('.to_date').datepicker({
        format: 'dd-mm-yyyy',
    });

    // leave search function start
    function searchf(){
        var data = $('#searchForm').serialize();
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.leave-search')); ?>",
          data:data,
          success:function(result){
            $('.result_show').html(result);
          }
        });
    }


    function from_date_boxf(){
      if (!$(this).is('checked')){
        $("#from_date").val('');
        searchf();
      }
    }
    function status_boxf(){
      if (!$(this).is('checked')){
        $("#status").val('');
        searchf();
      }
    }
    function leave_cat_id_boxf(){
      if (!$(this).is('checked')){
        $("#leave_cat_id").val('');
        searchf();
      }
    }
    function emp_id_boxf(){
      if (!$(this).is('checked')){
        $("#emp_id").val('');
        searchf();
      }
    }

    $('#from_date').change(function() {
      var from_date_value = $(this).val();
      if (from_date_value != 0){
        $("#from_date_box").prop('checked', true);
        // Set value on Checkbox
        $("#from_date_box").val(from_date_value);
        //Call Search Function 
      } else{
        $("#from_date_box").prop('checked', false);
      }
        searchf(); 
        // console.log(from_date_value);   
    });

    $('#to_date').change(function() {
        searchf(); 
    });

    // function fromDate(){
    //   // Automatic checked
    //   var from_date_value = $("#from_date").val();
    //   if (from_date_value != 0){
    //     $("#from_date_box").prop('checked', true);
    //     // Set value on Checkbox
    //     $("#from_date_box").val(from_date_value);
    //     //Call Search Function 
    //   } else{
    //     $("#from_date_box").prop('checked', false);
    //   }
    //     searchf();
    // }

    function statusf() {
      // Automatic checked
      var status_value = $("#status").val();
      if (status_value.length != 0){
        $("#status_box").prop('checked', true);
        // Set value on Checkbox
        $("#status_box").val(status_value);
        //Call Search Function 
      } else{
        $("#status_box").prop('checked', false);
      }
        searchf();
    }

    function leave_cat_idf() {
      // Automatic checked
      var leave_cat_id_value = $("#leave_cat_id").val();
      if (leave_cat_id_value.length != 0){
        $("#leave_cat_id_box").prop('checked', true);
        // Set value on Checkbox
        $("#leave_cat_id_box").val(leave_cat_id_value);
        //Call Search Function 
      } else{
        $("#leave_cat_id_box").prop('checked', false);
      }
        searchf();
    }

    function emp_idf() {
      // Automatic checked
      var emp_id_value = $("#emp_id").val();
      if (emp_id_value.length != 0){
        $("#empid_box").prop('checked', true);
        // Set value on Checkbox
        $("#empid_box").val(emp_id_value);
        //Call Search Function 
      } else{
        $("#empid_box").prop('checked', false);
      }
        searchf();
    }
    // leave search function end



    function approvef(leave_id) { 
        swal({
            title: "Are you sure?",
            text: "You want to approve.",
            icon: "warning",
            buttons: true,
            dangerMode: false,
        }).then((approveConfirm) => {
            if (approveConfirm) {
                $.ajax({
                    type:'post',
                    url:"<?php echo e(route('report.leave-approve-update')); ?>",
                    data:{
                      'leave_id':leave_id, '_token':token,
                    },
                    success:function(result){
                        if (result == 1) {
                            swal({
                              title: "This leave approve successfully!"
                            });
                            location.reload();
                        }
                    },
                });
            } else {
                swal({
                    title: "This leave approve fail!"
                    // text: "Tada  is required",
                    // icon: "warning",
                });
            }
        });
    }


    // employee leave search function start
    function emp_searchf(){
        var data = $('#searchFormEmp').serialize();
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.emp-leave-search')); ?>",
          data:data,
          success:function(result){
            var data = jQuery.parseJSON(result);
            $('.leave-title').html(data.title);
            $('.emp_result_show').html(data.leave_report);
          }
        });
    }


    function emp_from_date_boxf(){
      if (!$(this).is('checked')){
        $("#emp_from_date").val('');
        emp_searchf();
      }
    }
    function emp_status_boxf(){
      if (!$(this).is('checked')){
        $("#emp_status").val('');
        emp_searchf();
      }
    }
    function emp_emp_id_boxf(){
      if (!$(this).is('checked')){
        $("#emp_emp_id").val('');
        emp_searchf();
      }
    }

    $('#emp_from_date').change(function() {
      var from_date_value = $(this).val();
      if (from_date_value != 0){
        $("#emp_from_date_box").prop('checked', true);
        // Set value on Checkbox
        $("#emp_from_date_box").val(from_date_value);
        //Call Search Function 
      } else{
        $("#emp_from_date_box").prop('checked', false);
      }
        emp_searchf(); 
        // console.log(from_date_value);   
    });

    $('#emp_to_date').change(function() {
        emp_searchf(); 
    });

    // function emp_fromDate(){
    //   // Automatic checked
    //   var from_date_value = $("#emp_from_date").val();
    //   if (from_date_value != 0){
    //     $("#emp_from_date_box").prop('checked', true);
    //     // Set value on Checkbox
    //     $("#emp_from_date_box").val(from_date_value);
    //     //Call Search Function 
    //   } else{
    //     $("#emp_from_date_box").prop('checked', false);
    //   }
    //     emp_searchf();
    // }

    function emp_statusf() {
      // Automatic checked
      var status_value = $("#emp_status").val();
      if (status_value.length != 0){
        $("#emp_status_box").prop('checked', true);
        // Set value on Checkbox
        $("#emp_status_box").val(status_value);
        //Call Search Function 
      } else{
        $("#emp_status_box").prop('checked', false);
      }
        emp_searchf();
    }

    function emp_emp_idf() {
      // Automatic checked
      var emp_id_value = $("#emp_emp_id").val();
      if (emp_id_value.length != 0){
        $("#emp_empid_box").prop('checked', true);
        // Set value on Checkbox
        $("#emp_empid_box").val(emp_id_value);
        //Call Search Function 
      } else{
        $("#emp_empid_box").prop('checked', false);
      }
        emp_searchf();
    }
    // employee leave search function end


    // employee leave details function start
    function detailsf(emp_id,from_date,to_date) {
      var from_date = $("#emp_from_date").val();
      var to_date = $("#emp_to_date").val();

        // $('.emp_from_date').val(from_date);
        // $('.emp_to_date').val(to_date);
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.emp-leave-report-details')); ?>",
        data:{
          'emp_id': emp_id, 'from_date': from_date, 'to_date': to_date, '_token':token,
        },
        success:function(result){
          var data = jQuery.parseJSON(result);
          $('.emp_name_date').text(data.title);
          $('.details_result').html(data.leave_details);
          $('#details').modal('show');
        }
      });
    }
    // employee leave details function end


    function printf(emp_id,from_date,to_date) {
      var from_date = $('#emp_from_date').val();
      var to_date = $('#emp_to_date').val();          
      window.open("/report/emp-leave-details-print/"+emp_id+"/"+from_date+"/"+to_date);
    }


  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/leave_report.blade.php ENDPATH**/ ?>