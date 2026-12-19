

<?php $__env->startSection('title','All Supplier'); ?>

<?php $__env->startPush('css'); ?>
   <link rel="stylesheet" href="<?php echo e(asset('/css/croppie.min.css')); ?>">
   <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
   <link rel="stylesheet" href="<?php echo e(asset('css/supplier.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('search'); ?>
    <input type="hidden" name="" value="<?php echo e(csrf_token()); ?>" id="token">
    <li class="app-search">
        <input class="app-search__input" type="search" onkeyup="supplier_search()" id="supplier_serach_value" placeholder="Supplier Search">
        <button class="app-search__button"><i class="fa fa-search"></i></button>
    </li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <div class="app-title py-2">
       <div>
         <h1><i class="fa fa-truck"></i> All Supplier</h1>
         <p>All Supplier</p>
       </div>
       <ul class="app-breadcrumb breadcrumb">
          <li class="breadcrumb-item"><i class="fa fa-truck fa-lg"></i></li>
          <li class="breadcrumb-item"><a href="<?php echo e(route('supplier.create')); ?>">Supplier Register</a></li>
         <li class="breadcrumb-item"><a href="<?php echo e(route('.')); ?>">Dashboard</a></li>
       </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="row" id="all_suppllier">
         <?php $__currentLoopData = $all_supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$single_supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
               <div class="our-team">
                  <div class="picture">
                     <img class="img-fluid" src="<?php echo e(asset($single_supplier->image)); ?>">
                     <div class="overlay">
                        <a href="#" class="image_edit_icon" title="Image Edit" onclick="supplierImage(<?php echo e($single_supplier->supplier_id); ?>)" data-toggle="modal" data-target="#image_update_modal" >
                           <i class="fa fa-edit"></i>
                        </a>
                     </div>
                  </div>
                  <div class="team-content">
                     <h3 class="name text-uppercase"><?php echo e($single_supplier->company_name); ?></h3>
                     <h4 class="title text-uppercase"><?php echo e($single_supplier->SyName); ?></h4>
                     
                     <h5 class="title text-uppercase"><?php echo e($single_supplier->supplier_type); ?></h5>
                  </div>
                  <ul class="social">
                     <li>
                        <a href="javascript.void(0)" onclick="supplierDetails(<?php echo e($single_supplier->supplier_id); ?>)" data-toggle="modal" data-target="#exampleModalLong" class="fa fa-eye"  data-placement="top" title="Details Supplier" ></a>
                     </li>
                     <li>
                        <?php if( $single_supplier->status == 1): ?>
                           <button class="text-success waves-effect" type="button" onclick="supplierDeactivate(<?php echo e($single_supplier->supplier_id); ?>)" data-toggle="tooltip"  data-placement="top" title="Active Supplier" >
                           <i class="fa fa-toggle-off"></i>
                           </button>
                           
                        <?php else: ?>
                           <button class="text-danger waves-effect" onclick="supplierActive(<?php echo e($single_supplier->supplier_id); ?>)" data-toggle="tooltip"  data-placement="top" title="Inactive Supplier" >
                           <i class="fa fa-power-off"></i>
                           </button>
                           
                        <?php endif; ?>
                     </li>
                     <li>
                        <a href="<?php echo e(route('supplier.edit',$single_supplier->supplier_id)); ?>" class="fa fa-edit" data-toggle="tooltip"  data-placement="top" title="Edit Supplier" ></a>
                     </li>
                  </ul>
               </div>
            </div>

         <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <span id="link"><?php echo e($all_supplier->links()); ?></span>
    <div class="row" id="show_result">

    </div>

      
