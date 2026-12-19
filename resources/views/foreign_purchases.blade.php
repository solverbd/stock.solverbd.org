@extends('layouts.master')

@section('title','Opening stock purchase price update ')

@push('css')

@endpush

@section('content')
<h2 class="text-center" >Foreign Purchases</h2>
	@foreach($purchase as $key=>$data)
		<div class="row">
			<div class="col-md-12">
				<form action="{{ route('foreign_purchases_update') }}" method="post" >
					@csrf				    
					<input type="text" name="lot_no" value="{{ $data->lot_no }}" >
					<br> 
					{{ $data->supplier->company_name }}
					<br>
					Currency: {{ $data->currency }}
					<br>
					Currency Rate: {{ $data->currency_rate_bdt }} <br>
					Freight Cost: {{ $data->fraight_cost }}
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
								$details = App\Model\Purchase_detail::where('lot_no', $data->lot_no)->get();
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
										<input type="number" readonly="true" min="0" class="form-control qty{{ $val->product_id }}{{ $data->lot_no }}" name="qty[]" value="{{ $val->qty }}"  >
									</td>
									<td>
										<input type="text" min="0" class="form-control unit_price{{ $val->product_id }}{{ $data->lot_no }}" name="unit_price[]" value="{{ $val->purchase_price }}" id="{{ $val->product_id }}{{ $data->lot_no }}" onkeyup="unit_pricef(id)" >
									</td>
									<td>
										<input type="text" min="0" class="form-control total_price{{ $val->product_id }}{{$data->lot_no }}" name="total_price[]" value="{{ $val->line_total }}" >
									</td>
								</tr>
												
							@endforeach
							<tr>
								<td colspan="4" >Total Amount</td>
								<td><input name="sub_total" type="text" value="{{ $data->sub_total }}" ></td>
							</tr>

							<tr>
								<td colspan="4" >Discount Amount</td>
								<td><input name="discount_amount" type="text" value="{{ $data->discount_amount }}" ></td>
							</tr>

							<tr>
								<td colspan="4" >Net Amount</td>
								<td><input name="net_amount" type="text" value="{{ $data->net_amount }}" ></td>
							</tr>

							<tr>
								<td colspan="4" >Paid Amount</td>
								<td><input name="paid_amount" type="text" value="{{ $data->paid_amount }}" ></td>
							</tr>

							<tr>
								<td colspan="4" >Due Amount</td>
								<td><input name="due_amount" type="text" value="{{ $data->due_amount }}" ></td>
							</tr>

						</tbody>
					</table>
					<button type="submit" class="btn btn-sm btn-primary float-right mb-5" >Submit</button>
				</form>
			</div>
		</div>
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