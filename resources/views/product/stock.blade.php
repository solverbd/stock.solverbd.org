@extends('layouts.master')

@section('title','Product | Stock')

@push('css')


@endpush

@section('search')
    
    <li class="app-search">
        <input class="app-search__input" type="search" onkeyup="product_search()"  placeholder="Search your product...." id="product" autocomplete="off" >
        <button class="app-search__button"><i class="fa fa-search"></i></button>
    </li>

@endsection

@section('content')

    <input type="hidden" name="" id="token" value="{{ csrf_token() }}" >
  	<div class="app-title">
	    <div>
	      <h1><i class="fa fa-dashboard"></i> Stock Report </h1>
	    </div>
	    <ul class="app-breadcrumb breadcrumb">
	      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	      <li class="breadcrumb-item"><a href="#"> Stock Product </a></li>
	    </ul>
  	</div>

  	<div class="row">
        <div class="col-md-12">
          <div class="tile">

            <div class="tile-body">
              <table class="table table-hover table-bordered" id="sampleTable">
                <thead>
                  <tr>                   
                    <th>ID</th>
                    <th>Product</th>
                    <th>Supplier</th>
                    <th>Type</th>
                    <th>Category</th>
                    <th>Sub_Category</th>
                    <th>Brand</th>
                    <th>B.Price</th>
                    <th>Min.Sell_Price</th>
                    <th>Stock</th>
                    <th>Action</th>
                    
                  </tr>
                </thead>
                <tbody class="all_data">


                	@forelse($product as $key=>$data)
                    @php
                        $percentage = $data->product->sell_percentage;
                        $profit = (($percentage * $data->purchase_price) / 100);
                        $min_sell = $data->purchase_price  + $profit ;
                    @endphp

	                  <tr>
	                    
	                    <td>{{ $data->product_id }}</td>
	                    <td>{{ $data->product_name }}</td>
                      <td>{{ $data->supplier_id == ''? '--------': $data->supplier->SyName }}</td>
                      <td>{{ $data->type_name }}</td>
                      <td>{{ $data->category_name }}</td>
                      <td>{{ $data->sub_cat_name }}</td>
                      <td>{{ $data->brand_name }}</td>
	                    <td>{{ $data->purchase_price }} tk</td>
	                    <td> {{ $min_sell }} tk</td>
	                    <td>{{ $data->qty }}</td>
                      <td>
                        <i class="fa fa-eye btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Stock Details"></i>
                        <i class="fa fa-map-marker btn mt-1 btn-sm btn-primary" data-toggle="tooltip" data-placement="top" data-original-title="Location Details" onclick="locationf('{{ $data->product_id }}')" ></i>
                      </td>
	                    
	                  </tr>
                  @empty
                    <tr>
                      <td class="font-weight-bold text-center" colspan="11"> Stock Empty!!! </td>
                    </tr>
                  @endforelse
                  
                </tbody>

                <tbody id="result">
                  
                </tbody>

              </table>
              <span class="all_data" >{{ $product->links() }}</span>
            </div>
          </div>
        </div>
    </div>


      {{-- buy  modal start--}}
  
        <div class="modal fade" id="stockDetail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
               
          <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
          <form action="{{ route('product.damge_submit') }}" method="post">
            @csrf

            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Stock Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">

                  <table class="table table-striped table-hover ">
                      <thead>
                        <th>Barcode</th>
                        <th>Product</th>
                        <th>Supplier</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Buy Price</th>
                        <th>Sell Price</th>
                        <th>Stock</th>
                        <th class="damage_colm">Damage</th>
                        
                      </thead>

                      <tbody id="stockDetail_result">
                       
                      </tbody>
                  </table>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="damage" onclick="damagef()" >Damage</button>
                <button type="submit" class="btn btn-primary" id="confirm">Damage Confirm</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                
              </div>
            </div>
          </form>
          </div>
        
        </div>

      {{-- buy  modal end--}}


      {{-- location detail  modal start--}}
  
        <div class="modal fade" id="locationHouse" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
               
          <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">

            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Location Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">

                      <div class="row">
                        <div class="col-md-4 font-weight-bold p-1">House Name</div>
                        <div class="col-md-4 font-weight-bold p-1">House Address</div>
                        <div class="col-md-4 font-weight-bold p-1">Qty</div>
                        
                      </div>

                      <div id="locationHouseResult">
                       
                      </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                
              </div>
            </div>
          </div>
        
        </div>

      {{-- location detail  modal end--}}


@endsection

@push('js')

	
  <script type="text/javascript">
    	


      var token = $('#token').val();
      $('.damage_colm').hide();
      $('#confirm').hide();

      /// product search
      function product_search() {
        var product = $('#product').val();

        if (product == '') {
          $('.all_data').show();
          $('#result').hide();
        }else{
          $.ajax({
              type:'post',
              url:"{{ route('product.stock_search') }}",
              data:{
                'product':product, '_token':token,
              },
              success:function(result){
                $('.all_data').hide();
                $('#result').show().html(result);
              }
          });
        }

       
      }


      //// product location function
      function locationf(id) {
        console.log(id);
        // $.ajax({
        //   type:'post',
        //   url:"{{ route('product.product_location') }}",
        //   data:{
        //     'product_id': id, '_token':token,
        //   },
        //   success:function(result){
        //     console.log(result);
        //     // $('#locationHouse').modal('show');
        //     // $('#locationHouseResult').html(result);
        //   }
        // });
      }



	</script>



@endpush