<!-- Modal -->
   <div class="modal fade" id="exampleModalLong" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title" id="exampleModalLongTitle">
                  <strong class="supplier_title text-uppercase"></strong>
               </h5>
               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
               </button>
            </div>
            <div class="modal-body">
                <div class="row">
                  <div class="col-md-12 text-center">
                     <div class="supplier_image"></div>
                  </div>
                  <br>
                </div>
              
                <div class="row">
                  <div class="col-md-6">
                     <div class="supplier_info_title">
                        <b>Supplier Type </b>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="supplier_info_content">
                        <p class="supplier_type"></p>
                     </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                     <div class="supplier_info_title">
                        <b>Supplier Category </b>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="supplier_info_content">
                        <p class="supplier_category"></p>
                     </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                     <div class="supplier_info_title">
                        <b>Supplier Company Name </b>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="supplier_info_content">
                        <p class="company_name"></p>
                     </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                     <div class="supplier_info_title">
                        <b>Supplier Contact Person Name </b>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="supplier_info_content">
                        <p class="supplier_name"></p>
                     </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                     <div class="supplier_info_title">
                        <b>Supplier Phone Number</b>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="supplier_info_content">
                        <p class="supplier_phone_number"></p>
                     </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                     <div class="supplier_info_title">
                        <b>Company Phone Number </b>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="supplier_info_content">
                        <p class="company_phone_number"></p>
                     </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                     <div class="supplier_info_title">
                        <b>Company E-mail </b>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="supplier_info_content">
                        <p class="compnay_email"></p>
                     </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                     <div class="supplier_info_title">
                        <b>company fax </b>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="supplier_info_content">
                        <p class="company_fax"></p>
                     </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                     <div class="supplier_info_title">
                        <b>company rank </b>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="supplier_info_content">
                        <p class="company_rank"></p>
                     </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                     <div class="supplier_info_title">
                        <b>company website </b>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="supplier_info_content">
                        <p class="company_website"></p>
                     </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                     <div class="supplier_info_title">
                        <b>address </b>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="supplier_info_content">
                        <p class="address"></p>
                     </div>
                  </div>
                </div>
              
                <div class="row">
                  <div class="col-md-6">
                     <div class="supplier_info_title">
                        <b>city </b>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="supplier_info_content">
                        <p class="city">Rabiul Hasan</p>
                     </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                     <div class="supplier_info_title">
                        <b>zip </b>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="supplier_info_content">
                        <p class="zip"></p>
                     </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                     <div class="supplier_info_title">
                        <b>country </b>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="supplier_info_content">
                        <p class="country">Rabiul Hasan</p>
                     </div>
                  </div>
                </div>
            </div>
         </div>
      </div>
   </div>

    
    <!-- Modal -->
    <div class="modal fade" id="image_update_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Change Image</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
               <div class="col-md-6 offset-md-3">
                  <div id="upload-demo" style="max-width:100%; max-height:100%; margin:0 auto;"></div>
               </div>
               <div class="col-md-0">
                  <input type="hidden" id="id" value="">
                  <div id="preview-crop-image" style="background:#9d9d9d; max-width:100%; margin: 20px; max-height:100%;"></div>
               </div> 
            </div>
            <div class="row">
                  <div class="col-md-12">
                        <div class="form-group">
                           <label class="control-label">Upload Image</label>
                           <input class="form-control" type="file"  id="image">
                        </div>
                  </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary upload-image" style="margin-top:2%">Upload Image</button>
          </div>
        </div>
      </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
   <script src="<?php echo e(asset('/js/croppie.js')); ?>"></script>
   <script type="text/javascript" src="<?php echo e(asset('js/sweetalert.min.js')); ?>"></script>
   <script>
      function supplierImage(id){
         var id = id;
         var hidden_id = $('#id').val(id);
      }
      /* Start Image Crope Code */
      $('#upload-demo').hide();
      $('#preview-crop-image').hide();

      $.ajaxSetup({

         headers: {

            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

         }

      });

      var resize = $('#upload-demo').croppie({

         enableExif: true,

         enableOrientation: true,

         viewport: {

            width: 180,

            height: 180,

            type: 'squer'

         },
         boundary: {

            width: 250,

            height: 250
         }

      });
      $(document).on("change",function(){
         $('#upload-demo').fadeIn(1000);
      });


      $('#image').on('change', function() {

         var reader = new FileReader();

         reader.onload = function(e) {

            resize.croppie('bind', {

                  url: e.target.result

            }).then(function() {

                 // console.log('jQuery bind complete');

            });

         }

         reader.readAsDataURL(this.files[0]);

      });

      $('.upload-image').on('click', function(ev) {

         resize.croppie('result', {

            type: 'canvas',

            size: 'viewport'

         }).then(function(img) {

            var id = $('#id').val();
            html = '<img src="' + img + '" />';

            $("#preview-crop-image").html(html);
            //console.log('ss');
            $.ajax({
                  type: "post",
                  url: "<?php echo e(route('supplier.image_update')); ?>",
                  data: {
                     "image": img,
                     "id": id,
                  },

                  success: function(response) {
                     if (response == 1) {
                        window.location.href = '<?php echo e(URL::to("/supplier")); ?>';
                     } else {
                        window.location.href = '<?php echo e(URL::to("/supplier")); ?>';
                        alert('Upload fail');
                     }

                  }
            });

         });

      });
      

        // supplier details
        function supplierDetails(id){
            var id = id;
            var _token = $('#token').val();
            console.log(id);

            if(id != null){
              $.ajax({
                type : 'post',
                url : "<?php echo e(url('supplier/details')); ?>",
                data : {
                    'id' : id,
                    '_token' : _token,
                },
                success:function(response){
                  var data = JSON.parse(response);
                  if (data.image != null) {
                    var supplier_image = '<img src="'+data.image+'" class="img-fluid supplier_modal_image" alt="">';
                  }
                  $('.supplier_image').html(supplier_image);
                  $('.supplier_title').text(data.SyName + ' information');
                  $('.supplier_name').text(data.SyName);
                  if (data.type_id != null) {
                     $('.supplier_type').text(data.type.type_name);
                  }
                  if (data.category_id != null) {
                    $('.supplier_category').text(data.category.category_name);
                  }
                  $('.company_name').text(data.company_name);
                  $('.supplier_phone_number').text(data.supplier_phone);
                  $('.company_phone_number').text(data.office_phone);
                  $('.compnay_email').text(data.com_email);
                  $('.company_fax').text(data.com_fax);
                  $('.company_rank').text(data.com_rank);
                  $('.company_website').text(data.com_website);
                  $('.address').text(data.address);
                  $('.street').text(data.street);
                  $('.city').text(data.city.name);
                  $('.zip').text(data.zip);
                  $('.country').text(data.country.name);
                }
              });
            }
        }
        // Supplier Search
        function supplier_search(){
            $('#all_suppllier').hide();
            var supplier_serach_value = $('#supplier_serach_value').val();
            var _token = $('#token').val();

            if( supplier_serach_value == ''){
                $('#all_suppllier').show();
                $('#link').show();
                $('#show_result').hide();
            }else{
                $.ajax({
                    type : 'post',
                    url : "<?php echo e(url('supplier/search')); ?>",
                    data : {
                        'supplier_serach_value' : supplier_serach_value,
                        '_token' : _token,
                    },
                    success:function(response){
                        $('#link').hide();
                        $('#show_result').show();
                        $('#show_result').html(response);
                    }
                });
            }
        }

        function supplierActive(id){
            swal({
              title: "Are you sure?",
              text: "You want to Active, This supplier!",
              icon: "warning",
              buttons: true,
              dangerMode: true,
            })
            .then((willDelete) => {
              if (willDelete) {
                  $.ajax({
                    type: 'post',
                    url: "<?php echo e(route('supplier.active')); ?>",
                    data: {
                      '_token': token,
                      'id': id,
                    },
                    success:function (result) {
                      if (result == 1) {
                          swal("Supplier has been Active successfully", {
                            icon: "success",
                          });
                          location.reload();
                      }
                    }
                  });
                  // event.preventDefault();
                  // document.getElementById('supplier-active-'+id).submit();
              } else {
                  swal("Cancelled", "Your data is safe :)", "error");
              }
            });
        };


        function supplierDeactivate(id){
            swal({
              title: "Are you sure?",
              text: "You want to Deactive, This supplier!",
              icon: "warning",
              buttons: true,
              dangerMode: true,
            })
            .then((willDelete) => {
              if (willDelete) {
                  $.ajax({
                    type: 'post',
                    url: "<?php echo e(route('supplier.deactive')); ?>",
                    data: {
                      '_token': token,
                      'id': id,
                    },
                    success:function (result) {
                      if (result == 1) {
                          swal("Supplier has been Deactive successfully", {
                            icon: "success",
                          });
                          location.reload();
                      }
                    }
                  });
                  // event.preventDefault();
                  // document.getElementById('supplier-deactivate-'+id).submit();
              } else {
                  swal("Cancelled", "Your data is safe :)", "error");
              }
            });
        };


      <?php if(Session::has('message')): ?>
          var type = "<?php echo e(Session::get('alert-type','info')); ?>"
          switch (type) {
            case 'info':
            toastr.info("<?php echo e(Session::get('message')); ?>");
            break;
            case 'success':
            toastr.success("<?php echo e(Session::get('message')); ?>");
            break;
            case 'warning':
            toastr.warning("<?php echo e(Session::get('message')); ?>");
            break;
            case 'error':
            toastr.error("<?php echo e(Session::get('message')); ?>");
            break;
          }
      <?php endif; ?>

   </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/eix5r7eantpt/public_html/stock.solverbd.org/resources/views/supplier/index.blade.php ENDPATH**/ ?>