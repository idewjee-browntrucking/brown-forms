@extends('layouts.app')
@section('content')
    <div class="col-md-12 p-4">
        <div class="text-center">
            <div class="col-12">
                <img src="https://www.truckdriverssalary.com/wp-content/uploads/2019/05/brown-trucking.png" width="300px">
            </div>
        </div>
    </div>
    <div class="container">
        <div class="col-md-12 text-center">
            <h2>Pay Correction</h2>
        </div>
        <form action="/process_pay_correction" method="POST">
            @csrf
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-4">
                        <label for="employee_number">Employee number:</label>
                        <input type="text" name="employee_number" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="employee_name">Employee name:</label>
                        <input type="text" name="employee_name" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="missing_load_number">Missing load number:</label>
                        <input type="text" name="missing_load_number" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="pay_correction_amount">Pay Correction amount:</label>
                        <input type="text" name="pay_correction_amount" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="cvos_dispatcher">CVO’s dispatcher:</label>
                        <input type="text" name="cvos_dispatcher" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="biller_on_the_account">Biller on the account:</label>
                        <input type="text" name="biller_on_the_account" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="reason_for_missing_pay">Reason for missing pay:</label>
                        <select type="text" name="reason_for_missing_pay" class="form-control" required="required" autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="O1- Load not Complete by OPS">O1- Load not Complete by OPS</option>
                            <option value="O6- OPS created JBT incorrectly">O6- OPS created JBT incorrectly</option>
                            <option value="O7-OPS did not submit CVO vacation">O7-OPS did not submit CVO vacation</option>
                            <option value="O2-OPS had wrong billing week">O2-OPS had wrong billing week</option>
                            <option value="B1– Biller forgot to turn pay green">B1– Biller forgot to turn pay green</option>
                            <option value="B3-Biller did not verify split pay">B3-Biller did not verify split pay</option>
                            <option value="B4- Biller entered hourly pay incorrectly">B4- Biller entered hourly pay incorrectly</option>
                            <option value="D1- CVO did not turn in ppwk on time">D1- CVO did not turn in ppwk on time</option>
                            <option value="D5- CVO had incorrect info on ppwk">D5- CVO had incorrect info on ppwk</option>
                            <option value="R1-Rating unable to verify rate for payroll">R1-Rating unable to verify rate for payroll</option>
                            <option value="WTF Gremlins">WTF Gremlins</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="does_cvo_own_the_truck">Does CVO own the truck:</label>
                        <select type="text" name="does_cvo_own_the_truck" class="form-control" required="required" autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="if_no_who_owns_the_truck">If no, who owns the truck:</label>
                        <input type="text" name="if_no_who_owns_the_truck" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label for="additional_information">Request Authorized By:</label>
                        <input type="text" name="additional_information" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="requesters_name">Requester’s Name:</label>
                        <input type="text" name="requesters_name" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="requesters_email">Requester’s email:</label>
                        <input type="text" name="requesters_email" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="offset-md-4 col-md-4 pt-4">
                        <button class="btn btn-primary btn-block" type="submit"><i class="fa fa-check"></i> Submit Request</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
