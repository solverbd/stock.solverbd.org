

<?php $__env->startSection('title', 'Report | Challan Report'); ?>

<?php $__env->startPush('css'); ?>
  
  <style>
    div.dataTables_wrapper div.dataTables_filter{
      display: none;
    }

    .table td{      
      border: 1px solid;
    }

  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2 ">
    <div>
      <h1><i class="fa fa-th-list"></i> Warranty Challan Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Warranty Challan report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <form action="<?php echo e(route('report.warranty-challan-report-print')); ?>" target="_blank" method="post" id="searchForm" >
    <?php echo csrf_field(); ?>
    <div class="row table-bg mt-2 p-2">
      <div class="col-md-2 px-1">
        <div class="form-group">
          <label class="font-weight-bold mb-0" >Date:</label>          
          <div class="input-group">            
            <input type="text" class="form-control  px-1 date from_date" name="from_date" value="01-<?php echo e(date('m-Y')); ?>" >
            <input type="text" class="form-control  px-1 date to_date" name="to_date" value="<?php echo e(date('d-m-Y')); ?>" >
          </div>
        </div>
      </div> 

      <div class="col-md-2 px-1">
        <div class="form-group">
          <label for="report_type" class="font-weight-bold mb-0" >Report Type:</label>
          <select name="report_type" class="form-control px-1 report_type" id="report_type" >
            <option value="warranty_challan">Warranty Challan</option>
            <option value="warranty_workshop_bill">Warranty Workshop Bill</option>
          </select>
        </div>
      </div>

      <div class="col-md-3 px-1">
        <div class="form-group">
          <input type="checkbox" name="factory_id" id="factory_id" class="factoryBox" onclick="factoryBoxf()" >
          <label for="factory_id" class="font-weight-bold mb-0" >Factory:</label>
          <select name="" class="form-control factory px-1" onchange="factoryf(value)" >
            <option value="">Select Client</option>
            <?php $__currentLoopData = $factories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$factory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($factory->customer_id); ?>"><?php echo e($factory->company_name); ?>; (<?php echo e($factory->location); ?>)</option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="col-md-3 px-1">
        <div class="form-group">
          <input type="checkbox" name="supplier_id" id="supplier_id" class="supplierBox" onclick="factoryBoxf()" >
          <label for="supplier_id" class="font-weight-bold mb-0 px-1" >Supplier:</label>
          <select name="" class="form-control supplier" onchange="supplierf(value)" >
            <option value="">Select Client</option>
            <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($supplier->supplier_id); ?>"><?php echo e($supplier->company_name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </div>

      <div class="col-md-2 search_btn px-1">
        <div class="form-group mt-4">
          <button type="button" class="btn btn-sm btn-primary px-1" onclick="searchf()" >Search</button>
                 
          <button type="button"  class="btn btn-sm btn-primary px-1 exportToExcel" >Excel</button>        
        </div>
      </div>  
    </div>
  </form> 



  <div class="table-bg mt-2 p-2 row default">
    <div class="col-md-12 result"></div>
  </div> 


<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
   <!-- Jquery DataTable Plugin Js -->
  <script src="<?php echo e(asset('/js/bootstrap-datepicker.js')); ?>"></script>
  <script>
    
    $('.date').datepicker({  
       format: 'dd-mm-yyyy'
     });
    var token = $('#token').val();

    $(".exportToExcel").click(function(e){
      let file = new Blob([$('.result').html()], {type:"application/vnd.ms-excel"});
      let url = URL.createObjectURL(file);
      let a = $("<a />", {
        href: url,
        download: "filename.xls"}).appendTo("body").get(0).click();
        e.preventDefault();
    });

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
          }else if(result == 1){            
            window.open("challan_details/"+challan_no);
          }else{
            swal({
              title: "Already 3 time printing!!!!!"
            });
          }
        },
        
      });
    }




    function searchf() {
      var formData = $('#searchForm').serialize();
      $.ajax({
        type: "post",
        url: "<?php echo e(route('report.warranty-challan-filter')); ?>",
        data: formData,
        success:function(result){
          $('.result').html(result);
        },        
      });
    }




    /// factory type function
    function factoryf(factory_id) {
      if (factory_id == '') {
        $('.factoryBox').prop('checked', false);
        $('.factoryBox').val('');
      }else{
        $('.factoryBox').prop('checked', true);
        $('.factoryBox').val(factory_id);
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


      /// supplier type function
    function supplierf(supplier_id) {
      if (supplier_id == '') {
        $('.supplierBox').prop('checked', false);
        $('.supplierBox').val('');
      }else{
        $('.supplierBox').prop('checked', true);
        $('.supplierBox').val(supplier_id);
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





  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/warranty_challan_report.blade.php ENDPATH**/ ?>