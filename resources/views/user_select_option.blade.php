@extends('layouts.app')
@section('content')
    <div class="col-md-12 p-4">
        <div class="text-center">
            <div class="col-12">
                <img src="https://www.truckdriverssalary.com/wp-content/uploads/2019/05/brown-trucking.png"
                     width="300px">
            </div>
        </div>
    </div>
    <div class="container">
        <div class="col-md-12 text-center">
            <h2>Welcome back {{ $user->EMPREQ_Name }}, please select an option:</h2>
            <hr>
            <div class="row">
                @if(session()->has('message'))
                    <div class="alert alert-success">
                        {{ session()->get('message') }}
                    </div>
                @endif
                <div class="col-md-6">
                    <a href="/{{ $user_id }}/user/job_postings" class="btn btn-outline-primary btn-lg col-12"><i
                            class="fa fa-file-signature"></i> Job Postings</a>
                </div>
                <div class="col-md-6">
                    <a href="/{{ $user_id }}/user/hire_requests" class="btn btn-outline-primary btn-lg col-12"><i
                            class="fa fa-users"></i> Hire Requests</a>
                </div>
                <div class="col-md-6 pt-2">
                    <a href="/{{ $user_id }}/eur" class="btn btn-outline-primary btn-lg col-12"><i
                            class="fa fa-users"></i> Submit Employee Update Request</a>
                </div>
            </div>
        </div>
    </div>
@endsection
