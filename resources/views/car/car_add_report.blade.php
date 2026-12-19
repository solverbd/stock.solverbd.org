@extends('layouts.master')

@section('title','Car Registration and Report')

@push('css')
  <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush

@section('breadcrumb')
  <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-car"></i>&nbsp;Car Registration and Report</h1>
        <p> Car Registration, Edit, Delete and Report</p>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item">Car Add/Report</li>
        <li class="breadcrumb-item">Car registration and Report</li>
      </ul>
    </div>
@endsection

@section('content')
  <input type="hidden" id="token" value="{{ csrf_token() }}">
  <button type="button" class="btn btn-primary  text-uppercase" data-toggle="modal" data-target="#new_car_modal"><i class="fa fa-plus" ></i>New Car</button> 

  <div class="p-2 table-bg mt-2 row default">
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered text-center" id="carTable">
        <thead class="bg-primary" >                   
          <th>SL#</th>
          <th>Car No</th>
          <th>Car Name</th>
          <th>Engine No</th>
          <th>Chassis No</th>                   
          <th>Owner Name</th>                   
          <th>Color</th>  
          <th>Action</th>  
        </thead>
        <tbody class="all_data">
          @foreach($cars as $key=>$data)          
            <tr>              
              <td>{{ ++$key }}</td>
              <td>{{ $data->car_no }}</td>
              <td>{{ $data->car_name }}</td>
              <td>{{ $data->engine_no }}</td>
              <td>{{ $data->chassis_no }}</td>              
              <td>{{ $data->owner_name }}</td>              
              <td>{{ $data->color }}</td>              
              <td>
                <i class="btn btn-sm btn-primary fa fa-edit mt-1" onclick="editf(id)" id="{{ $data->car_id }}" title="Click for edit" ></i>
                {{-- <i class="btn btn-sm btn-primary mt-1 fa fa-trash" onclick="deletef(id)" id="{{ $data->car_id }}" title="Click for delete"  ></i> --}}
              </td>
            </tr>
          @endforeach          
        </tbody>
      </table>
    </div>
  </div>



    <!-- car registration modal start -->
  <div class="modal fade" id="new_car_modal" tabindex="-1" role="dialog" aria-labelledby="registration_title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="registration_title">New Car Registration</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="{{ route('car.store') }}" method="POST" >
            @csrf   
            <div class="form-group">
              <label for="car_name" class="font-weight-bold">Car Name:</label>
              <input type="text" name="car_name" class="form-control car_name" id="car_name" value="" placeholder="Enter car name" >
            </div>
            <div class="form-group">
              <label for="car_no" class="font-weight-bold">Car No:</label>
              <input type="text" name="car_no" class="form-control car_no" id="car_no" value="" placeholder="Enter car no" >
            </div> 
            <div class="form-group">
              <label for="engine_no" class="font-weight-bold">Car Engine No:</label>
              <input type="text" name="engine_no" class="form-control engine_no" id="engine_no" value="" placeholder="Enter engine no" >
            </div> 
            <div class="form-group">
              <label for="chassis_no" class="font-weight-bold">Car Chassis No:</label>
              <input type="text" name="chassis_no" class="form-control chassis_no" id="chassis_no" value="" placeholder="Enter chassis no" >
            </div> 
            <div class="form-group">
              <label for="owner_name" class="font-weight-bold">Car Owner Name:</label>
              <input type="text" name="owner_name" class="form-control owner_name" id="owner_name" value="" placeholder="Enter car owner name" >
            </div> 
            <div class="form-group">
              <label for="color" class="font-weight-bold">Car Color:</label>
              <input type="text" name="color" class="form-control color" id="color" value="" placeholder="Enter car color" >
            </div>         
            <div class="form-group mt-3">
              <button type="submit" class="btn btn-info btn-block" >Submit</button>
            </div>
          </form>
        </div>     
      </div>
    </div>
  </div>
    {{-- car registration modal end --}}

    <!-- car registration modal start -->
  <div class="modal fade" id="car_edit_modal" tabindex="-1" role="dialog" aria-labelledby="edit_registration_title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="edit_registration_title">Car Registration Edit</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="{{ route('car.update') }}" method="POST" >
            @csrf   
            @method('PUT')
            <div class="result">
              
            </div>         
            <div class="form-group mt-3">
              <button type="submit" class="btn btn-info btn-block" >Update</button>
            </div>
          </form>
        </div>     
      </div>
    </div>
  </div>
    {{-- car registration modal end --}}

@endsection

@push('js')

  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script type="text/javascript" >
    var token = $('#token').val();
    $('#carTable').DataTable();

    function editf(car_id) {
      $.ajax({
        type:"post",
        url:"{{ route('car.car-edit') }}",
        data:{
          'car_id':car_id, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          $('#car_edit_modal').modal('show');
        }
      });
    }
  </script>

@endpush