

<?php $__env->startSection('title', 'Report | VAT & TAX Deduct Report'); ?>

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
  <div class="app-title mb-1 py-0">
    <div>
      <h1><i class="fa fa-th-list"></i> VAT & TAX Deduct Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">VAT & TAX Deduct report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">

  <form action="<?php echo e(route('report.vat-tax-report-print')); ?>" method="post" id="searchForm" target="_blank">
    <?php echo csrf_field(); ?>
    <div class="row table-bg mt-2 p-2">
      <div class="col-md-5 mb-1 px-1">
        <div class="from-group">
          <input type="checkbox" name="factory_id" id="factory_id" class="factoryBox" onclick="factoryBoxf()" >
          <label for="factory_id" class="font-weight-bold mb-0" >Factory:</label>
          <select name="factory" class="form-control factory text-capitalize" onchange="factoryf(value)" >
            <option value="">Select Factory</option>
            <?php $__currentLoopData = $factories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($data->customer_id); ?>"><?php echo e(strtolower($data->company_name)); ?>; (<?php echo e(strtolower($data->location)); ?>)</option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>
      <div class="col-md-3 mb-1 px-1">
        <input type="checkbox" name="date" id="date" class="dateBox" onclick="dateBoxf()" >
        <label for="date" class="d-inline-block mb-0 font-weight-bold" >Date:</label>
        <div class="input-group">          
          <input type="text" name="from_date" class="form-control date from_date" onchange="datef()" placeholder="From date">
          <input type="text" name="to_date" class="form-control date to_date" onchange="datef()" placeholder="To date">
        </div>
      </div>
      <div class="col-md-3 mb-1 px-1">
        <div class="from-group">
          <input type="checkbox" name="vat_status" id="vat_status" value="0" class="document_statusBox" onclick="document_statusBoxf()" checked="true" >
          <label class="font-weight-bold mb-0" for="vat_status" >Document Status:</label>
          <select name="bill"  class="form-control document_status" onchange="document_statusf(value)" >
            <option value="">Select Document Status</option>
            <option value="all">ALL</option>
            <option value="0" selected="true">Pending</option>
            <option value="1">Received</option>
          </select>
        </div>
      </div>
      <div class="col-md-1 align-middle">
        <button type="submit" class="btn btn-sm btn-primary mt-3" >Print</button>
      </div>
    </div>
  </form> 


  <div class="table-bg mt-2 py-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered " id="billTable">
        <thead class="text-center bg-primary" >        
          <th class="px-0" >No#</th>
          <th class="px-0" style="width: 112px;" >Bill No</th>
          <th class="px-0" >Factory</th>
          <th class="px-0" >Bill Amount</th>
          <th class="px-0" >Bad <br> Debt</th>
          <th class="px-0" >Vat Amount</th>
          <th class="px-0" >Vat Deduct</th>                   
          <th class="px-0" >Distribution </th>                   
          <th class="px-0" >Document Status</th>                   
          <th class="px-0" >Action</th>    
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $vat_taxes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>            
            <tr>                      
              <td class="px-1" ><?php echo e($key+1); ?></td>
              <td class="px-1" ><?php echo e($data->bill_no); ?></td>
              <td class="px-1" ><?php echo e($data->factory->company_name); ?></td>
              <td class="px-1" ><?php echo e(number_format($data->grand_amount,2)); ?></td>
              <td class="px-1" ><?php echo e(number_format($data->bad_debt,2)); ?></td>
              <td class="px-1" ><?php echo e($data->vat_amount); ?>(<?php echo e($data->vat); ?>%)</td>
              <td class="px-1" ><?php echo e(number_format($data->vat_deduct,2)); ?></td>
              <td class="px-1" >
                <?php if($data->vat_amount == $data->vat_deduct): ?>
                  <?php if($data->vat == 10.50): ?>
                    VAT-7.50% <br> AIT-3.00%
                  <?php elseif($data->vat == 8): ?>
                    VAT-5.00% <br> AIT-3.00%
                  <?php elseif($data->vat == 7.50): ?>
                    VAT-7.50%
                  <?php elseif($data->vat == 5): ?>
                    VAT-5.00% 
                  <?php elseif($data->vat == 3): ?>
                    AIT-3.00%  
                  <?php else: ?>
                    VAT-<?php echo e(number_format($data->vat,2)); ?>%                
                  <?php endif; ?>
                <?php else: ?>
                  <?php
                    if ($data->bad_debt) {
                      $percentage = (($data->vat_deduct * 100) / ($data->total_amount-$data->bad_debt));
                      if ($percentage != 10.50 && $percentage != 8 && $percentage != 7.50 && $percentage != 5 && $percentage != 3) {
                        $percentage = (($data->vat_deduct * 100) / $data->total_amount);
                      }
                    }else{
                      $percentage = (($data->vat_deduct * 100) / $data->total_amount);
                    }                    
                  ?>
                  <?php if($percentage == 10.50): ?>
                    VAT-7.50% <br> AIT-3.00%
                  <?php elseif($percentage == 8): ?>
                    VAT-5.00% <br> AIT-3.00%
                  <?php elseif($percentage == 7.50): ?>
                    VAT-7.50%
                  <?php elseif($percentage == 5): ?>
                    VAT-5.00% 
                  <?php elseif($percentage == 3): ?>
                    AIT-3.00%
                  <?php else: ?>
                    VAT-<?php echo e(number_format($percentage,2)); ?>%                  
                  <?php endif; ?>
                <?php endif; ?>
              </td>
              <td class="px-1" ><span class="bg-danger p-1 text-white" >Pending</span></td>
              <td class="px-1" >
                <button class="btn btn-sm btn-primary mt-1" title="Bill and VAT Details" onclick="detailsf('<?php echo e($data->bill_no); ?>')" >Details</button>                 
                <button class="btn btn-sm btn-primary mt-1" title="VAT document received status update" onclick="receivedf('<?php echo e($data->bill_no); ?>')" ><i class="fa fa-file-text" ></i> <i class="fa fa-hand-lizard-o" ></i></button>                 
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          
        </tbody>
      </table>
    </div>
  </div>  

  <div class="table-bg mt-2 p-2 row ">
    <div class="col-md-12 bill_result"></div>
  </div>


    
  <div class="modal fade" id="bill_detail" tabindex="-1" role="dialog" aria-labelledby="billdetTitle" aria-hidden="true" >           
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="billdetTitle">Bill Detail</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="result row"></div>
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
    $('#billTable').DataTable({
      paging: false,
    });

    $('.date').datepicker({ 
      format: 'dd-mm-yyyy'
    });
    
    var token = $('#token').val();

      /// details function
    function detailsf(bill_no) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.vat-tax-bill-details')); ?>",
        data:{
          'bill_no':bill_no, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#bill_detail').modal('show');
        }

      });
      
    }


      // bill search with product serial
    function searchf() {      
      var formData = $('#searchForm').serialize();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.vat-tax-report-search')); ?>",
        data:formData,
        success:function(result){
          $('.bill_result').html(result);
          $('#resultTable').DataTable({
            paging: false,
          });
          $('.default').addClass('d-none');
        }
      });
      
    }



    /// bill type function
    function document_statusf(document_status) {
      if (document_status.length) {
        $('.document_statusBox').val(document_status).prop('checked',true)
      }else{
        $('.document_statusBox').val('').prop('checked',false)
      }
      searchf();
    }


    function document_statusBoxf() {
      var document_status = $('.document_status').val();
      if ($('.document_statusBox').is(':checked')) {
        if (document_status.length) {
          $('.document_statusBox').val(document_status);
        }else{
          $('.document_statusBox').val('0');
          $('.document_status').val('0');
        }        
      }else{
        $('.document_statusBox').val('');
        $('.document_status').val('');
      }
      searchf();
    }


    /// factory function
    function factoryf(factory_id) {
      if (factory_id.length) {
        $('.factoryBox').val(factory_id);
        $('.factoryBox').prop('checked',true);
      }else{
        $('.factoryBox').prop('checked',false);
        $('.factoryBox').val('');
      }
      searchf();
    }


    function factoryBoxf() {
      var factory_id = $('.factory').val();
      if ($('.factoryBox').is(':checked')) {
        $('.factoryBox').val(factory_id);
      }else{
        $('.factoryBox').val('');
        $('.factory').val('');
      }
      searchf();
    }

        /// factory function
    function datef() {
      var date = $('.from_date').val();
      if ($('.from_date').val() != '' && $('.to_date').val() != '') {
        $('#date').val(date).prop('checked', true);
      }else{
        $('#date').val('').prop('checked', false);
      }      
      searchf();
    }


    function dateBoxf() {
      if($('#date').is(':checked')){
        var date = $('.from_date').val();
        if ($('.from_date').val() != '' && $('.to_date').val() != '') {
          $('#date').val(date);
        }else{
          $('#date').val('');
        } 
      }else{
        $('#date').val('');
      }
           
      searchf();
    }


    // document received function
    function receivedf(bill_no) {
      swal({
        title: "Are you sure?",
        text: "You have received VAT document!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
        buttons: ["Oh No!", "Yes Received!"],
      })
      .then((received) => {
        if (received) {
          $('#loader').removeClass('d-none');
          $.ajax({
            type:"post",
            url:"<?php echo e(route('report.vat-tax-document-received')); ?>",
            data:{ 'bill_no':bill_no, '_token':token },
            success:function(result){
              if (result == 0) {
                $('#loader').addClass('d-none');
                swal({
                  title: "Document Received Update Fail",
                  text: "Please Try Again!",
                  icon: "warning",
                });
              }else{
                location.reload();
              }
            }
          });
        } else {
          swal("Your imaginary file is safe!");
        }
      });
    }

  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/vat_tax_report.blade.php ENDPATH**/ ?>