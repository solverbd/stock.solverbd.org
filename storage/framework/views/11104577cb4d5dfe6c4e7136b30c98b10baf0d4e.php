

<?php $__env->startSection('title','Workshop Product Receive'); ?>

<?php $__env->startPush('css'); ?>
<style type="text/css">
  #search_result{
    padding-top: 0;
    margin-top: 0;
    position: absolute;
    z-index: 99;
    top: 175px;
    width: auto;
  }
  input{
    line-height: 0px;
  }

  .default{
    background: lightgray;
  }

</style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
   <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-truck"></i> Workshop Product Receive </h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Workshop Product Receive</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('report.workshop-challan-report')); ?>">Workshop Challan Report</a></li>
      </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <form action="<?php echo e(route('workshop-challan.received-store',$master->workshop_challan_no)); ?>" class="font-weight-bold content-background mt-2 p-2 row" method="post" id="receivedForm" >
    <?php echo csrf_field(); ?>
      <div class="col-md-2 font-weight-bold">
        <div class="form-group">
          <label for="" class="mb-0">Challan No: </label>          
          <input type="text" readonly="true" name="workshop_challan_no" class="form-control challan_no" value="<?php echo e($master->workshop_challan_no); ?>" >
        </div>                 
      </div>

      <div class="col-md-7 font-weight-bold">
        <div class="form-group">
          <label for="" class="mb-0" >Workshop: </label>
          <input type="text" readonly="true"   class="form-control " value="<?php echo e($master->supplier->company_name); ?>(<?php echo e($master->supplier->address); ?>)" >
            <input type="hidden" value="<?php echo e($master->supplier_id); ?>" class="form-control" name="supplier_id" >
        </div>                        
      </div>

      <div class="col-md-3">
        <div class="form-group font-weight-bold">
          <label for="" class="mb-0" >Received By:</label>
          <select name="received_by" class="form-control font-weight-bold received_by" >
            <option value="">Select Received By</option>
            <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$datae): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($datae->emp_id); ?>"><?php echo e($datae->first_name); ?> <?php echo e($datae->middle_name); ?> <?php echo e($datae->last_name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>         
      </div>

      <div class="col-md-2">
        <div class="form-group">
          <label for="" class="mb-0" >Bill Date:</label>
          <input type="text" name="invoice_date" class="date bill_date form-control" value="<?php echo e(date('d-m-Y')); ?>" >
        </div>
      </div>
      
      <div class="col-md-2">
        <div class="form-group">
          <label for="" class="mb-0" >Invoice/Bill No:</label>
          <input type="text" name="invoice_no" class="bill_no form-control" value="" placeholder="Enter supplier/workshop bill number" >
        </div>
      </div>
      
      <div class="col-md-3">
        <div class="form-group">
          <label for="" class="mb-0" >Purpose:</label>
          <select name="purpose_type_id" class="form-control font-weight-bold text-capitalize purpose" >
            <option value="">Select purpose</option>
            <?php $__currentLoopData = $purposes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$purpose): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($purpose->purpose_type_id); ?>" class="text-capitalize" ><?php echo e(strtolower($purpose->name)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>
      
      
      <div class="col-md-5">
        <div class="form-group">
          <label for="" class="mb-0" >Note:</label>
          <textarea name="note" id="note" class="form-control note" cols="30" rows="1" placeholder="Enter note..."></textarea>
        </div>
      </div>

      <div class="col-md-12">
        <table class="table table-hover table-bordered" id="billTable">
          <thead class="text-center bg-primary" >                   
            <th class="align-middle" >SL#</th>
            <th class="align-middle" >Product</th>
            <th class="align-middle" >Challan Qty</th>
            <th class="align-middle" >Previous <br>Received Qty</th>                   
            <th class="align-middle" >Receive Qty</th>                   
            <th class="align-middle" >Unit Cost</th>                   
            <th class="align-middle" >Total Cost</th>                   
            <th class="align-middle" >Action</th>  
          </thead>
          <tbody class="all_data">
            <?php $__currentLoopData = $product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>              
              <tr>              
                <td><?php echo e($key+1); ?></td>
                <td>                  
                  <?php if( $data->productv->category_name == 'Inverter'): ?> 
                    <?php echo e($data->productv->category_name); ?><br>                        
                  <?php else: ?>
                    <?php echo e($data->productv->sub_cat_name); ?><br>
                  <?php endif; ?>                  

                  <?php if( $data->productv->name_type == 'Model'): ?>
                    Model: <?php echo e($data->productv->product_name); ?>                                           
                  <?php elseif( $data->productv->name_type == 'Size'): ?>
                    Size: <?php echo e($data->productv->product_name); ?>                                           
                  <?php elseif( $data->productv->name_type == 'Capacity'): ?>
                    Capacity: <?php echo e($data->productv->product_name); ?>                  
                  <?php else: ?>
                    <?php echo e($data->productv->product_name); ?>

                  <?php endif; ?>
                  <input type="hidden" value="<?php echo e($data->product_id); ?>" class="form-control product_id" name="product_id[]" >                       
                </td>
                <td><?php echo e($data->qty); ?></td>
                <td><?php echo e($data->received_qty); ?></td>
                <td>
                  <input type="text" value="0" class="form-control qty qty<?php echo e($data->product_id); ?> text-right" name="qty[]" onkeyup="qtyf('<?php echo e($data->product_id); ?>')" onblur="product_slf('<?php echo e($data->product_id); ?>')" onclick="this.select()" autocomplete="off" >
                  <input type="hidden" value="<?php echo e($data->qty - $data->received_qty); ?>" class="form-control rest_qty rest_qty<?php echo e($data->product_id); ?>" name="rest_qty[]" onkeyup="rest_qtyf('<?php echo e($data->product_id); ?>')" >
                  <input type="hidden" class="product_unit<?php echo e($data->product_id); ?>" value="<?php echo e($data->productv->product_unit); ?>">
                </td>
                <td>
                  <input type="text" value="0" class="form-control unit_cost unit_cost<?php echo e($data->product_id); ?> text-right" name="unit_cost[]" onkeyup="unit_costf('<?php echo e($data->product_id); ?>')" onclick="this.select()" autocomplete="off" >
                </td>
                <td>
                  <input type="text" value="0" class="form-control total_cost total_cost<?php echo e($data->product_id); ?> text-right" name="total_cost[]" readonly="true" autocomplete="off" >
                </td>
                <td>
                  <?php
                    $serial = App\Model\Workshop_challan_product_serial::where('company_id', $company_id)->where('workshop_challan_no', $data->workshop_challan_no)->where('product_id', $data->product_id)->where('received_status',0)->get();
                  ?>
                  <?php if(count($serial) > 0): ?>                    
                    <?php $__currentLoopData = $serial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keysl=>$serial_dd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php if($serial_dd->product_sl != 'S0'): ?>
                        <button type="button" class="btn btn-sm btn-primary product_sl<?php echo e($data->product_id); ?>" onclick="product_slf('<?php echo e($data->product_id); ?>')" > SL </button>
                            <!-- Serial modal start-->
                        <div class="modal fade text-dark" id="serial_modal<?php echo e($data->product_id); ?>" tabindex="-1" role="dialog" aria-labelledby="slmodalex<?php echo e($data->product_id); ?>" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered " role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="slmodalex<?php echo e($data->product_id); ?>">Product Serial</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>                              
                            <div class="modal-body " id="modal_sl<?php echo e($data->product_id); ?>"></div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                          </div>
                          </div>
                        </div>
                      <?php endif; ?>
                      <?php break; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if(count($product) == 0): ?>
              <tr>
                <td colspan="6" class="font-weight-bold text-center" >All product is received.</td>
              </tr>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-right pr-2" >Total Amount:</td>
                <td><input type="text" name="net_amount" class="net_amount form-control text-right" value="0" readonly="true" ></td>
                <td></td>
              </tr>
            <?php endif; ?>          
          </tbody>
        </table>
      </div>
      <?php if(count($product) > 0): ?>
        <div class="col-md-12 text-right pb-1">
          <button type="button" class="btn btn-sm btn-primary" onclick="submitf()" >Submit</button>
        </div>
      <?php endif; ?>
  </form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
  <script src="<?php echo e(asset('/js/bootstrap-datepicker.js')); ?>"></script>
  <script>

    $('.date').datepicker({ 
      format: 'dd-mm-yyyy'
    });
    const formatToCurrencyInteger = amount => {
      return amount.toLocaleString();
    }; 

    function product_slf(id) {
      var qty = $('.qty'+id).val();
      var challan_no = $('.challan_no').val();
      var product_unit = $('.product_unit'+id).val();
      var check = $('.product_slcheck'+id).length;        
      var rest_qty = $('.rest_qty'+id).val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
      if (qty.length && qty != 0 && qty != '') {
        if (rest_qty.match(exp) || parseInt(qty) > parseInt(rest_qty)) {
          swal('Oops!!! Invalid qty.');  
          $('.qty'+id).val(0);
        }else{
          if (parseInt(qty) > 0) {
            if (parseInt(qty) == parseInt(check)) {
              $('#serial_modal'+id).modal('show');
            }else{
              $.ajax({
                type:"post",
                url:"<?php echo e(route('workshop-challan.workshop-challan-serial')); ?>",
                data:{
                  'workshop_challan_no':challan_no, 'product_unit':product_unit, 'qty':qty, 'product_id':id, '_token':token,
                },
                success:function(result){              
                  $('#serial_modal'+id).modal('show');
                  $('#modal_sl'+id).html(result);
                }
              }); 
            }
          }else{
            $('#modal_sl'+id).html('');
          }
        }
      }      
    }

            //  unit cost function
    function unit_costf(id) {
      var unit_cost = $('.unit_cost'+id).val().replace(/,/g,"");
      var qty = $('.qty'+id).val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;      
      $('.unit_cost'+id).removeClass('border-danger');
      if (unit_cost.match(exp)) {
        swal('Oops!!! Invalid unit cost.');  
        $('.unit_cost'+id).val(0);
        $('.total_cost'+id).val(0);
      }else{
        if (qty == '') {
          qty = 0;
        }
        if (unit_cost == '') {
          unit_cost = 0;
        }          
        var total_cost = (parseInt(qty) * parseInt(unit_cost));        
        $('.total_cost'+id).val(formatToCurrencyInteger(parseInt(total_cost)));        
      }  
      var cost = $('.unit_cost'+id).val().replace(/,/g,"");   
      if (cost.length) {
        $('.unit_cost'+id).val(formatToCurrencyInteger(parseInt(cost)));
      }
      var sum = 0;
      $("input[class *= 'total_cost']").each(function() {
        var total_cost = $(this).val().replace(/,/g,"");   
        if (total_cost == '') {
          total_cost = 0;
        }           
        sum = Math.round(parseInt(sum) + parseInt(total_cost));
      });
      $('.net_amount').val(formatToCurrencyInteger(parseInt(sum)));
    }


        //  qty function
    function qtyf(id) {
      var qty = $('.qty'+id).val();
      var rest_qty = $('.rest_qty'+id).val();
      var unit_cost = $('.unit_cost'+id).val().replace(/,/g,"");
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
      
      if (qty.match(exp) || parseInt(qty) > parseInt(rest_qty)) {
        swal('Oops!!! Invalid qty.');  
        $('.qty'+id).val(0);
        $('.total_cost'+id).val(0);          
      }else{
        if (unit_cost == '') {
          unit_cost = 0;
        }
        if (qty == '') {
          qty = 0;
        }                    
        var total_cost = (parseFloat(qty) * parseFloat(unit_cost));
        $('.total_cost'+id).val(formatToCurrencyInteger(parseInt(total_cost)));
      }      
      var sum = 0;
      $("input[class *= 'total_cost']").each(function() {
        var total_cost = $(this).val().replace(/,/g,""); 
        if (total_cost == '') {
          total_cost = 0;
        }            
        sum = Math.round(parseFloat(sum) + parseFloat(total_cost));
      });
      $('.net_amount').val(formatToCurrencyInteger(parseInt(sum)));
    }

    // form submit function
    function submitf() {
      var received_by = $('.received_by').val();
      var bill_no = $('.bill_no').val();
      var purpose = $('.purpose').val();
      var note = $('.note').val();
      var net_amount = $('.net_amount').val().replace(/,/g,"");
      var error_msg = '';

      if (received_by == '') {
        error_msg += 'Received by is required!\n';
      }
      var sum_qty = 0;
      $('.product_id').each(function() {
        var id = $(this).val();
        var qty = $('.qty'+id).val();
        var unit_cost = $('.unit_cost'+id).val().replace(/,/g,"");
        if (bill_no.length || parseInt(net_amount)>0) {
          if (parseInt(qty)>0 || parseInt(unit_cost)>0) {
            if (qty == '' || qty == 0) {
              error_msg += 'Qty is required of product '+sl+'\n';
            }
            if (unit_cost == '' || unit_cost == 0) {
              error_msg += 'Unit cost is required of product '+sl+'\n';
            }
            $('.product_sl_id'+id).each(function() {
              var product_slcheck = $('.product_slcheck'+id).val();
              if (product_slcheck == '') {
                error_msg += 'Product serial is required of product '+sl+'\n';
              }
              return false;
            });          
          }
        }
        if (qty == '') {
          qty = 0;
        }
        sum_qty = parseInt(sum_qty) + parseInt(qty);

        var product_unit = $('.product_unit'+id).val();
        var input = "select[class *='product_slcheck"+id+"']";            
        if (product_unit == 'piece' || product_unit == 'set') {
          $(input).each(function(){
            var sl = $(this).val();
            if (sl == '') {
              var txt = 'Product Serial is required'; 
              error_msg +='\n'+txt;
              $('.product_sl'+id).css('border','1px solid red');
              return false;
            }
          });
        }else{
          $(input).each(function(){
            var sl = $(this).val();
            if (sl == '') {
              var txt = 'Product Serial is required'; 
              error_msg +='\n'+txt;
              $('.product_sl'+id).css('border','1px solid red');
              return false;
            }
          });

          var lot_qty_check = "input[class *= 'qty_sl"+id+"']";
          var lot_sale_qty = 0;
          $(lot_qty_check).each(function(){
            var lotqty = $(this).val();
            if (lotqty == '' || lotqty == 0) {
              var txt = 'Product Serial is required'; 
              error_msg +='\n'+txt;
              $('.product_sl'+id).css('border','1px solid red');
              return false;
            }else{
              lot_sale_qty = parseFloat(lot_sale_qty) + parseFloat(lotqty);
            }
          });
          if (parseFloat(lot_sale_qty) != parseFloat(qty)) {
            var txt = 'Product Serial is required'; 
            error_msg +='\n'+txt;
            $('.product_sl'+id).css('border','1px solid red');
          }
        }

      });
      if (sum_qty == 0) {
        error_msg += 'Received qty is required.';
      }

      if (bill_no.length || parseInt(net_amount)>0) {
        if (bill_no == '') {
          error_msg += 'Bill no is required!\n';
        }
        if (purpose == '') {
          error_msg += 'Purpose is required!\n';
        }
        if (net_amount == '') {
          error_msg += 'Service cost is required!\n';
        }        
      }

      if (error_msg == '') {
        $('#loader').removeClass('d-none');
        $('#receivedForm').submit();
      }else{
        swal({
          title: "REQUIRED",
          text: error_msg,
          icon: "warning",
        });
      }  
    }



        // product serial function
    function productSerialCheck(id) {
      var data = id.split("_");
      var selected_sl = $('.sl_duplicate_check'+id).val();
      var sum = 0;
      var input = "select[class *='product_slcheck"+data[0]+"']";
      var workshop_challan_no = $('.challan_no').val(); 
      var product_unit = $('.product_unit'+data[0]).val();
      
      if (selected_sl.length) {
        $(input).each(function() {
          var serial = $(this).val();
          if (selected_sl == serial) {
            sum +=1;
          }
        });
        if (parseFloat(sum)>1) {
          swal('This Serial already selected.');
          $('.lot_stock_qty'+id).val('');
          $('.sl_duplicate_check'+id).val('');
        }else{
          if (product_unit == 'piece' || product_unit == 'set') {
          }else{
            $.ajax({
              type:'post',
              url:"<?php echo e(route('workshop-challan.stock-serial-qty')); ?>",
              data:{
                'product_id':data[0], 'product_sl':selected_sl , 'workshop_challan_no':workshop_challan_no, '_token':token,
              },
              success:function(result){
                $('.lot_stock_qty'+id).val(result);
              }
            });
          }
        }        
      }else{
        $('.lot_stock_qty'+id).val('');
      }
    }


        // lot qty check function
    function lotSaleQtyf(id) {
      var stock_qty = $('.lot_stock_qty'+id).val();
      var sale_qty = $('.qty_sl'+id).val();
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
      if (sale_qty.match(exp)) {
        swal('Oops!!! You have enter an invalid qty.');    
        $('.qty_sl'+id).val(0); 
      }else if(parseFloat(sale_qty) > parseFloat(stock_qty) || parseFloat(sale_qty) < 0){
        swal('Oops!!! You have enter an invalid qty.');    
        $('.qty_sl'+id).val(0); 
      }      
    }


        var last_id = 2;
    // add product serial function
    function addserialf(id) {
      var product_unit = $('.product_unit'+id).val();
      var workshop_challan_no = $('.challan_no').val();      
      $.ajax({
        type:'post',
        url:"<?php echo e(route('workshop-challan.product-serial-add')); ?>",
        data:{
          'product_id':id, 'product_unit':product_unit, 'workshop_challan_no':workshop_challan_no, 'last_id':last_id, '_token':token,
        },
        success:function(result){
          $('#modal_sl'+id).append(result);
          last_id = parseInt(last_id)+1;
        }
      });
    }


        // remove serial function
    function removeserialf(id) {
      $('.slremove'+id).remove();
    }

  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/workshop/product_receive.blade.php ENDPATH**/ ?>