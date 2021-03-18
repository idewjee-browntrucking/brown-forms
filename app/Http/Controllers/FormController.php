<?php

namespace App\Http\Controllers;

use App\Form;
use Illuminate\Http\Request;
use Mail;

class FormController extends Controller
{
    public function process_pto(Request $request){
        $response = $request->all();
        
        $form = new Form();
        $form->form_name = 'CVO Purchase Order Request';
        $form->ip_address = $_SERVER['REMOTE_ADDR'];
        $form->form = serialize($response);
        $form->save();
    
        Mail::send('emails.alert_pto', compact('response'), function ($message) use ($response) {
            $message->subject('New Vacation Request');
            $message->from('noreply@brown-forms.cgsdev.com', 'Brown Trucking Systems');
            $message->to('payroll@browntrucking.com');
            $message->cc('steven.ash@sstech.us');
        });
    
        return redirect('/thank_you');
    }
    
    public function process_pay_correction(Request $request){
        $response = $request->all();
    
        $form = new Form();
        $form->form_name = 'CVO Purchase Order Request';
        $form->ip_address = $_SERVER['REMOTE_ADDR'];
        $form->form = serialize($response);
        $form->save();
        
        Mail::send('emails.alert_pay_correction', compact('response'), function ($message) use ($response) {
            $message->subject('New Pay Correction Request');
            $message->from('noreply@brown-forms.cgsdev.com', 'Brown Trucking Systems');
            $message->to('payroll@browntrucking.com');
            $message->cc('steven.ash@sstech.us');
        });
    
        return redirect('/thank_you');
    }
    
    public function process_separation_request(Request $request){
        $response = $request->all();
    
        $form = new Form();
        $form->form_name = 'CVO Purchase Order Request';
        $form->ip_address = $_SERVER['REMOTE_ADDR'];
        $form->form = serialize($response);
        $form->save();
        
        Mail::send('emails.alert_separation_request', compact('response'), function ($message) use ($response) {
            $message->subject('New Termination Request');
            $message->from('noreply@brown-forms.cgsdev.com', 'Brown Trucking Systems');
            $message->to('payroll@browntrucking.com');
            $message->cc('steven.ash@sstech.us');
        });
    
        return redirect('/thank_you');
    }
    
    public function process_cvo(Request $request){
        $response = $request->all();
        
        $form = new Form();
        $form->form_name = 'CVO Purchase Order Request';
        $form->ip_address = $_SERVER['REMOTE_ADDR'];
        $form->form = serialize($response);
        $form->save();
        
        Mail::send('emails.alert_cvo', compact('response'), function ($message) use ($response) {
            $message->subject('New CVO Purchase Order Request Request');
            $message->from('noreply@brown-forms.cgsdev.com', 'Brown Trucking Systems');
            $message->to('payroll@browntrucking.com');
            $message->cc('steven.ash@sstech.us');
        });
    
        return redirect('/thank_you');
    }
}
