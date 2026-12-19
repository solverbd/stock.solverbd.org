

<?php $__env->startSection('title', 'Report | Workshop Challan Report'); ?>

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
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i>Workshop Challan Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Workshop Challan report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
  <form action="" method="post" id="searchForm" >
    <?php echo csrf_field(); ?>
    <div class="table-bg mt-2 p-2 row">
        <div class="col-md-3">
          <div class="from-group">
            <label for="" class="font-weight-bold" >Select Search Type:</label>
            <select name="search_type" id="search_type" onchange="search_typef(value)" class="form-control" >
              <option value="supplier">Search by supplier</option>
              <option value="product">Search by Product</option>
              <option value="serial">Search by Product Serial</option>
            </select>
          </div>
        </div>

            
        <div class="col-md-2 date_section ">
          <div class="from-group">
            <input type="checkbox" name="date" value="01-<?php echo e(date('m-Y')); ?>" class="check_date  ml-1" id="check_date" checked="true"  >
            <label for="" class="font-weight-bold  ml-2">From:</label>
            <input type="text" class="form-control date from_date" name="from_date" value="01-<?php echo e(date('m-Y')); ?>" >
          </div>
        </div> 

        <div class="col-md-2 date_section ">
          <div class="from-group">
            <label class="font-weight-bold" >To:</label>
            <input type="text" class="form-control date to_date" name="to_date" value="<?php echo e(date('d-m-Y')); ?>" >
          </div>
        </div> 

        <div class="col-md-4 supplier_section ">
          <div class="from-group">
            <input type="checkbox" name="supplier_id" class="supplierBox" onclick="supplierBoxf()" >
            <label for="" class="font-weight-bold" >Select supplier:</label>
            <select name="supplier" class="form-control supplier" onchange="supplierf(value)" >
              <option value="">Select Client</option>
              <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->supplier_id); ?>"><?php echo e($data->company_name); ?>; (<?php echo e($data->address); ?>)</option>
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
            


        <div class="col-md-1  search_btn">
          <div class="form-group mt-4">
            <button type="button" class="btn btn-sm btn-primary otherBtn" onclick="searchf()" >Search</button>        
            <button type="button" class="btn btn-sm btn-primary d-none product_btn" onclick="search_catf()" >Search</button>        
          </div>
        </div>      
    

    </div>
  </form> 



  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered text-center" id="billTable">
        <thead class="bg-primary" >                   
          <th>SL#</th>
          <th>Challan No</th>
          <th>Challan Date</th>
          <th>Workshop</th>                   
          <th>Status</th>                   
          <th>Action</th>  
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $challan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>          
            <tr>              
              <td><?php echo e($key+1); ?></td>
              <td><?php echo e($data->workshop_challan_no); ?></td>
              <td><?php echo e($data->created_at->format('F d, Y')); ?></td>
              <td><?php echo e($data->supplier->company_name); ?></td>
              <td>
                <?php if(isset($data->checked_by)): ?>
                  <span class="bg-primary mb-1 mr-1 text-white" >Authorized</span>
                <?php else: ?>
                  <span class="bg-danger mb-1 mr-1 text-white" >Pending</span>
                <?php endif; ?>

                <?php if($data->edit_status == 'open'): ?>
                  <span class="bg-primary text-white" >Unlock</span>
                <?php else: ?>
                  <span class="bg-danger text-white" >Locked</span>
                <?php endif; ?>
              </td>
              <td>
                <button class="btn btn-sm btn-primary mt-1" onclick="challan_printf(id)" id="<?php echo e($data->workshop_challan_no); ?>"  >Print</button>
                <button class="btn btn-sm btn-primary mt-1" onclick="detailsf(id)" id="<?php echo e($data->workshop_challan_no); ?>"   >Details</button>

                <?php if( (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'management') && $data->edit_status == 'locked'): ?>
                  <button class="btn-primary  btn btn-sm mt-1" title="Unlock the quotation" onclick="unlockf('<?php echo e($data->workshop_challan_no); ?>')" >Unlock</button>
                <?php endif; ?>

                <?php if(isset($data->checked_by) && (Auth::user()->user_type == 'manager' || Auth::user()->user_type == 'management')  && $data->edit_status == 'open'): ?>
                  <button class="btn-primary btn btn-sm mt-1" title="Lock the quotation" onclick="lockf('<?php echo e($data->workshop_challan_no); ?>')" >Lock</button>
                <?php endif; ?>

                <a href="<?php echo e(route('workshop-challan.product-receive',$data->workshop_challan_no)); ?>" class="btn-primary btn btn-sm mt-1" title="Product Receive"  >Receive</a>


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



        
  <div class="modal fade" id="challan_detail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">         
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalCenterTitle">Challan Detail</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="result">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          
        </div>
      </div>
    </div>
  
  </div>
      



        
  <div class="modal fade" id="receiveModal" tabindex="-1" role="dialog" aria-labelledby="receivemodalTitle" aria-hidden="true">         
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="receivemodalTitle">Product Receive From Workshop</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
          <form action="">
            <?php echo csrf_field(); ?>
            <div class="modal-body">
              <table class="table table-hover table-striped" >
                <thead>
                    <th>SL#</th>
                    <th>Product</th>
                    <th>Total Qty</th>
                    <th>Total Received Qty</th>
                    <th>Receive Qty</th>
                </thead>
                <tbody class="receive_result">
                  
                </tbody>
              </table>               
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>              
              <button type="submit" class="btn btn-primary" >Submit</button>              
            </div>
        </form> 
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

    function challan_printf(workshop_challan_no) {      
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.workshop-challan-check')); ?>",
        data:{
          'workshop_challan_no':workshop_challan_no, '_token':token,
        },
        success:function(result){
          if (result == 2) {
            swal({
              title: "This challan is not authorized!!!!!"
            });
          }else if(result == 1){            
            window.open("workshop-challan-print/"+workshop_challan_no);
          }else{
            swal({
              title: "Already 3 time printing!!!!!"
            });
          }
        },
        
      });
    }


    /// details function
    function detailsf(workshop_challan_no) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.workshop-challan-details')); ?>",
        data:{
          'workshop_challan_no':workshop_challan_no, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#challan_detail').modal('show');
        }

      });
      
    }




    function search_typef(search_type) {
      if (search_type == '') {
        $('.search_btn').addClass('d-none');
        $('.date_section').addClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.supplier_section').addClass('d-none');

        $('#product').addClass('d-none');
        $('#category').addClass('d-none');
        $('#sub_category').addClass('d-none');
        $('#brand').addClass('d-none');

        $('.serial_section').addClass('d-none');



      }else if (search_type == 'supplier') {
        $('.date_section').removeClass('d-none');
        $('.bill_section').removeClass('d-none');
        $('.supplier_section').removeClass('d-none');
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
        $('.supplier_section').addClass('d-none');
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
        $('.supplier_section').addClass('d-none');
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
        $('.supplier_section').addClass('d-none');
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
                    var txt = '<option>Brand Not Found!!!</option>'
                    $('#brand').removeClass('d-none');
                    $('#brand_result').html(txt);
                    
                  }else{
                    
                    $('#brand').removeClass('d-none');
                    $('#brand_result').html(result);
                    
                  }
                  
                }
              });
        }else{
          
          $('#brand').addClass('d-none');
          
        }
    });


      /// stock search funtion
    function search_catf() {
      var product_type = $('#product_type');
      var category_result = $('#category_result');
      var sub_cat_result = $('#sub_cat_result');
      var brand_result = $('#brand_result');
      if (product_type == '' || category_result == '' || sub_cat_result == '' || brand_result == '') {
          swal("Product type or category not select");
      }else{
        var data = $('#searchForm').serialize();
         $.ajax({
            type:"post",
            url:"<?php echo e(route('report.workshop-challan-product-search')); ?>",
            data:data,
            success:function(result){
              $('.bill_result').html(result);
              $('.resultTable').DataTable({
                paging: false,
              });
              $('.default').addClass('d-none');
              $('#searchTable').DataTable({
                paging: false,
              });
              // console.log(result);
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
          url:"<?php echo e(route('report.workshop-challan-product-serial')); ?>",
          data:{
            'product_sl':serial, '_token':token,
          },
          success:function(result){
            $('.bill_result').html(result);
            $('.resultTable').DataTable({
              paging: false,
            });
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
            url:"<?php echo e(route('report.workshop-challan-supplier')); ?>",
            data:data,
            success:function(result){
              $('.bill_result').html(result);
              $('.resultTable').DataTable({
                paging: false,
              });
              $('.default').addClass('d-none');
              $('#searchTable').DataTable({
                paging: false,
              });
            }
         });
      }     
    }



    /// bill type function
    function supplierf(supplier_id) {
      if ($('.supplierBox').is(':checked')) {
        $('.supplierBox').val(supplier_id);
      }else{
        $('.supplierBox').val('');
      }
    }


    function supplierBoxf() {
      var supplier_id = $('.supplier').val();
      if ($('.supplierBox').is(':checked')) {
        $('.supplierBox').val(supplier_id);
      }else{
        $('.supplierBox').val('');
        $('.supplier').val('');
      }
    }


        // date check function
    $(".check_date").change(function(){
      if ($('.check_date').is(':checked')) {
        var datee = $('.from_date').val();
        $('.check_date').val(datee);
      }else{
        $('.check_date').val('');
        $('.check_date').val('');
      }
    });




            // workshop challan unlock function
    function unlockf(workshop_challan_no) {
      var con = confirm('Are you sure, you want to unlock the challan?');
      if(con == true){
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.workshop-challan-unlock')); ?>",
          data:{
            'workshop_challan_no':workshop_challan_no, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal('Challan unlocked successfully :)');
              location.reload();
            }
          }
        });
      }
      
    }



        // workshop challan lock function
    function lockf(workshop_challan_no) {
      var con = confirm('Are you sure, you want to Lock the challan?');
      if(con == true){
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.workshop-challan-lock')); ?>",
          data:{
            'workshop_challan_no':workshop_challan_no, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal('Challan locked successfully :)');
              location.reload();
            }
          }
        });
      }      
    }


         // workshop challan lock function
    function receivef(workshop_challan_no) {      
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.workshop-product-receive')); ?>",
        data:{
          'workshop_challan_no':workshop_challan_no, '_token':token,
        },
        success:function(result){
          $('#receiveModal').modal('show');
          $('.receive_result').html(result);
        }
      });            
    }


  


  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/workshop_challan_report.blade.php ENDPATH**/ ?>