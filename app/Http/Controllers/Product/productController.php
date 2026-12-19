<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Model\Bill_detail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Model\Brand;
use App\Model\Category;
use App\Model\Product;
use App\Model\Product_type;
use App\Model\Purchase_detail;
use App\Model\Sub_category;
use App\Model\Product_view;
use App\Model\Location_detail;
use App\Model\Supplier;
use App\Model\Product_stock;
use App\Model\Product_stock_view;
use App\Model\Damage;
use App\Model\Quotation_detail;
use App\Model\Requisition_detail;
use Carbon\Carbon;
use Gate;
use Validator;
use Toastr;
use Auth;


class productController extends Controller
{

    public function __construct()
    {
      return $this->middleware('auth');
    }    

    //all product view function
    public function index()
    {
      $company_id = Auth::user()->company_id;
      $products = Product_view::where('company_id', $company_id)->orderBy('product_name')->simplePaginate(100);
      return view('product.product_all', compact('products'));
    }

    //product add
    public function product_add()
    {
      $company_id = Auth::user()->company_id;      
      $Product_type = Product_type::where('company_id', $company_id)->where('status',1)->orderBy('type_name')->get();
      $brands = Brand::where('company_id', $company_id)->orderBy('brand_name')->get();
      return view('product.product_add', compact( 'Product_type', 'brands'));
    }


    //product name chack by jequery
    public function name_check(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $ProName = $request->ProName;
      $type_id = $request->type_id;
      $category_id = $request->category_id;
      $sub_cat_id = $request->sub_cat_id;
      $brand_id = $request->brand_id;
      $total = Product_view::where('company_id', $company_id)->where('product_name', $ProName)->where('type_id', $type_id)->where('category_id', $category_id)->where('sub_cat_id', $sub_cat_id)->where('brand_id', $brand_id)->count();
      return $total;
    }

    //search sub-category by jequery
    public function subcategory_search(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $catId = $request->catId;
      $result = Sub_category::where('company_id', $company_id)->where('category_id', $catId)->orderBy('sub_cat_name')->get();
      $result = '';
      if (count($result)) {
        $result .= '<option value="">Select Sub Category</option>';
        foreach ($result as $data) {
          $result .= '<option value="'.$data->sub_cat_id.'" class="text-capitalize" >'.strtolower($data->sub_cat_name).'</option>';
        }
      }else{
        $result .= '0';
      }
      return $result;
    }

    //auto select sub category 
    public function subcategory_select(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $catId = $request->catId;
      $productId = $request->productId;
      $product = Product::where('company_id', $company_id)->where('product_id', $productId)->first();
      $categories = Sub_category::where('company_id', $company_id)->where('category_id', $catId)->orderBy('sub_cat_name')->get();
      $result = '';
      if (count($categories)) {
        $result .= '<option value="">Select Sub Category</option>';
        foreach ($categories as $data) {
          if($product->sub_category_id == $data->sub_cat_id)
          {
            $result .= '<option selected value="'.$data->sub_cat_id.'" class="text-capitalize" >'.strtolower($data->sub_cat_name).'</option>';
          }else{
            $result .= '<option value="'.$data->sub_cat_id.'" class="text-capitalize" >'.strtolower($data->sub_cat_name).'</option>';
          }            
        }
      }else{
        $result .= '0';
      }
      return $result;
    }

    /// product id generate function
    public function select_category(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $type_id = $request->type_id;
      $category = Category::where('company_id', $company_id)->where('type_id', $type_id)->where('status',1)->orderBy('category_name')->get();
      $result = '';
      if (count($category)) {
        $result .= '<option value=""> Select Category </option>';
        foreach ($category as $key => $data) {
          $result .= '<option value="'. $data->category_id .'" class="text-capitalize" > '. ucwords(strtolower($data->category_name)) .' </option>';
        }
      }else{
        $result .= '0';
      }
      return $result;
    }


