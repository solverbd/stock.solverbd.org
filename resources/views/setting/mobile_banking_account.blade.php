@extends('layouts.master')

@section('title','Setting | Mobile Banking')

@push('css')
  <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-cc-mastercard"></i>Mobile Banking Accounts</h1>
      <p>Mobile Banking add,edit and delete</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-cc-mastercard fa-lg"></i></li>
      <li class="breadcrumb-item">Mobile Banking</li>
    </ul>
  </div>
@endsection

@section('content')
  <input type="hidden" id="token" value="{{ csrf_token() }}"> 

  <div class="row table-bg">
    <div class="col-md-12">
      <i class="fa fa-plus btn btn-blue mb-2" data-toggle="modal" data-target="#registration" >&nbsp;New Mobile Banking Account</i>
    </div>
    <div class="col-md-12">
      <table class="table table-hover table-striped table-bordered" id="clientTable">
        <thead class="text-center align-middle bg-dark-blue">
          <tr>                   
            <th style="width: 25px;" >SL#</th>
            <th>Account Type</th>
            <th>Account Name</th>
            <th>Account NO</th>
            <th>User NO</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody class="all_data">
          @foreach($mobile as $key=>$data)
            <tr>                      
              <td>{{ ++$key }}</td>
              <td>{{ $data->account_type }}</td>
              <td>{{ $data->account_name }}</td>
              <td>{{ $data->account_no }}</td>
              <td>{{ $data->user_id }}</td>
              <td>
                <i class="fa fa-edit btn btn-blue p-1" onclick="editf('{{ $data->account_id }}')"  ></i>
                <i class="fa fa-trash btn btn-red p-1" onclick="deletef('{{ $data->account_id }}')"  ></i>
              </td>
            </tr>
          @endforeach
          
        </tbody>
      </table>
    </div>
  </div>


  <div class="modal fade" id="registration" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalCenterTitle">Mobile Banking Registration Form</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body col-md-10 offset-1">
          <form action="{{route('setting.mobile-banking-store')}}" method="post" id="bankingstoreForm">
              @csrf
              <div class="form-group">
                <label for="account_type" class="font-weight-bold">Account Type:<span class="text-danger" >*</span></label>
                <select name="account_type" class="form-control text-capitalize" required="true" >
                  <option value="">Account Type</option>
                    <option value="bkash">Bkash</option>
                    <option value="nagad">Nagad</option>
                    <option value="rocket">Rocket</option>
                </select>
              </div>
              <div class="form-group">
                <label for="account_no" class="font-weight-bold">Account No:<span class="text-danger" >*</span></label>
                <input type="text" class="form-control" autocomplete="off" name="account_no" placeholder="Enter account no" id="account_no" required="true" >
              </div>
              <div class="form-group">
                <label for="account_name" class="font-weight-bold">Account Name:<span class="text-danger" >*</span></label>
                <input type="text" class="form-control" autocomplete="off" name="account_name" placeholder="Enter account name" id="account_name" required="true" >
              </div>
           
              <div class="form-group mt-3">
                 <button type="submit" class="btn btn-blue float-right" >Submit</button>
              </div>
           </form>
        </div>
       
      </div>
    </div>
  </div>



  <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="details_title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="details_title">Mobile Banking Edit Form</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">          
            <form action="{{route('setting.mobile-banking-update')}}" method="post" id="bankingstoreForm">
              @csrf
              @method('put')
                <div class="edit_result"><div>
            </form>
        </div>       
      </div>
    </div>
  </div>




@endsection



@push('js')

  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script>
    $('#clientTable').DataTable({
      paging: false,
    });


    function editf(account_id) {
      var token = $('#token').val();
      $.ajax({
        type:"post",
        url:"{{ route('setting.mobile-banking-edit') }}",
        data:{
          'account_id':account_id, '_token':token,
        },
        success:function(result){
          $('.edit_result').html(result);
          $('#editModal').modal('show');
        }
      });
    }


    function deletef(id) {
      
          
      swal({
        title: "Are you sure?",
        text: "Once deleted, This account Delete!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
          type:"post",
          url:"{{ route('setting.mobile-banking-delete') }}",
          data:{
            "account_id":id, '_token':token,
          },
          success:function(result){
            if (result == 1) {
              swal("Your Account has been deleted!", {
                icon: "success",
              });
            } else {
              swal("Your Account delete fail!");
            }

          }

          });

        } else {
          swal("Your Account is save!");
        }

      });

    }


  </script>

@endpush
