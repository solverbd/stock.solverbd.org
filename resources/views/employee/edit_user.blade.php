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
        <h1><i class="fa fa-user"></i> User Role Edit</h1>
        
      </div>
      <ul class="app-breadcrumb breadcrumb">
          <li class="breadcrumb-item"><i class="fa fa-user fa-lg"></i></li>
          <li class="breadcrumb-item"><a href="{{ route('.') }}">Dashboard</a></li>
      <li class="breadcrumb-item active"> User Edit</li>
      </ul>
    </div>
@endsection


@section('content')
<div class="container">
<div class="row">
   <div class="col-md-4 mb-4">
      <figure class="snip1515">
         <div class="profile-image">

            <img src="{{ asset($user->image) }}" alt="employee-image" />

          </div>
         <figcaption>
            <h3>{{ $user->name }}</h3>
            
            <div class="text-left">
              <div class="row">
                <div class="col-md-3">
                  <b>User</b> 
                </div>
                <div class="col-md-9">
                  <p>{{ $user->user_type  == 'sales' ? 'Sales Man' : $user->user_type}}</p>
                </div>
              </div>

              <div class="row">
                <div class="col-md-3">
                  <b>E-mail</b> 
                </div>
                <div class="col-md-9">
                  <p>{{ $user->email }}</p>
                </div>
              </div>

              <div class="row">
                <div class="col-md-3">
                  <b>Phone</b> 
                </div>
                <div class="col-md-9">
                  <p>{{ $user->employee->mobile }}</p>
                </div>
              </div>
              <div class="row">
                <div class="col-md-3">
                  <b>NID</b> 
                </div>
                <div class="col-md-9">
                  <p>{{ $user->employee->nid }}</p>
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
         <h3>User Role Edit</h3>
         <form action="{{ route('user_role.update',$user->emp_id) }}" id="employee_role_form" method='post' enctype="multipart/form-data" >
            @csrf
            <div class="personal_details mt-3">
                <div class="row">
                  <div class="col-md-12">
                     <div class="from-group">
                        <label for="">Email</strong></label>
                        <input type="text" value="{{ $user->email  }}" autocomplete="off" readonly="readonly"  class="form-control">
                         @foreach($errors->get('email') as $massage)
                           <p class="text-danger text-capitalize font-weight-bold"><small>{{ $massage }}</small></p>
                           @endforeach
                     </div>
                  </div>
               </div>
               
               <div class="row">
                  <div class="col-md-12">
                     <div class="from-group">
                      <br>
                        <label for="">User Type</strong></label>
                        <select autofocus="off" name="user_type" class="form-control">
                          <option value="">Select Type</option>                           
                           {{-- <option value="admin" {{ $user->user_type == 'admin' ? 'selected' : '' }}>Admin</option> --}}
                           <option value="accountant" {{ $user->user_type == 'accountant' ? 'selected' : '' }}>Accountant</option>
                           <option value="manager" {{ $user->user_type == 'manager' ? 'selected' : '' }}>Manager</option>
                           <option value="management" {{ $user->user_type == 'management' ? 'selected' : '' }}>Management</option>
                           <option value="sales_manager" {{ $user->user_type == 'sales_manager' ? 'selected' : '' }}>Sales Manager</option>
                           <option value="senior_manager" {{ $user->user_type == 'senior_manager' ? 'selected' : '' }}>Senior Manager</option>
                           <option value="user"  {{ $user->user_type == 'user' ? 'selected' : '' }}>User</option>
                        </select>
                        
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

@endpush