<?php

namespace App\Http\Controllers\Product;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Model\Brand;
use App\Model\Product;
use App\Model\Sub_category;
use Kreait\Firebase;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;
use Carbon\Carbon;
use Gate;
use Auth;
use Toastr;
class brandController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function db(){
      $serviceAccount = ServiceAccount::fromJsonFile(__DIR__.'/../solver-f9ab1-firebase-adminsdk-6g0p9-b97fc00756.json');

        $firebase = (new Factory)
          ->withServiceAccount($serviceAccount)->create();
          
        return $db = $firebase->getDatabase();
    }

    

    //all brand view
    public function product_brand()
    {
        $company_id = Auth::user()->company_id;
        $brands = Brand::where('company_id', $company_id)->orderBy('brand_id', 'desc')->simplePaginate(10);
        return view('brand.product_brand', compact('brands'));
    }

    // brand name chekc by jequery
    public function brand_check(Request $request)
    {
        $company_id = Auth::user()->company_id;

       $brand_name = $request->brand_name;
        $result = Brand::where('company_id', $company_id)->where('brand_name',$brand_name)->get();
        $total=count($result);
        echo $total;
    }

    //brand store function
    public function brand_store(Request $request)
    {
        $company_id = Auth::user()->company_id;
      $this->validate($request, [
        'brand_name' => 'required',

      ]);

      $name = $request->brand_name;
      $status = $request->status;

       $check = Brand::where('company_id', $company_id)->where('brand_name',$name)->first();

       if ($check) {
         Toastr::warning('Opps!!! This brand already taken.','Fail');
         return back();
       }else{
          $brand_id = Brand::max('brand_id')+1;

          if($brand_id == 1)
          {
            $brand_id =100;
          }

          $product_brand = new Brand;

          $product_brand->company_id = $company_id;
          $product_brand->brand_name = $name;
          $product_brand->status = $status;
          $product_brand->brand_id = $brand_id;
          $product_brand->created_at = Carbon::now()->toDateTimeString();
          $product_brand->user_id = Auth::user()->emp_id;
          $product_brand->save();

        //   $this->db()->getReference('brands/'.$brand_id)->set([

        //     'brand_id'=> $brand_id, 
        //     'brand_name'=> $name, 
        //     'company_id'=> $company_id,            
        //     'status'=> 1,
        //     'user_id'=> Auth::user()->emp_id,
        //     'created_at'=> date('y-m-d'),
        //     'updated_at'=> '',            

        //   ]);

          Toastr::success('Brand add successfully.','Success');
          return redirect()->back();


       }

          
    }

    //brand edit by jequery
    public function brand_edit(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $brandname=$request->brandname;
        $id = $request->id;
        $result = Brand::where('company_id', $company_id)->where('brand_id','!=',$id)->where('brand_name',$brandname)->get();
        $total=count($result);
        echo $total;
    }

    //brand update method
    public function brand_update(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $emp_id = Auth::user()->emp_id;
        $brandName=$request->brandName;
        $ID=$request->ID;
        $created_at = Carbon::now()->toDateTimeString();
        $result = Brand::where('company_id', $company_id)->where('brand_id', $ID)->update(['brand_name'=> $brandName, 'user_id'=>$emp_id, 'updated_at'=>$created_at]);

       if($result){   
        // $this->db()->getReference('brands/'.$ID)->update([
        //   'brand_name'=> $brandName, 
        //   'updated_at'=> date('y-m-d'),
        //   'user_id'=> $emp_id,
        // ]);        
        echo 1;
       }else{
            echo 0;
       }

    }

    //delte brand
    public function brand_delete(Request $request)
    {
        $company_id = Auth::user()->company_id;
      $ID=$request->BrandID;
        $check = Product::where('company_id', $company_id)->where('brand_id', $ID)->get();
        $check = count($check);
        if($check){
            echo 0;
        }else{
            $result = Brand::where('company_id', $company_id)->where('brand_id',$ID)->delete();
            // $this->db()->getReference('brands/'.$ID)->remove();
            echo 1;
        }
    }

    //status change inactive
    public function inactive($brand_id)
    {
        $company_id = Auth::user()->company_id;
        $created_at = Carbon::now()->toDateTimeString();
         $inactive =Brand::where('company_id', $company_id)->where('brand_id', $brand_id)->update([ 'status' => 0, 'updated_at'=>$created_at]);
         if($inactive)
         {
            return redirect()->back();
         }


    }

    //status change active
     public function active($brand_id)
    {
        $company_id = Auth::user()->company_id;
        $created_at = Carbon::now()->toDateTimeString();
         $active =Brand::where('company_id', $company_id)->where('brand_id', $brand_id)->update([ 'status' => 1, 'updated_at'=>$created_at]);
         if($active)
         {
            return redirect()->back();
         }


    }

//brand search
    public function searchBrand(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $inputText = $request->inputText;

         $result=Brand::where('company_id', $company_id)->where('brand_name', 'LIKE', '%'.$inputText.'%')->orderBy('brand_id', 'desc')->get();
         $sub_category = Sub_category::where('company_id', $company_id)->where('status', 1)->get();

         if(count($result) > 0)
         {
                foreach($result as $brand)
                {
                    echo '<tr id="conr'.$brand->brand_id.'">

                            <td>
                                <span id="s'.$brand->brand_id.'">'.$brand->brand_name.'</span>
                            <input type="hidden" value="'.$brand->brand_name.'" name="TypeName" autocomplete="off" id="in'.$brand->brand_id.'">
                            <span  id="brandName'.$brand->brand_id.'"></span>
                          </td>
                          <span id="ablinput"></span>';
                          
                    echo '<td>';

                            if($brand->status == 0)
                            {
                                echo '<span>Inactive</span>';
                            }else{
                                echo '<span>Active</span>';
                            } 
                     echo  '</td>';

                     echo '<td>';

                            if($brand->status == 0)
                            {
                                echo '<a href="brand/active/'.$brand->brand_id.'" class="btn btn-sm btn-danger" data-toggle="tooltip" data-placement="top" title="Active"><i class="fa fa-times" aria-hidden="true"></i></a>&nbsp;';
                            }else{
                                echo '<a href="brand/inactive/'.$brand->brand_id.'" class="btn btn-sm btn-success" data-toggle="tooltip" data-placement="top" title="InActive"><i class="fa fa-check" aria-hidden="true"></i></a>&nbsp;';
                            } 
                            echo  '<button class="btn btn-sm bg-primary eb'.$brand->brand_id.' text-white" data-toggle="tooltip" data-placement="top" title="Edit" id="'.$brand->brand_id.'" onclick="conedit_data(id)"><i class="fa fa-edit"></i></button>
                              <button type="button" data-toggle="tooltip" data-placement="top" title="OK" onclick="conupdate('.$brand->brand_id.')" class="btn update btn-sm btn-primary text-white" id="ub'.$brand->brand_id.'" style="display:none"><i class="fa fa-check"></i></button>
                              <button data-toggle="tooltip" data-placement="top" title="Delete" class="btn btn-sm bg-danger text-white" id="'.$brand->brand_id.'" onclick="delete_data(id)" ><i class="fa fa-trash" aria-hidden="true"></i></button>
                            </td>';
                    echo '</tr>';
                }
         }else{
            echo '<tr><td colspan="3">Brand No Found</td></tr>';
         }
    }

   
}
