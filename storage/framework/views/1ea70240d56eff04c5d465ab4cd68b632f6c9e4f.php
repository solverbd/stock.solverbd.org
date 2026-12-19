<header class="app-header"><meta http-equiv="Content-Type" content="text/html; charset=utf-8"><a class="app-header__logo" href="<?php echo e(route('.')); ?>"><?php echo e(config('app.name')); ?></a>
  <a class="app-sidebar__toggle" href="#" data-toggle="sidebar" aria-label="Hide Sidebar"></a>

  <ul class="app-nav">
    <?php echo $__env->yieldContent('search'); ?>
    
    <!--Notification Menu-->
<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isReportUser')): ?>
<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isAppsUser')): ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser')): ?>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isAccountant')): ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSalesManager')): ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>
              <li class="dropdown">
                <a class="app-nav__item" href="#" data-toggle="dropdown" aria-label="Show notifications"><i class="fa fa-quora">Checked</i> (<span class="total_pending"></span>) </a>
                <ul class="app-notification dropdown-menu dropdown-menu-right">
                  <li class="app-notification__title">You have <span class="total_pending "></span> notifications.</li>
                  <div class="app-notification__content ">
                    <li>
                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSalesManager')): ?>
                        <a href="<?php echo e(route('report_check.pending_quotation')); ?>" class="app-notification__item  pn_q" >
                            <span> Quotation pending(<span class="pending_qut" ></span>)</span>
                        </a>
                        
                        <a href="<?php echo e(route('report_check.pending_bill')); ?>" class="app-notification__item pn_b" >
                          <span> Bill/Challan pending(<span class="pending_bill" ></span>)</span>
                        </a>
                        <a href="<?php echo e(route('report_check.pending_purchase')); ?>" class="app-notification__item pn_p" >
                          <span> Purchase pending(<span class="pending_purchase" ></span>)</span>
                        </a>
    
                        <a href="<?php echo e(route('report_check.pending_stock')); ?>" class="app-notification__item pn_o" >
                          <span> Pending Opening Stock(<span class="pending_stock " ></span>)  </span>
                        </a>
    
                        <a href="<?php echo e(route('report_check.pending_repair_stock')); ?>" class="app-notification__item pn_re" >
                            <span> Pending Repair Stock(<span class="pending_repair " ></span>)  </span>
                        </a>
    
                        <a href="<?php echo e(route('report_check.pending_damage_stock')); ?>" class="app-notification__item pn_dam" >
                            <span> Pending Damage Stock(<span class="pending_damage " ></span>)  </span>
                        </a>
                      <?php endif; ?>
    
                      <a href="<?php echo e(route('report_check.money_receipt_check')); ?>" class="app-notification__item pn_recpt" >
                          <span> Pending Money Collection(<span class="pending_receipt " ></span>)  </span>
                      </a>
    
                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSalesManager')): ?>
                        <!--<a href="<?php echo e(route('report_check.supplier-payment-check')); ?>" class="app-notification__item pn_sup_payment" >-->
                        <!--    <span> Pending Supplier Payment(<span class="pending_sup_pay " ></span>)  </span>-->
                        <!--</a>-->
                        
                        <a href="<?php echo e(route('report_check.workshop-challan-check')); ?>" class="app-notification__item workshop_challan" >
                            <span> Pending Workshop Challan(<span class="pending_workshop_challan " ></span>)  </span>
                        </a>
                        
                        <a href="<?php echo e(route('report_check.workshop-bill-check')); ?>" class="app-notification__item workshop_billc" >
                          <span> Pending Workshop Bill(<span class="pending_workshop_billc " ></span>)  </span>
                        </a>
    
                        <a href="<?php echo e(route('report_check.workshop-payment-check')); ?>" class="app-notification__item workshop_paymentc" >
                           <span> Pending Workshop Payment(<span class="pending_workshop_paymentc " ></span>)  </span>
                        </a>
                      <?php endif; ?>
                          
    
                    </li>
                  </div>
                  </div>            
                </ul>
    
              </li>
            <?php endif; ?>
        <?php endif; ?>
      <?php endif; ?>
    <?php endif; ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser')): ?>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isManager')): ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isAccountant')): ?>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSalesManager')): ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isAdmin')): ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>
                  <li class="dropdown">
                    <a class="app-nav__item" href="#" data-toggle="dropdown" aria-label="Show notifications"><i class="fa fa-autoprefixer">Authorized</i>(<span class="total_pending_ap"></span>) </a>
                    <ul class="app-notification dropdown-menu dropdown-menu-right">
                      <li class="app-notification__title">You have <span class="total_pending_ap "></span> notifications.</li>
                      <div class="app-notification__content ">
                        <li>
                          <a href="<?php echo e(route('report_approve.pending_quotation_approve')); ?>" class="app-notification__item pn_qa" >
                              <span> Quotation pending(<span class="pending_qut_ap " ></span>)</span>
                          </a>
                          
                          <a href="<?php echo e(route('report_approve.pending_bill_approve')); ?>" class="app-notification__item pn_ba" >
                              <span> Bill/Challan pending(<span class="pending_bill_ap" ></span>)</span>
                          </a>
                          
                          <a href="<?php echo e(route('report_approve.pending-workshop-bill-approve')); ?>" class="app-notification__item pn_workshop_ba" >
                                <span> Workshop Bill pending(<span class="pending_workshop_bill_ap" ></span>)</span>
                          </a> 
                          
                          <a href="<?php echo e(route('report_approve.pending-workshop-payment-approve')); ?>" class="app-notification__item pn_workshop_pa" >
                            <span> Workshop Payment pending(<span class="pending_workshop_payment_ap" ></span>)</span>
                          </a> 
                          
                          <a href="<?php echo e(route('report_approve.supplier-payment-approve')); ?>" class="app-notification__item pn_sup_payment" >
                              <span> Pending Supplier Payment(<span class="pending_sup_pay " ></span>)  </span>
                          </a>
                          
                          <a href="<?php echo e(route('report_approve.pending-tada-payment-approve')); ?>" class="app-notification__item pn_tada_pa" >
                            <span> TADA Payment pending(<span class="pending_tada_payment_ap" ></span>)</span>
                          </a>
                          
                          <a href="<?php echo e(route('report_approve.pending-cash-requisition-payment-approve')); ?>" class="app-notification__item pn_cash_requisition_pa" >
                            <span> Cash Requisition Payment pending(<span class="pending_cash_requisition_payment_ap" ></span>)</span>
                          </a> 
                          
                          <a href="<?php echo e(route('report_approve.pending-overtime-payment')); ?>" class="app-notification__item pn_overtime_pa" >
                            <span> Overtime Payment pending(<span class="pending_overtime_payment_ap" ></span>)</span>
                          </a> 
                          <?php if(auth()->user()->user_type == 'management'): ?>
                            <a href="<?php echo e(route('report_approve.pending-investment-profit-payment')); ?>" class="app-notification__item pn_investment" >
                              <span> Investment Payment Pending(<span class="pn_investment_payment_ap" ></span>)</span>
                            </a>
                          <?php endif; ?>
                            
                        </li>
                      </div>
                      </div>            
                    </ul>
                  </li>
                  
                  <li class="dropdown">
                      <a class="app-nav__item" href="<?php echo e(route('report_approve.pending-money-receipt')); ?>"><i class="fa fa-autoprefixer">Bill Collection</i>(<span class="total_pending_moneyreceipt">0</span>) </a>
                  </li>
                  
                  <li class="dropdown pn_old_bill_menu d-none">
                      <a class="app-nav__item" href="<?php echo e(route('report.pending_bill_report',0)); ?>"><i class="fa fa-autoprefixer">Pending Bill</i>(<span class="totalOldPendingBill">0</span>) </a>
                  </li> 
                <?php endif; ?>
            <?php endif; ?>
          <?php endif; ?>
        <?php endif; ?>
      <?php endif; ?>
    <?php endif; ?>        
    
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>
    <li class="dropdown reorder_menu d-none">
      <a class="app-nav__item" href="<?php echo e(route('report.product-reorder-report')); ?>"><i class="fa fa-autoprefixer">Product Reorder</i>(<span class="total_reorder">0</span>) </a>
    </li>        
    <?php endif; ?>
