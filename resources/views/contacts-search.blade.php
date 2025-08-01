@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-user'></i>
                        </span> Contacts
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="/contacts">clients</a></li>
                        <li class="breadcrumb-item active">Search</li>
                    </ul>
                </div>

            </div>
            <div class="card mt-4">
                <div class="card-header">
                    <div class="col ">
                        <h5 class="page-title m-0 position-relative">
                            <form action="" id="advancedForm" method="post">
                            <b>Filter options</b><small>(Tick the field you would like to show in the search
                                list(Max:5))</small> <span
                                class="position-absolute top-0 end-0 bottom-0"><button type="submit" id="filterbtn"
                                    class="btn btn-primary btn-sm">search</button></span>
                                    @csrf
                        </h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="form-group">


                                <input type="checkbox" name="checkbox[]" id="branchCheckbox" class="checkbox" checked>
                                <label for="">Branch</label>
                                <select name="branch" id="branchInput" class="form-control">
                                    <option value="">All</option>
                                    @foreach ($branch as $branchleadsearch)
                                        <option value="{{ $branchleadsearch->name }}">
                                            {{ $branchleadsearch->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">


                                <input type="checkbox" name="checkbox" id="marketingCheckbox" class="checkbox">
                                <label for="">Marketing Manger</label>
                                <select name="marketing" id="marketingInput" class="form-control">
                                    <option value="all">All</option>
                                    @foreach ($users as $usersleadsearch)
                                        <option value="{{ $usersleadsearch->userName }}">
                                            {{ $usersleadsearch->userName }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">


                                <input type="checkbox" name="checkbox[]" id="addedCheckbox" class="checkbox" checked>
                                <label for="">Added By</label>
                                <select name="added" id="addedInput" class="form-control">
                                    <option value="">All</option>
                                    @foreach ($user as $userleadsearch)
                                        <option value="{{ $userleadsearch->userName }}">
                                            {{ $userleadsearch->userName }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>


                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="form-group">


                                <input type="checkbox" name="checkbox[]" id="countryCheckbox" class="checkbox" checked>
                                <label for="">Country</label>
                                <select name="country" id="countryInput" class="form-control">
                                    <option value="">All</option>
                                    @foreach ($country as $countryleadsearch)
                                        <option value="{{ $countryleadsearch->name }}">
                                            {{ $countryleadsearch->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">


                                <input type="checkbox" name="checkbox[]" id="categoryCheckbox" class="checkbox">
                                <label for="">Category</label>
                                <select name="category" id="categoryInput" class="form-control">
                                    <option value="">All</option>
                                    @foreach ($category as $categoryleadsearch)
                                        <option value="{{ $categoryleadsearch->title }}">
                                            {{ $categoryleadsearch->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">


                                <input type="checkbox" name="checkbox[]" id="stageCheckbox" class="checkbox">
                                <label for="">Stage</label>
                                <select name="stage" id="stageInput" class="form-control">
                                    <option value="all">All</option>
                                    <option value="0">New Lead</option>
                                    <option value="2">Follow UP</option>
                                    <option value="3">Client</option>
                                    <option value="4">Closed</option>
                                   <option value="unassigned">Unassigned</option>
                                </select>
                            </div>
                        </div>


                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="form-group">


                                <input type="checkbox" name="checkbox[]" id="assignedCheckbox" class="checkbox">
                                <label for="">Assigned To</label>
                                <select name="assigned" id="assignedInput" class="form-control">
                                    <option value="">All</option>
                                    @foreach ($user as $userassignedleadsearch)
                                        <option value="{{ $userassignedleadsearch->userName }}">
                                            {{ $userassignedleadsearch->userName }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">


                                <input type="checkbox" name="checkbox[]" id="referredbyCheckbox" class="checkbox" checked>
                                <label for="">Referred By</label>
                                <input type="text" name="referred" id="referredbyInput" class="form-control" placeholder="Referred By">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">


                                <input type="checkbox" name="checkbox[]" id="addeddateCheckbox" class="checkbox" checked>
                                <label for="">Added Date</label>
                                <input type="text" name="addedDate" id="addeddateInput" class="daterange form-control">
                            </div>
                        </div>


                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <input type="checkbox" name="checkbox[]" id="converteddateCheckbox" class="checkbox">
                                <label for="">Converted Date</label>
                                <input type="text"name="convertedDate" id="converteddateInput" class="daterange form-control">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <input type="checkbox" name="checkbox[]" id="followupCheckbox" class="checkbox">
                                <label for="">FollowUp Date</label>
                                <input type="text" name="followupDate" id="followupInput" class="daterange form-control">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <input type="checkbox" name="checkbox[]" id="visaCheckbox" class="checkbox">
                                <label for="">Visa Expiry Date</label>
                                <input type="text" name="visa" id="visaInput" class="daterange form-control">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <input type="checkbox" name="checkbox[]" id="agentCheckbox" class="checkbox" >
                            <label for="">Only Show the Client who doesn't have agent application</label>
                        </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Filtered Client</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive" id="advancedTable">
                        <div class="bg-warning pt-4 pb-4 ps-4 pe-4 rounded">

                            <h5 class="text-white"><b>No Filtered Records!</b></h5>
                            <p class="text-white">You can search for the application by providing the details in the form.</p>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    </div>
    <script>
      if($('#branchCheckbox').is(':checked') == true){
                $('#branchInput').prop('disabled',false)
                     $('#branchCheckbox').val('branch');

                }
                else{
                    $('#branchInput').prop('disabled',true);
                    $('#branchCheckbox').val('');
                }
            if($('#marketingCheckbox').is(':checked') == true){
                $('#marketingInput').prop('disabled',false)
                     $('#marketingCheckbox').val('marketing');

                }
                else{
                    $('#marketingInput').prop('disabled',true)
                    $('#marketingCheckbox').val('');
                }
            if($('#addedCheckbox').is(':checked') == true){
                $('#addedInput').prop('disabled',false)
                     $('#addedCheckbox').val('added');

                }
                else{
                    $('#addedInput').prop('disabled',true);
                    $('#addedCheckbox').val('');
                }
            if($('#countryCheckbox').is(':checked') == true){
                $('#countryInput').prop('disabled',false)
                     $('#countryCheckbox').val('country');

                }
                else{
                    $('#countryInput').prop('disabled',true);
                    $('#countryCheckbox').val('');
                }
            if($('#categoryCheckbox').is(':checked') == true){
                $('#categoryInput').prop('disabled',false)
                     $('#categoryCheckbox').val('category');

                }
                else{
                    $('#categoryInput').prop('disabled',true);
                    $('#categoryCheckbox').val('');
                }
            if($('#stageCheckbox').is(':checked') == true){
                $('#stageInput').prop('disabled',false)
                     $('#stageCheckbox').val('stage');

                }
                else{
                    $('#stageInput').prop('disabled',true);
                    $('#stageCheckbox').val('');
                }
            if($('#assignedCheckbox').is(':checked') == true){
                $('#assignedInput').prop('disabled',false)
                     $('#assignedCheckbox').val('assigned');

                }
                else{
                    $('#assignedInput').prop('disabled',true);
                    $('#assignedCheckbox').val('');
                }
            if($('#referredbyCheckbox').is(':checked') == true){
                $('#referredbyInput').prop('disabled',false)
                     $('#referredbyCheckbox').val('referred');

                }
                else{
                    $('#referredbyInput').prop('disabled',true);
                    $('#referredbyCheckbox').val('');
                }
            if($('#addeddateCheckbox').is(':checked') == true){
                $('#addeddateInput').prop('disabled',false)
                     $('#addeddateCheckbox').val('addeddate');

                }
                else{
                    $('#addeddateInput').prop('disabled',true);
                    $('#addeddateCheckbox').val('');

                }
            if($('#converteddateCheckbox').is(':checked') == true){
                $('#converteddateInput').prop('disabled',false)
                     $('#converteddateCheckbox').val('converted');

                }
                else{
                    $('#converteddateInput').prop('disabled',true);
                    $('#converteddateCheckbox').val('');

                }
            if($('#followupCheckbox').is(':checked') == true){
                $('#followupInput').prop('disabled',false)
                     $('#followupCheckbox').val('followup');

                }
                else{
                    $('#followupInput').prop('disabled',true)
                    $('#followupCheckbox').val('');

                }
            if($('#visaCheckbox').is(':checked') == true){
                $('#visaInput').prop('disabled',false)
                     $('#visaCheckbox').val('visa');

                }
                else{
                    $('#visaInput').prop('disabled',true)
                    $('#visaCheckbox').val('');

                }
            if($('#agentCheckbox').is(':checked') == true){

                     $('#agentCheckbox').val('noAgent');

                }
                else{

                    $('#agentCheckbox').val('');

                }

            $('#marketingCheckbox').change(function(){

                let checked = false;
                if($(this).is(':checked') == true){
                     checked = false;
                     $(this).val('marketing');

                }
                else{
                    checked = true;
                    $(this).val('');
                }
                $('#marketingInput').prop('disabled',checked)

            });
            $('#branchCheckbox').change(function(){

                let checked = false;
                if($(this).is(':checked') == true){
                     checked = false;
                     $(this).val('branch');

                }
                else{
                     checked = true;
                     $(this).val('');
                }
                $('#branchInput').prop('disabled',checked)

            });
            $('#addedCheckbox').change(function(){

                let checked = false;
                if($(this).is(':checked') == true){
                     checked = false;
                     $(this).val('added');

                }
                else{
                     checked = true;
                     $(this).val('');

                }
                $('#addedInput').prop('disabled',checked)

            });
            $('#countryCheckbox').change(function(){

                let checked = false;
                if($(this).is(':checked') == true){
                     checked = false;
                     $(this).val('country');

                }
                else{
                     checked = true;
                     $(this).val('');
                }
                $('#countryInput').prop('disabled',checked)

            });
            $('#categoryCheckbox').change(function(){

                let checked = false;
                if($(this).is(':checked') == true){
                     checked = false;
                     $(this).val('category');

                }
                else{
                     checked = true;
                     $(this).val('');
                }
                $('#categoryInput').prop('disabled',checked)

            });
            $('#stageCheckbox').change(function(){

                let checked = false;
                if($(this).is(':checked') == true){
                     checked = false;
                     $(this).val('stage');

                }
                else{
                     checked = true;
                     $(this).val('');
                }
                $('#stageInput').prop('disabled',checked)

            });
            $('#assignedCheckbox').change(function(){

                let checked = false;
                if($(this).is(':checked') == true){
                     checked = false;
                     $(this).val('assigned');

                }
                else{
                     checked = true;
                     $(this).val('');
                }
                $('#assignedInput').prop('disabled',checked)

            });
            $('#referredbyCheckbox').change(function(){

                let checked = false;
                if($(this).is(':checked') == true){
                     checked = false;
                     $(this).val('referred');

                }
                else{
                     checked = true;
                     $(this).val('');
                }
                $('#referredbyInput').prop('disabled',checked)

            });
            $('#addeddateCheckbox').change(function(){

                let checked = false;
                if($(this).is(':checked') == true){
                     checked = false;
                     $(this).val('addeddate');

                }
                else{
                     checked = true;
                     $(this).val('');
                }
                $('#addeddateInput').prop('disabled',checked)

            });
            $('#converteddateCheckbox').change(function(){

                let checked = false;
                if($(this).is(':checked') == true){
                     checked = false;
                     $(this).val('converteddate');

                }
                else{
                     checked = true;
                     $(this).val('');
                }
                $('#converteddateInput').prop('disabled',checked)

            });
            $('#followupCheckbox').change(function(){

                let checked = false;
                if($(this).is(':checked') == true){
                     checked = false;
                     $(this).val('followup');

                }
                else{
                     checked = true;
                     $(this).val('');
                }
                $('#followupInput').prop('disabled',checked)

            });
            $('#visaCheckbox').change(function(){

                let checked = false;
                if($(this).is(':checked') == true){
                     checked = false;
                     $(this).val('visa');


                }
                else{
                     checked = true;
                     $(this).val('');
                }
                $('#visaInput').prop('disabled',checked)

            });
            $('#agentCheckbox').change(function(){

                let checked = false;
                if($(this).is(':checked') == true){
                     $(this).val('noAgent');


                }
                else{

                     $(this).val('');
                }


            });
            //for sending ajax request for advance search

            $('#advancedForm').submit(function(e){
                e.preventDefault();
                $.ajax({
                    type:"POST",
                    url:"/lead/advanceSearch",
                    data:$(this).serialize(),
                    success: function(result){
                        console.log(result);
                        const top = `<table class="table table-striped table-nowrap custom-table mb-0"id="datatableAdvanced" CELLSPACING="0">
                                                    <thead>
                                                        <tr>
                                                            <th>client Id</th>
                                                            <th>Client Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>country</th>
                                                            <th>category</th>
                                                            <th>Branch office</th>
                                                            <th>Assigned To</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>`;

                         const bottom =`</tbody>
                                    </table>`;
                         let main = "";
                        result.lead.map((response)=>{
                           main += `<tr><td>`+response.id+`</td><td>`+response.firstName+` `+response.middleName+` `+response.lastName+`</td><td>`+response.phoneNumber+`</td><td>`+response.emailAddress+`</td>
                            <td>`+response.country+`</td><td>`+response.category+`</td><td>`+response.branch+`</td><td>`+response.assignedTo+`</td></tr>`;

                        });
                        $('#advancedTable').html(top+main+bottom);
                        $('#datatableAdvanced').DataTable({
                dom: 'lfrtip',
                "bDestroy": true,

            });


                    }
                });
            });
            $('.leadsId').click(function() {
                $('#leadid').val($(this).val());
            })
    </script>
@endsection
