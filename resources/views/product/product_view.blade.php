@extends('layouts.master')

@section('title','Products')

@push('css')

<style type="text/css">
    
</style>

@endpush

@section('breadcrumb')
  <div class="app-title">
    <div>
      <h1><i class="fa fa-truck"></i> Product Details</h1>
      <p>Product view</p>
    </div>
    <ul class="app-breadcrumb breadcrumb side">
      <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="fa fa-home fa-lg"></i></a></li>
      <li class="breadcrumb-item"><a href="{{ route('product.all') }}">Products</a></li>
      <li class="breadcrumb-item active">Product view</li>
   </ul>
  </div>
@endsection


@section('content')

<div class="container"> 

	
  <div class="title">

    <div class="btn-group" style="float: right;">
       <a data-toggle="tooltip" data-placement="top" title="Edit" href="{{ route('product.edit', $product->product_id) }}" class="btn btn-primary editbtn"><i class="fa fa-edit"></i></a>
    </div>


   <div class="row">
        <div class="col-md-8 mx-auto mt-3">
          <div class="tile">
            <div class="tile-body text-center">

                  <div class="content text-left">
                    <h5 class="h6 text-capitalize ml-3">Product- &nbsp; &nbsp;&nbsp; 
                      @if($product->name_type == 'Model')
                        Model: {{ $product->product_name }}
                      @elseif($product->name_type == 'Size')
                        Size: {{ $product->product_name }}
                      @elseif($product->name_type == 'Capacity')
                        Capacity: {{ $product->product_name }}
                      @else
                        {{ $product->product_name }}
                      @endif
                    </h5>
                      
                  </div><br>
                 <table class="table table-hover table-bordered text-center">

                   

                   <tr>
                       <th class="text-left ml-5 pl-5">Product ID</th>
                       <td class="text-left">{{ $product->product_id }}</td>
                   </tr>
                   <tr>
                       <th class="text-left ml-5 pl-5">Type</th>
                       <td class="text-left">{{ $product->type_name }}</td>
                   </tr>                   

                    <tr>
                       <th class="text-left ml-5 pl-5">Category</th>
                       <td class="text-left">{{ $product->category_name }}</td>
                   </tr>
                    <tr>
                       <th class="text-left ml-5 pl-5">Sub Category</th>
                       <td class="text-left">{{ $product->sub_cat_name }}</td>
                   </tr>
                    
                    <tr>
                       <th class="text-left ml-5 pl-5">Brand</th>
                       <td class="text-left">{{ $product->brand_name }}</td>
                   </tr>

                   <tr>
                       <th class="text-left ml-5 pl-5">Unit</th>
                       <td class="text-left">{{ $product->product_unit }}</td>
                   </tr>

                   <tr>
                       <th class="text-left ml-5 pl-5" >Sell Percentage</th>
                       <td class="text-left">{{ $product->sell_percentage }} % </td>
                   </tr> 

                   <tr>
                       <th class="text-left ml-5 pl-5" >User</th>
                       <td class="text-left">{{ $product->user->name }} </td>
                   </tr>

                    <tr>
                       <th class="text-left ml-5 pl-5" >Created Time</th>
                       <td class="text-left">{{ $product->created_at }}  </td>
                   </tr>

                    <tr>
                       <th class="text-left ml-5 pl-5" >Updated Time</th>
                       <td class="text-left">{{ $product->updated_at }}  </td>
                   </tr>

                 </table>
                  
                  <div class="content">
                    <h5>Product Description</h5>
                      <hr>
                  </div>
                 <div class="post-content text-justify text-center text-capitalize">
                      <p>{!! $product->description !!}</p>
                 </div>
            </div>
          </div>
        </div>
      </div>
     
    
  </div>

</div>






@endsection

@push('js')



@endpush