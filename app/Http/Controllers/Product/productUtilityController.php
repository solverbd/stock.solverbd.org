<?php

namespace App\Http\Controllers\Product;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Model\Product;
use App\Model\Product_type;
use App\Model\Category;
use App\Model\Brand;
use Kreait\Firebase;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;
use Carbon\Carbon;
use Gate;
use Auth;
class productUtilityController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function db()
    {
    $serviceAccount = ServiceAccount::fromJsonFile(__DIR__.'/../solver-f9ab1-firebase-adminsdk-6g0p9-b97fc00756.json');

        $firebase = (new Factory)
          ->withServiceAccount($serviceAccount)->create();
          
        return $db = $firebase->getDatabase();
    }


    
    //product utility view
    public function index()
    {
        $company_id = Auth::user()->company_id;
        return view('product.product_utility');
    }

    //all type 
    public function type_index()
    {
        $company_id = Auth::user()->company_id;
        $types=Product_type::where('company_id', $company_id)->orderBy('type_id', 'desc')->simplePaginate(10);
        return view('product.product_type', compact('types'));
    }

    //same name check for type
    public function type_check(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $request->ProTypeCS;

        $ProTypeCS = $request->ProTypeCS;
        $result = Product_type::where('company_id', $company_id)->where('type_name',$ProTypeCS)->get();
        $total=count($result);
        echo $total;
    }

    //type store
    public function type_store(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $this->validate($request, [
            'type_name' => 'required|max:255|unique:product_types',

        ]);

        $name = $request->type_name;
        $status = $request->status;
        $created_at = Carbon::now()->toDateTimeString();
        $type_id = Product_type::max('type_id')+1;

        if($type_id == 1)
        {
            $type_id =1000;
        }

        $product_type = new Product_type;

        $product_type->company_id = $company_id;
        $product_type->user_id = Auth::user()->emp_id;
        $product_type->type_name = $name;
        $product_type->status = $status;
        $product_type->type_id = $type_id;
        $product_type->created_at = $created_at;
        $product_type->save();

        return redirect()->back();


    }

    //type edit
    public function type_edit(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $TypeName=$request->TypeName;
        $id = $request->id;
        $result = Product_type::where('company_id', $company_id)->where('type_id','!=',$id)->where('type_name',$TypeName)->get();
        $total=count($result);
        return $total;
    }

    //type upate 
    public function type_update(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $emp_id = Auth::user()->emp_id;
        $TypeName=$request->TypeName;
        $ID=$request->ID;
        $created_at = Carbon::now()->toDateTimeString();
        $result = Product_type::where('company_id', $company_id)->where('type_id', $ID)->update(['type_name'=> $TypeName, 'user_id'=>$emp_id, 'updated_at'=>$created_at]);        


       return $TypeName;
    }

    //delete type 
    public function type_delete(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $ID=$request->ID;
        $check = Category::where('company_id', $company_id)->where('type_id', $ID)->get();
        $check = count($check);
        if($check){
            return 0;
        }else{
            $result = Product_type::where('company_id', $company_id)->where('type_id',$ID)->delete();
            // $this->db()->getReference('product_types/'.$ID)->remove();
            return 1;
        }
    }

    //status change for inactive 
    public function inactive($type_id)
    {
        $company_id = Auth::user()->company_id;
        $created_at = Carbon::now()->toDateTimeString();
        $inactive=Product_type::where('company_id', $company_id)->where('type_id', $type_id)->update(['status'=> 0, 'updated_at'=>$created_at]);
        if($inactive)
        {
           return redirect()->back();
        }
    }

    //status change for active 
    public function active($type_id)
    {
        $company_id = Auth::user()->company_id;
        $created_at = Carbon::now()->toDateTimeString();
        $active=Product_type::where('company_id', $company_id)->where('type_id', $type_id)->update(['status'=> 1, 'updated_at'=>$created_at]);
        if($active)
        {
           return redirect()->back();
        }
    }

    //find type by jequery

    public function searchType(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $inputText = $request->inputText;

        $types = Product_type::where('company_id', $company_id)->where('type_name', 'LIKE', '%'.$inputText.'%')->orderBy('type_id', 'desc')->get();
        $result = '';
        if(count($types) > 0)
        {
            foreach($types as $type)
            {
                $result .= '<tr id="conr'.$type->type_id.'">';
                $result .= '<td><span id="s'.$type->type_id.'">'.$type->type_name.'</span>
                    <input type="hidden" value="'.$type->type_name.'" name="TypeName" autocomplete="off" id="in'.$type->type_id.'">
                    <span  id="contypename'.$type->type_id.'"></span>
                  </td>
                  <span id="ablinput"></span>';
                      
                $result .= '<td>';
                    if($type->status == 0)
                    {
                        $result .= '<span class="btn  btn-red">Inactive</span>';
                    }else{
                        $result .= '<span class="btn  btn-blue">Active</span>';
                    } 
                 $result .=  '</td>';

                 $result .= '<td>';
                    if($type->status == 0)
                    {
                        $result .= '<a href="type/active'.$type->type_id.'" class="btn mr-1 btn-red" data-toggle="tooltip" data-placement="top" title="Click for Active"><i class="fa fa-times" aria-hidden="true"></i></a>';
                    }else{
                        $result .= '&nbsp;&nbsp;<a href="type/inactive'.$type->type_id.'" class="btn mr-1 btn-blue" data-toggle="tooltip" data-placement="top" title="Click for Inactive" ><i class="fa fa-check" aria-hidden="true"></i></a>';
                    } 

                    $result .=  '<button class="btn mr-1 btn-blue eb'.$type->type_id.' text-white" data-toggle="tooltip" data-placement="top" title="Edit" id="'.$type->type_id.'" onclick="conedit_data(id)"><i class="fa fa-edit"></i></button>
                      <button type="button" data-toggle="tooltip" data-placement="top" title="OK" onclick="conupdate('.$type->type_id.')" class="btn update mr-1 btn-blue text-white" id="ub'.$type->type_id.'" style="display:none"><i class="fa fa-check"></i></button>
                      <button data-toggle="tooltip" data-placement="top" title="Delete" class="btn mr-1 bg-danger text-white" id="'.$type->type_id.'" onclick="delete_data(id)" ><i class="fa fa-trash" aria-hidden="true"></i></button>
                    </td>';
                $result .= '</tr>';
            }
        }else{
            $result .= '<tr><td colspan="3">No Category found</td></tr>';
        }
        return $result;      

    }

    
}
