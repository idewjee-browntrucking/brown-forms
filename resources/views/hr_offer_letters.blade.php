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
        @if(session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message') }}
            </div>
        @endif
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-12">
                    <h3>Send Offer Letter</h3>
                    <div class="table-responsive">
                        <table class="display nowrap table dt-responsive table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>Applicant</th>
                                <th>Division</th>
                                <th>Position</th>
                                <th>Status</th>
                                <th>Options</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($hires as $h)
                                <tr>
                                    <td>{{ $h->EMPHIRE_AppFirstName }} {{ $h->EMPHIRE_AppLastName }}</td>
                                    <td>{{ $h->EMPHIRE_Division }}</td>
                                    <td>{{ $h->EMPHIRE_Title }}</td>
                                    <td>{{ $h->EMPHIRE_StatusDesc }}</td>
                                    <td>
                                        <a href="/{{ $user_id }}/offer_letter_request/{{ $h->EMPHIRE_EntryID }}/approve"
                                           class="btn btn-outline-primary btn-sm"><i class="fa fa-envelope"></i> Send Offer Letter</a>
                                        <a href="/{{ $user_id }}/offer_letter_request/{{ $h->EMPHIRE_EntryID }}/deny"
                                           class="btn btn-outline-danger btn-sm"><i class="fa fa-times"></i> Cancel Offer Letter</a>
                                    </td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-12">
                    <a class="btn btn-outline-secondary btn-sm" href="/{{ $user_id }}/hr"><i
                            class="fa fa-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
    </div>
@endsection
@include('includes.datatables')
