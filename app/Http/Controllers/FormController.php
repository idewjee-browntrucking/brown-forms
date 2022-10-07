<?php

    namespace App\Http\Controllers;

    use App\Form;
    use Illuminate\Http\Request;
    use Mail;
    use DB;

    class FormController extends Controller
    {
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
//            $reasons = DB::connection('sqlsrv')->table('EMP_ReasonToSeparate')->get();

            foreach ($locations as $location) {
                return $location->EMP_SeparationLocation;
            }
            return $locations;
//            print_r($reasons);
            die();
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
                'EntryLapTopReturn' => $request->laptop_returned,
                'EntryCellReturn' => $request->cell_phone_returned,
                'EntryBadgeKeysReturn' => $request->badges_keys_returned,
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
    }
