<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar">
   <div class="app-sidebar__user">
      <?php if(isset(Auth::user()->image)): ?>
      <?php
        $img = Auth::user()->employee->image ;
      ?>
         <img class="app-sidebar__user-avatar" src="http://account.solverbd.com/<?php echo e($img); ?>" alt="User Image">
      <?php else: ?>
         <img class="app-sidebar__user-avatar" src="https://cdn1.iconfinder.com/data/icons/avatar-2-2/512/Salesman_1-512.png" alt="User Image">
      <?php endif; ?>
      <div>
         <p class="app-sidebar__user-name teu text-capitalize"><?php echo e(Auth::user()->name); ?></p>
      </div>
      
   </div>
   <ul class="app-menu">


     <li class="<?php echo e(Request::is('/')? 'active' : ''); ?>"><a class="app-menu__item <?php echo e(Request::is('/')? 'active':''); ?>" href="<?php echo e(route('.')); ?>"><i class="app-menu__icon fa fa-dashboard"></i><span class="app-menu__label">Dashboard</span></a></li>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isManager')): ?>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isAdmin')): ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSalesManager')): ?>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSeniorManager')): ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>
              
               <li class="treeview <?php echo e(Request::is('setting*')? 'active' : ''); ?>"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-cog"></i><span class="app-menu__label">Setting</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                   <ul class="treeview-menu">    
                    <li>
                      <a class="treeview-item <?php echo e(Request::is('setting/bank')? 'is-expanded':''); ?>" href="<?php echo e(route('setting.bank')); ?>" rel="noopener"><i class="icon fa fa-circle-o"></i>Bank Account</a>
                    </li>
                    
                     <li>
                        <a class="treeview-item <?php echo e(Request::is('setting/mobile-banking-account')? 'is-expanded':''); ?>" href="<?php echo e(route('setting.mobile-banking-account')); ?>" rel="noopener"><i class="icon fa fa-circle-o"></i>Mobile Banking Account</a>
                      </li>
    
                   </ul>
                </li>
                
                  
                <li class="treeview <?php echo e(Request::is('employee*')? 'active' : ''); ?>"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-users"></i><span class="app-menu__label">Employee</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                   <ul class="treeview-menu">    
                     <li>
                      <a class="treeview-item <?php echo e(Request::is('all/employee')? 'is-expanded':''); ?>" href="<?php echo e(route('all.employee')); ?>"><i class="icon fa fa-circle-o"></i> All Employee</a>
                    </li>
                   </ul>
                </li>
    
    
                
                <li class="treeview">
                   <a class="app-menu__item <?php echo e(Request::is('supplier/*')? 'active' : ''); ?>" href="#" data-toggle="treeview">
                   <i class="app-menu__icon fa fa-truck"></i>
                   <span class="app-menu__label">Supplier</span>
                   <i class="treeview-indicator fa fa-angle-right"></i>
                   </a>
                   <ul class="treeview-menu">
                      <li>
                         <a class="treeview-item <?php echo e(Request::is('supplier/supplier-category')? 'is-expanded' : ''); ?>" href="<?php echo e(route('supplier.supplier-category')); ?>">
                         <i class="icon fa fa-circle-o"></i>Supplier Category
                         </a>
                      </li>
                      <li>
                         <a class="treeview-item <?php echo e(Request::is('supplier/create')? 'is-expanded' : ''); ?> " href="<?php echo e(route('supplier.create')); ?>">
                         <i class="icon fa fa-circle-o"></i>Supplier Create
                         </a>
                      </li>
                      <li>
                         <a class="treeview-item <?php echo e(Request::is('supplier/index')? 'is-expanded' : ''); ?>" href="<?php echo e(route('supplier.index')); ?>">
                         <i class="icon fa fa-circle-o"></i>Supplier List
                         </a>
                      </li>
    
                   </ul>
                </li>
    
    
                      
                <li class="treeview <?php echo e(Request::is('product*')? 'active': ''); ?>"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-product-hunt"></i><span class="app-menu__label">Product</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                    <ul class="treeview-menu">
    
                      <li><a class="treeview-item <?php echo e(Request::is('product/utility')? 'is-expanded':''); ?>" href="<?php echo e(route('product.utility')); ?>">
                        <i class="icon fa fa-circle-o"></i>Product Utility</a></li>
    
                      <li><a class="treeview-item <?php echo e(Request::is('product.add')? 'is-expanded':''); ?>" href="<?php echo e(route('product.add')); ?>">
                        <i class="icon fa fa-circle-o"></i>New Product</a></li>
    
                      <li><a class="treeview-item <?php echo e(Request::is('product/all')? 'is-expanded':''); ?>" href="<?php echo e(route('product.all')); ?>">
                        <i class="icon fa fa-circle-o"></i>All Product</a></li>
                    
                      <li><a class="treeview-item <?php echo e(Request::is('product/opening_stock')? 'is-expanded':''); ?>" href="<?php echo e(route('product.opening_stock')); ?>"><i class="icon fa fa-circle-o"></i> Opening Stock </a></li>
    
                      <li><a class="treeview-item <?php echo e(Request::is('product/new_stock')? 'is-expanded':''); ?>" href="<?php echo e(route('product.new_stock')); ?>"><i class="icon fa fa-circle-o"></i> New Stock </a></li>
                    
                     
                    </ul>
                  </li>
                
                  
                <li class="treeview <?php echo e(Request::is('purchase*')? 'active': ''); ?>"><a class="app-menu__item" href="#"  data-toggle="treeview"><i class="app-menu__icon fa fa-shopping-cart"></i><span class="app-menu__label">  Purchase </span><i class="treeview-indicator fa fa-angle-right"></i></a>
                  <ul class="treeview-menu">
                    <li><a class="treeview-item <?php echo e(Request::is('purchase/local-purchase')? 'is-expanded':''); ?>" href="<?php echo e(route('purchase.local-purchase')); ?>">
                      <i class="icon fa fa-circle-o"></i>Local Purchase</a></li>

                    <li><a class="treeview-item <?php echo e(Request::is('purchase/foreign-purchase')? 'is-expanded':''); ?>" href="<?php echo e(route('purchase.foreign-purchase')); ?>">
                      <i class="icon fa fa-circle-o"></i>Foreign Purchase</a></li> 

                    <li><a class="treeview-item <?php echo e(Request::is('purchase/warranty-repair')? 'is-expanded':''); ?>" href="<?php echo e(route('purchase.warranty-repair')); ?>">
                      <i class="icon fa fa-circle-o"></i>Warranty/Repair/Damage Stock</a></li> 
                  </ul>
                </li>
    
                <li ><a class="app-menu__item <?php echo e(Request::is('quotation/create') ? 'active' : ''); ?> " href="<?php echo e(route('quotation.create')); ?>"><i class="app-menu__icon fa fa-quora"></i><span class="app-menu__label">Quotation</span></a></li>

                <li ><a class="app-menu__item <?php echo e(Request::is('quotation/manual-quotation-create') ? 'active' : ''); ?> " href="<?php echo e(route('quotation.manual-quotation-create')); ?>"><i class="app-menu__icon fa fa-quora"></i><span class="app-menu__label">Manual Quotation</span></a></li>

                <li ><a class="app-menu__item <?php echo e(Request::is('requisition*') ? 'active' : ''); ?> " href="<?php echo e(route('requisition.create')); ?>"><i class="app-menu__icon fa fa-registered"></i><span class="app-menu__label">Requisition</span></a></li>
    
                <li><a class="app-menu__item <?php echo e(Request::is('bill/create') ? 'active' : ''); ?> " href="<?php echo e(route('bill.create')); ?>"><i class="app-menu__icon fa fa-btc"></i><span class="app-menu__label">Bill</span></a></li>
                <li><a class="app-menu__item <?php echo e(Request::is('bill/manual_bill') ? 'active' : ''); ?> " href="<?php echo e(route('bill.manual_bill')); ?>"><i class="app-menu__icon fa fa-btc"></i><span class="app-menu__label">Manual Bill</span></a></li>
                
                <li ><a class="app-menu__item <?php echo e(Request::is('workshop-challan/create') ? 'active' : ''); ?> " href="<?php echo e(route('workshop-challan.create')); ?>"><i class="app-menu__icon fa fa-codiepie"></i><span class="app-menu__label">Service Supplier Challan</span></a></li>
    
                <li ><a class="app-menu__item <?php echo e(Request::is('workshop-bill/create') ? 'active' : ''); ?> " href="<?php echo e(route('workshop-bill.create')); ?>"><i class="app-menu__icon fa fa-btc"></i><span class="app-menu__label">Service Supplier Bill</span></a></li>
              
                <li ><a class="app-menu__item <?php echo e(Request::is('money_receipt*') ? 'active' : ''); ?> " href="<?php echo e(route('money_receipt.create')); ?>"><i class="app-menu__icon fa fa-money"></i><span class="app-menu__label">Money Receipt</span></a></li>
    
                <li ><a class="app-menu__item <?php echo e(Request::is('supplier-payment*') ? 'active' : ''); ?> " href="<?php echo e(route('supplier-payment.create')); ?>"><i class="app-menu__icon fa fa-paypal"></i><span class="app-menu__label">Supplier Payment</span></a></li>
                
                <li ><a class="app-menu__item <?php echo e(Request::is('workshop-payment*') ? 'active' : ''); ?> " href="<?php echo e(route('workshop-payment.create')); ?>"><i class="app-menu__icon fa fa-paypal"></i><span class="app-menu__label">Service Supplier Payment</span></a></li>    
                
                <li class="treeview <?php echo e(Request::is('client*')? 'active': ''); ?>"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-industry">  </i><span class="app-menu__label">Factory</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                    <ul class="treeview-menu">
                      <li><a class="treeview-item <?php echo e(Request::is('client/client-group')? 'is-expanded':''); ?>" href="<?php echo e(route('client.client-group')); ?>">
                        <i class="icon fa fa-circle-o"></i>Factory Group</a></li>    
                      <li><a class="treeview-item <?php echo e(Request::is('client/create')? 'is-expanded':''); ?>" href="<?php echo e(route('client.create')); ?>">
                        <i class="icon fa fa-circle-o"></i>Factory</a></li>
                    </ul>
                </li>
    
                <li ><a class="app-menu__item <?php echo e(Request::is('return/sales_return') ? 'active' : ''); ?> " href="<?php echo e(route('return.sales_return')); ?>"><i class="app-menu__icon fa fa-undo"></i><span class="app-menu__label">Sales Return</span></a></li>
    
                <li ><a class="app-menu__item <?php echo e(Request::is('return/purchase_return') ? 'active' : ''); ?> " href="<?php echo e(route('return.purchase_return')); ?>"><i class="app-menu__icon fa fa-exchange"></i><span class="app-menu__label">Purchase Return</span></a></li>
                 
                                     
                <li class="treeview <?php echo e(Request::is('car/*')? 'active': ''); ?>"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-car">  </i><span class="app-menu__label">Car</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                    <ul class="treeview-menu">
                      <li><a class="treeview-item <?php echo e(Request::is('car/add-report')? 'is-expanded':''); ?>" href="<?php echo e(route('car.add-report')); ?>">
                        <i class="icon fa fa-circle-o"></i>Car Add/Report</a></li>
    
                      <li><a class="treeview-item <?php echo e(Request::is('car/cylinder-test/add-report')? 'is-expanded':''); ?>" href="<?php echo e(route('car.cylinder-test.add-report')); ?>">
                        <i class="icon fa fa-circle-o"></i>Cylinder Test Add/Report</a></li>
    
                      <li><a class="treeview-item <?php echo e(Request::is('car/tax-token/add-report')?'is-expanded':''); ?>" href="<?php echo e(route('car.tax-token.add-report')); ?>">
                        <i class="icon fa fa-circle-o"></i>Tax Token Add/Report</a></li> 
                    </ul>
                </li>
                 <!--<li ><a class="app-menu__item <?php echo e(Request::is('bad-debt') ? 'active' : ''); ?> " href="<?php echo e(route('bad-debt.index')); ?>"><i class="app-menu__icon fa fa-exchange"></i><span class="app-menu__label">Bad Debt</span></a></li>-->
               
          
          
                  
                <li class="treeview <?php echo e(Request::is('apps/tada-payment*')? 'active': ''); ?>"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-mobile"></i><span class="app-menu__label">Apps</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                <ul class="treeview-menu">
                  <li><a class="treeview-item <?php echo e(Request::is('apps/tada-payment')? 'is-expanded':''); ?>" href="<?php echo e(URL::to('apps/tada-payment')); ?>">
                    <i class="icon fa fa-circle-o"></i>TA/DA Payment</a></li>
                    
                  <li><a class="treeview-item <?php echo e(Request::is('apps/tada-payment')? 'is-expanded':''); ?>" href="<?php echo e(route('apps.cash-requisition-payment.index')); ?>">
                    <i class="icon fa fa-circle-o"></i>Cash Requisition Payment</a></li>
                    
                    
                </ul>
               </li>
                    
            <?php endif; ?>
          <?php endif; ?>
        <?php endif; ?>
      <?php endif; ?>
    <?php endif; ?>



      
      <li class="treeview <?php echo e(Request::is('report/*')? 'active' : ''); ?>" >
         <a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-file-text-o"></i><span class="app-menu__label">Report </span><i class="treeview-indicator fa fa-angle-right"></i></a>
         <ul class="treeview-menu">  
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSalesManager')): ?>          
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSeniorManager')): ?>          
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>          
                    <li><a class="treeview-item <?php echo e(Request::is('report/client_report')? 'is-expanded':''); ?> " href="<?php echo e(route('report.client_report')); ?>"><i class="icon fa fa-circle-o"></i> Client Report </a></li>
    
                    <li><a class="treeview-item <?php echo e(Request::is('report/supplier_report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.supplier_report')); ?>"><i class="icon fa fa-circle-o"></i> Supplier Report </a></li>
                <?php endif; ?>
                <li><a class="treeview-item <?php echo e(Request::is('report/stock_report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.stock_report')); ?>"><i class="icon fa fa-circle-o"></i> Stock Report </a></li>

                <li><a class="treeview-item <?php echo e(Request::is('report/invoice_report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.invoice_report')); ?>"><i class="icon fa fa-circle-o"></i> Purchase Report </a></li>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>
                    <li><a class="treeview-item <?php echo e(Request::is('report/quotation_report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.quotation_report')); ?>"><i class="icon fa fa-circle-o"></i> Quotation Report </a></li>
    
                    <li><a class="treeview-item <?php echo e(Request::is('report/requisition_report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.requisition_report')); ?>"><i class="icon fa fa-circle-o"></i> Requisition Report </a></li>
                <?php endif; ?>
              <?php endif; ?>
            <?php endif; ?>
            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>
                <li><a class="treeview-item <?php echo e(Request::is('report/bill_report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.bill_report')); ?>"><i class="icon fa fa-circle-o"></i> Bill Report </a></li>
    
                <li><a class="treeview-item <?php echo e(Request::is('report/challan_report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.challan_report')); ?>"><i class="icon fa fa-circle-o"></i>Challan Report </a></li>
                
                <li><a class="treeview-item <?php echo e(Request::is('report/workshop-challan-report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.workshop-challan-report')); ?>"><i class="icon fa fa-circle-o"></i>Service Supplier Challan Report </a></li>
                
                <li><a class="treeview-item <?php echo e(Request::is('report/workshop-bill-report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.workshop-bill-report')); ?>"><i class="icon fa fa-circle-o"></i>Service Supplier Bill Report </a></li>
    
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSalesManager')): ?>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSeniorManager')): ?>
                      <li><a class="treeview-item <?php echo e(Request::is('report/money_receipt_report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.money_receipt_report')); ?>"><i class="icon fa fa-circle-o"></i>Money Receipt Report </a></li> 
                      <li><a class="treeview-item <?php echo e(Request::is('report/money-receipt-distribution')? 'is-expanded':''); ?>" href="<?php echo e(route('report.money-receipt-distribution')); ?>"><i class="icon fa fa-circle-o"></i>Money Receipt Distribution </a></li> 
                  <?php endif; ?>
                <?php endif; ?>
                
                <li><a class="treeview-item <?php echo e(Request::is('report/workshop-payment-report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.workshop-payment-report')); ?>"><i class="icon fa fa-circle-o"></i>Service Supplier Payment Report </a></li> 
    
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSeniorManager')): ?>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSalesManager')): ?>
                      <li><a class="treeview-item <?php echo e(Request::is('report/sales-report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.sales-report')); ?>"><i class="icon fa fa-circle-o"></i>Sales Report </a></li>
                  <?php endif; ?>
                <?php endif; ?>
                
                <li><a class="treeview-item <?php echo e(Request::is('report/sales_return_report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.sales_return_report')); ?>"><i class="icon fa fa-circle-o"></i>Sales Return Report </a></li>
    
                <li><a class="treeview-item <?php echo e(Request::is('report/purchase_return_report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.purchase_return_report')); ?>"><i class="icon fa fa-circle-o"></i>Purchase Return Report </a></li>
    
                <li><a class="treeview-item <?php echo e(Request::is('report/repair_stock_report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.repair_stock_report')); ?>"><i class="icon fa fa-circle-o"></i>Repair Stock in Report </a></li>
    
                <li><a class="treeview-item <?php echo e(Request::is('report/supplier-due-report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.supplier-due-report')); ?>"><i class="icon fa fa-circle-o"></i>Supplier Due Report </a></li>
                
                <li><a class="treeview-item <?php echo e(Request::is('report/supplier-payment-report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.supplier-payment-report')); ?>"><i class="icon fa fa-circle-o"></i>Supplier Payment Report </a></li>
    
                <li><a class="treeview-item <?php echo e(Request::is('report/pending_bill_report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.pending_bill_report',0)); ?>"><i class="icon fa fa-circle-o"></i>Pending Bill Report </a></li>
                
                <li><a class="treeview-item <?php echo e(Request::is('report/warranty-challan-report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.warranty-challan-report')); ?>"><i class="icon fa fa-circle-o"></i>Warranty Challan Report </a></li>
                
                <li><a class="treeview-item <?php echo e(Request::is('report/leave-report')? 'is-expanded':''); ?>" href="<?php echo e(route('report.leave-report')); ?>"><i class="icon fa fa-circle-o"></i>Leave Report </a></li>
            <?php endif; ?>
        
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isManager')): ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isAdmin')): ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSeniorManager')): ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSalesManager')): ?>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser')): ?>
                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>
                        <li><a class="treeview-item <?php echo e(Request::is('report/profit_calculation')? 'is-expanded':''); ?>" href="<?php echo e(route('report.profit_calculation')); ?>"><i class="icon fa fa-circle-o"></i>Profit Calculation Report </a></li>        
                      <?php endif; ?>         
                  <?php endif; ?>         
                <?php endif; ?>         
              <?php endif; ?>         
            <?php endif; ?>         
          <?php endif; ?>         

         </ul>
      </li>
      

      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSeniorManager')): ?>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>
             
            <li class="treeview <?php echo e(Request::is('apps-report/*')? 'is-expanded' : ''); ?>" >
               <a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-file-text-o"></i><span class="app-menu__label">Apps Report </span><i class="treeview-indicator fa fa-angle-right"></i></a>
               <ul class="treeview-menu">
    
                  <li><a class="treeview-item <?php echo e(Request::is('report/service-report')? 'is-expanded':''); ?>" href="<?php echo e(route('apps-report.service-report')); ?>"><i class="icon fa fa-circle-o"></i>Schedule Report </a></li>
                  <li><a class="treeview-item <?php echo e(Request::is('report/schedule-mail-report')? 'is-expanded':''); ?>" href="<?php echo e(route('apps-report.schedule-mail-report')); ?>"><i class="icon fa fa-circle-o"></i>Supplier Mail Report </a></li> 
    
                  
    
                  <li><a class="treeview-item <?php echo e(Request::is('report/tada-report')? 'is-expanded':''); ?>" href="<?php echo e(route('apps-report.tada-report')); ?>"><i class="icon fa fa-circle-o"></i>TA/DA Report </a></li>
                  <li><a class="treeview-item <?php echo e(Request::is('report/tada-payment-report')? 'is-expanded':''); ?>" href="<?php echo e(route('apps-report.tada-payment-report')); ?>"><i class="icon fa fa-circle-o"></i>TA/DA Payment Report </a></li> 
                  <li><a class="treeview-item <?php echo e(Request::is('report/cash-requisition-report')? 'is-expanded':''); ?>" href="<?php echo e(route('apps-report.cash-requisition-report')); ?>"><i class="icon fa fa-circle-o"></i>Cash Requisition Report </a></li> 
                  <li><a class="treeview-item <?php echo e(Request::is('report/cash-requisition-payment-report')? 'is-expanded':''); ?>" href="<?php echo e(route('apps-report.cash-requisition-payment-report')); ?>"><i class="icon fa fa-circle-o"></i>Cash Requisition Payment Report </a></li> 
    
               </ul>
            </li>
            
          <?php endif; ?>
      <?php endif; ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isManager')): ?>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isAdmin')): ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSeniorManager')): ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>
                
              <li class="treeview <?php echo e(Request::is('warehouse*')? 'active' : ''); ?>">
                 <a class="app-menu__item <?php echo e(Request::is('warehouse*')? 'active' : ''); ?>" href="<?php echo e(route('warehouse.index')); ?>" >
                 <i class="app-menu__icon fa fa-home"></i>
                 <span class="app-menu__label">Warehouse</span>
                 </a>
              </li>
            <?php endif; ?>
        <?php endif; ?>
      <?php endif; ?>
    <?php endif; ?>     


   </ul>
</aside>
<?php /**PATH E:\workplace\project\Stock_Management\2021\December-2021\stock.solverbd.org\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>