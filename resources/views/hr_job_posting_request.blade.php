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
            <h2>Job Posting Request </h2>
        </div>
        <form action="/process_job_posting" method="POST">
            @csrf
            <input type="hidden" name="user_id" value="{{ $user_id }}">
            <div class="col-md-12 pb-4">
                <div class="col-md-12 text-center">
                    <h3>Position Information </h3>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label for="status">Job Status:</label>
                        <select type="text" name="status" class="form-control" required="required" disabled="disabled"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Full-Time" @if($posting->EMPPOST_JobStatus == 'Full-Time') selected @endif>
                                Full-Time
                            </option>
                            <option value="Part-Time" @if($posting->EMPPOST_JobStatus == 'Part-Time') selected @endif>
                                Part-Time
                            </option>
                            <option value="Other" @if($posting->EMPPOST_JobStatus == 'Other') selected @endif>Other
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="other">Other:</label>
                        <input type="text" name="other" class="form-control" autocomplete="off" disabled="disabled"
                               value="{{ $posting->EMPPOST_JobStatusOther }}">
                    </div>
                    <div class="col-md-12 pt-4 pb-2">
                        <h4>Classification</h4>
                    </div>

                    <div class="col-md-3">
                        <h5>Status:</h5>
                    </div>
                    <div class="col-md-9">
                        <select type="text" name="classification-status" class="form-control" required="required" disabled="disabled"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Full-Time">Exempt (Salaried)</option>
                            <option value="Part-Time">Non-Exempt (Hourly)</option>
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
                        <input type="text" name="schedule" class="form-control" required="required" disabled="disabled"
                               autocomplete="off" value="{{ $posting->EMPPOST_WorkHours }}">
                    </div>

                    <div class="col-md-12 pt-4 pb-2">
                        <h4>Other</h4>
                    </div>

                    <div class="col-md-4">
                        <input type="checkbox" name="new_position" value="yes"
                               @if($posting->EMPPOST_NewPosition == 1) checked @endif disabled="disabled">
                        <label>New Position</label>
                    </div>
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="checkbox" name="replacement" value="yes" disabled="disabled" @if($posting->EMPPOST_ReplaceName != '') checked @endif>
                                <label>Replacement</label>
                            </div>
                            <div class="col-md-6">
                                <label>Name of previous employee:</label>
                                <input name="previous_employee" class="form-control"
                                       value="{{ $posting->EMPPOST_ReplaceName }}" disabled="disabled">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <input type="checkbox" name="confidential_position" value="yes"
                               @if($posting->EMPPOST_ConfidentialPosition == 1) checked @endif disabled="disabled">
                        <label>Confidential Position</label>
                    </div>
                    <div class="col-md-8">
                    </div>
                    <hr>
                    <div class="form-padding col-md-3">
                        <h5>Select Job Title:</h5>
                    </div>
                    <div class="form-padding col-md-9">
                        <select name="job_title" class="form-control" disabled="disabled">
                            <option value="{{ $posting->EMPPOST_Title }}"
                                    selected>{{ $posting->EMPPOST_Title }}</option>
                        </select>
                    </div>
                    <div class="form-padding col-md-3">
                        <h5>Enter Pay Range:</h5>
                    </div>
                    <div class="form-padding col-md-9">
                        <input class="form-control" name="pay_range" required="required" disabled="disabled"
                               value="{{ $posting->EMPPOST_TheSalaryRange }}">
                    </div>
                    <div class="form-padding col-md-3">
                        <h5>Enter Direct Supervisor:</h5>
                    </div>
                    <div class="form-padding col-md-9">
                        <input class="form-control" name="direct_supervisor" required="required" disabled="disabled"
                               value="{{ $posting->EMPPOST_ManagerName }}">
                    </div>
                    <div class="form-padding col-md-3">
                        <h5>Enter Desired Start Date:</h5>
                    </div>
                    <div class="form-padding col-md-9">
                        <input class="form-control" name="start_date" id="start_date" required="required" disabled="disabled"
                               value="{{ $posting->EMPPOST_DesireStartdate }}">
                    </div>
                </div>
            </div>
            <div class="col-md-12 pb-4">
                <div class="col-md-12 text-center">
                    <h3>Position Summary </h3>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label for="job_description">Is there a pre-existing job description for this position?</label>
                        <select type="text" name="job_description" class="form-control" required="required" disabled="disabled"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="1" @if($posting->EMPPOST_JobDescriptionExist == 1) selected @endif>Yes
                            </option>
                            <option value="0" @if($posting->EMPPOST_JobDescriptionExist == 0) selected @endif>No
                            </option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="supervisory_position">Is this a supervisory position?</label>
                        <select type="text" name="supervisory_position" class="form-control" required="required" disabled="disabled"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="1" @if($posting->EMPPOST_SupervisoryPosition == 1) selected @endif>Yes
                            </option>
                            <option value="0" @if($posting->EMPPOST_SupervisoryPosition == 0) selected @endif>No
                            </option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="post_salary_range">Should HR post salary range on external job boards?</label>
                        <select type="text" name="post_salary_range" class="form-control" required="required" disabled="disabled"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="hr_salary_range">If yes, what is the salary range?</label>
                        <input type="text" name="hr_salary_range" class="form-control"
                               autocomplete="off" disabled="disabled">
                    </div>
                </div>
            </div>
            <div class="col-md-12 pb-4">
                <div class="col-md-12 text-center">
                    <h3>Recruiting </h3>
                </div>
                <div class="row">
                    <div class="col-md-12 pt-2">
                        <div class="row pt-2">
                            <div class="col-md-12">
                                <h5>Candidates </h5>
                            </div>
                            <div class="col-md-4">
                                <input type="checkbox" name="internal_job_posting" value="yes"
                                       @if($posting->EMPPOST_PostInternal == '1') checked @endif disabled="disabled">
                                <label>Internal Job Posting</label>
                            </div>
                            <div class="col-md-4">
                                <input type="checkbox" name="external_job_posting" value="yes"
                                       @if($posting->EMPPOST_PostExternal == '1') checked @endif disabled="disabled">
                                <label>External Job Posting</label>
                            </div>
                            <div class="col-md-4">
                                <input type="checkbox" name="internal_and_external_job_posting" value="yes"
                                       @if($posting->EMPPOST_PostInternaExternalBoth == '1') checked @endif disabled="disabled">
                                <label>Internal and External Job Posting</label>
                            </div>

                            <div class="col-md-12 pt-2">
                                <h5>Internal Job Posting</h5>
                            </div>
                            <div class="col-md-1">
                                <input type="checkbox" name="internal_yes" value="yes"
                                       @if($posting->EMPPOST_InternalPostAgree == '1') checked @endif disabled="disabled">
                            </div>
                            <div class="col-md-11">
                                <p>I, _______________________ (hiring manager name), understand and agree that this
                                    position
                                    will be posted internally to current employees and that internal applications will
                                    be
                                    accepted for this position. Furthermore, I understand and agree that akk supervisors
                                    will be notified and asked to recommend qualified employees within their departments
                                    for this position.</p>
                            </div>
                            <div class="col-md-1">
                                <input type="checkbox" name="internal_no" value="yes"
                                       @if($posting->EMPPOST_NotPostInternalAgree == '1') checked @endif disabled="disabled">
                            </div>
                            <div class="col-md-11">
                                <p>I, _______________________ (hiring manager name), request that this position NOT be
                                    posted
                                    internally, that internal applications NOT be accepted, and that supervisors NOT be
                                    notified
                                    and asked to recommend qualified employees within their departments for this
                                    position
                                    for the following reasons:</p>
                                <textarea name="not_posted_internally_reason" class="form-control"
                                          placeholder="Please list reasons here."disabled="disabled">{{ $posting->EMPPOST_NotPostInternalReasons }}</textarea>
                            </div>
                            <div class="col-md-12 pt-2">
                                <h5>External Job Posting</h5>
                            </div>
                            <div class="col-md-1">
                                <input type="checkbox" name="external_yes" value="yes"
                                       @if($posting->EMPPOST_ExternalPostAgree == '1') checked @endif disabled="disabled">
                            </div>
                            <div class="col-md-11">
                                <p>I, _______________________ (hiring manager name), request the HR department utilize
                                    external recruiting methods to source resumes for candidates and have the resumes
                                    submitted to the following for review:</p>
                                <input class="form-control" name="resume_review"
                                       placeholder="Email address to send resumes" disabled="disabled" value="{{ $posting->EMPPOST_SubmitReviewName }}">
                            </div>
                            <div class="d-flex justify-content-center col-md-12 pt-2">
                                <div class="col-md-3 p-2">
                                    <a href="/{{ $user_id }}/job_posting_request/{{ $posting->EMPPOST_POSTID }}/deny" class="btn btn-danger btn-block col-12"><i
                                            class="fa fa-times"></i> Reject Job Posting Request
                                    </a>
                                </div>
                                <div class="col-md-3 p-2">
                                    <a href="/{{ $user_id }}/job_posting_request/{{ $posting->EMPPOST_POSTID }}/approve" class="btn btn-success btn-block col-12"><i
                                            class="fa fa-check"></i> Approve Job Posting Request
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <script>
        $('#start_date').datepicker({
            uiLibrary: 'bootstrap5'
        });
    </script>
@endsection

