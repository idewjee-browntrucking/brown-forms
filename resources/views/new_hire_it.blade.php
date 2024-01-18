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
            <h2>New Hire - IT Request </h2>
            <hr>
        </div>
        <form action="/{{ $user_id }}/send_it_request/{{ $application->EMPHIRE_EntryID }}" method="POST">
            @csrf
            <div class="col-md-12 pb-4">
                <div class="col-md-12 text-center">
                    <h3>New Hire Information </h3>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <h5>Applicant First Name:</h5>
                    </div>
                    <div class="col-md-9">
                        <input type="text" name="first_name" class="form-control" required="required"
                               value="{{ $application->EMPHIRE_AppFirstName }}"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Applicant Middle Name:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="middle_name" class="form-control"
                               value="{{ $application->EMPHIRE_AppMiddleName }}"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Applicant Last Name:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="last_name" class="form-control" required="required"
                               value="{{ $application->EMPHIRE_AppLastName }}"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Division:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="division" class="form-control" required="required"
                                autocomplete="off">
                            <option
                                value="{{ $application->EMPHIRE_Division }}">{{ $application->EMPHIRE_Division }}</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Select Job Title:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="job_title" class="form-control" required="required"
                                autocomplete="off">
                            <option value="{{ $application->EMPHIRE_Title }}">{{ $application->EMPHIRE_Title }}</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Select Location\Department:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="location" class="form-control" required="required"
                                autocomplete="off">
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
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Hire Date:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="hire_date" id="hire_date" class="form-control" required="required"
                               value="{{ $application->EMPHIRE_HireDate }}"
                               autocomplete="off">
                    </div>

                    <div class="col-md-12 text-center">
                        <h3>IT Related Requirements </h3>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Provide Desk Phone:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="desk_phone" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Select Desk Phone Group:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="desk_phone_group" class="form-control"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                        </select>
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Provide Cell Phone:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="cell_phone" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>If yes, what type:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="cell_phone_type" class="form-control"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Provide Desktop:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="desktop" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Provide Laptop:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="laptop" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Provide 2 Monitors:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="two_monitors" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Provide 3 Monitors:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="three_monitors" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Email Groups A:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="email_group_a" class="form-control"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Email Groups B:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="email_group_b" class="form-control"
                               autocomplete="off">
                    </div>
                    <div class="col-md-12 text-center pt-3">
                        <h3>Software Requirements </h3>
                    </div>

                    <div class="col-md-3 pt-2">
                        <h5>Truckmate - TMS:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="truckmate" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Truckmate Access Like:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <input type="text" name="truckmate_access" class="form-control"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>TMT - Fleet:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="tmt_fleet" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Accuplus - WMS:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="accuplus_wms" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Cadence - WMS:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="cadence_wms" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>ALJEX - Brokerage:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="aljex" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Great Plains - Accounting:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="great_plains" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>Paperwise - Documents:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <select type="text" name="paperwise" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-3 pt-2">
                        <h5>General Software Requests:</h5>
                    </div>
                    <div class="col-md-9 pt-2">
                        <textarea name="other_software" class="form-control"
                                  autocomplete="off"></textarea>
                    </div>


                    <div class="d-flex justify-content-center text-center">
                        <div class="col-md-3 p-2">
                            <button type="submit" class="btn btn-success btn-block col-12"><i class="fa fa-check"></i> Submit to
                                IT</button>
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

