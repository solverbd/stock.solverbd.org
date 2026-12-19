@extends('layouts.master')

@section('title', 'Report | Service Report')

@push('css')
  <!-- JQuery DataTable Css -->
   
    <link href="{{ asset('css/jquery.dataTables.min.css')}}" rel="stylesheet">
    <style>
      @media print {
          .print_area {
            margin: 0;
            border: initial;
            border-radius: initial;
            width: initial;
            min-height: initial;
            box-shadow: initial;
            background: initial;
            
          }
        }
    </style>
@endpush

@section('search')
  
@endsection

@section('breadcrumb')
  <div class="app-title py-2">
    <div>
      <h1><i class="fa fa-th-list"></i> Service Schedule Report </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item active">Service report</li>
      <li class="breadcrumb-item"><a href="{{ route('apps-report.refresh-schedule') }}" class="btn-sm btn-primary" >&nbsp;&nbsp;&nbsp;Refresh from Apps</a></li>
    </ul>
  </div>
@endsection
@section('filtering')

@endsection

@section('content') 

  <input type="hidden" value="{{ csrf_token() }}" id="token">

  <div class="row table-bg mt-2 p-3">

    <table class="table table-responsive tabled  table-hover col-md-12 default print_area" id="print_area" >      

        @foreach($schedule as $factory_id=>$gdata)
          @php
            $company_id = Auth::user()->company_id;
            $factory_datas = App\Model\Schedule_detail_view::where('company_id', $company_id)->where('factory_id', $factory_id)->orderBy('date')->orderBy('create_time')->whereBetween('date', [$from_date, $to_date])->groupBy('emp_id')->get();  

          @endphp

          @foreach($factory_datas as $keyf=>$fdata)
            @php
              
              $messages = App\Model\Service_group_chat::with('job')->where('company_id', $company_id)->whereBetween('date', [$from_date, $to_date])->orderBy('creating_time')->where('sender_id', $fdata->emp_id)->get();
                 
            @endphp

            @foreach($messages as  $msg_key =>$msg)
              @if($msg_key == 0)
                <tr rowspan="{{ count($factory_datas) }}">
                  <td colspan="3"  class="align-middle border border-dark text-center" >{{ $fdata->first_name }} {{ $fdata->middle_name }} {{ $fdata->last_name }}</td>
                  <td  class="align-middle border border-dark text-center" >{{ $fdata->factory_name }}</td>
                </tr>
                <tr>
                  <th class="align-middle border border-dark text-center" >Date</th>
                  <th class="align-middle border border-dark text-center" >Job</th>
                  <th class="align-middle border border-dark text-center" >Time</th>
                  <th class="align-middle border border-dark text-center" >Message</th>
                </tr>
              @endif
              <tr style="border-bottom: 1px solid;">
               
                <td colspan="1" class="align-middle border border-dark text-center" >{{ date_format(date_create($msg->date),"d-m-Y") }}</td>                

                <td class="align-middle border border-dark text-center" >{{ $msg->job? $msg->job->name:''}}</td>                
                <td class="align-middle border border-dark text-center" >{{ $msg->time }}</td>                
                <td class="align-middle border border-dark text-center" >{{ $msg->message }}</td>                
              </tr>

              
            @endforeach
          @endforeach
        
        @endforeach
      </tbody>
    </table>
  </div>


  <div class="row table-bg mt-2 p-3">

    {{-- {{ print_r($schedule) }} --}}
    <table class="table table-responsive tabled table-striped  table-hover col-md-12 result_show" ></table> 
  </div>


  <div class="modal fade" id="chat_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" id="">Chat Details
          </h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body mt-0 pt-0"
          >
          <div class="row">
            <div class="col-md-12">
               <h5 class="" >
                <span>Factory: </span><span class="show_factory d-inline  " ></span><br>
                <span>Employee: </span><span class="show_employee d-inline  " ></span> <br>
                <span>Date: </span><span class="show_date d-inline  " ></span> 
              </h5>
            </div>
            <div class="col-md-12">
              <table class="table table-hover table-striped" >
                <thead class="text-center" >
                  <th>SL#</th>
                  <th>Time</th>
                  <th>Details</th>
                  <th>Picture</th>
                  <th>Location</th>
                </thead>
                <tbody class="chat_result" ></tbody>
              </table>
            </div> 
          </div>
          
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
        </div>
      </div>
    </div>
  </div>


   <div class="modal fade" id="imgModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class=" pb-0 mb-0" id="">Image
          </h4>         
          <button type="button" class="close pb-0 mb-0" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body mt-0 pt-0 m-auto text-center"
          >
          <img class="big_img" src="" alt="">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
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
  $('.from_date').datepicker({  
    format: 'dd-mm-yyyy'
  });
  $('.to_date').datepicker({  
    format: 'dd-mm-yyyy'
  });

  /// chat details function
  function chatf(id) {
    var date = $('.chat_date'+id).val();
    var employee = $('.chat_emp'+id).val();
    var factory = $('.chat_factory'+id).val();
    var emp_id = $('.emp_id'+id).val();
    console.log(date);
    console.log(employee);
    console.log(factory);
    console.log(emp_id);
    console.log(id);
    $.ajax({
      type:"post",
      url:"{{ route('apps-report.chat-details') }}",
      data:{
        'emp_id':emp_id, 'date':date, '_token':token,
      },
      success:function(result){
        
        $('.show_factory').text(factory);
        $('.show_employee').text(employee);
        $('.show_date').text(date);
        $('.chat_result').html(result);
        $('#chat_details').modal('show');
        
      }
    });
  }


  function bigimgf(img) {
    $('.big_img').attr("src",img);
    $('#imgModal').modal('show');
    console.log(img);
  }


  ///schedule search function
  function searchf() {
    var data = $('#searchForm').serialize();
    $.ajax({
      type:"post",
      url:"{{ route('apps-report.search-schedule') }}",
      data:data,
      success:function(result){
        $('.default').addClass('d-none').html('');
        $('.result_show').html(result);
      }
    });
    
  }


  function factoryf(factory_id) {
    if (factory_id == '') {     
      $('.check_factory').val('');      
    }else{
      if ($('.check_factory').is(':checked')) {
        $('.check_factory').val(factory_id);
      }else{
        $('.check_factory').val('');
      }
    }
  }  

  function employeef(emp_id) {
    if (emp_id == '') {     
      $('.check_emp').val('');      
    }else{
      if ($('.check_emp').is(':checked')) {
        $('.check_emp').val(emp_id);
      }else{
        $('.check_emp').val('');
      }
    }
  }  

  function categoryf(category_id) {
    if (category_id == '') {     
      $('.check_category').val('');      
    }else{
      if ($('.check_category').is(':checked')) {
        $('.check_category').val(category_id);
      }else{
        $('.check_category').val('');
      }
    }
  }

  function jobf(job_id) {
    if (job_id == '') {     
      $('.check_job').val('');      
    }else{
      if ($('.check_job').is(':checked')) {
        $('.check_job').val(job_id);
      }else{
        $('.check_job').val('');
      }
    }
  }


  $(".check_factory").change(function(){
    if ($('.check_factory').is(':checked')) {
      var factory_id = $('.factory_id').val();
      $('.check_factory').val(factory_id);
    }else{
      $('.check_factory').val('');
      $('.factory_id').val('');
    }
  });  


  $(".check_emp").change(function(){
    if ($('.check_emp').is(':checked')) {
      var emp_id = $('.emp_id').val();
      $('.check_emp').val(emp_id);
    }else{
      $('.check_emp').val('');
      $('.emp_id').val('');
    }
  });  



  $(".check_category").change(function(){
    if ($('.check_category').is(':checked')) {
      var category_id = $('.category_id').val();
      $('.check_category').val(category_id);
    }else{
      $('.check_category').val('');
      $('.category_id').val('');
    }
  });


  $(".check_job").change(function(){
    if ($('.check_job').is(':checked')) {
      var job_id = $('.job_id').val();
      $('.check_job').val(job_id);
    }else{
      $('.check_job').val('');
      $('.job_id').val('');
    }
  });


  

function printf(argument) {
  $(".print_area").show();
      window.print();
}
  

</script>

@endpush