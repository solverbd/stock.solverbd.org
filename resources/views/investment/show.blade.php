@extends('layouts.master')
@section('title', 'Report | Investment/Withdraw Details')
@push('css')
  <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush
@section('breadcrumb')
  <div class="app-title mb-2 py-2">
    <div class=" mx-3">
      <h1><i class="fa fa-th-list"></i> Investment/Withdraw Details </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb mx-3">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Investment/Withdraw Details</li>
    </ul>
  </div>
@endsection

@section('content')
  <form action="" class="row table-bg mt-2 py-2" id="searchForm">
    @csrf
    <div class="col-md-6 col-sm-12 col-12 mb-1">
      <label for="empId" class="font-weight-bold mb-0" >Employee: </label>
      <select name="emp_id" id="empId" name="emp_id" class="form-control text-capitalize">
        <option value="">All Employee</option>
        @foreach ($employees as $employee)
          <option value="{{ $employee->emp_id }}" class="text-capitalize">{{ strtolower($employee->first_name) }} {{ strtolower($employee->last_name) }}</option>
        @endforeach
      </select>
    </div>
  </form>

  <div class="row table-bg mt-4 py-2">
    <div class="col-md-12">
      <table class="table table-hover table-striped " id="investmentTable">
        <thead class="text-center bg-primary">                   
          <th>SL#</th>
          <th>Employee</th>
          <th>Date</th>
          <th>Investment/Withdraw</th>
          <th>Amount</th>
          <th>Action</th>
        </thead>
        <tbody id="result">
          @foreach($investments as $key => $investment)
            <tr>        
                <td>{{ ++$key }}</td>              
                <td class="text-capitalize">{{ strtolower($investment->employee->first_name) }} {{ strtolower($investment->employee->last_name) }}</td>
                <td class="text-capitalize" >{{ date('F d, Y', strtotime($investment->date)) }}</td>
                <td class="text-capitalize text-center" >
                    <span class="rounded p-1 text-white {{ $investment->type == 'investment'? 'bg-primary':'bg-danger' }}">{{ $investment->type }}</span>
                </td> 
                <td class="text-right pr-3">
                    <span class="font-weight-bold">{{ $investment->type == 'investment'? '+':'-' }}</span> &nbsp;
                    {{ number_format($investment->amount,2) }}
                </td> 
                <td>
                    <div class="dropdown rounded">
                        <button class="btn btn-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">Action</button>
                        <div class="dropdown-menu rounded p-1">
                            @if($investment->edit_status == 'open')  
                                @if(auth()->user()->user_type == 'management')
                                    <form action="{{ route('investment.lock',$investment->id) }}" method="post" class="dropdown-item bg-warning d-inline-block text-white lockForm" onsubmit="lockForm(event)">
                                        @csrf
                                        @method('PUT')                      
                                        <button type="submit" class="bg-transparent border-0 text-white w-100 text-left pl-0"> <i class="fa fa-lock" ></i> Lock</button>
                                    </form>
                                @endif
                                <a class="dropdown-item bg-info text-white" href="{{ route('investment.edit',$investment->id) }}"><i class="fa fa-edit" > Edit</i></a> 
                                <form action="{{ route('investment.destroy',$investment->id) }}" method="post" class="dropdown-item bg-danger d-inline-block text-white deleteForm" onsubmit="deleteForm(event)">
                                    @csrf
                                    @method('DELETE')                      
                                    <button type="submit" class="bg-transparent border-0 text-white w-100 text-left pl-0"> <i class="fa fa-trash" ></i> Delete</button>
                                </form>
                            @elseif(auth()->user()->user_type == 'management')
                                <form action="{{ route('investment.unlock',$investment->id) }}" method="post" class="dropdown-item bg-danger d-inline-block text-white unlockForm" onsubmit="unlockForm(event)">
                                    @csrf
                                    @method('PUT')                      
                                    <button type="submit" class="bg-transparent border-0 text-white d-block w-100 text-left pl-0"> <i class="fa fa-unlock" ></i> Unlock</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </td>                    
            </tr>          
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

@endsection

