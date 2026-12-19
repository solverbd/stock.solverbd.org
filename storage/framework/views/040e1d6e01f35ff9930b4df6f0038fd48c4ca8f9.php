

<?php $__env->startSection('title','Edit Products'); ?>

<?php $__env->startPush('css'); ?>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-product-hunt"></i> Edit Product</h1>
      <p>Edit Product</p>
    </div>
    <ul class="app-breadcrumb breadcrumb side">
      <li class="breadcrumb-item"><a href="<?php echo e(url('/')); ?>"><i class="fa fa-home fa-lg"></i></a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('product.all')); ?>">Products</a></li>
      <li class="breadcrumb-item active">Edit Product</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <input type="hidden" name="" id="token" value="<?php echo e(@csrf_token()); ?>">
  <div class="row content-background  py-2">
    <form action="<?php echo e(route('product.update')); ?>" id="proInsertForm" class="col-md-12" method="POST"  enctype="multipart/form-data" >
      <?php echo e(csrf_field()); ?>

      <div class="row">
        <div class="col-md-3 px-1">
          <div class="form-group">
            <label for="product_type" class="font-weight-bold mb-0">Product Type : </label>
            <select name="type_id" id="product_type" class="form-control" required="true" >
              <option value="">Select Product Type  </option>                          
               <?php $__currentLoopData = $product_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($type->type_id); ?>" <?php echo e($type->type_id == $product->type_id ? 'selected' : ''); ?> ><?php echo e($type->type_name); ?></option>            
               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
              <?php $__currentLoopData = $product_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" value="<?php echo e($type->type_name); ?>" id="typeName<?php echo e($type->type_id); ?>">       
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

              <?php $__currentLoopData = $errors->get('type_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        </div>

        <div class="col-md-3 px-1">
          <div class="form-group " id="category">
            <label for="category_result" class="font-weight-bold mb-0">Category : </label>
              <select name="category_id" id="category_result" class="form-control" required="true" >
                <option value="">Select Product Category  </option>                          
                   <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($cat->category_id); ?>" <?php echo e($cat->category_id == $product->category_id ? 'selected' : ''); ?> ><?php echo e($cat->category_name); ?></option>        
                   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
          <div class="form-group  " id="sub_category">
            <label for="sub_cat_result" class="font-weight-bold mb-0">Sub Category : </label>
              <select name="sub_cat_id" id="sub_cat_result" class="form-control" required="true" >
                  <option value="">Select Product Sub Category  </option>                          
                   <?php $__currentLoopData = $sub_categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($category->sub_cat_id); ?>" <?php echo e($category->sub_cat_id == $product->sub_cat_id ? 'selected' : ''); ?> ><?php echo e($category->sub_cat_name); ?></option>                                  
                   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
          <div class="form-group " id="brand">
            <label for="brand_result" class="font-weight-bold mb-0">Brand : </label>
            <select name="brand_id" id="brand_result" class="form-control" required="true" >
              <option value="" class="brandSelect">Select Product Brand  </option>
               <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option class="allbrand" value="<?php echo e($brand->brand_id); ?>" <?php echo e($brand->brand_id == $product->brand_id ? 'selected' : ''); ?> ><?php echo e($brand->brand_name); ?></option>
               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
      

      
      <div class="row product_details " >
        <div class="col-md-3 px-1">
          <div class="form-group">
            <label for="product_id" class="font-weight-bold mb-0">Product ID : </label>
            <input type="text" class="form-control" name="product_id" id="product_id" value="<?php echo e($product->product_id); ?>" required="true"  readonly="true">                     
          </div> 
        </div>

        <div class="col-md-3 px-1">
          <div class="form-group">
            <label class="font-weight-bold mb-0" for="name_type">Product Variation Type: </label>
            <select name="name_type" id="name_type" class="form-control " required="true" >
              <option value="">Select Product Variation Type</option>
              <option value="name" <?php echo e($product->name_type == 'name' ? 'selected': ''); ?> >Product Name</option>
              <option value="Model" <?php echo e($product->name_type == 'Model' ? 'selected': ''); ?> >Product Model</option>
              <option value="Size" <?php echo e($product->name_type == 'Size' ? 'selected': ''); ?> >Product Size</option>
              <option value="Capacity" <?php echo e($product->name_type == 'Capacity' ? 'selected': ''); ?>  >Product Capacity</option>
            </select>                     
          </div> 
        </div>

        <div class="col-md-6 px-1">
          <div class="form-group"> 
            <label class="font-weight-bold mb-0" for="product_name">Product Variation Name: </label>
            <input type="text" name="product_name" id="product_name" class="form-control" placeholder="Enter product name/model/size/capacity" value="<?php echo e($product->product_name); ?>" required="true" autocomplete="off"> 
            <?php $__currentLoopData = $errors->get('product_name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
              <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <span id="availability"></span>
          </div> 
        </div>

      </div>

      <div class="row product_details ">
        <div class="col-md-3 px-1">
          <div class="form-group">
            <label for="product_unit" class="font-weight-bold mb-0">Product Unit : </label>
            <select type="text" class="form-control" name="product_unit" id="product_unit" required="true" name="" id="">
              <option value="" id="nullunit">Select Product Unit</option>
              <option value="piece" <?php echo e($product->product_unit == 'piece' ? 'selected':''); ?> >Piece</option>
              <option value="set" <?php echo e($product->product_unit == 'set' ? 'selected':''); ?> >Set</option>
              <option value="mt." <?php echo e($product->product_unit == 'mt.' ? 'selected':''); ?> >MT</option>
              <option value="job" <?php echo e($product->product_unit == 'job' ? 'selected':''); ?> >JOB</option>
              <option value="kg" <?php echo e($product->product_unit == 'kg' ? 'selected':''); ?> >KG</option>
              <option value="gm" <?php echo e($product->product_unit == 'gm' ? 'selected':''); ?> >GM</option>
              <option value="Ltr" <?php echo e($product->product_unit == 'Ltr' ? 'selected':''); ?> >Ltr</option>
              <option value="inches" <?php echo e($product->product_unit == 'inches' ? 'selected':''); ?> >Inches</option>
              <option value="feet" <?php echo e($product->product_unit == 'feet' ? 'selected':''); ?> >Feet</option>
            </select>                     
          </div>
        </div>

        <div class="col-md-3 px-1">
          <div class="form-group">
            <label for="sell_percentage" class="font-weight-bold mb-0">Sell Percentage % : </label>
             <input type="text" name="sell_percentage" readonly="true" id="sell_percentage"  class="form-control" value="<?php echo e($product->sell_percentage); ?>"  required="true" autocomplete="off" > 
              <?php $__currentLoopData = $errors->get('sell_percentage'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        </div>

        <div class="col-md-3 px-1">
          <div class="form-group">
            <label class="font-weight-bold mb-0">Product Reorder : </label>
            <input type="number" name="reorder" value="<?php echo e($product->reorder); ?>" class="form-control">
          </div>
        </div>

        <div class="col-md-3 px-1">                     
          <div class="form-group">
            <label for="orginal_price" class="font-weight-bold mb-0">Unit Price : </label>
            <input type="number" name="orginal_price" id="orginal_price"  class="form-control" value="<?php echo e($product->orginal_price); ?>" autocomplete="off" > 
          </div>
        </div>
      </div>

      <div class="row product_details">
        <div class="col-md-12 px-1">
          <div class="form-group">
            <label for="exampleInputEmail1" class="font-weight-bold mb-0">Description</label>
            <textarea class="form-control" name="description" id="description" rows="3" placeholder="Enter Product Description" required="true" ><?php echo e($product->description); ?></textarea>
            <?php $__currentLoopData = $errors->get('description'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        </div>
      </div>

      <br>  
      <button type="submit" name="save" class="btn btn-sm btn-primary btn-block btn-lg product_details" style="" id="register">Update</button>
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
      $('#product_type').css('border','1px solid green');
      var id = $(this).val();
      var type = $('#typeName'+id).val();

    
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

    $('#category_result').css('border','1px solid green');
      var category_id = $('#category_result').val();
       $('.allbrand').addClass('d-none');
       $('.allbrand').removeAttr('selected');
      // $('#brand').addClass('d-none');
      // $('#brand_empty').addClass('d-none');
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
    

    $('#sub_cat_result').css('border','1px solid green');
      var sub_cat_id = $('#sub_cat_result').val();
      // $('.product_details').addClass('d-none');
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




  // before form submit chekc validation
  function valueCheck() {
    var ProName = $('#product_name').val();
    var productId = $('#product_id').val();
    var productType = $('#product_type').val();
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





  /// sell percentage function
  function sell_percentagef() {
    var percentage = $('#sell_percentage').val();
    var expre = /[A-Za-z]/;
    if (percentage.match(expre)) {

      swal('Opps!!! Invalid Input. Please Enter valid input. Example : 10');
      $('#sell_percentage').val(0);
      
    }
    

  }


    
</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/product/product_edit.blade.php ENDPATH**/ ?>