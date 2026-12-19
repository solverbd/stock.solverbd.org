
@extends('layouts.master')

@section('title','Add Product Price')

@push('css')

@endpush


@section('content')

  <div class="app-title">
    <div>
      <h1><i class="fa fa-truck"></i>Add Product Price</h1>
    </div>
     <ul class="app-breadcrumb breadcrumb side">
        <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="fa fa-home fa-lg"></i></a></li>
        <li class="breadcrumb-item"><a href="{{ route('product.all') }}">Products</a></li>
        <li class="breadcrumb-item active">Add Product Price</li>
     </ul>
  </div>

<div class="container">
    <!-- Button trigger modal -->
<input type="hidden" name="" id="token" value="{{ @csrf_token() }}">

<div class="tile" style="min-height: 600px;">
    <!-- py-5 Outer Form -->
      <div class="py-5">
        <!-- Container Outer Form -->
        <div class="container">
          <!-- row outer form -->
          <div class="row">
            <!-- col-md-12 -->
            <div class="col-md-12">
              <form action="{{ route('product.save_price') }}" id="proInsertForm" method="POST"   >
                @csrf
                  <table class="table table-hover table-striped" >
                    <thead>
                      <th>SL#</th>
                      <th>Brand</th>
                      <th>Model</th>
                      <th>Capacity</th>
                      <th>Price</th>
                    </thead>
                    @foreach($product as $key=>$data)
                      <tr class="border-bottom-4 border-dark" >
                        <td>{{ ++$key }}</td>
                        <td>{{ $data->brand_name }}</td>
                        <td>{{ $data->product_name }}</td>
                        <td>{{ $data->sub_cat_name }}</td>
                        <td>
                          <input type="hidden" name="product_id[]" value="{{ $data->product_id }}"  class="form-control" >
                          <input type="number" name="price[]" value=""  class="form-control" >
                        </td>
                      </tr>
                    @endforeach

                  </table>    
                  <button type="submit" name="save" class="btn btn-sm btn-primary float-right" >Submit</button>            
              </form>
            </div>
            <!-- Col-md-12 -->
          </div>
          <!-- row outer form -->
        </div>
        <!-- Container Outer Form -->
     </div>
     <!-- py-5 Outer Form -->
  </div>
     


</div>






@endsection


@push('js')


<script src="{{ asset('js/plugins/ckeditor/ckeditor.js') }}"></script>

<script type="text/javascript">

  var token = $('#token').val();
    
</script>

@endpush