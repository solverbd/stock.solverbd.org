

<?php $__env->startSection('title', 'Report | Schedule Report'); ?>

<?php $__env->startPush('css'); ?>
  <!-- JQuery DataTable Css -->
   
    <link href="<?php echo e(asset('css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
    <style>
      .table-bordered th, .table-bordered td {
          border: 1px solid black;
      }
      
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Service Schedule Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Schedule report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?> 

  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">

  <form action="" class="row p-2 table-bg mt-2" id="searchForm" method="post">
    <?php echo csrf_field(); ?>
    <input type="hidden" value="schedule" class="search_type">
    <div class="form-check col-md-2 px-1">
        <input type="checkbox" name="date" value="<?php echo e(date('d-m-Y')); ?>" class="form-check-input ms-0 ml-1" id="from_date_box" onchange="from_date_boxf()">
        <label class="form-check-label ms-1 ml-4 font-weight-bold" for="from_date_box">From Date:</label>
        <input type="text" class="from_date form-control" autocomplete="off" name="from_date" value="<?php echo e(date('d-m-Y')); ?>" id="from_date" required="true">
    </div>

    <div class="from-group col-md-2 px-1">
        <label for="" class="font-weight-bold mb-0">To Date:</label>
        <input type="text" class="to_date form-control" name="to_date" value="<?php echo e(date('d-m-Y', strtotime(' + 1 days'))); ?>" id="to_date">
    </div>

    <div class="from-group col-md-2 px-1">
      <input type="checkbox" name="factory_id" class="form-check-input ml-1" id="factory_id_box" onchange="factory_id_boxf()">
      <label for="factory_id_box" class="font-weight-bold mb-0 form-check-label ml-4">Factory:</label>
      <select name="" onchange="factory_idf(value)" class="form-control text-capitalize" id="customer_id">
        <option value="">Select Factory</option>
        <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($data->customer_id); ?>"><?php echo e($data->company_name); ?>; &nbsp;<?php echo e($data->location); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>

    <div class="from-group col-md-2 px-1">
      <input type="checkbox" name="emp_id" class="form-check-input ml-1" id="emp_id_box" onchange="emp_id_boxf()">
      <label for="emp_id_box" class="font-weight-bold mb-0 form-check-label ml-4">Employee:</label>
      <select name="" onchange="emp_idf(value)" class="form-control text-capitalize" id="emp_id">
        <option value="">Select Employee</option>
        <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($data->emp_id); ?>"><?php echo e($data->first_name); ?> <?php echo e($data->last_name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>

    <div class="from-group col-md-2 px-1">
      <input type="checkbox" name="category_id" class="form-check-input ml-1" id="category_id_box" onchange="category_id_boxf()">
      <label for="category_id_box" class="font-weight-bold mb-0 form-check-label ml-4">Category Type:</label>
      <select name="" onchange="category_idf(value)" class="form-control text-capitalize" id="category_id">
        <option value="">Select Category</option>
        <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($data->category_id); ?>"><?php echo e($data->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>

    <div class="from-group col-md-2 px-1">
      <input type="checkbox" name="job_id" class="check_job form-check-input ml-1" id="job_id_box" onchange="job_id_boxf()">
      <label for="job_id_box" class="font-weight-bold mb-0 form-check-label ml-4">Job Type:</label>
      <select name="" onchange="job_idf(value)" class="form-control text-capitalize" id="job_id">
        <option value="">Select Job</option>
        <?php $__currentLoopData = $job_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($data->job_id); ?>"><?php echo e($data->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>

    <div class="from-group col-md-12 px-1">
      <label for="" class="d-block mb-0" >&nbsp;</label>      
      <!-- <button type="button" onclick="searchf()" class="btn  btn-primary p-1 m-0" >Search</button> -->
      <button type="button" onclick="tadaSearch()" class="btn  btn-primary p-1 m-0" >Tada Cost</button>
      <button type="button" class="btn  btn-primary p-1 m-0 exportToExcel" >Save to Excel</button>
    </div>

  </form>


  <div class="row table-bg mt-2 p-3 default">
    
    <table class="table table-hover col-md-12 table-bordered">
        <?php $__empty_1 = true; $__currentLoopData = $schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key_m=>$m_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <?php
            $all_schedules = App\Model\Schedule_master::with('employee')->where('company_id', $company_id)->where('date', $m_data->date)->where('factory_id',$m_data->factory_id)->orderBy('emp_id')->get();
          ?>
          <thead class="bg-primary font-weight-bold text-white">
            <tr>
              <th colspan="8" class="text-capitalize">
                <?php if(isset($m_data->factory)): ?>
                  <?php echo e(strtolower($m_data->factory->company_name)); ?> (<?php echo e(strtolower($m_data->factory->location)); ?>)
                <?php else: ?>
                  ----
                <?php endif; ?>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr class="font-weight-bold text-white bg-secondary text-center">
              <td class="align-middle">Date</td>
              <td class="align-middle">Employee</td>
              <td class="align-middle">Check In</td>
              <td class="align-middle">Check Out</td>
              <td class="align-middle">Job</td>
              <td class="align-middle">Category</td>
              <td class="align-middle">Description</td>
              <td class="align-middle">Action</td>
            </tr>
            <?php $__currentLoopData = $all_schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key_emp=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $schedule_details = App\Model\Schedule_detail::with('job', 'category')->where('company_id', $company_id)->where('factory_id',$m_data->factory_id)->where('schedule_id', $data->schedule_id)->get();
              ?>            
              
              <?php $__currentLoopData = $schedule_details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$schedule_d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="border-bottom border-dark">
                <?php if($key == 0): ?>                
                  <td rowspan="<?php echo e(count($schedule_details)); ?>" class="align-middle px-1"> <?php echo e(date('M d, Y', strtotime($data->date))); ?> </td>
                  <td rowspan="<?php echo e(count($schedule_details)); ?>" class="align-middle px-1">
                    <?php if(isset($data->employee)): ?>
                      <?php echo e($data->employee->first_name); ?> <?php echo e($data->employee->last_name); ?>

                    <?php else: ?>
                      ----
                    <?php endif; ?>
                  </td>
                  <td rowspan="<?php echo e(count($schedule_details)); ?>" class="align-middle px-1">
                    <?php if($data->checkin_time != NULL): ?>
                      <?php echo e(date("h:i A", strtotime("$data->checkin_time"))); ?>

                    <?php else: ?>
                      ----
                    <?php endif; ?>
                  </td>
                  <td rowspan="<?php echo e(count($schedule_details)); ?>" class="align-middle px-1">
                    <?php if($data->checkout_time != NULL): ?>
                      <?php echo e(date("h:i A", strtotime("$data->checkout_time"))); ?>

                    <?php else: ?>
                      ----
                    <?php endif; ?>
                  </td>
                <?php endif; ?>
                  <td class="align-middle px-1"><?php echo e($schedule_d->job->name); ?></td>
                  <td class="align-middle px-1"><?php echo e($schedule_d->category->name); ?></td>
                  <td class="align-middle px-1"><?php echo e($schedule_d->description); ?></td>
                <?php if($key == 0): ?>                
                  <td rowspan="<?php echo e(count($schedule_details)); ?>" class="align-middle text-center px-1">
                    <span class="btn btn-sm btn-primary" onclick="message_detailsf('<?php echo e($data->schedule_id); ?>')"><i class="fa fa-commenting px-0" aria-hidden="true"></i></span>
                  </td>
                <?php endif; ?>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr>
            <td colspan="3" class="font-weight-bold text-center" >Today Schedule Not Found!!!</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>


  <div class="row table-bg p-3 mt-2 ">
    <div class="col-md-12 result_show p-0"></div>    
  </div>



  <div class="modal fade" id="chat_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="pb-0 mb-0">Schedule Message Details</h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body mt-0 pt-0 modal-scroll " >
          <div class="row chat_result" ></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>


   <div class="modal fade" id="imgModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" id="">Image
          </h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body mt-0 pt-0 m-auto text-center">
          <img class="big_img" src="" alt="">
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

