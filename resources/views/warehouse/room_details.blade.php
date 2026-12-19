@extends('layouts.master')

@section('title','Room Details')

@push('css')
   
   <link rel="stylesheet" href="{{ asset('css/supplier.css') }}">
@endpush

@section('search')

@endsection

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-home"></i> Room Details </h1>
      <p> Warehouse Room Details Here.</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('.') }}"> <i class="fa fa-user fa-home"></i> </a></li>
        <li class="breadcrumb-item"><a href="{{ route('warehouse.index') }}"> Warehouse </a></li>
        <li class="breadcrumb-item"><a href="{{ route('warehouse.rooms',$warehouse->house_no) }}"> Warehouse Room </a></li>
   	 <li class="breadcrumb-item active"> Warehouse Room Details </li>
    </ul>
  </div>
@endsection

@section('content')

    <input type="hidden" value="{{ csrf_token() }}" id="token">
    
    <div class="row" id="all_employee">      
      <div class="col-md-12 font-weight-bold content-background mt-2 p-2">
      
        Room No : {{ $room->room_no }}
        <span class="ml-3"></span>
        Warehouse No : {{ $warehouse->house_no }}
        <span class="ml-3"></span>  
      	Warehouse Name : {{ $warehouse->warehouse_name }}
      	<span class="ml-3"></span> 
      	Warehouse Address : {{ $warehouse->address }} 
      </div> 

      <div class="col-md-12 mb-2 content-background mt-2 p-2">
        <button data-toggle="modal" data-target="#rack" class="btn btn-primary" ><i class="fa fa-plus" >Add Rack</i></button> 
      </div>       
      
      <div class="col-md-12 content-background mt-2 p-2">
        <div class="row">
          <div class="col-md-6">
            <span class="d-block text-center font-weight-bold p-2 bg-primary">Room Details</span>
            <table class="table table-striped table-hover ">
              <thead>
                <th>SL</th>
                <th>Product</th>
                <th>Qty</th>
              </thead>        
                @forelse($product as $key=> $data)
                    <tr>
                      <td>{{ $key+1 }}</td>
                      <td>{{ $data->product->product_name }}</td>
                      <td>{{ $data->qty }}</td>
                    </tr>
                @empty
                  <tr>
                    <td colspan="2" class="text-danger text-center font-weight-bold">Room is empty!!!</td>
                  </tr>
                 @endforelse

            </table>
            <h5>
              <span>{{ $product->links() }}</span>
            </h5>
          </div>

          <div class="col-md-6">
            <span class="d-block text-center font-weight-bold p-2 bg-primary">Rack Details</span>
            <table class="table table-striped table-hover ">
              <thead>
                <th>SL</th>
                <th>Rack No</th>
              </thead>        
                @forelse($rack as $key=> $value)
                    <tr>
                      <td>{{ $key+1 }}</td>
                      <td>{{ $value->rack_no }}</td>                      
                    </tr>
                @empty
                  <tr>
                    <td colspan="2" class="text-danger text-center font-weight-bold">Rack is empty!!!</td>
                  </tr>
                 @endforelse

            </table>
            <h5>
              <span>{{ $rack->links() }}</span>
            </h5>
          </div>
        </div>
      </div>

          
    </div>
    
    


    <!-- rack add table modal start -->    
    <div class="modal fade" id="rack" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">

      <form action="{{ route('warehouse.rack_store') }}" method="post" >
      @csrf
          <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            
              <div class="modal-content">
                <div class="modal-header ">
                  <h5 class="modal-title" id="exampleModalLongTitle">Add Rack</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                    
                    <div class="row">

                      <div class="col-md-6 offset-3">
                        <div class="form-group">
                          <label for="">Rack No :</label>
                          <input type="text" name="rack_no" class="form-control" value="" required="true">
                          <input type="hidden" id="house_no" value="{{ $warehouse->house_no }}" name="house_no">
                          <input type="hidden" id="room_no" value="{{ $room->room_no }}" name="room_no">



                        </div>

                      </div>
                    </div>
                  
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary" >Submit</button>
                </div>
              </div>
            

          </div>
      </form>
    </div>
    




@endsection

@push('js')
  
  <script>
    var token = $('#token').val();

  </script>

@endpush
