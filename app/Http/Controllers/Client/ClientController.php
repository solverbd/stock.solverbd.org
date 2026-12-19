<?php

namespace App\Http\Controllers\Client;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Client;
use App\Model\Client_group;
use App\Model\Requisition_master;
use App\Model\Quotation_master;
use App\Model\Purchase_master;
use Kreait\Firebase;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;
use Carbon\Carbon;
use Gate;
use Toastr;
use Validator;
class ClientController extends Controller
{
    public function db(){
      $serviceAccount = ServiceAccount::fromJsonFile(__DIR__.'/../solver-f9ab1-firebase-adminsdk-6g0p9-b97fc00756.json');

        $firebase = (new Factory)
          ->withServiceAccount($serviceAccount)->create();
        return $db = $firebase->getDatabase();
    }
    
    public function create()
    {   $company_id = Auth::user()->company_id;
        $data = [];
        $data['client'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();
        $data['group'] = Client_group::where('company_id', $company_id)->orderBy('name')->get();
        return view('client.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $check = Validator::make($request->all(),[
            'customer_name' => 'required',
            'address' => 'required',
            'location' => 'required',
            'name2' => 'required',
            'name3' => 'required',
            
        ]);

        if ($check->fails()) {
            Toastr::warning('Fill up required field.');
            return back();
        }else{
            $created_at = Carbon::now()->toDateTimeString();
            $data = $request->all();        
            $company_id = Auth::user()->company_id;
            $user_id = Auth::user()->emp_id;
            $data_m = array();
            $data_m['company_id'] = $company_id;
            $data_m['company_name'] = $data['customer_name'];
            $data_m['address'] = $data['address'];
            $data_m['location'] = $data['location'];
            $data_m['md_phone'] = $data['phone1'];
            $data_m['attn_phone'] = $data['phone2'];
            $data_m['cc_phone'] = $data['phone3'];
            $data_m['md_name'] = $data['name1'];
            $data_m['attn_name'] = $data['name2'];
            $data_m['cc_name'] = $data['name3'];
            $data_m['customer_grade'] = $data['customer_grade'];
            $data_m['md_email'] = $data['email1'];
            $data_m['attn_email'] = $data['email2'];
            $data_m['cc_email'] = $data['email3'];
            $data_m['group_id'] = $data['group_id'];
            $data_m['user_id'] = $user_id;
            $data_m['created_at'] = $created_at;
            $data_m['status'] = 1;
            $result = Client::insert($data_m);
            if ($result) {
              $id = Client::max('customer_id');
                $this->db()->getReference('factories/'.$id)->set([
                'customer_id'=> (int)$id,
                'company_id'=> (int)$company_id,
                'company_name'=> $data['customer_name'],
                'address'=> $data['address'],
                'location'=> $data['location'],
                'md_phone'=> $data['phone1'],
                'attn_phone'=> $data['phone2'],
                'cc_phone'=> $data['phone3'],
                'md_name'=> $data['name1'],
                'attn_name'=> $data['name2'],
                'cc_name'=> $data['name3'],
                'customer_grade'=> $data['customer_grade'],
                'md_email'=> $data['email1'],
                'attn_email'=> $data['email2'],
                'cc_email'=> $data['email3'],
                'group_id'=> $data['group_id'],
                'user_id'=> (int)Auth::user()->emp_id,
                'creadet_at'=> date('y-m-d'),
                'updated_at'=> '',
                'status'=> 1,

              ]);

                Toastr::success('Factory created successfully.','Success');
                return back();
            }else{
                Toastr::warning('Factory created fail.','Fail');
                return back();
            }

        }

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
        //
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
        $check = Validator::make($request->all(),[
            'ecustomer_name' => 'required',
            'eaddress' => 'required',
            'elocation' => 'required',
            'ename2' => 'required',
            'ename3' => 'required',
        ]);

        if ($check->fails()) {
            Toastr::warning('Fill up required field.');
            return back();
        }else{
            $created_at = Carbon::now()->toDateTimeString();
            $data = $request->all();        
            $company_id = Auth::user()->company_id;
            $user_id = Auth::user()->emp_id;
            $data_m = array();
            $data_m['company_name'] = $data['ecustomer_name'];
            $data_m['address'] = $data['eaddress'];
            $data_m['location'] = $data['elocation'];
            $data_m['md_phone'] = $data['ephone1'];
            $data_m['attn_phone'] = $data['ephone2'];
            $data_m['cc_phone'] = $data['ephone3'];
            $data_m['md_name'] = $data['ename1'];
            $data_m['attn_name'] = $data['ename2'];
            $data_m['cc_name'] = $data['ename3'];
            $data_m['customer_grade'] = $data['ecustomer_grade'];
            $data_m['md_email'] = $data['eemail1'];
            $data_m['attn_email'] = $data['eemail2'];
            $data_m['cc_email'] = $data['eemail3'];
            $data_m['group_id'] = $data['group_id'];
            $data_m['user_id'] = $user_id;
            $data_m['updated_at'] = $created_at;
            $result = Client::where('company_id', $company_id)->where('customer_id', $id)->update($data_m);

            if ($result) {

              $this->db()->getReference('factories/'.$id)->update([

                'company_name'=> $data['ecustomer_name'],
                'address'=> $data['eaddress'],
                'location'=> $data['elocation'],
                'md_phone'=> $data['ephone1'],
                'attn_phone'=> $data['ephone2'],
                'cc_phone'=> $data['ephone3'],
                'md_name'=> $data['ename1'],
                'attn_name'=> $data['ename2'],
                'cc_name'=> $data['ename3'],
                'customer_grade'=> $data['ecustomer_grade'],
                'md_email'=> $data['eemail1'],
                'attn_email'=> $data['eemail2'],
                'cc_email'=> $data['eemail3'],
                'group_id'=> (int)$data['group_id'],
                'user_id'=> (int)Auth::user()->emp_id,
                'updated_at'=> date('y-m-d'),
                'status'=> 1,

              ]);


                Toastr::success('Factory updated successfully.','Updated');
                return back();
            }else{
                Toastr::warning('Factory updated fail.','Fail');
                return back();
            }

        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {   
        $company_id = Auth::user()->company_id;
        $quotation = Quotation_master::where('company_id', $company_id)->where('customer_id', $id)->get();
        $requisition = Requisition_master::where('company_id', $company_id)->where('customer_id', $id)->get();

        if (count($quotation)> 0 || count($requisition)>0 ) {
            Toastr::warning('Factory deleted fail.','Fail');
            return back();
        }else{
            $company_id = Auth::user()->company_id;
            $result = Client::where('company_id', $company_id)->where('customer_id', $id)->delete();            
            if ($result) {
                $this->db()->getReference('factories/'.$id)->remove();
                Toastr::success('Factory deleted successfully.','Success');
                return back();
            }else{
               Toastr::warning('Factory deleted fail.','Fail');
                return back(); 
            }
        }

        
    }

    public function search_client(Request $request)
    {   
        $company_id = Auth::user()->company_id;
        $customer_id = $request->customer_id;
        $customer = Client::where('company_id',$company_id)->where('customer_id',$customer_id)->first();
        $group = Client_group::where('company_id', $company_id)->orderBy('name')->get();
        echo '<div class="form-row">
                <div class="form-group col-md-4">
                    <label for="egroup_id" class="control-label">Select Factory Group : </label>
                    <select name="group_id" id="egroup_id" class="form-control egroup_id" >
                      <option value="">Select factory group</option>';
                      foreach($group as $key=>$data){
                        echo '<option value="'.$data->group_id.'" ';
                        if ($data->group_id == $customer->group_id) {
                            echo 'selected';
                        }
                        echo ' >'.$data->name.'</option>';
                      }
                    echo '</select>
                </div>

                <div class="form-group col-md-4">
                    <label class="control-label">Factory Name : <span class="text-danger" >*</span></label>
                    <input type="text" class="form-control" name="ecustomer_name" id="ecustomer_name" value="'.$customer->company_name.'" placeholder="Company/Factory Name" autocomplete="off" >
                </div>

                <div class="form-group col-md-4">
                    <label class="control-label">Address : <span class="text-danger" >*</span></label>
                    <textarea class="form-control" type="text" id="eaddress" name="eaddress"  cols="30" rows="1" placeholder="Enter company/factory address">'.$customer->address.'</textarea>
                </div>            

              </div>


              <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="control-label">Location : <span class="text-danger" >*</span></label>                
                    <textarea class="form-control" type="text" id="elocation" name="elocation" cols="30" rows="1" placeholder="Enter company/factory location" >'.$customer->location.'</textarea>
                </div>

                <div class="form-group col-md-4">
                    <label class="control-label">Managing Director(MD) Name: </label>
                    <input type="text" class="form-control" name="ename1" value="'.$customer->md_name.'" id="ename1" autocomplete="off" placeholder="Enter name" >
                </div>

                <div class="form-group col-md-4">
                    <label class="control-label">Managing Director(MD) Phone: </label>
                    <input class="form-control" type="text" name="ephone1" value="'.$customer->md_phone.'" id="ephone1" autocomplete="off" placeholder="Enter phone">
                </div>
                        
              </div>


              <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="control-label">Managing Director(MD) E-mail: </label>
                    <input class="form-control" type="text" name="eemail1" value="'.$customer->md_email.'" id="eemail1" autocomplete="off" placeholder="Enter E-mail address">
                </div>

                <div class="form-group col-md-4">
                    <label class="control-label">Attn Person: <span class="text-danger" >*</span></label>
                    <input type="text" class="form-control" name="ename2" value="'.$customer->attn_name.'" autocomplete="off" id="ename2" placeholder="Enter name" >
                </div>

                <div class="form-group col-md-4">
                    <label class="control-label">Attn Person Phone: </label>
                    <input class="form-control" type="text" name="ephone2" value="'.$customer->attn_phone.'" id="ephone2" autocomplete="off" placeholder="Enter phone">
                </div>     
                  
              </div>

              <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="control-label">Attn Person E-mail: </label>
                    <input class="form-control" type="text" name="eemail2" value="'.$customer->attn_email.'" id="eemail2" autocomplete="off" placeholder="Enter E-mail address">
                </div>

                <div class="form-group col-md-4">
                    <label class="control-label">CC Person : <span class="text-danger" >*</span></label>
                    <input type="text" class="form-control" name="ename3" value="'.$customer->cc_name.'" id="ename3" autocomplete="off" placeholder="Enter Phone" >
                </div>

                <div class="form-group col-md-4">
                    <label class="control-label">CC Person Phone: </label>
                    <input class="form-control" type="text" name="ephone3" value="'.$customer->cc_phone.'" id="ephone3" autocomplete="off" placeholder="Enter phone">
                </div>
                

                <div class="form-group col-md-4">
                    <label class="control-label">CC Person E-mail: </label>
                    <input class="form-control" type="text" name="eemail3" value="'.$customer->cc_email.'" id="eemail3" autocomplete="off" placeholder="Enter E-mail address">
                </div>  

                <div class="form-group col-md-4">
                    <label class="control-label">Factory Grade : </label>
                    <select name="ecustomer_grade" class="form-control" id="ecustomer_grade">
                      <option value="">Select Factory Grade</option>
                      <option value="A" '; if($customer->customer_grade == "A"){ echo 'selected'; } echo ' >A</option>
                      <option value="B" '; if($customer->customer_grade == "B"){ echo 'selected'; } echo ' >B</option>
                      <option value="C" '; if($customer->customer_grade == "C"){ echo 'selected'; } echo ' >C</option>
                      <option value="D" '; if($customer->customer_grade == "D"){ echo 'selected'; } echo ' >D</option>
                      <option value="E" '; if($customer->customer_grade == "E"){ echo 'selected'; } echo ' >E</option>
                    </select>    
                </div>               
                  
              </div>';
    }





    // client group function  start

    public function client_group()
    {
        $company_id = Auth::user()->company_id;
        $data = [];
        $data['group'] = Client_group::where('company_id', $company_id)->orderBy('name')->get();        
        $data['factory'] = Client::where('company_id', $company_id)->orderBy('company_name')->get();        
        return view('client.client_group',$data);
    }


    public function group_store(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $data = $request->all();
        $created_at = Carbon::now()->toDateTimeString();
        $data_m = array();
        $data_m['company_id'] = $company_id;
        $data_m['name'] = $data['name'];
        $data_m['address'] = $data['address'];
        $data_m['user_id'] = $user_id;
        $data_m['created_at'] = $created_at;
        $id = Client_group::insertGetId($data_m);       
        
        if (isset($data['factory_id'])) {
            foreach ($data['factory_id'] as $key => $value) {
                Client::where('company_id', $company_id)->where('customer_id', $data['factory_id'][$key])->update(['group_id'=>$id]);
            }
        }
        Toastr::success('Factory group saved successfully.','Success');
        return back();
    }


    public function group_update(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->emp_id;
        $data = $request->all();
        $data_m = array();
        $created_at = Carbon::now()->toDateTimeString();
        $data_m['company_id'] = $company_id;
        $data_m['name'] = $data['name'];
        $data_m['address'] = $data['address'];
        $data_m['user_id'] = $user_id;
        $data_m['updated_at'] = $created_at;
        $result =  Client_group::where('group_id', $data['group_id'])->update($data_m);      
        
        if ($result) {
            Toastr::success('Factory group updated successfully.','Success');
            return back();
        }else{
            Toastr::success('Factory group updated fail.','Fail');
            return back();
        }
        
        
    }



    public function group_delete(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $group_id = $request->group_id;
        $check = Client::where('company_id', $company_id)->where('group_id', $group_id)->first();
        if ($check) {
            echo 0;
        }else{
            Client_group::where('company_id', $company_id)->where('group_id', $group_id)->delete();
            echo 1;
        }
    }


    public function group_details(Request $request)
    {

        $company_id = Auth::user()->company_id;
        $group_id = $request->group_id;
        $factory = Client::where('company_id', $company_id)->where('group_id', $group_id)->get();
        echo '<div class="col-md-12">
                <h5>Standard Group</h5>
              </div>
              <div class="col-md-12">
                <table class="table table-hover table-striped" >
                  <thead>
                    <th>SL#</th>
                    <th>Factory</th>
                    <th>Location</th>
                  </thead>
                  <tbody>';
                  foreach ($factory as $key => $value) {
                    echo '<tr>
                        <td>'.++$key.'</td>
                        <td>'.$value->company_name.'</td>
                        <td>'.$value->location.'</td>
                        </tr>';
                  }
                  echo '</tbody>
                </table>
            </div>';
    }




    // client group function  end


    
}
