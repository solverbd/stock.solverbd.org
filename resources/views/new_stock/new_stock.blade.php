@extends('layouts.master')

@section('title','New Stock')

@push('css')
  <style>
    .bct{
      background: #d4d4d4;
    }
  </style>
@endpush

@section('breadcrumb')
   <div class="app-title">
      <div>
        <h1><i class="fa fa-dashboard"></i>New Stock </h1>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="{{ route('.') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="#">New stock</a></li>
      </ul>
  </div>
@endsection

@section('content')
  

  @php 
    $cart = Session::get('new_stock_cart'); 
    $serial_cart = Session::get('serial_cart');
    $eserial_cart = Session::get('eserial_cart');
    $edit_stock_cart = Session::get('edit_stock_cart');
    $currency_rate = Session::get('currency_rate');
    $edit_purchase_master = Session::get('edit_purchase_master');
    if (isset($edit_purchase_master)) {
      foreach($edit_purchase_master as $keypmm=>$datapmm){
        $purchase_type = $datapmm['purchase_type'];
        $purchase_typen = 'local';
      }
    }else{
      if ($currency_rate > 0) {
        $purchase_type = 'foreign';
        $purchase_typen = 'local';
      }else{
        $purchase_type = 'local';
        $purchase_typen = 'local';
      }
      
    }
    

    if (isset($cart)) {
      $display = '';
      $line_total = 0;
      foreach ($cart as $key => $value) {
        $line_total += $value['line_total'];
      }
      $new_check = 'checked';
      $tdisplay = '';
      $edit_check = '';
      $edisplay = 'd-none';
      $edit_sr = '';
    }else{
      $line_total = 0;      
      if (isset($edit_stock_cart)) {
        $edit_check = 'checked';
        $new_check = '';
        $tdisplay = '';
        $edisplay = '';
        $edit_sr = 'edit';
        $display = 'd-none';
      }else{
        $edit_check = '';
        $new_check = 'checked';
        $tdisplay = '';
        $edisplay = 'd-none';
        $edit_sr = '';
        $line_total = 0;
        $display = '';
      }
    } 
    
  @endphp

    
    <input type="hidden" name="_token" id="token" value="{{ csrf_token() }}">
    <input type="hidden" name="" id="cart_update" value="">
    
    <div class="app-title px-3 pb-1 pt-1 mb-0 mt-1 bct" >
      <div class="col-md-4">
        <div class="form-group row">          
          <label for="" class="font-weight-bold col-sm-4 col-form-label" >Stock In Type:</label>
          <div class="col-sm-8">
            <select id="stock_in_type" class="form-control" onchange="purchase_typef(value)" >
              <option value="local">Local Purchase</option>
              <option value="foreign" {{ $currency_rate > 0? 'selected':'' }} >Foreign Purchase</option>
              <option value="warranty_stock" {{ $currency_rate > 0? 'selected':'' }} >Warranty Stock In</option>
              <option value="repair_stock">Repair Stock In</option>
              <option value="damage_stock">Damage Stock In</option>
            </select>
          </div>
        </div>
      </div>

      <div class="col-md-2">
        <div class="form-check">
          <input class="form-check-input" name="stock" type="radio" value="new" id="new" onclick="new_stockf()" {{ $new_check }}>
          <label class="form-check-label font-weight-bold" for="new">
            New 
          </label>
        </div>
      </div>

      <div class="col-md-2">
        <div class="form-check">
          <input class="form-check-input" name="stock" type="radio" value="clear" id="clear" onclick="clearf()">
          <label class="form-check-label font-weight-bold" for="clear">
            Clear
          </label>
        </div>
      </div>

      <div class="col-md-2">
        <div class="form-check">
            <input class="form-check-input" name="stock" type="radio" value="edit" id="edit" onclick="edit_stockf()" {{ $edit_check }}>
            <label class="form-check-label font-weight-bold" for="edit">
              Edit 
            </label>
        </div>
      </div>      

      <div class="col-md-2">
        <div class="form-check">
          <input class="form-check-input" name="stock" type="radio" value="delete" id="delete" onclick="delete_stockf()">
          <label class="form-check-label font-weight-bold" for="delete">Delete</label>
        </div>
      </div>      
    </div>


      {{-- edit search section --}}
      <div class="app-title px-3 pb-0 mb-0 mt-1 {{ $edisplay }} row edit_stock_section">
        <div class="col-md-6 ">
          <div class="form-group row">
            <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Select Supplier: </label>
            <div class="col-sm-8">
              <select name="" id="edit_supplier" class="form-control" >
              <option value="">Select Supplier</option>
              @foreach($Suppliers as $key=>$data)
                <option value="{{ $data->supplier_id }}">{{ $data->company_name }} ({{ $data->address }})</option>
              @endforeach
            </select>
            </div>
          </div>
        </div>

        <div class="col-md-6 d-none invoicee">
          <div class="form-group row">
            <label for="inputPassword" class="col-sm-6 font-weight-bold col-form-label">
            Supplier Invoice No: </label>
            <div class="col-sm-6 edit_invoice_result" >
              <select name="" id="edit_invoice" class="form-control" onchange="edit_invoicef()" >
                
              </select>
            </div>
            <div class="edit_invoice_empty">
              
            </div>
          </div>
        </div>
      </div>

        
      <div class="app-title px-3 pb-1 pt-1 mb-0 mt-1 {{ $tdisplay }} row new_stock_section bct">
          <div class="col-md-3">
            <div class="form-group">
              <label for="exampleInputEmail1" class="font-weight-bold">Select Product Type: </label>
              <select name="type_id" id="product_type" class="form-control" required="true" >
                <option value="">Select Product Type  </option>                    
                 @foreach($Product_type as $type)
                    <option value="{{ $type->type_id }}" >{{ $type->type_name }}</option>

                    @if(isset($stock_cart))
                      <option value="{{ $type->type_id }}" 
                        {{ ( $type->type_id == $value['type_id']) ? 'selected': '' }} 
                        >{{ $type->type_name }}</option>
                    @endif                            
                 @endforeach                     
              </select>

              @foreach($errors->get('type_id') as $massage) 
                <span id="laraval" class="bg-info">{{$massage}}</span> 
              @endforeach
            </div>
          </div>
          
          <div class="col-md-3">
             <div class="form-group d-none " id="category">
                <label for="exampleInputEmail1" class="font-weight-bold">Select Category: </label>
                  <select name="category_id" id="category_result" class="form-control" required="true" >                    
                    @if(isset($stock_cart))
                      <option value="{{ $value['category_id'] }}"> {{ $value['category_name'] }} </option>
                    @endif                  
                    <!-- Dynamic Dropdown Code -->
                  </select>
                  @foreach($errors->get('category_id') as $massage) 
                    <span id="laraval" class="bg-info">{{$massage}}</span> 
                 @endforeach
              </div>

                  {{-- empty category --}}
              <div class="form-group d-none" id="category_empty">
                <label for="exampleInputEmail1" class="font-weight-bold ">Oops!!! Category not found. </label>
                <br>
                  <a href="{{ route('product.category') }}" class="btn btn-sm btn-primary">Create Category</a>
              </div>  
          </div>



          <div class="col-md-3">
             <div class="form-group d-none  " id="sub_category">
                <label for="exampleInputEmail1" class="font-weight-bold">Select Subcategory: </label>
                  <select name="sub_cat_id" id="sub_cat_result" class="form-control" required="true"  >
                      @if(isset($stock_cart))
                        <option value="{{ $value['sub_cat_id'] }}"> {{ $value['sub_cat_name'] }} </option>
                    @endif
                  </select>
                  @foreach($errors->get('sub_cat_id') as $massage) 
                    <span id="laraval" class="bg-info">{{$massage}}</span> 
                @endforeach
              </div>
                
                {{-- empty subcategory --}}
              <div class="form-group d-none " id="sub_category_empty">
                  <label for="exampleInputEmail1" class="font-weight-bold ">Oops!!! Sub Category not found. </label>
                  <br>

                  <a href="{{ route('product.subcategory') }}" class="btn btn-sm btn-primary">Create Sub Category</a>
              </div>

              {{-- empty subcategory --}}
          </div>


          <div class="col-md-3">
            <div class="form-group d-none " id="brand">
              <label class="font-weight-bold">Select Brand: </label>                
              <select name="brand_id" id="brand_result" class="form-control" required="true"  >
                  @if(isset($stock_cart))
                      <option value="{{ $value['brand_id'] }}"> {{ $value['brand_name'] }} </option>
                  @endif
              </select>                               
            </div>

                    {{-- brand empty --}}
            <div class="form-group d-none" id="brand_empty">
              <label for="exampleInputEmail1" class="font-weight-bold ">Oops!!! Brand not found. </label>
              <br>
              <a href="{{ route('product.brand') }}" class="btn btn-sm btn-primary">Create Brand</a>                  
            </div>
          </div>  
          
      </div>     

      
      {{-- delete search section --}}
      <div class="app-title px-3 pb-0 mb-0 mt-1 d-none row delete_stock_section">
        <div class="col-md-6 ">
          <div class="form-group row">
            <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Select Supplier: </label>
            <div class="col-sm-8">
              <select name="" id="delete_supplier" class="form-control" >
                <option value="">Select Supplier</option>
                @foreach($Suppliers as $key=>$data)
                  <option value="{{ $data->supplier_id }}">{{ $data->company_name }} ({{ $data->address }})</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>

        <div class="col-md-6 d-none delete_invoicee">
          <div class="form-group row">
            <label for="inputPassword" class="col-sm-6 font-weight-bold col-form-label">
            Lot No: </label>
            <div class="col-sm-6 delete_invoice_result" >
              <select name="" id="delete_invoice" class="form-control" onchange="delete_invoicef()" >                
              </select>
            </div>
          </div>
        </div>
      </div>

     

      <div class="app-title px-3 pt-5  row d-none  category_sec">
        <div class="col-md-2">          
          <div class="form-check">
            <input class="form-check-input" name="ss" type="radio" value="all" id="all" onclick="all_showf()" checked="true">
            <label class="form-check-label" for="all">
              Show All
            </label>
          </div>
        </div>

        <div class="col-md-2">
          <div class="form-check ">
            <input class="form-check-input" name="ss" type="radio" value="search" id="search" onclick="searchf()" >
            <label class="form-check-label" for="search">
              Search Product
            </label>
          </div>

        </div>
        <div class="col-md-7 ">
            <div class="form-group product_search d-none">
              <input type="text" name="" class="form-control" id="search_product" onkeyup="search_productf()" placeholder="Search product with product name...." autocomplete="off" >
            </div>
        </div>
      </div>          
      
        {{-- product add new stock section --}}
      <div class="row mt-2 bg-secondary ">
        <form  action="{{ route('product.product_add_cart') }}" method="post" class="col-md-12" id="product_select">
          @csrf
          <input type="hidden" name="edit_in" value="{{ $edit_sr }}" id="edit_sr">
          <input type="hidden" value="{{ $purchase_type }}" name="purchase_type" class="purchase_type" >
          <input type="hidden" value="{{ $currency_rate }}" name="currency_rate" class="currency_rate" >
          <div class="text-center d-none result_show">
            <table class="table table-hover text-white table-striped table-responsive p-3 px-3 mb-0" id="all_product_display" >
              <thead class="font-weight-bold">              
                <th class="align-middle" >Product</th>
                <th class="align-middle" >Brand</th>
                <th class="align-middle" >Qty</th>
                <th class="align-middle" >Unit Price</th>                
                <th class=" foreign_section {{ $purchase_type == 'foreign'? '':'d-none' }} align-middle" >Unit Price(BDT)</th>                
                <th class=" foreign_section {{ $purchase_type == 'foreign'? '':'d-none' }} align-middle" >Unit Freight Cost</th>                
                <th class="align-middle" >Total Price</th>
                <th class="align-middle" >Location</th>
                <th class="align-middle" >Serial</th>
              </thead>
              <tbody id="add_product_result_show">               

              </tbody>
            </table>
              <button type="button" class="btn btn-primary enter_btn btn-sm mb-3 float-right"  onclick="add_cartf()">Enter</button>
              <button type="button" class="btn btn-primary edit_btn d-none btn-sm mb-3 float-right"  onclick="cart_updatef()">Update</button>
              <button type="button" class="btn btn-danger mr-1 edit_btn d-none btn-sm mb-3 float-right"  onclick="cancel_updatef()">Cancel</button>
          </div>
        </form> 
      </div>

     

      {{-- new stock section start --}}       

      <form action="{{ route('product.purchase_submit') }}" class="bct {{ $display }}" method="post" id="purchase_submit" >
        @csrf
        <div class="mt-1 cart mb-5" >  
          <input type="hidden" value="{{ $purchase_typen }}" name="purchase_type" class=" check_purchase_type" >
          <div class="app-title px-3 pb-0 row">
            <div class="col-md-6 ">                  
              <div class="form-group row">
                <label for="lot_no" class="col-sm-4 font-weight-bold col-form-label">Lot No: </label>
                <div class="col-sm-8">
                  <input type="text" name="lot_no" id="lot_no" class="form-control" readonly="true" value="{{ $lot_no }}" required="true" autocomplete="off" >
                </div>
              </div>                  
            </div>

            <div class="col-md-6 ">
              <div class="form-group row supplier_show">
                <label for="supplier" class="col-sm-4 font-weight-bold col-form-label">Select Supplier: </label>
                <div class="col-sm-8">
                  <select name="supplier_id" id="supplier" class="form-control" >
                    <option value="">Select Supplier</option>
                    @foreach($Suppliers as $key=>$data)
                      <option value="{{ $data->supplier_id }}">{{ $data->company_name }} ({{ $data->address }})</option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="form-group row factory_show d-none">
                <label for="customer" class="col-sm-4 font-weight-bold col-form-label">Select Factory: </label>
                <div class="col-sm-8">
                  <select name="customer_id" id="customer" class="form-control" >
                    <option value="">Select Factory</option>
                    @foreach($client as $key=>$data)
                      <option value="{{ $data->customer_id }}">{{ $data->company_name }}, ({{ $data->location }})</option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>
          </div>


            {{-- invoice section --}}
          <div class="app-title px-3 py-0  row ">
            <div class="col-md-6 supplier">
              <div class="form-group row">
                <label for="supplier_invoice" class="col-sm-4 font-weight-bold col-form-label">Supplier Invoice/PI No: </label>
                <div class="col-sm-8">
                  <input type="text" class="form-control" name="supplier_invoice" onClick="this.select();" id="supplier_invoice" required="true" placeholder="Enter supplier invoice no" autocomplete="off" >
                </div>
              </div>
            </div>
            <div class="col-md-6 ">
              <div class="form-group row">
                <label for="invoice_date" class="col-sm-4 font-weight-bold col-form-label">Supplier Invoice Date: </label>
                <div class="col-sm-8">

                  <input type="text" name="supplier_invoice_date" id="invoice_date" required="true"  class="date form-control" value="{{ date('d-m-Y') }}" placeholder="dd-mm-yyyy" autocomplete="off" >
                </div>
              </div>
            </div>
          </div>

          <div class="app-title px-3 py-0  row ">
            <div class="col-md-6 supplier">
              <div class="form-group row">
                <label for="requisition_no" class="col-sm-4 font-weight-bold col-form-label">Requisition No: </label>
                <div class="col-sm-8">
                  <select name="requisition_no" class="form-control" id="requisition_no" >
                    <option value="">Select Requisition</option>
                    @foreach($requisition as $key=>$data)
                      <option value="{{ $data->req_no }}">{{ $data->req_no }};&nbsp;&nbsp; {{ $data->factory->company_name }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>

            <div class="col-md-6 supplier">
              <div class="form-group row">
                <label for="stock_in_date" class="col-sm-4 font-weight-bold col-form-label">Stock In Date: </label>
                <div class="col-sm-8">
                  <input type="text"  class="date form-control" name="stock_in_date" value="{{ date('d-m-Y') }}" placeholder="dd-mm-yyyy" required="true">
                </div>
              </div>
            </div>
          </div>


          <div class="app-title px-3 py-0  row  foreign_section {{ $purchase_type == 'foreign'? '':'d-none' }}">
            <div class="col-md-4">
              <div class="form-group row">
                <label for="lc_no" class="col-sm-4 font-weight-bold col-form-label">LC No: </label>
                <div class="col-sm-8">
                  <input type="text" name="lc_no" id="lc_no" value=""  placeholder="LC No" class="form-control" autocomplete="off"  >
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group row">
                <label for="freight_cost" class="col-sm-4 font-weight-bold col-form-label">Freight Cost: </label>
                <div class="col-sm-8">
                  <input type="text" name="freight_cost" value="" id="freight_cost"  placeholder="Freight Cost" class="form-control" autocomplete="off"  >
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group row">
                <label for="cf_agent" class="col-sm-4 font-weight-bold col-form-label">C & F Agent: </label>
                <div class="col-sm-8">
                  <input type="text" name="cf_agent" value="" id="cf_agent"  placeholder="C & F agent name" class="form-control" autocomplete="off"  >
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group row">
                <label for="currency" class="col-sm-4 font-weight-bold col-form-label">Currency: </label>
                <div class="col-sm-8">
                  <select name="currency" id="currency" class="form-control">
                    <option value="">Select Currency</option>
                    <option value="$USD">$USD</option>
                    <option value="₺TRY">₺TRY</option>
                    <option value="¥CNY">¥CNY</option>
                    <option value="£EGP">£EGP</option>
                    <option value="€EUR">€EUR</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group row">
                  <label for="currency_rate" class="col-sm-6 font-weight-bold col-form-label">Currency Rate BDT: </label>
                  <div class="col-sm-6">
                    <input type="text" name="currency_rate" id="currency_rate" placeholder="Currency Rate BDT" onkeyup="currencyf(value)" value="{{ $currency_rate }}" class="form-control" autocomplete="off"  >
                  </div>
                </div>
            </div>

            <div class="col-md-4"></div>

          </div>


          <div class="app-title px-3 py-0  mb-0 row">
            <div class="col-md-12">
              <table class="table table-striped table-hover">
                <thead class="bg-primary">
                  <th class="align-middle" >Product</th>
                  <th class="align-middle" >Brand</th>
                  <th class="align-middle" >Qty</th>
                  <th class="align-middle" >Unit Price</th>                  
                  <th class=" foreign_section {{ $purchase_type == 'foreign'? '':'d-none' }} align-middle" >U.Price(BDT)</th>
                  <th class=" foreign_section {{ $purchase_type == 'foreign'? '':'d-none' }} align-middle" >U.Freight Cost</th>
                  <th class="align-middle" >Total Price</th>
                  <th class="align-middle" >Location</th>
                  <th class="align-middle" >Serial</th>
                </thead>
                <thead id="cart_result">
                  
                  @if(isset($cart))
                    @foreach($cart as $key=> $data)                    
                      <tr class="edit_row{{ $data['product_id'] }}" id="{{ $data['product_id'] }}"  >

                          <td onclick="edit_productf('{{ $data['product_id'] }}')" >
                            <input type="hidden" value="{{ $data['product_id'] }}" name="product_id[]">
                            @if ($data['category_name'] == 'Inverter')
                              {{ $data['category_name'] }}<br>                          
                            @else
                              {{ $data['sub_cat_name'] }}<br>
                            @endif

                            @if($data['name_type'] == 'Model')
                              Model: {{ $data['product_name'] }}
                            @elseif($data['name_type'] == 'Size')
                              Size: {{ $data['product_name'] }}
                            @elseif($data['name_type'] == 'Capacity')
                              Capacity: {{ $data['product_name'] }}
                            @elseif($data['sub_cat_name'] !=$data['product_name'])
                              {{ $data['product_name'] }}
                            @endif  
                          </td>
                          <td onclick="edit_productf('{{ $data['product_id'] }}')">
                               <input type="hidden" value="{{ $data['brand_id'] }}" name="brand_id[]" >
                               <input type="hidden" value="{{ $data['brand_name'] }}" name="brand_name[]" >
                            {{ $data['brand_name'] }}
                          </td>
                          <td onclick="edit_productf('{{ $data['product_id'] }}')" > 
                               <input type="hidden" value="{{ $data['qty'] }}" name="qty[]" >
                            {{ $data['qty'] }}
                          </td>
                          <td onclick="edit_productf('{{ $data['product_id'] }}')">
                               <input type="hidden" value="{{ $data['buy_price'] }}" name="buy_price[]" >
                            {{ $data['buy_price'] }}
                          </td>

                          @if($data['buy_price_bdt']>0)
                            <td onclick="edit_productf('{{ $data['product_id'] }}')" > 
                              <input type="hidden" value="{{ $data['buy_price_bdt'] }}" name="buy_price_bdt[]" >
                              {{ $data['buy_price_bdt'] }}
                            </td>

                            <td onclick="edit_productf('{{ $data['product_id'] }}')" > 
                              <input type="hidden" value="{{ $data['unit_freight_cost'] }}" name="unit_freight_cost[]" >
                              {{ $data['unit_freight_cost'] }}
                            </td>
                          @endif

                          <td onclick="edit_productf('{{ $data['product_id'] }}')" > 
                               <input type="hidden" value="{{ $data['line_total'] }}" class="purchase_amount" name="line_total[]" >
                            {{ $data['line_total'] }}
                          </td>
                          <td onclick="edit_productf('{{ $data['product_id'] }}')" > 
                               <input type="hidden" value="{{ $data['house_name'] }}" name="house_name[]" >
                               <input type="hidden" value="{{ $data['house_no'] }}" name="house_no[]" >
                               <input type="hidden" value="{{ $data['room_no'] }}" name="room_no[]" >
                               <input type="hidden" value="{{ $data['rack_no'] }}" name="rack_no[]" >
                            {{ $data['house_name'] }}
                           &nbsp;&nbsp;&nbsp; {{ $data['room_no'] }} &nbsp;&nbsp;&nbsp; {{ $data['rack_no'] }} 
                        </td>
                        <td>
                          <button type="button" class="btn btn-sm btn-primary" onclick="serial_showf(id)" id="{{$data['product_id']}}">SL</button>
                          <!-- product serial modal -->
                          <div class="modal fade" id="serial_show{{$data['product_id']}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial</h5>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>
                                <div class="modal-body col-8 offset-2"
                                  >
                                  @foreach($serial_cart as $skey=> $product)
                                      @if($product['product_id'] == $data['product_id'])
                                        <input type="text" value="{{ $product['product_sl'] }}" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                                        <input type="hidden" value="{{ $product['product_id'] }}" class="form-control" name="product_sl_id[]">
                                        
                                        <input type="hidden" value="{{ $product['qty_sl'] }}" name="qty_sl[]">                                        
                                      @endif
                                    @endforeach
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                      </tr>
                    @endforeach
                  
                  @else
                    <tr class="font-weight-bold text-center empty" >
                      <td colspan="7">Product Empty!!!</td>
                    </tr>
                  @endif
                </thead>
                <tr class="font-weight-bold" >
                  <td colspan="{{ $purchase_type == 'foreign'? 6:4 }}" class="text-right pr-1 for" >Total Amount:</td>
                  <td>
                    <input type="text" class="form-control total_amount" name="total_amount" value="{{ $line_total }}" id="total_amount" onClick="this.select();"  readonly="true" autocomplete="off" >
                  </td>
                </tr>

                <tr class="font-weight-bold" >
                  <td colspan="{{ $purchase_type == 'foreign'? 6:4 }}" class="text-right pr-1 for" >Paid Amount:</td>
                  <td>
                    <input type="text" name="paid_amount" id="paid_amount"  placeholder="paid amount" onClick="this.select();" class="form-control paid_amount" value="0" autocomplete="off" >
                  </td>
                </tr>

                <tr class="font-weight-bold" >
                  <td colspan="{{ $purchase_type == 'foreign'? 6:4 }}" class="text-right pr-1 for" >Due Amount:</td>
                  <td>
                    <input type="text" name="due_amount" id="due_amount"  placeholder="due amount" value="0" class="due_amount form-control" readonly="true" >
                  </td>
                </tr>

              </table>              
            </div>
          </div>


          <div class="float-right">
            <a href="{{ route('product.cart_reset') }}"  class="btn btn-sm btn-danger save_cancel">Cancel</a>
            <button type="submit" class="btn btn-sm btn-primary save_btn">Save</button>
          </div>

        </div>
      </form>
      {{-- new stock section end --}}


       {{-- product edit stock section --}}
      <div class="row mb-5">
        <form  action="{{ route('product.product_invoice_update') }}" method="post" id="invoice_update">
           @csrf
          <input type="hidden" name="edit_supplier" id="edit_supplier_rsult">
          <input type="hidden" name="edit_invoice" id="edit_invoice_result">
            <div class="col-md-12 edit_result_show">            
              @if(isset($edit_stock_cart))
                @foreach($edit_purchase_master as $keypm=>$datapm)
                  @php                  
                    $elot_no = $datapm['lot_no'];
                    $supplier_invoice = $datapm['supplier_invoice'];
                    $lc_no = $datapm['lc_no'];
                    $freight_cost = $datapm['fraight_cost'];
                    $cf_agent = $datapm['cf_agent'];                
                    $currency_rate_bdt = $datapm['currency_rate_bdt'];
                    $currency = $datapm['currency'];
                    $in_stock_date = $datapm['in_stock_date'];
                    $req_no = $datapm['req_no'];
                    $supplier_invoice_date = $datapm['supplier_invoice_date'];
                    $supplier_id = $datapm['supplier_id'];
                    $net_amount = $datapm['net_amount'];
                    $paid_amount = $datapm['paid_amount'];
                    $due_amount = $datapm['due_amount'];
                    $purchase_type = $datapm['purchase_type'];                    
                  @endphp

                  <input type="hidden" value="{{ $purchase_type }}" name="purchase_type" class="epurchase_type echeck_purchase_type" >
                  <div class="bg-white px-3 row {{ $edisplay }} edit_invoice ">
                    <div class="col-md-6 ">                      
                      <div class="form-group row">
                        <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Lot No: </label>
                        <div class="col-sm-8">
                          <input type="text" name="lot_no" id="lot_no" class="form-control" readonly="true" value="{{ $elot_no }}" required="true" autocomplete="off" >
                        </div>
                      </div>                      
                    </div>

                    <div class="col-md-6 ">
                      <div class="form-group row">
                        <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Select Supplier: </label>
                        <div class="col-sm-8">
                          <select name="supplier_id" id="supplier" class="form-control esupplier_id" required="true">
                          <option value="">Select Supplier</option>
                          @foreach($Suppliers as $key=>$data)
                            <option value="{{ $data->supplier_id }}" {{ ($supplier_id == $data->supplier_id)? 'selected':'' }} >{{ $data->company_name }} ({{ $data->address }})</option>
                          @endforeach
                        </select>
                        </div>
                      </div>
                    </div>
                  </div>
                    

                  <div class="col-md-12 ">
                    <div class="app-title px-3 py-1 mt-0  row ">
                      <div class="col-md-6 supplier">
                        <div class="form-group row">
                          <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Supplier Invoice/PI No: </label>
                          <div class="col-sm-8">
                            <input type="text" class="form-control esupplier_invoice" name="supplier_invoice" onClick="this.select();" id="supplier_invoice" value="{{ $supplier_invoice }}" required="true" placeholder="Enter supplier invoice no" autocomplete="off" >
                          </div>
                        </div>
                      </div>

                      <div class="col-md-6 ">
                        <div class="form-group row">
                          <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Supplier Invoice Date: </label>
                          <div class="col-sm-8">
                            <input type="text" name="supplier_invoice_date" id="invoice_date" required="true"  class="date form-control" value="{{ $supplier_invoice_date }}" placeholder="dd-mm-yyyy" autocomplete="off" >
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="app-title px-3 py-0 row ">
                      <div class="col-md-6 supplier">
                        <div class="form-group row">
                          <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Requisition No: </label>
                          <div class="col-sm-8">
                            <select name="requisition_no" class="form-control erequisition_no" id="requisition_no" >
                              <option value="">Select Requisition</option>
                              @foreach($requisition as $key=>$data)
                                <option value="{{ $data->req_no }}" {{ ($data->req_no == $req_no)? 'selected': '' }}>{{ $data->req_no }}; &nbsp;&nbsp; {{ $data->factory->company_name }}</option>
                              @endforeach
                            </select>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-6 supplier">
                        <div class="form-group row">
                          <label for="inputPassword" class="col-sm-4 font-weight-bold col-form-label">Stock In Date: </label>
                          <div class="col-sm-8">
                            <input type="text"  class="date form-control" name="stock_in_date" value="{{ $in_stock_date }}" placeholder="dd-mm-yyyy" required="true">
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="app-title px-3 py-0  row {{ $purchase_type == 'foreign'? '':'d-none' }}">
                      <div class="col-md-4">
                        <div class="form-group row">
                          <label for="elc_no" class="col-sm-4 font-weight-bold col-form-label">LC No: </label>
                          <div class="col-sm-8">
                            <input type="text" name="lc_no" id="elc_no" value="{{ $lc_no }}"  placeholder="LC No" class="form-control" autocomplete="off"  >
                          </div>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-group row">
                          <label for="efreight_cost" class="col-sm-4 font-weight-bold col-form-label">Freight Cost: </label>
                          <div class="col-sm-8">
                            <input type="text" name="freight_cost" value="{{ $freight_cost }}" id="efreight_cost"  placeholder="Freight Cost" class="form-control" autocomplete="off"  >
                          </div>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-group row">
                          <label for="ecf_agent" class="col-sm-4 font-weight-bold col-form-label">C & F Agent: </label>
                          <div class="col-sm-8">
                            <input type="text" name="cf_agent" value="{{ $cf_agent }}" id="ecf_agent"  placeholder="C & F agent name" class="form-control" autocomplete="off"  >
                          </div>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-group row">
                          <label for="ecurrency" class="col-sm-4 font-weight-bold col-form-label">Currency: </label>
                          <div class="col-sm-8">
                            <select name="currency" id="ecurrency" class="form-control">
                              <option value="">Select Currency</option>
                              <option value="$USD" {{ $currency == '$USD'? 'selected':'' }} >$USD</option>
                              <option value="₺TRY" {{ $currency == '₺TRY'? 'selected':'' }} >₺TRY</option>
                              <option value="¥CNY" {{ $currency == '¥CNY'? 'selected':'' }} >¥CNY</option>
                              <option value="£EGP" {{ $currency == '£EGP'? 'selected':'' }} >£EGP</option>
                              <option value="€EUR" {{ $currency == '€EUR'? 'selected':'' }} >€EUR</option>
                            </select>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-group row">
                            <label for="ecurrency_rate" class="col-sm-6 font-weight-bold col-form-label">Currency Rate BDT: </label>
                            <div class="col-sm-6">
                              <input type="text" name="currency_rate" id="ecurrency_rate" placeholder="Currency Rate BDT" onkeyup="currencyf(value)" value="{{ $currency_rate_bdt }}" class="form-control" autocomplete="off"  >
                            </div>
                          </div>
                      </div>

                      <div class="col-md-4"></div>

                    </div>
                  </div>
                @endforeach

                <div class="col-md-12">
                  <div class="app-title px-3 py-0  mb-0 row">
                    <div class="col-md-12">
                      <table class="table table-striped table-hover">
                        <thead class="bg-primary">
                          <th>Product</th>
                          <th>Brand</th>
                          <th>Qty</th>
                          <th>Unit Price</th>
                          @if($purchase_type == 'foreign')
                            <th>U.Price BDT</th>
                            <th>U.Freight Cost</th>
                          @endif
                          <th>Total Price</th>
                          <th>Location</th>
                          <th>Serial</th>
                        </thead>
                        <tbody id="edit_cart_result">
                          
                            @foreach($edit_stock_cart as $key=> $data)
                              {{-- {{ count($data) }} 'lll' {{ $data['product_id'] }}
                              <br>
                              <br>
                              <br>
                              <br> --}}
                              <tr class="edit_row{{ $data['product_id'] }}" id="{{ $data['product_id'] }}"  >

                                  <td onclick="edit_productf('{{ $data['product_id'] }}')" >

                                    <input type="hidden" value="{{ $data['product_id'] }}" name="product_id[]">
                                    @if ($data['category_name'] == 'Inverter')
                                      {{ $data['category_name'] }}<br>                          
                                    @else
                                      {{ $data['sub_cat_name'] }}<br>
                                    @endif

                                    @if($data['name_type'] == 'Model')
                                      Model: {{ $data['product_name'] }}
                                    @elseif($data['name_type'] == 'Size')
                                      Size: {{ $data['product_name'] }}
                                    @elseif($data['name_type'] == 'Capacity')
                                      Capacity: {{ $data['product_name'] }}
                                    @elseif($data['sub_cat_name'] !=$data['product_name'])
                                      {{ $data['product_name'] }}
                                    @endif  
                                  </td>
                                  <td onclick="edit_productf('{{ $data['product_id'] }}')">
                                       <input type="hidden" value="{{ $data['brand_id'] }}" name="brand_id[]" >
                                       <input type="hidden" value="{{ $data['brand_name'] }}" name="brand_name[]" >
                                    {{ $data['brand_name'] }}
                                  </td>
                                  <td onclick="edit_productf('{{ $data['product_id'] }}')" > 
                                       <input type="hidden" value="{{ $data['qty'] }}" name="qty[]" >
                                    {{ $data['qty'] }}
                                  </td>
                                  <td onclick="edit_productf('{{ $data['product_id'] }}')">
                                       <input type="hidden" value="{{ $data['buy_price'] }}" name="buy_price[]" >
                                    {{ $data['buy_price'] }}
                                  </td>

                                  @if($purchase_type == 'foreign')
                                    <td onclick="edit_productf('{{ $data['product_id'] }}')" > 
                                      <input type="hidden" value="{{ $data['buy_price_bdt'] }}" name="buy_price_bdt[]" >
                                      {{ $data['buy_price_bdt'] }}
                                    </td>

                                    <td onclick="edit_productf('{{ $data['product_id'] }}')" > 
                                      <input type="hidden" value="{{ $data['unit_freight_cost'] }}" name="unit_freight_cost[]" >
                                      {{ $data['unit_freight_cost'] }}
                                    </td>
                                  @endif
                                  <td onclick="edit_productf('{{ $data['product_id'] }}')" > 
                                       <input type="hidden" value="{{ $data['line_total'] }}" class="purchase_amount" name="line_total[]" >
                                    {{ $data['line_total'] }}
                                  </td>
                                  <td onclick="edit_productf('{{ $data['product_id'] }}')" > 
                                       <input type="hidden" value="{{ $data['house_name'] }}" name="house_name[]" >
                                       <input type="hidden" value="{{ $data['house_no'] }}" name="house_no[]" >
                                       <input type="hidden" value="{{ $data['room_no'] }}" name="room_no[]" >
                                       <input type="hidden" value="{{ $data['rack_no'] }}" name="rack_no[]" >
                                    {{ $data['house_name'] }}
                                   &nbsp;&nbsp;&nbsp; {{ $data['room_no'] }} &nbsp;&nbsp;&nbsp; {{ $data['rack_no'] }} 
                                </td>
                                <td>
                                  <button type="button" class="btn btn-sm btn-primary" onclick="serial_showf(id)" id="{{$data['product_id']}}">SL</button>
                                  <!-- product serial modal -->
                                  <div class="modal fade" id="serial_show{{$data['product_id']}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                      <div class="modal-content">
                                        <div class="modal-header">
                                          <h5 class="modal-title" id="exampleModalCenterTitle">Product Serial</h5>
                                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                          </button>
                                        </div>
                                        <div class="modal-body col-8 offset-2"
                                          >
                                          @foreach($eserial_cart as $skey=> $product)
                                              @if($product['product_id'] == $data['product_id'])
                                                <input type="text" value="{{ $product['product_sl'] }}" class="form-control mb-1" onClick="this.select();" name="product_sl[]" readonly="true">

                                                <input type="hidden" value="{{ $product['product_id'] }}" class="form-control" name="product_sl_id[]">
                                                
                                                <input type="hidden" value="{{ $product['qty_sl'] }}" name="qty_sl[]">
                                                
                                              @endif
                                            @endforeach
                                        </div>
                                        <div class="modal-footer">
                                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </td>
                              </tr>
                            @endforeach
                        </tbody>
                      </table>              
                    </div>
                  </div>

                  <div class="app-title px-3 py-1 mb-0 mt-1  row local_section">
                    <div class="col-md-4 ">
                      <div class="form-group row">
                        <label for="inputPassword" class="col-sm-6 font-weight-bold col-form-label">Total Amount: </label>
                        <div class="col-sm-6">
                          <input type="text" class="form-control etotal_amount" name="total_amount" value="{{ $net_amount }}" id="etotal_amount" onClick="this.select();"  readonly="true" autocomplete="off" >
                        </div>
                      </div>
                    </div>


                    <div class="col-md-4 ">
                      <div class="form-group row">
                        <label for="inputPassword" class="col-sm-6 font-weight-bold col-form-label">Paid Amount: </label>
                        <div class="col-sm-6">
                          <input type="text" name="paid_amount" id="epaid_amount"  placeholder="paid amount" onClick="this.select();" class="form-control epaid_amount" value="{{ $paid_amount }}" autocomplete="off" onkeyup="paid_amountef(value)" >
                        </div>
                      </div>
                    </div>

                    <div class="col-md-4 ">
                      <div class="form-group row">
                        <label for="inputPassword" class="col-sm-6 font-weight-bold col-form-label">Due Amount: </label>
                        <div class="col-sm-6">
                          <input type="text" name="due_amount" id="edue_amount"  placeholder="due amount" value="{{ $due_amount }}" class="edue_amount form-control" readonly="true" >
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="float-right">
                    <button type="submit" class="btn btn-primary  btn-sm mb-3 float-right update_btn" >Update</button> 
                    <button type="button" class="btn btn-danger  btn-sm mb-3 float-right mr-2 update_cancel" onclick="check_cancelf()"  >Cancel</button>          
                  </div> 
                </div>
              @endif
            </div>    
        </form> 
      </div>


      {{-- stock delete form section --}}
      <div class="row mb-5">
        <form  action="{{ route('product.product_invoice_delete') }}" method="post" id="invoice_delete">
           @csrf
           <input type="hidden" name="delete_supplier" id="delete_supplier_rsult">
           <input type="hidden" name="delete_invoice" id="delete_invoice_result">
            <div class="col-md-12  bg-white d-none delete_result_show">          
                
            </div>
        </form> 
      </div>




      
    

@endsection

@push('js')

  <script src="{{ asset('/js/bootstrap-datepicker.js') }}"></script>
  <script>
    $('.date').datepicker({ 
      format: 'dd-mm-yyyy'
    }); 

    var token = $('#token').val();
    
    jQuery(document).bind("keyup keydown", function(e){
      if(e.keyCode == 13){ 
        return false;
      }
    });


    /// product type on change fucntion
  $('#product_type').change(function(){
      $('.result_show').addClass('d-none');
      var id = $(this).val();

      $('.search_btn').addClass('d-none');
      $('#sub_category').addClass('d-none');
      $('#sub_category_empty').addClass('d-none');
      $('#brand').addClass('d-none');
      $('#brand_empty').addClass('d-none');
      $('.category_sec').addClass('d-none');
      $('.product_search').addClass('d-none');
      $('#search_product').val('');
      $('#add_product_result_show').html('');
      if (id != '') {
          
          $.ajax({
              type:'post',
              url:"{{ route('product.select_category') }}",
              data:{
                'type_id':id, '_token':token,
              },
              success:function(result){
                if (result == 0) {
                  $('#category').addClass('d-none');
                  $('#category_empty').removeClass('d-none');

                }else{
                  $('#category_empty').addClass('d-none');
                  $('#category').removeClass('d-none');
                  $('#category_result').html(result);
                }                
                
              }
            });
      }else{
        $('#category').addClass('d-none');
        $('#category_empty').addClass('d-none');
        
      }
      

    //alert(type);
  });



  
    ///category on change function
  $('#category_result').change(function(){
    $('.result_show').addClass('d-none');
    $('.product_search').addClass('d-none');
    $('#brand').addClass('d-none');
    $('#brand_empty').addClass('d-none');
    $('#search_product').val('');
    $('#add_product_result_show').html('');
    var category_id = $('#category_result').val();
    $('.search_btn').addClass('d-none');
    $('.category_sec').addClass('d-none');      
    if (category_id != null) {          
        $.ajax({
            type:'post',
            url:"{{ route('product.sub_category_select') }}",
            data:{
              'category_id':category_id, '_token':token,
            },
            success:function(result){

              //console.log(result);
             
              if (result == 0) {
                $('#sub_category').addClass('d-none');
                $('#sub_category_empty').removeClass('d-none');
              }else{
                $('#sub_category_empty').addClass('d-none');
                $('#sub_category').removeClass('d-none');
                $('#sub_cat_result').html(result);
              }
              
            }
          });
    }else{      
      $('#sub_category').addClass('d-none');
      $('#sub_category_empty').addClass('d-none');
    }
    var edit = $("input:radio[name=stock]:checked").val();
    if (edit == 'edit') {
      var stock_type = $('.echeck_purchase_type').val();
    }else{
      var stock_type = $('.check_purchase_type').val();      
    }
    if (stock_type == 'foreign') {
      $('.foreign_section').removeClass('d-none');
    }else{
      $('.foreign_section').addClass('d-none');
    }
  });


    /// subcategory on change function
  $('#sub_cat_result').change(function(){
    $('.result_show').addClass('d-none');
    var type_id = $('#product_type').val();
    var sub_cat_id = $('#sub_cat_result').val();
    var category_id = $('#category_result').val();
    $('.search_btn').addClass('d-none');
    if (sub_cat_id != null) {
        
        $.ajax({
            type:'post',
            url:"{{ route('product.brand_select') }}",
            data:{
              'type_id':type_id, 'category_id':category_id, 'sub_cat_id':sub_cat_id, '_token':token,
            },
            success:function(result){              
             
              if (result == 0) {
                $('#brand').addClass('d-none');
                $('#brand_empty').removeClass('d-none');
              }else{
                $('#brand_empty').addClass('d-none');
                $('#brand').removeClass('d-none');
                $('#brand_result').html(result);
              }
              
            }
          });
    }else{
      $('#brand').addClass('d-none');
      $('#brand_empty').addClass('d-none');
    }
  });



      //// brand on change function
  $('#brand_result').change(function(){    
    $('#add_product_result_show').html('');    
    $('.search_btn').addClass('d-none');
    $('.category_sec').addClass('d-none');
    $('.product_search').addClass('d-none');
    $('#search_product').val('');
    $('.result_show').addClass('d-none');
    var edit = $("input:radio[name=stock]:checked").val();
    var sub_cat_id = $('#sub_cat_result').val();
    if (edit == 'edit') {
      var stock_type = $('.echeck_purchase_type').val();
    }else{
      var stock_type = $('.check_purchase_type').val();      
    }
    

    if (sub_cat_id != null) {
      $('.category_sec').removeClass('d-none');
      var sub_category_id = $('#sub_cat_result').val();
      var brand_id = $('#brand_result').val();
      var check = $("input:radio[name=ss]:checked").val();
      if (check == 'all') {
        $('.product_search').addClass('d-none');
         $.ajax({
          type:'post',
          url:"{{ route('product.new_buyproduct_sear') }}",
          data:{
            'sub_category_id':sub_category_id,'brand_id':brand_id,'stock_in_type':stock_type, '_token':token,
          },
          success:function(result){
            $('#add_product_result_show').html(result);
            $('.result_show').removeClass('d-none');
            $('.enter_btn').removeClass('d-none');
            $('.edit_btn').addClass('d-none');
            $('.product_search').addClass('d-none');
            $('#search_product').val('');
            
            var sum = 0;
            $("input[class *= 'qty']").each(function() {
              var qty = $(this).val()              
              sum = Math.round(parseFloat(sum) + parseFloat(qty));
            });

            if (sum > 0) {
              $('.search_btn').removeClass('d-none').text('Update');
            }else{
              $('.search_btn').removeClass('d-none').text('Save');
            }
          }
      }); 
      }else{
        $('.product_search').removeClass('d-none');
      }   
    }else{        
      $('.category_sec').addClass('d-none');
    }
  });



    //all show chekbox function
  function all_showf() {
      //var brand = $('#brand_result').val();
    var sub_category_id = $('#sub_cat_result').val();
    var brand_id = $('#brand_result').val();
    $.ajax({
      type:'post',
      url:"{{ route('product.new_buyproduct_sear') }}",
      data:{
        'sub_category_id':sub_category_id, 'brand_id':brand_id, '_token':token,
      },
      success:function(result){ 
        $('#add_product_result_show').html(result);
        $('.result_show').removeClass('d-none');
        $('.enter_btn').removeClass('d-none');
        $('.edit_btn').addClass('d-none');
        $('.product_search').addClass('d-none');
        $('#search_product').val('');
        
        var sum = 0;
        $("input[class *= 'qty']").each(function() {
          var qty = $(this).val()              
          sum = Math.round(parseFloat(sum) + parseFloat(qty));
        });

        if (sum > 0) {
          $('.search_btn').removeClass('d-none').text('Update');
        }else{
          $('.search_btn').removeClass('d-none').text('Save');
        }

      }
    });     
  }





  /// buy price function
  function buy_qtyf(id) {
    var edit = $("input:radio[name=stock]:checked").val();     
    var qty = $('.buy_qty'+id).val();
    var price = $('.buy_price'+id).val();
    if (edit == 'edit') {
      var currency_rate = $('#ecurrency_rate').val();
      var stock_in_type = $('.echeck_purchase_type').val();
    }else{
      var stock_in_type = $('#stock_in_type').val();
      var currency_rate = $('#currency_rate').val();
    }
    
    var exp = /[A-Za-z]/;
    if(qty != ''){
      if (qty.match(exp)) {
        swal('Oops!!! You Enter Invalid Quentity.');
        $('.buy_qty'+id).val(0);
        $('.line_total'+id).val(0);        
      }else{
        if (price == '') {
          price = 0;
        }
        if (stock_in_type == 'foreign') {
          if (currency_rate == '' || currency_rate == 0) {
            $('.buy_qty'+id).val(0);
            $('.line_total'+id).val(0);
            swal('Currency rate is required!!!');
            return false;
          }else{
            var buy_price_bdt = parseFloat(price) * parseFloat(currency_rate);
          }
          $('.buy_price_bdt'+id).val(buy_price_bdt);
          var unit_freight_cost = $('.unit_freight_cost'+id).val();
          if (buy_price_bdt == '') {
            buy_price_bdt = 0;
          }
          if (unit_freight_cost == '') {
            unit_freight_cost = 0;
          }
          var line_total = (parseInt(qty) * (parseFloat(buy_price_bdt) + parseFloat(unit_freight_cost)));
        }else{
          var line_total = (parseInt(qty) * parseFloat(price));
        }          
        
        $('.line_total'+id).val(line_total);
        // if ($('#edit').is(':checked')) {
        //   var sum = 0;
        //   $("input[name *= 'line_total']").each(function() {
        //     var amount = $(this).val();
        //     sum += parseFloat(amount);
        //   });
        //   $('.total_amount').val(sum);
        //   $('.paid_amount').val(0);
        //   $('.due_amount').val(sum);
        // }
      }
    } 
  }


    /// buy price function
  function buy_pricef(id) {
    var edit = $("input:radio[name=stock]:checked").val();     
    var qty = $('.buy_qty'+id).val();
    var price = $('.buy_price'+id).val();
    if (edit == 'edit') {
      var currency_rate = $('#ecurrency_rate').val();
      var stock_in_type = $('.echeck_purchase_type').val();
    }else{
      var stock_in_type = $('#stock_in_type').val();
      var currency_rate = $('#currency_rate').val();
    }
    var exp = /[A-Za-z]/;
    if (price != '') {
      if (price.match(exp)) {
        swal('Oops!!! You Enter Invalid Price.');
        $('.buy_price'+id).val(0);
        $('#sell_price'+id).val(0);
        $('.line_total'+id).val(0);
      }else{
        if (price == '') {
          price = 0;
        }
        if (stock_in_type == 'foreign') {
          if (currency_rate == '' || currency_rate == 0) {
            $('.buy_qty'+id).val(0);
            $('.line_total'+id).val(0);
            swal('Currency rate is required!!!');
            return false;
          }else{
            var buy_price_bdt = parseFloat(price) * parseFloat(currency_rate);
          }
          $('.buy_price_bdt'+id).val(buy_price_bdt);
          var unit_freight_cost = $('.unit_freight_cost'+id).val();
          if (buy_price_bdt == '') {
            buy_price_bdt = 0;
          }
          if (unit_freight_cost == '') {
            unit_freight_cost = 0;
          }
          var line_total = (parseInt(qty) * (parseFloat(buy_price_bdt) + parseFloat(unit_freight_cost)));
        }else{
          var line_total = (parseInt(qty) * parseFloat(price));
        }  

        $('.line_total'+id).val(line_total);
      }
    }

  } 

      // unit freight cost function
  function unit_freight_costf(id) {
    var edit = $("input:radio[name=stock]:checked").val();
    var price = $('.buy_price'+id).val();
    var qty = $('.buy_qty'+id).val();
    if (edit == "edit") {
      var currency_rate = $('#ecurrency_rate').val();
      var stock_in_type = $('.echeck_purchase_type').val();
    }else{
      var stock_in_type = $('#stock_in_type').val();
      var currency_rate = $('#currency_rate').val();
    }    

    if (price == '') {
      price = 0;
    }
    if (stock_in_type == 'foreign') {
        if (currency_rate == '' || currency_rate == 0) {
          $('.buy_qty'+id).val(0);
          $('.line_total'+id).val(0);
          swal('Currency rate is required!!!');
          return false;
        }else{
          var buy_price_bdt = parseFloat(price) * parseFloat(currency_rate);
        }
        $('.buy_price_bdt'+id).val(buy_price_bdt);
        var unit_freight_cost = $('.unit_freight_cost'+id).val();
        if (buy_price_bdt == '') {
          buy_price_bdt = 0;
        }
        if (unit_freight_cost == '') {
          unit_freight_cost = 0;
        }
        var line_total = (parseInt(qty) * (parseFloat(buy_price_bdt) + parseFloat(unit_freight_cost)));
      }else{
        var line_total = (parseInt(qty) * parseFloat(price));
      }
      $('.line_total'+id).val(line_total);
      // if ($('#edit').is(':checked')) {
      //   var sum = 0;
      //   $("input[name *= 'line_total']").each(function() {
      //     var amount = $(this).val();
      //     sum += parseFloat(amount);
      //   });
      //   $('.total_amount').val(sum);
      //   $('.discount_amount').val('');
      //   $('.paid_amount').val('');
      //   $('.due_amount').val('');
      // }  
  }


  /// location modal show function
  function locationf(id) {    
    $('#location_modal'+id).modal('show');      
  }


  /// warehouse change function

  function house_nof(id) {
    var house_no = $('.house_no'+id).val();     
    $.ajax({
      type:'post',
      url:"{{ route('product.select_room') }}",
      data:{
        'house_no':house_no, '_token':token,
      },
      success:function(result){
        var rack = '<option value="">Select Rack</option>';
        $('.room_result'+id).removeClass('d-none');
        $('.room_no'+id).html(result);
        $('.rack_no'+id).html(rack);
      }
    });
  }


  /// warehouse change function

  function room_nof(id) {
    var room_no = $('.room_no'+id).val();
    var house_no = $('.house_no'+id).val();     
    $.ajax({
      type:'post',
      url:"{{ route('product.select_rack') }}",
      data:{
        'room_no':room_no,'house_no':house_no, '_token':token,
      },
      success:function(result){
        $('.rack_result'+id).removeClass('d-none');       
        if (result == 0) {
          var rack = '<option value="">Rack not found</option>';
          $('.rack_no'+id).html(rack);
        }else{
          $('.rack_no'+id).html(result);
        }            
      }
    });
  }


  /// location show function
  function locationshowf(id) {
    var house_no = $('.house_no'+id).val();
    var room_no = $('.room_no'+id).val();
    var rack_no = $('.rack_no'+id).val();
    var house_name = $('.lo_houseName'+house_no).val();
  
    $('.lo_houseNo'+id).text(house_name);
    $('.lo_roomNo'+id).text(room_no);
    $('.lo_rackNo'+id).text(rack_no);
    $('.loc_btn'+id).text('Edit Location');
  }





  //all show chekbox function
    function searchf() {
      //console.log('he')
      $('#add_product_result_show').html('');
      $('.result_show').addClass('d-none');
      $('.product_search').removeClass('d-none');
    }

    

    /// add cart function
    function add_cartf() {
      var data = $('#product_select').serialize();
      var edit = $("input:radio[name=stock]:checked").val(); 
      var error = '';
      var sum = 0;
      var html = '<div class="error"></div>';
      var result = '';
      $("input[class *= 'product_id']").each(function() {
        var id = $(this).val();
        var qty = $('.buy_qty'+id).val();
        var product_name = $('.product_name'+id).val();
        
        sum += parseInt(qty) ;
        if (parseInt(qty) > 0) { 
           
          var price = $('.buy_price'+id).val();
          var house_no = $('.house_no'+id).val();
          var room_no = $('.room_no'+id).val();          

          if (price == '' || price == 0) {
            error = "error";
            $('.buy_price'+id).css('border','1px solid red');
            var txt = 'Fill up '+product_name+' '+'Purchase price'; 
             result +='\n'+txt;                  
          }

          if (house_no == '' || room_no == '') {
            error = "error";
            $('.loc_btn'+id).css('border','1px solid red');
            var txt = 'Select '+product_name+' '+'Location'; 
             result +='\n'+txt;  
          }
          //var product_slcheck = 'product_slcheck'+id;

          if ($('.serial_none'+id).is(':checked')) {

          }else{
            var input = "input[class *='product_slcheck"+id+"']";
            $(input).each(function(){
              var sl = $(this).val();
              if (sl == 'S0') {
                var txt = 'Fill Up '+product_name+' '+'Serial No'; 
                result +='\n'+txt;
                $('.product_sl'+id).css('border','1px solid red');
                return false;
              }
            });

          }       

        }
      });
        
      if (sum == 0) {
        swal("Oops!!! You don't select any product.");
      }else if(error == 'error'){
        swal(result);
      }else{          
        $.ajax({
          type:'post',
          url:"{{ route('product.product_add_cart') }}",
          data:data,
          success:function(result){
            if (edit == 'edit') {
              $('.result_show').addClass('d-none');
              $('#edit_cart_result').append(result);
              $('#add_product_result_show').html('');
              var sum = 0;
              $("input[class *= 'purchase_amount']").each(function() {
                var amount = $(this).val();
                sum += parseFloat(amount);
              });
              $('.etotal_amount').val(sum);
              $('.epaid_amount').val(0);
              $('.edue_amount').val(sum);
              $('.empty').addClass('d-none');
            }else{
              $('.result_show').addClass('d-none');
              $('.cart').removeClass('d-none');
              $('#cart_result').append(result);
              $('#add_product_result_show').html('');
              var sum = 0;
              $("input[class *= 'purchase_amount']").each(function() {
                var amount = $(this).val();
                sum += parseFloat(amount);
              });
              $('.total_amount').val(sum);
              $('.paid_amount').val(0);
              $('.due_amount').val(sum);
            }
            $('.category_sec').addClass('d-none');
            $('#sub_category').addClass('d-none');
            $('#brand').addClass('d-none');
            $('#category').addClass('d-none');              
            $('#product_type').val(''); 
            $('.empty').addClass('d-none');             
          }

        });

      } 

    }



    /// select product edit function
    function edit_productf(id) {
      var edit = $('#edit_sr').val();
      var check = $("input:radio[name=stock]:checked").val();
      if (check == 'edit') {
        var purchase_type = $('.echeck_purchase_type').val();
        $('.purchase_type').val(purchase_type);
        $('.foreign_section ').removeClass('d-none');
      }else{
        var purchase_type = $('.check_purchase_type').val();
      }      
      
      $.ajax({
        type:'post',
        url:"{{ route('product.edit_product') }}",
        data:{
          'cart_id':id,'edit':edit, 'purchase_type':purchase_type, '_token':token,
        },
        success:function(result){
          $('#add_product_result_show').html(result);
          $('.result_show').removeClass('d-none');
          $('.enter_btn').addClass('d-none');          
          $('.edit_btn').removeClass('d-none');
          $('#cart_update').val(id);
        }
      });
    }

    ///cart update function
    function cart_updatef() {
       var data = $('#product_select').serialize();
        var error = '';
        $("input[class *= 'check_product']").each(function() {
        if (this.checked) {
          var id = $(this).val();
          var qty = $('.buy_qty'+id).val();
          var price = $('.buy_price'+id).val();
          var product_sl = $('#product_sl'+id).val();
          var house_no = $('.house_no'+id).val();
          var room_no = $('.room_no'+id).val();
          
          if (qty == '' || qty == 0) {
            error = "error";
            $('.buy_qty'+id).css('border','1px solid red');
          } 

          if (price == '' || price == 0) {
            error = "error";
            $('.buy_price'+id).css('border','1px solid red');
          }

          if (product_sl == '' ) {
            error = "error";
            $('#product_sl'+id).css('border','1px solid red');
          }

          if (house_no == '' || room_no == '') {
            error = "error";
            $('.loc_btn'+id).css('border','1px solid red');
          }

        }
      });

      if (error == 'error') {
        alert('Oops!!! Something is wrong!');
      }else{
        $.ajax({
          type:'post',
          url:"{{ route('product.product_update_cart') }}",
          data:data,
          success:function(result){
            var id = $('#cart_update').val();
            if (result == 0) {
              $('.edit_row'+id).remove();            
              var sum = 0;
              $("input[class *= 'purchase_amount']").each(function() {
                var amount = $(this).val();
                sum += parseFloat(amount);
              });
              $('.total_amount').val(sum);
              $('.paid_amount').val(0);
              $('.due_amount').val(sum);
              $('.etotal_amount').val(sum);
              $('.epaid_amount').val(0);
              $('.edue_amount').val(sum);
              $('.result_show').addClass('d-none');
              $('#add_product_result_show').html('');
            }else{
              $('.edit_row'+id).html(result);            
              var sum = 0;
              $("input[class *= 'purchase_amount']").each(function() {
                var amount = $(this).val();
                sum += parseFloat(amount);
              });
              $('.total_amount').val(sum);
              $('.paid_amount').val(0);
              $('.due_amount').val(sum);
              $('.etotal_amount').val(sum);
              $('.epaid_amount').val(0);
              $('.edue_amount').val(sum);
              $('.result_show').addClass('d-none');
              $('#add_product_result_show').html('');
            }           
            
          }
        });
      }
    }


    /// product search function
    function search_productf() {     
      var product = $('#search_product').val();
      var sub_cat_id = $('#sub_cat_result').val();
      var brand_id = $('#brand_result').val();
      if (product == '') {
        $('#add_product_result_show').html('');
        $('.result_show').addClass('d-none');
        $('.enter_btn').addClass('d-none');          
      }else{
        $.ajax({
          type:'post',
          url:"{{ route('product.new_product_search') }}",
          data:{
            'product':product, 'brand_id':brand_id,'sub_cat_id':sub_cat_id, '_token':token,
          },
          success:function(result){
            $('#add_product_result_show').html(result);
            $('.result_show').removeClass('d-none');
            $('.enter_btn').removeClass('d-none');
            $('.edit_btn').addClass('d-none');
          }
        });
      }
    }


    /// edit stock function
    function edit_stockf() {
      $('.category_sec').addClass('d-none');
      $('.new_stock_section').addClass('d-none');
      $('.edit_stock_section').removeClass('d-none');
      $('.result_show').addClass('d-none');
      $('#category').addClass('d-none');
      $('#sub_category').addClass('d-none');
      $('#category_empty').addClass('d-none');
      $('#sub_category_empty').addClass('d-none');
      $('#brand').addClass('d-none');
      $('#brand_empty').addClass('d-none');
      $('#product_type').val('');
      $('#delete_supplier').val('');
      $('#delete_invoice').val('');
      $('.delete_stock_section').addClass('d-none');
      $('.delete_invoicee').addClass('d-none');
      $('.delete_result_show').addClass('d-none');
      $('.delete_result_show').html('');
      $('.cart').addClass('d-none');
      $('#cart_result').html('');
      $.ajax({
        type:'post',
        url:"{{ route('product.clear_all') }}",
        data:{
          '_token':token,
        },
        success:function(result){
        }
      });
    }

        /// edit stock function
    function delete_stockf() {
      $('.category_sec').addClass('d-none');
      $('.new_stock_section').addClass('d-none');
      $('.edit_stock_section').removeClass('d-none');
      $('.result_show').addClass('d-none');
      $('#category').addClass('d-none');
      $('#sub_category').addClass('d-none');
      $('#category_empty').addClass('d-none');
      $('#sub_category_empty').addClass('d-none');
      $('#brand').addClass('d-none');
      $('#brand_empty').addClass('d-none');
      $('.invoicee').addClass('d-none');
      $('#product_type').val('');
      $('#edit_supplier').val('');
      $('#edit_invoice').val('');
      $('.delete_stock_section').removeClass('d-none');
      $('.edit_stock_section').addClass('d-none');
      $('.edit_result_show').addClass('d-none');
      $('.edit_result_show').html('');
      $('.cart').addClass('d-none');
      $('#cart_result').html('');
      $.ajax({
        type:'post',
        url:"{{ route('product.clear_all') }}",
        data:{
          '_token':token,
        },
        success:function(result){
        }
      });
    }


    /// edit stock function
    function new_stockf() { 
      $('#purchase_submit').removeClass('d-none');
      $('.cart').removeClass('d-none');
      $('.new_stock_section').removeClass('d-none');
      $('.edit_stock_section').addClass('d-none');
      $('.delete_stock_section').addClass('d-none');
      $('.edit_result_show').addClass('d-none').html('');
      $('.delete_result_show').html('');
      $('#edit_supplier').val('');
      $('.invoicee').addClass('d-none');
      $('#edit_sr').val('');
    }



      //// clear function
    function clearf() {
      $.ajax({
        type:'post',
        url:"{{ route('product.clear_all') }}",
        data:{
          '_token':token,
        },
        success:function(result){
          $('.category_sec').addClass('d-none');
          $('.new_stock_section').addClass('d-none');
          $('.edit_stock_section').removeClass('d-none');
          $('.result_show').addClass('d-none');
          $('#category').addClass('d-none');
          $('#sub_category').addClass('d-none');
          $('#category_empty').addClass('d-none');
          $('#sub_category_empty').addClass('d-none');
          $('#brand').addClass('d-none');
          $('#brand_empty').addClass('d-none');
          $('.invoicee').addClass('d-none');
          $('#product_type').val('');
          $('#edit_supplier').val('');
          $('#edit_invoice').val('');
          $('.delete_stock_section').addClass('d-none');
          $('.edit_stock_section').addClass('d-none');
          $('.edit_result_show').addClass('d-none');
          $('.edit_result_show').html('');
          $('.delete_result_show').addClass('d-none');
          $('.delete_result_show').html('');
          $('.cart').addClass('d-none');
          $('#cart_result').html('');
          $('.edit_invoice').html('');
        }
      });
    }

      ///edit supplier on change function
    $('#edit_supplier').change(function(){
      var supplier_id = $(this).val();
      $('#edit_supplier_rsult').val(supplier_id);
      $.ajax({
        type:'post',
        url:"{{ route('product.invoice_search') }}",
        data:{
          'supplier_id':supplier_id, '_token':token,
        },
        success:function(result){
          $('.invoicee').removeClass('d-none');
          if (result == 0) {
            var html = '<h6 class="font-weight-bold text-center"> Invoice Not Found???</h6>'
            $('.edit_invoice_empty').html(html);
            $('.edit_invoice_result').addClass('d-none');
          }else{
            $('.edit_invoice_result').removeClass('d-none');
            $('.edit_invoice_empty').html('');
            $('#edit_invoice').html(result);
          }
        }
      });
    });


      ///delete supplier on change function
    $('#delete_supplier').change(function(){
      var supplier_id = $(this).val();
      $('#delete_supplier_rsult').val(supplier_id);
      $.ajax({
        type:'post',
        url:"{{ route('product.invoice_search') }}",
        data:{
          'supplier_id':supplier_id, '_token':token,
        },
        success:function(result){
          $('.delete_invoicee').removeClass('d-none');
          if (result == 0) {
            var html = '<h6 class="font-weight-bold text-center"> Lot no Not Found???</h6>'
            $('.delete_invoice_empty').html(html);
            $('.delete_invoice_result').addClass('d-none');
          }else{
            $('.delete_invoice_result').removeClass('d-none');
            $('.delete_invoice_empty').html('');
            $('#delete_invoice').html(result);
          }
        }
      });
    });


    /// invoice change function
    function edit_invoicef() {
      var invoice = $('#edit_invoice').val();
      var supplier_id = $('#edit_supplier').val();
      var type = 'edit';
      $('#edit_invoice_result').val(invoice);
      if (invoice == '') {
        $('#edit_sr').val('');
      }else{        
        $.ajax({
          type:'post',
          url:"{{ route('product.invocie_product_search') }}",
          data:{
            'invoice':invoice,'type':type, 'supplier_id':supplier_id, '_token':token,
          },
          success:function(result){
            $('.edit_result_show').removeClass('d-none');
            $('.edit_result_show').html(result);
            $('.new_stock_section').removeClass('d-none');
            $('#edit_sr').val('edit');
            $('.date').datepicker({ 
              format: 'dd-mm-yyyy'
            });
          }
        }); 
      }
    }


    /// invoice change function
    function delete_invoicef() {
      var invoice = $('#delete_invoice').val();
      var supplier_id = $('#delete_supplier').val();
      var type = 'delete';
      $('#delete_invoice_result').val(invoice);
      if (invoice == '') {
        
      }else{
        
        $.ajax({
          type:'post',
          url:"{{ route('product.invocie_product_search') }}",
          data:{
            'invoice':invoice,'type':type, 'supplier_id':supplier_id, '_token':token,
          },
          success:function(result){
            $('.delete_result_show').removeClass('d-none');
            $('.delete_result_show').html(result);
          }
        });
        
        
      }
    }



       /// new product qty after prodduct sl function
      function product_slf(id)
      {  
        var formType = $("input:radio[name=stock]:checked").val();
        var product_unit = $('.product_unit'+id).val();
        var qty = $('.buy_qty'+id).val(); 
        if (formType == 'new') {
          var lot_no = $('#lot_no').val();
        }else{
          var lot_no = $('#elot_no').val();
        }
        var serialInput = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="S0"  autocomplete="off"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" ><input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >';        
        var noSerial = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="'+lot_no+'-'+id+'-1"  autocomplete="off" readonly="true"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" readonly="true" ><input type="hidden" class="form-control" name="qty_sl[]" value="'+qty+'"  readonly="true" >'; 
        if (parseInt(qty) > 0) {
          if (product_unit == 'piece' || product_unit == 'set') {
            if ($('.serial_none'+id).is(':checked')) {
              $('#modal_sl'+id).html('');
              var check = $('.product_slcheck'+id).length;
              if (check == null) {
                check = 0;
              }
              if (parseInt(qty) > 0) {                
                var length = parseInt(qty)-parseInt(check);
                for (var i = length; i > 0; i--) {
                  var lotSerial = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="'+lot_no+'-'+id+'-'+i+'"  autocomplete="off" readonly="true"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" readonly="true" ><input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >';
                  $('#modal_sl'+id).append(lotSerial);
                }                              
              }
            }else{
              var check = $('.product_slcheck'+id).length;
              if (check == null) {
                check = 0;
              }
              if (parseInt(qty) > 0) {
                if (parseInt(qty)> parseInt(check)) {
                  var length = parseInt(qty)-parseInt(check);
                  for (var i = length; i > 0; i--) {
                    $('#modal_sl'+id).append(serialInput);
                  }
                }else if(parseInt(check) > parseInt(qty)){
                  $('#modal_sl'+id).html('');
                  var length = parseInt(qty);
                  for (var i = length; i > 0; i--) {
                    $('#modal_sl'+id).append(serialInput);
                  }
                }else{

                }               
              }
            }
          }else{            
            $('#modal_sl'+id).html(noSerial);            
          }
            
          $('#serial_modal'+id).modal('show');
        }
      }


      /// serial none function
      function serial_nonef(id) 
      {
        $('#modal_sl'+id).html('');
        var formType = $("input:radio[name=stock]:checked").val();
        var product_unit = $('.product_unit'+id).val();
        var qty = $('.buy_qty'+id).val(); 
        if (formType == 'new') {
          var lot_no = $('#lot_no').val();
        }else{
          var lot_no = $('#elot_no').val();
        }
        var serialInput = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="S0"  autocomplete="off"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" ><input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >';
        var noSerial = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="'+lot_no+'-'+id+'-1"  autocomplete="off" readonly="true"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" readonly="true" ><input type="hidden" class="form-control" name="qty_sl[]" value="'+qty+'"  readonly="true" >'; 
        if (product_unit == 'piece' || product_unit == 'set') {
          if ($('.serial_none'+id).is(':checked')) {
            var check = $('.product_slcheck'+id).length;
            if (check == null) {
              check = 0;
            }
            if (parseInt(qty) > 0) {              
              var length = parseInt(qty)-parseInt(check);
              for (var i = length; i > 0; i--) {
                var lotSerial = '<input type="text" class="form-control mb-1 product_slcheck'+id+'" onClick="this.select();" name="product_sl[]" value="'+lot_no+'-'+id+'-'+i+'"  autocomplete="off" readonly="true"><input type="hidden" class="form-control mb-1 product_sl_id'+id+'" name="product_sl_id[]" value="'+id+'"  autocomplete="off" readonly="true" ><input type="hidden" class="form-control" name="qty_sl[]" value="1"  readonly="true" >';
                $('#modal_sl'+id).append(lotSerial);
              }                             
            }
          }else{          
            var check = $('.product_slcheck'+id).length;
            $('.product_slcheck'+id).removeAttr("readonly");
            if (check == null) {
              check = 0;
            }
            if (parseInt(qty)> parseInt(check)) {
              var length = parseInt(qty)-parseInt(check);
              for (var i = length; i > 0; i--) {
                $('#modal_sl'+id).append(serialInput);
              }
            }else if(parseInt(check) > parseInt(qty)){
              var length = parseInt(qty);
              for (var i = length; i > 0; i--) {
                $('#modal_sl'+id).append(serialInput);
              }
            }else{

            }
          }
        }else{
          $('#modal_sl'+id).html(noSerial); 
        }       
        
      }

    /// paid amount function
    $('.paid_amount').keyup(function(){
      var paid_amount = $(this).val();
      var total_amount = $('.total_amount').val();
      var exp = /[A-Za-z]/;
      if (paid_amount.match(exp)) {
        swal('Oops!!! You Enter Invalid data');
        $(this).val('');
        $('.due_amount').val('');
      }else{

        if (paid_amount == '') {
          paid_amount = 0;
        }
        if (parseFloat(paid_amount) > parseFloat(total_amount)) {
          swal('Oops!!! Your paid amount is grather than total amount.');
          $(this).val('');
          $('.due_amount').val('');
        }else{
          var due_amount = (parseFloat(total_amount) - parseFloat(paid_amount));
          $('.due_amount').val(due_amount);
        }
      }    
      
    });

        /// paid amount function
    function paid_amountef(paid_amount) {
      var total_amount = $('#etotal_amount').val();
      var exp = /[A-Za-z]/;
     console.log(paid_amount);
      if (paid_amount.match(exp)) {
        swal('Oops!!! You Enter Invalid data');
        $('#epaid_amount').val(0);
        $('#edue_amount').val(0);
      }else{
        if (paid_amount == '') {
          paid_amount = 0;
        }

        if (parseFloat(paid_amount) > parseFloat(total_amount)) {
          swal('Oops!!! Your paid amount is grather than total amount.');
          $('#epaid_amount').val(0);
          $('#edue_amount').val(total_amount);
        }else{
          var due_amount = (parseFloat(total_amount) - parseFloat(paid_amount));
          $('#edue_amount').val(due_amount);
        }
        
      }    
      
    }


    /// cart product serail shwo function
    function serial_showf(id) {
      $('#serial_show'+id).modal('show');
    }

    /// product update cancel function
    function cancel_updatef() {
      $('.result_show').addClass('d-none');
      $('#add_product_result_show').html('');
    }


    /// form submit validation
    $('#purchase_submit').submit(function(){
      var purchase_type = $('.check_purchase_type').val();
      var total_amount = $('.total_amount').val();
      var discount = $('.discount_amount').val();
      var paid_amount = $('.paid_amount').val();
      var due_amount = $('.due_amount').val();
      var supplier_invoice = $('#supplier_invoice').val();
      var error = '';
      var result = '';      
      if (parseFloat(total_amount) != (parseFloat(paid_amount) + parseFloat(due_amount))) {
        if (paid_amount == '') {
          error = 'error';
          var txt = 'Oops!! Invalid amount';
          result +='\n'+txt;
        }
      }
      if (supplier_invoice == '') {
        error = 'error';
        var txt = 'Supplier invoice no is required!!!';
        result +='\n'+txt;
      }

      if (purchase_type == 'foreign'){
        var lc_no = $('#lc_no').val();
        var freight_cost = $('#freight_cost').val();
        var cf_agent = $('#cf_agent').val();
        var currency = $('#currency').val();
        var currency_rate = $('#currency_rate').val();
        var supplier_id = $('#supplier').val();
        if (lc_no == '') {
          error = 'error';
          var txt = 'LC no is required!!!';
          result +='\n'+txt;
        }

        if (supplier_id == '') {
          error = 'error';
          var txt = 'Supplier is required!!!';
          result +='\n'+txt;
        }

        if (freight_cost == '') {
          error = 'error';
          var txt = 'Freight cost is required!!!';
          result +='\n'+txt;
        }

        if (cf_agent == '') {
          error = 'error';
          var txt = 'C & F agent name is required!!!';
          result +='\n'+txt;
        }

        if (currency == '') {
          error = 'error';
          var txt = 'Currency is required!!!';
          result +='\n'+txt;
        }

        if (currency_rate == '') {
          error = 'error';
          var txt = 'Currency rate is required!!!';
          result +='\n'+txt;
        }

        if (error == 'error') {
          swal(result);
          return false;
        }else{
          $('.save_btn').attr('disabled','disabled');
          $('.save_cancel').attr('disabled','disabled');
          return true;
        }
      }else if(purchase_type == 'local' || purchase_type == 'warranty_stock'){
        var supplier_id = $('#supplier').val();
        if (supplier_id == '') {
          error = 'error';
          var txt = 'Supplier is required!!!';
          result +='\n'+txt;
        }

        if (error == 'error') {
          swal(result);
          return false;
        }else{
          $('.save_btn').attr('disabled','disabled');
          $('.save_cancel').attr('disabled','disabled');
          return true;
        }

      }else{
        var customer_id = $('#customer').val();
        if (customer_id == '') {
          error = 'error';
          var txt = 'Factory is required!!!';
          result +='\n'+txt;
        }

        if (error == 'error') {
          swal(result);
          return false;
        }else{    
          $('.save_btn').attr('disabled','disabled');
          $('.save_cancel').attr('disabled','disabled');     
          return true;
        }
      }


    });


        /// form update validation
    $('#invoice_update').submit(function(){
      var purchase_type = $("input:radio[name=epurchase_type]:checked").val();
      var total_amount = $('.etotal_amount').val();
      var discount = $('.ediscount_amount').val();
      var paid_amount = $('.epaid_amount').val();
      var due_amount = $('.edue_amount').val();
      var supplier_invoice = $('.esupplier_invoice').val();
      var supplier_id = $('.esupplier_id').val();
      var error = '';
      var result = '';

      if (parseFloat(total_amount) != (parseFloat(paid_amount) + parseFloat(due_amount))) {
        if (paid_amount == '') {
          error = 'error';
          var txt = 'Oops!! Invalid amount';
          result +='\n'+txt;
        }
      }

      if (supplier_invoice == '') {
        error = 'error';
        var txt = 'Enter supplier invoice';
        result +='\n'+txt;
      }

      if (supplier_id == '') {
        error = 'error';
        var txt = 'Select supplier';
        result +='\n'+txt;
      }

      if (purchase_type == 'foreign'){
        var lc_no = $('#elc_no').val();
        var freight_cost = $('#efreight_cost').val();
        var cf_agent = $('#ecf_agent').val();
        var currency = $('#ecurrency').val();
        var currency_rate = $('#ecurrency_rate').val();
        if (lc_no == '') {
          error = 'error';
          var txt = 'Enter LC no';
          result +='\n'+txt;
        }

        if (freight_cost == '') {
          error = 'error';
          var txt = 'Enter freight cost';
          result +='\n'+txt;
        }

        if (cf_agent == '') {
          error = 'error';
          var txt = 'Enter cf agent name';
          result +='\n'+txt;
        }

        if (currency == '') {
          error = 'error';
          var txt = 'Select Currency';
          result +='\n'+txt;
        }

        if (currency_rate == '') {
          error = 'error';
          var txt = 'Enter currency rate';
          result +='\n'+txt;
        }

        if (error == 'error') {
          swal(result);
          return false;
        }else{
          $('.update_btn').attr('disabled','disabled');
          $('.update_cancel').attr('disabled','disabled');
          return true;
        }

      }else{
        if (error == 'error') {
          swal(result);
          return false;
        }else{
          $('.update_btn').attr('disabled','disabled');
          $('.update_cancel').attr('disabled','disabled');
          return true;
        }
      }
      
    });

            /// form delete validation
    $('#invoice_delete').submit(function(){      
      
      $('.delete_btn').attr('disabled','disabled');
      $('.delete_cancel').attr('disabled','disabled');
        
    });


    /// cancel check function
    function check_cancelf() {     
      $('.edit_result_show').addClass('d-none');
      $('.edit_result_show').html('');
      $('#edit_supplier').val('');
      $('.invoicee').addClass('d-none');
    }


    // currency function
    function currencyf(currency) {
      var exp = /[A-Za-z_\-!@#\$%\^&\*\(\)\<\>\?\/\\\{\}\-\+\,\`\|\"\;\:\=\'\ \~\[\]\-]+$/;
      var edit = $("input:radio[name=stock]:checked").val(); 
      if (currency.match(exp)) {
        swal('Oops!!! Invalid currency rate.');
        if (edit == 'edit') {
          $("#currency_rate").val('');
        }else{
          $("#ecurrency_rate").val('');
        }
        $('.currency_rate').val(0);
      }
    }


      // purchase type function
    function purchase_typef(type) {
      var edit = $("input:radio[name=stock]:checked").val();      
      if (type == 'foreign') {
        $('.purchase_type').val(type);
        $('.foreign_section').removeClass('d-none');
        $('.factory_show').addClass('d-none');
        $('.supplier_show').removeClass('d-none');
        $('#customer').val('');
        $('.for').attr("colspan","6");
      }else if(type == 'local' || type == 'warranty_stock'){
        $('.purchase_type').val(type);
        $('.foreign_section').addClass('d-none');
        $('.supplier_show').removeClass('d-none');
        $('.factory_show').addClass('d-none');
        $('#customer').val('');
        $('.for').attr("colspan","4");
      }else if(type == 'repair_stock' || type == 'damage_stock'){
        $('.purchase_type').val(type);
        $('.supplier_show').addClass('d-none');
        $('.factory_show').removeClass('d-none');
        $('#supplier').val('');
        $('.foreign_section').addClass('d-none');
        $('.for').attr("colspan","4");
      }else{
        $('.purchase_type').val(type);
        $('.foreign_section').addClass('d-none');
        $('.supplier_show').removeClass('d-none');
        $('.factory_show').addClass('d-none');
        $('#customer').val('');
        $('.for').attr("colspan","4");
      }
      if (edit == 'edit') {
        $('.epurchase_type').val(type);
        $('.purchase_type').val(type);
      }else{
        $('.purchase_type').val(type);
        $('.check_purchase_type').val(type);
      }
    }
   


  </script>

@endpush