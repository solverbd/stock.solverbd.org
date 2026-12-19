<?php

namespace App\Http\Controllers\supplier;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\Model\Supplier_type;
use App\Model\Supplier_category;
use App\Model\Supplier;

use Auth;
// use DB;
use Gate;
use Toastr;
use Validator;
use Carbon\Carbon;



class SupplierCategoryController extends Controller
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

    public function index()
    {
    	$company_id = Auth::user()->company_id;
		$data['sup_type'] = Supplier_type::where('company_id', $company_id)->orderBy('type_name')->get();
		$data['categories'] = Supplier_category::with('supplier_type')->where('company_id', $company_id)->orderBy('category_name')->get();
        return view('supplier.supplier_category', $data);
    }


    public function category_name_check(Request $request) 
    {
        $company_id = Auth::user()->company_id;
        $type_id = $request->type_id;
        $category_name = $request->category_name;

        $check = Supplier_category::where('company_id', $company_id)->where('type_id', $type_id)->where('category_name', $category_name)->first();
        return $check;
    }

    // category store function
    public function category_store(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $check = Validator::make($request->all(),[
            'type_id' => 'required',
            'category_name' => 'required',
        ]);
        if ($check->fails()){
            Toastr::warning('Fill up all required fields.');
            return 0;
        }else{
             
            $category_id = Supplier_category::max('category_id')+1;
            $data                        = array();
            $data['company_id']          = $company_id;
            $data['category_id']         = $category_id;
            $data['type_id']             = $request->type_id;
            $data['category_name']       = $request->category_name;
            $data['user_id']             = Auth::user()->emp_id;
            $data['created_at']          = Carbon::now();
            $result_d = Supplier_category::insert($data);
            if ($result_d) {
                $categories = Supplier_category::with('supplier_type')->where('company_id', $company_id)->orderBy('category_name')->get();
                $result = '';
                foreach($categories as $key => $category){
                    $id = "'$category->category_id'";
                    $result .= '<tr >
                        <td>'. ++$key .'</td>
                        <td>'. $category->supplier_type->type_name .'</td>
                        <td>'. $category->category_name .'</td>
                        <td>
                            <span class="btn btn-sm btn-primary" onclick="editf('.$id.')" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Category"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></span>
                        </td>
                    </tr>';
                }
                return $result;
            } else {
                return 0;
            }
            
        }
    }


    // category edit function
    public function category_edit(Request $request)
    {
        $company_id = Auth::user()->company_id;

        $category_id = $request->category_id;
        $sup_category = Supplier_category::with('supplier_type')->where('company_id', $company_id)->where('category_id', $category_id)->first();

        return json_encode($sup_category);
    }


    // category update function
    public function category_update(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $check = Validator::make($request->all(),[
            'type_id' => 'required',
            'category_name' => 'required',
        ]);
        if ($check->fails()){
            Toastr::warning('Fill up all required fields.');
            return 0;
        }else{
            $category_check = Supplier_category::where('type_id', $request->type_id)->where('category_name', $request->category_name)->first();
            if($category_check){
                // Toastr::warning('Oops!!! This category already created.','Fail');
                return 0;
            }else { 
                $data                        = array();
                $data['type_id']             = $request->type_id;
                $data['category_name']       = $request->category_name;
                $data['user_id']             = Auth::user()->emp_id;
                $data['updated_at']          = Carbon::now();

                $result_d = Supplier_category::where('category_id', $request->category_id)->update($data);
                if ($result_d) {
                    // $sup_category = Supplier_category::where('company_id', $company_id)->get();
        
                    // $result = '';
                    // foreach($sup_category as $key => $data){
                    //     $result .= '<tr>
                    //         <td>'. ++$key .'</td>
                    //         <td>'. $data->supplier_type->type_name .'</td>
                    //         <td>'. $data->category_name .'</td>
                    //         <td>
                    //             <span class="btn btn-sm btn-primary" onclick="editf('. $data->category_id .')" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Category"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></span>
                    //         </td>
                    //     </tr>';
                    // }

                    // return $result;
                    return 1;
                } else {
                    // Toastr::warning('Data has been saved fail!');
                    return 0;
                }
            }
        }
    }


    public function category_delete(Request $request)
    {
        $category_id = $request->category_id;
        $supplier = Supplier::where('category_id', $category_id)->first();
        if ($supplier) {
            return 0;
        }else{
            Supplier_category::where('category_id', $category_id)->delete();
            return 1;
        }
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

}
