@extends('layouts.master')

@section('title', 'Report | Profit Report')

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i>Profit Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Profit report</li>
    </ul>
  </div>
@endsection

@section('content')  
  <input type="hidden" value="{{ csrf_token() }}" id="token">

  <form action="" method="post" id="searchForm" class="mt-2 p-2 row" >
    @csrf 
    <div class="col-md-12">
      <div class="row table-bg p-3" >
        <div class="col-md-3 date_section ">
          <div class="from-group">
            <label class="font-weight-bold mb-0" >Sale Type:</label>
            <select name="" class="form-control sale_type" >
              <option value="all">All Sale</option>
              <option value="regular">Regular Sale</option>
              <option value="investment">Investment Sale</option>
            </select>
          </div>
        </div> 
        <div class="col-md-3 date_section ">
          <div class="from-group">
            <label class="font-weight-bold mb-0" >From Date:</label>
            <input type="text" class="form-control date from_date" name="from_date" value="{{ date('d-m-Y') }}" >
          </div>
        </div> 
        <div class="col-md-3 date_section ">
          <div class="from-group">
            <label class="font-weight-bold mb-0" >To Date:</label>
            <input type="text" class="form-control date to_date" name="to_date" value="{{ date('d-m-Y') }}" >
          </div>
        </div> 
      </div>
    </div>
    {{-- <div class="col-md-6" id="brand" >
      <div class="form-group " >
          <label for="brand_id" class="font-weight-bold">Select Brand : </label>              
          <select name="brand_id" id="brand_id" class="form-control brand_id" onchange="brandf(value)" >
            <option value="">Select brand</option>
            @foreach($brand as $key => $data)
              <option value="{{ $data->brand_id }}">{{ $data->brand_name }}</option>
            @endforeach
          </select>                
      </div>
    </div> --}}
    <div class="col-md-12">
      <div class="row table-bg mt-3 p-2">               
            {{-- <button type="button" class="btn col btn-primary product_btn" onclick="search_catf()" >Search</button>         --}}
            {{-- <button type="button" class="btn col btn-primary product_btn ml-1 mt-1" onclick="mwsppf()" >Month Wise Spare Parts Print</button>         --}}
            {{-- <button type="button" class="btn col btn-primary product_btn ml-1 mt-1" onclick="brandwsppf()" >Brand Wise Spare Parts Print</button>         --}}
            {{-- <button type="button" class="btn col btn-primary product_btn ml-1 mt-1" onclick="otherswsppf()" >Others Spare Parts Print</button>         --}}
            {{-- <button type="button" class="btn col btn-primary product_btn ml-1 mt-1" onclick="repairswsppf()" >Repair Spare Parts Print</button>         --}}
            {{-- <button type="button" class="btn col btn-primary product_btn ml-1 mt-1" onclick="profitPerf()" >Product Profit Percentage Print</button>         --}}
            {{-- <button type="button" class="btn col btn-primary product_btn ml-1 mt-1" onclick="profitProSubcaf()" >Product Sub Category wise Profit Percentage Print</button>         --}}
            {{-- <button type="button" class="btn col btn-primary product_btn ml-1 mt-1" onclick="profitbillf()" >Bill wise Profit Print</button>   --}}
            {{-- <button type="button" class="btn col btn-primary product_btn ml-1 mt-1" onclick="receiveBillprofitbillf()" >Bill Amount Received Bill wise Profit Print</button> --}}
            {{-- <button type="button" class="btn col btn-primary product_btn ml-1 mt-1" onclick="billPrintf()" >Date and Factory wise Bill Print</button>   --}}
            <button type="button" class="btn col btn-primary product_btn ml-1 mt-1 mb-2" onclick="billcommissiondisf()" >Full Bill Amount Received Profit Commission (New Bill)</button>
            <button type="button" class="btn col btn-primary product_btn ml-1 mt-1 mb-2" onclick="billcommissiondisRepairf()" >Full Bill Amount Received Profit Commission (Repair Bill)</button>
            <button type="button" class="btn col btn-primary product_btn ml-1 mt-1 mb-2" onclick="fullBillSoftwaref()" >Full Bill Amount Received Profit Commission (Software Purpose Bill)</button>
            <button type="button" class="btn col btn-primary product_btn ml-1 mt-1 mb-2" onclick="halfBillcommissiondisf()" >Half Bill Amount Received Profit Commission (New Bill)</button>
            <button type="button" class="btn col btn-primary product_btn ml-1 mt-1 mb-2" onclick="halfBillcommissiondisRepairf()" >Half Bill Amount Received Profit Commission (Repair Bill)</button>
            <button type="button" class="btn col btn-primary product_btn ml-1 mt-1 mb-2" onclick="halfBillSoftwaref()" >Half Bill Amount Received Profit Commission (Software Purpose Bill)</button>
            <button type="button" class="btn col btn-primary product_btn ml-1 mt-1 mb-2" onclick="OldBillprintf()" >Old Bill Payment Report (Old Bill)</button>
          
      </div>
    </div>
  </form>

