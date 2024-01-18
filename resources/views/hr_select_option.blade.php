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
                <div class="col-md-4 pb-2">
                    <a href="/{{ $user_id }}/hr/job_postings" class="btn btn-outline-primary btn-lg col-12"><i
                            class="fa fa-file-signature"></i> Job Posting Request</a>
                </div>
                <div class="col-md-4 pb-2">
                    <a href="/{{ $user_id }}/hr/offer_letters" class="btn btn-outline-primary btn-lg col-12"><i
                            class="fa fa-envelope"></i> Send Candidate Offer Letter</a>
                </div>
                <div class="col-md-4 pb-2">
                    <a href="/{{ $user_id }}/hr/hire_requests" class="btn btn-outline-primary btn-lg col-12"><i
                            class="fa fa-user"></i> EUR - Hire</a>
                </div>
                <div class="col-md-4 pb-2">
                    <a href="/{{ $user_id }}/hr/it_requests" class="btn btn-outline-primary btn-lg col-12"><i
                            class="fa fa-laptop"></i> New Hire - IT Request</a>
                </div>
                <div class="col-md-4 pb-2">
                    <a href="/{{ $user_id }}/hr/eur_requests" class="btn btn-outline-primary btn-lg col-12"><i
                            class="fa fa-user"></i> EUR - Change</a>
                </div>
                <div class="col-md-4 pb-2">
                    <a href="/separation_request" class="btn btn-outline-primary btn-lg col-12"><i
                            class="fa fa-user"></i> EUR - Separation</a>
                </div>
            </div>
        </div>
    </div>
@endsection
