@extends('layouts.master')

@section('title','Employee Role')

@push('css')
  <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('css/employee_register.css') }}">
  <style>
    .row {
      margin-bottom: 0!important;
  }
  </style>
@endpush

@section('breadcrumb')
  <div class="app-title">
      <div>
        <h1><i class="fa fa-user"></i> Employee Role</h1>
        <p>Employee Role Setup Here.</p>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-user fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="{{ route('.') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('all.employee') }}">All Employee</a></li>
        <li class="breadcrumb-item active"> Employee Role Setup</li>
      </ul>
    </div>
@endsection


@section('content')
<div class="container">
<div class="row">
   <div class="col-md-4 mb-4">
      <figure class="snip1515">
         <div class="profile-image">
            @if(isset($employee_info->image))
              <img src="http://account.solverbd.com/{{ $employee_info->image }}" alt="employee-image" />
            @else
              <img src="https://cdn1.iconfinder.com/data/icons/avatar-2-2/512/Salesman_1-512.png" alt="employee-image" />
            @endif
          </div>
         <figcaption>
            <h3>{{ $employee_info->first_name.' '.$employee_info->middle_name.' '.$employee_info->last_name }}</h3>
            <div class="text-left">
              <div class="row">
                <div class="col-md-3">
                  <b>Email</b> 
                </div>
                <div class="col-md-9">
                  <p>{{ $employee_info->email }}</p>
                </div>
              </div>
              <div class="row">
                <div class="col-md-3">
                  <b>Phone</b> 
                </div>
                <div class="col-md-9">
                  <p>{{ $employee_info->mobile }}</p>
                </div>
              </div>
              <div class="row">
                <div class="col-md-3">
                  <b>NID</b> 
                </div>
                <div class="col-md-9">
                  <p>{{ $employee_info->nid }}</p>
                </div>
              </div>
              <div class="row">
                <div class="col-md-3">
                  <b>Address</b>
                </div>
                <div class="col-md-9">
                  <address>{{ $employee_present_address->street }} <br>{{ $employee_present_address->city }},{{ $employee_present_address->zip }}</address> 
                </div>
              </div>
               <p>
            </div>
            <div class="icons">
            </div>
         </figcaption>
      </figure>
   </div>
   <div class="col-md-6 offset-md-1">
      <div class="registation_form p-5">
         <h3>Employee Role Setup</h3>
         <form action="{{ route('employee.role.submit',$employee_info->emp_id) }}" id="employee_role_form" method='post' enctype="multipart/form-data" >
            @csrf
            <div class="personal_details mt-3">
                <div class="row">
                  <div class="col-md-12">
                     <div class="from-group">
                        <label for="">Email</strong></label>
                        <input type="text" value="{{ $employee_info->email  }}" autocomplete="off" readonly="readonly"  class="form-control">
                         @foreach($errors->get('email') as $massage)
                           <p class="text-danger text-capitalize font-weight-bold"><small>{{ $massage }}</small></p>
                           @endforeach
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-md-6">
                     <div class="from-group">
                        <label for="">Password</strong></label>
                        <input type="password" autocomplete="off" id="password" value="{{ old('password')  }}" name="password" placeholder="password"  class="form-control">
                         @foreach($errors->get('password') as $massage)
                           <p class="text-danger text-capitalize font-weight-bold"><small>{{ $massage }}</small></p>
                           @endforeach
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="from-group">
                        <label for="">Confirm Password</strong></label>
                        <input type="password" autocomplete="off"  value="{{ old('confirm_password')  }}" name="confirm_password" placeholder="Re-type Password"  class="form-control">
                         @foreach($errors->get('confirm_password') as $massage)
                           <p class="text-danger text-capitalize font-weight-bold"><small>{{ $massage }}</small></p>
                           @endforeach
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-md-12">
                     <div class="from-group">
                        <label for="">Employee Type</strong></label>
                        <select autofocus="off" name="employee_type" class="form-control">
                           <option value="">Select User Type</option>
                           <option value="accountant" >Accountant</option>
                           <option value="apps_user" >Apps User</option>
                           <option value="manager" >Manager</option>
                           <option value="management" >Management</option>
                           <option value="sales_manager" >Sales Manager</option>
                           <option value="senior_manager" >Senior Manager</option>
                           <option value="user" >User</option>
                        </select>
                        @foreach($errors->get('employee_type') as $massage)
                          <p class="text-danger text-capitalize font-weight-bold"><small>{{ $massage }}</small></p>
                        @endforeach
                     </div>
                  </div>
               </div>
               <input type="submit" value="Submit" class="btn btn-success">
         </form>
         </div>
      </div>
   </div>
</div>
@endsection

@push('js')
<script src="{{ asset('/js/jquery.validate.js')}}"></script>
<script>
   $(function(){
   
       $.validator.setDefaults({
               errorClass: 'invalid-feedback',
               highlight: function(element) {
               $(element)
                   .closest('.form-control')
                   .addClass('is-invalid');
               },
               unhighlight: function(element) {
               $(element)
                   .closest('.form-control')
                   .removeClass('is-invalid');
               }
   
       });
  
   
       $('#employee_role_form').validate({
           rules : {
               password : {
                   required : true,
               },
               confirm_password : {
                   required : true,
                   equalTo : '#password',
               },
               employee_type : {
                   required : true,
               },
               cember_id : {
                  required : true,
               },
             
           },
           messages : {
               password : {
                   required : 'Enter your password.'
               },
               confirm_password : {
                   required : 'Re-type your password',
                   equalTo : 'Password does not match',
               },
               employee_type : {
                   required : 'Please select any employee type.'
               },
               cember_id : {
                  required : 'please select employee work cember',
               },
           }
       });
   }) 
   
   /* Demo purposes only */
   $(".hover").mouseleave(
   function () {
   $(this).removeClass("hover");
   }
   );
   @if(Session::has('message'))
   var type = "{{Session::get('alert-type','info')}}"
   switch (type) {
   case 'info':
   toastr.info("{{ Session::get('message') }}");
   break;
   case 'success':
   toastr.success("{{ Session::get('message') }}");
   break;
   case 'warning':
   toastr.warning("{{ Session::get('message') }}");
   break;
   case 'error':
   toastr.error("{{ Session::get('message') }}");
   break;
   }
   @endif</script>
@endpush