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
            <h2>Offer Letter </h2>
            <hr>
        </div>
        <form action="/hire_reqest" method="POST">
            @csrf
            <div class="col-md-12 pb-4">
                <div class="col-md-12 text-center">
                    <h3>General Information </h3>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <h5>Applicant First Name:</h5>
                    </div>
                    <div class="col-md-9">
                        <input type="text" name="first_name" class="form-control" required="required"
                               value="{{ $application->EMPHIRE_AppFirstName }}"
                               autocomplete="off" disabled="disabled">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Applicant Middle Name:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="middle_name" class="form-control" required="required"
                               value="{{ $application->EMPHIRE_AppMiddleName }}"
                               autocomplete="off" disabled="disabled">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Applicant Last Name:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="last_name" class="form-control" required="required"
                               value="{{ $application->EMPHIRE_AppLastName }}"
                               autocomplete="off" disabled="disabled">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Applicant Email:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="email" class="form-control" required="required"
                               value="{{ $application->EMPHIRE_AppEmail }}"
                               autocomplete="off" disabled="disabled">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Applicant Phone Number:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="phone" class="form-control" required="required"
                               value="{{ $application->EMPHIRE_AppPhone }}"
                               autocomplete="off" disabled="disabled">
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Applicant Division:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="division" class="form-control" required="required"
                                autocomplete="off" disabled="disabled">
                            <option
                                value="{{ $application->EMPHIRE_Division }}">{{ $application->EMPHIRE_Division }}</option>
                        </select>
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Select Job Title:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="job_title" class="form-control" required="required"
                                autocomplete="off" disabled="disabled">
                            <option value="{{ $application->EMPHIRE_Title }}">{{ $application->EMPHIRE_Title }}</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Select Location\Department:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="location" class="form-control" required="required"
                                autocomplete="off" disabled="disabled">
                            <option
                                value="{{ $application->EMPHIRE_Location }}">{{ $application->EMPHIRE_Location }}</option>
                        </select>
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Enter Manager Name:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="manager_name" class="form-control" required="required"
                               value="{{ $application->EMPHIRE_ManagerName }}"
                               autocomplete="off" disabled="disabled">
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Hire Date:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="hire_date" id="hire_date" class="form-control" required="required"
                               value="{{ $application->EMPHIRE_HireDate }}"
                               autocomplete="off" disabled="disabled">
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Job Status:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="classification-status" class="form-control" required="required"
                                autocomplete="off" disabled="disabled">
                            <option value="">Please Select...</option>
                            <option value="Exempt (Salaried)"
                                    @if($application->EMPHIRE_JobStatus == 'Exempt (Salaried)') selected @endif>Exempt
                                (Salaried)
                            </option>
                            <option value="Non-Exempt (Hourly)"
                                    @if($application->EMPHIRE_JobStatus == 'Non-Exempt (Hourly)') selected @endif>
                                Non-Exempt (Hourly)
                            </option>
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
                        <input type="text" name="work_hours" class="form-control" required="required"
                               value="{{ $application->EMPHIRE_Schedule }}"
                               autocomplete="off" disabled="disabled">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Compensation Amount:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="compensation_amount" class="form-control" required="required"
                               value="{{ $application->EMPHIRE_CompensationAmt }}"
                               autocomplete="off" disabled="disabled">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Compensation Time Frame:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="compensation_time_frame" class="form-control" required="required"
                               value="{{ $application->EMPHIRE_CompensationTime }}"
                               autocomplete="off" disabled="disabled">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Bonus %:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="bonus" class="form-control" required="required"
                               value="{{ $application->EMPHIRE_BonusPercent }}"
                               autocomplete="off" disabled="disabled">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Vacation Time:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="vacation_time" class="form-control" required="required"
                               value="{{ $application->EMPHIRE_VacationTime }}"
                               autocomplete="off" disabled="disabled">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Private Credit Card:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="private_cc" class="form-control" required="required"
                                autocomplete="off" disabled="disabled">
                            <option value="">Please Select...</option>
                            <option value="Yes" @if($application->EMPHIRE_CreditCard == '1') selected @endif>Yes
                            </option>
                            <option value="No" @if($application->EMPHIRE_CreditCard == '0') selected @endif>No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Provided Auto Allowance:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="private_aa" class="form-control" required="required"
                                autocomplete="off" disabled="disabled">
                            <option value="">Please Select...</option>
                            <option value="Yes" @if($application->EMPHIRE_AutoAllowance == '1') selected @endif>Yes
                            </option>
                            <option value="No" @if($application->EMPHIRE_AutoAllowance == '0') selected @endif>No
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>If yes, Amount per month?</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="private_aa_amount" class="form-control"
                               value="{{ $application->EMPHIRE_AutoAllowanceAmt }}"
                               autocomplete="off" disabled="disabled">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Provide Security Badge:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="security_badge" class="form-control" required="required"
                                autocomplete="off" disabled="disabled">
                            <option value="">Please Select...</option>
                            <option value="Yes" @if($application->EMPHIRE_SecurityBadge == '1') selected @endif>Yes
                            </option>
                            <option value="No" @if($application->EMPHIRE_SecurityBadge == '0') selected @endif>No
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Application Complete:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="application_complete" class="form-control" required="required"
                                autocomplete="off" disabled="disabled">
                            <option value="">Please Select...</option>
                            <option value="Yes" @if($application->EMPHIRE_ApplicationComlete == '1') selected @endif>
                                Yes
                            </option>
                            <option value="No" @if($application->EMPHIRE_ApplicationComlete == '0') selected @endif>No
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Additional Notes/Comments:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <textarea name="comment_a" class="form-control"
                                  disabled="disabled">{{ $application->EMPHIRE_CommentA }}</textarea>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Additional Notes/Comments:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <textarea name="comment_b" class="form-control"
                                  disabled="disabled">{{ $application->EMPHIRE_CommentB }}</textarea>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Additional Notes/Comments:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <textarea name="comment_c" class="form-control"
                                  disabled="disabled">{{ $application->EMPHIRE_CommentC }}</textarea>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Additional Notes/Comments:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <textarea name="comment_d" class="form-control"
                                  disabled="disabled">{{ $application->EMPHIRE_CommentD }}</textarea>
                    </div>
                    <div class="d-flex justify-content-center text-center">
                        <div class="col-md-3 p-2 text-center">
                            <a href="/{{ $user_id }}/offer_letter_request/{{ $application->EMPHIRE_EntryID }}/deny" class="btn btn-danger btn-block col-12"><i class="fa fa-times"></i> Reject Back
                                to Requester</a>
                        </div>
                        <div class="col-md-3 p-2">
                            <a href="/{{ $user_id }}/offer_letter_request/{{ $application->EMPHIRE_EntryID }}/approve" class="btn btn-success btn-block col-12"><i class="fa fa-check"></i> Send Offer
                                Letter</a>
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

