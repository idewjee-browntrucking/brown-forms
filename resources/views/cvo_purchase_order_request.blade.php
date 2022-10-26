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
            <h2>CVO Purchase Order Request </h2>
        </div>
        <form action="/process_cvo" method="POST">
            @csrf
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-4">
                        <label for="cvo_number">CVO number:</label>
                        <input type="text" name="cvo_number" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="cvo_name">CVO name:</label>
                        <input type="text" name="cvo_name" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="unit_number">Unit number:</label>
                        <input type="text" name="unit_number" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="terminal_number">Terminal number:</label>
                        <input type="text" name="terminal_number" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="years_of_service">Years of service:</label>
                        <input type="text" name="years_of_service" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="average_revenue_per_week">Average revenue per week:</label>
                        <input type="text" name="average_revenue_per_week" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="safety_violations">Safety violations:</label>
                        <input type="text" name="safety_violations" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="performance">Performance:</label>
                        <input type="text" name="performance" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="maintenance_fund_established">Maintenance fund established:</label>
                        <select type="text" name="maintenance_fund_established" class="form-control" required="required" autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="current_loan_balance">Current loan balance:</label>
                        <input type="text" name="current_loan_balance" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="will_cvo_be_making_a_down_payment">Will CVO be making a down payment:</label>
                        <select type="text" name="will_cvo_be_making_a_down_payment" class="form-control" required="required" autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="total_amount_requested">Total amount requested:</label>
                        <input type="text" name="total_amount_requested" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="payback_amount_per_week">Payback amount per week:</label>
                        <input type="text" name="payback_amount_per_week" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="is_work_being_done_at_our_shop">Is work being done at our shop: drop down:</label>
                        <select type="text" name="is_work_being_done_at_our_shop" class="form-control" required="required" autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="reason_for_request">Reason for request:</label>
                        <input type="text" name="reason_for_request" class="form-control" required="required" autocomplete="off">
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
