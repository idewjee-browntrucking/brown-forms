@extends('layouts.app')
@section('content')

    <div class="container">
        <div class="col-12 text-center">
            <img src="/images/BAviationlogo.png" style="max-width:19%">
            <img src="/images/BFleetlogo.png" style="max-width:19%">
            <img src="/images/BIntegratedlogo.png" style="max-width:19%">
            <img src="/images/BLogisticslogo.png" style="max-width:19%">
            <img src="/images/BTrucklogo.png" style="max-width:19%">
            <img src="/images/BWestlogo.png" style="max-width:19%">
        </div>
        <div class="col-md-12 text-center">
            <h2>Separation Request</h2>
        </div>
        <form action="/process_non_cvo_separation_request" method="POST">
            @csrf
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-4">
                        <label for="employee_name">Employee name:</label>
                        <input type="text" name="employee_name" class="form-control" required="required"
                               autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="employee_number">Employee number:</label>
                        <input type="text" name="employee_number" class="form-control" required="required"
                               autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="division_location">Division and Location:</label>
                        <select type="text" name="division_location" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            @foreach ($locations as $location)
                                <option
                                    value="{{ $location->EMP_SeparationLocation }}">{{ $location->EMP_SeparationLocation }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="effective_date">Effective Date:</label>
                        <input type="text" id="effective_date" name="effective_date" class="form-control"
                               required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="recent_hire_date">Recent Hire Date:</label>
                        <input type="text" id="recent_hire_date" name="recent_hire_date" class="form-control"
                               required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="manager_name">Manager's Name:</label>
                        <input type="text" name="manager_name" class="form-control" required="required"
                               autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="reason_for_separation">Reason for Separation:</label>
                        <select type="text" name="reason_for_separation" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            @foreach ($reasons as $reason)
                                <option
                                    value="{{ $reason->EMP_ReasonToSeparate }}">{{ $reason->EMP_ReasonToSeparate }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="credit_card_returned">Credit card returned:</label>
                        <select type="text" name="credit_card_returned" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                            <option value="N/A">N/A</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="laptop_returned">Laptop returned:</label>
                        <select type="text" name="laptop_returned" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                            <option value="N/A">N/A</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="cell_phone_returned">Cell phone returned:</label>
                        <select type="text" name="cell_phone_returned" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                            <option value="N/A">N/A</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="badges_keys_returned">Badges/Keys returned:</label>
                        <select type="text" name="badges_keys_returned" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                            <option value="N/A">N/A</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="severance">Severance:</label>
                        <select type="text" name="severance" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                            <option value="N/A">N/A</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="auto_allowance">Auto Allowance:</label>
                        <select type="text" name="auto_allowance" class="form-control" required="required"
                                autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                            <option value="N/A">N/A</option>
                        </select>
                    </div>
                    <div class="offset-md-4 col-md-4 pt-4">
                        <button class="btn btn-primary btn-block" type="submit"><i class="fa fa-check"></i> Submit
                            Request
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <script>
        $('#effective_date').datepicker({
            uiLibrary: 'bootstrap4'
        });
        $('#recent_hire_date').datepicker({
            uiLibrary: 'bootstrap4'
        });
    </script>
@endsection