@push('js')
  <!-- Jquery DataTable Plugin Js -->
  <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
  <script>
    $('#investmentTable').DataTable({
      paging: false,
      searching: false
    });

        // search form submit function
    $('#empId').on('change', function(event){
        let monthNames = [ "January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December" ];
        let emp_id = $(this).val();
      $.ajax({
        type: "get",
        url: "{{ url('investment/filter') }}/"+emp_id,
        dataType: "json",
        success: function(data){
          $('#investmentTable').DataTable().destroy();
          let invest = '';
          $.each(data, function(i, item){
            i++;
            let date = item.date.split('-');
            invest += `<tr>        
                <td>${ i }</td>              
                <td class="text-capitalize">${ item.employee.first_name.toLowerCase() } ${ item.employee.last_name.toLowerCase() }</td>
                <td class="text-capitalize" >
                    ${ monthNames[date[1]-1] } ${ date[2] }, ${ date[0] }
                </td>
                <td class="text-capitalize text-center" >
                    <span class="rounded p-1 text-white ${ item.type == 'investment'? 'bg-primary':'bg-danger' }">${ item.type }</span>
                </td> 
                <td class="text-right pr-3">
                    <span class="font-weight-bold">${ item.type == 'investment'? '+':'-' }</span> &nbsp;
                    ${ parseFloat(item.amount).toLocaleString() }
                </td>  
                <td>
                    <div class="dropdown rounded">
                        <button class="btn btn-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">Action</button>
                        <div class="dropdown-menu rounded p-1">`;
                            if(item.edit_status == 'open'){  
                                if('{{ auth()->user()->user_type }}' == 'management'){
                                    invest += `<form action="/investment/lock/${ item.id }" method="post" class="dropdown-item bg-warning d-inline-block text-white lockForm" onsubmit="lockForm(event)">
                                        @csrf
                                        @method('PUT')                      
                                        <button type="submit" class="bg-transparent border-0 text-white w-100 text-left pl-0"> <i class="fa fa-lock" ></i> Lock</button>
                                    </form>`;
                                }
                                invest += `<a class="dropdown-item bg-info text-white" href="/investment/${ item.id }/edit"><i class="fa fa-edit" > Edit</i></a> 
                                <form action="/investment/destroy/${ item.id }" method="post" class="dropdown-item bg-danger d-inline-block text-white deleteForm" onsubmit="deleteForm(event)">
                                    @csrf
                                    @method('DELETE')                      
                                    <button type="submit" class="bg-transparent border-0 text-white w-100 text-left pl-0"> <i class="fa fa-trash" ></i> Delete</button>
                                </form>`;
                            }else if('{{ auth()->user()->user_type }}' == 'management'){
                                invest += `<form action="/investment/unlock/${ item.id }" method="post" class="dropdown-item bg-danger d-inline-block text-white unlockForm" onsubmit="unlockForm(event)">
                                    @csrf
                                    @method('PUT')                      
                                    <button type="submit" class="bg-transparent border-0 text-white d-block w-100 text-left pl-0"> <i class="fa fa-unlock" ></i> Unlock</button>
                                </form>`;
                            }
                            invest += `</div>
                    </div>
                </td>                    
            </tr>`;
          });
          $('#result').html(invest);
          $('#investmentTable').DataTable({
            paging: false,
          });
        },
        error: function(xhr, status, error){
          console.log(status);
          console.log(error);
        }
      });
    });

    // delete form submit function
    function deleteForm(event){
      let isConfirm = confirm("Are you sure? You want to delete the Investment/Withdraw.");
      if(isConfirm){
        $('#loader').removeClass('d-none');
        return true;
      }else{
        event.preventDefault();
      }
    };


    function unlockForm(event){
      let isConfirm = confirm("Are you sure? You want to unlock the Investment/Withdraw.");
      if(isConfirm){
        $('#loader').removeClass('d-none');
        return true;
      }else{
        event.preventDefault();
      }
    }
    function lockForm(event){
      let isConfirm = confirm("Are you sure? You want to lock the Investment/Withdraw.");
      if(isConfirm){
        $('#loader').removeClass('d-none');
        return true;
      }else{
        event.preventDefault();
      }
    }

  </script>
@endpush