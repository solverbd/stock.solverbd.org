

<?php $__env->startSection('title', 'Report | Pending Bill Report'); ?>

<?php $__env->startPush('css'); ?>
  <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
  <style>
    .modal-lg {
      max-width: 1000px;
    }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i>Pending Bill Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo e(route('report.print_old_pending_bill')); ?>" target="_blank" >Print Old Bills</a></i></li>
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Pending Bill Report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token"> 
  <form method="post" id="searchForm" action="<?php echo e(route('report.pending-bill-printall')); ?>" class="row table-bg mt-2 p-2" target="_blank" >
    <?php echo csrf_field(); ?>
    <div class="col-md-2 px-1">
      <div class="form-group mb-0">          
        <label for="stock" class="font-weight-bold mb-0 ml-1">Sale Type:</label>
        <select name="investment_type" class="form-control" id="stock" onchange="searchf()">
          <option value="all">All Sale</option>
          <option value="regular">Regular Sale</option>
          <option value="investment">Investment Sale</option>    
        </select>    
      </div>
    </div>
    <div class="col-md-5 px-1">
      <div class="form-group mb-0">
        <input type="checkbox" id="factory_id" name="factory_id" class="factory_idBox" value="" onclick="factory_boxf()" >           
        <label for="factory_id" class="font-weight-bold mb-0 ml-1">Factory:</label>
        <select class="form-control factory_id"  onchange="factoryf(value)">
          <option value="" >Select Factory</option>
          <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($data->customer_id); ?>"><?php echo e(ucwords(strtolower( $data->company_name))); ?>; (<?php echo e(ucwords(strtolower($data->location))); ?>)</option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
    </div>
    <div class="col-md-4 px-1">
      <div class="form-group mb-0">
        <input type="checkbox" name="date" name="date" id="dateBox" class="dateBox" value="" onclick="dateboxf()" >
        <label for="dateBox" class="font-weight-bold mb-0">Date:</label>
        <div class="input-group">
          <input type="text" name="from_date" id="date" value="01-01-<?php echo e(date('Y')); ?>" class="form-control date text-center" >
          <input type="text" name="to_date" value="<?php echo e(date('d-m-Y')); ?>" class="form-control date text-center" >
        </div>
      </div>
    </div>
    <div class="col-md-1">
      <button type="submit" class="btn btn-sm btn-primary"  ><i class="fa fa-print " title="Click for print bill" ></i> </button>
    </div>
  </form>
  
  <div class="table-bg mt-2 py-2 row default">
    <div class="col-md-12">
      <h4 class="text-right" >Total Due Amount: <?php echo e(number_format($totalDue,2)); ?></h4>      
    </div>
    <div class="col-md-12">      
      <table class="table table-hover table-striped table-bordered " id="billTable">
        <thead class="text-center bg-primary" >   
          <th class="align-middle">SL#</th>
          <th class="align-middle" >Factory</th>
          <th class="align-middle" >Due Amount</th>                      
          <th class="align-middle" >Authorized <br> Pending</th>                      
          <th class="align-middle" >Action</th>     
        </thead>
        <tbody class="all_data">
          <?php $__currentLoopData = $dues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>  
            <tr>   
              <td><?php echo e(++$key); ?></td>  
              <td class="text-capitalize" >
                <?php echo e(strtolower($data->company_name)); ?>

                <input type="hidden" class="factory_show<?php echo e($data->customer_id); ?> text-capitalize" value="<?php echo e(strtolower($data->company_name)); ?>" >
              </td>
              <td class="text-right pr-2" ><?php echo e(number_format($data->newPending + $data->oldPending,2)); ?></td>
              <td class="text-right pr-2" ><?php echo e(number_format($data->authorizedPending,2)); ?></td>
              <td class="text-center">
                <button type="button" class="btn btn-sm btn-primary" onclick="detailsf('<?php echo e($data->customer_id); ?>')" title="Click for bill details" ><i class="fa fa-eye" ></i></button>
                <i class="fa fa-print btn btn-sm btn-primary" onclick="billPrint('<?php echo e($data->customer_id); ?>')" title="Click for bill print" ></i> 
              </td>
            </tr>            
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
        </tbody>
      </table>
    </div>
  </div>  

  <div class="table-bg mt-2 py-2 row search d-none ">
    <div class="col-md-12">
      <div class="row search_result"></div>
    </div>
  </div>

      
  <div class="modal fade" id="bill_detail" tabindex="-1" role="dialog" aria-labelledby="pendingBillTitle" aria-hidden="true">         
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="pendingBillTitle">Pending Bill Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>          
        </div>
        <div class="modal-body ">   
          <h4><span class="factory_show text-capitalize" ></span></h4>  
          <form action="<?php echo e(route('report.bad-debt-store')); ?>" method="post" id="badDebtForm" autocomplete="off" >
            <?php echo csrf_field(); ?>          
            <table class="table table-striped table-hover table-bordered" >
              <thead class="text-center bg-primary " >
                <th class="align-middle" >SL#</th>
                <th class="align-middle" >Bill</th>
                <th class="align-middle" >Bill Amount</th>
                <th class="align-middle" >Vat Amount</th>
                <th class="align-middle" >Paid Amount</th>
                <th class="align-middle" >Vat Deduct</th>
                <th class="align-middle" >Bad Debt</th>
                <th class="align-middle" >Due Amount</th>
                <?php if(Auth::user()->user_type == 'management'): ?>
                  <th class="align-middle" style="width: 120px;" >Bad Debt</th>
                <?php endif; ?>
              </thead>
              <tbody class="result" ></tbody>
            </table> 
            <div class="form-group mx-3 <?php echo e(Auth::user()->user_type == 'management'? 'd-block':'d-none'); ?>">
              <label for="note" class="font-weight-bold mb-0">Bad Debt Note:</label>
              <input type="text" name="note" placeholder="Write bad debt note" id="note" class="form-control" >
            </div>
          </form>
        </div>        
        <div class="modal-footer">          
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <?php if(Auth::user()->user_type == 'management'): ?>
            <button type="button" class="btn btn-primary bad_btn" onclick="bad_debt_dubmitf()" >Save Bad Debt</button> 
          <?php endif; ?>               
        </div>
      </div>
    </div>
  
  </div>
  

    
  <div class="modal fade" id="single_bill_dtls" tabindex="-1" role="dialog" aria-labelledby="single_bill_dtlsTitle" aria-hidden="true" >           
    <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="single_bill_dtlsTitle">Bill Detail</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="sing_bill_result"></div>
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
      "order": [[ 0, "asc" ]],
      paging: false
    });

    $('.date').datepicker({ 
      format: 'dd-mm-yyyy',
      endDate: new Date(), 
    });
    var token = $('#token').val();

    /// details function
    function detailsf(factory_id) {
      var company = $('.factory_show'+factory_id).val();
      var formData = $('#searchForm').serialize()+ "&orginal_factory_id=" + factory_id;
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.pending_bill_details')); ?>",
        data: formData,
        success:function(result){
          $('.result').html(result);
          $('#bill_detail').modal('show');
          $('.factory_show').text(company);
        }
      });      
    }

    // function single_bill_dtlsf(bill_no) {
    //   $.ajax({
    //     type:"post",
    //     url:"<?php echo e(route('report.pending_sing_bill_details')); ?>",
    //     data:{
    //       'bill_no':bill_no, '_token':token,
    //     },
    //     success:function(result){
    //       $('.sing_bill_result').html(result);
    //       $('#single_bill_dtls').modal('show');        
    //     }

    //   });      
    // }

      // single bill details function
    function single_bill_dtlsf(bill_no) {
      $.ajax({
        type:"post",
        url:"<?php echo e(route('report.bill_show')); ?>",
        data:{
          'bill_no':bill_no, '_token':token,
        },
        success:function(result){
          $('.sing_bill_result').html(result);
          $('#single_bill_dtls').modal('show');
        }
      });      
    }

    // bill search functin
    // search by factory, date and stock type
    // when change any option then auto call search function
    function searchf() {
     var data = $('#searchForm').serialize();
      if (factory_id == '') {
        $('.default').removeClass('d-none');
        $('.search').addClass('d-none');
        $('.search_result').html('');
      }else{
        $.ajax({
          type:"post",
          url:"<?php echo e(route('report.pending_bill_search')); ?>",
          data:data,
          success:function(result){
            if (result == 0) {
              $('.default').removeClass('d-none');
              $('.search').addClass('d-none');
              $('.search_result').html('');
            }else{
              $('.search').removeClass('d-none');
              $('.search_result').html(result);
              $('.default').addClass('d-none');
              $('#billResultTable').DataTable();
            }            
          }
        });
      }      
    }  

    // stock change function
    // function  stock(){
    //   searchf();
    // }
    
    // bill print function
    function billPrint(factory) {      
      var con = confirm(' Are you want to print all pending bill?');      
      if (con) {
        window.open("/report/pending_bill_print/"+factory);
      }           
    }

    // bill daybox function
    function bill_daysboxf() {
      var bill_days = $('.bill_days').val();
      if ($('.bill_daysBox').is(':checked')) {
        $('.bill_daysBox').val(bill_days);
      }else{
        $('.bill_daysBox').val(0);
        $('.bill_days').val(0);
      }
      searchf();
    } 

    // factory 
    function factory_boxf() {
      var factory_id = $('.factory_id').val();
      if ($('.factory_idBox').is(':checked')) {
        $('.factory_idBox').val(factory_id);
      }else{
        $('.factory_idBox').val('');
      }
      searchf();
    }
    // date change function 
    function dateboxf() {
      var date = $('#date').val();
      if ($('.dateBox').is(':checked')) {
        $('.dateBox').val(date);
      }else{
        $('.dateBox').val('');
      }
      searchf();
    }


    /// factory change function
    function factoryf(factory_id) {
      if (factory_id.length) {
        $('.factory_idBox').val(factory_id).prop('checked',true);
      }else{
        $('.factory_idBox').val('').prop('checked',false);;
      }
      searchf();
    } 
    
    
    var token = $('#token').val();

    // function bill_printf(bill_no) {      
    //   $.ajax({
    //     type:'post',
    //     url:"'report.print_bill_check'",
    //     data:{
    //       'bill_no':bill_no, '_token':token,
    //     },
    //     success:function(result){
    //       if (result == 2) {
    //         swal({
    //           title: "This Bill not Authorized!!!!!"
    //         });
    //       }else if(result == 1){            
    //         window.open("/report/bill_details/"+bill_no);
    //       }else{
    //         swal({
    //           title: "Already 3 time printing!!!!!"
    //         });
    //       }
    //     },
        
    //   });
    // }
    
    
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


    // bad bedt function
    function bad_debtf(bill_no) {
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
      var bad_debt = $('.bad_debt'+bill_no).val();        
      var due_amount = $('.due_amount'+bill_no).val();        
      
      if (bad_debt.match(exp)) {
        swal('Oops!!! You Enter Invalid amount.'); 
        $('.bad_debt'+bill_no).val(0);
      }else{
        if (bad_debt == '') {
          bad_debt = 0;
        }
        if (parseFloat(bad_debt)>parseFloat(due_amount)) {
          swal('Oops!!! Bad debt amount is grather than due amount.'); 
          $('.bad_debt'+bill_no).val(0);
        }       
      }
    }

    // bad debt submit function
    function bad_debt_dubmitf() {
      var total = 0;
      $('.bad_debt').each(function(){
        var bad_debt = $(this).val();
        if (bad_debt == '') {
          bad_debt = 0;
        }
        total = parseFloat(total) + parseFloat(bad_debt);
      });
      if (parseFloat(total)>0) {
        swal({
          title: "Are you sure?",
          text: "You want to save bad debt!",
          icon: "warning",
          buttons: ["No", "Yes, Save Bad Debt"],
          dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
            $('.bad_btn ').attr('disabled','disabled');
            $('#badDebtForm').submit();
          }
        });
      }else{
        swal({
          title: "REQUIRED",
          text: "Bad debt amount is required!",
          icon: "warning",
          dangerMode: true,
        })
      }      
    }

    $( document ).ready(function() {
      $('.date').on('change',function(){
        $('#dateBox').val($(this).val()).prop('checked',true);
        searchf();
      });
    });


  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/pending_bill_report.blade.php ENDPATH**/ ?>