    //product store function
    public function product_store(Request $request)
    {
      $company_id = Auth::user()->company_id;  
      $this->validate($request,[            
        'type_id'=>'required',
        'brand_id'=>'required',
        'category_id'=>'required',
        'sub_cat_id'=>'required',
        'product_id'=>'required',
        'reorder'=>'required',
        'product_name'=>'required',
        'product_unit'=>'required',
        'sell_percentage'=>'required',
      ]);

      $check = Product_view::where('company_id', $company_id)->where('product_name', $request->product_name)->where('type_id', $request->type_id)->where('category_id', $request->category_id)->where('sub_cat_id', $request->sub_cat_id)->where('brand_id', $request->brand_id)->get();
      if (count($check) > 0) {
        Toastr::warning('Opps!!! This product already taken.');
        return back();
      }else{
        $typesss = Product_type::where('company_id', $company_id)->where('type_id', $request->type_id)->first();
        $type = strtoupper($typesss->type_name);
        $id = Product::max('id');
        $length = strlen($id);
        if ($length == NULL) {
          $product_id = substr($type, 0,1).'00001';          
        }else{
          $prod = Product::where('company_id', $company_id)->where('id', $id)->first();
          $length = strlen($prod->product_id)-1;        
          $id = substr($prod->product_id, 1, $length)+1;
          $id_leng = strlen($id);
          switch ($id_leng) {
            case '1':
              $product_id = substr($type, 0,1).'0000'.$id;
              break;
             
             case '2':
              $product_id = substr($type, 0,1).'000'.$id;
              break;
             
             case '3':
              $product_id = substr($type, 0,1).'00'.$id;
              break;
             
             case '4':
              $product_id = substr($type, 0,1).'0'.$id;
              break;
             
             default :
              $product_id = substr($type, 0,1).$id;  
              break;               
          }
        } 
        $data=array();
        $data['company_id'] = $company_id;
        $data['product_id'] = $product_id;
        $data['reorder'] = $request->reorder;
        $data['brand_id'] = $request->brand_id;
        $data['sub_category_id'] = $request->sub_cat_id;
        $data['user_id'] = Auth::user()->emp_id;
        $data['product_unit'] = $request->product_unit;
        $data['sell_percentage'] = $request->sell_percentage;
        $data['product_name'] = $request->product_name;
        $data['name_type'] = $request->name_type;
        $data['description'] = $request->description;
        $data['orginal_price'] = $request->orginal_price;
        $data['status'] = 1;
        $data['created_at'] = Carbon::now();
        $result = Product::insert($data);

        if ($result) {
          Toastr::success('Product has been successfully saved!','saved');
          return redirect()->route('product.all');
        }
      } 
    }

    //status change for Inactive
    public function Inactive($product_id)
    {
      $company_id = Auth::user()->company_id;
      Product::where('company_id', $company_id)->where('product_id', $product_id)->update(['status' => 0]);
      return redirect()->back();
    }

    //status change for active
     public function active($product_id)
    {
      $company_id = Auth::user()->company_id;
      Product::where('company_id', $company_id)->where('product_id', $product_id)->update(['status' => 1]);
      return redirect()->back();
    }

    //product view
    public function product_view($product_id)
    {
      $company_id = Auth::user()->company_id;
      $product = Product_view::where('company_id', $company_id)->where('product_id', $product_id)->first();
      $result = '<div class="row">
        <div class="col-md-2 px-1">
          <div class="form-group">
            <label class="font-weight-bold mb-0" for="product_id">Product ID : </label>
            <input type="text" class="form-control" value="'.$product->product_id.'" readonly="true">                     
          </div> 
        </div>
        <div class="col-md-2 px-1">
          <div class="form-group">
            <label class="font-weight-bold mb-0">Product Type:</label> 
            <input type="text" class="form-control" value="'.$product->type_name.'" readonly>
          </div>
        </div>
        <div class="col-md-3 px-1">
          <div class="form-group">
            <label class="font-weight-bold mb-0">Product Category:</label> 
            <input type="text" class="form-control" value="'.$product->category_name.'" readonly>
          </div>
        </div>
        <div class="col-md-3 px-1">
          <div class="form-group">
            <label class="font-weight-bold mb-0">Product Sub Category:</label> 
            <input type="text" class="form-control" value="'.$product->sub_cat_name.'" readonly>
          </div>
        </div>
        <div class="col-md-2 px-1">
          <div class="form-group">
            <label class="font-weight-bold mb-0">Product Brand:</label> 
            <input type="text" class="form-control" value="'.$product->brand_name.'" readonly>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6 px-1">
          <div class="form-group">              
            <label class="font-weight-bold mb-0" for="product_name">Product: </label>
            <input type="text" class="form-control"  value="';
              if($product->name_type <> 'name'){
                $result .= $product->name_type.' : ';
              }
              $result .= $product->product_name.'" readonly="true" > 
          </div>
        </div>

        <div class="col-md-3 px-1">
          <div class="form-group">
            <label class="font-weight-bold mb-0">Product Unit : </label>                
            <input type="text" class="form-control"  value="'.$product->product_unit.'" readonly="true" >             
          </div>
        </div>
        <div class="col-md-3 px-1">
          <div class="form-group">
            <label for="sell_percentage" class="font-weight-bold mb-0">Sell Percentage %: </label>
            <input type="text" class="form-control"  value="'.$product->sell_percentage.'" readonly="true" > 
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12 px-1">              
          <div class="form-group">
            <label class="font-weight-bold mb-1">Description : </label>
            <div class="border p-1 rounded" >'.$product->description.'</div>
          </div>
      </div>'; 
      return $result;
    }

