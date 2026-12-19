@extends('layouts.master')

@section('title','Opening stock purchase price update ')

@push('css')

@endpush

@section('content')
<h2 class="text-center" >Repair Requisition</h2>
	@foreach($bill as $key=>$data)
		@if($data->requisition->purchase_price > 200)
			<div class="row">
				<div class="col-md-12">
					<form action="{{ route('repair_requisition_update') }}" method="post" >
						@csrf
					    
						<input type="text" name="req_no" value="{{ $data->req_no }}" >
						<input type="text" name="" value="{{ $data->bill_no }}" >
						<br> 
						{{ $data->factory->company_name }}
						<br>
						Purpose: {{ $data->requisition->purpose }}
						<br>
						Date: {{ $data->requisition->created_at->format('F d,Y') }}
						<table class="table table-striped">
							<thead>
								<th>SL#</th>
								<th>Product</th>
								<th>Qty</th>
								<th>Unit Price</th>
								<th>Total Price</th>
							</thead>
							<tbody>
								@php
									$details = App\Model\Requisition_detail::where('req_no', $data->req_no)->get();
								@endphp

								@foreach($details as $keyv=> $val)								
									<tr>
										<td>{{ ++$keyv }}</td>
										<td>
											<input type="hidden" name="product_id[]" value="{{ $val->product_id }}">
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
						                    @if( $val->product->sub_category->category->category_name == 'Inverter')
						                            Capacity: {{ $val->product->sub_category->sub_cat_name }}<br>
						                    @endif
										</td>
										<td>
											<input type="number" readonly="true" min="0" class="form-control qty{{ $val->product_id }}" name="qty[]" value="{{ $val->qty }}"  >
										</td>
										<td>
											<input type="text" min="0" class="form-control unit_price{{ $val->product_id }}" name="unit_price[]" value="{{ $val->unit_price }}" id="{{ $val->product_id }}" onkeyup="unit_pricef(id)" >
										</td>
										<td>
											<input type="text" min="0" class="form-control total_price{{ $val->product_id }}" name="total_price[]" value="{{ $val->total_price }}" >
										</td>
									</tr>
													
								@endforeach
								<tr>
									<td colspan="4" >Purchase Price</td>
									<td><input name="purchase_price" type="text" value="{{ $data->requisition->purchase_price }}" ></td>
								</tr>

								<tr>
									<td colspan="4" >Sales Price</td>
									<td><input name="sales_price" type="text" value="{{ $data->requisition->sales_price }}" ></td>
								</tr>


							</tbody>
						</table>
						<button type="submit" class="btn btn-sm btn-primary float-right mb-5" >Submit</button>
					</form>
				</div>
			</div>
		@endif
	@endforeach
	
@endsection

@push('js')

	<script type="text/javascript">
		function unit_pricef(id) {
			var unit_price = $('.unit_price'+id).val();
			var qty = $('.qty'+id).val();
			var total_price = parseFloat(unit_price) * parseFloat(qty);
			$('.total_price'+id).val(total_price);
		}
	</script>
@endpush