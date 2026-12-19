

<?php $__env->startSection('title', 'Report | Sales Report'); ?>

<?php $__env->startPush('css'); ?>
    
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
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i>Sales Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Sales report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">

  <form action="<?php echo e(route('report.product-sales-report-print')); ?>" method="post" target="_blank" id="searchForm" >
    <?php echo csrf_field(); ?>
    <div class="table-bg mt-2 p-2 row">
        <div class="col-md-3">
          <div class="from-group">
            <label for="" class="font-weight-bold" >Select Search Type:</label>
            <select name="search_type" id="search_type" onchange="search_typef(value)" class="form-control" >
              <option value="factory">Report by Factory</option>
              <option value="product">Report by Product</option>
            </select>
          </div>
        </div>

                    
        <div class="col-md-2 date_section">

          <div class="from-group">
            <input type="checkbox" name="date" value="on" class="dateBox" onclick="dateBoxf()" >
            <label class="font-weight-bold" >From:</label>
            <input type="text" class="form-control date from_date" name="from_date" value="<?php echo e(date('d-m-Y')); ?>" >
          </div>
        </div> 

        <div class="col-md-2 date_section ">
          <div class="from-group">
            <label class="font-weight-bold" >To:</label>
            <input type="text" class="form-control date to_date" name="to_date" value="<?php echo e(date('d-m-Y')); ?>" >
          </div>
        </div> 

        <div class="col-md-4 factory_section  ">
          <div class="from-group">
            <label for="" class="font-weight-bold" >Select Factory:</label>
            <select name="factory_id" class="form-control factory_id" onchange="factoryf(value)" >
              <option value="">Select Client</option>
              <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->customer_id); ?>"><?php echo e($data->company_name); ?>; (<?php echo e($data->location); ?>)</option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>
            


            
        <div class="col-md-4 d-none" id="product" > 
          <div class="form-group " >
            <input type="checkbox" name="type_id" id="type_id" class="typeBox" onclick="typeBoxf()" >
            <label for="type_id" class="font-weight-bold" >Select Product Type:</label>
            <select name="type" id="product_type" class="form-control type" onchange="typef(value)" >
              <option value=""  >Select Product Type</option>
              <?php $__currentLoopData = $type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->type_id); ?>"><?php echo e($data->type_name); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div> 

        <div class="col-md-3 d-none" id="category" >
          <div class="form-group " >
            <input type="checkbox" name="category_id" id="category_id" class="categoryBox" onclick="categoryBoxf()" >
              <label for="category_id" class="font-weight-bold">Select Category : </label>
                <select name="category" id="category_result" class="form-control category" onchange="categoryf(value)" >
              
                </select>
            </div>

                
            <div class="form-group d-none" id="category_empty">
              <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Category not found.</label>
              <br>
            </div>  

                
        </div>

        <div class="col-md-3 d-none" id="sub_category" >         
           <div class="form-group  " >
              <input type="checkbox" name="sub_cat_id" id="sub_cat_id" class="subcatBox" onclick="subcatBoxf()" >
                <label for="sub_cat_id" class="font-weight-bold">Select Subcategory : </label>
                  <select name="sub_category" id="sub_cat_result" class="form-control subcat" required="true" onchange="subcatf(value)" >

                  </select>
                
                
              <div class="form-group d-none " id="sub_category_empty">
                  <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Sub Category not found. </label>
                  <br>

              </div>                

           </div>       
        </div>

        <div class="col-md-3 d-none" id="brand" >
          <div class="form-group " >
              <input type="checkbox" name="brand_id" id="brand_id" class="brandBox" onclick="brandBoxf()" >
              <label for="brand_id" class="font-weight-bold">Select Brand : </label>
              
              <select name="brand" id="brand_result" class="form-control brand" onchange="brandf(value)" >
                <option value="">Select brand</option>
                <?php $__currentLoopData = $brand; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($data->brand_id); ?>"><?php echo e($data->brand_name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
              <?php $__currentLoopData = $errors->get('brand_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                  <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                
          </div>
        </div>
            

        <div class="col-md-1  search_btn">
          <div class="form-group mt-4">                  
            <button type="button" class="btn btn-sm btn-primary product_btn" onclick="search_catf()" >Search</button>        
            <button type="button" class="btn btn-sm btn-primary  product_btn ml-1 mt-1" onclick="printf()" >Print</button>        
          </div>
        </div>

    </div>
  </form> 



  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered " id="billTable">
        <thead class="text-center bg-primary" >                 
            <th class="align-middle" style="width: 15px;" >SL#</th>
            <th class="align-middle" >Product Details</th>
            <th class="align-middle" >Purchase Qty</th>
            <th class="align-middle" >Remaing Qty</th>
            <th class="align-middle" >Sell Qty</th>                        
            <th class="align-middle" >Purchase Amount</th>                    
            <th class="align-middle" >Sell Amount</th>                    
            <th class="align-middle" >Profit Amount</th>                    
            
          
        </thead>
        <tbody class="all_data">

          <?php $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php                         

              $total_sale = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_price');

              $purchase_amount = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('total_actual_price');
              $total_profit = $total_sale - $purchase_amount;

              $purchase_qty = App\Model\Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('qty');

              $return_qty = App\Model\Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('return_qty');

              $remaining_qty = App\Model\Purchase_details_view::where('company_id', $company_id)->where('product_id', $data->product_id)->where(function ($query) {
                    $query->where('purchase_type', 'opening_stock')
                          ->orWhere('purchase_type', 'local')
                          ->orWhere('purchase_type', 'foreign');
                })->sum('countdown_qty');

              $sell_qty = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('qty');
              $sell_return_qty = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_type','new_bill')->where('product_id', $data->product_id)->whereBetween('bill_date',[$from_date,$to_date])->sum('return_qty');

            ?>

            <tr>                      
              <td class="text-center" ><?php echo e(++$key); ?></td>
              <td>

                <p style=" font-weight: bold;">
                  <?php if($data->product_view->category_name == 'Inverter'): ?>
                        <?php echo e($data->product_view->category_name); ?><br>
                  <?php elseif($data->product_view->product_name == $data->product_view->sub_cat_name): ?>
                    <?php echo e($data->product_view->product_name); ?>

                  <?php else: ?>
                    <?php echo e($data->product_view->sub_cat_name); ?> <br>
                  <?php endif; ?>
                </p>

                <?php if(strtolower($data->product_view->brand_name) != 'any'): ?>
                  <p  style=" font-weight: bold;">
                    Brand: <?php echo e($data->product_view->brand_name); ?>

                  </p>
                <?php endif; ?>

                <p style="font-weight: bold;">
                  <?php if($data->product_view->name_type == 'Model'): ?>
                    Model: <?php echo e($data->product_view->product_name); ?>

                  <?php elseif($data->product_view->name_type == 'Size'): ?>
                    Size: <?php echo e($data->product_view->product_name); ?>

                  <?php elseif($data->product_view->name_type == 'Capacity'): ?>
                    Capacity: <?php echo e($data->product_view->product_name); ?>

                  <?php else: ?>
                    <?php echo e($data->product_view->product_name); ?>

                  <?php endif; ?>
                </p>
                <?php if($data->product_view->category_name == 'Inverter'): ?>
                  <p style="font-weight: bold;">
                    Capacity: <?php echo e($data->product_view->sub_cat_name); ?>

                  </p>
                <?php endif; ?>
              </td>
              <td><?php echo e(number_format($purchase_qty - $return_qty)); ?></td>
              <td><?php echo e(number_format($remaining_qty)); ?></td>
              <td><?php echo e(number_format($sell_qty-$sell_return_qty)); ?></td>
              <td><?php echo e(number_format($purchase_amount,2)); ?></td>
              <td><?php echo e(number_format($total_sale,2)); ?></td>
              <td><?php echo e(number_format($total_profit,2)); ?></td>
              
              

            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

          <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
          </tr>
          
        </tbody>
      </table>
      <span id="paginate"></span>
    </div>
  </div>   

  <div class="table-bg mt-2 p-2 row ">
    <div class="col-md-12 bill_result"></div>
  </div>



  

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
   <!-- Jquery DataTable Plugin Js -->
  <script src="<?php echo e(asset('/js/jquery.dataTables.min.js')); ?>"></script>
  <script src="<?php echo e(asset('/js/bootstrap-datepicker.js')); ?>"></script>
  <script>
    
    $('.date').datepicker({  

       format: 'dd-mm-yyyy'

     });
    var token = $('#token').val();

   

      /// details function
    function detailsf(bill_no) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.bill_show')); ?>",
        data:{
          'bill_no':bill_no, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#bill_detail').modal('show');
        }

      });
      
    }



    function search_typef(search_type) {
      if (search_type == '') {
        $('.search_btn').addClass('d-none');
        $('.date_section').addClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.factory_section').addClass('d-none');

        $('#product').addClass('d-none');
        $('#category').addClass('d-none');
        $('#sub_category').addClass('d-none');
        $('#brand').addClass('d-none');
        $('.product_btn').addClass('d-none');

        $('.typeBox').val('');
        $('.categoryBox').val('');
        $('.subcatBox').val('');
        $('.brandBox').val('');
        $('.factory_id').val('');
      }else if (search_type == 'factory') {
        $('.date_section').removeClass('d-none');
        $('.bill_section').removeClass('d-none');
        $('.factory_section').removeClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.product_btn').removeClass('d-none');


        $('#product').addClass('d-none');
        $('#category').addClass('d-none');
        $('#sub_category').addClass('d-none');
        $('#brand').addClass('d-none');

        $('.typeBox').val('');
        $('.categoryBox').val('');
        $('.subcatBox').val('');
        $('.brandBox').val('');
        $('.factory_id').val('');

      }else if(search_type == 'product'){
        $('.date_section').removeClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.factory_section').addClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.product_btn').removeClass('d-none');

        $('#product').removeClass('d-none');
        $('#category').removeClass('d-none');
        $('#sub_category').removeClass('d-none');
        $('#brand').removeClass('d-none');

        $('.typeBox').val('');
        $('.categoryBox').val('');
        $('.subcatBox').val('');
        $('.brandBox').val('');
        $('.factory_id').val('');

      }else{
        $('.date_section').addClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.factory_section').addClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.product_btn').addClass('d-none');

        $('#product').addClass('d-none');
        $('#category').addClass('d-none');
        $('#sub_category').addClass('d-none');
        $('#brand').addClass('d-none');

        $('.typeBox').val('');
        $('.categoryBox').val('');
        $('.subcatBox').val('');
        $('.brandBox').val('');
        $('.factory_id').val('');

      }
    }


        /// product type on change fucntion
    $('#product_type').change(function(){
      var id = $(this).val();
        $.ajax({
            type:'post',
            url:"<?php echo e(route('product.select_category')); ?>",
            data:{
              'type_id':id, '_token':token,
            },
            success:function(result){
              if (result == 0) {
                $('#category').removeClass('d-none');
              }else{                
                $('#category').removeClass('d-none');
                $('#category_result').html(result);
              }                
              
            }
          });      
    });


        ///category on change function
    $('#category_result').change(function(){
        var category_id = $('#category_result').val();
        if (category_id != null) {          
            $.ajax({
                type:'post',
                url:"<?php echo e(route('product.sub_category_select')); ?>",
                data:{
                  'category_id':category_id, '_token':token,
                },
                success:function(result){
                  if (result == 0) {
                    $('#sub_category').removeClass('d-none');                 

                  }else{                  
                    $('#sub_category').removeClass('d-none');
                    $('#sub_cat_result').html(result);
                  }
                }
              });
        }else{                
          
        }
    });


    $('#sub_cat_result').change(function(){
      $('#sub_cat_result').css('border','1px solid green');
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
                    var txt = '<option>Brand Not Found!!1</option>'
                    $('#brand').removeClass('d-none');
                    $('#brand_result').html(txt);
                  }else{
                    $('#brand').removeClass('d-none');
                    $('#brand_result').html(result);
                  }
                }
              });
        }else{          

        }
    });


      /// stock search funtion
    function search_catf() {
      var data = $('#searchForm').serialize();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.sales-report-search')); ?>",
        data:data,
        success:function(result){
          $('.bill_result').html(result);
          $('.default').addClass('d-none');
          $('#resultTable').DataTable();
          console.log(result);
        }
      });
    }


      /// stock search funtion
    function printf() {
      $('#searchForm').submit();
    }
    


    /// product type function
    function typef(type) {
      if ($('.typeBox').is(':checked')) {
        $('.typeBox').val(type);
      }else{
        $('.typeBox').val('');
      }
    }


    function typeBoxf() {
      var type = $('.type').val();
      if ($('.typeBox').is(':checked')) {
        $('.typeBox').val(type);
      }else{
        $('.typeBox').val('');
      }
    }


        /// product category function
    function categoryf(category) {
      if ($('.categoryBox').is(':checked')) {
        $('.categoryBox').val(category);
      }else{
        $('.categoryBox').val('');
      }
    }


    function categoryBoxf() {
      var category = $('.category').val();
      if ($('.categoryBox').is(':checked')) {
        $('.categoryBox').val(category);
      }else{
        $('.categoryBox').val('');
      }
    }


            /// product sub category function
    function subcatf(subcat) {
      if ($('.subcatBox').is(':checked')) {
        $('.subcatBox').val(subcat);
      }else{
        $('.subcatBox').val('');
      }
    }


    function subcatBoxf() {
      var subcat = $('.subcat').val();
      if ($('.subcatBox').is(':checked')) {
        $('.subcatBox').val(subcat);
      }else{
        $('.subcatBox').val('');
      }
    }


            /// product sub category function
    function brandf(brand) {
      if ($('.brandBox').is(':checked')) {
        $('.brandBox').val(brand);
      }else{
        $('.brandBox').val('');
      }
    }


    function brandBoxf() {
      var brand = $('.brand').val();
      if ($('.brandBox').is(':checked')) {
        $('.brandBox').val(brand);
      }else{
        $('.brandBox').val('');
      }
    }




    /// bill type function
    function factoryf(factory_id) {
      if ($('.factoryBox').is(':checked')) {
        $('.factoryBox').val(factory_id);
      }else{
        $('.factoryBox').val('');
      }
    }

    function dateBoxf() {
      if ($('.dateBox').is(':checked')) {
        var from_date = $('.from_date').val();
        $('.dateBox').val(from_date);
      }else{
        $('.dateBox').val('');
      }
    }






  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/sales_report.blade.php ENDPATH**/ ?>