<?php

namespace App\Http\Controllers\supplier;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

use App\Model\Supplier_type;
use App\Model\Supplier_category;
use App\Model\Supplier;
use App\Model\Supplier_due;
use App\Model\Supplier_due_detail;
use App\Model\Country;
use App\Model\City;

use Auth;
use DB;
use Gate;
use Toastr;
use Validator;
use Carbon\Carbon;

class supplierController extends Controller
{
	/**
	* Create a new controller instance.
	*
	* @return void
	*/
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){

    	$company_id = Auth::user()->company_id;

		$all_supplier = Supplier::where('company_id', $company_id)->paginate(12);
    	return view('supplier.index',compact('all_supplier'));
    }


    public function create()
    {	
    	$company_id = Auth::user()->company_id;

		$sup_type = Supplier_type::where('company_id', $company_id)->get();
    	$country = Country::all();
    	return view('supplier.create',compact('country', 'sup_type'));
    }

    // category select function
    public function select_category(Request $request)
    {
    	$company_id = Auth::user()->company_id;
    	$type_id = $request->type_id;
    	$category = Supplier_category::where('type_id', $type_id)->get();
    	if (count($category) > 0) {
    		echo '<option> Select Category </option>';
    		foreach ($category as $key => $value) {
    			echo '<option value="'. $value->category_id .'"> '. $value->category_name .' </option>';
    				
    		}
    	}else{
    		echo '<option> Category Not Found </option>';
    	}
    }

    // city select function
    public function select_city(Request $request)
    {
    	$company_id = Auth::user()->company_id;
    	$id = $request->id;
    	$city = City::where('country_id', $id)->get();
    	if (count($city) > 0) {
    		echo '<option> Select City </option>';
    		foreach ($city as $key => $value) {
    			echo '<option value="'.$value->id.'"> '. $value->name .' </option>';
    				
    		}
    	}else{
    		echo '<option> City Not Found </option>';
    	}
    }

    public function store(Request $request)
    {
    	$company_id = Auth::user()->company_id;
        $check = Validator::make($request->all(),[
    		'company_name'  => 'required',
    		'category_id'	=> 'required',
    		'country'       => 'required',
    		'city'          => 'required',
    		'zip'           => 'required',
    		'address'       => 'required',
    	]);

        if ($check->fails()){
            Toastr::warning('Fill up all required fields.');
            return back();
        }else{
            $supplier_check = Supplier::where('type_id', $request->type_id)->where('category_id', $request->category_id)->where('company_name', $request->company_name)->first();
            if($supplier_check){
                Toastr::warning('Oops!!! This Supplier already created.','Fail');
                return back();
            }else {
		    	$max_supplier_id = DB::table('suppliers')->max('supplier_id');
		    	if ($max_supplier_id == null) {
		    		$supplier_id = 1000;
		    	} else {
		    		$supplier_id = $max_supplier_id + 1;
				}

		 		$data = array();
		    	$data['company_id']     = $company_id;
		    	$data['supplier_id']    = $supplier_id;
		    	$data['type_id']  		= $request->type_id;
		    	$data['category_id']  	= $request->category_id;
		    	$data['company_name']   = trim($request->input('company_name'));
		    	$data['SyName']         = trim($request->input('SyName'));
		    	$data['country']        = trim($request->input('country'));
		    	$data['city']           = trim($request->input('city'));
		    	$data['zip']            = trim($request->input('zip'));
		    	$data['address']        = trim($request->input('address'));
		    	$data['supplier_phone'] = trim($request->input('supplier_phone'));
		    	$data['office_phone']   = trim($request->input('office_phone'));
		    	$data['com_email']      = trim($request->input('com_email'));
		    	$data['com_fax']        = trim($request->input('com_fax'));
		    	$data['com_website']    = trim($request->input('com_website'));
		    	$data['com_rank']       = trim($request->input('com_rank'));
		    	//$street         = trim($request->input('street'));
		        // $data['supplier_due']   = trim($request->input('supplier_due'));
                $data['user_id']        = Auth::user()->emp_id;
                $data['created_at']     = Carbon::now();

                $result = Supplier::insert($data);
                if ($result) {
                    Toastr::success('Data has bessn saved successfully!');
	 				return redirect()->route('supplier.index');
                } else {
                    Toastr::warning('Data has been saved fail!');
                    return back();
                }
            }
        }
		// $insertid = DB::table('suppliers')->insert([
		// 	'supplier_id'    => $supplier_id,
		// 	'SyName'         => $SyName,
		// ]);
	}


	public function imageUpload($id)
	{
		$company_id = Auth::user()->company_id;

		return view('supplier.image-upload')->with('id',$id);
	}

	public function imageStore(Request $request)
	{
		$company_id = Auth::user()->company_id;

		//echo "string";

		$image = $request->image;
		$id = $request->id;
		//echo $id;
		
		$data = DB::table('suppliers')->where('company_id', $company_id)->where('id', $id)->first();
		
    	if (isset($data->image)) {
    		if (file::exists($data->image)) {
    				file::delete($data->image);
    		}
    	}
    	list($type, $image) = explode(';', $image);

    	list(, $image)      = explode(',', $image);

    	$image = base64_decode($image);

    	$image_name = time().'.png';

    	$path = 'images/supplier-image/'.$image_name;
    	$updated_at = Carbon::now()->toDateTimeString();

    	file_put_contents($path, $image);

    	$result = DB::table('suppliers')->where('company_id', $company_id)->where('id', $id)->update(['image'=>$path,'updated_at'=>$updated_at]);
		
		$notification = array(
			'alert-type' => 'success',
			'message'    => 'supplier registered successfully :)',
		);

		if ($result) {
			echo 1;
		}
    	return redirect()->route('supplier.index')->with($notification);
	}


	// supplier edit function
	public function edit($id)
	{
		$company_id = Auth::user()->company_id;

		$supplier_info = Supplier::where('company_id',$company_id)->where('supplier_id',$id)->first();
		$sup_type = Supplier_type::where('company_id', $company_id)->get();
		$sup_category = Supplier_category::where('company_id', $company_id)->where('type_id',$supplier_info->type_id)->get();

		$con = Country::where('id', $supplier_info->country)->first();
		$code = $con->iso2.'('.$con->phonecode.')';
		$country = Country::all();
		$city = City::all();

		return view('supplier.edit',compact('supplier_info', 'sup_type', 'sup_category', 'country', 'city', 'code'));
	}

	// supplier update function
	public function update(Request $request, $id)
	{
		$company_id = Auth::user()->company_id;
		$check = Validator::make($request->all(),[
    		'company_name'  => 'required',
    		'category_id'	=> 'required',
    		'country'       => 'required',
    		'city'          => 'required',
    		'zip'           => 'required',
    		'address'       => 'required',
    	]);

        if ($check->fails()){
            Toastr::warning('Fill up all required fields.');
            return back();
        }else{
            $supplier_check = Supplier::where('supplier_id', '!=', $id)->where('type_id', $request->type_id)->where('category_id', $request->category_id)->where('company_name', $request->company_name)->first();
            if($supplier_check){
                Toastr::warning('Oops!!! This Supplier already created.','Fail');
                return back();
            }else {
		 		$data = array();
		    	$data['type_id']  		= $request->type_id;
		    	$data['category_id']  	= $request->category_id;
		    	$data['company_name']   = trim($request->input('company_name'));
		    	$data['SyName']         = trim($request->input('SyName'));
		    	$data['country']        = trim($request->input('country'));
		    	$data['city']           = trim($request->input('city'));
		    	$data['zip']            = trim($request->input('zip'));
		    	$data['address']        = trim($request->input('address'));
		    	$data['supplier_phone'] = trim($request->input('supplier_phone'));
		    	$data['office_phone']   = trim($request->input('office_phone'));
		    	$data['com_email']      = trim($request->input('com_email'));
		    	$data['com_fax']        = trim($request->input('com_fax'));
		    	$data['com_website']    = trim($request->input('com_website'));
		    	$data['com_rank']       = trim($request->input('com_rank'));
		    	//$street         = trim($request->input('street'));
		        // $data['supplier_due']   = trim($request->input('supplier_due'));
                $data['user_id']        = Auth::user()->emp_id;
                $data['updated_at']     = Carbon::now();

                $result = Supplier::where('company_id',$company_id)->where('supplier_id',$id)->update($data);
                if ($result) {
                    Toastr::success('Data has been update successfully!');
	 				return redirect()->route('supplier.index');
                } else {
                    Toastr::warning('Data has been update fail!');
                    return back();
                }
            }
        }
	}


	// supplier search function
	public function search(Request $request)
	{
		$company_id = Auth::user()->company_id;

		$supplier_serach_value = $request->supplier_serach_value;
		
		if( $supplier_serach_value ){
			$data = DB::table('suppliers')
							->where('company_name', 'LIKE', '%'.$supplier_serach_value.'%')
							->orwhere('SyName', 'LIKE', '%'.$supplier_serach_value.'%')
							->orwhere('office_phone', 'LIKE', '%'.$supplier_serach_value.'%')
							->orwhere('supplier_phone', 'LIKE', '%'.$supplier_serach_value.'%')
							->orwhere('com_email', 'LIKE', '%'.$supplier_serach_value.'%')
							->orwhere('com_website', 'LIKE', '%'.$supplier_serach_value.'%')
							->orwhere('com_rank', 'LIKE', '%'.$supplier_serach_value.'%')
							->orwhere('address', 'LIKE', '%'.$supplier_serach_value.'%')
							->orwhere('street', 'LIKE', '%'.$supplier_serach_value.'%')
							->orwhere('city', 'LIKE', '%'.$supplier_serach_value.'%')
							->orwhere('zip', 'LIKE', '%'.$supplier_serach_value.'%')
							->orwhere('country', 'LIKE', '%'.$supplier_serach_value.'%')
							->limit(8)
							->get();

			if( count($data) > 0){
				foreach($data as $key=>$single_supplier){
					echo '<div class="col-12 col-sm-6 col-md-4 col-lg-3">
               <div class="our-team">
                  <div class="picture">
						 <img class="img-fluid" src="'.$single_supplier->image.'">
										 <div class="overlay">
                        <a href="#" class="image_edit_icon" title="Image Edit" onclick="supplierImage('.$single_supplier->supplier_id.')" data-toggle="modal" data-target="#image_update_modal" >
                           <i class="fa fa-edit"></i>
                        </a>
                     </div>
                  </div>
                  <div class="team-content">
                  	<h3 class="name">'.$single_supplier->company_name.'</h3>
                    <h4 class="title">'.$single_supplier->SyName.'</h4>
                     
                  </div>
                  <ul class="social">
                     <li>
                        <a href="javascript.void(0)" onclick="supplierDetails('.$single_supplier->supplier_id.')" data-toggle="modal" data-target="#exampleModalLong" class="fa fa-eye" titel="Supplier Details"></a>
                     </li>
                     <li>';
                      if( $single_supplier->status == 1){
                        echo '<button class="text-success waves-effect" type="button" onclick="supplierDeactivate('.$single_supplier->supplier_id.')" data-toggle="tooltip" data-placement="top" title="Active Supplier" >
                        <i class="fa fa-toggle-off"></i>
                        </button>';
                        echo '<form id="supplier-deactivate-'.$single_supplier->supplier_id.'" action="route(supplier.deactive,'.$single_supplier->supplier_id.')" method="POST" style="display: none;">
                           @csrf
                        </form>';
						}else{
                        echo '<button class="text-danger waves-effect" onclick="supplierActive('.$single_supplier->supplier_id.')" data-toggle="tooltip" data-placement="top" title="Inactive Supplier" >
                        <i class="fa fa-power-off"></i>
                        </button>
                        <form id="supplier-active-'.$single_supplier->supplier_id.'" action="route(supplier.active,'.$single_supplier->supplier_id.') }}" method="POST" style="display: none;">
                           @csrf
                        </form>';
                      }
                     echo '</li>
                     <li>';
					echo 	'<a href="/supplier/edit/'.$single_supplier->supplier_id.'" class="fa fa-edit" data-toggle="tooltip" data-placement="top" title="Edit Supplier"></a>
                     </li>
                  </ul>
               </div>
            </div>';
				}
			}else{
				echo '<div class="col-12 not_found">
					<p class="text-center">Data Not Found.</p>
				</div>';
			}
		}
	}

	// see supplier details information 
	public function details(Request $request)
	{
		$company_id = Auth::user()->company_id;

		$id = $request->id;
		$supplier_details_information = Supplier::with('type', 'category', 'country', 'city')->where('company_id',$company_id)->where('supplier_id',$id)->first();
		echo json_encode($supplier_details_information);
	}


	// IMage Update Section
	public function imageUpdate(Request $request)
	{
		$company_id = Auth::user()->company_id;

		$id    = $request->id;
		$image = $request->image;

		$data = DB::table('suppliers')->where('company_id',$company_id)->where('supplier_id', $id)->first();

		if(isset($data->image))
			{
					if(File::exists($data->image))
					{
							File::delete($data->image);
					}
			}

		list($type, $image) = explode(';', $image);
		list(, $image)      = explode(',', $image);
		$image              = base64_decode($image);
		$image_name         = time().'.png';
		$path               = 'images/supplier-image/'.$image_name;

		file_put_contents($path, $image);
		$updated_at = Carbon::now()->toDateTimeString();
		DB::table('suppliers')->where('company_id', $company_id)->where('supplier_id', $id)->update([
			'image'=>$path,
			'updated_at' => $updated_at
		]);
		echo 1; 

	}


	// supplier category
	public function supplier_category(Request $request)
	{
		$company_id = Auth::user()->company_id;
		$categories = Supplier_category::where('company_id', $company_id)->where('type_id',$request->type_id)->orderBy('category_name')->get();
		$result = '';

		if (count($categories)) {
			$result .= '<option value="">Select Supplier Category</option>';
			foreach ($categories as $key => $value) {
				$result .= '<option value="'.$value->category_id.'">'.$value->category_name.'</option>';
			}
		}else{
			$result .= '<option value="">Supplier Category Not Found!</option>';
		}
		return $result;
	}



		// category supplier
	public function category_supplier(Request $request)
	{
		$company_id = Auth::user()->company_id;
		$suppliers = Supplier::where('company_id', $company_id)->where('category_id',$request->category_id)->orderBy('company_name')->select('company_name','address','supplier_id')->get();
		$result = '';

		if (count($suppliers)) {
			$result .= '<option value="">Select Supplier</option>';
			foreach ($suppliers as $key => $value) {
				$result .= '<option value="'.$value->supplier_id.'" class="text-capitalize">'.strtolower($value->company_name).' ('.strtolower($value->address).')</option>';
			}
		}else{
			$result .= '<option value="">Supplier Not Found!</option>';
		}
		return $result;
	}


	public function active(Request $request)
	{
		$company_id = Auth::user()->company_id;
      	$id = $request->id;
		$updated_at = Carbon::now();

		$result = Supplier::where('company_id',$company_id)->where('supplier_id',$id)->update(['status' => 1, 'updated_at'=>$updated_at]);

		if ($result) {
			return 1;
      	}else{
        	return 0;
      	}
	}
	
	public function deactive(Request $request)
	{
		$company_id = Auth::user()->company_id;
      	$id = $request->id;
		$updated_at = Carbon::now();

		$result = Supplier::where('company_id',$company_id)->where('supplier_id',$id)->update(['status' => 0,'updated_at' => $updated_at]);

		if ($result) {
			return 1;
      	}else{
        	return 0;
      	}
	}



}
