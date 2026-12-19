@extends('layouts.master')

@section('title', 'Report | Money Receipt Distribution')

@push('css')
	<!-- JQuery DataTable Css -->checked="true"
    <link href="{{ asset('/css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush

@section('search')
	 
@endsection

@section('breadcrumb')
	<div class="app-title">
	  <div>
	    <h1><i class="fa fa-th-list"></i> Money Receipt Distribution </h1>
	  </div>
	  <ul class="app-breadcrumb breadcrumb">
	    <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
	    <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
	    <li class="breadcrumb-item active">Money receipt distribution report</li>
	  </ul>
	</div>
@endsection

@section('content')
    <input type="hidden" value="{{ csrf_token() }}" id="token">
    <form action="{{ route('report.money-distribution-pdf-report') }}" target="_blank" method="post" id="searchForm">
        @csrf
        <div class="row p-2 table-bg">
            <div class="form-check col-md-2 px-1">
                <input type="checkbox"  name="from_date" value="01-{{ date('m-Y') }}" class="form-check-input ms-0 ml-1" id="from_date_box" onchange="from_date_boxf()">
                <label class="form-check-label ms-1 ml-4 font-weight-bold" for="from_date_box">From Date:</label>
                <input type="text" class="from_date form-control" autocomplete="off" name="from_dateX" value="01-{{ date('m-Y') }}" id="from_date" required="true">
            </div>
            <div class="from-group col-md-1 px-1">
                <label for="" class="font-weight-bold mb-0">To Date:</label>
                <input type="text" class="to_date form-control" name="to_date" value="{{ date('d-m-Y', strtotime(' + 1 days')) }}" id="to_date">
            </div>
            <div class="form-check col-md-2 px-1">
                <input type="checkbox" name="customer_id" class="form-check-input ml-1 ms-0" id="customer_id_box" onchange="customer_id_boxf()">
                <label class="form-check-label mr-0 ml-4 ms-1 font-weight-bold" for="customer_id_box">Factory:</label>
                <select class="form-control" id="customer_id" onchange="customer_idf(value)" >
                    <option value="">Select Factory</option>
                    @foreach($factory as $key=>$data)
                        <option value="{{ $data->customer_id }}">{{ $data->company_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-check col-md-2 px-1">
                <input type="checkbox" name="distribution_type" class="form-check-input ml-1 ms-0" id="distribution_type_box" onchange="distribution_type_boxf()">
                <label class="form-check-label mr-0 ml-4 ms-1 font-weight-bold" for="distribution_type_box">Distribution Type:</label>
                <select class="form-control" id="distribution_type" onchange="distribution_typef(value)" >
                    <option value="">Select Type</option>
                    <option value="cash">Cash</option>
                    <option value="bank">Bank</option>
                    <option value="mobile_bank">Mobile Banking</option>
                </select>
            </div>
            <div class="form-check col-md-2 px-1 d-none bank">
                <input type="checkbox" name="bank_id" class="form-check-input ml-1 ms-0" id="bank_id_box" onchange="bank_id_boxf()">
                <label class="form-check-label mr-0 ml-4 ms-1 font-weight-bold" for="bank_id_box">Bank:</label>
                <select class="form-control" id="bank_id" onchange="bank_idf(value)" >
                    <option value="">Select Bank</option>
                    @foreach($bank as $key=>$data)
                        <option value="{{ $data->bank_id }}">{{ $data->bank_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-check col-md-2 px-1 d-none mobile_bank">
                <input type="checkbox" name="account_type" class="form-check-input ml-1 ms-0" id="account_type_box" onchange="account_type_boxf()">
                <label class="form-check-label mr-0 ml-4 ms-1 font-weight-bold" for="account_type_box">Mobile Banking:</label>
                <select class="form-control" id="account_type" onchange="account_typef(value)" >
                    <option value="">Select Mobile Banking</option>
                    @foreach($mobile_bank as $key=>$data)
                        <option value="{{ $data->account_type }}">{{ ucwords(strtolower($data->account_type)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-check col-md-2 px-1">
                <input type="checkbox" name="cheque_transection_no" value="" class="form-check-input ms-0 ml-1" id="cheque_transection_no_box" onchange="cheque_transection_no_boxf()">
                <label class="form-check-label ms-1 ml-4 font-weight-bold" for="cheque_transection_no_box">Cheque/Trans. No:</label>
                <input type="text" class="form-control" placeholder="Please Enter Cheque No" autocomplete="off" name="cheque_transection_noX" value="" id="cheque_transection_no" required="true">
            </div>
            <div class="form-check col-md-1 px-1 text-center mt-3">
                <!-- <button type="button" class="btn btn-sm btn-primary text-white p-1" onclick="distribution_search_reportf()"><input type="checkbox" name="print" value="">Print</button> -->
                <button type="button" class="btn btn-sm btn-primary text-white p-1" onclick="distribution_search_reportf()">Print Preview</button>
            </div>
            
        </div>
    </form>

	<div class="table-bg mt-2 p-2 row new_stock_section">
		<div class="col-md-12">
			<table class="table table-hover table-striped table-bordered " id="receiptTable">
                <thead class="bg-primary">
                    <tr>
                        <th class="align-middle text-center">SL#</th>
                        <th class="align-middle">Receipt No</th>
                        <th class="align-middle">Received Date</th>
                        <th class="align-middle">Factory</th>
                        <th class="align-middle">Purpose</th>
                        <th class="align-middle text-center">Cash Distribution</th>
                        <th class="align-middle text-center">Other Distribution</th>
                        <th class="align-middle text-center">Total Payment</th>
                        <th class="align-middle text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="result_show">
                    @if(count($distribution) > 0)
                      @foreach($distribution as $key=>$data)            
                        <tr>              
                          <th scope="row" class="align-middle text-center">{{ ++$key }}</th>
                          <td class="align-middle">{{ $data->receipt_no }}</td>
                          <td class="align-middle">{{ date('M d, Y', strtotime($data->money_receipt->receipt_date)) }}</td>
                          <td class="align-middle">
                            {{ $data->money_receipt->factory->company_name }}
                          </td>
                          <td class="align-middle">{{ $data->money_receipt->purpose }}</td>
                          <td class="align-middle text-right">{{ number_format($data->cash_amount+$data->other_amount,2) }}</td>
                          <td class="align-middle text-right">{{ number_format($data->cash_amount,2) }}</td>
                          <td class="align-middle text-right">{{ number_format($data->other_amount,2) }}</td>              
                          <td class="align-middle text-center">
                            <i class="fa fa-eye btn btn-sm btn-primary" onclick="distribution_detailsf('{{ $data->distribution_id }}')" title="Distribution details" ></i>                     
                            <i class="fa fa-edit btn btn-sm btn-primary" onclick="distribution_editf('{{ $data->distribution_id }}')" title="Edit distribution" ></i>                     
                          </td>
                        </tr>
                      @endforeach
                    @else
                        <tr><th colspan="9" class="text-center">This month data not Found!!!</th></tr>
                    @endif
                </tbody>
            </table>
		</div>
	</div>


    <div class="modal fade" id="distributionModal" tabindex="-1" role="dialog" aria-labelledby="distributionTitle" aria-hidden="true">
        <div class="modal-dialog  modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="distributionTitle">Money Receipt Distribution Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body result">
                  
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>            
                </div>
            </div>
        </div>    
    </div>


@endsection

@push('js')
    <script src="{{ asset('/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
    <script>
        // $('#receiptTable').DataTable({
        //   paging: false,
        // });

        var token = $('#token').val();

        $('.from_date').datepicker({
            format: 'dd-mm-yyyy',
        }); 
        $('.to_date').datepicker({
            format: 'dd-mm-yyyy',
        });

        // distribution edit function
        function distribution_editf(id) {
            swal({
                title: "Are you sure?",
                text: "You want to edit.",
                icon: "warning",
                buttons: true,
                buttons: ["No", "Yes"],
            })
            .then((willedit) => {
                if (willedit) {
                  window.location = "/report/money-receipt-distribution-edit/"+id;
                }
            });
        }

        // function distribution_pdf_reportf(emp_id,from_date,to_date) {
            // var from_date = $('#from_date').val();
            // var to_date = $('#to_date').val();
            // var customer_id = $('.customer_id').val();
            // window.open("money-distribution-pdf-report");
            // window.open("/report/emp-leave-details-print/"+from_date+"/"+to_date+"/"+customer_id);
        // }

        // distribution deails function
        function distribution_detailsf(id) {
            $.ajax({
                type:"post",
                url:"{{ route('report.money-receipt-distribution-details') }}",
                data:{
                  'distribution_id':id, '_token':token,
                },
                success:function(result){
                    $('#distributionModal').modal('show');
                    $('.result').html(result);
                }
            });
        }

        function distribution_search_reportf() {
            $( "#searchForm" ).submit();
        //     var data = $('#searchForm').serialize();
        //     $.ajax({
        //         type:"post",
        //         url:"{{ route('report.money-distribution-pdf-report') }}",
        //         data:data,
        //         success:function(result){
        //             // $('.result_show').html(result);
        //         }
        //     });
        }

        // money distribution search function start
        $("#distribution_type").on('change', function(){
            if($(this).val() == 'bank') {
                $('.bank').removeClass('d-none');
            }else{
                $('.bank').addClass('d-none');
            }
            if($(this).val() == 'mobile_bank') {
                $('.mobile_bank').removeClass('d-none');
            }else{
                $('.mobile_bank').addClass('d-none');
            }
        })
        function searchf(){
            var data = $('#searchForm').serialize();
            $.ajax({
                type:"post",
                url:"{{ route('report.money-distribution-search') }}",
                data:data,
                success:function(result){
                    // if (result == result) {
                    //     console.log("ok");
                        $('.result_show').html(result);
                        // $('#resultId').addClass('result_show').html('');
                        // $('.default').addClass('d-none').html('');
                        // $('.result_sec').removeClass('d-none');
                    // }else{
                    //     console.log("error");
                    // }
                }
            });
        }

        function from_date_boxf(){
            var from_date = $('#from_date_box').val();
            if (!$(this).is('checked')){
                $("#from_date").val(from_date);
                searchf();
            }
        }

        function customer_id_boxf(){
            if (!$(this).is('checked')){
                $("#customer_id").val('');
                searchf();
            }
        }

        function distribution_type_boxf(){
            if (!$(this).is('checked')){
                $("#distribution_type").val('');
                searchf();
                $('.bank').addClass('d-none');
                $('.mobile_bank').addClass('d-none');
            }
        }

        function bank_id_boxf(){
            if (!$(this).is('checked')){
                $("#bank_id").val('');
                searchf();
            }
        }

        function account_type_boxf(){
            if (!$(this).is('checked')){
                $("#account_type").val('');
                searchf();
            }
        }

        function cheque_transection_no_boxf(){
            if (!$(this).is('checked')){
                $("#cheque_transection_no").val('');
                searchf();
            }
        }

        // function fromDate(){
        $('#from_date').change(function() {
            // Automatic checked
            // var from_date_value = $("#from_date").val();
            var from_date_value = $(this).val();
            if (from_date_value != 0){
                $("#from_date_box").prop('checked', true);
                // Set value on Checkbox
                $("#from_date_box").val(from_date_value);
            } else{
                $("#from_date_box").prop('checked', false);
            }
            searchf();
        });

        $('#to_date').change(function() {
            searchf(); 
        });

        function customer_idf() {
            var customer_id_value = $("#customer_id").val();
            if (customer_id_value.length != 0){
                $("#customer_id_box").prop('checked', true);
                $("#customer_id_box").val(customer_id_value);
            } else{
                $("#customer_id_box").prop('checked', false);
            }
            searchf();
        }
        function distribution_typef() {
            var distribution_type_value = $("#distribution_type").val();
            if (distribution_type_value.length != 0){
                $("#distribution_type_box").prop('checked', true);
                $("#distribution_type_box").val(distribution_type_value);
            } else{
                $("#distribution_type_box").prop('checked', false);
                $('.bank').addClass('d-none');
                $('.mobile_bank').addClass('d-none');
            }
            searchf();
        }
        function bank_idf() {
            var bank_id_value = $("#bank_id").val();
            if (bank_id_value.length != 0){
                $("#bank_id_box").prop('checked', true);
                $("#bank_id_box").val(bank_id_value);
            } else{
                $("#bank_id_box").prop('checked', false);
            }
            searchf();
        }
        function account_typef() {
            var account_type_value = $("#account_type").val();
            if (account_type_value.length != 0){
                $("#account_type_box").prop('checked', true);
                $("#account_type_box").val(account_type_value);
            } else{
                $("#account_type_box").prop('checked', false);
            }
            searchf();
        }
        // function cheque_transection_nof() {
        $('#cheque_transection_no').change(function() {
            var cheque_transection_no_value = $("#cheque_transection_no").val();
            if (cheque_transection_no_value.length != 0){
                console.log(cheque_transection_no_value);
                $("#cheque_transection_no_box").prop('checked', true);
                $("#cheque_transection_no_box").val(cheque_transection_no_value);
            } else{
                $("#cheque_transection_no_box").prop('checked', false);
            }
            searchf();
        });
        // }
        // money distribution search function end


    </script>
@endpush