@extends('layouts.master')

@section('title','Edit Products')

@push('css')

@endpush

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-product-hunt"></i> Edit Product</h1>
      <p>Edit Product</p>
    </div>
    <ul class="app-breadcrumb breadcrumb side">
      <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="fa fa-home fa-lg"></i></a></li>
      <li class="breadcrumb-item"><a href="{{ route('product.all') }}">Products</a></li>
      <li class="breadcrumb-item active">Edit Product</li>
    </ul>
  </div>
@endsection

@section('content')
  <input type="hidden" name="" id="token" value="{{ @csrf_token() }}">
  <div class="row content-background  py-2">
    <form action="{{ route('product.update') }}" id="proInsertForm" class="col-md-12" method="POST"  enctype="multipart/form-data" >
      {{ csrf_field() }}
      <div class="row">
        <div class="col-md-3 px-1">
          <div class="form-group">
            <label for="product_type" class="font-weight-bold mb-0">Product Type : </label>
            <select name="type_id" id="product_type" class="form-control" required="true" >
              <option value="">Select Product Type  </option>                          
               @foreach($product_type as $type)
                  <option value="{{ $type->type_id }}" {{ $type->type_id == $product->type_id ? 'selected' : '' }} >{{ $type->type_name }}</option>            
               @endforeach
            </select>
              @foreach($product_type as $type)
                <input type="hidden" value="{{ $type->type_name }}" id="typeName{{ $type->type_id }}">       
              @endforeach

              @foreach($errors->get('type_id') as $massage) 
                <span id="laraval" class="bg-info">{{$massage}}</span> 
              @endforeach
          </div>
        </div>

        <div class="col-md-3 px-1">
          <div class="form-group " id="category">
            <label for="category_result" class="font-weight-bold mb-0">Category : </label>
              <select name="category_id" id="category_result" class="form-control" required="true" >
                <option value="">Select Product Category  </option>                          
                   @foreach($categories as $cat)
                      <option value="{{ $cat->category_id }}" {{ $cat->category_id == $product->category_id ? 'selected' : '' }} >{{ $cat->category_name }}</option>        
                   @endforeach
                <!-- Dynamic Dropdown Code -->
              </select>
              @foreach($errors->get('category_id') as $massage) 
                <span id="laraval" class="bg-info">{{$massage}}</span> 
            @endforeach
          </div>

              {{-- empty category --}}
          <div class="form-group d-none" id="category_empty">
            <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Category not found. </label>
            <br>
              <a href="{{ route('product.category') }}" class="btn btn-sm btn-primary">Create Category</a>
          </div>  

              {{-- empty category --}}
        </div>
        <div class="col-md-3 px-1">
          <div class="form-group  " id="sub_category">
            <label for="sub_cat_result" class="font-weight-bold mb-0">Sub Category : </label>
              <select name="sub_cat_id" id="sub_cat_result" class="form-control" required="true" >
                  <option value="">Select Product Sub Category  </option>                          
                   @foreach($sub_categories as $category)
                      <option value="{{ $category->sub_cat_id }}" {{ $category->sub_cat_id == $product->sub_cat_id ? 'selected' : '' }} >{{ $category->sub_cat_name }}</option>                                  
                   @endforeach
              </select>
              @foreach($errors->get('sub_cat_id') as $massage) 
                <span id="laraval" class="bg-info">{{$massage}}</span> 
            @endforeach
          </div>
            
            {{-- empty subcategory --}}
          <div class="form-group d-none " id="sub_category_empty">
              <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Sub Category not found. </label>
              <br>

              <a href="{{ route('product.subcategory') }}" class="btn btn-sm btn-primary">Create Sub Category</a>
          </div>

          {{-- empty subcategory --}}
        </div>

        <div class="col-md-3 px-1">
          <div class="form-group " id="brand">
            <label for="brand_result" class="font-weight-bold mb-0">Brand : </label>
            <select name="brand_id" id="brand_result" class="form-control" required="true" >
              <option value="" class="brandSelect">Select Product Brand  </option>
               @foreach($brands as $brand)
                  <option class="allbrand" value="{{ $brand->brand_id }}" {{ $brand->brand_id == $product->brand_id ? 'selected' : '' }} >{{ $brand->brand_name }}</option>
               @endforeach
            </select>
            @foreach($errors->get('brand_id') as $massage) 
                <span id="laraval" class="bg-info">{{$massage}}</span> 
            @endforeach                          
          </div>                        
              {{-- empty brand --}}
          <div class="form-group d-none" id="brand_empty">
               <label for="exampleInputEmail1" class="font-weight-bold ">Opps!!! Brand not found. </label>
               <br>
              <a href="{{ route('product.brand') }}" class="btn btn-sm btn-primary">Create Brand</a>
                
          </div>
            {{-- empty_brand --}}
        </div>
      </div>
      

      
      <div class="row product_details " >
        <div class="col-md-3 px-1">
          <div class="form-group">
            <label for="product_id" class="font-weight-bold mb-0">Product ID : </label>
            <input type="text" class="form-control" name="product_id" id="product_id" value="{{ $product->product_id }}" required="true"  readonly="true">                     
          </div> 
        </div>

        <div class="col-md-3 px-1">
          <div class="form-group">
            <label class="font-weight-bold mb-0" for="name_type">Product Variation Type: </label>
            <select name="name_type" id="name_type" class="form-control " required="true" >
              <option value="">Select Product Variation Type</option>
              <option value="name" {{ $product->name_type == 'name' ? 'selected': '' }} >Product Name</option>
              <option value="Model" {{ $product->name_type == 'Model' ? 'selected': '' }} >Product Model</option>
              <option value="Size" {{ $product->name_type == 'Size' ? 'selected': '' }} >Product Size</option>
              <option value="Capacity" {{ $product->name_type == 'Capacity' ? 'selected': '' }}  >Product Capacity</option>
            </select>                     
          </div> 
        </div>

        <div class="col-md-6 px-1">
          <div class="form-group"> 
            <label class="font-weight-bold mb-0" for="product_name">Product Variation Name: </label>
            <input type="text" name="product_name" id="product_name" class="form-control" placeholder="Enter product name/model/size/capacity" value="{{ $product->product_name }}" required="true" autocomplete="off"> 
            @foreach($errors->get('product_name') as $massage) 
              <span id="laraval" class="bg-info">{{$massage}}</span> 
            @endforeach
            <span id="availability"></span>
          </div> 
        </div>

      </div>

      <div class="row product_details ">
        <div class="col-md-3 px-1">
          <div class="form-group">
            <label for="product_unit" class="font-weight-bold mb-0">Product Unit : </label>
            <select type="text" class="form-control" name="product_unit" id="product_unit" required="true" name="" id="">
              <option value="" id="nullunit">Select Product Unit</option>
              <option value="piece" {{ $product->product_unit == 'piece' ? 'selected':'' }} >Piece</option>
              <option value="set" {{ $product->product_unit == 'set' ? 'selected':'' }} >Set</option>
              <option value="mt." {{ $product->product_unit == 'mt.' ? 'selected':'' }} >MT</option>
              <option value="job" {{ $product->product_unit == 'job' ? 'selected':'' }} >JOB</option>
              <option value="kg" {{ $product->product_unit == 'kg' ? 'selected':'' }} >KG</option>
              <option value="gm" {{ $product->product_unit == 'gm' ? 'selected':'' }} >GM</option>
              <option value="Ltr" {{ $product->product_unit == 'Ltr' ? 'selected':'' }} >Ltr</option>
              <option value="inches" {{ $product->product_unit == 'inches' ? 'selected':'' }} >Inches</option>
              <option value="feet" {{ $product->product_unit == 'feet' ? 'selected':'' }} >Feet</option>
            </select>                     
          </div>
        </div>

        <div class="col-md-3 px-1">
          <div class="form-group">
            <label for="sell_percentage" class="font-weight-bold mb-0">Sell Percentage % : </label>
             <input type="text" name="sell_percentage" readonly="true" id="sell_percentage"  class="form-control" value="{{ $product->sell_percentage }}"  required="true" autocomplete="off" > 
              @foreach($errors->get('sell_percentage') as $massage) 
                <span id="laraval" class="bg-info">{{$massage}}</span> 
              @endforeach
          </div>
        </div>

        <div class="col-md-3 px-1">
          <div class="form-group">
            <label class="font-weight-bold mb-0">Product Reorder : </label>
            <input type="number" name="reorder" value="{{ $product->reorder }}" class="form-control">
          </div>
        </div>

        <div class="col-md-3 px-1">                     
          <div class="form-group">
            <label for="orginal_price" class="font-weight-bold mb-0">Unit Price : </label>
            <input type="number" name="orginal_price" id="orginal_price"  class="form-control" value="{{ $product->orginal_price }}" autocomplete="off" > 
          </div>
        </div>
      </div>

      <div class="row product_details">
        <div class="col-md-12 px-1">
          <div class="form-group">
            <label for="exampleInputEmail1" class="font-weight-bold mb-0">Description</label>
            <textarea class="form-control" name="description" id="description" rows="3" placeholder="Enter Product Description" required="true" >{{ $product->description }}</textarea>
            @foreach($errors->get('description') as $massage) 
                <span id="laraval" class="bg-info">{{$massage}}</span> 
            @endforeach
          </div>
        </div>
      </div>

      <br>  
      <button type="submit" name="save" class="btn btn-sm btn-primary btn-block btn-lg product_details" style="" id="register">Update</button>
    </form>
  </div> 
