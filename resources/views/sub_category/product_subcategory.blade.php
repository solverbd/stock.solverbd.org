@extends('layouts.master')

@section('title','Sub Category')

@push('css')

<style type="text/css">
 .custom-search{
      background-color: rgb(218, 223, 232);
  }
</style>

@endpush

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-truck"></i> Product Sub Category</h1>
      <p>Product Sub Category Form.</p>
    </div>
    <ul class="app-breadcrumb breadcrumb side">
      <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="fa fa-home fa-lg"></i></a></li>
      <li class="breadcrumb-item"><a  href="{{ route('product.utility') }}">Product Utility</a></li>
      <li class="breadcrumb-item active">Product Sub Category</li>
    </ul>
  </div>
@endsection

@section('content')

  <div class="row table-bg">
    <div class="col-md-12 mx-auto">
      <div class="tile-body">
        <div class="row">
          <div class="col-md-6">
              <button type="button" class="btn btn-blue  text-uppercase" data-toggle="modal" data-target="#exampleModalCenter">
                <i class="fa fa-plus" ></i> New Sub Category
              </button>
          </div>

           <div class="col-md-6">
             <ul class="app-nav">
                <li class="app-search">
                  <input class="app-search__input custom-search" id="searchSubcategory" type="search" placeholder="Search" autocomplete="off">
                  <button class="app-search__button"><i class="fa fa-search"></i></button>
                </li>
              </ul>
          </div>

        </div>
        <table class="table table-hover table-bordered table-striped text-center">
          <thead class="bg-dark-blue" >
            <tr>
              <th>Type</th>
              <th>Category</th>
              <th>Sub Category</th>
              <th>Status</th>
              <th>Action</th>             
            </tr>
          </thead>
          <tbody id="table_data">
            @if($subcategories->count() > 0)
              @foreach($subcategories as $data)
                @php
                  $category = App\Model\Category::where('company_id', Auth::user()->company_id)->where('type_id',$data->category->product_type->type_id)->orderBy('category_name')->get();
                @endphp
                <tr id="r{{ $data->sub_cat_id }}">                      
                  <td class="text-capitalize">
                    <span class="type{{ $data->sub_cat_id }}">{{ strtolower($data->category->product_type->type_name) }}</span>
                  </td>

                  <td class="text-capitalize">
                    <span class="cat_name{{ $data->sub_cat_id }}">{{ strtolower($data->category->category_name) }}</span> 
                    <select name="category_id"  class="cat_in{{ $data->sub_cat_id }} d-none text-capitalize">
                      <option value="">Select Category</option>
                      @foreach($category as $cats)
                          <option value="{{ $cats->category_id }}" 
                              {{ ($data->category_id == $cats->category_id) ? 'selected' : '' }}
                           >{{ strtolower($cats->category_name) }}</option>
                      @endforeach
                    </select>
                  </td>
                  <td class="text-capitalize">
                    <span class="sub_cat_name{{ $data->sub_cat_id }}">{{ strtolower($data->sub_cat_name) }}</span>
                    <input type="hidden" value="{{ strtolower($data->sub_cat_name) }}" name="SubCatName" class="sub_cat_in{{ $data->sub_cat_id }} text-capitalize" contenteditable>                        
                  </td>
                  <span id="ablinput"></span>
                   <td>
                      @if($data->status==0)
                        <span class="btn btn-red">Inactive</span>
                      @else
                        <span class="btn btn-blue">Active</span>  
                      @endif
                      </td>
                   <td>

                    @if($data->status==0)
                      <a href="{{ Auth::user()->user_type == 'management'? route('product.subcategory.active', $data->sub_cat_id):'#' }}" data-toggle="tooltip" data-placement="top" title="Click for Active"  class="btn mr-1 btn-red"><i class="fa fa-times" aria-hidden="true"></i></a>
                    @else
                      <a href="{{ Auth::user()->user_type == 'management'? route('product.subcategory.inactive', $data->sub_cat_id):'#' }}" data-toggle="tooltip" data-placement="top" title="Click for Inactive" class="btn mr-1 btn-blue"><i class="fa fa-check" aria-hidden="true"></i></a>
                    @endif
                    <button class="btn mr-1 btn-blue text-white edit_btn{{ $data->sub_cat_id }}" data-toggle="tooltip" data-placement="top" title="Edit" id="{{ $data->sub_cat_id }}" onclick="edit_data(id)"><i class="fa fa-edit"></i></button>                    
                    
                    <button type="button" data-toggle="tooltip" data-placement="top" title="OK" onclick="update({{$data->sub_cat_id}})" class="btn update btn-blue mr-1  update_btn{{$data->sub_cat_id}}"><i class="fa fa-check"></i></button>
                    <button class="btn mr-1 btn-red text-white" data-toggle="tooltip" data-placement="top" title="Delete" id="{{ $data->sub_cat_id }}" onclick="delete_data(id)" ><i class="fa fa-trash" aria-hidden="true"></i></button>
                  </td>
                </tr>
              @endforeach
             @else
              <tr><td colspan="5"> Category Not found</td></tr>
             @endif 
          </tbody>
          <tbody id="result"></tbody>
        </table>
        <span id="paginate">{{ $subcategories->links() }}</span>
      </div>
    </div>
  </div>


