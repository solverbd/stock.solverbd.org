

<?php $__env->startSection('title', 'Report | Supplier Mail Report'); ?>

<?php $__env->startPush('css'); ?>
  <!-- JQuery DataTable Css -->
   
  <link href="<?php echo e(asset('css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
  <style>   
    div.dataTables_wrapper div.dataTables_filter{
      display: none;
    }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Supplier Mail Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Supplier Mail Report</li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('apps-report.refresh-schedule')); ?>" class="btn-sm btn-primary" >&nbsp;&nbsp;&nbsp;Refresh from Apps</a></li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?> 

  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">

  <form action="" class="row mt-2 py-2 table-bg" id="searchForm" method="post">
    <?php echo csrf_field(); ?>
    <input type="hidden" value="schedule" class="search_type" >
    <div class="col-md-2">
      <div class="form-group">
        <input type="checkbox" name="date" class="check_date form-check-input ml-1" value="01-<?php echo e(date('m-Y')); ?>" checked="true" id="check_date"  >
        <label for="" class="font-weight-bold mb-0 form-check-label ml-4">From:</label>
        <input type="text" class="from_date form-control " name="from_date" value="01-<?php echo e(date('m-Y')); ?>" >
      </div>
    </div>

    <div class="from-group mt-1 col-md-2">
      <label for="" class="font-weight-bold mb-0">To:</label>
      <input type="text" class="to_date form-control " name="to_date" value="<?php echo e(date('d-m-Y')); ?>" >
    </div>

    <div class="from-group mt-1 col-md-4">
      <input type="checkbox" name="factory_id" class="check_factory form-check-input ml-1"  id="check_factory"  >
      <label for="check_factory" class="font-weight-bold mb-0 form-check-label ml-4">Factory:</label>
      <select name="" onchange="factoryf(value)" class="form-control text-capitalize factory_id" >
        <option value="">Select Factory</option>
        <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($data->customer_id); ?>"><?php echo e($data->company_name); ?>; &nbsp;<?php echo e($data->location); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>

    <div class="from-group mt-1 col-md-3">
      <input type="checkbox" name="emp_id" class="check_emp form-check-input ml-1"  id="check_emp"  >
      <label for="check_emp" class="font-weight-bold mb-0 form-check-label ml-4">Employee:</label>
      <select name="" onchange="employeef(value)" class="form-control text-capitalize emp_id" >
        <option value="">Select Employee</option>
        <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($data->emp_id); ?>"><?php echo e($data->first_name); ?> <?php echo e($data->middle_name); ?> <?php echo e($data->last_name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>

    <div class="from-group mt-1 col-md-3">
      <input type="checkbox" name="supplier_id" class="check_supplier form-check-input ml-1"  id="check_supplier"  >
      <label for="check_supplier" class="font-weight-bold mb-0 form-check-label ml-4">Supplier:</label>
      <select name="" onchange="supplierf(value)" class="form-control text-capitalize supplier_id" >
        <option value="">Select Supplier</option>
        <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($data->supplier_id); ?>"><?php echo e($data->company_name); ?> </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>


    <div class="from-group mt-1 col-md-1">
      <label for="" class="d-block" >&nbsp;</label>
      <button type="button" onclick="searchf()" class="btn btn-sm btn-primary p-1 m-0" >Search</button>
    </div>

  </form>

  <div class=" row mt-2 py-1 default table-bg">
    
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered table-responsive-sm" id="mailTable" >
        <thead class="bg-primary" >
            <th>SL</th>
            <th>Date</th>
            <th>Employee</th>
            <th>Factory</th>
            <th>Supplier</th>
            <th>Sent Date</th>
            <th>Status</th>
            <th>Action</th>
        </thead>
        <tbody>         
          <?php $__currentLoopData = $mails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
              <tr>
                  <td><?php echo e(++$key); ?></td>
                  <td><?php echo e(date('d-m-Y', strtotime($data->date))); ?></td>
                  <td>
                      <?php if(isset($data->employee)): ?> 
                          <?php echo e($data->employee->first_name); ?> <?php echo e($data->employee->middle_name); ?> <?php echo e($data->employee->last_name); ?>

                      <?php else: ?>
                          -----
                      <?php endif; ?>
                  </td>
                  <td>
                      <?php if(isset($data->factory)): ?> 
                          <?php echo e($data->factory->company_name); ?>

                      <?php else: ?>
                          -----
                      <?php endif; ?>
                  </td>
                  <td>
                    <?php if(isset($data->supplier)): ?>
                      <?php echo e($data->supplier->company_name); ?>

                    <?php endif; ?>
                  </td>
                  <td><?php echo e($data->mail_sent_date != null? date('d-m-Y', strtotime($data->mail_sent_date)):'-----'); ?></td>
                  <td>
                      <?php if($data->mail == 1): ?> 
                        <span class="bg-info p-1" >Pending</span>
                      <?php elseif($data->mail == 2): ?> 
                        <span class="bg-info p-1" >Mailed</span>
                      <?php endif; ?>
                  </td>
                  <td>
                      <?php if($data->mail == 1): ?> 
                        <span class="btn btn-sm btn-primary p-1 mr-1 mt-1" onclick="maild_confirmf('<?php echo e($data->chat_id); ?>')" title="Click for mail sent confirm" ><i class="fa fa-envelope-open" ></i>Mailed</span>
                      <?php endif; ?>
                    <span class="btn btn-sm btn-primary p-1 mr-1 mt-1" onclick="mail_detailsf('<?php echo e($data->chat_id); ?>')" title="Message Details" ><i class="fa fa-eye" ></i>Details</span>
                  </td>
              </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>   
          </body>
      </table>
    </div>
  </div>


  <div class="row mt-2 py-1 result_show table-bg"></div>



  <div class="modal fade" id="chat_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" id="">Message Details</h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body mt-0 pt-0"
          >
          <div class="row chat_result">
            
          </div>          
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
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
        <div class="modal-body mt-0 pt-0 m-auto text-center"
          >
          <img class="big_img" src="" alt="">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="dateModal" tabindex="-1" role="dialog" aria-labelledby="datemodalcontent" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
      <form action="<?php echo e(route('apps-report.mail-sent')); ?>" method="post" class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" id="">Enter Sent Date</h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body mt-0 pt-0 m-auto text-center"
          >
              <?php echo csrf_field(); ?>
              <input type="hidden" name="chat_id" value="" class="chat_id" >
              <div class="form-gorup">
                <input type="text" name="sent_date" class="form-control from_date" value="<?php echo e(date('d-m-Y')); ?>" >
              </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" >Submit</button>
        </div>
      </form>
    </div>
  </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

   <!-- Jquery DataTable Plugin Js -->
