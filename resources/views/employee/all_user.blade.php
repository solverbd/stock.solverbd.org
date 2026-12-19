@extends('layouts.master')

@section('title','Al User')

@push('css')
   <meta name="csrf-token" content="{{ csrf_token() }}">
   <link rel="stylesheet" href="{{ asset('css/supplier.css') }}">
@endpush


@section('breadcrumb')
	<div class="app-title">
	    <div>
	      <h1><i class="fa fa-users"></i> All User</h1>
	      <p>All User</p>
	    </div>
	    <ul class="app-breadcrumb breadcrumb">
          <li class="breadcrumb-item"><i class="fa fa-truck fa-lg"></i></li>
          
	      <li class="breadcrumb-item"><a href="{{ route('.') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="">All User</a></li>
	    </ul>
    </div>
@endsection

@section('content')
    <div class="row" id="all_suppllier">
         @foreach($user as $key=>$data)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 ">
               <div class="our-team">
                  <div class="picture">
                     <img class="img-fluid" src="{{ asset($data->image) }}"> 

                     <h5 class="text-uppercase font-weight-bold">{{ $data->user_type == 'sales' ? 'Sales man' :  $data->user_type }}</h5>                   
                  </div>
                  <div class="team-content">
                     <h3 class="name text-uppercase">{{ $data->name }}</h3>
                     <h4 class="title text-lowercase">{{ $data->email }}</h4>
                  </div>
                  <ul class="social">
                     <li>
                     	@if($data->status == 1)
                        	<a href="{{ URL::to('user/inactive',$data->emp_id) }}" class="p-2" data-toggle="tooltip" data-placement="top" data-original-title="User Active" ><i class="fa fa-check p-1 btn btn-outline-primary p-0"></i></a>
                        @else
							             <a href="{{ route('user.active',$data->emp_id) }}" class="p-2" data-toggle="tooltip" data-placement="top" data-original-title="User Inactive" ><i class="fa fa-close p-1 btn btn-outline-danger p-0"></i></a>
                        @endif
                     </li>
                     <li>
                       
                     </li>
                     <li>
                        <a href="{{ URL::to('user/edit',$data->emp_id) }}" class="p-2" data-toggle="tooltip" data-placement="top" data-original-title="Edit User" ><i class="fa fa-edit p-1 btn btn-outline-primary p-0"></i></a>
                     </li>
                  </ul>
               </div>
            </div>
         @endforeach
    </div>

      
@endsection

@push('js')


@endpush
