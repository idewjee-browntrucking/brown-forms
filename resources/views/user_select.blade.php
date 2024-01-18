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
        <div class="d-flex justify-content-center">
            <div class="col-md-4">
                <h3>Please select your user:</h3>
                <form action="/user_select/process" method="POST">
                    @csrf
                    <select name="user" class="form-control">
                        <option value="">Please Select...</option>
                        @foreach($users as $user)
                            <option value="{{ $user->EMPREQ_ID }}">{{ $user->EMPREQ_Name }}
                                - {{ $user->EMPREQ_Email }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary btn-block mt-2" type="submit"><i class="fa fa-check"></i> Submit
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
