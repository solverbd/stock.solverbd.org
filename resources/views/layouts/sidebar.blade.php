<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar">
   <div class="app-sidebar__user">
      @if(isset(Auth::user()->image))
      @php
        $img = Auth::user()->employee->image ;
      @endphp
         <img class="app-sidebar__user-avatar" src="http://account.solverbd.com/{{ $img }}" alt="User Image">
      @else
         <img class="app-sidebar__user-avatar" src="https://cdn1.iconfinder.com/data/icons/avatar-2-2/512/Salesman_1-512.png" alt="User Image">
      @endif
      <div>
         <p class="app-sidebar__user-name teu text-capitalize">{{ Auth::user()->name }}</p>
      </div>
      
   </div>
   <ul class="app-menu">


     <li class="{{ Request::is('/')? 'active' : '' }}"><a class="app-menu__item {{ Request::is('/')? 'active':'' }}" href="{{ route('.') }}"><i class="app-menu__icon fa fa-dashboard"></i><span class="app-menu__label">Dashboard</span></a></li>

    
    @cannot('isManager')
      @cannot('isAdmin')
        @cannot('isSalesManager')
          @cannot('isSeniorManager')
            @cannot('isUser2')
              @cannot('isReportUser')
                @cannot('isAppsUser')
                    {{-- setting menu --}}
                    <li class="treeview {{ Request::is('setting*')? 'is-expanded' : '' }}"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-cog"></i><span class="app-menu__label">Setting</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                       <ul class="treeview-menu">    
                        <li>
                          <a class="treeview-item {{ Request::is('setting/bank')? 'active':'' }}" href="{{ route('setting.bank') }}" rel="noopener"><i class="icon fa fa-circle-o"></i>Bank Account</a>
                        </li>
                        
                         <li>
                            <a class="treeview-item {{ Request::is('setting/mobile-banking-account')? 'active':'' }}" href="{{ route('setting.mobile-banking-account') }}" rel="noopener"><i class="icon fa fa-circle-o"></i>Mobile Banking Account</a>
                          </li>
        
                       </ul>
                    </li>
                    
                      {{-- employee menu --}}
                    <li class="treeview {{ Request::is('all-employee*')? 'is-expanded' : '' }}"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-users"></i><span class="app-menu__label">Employee</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                       <ul class="treeview-menu">    
                         <li>
                          <a class="treeview-item {{ Request::is('all/employee')? 'active':'' }}" href="{{ route('all.employee') }}"><i class="icon fa fa-circle-o"></i> All Employee</a>
                        </li>
                       </ul>
                    </li>
        
        
                    {{-- suplier menu --}}
                    <li class="treeview {{ Request::is('supplier*')? 'is-expanded' : '' }}">
                       <a class="app-menu__item " href="#" data-toggle="treeview">
                       <i class="app-menu__icon fa fa-truck"></i>
                       <span class="app-menu__label">Supplier</span>
                       <i class="treeview-indicator fa fa-angle-right"></i>
                       </a>
                       <ul class="treeview-menu">
                          <li>
                             <a class="treeview-item {{ Request::is('supplier/supplier-category')? 'active' : '' }}" href="{{ route('supplier.supplier-category') }}">
                             <i class="icon fa fa-circle-o"></i>Supplier Category
                             </a>
                          </li>
                          <li>
                             <a class="treeview-item {{ Request::is('supplier/create')? 'active' : '' }} " href="{{ route('supplier.create') }}">
                             <i class="icon fa fa-circle-o"></i>Supplier Create
                             </a>
                          </li>
                          <li>
                             <a class="treeview-item {{ Request::is('supplier/index')? 'active' : '' }}" href="{{ route('supplier.index') }}">
                             <i class="icon fa fa-circle-o"></i>Supplier List
                             </a>
                          </li>
        
                       </ul>
                    </li>
        
        
                    {{-- product menu --}}      
                    <li class="treeview {{ Request::is('product*')? 'is-expanded': '' }}"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-product-hunt"></i><span class="app-menu__label">Product</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                        <ul class="treeview-menu">
        
                          <li><a class="treeview-item {{ Request::is('product/utility')? 'active':'' }}" href="{{ route('product.utility') }}">
                            <i class="icon fa fa-circle-o"></i>Product Utility</a></li>
        
                          <li><a class="treeview-item {{ Request::is('product.add')? 'active':'' }}" href="{{ route('product.add') }}">
                            <i class="icon fa fa-circle-o"></i>New Product</a></li>
        
                          <li><a class="treeview-item {{ Request::is('product/all')? 'active':'' }}" href="{{ route('product.all') }}">
                            <i class="icon fa fa-circle-o"></i>All Product</a></li>
                        </ul>
                      </li>
                      
                    {{-- <li ><a class="app-menu__item {{ Request::is('opening-stock*') ? 'active' : '' }} " href="{{ route('opening-stock.create') }}"><i class="app-menu__icon fa fa-opera"></i><span class="app-menu__label">Opening Stock </span></a></li> --}}
                    
                      {{-- purchase menu --}}
                    <li class="treeview {{ Request::is('purchase*')? 'is-expanded': '' }}"><a class="app-menu__item" href="#"  data-toggle="treeview"><i class="app-menu__icon fa fa-shopping-cart"></i><span class="app-menu__label">  Purchase </span><i class="treeview-indicator fa fa-angle-right"></i></a>
                      <ul class="treeview-menu">
                        <li><a class="treeview-item {{ Request::is('purchase/local-purchase')? 'active':'' }}" href="{{ route('purchase.local-purchase') }}">
                          <i class="icon fa fa-circle-o"></i>Local Purchase</a></li>
    
                        <li><a class="treeview-item {{ Request::is('purchase/foreign-purchase')? 'active':'' }}" href="{{ route('purchase.foreign-purchase') }}">
                          <i class="icon fa fa-circle-o"></i>Foreign Purchase</a></li> 
    
                        <li><a class="treeview-item {{ Request::is('purchase/warranty-repair')? 'active':'' }}" href="{{ route('purchase.warranty-repair') }}">
                          <i class="icon fa fa-circle-o"></i>Warranty/Repair/Damage Stock</a></li> 
                      </ul>
                    </li>
        
                    <li ><a class="app-menu__item {{ Request::is('quotation/create') ? 'active' : '' }} " href="{{ route('quotation.create') }}"><i class="app-menu__icon fa fa-quora"></i><span class="app-menu__label">Quotation</span></a></li>
    
                    <!--<li ><a class="app-menu__item {{ Request::is('quotation/manual-quotation-create') ? 'active' : '' }} " href="{{ route('quotation.manual-quotation-create') }}"><i class="app-menu__icon fa fa-quora"></i><span class="app-menu__label">Manual Quotation</span></a></li>-->
    
                    <li ><a class="app-menu__item {{ Request::is('requisition*') ? 'active' : '' }} " href="{{ route('requisition.create') }}"><i class="app-menu__icon fa fa-registered"></i><span class="app-menu__label">Work Order</span></a></li>
        
                    <li><a class="app-menu__item {{ Request::is('bill/create') ? 'active' : '' }} " href="{{ route('bill.create') }}"><i class="app-menu__icon fa fa-btc"></i><span class="app-menu__label">Bill</span></a></li>
                    <!--<li><a class="app-menu__item {{ Request::is('bill/manual_bill') ? 'active' : '' }} " href="{{ route('bill.manual_bill') }}"><i class="app-menu__icon fa fa-btc"></i><span class="app-menu__label">Manual Bill</span></a></li>-->
                    
                    <li ><a class="app-menu__item {{ Request::is('workshop-challan/create') ? 'active' : '' }} " href="{{ route('workshop-challan.create') }}"><i class="app-menu__icon fa fa-codiepie"></i><span class="app-menu__label">Service Supplier Challan</span></a></li>
        
                    <li ><a class="app-menu__item {{ Request::is('workshop-bill/create') ? 'active' : '' }} " href="{{ route('workshop-bill.create') }}"><i class="app-menu__icon fa fa-btc"></i><span class="app-menu__label">Service Supplier Bill</span></a></li>
                  
                    <li ><a class="app-menu__item {{ Request::is('money_receipt*') ? 'active' : '' }} " href="{{ route('money_receipt.create') }}"><i class="app-menu__icon fa fa-money"></i><span class="app-menu__label">Money Receipt</span></a></li>
        
                    <li ><a class="app-menu__item {{ Request::is('supplier-payment*') ? 'active' : '' }} " href="{{ route('supplier-payment.create') }}"><i class="app-menu__icon fa fa-paypal"></i><span class="app-menu__label">Supplier Payment</span></a></li>
                    
                    <li ><a class="app-menu__item {{ Request::is('workshop-payment*') ? 'active' : '' }} " href="{{ route('workshop-payment.create') }}"><i class="app-menu__icon fa fa-paypal"></i><span class="app-menu__label">Service Supplier Payment</span></a></li>    
                    
                    <li class="treeview {{ Request::is('client*')? 'is-expanded': '' }}"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-industry">  </i><span class="app-menu__label">Factory</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                        <ul class="treeview-menu">
                          <li><a class="treeview-item {{ Request::is('client/client-group')? 'active':'' }}" href="{{ route('client.client-group') }}">
                            <i class="icon fa fa-circle-o"></i>Factory Group</a></li>    
                          <li class="{{ (Auth::user()->user_type == 'management' || Auth::user()->emp_id == 20180222)? '':'d-none'}}" ><a class="treeview-item {{ Request::is('client/create')? 'active':'' }}" href="{{ route('client.create') }}">
                            <i class="icon fa fa-circle-o"></i>Factory</a></li>
                        </ul>
                    </li>
        
                    <li ><a class="app-menu__item {{ Request::is('return/sales_return') ? 'active' : '' }} " href="{{ route('return.sales_return') }}"><i class="app-menu__icon fa fa-undo"></i><span class="app-menu__label">Sales Return</span></a></li>
        
                    <li ><a class="app-menu__item {{ Request::is('return/purchase_return') ? 'active' : '' }} " href="{{ route('return.purchase_return') }}"><i class="app-menu__icon fa fa-exchange"></i><span class="app-menu__label">Purchase Return</span></a></li>
                     
                    {{-- investment menu --}}      
                    <li class="treeview {{ Request::is('investment*')? 'is-expanded': '' }}"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-usd">  </i><span class="app-menu__label">Investment</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                      <ul class="treeview-menu">
                        <li><a class="treeview-item {{ Request::is('investment/create')? 'active':'' }}" href="{{ route('investment.create') }}">
                          <i class="icon fa fa-plus"></i>New Investment/Withdraw</a></li>
      
                        <li><a class="treeview-item {{ Request::is('investment/index')? 'active':'' }}" href="{{ route('investment.index') }}">
                          <i class="icon fa fa-file-text"></i>Investment Report</a></li>  
                        <li><a class="treeview-item {{ Request::is('investment/show')? 'active':'' }}" href="{{ route('investment.show','all') }}">
                          <i class="icon fa fa-file-text"></i>Investment/Withdraw Details</a></li>  
                        
                        <li><a class="treeview-item {{ Request::is('investment/profit-distribution')? 'active':'' }}" href="{{ route('investment.profit-distribution') }}">
                          <i class="icon fa fa-file-text"></i>Profit Distribution</a></li>  
                        
                        <li><a class="treeview-item {{ Request::is('investment/profit-report')? 'active':'' }}" href="{{ route('investment.profit-report') }}">
                          <i class="icon fa fa-file-text"></i>Profit Report</a></li>  
                        <li><a class="treeview-item {{ Request::is('investment/profit-payment')? 'active':'' }}" href="{{ route('investment.profit-payment') }}">
                          <i class="icon fa fa-file-text"></i>Profit Payment</a></li>  
                        <li><a class="treeview-item {{ Request::is('investment/profit-payment/report')? 'active':'' }}" href="{{ route('investment.profit-payment.report') }}">
                          <i class="icon fa fa-file-text"></i>Profit Payment Report</a></li>  
                      </ul>
                    </li>
                    
                    {{-- car menu --}}      
                    <li class="treeview {{ Request::is('car*')? 'is-expanded': '' }}"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-car">  </i><span class="app-menu__label">Car</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                        <ul class="treeview-menu">
                          <li><a class="treeview-item {{ Request::is('car/add-report')? 'active':'' }}" href="{{ route('car.add-report') }}">
                            <i class="icon fa fa-circle-o"></i>Car Add/Report</a></li>
        
                          <li><a class="treeview-item {{ Request::is('car/cylinder-test/add-report')? 'active':'' }}" href="{{ route('car.cylinder-test.add-report') }}">
                            <i class="icon fa fa-circle-o"></i>Cylinder Test Add/Report</a></li>
        
                          <li><a class="treeview-item {{ Request::is('car/tax-token/add-report')?'active':'' }}" href="{{ route('car.tax-token.add-report') }}">
                            <i class="icon fa fa-circle-o"></i>Tax Token Add/Report</a></li> 
                        </ul>
                    </li>
                     <!--<li ><a class="app-menu__item {{ Request::is('bad-debt') ? 'active' : '' }} " href="{{ route('bad-debt.index') }}"><i class="app-menu__icon fa fa-exchange"></i><span class="app-menu__label">Bad Debt</span></a></li>-->
                @endcannot   
              @endcannot   
          
          
                  {{-- apps menu start --}}
                <li class="treeview {{ Request::is('apps/tada-payment*')? 'is-expanded': '' }}"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-mobile"></i><span class="app-menu__label">Apps</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                <ul class="treeview-menu">
                  <li><a class="treeview-item {{ Request::is('apps/tada-payment')? 'active':'' }}" href="{{ URL::to('apps/tada-payment') }}">
                    <i class="icon fa fa-circle-o"></i>TA/DA Payment</a></li>
                    
                  <li><a class="treeview-item {{ Request::is('apps/tada-payment')? 'active':'' }}" href="{{ route('apps.cash-requisition-payment.index') }}">
                    <i class="icon fa fa-circle-o"></i>Cash Requisition Payment</a></li>
                    
                  <li><a class="treeview-item {{ Request::is('apps/car-fuel-payment')? 'active':'' }}" href="{{ route('apps.car-fuel-payment.index') }}">
                    <i class="icon fa fa-circle-o"></i>Car Fuel Payment</a></li>  
                  <li><a class="treeview-item {{ Request::is('apps/overtime-payment')? 'active':'' }}" href="{{ route('apps.overtime-payment.index') }}">
                      <i class="icon fa fa-circle-o"></i>Driver Over Time Payment</a></li>   
                </ul>
               </li>
                    {{-- apps menu end  --}}
            @endcannot
          @endcannot
        @endcannot
      @endcannot
    @endcannot

    @can('isReportUser')
      <li ><a class="app-menu__item {{ Request::is('workshop-challan/create') ? 'active' : '' }} " href="{{ route('workshop-challan.create') }}"><i class="app-menu__icon fa fa-codiepie"></i><span class="app-menu__label">Service Supplier Challan</span></a></li>
    @endcan 
    @cannot('isAppsUser')
      {{-- Report start --}}
      <li class="treeview {{ Request::is('report*')? 'is-expanded' : '' }}" >
         <a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-file-text-o"></i><span class="app-menu__label">Report </span><i class="treeview-indicator fa fa-angle-right"></i></a>
         <ul class="treeview-menu">  
            @cannot('isSalesManager')             
              @cannot('isUser2')          
                  <li><a class="treeview-item {{ Request::is('report/client_report')? 'active':'' }} " href="{{ route('report.client_report') }}"><i class="icon fa fa-circle-o"></i> Client Report </a></li>
    
                  <li><a class="treeview-item {{ Request::is('report/supplier_report')? 'active':'' }}" href="{{ route('report.supplier_report') }}"><i class="icon fa fa-circle-o"></i> Supplier Report </a></li>
              @endcannot
              <li><a class="treeview-item {{ Request::is('report/stock_report')? 'active':'' }}" href="{{ route('report.stock_report') }}"><i class="icon fa fa-circle-o"></i> Stock Report </a></li>
    
              <li><a class="treeview-item {{ Request::is('report/invoice_report')? 'active':'' }}" href="{{ route('report.invoice_report') }}"><i class="icon fa fa-circle-o"></i> Purchase Report </a></li>
              @cannot('isUser2')
                  <li><a class="treeview-item {{ Request::is('report/quotation_report')? 'active':'' }}" href="{{ route('report.quotation_report') }}"><i class="icon fa fa-circle-o"></i> Quotation Report </a></li>
    
                  <li><a class="treeview-item {{ Request::is('report/requisition_report')? 'active':'' }}" href="{{ route('report.requisition_report') }}"><i class="icon fa fa-circle-o"></i> Work Order Report </a></li>
              @endcannot
            @endcannot
            
            @cannot('isUser2')
                <li><a class="treeview-item {{ Request::is('report/bill_report')? 'active':'' }}" href="{{ route('report.bill_report') }}"><i class="icon fa fa-circle-o"></i> Bill Report </a></li>
    
                <li><a class="treeview-item {{ Request::is('report/challan_report')? 'active':'' }}" href="{{ route('report.challan_report') }}"><i class="icon fa fa-circle-o"></i>Challan Report </a></li>
                
                <li><a class="treeview-item {{ Request::is('report/workshop-challan-report')? 'active':'' }}" href="{{ route('report.workshop-challan-report') }}"><i class="icon fa fa-circle-o"></i>Service Supplier Challan Report </a></li>
                
                <li><a class="treeview-item {{ Request::is('report/workshop-bill-report')? 'active':'' }}" href="{{ route('report.workshop-bill-report') }}"><i class="icon fa fa-circle-o"></i>Service Supplier Bill Report </a></li>
    
                @cannot('isSalesManager')
                    <li><a class="treeview-item {{ Request::is('report/money_receipt_report')? 'active':'' }}" href="{{ route('report.money_receipt_report') }}"><i class="icon fa fa-circle-o"></i>Money Receipt Report </a></li> 
                    <li><a class="treeview-item {{ Request::is('report/money-receipt-distribution')? 'active':'' }}" href="{{ route('report.money-receipt-distribution') }}"><i class="icon fa fa-circle-o"></i>Money Receipt Distribution </a></li> 
                  
                @endcannot
                
                <li><a class="treeview-item {{ Request::is('report/workshop-payment-report')? 'active':'' }}" href="{{ route('report.workshop-payment-report') }}"><i class="icon fa fa-circle-o"></i>Service Supplier Payment Report </a></li> 
    
                @cannot('isSeniorManager')
                  @cannot('isSalesManager')
                      <li><a class="treeview-item {{ Request::is('report/sales-report')? 'active':'' }}" href="{{ route('report.sales-report') }}"><i class="icon fa fa-circle-o"></i>Sales Report </a></li>
                  @endcannot
                @endcannot
                
                <li><a class="treeview-item {{ Request::is('report/sales_return_report')? 'active':'' }}" href="{{ route('report.sales_return_report') }}"><i class="icon fa fa-circle-o"></i>Sales Return Report </a></li>
    
                <li><a class="treeview-item {{ Request::is('report/purchase_return_report')? 'active':'' }}" href="{{ route('report.purchase_return_report') }}"><i class="icon fa fa-circle-o"></i>Purchase Return Report </a></li>
    
                <li><a class="treeview-item {{ Request::is('report/repair_stock_report')? 'active':'' }}" href="{{ route('report.repair_stock_report') }}"><i class="icon fa fa-circle-o"></i>Repair Stock in Report </a></li>
    
                <li><a class="treeview-item {{ Request::is('report/supplier-due-report')? 'active':'' }}" href="{{ route('report.supplier-due-report') }}"><i class="icon fa fa-circle-o"></i>Supplier Due Report </a></li>
                
                <li><a class="treeview-item {{ Request::is('report/supplier-payment-report')? 'active':'' }}" href="{{ route('report.supplier-payment-report') }}"><i class="icon fa fa-circle-o"></i>Supplier Payment Report </a></li>
    
                <li><a class="treeview-item {{ Request::is('report/pending_bill_report')? 'active':'' }}" href="{{ route('report.pending_bill_report',0) }}"><i class="icon fa fa-circle-o"></i>Pending Bill Report </a></li>
                
                <li><a class="treeview-item {{ Request::is('report/warranty-challan-report')? 'active':'' }}" href="{{ route('report.warranty-challan-report') }}"><i class="icon fa fa-circle-o"></i>Warranty Challan Report </a></li>
                
                <li><a class="treeview-item {{ Request::is('report/vat-tax-report')? 'active':'' }}" href="{{ route('report.vat-tax-report') }}"><i class="icon fa fa-circle-o"></i>VAT & TAX Deduct Report</a></li>
                
                <li><a class="treeview-item {{ Request::is('report/leave-report')? 'active':'' }}" href="{{ route('report.leave-report') }}"><i class="icon fa fa-circle-o"></i>Leave Report </a></li>
                <li><a class="treeview-item {{ Request::is('report/attendance-report')? 'active':'' }}" href="{{ route('report.attendance-report') }}"><i class="icon fa fa-circle-o"></i>Attendance Report </a></li>
            @endcannot
        
            @if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant')
                <li><a class="treeview-item {{ Request::is('report/profit_calculation')? 'active':'' }}" href="{{ route('report.profit_calculation') }}"><i class="icon fa fa-circle-o"></i>Profit Calculation Report </a></li>        
            @endif               
    
         </ul>
      </li>
      {{-- Report end --}}
    @endcannot
      @cannot('isUser2')
          {{-- Apps Report start --}}
        <li class="treeview {{ Request::is('apps-report*')? 'is-expanded' : '' }}" >
            <a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-file-text-o"></i><span class="app-menu__label">Apps Report </span><i class="treeview-indicator fa fa-angle-right"></i></a>
            <ul class="treeview-menu">
    
              <li><a class="treeview-item {{ Request::is('apps-report/service-report')? 'active':'' }}" href="{{ route('apps-report.service-report') }}"><i class="icon fa fa-circle-o"></i>Schedule Report </a></li>
              <li><a class="treeview-item {{ Request::is('apps-report/schedule-mail-report')? 'active':'' }}" href="{{ route('apps-report.schedule-mail-report') }}"><i class="icon fa fa-circle-o"></i>Supplier Mail Report </a></li> 
    
              {{-- <li><a class="treeview-item {{ Request::is('apps-report/service-message-report')? 'active':'' }}" href="{{ route('apps-report.service-message-report') }}"><i class="icon fa fa-circle-o"></i>Service Message Report </a></li>   --}}
    
              <li><a class="treeview-item {{ Request::is('apps-report/tada-report')? 'active':'' }}" href="{{ route('apps-report.tada-report') }}"><i class="icon fa fa-circle-o"></i>TA/DA Report </a></li>
              <li><a class="treeview-item {{ Request::is('apps-report/tada-payment-report')? 'active':'' }}" href="{{ route('apps-report.tada-payment-report') }}"><i class="icon fa fa-circle-o"></i>TA/DA Payment Report </a></li> 
              <li><a class="treeview-item {{ Request::is('apps-report/cash-requisition-report')? 'active':'' }}" href="{{ route('apps-report.cash-requisition-report') }}"><i class="icon fa fa-circle-o"></i>Cash Requisition Report </a></li> 
              <li><a class="treeview-item {{ Request::is('apps-report/cash-requisition-payment-report')? 'active':'' }}" href="{{ route('apps-report.cash-requisition-payment-report') }}"><i class="icon fa fa-circle-o"></i>Cash Requisition Payment Report </a></li> 
              <li><a class="treeview-item {{ Request::is('apps-report/tada-cash-req-purpose-report')? 'active':'' }}" href="{{ route('apps-report.tada-cash-req-purpose-report') }}"><i class="icon fa fa-circle-o"></i>TADA/Cash Req. Purpose Report </a></li> 
              <li><a class="treeview-item {{ Request::is('apps-report/individual-tada-cash-req-report')? 'active':'' }}" href="{{ route('apps-report.individual-tada-cash-req-report') }}"><i class="icon fa fa-circle-o"></i>Individual TADA/Cash Req.Report </a></li> 
              <li><a class="treeview-item {{ Request::is('apps-report/car-fuel-payment-report')? 'active':'' }}" href="{{ route('apps-report.car-fuel-payment-report') }}"><i class="icon fa fa-circle-o"></i>Car Fuel Payment Report </a></li>
              <li><a class="treeview-item {{ Request::is('apps-report/overtime-payment-report')? 'active':'' }}" href="{{ route('apps-report.overtime-payment-report') }}"><i class="icon fa fa-circle-o"></i>Overtime Payment Report </a></li>
              <li><a class="treeview-item {{ Request::is('apps-report/request-quotation-report')? 'active':'' }}" href="{{ route('apps-report.request-quotation-report') }}"><i class="icon fa fa-circle-o"></i>Request Quotation Report </a></li>
              @if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant' || Auth::user()->emp_id == 20191126)
                <li><a class="treeview-item {{ Request::is('apps-report/car-schedule-report')? 'active':'' }}" href="{{ route('apps-report.car-schedule-report') }}"><i class="icon fa fa-circle-o"></i>Car Scheule Report </a></li>
              @endif
            </ul>
        </li>
        {{-- Apps Report end --}}
      @endcannot

    @cannot('isManager')
      @cannot('isAdmin')
        @cannot('isUser2')
        @cannot('isAppsUser')
            {{-- warehouse menu --}}
          <li class="treeview {{ Request::is('warehouse*')? 'active' : '' }}">
              <a class="app-menu__item {{ Request::is('warehouse*')? 'active' : '' }}" href="{{ route('warehouse.index') }}" >
              <i class="app-menu__icon fa fa-home"></i>
              <span class="app-menu__label">Warehouse</span>
              </a>
          </li>
        @endcannot
        @endcannot
      @endcannot
    @endcannot     
    
   <!-- <li class="treeview">-->
   <!--   <a class="app-menu__item {{ Request::is('no-serial-product*')? 'active' : '' }}" href="" >-->
   <!--   <i class="app-menu__icon fa fa-home"></i>-->
   <!--   <span class="app-menu__label">No Serial Product</span>-->
   <!--   </a>-->
   <!--</li>-->

   </ul>
</aside>
