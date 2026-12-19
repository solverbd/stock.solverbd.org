@extends('layouts.master')

@section('title', 'Marital')

@push('css')
@endpush

@section('breadcrumb')
	<div class="app-title">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Employee Update</h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
	    <li class="breadcrumb-item active">Employee Update</li>
	  </ul>
	</div>
@endsection

@section('content')
	<!-- Simple Wizards -->
	      <div class="col-md-12">
	        <div class="tile">
	          <div class="row">
	              <div class="col-md-12">
	                  <!-- Progress Wizard 2 -->
	                  <div class="js-wizard-simple block block">

	                      <!-- Step Tabs -->
	                      <ul class="nav nav-tabs nav-tabs-alt nav-justified" role="tablist">
	                          <li class="nav-item">
	                              <a class="nav-link active" href="#wizard-progress2-step1" data-toggle="tab">1. Employee Information</a>
	                          </li>
	                          <li class="nav-item">
	                              <a class="nav-link" href="#wizard-progress2-step2" data-toggle="tab">2. Personal Information</a>
	                          </li>
	                          <li class="nav-item">
	                              <a class="nav-link" href="#wizard-progress2-step3" data-toggle="tab">3. Address Details</a>
	                          </li>
	                      </ul>
	                      <!-- END Step Tabs -->

	                      <!-- Form -->
	                      <form action="{{ route('update.employee', $employee_edit->emp_id) }}" method="POST" id="data_submit">
	                      	@csrf
	                          <!-- Steps Content -->
	                          <div class="block-content block-content-full tab-content px-md-5" style="min-height: 314px;">
	                              <!-- Step 1 -->
	                              <div class="tab-pane active" id="wizard-progress2-step1" role="tabpanel">
	                              	<div class="form-row">
	                                      <div class="col">
	                                          <div class="form-group">
	                                              <label for="wizard-simple2-firstname">Employee ID *</label>
	                                              <input class="form-control" value="{{ $employee_edit->emp_id }}" type="text" id="emp_id"  name="emp_id" required="true">
	                                             
	                                          </div> 
	                                      </div>
	                                       
	                                  </div>
	                                  <div class="form-row">
	                                      <div class="col">
	                                          <div class="form-group">
	                                              <label for="wizard-simple2-firstname">First Name *</label>
	                                              <input class="form-control" value="{{ $employee_edit->first_name }}" type="text" id="first_name"  name="first_name">
	                                              <!--  error massage from laravel -->
	                                              @foreach($errors->get('first_name') as $massage)
	                                              <span id="First_m" class="bg-info">{{$massage}}</span>
	                                              @endforeach
	                                              <!--  error massage from jequery -->
	                                              <span class="text-danger" id="fname_check"></span>
	                                          </div> 
	                                      </div>
	                                      <div class="col">
	                                          <div class="form-group">
	                                              <label for="wizard-simple2-lastname">Middle Name </label>
	                                              <input  class="form-control" value="{{ $employee_edit->middle_name }}" type="text" id="middle_name" name="middle_name">
	                                              <!--  error massage from laravel -->
	                                              @foreach($errors->get('middle_name') as $massage)
	                                              <span id="Middle_m" class="bg-info">{{$massage}}</span>
	                                              @endforeach
	                                              <!--  error massage from jequery -->
	                                              <span class="text-danger" id="com"></span>
	                                          </div>
	                                      </div>
	                                      <div class="col">
	                                          <div class="form-group">
	                                              <label for="wizard-simple2-email">Last Name *</label>
	                                              <input  class="form-control " value="{{ $employee_edit->last_name }}" type="text" id="last_name"  name="last_name">
	                                              <!--  error massage from laravel -->
	                                              @foreach($errors->get('last_name') as $massage)
	                                              <span id="Last_m" class="text-danger">{{$massage}}</span>
	                                              @endforeach
	                                              <!--  error massage from jequery -->
	                                              <span class="text-danger" id="lname_check"></span>
	                                          </div>
	                                      </div>
	                                  </div>
	                                  <div class="form-row">
	                                      <div class="col-md-4">
	                                          <div class="form-group">
	                                              <label>Father Name *</label>
	                                              <input id="father_name" value="{{ $employee_edit->father_name }}" name="father_name" type="text" class="form-control required ">
	                                              <!--  error massage from laravel -->
	                                              @foreach($errors->get('father_name') as $massage)
	                                              <span  id="Father_m" class='bg-info'>{{$massage}}</span>
	                                              @endforeach
	                                              <!--  error massage from jequery -->
	                                              <span class="text-danger" id="fa_name_check"></span>
	                                          </div>
	                                      </div>
	                                      <div class="col-md-8">
	                                          <div class="form-group">
	                                              <label>Father NID *</label>
	                                              <input id="father_nid" onkeyup="" value="{{ $employee_edit->father_nid }}" name="father_nid" type="text" class="form-control required">
	                                              <!--  error massage from laravel -->
	                                              @foreach($errors->get('father_nid') as $massage)
	                                              <span  id="fa_nid_check" class='bg-info'>{{$massage}}</span>
	                                              @endforeach

	                                              <span  id="fa_nid_check" class='text-danger'></span>
	                                          </div>
	                                      </div>
	                                  </div>

	                                  <div class="form-row">
	                                      <div class="col-md-4">
	                                          <div class="form-group">
	                                              <label>Mother Name *</label>
	                                              <input id="mother_name" value="{{ $employee_edit->mother_name }}" name="mother_name" type="text" class="form-control required">
	                                              <!--  error massage from laravel -->
	                                              @foreach($errors->get('mother_name') as $massage)
	                                              <span  id="Mother_m" class='bg-info'>{{$massage}}</span>
	                                              @endforeach
	                                              <!--  error massage from jequery -->
	                                              <span class="text-danger" id="mo_name_check"></span>
	                                          </div>
	                                      </div>
	                                      <div class="col-md-8">
	                                          <div class="form-group">
	                                              <label>Mother NID *</label>
	                                              <input id="mother_nid" value="{{ $employee_edit->mother_nid }}" name="mother_nid" type="text" class="form-control required">
	                                              <!--  error massage from laravel -->
	                                              @foreach($errors->get('mother_nid') as $massage)
	                                              <span  id="mo_nid_check" class='bg-info'>{{$massage}}</span>
	                                              @endforeach
	                                              <!--  error massage from jequery -->
	                                              <span class="text-danger" id="mo_nid_check"></span>
	                                          </div>
	                                      </div>
	                                  </div>

	                                  <div class="form-row">
	                                      <div class="col-md-4">
	                                          <div class="form-group">
	                                              <label>Mobile *</label>
	                                              <input id="mobile" value="{{ $employee_edit->mobile }}" name="mobile" type="text" class="form-control required">
	                                              <!--  error massage from laravel -->
	                                              @foreach($errors->get('mobile') as $massage)
	                                              <span id="Mobile_m" class='bg-info'>{{$massage}}</span>
	                                              @endforeach
	                                              <!--  error massage from jequery -->
	                                              <span class="text-danger" id="mobile_check"></span>
	                                          </div>
	                                      </div>
	                                      <div class="col-md-4">
	                                          <div class="form-group">
	                                              <label>Father Mobile *</label>
	                                              <input id="father_mobile" value="{{ $employee_edit->father_mobile }}" name="father_mobile" type="text" class="form-control required ">
	                                              <!--  error massage from laravel -->
	                                              @foreach($errors->get('father_mobile') as $massage)
	                                              <span id="fa_mobile_check" class='bg-info'>{{$massage}}</span>
	                                              @endforeach
	                                              <span id="fa_mobile_check" class='text-danger'></span>
	                                          </div>
	                                      </div>
	                                      <div class="col-md-4">
	                                          <div class="form-group">
	                                              <label>Mother Mobile *</label>
	                                              <input id="mother_mobile" name="mother_mobile" value="{{ $employee_edit->mother_mobile }}" type="text" class="form-control required">
	                                              <!--  error massage from laravel -->
	                                              @foreach($errors->get('mother_mobile') as $massage)
	                                              <span id="" class='bg-info'>{{$massage}}</span>
	                                              @endforeach
	                                          </div>
	                                      </div>
	                                  </div>
	                              </div>
	                              <!-- END Step 1 -->

	                              <!-- Step 2 -->
	                              <div class="tab-pane" id="wizard-progress2-step2" role="tabpanel">
	                                  <div class="form-row">
	                                      <div class="col-lg-6">
	                                          <div class="form-group">
	                                              <label >Birth Day *</label>
	                                              <input id="birth_date" name="birth_date" type="date" value="{{ $employee_edit->birth_date }}"  class="form-control required ">
	                                              @foreach($errors->get('birth_date') as $massage)
	                                              <span id="DOB_m" class='bg-info'>{{$massage}}</span>
	                                              @endforeach
	                                              <!--   error massage from jequery -->
	                                              <span class="bg-info" id="con"></span>
	                                          </div>
	                                          
	                                          <div class="form-group">
	                                              <label>Gender *</label>
	                                              <select class="form-control required m-b custom-select text-capitalize" name="gender_id" id="gender_id">
	                                                  <option  value="{{ $employee_edit->genders->gender_id }}">{{ $employee_edit->genders->gender }}</option>
	                                                  	@foreach($gender_id as $data)
			                                                  <option  value="{{ $data->gender_id }}">{{ $data->gender }}
			                                                  </option>
	                                                @endforeach
	                                              </select>
	                                          </div>
	                                          <div class="form-group">
	                                              <label>Religion *</label>
	                                              <select class="form-control required m-b custom-select text-capitalize" name="religion_id" id="religion_id">
	                                                  <option value="{{ $employee_edit->religions->religion_id }}">{{ $employee_edit->religions->religion }}</option>
	                                                   @foreach($religion_id as $data)
	                                                  <option value="{{ $data->religion_id }}">{{ $data->religion }}</option>
	                                                @endforeach
	                                              </select>
	                                          </div>
	                                      </div>
	                                      <div class="col-lg-6">
	                                          <div class="form-group">
	                                              <label>Blood Group *</label>
	                                              <select class="form-control required m-b custom-select text-capitalize" name="blood_group_id"  id="blood_group_id">
	                                                  <option value="{{ $employee_edit->blood->blood_group_id }}">{{ $employee_edit->blood->blood_group }}</option>
	                                                   @foreach($blood_group_id as $data)
	                                                  <option value="{{ $data->blood_group_id }}">{{ $data->blood_group }}</option>
	                                                @endforeach
	                                              </select>
	                                          </div>
	                                          <div class="form-group">
	                                              <label>Nationality *</label>
	                                              <select class="form-control required m-b custom-select text-capitalize" name="nationality_id" id="nationality_id">
	                                                  <option value="{{ $employee_edit->nationalities->nationality_id }}">{{ $employee_edit->nationalities->nationality }}</option>
	                                                  @foreach($nationality_id as $data)
	                                                  <option value="{{ $data->nationality_id }}">{{ $data->nationality }}</option>
	                                                @endforeach
	                                              </select>
	                                          </div>
	                                          <div class="form-group">
	                                              <label>NID *</label>
	                                              <input id="nid"  name="nid" value="{{ $employee_edit->nid }}"  type="text"  class="form-control required">
	                                              <!--  error massage from laravel -->
	                                              @foreach($errors->get('nid') as $massage)
	                                              <span id="NID_m" class='bg-info'>{{$massage}}</span>
	                                              @endforeach
	                                              <!--  error massage from jequery -->
	                                              <span class="text-danger" id="nid_check"></span>
	                                          </div>
	                                      </div>
	                                  </div>

	                                  <div class="form-row">
	                                      <div class="col-md-6">
	                                          <div class="form-group">
	                                              <label>Department *</label>
	                                              <select class="form-control required m-b custom-select" name="department_id" id="department_id">
	                                                  <option value="{{ $employee_edit->departments->department_id }}">{{ $employee_edit->departments->dept_name }}</option>
	                                                   @foreach($department_id as $data)
	                                                  <option value="{{ $data->department_id }}">{{ $data->dept_name }}</option>
	                                                @endforeach
	                                              </select>
	                                          </div>
	                                      </div>
	                                      <div class="col-md-6">
	                                          <div class="form-group">
	                                              <label>Designation *</label>
	                                              <select class="form-control required m-b custom-select" name="designation_id" id="designation_id">
	                                                  <option value="{{ $employee_edit->designations->designation_id }}">{{ $employee_edit->designations->designation }}</option>
	                                                  @foreach($designation_id as $data)
	                                                  <option value="{{ $data->designation_id }}">{{ $data->designation }}</option>
	                                                @endforeach
	                                              </select>
	                                          </div>
	                                      </div>
	                                  </div>

	                                  <div class="form-row">
	                                      <div class="col-md-6">
	                                          <div class="form-group">
	                                              <label>Marretial Status *</label>
	                                              <select class="form-control required m-b custom-select" name="marital_id" id="marital_id">
	                                                  <option value="{{ $employee_edit->maritals->marital_id }}">{{ $employee_edit->maritals->marital_status }}</option>
	                                                   @foreach($marital_id as $data)
	                                                  <option value="{{ $data->marital_id }}">{{ $data->marital_status }}</option>
	                                                @endforeach
	                                              </select>
	                                          </div>
	                                      </div>
	                                      <div class="col-md-6">
	                                          <div class="form-group">
	                                              <label>Passport No. *</label>
	                                              <input id="passport" value="{{ $employee_edit->passport }}" name="passport" type="text" class="form-control required">
	                                              <!--  error massage from laravel -->
	                                              @foreach($errors->get('passport') as $massage)
	                                              <span id="Passport_m" class='bg-info'>{{$massage}}</span>
	                                              @endforeach
	                                              <!--  error massage from jequery -->
	                                              <span class="text-danger" id="passport_check"></span>
	                                          </div>
	                                      </div>
	                                  </div>

	                                  <div class="form-row">
	                                      <div class="col-6">
	                                          <div class="form-group">
	                                              <label>Email *</label>
	                                              <input id="email" name="email" value="{{ $employee_edit->email }}" type="text" class="form-control required" placeholder="Email">
	                                              <!--  error massage from laravel -->
	                                              @foreach($errors->get('email') as $massage)
	                                              <span id="Email_m" class='bg-info'>{{$massage}}</span>
	                                              @endforeach
	                                              
	                                              <!--  error massage from jequery -->
	                                              <span class="text-danger" id="email_check"></span>
	                                          </div>
	                                      </div>
	                                      <div class="col-6">
	                                      	<div class="form-group">
	                                      	    <label >Join Date *</label>
	                                      	    <input id="join_date" name="join_date" type="date" value="{{ $employee_edit->join_date }}"  class="form-control required ">
	                                      	    @foreach($errors->get('join_date') as $massage)
	                                      	    <span  id="DOB_m" class='bg-info'>{{$massage}}</span>
	                                      	    @endforeach
	                                      	    <!--   error massage from jequery -->
	                                      	    <span class="bg-info" id="con"></span>
	                                      	</div>
	                                      </div>
	                                  </div>
	                              </div>
	                              <!-- END Step 2 -->

	                              <!-- Step 3 -->
	                              <div class="tab-pane" id="wizard-progress2-step3" role="tabpanel">
	                                  <div class="row">
	                                      {{-- Permanent Address --}}
	                                      <div class="col-lg-6">
	                                          <h2>Parmanent Address</h2>
	                                          <div class="row">
	                                              <div class="col-md-12">
	                                                  <div class="form-group">
	                                                      <label>Parmanent Street *</label>
	                                                      <textarea name="per_street" id="per_street" cols="6" rows="3" class="form-control required">{{ $employee_edit->permanents->street }}</textarea>
	                                                      
	                                                      <!--  error massage from laravel -->
	                                                      @foreach($errors->get('per_street') as $massage)
	                                                      <span id="First_m" class="bg-info">{{$massage}}</span>
	                                                      @endforeach
	                                                      <!--  error massage from jequery -->
	                                                      <span class="text-danger" id="per_street_check"></span>
	                                                  </div>
	                                              </div>
	                                              <!-- <div class="col-md-12">
	                                                  <div class="form-group">
	                                                      <label>Parmanent Country *</label>
	                                                      <input id="pra_Country" value="" name="pra_Country" type="text" class="form-control required
	                                                      ">
	                                                  </div>
	                                              </div> -->
	                                              <div class="col-md-6">
	                                                  <div class="form-group">
	                                                      <label>Parmanent City *</label>
	                                                      <input id="per_city" value="{{ $employee_edit->permanents->city }}" name="per_city" type="text" class="form-control required">
	                                                      <!--  error massage from laravel -->
	                                                      @foreach($errors->get('per_city') as $massage)
	                                                      <span id="Middle_m" class="bg-info">{{$massage}}</span>
	                                                      @endforeach
	                                                      <!--  error massage from jequery -->
	                                                      <span class="text-danger" id="per_city_check"></span>
	                                                  </div>
	                                              </div>
	                                              <div class="col-md-6">
	                                                  <div class="form-group">
	                                                      <label>Parmanent Zip*</label>
	                                                      <input id="per_zip" value="{{ $employee_edit->permanents->zip }}" name="per_zip" type="text" class="form-control required ">
	                                                      <!--  error massage from laravel -->
	                                                      @foreach($errors->get('per_zip') as $massage)
	                                                      <span id="Middle_m" class="bg-info">{{$massage}}</span>
	                                                      @endforeach
	                                                      <!--  error massage from jequery -->
	                                                      <span class="text-danger" id="per_zip_check"></span>
	                                                  </div>
	                                              </div>
	                                          </div>
	                                      </div>
	                                      {{-- Present  Address  --}}
	                                      <div class="col-lg-6">
	                                          <h2>Present Address</h2>
	                                          <div class="row">
	                                              <div class="col-md-12">
	                                                  <div class="form-group">
	                                                      <label>Present Street *</label>
	                                                      <textarea name="street" id="pre_street" cols="6" rows="3" class="form-control required">{{ $employee_edit->presents->street }}</textarea>
	                                                      <!--  error massage from laravel -->
	                                                      @foreach($errors->get('street') as $massage)
	                                                      <span id="First_m" class="bg-info">{{$massage}}</span>
	                                                      @endforeach
	                                                      <!--  error massage from jequery -->
	                                                      <span class="text-danger" id="pre_street_check"></span>
	                                                  </div>
	                                              </div>
	                                              <!-- <div class="col-md-12">
	                                                  <div class="form-group">
	                                                      <label>Parmanent Country *</label>
	                                                      <input id="pre_Country" value="" name="pra_Country" type="text" class="form-control required
	                                                      ">
	                                                  </div>
	                                              </div> -->
	                                              <div class="col-md-6">
	                                                  <div class="form-group">
	                                                      <label>Present City *</label>
	                                                      <input id="pre_city" name="city" value="{{ $employee_edit->presents->city }}" type="text" class="form-control required">
	                                                      <!--  error massage from laravel -->
	                                                      @foreach($errors->get('city') as $massage)
	                                                      <span id="Middle_m" class="bg-info">{{$massage}}</span>
	                                                      @endforeach
	                                                      <!--  error massage from jequery -->
	                                                      <span class="text-danger" id="pre_city_check"></span>
	                                                  </div>
	                                              </div>
	                                              <div class="col-md-6">
	                                                  <div class="form-group">
	                                                      <label>Present Zip*</label>
	                                                      <input id="pre_zip" value="{{ $employee_edit->presents->zip }}" name="zip" type="text" class="form-control required">
	                                                      <!--  error massage from laravel -->
	                                                      @foreach($errors->get('zip') as $massage)
	                                                      <span id="Middle_m" class="bg-info">{{$massage}}</span>
	                                                      @endforeach
	                                                      <!--  error massage from jequery -->
	                                                      <span class="text-danger" id="pre_zip_check"></span>
	                                                  </div>
	                                              </div>
	                                          </div>
	                                      </div>
	                                  </div>
	                              </div>
	                              <!-- END Step 3 -->
	                          </div>
	                          <!-- END Steps Content -->

	                          <!-- Steps Navigation -->
	                          <div class="block-content block-content-sm block-content-full bg-body-light rounded-bottom">
	                              <div class="row">
	                                  <div class="col-6">
	                                      <button type="button" class="btn btn-secondary" data-wizard="prev">
	                                          <i class="fa fa-angle-left mr-1"></i> Previous
	                                      </button>
	                                  </div>
	                                  <div class="col-6 text-right">
	                                      <button type="button" class="btn btn-primary" data-wizard="next">
	                                          Next <i class="fa fa-angle-right ml-1"></i>
	                                      </button>
	                                      <button type="submit" class="btn btn-primary d-none" data-wizard="finish">
	                                          <i class="fa fa-check mr-1"></i> Submit
	                                      </button>
	                                  </div>
	                              </div>
	                          </div>
	                          <!-- END Steps Navigation -->
	                      </form>
	                      <!-- END Form -->
	                  </div>
	                  <!-- END Progress Wizard 2 -->
	              </div>
	          </div>	     
	        </div>
	      </div>
	<!-- Simple Wizards -->
@endsection

@push('js')
	<script src="{{ asset('js/jquery.bootstrap.wizard.min.js')}}"></script>
	<script src="{{ asset('js/be_forms_wizard.min.js')}}"></script>

	<script type="text/javascript" charset="utf-8">
		/* Toastr Massage Section Start */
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
		@endif
	</script>
@endpush