<script type="text/javascript">
  $('.from_date').datepicker({  
    format: 'dd-mm-yyyy'
  });
  $('.to_date').datepicker({  
    format: 'dd-mm-yyyy'
  });

  // schedule chat details function
  function message_detailsf(schedule_id) {
    $.ajax({
      type:"post",
      url:"<?php echo e(route('apps-report.chat-details')); ?>",
      data:{
        'schedule_id':schedule_id, '_token':token,
      },
      success:function(result){
        $('.chat_result').html(result);
        $('#chat_details').modal('show');
          // $('#muldtetite').text('Schedule Message Details');
      }
    });
  }


  function bigimgf(img) {
    $('.big_img').attr("src",img);
    $('#imgModal').modal('show');
  }


  //schedule search function
  function searchf() {
    var data = $('#searchForm').serialize();
    $.ajax({
      type:"post",
      url:"<?php echo e(route('apps-report.search-schedule')); ?>",
      data:data,
      success:function(result){
        $('.default').addClass('d-none').html('');
        $('.result_show').html(result);
      }
    });    
  }

  //tada search function
  function tadaSearch() {
    var data = $('#searchForm').serialize();
    $.ajax({
      type:"post",
      url:"<?php echo e(route('apps-report.search-schedule-tada')); ?>",
      data:data,
      success:function(result){
        $('.default').addClass('d-none').html('');
        $('.result_show').html(result);
      }
    });    
  }


        function from_date_boxf(){
            var from_date = $('#from_date_box').val();
            if (!$(this).is('checked')){
                $("#from_date").val(from_date);
                searchf();
            }
        }

        function factory_id_boxf(){
            if (!$(this).is('checked')){
                $("#customer_id").val('');
                searchf();
            }
        }
        function emp_id_boxf(){
            if (!$(this).is('checked')){
                $("#emp_id").val('');
                searchf();
            }
        }
        function category_id_boxf(){
            if (!$(this).is('checked')){
                $("#category_id").val('');
                searchf();
            }
        }
        function job_id_boxf(){
            if (!$(this).is('checked')){
                $("#job_id").val('');
                searchf();
            }
        }

        $('#from_date').change(function() {
            var from_date_value = $(this).val();
            if (from_date_value != 0){
                $("#from_date_box").prop('checked', true);
                // Set value on Checkbox
                $("#from_date_box").val(from_date_value);
            } else{
                $("#from_date_box").prop('checked', false);
            }
            searchf();
        });

        $('#to_date').change(function() {
            searchf(); 
        });

        function factory_idf() {
            var factory_id_value = $("#customer_id").val();
            if (factory_id_value.length != 0){
                $("#factory_id_box").prop('checked', true);
                $("#factory_id_box").val(factory_id_value);
            } else{
                $("#factory_id_box").prop('checked', false);
            }
            searchf();
        }
        function emp_idf() {
            var emp_id_value = $("#emp_id").val();
            if (emp_id_value.length != 0){
                $("#emp_id_box").prop('checked', true);
                $("#emp_id_box").val(emp_id_value);
            } else{
                $("#emp_id_box").prop('checked', false);
            }
            searchf();
        }
        function category_idf() {
            var category_id_value = $("#category_id").val();
            if (category_id_value.length != 0){
                $("#category_id_box").prop('checked', true);
                $("#category_id_box").val(category_id_value);
            } else{
                $("#category_id_box").prop('checked', false);
            }
            searchf();
        }
        function job_idf() {
            var job_id_value = $("#job_id").val();
            if (job_id_value.length != 0){
                $("#job_id_box").prop('checked', true);
                $("#job_id_box").val(job_id_value);
            } else{
                $("#job_id_box").prop('checked', false);
            }
            searchf();
        }
        
        $(".exportToExcel").click(function(e){
          let file = new Blob([$('.result_show').html()], {type:"application/vnd.ms-excel"});
          let url = URL.createObjectURL(file);
          let a = $("<a />", {
            href: url,
            download: "filename.xls"}).appendTo("body").get(0).click();
            e.preventDefault();
        });




</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/apps_report/schedule_report.blade.php ENDPATH**/ ?>