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
                        <select type="text" name="status" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Full-Time">Full-Time</option>
                            <option value="Part-Time">Part-Time</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="other">Other:</label>
                        <input type="text" name="other" class="form-control"
                               autocomplete="off">
                    </div>
                    <div class="col-md-12 pt-4 pb-2">
                        <h4>Classification</h4>
                    </div>

                    <div class="col-md-3">
                        <h5>Status:</h5>
                    </div>
                    <div class="col-md-9">
                        <select type="text" name="classification-status" class="form-control" required="required"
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
                        <input type="text" name="schedule" class="form-control" required="required"
                               autocomplete="off">
                    </div>

                    <div class="col-md-12 pt-4 pb-2">
                        <h4>Other</h4>
                    </div>

                    <div class="col-md-4">
                        <input type="checkbox" name="new_position" value="Yes">
                        <label>New Position</label>
                    </div>
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="checkbox" name="replacement" value="Yes">
                                <label>Replacement</label>
                            </div>
                            <div class="col-md-6">
                                <label>Name of previous employee:</label>
                                <input name="previous_employee" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <input type="checkbox" name="confidential_position" value="Yes">
                        <label>Confidential Position</label>
                    </div>
                    <div class="col-md-8">
                    </div>
                    <hr>
                    <div class="form-padding col-md-3">
                        <h5>Select Job Title:</h5>
                    </div>
                    <div class="form-padding col-md-9">
                        <select name="job_title" class="form-control">
                            <option value="">Please Select...</option>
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
                    <div class="form-padding col-md-3">
                        <h5>Enter Pay Range:</h5>
                    </div>
                    <div class="form-padding col-md-9">
                        <input class="form-control" name="pay_range" required="required">
                    </div>
                    <div class="form-padding col-md-3">
                        <h5>Enter Direct Supervisor:</h5>
                    </div>
                    <div class="form-padding col-md-9">
                        <input class="form-control" name="direct_supervisor" required="required">
                    </div>
                    <div class="form-padding col-md-3">
                        <h5>Enter Desired Start Date:</h5>
                    </div>
                    <div class="form-padding col-md-9">
                        <input class="form-control" name="start_date" id="start_date" required="required">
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
                        <select type="text" name="job_description" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="supervisory_position">Is this a supervisory position?</label>
                        <select type="text" name="supervisory_position" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="post_salary_range">Should HR post salary range on external job boards?</label>
                        <select type="text" name="post_salary_range" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="hr_salary_range">If yes, what is the salary range?</label>
                        <input type="text" name="hr_salary_range" class="form-control"
                               autocomplete="off">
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
                                <input type="checkbox" name="internal_job_posting" value="Yes">
                                <label>Internal Job Posting</label>
                            </div>
                            <div class="col-md-4">
                                <input type="checkbox" name="external_job_posting" value="Yes">
                                <label>External Job Posting</label>
                            </div>
                            <div class="col-md-4">
                                <input type="checkbox" name="internal_and_external_job_posting" value="Yes">
                                <label>Internal and External Job Posting</label>
                            </div>

                            <div class="col-md-12 pt-2">
                                <h5>Internal Job Posting</h5>
                            </div>
                            <div class="col-md-1">
                                <input type="checkbox" name="internal_yes" value="Yes">
                            </div>
                            <div class="col-md-11">
                                <p>I, _______________________ (hiring manager name), understand and agree that this position
                                    will be posted internally to current employees and that internal applications will be
                                    accepted for this position. Furthermore, I understand and agree that akk supervisors
                                    will be notified and asked to recommend qualified employees within their departments
                                    for this position.</p>
                            </div>
                            <div class="col-md-1">
                                <input type="checkbox" name="internal_no" value="Yes">
                            </div>
                            <div class="col-md-11">
                                <p>I, _______________________ (hiring manager name), request that this position NOT be posted
                                internally, that internal applications NOT be accepted, and that supervisors NOT be notified
                                    and asked to recommend qualified employees within their departments for this position
                                    for the following reasons:</p>
                                <textarea name="not_posted_internally_reason" class="form-control" placeholder="Please list reasons here."></textarea>
                            </div>
                            <div class="col-md-12 pt-2">
                                <h5>External Job Posting</h5>
                            </div>
                            <div class="col-md-1">
                                <input type="checkbox" name="external_yes" value="Yes">
                            </div>
                            <div class="col-md-11">
                                <p>I, _______________________ (hiring manager name), request the HR department utilize external recruiting methods to source resumes for candidates and have the resumes submitted to the following for review:</p>
                                <input class="form-control" name="resume_review" placeholder="Email address to send resumes">
                            </div>
                            <div class="col-md-3 p-2">
                                <button type="submit" class="btn btn-success btn-block col-12"><i class="fa fa-check"></i> Submit Request</button>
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

