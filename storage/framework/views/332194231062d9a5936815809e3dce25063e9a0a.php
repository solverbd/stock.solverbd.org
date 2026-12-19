

<?php $__env->startSection('title','Tax Token Add and Report'); ?>

<?php $__env->startPush('css'); ?>
  <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-car"></i>&nbsp;Tax Token Add and Report</h1>
        <p>Tax Token Add, Edit, Delete and Report</p>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item">Tax Token Add/Report</li>
        <li class="breadcrumb-item">Tax token registration and Report</li>
      </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <input type="hidden" id="token" value="<?php echo e(csrf_token()); ?>">
  <button type="button" class="btn btn-primary  text-uppercase" data-toggle="modal" data-target="#new_tax_token"><i class="fa fa-plus" ></i>New Tax Token</button> 
  <div class="table-bg p-2 mt-1 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered" id="carTable">
        <thead class="bg-primary text-center" >                   
          <th class="align-middle" >SL#</th>
          <th class="align-middle" >Car Name</th>
          <th class="align-middle" >Reg. Date</th>
          <th class="align-middle" >Token No</th> 
          <th class="align-middle" >Issuing Bank</th>                  
          <th class="align-middle" >Expiry Date</th>   
          <th class="align-middle" >Tota Cost</th>  
          <th class="align-middle" >Action</th>  
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $tax_tokens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>          
            <tr>              
              <td><?php echo e(++$key); ?></td>
              <td><?php echo e($data->car->car_name); ?>(<?php echo e($data->car->car_no); ?>)</td>
              <td><?php echo e(date('F d, Y', strtotime($data->registration_date))); ?></td>
              <td><?php echo e($data->tax_token_no); ?></td>  
              <td><?php echo e($data->bank->bank_name); ?></td>
              <td><?php echo e(date('F d, Y', strtotime($data->expiry_date))); ?> </td>              
              <td class="text-right pr-1" ><?php echo e(number_format($data->total_amount)); ?></td>
              <td>
                <i class="btn btn-sm btn-primary fa fa-image mt-1" onclick="imgViewf('<?php echo e($data->tax_token_id); ?>')" title="Click for image view" ></i>
                <i class="btn btn-sm btn-primary fa fa-eye mt-1" onclick="detailsf('<?php echo e($data->tax_token_id); ?>')" title="Click for tax token details" ></i>
                <i class="btn btn-sm btn-primary fa fa-edit mt-1" onclick="editf('<?php echo e($data->tax_token_id); ?>')" title="Click for edit" ></i>
                
                <input type="hidden"  value="/<?php echo e($data->image); ?>" class="img<?php echo e($data->tax_token_id); ?>">
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>          
        </tbody>
      </table>
    </div>
  </div>



    <!-- Tax Token registration modal start -->
  <div class="modal fade" id="new_tax_token" tabindex="-1" role="dialog" aria-labelledby="registration_title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="registration_title">New Tax Token Registration</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="<?php echo e(route('car.tax-token.store')); ?>" method="POST" class="row" id="testForm" enctype="multipart/form-data" >
            <?php echo csrf_field(); ?>
            <div class="col-md-6">
              <div class="form-group">
                <label for="car_id" class="font-weight-bold">Car:</label>
                <select name="car_id" id="car_id" class="car_id form-control " >
                  <option value="">Select car</option>
                  <?php $__currentLoopData = $cars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($car->car_id); ?>"><?php echo e($car->car_name); ?>(<?php echo e($car->car_no); ?>)</option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label for="registration_date" class="font-weight-bold">Registration Date:</label>
                <input type="text" name="registration_date" class="date form-control registration_date" id="registration_date" value="<?php echo e(date('d-m-Y')); ?>"  >
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label for="tax_token_no" class="font-weight-bold">Tax Token No:</label>
                <input type="text" name="tax_token_no" class="form-control tax_token_no" id="tax_token_no" value=""  placeholder="Tax token no" maxlength="15" >
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label for="transaction_no" class="font-weight-bold">Transaction No:</label>
                <input type="text" name="transaction_no" class="form-control transaction_no" id="transaction_no" value="" placeholder="Transaction no"  maxlength="15" >
              </div> 
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label for="issuing_bank" class="font-weight-bold">Issuing Bank:</label>
                <select name="issuing_bank" id="issuing_bank" class="form-control issuing_bank">
                  <option value="">Select Issuing Bank</option>
                  <?php $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($bank->bank_id); ?>"><?php echo e($bank->bank_name); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="issuing_branch" class="font-weight-bold">Issuing Branch:</label>
                <input name="issuing_branch" id="issuing_branch" class="form-control issuing_branch" placeholder="Issuing bank branch name" maxlength="30" >
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="previous_expiry_date" class="font-weight-bold">Previous Expiry Date:</label>
                <input type="text" name="previous_expiry_date" class="date form-control previous_expiry_date" id="previous_expiry_date" value="<?php echo e(date('d-m-Y')); ?>" >
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="issue_date" class="font-weight-bold">Issue Date:</label>
                <input type="text" name="issue_date" class="date form-control issue_date" id="issue_date" value="<?php echo e(date('d-m-Y')); ?>" >
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">                
                <div class="row">
                  <div class="col-md-6">
                    <label for="starting_date" class="font-weight-bold">Tax Period From:</label>
                    <input type="text" class="form-control starting_date date" name="starting_date" value="<?php echo e(date('d-m-Y')); ?>"  >
                  </div>
                  <div class="col-md-6">
                    <label for="expiry_date" class="font-weight-bold">Tax Period To:</label>
                    <input type="text" class="form-control expiry_date date" name="expiry_date" id="expiry_date" value="<?php echo e(date('d-m-Y')); ?>"  >
                  </div>
                </div>
              </div>
            </div>
             
            <div class="col-md-6">
              <div class="form-group">
                <label for="principal_amount" class="font-weight-bold">Principal Amount:</label>
                <input type="number" min="0" name="principal_amount" class="form-control principal_amount" id="principal_amount" value="0" onkeyup="principal_amountf(value)"  >
              </div> 
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="fine_amount" class="font-weight-bold">Fine / Additional:</label>
                <input type="number" min="0" name="fine_amount" class="form-control fine_amount" id="fine_amount" value="0" onkeyup="fine_amountf(value)"  >
              </div> 
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="total_amount" class="font-weight-bold">Total Amount Paid:</label>
                <input type="number" min="0" name="total_amount" class="form-control total_amount" id="total_amount" value="0"  >
              </div> 
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label for="tax_token_by" class="font-weight-bold">Reference Employee:</label>
                <select name="tax_token_by" id="tax_token_by" class="tax_token_by form-control">
                  <option value="">Select Reference By</option>
                  <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($emp->emp_id); ?>"><?php echo e($emp->first_name); ?> <?php echo e($emp->middle_name); ?> <?php echo e($emp->last_name); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label for="tax_token_document" class="font-weight-bold">Tax Token Document:</label>
                <input type="file"  name="tax_token_document" class="form-control tax_token_document" id="tax_token_document">
              </div>
            </div>                      

            <div class="col-md-12 text-right py-2">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="button" class="btn btn-sm btn-primary submit" onclick="submitf()" >Submit</button>
            </div>           
            
          </form>
        </div>     
      </div>
    </div>
  </div>
    


    <!-- Tax Token details modal start -->
  <div class="modal fade" id="tax_token_details_modal" tabindex="-1" role="dialog" aria-labelledby="details_title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="details_title">Tax Token Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="details_result row">          
            
          </div>
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>     
      </div>
    </div>
  </div>
    



    <!-- Tax Token registration edit modal start -->
  <div class="modal fade" id="tax_token_edit_modal" tabindex="-1" role="dialog" aria-labelledby="edit_registration_title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="edit_registration_title">Tax Token Registration Edit</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="<?php echo e(route('car.tax-token.update')); ?>" method="POST" id="taxEditForm" enctype="multipart/form-data" >
            <?php echo csrf_field(); ?>   
            <div class="row result">
              
            </div> 
          </form>
        </div>     
      </div>
    </div>
  </div>
    

       <!-- image view modal start -->
  <div class="modal fade" id="tax_token_img_modal" tabindex="-1" role="dialog" aria-labelledby="test_img_title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="test_img_title">Tax Token Registration Document View</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <a href="" class="download btn-sm btn btn-primary float-right ml-2" download>Download</a>
          <a href="" class="download btn-sm btn btn-primary float-right" target="_blank" >Full View</a>
          <img src="" alt="" class="img_view mt-1" style="width: 100%; ">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>     
      </div>
    </div>
  </div>
    

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
  <script src="<?php echo e(asset('/js/jquery.dataTables.min.js')); ?>"></script>
  <script src="<?php echo e(asset('/js/bootstrap-datepicker.js')); ?>"></script>

  <script type="text/javascript" >
    var token = $('#token').val();
    $('#carTable').DataTable();

    $('.date').datepicker({
      format: 'dd-mm-yyyy'
    });


    // submit function
    function submitf() {
      var car_id = $('.car_id').val();
      var tax_token_no = $('.tax_token_no').val();
      var transaction_no = $('.transaction_no').val();
      var issuing_bank = $('.issuing_bank').val();
      var issuing_branch = $('.issuing_branch').val();
      var principal_amount = $('.principal_amount').val();
      var tax_token_by = $('.tax_token_by').val();
      var tax_token_document = $('.tax_token_document').val();
      var error = '';
      if (car_id == '') {
        $('.car_id').addClass('border-danger');
        error = 'error';
      }
      if (tax_token_no == '') {
        $('.tax_token_no').addClass('border-danger');
        error = 'error';
      }
      if (transaction_no == '') {
        $('.transaction_no').addClass('border-danger');
        error = 'error';
      }
      if (issuing_bank == '') {
        $('.issuing_bank').addClass('border-danger');
        error = 'error';
      }
      if (issuing_branch == '') {
        $('.issuing_branch').addClass('border-danger');
        error = 'error';
      }
      if (principal_amount == '' || principal_amount == 0) {
        $('.principal_amount').addClass('border-danger');
        error = 'error';
      }
      if (tax_token_by == '') {
        $('.tax_token_by').addClass('border-danger');
        error = 'error';
      }
      if (tax_token_document == '') {
        $('.tax_token_document').addClass('border-danger');
        error = 'error';
      }
      if (error == 'error') {
        return false;
      }else{
        $('.submit').attr('disabled','disabled');
        $('#testForm').submit();
      }      
    }

        // car on change function
    $('.car_id').change(function(){
      var car_id = $(this).val();
      if (car_id == '') {
        $('.car_id').addClass('border-danger');
      }else{
        $('.car_id').removeClass('border-danger');
      }
    });

        // car on change function
    $('.tax_token_no').keyup(function(){
      var tax_token_no = $(this).val();
      if (tax_token_no == '') {
        $('.tax_token_no').addClass('border-danger');
      }else{
        $('.tax_token_no').removeClass('border-danger');
      }
    });

        // car on change function
    $('.transaction_no').keyup(function(){
      var transaction_no = $(this).val();
      if (transaction_no == '') {
        $('.transaction_no').addClass('border-danger');
      }else{
        $('.transaction_no').removeClass('border-danger');
      }
    });

        // car on change function
    $('.principal_amount').keyup(function(){
      var total_cost = $(this).val();
      if (total_cost == '') {
        $('.principal_amount').addClass('border-danger');
      }else{
        $('.principal_amount').removeClass('border-danger');
      }
    });


        // car on change function
    $('.tax_token_by').change(function(){
      var tax_token_by = $(this).val();
      if (tax_token_by == '') {
        $('.tax_token_by').addClass('border-danger');
      }else{
        $('.tax_token_by').removeClass('border-danger');
      }
    });

           // car on change function
    $('.issuing_branch').keyup(function(){
      var issuing_branch = $(this).val();
      if (issuing_branch == '' || issuing_branch == 0) {
        $('.issuing_branch').addClass('border-danger');
      }else{
        $('.issuing_branch').removeClass('border-danger');
      }
    });


        // car on change function
    $('.issuing_bank').change(function(){
      var issuing_bank = $(this).val();
      if (issuing_bank == '') {
        $('.issuing_bank').addClass('border-danger');
      }else{
        $('.issuing_bank').removeClass('border-danger');
      }
    });


         // car on change function
    $('.tax_token_document').change(function(){
      var tax_token_document = $(this).val();
      if (tax_token_document == '') {
        $('.tax_token_document').addClass('border-danger');
      }else{
        $('.tax_token_document').removeClass('border-danger');
      }
    });




      // tax token edit function
    function editf(tax_token_id) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('car.tax-token.edit')); ?>",
        data:{
          'tax_token_id':tax_token_id, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#tax_token_edit_modal').modal('show');
          $('.date').datepicker({
            format: 'dd-mm-yyyy'
          });
        }
      });
    }


          // tax token details function
    function detailsf(tax_token_id) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('car.tax-token.details')); ?>",
        data:{
          'tax_token_id':tax_token_id, '_token':token,
        },
        success:function(result){
          $('.details_result').html(result);
          $('#tax_token_details_modal').modal('show');          
        }
      });
    }


        // update submit function
    function updatef() {
      var car_id = $('.ecar_id').val();
      var tax_token_no = $('.etax_token_no').val();
      var transaction_no = $('.etransaction_no').val();
      var total_cost = $('.etotal_cost').val();
      var tax_token_by = $('.etax_token_by').val();
      var issuing_bank = $('.eissuing_bank').val();
      var issuing_branch = $('.eissuing_branch').val();
      var principal_amount = $('.eprincipal_amount').val();
      var error = '';
      if (car_id == '') {
        $('.ecar_id').addClass('border-danger');
        error = 'error';
      }
      if (tax_token_no == '') {
        $('.etax_token_no').addClass('border-danger');
        error = 'error';
      }
      if (transaction_no == '') {
        $('.etransaction_no').addClass('border-danger');
        error = 'error';
      }
      if (principal_amount == '' || principal_amount == 0) {
        $('.eprincipal_amount').addClass('border-danger');
        error = 'error';
      }

      if (issuing_bank == '') {
        $('.eissuing_bank').addClass('border-danger');
        error = 'error';
      }
      if (issuing_branch == '') {
        $('.eissuing_branch').addClass('border-danger');
        error = 'error';
      }

      if (tax_token_by == '') {
        $('.etax_token_by').addClass('border-danger');
        error = 'error';
      }
      
      if (error == 'error') {
        return false;
      }else{
        $('.update').attr('disabled','disabled');
        $('#taxEditForm').submit();
      }      
    }

        // car on change function
    $('.ecar_id').change(function(){
      var car_id = $(this).val();
      if (car_id == '') {
        $('.ecar_id').addClass('border-danger');
      }else{
        $('.ecar_id').removeClass('border-danger');
      }
    });

        // car on change function
    $('.etax_token_no').keyup(function(){
      var tax_token_no = $(this).val();
      if (tax_token_no == '') {
        $('.etax_token_no').addClass('border-danger');
      }else{
        $('.etax_token_no').removeClass('border-danger');
      }
    });

        // car on change function
    $('.etransaction_no').keyup(function(){
      var transaction_no = $(this).val();
      if (transaction_no == '') {
        $('.etransaction_no').addClass('border-danger');
      }else{
        $('.etransaction_no').removeClass('border-danger');
      }
    });

        // car on change function
    $('.eprincipal_amount').keyup(function(){
      var principal_amount = $(this).val();
      if (principal_amount == '' || principal_amount == 0) {
        $('.eprincipal_amount').addClass('border-danger');
      }else{
        $('.eprincipal_amount').removeClass('border-danger');
      }
    });

       // car on change function
    $('.eissuing_branch').keyup(function(){
      var issuing_branch = $(this).val();
      if (issuing_branch == '' || issuing_branch == 0) {
        $('.eissuing_branch').addClass('border-danger');
      }else{
        $('.eissuing_branch').removeClass('border-danger');
      }
    });


        // car on change function
    $('.eissuing_bank').change(function(){
      var issuing_bank = $(this).val();
      if (issuing_bank == '') {
        $('.eissuing_bank').addClass('border-danger');
      }else{
        $('.eissuing_bank').removeClass('border-danger');
      }
    });

            // car on change function
    $('.etax_token_by').change(function(){
      var tax_token_by = $(this).val();
      if (tax_token_by == '') {
        $('.etax_token_by').addClass('border-danger');
      }else{
        $('.etax_token_by').removeClass('border-danger');
      }
    });


      // image view function
    function imgViewf(tax_token_id) {
      var img_url = $('.img'+tax_token_id).val();
      $('.img_view').attr('src',img_url);
      $('.download').attr('href',img_url);
      $('#tax_token_img_modal').modal('show');
    }


      // principal amount function
    function principal_amountf(principal_amount) {
      var fine_amount = $('.fine_amount').val();
      if (principal_amount == '') {
        principal_amount = 0
      }
      if (fine_amount == '') {
        fine_amount = 0;
      }
      var total_amount = parseFloat(principal_amount) + parseFloat(fine_amount);
      $('.total_amount').val(total_amount);
    }

      // fine amount function
    function fine_amountf(fine_amount) {
      var principal_amount = $('.principal_amount').val();
      if (principal_amount == '') {
        principal_amount = 0
      }
      if (fine_amount == '') {
        fine_amount = 0;
      }
      var total_amount = parseFloat(principal_amount) + parseFloat(fine_amount);
      $('.total_amount').val(total_amount);
    }


          // principal amount edit function
    function principal_amountf(principal_amount) {
      var fine_amount = $('.efine_amount').val();
      if (principal_amount == '') {
        principal_amount = 0
      }
      if (fine_amount == '') {
        fine_amount = 0;
      }
      var total_amount = parseFloat(principal_amount) + parseFloat(fine_amount);
      $('.etotal_amount').val(total_amount);
    }

      // fine amount edit function
    function fine_amountf(fine_amount) {
      var principal_amount = $('.eprincipal_amount').val();
      if (principal_amount == '') {
        principal_amount = 0
      }
      if (fine_amount == '') {
        fine_amount = 0;
      }
      var total_amount = parseFloat(principal_amount) + parseFloat(fine_amount);
      $('.etotal_amount').val(total_amount);
    }






  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/car/tax_token_add_report.blade.php ENDPATH**/ ?>