@endsection

@push('js')

<script src="{{ asset('js/plugins/ckeditor/ckeditor.js') }}"></script>

<script type="text/javascript">

  CKEDITOR.replace('description');

 //$('#subcatshow').hide();
 $('#link').hide();
 var token = $('#token').val();
  
 /* this function for image upload */
  $(document).ready(function(){
      $('#image').on('change', function(){
        var proImage = (this).files[0];
        // alert(proImage);
        viewImages(proImage);
      })         

  });


    function viewImages(file){
        var reader = new FileReader();
        reader.onload=function(){
          $('#images').attr('src',reader.result);
        }
        reader.readAsDataURL(file);
      }
      $('#ProName').keypress(function(){
      $('#availability').fadeout();
    });

  //-----validation----------------


  /// check form validation
  $('#proInsertForm').submit(function(){
      valueCheck();
      if (valueCheck()==false) {
        swal('Fill Up Required Field');
        return false;
      }else{
        return true;
      }

  });


  $('#product_name').keyup(function(){
    $('#product_name').css('border','1px solid green');
  });
  $('#description').keyup(function(){
    $('#description').css('border','1px solid green');
  });


    /// product type on change fucntion
  $('#product_type').change(function(){
      $('#product_type').css('border','1px solid green');
      var id = $(this).val();
      var type = $('#typeName'+id).val();

    
      if (type != null) {
          
          $.ajax({
              type:'post',
              url:"{{ route('product.select_category') }}",
              data:{
                'type':type,'type_id':id, '_token':token,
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

    $('#category_result').css('border','1px solid green');
      var category_id = $('#category_result').val();
       $('.allbrand').addClass('d-none');
       $('.allbrand').removeAttr('selected');
      // $('#brand').addClass('d-none');
      // $('#brand_empty').addClass('d-none');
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
  });


    /// subcategory on change function
  $('#sub_cat_result').change(function(){
    

    $('#sub_cat_result').css('border','1px solid green');
      var sub_cat_id = $('#sub_cat_result').val();
      // $('.product_details').addClass('d-none');
      if (sub_cat_id != null) {
          
          $.ajax({
              type:'post',
              url:"{{ route('product.product_brand_select') }}",
              data:{
                'sub_cat_id':sub_cat_id, '_token':token,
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




  // before form submit chekc validation
  function valueCheck() {
    var ProName = $('#product_name').val();
    var productId = $('#product_id').val();
    var productType = $('#product_type').val();
    var CatagoryID = $('#category_id').val();
    var subcateId = $('#sub_cat_id').val();
    var BrandID = $('#brand_id').val();
    var error ='';

    


    if (ProName == '') {
      error += 'Fill up required fill!!!';
      $('#product_name').css('border','1px solid red');
    }

    if (productId == '') {
      error += 'Fill up required fill!!!';
      $('#product_id').css('border','1px solid red');
    }

    if (BrandID == '') {
      error += 'Fill up required fill!!!';
      $('#brand_id').css('border','1px solid red');
    }


    if (productType == '') {
      error += 'Fill up required fill!!!';
      $('#product_type').css('border','1px solid red');
    }



    if (CatagoryID == '') {
      error += 'Fill up required fill!!!';
      $('#category_id').css('border','1px solid red');
    }


    if (subcateId == '') {
      error += 'Fill up required fill!!!';
      $('#sub_cat_id').css('border','1px solid red');
    }



    if (error != '') {
      
      return false;   
    }

  }





  /// sell percentage function
  function sell_percentagef() {
    var percentage = $('#sell_percentage').val();
    var expre = /[A-Za-z]/;
    if (percentage.match(expre)) {

      swal('Opps!!! Invalid Input. Please Enter valid input. Example : 10');
      $('#sell_percentage').val(0);
      
    }
    

  }


    
</script>

@endpush