

<?php $__env->startSection('title','Opening Stock'); ?>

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
</style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
   <div class="app-title py-1">
      <div>
        <h1><i class="fa fa-opera"></i> Opening Stock </h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">Opening stock</a></li>
      </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>  
  <form  action="<?php echo e(route('opening-stock.store')); ?>" method="post" id="opening_stock" >
    <?php echo csrf_field(); ?>  
    <input type="hidden" name="lot_no" class="lot_no" id="lot_no" value="<?php echo e($lot_no); ?>" >
    <div class="row content-background mb-2">
      <div class="col-md-2">
        <div class="form-group">
          <label for="product_type" class="font-weight-bold mb-0">Product Type : </label>
          <select name="type_id" id="product_type" class="form-control" required="true" >
            <option value="">Select Product Type  </option>            
                <?php $__currentLoopData = $product_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($type->type_id); ?>" ><?php echo e($type->type_name); ?></option>
                      <?php if(isset($stock_cart)): ?>
                        <option value="<?php echo e($type->type_id); ?>" 
                          <?php echo e(( $type->type_id == $value['type_id']) ? 'selected' : ''); ?> 
                          ><?php echo e($type->type_name); ?></option>
                      <?php endif; ?>
                    
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              
          </select>
          <?php $__currentLoopData = $errors->get('type_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
            <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
        
      <div class="col-md-3">
        <div class="form-group d-none " id="category">
          <label for="category_result" class="font-weight-bold mb-0">Category : </label>
            <select name="category_id" id="category_result" class="form-control" required="true" >
              
              <?php if(isset($stock_cart)): ?>
                  <option value="<?php echo e($value['category_id']); ?>"> <?php echo e($value['category_name']); ?> </option>
              <?php endif; ?>
            
              <!-- Dynamic Dropdown Code -->
            </select>
            <?php $__currentLoopData = $errors->get('category_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
              <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

            
        <div class="form-group d-none" id="category_empty">
          <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Category not found. </label>
          <br>
            <a href="<?php echo e(route('product.category')); ?>" class="btn btn-sm btn-primary">Create Category</a>
        </div>  
      </div>

      <div class="col-md-3">
          <div class="form-group d-none  " id="sub_category">
            <label for="sub_cat_result" class="font-weight-bold mb-0">Sub Category : </label>
              <select name="sub_cat_id" id="sub_cat_result" class="form-control" required="true"  >
                  <?php if(isset($stock_cart)): ?>
                    <option value="<?php echo e($value['sub_cat_id']); ?>"> <?php echo e($value['sub_cat_name']); ?> </option>
                <?php endif; ?>
              </select>
              <?php $__currentLoopData = $errors->get('sub_cat_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
            
            
          <div class="form-group d-none " id="sub_category_empty">
              <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Sub Category not found. </label>
              <br>

              <a href="<?php echo e(route('product.subcategory')); ?>" class="btn btn-sm btn-primary">Create Sub Category</a>
          </div>

          
      </div>

      <div class="col-md-3">
        <div class="form-group d-none " id="brand">
            <label for="brand_result" class="font-weight-bold mb-0">Brand : </label>
            
            <select name="brand_id" id="brand_result" class="form-control" required="true"  >
                <?php if(isset($stock_cart)): ?>
                    <option value="<?php echo e($value['brand_id']); ?>"> <?php echo e($value['brand_name']); ?> </option>
                <?php endif; ?>
            </select>
            <?php $__currentLoopData = $errors->get('brand_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              
        </div>

                
        <div class="form-group d-none" id="brand_empty">
              <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Brand not found. </label>
              <br>
            <a href="<?php echo e(route('product.brand')); ?>" class="btn btn-sm btn-primary">Create Brand</a>
              
        </div>
            
      </div> 
    </div>

    <div class="row content-background py-2 d-none result_show">          
      <div class="col-md-12 ">
        <table class="table table-hover table-striped table-responsive " id="all_product_display" >
          <thead class="font-weight-bold bg-primary text-center">          
            <th class="align-middle">Product</th>
            <th class="align-middle">Qty</th>
            <th class="align-middle">Unit Price</th>
            <th class="align-middle">Min. Sell Price</th>
            <th class="align-middle">Total Price</th>
            <th class="align-middle">Location</th>
            <th class="align-middle">Action</th>
          </thead>
          <tbody id="add_product_result_show" ></tbody>
        </table>
      </div> 
      <div class="col-md-12 bg-secondary mb-2 py-1 text-right">
        <button type="button" class="btn btn-primary search_btn " onclick="savef()" >Opening Stock Save</button>
      </div>         
    </div>
  </form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

  <script>
    var token = "<?php echo e(csrf_token()); ?>";

    /// product type on change fucntion
    $('#product_type').change(function(){
      $('.result_show').addClass('d-none');
      var id = $(this).val();
      $('#brand').addClass('d-none');
      $('#brand_empty').addClass('d-none');
      $('#sub_category').addClass('d-none');
      $('#sub_category_empty').addClass('d-none');

      if (id != '') {          
        $.ajax({
          type:'post',
          url:"<?php echo e(route('product.select_category')); ?>",
          data:{
            'type_id':id, '_token':token,
          },
          success:function(result){
            if (result == 0) {
              $('#category').addClass('d-none');
              $('#category_empty').removeClass('d-none');

            }else{
              $('#category_empty').addClass('d-none');
              $('#category').removeClass('d-none');
              $('#category_result').html(result);
            }                
            
          }
        });
      }else{
        $('#category').addClass('d-none');
        $('#category_empty').addClass('d-none');        
      }      

      //alert(type);
    });



  
    ///category on change function
    $('#category_result').change(function(){
      $('.result_show').addClass('d-none');
        var category_id = $('#category_result').val();
        
        $('#brand').addClass('d-none');
        $('#brand_empty').addClass('d-none');
        if (category_id != null) {
            
            $.ajax({
                type:'post',
                url:"<?php echo e(route('product.sub_category_select')); ?>",
                data:{
                  'category_id':category_id, '_token':token,
                },
                success:function(result){

                  //console.log(result);
                
                  if (result == 0) {
                    $('#sub_category').addClass('d-none');
                    $('#sub_category_empty').removeClass('d-none');
                  }else{
                    $('#sub_category_empty').addClass('d-none');
                    $('#sub_category').removeClass('d-none');
                    $('#sub_cat_result').html(result);
                  }
                  
                }
              });
        }else{
          
          $('#sub_category').addClass('d-none');
          $('#sub_category_empty').addClass('d-none');
        }
    });


    /// subcategory on change function
    $('#sub_cat_result').change(function(){
      $('.result_show').addClass('d-none');

        var type_id = $('#product_type').val();
        var sub_cat_id = $('#sub_cat_result').val();
        var category_id = $('#category_result').val();
        
        if (sub_cat_id != null) {
            
            $.ajax({
                type:'post',
                url:"<?php echo e(route('product.brand_select')); ?>",
                data:{
                  'type_id':type_id, 'category_id':category_id, 'sub_cat_id':sub_cat_id, '_token':token,
                },
                success:function(result){              
                
                  if (result == 0) {
                    $('#brand').addClass('d-none');
                    $('#brand_empty').removeClass('d-none');
                  }else{
                    $('#brand_empty').addClass('d-none');
                    $('#brand').removeClass('d-none');
                    $('#brand_result').html(result);
                  }
                  
                }
              });
        }else{
          
          $('#brand').addClass('d-none');
          $('#brand_empty').addClass('d-none');
        }
    });


    //// brand on change function
    $('#brand_result').change(function(){
      var brand = $(this).val();
      var sub_category_id = $('#sub_cat_result').val();
      
      if (brand == '') {
        
        $('.result_show').addClass('d-none');
      }else{

        $.ajax({
            type:'post',
            url:"<?php echo e(route('opening-stock.opening_buyproduct_sear')); ?>",
            data:{
              'sub_category_id':sub_category_id, 'brand_id':brand, '_token':token,
            },
            success:function(result){               
              $('#add_product_result_show').html(result);
              $('.result_show').removeClass('d-none');
              var sum = 0;              
            }
          });     

      }
    });


   /// buy price function
    function buy_qtyf(id) {
      
      var qty = $('.buy_qty'+id).val();
      var price = $('.buy_price'+id).val();
      var exp = /[A-Za-z]/;
      if (qty.match(exp)) {
        swal('Opps!!! You Enter Invalid Quentity.');
        $('.buy_qty'+id).val(0);
        $('.line_total'+id).val(0);
      }else{
        var line_total = (parseInt(qty) * parseFloat(price));
        $('.line_total'+id).val(line_total);
      }
    }


    /// buy price function
    function buy_pricef(id) {
      var price = $('.buy_price'+id).val();
      var percentage = $('#sell_percentage'+id).val();
      var qty = $('.buy_qty'+id).val();
      var exp = /[A-Za-z]/;

      if (price != '') {
        if (price.match(exp)) {
          swal('Opps!!! You Enter Invalid Price.');
          $('.buy_price'+id).val(0);
          $('#sell_price'+id).val(0);
          $('.line_total'+id).val(0);
        }else{
          var profit = Math.ceil(parseFloat(price) * parseFloat(percentage) / 100 );
          var line_total = (parseInt(qty) * parseFloat(price));
          var sell_price = (parseFloat(profit) + parseFloat(price));
          $('#sell_price'+id).val(sell_price);
          $('.line_total'+id).val(line_total);
        }
      } 

    }


    /// location modal show function
    function locationf(id) {    
      $('#location_modal'+id).modal('show');
      
    }


    /// warehouse change function
    function house_nof(id) {
        var house_no = $('.house_no'+id).val();     
        $.ajax({
            type:'post',
            url:"<?php echo e(route('opening-stock.select_room')); ?>",
            data:{
              'house_no':house_no, '_token':token,
            },
            success:function(result){
              var rack = '<option value="">Select Rack</option>';
              $('.room_result'+id).removeClass('d-none');
              $('.room_no'+id).html(result);
              $('.rack_no'+id).html(rack);
            }
        });
    }


    /// warehouse change function
    function room_nof(id) {

        var room_no = $('.room_no'+id).val();
        var house_no = $('.house_no'+id).val();
      
        $.ajax({
            type:'post',
            url:"<?php echo e(route('opening-stock.select_rack')); ?>",
            data:{
              'room_no':room_no,'house_no':house_no, '_token':token,
            },
            success:function(result){
              $('.rack_result'+id).removeClass('d-none');
            
              if (result == 0) {
                var rack = '<option value="">Rack not found</option>'
                $('.rack_no'+id).html(rack);
              }else{
                $('.rack_no'+id).html(result);
              }
              
            }
        });
    }


    /// location show function
    function locationshowf(id) {

      var house_no = $('.house_no'+id).val();
      var room_no = $('.room_no'+id).val();
      var rack_no = $('.rack_no'+id).val();
      var house_name = $('.lo_houseName'+house_no).val();
    
      $('.lo_houseNo'+id).text(house_name);
      $('.lo_roomNo'+id).text(room_no);
      $('.lo_rackNo'+id).text(rack_no);
      $('.loc_btn'+id).text('Edit Location');
    }



      /// new product qty after prodduct sl function
    function product_slf(id)
    {  
      var product_unit = $('.product_unit'+id).val();
      var qty = $('.buy_qty'+id).val(); 
      var lot_no = $('#lot_no').val();
      
      var serialInput = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="S0"  autocomplete="off"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" ><input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" > <input type="hidden" class="form-control" name="serial_type[]" value="general"  readonly="true" >';        
      var noSerial = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="'+lot_no+'-'+id+'-1"  autocomplete="off" readonly="true"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" readonly="true" ><input type="hidden" class="form-control" name="qty_sl[]" value="'+qty+'"  readonly="true" ><input type="hidden" class="form-control" name="serial_type[]" value="manual"  readonly="true" >'; 
      if (parseInt(qty) > 0) {
        if (product_unit == 'piece' || product_unit == 'set') {
          if ($('.serial_none'+id).is(':checked')) {
            $('#modal_sl'+id).html('');
            var check = $('.product_slcheck'+id).length;
            if (check == null) {
              check = 0;
            }
            if (parseInt(qty) > 0) {                
              var length = parseInt(qty)-parseInt(check);
              for (var i = length; i > 0; i--) {
                var lotSerial = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="'+lot_no+'-'+id+'-'+i+'"  autocomplete="off" readonly="true"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" readonly="true" ><input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" > <input type="hidden" class="form-control" name="serial_type[]" value="manual"  readonly="true" >';
                $('#modal_sl'+id).append(lotSerial);
              }                              
            }
          }else{
            var check = $('.product_slcheck'+id).length;
            if (check == null) {
              check = 0;
            }
            if (parseInt(qty) > 0) {
              if (parseInt(qty)> parseInt(check)) {
                var length = parseInt(qty)-parseInt(check);
                for (var i = length; i > 0; i--) {
                  $('#modal_sl'+id).append(serialInput);
                }
              }else if(parseInt(check) > parseInt(qty)){
                $('#modal_sl'+id).html('');
                var length = parseInt(qty);
                for (var i = length; i > 0; i--) {
                  $('#modal_sl'+id).append(serialInput);
                }
              }else{

              }               
            }
          }
        }else{            
          $('#modal_sl'+id).html(noSerial);            
        }
          
        $('#serial_modal'+id).modal('show');
      }
    }


    /// serial none function
    function serial_nonef(id) 
    {
      $('#modal_sl'+id).html('');
      var product_unit = $('.product_unit'+id).val();
      var qty = $('.buy_qty'+id).val(); 
      var lot_no = $('#lot_no').val();

      var serialInput = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="S0"  autocomplete="off"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" ><input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" > <input type="hidden" class="form-control" name="serial_type[]" value="general"  readonly="true" >';
      var noSerial = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="'+lot_no+'-'+id+'-1"  autocomplete="off" readonly="true"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" readonly="true" ><input type="hidden" class="form-control" name="qty_sl[]" value="'+qty+'"  readonly="true" ><input type="hidden" class="form-control" name="serial_type[]" value="manual"  readonly="true" >'; 
      if (product_unit == 'piece' || product_unit == 'set') {
        if ($('.serial_none'+id).is(':checked')) {
          var check = $('.product_slcheck'+id).length;
          if (check == null) {
            check = 0;
          }
          if (parseInt(qty) > 0) {              
            var length = parseInt(qty)-parseInt(check);
            for (var i = length; i > 0; i--) {
              var lotSerial = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="'+lot_no+'-'+id+'-'+i+'"  autocomplete="off" readonly="true"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" readonly="true" ><input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" > <input type="hidden" class="form-control" name="serial_type[]" value="manual"  readonly="true" >';
              $('#modal_sl'+id).append(lotSerial);
            }                             
          }
        }else{          
          var check = $('.product_slcheck'+id).length;
          $('.product_slcheck'+id).removeAttr("readonly");
          if (check == null) {
            check = 0;
          }
          if (parseInt(qty)> parseInt(check)) {
            var length = parseInt(qty)-parseInt(check);
            for (var i = length; i > 0; i--) {
              $('#modal_sl'+id).append(serialInput);
            }
          }else if(parseInt(check) > parseInt(qty)){
            var length = parseInt(qty);
            for (var i = length; i > 0; i--) {
              $('#modal_sl'+id).append(serialInput);
            }
          }else{

          }
        }
      }else{
        $('#modal_sl'+id).html(noSerial); 
      }       
      
    }

    /// cart product serail shwo function
    function serial_showf(id) {
      $('#serial_show'+id).modal('show');
    }

    /// form submit function
    function savef() {
      var data = $('#product_select').serialize();
      var error = '';
      var sum = 0;
      var html = '<div class="error"></div>';
      var result = '';
      $("input[class *= 'product_id']").each(function() {

        var id = $(this).val();
        var qty = $('.buy_qty'+id).val();
        var product_name = $('.product_name'+id).val();
        
        sum += parseInt(qty) ;
        if (parseInt(qty) > 0) { 
           
          var price = $('.buy_price'+id).val();
          var house_no = $('.house_no'+id).val();
          var room_no = $('.room_no'+id).val();
          

          if (price == '' || price < 1) {
            error = "error";
            $('.buy_price'+id).css('border','1px solid red');
            var txt = 'Fill up '+product_name+' '+'Purchase price'; 
             result +='\n'+txt;                  
          }

          if (house_no == '' || room_no == '') {
            error = "error";
            $('.loc_btn'+id).css('border','1px solid red');
            var txt = 'Select '+product_name+' '+'Location'; 
             result +='\n'+txt;  
          }
          //var product_slcheck = 'product_slcheck'+id;

          if ($('.serial_none'+id).is(':checked')) {

          }else{
            var input = "input[class *='product_slcheck"+id+"']";
            $(input).each(function(){
              var sl = $(this).val();
              if (sl == 'S0') {
                var txt = 'Fill Up '+product_name+' '+'Serial No'; 
                result +='\n'+txt;
                $('.product_sl'+id).css('border','1px solid red');
                return false;
              }
            });

          }       

        }
      });

        if (sum == 0) {
          swal("Oops! You did not select any products.");
          return false;
        }else if(error == 'error'){
          swal(result);
          return false;
        }else{
          $('#loader').removeClass('d-none');
          $('#opening_stock').submit();          
        }
    }







  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/new_stock/opening_stock.blade.php ENDPATH**/ ?>