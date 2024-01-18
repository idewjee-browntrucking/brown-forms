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
            <h2>Please select one of the following forms:</h2>
            <div class="row">
                <div class="col-md-6">
                    <label>CVO Requests </label>
                    <hr>
                    <h4><a href="/cvo_purchase_order_request">CVO Purchase Order Request</a></h4><br>
                    <h4><a href="/pto_request">PTO Request</a></h4><br>
                    <h4><a href="/pay_correction">Pay correction Request</a></h4><br>
                    <h4><a href="/separation_request">Separation Request</a></h4>
                </div>
                <div class="col-md-6">
                    <label>Office/Warehouse/Fleet Maintenance Employees</label>
                    <hr>
                    <h4><a href="/non_cvo_separation_request">Office/Warehouse/Fleet Maintenance Separation Request</a></h4>
                    <h4><a href="/user_select">HR Operations</a></h4>
                </div>
            </div>
        </div>
    </div>
@endsection
