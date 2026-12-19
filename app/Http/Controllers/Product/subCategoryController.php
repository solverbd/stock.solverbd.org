<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Model\Sub_category;
use App\Model\Product;
use App\Model\Product_type;
use App\Model\Category;
use Carbon\Carbon;
use Gate;
use Auth;
use Toastr;

class subCategoryController extends Controller
{
    public function __construct()
    {
      $this->middleware('auth');
    }
    

    //sub categor for all 
    public function subcategory()
    {
       $company_id = Auth::user()->company_id;
       $subcategories = Sub_category::with('category')->where('company_id', $company_id)->orderBy('sub_cat_name')->paginate(50);
       $product_type = Product_type::where('company_id', $company_id)->orderBy('type_name')->get();
       return view('sub_category.product_subcategory', compact('subcategories','product_type'));

    }

    //search catgegory by jequery
    public function category_search(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $inputText = $request->inputText;
      $categories = Category::where('company_id', $company_id)->where('category_name','LIKE','%'.$inputText.'%')->get();
      $result = '';
      $result .= '<br><table class="table table-sm badge-warning table-hover " id="dataTable" width="100%" cellspacing="0"><tr><th class="text-center text-primary">Category Name </th></tr>';
        if (count($categories) == 0) {
          $result .= '<tr><td class="text-center">No data found </td></tr>';
        }else{
           foreach ($categories as $key => $value) {
            $result .= "<tr><td class='text-capitalize' >".strtolower($value->category_name)."<span class='float-right btn btn-blue' onclick='addForm(id)' id=".$value->category_id.">Ok</apan></td></tr>";
          }
        }

      $result .= "</table>";
      return $result;

    }


      //category input
    public function category_input(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $CatagoryID=$request->catId;
      $result=Category::where('company_id', $company_id)->where('category_id',$CatagoryID)->first();
      return $result->category_name;
    }

    //store subcategory
    public function subcategory_store(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $this->validate($request, [
        'type_id' => 'required',
        'category_id'=>'required',
        'sub_cat_name'=>'required',
      ]);

      $name = $request->sub_cat_name;
      $status = $request->status;
      $Catagory_ID = $request->category_id;
      $check = Sub_category::where('company_id', $company_id)->where('sub_cat_name', $name)->where('category_id', $Catagory_ID)->first();
      if ($check) {
        Toastr::warning('Opps!!! This sub category already taken.','fail');
        return back();
      }else{

        $sub_cat_id = Sub_category::max('sub_cat_id')+1;

        if($sub_cat_id == 1)
        {
          $sub_cat_id =100;
        }
        
        $product_subcategory = new Sub_category;
        $product_subcategory->company_id = $company_id;
        $product_subcategory->sub_cat_name = $name;
        $product_subcategory->status = $status;
        $product_subcategory->sub_cat_id = $sub_cat_id;
        $product_subcategory->category_id = $Catagory_ID;
        $product_subcategory->created_at = Carbon::now();
        $product_subcategory->user_id = Auth::user()->emp_id;
        $product_subcategory->save();

        Toastr::success('Sub category add successfully','success');
        return redirect()->back(); 
      }
    }



      //subcategory check
    public function subcategory_check(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $SubCatName = $request->SubCatName;
        $Cs_Catagory_ID = $request->Cs_Catagory_ID;
        $result = Sub_category::where('company_id', $company_id)->where('sub_cat_name', $SubCatName)->where('category_id', $Cs_Catagory_ID)->get();
        $total=count($result);
        return $total;
    }



      //edit sub category view
    public function subcategory_edit(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $SubCatName=$request->SubCatName;
        $id = $request->id;
        $result = Sub_category::where('company_id', $company_id)->where('sub_cat_id','!=',$id)->where('sub_cat_name',$SubCatName)->get();
        $total=count($result);
        return $total;
    }



        //subcategory update
    public function subcategory_update(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $created_at = Carbon::now();
        $emp_id = Auth::user()->emp_id;
        $SubCatName=$request->SubCatName;
        $sub_cat_id=$request->sub_cat_id;
        $category_id=$request->category_id;
        $result = Sub_category::where('company_id', $company_id)->where('sub_cat_id', $sub_cat_id)->update(['sub_cat_name'=> $SubCatName, 'category_id'=>$category_id, 'user_id'=>$emp_id, 'updated_at'=>$created_at]);
        
       if ($result) {
            return 1;
       }else{
            return 0;
       }
       
    }



        // subcategory delete
    public function subcategory_delete(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $ID=$request->ID;
        $check = Product::where('company_id', $company_id)->where('sub_category_id', $ID)->get();
        $check = count($check);
        if($check){
            return 0;
        }else{
            $result = Sub_category::where('company_id', $company_id)->where('sub_cat_id', $ID)->delete();
            // $this->db()->getReference('sub_categories/'.$ID)->remove();
            return 1;
        }

    }

