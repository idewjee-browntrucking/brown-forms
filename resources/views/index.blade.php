@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="col-md-12 text-center">
            <h2>Please select one of the following forms:</h2>
            <div class="row">
                <div class="col-md-6">
                    <h4><a href="/cvo_purchase_order_request">CVO Purchase Order Request</a></h4>
                </div>
                <div class="col-md-6">
                    <h4><a href="/pay_correction">Pay correction Request</a></h4>
                </div>
                <div class="col-md-6">
                    <h4><a href="/pto_request">PTO Request</a></h4>
                </div>
                <div class="col-md-6">
                    <h4><a href="/separation_request">Separation Request</a></h4>
                </div>
                <div class="col-md-6">
                    <h4><a href="/non_cvo_separation_request">Non CVO Separation Request</a></h4>
                </div>
            </div>
        </div>
    </div>
@endsection
