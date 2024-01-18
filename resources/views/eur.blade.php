@extends('layouts.app')
@section('content')

    <div class="container">
        <div class="col-12 text-center">
            <img src="/images/BAviationlogo.png" style="max-width:16%">
            <img src="/images/BFleetlogo.png" style="max-width:16%">
            <img src="/images/BIntegratedlogo.png" style="max-width:16%">
            <img src="/images/BLogisticslogo.png" style="max-width:16%">
            <img src="/images/BTrucklogo.png" style="max-width:16%">
            <img src="/images/BWestlogo.png" style="max-width:16%">
        </div>
        <div class="col-md-12 text-center">
            <h2>Employee Update Request</h2>
        </div>
        <form action="/process_employee_update" method="POST">
            @csrf
            <input type="hidden" name="user_id" value="{{ $user_id }}">
            <div class="col-md-12 pb-4">
                <div class="col-md-12 text-center">
                    <h3>General Information </h3>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <h5>Current Position:</h5>
                    </div>
                    <div class="col-md-9">
                        <select name="position_id" class="form-control" required="required"
                                autocomplete="off">
                            <optgroup label="Brown Integrated Logistics">Brown Integrated Logistics</optgroup>
                            @foreach($bil as $b)
                                <option value="{{ $b->EMPHRBIL_JobTitleName }}">{{ $b->EMPHRBIL_JobTitleName }}</option>
                            @endforeach
                            <optgroup label="Brown Logistics Services">Brown Logistics Services</optgroup>
                            @foreach($bls as $b)
                                <option value="{{ $b->EMPHRBLS_JobTitleName }}">{{ $b->EMPHRBLS_JobTitleName }}</option>
                            @endforeach
                            <optgroup label="Brown Fleet Services">Brown Fleet Services</optgroup>
                            @foreach($bfs as $b)
                                <option value="{{ $b->EMPHRBFS_JobTitleName }}">{{ $b->EMPHRBFS_JobTitleName }}</option>
                            @endforeach
                            <optgroup label="Aviation Logistics">Aviation Logistics</optgroup>
                            @foreach($ava as $a)
                                <option value="{{ $a->EMPHRAVA_JobTitleName }}">{{ $a->EMPHRAVA_JobTitleName }}</option>
                            @endforeach
                            <optgroup label="Brown Trucking Company">Brown Trucking Company</optgroup>
                            @foreach($btc as $b)
                                <option value="{{ $b->EMPHRBTC_JobTitleName }}">{{ $b->EMPHRBTC_JobTitleName }}</option>
                            @endforeach
                            <optgroup label="Brown West Logistics">Brown West Logistics</optgroup>
                            @foreach($bwl as $b)
                                <option value="{{ $b->EMPHRBWL_JobTitleName }}">{{ $b->EMPHRBWL_JobTitleName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Employee First Name:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="first_name" class="form-control" required="required"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Employee Middle Name:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="middle_name" class="form-control"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Employee Last Name:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="last_name" class="form-control" required="required"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Employee Email:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="email" class="form-control" required="required"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Employee Phone Number:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="phone" class="form-control" required="required"
                               autocomplete="off">
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Employee Division:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="division" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            @foreach($divisions as $division)
                                <option value="{{ $division->EMPHR_DivisionName }}">{{ $division->EMPHR_DivisionName }}</option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>New Position:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="title" class="form-control" required="required"
                                autocomplete="off">
                            <optgroup label="Brown Integrated Logistics">Brown Integrated Logistics</optgroup>
                            @foreach($bil as $b)
                                <option value="{{ $b->EMPHRBIL_JobTitleName }}">{{ $b->EMPHRBIL_JobTitleName }}</option>
                            @endforeach
                            <optgroup label="Brown Logistics Services">Brown Logistics Services</optgroup>
                            @foreach($bls as $b)
                                <option value="{{ $b->EMPHRBLS_JobTitleName }}">{{ $b->EMPHRBLS_JobTitleName }}</option>
                            @endforeach
                            <optgroup label="Brown Fleet Services">Brown Fleet Services</optgroup>
                            @foreach($bfs as $b)
                                <option value="{{ $b->EMPHRBFS_JobTitleName }}">{{ $b->EMPHRBFS_JobTitleName }}</option>
                            @endforeach
                            <optgroup label="Aviation Logistics">Aviation Logistics</optgroup>
                            @foreach($ava as $a)
                                <option value="{{ $a->EMPHRAVA_JobTitleName }}">{{ $a->EMPHRAVA_JobTitleName }}</option>
                            @endforeach
                            <optgroup label="Brown Trucking Company">Brown Trucking Company</optgroup>
                            @foreach($btc as $b)
                                <option value="{{ $b->EMPHRBTC_JobTitleName }}">{{ $b->EMPHRBTC_JobTitleName }}</option>
                            @endforeach
                            <optgroup label="Brown West Logistics">Brown West Logistics</optgroup>
                            @foreach($bwl as $b)
                                <option value="{{ $b->EMPHRBWL_JobTitleName }}">{{ $b->EMPHRBWL_JobTitleName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Select Location\Department:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="location" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <optgroup label="Brown Integrated Logistics">Brown Integrated Logistics</optgroup>
                            @foreach($bil_ld as $b)
                                <option value="{{ $b->EMPHRBIL_DeptLocation }}">{{ $b->EMPHRBIL_DeptLocation }}</option>
                            @endforeach
                            <optgroup label="Brown Logistics Services">Brown Logistics Services</optgroup>
                            @foreach($bls_ld as $b)
                                <option value="{{ $b->EMPHRBLS_DeptLocation }}">{{ $b->EMPHRBLS_DeptLocation }}</option>
                            @endforeach
                            <optgroup label="Brown Fleet Services">Brown Fleet Services</optgroup>
                            @foreach($bfs_ld as $b)
                                <option value="{{ $b->EMPHRBFS_DeptLocation}}">{{ $b->EMPHRBFS_DeptLocation }}</option>
                            @endforeach
                            <optgroup label="Aviation Logistics">Aviation Logistics</optgroup>
                            @foreach($ava_ld as $a)
                                <option value="{{ $a->EMPHRAVA_DeptLocation }}">{{ $a->EMPHRAVA_DeptLocation }}</option>
                            @endforeach
                            <optgroup label="Brown Trucking Company">Brown Trucking Company</optgroup>
                            @foreach($btc_ld as $b)
                                <option value="{{ $b->EMPHRBTC_DeptLocation }}">{{ $b->EMPHRBTC_DeptLocation }}</option>
                            @endforeach
                            <optgroup label="Brown West Logistics">Brown West Logistics</optgroup>
                            @foreach($bwl_ld as $b)
                                <option value="{{ $b->EMPHRBWL_DeptLocation }}">{{ $b->EMPHRBWL_DeptLocation }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Enter Manager Name:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="manager_name" class="form-control" required="required"
                               autocomplete="off">
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Select Hire Date:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="hire_date" id="hire_date" class="form-control" required="required"
                               autocomplete="off">
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Job Status:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="job_status" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Exempt (Salaried)">Exempt (Salaried)</option>
                            <option value="Non-Exempt (Hourly)">Non-Exempt (Hourly)</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Shift:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <div class="row pt-2">
                            <div class="col-md-2">
                                <input type="checkbox" name="shift[]" value="Days">
                                <label>Days</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="shift[]" value="Nights">
                                <label>Nights</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="shift[]" value="First">
                                <label>First</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="shift[]" value="Second">
                                <label>Second</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="shift[]" value="Third">
                                <label>Third</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="shift[]" value="Weekend">
                                <label>Weekend</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Schedule (Work Hours):</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="work_hours" class="form-control" required="required"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Compensation Amount:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="compensation_amount" class="form-control" required="required"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Compensation Time Frame:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="compensation_time_frame" class="form-control" required="required"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Bonus %:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="bonus" class="form-control" required="required"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Vacation Time:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="vacation_time" class="form-control" required="required"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Private Credit Card:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="private_cc" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Provided Auto Allowance:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="private_aa" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>If yes, Amount per month?</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="private_aa_amount" class="form-control"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Provide Security Badge:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="security_badge" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Application Complete:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="application_complete" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Additional Notes/Comments:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <textarea name="comment_a" class="form-control"></textarea>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Additional Notes/Comments:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <textarea name="comment_b" class="form-control"></textarea>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Additional Notes/Comments:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <textarea name="comment_c" class="form-control"></textarea>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Additional Notes/Comments:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <textarea name="comment_d" class="form-control"></textarea>
                    </div>
                    <div class="d-flex justify-content-center text-center">
                        <div class="col-md-3 p-2">
                            <button type="submit" class="btn btn-success btn-block col-12"><i class="fa fa-check"></i> Submit Employee Update Request</button>
                        </div>
                        <div class="col-md-3 p-2 text-center">
                            <a href="/{{ $user_id }}/user" class="btn btn-danger btn-block col-12"><i class="fa fa-times"></i> Cancel Employee Update Request</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <script>

        $('#hire_date').datepicker({
            uiLibrary: 'bootstrap4'
        });
    </script>
@endsection
