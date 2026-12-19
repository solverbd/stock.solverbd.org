

<?php $__env->startSection('title','Return | Sales Return'); ?>

<?php $__env->startPush('css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('./css/bootstrap-datepicker.css')); ?>">
<style type="text/css">


</style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
   <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-dashboard"></i> Sales Return </h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Sales Return</a></li>
      </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" id="token" value="<?php echo e(csrf_token()); ?>">
      

  <div class="content-background mt-2 p-2 row new_stock_section">
    <div class="col-md-10">          
      <input type="text" class="form-control d-inline" name="" id="product_serial" autocomplete="off" placeholder="Enter product serial key"  style="font-size: 18px;">
    </div>
              
    <div class="col-md-2"></div>  
  </div> 

  <div class="content-background mt-2 p-2 row d-none sear">
    <div class="col-md-12">
      <table class="table table-hover table-striped" >
        <thead class="bg-primary">
          <th>Factory</th>
          <th>Bill</th>
          <th>Description</th>
          <th>Qty</th>
          <th>Unit Price</th>
          <th>Warranty</th>
          <th>Serial</th>
          <th></th>
        </thead>
        <tbody id="result">
          
        </tbody>
      </table>
    </div>
  </div> 

  <div class="content-background mt-2 p-2 row">
    <div class="col-md-12">
      <form action="<?php echo e(route('return.sales_return_submit')); ?>" id="returnForm" method="post" >
        <?php echo csrf_field(); ?>
        <table class="table table-hover table-striped " >
          <thead class="bg-primary">
            <th>Factory</th>
            <th>Bill</th>
            <th>Description</th>
            <th>Serial</th>
            <th>Warranty</th>
            <th>Qty</th>
            <th>Unit Price</th> 
            <th></th>
          </thead>
          <tbody id="cart">
            <tr class="empty">
              <td colspan="8" class="text-center font-weight-bold" >Empty return cart</td>
            </tr>
          </tbody>
          <tbody>
            <tr>
              <td class="text-right font-weight-bold " colspan="6">Total Amount: </td>
              <td colspan="2" >
                <span class="total_s font-weight-bold">0</span>
                <input type="hidden" name="total_amount" class="total">
              </td>
            </tr>
          </tbody>
        </table>
      
        <div class="row">
          <div class="form-group col-md-4">
            <label for="" class="font-weight-bold" >Select Return Condition:</label>
            <select name="return_condition" id="" class="form-control condition" >
              <option value="">Select Return Condition</option>
              <option value="replace">Product Replace Return(Bill Amount Not Deduct)</option>
              <option value="sales_return">Sales Return(Bill Amount Deduct)</option>
              <option value="backup_test_return">Backup or Test Product Return</option>
            </select>
          </div>
          <div class="form-group col-md-8">
            <label for="" class="font-weight-bold" >Note:</label>
            <input type="text" class="form-control note" placeholder="Enter note...max 50 charcter" maxlength="50" name="note" autocomplete="off" >
          </div>
        </div>
        <button type="button" class="btn btn-sm btn-primary float-right" onclick="submitf()" >Submit</button>
      </form>
    </div>
  </div> 

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

  <script src="<?php echo e(asset('./js/bootstrap-datepicker.js')); ?>"></script>
  <script>
    $('.date').datepicker({
      format: 'dd/mm/yyyy'
    }); 
    var token = $('#token').val();


    ///data product search with product key
    $('#product_serial').keyup(function(){
      var serial = $(this).val();
      if (serial == '') {
        $('.sear').addClass('d-none');
      }else{
        $.ajax({
          type:'post',
          url:"<?php echo e(route('return.select_serial_product')); ?>",
          data:{
            'serial':serial, '_token':token,
          },
          success:function(result){
            if (result == 0) {
              var html = '<tr><td class="text-center font-weight-bold" colspan="7" >Product serial not found</td></tr>';
              $('#result').html(html);
              $('.sear').removeClass('d-none');
            }else{
              $('#result').html(result);
              $('.sear').removeClass('d-none'); 
            }           
          }
        });
      }
      
    });


    /// enter function
    function enterf(id) {
      var product_id = $('.product'+id).val();
      var bill_no = $('.bill'+id).val();
      var product_sl = $('.serial'+id).val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('return.return_add_cart')); ?>",
        data:{
          'product_id':product_id, 'bill_no':bill_no, 'product_sl':product_sl, '_token':token,
        },
        success:function(result){     
             
          $('.empty').addClass('d-none');
          $('#cart').append(result);
          $('#result').html('');
          $('.sear').addClass('d-none');
          $('#product_serial').val('');
          var sum = 0;
          $("input[class *= 'unit_price']").each(function() {
            var unit_price = $(this).val()              
            sum = Math.round(parseFloat(sum) + parseFloat(unit_price));
          });
          $('.total').val(sum);
          $('.total_s').text(sum);
        }

      });
    }


    function removef(id) {
      $('#remove'+id).remove();
      var sum = 0;
      $("input[class *= 'unit_price']").each(function() {
        var unit_price = $(this).val()              
        sum = Math.round(parseFloat(sum) + parseFloat(unit_price));
      });

      $('.total').val(sum);
      $('.total_s').text(sum);
    }

    // submit function
    function submitf() {
      var qty = $('.qty').length;
      var condition = $('.condition').val();
      var note = $('.note').val();
      var error = '';
      var txt = '';
      if (condition == '') {
        error = 'error';
        txt += "Select return condition.";
      }
      if (note == '') {
        error = 'error';
        txt += "\nEnter return note";
      }
      if (parseInt(qty)>0) {
        if (error == 'error') {
          swal(txt);
        }else{
          $('#returnForm').submit();
        }        
      }else{
        swal('Opps!!! Product not selected.');
      }
    }



  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/return/sales_return.blade.php ENDPATH**/ ?>