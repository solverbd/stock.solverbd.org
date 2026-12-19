@extends('layouts.master')

@section('title', 'Report | Money Distribution Report')

@push('css')
   <style>
        .page{        
            /*width: 21cm;
            height: 37cm;*/
            /*padding-left: 1cm;*/
            border-radius: 5px;
            background: white;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            margin: 0 auto;      
        }

        .table td{
            border: 1px solid;
        }

        @page {
            /*margin-left: 10px;*/
            margin-top: 15px;
        }

        @page :top {
            margin-top: 10px;
        }

        @media print {
            .page {
              margin-top:10px;
              border: initial;
              border-radius: initial;
              width: initial;
              min-height: initial;
              box-shadow: initial;
              background: initial;
              page-break-after: always;
            }
        }
    </style>
@endpush

@section('search')
  
@endsection

@section('breadcrumb')
    <div class="app-title">
        <div>
          <h1><i class="fa fa-th-list"></i>Money Distribution Report</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
          <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
          <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
          <li class="breadcrumb-item active">Money Distribution Report</li>
        </ul>
    </div>
@endsection

@section('content')
    <div class="page">
        <div class="col-md-12 " id="page">
            <h2 class="text-center">
              <span style="border-bottom: 1px solid" >Money Distribution Report</span>
            </h2>
            <h3> 
                <button type="button" class="btn btn-sm btn-primary px-1 print"><i class="fa fa-print" aria-hidden="true"></i> Print</button>        
                <button type="button" class="btn btn-sm btn-primary px-1 create_pdf"><i class="fa fa-file-pdf-o" aria-hidden="true"></i> PDF</button>        
                <button type="button" class="btn btn-sm btn-primary px-1 exportToExcel"><i class="fa fa-file-excel-o" aria-hidden="true"></i> Excel</button>        
            </h3>

            <table class="table table-hover table-bordered table-striped" id="leaveTable">
                <thead class="font-weight-bold bg-primary" >
                    <tr>
                        <th class="align-middle text-center">SL#</th>
                        <th class="align-middle">Receipt No</th>
                        <th class="align-middle">Receipt Date</th>
                        <th class="align-middle">Factory</th>
                        <th class="align-middle">Purpose</th>
                        <th class="align-middle">Distribution Type & Account</th>
                        <th class="align-middle text-center">Vat Deducted</th>
                        <th class="align-middle text-center">Tex Deducted</th>
                        <th class="align-middle text-center">Cash Distribution</th>
                        <th class="align-middle">Other Distribution</th>
                        <th class="align-middle text-center">Total Amount</th>
                    </tr>
                </thead>
                <tbody class="result_show">
                    @foreach($receipt_month as $key=>$data_month)
                        <tr><td class="align-middle font-weight-bold" colspan="11">{{ date("F - Y", strtotime($data_month->month_year)) }}</td></tr>
                        @php
                            $company_id = Auth::user()->company_id;
                            if(isset($payment_no)){
                                $money_distribution = App\Model\Money_receipt::with('distribution', 'distribution_others')->where('company_id', $company_id)->where('receipt_no', $payment_no->receipt_no)->whereMonth('receipt_date', $data_month->month)->whereYear('receipt_date', $data_month->year)->get();
                            }

                            if(isset($money_receipt)){
                                $money_distribution = App\Model\Money_receipt::with('distribution', 'distribution_others')->where('company_id', $company_id)->where('receipt_no', $money_receipt->receipt_no)->whereMonth('receipt_date', $data_month->month)->whereYear('receipt_date', $data_month->year)->get();
                            }

                            if(isset($receipt_no)){
                                $money_distribution = App\Model\Money_receipt::with('distribution', 'distribution_others')->where('company_id', $company_id)->whereIn('receipt_no', $receipt_no)->whereMonth('receipt_date', $data_month->month)->whereYear('receipt_date', $data_month->year)->get();
                                
                            }
                            $total_cash_amount = 0;
                            $total_other_amount = 0;
                            $total_amount = 0;
                        @endphp

                        @if(isset($money_distribution))
                            @if(count($money_distribution) > 0)
                                @foreach($money_distribution as $key=>$data)
                                    <tr>
                                        <td class="align-middle text-center">{{ ++$key }}</td>
                                        <td class="align-middle">{{ $data->receipt_no }}</td>
                                        <td class="align-middle text-capitalize">{{ date('M d, Y', strtotime($data->receipt_date)) }}</td>
                                        <td class="align-middle">{{ $data->factory->company_name }} </td>
                                        <td class="align-middle">{{ $data->purpose }}</td>
                                        <td class="align-middle">
                                            @if($data->payment_type == 'cash')
                                                {{ $data->payment_type }}
                                            @else
                                                @foreach ($data->distribution_others as $key_other => $other)
                                                    @if ($other->distribution_type == 'bank')
                                                        {{ $other->bank->bank_name }}; {{ $other->bank->account_name }} <br> {{ $other->bank->account_no }}<br>
                                                    @else
                                                        {{ $other->mobile->account_name }} <br> {{ $other->mobile->account_no }}
                                                    @endif
                                                @endforeach
                                            @endif
                                        </td>
                                        <td class="align-middle text-right">{{ $data->vat_deduct }}</td>
                                        <td class="align-middle text-right" > {{ $data->bad_debt }} </td>
                                        <td class="align-middle text-right">
                                            @if(isset($data->distribution->cash_amount))
                                                {{ number_format($data->distribution->cash_amount,2) }}
                                            @else
                                                ----
                                            @endif
                                        </td>
                                        <td class="align-middle text-right">
                                            @if(isset($data->distribution->cash_amount))
                                                {{ number_format($data->distribution->other_amount,2) }}
                                            @else
                                                ----
                                            @endif
                                        </td>
                                        <td class="align-middle text-right">{{ number_format($data->amount,2) }}</td>
                                    </tr>
                                    @php
                                        if(isset($data->distribution->cash_amount)){
                                            $total_cash_amount += $data->distribution->cash_amount;
                                            $total_other_amount += $data->distribution->other_amount;
                                        }else{
                                            $total_cash_amount += 0;
                                            $total_other_amount += 0;
                                        }
                                        $total_amount += $data->amount;
                                    @endphp
                                @endforeach
                                <tr>
                                    <td class="align-middle text-right font-weight-bold" colspan="8">Total Amount:</td>
                                    <td class="align-middle text-right">{{ number_format($total_cash_amount,2) }}</td>
                                    <td class="align-middle text-right">{{ number_format($total_other_amount,2) }}</td>
                                    <td class="align-middle text-right">{{ number_format($total_amount,2) }}</td>
                                </tr>
                            @else
                                <tr><th colspan="11" class="text-center">Result Not Found!!!</th></tr>
                            @endif
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('js')
    <!-- Jquery DataTable Plugin Js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.5/jspdf.min.js"></script>
    <!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script> -->
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script> --}}
    <script src="{{ asset('/js/print.min.js')}}"></script>
    <script>
        jQuery(document).bind("keyup keydown", function(e){
            if(e.ctrlKey && e.keyCode == 80){
              alert('Please click print button for print');
              return false;
            }
        });

        $(".page").show();
        // window.print();

        $('.print').on('click', function () {  
            window.print();
        });
        
        // window.onafterprint = function(){                   
        //  window.close();          
        // }

        $(".exportToExcel").click(function(e){
            let file = new Blob([$('.page').html()], {type:"application/vnd.ms-excel"});
            let url = URL.createObjectURL(file);
            let a = $("<a />", {
                href: url,
                download: "filename.xls"}).appendTo("body").get(0).click();
            e.preventDefault();
        });

        $(document).ready(function () {  
            var form = $('.page'),  
            cache_width = form.width(),  
            a4 = [595.28, 841.89]; // for a4 size paper width and height  

            $('.create_pdf').on('click', function () {  
                $('body').scrollTop(0);  
                createPDF();  
            });  
            
            function createPDF() {  
                getCanvas().then(function (canvas) {  
                    var  
                     img = canvas.toDataURL("image/png"),  
                     doc = new jsPDF({  
                         unit: 'px',  
                         format: 'a4'  
                     });  
                    doc.addImage(img, 'JPEG', 20, 20);  
                    doc.save('money-distribution-search-report.pdf');  
                    form.width(cache_width);  
                });  
            }  
              
            function getCanvas() {  
                form.width((a4[0] * 1.33333) - 80).css('max-width', 'none');  
                return html2canvas(form, {  
                    imageTimeout: 2000,  
                    removeContainer: true  
                });  
            }
        });

        // var doc = new jsPDF();
        // var specialElementHandlers = {
        //     '#editor': function (element, renderer) {
        //         return true;
        //     }
        // };

        // $('.create_pdf').click(function () {
        //     doc.fromHTML($('.page').html(), 15, 15, {
        //         'width': 170,
        //             'elementHandlers': specialElementHandlers
        //     });
        //     doc.save('sample-file.pdf');
        // });
    </script>
@endpush