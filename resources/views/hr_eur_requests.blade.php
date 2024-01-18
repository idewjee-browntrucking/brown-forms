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
                    <h3>Employee Update Requests</h3>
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
                            @foreach($eurs as $e)
                                <tr>
                                    <td>{{ $e->EMPCHANGE_AppFirstName }} {{ $e->EMPCHANGE_AppLastName }}</td>
                                    <td>{{ $e->EMPCHANGE_Division }}</td>
                                    <td>{{ $e->EMPCHANGE_Title }}</td>
                                    <td>{{ $e->EMPCHANGE_StatusDesc }}</td>
                                    <td>
                                        <a href="/{{ $user_id }}/eur/{{ $e->EMPCHANGE_EntryID }}/"
                                           class="btn btn-outline-primary btn-sm"><i class="fa fa-eye"></i> View Request</a>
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
