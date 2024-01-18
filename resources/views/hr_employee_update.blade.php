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
            <h2>Employee Update Request </h2>
            <hr>
        </div>
        <form action="/process_employee_hire" method="POST">
            @csrf
            <div class="col-md-12 pb-4">
                <div class="col-md-12 text-center">
                    <h3>General Information </h3>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <h5>Position to be filled:</h5>
                    </div>
                    <div class="col-md-9">
                        <select type="text" name="division" class="form-control" required="required" disabled="disabled"
                                autocomplete="off">
                            <option value="{{ $update->EMPCHANGE_Title }}">{{ $update->EMPCHANGE_Title }}</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Applicant First Name:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="first_name" class="form-control" required="required" disabled="disabled"
                               autocomplete="off" value="{{ $update->EMPCHANGE_AppFirstName }}">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Applicant Middle Name:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="middle_name" class="form-control" disabled="disabled"
                               autocomplete="off" value="{{ $update->EMPCHANGE_AppMiddleName }}">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Applicant Last Name:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="last_name" class="form-control" required="required" disabled="disabled"
                               autocomplete="off" value="{{ $update->EMPCHANGE_AppLastName }}">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Applicant Email:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="email" class="form-control" required="required" disabled="disabled"
                               autocomplete="off" value="{{ $update->EMPCHANGE_AppEmail }}">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Applicant Phone Number:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="phone" class="form-control" required="required" disabled="disabled"
                               autocomplete="off" value="{{ $update->EMPCHANGE_AppPhone }}">
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Applicant Division:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="division" class="form-control" required="required" disabled="disabled"
                                autocomplete="off">
                            <option value="{{ $update->EMPCHANGE_Division }}">{{ $update->EMPCHANGE_Division }}</option>

                        </select>
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Select Job Title:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="title" class="form-control" required="required" disabled="disabled"
                                autocomplete="off">
                            <option value="{{ $update->EMPCHANGE_Title }}">{{ $update->EMPCHANGE_Title }}</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Select Location\Department:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="location" class="form-control" required="required" disabled="disabled"
                                autocomplete="off">
                            <option value="{{ $update->EMPCHANGE_Location }}">{{ $update->EMPCHANGE_Location }}</option>
                        </select>
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Enter Manager Name:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="manager_name" class="form-control" required="required" disabled="disabled"
                               autocomplete="off" value="{{ $update->EMPCHANGE_ManagerName }}">
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Select Hire Date:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="hire_date" id="hire_date" class="form-control" required="required" disabled="disabled"
                               autocomplete="off" value="{{ $update->EMPCHANGE_HireDate }}">
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Job Status:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="job_status" class="form-control" required="required" disabled="disabled"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Exempt (Salaried)" @if($update->EMPCHANGE_HireDate == "Exempt (Salaried)") selected @endif>Exempt (Salaried)</option>
                            <option value="Non-Exempt (Hourly)" @if($update->EMPCHANGE_HireDate == "Non-Exempt (Hourly)") selected @endif>Non-Exempt (Hourly)</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Shift:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <div class="row pt-2">
                            <div class="col-md-2">
                                <input type="checkbox" name="shift[]" value="Days"
                                       @if(in_array('Days', $shifts)) checked @endif disabled="disabled">
                                <label>Days</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="shift[]" value="Nights"
                                       @if(in_array('Nights', $shifts)) checked @endif disabled="disabled">
                                <label>Nights</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="shift[]" value="First"
                                       @if(in_array('First', $shifts)) checked @endif disabled="disabled">
                                <label>First</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="shift[]" value="Second"
                                       @if(in_array('Second', $shifts)) checked @endif disabled="disabled">
                                <label>Second</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="shift[]" value="Third"
                                       @if(in_array('Third', $shifts)) checked @endif disabled="disabled">
                                <label>Third</label>
                            </div>
                            <div class="col-md-2">
                                <input type="checkbox" name="shift[]" value="Weekend"
                                       @if(in_array('Weekend', $shifts)) checked @endif disabled="disabled">
                                <label>Weekend</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Schedule (Work Hours):</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="work_hours" class="form-control" required="required" disabled="disabled"
                               autocomplete="off" value="{{ $update->EMPCHANGE_Schedule }}">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Compensation Amount:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="compensation_amount" class="form-control" required="required" disabled="disabled"
                               autocomplete="off" value="{{ $update->EMPCHANGE_CompensationAmt }}">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Compensation Time Frame:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="compensation_time_frame" class="form-control" required="required" disabled="disabled"
                               autocomplete="off" value="{{ $update->EMPCHANGE_CompensationTime }}">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Bonus %:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="bonus" class="form-control" required="required" disabled="disabled"
                               autocomplete="off" value="{{ $update->EMPCHANGE_BonusPercent }}">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Vacation Time:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="vacation_time" class="form-control" required="required" disabled="disabled"
                               autocomplete="off" value="{{ $update->EMPCHANGE_VacationTime }}">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Private Credit Card:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="private_cc" class="form-control" required="required" disabled="disabled"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes" @if($update->EMPCHANGE_CreditCard == 1) selected @endif>Yes</option>
                            <option value="No" @if($update->EMPCHANGE_CreditCard == 0) selected @endif>No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Provided Auto Allowance:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="private_aa" class="form-control" required="required" disabled="disabled"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes" @if($update->EMPCHANGE_AutoAllowance == 1) selected @endif>Yes</option>
                            <option value="No" @if($update->EMPCHANGE_AutoAllowance == 0) selected @endif>No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>If yes, Amount per month?</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="private_aa_amount" class="form-control" disabled="disabled"
                               autocomplete="off" value="{{ $update->EMPCHANGE_AutoAllowanceAmt }}">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Provide Security Badge:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="security_badge" class="form-control" required="required" disabled="disabled"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes" @if($update->EMPCHANGE_SecurityBadge == 1) selected @endif>Yes</option>
                            <option value="No" @if($update->EMPCHANGE_SecurityBadge == 0) selected @endif>No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Application Complete:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="application_complete" class="form-control" required="required" disabled="disabled"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes" @if($update->EMPCHANGE_ApplicationComlete == 1) selected @endif>Yes</option>
                            <option value="No" @if($update->EMPCHANGE_ApplicationComlete == 0) selected @endif>No</option>
                        </select>
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Additional Notes/Comments:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <textarea name="comment_a" class="form-control" disabled="disabled">{{ $update->EMPCHANGE_CommentA }}</textarea>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Additional Notes/Comments:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <textarea name="comment_b" class="form-control" disabled="disabled">{{ $update->EMPCHANGE_CommentB }}</textarea>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Additional Notes/Comments:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <textarea name="comment_c" class="form-control" disabled="disabled">{{ $update->EMPCHANGE_CommentC }}</textarea>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Additional Notes/Comments:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <textarea name="comment_d" class="form-control" disabled="disabled">{{ $update->EMPCHANGE_CommentD }}</textarea>
                    </div>
                    <div class="d-flex justify-content-center col-md-12 pt-2">
                        <div class="col-md-6 p-2">
                            <a href="/{{ $user_id }}/eur/{{ $update->EMPCHANGE_EntryID }}/complete" class="btn btn-success btn-block col-12"><i
                                    class="fa fa-check"></i> Mark As Complete
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <script>
        $('#hire_date').datepicker({
            uiLibrary: 'bootstrap5'
        });
    </script>
@endsection

