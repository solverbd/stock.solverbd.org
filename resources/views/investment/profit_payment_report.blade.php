@extends('layouts.master')
@section('title', 'Report | Investment Profit Payment Report')
@push('css')
  <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush
@section('breadcrumb')
  <div class="app-title mb-2 py-2">
    <div class=" mx-3">
      <h1><i class="fa fa-th-list"></i> Investment Profit Payment Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb mx-3">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Investment Profit Payment Report</li>
    </ul>
  </div>
@endsection

@section('content')
  <form action="" class="row table-bg mt-2 py-2" id="searchForm">
    @csrf
    <div class="col-md-6 col-sm-12 col-12 mb-1">
      <label for="empId" class="font-weight-bold mb-0" >Investor: </label>
      <select name="emp_id" id="empId" name="emp_id" class="form-control text-capitalize">
        <option value="">All Investor</option>
        @foreach ($employees as $employee)
          <option value="{{ $employee->emp_id }}" class="text-capitalize">{{ strtolower($employee->employee->first_name) }} {{ strtolower($employee->employee->last_name) }}</option>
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
          <th>Payment Type</th>
          <th>Payment Date</th>
          <th>Total Payment</th>
          <th>Paid</th>
          <th>Loan Deduct</th>
          <th>Action</th>
        </thead>
        <tbody id="result">
          @foreach($payments as $key => $payment)
            <tr>        
                <td>{{ ++$key }}</td>              
                <td class="text-capitalize">{{ strtolower($payment->employee->first_name) }} {{ strtolower($payment->employee->last_name) }}</td>
                <td class="text-capitalize" >{{ $payment->payment_type }}</td>
                <td>{{ date('F d, Y', strtotime($payment->payment_date)) }}</td>
                <td>{{ number_format($payment->paid_amount+$payment->deduct_amount,2) }}</td>
                <td>{{ number_format($payment->paid_amount,2) }}</td>
                <td>{{ number_format($payment->deduct_amount,2) }}</td>                 
                <td>
                    <div class="dropdown rounded">
                        <button class="btn btn-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">Action</button>
                        <div class="dropdown-menu rounded p-1">
                            <a class="dropdown-item bg-primary text-white" href="{{ route('investment.profit-payment.show',$payment->id) }}"><i class="fa fa-eye" > Show</i></a> 
                            @if($payment->edit_status == 'open')  
                                @if(auth()->user()->user_type == 'management')
                                    <form action="{{ route('investment.profit-payment.lock',$payment->id) }}" method="post" class="dropdown-item bg-warning d-inline-block text-white lockForm" onsubmit="lockForm(event)">
                                        @csrf
                                        @method('PUT')                      
                                        <button type="submit" class="bg-transparent border-0 text-white w-100 text-left pl-0"> <i class="fa fa-lock" ></i> Lock</button>
                                    </form>
                                @endif
                                <a class="dropdown-item bg-info text-white" href="{{ route('investment.profit-payment.edit',$payment->id) }}"><i class="fa fa-edit" > Edit</i></a> 
                                <form action="{{ route('investment.profit-payment.destroy',$payment->id) }}" method="post" class="dropdown-item bg-danger d-inline-block text-white deleteForm" onsubmit="deleteForm(event)">
                                    @csrf
                                    @method('DELETE')                      
                                    <button type="submit" class="bg-transparent border-0 text-white w-100 text-left pl-0"> <i class="fa fa-trash" ></i> Delete</button>
                                </form>
                            @elseif(auth()->user()->user_type == 'management')
                                <form action="{{ route('investment.profit-payment.unlock',$payment->id) }}" method="post" class="dropdown-item bg-danger d-inline-block text-white unlockForm" onsubmit="unlockForm(event)">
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
    <div class="col-md-12">
      {{ $payments->links() }}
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
        url: "{{ url('investment/profit-payment/report/filter') }}/"+emp_id,
        dataType: "json",
        success: function(data){
          $('#investmentTable').DataTable().destroy();
          let invest = '';
          $.each(data, function(i, item){
            i++;
            let date = item.payment_date.split('-');
            invest += `<tr>        
                <td>${ i }</td>              
                <td class="text-capitalize">${ item.employee.first_name.toLowerCase() } ${ item.employee.last_name.toLowerCase() }</td>
                <td class="text-capitalize" >${ item.payment_type }</td>
                <td class="text-capitalize" >
                    ${ monthNames[date[1]-1] } ${ date[2] }, ${ date[0] }
                </td>
                <td>${ (parseFloat(item.paid_amount)+parseFloat(item.deduct_amount)).toLocaleString() }</td>
                <td>${ parseFloat(item.paid_amount).toLocaleString() }</td>
                <td>${ parseFloat(item.deduct_amount).toLocaleString() }</td> 
                <td>
                    <div class="dropdown rounded">
                        <button class="btn btn-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">Action</button>
                        <div class="dropdown-menu rounded p-1">
                            <a class="dropdown-item bg-primary text-white" href="/investment/profit-payment/show/${ item.id }"><i class="fa fa-eye" > Show</i></a> `;
                            if(item.edit_status == 'open'){  
                                if('{{ auth()->user()->user_type }}' == 'management'){
                                    invest += `<form action="/investment/profit-payment/lock/${ item.id }" method="post" class="dropdown-item bg-warning d-inline-block text-white lockForm" onsubmit="lockForm(event)">
                                        @csrf
                                        @method('PUT')                      
                                        <button type="submit" class="bg-transparent border-0 text-white w-100 text-left pl-0"> <i class="fa fa-lock" ></i> Lock</button>
                                    </form>`;
                                }
                                invest += `<a class="dropdown-item bg-info text-white" href="/investment/profit-payment/edit/${ item.id }"><i class="fa fa-edit" > Edit</i></a> 
                                <form action="/investment/profit-payment/destroy/${ item.id }" method="post" class="dropdown-item bg-danger d-inline-block text-white deleteForm" onsubmit="deleteForm(event)">
                                    @csrf
                                    @method('DELETE')                      
                                    <button type="submit" class="bg-transparent border-0 text-white w-100 text-left pl-0"> <i class="fa fa-trash" ></i> Delete</button>
                                </form>`;
                            }else if('{{ auth()->user()->user_type }}' == 'management'){
                                invest += `<form action="/investment/profit-payment/unlock/${ item.id }" method="post" class="dropdown-item bg-danger d-inline-block text-white unlockForm" onsubmit="unlockForm(event)">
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
      let isConfirm = confirm("Are you sure? You want to delete the Payment.");
      if(isConfirm){
        $('#loader').removeClass('d-none');
        return true;
      }else{
        event.preventDefault();
      }
    };

    function unlockForm(event){
      let isConfirm = confirm("Are you sure? You want to unlock the Investment Profit Payment.");
      if(isConfirm){
        $('#loader').removeClass('d-none');
        return true;
      }else{
        event.preventDefault();
      }
    }
    function lockForm(event){
      let isConfirm = confirm("Are you sure? You want to lock the Investment Profit Payment.");
      if(isConfirm){
        $('#loader').removeClass('d-none');
        return true;
      }else{
        event.preventDefault();
      }
    }

  </script>
@endpush