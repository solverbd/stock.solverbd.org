@extends('layouts.master')

@section('title','Employee Utility')

@push('css')
	<style type="text/css" media="screen">
		a {
		    text-decoration: none !important;
		}
	</style>
@endpush

@section('breadcrumb')
	<div class="app-title">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Employee Utitlity Setup</h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
	    <li class="breadcrumb-item active">Employee Utitlity</li>
	  </ul>
	</div>
@endsection

@section('content')
	<div class="row">
		

		<div class="col-md-3">
		  <a href="{{ route('departments') }}" class="decoration">
			  <div class="tile">
			    <div class="tile-title-w-btn">
			      <h5 class="title">Departments</h5>
			    </div>
			    <div class="tile-body">
			      @php
			      	$total_Dep = DB::connection('mysql2')->table('departments')->count('department_id');
			      @endphp
			      	<div class="text-dark">Total Department: {{ $total_Dep }}</div>
			    </div>
			  </div>
		  </a>
		</div>
		<div class="col-md-3">
		  <a href="{{ route('blood.group') }}">
			  <div class="tile">
			    <div class="tile-title-w-btn">
			      <h5 class="title">Blood Groups</h5>
			    </div>
			    <div class="tile-body">
			      @php 
			      	$total_group = DB::connection('mysql2')->table('blood_groups')->count('blood_group_id');
			      @endphp
			      <div class="text-dark">Total Blood Group: {{ $total_group }}</div>
			    </div>
			  </div>
		  </a>
		</div>
		<div class="col-md-3">
		  <a href="{{ route('designation') }}">
			  <div class="tile">
			    <div class="tile-title-w-btn">
			      <h5 class="title">Designations</h5>
			    </div>
			    <div class="tile-body">
			    	@php
			      		$total_desig = DB::connection('mysql2')->table('designations')->count('designation_id');
			      	@endphp
			      	<div class="text-dark">Total Designation: {{ $total_desig }}</div>
			    </div>
			  </div>
		  </a>
		</div>
		<div class="col-md-3">
		  <a href="{{ route('gender') }}">
			  <div class="tile">
			    <div class="tile-title-w-btn">
			      <h5 class="title">Genders</h5>
			    </div>
			    <div class="tile-body">
			      @php
			      	$total_gender = DB::connection('mysql2')->table('genders')->count('gender_id');
			      @endphp
			      <div class="text-dark">Total Gender: {{ $total_gender }}</div>
			    </div>
			  </div>
		  </a>
		</div>
		<div class="col-md-3">
		  <a href="{{ route('nationality') }}">
			  <div class="tile">
			    <div class="tile-title-w-btn">
			      <h5 class="title">Nationality</h5>
			    </div>
			    <div class="tile-body">
			      @php
			      	$total_nation = DB::connection('mysql2')->table('nationalities')->count('nationality_id');
			      @endphp
			      <div class="text-dark">Total Nationality: {{ $total_nation }}</div>
			    </div>
			  </div>
		  </a>
		</div>
		<div class="col-md-3">
		  <a href="{{ route('marital') }}">
			  <div class="tile">
			    <div class="tile-title-w-btn">
			      <h5 class="title">Marital Status</h5>
			    </div>
			    <div class="tile-body">
			      @php	
			      	$total_marital = DB::connection('mysql2')->table('marital_statuses')->count('marital_id');
			      @endphp
			      <div class="text-dark">Total Marital Status: {{ $total_marital }}</div>
			    </div>
			  </div>
		  </a>
		</div>
		<div class="col-md-3">
		  <a href="{{ route('religion') }}">
			  <div class="tile">
			    <div class="tile-title-w-btn">
			      <h5 class="title">Religions</h5>
			    </div>
			    <div class="tile-body">
			    	@php
			      		$total_reg = DB::connection('mysql2')->table('religions')->count('religion_id');
			      	@endphp
			      	<div class="text-dark">Total Religion: {{ $total_reg }}</div>
			    </div>
			  </div>
		  </a>
		</div>
		
	</div>

@endsection

@push('js')

@endpush


