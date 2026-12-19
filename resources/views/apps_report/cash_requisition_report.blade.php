@extends('layouts.master')

@section('title', 'Apps Report | Cash Requisition Report')
@push('css')
    <link href="{{ asset('css/jquery.dataTables.min.css')}}" rel="stylesheet">
@endpush

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Cash Requisition Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Cash Requisition Report</li>
    </ul>
  </div>
@endsection

@section('content') 
    <input type="hidden" value="{{ csrf_token() }}" id="token">
    <form action="" method="post" id="searchForm" class="row p-2 my-2 table-bg">
        @csrf
        <div class="form-check col-md-2 px-1">
            <input type="checkbox" name="from_date" value="{{ date('d-m-Y') }}" class="form-check-input ms-0 ml-1" id="from_date_box" onchange="from_date_boxf()">
            <label class="form-check-label ms-1 ml-4 font-weight-bold" for="from_date_box">From Date:</label>
            <input type="text" class="from_date form-control" autocomplete="off" name="from_dateX" value="{{ date('d-m-Y') }}" id="from_date" required="true">
        </div>
        <div class="from-group col-md-2 px-1">
            <label for="" class="font-weight-bold mb-0">To Date:</label>
            <input type="text" class="to_date form-control" name="to_date" value="{{ date('d-m-Y', strtotime(' + 1 days')) }}" id="to_date">
        </div>
        <div class="form-check col-md-3 px-1">
            <input type="checkbox" name="emp_id" class="form-check-input ml-1 ms-0" id="emp_id_box" onchange="emp_id_boxf()">
            <label class="form-check-label mr-0 ml-4 ms-1 font-weight-bold" for="emp_id_box">Employee:</label>
            <select class="form-control" id="emp_id" onchange="emp_idf(value)" >
                <option value="">Select Employee</option>
                @foreach($employee as $key=>$data)
                    <option class="text-capitalize" value="{{ $data->emp_id }}">{{ ucfirst(strtolower($data->first_name)) }} {{ ucfirst(strtolower($data->last_name)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-check col-md-3 px-1">
            <input type="checkbox" name="requisition_type" class="form-check-input ml-1 ms-0" id="requisition_type_box" onchange="requisition_type_boxf()">
            <label for="requisition_type" class="form-check-label mr-0 ml-4 ms-1 font-weight-bold">Requisition Type:</label>
            <select id="requisition_type" onchange="requisition_typef(value)" class="form-control px-1">
                <option value="">Select Type</option>
                <option value="Individual">Personal</option>
                <option value="office_expenses_requisition">Office Expenses Requisition</option>
            </select>
        </div>
        <div class="col-md-2 px-1">
            <a href="{{ route('apps-report.cash-requisition-pending-payment-print') }}" target="_blank" class=" btn bg-primary text-white float-right mt-3" id="tadaPrint">Pending Payment Print</a>
        </div>
    </form>

    <div class="row my-2 default table-bg">
        <div class="col-md-12">
            <table class="table table-striped table-hover" id="cashTable">
                <thead class="align-middle bg-primary">
                    <th class="align-middle text-center p-0" style="width: 10px;">SL#</th>
                    <th class="align-middle">Employee</th>
                    <th class="align-middle text-center">Total Paid<br>Amount</th>
                    <th class="align-middle text-center">Office Not<br>Approve Amount</th>
                    <th class="align-middle text-center">Purchase/Others Not<br>Approve Amount</th>
                    <th class="align-middle text-center">Extra Payment Not<br>Approve Amount</th>
                    <th class="align-middle text-center">Approve Not<br>Payment Amount</th>
                    <th class="align-middle text-center">Hold Amount</th>                    
                </thead>
                <tbody>
                    @foreach($requisition as $key=>$data)
                      @php
                        $net_total_paid += $data->paidAmount;
                        $officenet_approve_pending += $data->officePendingAmount;
                        $net_approve_pending += $data->purchasePendingAmount;
                        $net_over_pending += $data->overPendingAmount;
                        $net_payment_pending += $data->paymentPendingAmount;
                        $net_hold_amount += $data->holdAmount;
                    @endphp
                    <tr>
                        <td class="align-middle text-center">{{ ++$key }}</td>
                        <td class="align-middle text-capitalize">{{ $data->employeeName }}</td>
                        @if(Auth::user()->user_type == 'management' || Auth::user()->user_type == 'accountant' || Auth::user()->user_type == 'senior_manager')
                            <td onclick="paid_detailsf('{{ $data->emp_id }}')" class="align-middle text-right pr-4" title="Click for paid details show">
                                <span class="border-bottom border-primary">{{ number_format($data->paidAmount,2) }}</span>
                            </td>
                            <td onclick="offcieApprove_pendingf('{{ $data->emp_id }}')" class="align-middle text-right pr-4" title="Click for approve pending details show">
                                <span class="border-bottom border-primary">{{ number_format($data->officePendingAmount,2) }}</span>
                            </td>
                            <td onclick="approve_pendingf('{{ $data->emp_id }}')" class="align-middle text-right pr-4" title="Click for approve pending details show">
                                <span class="border-bottom border-primary">{{ number_format($data->purchasePendingAmount,2) }}</span>
                            </td>
                            <td onclick="over_pendingf('{{ $data->emp_id }}')" class="align-middle text-right pr-4" title="Click for approve pending details show">
                                <span class="border-bottom border-primary">{{ number_format($data->overPendingAmount,2) }}</span>
                            </td>
                            <td onclick="payment_pendingf('{{ $data->emp_id }}')" class="align-middle text-right pr-4" title="Click for payment pending show">
                                <span class="border-bottom border-primary">{{ number_format($data->paymentPendingAmount,2) }}</span>
                            </td>
                            <td onclick="hold_paymentf('{{ $data->emp_id }}')" class="align-middle text-right pr-4" title="Click for hold payment show">
                                <span class="border-bottom border-primary">{{ number_format($data->holdAmount,2) }}</span>
                            </td>
                        @else
                            <td class="align-middle text-right pr-4" title="Click for paid details show">
                                <span class="border-bottom border-primary">{{ number_format($data->paidAmount,2) }}</span>
                            </td>
                            <td class="align-middle text-right pr-4" title="Click for approve pending details show">
                                <span class="border-bottom border-primary">{{ number_format($data->officePendingAmount,2) }}</span>
                            </td>
                            <td class="align-middle text-right pr-4" title="Click for approve pending details show">
                                <span class="border-bottom border-primary">{{ number_format($data->purchasePendingAmount,2) }}</span>
                            </td>
                            <td class="align-middle text-right pr-4" title="Click for approve pending details show">
                                <span class="border-bottom border-primary">{{ number_format($data->overPendingAmount,2) }}</span>
                            </td>
                            <td class="align-middle text-right pr-4" title="Click for payment pending show">
                                <span class="border-bottom border-primary">{{ number_format($data->paymentPendingAmount,2) }}</span>
                            </td>
                            <td class="align-middle text-right pr-4" title="Click for hold payment show">
                                <span class="border-bottom border-primary">{{ number_format($data->holdAmount,2) }}</span>
                            </td>
                        @endif 
                    </tr>
                    @endforeach
                    <tfoot class="font-weight-bold bg-info">
                        <td colspan="2" class="text-right pr-4">Total Amount</td>
                        <td class="text-right pr-3">{{ number_format($net_total_paid,2) }}</td>
                        <td class="text-right pr-3">{{ number_format($officenet_approve_pending,2) }}</td>
                        <td class="text-right pr-3">{{ number_format($net_approve_pending,2) }}</td>
                        <td class="text-right pr-3">{{ number_format($net_over_pending,2) }}</td>
                        <td class="text-right pr-3">{{ number_format($net_payment_pending,2) }}</td>
                        <td class="text-right pr-3">{{ number_format($net_hold_amount,2) }}</td>
                    </tfoot> 
                </tbody>
            </table>
        </div>
    </div>

    <div class="row table-bg my-2 result_sec d-none">
        <div class="col-md-12 result_show"></div>
    </div>

    {{-- paid cash requisition modal --}}
    <div class="modal fade" id="paidcash_details" tabindex="-1" role="dialog" aria-labelledby="paidcash_details" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                  <h4 class="pb-0 mb-0">Paid Cash Requisition Details</h4>         
                  <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body mt-0 pt-0 scrollmx">
                    <div class="row paid_result"></div>            
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- pending cash requisition modal --}}
    <div class="modal fade" id="cash_pending_details" tabindex="-1" role="dialog" aria-labelledby="cash_pending_details" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                  <h4 class=" pb-0 mb-0 modalTitle"></h4>         
                  <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                @if(Auth::user()->user_type == 'management')
                    <form action="{{ route('apps-report.cash-requisition-approve') }}" method="post" id="approveForm" >
                @endif
                @csrf
                <div class="modal-body mt-0 pt-0 scrollmx">
                    <div class="row cash_pending_result"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                @if(Auth::user()->user_type == 'management')
                    <button type="button" class="btn btn-primary approveBtn d-none" onclick="approvef()" >Approve</button>                    
                    <button type="button" class="btn btn-primary nonApproveBtn d-none" onclick="non_approvef()">Unauthorized</button>
                    </div>
                    </form>
                @else
                    </div>        
                @endif
            </div>
        </div>
    </div>


    {{-- details cash modal --}}
    <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                  <h4 class=" pb-0 mb-0" id="">Cash Requisition Details</h4>         
                  <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body mt-0 pt-0 cash_details_result">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- image  modal --}}
    <div class="modal fade" id="imgModal" tabindex="-1" role="dialog" aria-labelledby="imgModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" id="imgModalbor" role="document">
            <div class="modal-content">
                <div class="modal-header">
                  <h4 class=" pb-0 mb-0">Image View</h4> 
                  <p class="d-inline-block  p-0 mb-0 font-weight-bold text-right"  onclick="imagerotef()">Rotate 90deg</p>
                  <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body mt-0 pt-0 img_modal text-center" style="min-height: 800px;">
                    <div><img src="" class="big_img" alt=""></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <!-- Jquery DataTable Plugin Js -->
    <script src="{{ asset('/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{ asset('/js/bootstrap-datepicker.js')}}"></script>
    <script type="text/javascript">
        $('#cashTable').DataTable({
            "pageLength": 100
        });        
        var token = $('#token').val();

        $('.from_date').datepicker({  
            format: 'dd-mm-yyyy'
        });

        $('.to_date').datepicker({  
            format: 'dd-mm-yyyy'
        });

        
        // cash requisition search function start
        function searchf() {
            var data = $('#searchForm').serialize();
            $.ajax({
                type:"post",
                url:"{{ route('apps-report.search-cash-requisition') }}",
                data:data,
                success:function(result){
                    $('.default').addClass('d-none').html('');
                    $('.result_show').html(result);
                    $('.result_sec').removeClass('d-none');
                    $('#requisitionSearchTable').DataTable({
                        "pageLength": 100
                    });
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

        function emp_id_boxf(){
            if (!$(this).is('checked')){
                $("#emp_id").val('');
                searchf();
            }
        }

        function requisition_type_boxf(){
            if (!$(this).is('checked')){
                $("#requisition_type").val('');
                searchf();
            }
        }

        $('#from_date').change(function() {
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

        function emp_idf() {
            var emp_id_value = $("#emp_id").val();
            if (emp_id_value.length != 0){
                $("#emp_id_box").prop('checked', true);
                $("#emp_id_box").val(emp_id_value);
            } else{
                $("#emp_id_box").prop('checked', false);
            }
            searchf();
        }
        function requisition_typef(type) {
            var requisition_type_value = $("#requisition_type").val();
            if (requisition_type_value.length != 0){
                $("#requisition_type_box").prop('checked', true);
                $("#requisition_type_box").val(requisition_type_value);
            } else{
                $("#requisition_type_box").prop('checked', false);
            }
            searchf();
            
        }
        // cash requisition search function end


        // cash requisition approve function CR-2021120218
        function approvef(){
            swal({
                title: "Are you sure?",
                text: "You want to approve.",
                icon: "warning",
                buttons: true,
                dangerMode: false,
            }).then((approveConfirm) => {
                if (approveConfirm) {        
                    if ($('.check').is(':checked')) {
                        $('#approveForm').submit();
                    }else{
                        swal({
                          title: "Required",
                          text: "Cash Requisition is required",
                          icon: "warning",
                        })
                    }
                }
            });    
        }

        // cash requisition non approve/unauthorized function
        function non_approvef(){
            swal({
                title: "Are you sure?",
                text: "You want to non approve.",
                icon: "warning",
                buttons: true,
                dangerMode: false,
            }).then((approveConfirm) => {
                if (approveConfirm) {        
                    if ($('.check').is(':checked')) {
                        var data = $('#approveForm').serialize();
                        $.ajax({
                            type:"post",
                            url:"{{ route('apps-report.cash-requisition-non-approve') }}",
                            data:data,
                            success:function(result){
                                if (result == 0) {
                                    swal("Cash Requisition unauthorized fail!", {
                                        icon: "warning",
                                    });
                                }else{
                                    location.reload();
                                    swal("Cash Requisition unauthorized successfully!", {
                                        icon: "success",
                                    });
                                }
                            }
                        });
                    }else{
                        swal({
                          title: "Required",
                          text: "Cash Requisition is required",
                          icon: "warning",
                        })
                    }
                }
            });    
        }

        // cash image modal open function
        function bigimgf(img) {
            $('.big_img').attr("src",img);
            $('#imgModal').modal('show');
            $(".big_img").css({'transform': 'rotate(0deg)'});
        }

        // paid cash details function
        function paid_detailsf(emp_id) {
            var form_data = $('#searchForm').serialize();
            // console.log(form_data);
            $.ajax({
                type:"post",
                url:"{{ route('apps-report.paid-cash-requisition-details') }}",
                // data:{
                //     'form_data': form_data, 'details_emp_id':emp_id, '_token':token,
                // },
                data: $('#searchForm').serialize() + '&details_emp_id=' + emp_id,
                success:function(resultTable){
                    $('.paid_result').html(resultTable);
                    $('#paidcash_details').modal('show');
                }
            });
        }

        // approve pending cash details function
        function offcieApprove_pendingf(emp_id) {
            $.ajax({
                type:"post",
                url:"{{ route('apps-report.approve-pending-cash-requisition-details') }}",
                data: $('#searchForm').serialize() + '&details_emp_id=' + emp_id + '&type=' + 'office_expenses_requisition',
                success:function(result){
                    $('.cash_pending_result').html(result);
                    $('#cash_pending_details').modal('show');
                    $('.modalTitle').text('Approve Pending Cash Requisition Details')
                    $('.approveBtn').removeClass('d-none')
                    $('.nonApproveBtn').addClass('d-none')
                }
            });
        }

        // approve pending cash details function
        function approve_pendingf(emp_id) {
            $.ajax({
                type:"post",
                url:"{{ route('apps-report.approve-pending-cash-requisition-details') }}",
                data: $('#searchForm').serialize() + '&details_emp_id=' + emp_id + '&type=' + 'Individual',
                success:function(result){
                    $('.cash_pending_result').html(result);
                    $('#cash_pending_details').modal('show');
                    $('.modalTitle').text('Approve Pending Cash Requisition Details')
                    $('.approveBtn').removeClass('d-none')
                    $('.nonApproveBtn').addClass('d-none')
                }
            });
        }
        
        // over payment pending cash details function
        function over_pendingf(emp_id) {
            $.ajax({
                type:"post",
                url:"{{ route('apps-report.over-payment-pending-cash-requisition-details') }}",
                data: $('#searchForm').serialize() + '&details_emp_id=' + emp_id,
                success:function(result){
                    $('.cash_pending_result').html(result);
                    $('#cash_pending_details').modal('show');
                    $('.modalTitle').text('Over Payment Pending Cash Requisition Details')
                    $('.approveBtn').removeClass('d-none')
                    $('.nonApproveBtn').addClass('d-none')
                }
            });
        }

        // payment pending cash details function
        function payment_pendingf(emp_id) {
            $.ajax({
                type:"post",
                url:"{{ route('apps-report.payment-pending-cash-requisition-details') }}",
                data: $('#searchForm').serialize() + '&details_emp_id=' + emp_id,
                success:function(result){
                    $('.cash_pending_result').html(result);
                    $('#cash_pending_details').modal('show');
                    $('.modalTitle').text('Payment Pending Cash Requisition Details')
                    $('.approveBtn').addClass('d-none')
                    $('.nonApproveBtn').removeClass('d-none')
                }
            });
        }

        // hold payment cash details function
        function hold_paymentf(emp_id) {
            $.ajax({
                type:"post",
                url:"{{ route('apps-report.hold-payment-cash-requisition-details') }}",
                // data:{
                //     'emp_id':emp_id, '_token':token,
                // },
                data: $('#searchForm').serialize() + '&details_emp_id=' + emp_id,
                success:function(result){
                    $('.cash_pending_result').html(result);
                    $('#cash_pending_details').modal('show');
                    $('.modalTitle').text('Hold Cash Requisition Details')
                    $('.approveBtn').addClass('d-none')
                    $('.nonApproveBtn').addClass('d-none')
                }
            });
        }

        // all select function
        function all_selectf(){
            if ($('.all_check').is(':checked')) {
                $('.check').prop( "checked", true );
            }else{
                $('.check').prop( "checked", false );
            }
        }

        // cash requisition details function
        function detailsf(req_id) {
            $.ajax({
                type:"post",
                url:"{{ route('apps-report.cash-requisition-details') }}",
                data:{
                  'req_id':req_id, '_token':token,
                },
                success:function(result){
                    $('.cash_details_result').html(result);
                    $('#detailsModal').modal('show');
                }
            });
        }


    </script>
@endpush