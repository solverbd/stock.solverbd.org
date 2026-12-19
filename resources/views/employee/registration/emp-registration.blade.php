@extends('layouts.master')

@section('title', 'Employee | Registration')

@push('css')
@endpush

@section('breadcrumb')
	<div class="app-title">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Registration Form</h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('employee') }}">Employee Utitlity</a></li>
	    <li class="breadcrumb-item active">Employee Registration</li>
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
                  <form action="{{ route('emp.registration') }}" method="POST" id="data_submit">
                  	@csrf
                      <!-- Steps Content -->
                      <div class="block-content block-content-full tab-content px-md-5" style="min-height: 314px;">
                          <!-- Step 1 -->
                          <div class="tab-pane active" id="wizard-progress2-step1" role="tabpanel">
                              <div class="form-row">
                                  <div class="col">
                                      <div class="form-group">
                                          <label for="wizard-simple2-firstname">Employee ID *</label>
                                          <input class="form-control" value="{{Request::old('emp_id')}}" type="text" id="emp_id"  name="emp_id" required="true">
                                          <!--  error massage from laravel -->
                                          
                                      </div> 
                                  </div>
                                   
                              </div>

                              <div class="form-row">
                                  <div class="col">
                                      <div class="form-group">
                                          <label for="wizard-simple2-firstname">First Name *</label>
                                          <input class="form-control" value="{{Request::old('first_name')}}" type="text" id="first_name"  name="first_name">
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
                                          <input  class="form-control" value="{{Request::old('middle_name')}}" type="text" id="middle_name" name="middle_name">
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
                                          <input  class="form-control " value="{{Request::old('last_name')}}" type="text" id="last_name"  name="last_name">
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
                                          <input id="father_name" value="{{Request::old('father_name')}}" name="father_name" type="text" class="form-control required ">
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
                                          <input id="father_nid" onkeyup="" value="{{Request::old('father_nid')}}" name="father_nid" type="text" class="form-control required">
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
                                          <input id="mother_name" value="{{Request::old('mother_name')}}" name="mother_name" type="text" class="form-control required">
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
                                          <input id="mother_nid" value="{{Request::old('mother_nid')}}" name="mother_nid" type="text" class="form-control required">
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
                                          <input id="mobile"   value="{{Request::old('mobile')}}"  name="mobile" type="text" class="form-control required">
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
                                          <input id="father_mobile" value="{{Request::old('father_mobile')}}" name="father_mobile" type="text" class="form-control required ">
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
                                          <input id="mother_mobile" name="mother_mobile" value="{{Request::old('mother_mobile')}}"  type="text" class="form-control required">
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
                                          <input id="birth_date" name="birth_date" type="date" value="{{Request::old('birth_date')}}"  class="form-control required ">
                                          @foreach($errors->get('birth_date') as $massage)
                                          <span  id="DOB_m" class='bg-info'>{{$massage}}</span>
                                          @endforeach
                                          <!--   error massage from jequery -->
                                          <span class="bg-info" id="con"></span>
                                      </div>
                                      
                                      <div class="form-group">
                                          <label>Gender *</label>
                                          <select class="form-control required m-b custom-select text-capitalize" name="gender_id" id="gender_id">
                                          	<option value="">Select Gender</option>
                                          	@foreach($gender_id as $data)
                                              <option value="{{ $data->gender_id }}">{{ $data->gender }}</option>
                                            @endforeach
                                          </select>
                                      </div>
                                      <div class="form-group">
                                          <label>Religion *</label>
                                          <select class="form-control required m-b custom-select text-capitalize" name="religion_id" id="religion_id">
                                          	<option value="">Select Religion</option>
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
                                          	<option value="">Select Blood Group</option>
                                            @foreach($blood_group_id as $data)
                                              <option value="{{ $data->blood_group_id }}">{{ $data->blood_group }}</option>
                                            @endforeach
                                          </select>
                                      </div>
                                      <div class="form-group">
                                          <label>Nationality *</label>
                                          <select class="form-control required m-b custom-select text-capitalize" name="nationality_id" id="nationality_id">
                                          	<option value="">Select Nationality</option>
                                            @foreach($nationality_id as $data)
                                              <option value="{{ $data->nationality_id }}">{{ $data->nationality }}</option>
                                            @endforeach
                                          </select>
                                      </div>
                                      <div class="form-group">
                                          <label>NID *</label>
                                          <input id="nid"  name="nid" value="{{Request::old('nid')}}"  type="text"  class="form-control required">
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
                                          	<option value="">Select Department</option>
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
                                          	<option value="">Select Designation</option>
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
                                          	<option value="">Select Maritial Status</option>
                                            @foreach($marital_id as $data)
                                              <option value="{{ $data->marital_id }}">{{ $data->marital_status }}</option>
                                            @endforeach
                                          </select>
                                      </div>
                                  </div>
                                  <div class="col-md-6">
                                      <div class="form-group">
                                          <label>Passport No. *</label>
                                          <input id="passport" value="{{Request::old('passport')}}"   name="passport" type="text" class="form-control required">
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
                                          <input id="email" name="email" value="{{Request::old('email')}}" type="text" class="form-control required" placeholder="Email">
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
                                  	    <input id="join_date" name="join_date" type="date" value="{{Request::old('join_date')}}"  class="form-control required ">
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
                                      <h2>Permanent Address</h2>
                                      <div class="row">
                                          <div class="col-md-12">
                                              <div class="form-group">
                                                  <label>Permanent Street *</label>
                                                  <textarea name="per_street" id="per_street" cols="6" rows="3" class="form-control required">{{Request::old('per_street')}}</textarea>
                                                  
                                                  <!--  error massage from laravel -->
                                                  @foreach($errors->get('per_street') as $massage)
                                                  <span id="First_m" class="bg-info">{{$massage}}</span>
                                                  @endforeach
                                                  <!--  error massage from jequery -->
                                                  <span class="text-danger" id="per_street_check"></span>
                                              </div>
                                          </div>
                                          
                                          <div class="col-md-6">
                                              <div class="form-group">
                                                  <label>Permanent City *</label>
                                                  <input id="per_city" value="{{Request::old('per_city')}}" name="per_city" type="text" class="form-control required">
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
                                                  <label>Permanent Zip*</label>
                                                  <input id="per_zip" value="{{Request::old('per_zip')}}" name="per_zip" type="text" class="form-control required ">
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
                                                  <textarea name="street" id="pre_street" cols="6" rows="3" class="form-control required">{{Request::old('street')}}</textarea>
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
                                                  <label>Permanent Country *</label>
                                                  <input id="pre_Country" value="" name="pra_Country" type="text" class="form-control required
                                                  ">
                                              </div>
                                          </div> -->
                                          <div class="col-md-6">
                                              <div class="form-group">
                                                  <label>Present City *</label>
                                                  <input id="pre_city" name="city" value="{{Request::old('city')}}" type="text" class="form-control required">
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
                                                  <input id="pre_zip" value="{{Request::old('zip')}}" name="zip" type="text" class="form-control required">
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
		/* form validation by jequery */
		$('#data_submit').submit(function(){
		      valueCheck();
		      if (valueCheck()==false) {
		        alert('Please fill up the field first');
		        return false;
		      }else{
		        return true;
		      }
		  });

		function valueCheck(){
		    var first_name=$('#first_name').val();
		    var last_name=$('#last_name').val();
		    var father_name=$('#father_name').val();
		    var father_nid=$('#father_nid').val();
		    var mother_name=$('#mother_name').val();
		    var mother_nid=$('#mother_nid').val();
		    var mobile=$('#mobile').val();
		    var father_mobile=$('#father_mobile').val();
		    /*var mother_mobile=$('#mother_mobile').val();*/
		    var nid=$('#nid').val();
		    var passport=$('#passport').val();
		    var email=$('#email').val();
		    var per_street=$('#per_street').val();
		    var per_city=$('#per_city').val();
		    var pre_street=$('#pre_street').val();
		    var pre_city=$('#pre_city').val();

		    var error=''

		   if(first_name =='')
		   {
		    error += 'please fill the fild first';
			    $('#first_name').css('border','1px solid red');
			    $('#fname_check').text('Please Enter First Name !!!'); 
		   }
		   if(last_name=='')
		   {
			    error += 'please fill the fild first';
			    $('#last_name').css('border','1px solid red');
			    $('#lname_check').text('Please Enter Last Name !!!');
		   }
		   if(father_name=='')
		   {
			    error += 'please fill the fild first';
			    $('#father_name').css('border','1px solid red');
			    $('#fa_name_check').text('Please Enter Father Name !!!');
		   }
		   if(mother_name=='')
		   {
		      	error += 'please fill the fild first';
		   		$('#mother_name').css('border','1px solid red');
		   		$('#mo_name_check').text('Please Enter Mother Name !!!');
		   }
		   if(mobile=='')
		   {
		      	error += 'please fill the fild first';
		    	$('#mobile').css('border','1px solid red');
		    	$('#mobile_check').text('Please Enter Mobile Number !!!');
		   }
		   if(nid=='')
		   {
		      	error += 'please fill the fild first';
		    	$('#nid').css('border','1px solid red');
		    	$('#nid_check').text('Please Enter Valid Nid Number !!!');
		   }
		   
		   if(email=='')
		   {
		      	error += 'please fill the fild first';
		    	$('#email').css('border','1px solid red');
		    	$('#email_check').text('Please Enter Valid Email !!!');
		   }
		   if(per_street=='')
		   {
		      	error += 'please fill the fild first';
		    	$('#per_street').css('border','1px solid red');
		    	$('#per_street_check').text('Please Enter Permanent Street Number !!!');
		   }
		   if(per_city=='')
		   {
		      	error += 'please fill the fild first';
		    	$('#per_city').css('border','1px solid red');
		    	$('#per_city_check').text('Please Enter Permanent City !!!');
		   }
		   if(pre_street=='')
		   {
		      	error += 'please fill the fild first';
		    	$('#pre_street').css('border','1px solid red');
		    	$('#pre_street_check').text('Please Enter Permanent Street Number !!!');
		   }
		   if(pre_city=='')
		   {
		      	error += 'please fill the fild first';
		    	$('#pre_city').css('border','1px solid red');
		    	$('#pre_city_check').text('Please Enter Present City !!!');
		   }

		   if (error != '') {	      
		      return false;   
		    }
		}

		/* Error Remove With Keyup */
		$('#first_name').keyup(function(){
			$('#first_name').css('border', '2px solid #009688');
			$('#fname_check').hide();
		});
		$('#last_name').keyup(function(){
			$('#last_name').css('border', '2px solid #009688');
			$('#lname_check').hide();
		});
		$('#father_name').keyup(function(){
			$('#father_name').css('border', '2px solid #009688');
			$('#fa_name_check').hide();
		});
		$('#father_nid').keyup(function(){
			$('#father_nid').css('border', '2px solid #009688');
			$('#fa_nid_check').hide();
		});
		$('#mother_name').keyup(function(){
			$('#mother_name').css('border', '2px solid #009688');
			$('#mo_name_check').hide();
		});
		$('#mother_nid').keyup(function(){
			$('#mother_nid').css('border', '2px solid #009688');
			$('#mo_nid_check').hide();
		});
		$('#mobile').keyup(function(){
			$('#mobile').css('border', '2px solid #009688');
			$('#mobile_check').hide();
		});
		$('#father_mobile').keyup(function(){
			$('#father_mobile').css('border', '2px solid #009688');
			$('#fa_mobile_check').hide();
		});
		$('#nid').keyup(function(){
			$('#nid').css('border', '2px solid #009688');
			$('#nid_check').hide();
		});
		
		$('#passport').keyup(function(){
			$('#passport').css('border', '2px solid #009688');
			$('#passport_check').hide();
		});
		$('#email').keyup(function(){
			$('#email').css('border', '2px solid #009688');
			$('#email_check').hide();
		});
		$('#per_street').keyup(function(){
			$('#per_street').css('border', '2px solid #009688');
			$('#per_street_check').hide();
		});
		$('#per_city').keyup(function(){
			$('#per_city').css('border', '2px solid #009688');
			$('#per_city_check').hide();
		});
		$('#pre_street').keyup(function(){
			$('#pre_street').css('border', '2px solid #009688');
			$('#pre_street_check').hide();
		});
		$('#pre_city').keyup(function(){
			$('#pre_city').css('border', '2px solid #009688');
			$('#pre_city_check').hide();
		});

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