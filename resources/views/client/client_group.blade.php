@extends('layouts.master')

@section('title','Factory | Factory Group')

@push('css')
  <style>
    .control-label{
      font-weight: 600;
    }
    .form-control{
      border-radius: 0!important;
    }
    .help-block{
      font-size: 14px;
      font-weight: 600;
      color: red;
    }
    #groupForm select{
      height: 250px;
    }
    /*#groupForm select::selection{
      background: blue;
    }*/
  </style>
@endpush

@section('breadcrumb')
  <div class="app-title py-2">
      <div>
        <h1><i class="fa fa-truck"></i>Factory Group List and Registration</h1>
        <p>Factory Group</p>
      </div>
      <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-truck fa-lg"></i></li>
        <li class="breadcrumb-item">Factroy group</li>
      </ul>
    </div>
@endsection

@section('content')

  <input type="hidden" id="token" value="{{ csrf_token() }}"> 

  <div class="table-bg p-2 mt-2 row ">
    <div class="col-md-12">
      <i class="fa fa-plus btn btn-sm btn-primary mb-2" data-toggle="modal" data-target="#registration" >&nbsp;New Group</i>
    </div>
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered" id="clientTable">
        <thead class="text-center bg-primary">
          <tr>                   
            <th style="width: 25px;" >SL#</th>
            <th>Group Name</th>
            <th>Address</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody class="all_data">

          @forelse($group as $key=>$data)
            <tr>                      
              <td>{{ ++$key }}</td>
              <td>{{ $data->name }}</td>
              <td>{{ $data->address }}</td>
              <td>
                <input type="hidden" class="name{{ $data->group_id }}" value="{{ $data->name }}" >
                <input type="hidden" class="address{{ $data->group_id }}" value="{{ $data->address }}" >
                <i class="fa fa-edit btn btn-sm btn-primary p-1" onclick="editf('{{ $data->group_id }}')"  ></i>
                <i class="fa fa-eye btn btn-sm btn-primary p-1" onclick="detailsf('{{ $data->group_id }}')"  ></i>
                <i class="fa fa-trash btn btn-sm btn-primary p-1" onclick="deletef('{{ $data->group_id }}')"  ></i>
              </td>
            </tr>
          @empty
            
          @endforelse
          
        </tbody>
      </table>
    </div>
  </div>


  {{-- group registration form start --}}
  <div class="modal fade" id="registration" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalCenterTitle">Factory Group Registration</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="{{route('client.group_store')}}" method="POST" id="groupForm">
              @csrf
              <div class="form-group">
                <label for="name">Factory Group Name: <span class="text-danger" >*</span></label>
                <input type="text" class="form-control" autocomplete="off" name="name" placeholder="Enter new group name" id="name" required="true" >
              </div>

              <div class="form-group">
                <label for="address">Address:</label>
                <input type="text" class="form-control" autocomplete="off" name="address" placeholder="Enter new group address" id="address">
              </div> 

              <div class="form-group">
                <label for="factory_id">Select Factory:</label>
                <select name="factory_id[]" multiple="true" id="factory_id" class=" factory_id form-control" >
                  <option value="">Select Factory</option>
                  @foreach($factory as $key=>$data)
                    <option value="{{ $data->customer_id }}" class="py-1 my-1" >{{ $data->company_name }}; {{ $data->location }}</option>
                  @endforeach
                </select>
              </div>           
              <div class="form-group mt-3">
                 <button type="submit" class="btn btn-sm btn-primary float-right" >Submit</button>
              </div>
            </form>
        </div>
       
      </div>
    </div>
  </div>
  {{-- group registration form end --}}



  {{-- group edit form start --}}
  <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="details_title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="details_title">Factory Group Details</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row details_result">
              
          </div>
        </div>       
      </div>
    </div>
  </div>
  {{-- group edit form end --}}

@endsection

@push('js')

  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script>
    $('#clientTable').DataTable({
      paging: false,
    });

    function editf(group_id) {
      var name = $('.name'+group_id).val();
      var address = $('.address'+group_id).val();
      $('#name_edit').val(name);
      $('#address_edit').val(address);
      $('#group_id').val(group_id);
      $('#editModal').modal('show');
    }


    function deletef(group_id) {
      var con = confirm('Are you sure?\n You want to delete this factory group')
        if (con == true) {
          $.ajax({
            type:"post",
            url:"{{ route('client.group_delete') }}",
            data:{
              "group_id":group_id, '_token':token,
            },
            success:function(result){
              if (result == 1) {
                swal('Factory group delete successfully');
                location.reload();
              }else{
                swal({
                  icon: 'error',
                  title: 'Oops...',
                  text: 'Factory group delete fail!',
                });
              }
            }
          });
        }
      
    }


    function detailsf(group_id) {
      $.ajax({
        type:"post",
        url:"{{ route('client.group_details') }}",
        data:{
          "group_id":group_id, '_token':token,
        },
        success:function(result){
          $('#detailsModal').modal('show');
          $('.details_result').html(result);
        }
      });
      
    }




  </script>


@endpush