<?php endif; ?>
<?php endif; ?>
    
    
    <!-- User Menu-->
    <li class="dropdown "><a class="app-nav__item" href="#" data-toggle="dropdown" aria-label="Open Profile Menu"><i class="fa fa-user fa-lg border border-white rounded-circle p-1"></i></a>
      <ul class="dropdown-menu settings-menu dropdown-menu-right">
        <li><a class="dropdown-item" href="<?php echo e(route('profile.index',Auth::user()->emp_id )); ?>"><i class="fa fa-user fa-lg"></i> Profile</a></li>
        
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isReportUser')): ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser')): ?>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isManager')): ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isAdmin')): ?>
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSalesManager')): ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSeniorManager')): ?>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isAccountant')): ?>
                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isUser2')): ?>
                       <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isAppsUser')): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('user.all_user')); ?>"><i class="fa fa-users fa-lg"></i> All User</a></li>
                      <?php endif; ?>
                      <?php endif; ?>
                  <?php endif; ?>
                <?php endif; ?>
              <?php endif; ?>
            <?php endif; ?>
          <?php endif; ?>
        <?php endif; ?>      
        <?php endif; ?>      

        <li>
          <a class="dropdown-item" href="<?php echo e(route('logout')); ?>"
            onclick="event.preventDefault();
            document.getElementById('logout-form').submit();">            
            <i class="fa fa-sign-out fa-lg"></i> Logout
          </a>
          <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
            <?php echo csrf_field(); ?>
          </form>
        </li>

      </ul>
    </li>

  </ul>
</header>

<?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/layouts/header.blade.php ENDPATH**/ ?>