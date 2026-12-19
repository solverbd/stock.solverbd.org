

<?php $__env->startSection('title', 'Report | Challan Report'); ?>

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
      <h1><i class="fa fa-th-list"></i> Challan Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Challan report</li>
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
              <option value="factory">Search by Factory</option>
              <option value="product">Search by Product</option>
              <option value="serial">Search by Product Serial</option>
              <option value="po">Search by PO No</option>
            </select>
          </div>
        </div>

            
        <div class="col-md-2 date_section px-1">
          <div class="from-group">
            <input type="checkbox" name="date" value="01-<?php echo e(date('m-Y')); ?>" class="check_date ml-1" id="check_date" checked="true" onclick="check_date()"  >
            <label for="from_date" class="font-weight-bold  ml-2 mb-0">From:</label>
            <input type="text" class="form-control date from_date" id="from_date" name="from_date" value="01-<?php echo e(date('m-Y')); ?>"  >
          </div>
        </div> 

        <div class="col-md-2 date_section px-1">
          <div class="from-group">
            <label for="to_date" class="font-weight-bold mb-0" >To:</label>
            <input type="text" class="form-control date to_date" id="to_date" name="to_date" value="<?php echo e(date('d-m-Y')); ?>"  >
          </div>
        </div> 

        <div class="col-md-2 bill_section px-1">
          <div class="from-group">
            <input type="checkbox" name="challan_type" class="challan_typeBox" onclick="challan_typeBoxf()" >
            <label for="challan_type" class="font-weight-bold mb-0" >Challan Type:</label>
            <select name="bill"  class="form-control challan_type" id="challan_type" onchange="challan_typef(value)" >
              <option value="">Select Challan Type</option>
              <option value="new_bill">Bill Purpose Challan</option>
              <option value="repair_bill">Repair Bill Purpose Challan</option>
              <option value="warranty_purpose_bill">Warranty Purpose Challan</option>
              <option value="repair_warranty_purpose_bill">Repair Warranty Purpose Challan</option>
              <option value="warranty_purpose_replacement">Warranty Purpose Replacement Challan</option>
              <option value="return_purpose_bill">Return Purpose Challan</option>
              <option value="test_purpose_bill">Test Purpose Challan</option>
              <option value="backup_purpose">Backup Purpose</option>
              <option value="software_setup_purpose">Software Setup Purpose Challan</option>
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
                    
    </div>
  </form> 


  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered text-center" id="billTable">
        <thead class="bg-primary" >                   
          <th>SL#</th>
          <th>Challan No</th>
          <th>Bill No</th>
          <th>Challan Date</th>
          <th>Factory</th>                   
          <th>Status</th>                   
          <th>Action</th>  
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $challan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>          
            <tr>              
              <td><?php echo e($key+1); ?></td>
              <td><?php echo e($data->challan_no); ?></td>
              <td><?php echo e($data->bill_no); ?></td>
              <td><?php echo e(date('F d, Y', strtotime($data->challan_date))); ?></td>
              <td><?php echo e($data->factory->company_name); ?></td>
              <td>
                <?php if(isset($data->checked_by) && isset($data->authorized)): ?>
                  <span class="text-primary" >Authorized</span>
                <?php elseif(isset($data->checked_by)): ?>
                  <span class="text-secondary" >Checked</span>
                <?php else: ?>
                  <span class="text-danger" >Pending</span>
                <?php endif; ?>
                <?php if($data->document == Null): ?>
                  <span  class="bg-danger text-white mb-1 mr-1" >Document_Pending</span>
                <?php else: ?>
                  <span  class="bg-primary text-white mb-1 mr-1" >Document_Received</span>
                <?php endif; ?>
                <?php if($data->edit_status == 'open'): ?>
                  <span class="bg-primary text-white mb-1 mr-1" >Unlocked</span>
                <?php else: ?>
                  <span class="bg-primary text-white mb-1 mr-1" >Locked</span>                  
                <?php endif; ?>
              </td>
              <td>
                <button class="btn btn-sm btn-primary mt-1" title="Click for print challan" onclick="challan_printf('<?php echo e($data->challan_no); ?>')"  >
                  <i class="fa fa-print" ></i>
                </button>
                <button class="btn btn-sm btn-primary mt-1" title="Click for challan details" onclick="detailsf('<?php echo e($data->challan_no); ?>')"  >
                  <i class="fa fa-eye" ></i>
                </button>
                <span class="btn-primary btn btn-sm mt-1" title="Click for upload received challan copy" onclick="uploadf('<?php echo e($data->challan_no); ?>')" ><i class="fa fa-upload" ></i></span>
                <?php if(isset($data->checked_by) && Auth::user()->user_type == 'management' && $data->edit_status == 'locked'): ?>
                  <span class="btn-primary  btn btn-sm mt-1" title="Click for Unlock the Bill" onclick="unlockf('<?php echo e($data->challan_no); ?>')" >Unlock</span>
                <?php endif; ?>

                <?php if(isset($data->checked_by) && Auth::user()->user_type == 'management' && $data->edit_status == 'open'): ?>
                  <span class="btn-primary btn btn-sm mt-1" title="Click for Lock the Bill" onclick="lockf('<?php echo e($data->challan_no); ?>')" >Lock</span>
                <?php endif; ?>
              </td>

            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>          
        </tbody>
      </table>
    </div>
  </div>


  <div class="table-bg mt-2 py-2 row ">
    <div class="col-md-12 bill_result"></div>
  </div>

        
  <div class="modal fade" id="challan_detail" tabindex="-1" role="dialog" aria-labelledby="challdetatitel" aria-hidden="true">         
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="challdetatitel">Challan Detail</h5>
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
      



      
    <div class="modal fade" id="challanCarried" tabindex="-1" role="dialog" aria-labelledby="challancarried_by" aria-hidden="true" >           
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="challancarried_by">Challan Carried By Form</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label for="carried_by" class="font-weight-bold mb-0">Challan Carried By:</label>
              <select name="carried_by" id="carried_by" class="form-control text-capitalize" required="true">
                <option value="">Select Employee</option>
                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyc=>$employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($employee->emp_id); ?>" class="text-capitalize"><?php echo e(strtolower($employee->first_name)); ?> <?php echo e(strtolower($employee->last_name)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
              <input type="hidden" value="" id="printchallanNo">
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
            <h5 class="modal-title" id="uploadModalTitle">Challan Received Document Upload Form</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form action="<?php echo e(route('report.challan-document-upload')); ?>" method="post" id="uploadForm" enctype="multipart/form-data">
              <?php echo csrf_field(); ?>
              <div class="form-group">
                <label for="document" class="font-weight-bold mb-0">Received Document:</label>
                <input type="file" name="image" class="form-control" id="document" >
                <input type="hidden" value="" name="challan_no" id="uploadBillNo" >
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
    $('.date').datepicker({  
       format: 'dd-mm-yyyy'
     });
    var token = $('#token').val();

    function challan_printf(challan_no) {      
      $.ajax({
        type:'post',
        url:"<?php echo e(route('report.print_challan_check')); ?>",
        data:{
          'challan_no':challan_no, '_token':token,
        },
        success:function(result){
          if (result == 2) {
            swal({
              title: "This challan not Authorized!!!!!"
            });
          }else if (result == 3) {
            $('#printchallanNo').val(challan_no);
            $('#challanCarried').modal('show');
          }else if(result == 1){            
            window.open("challan-print/"+challan_no+"/"+0);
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
      var challan_no = $('#printchallanNo').val();
      var carried_by = $('#carried_by').val();
      if (carried_by.length) {
        $('#challanCarried').modal('hide');
        $('#carried_by').val('');
        window.open("challan-print/"+challan_no+"/"+carried_by); 
      }else{
        swal('Carried by employee is required!');
      }       
    }



    /// details function
    function detailsf(challan_no) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.challan_show')); ?>",
        data:{
          'challan_no':challan_no, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#challan_detail').modal('show');
        }

      });
      
    }




    function search_typef(search_type) {
      if (search_type == 'factory') {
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
        $('.po_no_section').addClass('d-none');
        searchf();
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
        $('.po_no_section').addClass('d-none');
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
        $('.po_no_section').addClass('d-none');
        $('.serial_section').removeClass('d-none');

      }else if(search_type == 'po'){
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
        $('.po_no_section').removeClass('d-none');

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
            url:"<?php echo e(route('report.challan_product_search')); ?>",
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
    function searchf(serial) {
      var search_type = $('#search_type').val();
      if (search_type == 'serial') {
        var serial = $('.product_serial').val();
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.challan_product_serial')); ?>",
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
          url:"<?php echo e(route('report.challan-search-with-po')); ?>",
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
            url:"<?php echo e(route('report.challan_factory_search')); ?>",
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
    function challan_typef(challan_type) {
      if (challan_type.length) {
        $('.challan_typeBox').val(challan_type).prop('checked', true);
      }else{
        $('.challan_typeBox').val('').prop('checked', false);
      }
      searchf();
    }



    function challan_typeBoxf() {
      var challan_type = $('.challan_type').val();
      if ($('.challan_typeBox').is(':checked')) {
        $('.challan_typeBox').val(challan_type);
      }else{
        $('.challan_typeBox').val('');
        $('.challan_type').val('');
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


        // date check function
    $(document).ready(function(){
      $(".date").change(function(){
        $('.check_date').prop('checked',true).val("<?php echo e(date('d-m-Y')); ?>");
        searchf();
      });
    });


    function check_date() {      
      if($('.check_date').is(':checked')){
        $('.check_date').val("");
      }else{
        $('.check_date').val("<?php echo e(date('d-m-Y')); ?>");
      }
      searchf();
    }
     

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
    function uploadf(challan_no) {
      $('#uploadBillNo').val(challan_no);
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


      // challan unlock function
    function unlockf(challan_no) {
      var con = confirm('Are you sure, you want to unlock the challan?');
      if(con == true){
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.challan-unlock')); ?>",
          data:{
            'challan_no':challan_no, '_token':token,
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

      // challan lock function
    function lockf(challan_no) {
      var con = confirm('Are you sure, you want to Lock the challan?');
      if(con == true){
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.challan-lock')); ?>",
          data:{
            'challan_no':challan_no, '_token':token,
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





  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/challan_report.blade.php ENDPATH**/ ?>