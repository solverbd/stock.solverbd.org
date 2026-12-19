@extends('layouts.master')

@section('title','Cylinder Test Add and Report')

@push('css')
  <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush

@section('breadcrumb')
  <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-car"></i>&nbsp;Cylinder Test Add and Report</h1>
        <p>Cylinder Test Add, Edit, Delete and Report</p>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item">Cylinder Test Add/Report</li>
        <li class="breadcrumb-item">Cylinder Test registration and Report</li>
      </ul>
    </div>
@endsection

@section('content')
  <input type="hidden" id="token" value="{{ csrf_token() }}">
  <button type="button" class="btn btn-primary  text-uppercase" data-toggle="modal" data-target="#new_test"><i class="fa fa-plus" ></i>New Cylinder Test</button> 
  <div class="table-bg p-2 mt-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered" id="carTable">
        <thead class="bg-primary text-center" >                   
          <th class="align-middle" >SL#</th>
          <th class="align-middle" >Car Name</th>
          <th class="align-middle" >Job Card No</th>
          <th class="align-middle" >MR No</th>          
          <th class="align-middle" >Test Date</th>
          <th class="align-middle" >Re-Test Date</th>
          <th class="align-middle" >Test By</th>                   
          <th class="align-middle" >Cost</th>   
          <th class="align-middle" >Action</th>  
        </thead>
        <tbody class="all_data">
          @foreach($cylinder_tests as $key=>$data)          
            <tr>              
              <td>{{ ++$key }}</td>
              <td>{{ $data->car->car_name }}({{ $data->car->car_no }})</td>
              <td>{{ $data->job_card_no }}</td>
              <td>{{ $data->mr_no }}</td>              
              <td>{{ date('F d, Y', strtotime($data->date_of_test)) }}</td>
              <td>{{ date('F, Y', strtotime($data->next_test_time)) }}</td>
              <td>{{ $data->test_emp->first_name }} {{ $data->test_emp->middle_name }} {{ $data->test_emp->last_name }}</td>              
              <td class="text-right pr-1" >{{ number_format($data->total_cost) }}</td>               
              <td>
                <i class="btn btn-sm btn-primary fa fa-image mt-1" onclick="imgViewf('{{ $data->test_id }}')" title="Click for image view" ></i>
                <i class="btn btn-sm btn-primary fa fa-edit mt-1" onclick="editf('{{ $data->test_id }}')" title="Click for edit" ></i>
                {{-- <i class="btn btn-sm btn-primary mt-1 fa fa-trash" onclick="deletef(id)" id="{{ $data->car_id }}" title="Click for delete"  ></i> --}}
                <input type="hidden" value="/{{ $data->image }}" class="img{{ $data->test_id }}">
              </td>
            </tr>
          @endforeach          
        </tbody>
      </table>
    </div>
  </div>



    <!-- cylinder test registration modal start -->
  <div class="modal fade" id="new_test" tabindex="-1" role="dialog" aria-labelledby="registration_title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="registration_title">New Cylinder Test Registration</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="{{ route('car.cylinder-test.store') }}" method="POST" class="row" id="testForm" enctype="multipart/form-data" >
            @csrf
            <div class="col-md-6">
              <div class="form-group">
                <label for="car_id" class="font-weight-bold">Car:</label>
                <select name="car_id" id="car_id" class="car_id form-control " >
                  <option value="">Select car</option>
                  @foreach($cars as $key=>$car)
                    <option value="{{ $car->car_id }}">{{ $car->car_name }}({{ $car->car_no }})</option>
                  @endforeach
                </select>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label for="date_of_test" class="font-weight-bold">Date of Test:</label>
                <input type="text" name="date_of_test" class="date form-control date_of_test" id="date_of_test" value="{{ date('d-m-Y') }}"  >
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label for="job_card_no" class="font-weight-bold">Job Card No:</label>
                <input type="text" name="job_card_no" class="form-control job_card_no" id="job_card_no" value=""  >
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label for="mr_no" class="font-weight-bold">M/R No:</label>
                <input type="text" name="mr_no" class="form-control mr_no" id="mr_no" value=""  >
              </div> 
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label for="next_test_time" class="font-weight-bold">Next Re-Test Time:</label>
                <input type="text" name="next_test_time" class="date form-control next_test_time" id="next_test_time" value="{{ date('d-m-Y') }}" >
              </div>
            </div>
             
            <div class="col-md-6">
              <div class="form-group">
                <label for="total_cost" class="font-weight-bold">Total Test Cost:</label>
                <input type="number" min="0" name="total_cost" class="form-control total_cost" id="total_cost" value="0" placeholder="Enter test cost" >
              </div> 
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label for="test_by" class="font-weight-bold">Test By:</label>
                <select name="test_by" id="test_by" class="test_by form-control">
                  <option value="">Select Test By</option>
                  @foreach($employee as $key=>$emp)
                    <option value="{{ $emp->emp_id }}">{{ $emp->first_name }} {{ $emp->middle_name }} {{ $emp->last_name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="form-group">
                <label for="test_document" class="font-weight-bold">Test Document:</label>
                <input type="file"  name="test_document" class="form-control test_document" id="test_document">
              </div>
            </div>                      

            <div class="col-md-12 text-right py-2">
              <button type="button" class="btn btn-sm btn-primary submit" onclick="submitf()" >Submit</button>
            </div>           
            
          </form>
        </div>     
      </div>
    </div>
  </div>
    {{-- cylinder test registration modal end --}}

    <!-- cylinder test registration edit modal start -->
  <div class="modal fade" id="test_edit_modal" tabindex="-1" role="dialog" aria-labelledby="edit_registration_title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="edit_registration_title">Cylinder Test Registration Edit</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="{{ route('car.cylinder-test.update') }}" method="POST" id="testEditForm" enctype="multipart/form-data" >
            @csrf   
            <div class="row result">
              
            </div> 
          </form>
        </div>     
      </div>
    </div>
  </div>
    {{-- cylinder test registration edit modal end --}}

       <!-- image view modal start -->
  <div class="modal fade" id="test_img_modal" tabindex="-1" role="dialog" aria-labelledby="test_img_title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="test_img_title">Cylinder Test Registration Document View</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <a href="" class="download btn-sm btn btn-primary float-right ml-2" download>Download</a>
          <a href="" class="download btn-sm btn btn-primary float-right" target="_blank" >Full View</a>
          <img src="" alt="" class="img_view mt-1" style="width: 100%; ">
        </div>     
      </div>
    </div>
  </div>
    {{-- image view modal end --}}

@endsection

@push('js')
  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script src="{{ asset('/js/bootstrap-datepicker.js') }}"></script>

  <script type="text/javascript" >
    var token = $('#token').val();
    $('#carTable').DataTable();

    $('.date').datepicker({
      format: 'dd-mm-yyyy'
    });


    // submit function
    function submitf() {
      var car_id = $('.car_id').val();
      var job_card_no = $('.job_card_no').val();
      var mr_no = $('.mr_no').val();
      var total_cost = $('.total_cost').val();
      var test_by = $('.test_by').val();
      var test_document = $('.test_document').val();
      var error = '';
      if (car_id == '') {
        $('.car_id').addClass('border-danger');
        error = 'error';
      }
      if (job_card_no == '') {
        $('.job_card_no').addClass('border-danger');
        error = 'error';
      }
      if (mr_no == '') {
        $('.mr_no').addClass('border-danger');
        error = 'error';
      }
      if (total_cost == '' || total_cost == 0) {
        $('.total_cost').addClass('border-danger');
        error = 'error';
      }
      if (test_by == '') {
        $('.test_by').addClass('border-danger');
        error = 'error';
      }
      if (test_document == '') {
        $('.test_document').addClass('border-danger');
        error = 'error';
      }
      if (error == 'error') {
        return false;
      }else{
        $('.submit').attr('disabled','disabled');
        $('#testForm').submit();
      }      
    }

        // car on change function
    $('.car_id').change(function(){
      var car_id = $(this).val();
      if (car_id == '') {
        $('.car_id').addClass('border-danger');
      }else{
        $('.car_id').removeClass('border-danger');
      }
    });

        // car on change function
    $('.job_card_no').keyup(function(){
      var job_card_no = $(this).val();
      if (job_card_no == '') {
        $('.job_card_no').addClass('border-danger');
      }else{
        $('.job_card_no').removeClass('border-danger');
      }
    });

        // car on change function
    $('.mr_no').keyup(function(){
      var mr_no = $(this).val();
      if (mr_no == '') {
        $('.mr_no').addClass('border-danger');
      }else{
        $('.mr_no').removeClass('border-danger');
      }
    });

        // car on change function
    $('.total_cost').keyup(function(){
      var total_cost = $(this).val();
      if (total_cost == '' || total_cost == 0) {
        $('.total_cost').addClass('border-danger');
      }else{
        $('.total_cost').removeClass('border-danger');
      }
    });


        // car on change function
    $('.test_by').change(function(){
      var test_by = $(this).val();
      if (test_by == '') {
        $('.test_by').addClass('border-danger');
      }else{
        $('.test_by').removeClass('border-danger');
      }
    });


         // car on change function
    $('.test_document').change(function(){
      var test_document = $(this).val();
      if (test_document == '') {
        $('.test_document').addClass('border-danger');
      }else{
        $('.test_document').removeClass('border-danger');
      }
    });




      // test edit function
    function editf(test_id) {
      $.ajax({
        type:"post",
        url:"{{ route('car.cylinder-test.edit') }}",
        data:{
          'test_id':test_id, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#test_edit_modal').modal('show');
          $('.date').datepicker({
            format: 'dd-mm-yyyy'
          });
        }
      });
    }


        // update submit function
    function updatef() {
      var car_id = $('.ecar_id').val();
      var job_card_no = $('.ejob_card_no').val();
      var mr_no = $('.emr_no').val();
      var total_cost = $('.etotal_cost').val();
      var test_by = $('.etest_by').val();
      var error = '';
      if (car_id == '') {
        $('.ecar_id').addClass('border-danger');
        error = 'error';
      }
      if (job_card_no == '') {
        $('.ejob_card_no').addClass('border-danger');
        error = 'error';
      }
      if (mr_no == '') {
        $('.emr_no').addClass('border-danger');
        error = 'error';
      }
      if (total_cost == '' || total_cost == 0) {
        $('.etotal_cost').addClass('border-danger');
        error = 'error';
      }
      if (test_by == '') {
        $('.etest_by').addClass('border-danger');
        error = 'error';
      }
      
      if (error == 'error') {
        return false;
      }else{
        $('.update').attr('disabled','disabled');
        $('#testEditForm').submit();
      }      
    }

        // car on change function
    $('.ecar_id').change(function(){
      var car_id = $(this).val();
      if (car_id == '') {
        $('.ecar_id').addClass('border-danger');
      }else{
        $('.ecar_id').removeClass('border-danger');
      }
    });

        // car on change function
    $('.ejob_card_no').keyup(function(){
      var job_card_no = $(this).val();
      if (job_card_no == '') {
        $('.ejob_card_no').addClass('border-danger');
      }else{
        $('.ejob_card_no').removeClass('border-danger');
      }
    });

        // car on change function
    $('.emr_no').keyup(function(){
      var mr_no = $(this).val();
      if (mr_no == '') {
        $('.emr_no').addClass('border-danger');
      }else{
        $('.emr_no').removeClass('border-danger');
      }
    });

        // car on change function
    $('.etotal_cost').keyup(function(){
      var total_cost = $(this).val();
      if (total_cost == '' || total_cost == 0) {
        $('.etotal_cost').addClass('border-danger');
      }else{
        $('.etotal_cost').removeClass('border-danger');
      }
    });


        // car on change function
    $('.etest_by').change(function(){
      var test_by = $(this).val();
      if (test_by == '') {
        $('.etest_by').addClass('border-danger');
      }else{
        $('.etest_by').removeClass('border-danger');
      }
    });


      // image view function
    function imgViewf(test_id) {
      var img_url = $('.img'+test_id).val();
      $('.img_view').attr('src',img_url);
      $('.download').attr('href',img_url);
      $('#test_img_modal').modal('show');
    }






  </script>

@endpush