<input type="hidden" name="" id="token" value="{{ csrf_token() }}">

<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle">Create Subcategory</h5>
        <button type="button" class="close" data-dismiss="modal"  aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
           <form action="{{ route('product.subcategory.store')}}" method="POST" id="subCatForm">
              {{ csrf_field() }}
              <div class="form-group">
                <label for="exampleInputEmail1" class="font-weight-bold">Select Product Type : </label>
                <select name="type_id" id="product_type" class="form-control text-capitalize" required="true" >
                  <option value="">Select Product Type  </option>                  
                    @foreach($product_type as $type)
                      <option value="{{ $type->type_id }}" class="text-capitalize">{{ $type->type_name }}</option>
                    @endforeach                   
                </select>
                @foreach($product_type as $type)
                  <input type="hidden" value="{{ $type->type_name }}" id="typeName{{ $type->type_id }}"> 
                @endforeach

                @foreach($errors->get('type_id') as $massage) 
                  <span id="laraval" class="bg-info">{{$massage}}</span> 
                @endforeach
            </div>

              <div class="form-group d-none" id="category">
                <label for="exampleInputEmail1" class="font-weight-bold">Select Category : </label>
                <select name="category_id" id="category_result" class="form-control text-capitalize" required="true" >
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
                  <a href="{{ route('product.category') }}" class="btn mr-1 btn-blue">Create Category</a>
              </div> 
                  {{-- empty category --}}

              <div class="form-group d-none product_details">
                <label for="">Sub Category Name</label>
                <input type="text" class="form-control text-capitalize" name="sub_cat_name" placeholder="New sub category name" id="SubCatName" onkeyup="subCategoryCheck()" autocomplete="off">
                @foreach($errors->get('SubCatName') as $massage)
                <span id="laraval" class="bg-info">{{$massage}}</span>
                @endforeach
                <span id="availability"></span>                
              </div>
              
              <div class="form-group d-none product_details" data-toggle="buttons">
                <select class="custom-select" id="status" name="status">
                <option value="1" {{ (Auth::user()->user_type == 'management' || Auth::user()->emp_id == 20180222)? 'selected':'' }} >Active</option>
                <option value="0" {{ (Auth::user()->user_type == 'management' || Auth::user()->emp_id == 20180222)? '':'disabled' }}>Inactive</option>
              </select>  
              </div>
              <div class="form-group mt-3 d-none product_details">
                <button type="submit" id="register" class="btn btn-blue btn-block" name="ptype">Save</button>
              </div>
            </form>


      </div>
     
    </div>
  </div>
</div>

@endsection


@push('js')

<script type="text/javascript">
  
$('.update').hide();

