

<?php $__env->startSection('title', 'Report | Supplier Payment Report'); ?>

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
	    <h1><i class="fa fa-th-list"></i>Supplier Payment Report </h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
	    <li class="breadcrumb-item active">Supplier Payment report</li>
	  </ul>
	</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
  <form action="" id="searchForm" class="table-bg mt-2 row p-2 new_stock_section">
    <?php echo csrf_field(); ?>
    <div class="col-md-2">
      <div class="form-group">
        <input type="checkbox" name="date" class="dateBox" id="fromdte" onclick="dateCheckf()" >
        <label for="fromdte" class="font-weight-bold mb-0" >From:</label>
        <input type="text" class="date form-control from_date"  name="from_date" value="<?php echo e(date('d-m-Y')); ?>"  autocomplete="off" >
      </div>      
    </div>
    <div class="col-md-2">     
      <div class="form-group">
        <label for="todate" class="font-weight-bold mb-0" >To:</label>
        <input type="text" name="to_date" class="date form-control" id="todate" value="<?php echo e(date('d-m-Y')); ?>" autocomplete="off" >
      </div>
    </div>
    <div class="col-md-3">
      <div class="form-group">
        <input type="checkbox" name="payment_type" id="protype" class="typeBox" onclick="typeCheckf()" >
        <label for="protype" class="font-weight-bold mb-0">Payment Type:</label>
        <select name="type" class="form-control type" onchange="typef(value)" >
          <option value="">Select type</option>
          <option value="cash">Cash Payment</option>
          <option value="bank">Bank Payment</option>
        </select>
      </div>
    </div> 
    <div class="col-md-4">
      <div class="form-group">
        <input type="checkbox" name="supplier_id" id="supplier" class="supplierBox" onclick="supplierCheckf()" >
        <label for="supplier" class="font-weight-bold mb-0" >Supplier:</label>
        <select name="supplier" class="form-control supplier" onchange="supplierf(value)" >
          <option value="">Select supplier</option>
          <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($data->supplier_id); ?>"><?php echo e($data->company_name); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
    </div>
    <div class="col-md-1 mt-4">
      <div class="form-group">
        <button type="button" onclick="searchf()" class="btn btn-sm btn-primary" >Search</button>
      </div>
    </div>
  </form>

  <div class="table-bg mt-3 p-2 row default ">
		<div class="col-md-12">
			<table class="table table-hover table-striped table-bordered" id="receiptTable">
        <thead class="bg-primary text-center" >
          <tr>                   
            <th class="align-middle" >SL#</th>
            <th class="align-middle" >Payment NO</th>
            <th class="align-middle" >Payment Date</th>
            <th class="align-middle" >Supplier</th>
            <th class="align-middle" >Purpose</th>
            <th class="align-middle" >Amount</th>
            <th class="align-middle" >Status</th>
            <th class="align-middle" >Action</th>                    
          </tr>
        </thead>
        <tbody class="all_data">

          <?php $__currentLoopData = $payment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>            
            <tr>
              <td><?php echo e(++$key); ?></td>
              <td><?php echo e($data->payment_id); ?></td>
              <td><?php echo e(date('F d,Y', strtotime($data->receipt_date))); ?></td>
              <td>
                <?php echo e($data->supplier->company_name); ?>

                <input type="hidden" value="<?php echo e($data->supplier_id); ?>" class="supplier<?php echo e($data->payment_id); ?>" >
              </td>
              <td class="" ><?php echo e($data->purpose); ?></td>
              <td class="test-right" ><?php echo e(number_format($data->amount,2)); ?></td>
              <td>
                <?php if($data->checked_by == ''): ?>
                  <span class="bg-secondary p-1" >Pending</span>
                <?php else: ?>
                  <span class="bg-primary p-1" >Authorized</span>
                <?php endif; ?>
              </td>
              <td>
                <i class="fa fa-print btn btn-sm btn-primary" onclick="receipt_printf('<?php echo e($data->payment_id); ?>')" ></i>                        
                <i class="fa fa-eye btn btn-sm btn-primary" onclick="detailsf('<?php echo e($data->payment_id); ?>')" ></i>                      
              </td>

            </tr>
          
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          
        </tbody>
      </table>
		</div>
	</div>

  <div class="table-bg mt-3 p-2 row d-none show">
    <div class="col-md-12 pay_result"></div>
  </div>

  <div class="modal fade" id="details" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">           
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalCenterTitle">Money Receipt Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body result"> </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>            
        </div>
      </div>
    </div>    
  </div>

    
  <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModal" aria-hidden="true">           
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" >Purchase Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row details_result"></div>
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
  <script>
    $('#receiptTable').DataTable({
        paging: false
    });
    $('.date').datepicker({ 
       format: 'dd-mm-yyyy'
     });

    var token = $('#token').val();

    function receipt_printf(payment_id) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.supplier-payment-check')); ?>",
        data:{
          'payment_id':payment_id, '_token':token,
        },
        success:function(result){
          if (result == 1) {
            window.open("supplier-payment-receipt-print/"+payment_id);
          }else{
            swal('Oops!!! Receipt not authorized till now.')
          }
        }
      });
          
    }

    function detailsf(payment_id) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.payment-details')); ?>",
        data:{
          'payment_id':payment_id, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#details').modal('show');
        }
      });
    }



        /// search function
    function searchf() {      
      var data = $('#searchForm').serialize();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.supplier-payment-search')); ?>",
        data:data,
        success:function(result){
          $('.all_data').html('');
          $('.default').addClass('d-none'); 
          $('.show').removeClass('d-none');
          $('.pay_result').html(result);
          $('#resultTable').DataTable({
            paging: false,
          });
          
        }
      });
    }


    ///type function
    function typef(type) {
      if (type.length) {     
        $('.typeBox').val(type).prop('checked',true);      
      }else{
        $('.typeBox').val('').prop('checked',false);
      }
    }


    ///type function
    function supplierf(supplier_id) {
      if (supplier_id.length) {     
        $('.supplierBox').val(supplier_id).prop('checked',true);      
      }else{
        $('.supplierBox').val('').prop('checked',false);
      }
    }

    


    // type check function
    function typeCheckf() {
      var type = $('.type').val();
      if ($('.typeBox').is(':checked')) {
        $('.typeBox').val(type);
      }else{
        $('.typeBox').val('');
        $('.type').val('');
      }
    }



    // supplier check function
    function supplierCheckf() {
      var supplier = $('.supplier').val();
      if ($('.supplierBox').is(':checked')) {
        $('.supplierBox').val(supplier);
      }else{
        $('.supplierBox').val('');
        $('.supplier').val('');
      }
    }


    // supplier check function
    function dateCheckf() {
      var date = $('.from_date').val();
      if ($('.dateBox').is(':checked')) {
        $('.dateBox').val(date);
      }else{
        $('.dateBox').val('');
      }
    }


      // purchase details function
    function purchaseDetailsf(lot_no) {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.purchase-details')); ?>",
        data:{
          'lot_no': lot_no, '_token':token,
        },
        success:function(result){
          $('#detailsModal').modal('show');
          $('.details_result').html(result);
        }
      });
    }
    

    



  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/supplier_payment_report.blade.php ENDPATH**/ ?>