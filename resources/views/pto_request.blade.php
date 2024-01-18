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
            <h2>PTO Request</h2>
        </div>
        <form action="/process_pto" method="POST">
            @csrf
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-4">
                        <label for="type_of_pto">Type of PTO:</label>
                        <select type="text" name="type_of_pto" class="form-control" required="required" autocomplete="off">
                            <option value="">Please Select...</option>
                            <option value="PTO">PTO</option>
                            <option value="Floating Holiday">Floating Holiday</option>
                            <option value="Pay in lieu">Pay in lieu</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="employee_number">Requestor Email:</label>
                        <input type="text" name="requestor_email" class="form-control" required="required" autocomplete="off">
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
                        <label for="start_date">Number of days requested:</label>
                        <input type="text" name="number_of_days" i class="form-control" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="start_date">Start Date</label>
                        <input type="text" name="start_date" id="start_date" class="form-control datepicker" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date">End Date</label>
                        <input type="text" name="end_date" id="end_date" class="form-control datepicker" required="required" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <label for="what_check_date">Check date:</label>
                        <input type="text" name="what_check_date" id="what_check_date" class="form-control datepicker" required="required" autocomplete="off">
                    </div>
                    <div class="offset-md-4 col-md-4 pt-4">
                        <button class="btn btn-primary btn-block" type="submit"><i class="fa fa-check"></i> Submit Request</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <script>
        $('#what_check_date').datepicker({
            uiLibrary: 'bootstrap5'
        });
        $('#start_date').datepicker({
            uiLibrary: 'bootstrap5'
        });
        $('#end_date').datepicker({
            uiLibrary: 'bootstrap5'
        });
    </script>
@endsection
