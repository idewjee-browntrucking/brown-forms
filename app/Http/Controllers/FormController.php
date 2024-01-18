<?php

namespace App\Http\Controllers;

use App\Form;
use Illuminate\Http\Request;
use Mail;
use DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class FormController extends Controller
{

    public function test()
    {
        $data = DB::connection('sqlsrv')->table('EMPHR_BWL_JOBTITL')->get();

        return $data;
    }

    public function user_select()
    {
//            return $users = Schema::connection('sqlsrv')->getColumnListing('EMPHR_POST_POSITION');
        $users = DB::connection('sqlsrv')->table('EMPHR_ENT_Requestor')->select('*')->get();

        return view('user_select', compact('users'));
    }

    public function user_select_process(Request $request)
    {

        $user = DB::connection('sqlsrv')->table('EMPHR_ENT_Requestor')->where('EMPREQ_ID', $request->user)->first();

        if ($user->EMPREQ_Title == 'HR Generalist') {
            return redirect('/' . $request->user . '/hr/');
        } else {
            return redirect('/' . $request->user . '/user/');
        }


    }

    public function hr_index($user_id)
    {

        $user = DB::connection('sqlsrv')->table('EMPHR_ENT_Requestor')->where('EMPREQ_ID', $user_id)->first();
        $job_postings = DB::connection('sqlsrv')->table('EMPHR_POST_POSITION')->where('EMPPOST_Status', 1)->get();
        $hire_requests = DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')->get();

        return view('hr_index', compact('user', 'job_postings', 'hire_requests'));

    }

    public function new_hr_index($user_id)
    {
        $user = DB::connection('sqlsrv')->table('EMPHR_ENT_Requestor')->where('EMPREQ_ID', $user_id)->first();
        return view('hr_select_option', compact('user', 'user_id'));

    }

    public function hr_job_postings($user_id)
    {
        $user = DB::connection('sqlsrv')->table('EMPHR_ENT_Requestor')->where('EMPREQ_ID', $user_id)->first();
        $job_postings = DB::connection('sqlsrv')->table('EMPHR_POST_POSITION')->where('EMPPOST_Status', 1)->get();
        return view('hr_job_postings', compact('user', 'job_postings', 'user_id'));
    }

    public function hr_offer_letters($user_id)
    {

        $user = DB::connection('sqlsrv')->table('EMPHR_ENT_Requestor')->where('EMPREQ_ID', $user_id)->first();
        $hires = DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')->where('EMPHIRE_Status', 3)->get();

        return view('hr_offer_letters', compact('user', 'user_id', 'hires'));
    }

    public function hr_hire_requests($user_id)
    {

        $user = DB::connection('sqlsrv')->table('EMPHR_ENT_Requestor')->where('EMPREQ_ID', $user_id)->first();
        $hire_requests = DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')->whereIn('EMPHIRE_Status', [0, 1])->get();

        return view('hr_hire_requests', compact('user', 'user_id', 'hire_requests'));
    }

    public function user_index($user_id)
    {

        $user = DB::connection('sqlsrv')->table('EMPHR_ENT_Requestor')->where('EMPREQ_ID', $user_id)->first();
        $job_postings = DB::connection('sqlsrv')->table('EMPHR_POST_POSITION')->where('EMPPOST_ENTDIVISION', $user->EMPREQ_Division)->get();
        $hire_requests = DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')->where('EMPHIRE_Division', $user->EMPREQ_Division)->get();

        return view('user_index', compact('user', 'job_postings', 'hire_requests', 'user_id'));
    }

    public function new_user_index($user_id)
    {
        $user = DB::connection('sqlsrv')->table('EMPHR_ENT_Requestor')->where('EMPREQ_ID', $user_id)->first();
        return view('user_select_option', compact('user', 'user_id'));
    }

    public function user_job_postings($user_id)
    {
        $user = DB::connection('sqlsrv')->table('EMPHR_ENT_Requestor')->where('EMPREQ_ID', $user_id)->first();
        $job_postings = DB::connection('sqlsrv')->table('EMPHR_POST_POSITION')->where('EMPPOST_ENTDIVISION', $user->EMPREQ_Division)->get();
        return view('user_job_postings', compact('user', 'job_postings', 'user_id'));
    }

    public function user_hire_requests($user_id)
    {
        $user = DB::connection('sqlsrv')->table('EMPHR_ENT_Requestor')->where('EMPREQ_ID', $user_id)->first();
        $hire_requests = DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')->where('EMPHIRE_Division', $user->EMPREQ_Division)->get();
        return view('user_hire_requests', compact('user', 'hire_requests', 'user_id'));
    }

    public function process_pto(Request $request)
    {
        $response = $request->all();

        $form = new Form();
        $form->form_name = 'PTO Request';
        $form->ip_address = $_SERVER['REMOTE_ADDR'];
        $form->form = serialize($response);
        $form->save();

        DB::connection('sqlsrv')->table('CVO_Entry_PTORequest')->insert([
            'Typeof_PTO' => $request->type_of_pto,
            'Number_Of_Days' => $request->number_of_days,
            'Start_Date' => $request->start_date,
            'End_Date' => $request->end_date,
            'Employee_Number' => $request->employee_number,
            'Employee_Name' => $request->employee_name,
            'Requestor_Email' => $request->requestor_email,
            'Check_Date' => $request->what_check_date,
        ]);

//            Mail::send('emails.alert_pto', compact('response'), function ($message) use ($response) {
//                $message->subject('New Vacation Request');
//                $message->from('infotech@browntrucking.com', 'Brown Trucking Forms');
//                $message->to('payroll@browntrucking.com');
//                $message->cc('steven.ash@sstech.us');
//            });

        return redirect('/thank_you');
    }

    public function process_pay_correction(Request $request)
    {
        $response = $request->all();

        $form = new Form();
        $form->form_name = 'Pay Correction Request';
        $form->ip_address = $_SERVER['REMOTE_ADDR'];
        $form->form = serialize($response);
        $form->save();

        DB::connection('sqlsrv')->table('CVO_Entry_PayCorrection')->insert([
            'Employee_Number' => $request->employee_number,
            'Pay_Correction_Amount' => $request->pay_correction_amount,
            'Reason_Missing_Pay' => $request->reason_for_missing_pay,
            'Additional_Information' => $request->additional_information,
            'Employee_Name' => $request->employee_name,
            'CVO_Dispatcher' => $request->cvos_dispatcher,
            'CVO_Own_Truck' => $request->does_cvo_own_the_truck,
            'Missing_Load_Number' => $request->missing_load_number,
            'Biller_On_Account' => $request->biller_on_the_account,
            'Who_Owns_Truck' => $request->if_no_who_owns_the_truck,
            'Requestor_Email' => $request->requesters_email,
        ]);
//            Mail::send('emails.alert_pay_correction', compact('response'), function ($message) use ($response) {
//                $message->subject('New Pay Correction Request');
//                $message->from('infotech@browntrucking.com', 'Brown Trucking Forms');
//                $message->to('payroll@browntrucking.com');
//                $message->cc('steven.ash@sstech.us');
//            });

        return redirect('/thank_you');
    }

    public function process_separation_request(Request $request)
    {
        $response = $request->all();

        $form = new Form();
        $form->form_name = 'Separation Request';
        $form->ip_address = $_SERVER['REMOTE_ADDR'];
        $form->form = serialize($response);
        $form->save();

        DB::connection('sqlsrv')->table('CVO_Entry_Separation')->insert([
            'Manager_Name' => $request->managers_name,
            'LastDay_work' => $request->last_day_worked,
            'Tag_Removed' => $request->tag_removed,
            'OwnerOrCompany' => $request->owner_or_company,
            'UnitNumber' => $request->unit_number,
            'Employee_Number' => $request->employee_number,
            'Equipment_Type' => $request->equipment_type,
            'FuelCard_Returned' => $request->fuel_card_returned,
            'Employee_Name' => $request->employee_name,
            'Satellite_Removed' => $request->satellite_removed,
            'SeparationDate' => $request->seperation_date,
            'Reason_Separation' => $request->reason_for_separation,
            'Additional_Details' => $request->additional_separation_details,
        ]);

//            Mail::send('emails.alert_separation_request', compact('response'), function ($message) use ($response) {
//                $message->subject('New Termination Request');
//                $message->from('infotech@browntrucking.com', 'Brown Trucking Forms');
//                $message->to('payroll@browntrucking.com');
//                $message->cc('steven.ash@sstech.us');
//            });

        return redirect('/thank_you');
    }

    public function non_cvo_separation_request()
    {
        $locations = DB::connection('sqlsrv')->table('EMP_SeparationLocation')->get();
        $reasons = DB::connection('sqlsrv')->table('EMP_SeparationReason')->get();

//            print_r($reasons);

        return view('non_cvo_separation_request', compact('locations', 'reasons'));
    }

    public function process_non_cvo_separation_request(Request $request)
    {
        $response = $request->all();

        $form = new Form();
        $form->form_name = 'Non CVO Separation Request';
        $form->ip_address = $_SERVER['REMOTE_ADDR'];
        $form->form = serialize($response);
        $form->save();

        DB::connection('sqlsrv')->table('EMP_EntrySeparation')->insert([
            'Emp_EntryName' => $request->employee_name,
            'Emp_EntryNumber' => $request->employee_number,
            'Emp_EntryLocation' => $request->division_location,
            'Emp_EntryEffectiveDate' => $request->effective_date,
            'Emp_EntryHireDate' => $request->recent_hire_date,
            'Emp_EntryManagerName' => $request->manager_name,
            'Emp_EntryReason' => $request->reason_for_separation,
            'Emp_EntryCreditCardReturn' => $request->credit_card_returned,
            'Emp_EntryLapTopReturn' => $request->laptop_returned,
            'Emp_EntryCellReturn' => $request->cell_phone_returned,
            'Emp_EntryBadgeKeysReturn' => $request->badges_keys_returned,
            'Emp_EntrySeverance' => $request->severance,
            'Emp_EntryAutoAllowance' => $request->auto_allowance,
        ]);

//            Mail::send('emails.alert_separation_request', compact('response'), function ($message) use ($response) {
//                $message->subject('New Termination Request');
//                $message->from('infotech@browntrucking.com', 'Brown Trucking Forms');
//                $message->to('payroll@browntrucking.com');
//                $message->cc('steven.ash@sstech.us');
//            });

        return redirect('/thank_you');
    }

    public function process_cvo(Request $request)
    {
        $response = $request->all();

        $form = new Form();
        $form->form_name = 'CVO Purchase Order Request';
        $form->ip_address = $_SERVER['REMOTE_ADDR'];
        $form->form = serialize($response);
        $form->save();

        DB::connection('sqlsrv')->table('CVO_Entry_PORequest')->insert([
            'Employee_Number' => $request->cvo_number,
            'Terminal_Number' => $request->terminal_number,
            'Safety_Violations' => $request->safety_violations,
            'Current_Loan_Balance' => $request->current_loan_balance,
            'PayBack_Amt_Week' => $request->payback_amount_per_week,
            'Requester_Name' => $request->requesters_name,
            'Employee_Name' => $request->cvo_name,
            'Years_Of_Service' => $request->years_of_service,
            'Performance' => $request->performance,
            'CVO_Down_Payment' => $request->will_cvo_be_making_a_down_payment,
            'WorkDone_Our_Shop' => $request->is_work_being_done_at_our_shop,
            'Requester_Email' => $request->requesters_email,
            'Unit_Number' => $request->unit_number,
            'Average_Revenue_PerWeek' => $request->average_revenue_per_week,
            'Maintenance_Fund_Established' => $request->maintenance_fund_established,
            'Total_Amount_Requested' => $request->total_amount_requested,
            'Reason_ForRequest' => $request->reason_for_request,

        ]);

//            Mail::send('emails.alert_cvo', compact('response'), function ($message) use ($response) {
//                $message->subject('New CVO Purchase Order Request Request');
//                $message->from('infotech@browntrucking.com', 'Brown Trucking Forms');
//                $message->to('payroll@browntrucking.com');
//                $message->cc('steven.ash@sstech.us');
//            });

        return redirect('/thank_you');
    }

    public function process_job_posting(Request $request)
    {

//            return $columns = Schema::Connection('sqlsrv')->getColumnListing('EMPHR_POST_POSITION');
        $user = DB::connection('sqlsrv')->table('EMPHR_ENT_Requestor')->where('EMPREQ_ID', $request->user_id)->first();


        $form = new Form();
        $form->form_name = 'Job Posting Request';
        $form->ip_address = $_SERVER['REMOTE_ADDR'];
        $form->form = serialize($request->all());
        $form->save();

        if ($request->new_position == 'Yes') {
            $new_position = 1;
        } else {
            $new_position = 0;
        }
        if ($request->replacement == 'Yes') {
            $replacement = 1;
        } else {
            $replacement = 0;
        }
        if ($request->confidential_position == 'Yes') {
            $confidential_position = 1;
        } else {
            $confidential_position = 0;
        }

        if ($request->internal_job_posting == 'Yes') {
            $internal_job_posting = 1;
        } else {
            $internal_job_posting = 0;
        }
        if ($request->external_job_posting == 'Yes') {
            $external_job_posting = 1;
        } else {
            $external_job_posting = 0;
        }
        if ($request->internal_and_external_job_posting == 'Yes') {
            $internal_and_external_job_posting = 1;
        } else {
            $internal_and_external_job_posting = 0;
        }
        if ($request->internal_yes == 'Yes') {
            $internal_yes = 1;
        } else {
            $internal_yes = 0;
        }
        if ($request->internal_no == 'Yes') {
            $internal_no = 1;
        } else {
            $internal_no = 0;
        }
        if ($request->external_yes == 'Yes') {
            $external_yes = 1;
        } else {
            $external_yes = 0;
        }

        $lastElement = $request->shift[array_key_last($request->shift)];
        $shift = "";

        foreach ($request->shift as $s) {
            if ($lastElement == $s) {
                $shift .= $s;
            } else {
                $shift .= $s . '/';
            }
        }

        DB::connection('sqlsrv')->table('EMPHR_POST_POSITION')->insert([
            'EMPPOST_ENTID' => $user->EMPREQ_ID ?? '',
            'EMPPOST_ENTNAME' => $user->EMPREQ_Name ?? '',
            'EMPPOST_ENTEMAIL' => $user->EMPREQ_Email ?? '',
            'EMPPOST_ENTDIVISION' => $user->EMPREQ_Division ?? '',
            'EMPPOST_ENTTITLE' => $user->EMPREQ_Title ?? '',
            'EMPPOST_ENTREPORTTO' => $user->EMPREQ_ReportTo ?? '',
            'EMPPOST_DivsionName' => $user->EMPREQ_Division ?? '',
            'EMPPOST_JobStatus' => $request->status ?? '',
            'EMPPOST_JobStatusOther' => $request->other ?? '',
            'EMPPOST_JobShift' => $shift ?? '',
            'EMPPOST_WorkHours' => $request->schedule ?? '',
            'EMPPOST_NewPosition' => $new_position ?? '',
            'EMPPOST_ConfidentialPosition' => $confidential_position ?? '',
            'EMPPOST_ReplaceName' => $request->previous_employee ?? '',
            'EMPPOST_Title' => $request->job_title ?? '',
            'EMPPOST_TheSalaryRange' => $request->pay_range ?? '',
            'EMPPOST_ManagerName' => $request->direct_supervisor ?? '',
            'EMPPOST_DesireStartDate' => $request->start_date ?? '',
            'EMPPOST_JobDescriptionExist' => $request->job_description ?? '',
            'EMPPOST_SupervisoryPosition' => $request->supervisory_position ?? '',
            'EMPPOST_PostInternal' => $internal_job_posting ?? '',
            'EMPPOST_PostExternal' => $external_job_posting ?? '',
            'EMPPOST_PostInternaExternalBoth' => $internal_and_external_job_posting,
            'EMPPOST_InternalPostAgree' => $internal_yes ?? '',
            'EMPPOST_PostInternalName' => $user->EMPREQ_Name ?? '',
            'EMPPOST_NotPostInternalAgree' => $internal_no ?? '',
            'EMPPOST_NotPostInternalName' => $user->EMPREQ_Name ?? '',
            'EMPPOST_NotPostInternalReasons' => $request->not_posted_internally_reason ?? '',
            'EMPPOST_ExternalPostAgree' => $external_yes ?? '',
            'EMPPOST_ExternalPostName' => $user->EMPREQ_Name ?? '',
            'EMPPOST_SubmitReviewName' => $request->resume_review ?? '',
            'EMPPOST_Status' => 1,
            'EMPPOST_StatusDesc' => 'Completed and submitted to HR - under review by HR',
        ]);

        return redirect('/' . $request->user_id . '/user/')->with('message', 'Job Posting Request Successfully Submitted');
    }

    public function employee_hire($id, $posting_id)
    {
        $user_id = $id;

        $position = DB::connection('sqlsrv')->table('EMPHR_POST_POSITION')->where('EMPPOST_POSTID', $posting_id)->first();
        $shifts = explode('/', $position->EMPPOST_JobShift);
        $bwl = DB::connection('sqlsrv')->table('EMPHR_BWL_JOBTITLE')->get();
        $btc = DB::connection('sqlsrv')->table('EMPHR_BTC_JOBTITLE')->get();
        $ava = DB::connection('sqlsrv')->table('EMPHR_AVA_JOBTITLE')->get();
        $bfs = DB::connection('sqlsrv')->table('EMPHR_BFS_JOBTITLE')->get();
        $bls = DB::connection('sqlsrv')->table('EMPHR_BLS_JOBTITLE')->get();
        $bil = DB::connection('sqlsrv')->table('EMPHR_BIL_JOBTITLE')->get();

        $bwl_ld = DB::connection('sqlsrv')->table('EMPHR_BWL_DEPTLOCATION')->get();
        $btc_ld = DB::connection('sqlsrv')->table('EMPHR_BTC_DEPTLOCATION')->get();
        $ava_ld = DB::connection('sqlsrv')->table('EMPHR_AVA_DEPTLOCATION')->get();
        $bfs_ld = DB::connection('sqlsrv')->table('EMPHR_BFS_DEPTLOCATION')->get();
        $bls_ld = DB::connection('sqlsrv')->table('EMPHR_BLS_DEPTLOCATION')->get();
        $bil_ld = DB::connection('sqlsrv')->table('EMPHR_BIL_DEPTLOCATION')->get();

        $divisions = DB::connection('sqlsrv')->table('EMPHR_ENT_DIVISIONS')->get();

        return view('employee_hire', compact('user_id', 'position', 'shifts', 'bwl', 'btc', 'ava', 'bfs', 'bls', 'bil', 'bwl_ld', 'btc_ld', 'ava_ld', 'bfs_ld', 'bls_ld', 'bil_ld', 'divisions'));
    }

    public function employee_update($id)
    {
        $user_id = $id;

        $bwl = DB::connection('sqlsrv')->table('EMPHR_BWL_JOBTITLE')->get();
        $btc = DB::connection('sqlsrv')->table('EMPHR_BTC_JOBTITLE')->get();
        $ava = DB::connection('sqlsrv')->table('EMPHR_AVA_JOBTITLE')->get();
        $bfs = DB::connection('sqlsrv')->table('EMPHR_BFS_JOBTITLE')->get();
        $bls = DB::connection('sqlsrv')->table('EMPHR_BLS_JOBTITLE')->get();
        $bil = DB::connection('sqlsrv')->table('EMPHR_BIL_JOBTITLE')->get();

        $bwl_ld = DB::connection('sqlsrv')->table('EMPHR_BWL_DEPTLOCATION')->get();
        $btc_ld = DB::connection('sqlsrv')->table('EMPHR_BTC_DEPTLOCATION')->get();
        $ava_ld = DB::connection('sqlsrv')->table('EMPHR_AVA_DEPTLOCATION')->get();
        $bfs_ld = DB::connection('sqlsrv')->table('EMPHR_BFS_DEPTLOCATION')->get();
        $bls_ld = DB::connection('sqlsrv')->table('EMPHR_BLS_DEPTLOCATION')->get();
        $bil_ld = DB::connection('sqlsrv')->table('EMPHR_BIL_DEPTLOCATION')->get();

        $divisions = DB::connection('sqlsrv')->table('EMPHR_ENT_DIVISIONS')->get();

        return view('eur', compact('user_id', 'bwl', 'btc', 'ava', 'bfs', 'bls', 'bil', 'bwl_ld', 'btc_ld', 'ava_ld', 'bfs_ld', 'bls_ld', 'bil_ld', 'divisions'));
    }

    public function hr_new_hire_request($user_id, $hire_id)
    {
        $hire = DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')->where('EMPHIRE_EntryID', $hire_id)->first();
        $posting = DB::connection('sqlsrv')->table('EMPHR_POST_POSITION')->where('EMPPOST_POSTID', 1)->first();
        $shifts = explode('/', $hire->EMPHIRE_JobShift);

        return view('hr_employee_hire', compact('user_id', 'hire', 'posting', 'shifts'));

    }

    public function hr_it_requests($user_id)
    {
        $hires = DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')->where('EMPHIRE_Status', 4)->get();

        return view('hr_it_requests', compact('user_id', 'hires'));

    }

    public function hr_eur_requests($user_id)
    {
        $eurs = DB::connection('sqlsrv')->table('EMPHR_CHANGE_EUR')->where('EMPCHANGE_Status', 1)->get();

        return view('hr_eur_requests', compact('user_id', 'eurs'));

    }

    public function hr_eur($user_id, $change_id)
    {
        $update = DB::connection('sqlsrv')->table('EMPHR_CHANGE_EUR')->where('EMPCHANGE_EntryID', $change_id)->first();
        $shifts = explode('/', $update->EMPCHANGE_JobShift);

        return view('hr_employee_update', compact('user_id', 'update', 'shifts'));

    }
    public function hr_eur_complete($user_id, $update_id)
    {
        DB::connection('sqlsrv')->table('EMPHR_CHANGE_EUR')
            ->where('EMPCHANGE_EntryID', $update_id)
            ->update(['EMPCHANGE_Status' => 2, 'EMPCHANGE_StatusDesc' => 'Completed by HR']);

        return redirect('/' . $user_id . '/hr/')->with('message', 'EUR Update Completed Successfully');
    }

    public function hr_new_hire_request_approve($user_id, $hire_id)
    {
        DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')
            ->where('EMPHIRE_EntryID', $hire_id)
            ->update(['EMPHIRE_Status' => 3, 'EMPHIRE_StatusDesc' => 'Accepted by HR']);

        return redirect('/' . $user_id . '/hr/')->with('message', 'Job Posting Request Successfully Approved');
    }

    public function hr_new_hire_request_deny($user_id, $hire_id)
    {
        DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')
            ->where('EMPHIRE_EntryID', $hire_id)
            ->update(['EMPHIRE_Status' => 2, 'EMPHIRE_StatusDesc' => 'Rejected by HR']);

        return redirect('/' . $user_id . '/hr/')->with('message', 'Job Posting Request Successfully Rejected');
    }

    public function offer_letter_request_approve($user_id, $application_id)
    {
        DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')
            ->where('EMPHIRE_EntryID', $application_id)
            ->update(['EMPHIRE_Status' => 4, 'EMPHIRE_StatusDesc' => 'Offer Letter Sent']);

        return redirect('/' . $user_id . '/hr/')->with('message', 'Offer Letter Successfully Approved');
    }

    public function offer_letter_request_deny($user_id, $hire_id)
    {
        DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')
            ->where('EMPHIRE_EntryID', $hire_id)
            ->update(['EMPHIRE_Status' => 3, 'EMPHIRE_StatusDesc' => 'Accepted by HR']);

        return redirect('/' . $user_id . '/hr/')->with('message', 'Offer Letter Successfully Rejected');
    }

    public function hr_job_posting_request($user_id, $posting_id)
    {
        $posting = DB::connection('sqlsrv')->table('EMPHR_POST_POSITION')->where('EMPPOST_POSTID', $posting_id)->first();
        $shifts = explode('/', $posting->EMPPOST_JobShift);

        return view('hr_job_posting_request', compact('user_id', 'posting', 'shifts'));

    }

    public function hr_job_posting_request_approve($user_id, $posting_id)
    {
        DB::connection('sqlsrv')->table('EMPHR_POST_POSITION')
            ->where('EMPPOST_POSTID', $posting_id)
            ->update(['EMPPOST_Status' => 3, 'EMPPOST_StatusDesc' => 'Accepted by HR']);

        return redirect('/' . $user_id . '/hr/')->with('message', 'Job Posting Request Successfully Approved');
    }

    public function hr_job_posting_request_deny($user_id, $posting_id)
    {
        DB::connection('sqlsrv')->table('EMPHR_POST_POSITION')
            ->where('EMPPOST_POSTID', $posting_id)
            ->update(['EMPPOST_Status' => 2, 'EMPPOST_StatusDesc' => 'Rejected by HR']);

        return redirect('/' . $user_id . '/hr/')->with('message', 'Job Posting Request Successfully Rejected');
    }

    public function process_employee_hire(Request $request)
    {
        $user_id = $request->user_id;
        $form = new Form();
        $form->form_name = 'Job Posting Request';
        $form->ip_address = $_SERVER['REMOTE_ADDR'];
        $form->form = serialize($request->all());
        $form->save();

        $lastElement = $request->shift[array_key_last($request->shift)];
        $shift = "";

        foreach ($request->shift as $s) {
            if ($lastElement == $s) {
                $shift .= $s;
            } else {
                $shift .= $s . '/';
            }
        }

        if ($request->private_cc == 'Yes') {
            $private_cc = 1;
        } else {
            $private_cc = 0;
        }

        if ($request->private_aa == 'Yes') {
            $private_aa = 1;
        } else {
            $private_aa = 0;
        }

        if ($request->security_badge == 'Yes') {
            $security_badge = 1;
        } else {
            $security_badge = 0;
        }

        if ($request->application_complete == 'Yes') {
            $application_complete = 1;
        } else {
            $application_complete = 0;
        }

        DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')->insert([
            'EMPHIRE_DateEntry' => Carbon::now(),
            'EMPHIRE_POSTID' => $request->position_id ?? '',
            'EMPHIRE_ReqID' => $request->user_id ?? '',
            'EMPHIRE_AppFirstName' => $request->first_name ?? '',
            'EMPHIRE_AppMiddleName' => $request->middle_name ?? '',
            'EMPHIRE_AppLastName' => $request->last_name ?? '',
            'EMPHIRE_AppEmail' => $request->email ?? '',
            'EMPHIRE_AppPhone' => $request->phone ?? '',
            'EMPHIRE_Division' => $request->division ?? '',
            'EMPHIRE_Title' => $request->title ?? '',
            'EMPHIRE_Location' => $request->location ?? '',
            'EMPHIRE_ManagerName' => $request->manager_name ?? '',
            'EMPHIRE_HireDate' => $request->hire_date ?? '',
            'EMPHIRE_JobStatus' => $request->job_status ?? '',
            'EMPHIRE_JobShift' => $shift ?? '',
            'EMPHIRE_Schedule' => $request->work_hours ?? '',
            'EMPHIRE_CompensationAmt' => $request->compensation_amount ?? '',
            'EMPHIRE_CompensationTime' => $request->compensation_time_frame ?? '',
            'EMPHIRE_BonusPercent' => $request->bonus ?? '',
            'EMPHIRE_VacationTime' => $request->vacation_time ?? '',
            'EMPHIRE_CreditCard' => $private_cc ?? '',
            'EMPHIRE_AutoAllowance' => $private_aa ?? '',
            'EMPHIRE_AutoAllowanceAmt' => $request->private_aa_amount ?? '',
            'EMPHIRE_SecurityBadge' => $security_badge ?? '',
            'EMPHIRE_ApplicationComlete' => $application_complete ?? '',
            'EMPHIRE_Status' => 1,
            'EMPHIRE_StatusDesc' => 'Completed and submitted to HR - under review by HR',
            'EMPHIRE_CommentA' => $request->comment_a ?? '',
            'EMPHIRE_CommentB' => $request->comment_b ?? '',
            'EMPHIRE_CommentC' => $request->comment_c ?? '',
            'EMPHIRE_CommentD' => $request->comment_d ?? ''
        ]);

        return redirect('/' . $request->user_id . '/user/')->with('message', 'Job Application Successfully Submitted');
    }

    public function process_employee_update(Request $request)
    {
        $user_id = $request->user_id;
        $form = new Form();
        $form->form_name = 'Job Posting Request';
        $form->ip_address = $_SERVER['REMOTE_ADDR'];
        $form->form = serialize($request->all());
        $form->save();
        if (isset($request->shift)) {
            $lastElement = $request->shift[array_key_last($request->shift)];
        }
        $shift = "";

        if (isset($request->shift)) {
            foreach ($request->shift as $s) {
                if ($lastElement == $s) {
                    $shift .= $s;
                } else {
                    $shift .= $s . '/';
                }
            }
        }

        if ($request->private_cc == 'Yes') {
            $private_cc = 1;
        } else {
            $private_cc = 0;
        }

        if ($request->private_aa == 'Yes') {
            $private_aa = 1;
        } else {
            $private_aa = 0;
        }

        if ($request->security_badge == 'Yes') {
            $security_badge = 1;
        } else {
            $security_badge = 0;
        }

        if ($request->application_complete == 'Yes') {
            $application_complete = 1;
        } else {
            $application_complete = 0;
        }

        DB::connection('sqlsrv')->table('EMPHR_CHANGE_EUR')->insert([
            'EMPCHANGE_DateEntry' => Carbon::now(),
            'EMPCHANGE_POSTID' => $request->position_id ?? '',
            'EMPCHANGE_ReqID' => $request->user_id ?? '',
            'EMPCHANGE_AppFirstName' => $request->first_name ?? '',
            'EMPCHANGE_AppMiddleName' => $request->middle_name ?? '',
            'EMPCHANGE_AppLastName' => $request->last_name ?? '',
            'EMPCHANGE_AppEmail' => $request->email ?? '',
            'EMPCHANGE_AppPhone' => $request->phone ?? '',
            'EMPCHANGE_Division' => $request->division ?? '',
            'EMPCHANGE_Title' => $request->title ?? '',
            'EMPCHANGE_Location' => $request->location ?? '',
            'EMPCHANGE_ManagerName' => $request->manager_name ?? '',
            'EMPCHANGE_HireDate' => $request->hire_date ?? '',
            'EMPCHANGE_JobStatus' => $request->job_status ?? '',
            'EMPCHANGE_JobShift' => $shift ?? '',
            'EMPCHANGE_Schedule' => $request->work_hours ?? '',
            'EMPCHANGE_CompensationAmt' => $request->compensation_amount ?? '',
            'EMPCHANGE_CompensationTime' => $request->compensation_time_frame ?? '',
            'EMPCHANGE_BonusPercent' => $request->bonus ?? '',
            'EMPCHANGE_VacationTime' => $request->vacation_time ?? '',
            'EMPCHANGE_CreditCard' => $private_cc ?? '',
            'EMPCHANGE_AutoAllowance' => $private_aa ?? '',
            'EMPCHANGE_AutoAllowanceAmt' => $request->private_aa_amount ?? '',
            'EMPCHANGE_SecurityBadge' => $security_badge ?? '',
            'EMPCHANGE_ApplicationComlete' => $application_complete ?? '',
            'EMPCHANGE_Status' => 1,
            'EMPCHANGE_StatusDesc' => 'Completed and submitted to HR - under review by HR',
            'EMPCHANGE_CommentA' => $request->comment_a ?? '',
            'EMPCHANGE_CommentB' => $request->comment_b ?? '',
            'EMPCHANGE_CommentC' => $request->comment_c ?? '',
            'EMPCHANGE_CommentD' => $request->comment_d ?? ''
        ]);

        return redirect('/' . $request->user_id . '/user/')->with('message', 'Employee Update Request Successfully Submitted');
    }

    public function send_it_request(Request $request, $user_id, $applicant_id)
    {
        $applicant = DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')->where('EMPHIRE_EntryID', $applicant_id)->first();

        if ($request->desk_phone == 'Yes') {
            $desk_phone = 1;
        } else {
            $desk_phone = 0;
        }

        if ($request->cell_phone == 'Yes') {
            $cell_phone = 1;
        } else {
            $cell_phone = 0;
        }

        if ($request->desktop == 'Yes') {
            $desktop = 1;
        } else {
            $desktop = 0;
        }

        if ($request->laptop == 'Yes') {
            $laptop = 1;
        } else {
            $laptop = 0;
        }

        if ($request->two_monitors == 'Yes') {
            $two_monitors = 1;
        } else {
            $two_monitors = 0;
        }

        if ($request->three_monitors == 'Yes') {
            $three_monitors = 1;
        } else {
            $three_monitors = 0;
        }

        if ($request->truckmate == 'Yes') {
            $truckmate = 1;
        } else {
            $truckmate = 0;
        }

        if ($request->tmt_fleet == 'Yes') {
            $tmt_fleet = 1;
        } else {
            $tmt_fleet = 0;
        }

        if ($request->accuplus_wms == 'Yes') {
            $accuplus_wms = 1;
        } else {
            $accuplus_wms = 0;
        }

        if ($request->cadence_wms == 'Yes') {
            $cadence_wms = 1;
        } else {
            $cadence_wms = 0;
        }

        if ($request->aljex == 'Yes') {
            $aljex = 1;
        } else {
            $aljex = 0;
        }

        if ($request->great_plains == 'Yes') {
            $great_plains = 1;
        } else {
            $great_plains = 0;
        }

        if ($request->paperwise == 'Yes') {
            $paperwise = 1;
        } else {
            $paperwise = 0;
        }

        DB::connection('sqlsrv')->table('EMPHR_HIRE_IT')->insert([
            'EMPHIREIT_HireID' => $applicant_id,
            'EMPHIREIT_ProvideDeskPhone' => $desk_phone ?? '',
            'EMPHIREIT_DeskPhoneGroup' => $request->desk_phone_group ?? '',
            'EMPHIREIT_ProvideCellPhone' => $cell_phone ?? '',
            'EMPHIREIT_TypeCellPhone' => $request->cell_phone_type ?? '',
            'EMPHIREIT_ProvideDeskTopPC' => $desktop ?? '',
            'EMPHIREIT_ProvideLapTop' => $laptop ?? '',
            'EMPHIREIT_Provide2Monitors' => $two_monitors ?? '',
            'EMPHIREIT_Provide3Monitors' => $three_monitors ?? '',
            'EMPHIREIT_EmailGroupsA' => $request->email_group_a ?? '',
            'EMPHIREIT_EmailGroupsB' => $request->email_group_b ?? '',
            'EMPHIREIT_TruckmateTMS' => $truckmate ?? '',
            'EMPHIREIT_TruckmateAccessLike' => $request->truckmate_access ?? '',
            'EMPHIREIT_TMTFleet' => $tmt_fleet ?? '',
            'EMPHIREIT_AccuplusWMS' => $accuplus_wms ?? '',
            'EMPHIREIT_CadenceWMS' => $cadence_wms ?? '',
            'EMPHIREIT_AljexBrokerage' => $aljex ?? '',
            'EMPHIREIT_GreatPlainsAccounting' => $great_plains ?? '',
            'EMPHIREIT_Paperwise' => $paperwise ?? '',
            'EMPHIREIT_GeneralRequests' => $request->other_software ?? ''
        ]);

        DB::connection('sqlsrv')->table('EMPHR_POST_POSITION')
            ->where('EMPPOST_POSTID', $applicant->EMPHIRE_ReqID)
            ->update(['EMPPOST_Status' => 4, 'EMPPOST_StatusDesc' => 'Job Posting Request is completed']);

        DB::connection('sqlsrv')->table('EMPHR_HIRE_EUR')
            ->where('EMPHIRE_EntryID', $applicant_id)
            ->update(['EMPHIRE_Status' => 10, 'EMPHIRE_StatusDesc' => 'Accepted by Candidate - Completed']);

        return redirect('/' . $user_id . '/user/')->with('message', 'IT Request Successfully Submitted');
    }
}