    //sub category inactive
    public function inactive($subcategory_id)
    {
        $company_id = Auth::user()->company_id;
        $created_at = Carbon::now();
        $inactive =Sub_category::where('company_id', $company_id)->where('sub_cat_id', $subcategory_id)->update(['status' => 0, 'updated_at'=>$created_at]);
        if($inactive)
        {
          return redirect()->back();
        }


    }


    //statusn change for active
    public function active($subcategory_id)
    {
         $company_id = Auth::user()->company_id;
         $created_at = Carbon::now();
         $active =Sub_category::where('company_id', $company_id)->where('sub_cat_id', $subcategory_id)->update(['status' => 1, 'updated_at'=>$created_at]);
         if($active)
         {
            return redirect()->back();
         }

    }

    public function searchSubcategory(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $inputText = $request->inputText;

        $categories=Sub_category::with('category')->where('company_id', $company_id)->where('sub_cat_name', 'LIKE', '%'.$inputText.'%')->orderBy('sub_cat_name')->limit(50)->get();        
        $result = '';
        if(count($categories) > 0)
        {
            foreach($categories as $data)
            {
                $category = Category::where('company_id', $company_id)->where('type_id',$data->category->product_type->type_id)->orderBy('category_name')->get();
                $result .= '<tr id="conr'.$data->sub_cat_id.'">';
                $result .= '
                      <td class="text-capitalize" >
                        <span> '.strtolower($data->category->product_type->type_name).' </span>
                      </td>

                      <td class="text-capitalize">
                          <span class="cat_name'. $data->sub_cat_id.'">'.strtolower($data->category->category_name).'</span>
                            <select name="category_id" id=""  class="cat_in'.$data->sub_cat_id.' text-capitalize d-none">
                            <option value="">Select Category</option>';
                            foreach($category as $cats){
                                $result .= '<option value="'. $cats->category_id .'"';
                                if($data->category_id == $cats->category_id){
                                  $result .= "selected";
                                }

                               $result .= ' class="text-capitalize">'. strtolower($cats->category_name) .'</option>';
                            }
                    $result .= '</select>                    
                        </td>
                        <td class="text-capitalize" >
                          <span class="sub_cat_name'.$data->sub_cat_id .'">'.strtolower($data->sub_cat_name).'</span>
                          <input type="hidden" value="'.strtolower($data->sub_cat_name).'" name="SubCatName" class="sub_cat_in'.$data->sub_cat_id.' text-capitalize" contenteditable>
                          <span  id="subCategory'.$data->sub_cat_id.'"></span>
                        </td>';

                $result .= '<td>';
                            if($data->status==0)
                            {
                                $result .= '<span class="btn btn-blue">Inactive</span>';
                            }else{

                                $result .= '<span class="btn btn-blue">Active</span>';
                            }
                $result .= '<td>';
                    if (Auth::user()->user_type == 'management') {
                        $active = 'subcategory/active/'.$data->sub_cat_id;
                        $inactive = 'subcategory/inactive/'.$data->sub_cat_id;
                    }else{
                        $active = '#';
                        $inactive = '#';
                    }
                    if($data->status==0)
                        {
                            $result .= ' <a href="'.$active.'" data-toggle="tooltip" data-placement="top" title="Click for Active"  class="btn mr-1 btn-red"><i class="fa fa-times" aria-hidden="true"></i></a> &nbsp;';
                        }else{

                            $result .= '<a href="'.$inactive.'" data-toggle="tooltip" data-placement="top" title="Click for Inactive" class="btn mr-1 btn-blue"><i class="fa fa-check" aria-hidden="true"></i></a> &nbsp;';
                        }

                    $result .= '<button class="btn mr-1 btn-blue edit_btn'.$data->sub_cat_id.' text-white" data-toggle="tooltip" data-placement="top" title="Edit" id="'.$data->sub_cat_id.'" onclick="edit_data(id)"><i class="fa fa-edit"></i></button>
                      
                      
                      <button type="button" data-toggle="tooltip" data-placement="top" title="OK" onclick="update('.$data->sub_cat_id.')" class="btn update btn-blue mr-1 update_btn'.$data->sub_cat_id.'"  style="display:none"><i class="fa fa-check"></i></button>

                      <button class="btn mr-1 btn-red" data-toggle="tooltip" data-placement="top" title="Delete" id="'.$data->sub_cat_id.'" onclick="delete_data(id)" ><i class="fa fa-trash" aria-hidden="true"></i></button>
                    </td>';

                $result .= '</td>';

               $result .= '</tr>';
            }
        }else{
            $result .= '<tr><td colspan="5"> Subcategory Not found</td></tr>';
        }
        return $result;
    }

}
