

<?php $__env->startSection('title', 'Report | Repair/Damage Stock Report'); ?>

<?php $__env->startPush('css'); ?>
	<!-- JQuery DataTable Css -->
    <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
	
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
	<div class="app-title py-2">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Repair/Damage Stock Report </h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
	    <li class="breadcrumb-item active">Repair/Damage Stock report</li>
	  </ul>
	</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
    <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
    <form action="" method="post" id="searchForm" >
      <?php echo csrf_field(); ?>
      <div class="table-bg mt-2 p-2 row">
          <div class="form-check col-md-4 mb-3 px-1">
              <input type="checkbox" name="from_date" value="01-<?php echo e(date('m-Y')); ?>" checked="checked" class="form-check-input ms-0 ml-1" id="from_date_box" onchange="from_date_boxf()">
              <label class="form-check-label ms-1 ml-4 font-weight-bold" for="from_date_box">From Date:</label>
              <input type="text" class="from_date form-control" placeholder="Please Enter From Date" autocomplete="off" name="from_dateX" value="01-<?php echo e(date('m-Y')); ?>" id="from_date" required="true" onchange="checkedFromDate()">
          </div>
          <div class="from-group col-md-4 mb-3 px-1">
              <label for="" class="font-weight-bold mb-0">To Date:</label>
              <input type="text" class="to_date form-control " name="to_date" value="<?php echo e(date('d-m-Y', strtotime(' + 1 days'))); ?>" >
          </div>
          <div class="form-check col-md-4 mb-3 px-1">
              <input type="checkbox" name="customer_id" class="bookingid_box form-check-input ml-1 ms-0" id="customerid_box" onchange="supplier_id_boxf()">
              <label class="form-check-label mr-0 ml-4 ms-1 font-weight-bold" for="customerid_box">Select Supplier:</label>
              <select name="customer_idX" class="form-control customer_id" id="customer_id" onchange="supplier_idf(value)" >
                <option value="">Select Client</option>
                <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($data->customer_id); ?>"><?php echo e($data->company_name); ?>; (<?php echo e($data->address); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
          </div>

      </div>
    </form>


  	<div class="table-bg mt-2 p-2 row default">
  		<div class="col-md-12">
  			<table class="table table-hover table-bordered table-striped default" id="purchaseTable">
          <thead class="text-center font-weight-bold bg-primary" >                
              <th class="align-middle" >SL#</th>
              <th class="align-middle" >Lot No</th>
              <th class="align-middle" >Date</th>
              <th class="align-middle" >Factory</th>
              <th class="align-middle" >Stock in <br> Type</th>
              <th class="align-middle" >Status</th>   
              <th class="align-middle" >Actions</th>   
          </thead>
          <tbody id="resultId">
            <?php $__currentLoopData = $purchase; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>            
              <tr>                      
                <td class="align-middle text-center"><?php echo e(++$key); ?></td>
                <td class="align-middle text-center"><?php echo e($data->lot_no); ?></td>
                <td class="align-middle text-center">
                  <span class="font-weight-bold" >Gate Pass:</span> <?php echo e(date('F d, Y', strtotime($data->supplier_invoice_date))); ?> <br>
                  <span class="font-weight-bold" >Stock In:</span> <?php echo e(date('F d, Y', strtotime($data->in_stock_date))); ?> 
                </td>
                <td class="align-middle"><?php echo e($data->factory->company_name); ?></td>
                <td class="text-capitalize" > <?php echo e(str_replace('_', ' ', $data->purchase_type)); ?> </td>
                <td>
                  <?php if($data->checked_user == null): ?>
                    <span class="bg-primary p-1 mr-1 mb-1 d-inline-block" >Pending</span>
                  <?php else: ?>
                    <span class="bg-primary p-1 mr-1 mb-1 d-inline-block" >Authorized</span>
                  <?php endif; ?>

                  <?php if($data->edit_status == 'locked'): ?>
                    <span class="bg-primary p-1 mr-1 mb-1 d-inline-block" >Locked</span>
                  <?php else: ?>
                    <span class="bg-primary p-1 mr-1 mb-1 d-inline-block" >Unlock</span>
                  <?php endif; ?>
                </td>
                <td class="align-middle text-center" >    
                  <?php if(isset($data->checked_user) && $data->edit_status == 'open' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager'): ?>
                    <i class="btn btn-sm btn-primary mt-1 fa fa-lock" title="Purchase Lock" onclick="purchase_lockf(id)" id="<?php echo e($data->lot_no); ?>" style="font-size: 10px;" ></i>
                  <?php endif; ?>

                  <?php if(isset($data->checked_user) && $data->edit_status == 'locked' && Auth::user()->user_type == 'management' || Auth::user()->user_type == 'senior_manager'): ?>
                    <i class="btn btn-sm btn-primary mt-1 fa fa-unlock" title="Purchase Unlock" onclick="purchase_unlockf(id)" id="<?php echo e($data->lot_no); ?>" style="font-size: 10px;" ></i>
                  <?php endif; ?>
                  
                  <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" onclick="locationf('<?php echo e($data->lot_no); ?>')" ></i>
                  <button class="btn btn-sm btn-primary mt-1" onclick="bill_printf(id)" id="<?php echo e($data->lot_no); ?>" style="font-size: 10px;" >Print</button>
                  <button class="btn btn-sm btn-primary mt-1" onclick="detailsf(id)" id="<?php echo e($data->lot_no); ?>" style="font-size: 10px;" >Details</button>
                </td>              
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>          
          </tbody>
        </table>
  		</div>
  	</div>



        
    <div class="modal fade" id="locationHouse" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
           
      <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalCenterTitle">Location Details</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
              <div class="row">
                <div class="col-md-3 font-weight-bold p-1">Product</div>
                <div class="col-md-3 font-weight-bold p-1">House Name</div>
                <div class="col-md-3 font-weight-bold p-1">House Address</div>
                <div class="col-md-3 font-weight-bold p-1">Qty</div>
              </div>
              <div id="locationHouseResult"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            
          </div>
        </div>
      </div>
    
    </div>
      



        
    <div class="modal fade" id="details" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
           
      <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalCenterTitle">Product Details</h5>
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

  <script type="text/javascript" charset="utf-8">
    $('#purchaseTable').DataTable({
      paging: false,
    });
    var token = $('#token').val();

    $('.from_date').datepicker({
        format: 'dd-mm-yyyy',
    }); 
    $('.to_date').datepicker({
        format: 'dd-mm-yyyy',
    });

          // purchase lock function
          function purchase_lockf(lot_no) {      
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.purchase-lock')); ?>",
        data:{
          'lot_no':lot_no, '_token':token,
        },
        success:function(result){
          if (result == 0) {
            swal({
              title: "This Purchase allready Sold!!!!!"
            });
          }else{
              swal("This Purchase successfully Locked", {
                icon: "success",
              });
              location.reload();
          }
        },
        
      });
    }


      // purchase unlock function
    function purchase_unlockf(lot_no) {      
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.purchase-unlock')); ?>",
        data:{
          'lot_no':lot_no, '_token':token,
        },
        success:function(result){
          if (result == 1) {
            swal("This Purchase successfully Unlocked", {
              icon: "success",
            });
            location.reload();
          }
        },
        
      });
    }


    //  booking payment search functionh start
    function searchf(){
      var data = $('#searchForm').serialize();
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.repair-search')); ?>",
          data:data,
          success:function(result){
            $('#resultId').html(result);
            // $('#resultTable').DataTable({
            //   "pageLength": 100
            // });
          }
        });

        
    }

    function from_date_boxf(){
      var from_date = $('.from_date').val();
      if (!$('#from_date_box').is('checked')){
        $("#from_date_box").val('');
        searchf();
      }else{
        $("#from_date_box").val(from_date);
        searchf();
      }
    }
    function supplier_id_boxf(){
      var supplier_id = $("#customer_id").val();
      if (!$('#customerid_box').is('checked')){
        $("#customerid_box").val('');
        $("#customer_id").val('');
        searchf();
      }else{
        $("#customerid_box").val(supplier_id);
        searchf();
      }
    }


    function checkedFromDate(){
      // Automatic checked
      var check_in_value = $("#from_date").val();
      if (check_in_value != 0){
        $("#from_date_box").attr("checked","checked");
        // Set value on Checkbox
        var value = $("#from_date_box").val(check_in_value);
        //Call Search Function 
        searchf();
      } else{
        $("#from_date_box").removeAttr("checked");
      }
    }

    function supplier_idf() {
      // Automatic checked
      var supplier_id_value = $("#customer_id").val();
      if (supplier_id_value.length != 0){
        $("#customerid_box").attr("checked","checked");
        // Set value on Checkbox
        $("#customerid_box").val(supplier_id_value);
        //Call Search Function 
        searchf();
      } else{
        $("#customerid_box").removeAttr("checked");
      }
    }
    //  booking payment search function end


    // product location function
    function locationf(id) {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.invoice_product_location')); ?>",
        data:{
          'lot_no': id, '_token':token,
        },
        success:function(result){
          $('#locationHouse').modal('show');
          $('#locationHouseResult').html(result);
        }
      });
    }

    function bill_printf(lot_no) {      
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.print_purchase_check')); ?>",
        data:{
          'lot_no':lot_no, '_token':token,
        },
        success:function(result){
          if (result == 2) {
            swal({
              title: "This Purchase not Authorized!!!!!"
            });
          }else if(result == 1){            
            window.open("repair_stock_details/"+lot_no);
          }else{
            swal({
              title: "Already 3 time printing!!!!!"
            });
          }
        },
        
      });
    }


    function detailsf(lot_no) {
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.repair_details')); ?>",
        data:{
          'lot_no': lot_no, '_token':token,
        },
        success:function(result){
          $('#details').modal('show');
          $('.details_result').html(result);
        }
      });
    }



  </script>

    



<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/repair_report.blade.php ENDPATH**/ ?>