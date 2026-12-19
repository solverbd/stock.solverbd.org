

<?php $__env->startSection('title', 'Report | Bill Report'); ?>

<?php $__env->startPush('css'); ?>
  <!-- JQuery DataTable Css -->
    <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
    <style>
      div.dataTables_wrapper div.dataTables_filter{
        display: none;
      }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title mb-1 py-0">
    <div>
      <h1><i class="fa fa-th-list"></i> Bill Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Bill report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">

  <form action="" method="post" id="searchForm" >
    <?php echo csrf_field(); ?>
    <div class="row table-bg mt-2 p-2">
        <div class="col-md-2 px-1">
          <div class="from-group">
            <label for="search_type" class="font-weight-bold mb-0" >Search Type:</label>
            <select name="search_type" id="search_type" onchange="search_typef(value)" class="form-control px-1" >
              <option value="factory">By Factory</option>
              <option value="product">By Product Category</option>
              <option value="serial">By Product Serial</option>
              <option value="po">By PO No</option>
              <option value="bill">By Bill No</option>
              <option value="model">By Product Model</option>
            </select>
          </div>
        </div>

            
        <div class="col-md-2 date_section px-1">
          <div class="from-group">
            <input type="checkbox" name="date" value="01-<?php echo e(date('m-Y')); ?>" class="check_date  ml-1" id="check_date " checked="true"  >
            <label for="from_date" class="font-weight-bold  ml-2 mb-0">From:</label>
            <input type="text" class="form-control date from_date" id="from_date" name="from_date" value="01-<?php echo e(date('m-Y')); ?>" >
          </div>
        </div> 

        <div class="col-md-2 date_section px-1">
          <div class="from-group">
            <label for="to_date" class="font-weight-bold mb-0" >To:</label>
            <input type="text" class="form-control date to_date" id="to_date" name="to_date" value="<?php echo e(date('d-m-Y')); ?>" >
          </div>
        </div> 

        <div class="col-md-2 type_section px-1">
          <div class="from-group">
            <input type="checkbox" name="bill_type" class="bill_typeBox" onclick="bill_typeBoxf()" >
            <label for="bill_type" class="font-weight-bold mb-0" >Bill Type:</label>
            <select name="bill"  class="form-control bill_type" id="bill_type" onchange="bill_typef(value)" >
              <option value="">Select Bill Type</option>
              <option value="new_bill">New Bill</option>
              <option value="repair_bill">Repair Bill</option>
              <option value="warranty_purpose_bill">Warranty Purpose Bill</option>
              <option value="repair_warranty_purpose_bill">Repair Warranty Purpose Bill</option>
              <option value="warranty_purpose_replacement">Warranty Purpose Replacement</option>
              <option value="return_purpose_bill">Return Purpose Bill</option>
              <option value="test_purpose_bill">Test Purpose Bill</option>
              <option value="backup_purpose">Backup Purpose Bill</option>
              <option value="software_setup_purpose">Software Setup Purpose Bill</option>
              <option value="gift_purpose_bill">Gift Purpose Challan</option>
              <option value="return_to_supplier">Product Return To Supplier Challan</option>
            </select>
          </div>
        </div>

        <div class="col-md-4 factory_section px-1">
          <div class="from-group">
            <input type="checkbox" name="factory_id" class="factoryBox" onclick="factoryBoxf()" >
            <label for="factory" class="font-weight-bold mb-0" >Factory:</label>
            <select name="factory" id="factory" class="form-control factory" onchange="factoryf(value)" >
              <option value="">Select factory</option>
              <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->customer_id); ?>"><?php echo e($data->company_name); ?>; (<?php echo e($data->location); ?>)</option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>
            


            
        <div class="col-md-2 d-none px-1" id="product" > 
          <div class="form-group " >
            <label for="product_type" class="font-weight-bold mb-0" >Product Type:</label>
            <select name="type_id" id="product_type" class="form-control type" >
              <option value=""  >Select Product Type</option>
              <?php $__currentLoopData = $type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($data->type_id); ?>"><?php echo e($data->type_name); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div> 

        <div class="col-md-3 d-none px-1" id="category" >
          <div class="form-group " >
              <label for="category_result" class="font-weight-bold mb-0">Category : </label>
              <select name="category_id" id="category_result" class="form-control" ></select>
            </div>
        </div>

        <div class="col-md-3 d-none px-1" id="sub_category" >         
           <div class="form-group  " >
              <label for="sub_cat_result" class="font-weight-bold mb-0">Sub Category : </label>
              <select name="sub_cat_id" id="sub_cat_result" class="form-control" required="true" ></select>
           </div>       
        </div>

        <div class="col-md-2 d-none px-1" id="brand" >
          <div class="form-group " >
            <label for="brand_result" class="font-weight-bold mb-0">Brand : </label>
            <select name="brand_id" id="brand_result" class="form-control" ></select>
          </div>
        </div>
            


            
        <div class="col-md-10 d-none serial_section px-1">
          <div class="form-group">
            <label for="product_serial" class="font-weight-bold mb-0">Enter Product Serial: </label>
            <input type="text" name="product_serial" id="product_serial" class="form-control product_serial" >
            <p class="text-danger mb-0 font-weight-bold">Write product serial number and press "Enter" Key for result**</p>
          </div>
        </div>
            


            
        <div class="col-md-10 d-none po_no_section px-1">
          <div class="form-group">
            <label for="bill_po_no" class="font-weight-bold mb-0">Enter PO No: </label>
            <input type="text" name="bill_po_no" id="bill_po_no" class="form-control bill_po_no" placeholder="PO No/Work Order No" >
            <p class="text-danger mb-0 font-weight-bold">Write PO/Work Order No and press "Enter" Key for result**</p>
          </div>
        </div>
            

            
        <div class="col-md-10 d-none bill_section px-1">
          <div class="form-group">
            <label for="bill_no" class="font-weight-bold mb-0">Bill No: </label>
            <input type="text" name="bill_no" id="bill_no" class="form-control bill_no" placeholder="Write bill no and press enter for result" >
            <p class="text-danger mb-0 font-weight-bold">Write Bill No and press "Enter" Key for result**</p>
          </div>
        </div>
            

            
        <div class="col-md-10 d-none model_section px-1">
          <div class="form-group">
            <label for="product_model" class="font-weight-bold mb-0">Product Model/Name: </label>
            <input type="text" name="product_model" id="product_model" class="form-control product_model" placeholder="Product model or name" >
            <p class="text-danger mb-0 font-weight-bold">Write Product Model/Name and press "Enter" Key for result**</p>
          </div>
        </div>
                    
    </div>
  </form> 

  <div class="table-bg mt-2 py-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered " id="billTable">
        <thead class="text-center bg-primary" >        
          <th>No#</th>
          <th style="width: 100px;" >Bill No</th>
          <th style="width: 100px;">Bill Date</th>
          <th>Factory</th>
          <th>Total</th>
          <th>Vat</th>
          <th>Net</th>                    
          <th>Note</th>                    
          <th>Status</th>                    
          <th>Action</th>    
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $bill; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>            
            <tr>                      
              <td class="px-1"><?php echo e($key+1); ?></td>
              <td class="px-1"><?php echo e($data->bill_no); ?></td>
              <td class="px-1"><?php echo e(date('F d, Y', strtotime($data->bill_date))); ?></td>
              <td class="px-1"><?php echo e($data->factory->company_name); ?></td>
              <td class="px-1"><?php echo e(number_format($data->total_amount,2)); ?></td>
              <td class="px-1"><?php echo e($data->vat_amount); ?>(<?php echo e($data->vat); ?>%)</td>
              <td class="px-1"><?php echo e(number_format($data->grand_amount,2)); ?></td>
              <td class="px-1"><?php echo e($data->note); ?></td>
              <td class="px-1">
                <?php if(isset($data->checked_by) && isset($data->approved_by)): ?>
                  <span class="bg-primary text-white mb-1 mr-1" >Authorized</span>
                <?php elseif(isset($data->checked_by)): ?>
                  <span class="bg-secondary text-white mb-1 mr-1" >Checked</span>
                <?php else: ?>
                  <span class="bg-danger text-white mb-1 mr-1" >Pending</span>
                <?php endif; ?>

                <?php if($data->edit_status == 'open'): ?>
                  <span class="bg-primary text-white mb-1 mr-1" >Unlocked</span>
                <?php else: ?>
                  <span class="bg-primary text-white mb-1 mr-1" >Locked</span>                  
                <?php endif; ?>

                <?php if($data->carried_by != Null && $data->document == Null): ?>
                  <span  class="bg-danger text-white mb-1 mr-1" >Document Pending</span>
                <?php else: ?>
                  <span  class="bg-primary text-white mb-1 mr-1" >Document Received</span>
                <?php endif; ?>
              </td>
              <td class="px-1">
                <button class="btn btn-sm btn-primary mt-1" title="Click for print bill" onclick="bill_printf('<?php echo e($data->bill_no); ?>')" >
                  <i class="fa fa-print" ></i>
                </button>
                <button class="btn btn-sm btn-primary mt-1" title="Click for show bill details" onclick="detailsf('<?php echo e($data->bill_no); ?>')">
                  <i class="fa fa-eye" ></i>
                </button>  

                <?php if(isset($data->checked_by) && Auth::user()->user_type == 'management' && $data->edit_status == 'locked'): ?>
                  <span class="btn-primary  btn btn-sm mt-1" title="Click for Unlock the Bill" onclick="unlockf('<?php echo e($data->bill_no); ?>')" >Unlock</span>
                <?php endif; ?>

                <?php if(isset($data->checked_by) && Auth::user()->user_type == 'management' && $data->edit_status == 'open'): ?>
                  <span class="btn-primary btn btn-sm mt-1" title="Click for Lock the Bill" onclick="lockf('<?php echo e($data->bill_no); ?>')" >Lock</span>
                <?php endif; ?>
                <span class="btn-primary btn btn-sm mt-1" title="Click for upload received bill copy" onclick="uploadf('<?php echo e($data->bill_no); ?>')" ><i class="fa fa-upload" ></i></span>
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

    
    <div class="modal fade" id="bill_detail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" >           
      <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalCenterTitle">Bill Detail</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="result"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>            
          </div>
        </div>
      </div>    
    </div>
    


      
    <div class="modal fade" id="billCarried" tabindex="-1" role="dialog" aria-labelledby="billcarried_by" aria-hidden="true" >           
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="billcarried_by">Bill Carried By Form</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label for="carried_by" class="font-weight-bold mb-0">Bill Carried By:</label>
              <select name="carried_by" id="carried_by" class="form-control text-capitalize" required="true">
                <option value="">Select Employee</option>
                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyc=>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($employee->emp_id); ?>" class="text-capitalize"><?php echo e(strtolower($employee->first_name)); ?> <?php echo e(strtolower($employee->last_name)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
              <input type="hidden" value="" id="printBillNo">
            </div>  
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>  
            <button type="button" class="btn btn-primary" onclick="printWtihCarriedf()" >Print</button>          
          </div>
        </div>
      </div>    
    </div>
    


      
    <div class="modal fade" id="documentModal" tabindex="-1" role="dialog" aria-labelledby="uploadModalTitle" aria-hidden="true" >           
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="uploadModalTitle">Bill Received Document Upload Form</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form action="<?php echo e(route('report.bill-document-upload')); ?>" method="post" id="uploadForm" enctype="multipart/form-data">
              <?php echo csrf_field(); ?>
              <div class="form-group">
                <label for="document" class="font-weight-bold mb-0">Received Document:</label>
                <input type="file" name="image" class="form-control" id="document" >
                <input type="hidden" value="" name="bill_no" id="uploadBillNo" >
              </div>  
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>  
                <button type="button" class="btn btn-primary" onclick="uploadSubmitf()" >Upload</button> 
              </div>
            </form>            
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
    $('#billTable').DataTable({
      paging: false,
    });

    var token = $('#token').val();

    $('.date').datepicker({ 
      format: 'dd-mm-yyyy'
    });
     

    // bill print function
    function bill_printf(bill_no) {      
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.print-bill-check')); ?>",
        data:{
          'bill_no':bill_no, '_token':token,
        },
        success:function(result){
          if (result == 2) {
            swal({
              title: "This Bill Not Authorized!!!!!"
            });
          }else if (result == 3) {
            $('#printBillNo').val(bill_no);
            $('#billCarried').modal('show');
          }else if(result == 1){            
            window.open("bill-print/"+bill_no+"/"+0);
          }else{
            swal({
              title: "Already 3 time printing!!!!!"
            });
          }
        },        
      });
    }


    // bill print function
    function printWtihCarriedf() { 
      var bill_no = $('#printBillNo').val();
      var carried_by = $('#carried_by').val();
      if (carried_by.length) {
        $('#billCarried').modal('hide');
        $('#carried_by').val('');
        window.open("bill-print/"+bill_no+"/"+carried_by); 
      }else{
        swal('Carried by employee is required!');
      }       
    }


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
      if (search_type == 'factory') {
        $('.date_section').removeClass('d-none');
        $('.type_section').removeClass('d-none');
        $('.factory_section').removeClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.otherBtn').removeClass('d-none');
        $('.product_btn').addClass('d-none');
        $('#product').addClass('d-none');
        $('#category').addClass('d-none');
        $('#sub_category').addClass('d-none');
        $('#brand').addClass('d-none');
        $('.serial_section').addClass('d-none');
        $('.po_no_section').addClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.model_section').addClass('d-none');
        searchf();
      }else if(search_type == 'product'){
        $('.date_section').addClass('d-none');
        $('.type_section').addClass('d-none');
        $('.factory_section').addClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.otherBtn').addClass('d-none');
        $('.product_btn').removeClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.model_section').addClass('d-none');
        $('#product').removeClass('d-none');
        // $('#category').removeClass('d-none');
        // $('#sub_category').removeClass('d-none');
        // $('#brand').removeClass('d-none');
        $('.po_no_section').addClass('d-none');
        $('.serial_section').addClass('d-none');

      }else if(search_type == 'serial'){
        $('.date_section').addClass('d-none');
        $('.type_section').addClass('d-none');
        $('.factory_section').addClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.otherBtn').removeClass('d-none');
        $('.product_btn').addClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.model_section').addClass('d-none');
        $('#product').addClass('d-none');
        $('#category').addClass('d-none');
        $('#sub_category').addClass('d-none');
        $('#brand').addClass('d-none');
        $('.po_no_section').addClass('d-none');
        $('.serial_section').removeClass('d-none');

      }else if(search_type == 'po'){
        $('.date_section').addClass('d-none');
        $('.type_section').addClass('d-none');
        $('.factory_section').addClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.otherBtn').removeClass('d-none');
        $('.product_btn').addClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.model_section').addClass('d-none');

        $('#product').addClass('d-none');
        $('#category').addClass('d-none');
        $('#sub_category').addClass('d-none');
        $('#brand').addClass('d-none');
        $('.serial_section').addClass('d-none');
        $('.po_no_section').removeClass('d-none');

      }else if(search_type == 'bill'){
        $('.date_section').addClass('d-none');
        $('.type_section').addClass('d-none');
        $('.factory_section').addClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.otherBtn').removeClass('d-none');
        $('.product_btn').addClass('d-none');
        $('.bill_section').removeClass('d-none');
        $('.model_section').addClass('d-none');

        $('#product').addClass('d-none');
        $('#category').addClass('d-none');
        $('#sub_category').addClass('d-none');
        $('#brand').addClass('d-none');
        $('.serial_section').addClass('d-none');
        $('.po_no_section').addClass('d-none');

      }else if(search_type == 'model'){
        $('.date_section').addClass('d-none');
        $('.type_section').addClass('d-none');
        $('.factory_section').addClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.otherBtn').removeClass('d-none');
        $('.product_btn').addClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.model_section').removeClass('d-none');

        $('#product').addClass('d-none');
        $('#category').addClass('d-none');
        $('#sub_category').addClass('d-none');
        $('#brand').addClass('d-none');
        $('.serial_section').addClass('d-none');
        $('.po_no_section').addClass('d-none');

      }else{
        $('.date_section').addClass('d-none');
        $('.type_section').addClass('d-none');
        $('.factory_section').addClass('d-none');
        $('.search_btn').removeClass('d-none');
        $('.otherBtn').removeClass('d-none');
        $('.product_btn').addClass('d-none');
        $('.bill_section').addClass('d-none');
        $('.model_section').addClass('d-none');

        $('#product').addClass('d-none');
        $('#category').addClass('d-none');
        $('#sub_category').addClass('d-none');
        $('#brand').addClass('d-none');

        $('.serial_section').addClass('d-none');
        $('.po_no_section').addClass('d-none');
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
                    var txt = '<option>Brand Not found!!!</option>'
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
            url:"<?php echo e(route('report.bill_product_search')); ?>",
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


      // bill search with product serial
    function searchf() {
      var search_type = $('#search_type').val();
      if (search_type == 'serial') {
        var serial = $('.product_serial').val();
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.bill_product_serial')); ?>",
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
      }else if(search_type == 'po'){
        var po_no = $('.bill_po_no').val();
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.bill-search-with-po')); ?>",
          data:{
            'po_no':po_no, '_token':token,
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
            url:"<?php echo e(route('report.bill_factory_search')); ?>",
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
    function bill_typef(bill_type) {
      if (bill_type.length) {
        $('.bill_typeBox').val(bill_type).prop('checked', true);
      }else{
        $('.bill_typeBox').val('').prop('checked', false);
      }
      searchf();
    }



    function bill_typeBoxf() {
      var bill_type = $('.bill_type').val();
      if ($('.bill_typeBox').is(':checked')) {
        $('.bill_typeBox').val(bill_type);
      }else{
        $('.bill_typeBox').val('');
        $('.bill_type').val('');
      }
      searchf();
    }


    /// bill type function
    function factoryf(factory_id) {
      if (factory_id.length) {
        $('.factoryBox').val(factory_id).prop('checked', true);
      }else{
        $('.factoryBox').val('').prop('checked', false);
      }
      searchf();
    }

    function factoryBoxf() {
      var factory_id = $('.factory').val();
      if ($('.factoryBox').is(':checked')) {
        $('.factoryBox').val(factory_id);
      }else{
        $('.factoryBox').val('');
        $('.factory').val('');
      }
      searchf();
    }



      // bill unlock function
    function unlockf(bill_no) {
      var con = confirm('Are you sure, you want to unlock the bill?');
      if(con == true){
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.bill-unlock')); ?>",
          data:{
            'bill_no':bill_no, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal('Bill unlocked successfully :)');
              location.reload();
            }
          }
        });
      }      
    }

      // bill lock function
    function lockf(bill_no) {
      var con = confirm('Are you sure, you want to Lock the bill?');
      if(con == true){
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.bill-lock')); ?>",
          data:{
            'bill_no':bill_no, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal('Bill locked successfully :)');
              location.reload();
            }
          }
        });
      }      
    }


    // date check function
    $(".check_date").change(function(){
      if ($('.check_date').is(':checked')) {
        var datee = $('.from_date').val();
        $('.check_date').val(datee);
      }else{
        $('.check_date').val('');
      }
      searchf();
    });

    // date check function
    $(".date").change(function(){
      var datee = $('.from_date').val();
      $('.check_date').val(datee);      
      searchf();
    });


    // function datef() {
    //   var datee = $('.from_date').val();
    //   $('.check_date').val(datee).prop('checked', true);
    //   searchf();
    // }
     

    $('#product_serial').keypress(function(event){
      var keycode = (event.keyCode ? event.keyCode : event.which);
      if(keycode == '13'){
        searchf();  
      }
    });

    $('#bill_po_no').keypress(function(event){
      var keycode = (event.keyCode ? event.keyCode : event.which);
      if(keycode == '13'){
        searchf();  
      }      
    });

    $('#brand_result').change(function(event){
      search_catf();     
    });

    // upload functon
    function uploadf(bill_no) {
      $('#uploadBillNo').val(bill_no);
      $('#documentModal').modal('show');
    }


    // upload submit function
    function uploadSubmitf() {
      var file = $('#document').val();
      if (file.length) {
        $('#documentModal').modal('hide');
        $('#loader').removeClass('d-none');
        $('#uploadForm').submit();
      }else{
        swal("Received file is required!!!");
      }
    }

      // product txt function
    $('#product_model').keypress(function (e) {
      if(e.which == 13) {
        var product = $('#product_model').val();
        if (product.length) {
         searchf();
         alert(product)
        } else{
          console.log('Hasem');
        }       
      }
    }); 




  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/bill_report.blade.php ENDPATH**/ ?>