    //product edit view 
    public function product_edit($product_id)
    {
      $company_id = Auth::user()->company_id;
      $quotation = Quotation_detail::where('company_id',$company_id)->where('product_id',$product_id)->first();
      $requisition = Requisition_detail::where('company_id',$company_id)->where('product_id',$product_id)->first();
      $bill = Bill_detail::where('company_id',$company_id)->where('product_id',$product_id)->first();
      $purchase = Purchase_detail::where('company_id',$company_id)->where('product_id',$product_id)->first();
      if ($quotation || $requisition || $bill || $purchase) {
        Toastr::warning('You can not edit the product, because it is used in quotation, requisition, bill or purchase!','Not Allowed!');
        return back();
      }else{
        $product = Product_view::where('company_id', $company_id)->where('product_id', $product_id)->first();
        $product_type = Product_type::where('company_id', $company_id)->orderBy('type_name')->get();
        $brands = Brand::where('company_id', $company_id)->where('status',1)->orderBy('brand_name')->get();
        $categories = Category::where('company_id', $company_id)->where('type_id',$product->type_id)->where('status',1)->orderBy('category_name')->get();
        $sub_categories = Sub_category::where('company_id', $company_id)->where('category_id',$product->category_id)->where('status',1)->orderBy('sub_cat_name')->get();
        return view('product.product_edit', compact('product', 'product_type', 'brands', 'categories','sub_categories'));
      }
    }

    //product update function 
    public function product_update(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $quotation = Quotation_detail::where('company_id',$company_id)->where('product_id',$request->product_id)->first();
      $requisition = Requisition_detail::where('company_id',$company_id)->where('product_id',$request->product_id)->first();
      $bill = Bill_detail::where('company_id',$company_id)->where('product_id',$request->product_id)->first();
      $purchase = Purchase_detail::where('company_id',$company_id)->where('product_id',$request->product_id)->first();
      if ($quotation || $requisition || $bill || $purchase) {
        Toastr::warning('You can not edit the product, because it is used in quotation, requisition, bill or purchase!','Not Allowed!');
        return back();
      }else{
        $this->validate($request,[        
          'type_id'=>'required',
          'category_id'=>'required',
          'sub_cat_id'=>'required',
          'brand_id'=>'required',
          'product_id'=>'required',
          'product_name'=>'required',
        // 'description'=>'required',
          'product_unit'=>'required',
          'sell_percentage'=>'required',
          'reorder'=>'required',
        ]);
        $data=array();
        $data['product_id'] = $request->product_id;
        $data['brand_id'] = $request->brand_id;
        $data['sub_category_id'] = $request->sub_cat_id;
        $data['user_id'] = Auth::user()->emp_id;
        $data['product_unit'] = $request->product_unit;
        $data['reorder'] = $request->reorder;
        $data['sell_percentage'] = $request->sell_percentage;
        $data['product_name'] = $request->product_name;
        $data['name_type'] = $request->name_type;
        $data['description'] = $request->description;
        $data['orginal_price'] = $request->orginal_price;
        $data['updated_at'] = Carbon::now();
        $result = Product::where('company_id', $company_id)->where('product_id', $request->product_id)->update($data);
        if ($result) {
          Toastr::success('Product updated successfully','Updated');
          return redirect('product/all');
        }else{
          Toastr::success('Product updated fail','Fail');
          return redirect('product/all');
        }
      }
    }

