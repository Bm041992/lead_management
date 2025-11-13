<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Lead;
use Illuminate\Validation\Rule;
use App\Policies\LeadPolicy;
use Illuminate\Support\Facades\Gate;
//use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;
class LeadController extends Controller
{
    //use AuthorizesRequests;
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;
    public function index(Request $request, User $user)
    {
        if ($request->ajax()) 
        {
            // if(Auth::user()->role==1)
            // {
            //     $data = Lead::all('*');
            // }
            // else
            // {
            //     $data = Lead::where(['assigned_to'=>Auth::user()->id])->get();
            // }
            $data = Lead::query();

            if(Auth::user()->role!=1)
            {
                $data->where('assigned_to', Auth::user()->id);
            }
           
            if ($request->has('assigned_to') && $request->filled('assigned_to')) {
   
                $data->where('assigned_to', $request->input('assigned_to'));
            }

            if ($request->has('start_date') && $request->start_date != '' && $request->has('end_date') && $request->end_date != '') {
                $data->whereBetween('created_at', [
                    $request->start_date, $request->end_date. ' 23:59:59'
                ]);
            }
            $data = $data->get();

            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
                        $btn = '<a href="javascript:void(0)" class="edit_lead btn btn-primary btn-sm" data-id="'.$row->id.'">Edit</a>';

                        if (Auth::user()->can('delete', $row)) {
                            $btn .= '&nbsp;&nbsp;<a href="javascript:void(0)" class="delete_lead btn btn-danger btn-sm" data-id="'.$row->id.'">Delete</a>';
                        }
                        return $btn;
                    })
                    ->rawColumns(['action','email'])
                    ->make(true);

        }

        $agents=[];
        if(Auth::user()->role==1)
        {
            $agents=User::where(['role'=>2])->get();
        }
        return view('dashboard',['agents'=>$agents]);
    }

    public function add_lead(Request $request)
    {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        $response['success']=false;
        $response['msg']='Something went wrong!';
        $isUpdate = $request->has('lead_id') && $request->lead_id > 0;

        $rules = [
            'lead_name'     => ['required', 'string', 'max:255'],
            'lead_email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . Lead::class . ',email'],
            'lead_phone'    => ['required'], // optional: stricter validation
            'lead_company'  => ['required', 'string'],
            'assigned_to'   => ['required'],
        ];

        if ($isUpdate) {
            // Exclude current email from unique check during update
            $rules['lead_email'] = [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('leads', 'email')->ignore($request->lead_id),
            ];
        } 
        $validator = Validator::make($request->all(),$rules);
        // $validator = Validator::make($request->all(),[
        //     'lead_name' => ['required', 'string', 'max:255'],
        //     'lead_email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . Lead::class . ',email'],
        //     'lead_phone' => ['required'],
        //     'lead_company' => ['required'],
        //     'assigned_to' => ['required']
        // ]);

        if ($validator->fails()) {
            // See the exact errors
            $response['msg']= implode('<br>', $validator->errors()->all());
            echo json_encode($response);
            exit;
        }
       
        if ($isUpdate) {
            $lead = Lead::find($request->lead_id);
            if ($lead) {
                $lead->update([
                    'name' => $request->lead_name,
                    'email' => $request->lead_email,
                    'phone' => $request->lead_phone,
                    'company' => $request->lead_company,
                    'status' => $request->lead_status,
                    'assigned_to' => $request->assigned_to,
                ]);
                $response['success'] = true;
                $response['msg'] = 'Lead updated successfully';
            } else {
                $response['msg'] = 'Lead not found';
            }
        } else {
            $lead = Lead::create([
                'name' => $request->lead_name,
                'email' => $request->lead_email,
                'phone' => $request->lead_phone,
                'company' => $request->lead_company,
                'status' => $request->lead_status,
                'assigned_to' => $request->assigned_to
            ]);

            if ($lead) {
                $response['success']=true;
                $response['msg']='Lead added successfully';
            } else {
                $response['msg']='Failed to add Lead';
            }
        }

        echo json_encode($response);
        exit;
    }

    public function edit(Request $request,Lead $lead)
    {
        $response['success']=false;
        $response['msg']='Something went wrong!';
        $lead_id=$request->post('lead_id');
        //if($this->authorize('update', $lead))
        //{
        if (Gate::allows('update', $lead)) {
            $lead=Lead::find($lead_id);
        
            if ($lead) {
                $response['success']=true;
                $response['msg']=$lead;
            } else {
                $response['msg']='Lead not found. Something went wrong';
            }
        } else {
            $response['msg']='Access Denied';
        }

        echo json_encode($response);
        exit;
    }

    public function destroy(Request $request)
    {
        $response['success']=false;
        $response['msg']='Something went wrong!';
        $lead_id=$request->post('lead_id');

        $lead = Lead::find($lead_id);
        if($lead)
        {
            // Optional: check authorization (e.g., only admin or lead owner)
            if (auth()->user()->cannot('delete', $lead)) {
                $response['msg']='Access Denied';
            }

            if ($lead->delete()) {
                $response['success']=true;
                $response['msg']='Lead deleted successfully.';
            } 
            
        } else {
            $response['msg']='Lead not found. Something went wrong';
        }

        echo json_encode($response);
        exit;
    }

}
