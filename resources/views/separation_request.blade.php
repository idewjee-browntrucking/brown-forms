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
        <div class="col-md-12 text-center">
            <h2>Separation Request</h2>
        </div>
        <form action="/process_separation_request" method="POST">
            @csrf
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-4">
                        <label for="managers_name">Manager’s name:</label>
                        <input type="text" name="managers_name" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="employee_number">Employee number:</label>
                        <input type="text" name="employee_number" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="employee_name">Employee name:</label>
                        <input type="text" name="employee_name" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="last_day_worked">Last day worked:</label>
                        <input type="text" id="datepicker" name="last_day_worked" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="owner_or_company">Is the CVO an owner operator or Company Driver:</label>
                        <select type="text" name="owner_or_company" class="form-control" required="required" autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Owner Operator">Owner Operator</option>
                            <option value="Company Driver">Company Driver</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="unit_number">The unit number (if an owner operator):</label>
                        <input type="text" id="datepicker" name="unit_number" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="equipment_type">Equipment type:</label>
                        <select type="text" name="equipment_type" class="form-control" required="required" autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Van">Van</option>
                            <option value="Tanker">Tanker</option>
                            <option value="Flatbed">Flatbed</option>
                            <option value="Refer">Refer</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="satellite_removed">Satellite removed:</label>
                        <select type="text" name="satellite_removed" class="form-control" required="required" autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                            <option value="N/A">N/A</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="tag_removed">Tag removed:</label>
                        <select type="text" name="tag_removed" class="form-control" required="required" autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                            <option value="N/A">N/A</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="fuel_card_returned">Fuel card returned:</label>
                        <select type="text" name="fuel_card_returned" class="form-control" required="required" autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                            <option value="N/A">N/A</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="separation_date">Separation Date:</label>
                        <input type="text" id="separation_date" name="separation_date" class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="reason_for_separation">Reason for separation:</label>
                        <select type="text" name="reason_for_separation" class="form-control" required="required" autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Attendance">Attendance</option>
                            <option value="Conduct">Conduct</option>
                            <option value="Death">Death</option>
                            <option value="Failed to return from LOA">Failed to return from LOA</option>
                            <option value="Job Abandonment">Job Abandonment</option>
                            <option value="Performance">Performance</option>
                            <option value="Resignation">Resignation</option>
                            <option value="Retirement">Retirement</option>
                            <option value="Reduction in staff">Reduction in staff</option>
                            <option value="Return to school">Return to school</option>
                            <option value="Safety violation">Safety violation</option>
                            <option value="Transferred">Transferred</option>
                            <option value="Work Comp">Work Comp</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label for="additional_separation_details">Additional Separation Details:</label>
                        <textarea class="form-control" required="required" autocomplete="off" name="additional_separation_details"></textarea>
                    </div>
                    <div class="offset-md-4 col-md-4 pt-4">
                        <button class="btn btn-primary btn-block" type="submit"><i class="fa fa-check"></i> Submit Request</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <script>
        $('#datepicker').datepicker({
            uiLibrary: 'bootstrap4'
        });
        $('#separation_date').datepicker({
            uiLibrary: 'bootstrap4'
        });
    </script>
@endsection
