<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Warehouse;
use App\Model\Warehouse_room;
use App\Model\Location_detail;
use App\Model\Rack;
use Carbon\Carbon;
use Toastr;
use Auth;
class WarehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $company_id = Auth::user()->company_id;
        $warehouse = Warehouse::where('company_id', $company_id)->paginate(10);
        return view('warehouse.index',compact('warehouse'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $house_no = Warehouse::max('house_no')+1;
        if ($house_no == 1) {
            $house_no = 101;
        }
        $data = array();
        $data['company_id'] = $company_id;
        $data['house_no'] = $house_no;
        $data['warehouse_name'] = $request->house_name;
        $data['address'] = $request->address;
        $data['user_id'] = Auth::user()->emp_id;
        $data['status'] = 1;
        $data['created_at'] = Carbon::now()->toDateTimeString();

        $result  = Warehouse::insert($data);

        if ($result) {
          Toastr::success('Warehouse add successfully.','success'); 
          return back(); 
        }else{
            Toastr::warning('Warehouse add fail.','fail'); 
          return back(); 
        }


        //SELECT `id`, `house_no`, `warehouse_name`, `address`, `total_room`, `user_id`, `status`, `created_at`, `updated_at` FROM `warehouses` WHERE 1
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Warehouse::where('house_no', $id)->first();
        echo json_encode(value);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }


    /// warehouse details function
    public function house_details($id)
    {
      $company_id = Auth::user()->company_id;
        $data = [];
        $data['rooms'] = Warehouse_room::where('company_id', $company_id)->where('house_no', $id)->paginate(12);
        $data['warehouse'] = Warehouse::where('company_id', $company_id)->where('house_no', $id)->first();
        return view('warehouse.warehouse_details', $data);
    }


    // / warehouse edit modal function
    public function house_edit(Request $request)
    {
      $company_id = Auth::user()->company_id;

        $id = $request->id;
        $data = Warehouse::where('company_id', $company_id)->where('house_no', $id)->first();
        echo json_encode($data);
    }


        /// warehouse data update function
    public function house_update(Request $request)
    {
      $company_id = Auth::user()->company_id;
        $house_no = $request->house_no;
        $data = array();
        $data['warehouse_name'] = $request->house_name;
        $data['address'] = $request->address;
        $data['updated_at'] = Carbon::now()->toDateTimeString();
        $result = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->update($data);
        if ($result) {
            Toastr::success('Warehouse update successfully','Updated');
            return back();
        }else{
            Toastr::warning('Warehouse update fail','Fail');
            return back();
        }
        

    }



        /// warehouse room data store function
    public function room_store(Request $request)
    {
      $company_id = Auth::user()->company_id;
        $data = array();
        $data['company_id'] = $company_id;
        $data['house_no'] = $request->house_no;
        $data['room_no'] = $request->room_no;
        $data['user_id'] = Auth::user()->emp_id;
        $data['status'] = 1;
        $data['created_at'] = Carbon::now()->toDateTimeString();

        $result = Warehouse_room::insert($data);
        if ($result) {
            Toastr::success('Room add successfully.','Success');
            return back();
        }else{
            Toastr::warning('Room add fail','fail');
            return back();
        }
    }


    /// warehouse room details
    public function room_details($house_no, $room_no)
    {
      $company_id = Auth::user()->company_id;
        $data = array();
        $data['room'] = Warehouse_room::where('company_id', $company_id)->where('house_no', $house_no)->where('room_no', $room_no)->first();
        $data['warehouse'] = Warehouse::where('company_id', $company_id)->where('house_no', $house_no)->first();
        $data['rack'] = Rack::where('company_id', $company_id)->where('house_no', $house_no)->where('room_no', $room_no)->simplePaginate(12);
        $data['product'] = Location_detail::where('company_id', $company_id)->where('house_no', $house_no)->where('room_no',$room_no)->where('status', 1)->simplePaginate(12);
        

        return view('warehouse.room_details',$data);
    }

    public function rack_store(Request $request)
    {
      $company_id = Auth::user()->company_id;
        $data = array();
        $data['company_id'] = $company_id;
        $data['house_no'] = $request->house_no;
        $data['room_no'] = $request->room_no;
        $data['rack_no'] = $request->rack_no;
        $data['status'] = 1;
        $data['created_at'] = Carbon::now()->toDateTimeString();
        $result = Rack::insert($data);
        if ($result) {
            Toastr::success('Rack successfully add.','Success');
            return back();
        }else{
            Toastr::warning('Rack add fail.','Fail');
            return back();
        }
    }


    public function rack_select(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $house_no = $request->house_no;
        $room_no = $request->room_no;
        $rack = Rack::where('company_id', $company_id)->where('house_no', $house_no)->where('room_no', $room_no)->get();
        foreach ($rack as $key => $data) {
           $product = Location_detail::where('company_id', $company_id)->where('house_no', $house_no)->where('room_no', $room_no)->where('status', 1)->where('rack_no', $data->rack_no)->sum('qty');
          $key = ($key + 1);
          echo '<tr>
                <td>'.$key.'</td>
                <td>'.$data->rack_no.'</td>
                <td>'.$data->rack_no.'</td>
                <td>'.$product.'</td>
              </tr> ';

        }
    }
}
