<?php
namespace App\Http\Controllers\profile;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\Model\Employee;
use Auth;
use Illuminate\Support\Facades\File;
use Gate;
class ProfileSetupController extends Controller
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




    public function index($id){
        $company_id = Auth::user()->company_id;
        
        $profile_data = User::where('status',1)->where('company_id',$company_id)->where('emp_id',$id)->first();
        return view('profile.profile',compact('profile_data'));
    }


    public function image_update(Request $request){
        $company_id = Auth::user()->company_id;
        
        $id    = $request->id;
        $image = $request->image;

        $data = User::where('company_id',$company_id)->where('emp_id',$id)->first();

        if($data->user_type == 'admin'){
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
            $path               = 'images/profile_image/'.$image_name;

            file_put_contents($path, $image);

            User::where('company_id',$company_id)->where('emp_id',$id)->update([
                'image'=>$path,
            ]);
            echo 1; 

        }else{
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
            $path               = 'images/employee-img/'.$image_name;

            file_put_contents($path, $image);

            User::where('company_id',$company_id)->where('emp_id',$id)->update([
                'image'=>$path,
            ]);

            Employee::where('company_id',$data->company_id)->where('emp_id',$data->emp_id)->update([
                'image'=>$path,
            ]);
            
            echo 1; 
        }


    }










}