    //product delete with file
    public function product_delete(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $product_id = $request->product_id;        
      $check = Purchase_detail::where('company_id', $company_id)->where('product_id',$product_id)->get();
      $stock = Product_stock::where('company_id', $company_id)->where('product_id', $product_id)->get();
      if(count($check) > 0 || count($stock) > 0){
        return 0;
      }else{
        $delete=Product::where('company_id', $company_id)->where('product_id', $product_id)->delete();
        //   $this->db()->getReference('product/'.$product_id)->remove();
        return 1;
      }
      
    }


    public function searchProduct($product)
    {
      $company_id = Auth::user()->company_id;
      $products = Product_view::where('company_id', $company_id)->where('product_name',  'LIKE', '%'.$product.'%')->limit(100)->get();
      $result = '';
      if(count($products)){
        foreach($products as $product){
          $id = "'$product->product_id'";
          $result .= '<tr>
            <td>'.$product->product_id.'</td> 
            <td>'.$product->type_name.'</td>                           
            <td>'.$product->category_name.'</td>  
            <td>'.$product->sub_cat_name .'</td>
            <td>'.$product->brand_name.'</td> 
            <td>';
              if($product->name_type == 'Model'){
                $result .= 'Model: '.$product->product_name;
              }elseif($product->name_type == 'Size'){
                $result .= 'Size: '.$product->product_name;
              }elseif($product->name_type == 'Capacity'){
                $result .= 'Capacity: '.$product->product_name;
              }else{
                $result .= $product->product_name;
              }    
            $result .= '</td> 
            <td>';
              if($product->status == 0)
              {
                $result .= '<span class="btn-red" >Inactive</span>';
              }else{
                $result .= '<span class="btn-blue">Active</span>';
              }          
            $result .= '</td>
            <td>';
              if($product->status == 0){
                $result .= '<a href="'. route('product.active', $product->product_id) .'" class="btn btn-sm btn-blue mr-1 mb-1" data-toggle="tooltip" data-placement="top" title="Click for active product"><span><i class="fa fa-check" aria-hidden="true"></i></span></a>';
              }else{                      
                $result .= '<a href="'. route('product.Inactive', $product->product_id) .'" class="btn btn-sm btn-red mr-1 mb-1" data-toggle="tooltip" data-placement="top" title="Click for inactive product"><span><i class="fa fa-close" aria-hidden="true"></i></span></a>';
              }
              $result .= '<span class="btn btn-sm mr-1 btn-blue text-white mb-1" data-toggle="tooltip" data-placement="top" title="Click for product detail" onclick="productDetail('.$id.')"><i class="fa fa-eye"></i></span>
              <a class="btn btn-sm mr-1 btn-primary text-white mb-1" href="'. route('product.edit', $product->product_id) .'" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>                    
              <button class="btn btn-sm mr-1 btn-red text-white mb-1" data-toggle="tooltip" data-placement="top" title="Delete" onclick="delete_data('.$id.')"><i class="fa fa-trash" aria-hidden="true"></i></button>
              <form id="deleteFrom'. $product->product_id .'" method="post" action="'. route('product.delete') .'">
                <input type="hidden" name="_token"  value="'. csrf_token() .'">
                <input type="hidden" name="delete_id"  value="'. $product->product_id .'">
              </form>
            </td>  
          </tr>';
        }
      }else{
        $result .= '<tr><td colspan="8" class="text-center">Product not found</td></tr>';
      }
      return $result;
    }


    // stock controller
    public function stock()
    {
      $company_id = Auth::user()->company_id;      
      $product = Product_stock_view::where('company_id', $company_id)->where('status',1)->where('qty', '>',0)->latest()->paginate(15);
      return view('product.stock',compact('product'));
    }