@endsection

@push('js')
  <script src="{{ asset('/js/bootstrap-datepicker.js') }}"></script>
  <script>    
    $('.date').datepicker({ 
       format: 'dd-mm-yyyy'
     });
    var token = $('#token').val();

      /// stock search funtion
    function search_catf() {
      var data = $('#searchForm').serialize();
      $.ajax({
        type:"post",
        url:"{{ route('report.sales-report-search') }}",
        data:data,
        success:function(result){
          $('.bill_result').html(result);
          $('.default').addClass('d-none');
          $('#resultTable').DataTable();
        }
      });
    }

    function profitPercentagef() {
       var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      $.ajax({
        type:"post",
        url:"{{ route('report.profit_percentage_jsonall') }}",
        data:{
          'from_date':from_date, 'to_date':to_date, '_token':token,
        },
        success:function(result){
          $('.result').html(result);
          console.log(result);
        }
      });
    }

      /// stock search funtion
    function mwsppf() {
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      window.open("/report/prifit-report-monthwise-print/"+from_date+"/"+to_date);
    }

          /// stock search funtion
    function brandwsppf() {
      var brand_id = $('.brand_id').val();
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      window.open("/report/prifit-report-brandwise-print/"+from_date+"/"+to_date+"/"+brand_id);
    }

          /// stock search funtion
    function otherswsppf() {
      var brand_id = $('.brand_id').val();
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      window.open("/report/prifit-report-otherwise-print/"+from_date+"/"+to_date);
    }

           /// stock search funtion
    function repairswsppf() {
      var brand_id = $('.brand_id').val();
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      window.open("/report/prifit-report-repairwise-print/"+from_date+"/"+to_date);
    }

    function profitPerf() {
      var brand_id = $('.brand_id').val();
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      window.open("/report/prifit-report-percentage-print/"+from_date+"/"+to_date);
    }

    function profitProSubcaf() {      
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      window.open("/report/prifit-report-product-subcatwise-print/"+from_date+"/"+to_date);
    }

    function profitbillf() {      
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      window.open("/report/prifit-report-product-billwise-print/"+from_date+"/"+to_date);
    }    
    
    function receiveBillprofitbillf() {      
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      window.open("/report/prifit-report-received-billwise-print/"+from_date+"/"+to_date);
    }
    
    function billPrintf() {      
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      window.open("/report/prifit-report-bill-billwise-print/"+from_date+"/"+to_date);
    }  
    
    function billcommissiondisf() {      
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      var sale_type = $('.sale_type').val();
      // window.open("/report/profit-report-commission-distribution-print/"+from_date+"/"+to_date);
      window.open("/report/fullbill-commission-report/"+sale_type+'/'+from_date+"/"+to_date);
    }    
    
    function billcommissiondisRepairf() {      
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      var sale_type = $('.sale_type').val();
      // window.open("/report/profit-report-repair-commission-distribution-print/"+from_date+"/"+to_date);
      window.open("/report/fullbill-repair-commission-report/"+sale_type+'/'+from_date+"/"+to_date);
    }


    function halfBillcommissiondisf() {      
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      var sale_type = $('.sale_type').val();
      // window.open("/report/profit-report-half-commission-distribution-print/"+from_date+"/"+to_date);
      window.open("/report/halfbill-commission-report/"+sale_type+'/'+from_date+"/"+to_date);
    }
    
    
    function halfBillcommissiondisRepairf() {      
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      var sale_type = $('.sale_type').val();
      window.open("/report/halfbill-repair-commission-report/"+sale_type+'/'+from_date+"/"+to_date);
    }

    function OldBillprintf() {      
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      var sale_type = $('.sale_type').val();
      window.open("/report/profit-report-old-bill-print/"+sale_type+'/'+from_date+"/"+to_date);
    }


    function fullBillSoftwaref() {      
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      var sale_type = $('.sale_type').val();
      // window.open("/report/profit-report-software-full-commission-print/"+from_date+"/"+to_date);
      window.open("/report/fullbill-software-commission-report/"+sale_type+'/'+from_date+"/"+to_date);
    }

    function halfBillSoftwaref() {      
      var from_date = $('.from_date').val();
      var to_date = $('.to_date').val();
      var sale_type = $('.sale_type').val();
      // window.open("/report/profit-report-software-half-commission-print/"+from_date+"/"+to_date);
      window.open("/report/halfbill-software-commission-report/"+sale_type+'/'+from_date+"/"+to_date);
    }
  </script>

@endpush