

<?php $__env->startSection('title', 'Approve | Pending Bill'); ?>

<?php $__env->startPush('css'); ?>
    <style>
    
    .checked{
      position: fixed;
      right: 10%;
      top: 20px;
      z-index: 999;
    }

    .carousel-control-prev, .carousel-control-next{
      width: 50px; background: black;
    }

      .page{        
        width: 21cm;
        height: auto;
        padding: 1.50cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);  
        margin-left: auto;
        margin-right: auto;    
      }

      .header{        
        width: 100%;
        height: 7.5cm;
      }

      .content{        
        width: 100%;
        height: auto;
        background: ;              
      }

      .footer{        
        width: 100%;
        height: 2cm;           
      }

      .banner{
        width: 100%;
        border-bottom: 1px solid;
        height: 2.30cm;
      }

      .table td{
        padding: 0;
        border: 1px solid;
      }
      .table td p{
        line-height: 15px;
        margin: 0;
        padding: 0;
        margin-left: 5px;
      }
    </style>


<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Pending Bill </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Pending Bill</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
  <div class="slider-area">    
    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
        <?php $__currentLoopData = $bills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$bill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>  
          <div class="carousel-item <?php if($key == 0): ?> active <?php endif; ?> " data-interval="10000">             
            <div class="page">
              <div class="header">
                <div class="banner">
                  <div class="align-middle" style="display: block; width: 100%; ">
                    <p class="p-1 m-0 font-weight-bold text-white d-inline-flex bg-primary" >
                      <?php if($bill->bill_type == 'advanced_bill'): ?>
                        N. B: Advanced New Bill.
                      <?php elseif($bill->bill_type == 'backup_purpose'): ?>
                        N. B: Backup Purpose Challan(Returnable).
                      <?php elseif($bill->bill_type == 'gift_purpose_bill'): ?>                          
                        N. B: Gift Purpose Challan.
                      <?php elseif($bill->bill_type == 'new_bill'): ?>
                        N. B: Bill Purpose.
                      <?php elseif($bill->bill_type == 'repair_bill'): ?>
                        N. B: Repair Purpose Bill.
                      <?php elseif($bill->bill_type == 'repair_warranty_purpose_bill'): ?>
                        N. B: Repair warranty Purpose challan.                                
                      <?php elseif($bill->bill_type == 'return_purpose_bill'): ?>
                        N. B: Return Purpose Challan.
                      <?php elseif($bill->bill_type == 'software_setup_purpose'): ?>                          
                        N. B: Software Setup Purpose Bill.
                      <?php elseif($bill->bill_type == 'test_purpose_bill'): ?>                          
                        N. B: Test Purpose Challan.
                      <?php elseif($bill->bill_type == 'warranty_purpose_bill'): ?>                          
                        N. B: Warranty Purpose Challan.
                      <?php elseif($bill->bill_type == 'warranty_purpose_replacement'): ?>                          
                        N. B: Warranty Purpose Replacement Challan.
                      <?php elseif($bill->bill_type == 'return_to_supplier'): ?>                          
                        N. B: Product Return To Supplier Challan.
                      <?php else: ?>
                        N. B: Bill Purpose.
                      <?php endif; ?>
                    </p>
                    <img src="<?php echo e(asset('/images/logo/logo.jpg')); ?>" alt="solver logo" height="80px" width="400px" style="float: right; margin-left: 10px;" >
                  </div>
                </div>
                <div class="2nd" style="width: 100%; height: 1.50cm;">
                  <div class="2nd-left" style="width: 45%; float: left; font-weight: bold;">
                    Bill Date: <?php echo e(date('F d, Y', strtotime($bill->bill_date))); ?>

                  </div>
                  <div class="2nd-right" style="width: 55%; float: right;">
                    <div class="factory" style="width: 50%; float: left;">
                      <span style="border-bottom: 1px solid; font-weight: bold; text-transform: uppercase;">Customer Copy</span>
                    </div>
                    <div class="no" style="width: 50%; float: right; ">
                      <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; ">
                        <span style="width: 75px; display: inline-block; font-weight: bold;">Bill No</span>: <?php echo e($bill->bill_no); ?>

                      </p>
                      <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; ">
                        <?php
                          $challanArray = $bill->challan->toArray();
                          $challanNos = array_column($challanArray,'challan_no');
                        ?>   
                       <span style="width: 75px; display: inline-block; font-weight: bold;">Challan No</span>: <?php echo e(implode(', ',$challanNos)); ?>

                      </p> 
                    </div>
                  </div>
                </div>
                <div class="address" style="text-transform: uppercase;">
                  <h6 style="line-height: 16px; margin: 0; padding: 0; ">To</h6>
                  <h6 style="line-height: 16px; margin: 0; padding: 0;"><?php echo e($bill->factory->company_name); ?> </h6>
                  <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px;">Address: <?php echo e($bill->factory->location); ?></p>
                  <p style="margin: 0; padding: 0; line-height: 15px;">
                    <span style="width: 80px; display: inline-block;">Kind Attn</span> 
                    <span>: <?php echo e($bill->factory->attn_name); ?></span>
                  </p>
                  <p style="margin: 0; padding: 0; line-height: 15px;">
                    <span style="width: 80px; display: inline-block;">CC </span> 
                    <span>: <?php echo e($bill->factory->cc_name); ?></span>
                  </p>                  
                  <h6 style="font-weight: bold; text-align: center;">
                    <span style="border-bottom: 1px solid;">Bill</span>
                  </h6>
                </div>
              </div>
              <div class="content">
                <table class="table table-bordered">
                  <tr class="text-center text-capitalize" style="font-size: 13px; font-weight: bold;">
                    <td style="width: 40px; padding: 5px;" >SL#</td>
                    <td style="padding: 5px;" >Description</td>
                    <td style="width: 100px; padding: 5px;" >Warranty</td>
                    <td style="width: 100px; padding: 5px;" >Quantity</td>
                    <td style="width: 110px; padding: 5px;" >Unit Price(<?php echo e($bill->currency_info->currency); ?>)</td>
                    <td style="width: 130px; padding: 5px;" >Total Amount(<?php echo e($bill->currency_info->currency); ?>)</td>
                  </tr>
                  <tbody style="border: 1px solid;" >
                    <?php $__currentLoopData = $bill->products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php
                        $serials = App\Model\Bill_product_serial::where('company_id', Auth::user()->company_id)->where('bill_no', $value->bill_no)->where('product_id', $value->product_id)->get();
                      ?>
                      <tr class="text-center">                  
                        <td style="width: 40px;" class="align-middle" ><?php echo e(++$key); ?></td>
                        <td class="text-left ">
                          <p style="font-size: 14px; font-weight: bold;">
                            <?php if( $value->category_name == 'Inverter'): ?>
                              <?php echo e($value->category_name); ?><br>
                            <?php elseif($value->sub_cat_name == $value->product_name): ?>

                            <?php else: ?>
                              <?php echo e($value->sub_cat_name); ?> <br>
                            <?php endif; ?>
                          </p>
                          <p style="font-size: 14px; font-weight: bold;">
                            <?php if($value->name_type == 'Model'): ?>
                              Model: <?php echo e($value->product_name); ?>

                            <?php elseif($value->name_type == 'Size'): ?>
                              Size: <?php echo e($value->product_name); ?>

                            <?php elseif($value->name_type == 'Capacity'): ?>
                              Capacity: <?php echo e($value->product_name); ?>

                            <?php else: ?>
                              <?php echo e($value->product->product_name); ?>

                            <?php endif; ?>
                          </p>                    
                          <div  style="font-size: 14px; font-weight: bold;">
                            <?php echo $value->description; ?>

                          </div> 
                          <?php $__currentLoopData = $serials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $serial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($serial->product_sl != 'S0'): ?>
                              <p class="font-weight-bold">Serial: <?php echo e($serial->product_sl); ?></p>
                            <?php endif; ?>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                          <p  style="font-size: 11px;">
                            Brand: <?php echo e($value->brand_name); ?>

                          </p>
                          <?php if($bill->bill_type == 'repair_bill'): ?>                    
                           <p  style="font-size: 14px; font-weight: bold;">
                            Repair Cost
                          </p>
                          <?php endif; ?>
                        </td>
                        <td style="width: 50px;"><?php echo e($value->warranty); ?></td>
                        <td style="width: 50px;" class="align-middle" ><?php echo e($value->qty); ?></td>
                        <td style="width: 110px;" class="align-middle" ><?php echo e(number_format($value->unit_price,2)); ?></td>
                        <td style="width: 130px;" class="align-middle" ><?php echo e(number_format($value->unit_price * $value->qty,2)); ?></td>
                      </tr>               
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td colspan="5" style="padding-right: 5px; text-align: right; font-weight: bold;">Total Amount:</td>
                      <td style="text-align-last: center; font-weight: bold;" ><?php echo e(number_format($bill->total_amount + $bill->discount,2)); ?></td>
                    </tr>
                    <tr>
                      <td colspan="5" style="padding-right: 5px; text-align: right; font-weight: bold;">Discount:</td>
                      <td style="text-align-last: center; font-weight: bold;" ><?php echo e(number_format($bill->discount,2)); ?></td>
                    </tr>
                    <tr>
                      <td colspan="5" class="text-capitalize" style="padding-right: 5px; text-align: right; font-weight: bold;"><?php echo e(strtolower(str_replace("_", " ", $bill->vat_type))); ?> <?php echo e(number_format($bill->vat,2)); ?>%:</td>
                      <td style="text-align-last: center; font-weight: bold;" ><?php echo e(number_format($bill->vat_amount,2)); ?></td>
                    </tr>
                    <tr>
                      <td colspan="5" style="padding-right: 5px; text-align: right; font-weight: bold;">Grand Amount:</td>
                      <td style="text-align-last: center; font-weight: bold;" ><?php echo e(number_format($bill->grand_amount,2)); ?></td>
                    </tr>
                    <tr>
                      <td class="font-weight-bold text-capitalize" colspan="6">In Word: <?php echo e(NumConvert::word($bill->grand_amount)); ?> <?php echo e($bill->currency_info->currency); ?></td>
                    </tr>
                  </tbody>
                </table>
                <div class="terms-condition">
                  <span style="font-weight: bold; border-bottom: 1px solid;">Terms & Conditions</span> <br>
                  1. Payment: <?php echo e($bill->payment->payment); ?> <br>            
                  2. Delivery: <?php echo e($bill->delivery->delivery); ?> <br>            
                  3. If deduct any amount for VAT or TAX purpose, please attach the vat or tax copy with bill.<br>
                  4. Account Name: SOLVER<br> 
                  5. Client has to provide its BIN no. <br> 
                  <?php if($bill->vat_amount > 0): ?> 
                    6. VAT included.
                  <?php endif; ?>
                </div>  
              </div>
              <div class="footer">
                <div class="author"  style="width: 100%; margin-top: 30px;">
                  <div class="prepared" style="width: 45%; float: left;">
                    <span style="border-top: 1px solid; font-weight: bold;">PREPARED BY </span><br>
                    <span class="text-capitalize fw-bold" ><?php echo e($bill->prepared->first_name); ?> <?php echo e($bill->prepared->last_name); ?></span>
                  </div>                  
                  <div style="width: 55%; float: right;">                  
                    <span style=" text-align: left; font-weight: bold;"> 
                        <span style="border-top: 1px solid;" >CHECKED BY</span> <br>
                      <?php echo e($bill->checked->first_name); ?> <?php echo e($bill->checked->last_name); ?>

                    </span>
                    <span style="border-top: 1px solid; float: right; font-weight: bold;">AUTHORIZED BY </span>                  
                  </div>                  
                </div>
                <div class="footer-address" style="width: 100%; float: left;">
                  <p style="text-align: center; margin: 0; font-size: 10px; ">Office: Flat-A5/B5, ABC SKYRISE, House-26, Shahjalal Avenue, Sector-4, Uttara, Dhaka-1230, Bangladesh.</p>
                  <p style="text-align: center; padding: 0; line-height: 2px; font-size: 10px; margin-bottom: 0; ">Phone: +88 02 8933183, Fax: +88 02 8933183, E-mail: info@solverbd.com</p>
                  <a href="<?php echo e(route('report_approve.bill_approve',$bill->bill_no)); ?>" class="btn btn-sm btn-primary d-block mt-3">Approve</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = $challans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$challan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>   
          <div class="carousel-item <?php echo e(count($bills)>0? '':(($key==0)? 'active':'')); ?> " data-interval="10000">            
            <div class="page">
              <div class="header">
                <div class="banner">
                  <div class="align-middle" style="display: block; width: 100%; ">
                    <p class="p-1 m-0 font-weight-bold text-white d-inline-flex bg-primary" >
                      <?php if($challan->challan_type == 'advanced_bill'): ?>
                        N. B: Advanced New Challan.
                      <?php elseif($challan->challan_type == 'backup_purpose'): ?>
                        N. B: Backup Purpose Challan(Returnable).
                      <?php elseif($challan->challan_type == 'gift_purpose_bill'): ?>                          
                        N. B: Gift Purpose Challan.
                      <?php elseif($challan->challan_type == 'new_bill'): ?>
                        N. B: Bill Purpose.
                      <?php elseif($challan->challan_type == 'repair_bill'): ?>
                        N. B: Repair Purpose Challan.
                      <?php elseif($challan->challan_type == 'repair_warranty_purpose_bill'): ?>
                        N. B: Repair warranty Purpose challan.                                
                      <?php elseif($challan->challan_type == 'return_purpose_bill'): ?>
                        N. B: Return Purpose Challan.
                      <?php elseif($challan->challan_type == 'software_setup_purpose'): ?>                          
                        N. B: Software Setup Purpose Challan.
                      <?php elseif($challan->challan_type == 'test_purpose_bill'): ?>                          
                        N. B: Test Purpose Challan.
                      <?php elseif($challan->challan_type == 'warranty_purpose_bill'): ?>                          
                        N. B: Warranty Purpose Challan.
                      <?php elseif($challan->challan_type == 'warranty_purpose_replacement'): ?>                          
                        N. B: Warranty Purpose Replacement Challan.
                      <?php elseif($challan->challan_type == 'return_to_supplier'): ?>                          
                        N. B: Product Return To Supplier Challan.
                      <?php else: ?>
                        N. B: Bill Purpose.
                      <?php endif; ?>
                    </p>
                    <img src="<?php echo e(asset('/images/logo/logo.jpg')); ?>" alt="solver logo" height="80px" width="400px" style="float: right; margin-left: 10px;" >
                  </div>
                </div>
                <div class="2nd" style="width: 100%; height: 1.50cm;">
                  <div class="2nd-left" style="width: 45%; float: left; font-weight: bold;">
                    Challan Date: <?php echo e(date('F d, Y', strtotime($challan->challan_date))); ?>

                  </div>
                  <div class="2nd-right" style="width: 55%; float: right;">
                    <div class="factory" style="width: 50%; float: left;">
                      <span style="border-bottom: 1px solid; font-weight: bold; text-transform: uppercase;">Customer Copy</span>
                    </div>
                    <div class="no" style="width: 50%; float: right; ">
                      <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; ">
                        <span style="width: 75px; display: inline-block; font-weight: bold;">Challan No</span>: <?php echo e($challan->challan_no); ?>

                      </p>
                      <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; ">
                        <span style="width: 75px; display: inline-block; font-weight: bold;">Bill No</span>: <?php echo e($challan->bill_no); ?>

                      </p> 
                    </div>
                  </div>
                </div>
                <div class="address" style="text-transform: uppercase;">
                  <h6 style="line-height: 16px; margin: 0; padding: 0; ">To</h6>
                  <h6 style="line-height: 16px; margin: 0; padding: 0;"><?php echo e($challan->factory->company_name); ?> </h6>
                  <p style="line-height: 16px; margin: 0; padding: 0; margin-bottom: 10px;">Address: <?php echo e($challan->factory->location); ?></p>
                  <p style="margin: 0; padding: 0; line-height: 15px;">
                    <span style="width: 80px; display: inline-block;">Kind Attn</span> 
                    <span>: <?php echo e($challan->factory->attn_name); ?></span>
                  </p>
                  <p style="margin: 0; padding: 0; line-height: 15px;">
                    <span style="width: 80px; display: inline-block;">CC </span> 
                    <span>: <?php echo e($challan->factory->cc_name); ?></span>
                  </p>                  
                  <h6 style="font-weight: bold; text-align: center;">
                    <span style="border-bottom: 1px solid;">Challan</span>
                  </h6>
                </div>
              </div>
              <div class="content">
                <table class="table table-bordered">
                  <tr class="text-center text-capitalize" style="font-size: 13px; font-weight: bold;">
                    <td style="width: 40px; padding: 5px;" >SL#</td>
                    <td style="padding: 5px;" >Description</td>
                    <td style="width: 100px; padding: 5px;" >Brand</td>
                    <td style="width: 100px; padding: 5px;" >Warranty</td>
                    <td style="width: 100px; padding: 5px;" >Quantity</td>
                  </tr>
                  <tbody style="border: 1px solid;" >
                    <?php $__currentLoopData = $challan->products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php
                        $serials = App\Model\Bill_product_serial::where('company_id', Auth::user()->company_id)->where('challan_no', $value->challan_no)->where('product_id', $value->product_id)->get();
                      ?>
                      <tr class="text-center">                  
                        <td style="width: 40px;" class="align-middle" ><?php echo e(++$key); ?></td>
                        <td class="text-left ">
                          <p style="font-size: 14px; font-weight: bold;">
                            <?php if( $value->category_name == 'Inverter'): ?>
                              <?php echo e($value->category_name); ?><br>
                            <?php elseif($value->sub_cat_name == $value->product_name): ?>

                            <?php else: ?>
                              <?php echo e($value->sub_cat_name); ?> <br>
                            <?php endif; ?>
                          </p>
                          <p style="font-size: 14px; font-weight: bold;">
                            <?php if($value->name_type == 'Model'): ?>
                              Model: <?php echo e($value->product_name); ?>

                            <?php elseif($value->name_type == 'Size'): ?>
                              Size: <?php echo e($value->product_name); ?>

                            <?php elseif($value->name_type == 'Capacity'): ?>
                              Capacity: <?php echo e($value->product_name); ?>

                            <?php else: ?>
                              <?php echo e($value->product->product_name); ?>

                            <?php endif; ?>
                          </p>                    
                          <div  style="font-size: 14px; font-weight: bold;">
                            <?php echo $value->description; ?>

                          </div> 
                          <?php $__currentLoopData = $serials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $serial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($serial->product_sl != 'S0'): ?>
                              <p class="font-weight-bold">Serial: <?php echo e($serial->product_sl); ?></p>
                            <?php endif; ?>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                          <?php if($challan->bill_type == 'repair_bill'): ?>                    
                           <p  style="font-size: 14px; font-weight: bold;">
                            Repair Cost
                          </p>
                          <?php endif; ?>
                        </td>
                        <td style="width: 50px;"><?php echo e($value->brand_name); ?></td>
                        <td style="width: 50px;"><?php echo e($value->warranty); ?></td>
                        <td style="width: 50px;" class="align-middle" ><?php echo e($value->qty); ?></td>
                      </tr>               
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </tbody>
                </table> 
              </div>
              <div class="footer">
                <div class="author"  style="width: 100%; margin-top: 30px;">
                  <div class="prepared" style="width: 45%; float: left;">
                    <span style="border-top: 1px solid; font-weight: bold;">PREPARED BY </span><br>
                    <span class="text-capitalize fw-bold" ><?php echo e($challan->prepared->first_name); ?> <?php echo e($challan->prepared->last_name); ?></span>
                  </div>                  
                  <div style="width: 55%; float: right;">                  
                    <span style="text-align: left; font-weight: bold;"> 
                        <span style="border-top: 1px solid;" >CHECKED BY</span> <br>
                      <?php echo e($challan->checked->first_name); ?> <?php echo e($challan->checked->last_name); ?>

                    </span>
                    <span style="border-top: 1px solid; float: right; font-weight: bold;">AUTHORIZED BY </span>                  
                  </div>                  
                </div>
                <div class="footer-address" style="width: 100%; float: left;">
                  <p style="text-align: center; margin: 0; font-size: 10px; ">Office: Flat-A5/B5, ABC SKYRISE, House-26, Shahjalal Avenue, Sector-4, Uttara, Dhaka-1230, Bangladesh.</p>
                  <p style="text-align: center; padding: 0; line-height: 2px; font-size: 10px; margin-bottom: 0; ">Phone: +88 02 8933183, Fax: +88 02 8933183, E-mail: info@solverbd.com</p>
                  <a href="<?php echo e(route('report_approve.challan_approve',$challan->challan_no)); ?>" class="btn btn-sm btn-primary d-block mt-3">Approve</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
      </a>
      <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
      </a>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
   <!-- Jquery DataTable Plugin Js -->
  
  <script>
    
    var token = $('#token').val();
    $('.carousel').carousel({
      interval: false,
    });


  </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/approve/pending_bill.blade.php ENDPATH**/ ?>