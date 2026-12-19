

<?php $__env->startSection('title', 'Report | Stock Report'); ?>

<?php $__env->startPush('css'); ?>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Stock Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item">Home</a></li>
      <li class="breadcrumb-item active">Stock report</li>
      <li class="breadcrumb-item ">
        <a href="<?php echo e(route('report.stock_details')); ?>" target="_blank"  class="btn btn-sm btn-primary">Print</a>
      </li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
  
  <div class="table-bg mt-2 p-2 row ">
    <div class="col-md-4">
      <p class="font-weight-bold" title="<?php echo e($purchase_amount_convert); ?> bdt" >Total Purchases Amount: <span class="pl-1"><?php echo e(number_format($purchase_amount,2)); ?>BDT</span></p>      
    </div>
    <div class="col-md-4">
      <p class="font-weight-bold" title="<?php echo e($remaining_pur_amount_convert); ?> bdt" >Remaining Purchases Amount: <span class="pl-1"><?php echo e(number_format($remaining_pur_amount,2)); ?>BDT</span></p>      
    </div>
    <div class="col-md-4">
      <p class="font-weight-bold" title="<?php echo e($sold_convert); ?> bdt" >Purchases Amount(Sold): <span class="pl-1"><?php echo e(number_format($purchase_amount - $remaining_pur_amount,2)); ?>BDT</span></p>      
    </div>
  </div>


  <div class="table-bg mt-2 p-2 row">        
    <div class="col-md-3 col-sm-6 px-1">
      <div class="form-group">
        <label for="searchType" class="mb-0 font-weight-bold" >Search Type </label> 
        <select class="form-control font-weight-bold"  id="searchType" onchange="search_typef(value)" >
          <option value="product">Search By Anything</option>
          <option value="serial">Search By Product Serial</option>
          <option value="product_wise">Search By Product</option>
        </select>
      </div>
    </div> 
    <div class="col-md-2 col-sm-6 px-1">
      <div class="form-group">
        <label for="stockTypeBox" class="mb-0 font-weight-bold" >Stock Type </label> 
        <select name="stock_type" class="form-control font-weight-bold" id="stockType" >
          <option value="all">All Stock</option>
          <option value="regular">Regular Stock</option>
          <option value="investment">Investment Stock</option>
        </select> 
      </div>
    </div>   
    <div class="col-md-7 col-sm-12 pro_section px-1">
      <div class="form-group">
        <label for="" class="font-weight-bold mb-0">Search</label>
        <input type="text" class="font-weight-bold form-control search" placeholder="Search your product..." onkeyup="searchf(value)"  >
      </div>
    </div>
    <div class="col-md-7 col-sm-12 d-none searial_section">
      <div class="form-group">
        <label for="" class="font-weight-bold mb-0">Search with product serial:</label>
        <input type="text" class="font-weight-bold form-control search" placeholder="Search with product serial..." onkeyup="serial_searchf(value)"  >
      </div>
    </div>
  </div>

    
  <form action="<?php echo e(route('report.category_wise_print')); ?>" target="_blank" method="post" class="d-none" id="categoryForm" >
    <?php echo csrf_field(); ?>
    <div class="table-bg mt-2 p-2 row">        
      <div class="col-md-2 px-1">
        <div class="form-group">
          <input type="checkbox" name="type_id" value="" class="type_idBox  ml-1" id="type_idBox" onclick="type_idBoxf()"  >
          <label for="type_idBox" class="font-weight-bold mb-0">Product Type:</label>
          <select name="" id="product_type" class="form-control type_id" >
            <option value=""  >Select Product Type</option>
            <?php $__currentLoopData = $type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($data->type_id); ?>"><?php echo e($data->type_name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>       

      <div class="col-md-2 px-1">
        <div class="form-group " id="category">
          <input type="checkbox" name="category_id" value="" class="category_idBox  ml-1" id="category_idBox"  onclick="category_idBoxf()">
          <label for="category_idBox" class="font-weight-bold mb-0">Category: </label>
            <select name="" id="category_result" class="form-control category_id"  > </select>
        </div> 
      </div>

      <div class="col-md-3 px-1">         
        <div class="form-group  " id="sub_category">
          <input type="checkbox" name="sub_cat_id" value="" class="sub_cat_idBox  ml-1" id="sub_cat_idBox" onclick="sub_cat_idBoxf()"  >
          <label for="sub_cat_idBox" class="font-weight-bold mb-0">Sub Category: </label>
            <select name="" id="sub_cat_result" class="form-control sub_cat_id"  ></select>  
        </div>       
      </div>

      <div class="col-md-2 px-1">
        <div class="form-group " id="brand">
          <input type="checkbox" name="brand_id" value="" class="brand_idBox  ml-1" id="brand_idBox" onclick="brand_idBoxf()" >
          <label for="brand_idBox" class="font-weight-bold mb-0">Brand: </label>                
          <select name="" id="brand_result" class="form-control brand_id" onchange="brand_idf(value)" ></select>                 
        </div>
      </div>
      <div class="col-md-2 px-1">
        <div class="form-group " >
          <input type="checkbox" name="stock_status" value="" class="stock_statusBox  ml-1" id="stock_statusBox" onclick="stock_statusBoxf()" >
          <label for="stock_statusBox" class="font-weight-bold mb-0">Stock Status: </label>                
          <select name=""  class="form-control stock_status" onchange="stock_statusf(value)" >
            <option value="">Select Product Status</option>
            <option value="remaining">Remaing Product Qty</option>
            <option value="sold">Sold Product Qty</option>
            <option value="total">Total Product Qty</option>
          </select>                 
        </div>
      </div>
      <div class="col-md-1 px-1">
        <button type="button" class="btn-sm btn-primary searchBtn " onclick="search_catf()"  >Search</button>
        <button type="submit" class="btn-sm btn-primary searchBtn  mt-1" >Print</button>
      </div>
    </div>
  </form>
        

    
  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-bordered table-striped stockTable border-dark">
        <thead class="text-center bg-primary">
          <th class="align-middle" >Product Details</th>
          <th class="align-middle" >Purchase Qty</th>
          <th class="align-middle" >Sale Qty</th>
          <th class="align-middle" >Remaining Qty</th>
          <th class="align-middle" >Repair/Damage Qty</th>
          <th class="align-middle" >Warranty Qty</th>
          
            <th class="align-middle" >Purchase Price</th>
          
          <th class="align-middle" >Action</th>
        </thead>
        <tbody class="all_data">
          <?php $__empty_1 = true; $__currentLoopData = $productall; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> 
            <?php
               $stock = App\Model\Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                  $query->where('purchase_type', 'opening_stock')
                    ->orWhere('purchase_type', 'local')
                    ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

               $purchase = App\Model\Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                  $query->where('purchase_type', 'opening_stock')
                    ->orWhere('purchase_type', 'local')
                    ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $repair = App\Model\Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                  $query->where('purchase_type', 'repair_stock')
                    ->orWhere('purchase_type', 'damage_stock');
                })->sum('countdown_qty');
              $warranty = App\Model\Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where('purchase_type', 'warranty_stock')->sum('countdown_qty');
              $avg_price = App\Model\Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                  $query->where('purchase_type', 'opening_stock')
                    ->orWhere('purchase_type', 'local')
                    ->orWhere('purchase_type', 'foreign');
                })->avg('actual_price');
            ?>                     
            <tr>
              <td class="px-1" >
                <p style=" font-weight: bold; margin: 0">
                  <?php if( $data->category_name == 'Inverter'): ?>
                    <?php echo e($data->category_name); ?><br>
                  <?php elseif($data->product_name == $data->sub_cat_name): ?>
                    <?php echo e($data->product_name); ?>

                  <?php else: ?>
                    <?php echo e($data->sub_cat_name); ?> <br>
                  <?php endif; ?>
                </p>
                <p  style=" font-weight: bold; margin: 0">
                  Brand: <?php echo e($data->brand_name); ?>

                </p>

                <p style="font-weight: bold; margin: 0">
                  <?php if($data->name_type == 'Model'): ?>
                    Model: <?php echo e($data->product_name); ?>

                  <?php elseif($data->name_type == 'Size'): ?>
                    Size: <?php echo e($data->product_name); ?>

                  <?php elseif($data->name_type == 'Capacity'): ?>
                    Capacity: <?php echo e($data->product_name); ?>

                  <?php else: ?>
                    <?php echo e($data->product_name); ?>

                  <?php endif; ?>
                </p>
                <div class="d-block">
                  <?php echo $data->description; ?><br>
                </div>
              </td>
              <td class="text-center align-middle px-1"><?php echo e($purchase); ?> <?php echo e($data->product_unit); ?></td>
              <td class="text-center align-middle px-1"><?php echo e($purchase - $stock); ?> <?php echo e($data->product_unit); ?></td>
              <td class="text-center align-middle px-1"><?php echo e($stock); ?> <?php echo e($data->product_unit); ?></td>
              <td class="text-center align-middle px-1"><?php echo e($repair); ?> <?php echo e($data->product_unit); ?></td>
              <td class="text-center align-middle px-1"><?php echo e($warranty); ?> <?php echo e($data->product_unit); ?></td>
              <?php if(Auth::user()->user_type == "management" || Auth::user()->user_type == "accountant"): ?>
                <td class="text-center align-middle px-1"><?php echo e(number_format($avg_price,2)); ?>BDT</td>
              <?php endif; ?>
              <td class="lo text-center align-middle px-1">                
                <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" onclick="locationf('<?php echo e($data->product_id); ?>')" ></i>
                <i class="btn btn-sm btn-primary mt-1" style="padding: 2px;" onclick="serialf('<?php echo e($data->product_id); ?>')" >Serial</i>
                <?php if(Auth::user()->user_type == "management" || Auth::user()->user_type == "accountant"): ?> 
                  <i class="btn btn-sm btn-primary mt-1" style="padding: 2px;" onclick="pricef('<?php echo e($data->product_id); ?>')">Price</i>
                <?php endif; ?> 
              </td>              
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td class="font-weight-bold text-center" colspan="11"> Stock Empty!!! </td>
            </tr>
          <?php endif; ?>          
        </tbody>
      </table>
    </div>
    <div class="col-md-12">
      <span><?php echo e($productall->links()); ?></span>
    </div>
  </div> 

      
  <div class="table-bg mt-2 p-2 row ">
    <div class="col-md-12 result_show"></div>
  </div>



      
  <div class="modal fade" id="locationHouse" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
         
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalCenterTitle">Location Detail</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row bg-primary border-bottom border-white">
            <div class="col-md-4 font-weight-bold p-1">House Name</div>
            <div class="col-md-6 font-weight-bold p-1">House Address</div>
            <div class="col-md-2 font-weight-bold p-1">Qty</div>
            
          </div>

          <div id="locationHouseResult">
           
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          
        </div>
      </div>
    </div>
  
  </div>

    


      
  <div class="modal fade" id="serial_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">               
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial Detail</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-2">
              Search Serial:
            </div>
            <div class="col-md-10">
              <input type="text" value="" id="input" class="form-control" onkeyup="serial_sef(value)" >
            </div>
          </div>
          <table class="table table-hover" id="serial_table" style="font-size: 20px;">
            <thead class="text-center" >
              <th style="width: 330px" >Product</th>
              <th>Serial</th>
            </thead>
            <tbody id="serial_result"></tbody>
          </table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>          
        </div>
      </div>
    </div>  
  </div>
    


          
  <div class="modal fade" id="priceModal" tabindex="-1" role="dialog" aria-labelledby="priceModaltitle" aria-hidden="true">               
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="priceModaltitle">Product Purchase Price Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">          
          <table class="table table-hover" id="serial_table">
            <thead class="text-center bg-primary" >
              <th class="align-middle" >Product</th>
              <th class="align-middle" >Lot/Date</th>
              <th class="align-middle" >Purchase Price</th>
              <th class="align-middle" >Other Cost</th>
              <th class="align-middle" >Actual Price</th>
              <th class="align-middle" >Serial</th>
            </thead>
            <tbody class="price_result">
              
            </tbody>
          </table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>          
        </div>
      </div>
    </div>  
  </div>
    
  

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

  <script type="text/javascript" > 
    var token = $('#token').val();

      //location function
    function locationf(id) {
      var stock_type = $('#stockType').val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.product_location')); ?>",
        data:{
          'product_id': id, 'stock_type': stock_type, '_token':token,
        },
        success:function(result){
          $('#locationHouse').modal('show');
          $('#locationHouseResult').html(result);
        }
      });
    }

      ///serial show function
    function serialf(id) {
      var stock_type = $('#stockType').val();
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.product_serial')); ?>",
        data:{
          'product_id': id,  'stock_type': stock_type, '_token':token,
        },
        success:function(result){
          $('#input').val('');
          $('#serial_modal').modal('show');
          $('#serial_result').html(result);
        }
      });
    }

        // serial check function
    function serial_sef(serial) {
      if (serial == '') {
        $( ".serial_sel" ).css('background','white');
      }else{
        $( ".serial_sel" ).css('background','white');
        $( ".serial_sel:contains("+serial+")" ).css( "background", "green" );
      }
    }


          /// product type on change fucntion
    $('#product_type').change(function(){
      var id = $(this).val();
      $('.category_idBox').val('');
      $('.sub_cat_idBox').val('');
      $('.brand_idBox').val('');
      $('#category_result').html('');
      $('#sub_cat_result').html('');
      $('#brand_result').html('');
      if (id.length) {
        $.ajax({
          type:'post',
          url:"<?php echo e(route('product.select_category')); ?>",
          data:{
            'type_id':id, '_token':token,
          },
          success:function(result){
            if (result == 0) {
              var txt = '<option>Category Not found!!! </option>';
              $('#category_result').html(txt);
            }else{
              $('#category_result').html(result);
            } 
            $('#type_idBox').prop('checked',true).val(id);
          }
        });  
      } else{
        $('#type_idBox').prop('checked',false).val('');
      }
    });


      ///category on change function
    $('#category_result').change(function(){
      var category_id = $(this).val();
      var type_id = $('#product_type').val();
      $('.sub_cat_idBox').val('');
      $('.brand_idBox').val('');   
      $('#sub_cat_result').html('');
      $('#brand_result').html('');     
      if (category_id.length) {          
        $.ajax({
          type:'get',
          url:"<?php echo e(url('report/subcategory-brand-select')); ?>/"+type_id+"/"+category_id,
          success:function(result){
            var data = JSON.parse(result);
            $('#sub_cat_result').html(data.subCategories);
            $('#brand_result').html(data.brands);
          }, 
          error: function(htttp,status,error){
            console.log(status);
            console.log(error);
          }
        });
        $('#category_idBox').prop('checked',true).val(category_id);
      }else{
        $('#category_idBox').prop('checked',false).val('');
      }
    });

      // sub category change function
    $('#sub_cat_result').change(function(){
      var type_id = $('#product_type').val();
      var sub_cat_id = $(this).val();
      var category_id = $('#category_result').val();
      $('.brand_idBox').val('');
      $('#brand_result').html(''); 
      if (sub_cat_id.length) {          
        $.ajax({
          type:'post',
          url:"<?php echo e(route('product.brand_select')); ?>",
          data:{
            'type_id':type_id, 'category_id':category_id, 'sub_cat_id':sub_cat_id, '_token':token,
          },
          success:function(result){              
           
            if (result == 0) {
              var txt = '<option>Brand Not found!!! </option>'
              $('#brand').removeClass('d-none');
              $('#brand_result').html(txt);              
            }else{              
              $('#brand').removeClass('d-none');
              $('#brand_result').html(result);
            }              
          }
        });
        $('#sub_cat_idBox').prop('checked',true).val(sub_cat_id);
      }else{
        $('#sub_cat_idBox').prop('checked',false).val('');
      }
    });


       /// stock search funtion
    function search_catf() {
      var product_type = $('#product_type');
      var category_result = $('#category_result');
      if (product_type == '' || category_result == '') {
        swal("Product type or category not select");
      }else{
        var stock_type = $('#stockType').val();
        var formData = $('#categoryForm').serialize()+ '&stock_type='+stock_type;
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.stock-search-category-wise')); ?>",
          data:formData,
          success:function(result){
            $('.default').addClass('d-none');
            $('.result_show').html(result);
            $('.resultTable').removeClass('d-none');
            
          }
        });
      }    
    }




      // search function
    function searchf(product) {
      var stock_type = $('#stockType').val();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.stock-product-search')); ?>",
        data:{
          'product':product, 'stock_type': stock_type, '_token':token,
        },
        success:function(result){
          $('.default').addClass('d-none');
          $('.result_show').html(result);
          $('.resultTable').removeClass('d-none');
        }
      });
    }


      // search function
    function serial_searchf(serial) {
      var stock_type = $('#stockType').val();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.stock-product-serial-search')); ?>",
        data:{
          'serial':serial, 'stock_type': stock_type, '_token':token,
        },
        success:function(result){
          $('.default').addClass('d-none');
          $('.result_show').html(result);
          $('.resultTable').removeClass('d-none');          
        }
      });
    }


          // product purchase price function function
    function pricef(product_id) {
      var stock_type = $('#stockType').val();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.stock-product-price')); ?>",
        data:{
          'product_id':product_id,  'stock_type': stock_type, '_token':token,
        },
        success:function(result){
          $('.price_result').html(result);
          $('#priceModal').modal('show');          
        }
      });
    }


        /// product type  change  function
    // function type_idf(type_id) {
    //   if ($('.type_idBox').is(':checked')) {
    //     $('.type_idBox').val(type_id);
    //   }else{
    //     $('.type_idBox').val('');
    //   }
    // }


      ////  product type check function
    function type_idBoxf() {
      var type_id = $('.type_id').val();
      if ($('.type_idBox').is(':checked')) {
        $('.type_idBox').val(type_id);
      }else{
        $('.type_idBox').val('');
      }
    }



        /// product type  change  function
    // function category_idf(category_id) {
    //   if ($('.category_idBox').is(':checked')) {
    //     $('.category_idBox').val(category_id);
    //   }else{
    //     $('.category_idBox').val('');
    //   }
    // }


      ////  product category check function
    function category_idBoxf() {
      var category_id = $('.category_id').val();
      if ($('.category_idBox').is(':checked')) {
        $('.category_idBox').val(category_id);
      }else{
        $('.category_idBox').val('');
      }
    }


        /// product sub category  change  function
    // function sub_cat_idf(sub_cat_id) {
    //   if ($('.sub_cat_idBox').is(':checked')) {
    //     $('.sub_cat_idBox').val(sub_cat_id);
    //   }else{
    //     $('.sub_cat_idBox').val('');
    //   }
    // }


      ////  product sub category check function
    function sub_cat_idBoxf() {
      var sub_cat_id = $('.sub_cat_id').val();
      if ($('.sub_cat_idBox').is(':checked')) {
        $('.sub_cat_idBox').val(sub_cat_id);
      }else{
        $('.sub_cat_idBox').val('');
      }
    }


            /// product brand  change  function
    function brand_idf(brand_id) {
      if (brand_id.length) {
        $('.brand_idBox').prop('checked',true).val(brand_id);
      }else{
        $('.brand_idBox').prop('checked',false).val('');
      }
    }


      ////  product brand check function
    function brand_idBoxf() {
      var brand_id = $('.brand_id').val();
      if ($('.brand_idBox').is(':checked')) {
        $('.brand_idBox').val(brand_id);
      }else{
        $('.brand_idBox').val('');
      }
    }



            /// product stock status change  function
    function stock_statusf(stock_status) {
      if (stock_status.length) {
        $('.stock_statusBox').prop('checked',true).val(stock_status);
      }else{
        $('.stock_statusBox').prop('checked',false).val('');
      }
    }


      ////  product stock status function
    function stock_statusBoxf() {
      var stock_status = $('.stock_status').val();
      if ($('.stock_statusBox').is(':checked')) {
        $('.stock_statusBox').val(stock_status);
      }else{
        $('.stock_statusBox').val('');
      }
    }



      // search type funciton
    function search_typef(type) {
      if (type == 'product') {
        $('.pro_section').removeClass('d-none');
        $('.searial_section').addClass('d-none');
        $('#categoryForm').addClass('d-none');
      }else if (type == 'product_wise') {
        $('.pro_section').addClass('d-none');
        $('.searial_section').addClass('d-none');
        $('#categoryForm').removeClass('d-none');
      }else{
        $('.pro_section').addClass('d-none');
        $('.searial_section').removeClass('d-none');
        $('#categoryForm').addClass('d-none');
      }
    }


  </script>


<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/stock_report.blade.php ENDPATH**/ ?>