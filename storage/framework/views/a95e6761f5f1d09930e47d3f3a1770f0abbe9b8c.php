

<?php $__env->startSection('title', 'Report | Bill Wise Spare Parts Report Print'); ?>

<?php $__env->startPush('css'); ?>
  
   <style>
      .page{        
        /*width: 21cm;
        height: 37cm;*/
        padding-left: 1cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        margin: 0 auto;      
      }

      .table td{
        border: 1px solid;
      }

    
      @page  {
        margin-left: 10px;
        margin-top: 15px;
      }
      
      
      @page  :top {
          margin-top: 10px;
      }

      @media  print {
        .page {
          margin-top:10px;
          border: initial;
          border-radius: initial;
          width: initial;
          min-height: initial;
          box-shadow: initial;
          background: initial;
          page-break-after: always;
        }
      }
    </style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title">
    <div>
      <h1><i class="fa fa-th-list"></i> Bill Wise Spare Parts Report Print </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="#">Proft Calculaton</a></li>
      <li class="breadcrumb-item active">Bill Wise Spare Parts Report Print</li>
    </ul>
   
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


    <div class="page">
      <div class="col-md-12 mt-5" id="page" >
        <h2 class="text-center">
          <span style="border-bottom: 1px solid" >Bill Wise Spare Parts Sales Report</span>
        </h2>
        <h6 class="" >
          <span class="float-left" >Report from <?php echo e($from_date); ?> to <?php echo e($to_date); ?></span> <span class="float-right" >Report Print Date: <?php echo e(date('F d, Y')); ?></span>
        </h6>

        <table class=" table table-hover " style="font-size:10px; line-height:12px;" >
          <thead class="text-center font-weight-bold" style="border-bottom: 1px solid black;" >      
            <th class="align-middle text-center px-1 py-0" style="width: 160px; border: 1px solid black;" >Product</th>
            <th class="align-middle text-center px-1 py-0" style="width: 50px; border: 1px solid black;" >Sell Qty</th>   
            <th class="align-middle text-center px-1 py-0" style="width: 50px; border: 1px solid black;" >Return Qty</th>     
            <th class="align-middle text-center px-1 py-0" style="border: 1px solid black; width: 50px;" >Purchase Price</th>
            <th class="align-middle text-center px-1 py-0" style="border: 1px solid black; width: 50px;" >Sell Price</th>
            <th class="align-middle text-center px-1 py-0" style="border: 1px solid black; width: 50px;" >Discount</th>  
            <th class="align-middle text-center px-1 py-0" style="border: 1px solid black; width: 50px;" >Vat Amount</th>  
            <th class="align-middle text-center px-1 py-0" style="border: 1px solid black; width: 50px;" >Grand Amount</th>  
            <th class="align-middle text-center px-1 py-0" style="border: 1px solid black; width: 50px;" >Due Amount</th> 
            <th class="align-middle text-center px-1 py-0" style="border: 1px solid black; width: 50px;" >Profit</th>   
            <th class="align-middle text-center px-1 py-0" style="border: 1px solid black; width: 50px;" >Vat Deduct</th>   
              
            <th class="align-middle text-center px-1 py-0" style="border: 1px solid black; width: 50px;" >Bad Debt</th>   
            <th class="align-middle text-center px-1 py-0" style="width: 50px; border: 1px solid black;" >Remark</th>   
          </thead>
          <tbody class="all_data">
            <?php $__currentLoopData = $bill; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ky=>$data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $product = App\Model\Bill_detail::with('product')->where('company_id', $company_id)->where('bill_no',$data->bill_no)->get();

                $key = 0;
                $total_profit = 0;
                $net_return = 0;
              ?>

                                 
              <tr>
                <td class="text-center px-1 py-0"   >Date: <?php echo e($data->created_at->format('d/m/Y')); ?></td>
                <td class="px-1 py-0 pl-1" colspan="12" >Factory: <?php echo e($data->factory->company_name); ?>(<?php echo e($data->bill_no); ?>)</td>
              </tr>  
                

              <?php $__currentLoopData = $product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$data_pro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                  if ($data->bill_type == 'new_bill') {
                    $purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('product_id', $data_pro->product_id)->sum('total_actual_price');

                    $total_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->sum('total_actual_price');

                    $total_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->sum('total_sell_price');
                    $purchase_price = round($purchase/$data_pro->qty);

                  }else{
                    $req = App\Model\Requisition_detail::where('company_id', $company_id)->where('req_no',$data->req_no)->where('product_id', $data_pro->product_id)->first();
                    $total_purchase = App\Model\Requisition_detail::where('company_id', $company_id)->where('req_no',$data->req_no)->sum('unit_price');

                    $purchase_price = $req->unit_price;
                    $total_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->sum('total_sell_price');                   
                  }

                  $return_qty = App\Model\Sales_return_detail::where('company_id', $company_id)->where('bill_no',$data->bill_no)->where('product_id', $data_pro->product_id)->sum('qty');
                  // $return_qty = 0;
                  $return_amount = $data_pro->sell_price * $return_qty;               
                  
                ?>

                <?php if($key == 0): ?>
                  <?php
                    if ($data->bill_type == 'new_bill') {
                      $total_purchase = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->sum('total_actual_price');

                      $total_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->sum('total_sell_price');
                      

                    }else{
                      $total_purchase = App\Model\Requisition_detail::where('company_id', $company_id)->where('req_no',$data->req_no)->sum('unit_price');
                      $total_sell = App\Model\Product_sale_view::where('company_id', $company_id)->where('bill_no',$data->bill_no)->sum('total_sell_price');                   
                    }
                    $total_profit += ($total_sell - $total_purchase);
                    $net_return += $return_amount;                 
                    
                  ?>
                <?php endif; ?> 

                <tr> 
                  <td class="px-1 py-0" style="width: 160px;" >
                    <p style="padding: 0; margin: 0;">
                      <?php if( $data_pro->product_detail->category_name == 'Inverter'): ?>
                            <?php echo e($data_pro->product_detail->category_name); ?><br>
                      <?php elseif($data_pro->product_detail->sub_cat_name == $data_pro->product_detail->product_name): ?>
                      <?php else: ?>
                        <?php echo e($data_pro->product_detail->sub_cat_name); ?> <br>
                      <?php endif; ?>
                    </p>                  

                    <p style="padding: 0; margin: 0;">
                      <?php if($data_pro->product_detail->name_type == 'Model'): ?>
                        Model: <?php echo e($data_pro->product->product_name); ?>

                      <?php elseif($data_pro->product_detail->name_type == 'Size'): ?>
                        Size: <?php echo e($data_pro->product_detail->product_name); ?>

                      <?php elseif($data_pro->product->name_type == 'Capacity'): ?>
                        Capacity: <?php echo e($data_pro->product_detail->product_name); ?>

                      <?php else: ?>
                        <?php echo e($data_pro->product_detail->product_name); ?>

                      <?php endif; ?>
                    </p>

                    <?php if( $data_pro->product_detail->category_name == 'Inverter'): ?>
                      <p style="padding: 0; margin: 0;" >Capacity: <?php echo e($data_pro->product_detail->sub_cat_name); ?> </p>
                    <?php endif; ?>

                    <?php if(strtolower($data_pro->product->brand->brand_name) != 'any'): ?>
                      <p  style=" padding: 0; margin: 0;">
                       Brand:<?php echo e($data_pro->product_detail->brand_name); ?>

                      </p>
                    <?php endif; ?>
                  </td>
                  <td class="px-1 py-0" style="width: 50px;" ><?php echo e(number_format($data_pro->qty)); ?></td>
                  <td class="px-1 py-0" style="width: 50px;" ><?php echo e(number_format($return_qty)); ?></td>
                  <td class="text-right px-1 py-0" ><?php echo e(number_format($purchase_price)); ?></td>                                   
                  <td class="text-right px-1 py-0" ><?php echo e(number_format($data_pro->sell_price)); ?></td>                                   
                  <?php if($key==0): ?>
                    <td class="text-right px-1 py-0" rowspan="<?php echo e(count($product)); ?>" > <?php echo e(number_format($data->discount)); ?> </td>
                    <td class="text-right px-1 py-0" rowspan="<?php echo e(count($product)); ?>" > <?php echo e(number_format($data->vat_amount)); ?> </td>
                    <td class="text-right px-1 py-0" rowspan="<?php echo e(count($product)); ?>" > <?php echo e(number_format($data->grand_amount)); ?> </td>
                    <td class="text-right px-1 py-0" rowspan="<?php echo e(count($product)); ?>" ><?php echo e(number_format($data->due_amount)); ?></td>
                    <td class="text-right px-1 py-0" rowspan="<?php echo e(count($product)); ?>" ><?php echo e(number_format($total_profit)); ?></td>
                    <td  class="text-right px-1 py-0" rowspan="<?php echo e(count($product)); ?>" ><?php echo e(number_format($data->vat_deduct)); ?></td>
                    <td  class="text-right px-1 py-0" rowspan="<?php echo e(count($product)); ?>" ><?php echo e(number_format($data->bad_debt)); ?></td>
                    <td  class="text-right px-1 py-0 text-capitalize" rowspan="<?php echo e(count($product)); ?>" ><?php echo e(str_replace('_', ' ', $data->bill_type)); ?></td>
                  <?php endif; ?>                              
                </tr>                
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
              <?php
                if($data->vat_amount<$data->vat_deduct){
                  $vat = $data->vat_deduct - $data->vat_amount;
                  $net_profit = ($total_profit - ($net_return + $data->bad_debt + $vat));
                }else{
                  $net_profit = ($total_profit - ($net_return + $data->bad_debt));
                }

              ?>
              <tr>
                <td class="text-center px-1 py-0" colspan="9"  >Net Profit:</td>
                <td class="px-1 py-0 pl-1" colspan="4" ><?php echo e(number_format($net_profit)); ?></td>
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

      $(".page").show();
      window.print();

      
      // window.onafterprint = function(){                   
      //  window.close();          
      // }
      
  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/profit_bill_wise_print.blade.php ENDPATH**/ ?>