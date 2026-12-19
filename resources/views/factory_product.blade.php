@extends('layouts.master')

@section('title','Home')

@push('css')

@endpush

@section('content')

    <h2 class="text-center" >Factory all Quotation Price</h2>
@foreach($customer as $key=>$cus)

	@php
		$data = App\Model\Quotation_detail::with('product')->where('customer_id', $cus->customer_id)->orderBy('product_id', 'asc')->get();

	@endphp
	<h3>{{ $cus->factory->company_name }}</h3>
	<table class="table table-striped">
		<thead>
			<th>SL#</th>
			<th>Date</th>
			<th>Product</th>
			<th>Unit_price</th>
		</thead>
		<tbody>
			@foreach($data as $keyv=> $val)
				<tr>
					<td>{{ $keyv+1 }}</td>
					<td>{{ $val->created_at }}</td>

					<td>
						<p style="font-size: 14px; font-weight: bold;">
	                      @if( $val->product->sub_category->category->category_name == 'Inverter')
	                            {{$val->product->sub_category->category->category_name}}<br>
	                      @elseif($val->product->sub_category->sub_cat_name == $val->product->product_name)

	                      @else
	                        {{ $val->product->sub_category->sub_cat_name }} <br>
	                      @endif
	                    </p>
	                    <p style="font-size: 14px; font-weight: bold; ">
	                      @if($val->product->name_type == 'Model')
	                        Model: {{ $val->product->product_name }}
	                      @elseif($val->product->name_type == 'Size')
	                        Size: {{ $val->product->product_name }}
	                      @elseif($val->product->name_type == 'Capacity')
	                        Capacity: {{ $val->product->product_name }}
	                      @else
	                        {{ $val->product->product_name }}
	                      @endif
	                    </p>
	                    @if(strtolower($val->product->brand->brand_name) != 'any')
	                      <p  style="font-size: 14px; font-weight: bold;">
	                      Brand: {{ $val->product->brand->brand_name }}
	                      </p>
	                    @endif
					</td>
					<td>{{ number_format($val->unit_price) }}</td>
				</tr>

	
			@endforeach
		</tbody>
	</table>



@endforeach


@endsection

@push('js')


@endpush