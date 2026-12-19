

<?php $__env->startSection('title', 'Report | Vat deduct report print'); ?>

<?php $__env->startPush('css'); ?>

  <style>
    .page{
      /*color: red;*/
      /*width: 10.90cm;
      height: 40cm;*/
      padding: 0cm;
      background: white;
      box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
      margin: 0 auto; 
      color: black;
    }

    .bill_page{ 
    width: 21cm;
    height: 37cm;
    padding-right: 0.50cm;
    padding-top: 0.50cm;
    border-radius: 5px;
    background: white;
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    margin: 0 auto;
    padding-left: .50cm; 
  }

  .bill_page .header{ 
    width: 100%;
    max-height: 8cm;
  }

  .bill_page .content{ 
    width: 100%;
    min-height: 31.50cm;

  }
  
  .bill_page .footer{ 
    width: 100%;
    /*height: 2cm;*/
  }

  .bill_page .banner{
    width: 100%;
    border-bottom: 1px solid;
    height: 2.30cm;
  }


  .bill_page .table td{
    padding: 0;
    border: 1px solid;
  }

  .bill_page .table td p{
    line-height: 15px;
    margin: 0;
    padding: 0;
    margin-left: 5px;
  }

     
    @media  print {
      .page {
        margin: 0;
        border: initial;
        border-radius: initial;
        width: initial;
        min-height: initial;
        box-shadow: initial;
        background: initial;
        page-break-after: always;
        color: black;
      }
    }

  </style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title">
    <div>
      <h1><i class="fa fa-th-list"></i> Pendig Bill Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('report.money_receipt_report')); ?>">Pending Bill</a></li>
      <li class="breadcrumb-item active">Pending Bill Report</li>
    </ul>
    
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">

    <div class="page">
      <div class="col-md-12 mt-5" id="page" >
        <h2 class="text-center">
          <span style="border-bottom: 1px solid" >Vat Deduct Report</span>
        </h2>
        <h6 class="text-right" >Report Print Date: <?php echo e(date('F d, Y')); ?></h6>
        <table class="table table-hover table-bordered border-dark  ">
          <thead class="text-center" >       
            <th class="align-middle text-center px-0" >SL#</th>              
            <th class="align-middle text-center px-0" >Factory</th>
            <th class="align-middle text-center px-0" style="width: 130px;" >Bill No</th>
            <th class="align-middle text-center px-0" >Net Amount</th>   
            <th class="align-middle text-center px-0" >Paid Amount</th> 
            <th class="align-middle text-center px-0" >Vat Deduct</th>  
            <th class="align-middle text-center px-0" >Bad Debt</th>  
            <th class="align-middle text-center px-0" style="width: 150px;" >Mobile</th>      
          </thead>
          <tbody>
            <?php $__currentLoopData = $bill; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ky=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <tr class="font-weight-bold" >
                <td class="text-center" ><?php echo e(++$ky); ?></td>
                <td class="" ><?php echo e($data->factory->company_name); ?> </td>              
                <td class="text-center " ><?php echo e($data->bill_no); ?> </td>              
                <td class="text-center " ><?php echo e(number_format($data->grand_amount,2)); ?> </td>              
                <td class="text-center " ><?php echo e(number_format($data->paid_amount,2)); ?></td>

                <td class="text-center " ><?php echo e(number_format($data->vat_deduct,2)); ?> </td>              
                <td class="text-center " ><?php echo e(number_format($data->bad_debt,2)); ?> </td>              
                <td class="text-center " >&nbsp;&nbsp;&nbsp;&nbsp;</td>              
              </tr>             

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>        
          </tbody>
        </table>
      </div>
    </div>
    

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
   <!-- Jquery DataTable Plugin Js -->


  <script src="<?php echo e(asset('/js/print.min.js')); ?>"></script>
    
  <script>

    jQuery(document).bind("keyup keydown", function(e){
        if(e.ctrlKey && e.keyCode == 80){
          alert('Please click print button for print');
          return false;
        }
    });

    var token = $('#token').val();   

    
    $(".page").show();
    window.print(); 
    
   


    window.onafterprint = function(){        
      //window.close();
          
    }


      
  </script>



<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/vat_deduct_report_print.blade.php ENDPATH**/ ?>