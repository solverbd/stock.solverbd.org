


<?php $__env->startSection('title','Add Products'); ?>

<?php $__env->startPush('css'); ?>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-product-hunt"></i> Add Product</h1>
      <p>New Product Register</p>
    </div>
     <ul class="app-breadcrumb breadcrumb side">
        <li class="breadcrumb-item"><a href="<?php echo e(url('/')); ?>"><i class="fa fa-home fa-lg"></i></a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('product.all')); ?>">Products</a></li>
        <li class="breadcrumb-item active">Add Product</li>
     </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <input type="hidden" name="" id="token" value="<?php echo e(@csrf_token()); ?>">
  <div class="row content-background  py-2">
    <form action="<?php echo e(route('product.store')); ?>" id="proInsertForm" class="col-md-12" method="POST"  enctype="multipart/form-data" >
      <?php echo e(csrf_field()); ?>

      <div class="row">
        <div class="col-md-3 px-1">
          <div class="form-group">
              <label for="product_type" class="font-weight-bold mb-0">Product Type : </label>
              <select name="type_id" id="product_type" class="form-control text-capitalize" required="true" >
                <option value="">Select Product Type  </option>                  
                   <?php $__currentLoopData = $Product_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($type->type_id); ?>" class="text-capitalize" ><?php echo e(strtolower($type->type_name)); ?></option>
                   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                   
              </select>
              <?php $__currentLoopData = $Product_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" value="<?php echo e($type->type_name); ?>" id="typeName<?php echo e($type->type_id); ?>"> 
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

              <?php $__currentLoopData = $errors->get('type_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                  <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        </div>

        <div class="col-md-3 px-1">
          <div class="form-group d-none" id="category">
            <label for="category_result" class="font-weight-bold mb-0">Category : </label>
              <select name="category_id" id="category_result" class="form-control text-capitalize" required="true" >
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

        <div class="col-md-3 px-1">
          <div class="form-group d-none " id="sub_category">
            <label for="sub_cat_result" class="font-weight-bold mb-0">Sub Category : </label>
              <select name="sub_cat_id" id="sub_cat_result" class="form-control text-capitalize" required="true" >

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

        <div class="col-md-3 px-1">
            <div class="form-group d-none" id="brand">
              <label class="font-weight-bold mb-0" for="brand_result">Brand : </label>
              
              <select name="brand_id" id="brand_result" class="form-control text-capitalize" ></select>
              <?php $__currentLoopData = $errors->get('brand_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                  
          </div>

                  
          <div class="form-group d-none" id="brand_empty">
            <label for="">Brand Name</label>
              <input type="text" name="brand" class="form-control" placeholder="Enter brand name" id="newBrand">                  
          </div>
              
        </div>

      </div>

      <div class="row product_details d-none" >
        <div class="col-md-3 px-1">
          <div class="form-group">
            <label class="font-weight-bold mb-0" for="product_id">Product ID : </label>
            <input type="text" class="form-control" name="product_id" id="product_id" value="" required="true"  readonly="true">                     
          </div> 
        </div>
        <div class="col-md-3 px-1">
          <div class="form-group">
            <label class="font-weight-bold mb-0" for="name_type">Product Variation Type: </label>
            <select name="name_type" id="name_type" class="form-control " required="true" >
              <option value="">Select Product Variation Type</option>
              <option value="name">Product Name</option>
              <option value="Model">Product Model</option>
              <option value="Size">Product Size</option>
              <option value="Capacity">Product Capacity</option>
            </select>                     
          </div> 
        </div>


        <div class="col-md-6">
          <div class="form-group">              
            <label class="font-weight-bold mb-0" for="product_name">Product Variation Name: </label>
            <input type="text" name="product_name" id="product_name" class="form-control" placeholder="Enter product name/model/size/capacity" value="<?php echo e(old('product_name')); ?>" required="true" autocomplete="off" onkeyup="product_name_checkf(value)" > 
            <?php $__currentLoopData = $errors->get('product_name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <span id="availability"></span>
          </div>
        </div>
      </div>

      <div class="row product_details d-none">
        <div class="col-md-3 px-1">
             <div class="form-group">
              <label class="font-weight-bold mb-0">Product Unit : </label>                
              <select type="text" class="form-control" name="product_unit" id="product_unit" required="true" name="" id="">
                <option value="" id="nullunit">Select Product Unit</option>
                <option value="piece">Piece</option>
                <option value="set">Set</option>
                <option value="mt.">MT</option>
                <option value="job">JOB</option>
                <option value="kg">KG</option>
                <option value="gm">GM</option>
                <option value="inches">Inches</option>
                <option value="ltr">Ltr</option>
                <option value="feet">Feet </option>
              </select>             
            </div>
        </div>


        <div class="col-md-3 px-1">
          <div class="form-group">
            <label for="sell_percentage" class="font-weight-bold mb-0">Sell Percentage % : </label>
             <input type="text" name="sell_percentage" readonly="true" id="sell_percentage" class="form-control" value="30" required="true" autocomplete="off" > 
              <?php $__currentLoopData = $errors->get('sell_percentage'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                  <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>               
          </div>
        </div>

        <div class="col-md-3 px-1">
          <div class="form-group">
            <label class="font-weight-bold mb-0">Product Reorder : </label>
            <input type="number" value="0" name="reorder" class="form-control">
          </div>
        </div>

        <div class="col-md-3 px-1">                      
          <div class="form-group">
            <label for="orginal_price" class="font-weight-bold mb-0">Unit Price : </label>
            <input type="number" name="orginal_price" id="orginal_price"  class="form-control" value="0" autocomplete="off" >                       
          </div>
        </div>

      </div>

      <div class="row product_details d-none">
        <div class="col-md-12 px-1">              
          <div class="form-group">
            <label for="exampleInputEmail1" class="font-weight-bold mb-0">Description : </label>
            <textarea class="form-control" name="description" id="description" rows="1" placeholder="Enter Product Description" required="true" ><?php echo e(old('description')); ?></textarea>
            <?php $__currentLoopData = $errors->get('description'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        </div>
      </div>
      <br>               
      

      <button type="submit" name="save" class="btn btn-sm btn-primary btn-block btn-lg product_details d-none" style="" id="register">Submit</button>
    </form>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

<script src="<?php echo e(asset('js/plugins/ckeditor/ckeditor.js')); ?>"></script>
<script type="text/javascript">

  CKEDITOR.replace('description');

 //$('#subcatshow').hide();
 $('#link').hide();
 var token = $('#token').val();
  
 /* this function for image upload */
  $(document).ready(function(){
      $('#image').on('change', function(){
        var proImage = (this).files[0];
        // alert(proImage);
        viewImages(proImage);
      })         

  });


    function viewImages(file){
        var reader = new FileReader();
        reader.onload=function(){
          $('#images').attr('src',reader.result);
        }
        reader.readAsDataURL(file);
      }
      $('#ProName').keypress(function(){
      $('#availability').fadeout();
    });

  //-----validation----------------


  /// check form validation
  $('#proInsertForm').submit(function(){
      valueCheck();
      if (valueCheck()==false) {
        swal('Fill Up Required Field');
        return false;
      }else{
        return true;
      }

  });


  $('#product_name').keyup(function(){
    $('#product_name').css('border','1px solid green');
  });
  $('#description').keyup(function(){
    $('#description').css('border','1px solid green');
  });


    /// product type on change fucntion
  $('#product_type').change(function(){
    $('#product_name').val('');
    $('#product_unit').val('');
    $('#sell_percentage').val(30);
    $('#description').val('');
    $('#proImage').val('');
    $('#availability').html('');
      $('#product_type').css('border','1px solid green');
      var id = $(this).val();
      var type = $('#typeName'+id).val();

      $('.product_details').addClass('d-none');
      $('#brand').addClass('d-none');
      $('#brand_empty').addClass('d-none');
      $('#sub_category').addClass('d-none');
      $('#sub_category_empty').addClass('d-none');

      if (type != null) {
          
          $.ajax({
              type:'post',
              url:"<?php echo e(route('product.select_category')); ?>",
              data:{
                'type':type,'type_id':id, '_token':token,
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
    $('#product_name').val('');
    $('#product_unit').val('');
    $('#sell_percentage').val(30);
    $('#description').val('');
    $('#proImage').val('');
    $('#availability').html('');
    $('#category_result').css('border','1px solid green');
      var category_id = $('#category_result').val();
      $('.product_details').addClass('d-none');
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
    $('#product_name').val('');
    $('#product_unit').val('');
    $('#sell_percentage').val(30);
    $('#description').val('');
    $('#proImage').val('');
    $('#availability').html('');

    $('#sub_cat_result').css('border','1px solid green');
      var sub_cat_id = $('#sub_cat_result').val();
      $('.product_details').addClass('d-none');
      if (sub_cat_id != null) {
          
          $.ajax({
              type:'post',
              url:"<?php echo e(route('product.product_brand_select')); ?>",
              data:{
                'sub_cat_id':sub_cat_id, '_token':token,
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
    $('#brand_result').css('border','1px solid green');
    var brand = $(this).val();
    var type_id = $('#product_type').val();
    var type = $('#typeName'+type_id).val();

    $('#product_name').val('');
    $('#product_unit').val('');
    $('#sell_percentage').val(30);
    $('#description').val('');
    $('#proImage').val('');
    $('#availability').html('');

    if (brand == '') {
      $('.product_details').addClass('d-none');
    }else{

      $.ajax({ 
          type:'post',
          url:"<?php echo e(route('product.create_id')); ?>",
          data:{
            'type':type,'type_id':type_id, '_token':token,
          },
          success:function(result){
            console.log(result);
            $('#product_id').val(result);                
            $('.product_details').removeClass('d-none');
          }
        });     

    }
  });


  /// new brand blur function
  $('#newBrand').blur(function() {    
      var type_id = $('#product_type').val();
      var type = $('#typeName'+type_id).val();
      var brand = $(this).val();
      if (brand == '') {
        $('.product_details').addClass('d-none');
      }else{
        $.ajax({ 
            type:'post',
            url:"<?php echo e(route('product.create_id')); ?>",
            data:{
              'type':type,'type_id':type_id, '_token':token,
            },
            success:function(result){
              $('#product_id').val(result);                
              $('.product_details').removeClass('d-none');
            }
          });
        }


  })




  // before form submit chekc validation
  function valueCheck() {
    var ProName = $('#product_name').val();
    var productId = $('#product_id').val();
    var productType = $('#product_type').val();
    var description = $('#description').val();
    //var supplierId = $('#supplierId').val();
    var CatagoryID = $('#category_id').val();
    var subcateId = $('#sub_cat_id').val();
    var BrandID = $('#brand_id').val();
    var error ='';

    


    if (ProName == '') {
      error += 'Fill up required fill!!!';
      $('#product_name').css('border','1px solid red');
    }

    if (productId == '') {
      error += 'Fill up required fill!!!';
      $('#product_id').css('border','1px solid red');
    }

    if (BrandID == '') {
      error += 'Fill up required fill!!!';
      $('#brand_id').css('border','1px solid red');
    }


    if (productType == '') {
      error += 'Fill up required fill!!!';
      $('#product_type').css('border','1px solid red');
    }



    if (CatagoryID == '') {
      error += 'Fill up required fill!!!';
      $('#category_id').css('border','1px solid red');
    }


    if (subcateId == '') {
      error += 'Fill up required fill!!!';
      $('#sub_cat_id').css('border','1px solid red');
    }    


    if (error != '') {
      
      return false;   
    }

  }



  /// check product name availble

  function product_name_checkf(value) {
    var ProName = value;
    var type_id = $('#product_type').val();
    var category_id = $('#category_result').val();
    var sub_cat_id = $('#sub_cat_result').val();
    var brand_id = $('#brand_result').val();
    var token = $('#token').val();
    if (ProName=='') {
      $('#register').attr("disabled", false);
      $('#availability').hide();
    }else{
      $.ajax({
        type:'post',
        url:"<?php echo e(route('product.name.check')); ?>",
        data:{
          'ProName':ProName, 'type_id':type_id, 'category_id':category_id, 'sub_cat_id':sub_cat_id, 'brand_id':brand_id, '_token':token,
        },
        success:function(success){
          
          if (success > 0 ) {
            $('#availability').show();
            $('#availability').html('<span class="text-danger">This product already taken!</span>');
            $('#register').attr("disabled", true);
          }else{
            $('#availability').hide();
            $('#availability').html('');
            $('#register').removeAttr("disabled");
          }           
        }
      });
    }
  };


  /// sell percentage function
  function sell_percentagef() {
    var percentage = $('#sell_percentage').val();
    var expre = /[A-Za-z,!,@,$,%,^,&,*,(,),_,-,+,=,<,>,?,:,",",|,\,]/;
    if (percentage.match(expre)) {
      swal('Opps!!! Invalid Input. Please Enter valid input. Example : 10');
      $('#sell_percentage').val(0);      
    }   

  }


    
</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/product/product_add.blade.php ENDPATH**/ ?>