

<?php $__env->startSection('title', 'Report | Quotation Report'); ?>

<?php $__env->startPush('css'); ?>
    <!-- JQuery DataTable Css -->
    <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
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
      <h1><i class="fa fa-th-list"></i>Quotation Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Quotation report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
  <form action="" method="post" class="row table-bg mt-2 p-2" id="quotationSearch">
    <?php echo csrf_field(); ?>
    <div class="col-md-4 px-1">   
      <input type="checkbox" name="date" value="01-<?php echo e(date('m-Y')); ?>" class="check_date  ml-1" id="check_date" checked="true"  >
      <label for="check_date" class="font-weight-bold mb-0 ml-1">Date:</label>   
      <div class="input-group mb-0">
        <input type="text" class="date form-control from_date" name="from_date" value="01-<?php echo e(date('m-Y')); ?>"  autocomplete="off" >
        <input type="text" name="to_date" class="date form-control" value="<?php echo e(date('d-m-Y')); ?>" autocomplete="off" >
      </div>
    </div>
    <div class="col-md-4 px-1">
      <div class="form-group mb-0">
        <input type="checkbox" name="product" id="productBox" class="productBox" onclick="productCheck()" >
        <label for="productBox" class="mb-0 fw-bold ml-1">Product:</label>
        <input type="text" name="product_txt" class="form-control product_txt" placeholder="Search by product name,category or model" >
        <span class="text-danger" >Press "Enter" Key for result**</span>
      </div>
    </div>
    <div class="col-md-4 px-1">
      <div class="form-group mb-0">            
        <input type="checkbox" name="factory_id" class="factoryBox" id="factoryBox" onclick="factoryCheckf()" >
        <label for="factoryBox" class="font-weight-bold ml-1 mb-0">Factory:</label>
        <select name="factory" class="factory form-control " onchange="factoryf(value)" >
          <option value="">Select Factory</option>
          <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($data->customer_id); ?>"><?php echo e(ucwords(strtolower($data->company_name))); ?> (<?php echo e(ucwords(strtolower($data->location))); ?>)</option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>  
    </div>
  </form>

  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12 px-0">
      <table class="table table-hover table-striped table-bordered text-center " id="quotationTable">
        <thead class="bg-primary" >                 
          <th class="align-middle px-1" >SL#</th>
          <th class="align-middle px-1" >QTY No</th>
          <th class="align-middle px-1" >Date</th>
          <th class="align-middle px-1" >Factory</th>
          <th class="align-middle px-1" >Total</th>
          <th class="align-middle px-1" >Discount</th>
          <th class="align-middle px-1" >Vat</th>
          <th class="align-middle px-1" >Net Amount</th>                    
          <th class="align-middle px-1" >Status</th>                    
          <th class="align-middle px-1" >Action</th> 
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $quotation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>            
            <tr id="<?php echo e($data->qut_no); ?>">              
              <td class="px-1" ><?php echo e(++$key); ?></td>
              <td class="px-1" ><?php echo e($data->qut_no); ?></td>
              <td class="px-1" ><?php echo e(date('F d,Y', strtotime($data->qut_date))); ?></td>
              <td class="px-1" ><?php echo e($data->factory->company_name); ?></td>
              <td class="px-1" ><?php echo e(number_format($data->total_amount,2)); ?></td>
              <td class="px-1" ><?php echo e(number_format($data->discount,2)); ?></td>
              <td class="px-1" ><?php echo e($data->vat_amount); ?>(<?php echo e($data->vat); ?>%)</td>
              <td class="px-1" ><?php echo e(number_format($data->grand_amount,2)); ?></td>
              <td class="px-1" >
                <?php if(isset($data->checked_by) && isset($data->authorized)): ?>
                  <span class="bg-primary text-white mb-1 mr-1" >Authorized</span>
                <?php elseif(isset($data->checked_by)): ?>
                  <span class="bg-secondary text-white mb-1 mr-1" >Checked</span>
                <?php else: ?>
                  <span class="bg-danger text-white mb-1 mr-1" >Pending</span>
                <?php endif; ?>
                <?php if($data->status == 'open'): ?>
                  <span class="bg-primary text-white" >Unlocked</span>
                <?php else: ?>
                  <span class="bg-primary text-white" >Locked</span>                  
                <?php endif; ?>
              </td>
              <td class="px-1" >
                <button class="btn btn-sm btn-primary mt-1" onclick="quotaion_printf('<?php echo e($data->qut_no); ?>')" style="font-size: 10px;" title="Print the Quotation" >Print</button>
                <button class="btn btn-sm btn-primary mt-1 mr-1" onclick="detailsf('<?php echo e($data->qut_no); ?>')"  style="font-size: 10px;" title="Quotation Details" >Details</button>
                <?php if(Auth::user()->user_type == 'management' && $data->status == 'locked'): ?>
                  <span class="btn-primary  btn btn-sm mt-1" title="Unlock the quotation" onclick="unlockf('<?php echo e($data->qut_no); ?>')" >Unlock</span>
                <?php endif; ?>
                <?php if(isset($data->checked_by) && Auth::user()->user_type == 'management' && $data->status == 'open'): ?>
                  <span class="btn-primary btn btn-sm mt-1" title="Lock the quotation" onclick="lockf('<?php echo e($data->qut_no); ?>')" >Lock</span>
                <?php endif; ?> 
                <?php if($data->request_id): ?>
                  <i class="fa fa-upload btn-primary btn btn-sm" title="Click for file upload" onclick="documentUpload('<?php echo e($data->qut_no); ?>,<?php echo e($data->request_id); ?>')" ></i>
                <?php endif; ?>
              </td>                                   
            </tr>           
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>          
        </tbody>
      </table>
    </div>
  </div>

  <div class="table-bg mt-2 p-2 row d-none show">
    <div class="col-md-12 req_result px-0"></div>
  </div>

      
  <div class="modal fade" id="quotation_detail" tabindex="-1" role="dialog" aria-labelledby="detailTitle" aria-hidden="true">           
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="detailTitle">Quotation Detail</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body result px-4">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>          
        </div>
      </div>
    </div>  
  </div>
    

      
  <div class="modal fade" id="quotation_Upload" tabindex="-1" role="dialog" aria-labelledby="detailTitle" aria-hidden="true">           
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <form class="modal-content" action="<?php echo e(route('report.quotation-document-upload')); ?>"  method="post" enctype="multipart/form-data" >
        <div class="modal-header">
          <h5 class="modal-title" id="detailTitle">Quotation document upload</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body px-4">
          <?php echo csrf_field(); ?>
          <div class="form-group">
            <label for="">Quotation No:</label>
            <input type="text" name="qut_no" value="" class="document_qut form-control" readonly="true" required="true">
          </div>
          <div class="form-group">
            <label for="">Quotation Request ID:</label>
            <input type="text" name="request_id" value="" class="document_request form-control" readonly="true" required="true">
          </div>
          <div class="gorm-group">
            <label for="">Quotation Document:</label>
            <input type="file" name="document" class="form-control" required="true">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary" >Submit Document</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>          
        </div>
      </form>
    </div>  
  </div>
    

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
   <!-- Jquery DataTable Plugin Js -->
  <script src="<?php echo e(asset('/js/jquery.dataTables.min.js')); ?>"></script>
  <script src="<?php echo e(asset('/js/bootstrap-datepicker.js')); ?>"></script>
  <script>
    $('#quotationTable').DataTable({
      paging: false,
    });
    
    $('.date').datepicker({ 
      format: 'dd-mm-yyyy'
    });

    var token = $('#token').val();
    /// quotation print function
    function quotaion_printf(qut_no) {
      
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.print_quotation_check')); ?>",
        data:{
          'qut_no':qut_no, '_token':token,
        },
        success:function(result){
          if (result == 2) {
            swal({
              title: "This Quotation not Authorized!!!!!"
            });
          }else if(result == 1){            
            window.open("quotation_details/"+qut_no);
          }else{
            swal({
              title: "Already 3 time printing!!!!!"
            });
          }
        },
        
      });
    }



    /// details function
    function detailsf(qut_no) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.quotation_show')); ?>",
        data:{
          'qut_no':qut_no, '_token':token,
        },
        success:function(result){
         // console.log(result);
          $('.result').html(result);
          $('#quotation_detail').modal('show');
        }
      });      
    }

    /// product change function
    function productCheck() {
      var product = $('.product_txt').val();
      if ($('.productBox').is(':checked')) {
        $('.productBox').val(product);
      }else{
        $('.productBox').val('');
      }
      searchf();
    }

    // product txt function
    $('.product_txt').keypress(function (e) {
      if(e.which == 13) {
        var product = $('.product_txt').val();
        if (product.length) {
          $('.productBox').prop('checked',true).val(product);
        } else {
          $('.productBox').prop('checked',false).val('');
        }
        searchf();
      }
    }); 

    /// factory change function
    function factoryf(factory_id) {
      if (factory_id.length) {
        $('.factoryBox').prop('checked',true).val(factory_id);
      }else{
        $('.factoryBox').prop('checked',false).val('');
      }
      searchf();
    }

    /// factory box function
    function factoryCheckf() {
      var factory_id = $('.factory').val();
      if ($('.factoryBox').is(':checked')) {
        $('.factoryBox').val(factory_id);
      }else{
        $('.factoryBox').val('');
      }
      searchf();
    }


    /// search function
    function searchf() {
      var data = $('#quotationSearch').serialize();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.quotation_search')); ?>",
        data:data,
        success:function(result){
          $('.all_data').html('');
          $('.default').addClass('d-none'); 
          $('.show').removeClass('d-none');
          $('.req_result').html(result);
          $('#resultTable').DataTable({
            paging: false,
          });
        }
      })
    }


        // quotation unlock function
    function unlockf(qut_no) {
      var con = confirm('Are you sure, you want to unlock the quotation?');
      if(con == true){
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.quotation-unlock')); ?>",
          data:{
            'qut_no':qut_no, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal('Quotation unlocked successfully :)');
              location.reload();
            }
          }
        });
      }      
    }

        // quotation lock function
    function lockf(qut_no) {
      var con = confirm('Are you sure, you want to Lock the quotation?');
      if(con == true){
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.quotation-lock')); ?>",
          data:{
            'qut_no':qut_no, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal('Quotation locked successfully :)');
              location.reload();
            }
          }
        });
      }
    }


    // date check function
    $(".check_date").change(function(){
      if ($('.check_date').is(':checked')) {
        $('.check_date').val('<?php echo e(date("Y-m-d")); ?>');
      }else{
        $('.check_date').val('');
      }
      searchf();
    });

    // date check function
    $(".date").change(function(){      
      searchf();
    });

    // documetn upload function
    function documentUpload(qut_no) {
      var ids = qut_no.split(",");
      $('.document_qut').val(ids[0]);
      $('.document_request').val(ids[1]);
      $('#quotation_Upload').modal('show');
    }

  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/quotation_report.blade.php ENDPATH**/ ?>