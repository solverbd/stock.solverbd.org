
<?php $__env->startSection('title', 'Report | Investment/Withdraw Details'); ?>
<?php $__env->startPush('css'); ?>
  <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title mb-2 py-2">
    <div class=" mx-3">
      <h1><i class="fa fa-th-list"></i> Investment/Withdraw Details </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb mx-3">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Investment/Withdraw Details</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <form action="" class="row table-bg mt-2 py-2" id="searchForm">
    <?php echo csrf_field(); ?>
    <div class="col-md-6 col-sm-12 col-12 mb-1">
      <label for="empId" class="font-weight-bold mb-0" >Employee: </label>
      <select name="emp_id" id="empId" name="emp_id" class="form-control text-capitalize">
        <option value="">All Employee</option>
        <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($employee->emp_id); ?>" class="text-capitalize"><?php echo e(strtolower($employee->first_name)); ?> <?php echo e(strtolower($employee->last_name)); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
  </form>

  <div class="row table-bg mt-4 py-2">
    <div class="col-md-12">
      <table class="table table-hover table-striped " id="investmentTable">
        <thead class="text-center bg-primary">                   
          <th>SL#</th>
          <th>Employee</th>
          <th>Date</th>
          <th>Investment/Withdraw</th>
          <th>Amount</th>
          <th>Action</th>
        </thead>
        <tbody id="result">
          <?php $__currentLoopData = $investments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $investment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>        
                <td><?php echo e(++$key); ?></td>              
                <td class="text-capitalize"><?php echo e(strtolower($investment->employee->first_name)); ?> <?php echo e(strtolower($investment->employee->last_name)); ?></td>
                <td class="text-capitalize" ><?php echo e(date('F d, Y', strtotime($investment->date))); ?></td>
                <td class="text-capitalize text-center" >
                    <span class="rounded p-1 text-white <?php echo e($investment->type == 'investment'? 'bg-primary':'bg-danger'); ?>"><?php echo e($investment->type); ?></span>
                </td> 
                <td class="text-right pr-3">
                    <span class="font-weight-bold"><?php echo e($investment->type == 'investment'? '+':'-'); ?></span> &nbsp;
                    <?php echo e(number_format($investment->amount,2)); ?>

                </td> 
                <td>
                    <div class="dropdown rounded">
                        <button class="btn btn-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">Action</button>
                        <div class="dropdown-menu rounded p-1">
                            <?php if($investment->edit_status == 'open'): ?>  
                                <?php if(auth()->user()->user_type == 'management'): ?>
                                    <form action="<?php echo e(route('investment.lock',$investment->id)); ?>" method="post" class="dropdown-item bg-warning d-inline-block text-white lockForm" onsubmit="lockForm(event)">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>                      
                                        <button type="submit" class="bg-transparent border-0 text-white w-100 text-left pl-0"> <i class="fa fa-lock" ></i> Lock</button>
                                    </form>
                                <?php endif; ?>
                                <a class="dropdown-item bg-info text-white" href="<?php echo e(route('investment.edit',$investment->id)); ?>"><i class="fa fa-edit" > Edit</i></a> 
                                <form action="<?php echo e(route('investment.destroy',$investment->id)); ?>" method="post" class="dropdown-item bg-danger d-inline-block text-white deleteForm" onsubmit="deleteForm(event)">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>                      
                                    <button type="submit" class="bg-transparent border-0 text-white w-100 text-left pl-0"> <i class="fa fa-trash" ></i> Delete</button>
                                </form>
                            <?php elseif(auth()->user()->user_type == 'management'): ?>
                                <form action="<?php echo e(route('investment.unlock',$investment->id)); ?>" method="post" class="dropdown-item bg-danger d-inline-block text-white unlockForm" onsubmit="unlockForm(event)">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>                      
                                    <button type="submit" class="bg-transparent border-0 text-white d-block w-100 text-left pl-0"> <i class="fa fa-unlock" ></i> Unlock</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </td>                    
            </tr>          
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>
  </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
  <!-- Jquery DataTable Plugin Js -->
  <script src="<?php echo e(asset('/js/jquery.dataTables.min.js')); ?>"></script>
  <script>
    $('#investmentTable').DataTable({
      paging: false,
      searching: false
    });

        // search form submit function
    $('#empId').on('change', function(event){
        let monthNames = [ "January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December" ];
        let emp_id = $(this).val();
      $.ajax({
        type: "get",
        url: "<?php echo e(url('investment/filter')); ?>/"+emp_id,
        dataType: "json",
        success: function(data){
          $('#investmentTable').DataTable().destroy();
          let invest = '';
          $.each(data, function(i, item){
            i++;
            let date = item.date.split('-');
            invest += `<tr>        
                <td>${ i }</td>              
                <td class="text-capitalize">${ item.employee.first_name.toLowerCase() } ${ item.employee.last_name.toLowerCase() }</td>
                <td class="text-capitalize" >
                    ${ monthNames[date[1]-1] } ${ date[2] }, ${ date[0] }
                </td>
                <td class="text-capitalize text-center" >
                    <span class="rounded p-1 text-white ${ item.type == 'investment'? 'bg-primary':'bg-danger' }">${ item.type }</span>
                </td> 
                <td class="text-right pr-3">
                    <span class="font-weight-bold">${ item.type == 'investment'? '+':'-' }</span> &nbsp;
                    ${ parseFloat(item.amount).toLocaleString() }
                </td>  
                <td>
                    <div class="dropdown rounded">
                        <button class="btn btn-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">Action</button>
                        <div class="dropdown-menu rounded p-1">`;
                            if(item.edit_status == 'open'){  
                                if('<?php echo e(auth()->user()->user_type); ?>' == 'management'){
                                    invest += `<form action="/investment/lock/${ item.id }" method="post" class="dropdown-item bg-warning d-inline-block text-white lockForm" onsubmit="lockForm(event)">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>                      
                                        <button type="submit" class="bg-transparent border-0 text-white w-100 text-left pl-0"> <i class="fa fa-lock" ></i> Lock</button>
                                    </form>`;
                                }
                                invest += `<a class="dropdown-item bg-info text-white" href="/investment/${ item.id }/edit"><i class="fa fa-edit" > Edit</i></a> 
                                <form action="/investment/destroy/${ item.id }" method="post" class="dropdown-item bg-danger d-inline-block text-white deleteForm" onsubmit="deleteForm(event)">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>                      
                                    <button type="submit" class="bg-transparent border-0 text-white w-100 text-left pl-0"> <i class="fa fa-trash" ></i> Delete</button>
                                </form>`;
                            }else if('<?php echo e(auth()->user()->user_type); ?>' == 'management'){
                                invest += `<form action="/investment/unlock/${ item.id }" method="post" class="dropdown-item bg-danger d-inline-block text-white unlockForm" onsubmit="unlockForm(event)">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>                      
                                    <button type="submit" class="bg-transparent border-0 text-white d-block w-100 text-left pl-0"> <i class="fa fa-unlock" ></i> Unlock</button>
                                </form>`;
                            }
                            invest += `</div>
                    </div>
                </td>                    
            </tr>`;
          });
          $('#result').html(invest);
          $('#investmentTable').DataTable({
            paging: false,
          });
        },
        error: function(xhr, status, error){
          console.log(status);
          console.log(error);
        }
      });
    });

    // delete form submit function
    function deleteForm(event){
      let isConfirm = confirm("Are you sure? You want to delete the Investment/Withdraw.");
      if(isConfirm){
        $('#loader').removeClass('d-none');
        return true;
      }else{
        event.preventDefault();
      }
    };


    function unlockForm(event){
      let isConfirm = confirm("Are you sure? You want to unlock the Investment/Withdraw.");
      if(isConfirm){
        $('#loader').removeClass('d-none');
        return true;
      }else{
        event.preventDefault();
      }
    }
    function lockForm(event){
      let isConfirm = confirm("Are you sure? You want to lock the Investment/Withdraw.");
      if(isConfirm){
        $('#loader').removeClass('d-none');
        return true;
      }else{
        event.preventDefault();
      }
    }

  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/investment/show.blade.php ENDPATH**/ ?>