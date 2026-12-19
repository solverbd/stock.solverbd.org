

<?php $__env->startSection('title','Home'); ?>

<?php $__env->startPush('css'); ?>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
	<?php echo $__env->make('layouts.content', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

	<script type="text/javascript">
		var token = "<?php echo e(csrf_token()); ?>";
		
            // employee salary increment pending function
	    function incrementDetailsf() {
	        $.ajax({
	          type:"get",
	          url:"<?php echo e(route('dashboard.salary-increment-pending-employee')); ?>",
	          success:function(result){
	            $('.detailsResult').html(result);
	            $('#detailsTitle').text('Pending Employee Salary Increment Report');
	            $('#detailsModal').modal({
	              backdrop: 'static',
	              keyboard: false
	            });
	          }
	        });
	    }


	    // all select function
	    function allEmpSltf() {
	    	if ($('#allEmpSlt').is(":checked")) {
		    	$('.emp-inc-sl').prop( "checked", true);
		    }else{
		    	$('.emp-inc-sl').prop( "checked", false);
		    }
	    }

	    // notification dissmiss function
	    function notificatinDismissf() {
	    	$('.dismissToken').val('<?php echo e(csrf_token()); ?>');
	    	if ($('.emp-inc-sl').is(":checked")) {
	    		$('#dissmissForm').submit();
	    	}else{
	    		alert('At least select one employee.');
	    	}	    	
	    }




	          // money receipt modal
	    function pending_mnydef() {
	        $('#pills-home-tab').addClass('active').attr("aria-selected","true");
	        $('#pills-profile-tab').removeClass('active').attr("aria-selected","false");
	        $('#pills-contact-tab').removeClass('active').attr("aria-selected","false");
	        $('#pills-contact-tab2').removeClass('active').attr("aria-selected","false");
	        $.ajax({
	          type:'get',
	          url:"<?php echo e(route('dashboard.pending-money-collect')); ?>",
	          success:function(result){
	            $('.pen_mny_result').html(result);
	            $('#pendingMoneyModal').modal('show');
	          },
	        });        
	    }

	    function Bill_Collect_Pendingf() {
	        $.ajax({
	          type:'get',
	          url:"<?php echo e(route('dashboard.pending-money-collect')); ?>",
	          success:function(result){
	            $('.pen_mny_result').html(result);
	          },
	        });        
	    }      


	    function Checked_Pendingf() {
	        $.ajax({
	          type:'get',
	          url:"<?php echo e(route('dashboard.pending-money-check')); ?>",
	          success:function(result){
	            $('.pen_mny_result').html(result);
	          },
	        });        
	    }      


	    function Authorized_Pendingf() {
	        $.ajax({
	          type:'get',
	          url:"<?php echo e(route('dashboard.pending-money-authorized')); ?>",
	          success:function(result){
	            $('.pen_mny_result').html(result);
	          },
	        });        
	    }


	    function Authorized_Unlockf() {
	        $.ajax({
	          type:'get',
	          url:"<?php echo e(route('dashboard.pending-money-author-unlock')); ?>",
	          success:function(result){
	            $('.pen_mny_result').html(result);
	          },
	        });        
	    }

	    
	      // tax token expired details function
	    function expireTaxTokenf() {
	        $.ajax({
	          type:"get",
	          url:"<?php echo e(route('dashboard.tax-token-expired-details')); ?>",
	          success:function(result){
	            $('.detailsResult').html(result);
	            $('#detailsTitle').text('Car Tax Token Expire Details');
	            $('#detailsModal').modal('show');
	          }
	        });
	    }

	         //purchase cash requistion pending details function
	    function purRequDetailsf() {
	        $.ajax({
	          type:"get",
	          url:"<?php echo e(route('dashboard.purchase-cash-requisition')); ?>",
	          success:function(result){
	            $('.detailsResult').html(result);
	            $('#detailsTitle').text('Purchase Cash Requisition Details');
	            $('#detailsModal').modal('show');
	          }
	        });
	    }


	    	//purchase cash requistion pending details function
	    function requisitPurchasedf(req_no) {
	        $.ajax({
	          type:"post",
	          url:"<?php echo e(route('dashboard.purchase-details')); ?>",
	          data:{ 'req_no':req_no, '_token':token },
	          success:function(result){
	            $('.mulDetailsResult').html(result);
	            $('#muldtetite').text('Cash Requisition Purchase Details');
	            $('#muldetailsModal').modal('show');
	          }
	        });
	    }
	    
	    
	       // cash requisition details function
        function requisitionDetailsf(req_id) {
            $.ajax({
                type:"post",
                url:"<?php echo e(route('apps-report.cash-requisition-details')); ?>",
                data:{
                  'req_id':req_id, '_token':token,
                },
                success:function(result){
                    $('.mulDetailsResult').html(result);
		            $('#muldtetite').text('Cash Requisition Details');
		            $('#muldetailsModal').modal('show');
                }
            });
        }


	    	// purchase notification dissmiss function
	    function purchaseNotifiDisf() {
	    	$('.dismissToken').val('<?php echo e(csrf_token()); ?>');
	    	if ($('.emp-inc-sl').is(":checked")) {
	    		$('#dissmissForm').submit();
	    	}else{
	    		alert('At least select one requisition.');
	    	}	    	
	    }
	    
	    
	    

		// employee schedule details function
	    function scheduleDetailsf() {
	        $.ajax({
	          type:"get",
	          url:"<?php echo e(route('dashboard.employee-schedule-report')); ?>",
	          success:function(result){
	            $('.detailsResult').html(result);
	            $('#detailsTitle').text('Employee Schedule Report');
	            $('#detailsModal').modal('show');
	          }
	        });
	    }

	    // schedule chat details function
	  	function message_detailsf(schedule_id) {
		    $.ajax({
		      type:"post",
		      url:"<?php echo e(route('dashboard.schedule-chat-details')); ?>",
		      data:{
		        'schedule_id':schedule_id, '_token':token,
		      },
		      success:function(result){
		        $('.mulDetailsResult').html(result);
	            $('#muldtetite').text('Schedule Message Details');
	            $('#muldetailsModal').modal('show');
		      }
		    });
	  	}
	    
	</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/index.blade.php ENDPATH**/ ?>