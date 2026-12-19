<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Employee_attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Expr\AssignOp\Concat;

class AttendanceReport extends Controller
{
    public function index()
    {
        $db2 = DB::connection('mysql2')->getDatabaseName();
        $data['attendances'] = DB::connection("mysql4")->table('employee_attendances')
            ->select('employee_attendances.*','employees.name AS employee_name')
            ->join('users as employees','employee_attendances.emp_id','employees.emp_id')
            ->where('employee_attendances.date',date('Y-m-d'))
            ->get();
        $data['employees'] = DB::connection('mysql2')->table('employees')
            ->select('employees.emp_id','employees.first_name','employees.last_name')
            // ->where('employees.status',1)
            ->orderBy('employees.first_name')
            ->orderBy('employees.last_name')
            ->get();
        return view('report.attendance_report',$data);
    }

    // employee attendance search function
    // search by date and employee wise
    public function search(Request $request)
    {
        $from_date = date_format(date_create($request->from_date),"Y-m-d");
        $to_date = date_format(date_create($request->to_date),"Y-m-d");
        $db2 = DB::connection('mysql2')->getDatabaseName();
        if(isset($request->emp_id)){
            $attendances = DB::connection('mysql4')->table('employee_attendances')
                ->select('employee_attendances.*','employees.name AS employee_name')
                ->join('users as employees','employee_attendances.emp_id','employees.emp_id')
                ->where('employee_attendances.emp_id',$request->emp_id)
                ->whereBetween('employee_attendances.date',[$from_date,$to_date])
                ->get();
        }else{
            $attendances = DB::connection('mysql4')->table('employee_attendances')
                ->select('employee_attendances.*','employees.name AS employee_name')
                ->join('users as employees','employee_attendances.emp_id','employees.emp_id')
                ->whereBetween('employee_attendances.date',[$from_date,$to_date])
                ->get();
        }
        return json_encode($attendances);
    }


    // public function search(Request $request)
    // {
    //     $from_date = date_format(date_create($request->from_date),"Y-m-d");
    //     $to_date = date_format(date_create($request->to_date),"Y-m-d");
    //     $db2 = DB::connection('mysql2')->getDatabaseName();
    //     if(isset($request->emp_id)){
    //         $attendances = DB::connection('mysql4')->table('employee_attendances')
    //             ->select('employee_attendances.*',DB::raw("CONCAT(employees.first_name, ' ', employees.last_name) AS employee_name"))
    //             ->join($db2.'.employees as employees','employee_attendances.emp_id','employees.emp_id')
    //             ->where('employee_attendances.emp_id',$request->emp_id)
    //             ->whereBetween('employee_attendances.date',[$from_date,$to_date])
    //             ->get();
    //     }else{
    //         $attendances = DB::connection('mysql4')->table('employee_attendances')
    //             ->select('employee_attendances.*',DB::raw("CONCAT(employees.first_name, ' ', employees.last_name) AS employee_name"))
    //             ->join($db2.'.employees as employees','employee_attendances.emp_id','employees.emp_id')
    //             ->whereBetween('employee_attendances.date',[$from_date,$to_date])
    //             ->get();
    //     }
    //     return json_encode($attendances);
    // }
}