    /// product details controller
    public function stock_details(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $product_id = $request->product_id;
        $details = Purchase_detail::where('company_id', $company_id)->with('product')->where('product_id', $product_id)->where('status', 1)->where('countdown_qty', '>', 0)->get();
        if (count($details)> 0 ) {
            foreach ($details as $key => $data) {
               echo '<tr>
                        
                        <td>'.$data->product->product_name.'</td>
                        <td>'.$data->supplier->SyName.'</td>
                        <td>'.$data->product->category->category_name.'</td>
                        <td>'.$data->product->brand->brand_name.'</td>
                        <td>'.$data->purchase_price.'</td>
                        <td>'.$data->sale_price.'</td>
                        <td>'.$data->countdown_qty.'</td>
                        <td class="damage_colm">
                            <input type="text" class="form-control w-50" name="qty[]" id="qty'.$data->barcode.'" onkeyup="damage_qtyf('.$data->barcode.')" >                            
                            <input type="hidden" class="form-control w-50" name="product_id" value="'.$data->product_id.'" >                            
                            <input type="hidden" class="form-control w-50" id="countdown_qty'.$data->barcode.'" value="'.$data->countdown_qty.'" >  
                            <input type="hidden" class="form-control w-50" name="barcode[]" value="'.$data->barcode.'" >                            
                        </td>
                    </tr>';
            }
        }else{
             echo '<tr>
                        <td colspan="8" class="text-center ">Data Not Found</td>
                        
                    </tr>';
        }
    }


    /// damge submit function
    public function damge_submit(Request $request)
    {
       $company_id = Auth::user()->company_id;
       $data = $request->all();

       foreach ($data['barcode'] as $key => $value) {

            
            if ($data['qty'][$key] > 0) {

               $product = Purchase_detail::where('company_id', $company_id)->where('barcode', $data['barcode'][$key])->where('product_id', $data['product_id'])->first();

               $data_d = array();
               $data_d['product_id'] = $data['product_id'];
               $data_d['barcode'] = $data['barcode'][$key];
               $data_d['qty'] = $data['qty'][$key];
               $data_d['purchase_price'] = $product->purchase_price;
               $data_d['total_amount'] = ceil($product->purchase_price * $data['qty'][$key]);

               $result = Damage::insert($data_d);

               $data_pd = array();
               $net_qty = ($product->countdown_qty - $data['qty'][$key]);
                if ($net_qty > 0) {
                    $data_pd['countdown_qty'] = $net_qty;
                    $data_pd['status'] = 1;
                }else{
                    $data_pd['countdown_qty'] = 0;
                    $data_pd['status'] = 0;
                }

                $result_pd = Purchase_detail::where('company_id', $company_id)->where('barcode', $data['barcode'][$key])->where('product_id', $data['product_id'])->update($data_pd);

                $stock = Product_stock::where('company_id', $company_id)->where('product_id', $data['product_id'])->first();
                $net_stock = $stock->qty - $data['qty'][$key];
                $stock = Product_stock::where('product_id', $data['product_id'])->update(['qty'=>$net_stock]);

            }
           
       }

       return back();
    }


    // stock product search
    public function stock_search(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $name = $request->product;
        
        $product = Product_stock::where('company_id', $company_id)->with('product')->where('status', 1)->where('product_name','LIKE','%'.$name.'%')->orwhere('product_id','LIKE','%'.$name.'%')->limit(10)->get();
        if (count($product) > 0) {
            foreach ($product as $key => $data) {
                echo '<tr>                        
                        <td>'. $data->product_id .'</td>
                        <td>'. $data->product->product_name .'</td>
                        <td>'. $data->supplier->SyName .'</td>
                        <td>'. $data->product->category->category_name .'</td>
                        <td>'. $data->product->brand->brand_name .'</td>
                        <td>'. $data->purchase_price .'</td>
                        <td>'. $data->sale_price .'</td>
                        <td>'. $data->qty .'</td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="Details Stock" onclick="stockDetails('. $data->product_id .')" ><i class="fa fa-eye"></i></button>
                        </td>
                        
                      </tr>';
            }
        }
    }



    /// this function for opening stock 
    public function  opening_stock()
    {

        $company_id = Auth::user()->company_id;
        $data = array();
        $product_id = Product::max('product_id')+1;
        $data['Product_type'] = Product_type::where('company_id', $company_id)->get();
        $data['Suppliers'] = Supplier::where('company_id', $company_id)->get();
        $data['brands'] = Brand::where('company_id', $company_id)->get();
        $data['categories'] = Category::where('company_id', $company_id)->get();

        if ($product_id = 1) {
          $data['product_id'] = 100;
        }else{
          $data['product_id'] = $product_id;
        }

        return view('product.opening_stock', $data);
    }



