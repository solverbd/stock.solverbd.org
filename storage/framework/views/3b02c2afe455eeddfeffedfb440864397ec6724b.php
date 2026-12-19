

<?php $__env->startSection('title', 'Report | Sales Return Report'); ?>

<?php $__env->startPush('css'); ?>
  <!-- JQuery DataTable Css -->
  <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Sales Return Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Sales Return report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
    <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">

    <form action="" method="post" id="searchForm" >
      <?php echo csrf_field(); ?>
      <div class="table-bg mt-2 p-2 row ">
          <div class="col-md-3">
            <div class="from-group">
              <label for="" class="font-weight-bold" >Select Search Type:</label>
              <select name="search_type" id="search_type" onchange="search_typef(value)" class="form-control" >
                <option value="factory">Search by Factory</option>
                <option value="product">Search by Product</option>
                <option value="serial">Search by Product Serial</option>
              </select>
            </div>
          </div>

              
          <div class="col-md-2 date_section ">
            <div class="from-group">
              <input type="checkbox" name="date" value="<?php echo e(date('d-m-Y')); ?>" class="check_date form-check-input ml-1"  id="check_date" checked="true"  >
              <label class="font-weight-bold  form-check-label ml-4" >From:</label>
              <input type="text" class="form-control date from_date" name="from_date" value="<?php echo e(date('d-m-Y')); ?>" >
            </div>
          </div> 

          <div class="col-md-2 date_section ">
            <div class="from-group">
              <label class="font-weight-bold" >To:</label>
              <input type="text" class="form-control date to_date" name="to_date" value="<?php echo e(date('d-m-Y')); ?>" >
            </div>
          </div> 

          

          <div class="col-md-4 factory_section ">
            <div class="from-group">
              <input type="checkbox" name="factory_id" class="factoryBox" onclick="factoryBoxf()" >
              <label for="" class="font-weight-bold" >Select Factory:</label>
              <select name="factory" class="form-control factory" onchange="factoryf(value)" >
                <option value="">Select Client</option>
                <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($data->customer_id); ?>"><?php echo e($data->company_name); ?>; (<?php echo e($data->location); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div>
              


              
          <div class="col-md-3 d-none" id="product" > 
            <div class="form-group " >
              <label for="product_type" class="font-weight-bold" >Select Product Type:</label>
              <select name="type_id" id="product_type" class="form-control type" >
                <option value=""  >Select Product Type</option>
                <?php $__currentLoopData = $type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($data->type_id); ?>"><?php echo e($data->type_name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
            </div>
          </div> 

          <div class="col-md-3 d-none" id="category" >
            <div class="form-group " >
                <label for="category_result" class="font-weight-bold">Select Category : </label>
                  <select name="category_id" id="category_result" class="form-control" >
                
                  </select>
              </div>

                  
              <div class="form-group d-none" id="category_empty">
                <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Category not found. </label>
                <br>
              </div>  

                  
          </div>

          <div class="col-md-3 d-none" id="sub_category" >         
             <div class="form-group  " >
                  <label for="sub_cat_result" class="font-weight-bold">Select Subcategory : </label>
                    <select name="sub_cat_id" id="sub_cat_result" class="form-control" required="true" >

                    </select>
                  
                  
                <div class="form-group d-none " id="sub_category_empty">
                    <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Sub Category not found. </label>
                    <br>

                </div>                

             </div>       
          </div>

          <div class="col-md-3 d-none" id="brand" >
            <div class="form-group " >
                <label class="font-weight-bold">Select Brand : </label>
                
                <select name="brand_id" id="brand_result" class="form-control" >

                </select>
                <?php $__currentLoopData = $errors->get('brand_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $massage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                    <span id="laraval" class="bg-info"><?php echo e($massage); ?></span> 
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  
            </div>
          </div>
              



              
          <div class="col-md-6 d-none serial_section">
            <div class="form-group">
              <label for="" class="font-weight-bold">Enter Product Serial: </label>
              <input type="text" name="product_serial" class="form-control product_serial" >
            </div>
          </div>
              


          <div class="col-md-1 search_btn">
            <div class="form-group mt-4">
              <button type="button" class="btn btn-sm btn-primary otherBtn" onclick="searchf()" >Search</button>        
              <button type="button" class="btn btn-sm btn-primary d-none product_btn" onclick="search_catf()" >Search</button>        
            </div>
          </div>       
      

      </div>
    </form> 

    <div class="table-bg mt-2 p-2 row default">
      <div class="col-md-12">
        <table class="table table-hover table-striped table-bordered " id="sales_return">
          <thead class="text-center bg-primary" >             
            <th>SL#</th>
            <th>Return Date</th>
            <th>Factory</th>
            <th>Bill No</th>                  
            <th>Actions</th>  
          </thead>
          <tbody class="all_data">
            <?php $__currentLoopData = $return; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td><?php echo e(++$key); ?></td>
              <td><?php echo e($data->created_at->format('F d, Y')); ?></td>
              <td><?php echo e($data->master->factory->company_name); ?></td>
              <td><?php echo e($data->bill_no); ?></td>
              <td>
                <input type="hidden" class="factory<?php echo e($data->bill_no); ?>" value="<?php echo e($data->master->customer_id); ?>">
                <span class="btn btn-sm btn-primary p-1" onclick="detailsf('<?php echo e($data->bill_no); ?>')" >Details</span>
              </td>
            </tr>
              
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
           
            
          </tbody>
        </table>
      </div>
    </div>   

    <div class="table-bg mt-2 p-2 row d-none result_area">
      <div class="col-md-12 search_result"></div>
    </div>




        
    <div class="modal fade" id="return_detail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
           
      <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalCenterTitle">Sales Return Details</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row result">
            </div>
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

    $('#sales_return').DataTable({
      paging: false,
    });

    var token = $('#token').val();

    $('.date').datepicker({  

       format: 'dd-mm-yyyy'

     });

    /// details function
    function detailsf(bill_no) {
      var factory_id = $('.factory'+bill_no).val();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.sales_return_details')); ?>",
        data:{
          'bill_no':bill_no,'factory_id':factory_id, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#return_detail').modal('show');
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

        $('.serial_section').addClass('d-none');



      }else if (search_type == 'factory') {
        $('.date_section').removeClass('d-none');
        $('.bill_section').removeClass('d-none');
        $('.factory_section').removeClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.otherBtn').removeClass('d-none');
        $('.product_btn').addClass('d-none');


        $('#product').addClass('d-none');
        $('#category').addClass('d-none');
        $('#sub_category').addClass('d-none');
        $('#brand').addClass('d-none');

        $('.serial_section').addClass('d-none');

      }else if(search_type == 'product'){
        $('.date_section').addClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.factory_section').addClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.otherBtn').addClass('d-none');
        $('.product_btn').removeClass('d-none');

        $('#product').removeClass('d-none');
        // $('#category').removeClass('d-none');
        // $('#sub_category').removeClass('d-none');
        // $('#brand').removeClass('d-none');

        $('.serial_section').addClass('d-none');


      }else if(search_type == 'serial'){
        $('.date_section').addClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.factory_section').addClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.otherBtn').removeClass('d-none');
        $('.product_btn').addClass('d-none');

        $('#product').addClass('d-none');
        $('#category').addClass('d-none');
        $('#sub_category').addClass('d-none');
        $('#brand').addClass('d-none');

        $('.serial_section').removeClass('d-none');

      }else{
        $('.date_section').addClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.factory_section').addClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.otherBtn').removeClass('d-none');
        $('.product_btn').addClass('d-none');

        $('#product').addClass('d-none');
        $('#category').addClass('d-none');
        $('#sub_category').addClass('d-none');
        $('#brand').addClass('d-none');

        $('.serial_section').addClass('d-none');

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
                $('#category').addClass('d-none');
                $('#category_empty').removeClass('d-none');

              }else{
                $('#category_empty').addClass('d-none');
                $('#category').removeClass('d-none');
                $('#category_result').html(result);
              }                
              
            }
          });      
    });


        ///category on change function
    $('#category_result').change(function(){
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
          $('.searchBtn').addClass('d-none');
        }
    });


    $('#sub_cat_result').change(function(){
      $('#sub_cat_result').css('border','1px solid green');
        var type_id = $('#product_type').val();
        var sub_cat_id = $('#sub_cat_result').val();
        var category_id = $('#category_result').val();
        $('.product_details').addClass('d-none');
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
                    $('.searchBtn').addClass('d-none');
                  }else{
                    $('#brand_empty').addClass('d-none');
                    $('#brand').removeClass('d-none');
                    $('#brand_result').html(result);
                    $('.searchBtn').removeClass('d-none');
                  }
                  
                }
              });
        }else{
          
          $('#brand').addClass('d-none');
          $('#brand_empty').addClass('d-none');
        }
    });


      /// stock search funtion
    function search_catf() {
      var product_type = $('#product_type').val();
      var category_result = $('#category_result').val();
      var sub_cat_result = $('#sub_cat_result').val();
      var brand_result = $('#brand_result').val();
      if (product_type == '' || category_result == '' || sub_cat_result == '' || brand_result == '') {
          swal("Product type or category or sub category or brand not select");
      }else{
        var data = $('#searchForm').serialize();
         $.ajax({
            type:"post",
            url:"<?php echo e(route('report.sales_return_product_search')); ?>",
            data:data,
            success:function(result){
              $('.result_area').removeClass('d-none');
              $('.search_result').html(result);
              $('.default').addClass('d-none');
              $('#searchTable').DataTable({
                paging: false,
              });
             
            }
         });
      }
      
    }


      // bill search with product serial
    function searchf(serial) {
      var search_type = $('#search_type').val();
      if (search_type == 'serial') {
        var serial = $('.product_serial').val();
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.sales_return_product_serial')); ?>",
          data:{
            'product_sl':serial, '_token':token,
          },
          success:function(result){
            $('.result_area').removeClass('d-none');
              $('.search_result').html(result);

            $('.default').addClass('d-none');
            $('#searchTable').DataTable({
              paging: false,
            });
            
          }
        });
      }else{
        var data = $('#searchForm').serialize();
         $.ajax({
            type:"post",
            url:"<?php echo e(route('report.sales_return_factory_search')); ?>",
            data:data,
            success:function(result){
              $('.result_area').removeClass('d-none');
              $('.search_result').html(result);

              $('.default').addClass('d-none');
              $('#searchTable').DataTable({
                paging: false,
              });
              
            }
         });
      }    
      
  }



    /// bill type function
    function bill_typef(bill_type) {
      if ($('.bill_typeBox').is(':checked')) {
        $('.bill_typeBox').val(bill_type);
      }else{
        $('.bill_typeBox').val('');
      }
    }



    function bill_typeBoxf() {
      var bill_type = $('.bill_type').val();
      if ($('.bill_typeBox').is(':checked')) {
        $('.bill_typeBox').val(bill_type);
      }else{
        $('.bill_typeBox').val('');
        $('.bill_type').val('');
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



    function factoryBoxf() {
      var factory_id = $('.factory').val();
      if ($('.factoryBox').is(':checked')) {
        $('.factoryBox').val(factory_id);
      }else{
        $('.factoryBox').val('');
        $('.factory').val('');
      }
    }



    $(".check_date").change(function(){
      if ($('.check_date').is(':checked')) {
        var datee = $('.from_date').val();
        $('.check_date').val(datee);
      }else{
        $('.check_date').val('');
        $('.check_date').val('');
      }
    });



  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/sales_return_report.blade.php ENDPATH**/ ?>