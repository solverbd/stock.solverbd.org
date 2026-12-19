

<?php $__env->startSection('title', 'Report | Service Supplier Bill Report'); ?>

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
      <h1><i class="fa fa-th-list"></i> Service Supplier Bill Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Service Supplier Bill report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">

  <form action="" class="row table-bg mt-2 p-2" method="post" id="workshopBill_search">
    <?php echo csrf_field(); ?>
    <div class="col-md-2">
      <div class="form-group">
        <input type="checkbox" name="date" value="01-<?php echo e(date('m-Y')); ?>" class="check_date  ml-1" id="check_date" checked="true"  >
        <label for="" class="font-weight-bold mb-0  ml-2">From:</label>
        <input type="text" class="date form-control from_date" name="from_date" value="01-<?php echo e(date('m-Y')); ?>"  autocomplete="off" >
      </div>  
    </div>
    <div class="col-md-2">
      <div class="form-group">
         <label for="" class="font-weight-bold mb-0">To:</label>            
        <input type="text" name="to_date" class="date form-control" value="<?php echo e(date('d-m-Y')); ?>" autocomplete="off" >
      </div>  
    </div>

    <div class="col-md-4">
      <div class="form-group">            
        <input type="checkbox" name="supplier_id" class="supplierBox" onclick="supplierCheckf()" >
        <label for="" class="font-weight-bold ml-2 mb-0">Service Supplier:</label>
        <select name="supplier" class="supplier form-control " onchange="supplierf(value)" >
          <option value="">Select service supplier</option>
          <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($data->supplier_id); ?>"><?php echo e($data->company_name); ?> (<?php echo e($data->address); ?>)</option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>  
    </div>


    <div class="col-md-3">
      <div class="form-group">            
        <input type="checkbox" name="factory_id" class="factoryBox" onclick="factoryCheckf()" >
        <label for="" class="font-weight-bold ml-2 mb-0">Factory:</label>
        <select name="factory" class="factory form-control " onchange="factoryf(value)" >
          <option value="">Select Factory</option>
          <?php $__currentLoopData = $factory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($data->customer_id); ?>"><?php echo e($data->company_name); ?> (<?php echo e($data->location); ?>)</option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>  
    </div>
    <div class="col-md-1">
      <div class="form-group m-4">
        <button type="button" class="btn btn-sm btn-primary" onclick="searchf()" >Search</button>
      </div>  
    </div>
  </form>

  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered table-striped" id="billTable">
        <thead class="text-center bg-primary " >                   
          <th class="align-middle" >No#</th>
          <th class="align-middle"  style="width: 100px;" >Bill No</th>
          <th class="align-middle"  style="width: 100px;" >Invoice No</th>
          <th class="align-middle"  style="width: 100px;" >Invoice Date</th>
          <th class="align-middle" >Workshop</th>
          <th class="align-middle" >Factory</th>                   
          <th class="align-middle" >Discount</th>                    
          <th class="align-middle" >Grand Amount</th>                    
          <th class="align-middle" >Status</th>                    
          <th class="align-middle" >Action</th>      
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $bill; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>            
            <tr>                      
              <td><?php echo e(++$key); ?></td>
              <td><?php echo e($data->workshop_bill_no); ?></td>
              <td><?php echo e($data->invoice_no); ?></td>
              <td><?php echo e(date('F d, Y', strtotime($data->invoice_date))); ?></td>
              <td><?php echo e($data->supplier->company_name); ?></td>
              <td><?php echo e(isset($data->factory)? $data->factory->company_name:'----'); ?></td>              
              <td><?php echo e(number_format($data->discount,2)); ?></td>
              <td><?php echo e(number_format($data->net_amount,2)); ?></td>
              <td>
                <?php if(isset($data->checked_by) && isset($data->approved_by)): ?>
                  <span class="bg-primary text-white  mr-1" >Authorized</span>
                <?php elseif(isset($data->checked_by)): ?>
                  <span class="bg-secondary text-white  mr-1" >Checked</span>
                <?php else: ?>
                  <span class="bg-danger text-white  mr-1" >Pending</span>
                <?php endif; ?>

                <?php if($data->status == 'open'): ?>
                  <span class="bg-primary text-white  " >Unlocked</span>
                <?php else: ?>
                  <span class="bg-primary text-white  " >Locked</span>                  
                <?php endif; ?>


              </td>
              <td>
                
                <button class="btn btn-sm btn-primary mt-1" onclick="detailsf(id)" id="<?php echo e($data->workshop_bill_no); ?>"  style="font-size: 10px;" >Details</button>  
                <?php if(Auth::user()->user_type == 'management' && $data->status == 'locked'): ?>
                  <button class="btn btn-sm btn-primary mt-1" title="Unlock the Bill" onclick="unlockf('<?php echo e($data->workshop_bill_no); ?>')" style="font-size: 10px;" >Unlock</button>
                <?php endif; ?>

                <?php if(Auth::user()->user_type == 'management' && $data->status == 'open'): ?>
                  <button class="btn btn-sm mt-1 btn-primary" title="Lock the Bill" onclick="lockf('<?php echo e($data->workshop_bill_no); ?>')" style="font-size: 10px;" >Lock</button>
                <?php endif; ?>

                <?php if($data->status == 'open'): ?>
                  <button class="btn btn-sm btn-primary mt-1" onclick="editf(id)" id="<?php echo e($data->workshop_bill_no); ?>"  style="font-size: 10px;" title="Edit" ><i class="fa fa-edit" ></i></button> 
                  <button class="btn btn-sm btn-primary mt-1" onclick="deletef(id)" id="<?php echo e($data->workshop_bill_no); ?>"  style="font-size: 10px;" title="Edit" ><i class="fa fa-trash" ></i></button>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>          
        </tbody>
      </table>
    </div>
  </div>  

  <div class="table-bg mt-2 p-2 row d-none search_section">
    <div class="col-md-12 ">
      <table class="table table-hover table-striped table-bordered table-striped" id="resultTable">
        <thead class="text-center bg-primary" >                
            <th class="align-middle" >No#</th>
            <th class="align-middle"  style="width: 100px;" >Bill No</th>
            <th class="align-middle"  style="width: 100px;" >Invoice No</th>
            <th class="align-middle"  style="width: 100px;" >Invoice Date</th>
            <th class="align-middle" >Workshop</th>
            <th class="align-middle" >Factory</th>                   
            <th class="align-middle" >Discount</th>                    
            <th class="align-middle" >Grand Amount</th>                    
            <th class="align-middle" >Status</th>                    
            <th class="align-middle" >Action</th> 
        </thead>
        <tbody class="search_result">
          
        </tbody>
      </table>
    </div>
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

            <div class="result">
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
    $('#billTable').DataTable({
      "pageLength": 100
    });
    
    $('.date').datepicker({ 
       format: 'dd-mm-yyyy'
     });

    var token = $('#token').val();



      /// details function
    function detailsf(bill_no) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.workshop-bill-show')); ?>",
        data:{
          'bill_no':bill_no, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#bill_detail').modal('show');
        }
      });      
    }


      /// bill edit function
    function editf(bill_no) {
      swal({
        title: "Are you sure?",
        text: "You want to edit this bill.",
        icon: "warning",
        buttons: true,
        dangerMode: false,
      }).then((editConirm) => {
        if (editConirm) {  
          $.ajax({
            type:"post",          
            url:"<?php echo e(route('report.workshop-bill-edit-check')); ?>",
            data:{
              'bill_no':bill_no, '_token':token,
            },
            success:function(result){
              if (result == 0) {
                swal('Oops!!! This bill is locked.');
              }else{
                location.href = "/workshop-bill/edit/"+bill_no;  
              }
            }
          });      
            
        }
      }); 
    }



      /// bill delete function
    function deletef(bill_no) {
      swal({
        title: "Are you sure?",
        text: "You want to edit this bill.",
        icon: "warning",
        buttons: true,
        dangerMode: false,
      }).then((editConirm) => {
        if (editConirm) {  
          $.ajax({
            type:"post",          
            url:"<?php echo e(route('report.workshop-bill-edit-check')); ?>",
            data:{
              'bill_no':bill_no, '_token':token,
            },
            success:function(result){
              if (result == 0) {
                swal('Oops!!! This bill is locked.');
              }else{
                $.ajax({
                  type:"post",          
                  url:"<?php echo e(route('workshop-bill.delete')); ?>",
                  data:{
                    'bill_no':bill_no, '_token':token,
                  },
                  success:function(result){
                    if (result == 1) {
                      swal('Bill deleted successfully');
                      location.reload();
                    }else if(result == 2){
                      swal('Oops!!! Bill deleted fail for bill locked or bill paid.');
                    }else{
                      swal('Bill deleted fail.');
                    }
                  }
                });
              }
            }
          });      
            
        }
      });   
      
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



    /// bill type function
    function supplierf(supplier_id) {
      if (supplier_id.length) {
        $('.supplierBox').val(supplier_id).prop('checked',true);
      }else{
        $('.supplierBox').val('').prop('checked',false);
      }
    }



    function supplierCheckf() {
      var supplier_id = $('.supplier').val();
      if ($('.supplierBox').is(':checked')) {
        $('.supplierBox').val(supplier_id);
      }else{
        $('.supplierBox').val('');
        $('.supplier').val('');
      }
    }


    /// bill type function
    function factoryf(factory_id) {
      if (factory_id.length) {
        $('.factoryBox').val(factory_id).prop('checked',true);
      }else{
        $('.factoryBox').val('').prop('checked',false);
      }
    }

    function factoryCheckf() {
      var factory_id = $('.factory').val();
      if ($('.factoryBox').is(':checked')) {
        $('.factoryBox').val(factory_id);
      }else{
        $('.factoryBox').val('');
        $('.factory').val('');
      }
    }




        // quotation unlock function
    function unlockf(bill_no) {
      var con = confirm('Are you sure, you want to unlock the bill?');
      if(con == true){
        console.log(bill_no);
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.workshop-bill-unlock')); ?>",
          data:{
            'bill_no':bill_no, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal('Workshop Bill unlocked successfully :)');
              location.reload();
            }
          }
        });
      }
      
    }



        // quotation lock function
    function lockf(bill_no) {
      var con = confirm('Are you sure, you want to Lock the bill?');
      if(con == true){
        console.log(bill_no);
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.workshop-bill-lock')); ?>",
          data:{
            'bill_no':bill_no, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal('Workshop Bill locked successfully :)');
              location.reload();
            }
          }
        });
      }
      
    }


    // bill reprot search function
    function searchf() {
      var data = $('#workshopBill_search').serialize();
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.workshop-bill-search')); ?>",
        data:data,
        success:function(result){
          $('.all_data').html('');
          $('.default').addClass('d-none'); 
          $('.search_section').removeClass('d-none');
          $('.search_result').html(result);
          $('#resultTable').DataTable({
            "pageLength": 100
          });
        }
      })
    }







  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/workshop_bill_report.blade.php ENDPATH**/ ?>