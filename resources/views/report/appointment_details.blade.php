@extends('layouts.master')

@section('title', 'Report | Quotation Details')

@push('css')

   <style>


      .page{        
        width: 21cm;
        height: 37cm;
        padding-bottom: 1.50cm;
        padding-top: 1.50cm;
        padding-left:3cm;
        padding-right:3cm;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        margin: 0 auto;      
      }

      .header{        
        width: 100%;
        height: 7.50cm;
      }

      .page2 .header{
        width: 100%;
        height: 2.50cm;
      }

      .content{        
        width: 100%;
        height: 26.50cm;
        background: ;
              
      }

      .page2 .content{
        width: 100%;
        height: 31cm;
        background: ;
      }

      .content p{
        line-height: 31px;
        text-align: justify;
      }

      .footer{        
        width: 100%;
        height: 2cm;           
      }

      .banner{
        width: 100%;
        border-bottom: 1px solid;
        height: 2.30cm;
      }



      
       @page {
        size: A4;
        margin: 0;
      }

      @media print {
        .page {
          margin: 0;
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
      <h1><i class="fa fa-th-list"></i> Quotation Details </h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="{{ route('.') }}">Home</a></li>
      <li class="breadcrumb-item"><a href="{{ route('report.quotation_report') }}">Quotation report</a></li>
      <li class="breadcrumb-item active">Quotation details</li>
    </ul>
   
  </div>
@endsection

@section('content')
  
    <div class="page" >
      <div class="header">
        <div class="banner">
          <div style="display: block; width: 100%">
            <!--<img src="{{ asset('/images/logo/solver_header.jpg') }}" alt="" height="60px" width="210px" style="float: right; margin-left: 10px;" >-->
            <img src="{{ asset('/images/logo/logo.jpg') }}" alt="" height="80px" width="400px" style="float: right;">
          </div>
          <!--<div style="display: block; float: right; width: 100%;">-->
          <!--  <span style="float: right; margin-right: 35px; font-size: 17px; color: #7f00ffad;">Technology solution</span>-->
          <!--</div>-->
        </div>
        <div class="2nd" style="width: 100%; height: 1cm;">
          <div class="2nd-left" style="width: 50%; float: left; font-weight: bold; font-size: 17px;">
            @php
                $date = new DateTime($employee->join_date);
                $day_j = DATE_FORMAT($date, 'd');
                $day_j = $day_j - 2;
                $month_j = DATE_FORMAT($date, 'm');                
                $year_j = DATE_FORMAT($date, 'Y');
                if ($day_j < 1) {
                  $month_j = $month_j - 1;
                  if ($month_j == 0) {
                    $month_j = 12;
                    $year_j = $year_j -1;
                  }
                  $day = cal_days_in_month(CAL_GREGORIAN,$month_j,$year_j);
                  $day = $day-1;
                  $apj_date = new DateTime($day.'-'.$month_j.'-'.$year_j);
                  $app_date = DATE_FORMAT($apj_date, 'F d, Y');
                }else{
                  $apj_date = new DateTime($day_j.'-'.$month_j.'-'.$year_j);
                  $app_date = DATE_FORMAT($apj_date, 'F d, Y');
                }

                $valid = strtotime ( '+3 year' , strtotime($app_date )) ;
                $valid_date = date('F d, Y' , $valid );


            @endphp
            Date: {{ $app_date }}
          </div>

          <div class="2nd-right" style="width: 50%; float: right; text-align: right;">
            <p style="padding: 0; margin: 0; line-height: 18px; font-weight: bold; font-size: 17px;">SOLREF: {{ $employee->emp_id }}</p>           
          </div>

          <div style="width: 100%; float: left; text-align: center; font-weight: bold;" >
            <span style="border-bottom: 1px solid; font-size: 25px;">Letter Of Appointment</span>
          </div>
        </div>

        <div class="address" style="text-transform: capitalize; font-size: 20px;">
          <p class="text-capitalize font-weight-bold mb-2" style="line-height: 16px; margin: 0; padding-left: 0; padding-right: 0; padding-bottom: 2px; ">{{ $employee->first_name }} {{ $employee->middle_name }} {{ $employee->last_name }},</p>
          <p style="line-height: 16px; margin: 0; padding: 0;"> {{ $employee->presents->street}}-{{ $employee->presents->zip}}. </p>

          <br><br>
          <p style="line-height: 16px; margin: 0; padding: 0;">Dear Mr. {{ $employee->first_name }} {{ $employee->middle_name }} {{ $employee->last_name }}, </p>
          <br>
          <br>
          
        </div>
      </div>
        <div class="content" style="font-size: 18px;">
          The Management of <span class="font-weight-bold" >SOLVER</span> has been pleased to appointment you as <span class="font-weight-bold text-capitalize" >{{ $employee->designations->designation }} {{ $employee->departments->dept_name }}</span> under the following terms and conditions:
          <br>
            <div class="ml-5">
              <p>
                <span class="font-weight-bold">1.</span>  You will work at the Technical Service department of Solver at the Head Office.
                  <br>
                <span class="font-weight-bold">2.</span>    You will be paid a monthly-consolidated emolument of <span class="font-weight-bold" >TK {{ number_format($employee->salary_start) }}</span><span class="font-weight-bold text-capitalize" >({{ $salary }} taka only) </span>. Your emoluments may be re-allocated within the pay scale after completion of your probationary period of Three (3) months if considered beneficial of SOLVER.
                  <br>
                <span class="font-weight-bold">3.</span>  60% of your gross salary will be regarded as your Basic Salary and you will receive this amount as Festival Bonus twice before two Eid Festival every year.
              </p>
                <div class="ml-3">
                 <p>
                    <span class="font-weight-bold" >I.</span>  10% of Basic salary will be deducted from your monthly salary as Provident Fund. The company will deposit an amount, equivalent to 10% of your basic salary as contributory fund.
                  <br>
                  <span class="font-weight-bold" >II.</span>  If this contract is terminated by you or by the organization before completing the contract period, you are entitled to receive only the part of the deposited amount, which has been deducted from your monthly salary for the period of your service. You will not receive the part of the amount, which has been contributed by the organization.
                 </p>
                </div> 
                <p>
                  <span class="font-weight-bold">4.</span>  You will follow Solver’s rules and regulations for your casual, earned and sick leave issues.
                <br>
                <span class="font-weight-bold">5.</span>  Payments on Income Tax are totally your responsibilities and it will be proportionately retained from your monthly salary.
                <br>
                <span class="font-weight-bold">6.</span>  Your service with SOLVER will be confirmed subject to satisfactory police verification of your character and antecedent (s), if felt necessary.
                <br>

                <span class="font-weight-bold">7.</span>  After the completion of probationary period and confirmation in SOLVER, two (2) months’ notice or pay in lieu of will be required for terminating thus appointment from Solver side unless you are dismissed from the service.
                <br>

                <span class="font-weight-bold">8.</span>  If you are willing to resign, you are required to provide two months notice to the management or can take the immediate release from the organization by paying the amount of equivalent to your 02 (two) month’s salary as penalty.

                <br>

                <span class="font-weight-bold">9.</span>  You will be dismissed from the service of this company without period notice in the event of your Misconduct of Inefficiency of Breach of Trust or Conviction by any court of law and in such events no monetary benefit will be applicable.
                </p>
            </div>
        </div>
        

      <div class="footer" >
        
        <div class="footer-address" style="width: 100%; float: left;">
          <p style="text-align: center; margin: 0; ">Office: House # 01, (2nd Floor) Road # 2/A, Sector # 4, Uttara, Dhaka - 1230, Bangladesh.</p>
          <p style="text-align: center; padding: 0; ">Phone: +88 02 8933183, Fax: +88 02 8933183, E-mail: info@solverbd.com</p>
        </div>
      </div>
    </div>


    <div class="page page2" >
      <div class="header">
        <div class="banner">
          <div style="display: block; width: 100%">
            <img src="{{ asset('/images/logo/solver_header.jpg') }}" alt="" height="60px" width="210px" style="float: right; margin-left: 10px;" >
            <img src="{{ asset('/images/logo/solver_logo.jpg') }}" alt="" height="60px" width="90px" style="float: right;">
          </div>
          <div style="display: block; float: right; width: 100%;">
            <span style="float: right; margin-right: 35px; font-size: 17px; color: #7f00ffad;">Technology solution</span>
          </div>
        </div>      
      </div>
        

        <div class="content" style="font-size: 18px;">          
          <div class="ml-5">
            <p>
              <span class="font-weight-bold" >10.</span> Your salary and employment terms and conditions should be kept with strict confidentiality.
              <br>
              <span class="font-weight-bold" >11.</span> You will not receive any kind of allowance to join the office.
              <br>
    
              <span class="font-weight-bold" >12.</span> You shall not divulge any information in connection with the company’s businesses, which you may acquire in the course of your work of which is incidental to your appointment.
              <br>
              <span class="font-weight-bold" >13.</span> You may be transferred to any place where the offices or Units of SOLVER are located and you will remain bound to accept it unconditionally.
              <br>
              <span class="font-weight-bold" >14.</span> During the period of your service with SOLVER you will not have any interest directly or indirectly with any other company or organization other than the Solver’s.
              <br>
              <span class="font-weight-bold" >15.</span> Beside above, your services will be governed, guided and regulated by the Rules & Regulations and office order(s) that may be issued from time to time by the Management of this company.
              <br>
              <span class="font-weight-bold" >16.</span> This Letter of Appointment will come into effect from {{ DATE_FORMAT($date, 'F d, Y')  }} and remain valid up to {{ $valid_date }}.
              <br>
              <span class="font-weight-bold" >17.</span> You will submit your joining report to the Executive Director, SOLVER for receiving necessary advice in request of your assignments. On the date of your submission of joining report you are also required to submit the copy of all certificates and testimonials of academic qualification for verification including your national ID Card.
              <br><br>
            </p>
            
          </div>
          <p>
            If the terms and conditions are acceptable, you are required to sign the duplicate copy of the letter as your acceptance and return the same to us for our reference and record.
          </p>
          <p>
            Sincerely,
            <br>
            <br>
            <br>
            <img src="{{ asset('/images/signature/obidur_rashid.jpg') }}" height="30px" width="120px" alt="">
            <br>
            <span class="border-top border-dark" >Abu Mohammad Obaidur Rashid</span> <br>
            Managing Director
          </p>
        </div>
        

      <div class="footer" >
        
        <div class="footer-address" style="width: 100%; float: left;">
          <p style="text-align: center; margin: 0; ">Office: House # 01, (2nd Floor) Road # 2/A, Sector # 4, Uttara, Dhaka - 1230, Bangladesh.</p>
          <p style="text-align: center; padding: 0; ">Phone: +88 02 8933183, Fax: +88 02 8933183, E-mail: info@solverbd.com</p>
        </div>
      </div>
    </div>


@endsection

@push('js')
   <!-- Jquery DataTable Plugin Js -->


    <script src="{{ asset('/js/print.min.js')}}"></script>
    
    <script>
      var token = $('#token').val();

      jQuery(document).bind("keyup keydown", function(e){
          if(e.ctrlKey && e.keyCode == 80){
            alert('Please click print button for print');
            return false;
          }
      });

      $(".page").show();
       window.print();

      
      window.onafterprint = function(){
        var qut_no = $('#qut_no').val();
                   
        window.close();
          
          
      }

    </script>

@endpush