
<?php $__env->startSection('title', 'Report | Attendance Report'); ?>
<?php $__env->startPush('css'); ?>
  <link href="<?php echo e(asset('/css/jquery.dataTables.min.css')); ?>" rel="stylesheet">
  <style>
    div.dataTables_wrapper div.dataTables_filter{
      display: none;
    }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <div class="app-title mb-1 py-0">
    <div>
      <h1><i class="fa fa-th-list"></i> Attendance Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Home</a></li>
      <li class="breadcrumb-item active">Attendance report</li>
    </ul>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>  
  <input type="hidden" value="<?php echo e(csrf_token()); ?>" id="token">
  <form action="" method="post" id="searchForm" class="table-bg mt-2 py-2 row" >
    <?php echo csrf_field(); ?>
    <div class="col-xl-4 col-md-4 col-sm-12 col-12 px-1">
      <label for="date" class="mb-0 font-weight-bold">Date:</label>
      <div class="input-group">
        <input type="text" name="from_date" value="<?php echo e(date('d-m-Y')); ?>" id="date" class="form-control date" >
        <input type="text" name="to_date" value="<?php echo e(date('d-m-Y')); ?>" class="form-control date" >
      </div>
    </div>
    <div class="col-xl-6 col-md-5 col-sm-12 col-12 px-1">
      <div class="form-group">
        <label for="employee_id" class="mb-0 font-weight-bold ">Employee:</label>
        <select name="emp_id" id="employee_id" class="text-capitalize form-control">
          <option value="">Select Employee</option>
          <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($employee->emp_id); ?>" class="text-capitalize" ><?php echo e(strtolower($employee->first_name)); ?> <?php echo e(strtolower($employee->last_name)); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
    </div>
    <div class="col-xl-2 col-md-2 col-12 col-sm-12 text-center px-1">
      <button type="button" class="btn btn-sm btn-primary mt-xl-4 mt-md-4" title="Click for search" onclick="attendanceSearch()"><i class="fa fa-search" ></i></button>
      <button type="button" class="btn btn-sm btn-primary mt-xl-4 mt-md-4 exportToExcel" >Export to Excel</button>
    </div>
  </form> 
  <div class="table-bg mt-2 py-2 row default">    
    <div class="col-md-12 attendance">      
      <table class="table table-hover table-striped">
        <thead class="bg-primary text-center" >
          <th class="align-middle" >SL</th>
          <th class="align-middle" >Name</th>
          <th class="align-middle" >Date</th>
          <th class="align-middle" >Checkin Time</th>
          <th class="align-middle" >Checkin Location</th>
          <th class="align-middle" >Checkout Time</th>
          <th class="align-middle" >Checkout Location</th>
        </thead>
        <tbody id="attendanceShow">
          <?php $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td><?php echo e(++$key); ?></td>
              <td><?php echo e(ucwords(strtolower($attendance->employee_name))); ?></td>
              <td><?php echo e(date('d-m-Y',strtotime($attendance->date))); ?></td>
              <td><?php echo e(date('H:i:s d-m-Y',strtotime($attendance->checkin_time))); ?></td>
              <td><?php echo e($attendance->checkin_address); ?></td>
              <td><?php echo e(isset($attendance->checkout_time)? date('H:i:s d-m-Y',strtotime($attendance->checkout_time)):'---'); ?></td>              
              <td><?php echo e($attendance->checkout_address? $attendance->checkout_address: '---'); ?></td>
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
  <script src="<?php echo e(asset('/js/bootstrap-datepicker.js')); ?>"></script>
  <script>
    $('#billTable').DataTable({
      paging: false,
    });

    $('.date').datepicker({ 
      format: 'dd-mm-yyyy',
      endDate: new Date(),
    });

    // export to excel function
    $(".exportToExcel").click(function(event){
      // let file = new Blob([$('.attendance').html()], {type:"application/vnd.ms-excel; charset=utf-8"});
      // let url = URL.createObjectURL(file);
      let a = $("<a />", {
        href: 'data:text/csv;charset=utf-8,%EF%BB%BF'+encodeURIComponent($('.attendance').html()),
        download: "attendance-report.xls"}).appendTo("body").get(0).click();
        event.preventDefault();
    });

    // attendance report search function
    // search by employee and from,to date
    function attendanceSearch(){
      formData = $('#searchForm').serialize();
      $.ajax({
        type: "post",
        url: "<?php echo e(route('report.attendance-search')); ?>",
        data: formData,
        success: function(response){
          let data = JSON.parse(response);
          let total = data.length;
          let result = '';
          let sl = 1;
          if(total>0){
            for (let index = 0; index < total; index++) {
              let date = new Date(data[index]['date']);
              let checkin_time = new Date(data[index]['checkin_time']);
              let checkout_time = new Date(data[index]['checkout_time']);
              result += '<tr>'
                +'<td>'+ sl++ +'</td>'
                +'<td>'+ data[index]['employee_name'] +'</td>'
                +'<td>'+ date.getDate() +'-'+(date.getMonth()+1)+'-'+date.getFullYear() +'</td>'
                +'<td>'+ checkin_time.getHours()+':'+checkin_time.getMinutes()+':'+checkin_time.getSeconds()+' '+checkin_time.getDate()+'-'+(checkin_time.getMonth()+1)+'-'+checkin_time.getFullYear() +'</td>'
                +'<td>'+ data[index]['checkin_address'] +'</td>'
                +'<td>';
                  if (data[index]['checkout_time'] == null) {
                    result += '---';
                  }else{
                    result += checkout_time.getHours()+':'+checkout_time.getMinutes()+':'+checkout_time.getSeconds()+' '+checkout_time.getDate()+'-'+(checkout_time.getMonth()+1)+'-'+checkout_time.getFullYear(); 
                  }                  
                result += '</td>'              
                +'<td>';
                  if(data[index]['checkout_address'] == null){
                    result += '---';
                  }else{
                    result += data[index]['checkout_address'];
                  }
                  result += '</td>'
              +'</tr>';        
            }
          }else{
            result += '<tr><td class="text-center" colspan="7" >Attendance not found!</td></tr>';
          }
          $('#attendanceShow').html(result);
        },
        error: function(http,status,error){
          
        }
      })
    }

  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/report/attendance_report.blade.php ENDPATH**/ ?>