var token = $('#token').val();




    /// product type on change fucntion
  $('#product_type').change(function(){

      $('#product_type').css('border','1px solid green');
      var id = $(this).val();
      var type = $('#typeName'+id).val();
     //alert(id);
      $('.product_details').addClass('d-none');
      $('#sub_category').addClass('d-none');
      $('#sub_category_empty').addClass('d-none');

      if (type != null) {
          
          $.ajax({
              type:'post',
              url:"{{ route('product.select_category') }}",
              data:{
                'type':type,'type_id':id, '_token':token,
              },
              success:function(result){
               // console.log(result);
                if (result == 0) {
                  $('#category').addClass('d-none');
                  $('#category_empty').removeClass('d-none');

                }else{
                  // console.log(result);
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
      
      if (category_id != '') {
        $('.product_details').removeClass('d-none'); 
      }else{
        
        $('.product_details').addClass('d-none');
      }
  });






function subCategoryCheck()
{
  var SubCatName = $('#SubCatName').val();
  var token = $('#token').val();
  var Cs_Catagory_ID = $('#category_result').val();

  if(SubCatName =='')
  {
    $('#availability').hide();

  }else{
     $.ajax({
        type: 'POST',
        url: "{{ route('product.subcategory.check') }}",
        data: {
            'SubCatName': SubCatName,
            'Cs_Catagory_ID': Cs_Catagory_ID,
            '_token': token,
        },
        success: function(success) {
            if (success != 0) {
                $('#availability').show();
                $('#availability').html('<span class="text-danger">Sub Category not available</span>');
                $('#SubCatName').css('border', '1px solid red');
                
            } else {
                $('#availability').html('<span class="text-success">Sub Category Available</span>');
                
                $('#SubCatName').css('border', '1px solid transparent');
            }
            
        }
    });
  }

}


/*this function for data update*/
function edit_data(id) {

        $('.cat_name' + id).css('display', 'none');
        $('.cat_in' + id).removeClass('d-none').addClass('form-control');
        $('.sub_cat_name'+id).css('display', 'none');
        $('.sub_cat_in' + id).attr('type', 'text').addClass('form-control');
        $('.update_btn' + id).show();
        $('.edit_btn' + id).hide();
        /*  when product nameupdate,than check name availale */
        $('#sci' + id).keyup(function() {
            var SubCatName = $(this).val();
            var token = $('#token').val();
            $.ajax({
                type: 'post',
                url: "{{ route('product.subcategory.edit') }}",
                data: {
                    'SubCatName': SubCatName,
                    'id': id,
                    '_token': token,
                },
                success: function(success) {
                    if (success != 0) {
                        $('#subCategory' + id).html('<span class="text-danger  h6">Product Already Taken</span>');
                        $('#u' + id).attr('disabled', true);
                    } else {
                        $('#subCategory' + id).text('');
                        $('#u' + id).attr('disabled', false);
                    }
                }
            });
        });
    }

//update function
    function update(id) {

      $('#hsc' + id).css('display', 'block');
      $('#sci' + id).attr('type', 'hidden');
      var SubCatName = $('.sub_cat_in' + id).val();
      var category_id = $('.cat_in' + id).val();
      var token = $('#token').val();

          $.ajax({
                type: 'post',
                url: "{{ route('product.subcategory.update') }}",
                data: {
                    'SubCatName': SubCatName,
                    '_token': token,
                    'sub_cat_id': id,
                    'category_id': category_id,
                },
                success: function(success) {
                    if (success == 1) {
                      window.location.href= "{{ route('product.subcategory') }}";
                    } 
                }
            });

    }
     


  function delete_data(id) {
          var did = id;
          swal({
            title: "Are you sure?",
            text: "You want to delete this!!!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
          })
          .then((willDelete) => {
            if (willDelete) {

              var token = $('#token').val();
              $.ajax({
                  type: 'post',
                  url: "{{ route('product.subcategory.delete') }}",
                  data: {
                      'ID': did,
                      '_token': token,
                  },
                  success: function(success) {
                      if(success == 1){
                          swal("Data delete successfully");
                          $('#r' + did).remove();
                          $('#conr' + did).remove();
                      }
                      else{
                          swal('Opps!!! At first delete product');
                      }

                      
                  }
              });
              

            } else {
              swal("Your Sub category does not delete yet!!!!!!");
            }
          });


      }

//search subCategory
$('#searchSubcategory').keyup(function(){

      var inputText = $('#searchSubcategory').val();
      var token = $('#token').val();

      if(inputText == '')
      {
          $('#table_data').show();
          $('#paginate').show();
          $('#result').hide();
      }else{

        $.ajax({
              type:'post',
              url:'{{ route('product.searchSubcategory')}}',
              data:{
                'inputText': inputText, '_token':token,
              },
              success:function(success)
              {
                $('#table_data').hide();
                $('#paginate').hide();
                $('#result').show();
                $('#result').html(success);
                //console.log(data);
              }

            });

      }    

});

</script>

@endpush