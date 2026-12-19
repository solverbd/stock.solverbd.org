<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isSeniorManager')): ?>
  <div class="app-title py-2 mb-3">
    <div>
      <h1><i class="fa fa-dashboard"></i> Dashboard</h1>
      <p>Summary of report</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
    </ul>
  </div>
  <div class="row">
    <div class="col-md-6 mb-3 col-lg-3">
      <div class="card font-weight-bold  <?php echo e($tada>0? 'expired_alert':''); ?>" style="background: lightgray; min-height: 172px;">
        <div class="card-body p-2">
          <h5 class="card-title mb-0 text-center">Pending TA/DA</h5>
          <p class="card-text mb-0">More than 3 days</p>
          <p class="card-text mb-0">Total Pending: <?php echo e(number_format($tada)); ?></p>
          <p class="card-text ">Total Pending Amount: <?php echo e(number_format($tada_due)); ?></p>
          <a href="<?php echo e(route('apps-report.tada-report')); ?>" class="btn btn-primary btn-sm align-content-center">Go to report</a>
        </div>
      </div>
    </div>


    <div class="col-md-6 mb-3 col-lg-3">
      <div class="card  font-weight-bold <?php echo e($cash_requisition>0? 'expired_alert':''); ?>" style="background: lightgray; min-height: 172px;">
        <div class="card-body p-2">
          <h5 class="card-title text-center mb-0">Pending Cash Requisition</h5>
          <p class="card-text mb-0">More than 3 days</p>
          <p class="card-text mb-0">Total Pending: <?php echo e(number_format($cash_requisition)); ?></p>
          <p class="card-text ">Total Pending Amount: <?php echo e(number_format($cash_req_due)); ?></p>
          <a href="<?php echo e(route('apps-report.cash-requisition-report')); ?>" class="btn btn-primary btn-sm align-content-center">Go to report</a>
        </div>
      </div>
    </div>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('isAppsUser')): ?>
        <?php if($collect_money_receipt + $check_money_receipt + $author_money_receipt>0): ?>
          <div class="col-md-6 mb-3 col-lg-3">
            <div class="card text-white font-weight-bold expired_alert" style="background: lightgray;" >
              <div class="card-body p-2">
                <h5 class="card-title text-center mb-0">Pending Money Receipt</h5>
                <p class="card-text mb-0">Total Pending: <?php echo e(number_format($collect_money_receipt + $check_money_receipt + $author_money_receipt)); ?></p>
                <p class="card-text mb-0">Bill Collect Pending: &nbsp; <?php echo e(number_format($collect_money_receipt)); ?>  </p>
                <p class="card-text mb-0">Checked Pending: &nbsp; <?php echo e(number_format($check_money_receipt)); ?>  </p>
                <p class="card-text mb-0">Authorized Pending: &nbsp; <?php echo e(number_format($author_money_receipt)); ?>  </p>
                <p class="card-text mb-0">Authorized Unlock: &nbsp; <?php echo e(number_format($unlock_money_receipt)); ?>  </p>
                <a href="<?php echo e(route('money_receipt.create')); ?>" class="btn btn-primary btn-sm align-content-center">Go to Money Receipt</a>
                <span class="btn btn-primary btn-sm ml-1" onclick="pending_mnydef()" >Details</span>
              </div>
            </div>
          </div>
        <?php endif; ?>
    
    
        <?php if($tax_token>0): ?>
          <div class="col-md-6 mb-3 col-lg-3">
            <div class="card text-white font-weight-bold expired_alert" style="background: lightgray;" >
              <div class="card-body p-2">
                <h5 class="text-center" ><i class="fa fa-car" style="font-size: 53px;" ></i></h5>
                <h5 class="card-title text-center mb-0">Your car tax token would be expire soon!!!</h5>
                <p class="card-text mb-0">Total Car: &nbsp; <?php echo e(number_format($tax_token)); ?>  </p>
                <p class="text-center mb-0" ><span class="btn btn-primary btn-sm ml-1" onclick="expireTaxTokenf()" >Details</span></p>
              </div>
            </div>
          </div>
        <?php endif; ?>
        
        
        <?php if($total_increment>0): ?>
          <div class="col-md-6 mb-3 col-lg-3">
            <div class="card text-white font-weight-bold expired_alert" style="background: lightgray;" >
              <div class="card-body p-2">
                <h5 class="text-center" >
                  <i class="fa fa-users mr-3" style="font-size: 53px;" ></i>
                  <i class="fa fa-arrow-right" style="font-size: 25px;" ></i>
                  <i class="fa fa-usd ml-3" style="font-size: 53px;" ></i>
                </h5>
                <h5 class="card-title text-center mb-0">It is time to increase the salaries of <?php echo e($total_increment); ?> employee<?php echo e($total_increment >1 ? 's':''); ?> !!!</h5>
                <p class="text-center mb-0 mt-3 mb-1"  ><span class="btn btn-primary btn-sm ml-1" onclick="incrementDetailsf()" >Details</span></p>
              </div>
            </div>
          </div>
        <?php endif; ?>
    
        <?php if($apps_purchase_requisiton > 0): ?>
          <div class="col-md-6 mb-3 col-lg-3">
            <div class="card text-white font-weight-bold expired_alert" style="background: lightgray;" >
              <div class="card-body p-2">
                <h5 class="text-center" >
                  <i class="fa fa-registered mr-3" style="font-size: 53px;" ></i>
                </h5>
                <h5 class="card-title text-center mb-0"><?php echo e($apps_purchase_requisiton); ?> Purchase requisitons is pending  !!!</h5>
                <p class="text-center mb-0 mt-3 mb-1"  ><span class="btn btn-primary btn-sm ml-1" onclick="purRequDetailsf()" >Details</span></p>
              </div>
            </div>
          </div>
        <?php endif; ?>
        
        
        <?php if($total_schedule > 0): ?>
          <div class="col-md-6 mb-3 col-lg-3">
            <div class="card text-white font-weight-bold bg-success" style="background: lightgray; height: 169px;" >
              <div class="card-body p-2">
                <h5 class="text-center" >
                  <i class="fa fa-scribd mr-3" style="font-size: 45px;" ></i>
                </h5>
                <h5 class="card-title text-center mb-0">Today Total Schedules: <?php echo e($total_schedule); ?>.</h5>
                
                <p class="text-center mb-0 mt-3 mb-1"  >
                    <a href="<?php echo e(route('apps-report.service-report')); ?>" class="btn btn-primary btn-sm align-content-center">Go to report</a>
                    <span class="btn btn-primary btn-sm ml-1" onclick="scheduleDetailsf()" >Details</span>
                </p>
              </div>
            </div>
          </div>
        <?php endif; ?>
    <?php endif; ?>
    

  </div>


    
    <!-- Modal -->
    <div class="modal fade" id="pendingMoneyModal" tabindex="-1" role="dialog" aria-labelledby="pendingMonetitled" aria-hidden="true" data-backdrop="static">
      <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header py-2">
            <h5 class="modal-title" id="pendingMonetitled">Pending Money Receipt Details</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body py-0">
            <ul class="nav nav-pills mb-2 py-1 px-3" id="pills-tab" role="tablist" style="background: lightgray; " >
              <li class="nav-item">
                <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="Bill_Collect_Pending" aria-selected="true" onclick="Bill_Collect_Pendingf()" >Bill Collect Pending</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="Checked_Pending" aria-selected="false" onclick="Checked_Pendingf()" >Checked Pending</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="Authorized_Pending" aria-selected="false" onclick="Authorized_Pendingf()" >Authorized Pending</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="pills-contact-tab2" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="Authorized_Unlock" aria-selected="false" onclick="Authorized_Unlockf()" >Authorized Unlock</a>
              </li>
            </ul>
            <div class="tab-content " id="pills-tabContent" style="background: lightgray;">
              <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                <table class="table table-hover table-striped table-bordered table-responsive-md table-responsive-sm" id="pen_mny_result" >
                  <thead class="bg-primary text-center" >                  
                    <th class="align-middle" >SL#</th>
                    <th class="align-middle" >Receipt No</th>
                    <th class="align-middle" >Receipt Date</th>
                    <th class="align-middle" >Factory</th>
                    <th class="align-middle" >Receipt Type</th>
                    <th class="align-middle" >Payment Type</th>
                    <th class="align-middle" >Amount</th>
                    <th class="align-middle" >Status</th>    
                  </thead>
                  <tbody class="pen_mny_result"></tbody>
                </table>
              </div>
            </div>
          </div> 
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>        
        </div>
      </div>
    </div>
    
    
    
        
    <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="pendingMonetitled" aria-hidden="true" data-backdrop="static">
      <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header py-2">
            <h5 class="modal-title" id="detailsTitle"></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body py-0 detailsResult" style="max-height: 500px; overflow-y: scroll;" >
          </div> 
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>        
        </div>
      </div>
    </div>
            


    
    <div class="modal fade" id="muldetailsModal" tabindex="-1" role="dialog" aria-labelledby="muldtetite" aria-hidden="true" data-backdrop="static">
      <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border border-success">
          <div class="modal-header py-2">
            <h5 class="modal-title" id="muldtetite"></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body py-0 mulDetailsResult" style="max-height: 500px; overflow-y: scroll;"></div> 
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>        
        </div>
      </div>
    </div>
    
    
    
<?php endif; ?>
      

<?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/layouts/content.blade.php ENDPATH**/ ?>