    // this function for select subcategory under category
    public function select_subcategory(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $category_id = $request->category_id;
      $category = Sub_category::where('company_id', $company_id)->where('category_id', $category_id)->orderBy('sub_cat_name')->where('status',1)->get();
      $result = '';
      if (count($category)) {
        $result .= '<option value=""> Select Sub Category</option>';
        foreach ($category as $key => $data) {
          $result .= '<option value="'. $data->sub_cat_id .'" class="text-capitalize"> '. ucwords(strtolower($data->sub_cat_name)) .' </option>';
        }
      }else{
        $result .= '0';
      } 
      return $result;     
    }


        // this function for select brnad  under sub category
    public function brand_select(Request $request)
    {
        $company_id = Auth::user()->company_id;

        $type_id = $request->type_id;
        $category_id = $request->category_id;
        $sub_cat_id = $request->sub_cat_id;
        // $brand = Brand::where('company_id', $company_id)->orderBy('brand_name')->get();
        $brand = Product_view::where('type_id',$type_id)->where('category_id',$category_id)->where('sub_cat_id',$sub_cat_id)->groupBy('brand_id')->orderBy('brand_name')->get(['brand_id','brand_name','company_id']);
        if (count($brand) > 0) {
          echo '
                <option value=""> Select Brand </option>
                ';
          foreach ($brand as $key => $data) {
            echo '
                <option value="'. $data->brand_id .'"> '. $data->brand_name .' </option>
                ';
          }
        }else{
          echo 0;
        }
      
    }


        // this function for select brnad  under sub category
    public function product_brand_select(Request $request)
    {
      $company_id = Auth::user()->company_id;
      $sub_cat_id = $request->sub_cat_id;
      $brand = Brand::where('company_id', $company_id)->orderBy('brand_name')->where('status',1)->get();
      $result = '';
      if (count($brand) > 0) {
        $result .= '<option value=""> Select Brand </option>';
        foreach ($brand as $key => $data) {
          $result .= '<option value="'. $data->brand_id .'" class="text-capitalize" > '. strtolower($data->brand_name) .' </option>';
        }
      }else{
        $result .= '0';
      }
      return $result;      
    }



     /// product id generate function
    public function create_id(Request $request)
    {
        $company_id = Auth::user()->company_id;
        $type = strtoupper($request->type);
        $id = Product::max('id');
        $length = strlen($id);
        if ($length == NULL) {
          $product_id = substr($type, 0,1).'00001';
          
        }else{
          $prod = Product::where('company_id', $company_id)->where('id', $id)->first();
          $length = strlen($prod->product_id)-1;        
          $id = substr($prod->product_id, 1, $length)+1;
          $id_leng = strlen($id);
          switch ($id_leng) {
            case '1':
              $product_id = substr($type, 0,1).'0000'.$id;
              break;
             
             case '2':
              $product_id = substr($type, 0,1).'000'.$id;
              break;
             
             case '3':
              $product_id = substr($type, 0,1).'00'.$id;
              break;
             
             case '4':
              $product_id = substr($type, 0,1).'0'.$id;
              break;
             
             default :
              $product_id = substr($type, 0,1).$id;  
              break;
          }
        }  
        return $product_id;
    }
    
    
    
    
    
        //// product price form controller
    public function price()
    {
        $company_id = Auth::user()->company_id;
        $data = [];
        $data['product'] = Product_view::where('company_id', $company_id)->where('category_name', 'Inverter')->where('orginal_price',0)->orderBy('sub_cat_name')->get();
        return view('product.price',$data);
    }
    

    public function save_price(Request $request)
    {
      $data = $request->all();
      $company_id = Auth::user()->company_id;
      $created_at = Carbon::now()->toDateTimeString();
      foreach ($data['product_id'] as $key => $value) {
        if ($data['price'][$key] > 0) {
          $result = Product::where('company_id', $company_id)->where('product_id', $data['product_id'][$key])->update(['orginal_price'=>$data['price'][$key], 'updated_at'=>$created_at]);
        }

      }
      Toastr::success("Price saved successfully");
      return back();
    }








}
