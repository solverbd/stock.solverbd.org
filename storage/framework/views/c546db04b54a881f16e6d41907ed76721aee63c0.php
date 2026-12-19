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
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isReportUser')): ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isAppsUser')): ?>
                    
                    <li class="treeview <?php echo e(Request::is('setting*')? 'is-expanded' : ''); ?>"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-cog"></i><span class="app-menu__label">Setting</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                       <ul class="treeview-menu">    
                        <li>
                          <a class="treeview-item <?php echo e(Request::is('setting/bank')? 'active':''); ?>" href="<?php echo e(route('setting.bank')); ?>" rel="noopener"><i class="icon fa fa-circle-o"></i>Bank Account</a>
                        </li>
                        
                         <li>
                            <a class="treeview-item <?php echo e(Request::is('setting/mobile-banking-account')? 'active':''); ?>" href="<?php echo e(route('setting.mobile-banking-account')); ?>" rel="noopener"><i class="icon fa fa-circle-o"></i>Mobile Banking Account</a>
                          </li>
        
                       </ul>
                    </li>
                    
                      
                    <li class="treeview <?php echo e(Request::is('all-employee*')? 'is-expanded' : ''); ?>"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-users"></i><span class="app-menu__label">Employee</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                       <ul class="treeview-menu">    
                         <li>
                          <a class="treeview-item <?php echo e(Request::is('all/employee')? 'active':''); ?>" href="<?php echo e(route('all.employee')); ?>"><i class="icon fa fa-circle-o"></i> All Employee</a>
                        </li>
                       </ul>
                    </li>
        
        
                    
                    <li class="treeview <?php echo e(Request::is('supplier*')? 'is-expanded' : ''); ?>">
                       <a class="app-menu__item " href="#" data-toggle="treeview">
                       <i class="app-menu__icon fa fa-truck"></i>
                       <span class="app-menu__label">Supplier</span>
                       <i class="treeview-indicator fa fa-angle-right"></i>
                       </a>
                       <ul class="treeview-menu">
                          <li>
                             <a class="treeview-item <?php echo e(Request::is('supplier/supplier-category')? 'active' : ''); ?>" href="<?php echo e(route('supplier.supplier-category')); ?>">
                             <i class="icon fa fa-circle-o"></i>Supplier Category
                             </a>
                          </li>
                          <li>
                             <a class="treeview-item <?php echo e(Request::is('supplier/create')? 'active' : ''); ?> " href="<?php echo e(route('supplier.create')); ?>">
                             <i class="icon fa fa-circle-o"></i>Supplier Create
                             </a>
                          </li>
                          <li>
                             <a class="treeview-item <?php echo e(Request::is('supplier/index')? 'active' : ''); ?>" href="<?php echo e(route('supplier.index')); ?>">
                             <i class="icon fa fa-circle-o"></i>Supplier List
                             </a>
                          </li>
        
                       </ul>
                    </li>
        
        
                          
                    <li class="treeview <?php echo e(Request::is('product*')? 'is-expanded': ''); ?>"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-product-hunt"></i><span class="app-menu__label">Product</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                        <ul class="treeview-menu">
        
                          <li><a class="treeview-item <?php echo e(Request::is('product/utility')? 'active':''); ?>" href="<?php echo e(route('product.utility')); ?>">
                            <i class="icon fa fa-circle-o"></i>Product Utility</a></li>
        
                          <li><a class="treeview-item <?php echo e(Request::is('product.add')? 'active':''); ?>" href="<?php echo e(route('product.add')); ?>">
                            <i class="icon fa fa-circle-o"></i>New Product</a></li>
        
                          <li><a class="treeview-item <?php echo e(Request::is('product/all')? 'active':''); ?>" href="<?php echo e(route('product.all')); ?>">
                            <i class="icon fa fa-circle-o"></i>All Product</a></li>
                        </ul>
                      </li>
                      
                    
                    
                      
                    <li class="treeview <?php echo e(Request::is('purchase*')? 'is-expanded': ''); ?>"><a class="app-menu__item" href="#"  data-toggle="treeview"><i class="app-menu__icon fa fa-shopping-cart"></i><span class="app-menu__label">  Purchase </span><i class="treeview-indicator fa fa-angle-right"></i></a>
                      <ul class="treeview-menu">
                        <li><a class="treeview-item <?php echo e(Request::is('purchase/local-purchase')? 'active':''); ?>" href="<?php echo e(route('purchase.local-purchase')); ?>">
                          <i class="icon fa fa-circle-o"></i>Local Purchase</a></li>
    
                        <li><a class="treeview-item <?php echo e(Request::is('purchase/foreign-purchase')? 'active':''); ?>" href="<?php echo e(route('purchase.foreign-purchase')); ?>">
                          <i class="icon fa fa-circle-o"></i>Foreign Purchase</a></li> 
    
                        <li><a class="treeview-item <?php echo e(Request::is('purchase/warranty-repair')? 'active':''); ?>" href="<?php echo e(route('purchase.warranty-repair')); ?>">
                          <i class="icon fa fa-circle-o"></i>Warranty/Repair/Damage Stock</a></li> 
                      </ul>
                    </li>
        
                    <li ><a class="app-menu__item <?php echo e(Request::is('quotation/create') ? 'active' : ''); ?> " href="<?php echo e(route('quotation.create')); ?>"><i class="app-menu__icon fa fa-quora"></i><span class="app-menu__label">Quotation</span></a></li>
    
                    <!--<li ><a class="app-menu__item <?php echo e(Request::is('quotation/manual-quotation-create') ? 'active' : ''); ?> " href="<?php echo e(route('quotation.manual-quotation-create')); ?>"><i class="app-menu__icon fa fa-quora"></i><span class="app-menu__label">Manual Quotation</span></a></li>-->
    
                    <li ><a class="app-menu__item <?php echo e(Request::is('requisition*') ? 'active' : ''); ?> " href="<?php echo e(route('requisition.create')); ?>"><i class="app-menu__icon fa fa-registered"></i><span class="app-menu__label">Work Order</span></a></li>
        
                    <li><a class="app-menu__item <?php echo e(Request::is('bill/create') ? 'active' : ''); ?> " href="<?php echo e(route('bill.create')); ?>"><i class="app-menu__icon fa fa-btc"></i><span class="app-menu__label">Bill</span></a></li>
                    <!--<li><a class="app-menu__item <?php echo e(Request::is('bill/manual_bill') ? 'active' : ''); ?> " href="<?php echo e(route('bill.manual_bill')); ?>"><i class="app-menu__icon fa fa-btc"></i><span class="app-menu__label">Manual Bill</span></a></li>-->
                    
                    <li ><a class="app-menu__item <?php echo e(Request::is('workshop-challan/create') ? 'active' : ''); ?> " href="<?php echo e(route('workshop-challan.create')); ?>"><i class="app-menu__icon fa fa-codiepie"></i><span class="app-menu__label">Service Supplier Challan</span></a></li>
        
                    <li ><a class="app-menu__item <?php echo e(Request::is('workshop-bill/create') ? 'active' : ''); ?> " href="<?php echo e(route('workshop-bill.create')); ?>"><i class="app-menu__icon fa fa-btc"></i><span class="app-menu__label">Service Supplier Bill</span></a></li>
                  
                    <li ><a class="app-menu__item <?php echo e(Request::is('money_receipt*') ? 'active' : ''); ?> " href="<?php echo e(route('money_receipt.create')); ?>"><i class="app-menu__icon fa fa-money"></i><span class="app-menu__label">Money Receipt</span></a></li>
        
                    <li ><a class="app-menu__item <?php echo e(Request::is('supplier-payment*') ? 'active' : ''); ?> " href="<?php echo e(route('supplier-payment.create')); ?>"><i class="app-menu__icon fa fa-paypal"></i><span class="app-menu__label">Supplier Payment</span></a></li>
                    
                    <li ><a class="app-menu__item <?php echo e(Request::is('workshop-payment*') ? 'active' : ''); ?> " href="<?php echo e(route('workshop-payment.create')); ?>"><i class="app-menu__icon fa fa-paypal"></i><span class="app-menu__label">Service Supplier Payment</span></a></li>    
                    
                    <li class="treeview <?php echo e(Request::is('client*')? 'is-expanded': ''); ?>"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-industry">  </i><span class="app-menu__label">Factory</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                        <ul class="treeview-menu">
                          <li><a class="treeview-item <?php echo e(Request::is('client/client-group')? 'active':''); ?>" href="<?php echo e(route('client.client-group')); ?>">
                            <i class="icon fa fa-circle-o"></i>Factory Group</a></li>    
                          <li class="<?php echo e((Auth::user()->user_type == 'management' || Auth::user()->emp_id == 20180222)? '':'d-none'); ?>" ><a class="treeview-item <?php echo e(Request::is('client/create')? 'active':''); ?>" href="<?php echo e(route('client.create')); ?>">
                            <i class="icon fa fa-circle-o"></i>Factory</a></li>
                        </ul>
                    </li>
        
                    <li ><a class="app-menu__item <?php echo e(Request::is('return/sales_return') ? 'active' : ''); ?> " href="<?php echo e(route('return.sales_return')); ?>"><i class="app-menu__icon fa fa-undo"></i><span class="app-menu__label">Sales Return</span></a></li>
        
                    <li ><a class="app-menu__item <?php echo e(Request::is('return/purchase_return') ? 'active' : ''); ?> " href="<?php echo e(route('return.purchase_return')); ?>"><i class="app-menu__icon fa fa-exchange"></i><span class="app-menu__label">Purchase Return</span></a></li>
                     
                          
                    <li class="treeview <?php echo e(Request::is('investment*')? 'is-expanded': ''); ?>"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-usd">  </i><span class="app-menu__label">Investment</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                      <ul class="treeview-menu">
                        <li><a class="treeview-item <?php echo e(Request::is('investment/create')? 'active':''); ?>" href="<?php echo e(route('investment.create')); ?>">
                          <i class="icon fa fa-plus"></i>New Investment/Withdraw</a></li>
      
                        <li><a class="treeview-item <?php echo e(Request::is('investment/index')? 'active':''); ?>" href="<?php echo e(route('investment.index')); ?>">
                          <i class="icon fa fa-file-text"></i>Investment Report</a></li>  
                        <li><a class="treeview-item <?php echo e(Request::is('investment/show')? 'active':''); ?>" href="<?php echo e(route('investment.show','all')); ?>">
                          <i class="icon fa fa-file-text"></i>Investment/Withdraw Details</a></li>  
                        
                        <li><a class="treeview-item <?php echo e(Request::is('investment/profit-distribution')? 'active':''); ?>" href="<?php echo e(route('investment.profit-distribution')); ?>">
                          <i class="icon fa fa-file-text"></i>Profit Distribution</a></li>  
                        
                        <li><a class="treeview-item <?php echo e(Request::is('investment/profit-report')? 'active':''); ?>" href="<?php echo e(route('investment.profit-report')); ?>">
                          <i class="icon fa fa-file-text"></i>Profit Report</a></li>  
                        <li><a class="treeview-item <?php echo e(Request::is('investment/profit-payment')? 'active':''); ?>" href="<?php echo e(route('investment.profit-payment')); ?>">
                          <i class="icon fa fa-file-text"></i>Profit Payment</a></li>  
                        <li><a class="treeview-item <?php echo e(Request::is('investment/profit-payment/report')? 'active':''); ?>" href="<?php echo e(route('investment.profit-payment.report')); ?>">
                          <i class="icon fa fa-file-text"></i>Profit Payment Report</a></li>  
                      </ul>
                    </li>
                    
                          
                    <li class="treeview <?php echo e(Request::is('car*')? 'is-expanded': ''); ?>"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-car">  </i><span class="app-menu__label">Car</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                        <ul class="treeview-menu">
                          <li><a class="treeview-item <?php echo e(Request::is('car/add-report')? 'active':''); ?>" href="<?php echo e(route('car.add-report')); ?>">
                            <i class="icon fa fa-circle-o"></i>Car Add/Report</a></li>
        
                          <li><a class="treeview-item <?php echo e(Request::is('car/cylinder-test/add-report')? 'active':''); ?>" href="<?php echo e(route('car.cylinder-test.add-report')); ?>">
                            <i class="icon fa fa-circle-o"></i>Cylinder Test Add/Report</a></li>
        
                          <li><a class="treeview-item <?php echo e(Request::is('car/tax-token/add-report')?'active':''); ?>" href="<?php echo e(route('car.tax-token.add-report')); ?>">
                            <i class="icon fa fa-circle-o"></i>Tax Token Add/Report</a></li> 
                        </ul>
                    </li>
                     <!--<li ><a class="app-menu__item <?php echo e(Request::is('bad-debt') ? 'active' : ''); ?> " href="<?php echo e(route('bad-debt.index')); ?>"><i class="app-menu__icon fa fa-exchange"></i><span class="app-menu__label">Bad Debt</span></a></li>-->
                <?php endif; ?>   
              <?php endif; ?>   
          
          
                  
                <li class="treeview <?php echo e(Request::is('apps/tada-payment*')? 'is-expanded': ''); ?>"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-mobile"></i><span class="app-menu__label">Apps</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                <ul class="treeview-menu">
                  <li><a class="treeview-item <?php echo e(Request::is('apps/tada-payment')? 'active':''); ?>" href="<?php echo e(URL::to('apps/tada-payment')); ?>">
                    <i class="icon fa fa-circle-o"></i>TA/DA Payment</a></li>
                    
                  <li><a class="treeview-item <?php echo e(Request::is('apps/tada-payment')? 'active':''); ?>" href="<?php echo e(route('apps.cash-requisition-payment.index')); ?>">
                    <i class="icon fa fa-circle-o"></i>Cash Requisition Payment</a></li>
                    
                  <li><a class="treeview-item <?php echo e(Request::is('apps/car-fuel-payment')? 'active':''); ?>" href="<?php echo e(route('apps.car-fuel-payment.index')); ?>">
                    <i class="icon fa fa-circle-o"></i>Car Fuel Payment</a></li>  
                  <li><a class="treeview-item <?php echo e(Request::is('apps/overtime-payment')? 'active':''); ?>" href="<?php echo e(route('apps.overtime-payment.index')); ?>">
                      <i class="icon fa fa-circle-o"></i>Driver Over Time Payment</a></li>   
                </ul>
               </li>
                    
            <?php endif; ?>
          <?php endif; ?>
        <?php endif; ?>
      <?php endif; ?>
    <?php endif; ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('isReportUser')): ?>
      <li ><a class="app-menu__item <?php echo e(Request::is('workshop-challan/create') ? 'active' : ''); ?> " href="<?php echo e(route('workshop-challan.create')); ?>"><i class="app-menu__icon fa fa-codiepie"></i><span class="app-menu__label">Service Supplier Challan</span></a></li>
    <?php endif; ?> 
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isAppsUser')): ?>
      
      <li class="treeview <?php echo e(Request::is('report*')? 'is-expanded' : ''); ?>" >
         <a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-file-text-o"></i><span class="app-menu__label">Report </span><i class="treeview-indicator fa fa-angle-right"></i></a>
         <ul class="treeview-menu">  
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSalesManager')): ?>             
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>          
                  <li><a class="treeview-item <?php echo e(Request::is('report/client_report')? 'active':''); ?> " href="<?php echo e(route('report.client_report')); ?>"><i class="icon fa fa-circle-o"></i> Client Report </a></li>
    
                  <li><a class="treeview-item <?php echo e(Request::is('report/supplier_report')? 'active':''); ?>" href="<?php echo e(route('report.supplier_report')); ?>"><i class="icon fa fa-circle-o"></i> Supplier Report </a></li>
              <?php endif; ?>
              <li><a class="treeview-item <?php echo e(Request::is('report/stock_report')? 'active':''); ?>" href="<?php echo e(route('report.stock_report')); ?>"><i class="icon fa fa-circle-o"></i> Stock Report </a></li>
    
              <li><a class="treeview-item <?php echo e(Request::is('report/invoice_report')? 'active':''); ?>" href="<?php echo e(route('report.invoice_report')); ?>"><i class="icon fa fa-circle-o"></i> Purchase Report </a></li>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>
                  <li><a class="treeview-item <?php echo e(Request::is('report/quotation_report')? 'active':''); ?>" href="<?php echo e(route('report.quotation_report')); ?>"><i class="icon fa fa-circle-o"></i> Quotation Report </a></li>
    
                  <li><a class="treeview-item <?php echo e(Request::is('report/requisition_report')? 'active':''); ?>" href="<?php echo e(route('report.requisition_report')); ?>"><i class="icon fa fa-circle-o"></i> Work Order Report </a></li>
              <?php endif; ?>
            <?php endif; ?>
            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>
                <li><a class="treeview-item <?php echo e(Request::is('report/bill_report')? 'active':''); ?>" href="<?php echo e(route('report.bill_report')); ?>"><i class="icon fa fa-circle-o"></i> Bill Report </a></li>
    
                <li><a class="treeview-item <?php echo e(Request::is('report/challan_report')? 'active':''); ?>" href="<?php echo e(route('report.challan_report')); ?>"><i class="icon fa fa-circle-o"></i>Challan Report </a></li>
                
                <li><a class="treeview-item <?php echo e(Request::is('report/workshop-challan-report')? 'active':''); ?>" href="<?php echo e(route('report.workshop-challan-report')); ?>"><i class="icon fa fa-circle-o"></i>Service Supplier Challan Report </a></li>
                
                <li><a class="treeview-item <?php echo e(Request::is('report/workshop-bill-report')? 'active':''); ?>" href="<?php echo e(route('report.workshop-bill-report')); ?>"><i class="icon fa fa-circle-o"></i>Service Supplier Bill Report </a></li>
    
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSalesManager')): ?>
                    <li><a class="treeview-item <?php echo e(Request::is('report/money_receipt_report')? 'active':''); ?>" href="<?php echo e(route('report.money_receipt_report')); ?>"><i class="icon fa fa-circle-o"></i>Money Receipt Report </a></li> 
                    <li><a class="treeview-item <?php echo e(Request::is('report/money-receipt-distribution')? 'active':''); ?>" href="<?php echo e(route('report.money-receipt-distribution')); ?>"><i class="icon fa fa-circle-o"></i>Money Receipt Distribution </a></li> 
                  
                <?php endif; ?>
                
                <li><a class="treeview-item <?php echo e(Request::is('report/workshop-payment-report')? 'active':''); ?>" href="<?php echo e(route('report.workshop-payment-report')); ?>"><i class="icon fa fa-circle-o"></i>Service Supplier Payment Report </a></li> 
    
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSeniorManager')): ?>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSalesManager')): ?>
                      <li><a class="treeview-item <?php echo e(Request::is('report/sales-report')? 'active':''); ?>" href="<?php echo e(route('report.sales-report')); ?>"><i class="icon fa fa-circle-o"></i>Sales Report </a></li>
                  <?php endif; ?>
                <?php endif; ?>
                
                <li><a class="treeview-item <?php echo e(Request::is('report/sales_return_report')? 'active':''); ?>" href="<?php echo e(route('report.sales_return_report')); ?>"><i class="icon fa fa-circle-o"></i>Sales Return Report </a></li>
    
                <li><a class="treeview-item <?php echo e(Request::is('report/purchase_return_report')? 'active':''); ?>" href="<?php echo e(route('report.purchase_return_report')); ?>"><i class="icon fa fa-circle-o"></i>Purchase Return Report </a></li>
    
                <li><a class="treeview-item <?php echo e(Request::is('report/repair_stock_report')? 'active':''); ?>" href="<?php echo e(route('report.repair_stock_report')); ?>"><i class="icon fa fa-circle-o"></i>Repair Stock in Report </a></li>
    
                <li><a class="treeview-item <?php echo e(Request::is('report/supplier-due-report')? 'active':''); ?>" href="<?php echo e(route('report.supplier-due-report')); ?>"><i class="icon fa fa-circle-o"></i>Supplier Due Report </a></li>
                
                <li><a class="treeview-item <?php echo e(Request::is('report/supplier-payment-report')? 'active':''); ?>" href="<?php echo e(route('report.supplier-payment-report')); ?>"><i class="icon fa fa-circle-o"></i>Supplier Payment Report </a></li>
    
                <li><a class="treeview-item <?php echo e(Request::is('report/pending_bill_report')? 'active':''); ?>" href="<?php echo e(route('report.pending_bill_report',0)); ?>"><i class="icon fa fa-circle-o"></i>Pending Bill Report </a></li>
                
                <li><a class="treeview-item <?php echo e(Request::is('report/warranty-challan-report')? 'active':''); ?>" href="<?php echo e(route('report.warranty-challan-report')); ?>"><i class="icon fa fa-circle-o"></i>Warranty Challan Report </a></li>
                
                <li><a class="treeview-item <?php echo e(Request::is('report/vat-tax-report')? 'active':''); ?>" href="<?php echo e(route('report.vat-tax-report')); ?>"><i class="icon fa fa-circle-o"></i>VAT & TAX Deduct Report</a></li>
                
                <li><a class="treeview-item <?php echo e(Request::is('report/leave-report')? 'active':''); ?>" href="<?php echo e(route('report.leave-report')); ?>"><i class="icon fa fa-circle-o"></i>Leave Report </a></li>
                <li><a class="treeview-item <?php echo e(Request::is('report/attendance-report')? 'active':''); ?>" href="<?php echo e(route('report.attendance-report')); ?>"><i class="icon fa fa-circle-o"></i>Attendance Report </a></li>
            <?php endif; ?>
        
            <?php if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant'): ?>
                <li><a class="treeview-item <?php echo e(Request::is('report/profit_calculation')? 'active':''); ?>" href="<?php echo e(route('report.profit_calculation')); ?>"><i class="icon fa fa-circle-o"></i>Profit Calculation Report </a></li>        
            <?php endif; ?>               
    
         </ul>
      </li>
      
    <?php endif; ?>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>
          
        <li class="treeview <?php echo e(Request::is('apps-report*')? 'is-expanded' : ''); ?>" >
            <a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-file-text-o"></i><span class="app-menu__label">Apps Report </span><i class="treeview-indicator fa fa-angle-right"></i></a>
            <ul class="treeview-menu">
    
              <li><a class="treeview-item <?php echo e(Request::is('apps-report/service-report')? 'active':''); ?>" href="<?php echo e(route('apps-report.service-report')); ?>"><i class="icon fa fa-circle-o"></i>Schedule Report </a></li>
              <li><a class="treeview-item <?php echo e(Request::is('apps-report/schedule-mail-report')? 'active':''); ?>" href="<?php echo e(route('apps-report.schedule-mail-report')); ?>"><i class="icon fa fa-circle-o"></i>Supplier Mail Report </a></li> 
    
              
    
              <li><a class="treeview-item <?php echo e(Request::is('apps-report/tada-report')? 'active':''); ?>" href="<?php echo e(route('apps-report.tada-report')); ?>"><i class="icon fa fa-circle-o"></i>TA/DA Report </a></li>
              <li><a class="treeview-item <?php echo e(Request::is('apps-report/tada-payment-report')? 'active':''); ?>" href="<?php echo e(route('apps-report.tada-payment-report')); ?>"><i class="icon fa fa-circle-o"></i>TA/DA Payment Report </a></li> 
              <li><a class="treeview-item <?php echo e(Request::is('apps-report/cash-requisition-report')? 'active':''); ?>" href="<?php echo e(route('apps-report.cash-requisition-report')); ?>"><i class="icon fa fa-circle-o"></i>Cash Requisition Report </a></li> 
              <li><a class="treeview-item <?php echo e(Request::is('apps-report/cash-requisition-payment-report')? 'active':''); ?>" href="<?php echo e(route('apps-report.cash-requisition-payment-report')); ?>"><i class="icon fa fa-circle-o"></i>Cash Requisition Payment Report </a></li> 
              <li><a class="treeview-item <?php echo e(Request::is('apps-report/tada-cash-req-purpose-report')? 'active':''); ?>" href="<?php echo e(route('apps-report.tada-cash-req-purpose-report')); ?>"><i class="icon fa fa-circle-o"></i>TADA/Cash Req. Purpose Report </a></li> 
              <li><a class="treeview-item <?php echo e(Request::is('apps-report/individual-tada-cash-req-report')? 'active':''); ?>" href="<?php echo e(route('apps-report.individual-tada-cash-req-report')); ?>"><i class="icon fa fa-circle-o"></i>Individual TADA/Cash Req.Report </a></li> 
              <li><a class="treeview-item <?php echo e(Request::is('apps-report/car-fuel-payment-report')? 'active':''); ?>" href="<?php echo e(route('apps-report.car-fuel-payment-report')); ?>"><i class="icon fa fa-circle-o"></i>Car Fuel Payment Report </a></li>
              <li><a class="treeview-item <?php echo e(Request::is('apps-report/overtime-payment-report')? 'active':''); ?>" href="<?php echo e(route('apps-report.overtime-payment-report')); ?>"><i class="icon fa fa-circle-o"></i>Overtime Payment Report </a></li>
              <li><a class="treeview-item <?php echo e(Request::is('apps-report/request-quotation-report')? 'active':''); ?>" href="<?php echo e(route('apps-report.request-quotation-report')); ?>"><i class="icon fa fa-circle-o"></i>Request Quotation Report </a></li>
              <?php if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant' || Auth::user()->emp_id == 20191126): ?>
                <li><a class="treeview-item <?php echo e(Request::is('apps-report/car-schedule-report')? 'active':''); ?>" href="<?php echo e(route('apps-report.car-schedule-report')); ?>"><i class="icon fa fa-circle-o"></i>Car Scheule Report </a></li>
              <?php endif; ?>
            </ul>
        </li>
        
      <?php endif; ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isManager')): ?>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isAdmin')): ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isAppsUser')): ?>
            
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
    
   <!-- <li class="treeview">-->
   <!--   <a class="app-menu__item <?php echo e(Request::is('no-serial-product*')? 'active' : ''); ?>" href="" >-->
   <!--   <i class="app-menu__icon fa fa-home"></i>-->
   <!--   <span class="app-menu__label">No Serial Product</span>-->
   <!--   </a>-->
   <!--</li>-->

   </ul>
</aside>
<?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/layouts/sidebar.blade.php ENDPATH**/ ?>