

<?php $__env->startSection('title','Return | Purchase Return'); ?>

<?php $__env->startPush('css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('./css/bootstrap-datepicker.css')); ?>">

<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
   <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-dashboard"></i> Purchase Return </h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Purchase Return</a></li>
      </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" id="token" value="<?php echo e(csrf_token()); ?>">
      
  <form action="<?php echo e(route('return.purchase_return_submit')); ?>" id="return_submit" method="post" >
    <?php echo csrf_field(); ?>
    <div class="content-background mt-2 p-2 row">
      <div class="col-md-6">
        <div class="form-group">
          <label for="" class="font-weight-bold" > Select Supplier: </label>
          <select name="supplier_id" id="supplier_id" onchange="supplierf(value)" class="form-control"  >
            <option value="">Select Supplier</option>
            <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($data->supplier_id); ?>"><?php echo e($data->company_name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="col-md-6">
        <div class="form-group d-none invoice_section">
          <label for="" class="font-weight-bold" >Select Supplier Invoice: </label>
          <select name="invoice_no" id="invoice_no" class="form-control invoice_no" onchange="invoicef(value)" >
            
          </select>
        </div>
      </div>
    </div> 

    <div class="content-background mt-2 p-2 row invoice_result"></div>
  </form>

 

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

  <script src="<?php echo e(asset('./js/bootstrap-datepicker.js')); ?>"></script>
  <script>
    $('.date').datepicker({
      format: 'dd/mm/yyyy'
    }); 
    var token = $('#token').val();

      /// supplier change function
    function supplierf(id) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('return.invoice_select')); ?>",
        data:{
          'supplier_id':id, '_token':token,
        },
        success:function(result){
          $('.invoice_section').removeClass('d-none');
          $('.invoice_no').html(result);
        }
      });
    }


        /// invoice change function
    function invoicef(no) {
      var supplier_id = $('#supplier_id').val();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('return.invoice_product')); ?>",
        data:{
          'supplier_id':supplier_id, 'invoice_no':no, '_token':token,
        },
        success:function(result){
          $('.invoice_result').html(result);
        }
      });
      
    }


    /// return qty function
    function return_qty(id) {
      var return_qty = $('.return_qty'+id).val();
      var stock_qty = $('.stock_qty'+id).val();
      var purchase_price = $('.purchase_price'+id).val();
      var lot_no = $('.lot_no').val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
      var total = 0;

      if (return_qty.match(exp)) {
        swal('Opps!!! You enter invalid quantity.');
        $('.return_qty'+id).val(0);
        $('.return_amount'+id).val(0);
      }else{
        if (parseFloat(return_qty) > parseFloat(stock_qty)) {
          swal('Opps!!! Stock quantity not available.');
          $('.return_qty'+id).val(0);
          $('.return_amount'+id).val(0);
        }else{
          if (return_qty == '') {
            return_qty = 0;
          }

          var return_amount = (parseFloat(return_qty) * parseFloat(purchase_price)).toFixed(2);
          $('.return_amount'+id).val(return_amount);         
          
        }
      }

      $("input[class *= 'return_amount']").each(function(){
        var amount = $(this).val();
        total = (parseFloat(total) + parseFloat(amount)).toFixed(2);
         
      });
      $('.total_amount').val(total);

      $.ajax({
        type:"post",
        url:"<?php echo e(route('return.product_serial')); ?>",
        data:{
          'product_id':id, 'lot_no':lot_no, 'qty':return_qty, '_token':token,
        },
        success:function(result){
          $('#modal_sl'+id).html(result);
        }
      });
      

    }


    /// serial modal function
    function serialf(id) {
      $('#serial_modal'+id).modal('show');
    }


    /// purchase return submit function
    function pur_returnf() {
      var  error = '';
      var result = '';
      var qty = 0;
      var note = $('.note').val();
      $("input[class *= 'product_id']").each(function(){
        var id = $(this).val();
        var return_qty = $('.return_qty'+id).val();
        qty += parseFloat(return_qty);
        if (return_qty > 0) {
          var input = "select[class *='product_sl"+id+"']";
          $(input).each(function(){
            var serial = $(this).val();
            if (serial == '') {
              error = 'error';
            }
          });
        }
      });

      if (qty == 0) {
        swal('Oops!!! You do not select any product.');
      }else if(error == 'error'){
        swal('Oops!!! You do not select product serial.');
      }else if(note == ''){
        swal('Oops!!! Note is required.');
      }else{
        $('#return_submit').submit();
      }

    }




  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/return/purchase_return.blade.php ENDPATH**/ ?>