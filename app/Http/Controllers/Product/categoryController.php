<?php

namespace App\Http\Controllers\Product;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Model\Sub_category;
use App\Model\Product_type;
use App\Model\Category;
use Carbon\Carbon;
use Gate;
use Auth;
use Toastr;

class categoryController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

        //all category view
    public function category()
    {
        $company_id = Auth::user()->company_id;
        $categories = Category::where('company_id', $company_id)->orderBy('category_name')->paginate(50);
        $Product_type = Product_type::where('company_id', $company_id)->orderBy('type_name')->where('status',1)->get();
       return view('category.product_category', compact('categories','Product_type'));
    }

    //category check by jequery
    public function category_check(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $category_name = $request->category_name;
        $type_id = $request->type_id;
        $check = Category::where('company_id', $company_id)->where('type_id', $type_id)->where('category_name', $category_name)->first();
        if ($check) {
            return 1;
        }else{
            return 0;
        }
    }

    //category store
    public function category_store(Request $request)
    {
       $company_id = Auth::user()->company_id;
        $this->validate($request, [
        'type_id' => 'required',
        'category_name' => 'required',

      ]);

        $name = $request->category_name;
        $status = $request->status;
        $type_id = $request->type_id;

        $check = Category::where('company_id', $company_id)->where('type_id', $type_id)->where('category_name', $name)->first();
        if ($check) {
            Toastr::warning('Opps!!! This Category alrady taken.','Fail');
           return back();
        }else{
            $category_id = Category::max('category_id')+1;

            if($category_id == 1)
            {
                $category_id =100;
            }

            $product_category = new Category;

            $product_category->company_id = $company_id;
            $product_category->category_name = $name;
            $product_category->status = $status;
            $product_category->category_id = $category_id;
            $product_category->type_id = $type_id;
            $product_category->created_at = Carbon::now();
            $product_category->user_id = Auth::user()->emp_id;
            $product_category->save();

            Toastr::success('Category has been saved successfully.','success');
            return redirect()->back();
        }
      
    }

    //category edit
    public function category_edit(Request $request)
    {
        $company_id = Auth::user()->company_id;
         
        $type_id = $request->type_id;
        $category_id = $request->category_id;        
        $category_name = $request->category_name;
        $result = Category::where('company_id', $company_id)->where('type_id', $type_id)->where('category_name',$category_name)->get();
        $total=count($result);
        return $total;

    }

    //update category
    public function category_update(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $emp_id = Auth::user()->emp_id;
         
        $CatagoryName=$request->CatagoryName;
        $category_id=$request->category_id;
        $type_id=$request->type_id;
        $created_at = Carbon::now();
        $result = Category::where('company_id', $company_id)->where('category_id', $category_id)->update(['category_name'=> $CatagoryName, 'type_id'=>$type_id, 'user_id'=>$emp_id, 'updated_at'=>$created_at]);

        if ($result) {
          return 1;
        }else{
          return 0;
        }
    }

    //delete function
    public function category_delete(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $ID=$request->ID;
        $check = Sub_category::where('company_id', $company_id)->where('category_id', $ID)->get();
        $check = count($check);
        if($check){
            return 0;
        }else{
            $result = Category::where('company_id', $company_id)->where('category_id',$ID)->delete();
            return 1;
        }
    }

    //status change for Inactive
    public function inactive($category_id)
    {
        $company_id = Auth::user()->company_id;
        $created_at = Carbon::now();
         $inactive =Category::where('company_id', $company_id)->where('category_id', $category_id)->update([ 'status' => 0, 'updated_at'=>$created_at]);
         if($inactive)
         {
            return redirect()->back();
         }


    }

    //status change for active
    public function active($category_id)
    {
        $company_id = Auth::user()->company_id;
        $created_at = Carbon::now();
         $active =Category::where('company_id', $company_id)->where('category_id', $category_id)->update(['status' => 1, 'updated_at'=>$created_at]);
         if($active)
         {
            return redirect()->back();
         }


    }

    //search category

    public function searchCategory(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $inputText = $request->inputText;

        $categories = Category::where('company_id', $company_id)->where('category_name', 'LIKE', '%'.$inputText.'%')->orderBy('category_name')->limit(100)->get();
        $Product_type = Product_type::where('company_id', $company_id)->orderBy('type_name')->where('status',1)->get();
        $result = '';
        if(count($categories) > 0)
        {
            foreach($categories as $data)
            {
               $result .= '<tr id="conr'.$data->category_id.'">
                    <td class="text-capitalize" >

                      <span id="typehh'. $data->category_id .'" > '. strtolower($data->Product_type->type_name) .'</span>

                      <select  name="type_id" id="typess'. $data->category_id .'" class="form-control text-capitalize d-none" >
                          <option value="">Select Product Type</option>';
                          foreach($Product_type as $type){
                              $result .= ' <option value="'. $type->type_id .'"';

                              if($data->type_id == $type->type_id) {
                                  $result .= "selected";
                              }
                              $result .= '>'. strtolower($type->type_name) .'</option>';
                                
                           }
                      $result .= '</select>
                    </td>';

               $result .= '<td class="text-capitalize">
                    <span id="conhh'.$data->category_id.'">'.strtolower($data->category_name).'</span>
                    <input type="hidden" value="'.strtolower($data->category_name).'" name="CatagoryName" class="text-capitalize" id="conii'.$data->category_id.'" contenteditable>
                    <span id="categoryName'.$data->category_id.'"></span>
                  </td>';
                $result .= '<td>';
                        if($data->status==0)
                        {
                            $result .= '<span class="btn btn-red">Inactive</span> ';
                        }else{

                            $result .= '<span class="btn btn-blue">Active</span> ';
                        }
                $result .= '<td>';
                    if (Auth::user()->user_type == 'management') {
                        $active = 'category/active/'.$data->category_id;
                        $inactive = 'category/inactive/'.$data->category_id;
                    }else{
                        $active = '#';
                        $inactive = '#';
                    }
                    if($data->status==0)
                    {
                        $result .= '<a href="'.$active.'"  class="btn mr-1 btn-red" data-toggle="tooltip" data-placement="top" title="Click for Active"><i class="fa fa-times" aria-hidden="true"></i></a>';
                    }else{

                        $result .= '<a href="'.$inactive.'" class="btn mr-1 btn-blue" data-toggle="tooltip" data-placement="top" title="Click for Inactive"><i class="fa fa-check" aria-hidden="true"></i></a> ';
                      }

                   $result .= ' <button class="btn mr-1 btn-blue eb'.$data->category_id.' text-white" id="'.$data->category_id.'" data-toggle="tooltip" data-placement="top" title="Edit" onclick="edit_data(id)"><i class="fa fa-edit"></i></button>
                    <button class="btn update mr-1 btn-blue" onclick="updatep('.$data->category_id.')" data-toggle="tooltip" data-placement="top" title="OK" id="conu'.$data->category_id.'" style="display:none"><i class="fa fa-check"></i></button>
                    <button class="btn mr-1 btn-red text-white" id="'.$data->category_id.'" data-toggle="tooltip" data-placement="top" title="Delete" onclick="delete_data(id)"><i class="fa fa-trash" aria-hidden="true"></i></button>
                  </td>';
                     
                     
                 $result .=  '</td>';

               $result .= '</tr>';
            }
        }else{
            $result .= '<tr><td colspan="4">No Category found</td></tr>';
        }
        return $result;
    }
}
