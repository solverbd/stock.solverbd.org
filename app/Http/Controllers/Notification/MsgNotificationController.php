<?php

namespace App\Http\Controllers\Notification;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Money_receipt;
use App\Model\Money_receipt_detail;
use App\Model\Msgnotification;
use Auth;
use Toastr;
use Validator;
use NumConvert;

class MsgNotificationController extends Controller
{
    
    public function receipt_show($receipt_no)
    {
    	$company_id = Auth::user()->company_id;
    	$data = [];
    	$data['master'] = Money_receipt::where('company_id', $company_id)->where('receipt_no', $receipt_no)->first();
        $num = $data['master']->amount;
        $data['convert'] = NumConvert::word($num);
    	return view('notification.money_receipt_update', $data);
    }


    /// money receipt update function
    public function receipt_update($receipt_no, Request $request)
    {
        $check = Validator::make($request->all(),[
            'check_no' => 'required',
            'bank' => 'required',
            'check_date' => 'required',
        ],[
            'check_no.required' => 'Check number is required.',
            'bank.required' => 'Bank name is required',
            'check_date' => 'Check expired date is required',
        ]
        );
        
        if ($check->fails()) {
            return back();
        }else{
            $company_id = Auth::user()->company_id;
            $data = $request->all();
            $data_m = array();
            $data_m['check_no'] = $data['check_no'];
            $data_m['bank'] = $data['bank'];
            $data_m['check_date'] = $data['check_date'];

            $result = Money_receipt::where('company_id', $company_id)->where('receipt_no', $receipt_no)->update($data_m);
            if ($result) {
                Msgnotification::where('company_id', $company_id)->where('receipt_no', $receipt_no)->update(['status'=>1]);
                Toastr::success('Money receipt update successfully','Success');
                return redirect()->route('.');
            }else{
                Toastr::warning('Money receipt update fail','Fail');
                return redirect()->route('.');
            }
        }
    	

    }



}
