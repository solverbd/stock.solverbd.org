

<?php $__env->startSection('title', 'Report | Purchase Return Report'); ?>

<?php $__env->startPush('css'); ?>
	<!-- JQuery DataTable Css -->
    <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
	
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
	<div class="app-title py-2">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Purchase Return Report </h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
	    <li class="breadcrumb-item active">Purchase Return report</li>
	  </ul>
	</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
	<div class="table-bg mt-2 p-2 row ">
		<div class="col-md-12">
			<table class="table table-hover table-striped table-bordered " id="purchase">
        <thead class="text-center bg-primary" >
          <tr>                   
            <th>SL#</th>
            <th>Supplier</th>
            <th>lot_no</th>
            <th>Invoice No</th>
            <th>Note</th>                    
            <th>Return Date</th>                    
            <th>Action</th>
          </tr>
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $return; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td><?php echo e($key+1); ?></td>
              <td><?php echo e($data->supplier->company_name); ?></td>
              <td><?php echo e($data->lot_no); ?></td>
              <td><?php echo e($data->invoice_no); ?></td>
              <td><?php echo e($data->note); ?></td>
              <td><?php echo e($data->created_at->format('F d, Y')); ?></td>
              <td class="pl-0 pr-0" >
                <button class="btn btn-sm btn-primary mt-1" onclick="quotation_printf(id)" id="<?php echo e($data->pur_return_id); ?>"  style="font-size: 10px;" >Print</button>
                <button class="btn btn-sm btn-primary mt-1" onclick="detailsf(id)" id="<?php echo e($data->pur_return_id); ?>"  style="font-size: 10px;" >Details</button>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
		</div>
	</div>


      
  <div class="modal fade" id="return_detail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalCenterTitle">Requisition Detail</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="result">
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
  <script>
    $('#purchase').DataTable({
      paging: false,
    });

    var token = $('#token').val();
    /// quotation print function
    function quotation_printf(pur_return_id) {
      
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.print_pur_return_check')); ?>",
        data:{
          'pur_return_id':pur_return_id, '_token':token,
        },
        success:function(result){
          if(result == 1){            
            window.open("purchase_return_details/"+pur_return_id);
          }else{
            swal({
              title: "Already 3 time printing!!!!!"
            });
          }
        },
        
      });
    }


    /// details function
    function detailsf(pur_return_id) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.purchase_return_show')); ?>",
        data:{
          'pur_return_id':pur_return_id, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#return_detail').modal('show');
        }

      });
      
    }



  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/purchase_return_report.blade.php ENDPATH**/ ?>