<script src="<?php echo e(asset('/js/jquery.dataTables.min.js')); ?>"></script>
<script src="<?php echo e(asset('/js/bootstrap-datepicker.js')); ?>"></script>

<script type="text/javascript">
  $('#mailTable').DataTable();
  $('.from_date').datepicker({  
    format: 'dd-mm-yyyy'
  });
  $('.to_date').datepicker({  
    format: 'dd-mm-yyyy'
  });

  /// chat details function
  function messagef(schedule_id) {
    $.ajax({
      type:"post",
      url:"<?php echo e(route('apps-report.chat-details')); ?>",
      data:{
        'schedule_id':schedule_id, '_token':token,
      },
      success:function(result){
        $('.chat_result').html(result);
        $('#chat_details').modal('show');
      }
    });
  }


  function bigimgf(img) {
    $('.big_img').attr("src",img);
    $('#imgModal').modal('show');
  }


  ///schedule search function
  function searchf() {
    var data = $('#searchForm').serialize();
    $.ajax({
      type:"post",
      url:"<?php echo e(route('apps-report.search-mail-message')); ?>",
      data:data,
      success:function(result){
        $('.default').addClass('d-none').html('');
        $('.result_show').html(result);
        $('#searchTable').DataTable();
      }
    });
    
  }


  function factoryf(factory_id) {
    if (factory_id == '') {     
      $('.check_factory').val('');
      $('.check_factory').removeAttr("checked");       
    }else{
      $('.check_factory').attr("checked","checked"); 
      $('.check_factory').val(factory_id);      
    }
  }  

  function employeef(emp_id) {
    if (emp_id == '') {     
      $('.check_emp').val(''); 
      $('.check_emp').removeAttr("checked");        
    }else{  
      $('.check_emp').attr("checked","checked");    
      $('.check_emp').val(emp_id);      
    }
  }  


  function supplierf(supplier_id) {
    if (supplier_id == '') {     
      $('.check_supplier').val(''); 
      $('.check_supplier').removeAttr("checked");        
    }else{  
      $('.check_supplier').attr("checked","checked");    
      $('.check_supplier').val(supplier_id);      
    }
  }  

  function categoryf(category_id) {
    if (category_id == '') {     
      $('.check_category').val('');      
    }else{
      if ($('.check_category').is(':checked')) {
        $('.check_category').val(category_id);
      }else{
        $('.check_category').val('');
      }
    }
  }

  function jobf(job_id) {
    if (job_id == '') {     
      $('.check_job').val('');      
    }else{
      if ($('.check_job').is(':checked')) {
        $('.check_job').val(job_id);
      }else{
        $('.check_job').val('');
      }
    }
  }


  $(".check_factory").change(function(){
    if ($('.check_factory').is(':checked')) {
      var factory_id = $('.factory_id').val();
      $('.check_factory').val(factory_id);
    }else{
      $('.check_factory').val('');
      $('.factory_id').val('');
    }
  });

  $(".check_date").click(function(){
    if ($('.check_date').is(':checked')) {
      var from_date = $('.from_date').val();
      $('.check_date').val(from_date);
    }else{
      $('.check_date').val('');
    }
  });  


  $(".check_emp").change(function(){
    if ($('.check_emp').is(':checked')) {
      var emp_id = $('.emp_id').val();
      $('.check_emp').val(emp_id);
    }else{
      $('.check_emp').val('');
      $('.emp_id').val('');
    }
  });

  $(".check_supplier").change(function(){
    if ($('.check_supplier').is(':checked')) {
      var supplier_id = $('.supplier_id').val();
      $('.check_supplier').val(supplier_id);
    }else{
      $('.check_supplier').val('');
      $('.supplier_id').val('');
    }
  });  



  $(".check_category").change(function(){
    if ($('.check_category').is(':checked')) {
      var category_id = $('.category_id').val();
      $('.check_category').val(category_id);
    }else{
      $('.check_category').val('');
      $('.category_id').val('');
    }
  });


  $(".check_job").change(function(){
    if ($('.check_job').is(':checked')) {
      var job_id = $('.job_id').val();
      $('.check_job').val(job_id);
    }else{
      $('.check_job').val('');
      $('.job_id').val('');
    }
  });


  // mail function
  function mailf() {
    $.ajax({
      type:"post",
      url:"<?php echo e(route('apps-report.mail-message')); ?>",
      data:{
         '_token':token,
      },
      success:function(result){
        $('.schedule_btn').removeClass('d-none');
        $('.mail_btn').addClass('d-none');
        $('.default').addClass('d-none').html('');
        $('.result_show').html(result);
      }
    });
  }


    // mail function
  function mail_detailsf(chat_id) {
    $.ajax({
      type:"post",
      url:"<?php echo e(route('apps-report.mail-message-details')); ?>",
      data:{
        'chat_id':chat_id, '_token':token,
      },
      success:function(result){
        $('.chat_result').html(result);
        $('#chat_details').modal('show');
      }
    });
  }


  // maild function
  function maild_confirmf(chat_id) {
    swal({
      title: "Are you sure?",
      text: "You sent the mail to supplier!",
      icon: "warning",
      buttons: ["NO","Yes"],
    })
    .then((willsent) => {
      if (willsent) {
        $('.chat_id').val(chat_id)
        $('#dateModal').modal('show');          
      } 
    });
  }


</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/apps_report/schedule_mail_report.blade.php ENDPATH**/ ?>