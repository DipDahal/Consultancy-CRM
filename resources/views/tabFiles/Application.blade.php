<div class="row">
    <div class="col-md-12">
        <div class="card mb-0">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title position-relative">Manage Application <br> <span
                            class="position-absolute top-0 end-0 "> <button
                                class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                id="add-accounts" data-bs-toggle="modal" data-bs-target="#addApplication">Add
                                Application</button></span></h5>

                    <div class="table-responsive">
                        <table class="table table-striped table-nowrap custom-table mb-0 customDatatable">
                            <thead>
                                <th></th>
                                <th>Application ID</th>
                                <th>Institute Name</th>
                                <th>Course Name</th>
                                <th>Start Date</th>
                                <th>Finish Date</th>
                                <th>Student Id</th>
                                <th>Total Tuition Fee</th>
                                <th>Status</th>
                                <th>Branch Office</th>
                                <th>Added By</th>
                                <th>Assigned To</th>
                                <th>Actions</th>
                            </thead>
                            <tbody>
                                @foreach ($applicationClient as $applicationClient)
                                    <tr>
                                        <td></td>
                                        <td>{{ $applicationClient->id }}</td>
                                        <td>{{ $applicationClient->name }}</td>
                                        <td>{{ $applicationClient->course }}</td>
                                        <td>{{ $applicationClient->intake }}</td>
                                        <td>{{ $applicationClient->finishDate }}</td>
                                        <td>{{ $applicationClient->studentId }}</td>
                                        <td>${{ $applicationClient->tutionFee }}</td>
                                        <td>
                                            @if ($applicationClient->stage === 0)
                                                To be applied
                                            @elseif ($applicationClient->stage === 1)
                                                Offer letter processing
                                            @elseif ($applicationClient->stage === 2)
                                                offer letter issued
                                            @elseif ($applicationClient->stage === 3)
                                                Coe processing
                                            @elseif ($applicationClient->stage === 4)
                                                Coe issued
                                            @elseif ($applicationClient->stage === 5)
                                                Enrolled
                                            @elseif ($applicationClient->stage === 6)
                                                Completed
                                            @elseif ($applicationClient->stage === 7)
                                                Closed
                                            @endif
                                        </td>
                                        <td>{{ $applicationClient->branch }}</td>
                                        <td>{{ $applicationClient->added }}</td>
                                        <td>
                                            @if ($applicationClient->assignUser === null)
                                                <button class="btn btn-success btn-sm assign" style="font-size: 12px;"
                                                    data-bs-toggle="modal" data-bs-target="#assignUser"
                                                    value="{{ $applicationClient->id }}">Assign
                                                    User</button>
                                            @else
                                                <button class="btn btn-primary btn-sm assignEdit"
                                                    style="font-size: 12px;" value="{{ $applicationClient->id }}"
                                                    data-bs-toggle="modal" data-bs-target="#edituser"><i
                                                        class='bx bxs-edit' style="font-size: 16px;"></i>
                                                    {{ ' ' . $applicationClient->assignUser }}</button>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="dropdown dropdown-action">
                                                <a href=""
                                                    class="action-icon dropdown-toggle"
                                                    data-bs-toggle="dropdown"
                                                    aria-expanded="false"><i
                                                        class='bx bx-dots-vertical-rounded'></i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                            @if ($applicationClient->stage === 0)
                                                <button class="dropdown-item applyoffer"
                                                    value="{{ $applicationClient->id }}">Apply Offer</button>
                                                <button class="dropdown-item convertClosed"
                                                    value="{{ $applicationClient->id }}">convert to closed</button>
                                                <button class="dropdown-item editapplication"
                                                    data-bs-target="#editApplication" data-bs-toggle="modal"
                                                    value="{{ $applicationClient->id }}">Edit</button>
                                            @elseif ($applicationClient->stage === 1)
                                                <button class="dropdown-item offerIssued"
                                                    value="{{ $applicationClient->id }}">offer letter Issued</button>
                                                <button class="dropdown-item new"
                                                    value="{{ $applicationClient->id }}">Revert Status</button>
                                                <button class="dropdown-item convertClosed"
                                                    value="{{ $applicationClient->id }}">convert to closed</button>
                                                <button class="dropdown-item editapplication"
                                                    data-bs-target="#editApplication" data-bs-toggle="modal"
                                                    value="{{ $applicationClient->id }}">Edit</button>
                                            @elseif ($applicationClient->stage === 2)
                                                <button class="dropdown-item COEprocessing"
                                                    value="{{ $applicationClient->id }}">COE Processing</button>
                                                <button class="dropdown-item applyoffer"
                                                    value="{{ $applicationClient->id }}">Revert Status</button>
                                                <button class="dropdown-item convertClosed"
                                                    value="{{ $applicationClient->id }}">convert to closed</button>
                                                <button class="dropdown-item editapplication"
                                                    data-bs-target="#editApplication" data-bs-toggle="modal"
                                                    value="{{ $applicationClient->id }}">Edit</button>
                                            @elseif ($applicationClient->stage === 3)
                                                <button class="dropdown-item coeIssued"
                                                    value="{{ $applicationClient->id }}">COE Issued</button>
                                                <button class="dropdown-item offerIssued"
                                                    value="{{ $applicationClient->id }}">Revert Status</button>
                                                <button class="dropdown-item convertClosed"
                                                    value="{{ $applicationClient->id }}">convert to closed</button>
                                                <button class="dropdown-item editapplication"
                                                    data-bs-target="#editApplication" data-bs-toggle="modal"
                                                    value="{{ $applicationClient->id }}">Edit</button>
                                            @elseif ($applicationClient->stage === 4)
                                                <button class="dropdown-item enrolled"
                                                    value="{{ $applicationClient->id }}">Enrolled</button>
                                                <button class="dropdown-item COEprocessing"
                                                    value="{{ $applicationClient->id }}">Revert Status</button>
                                                <button class="dropdown-item convertClosed"
                                                    value="{{ $applicationClient->id }}">convert to closed</button>
                                                <button class="dropdown-item editapplication"
                                                    data-bs-target="#editApplication" data-bs-toggle="modal"
                                                    value="{{ $applicationClient->id }}">Edit</button>
                                            @elseif ($applicationClient->stage === 5)
                                                <button class="dropdown-item Completed"
                                                    value="{{ $applicationClient->id }}">Completed</button>
                                                <button class="dropdown-item coeIssued"
                                                    value="{{ $applicationClient->id }}">Revert Status</button>
                                                <button class="dropdown-item convertClosed"
                                                    value="{{ $applicationClient->id }}">convert to closed</button>
                                                <button class="dropdown-item editapplication"
                                                    data-bs-target="#editApplication" data-bs-toggle="modal"
                                                    value="{{ $applicationClient->id }}">Edit</button>
                                            @elseif ($applicationClient->stage === 6)
                                                <button class="dropdown-item enrolled"
                                                    value="{{ $applicationClient->id }}">Revert Status</button>
                                                <button class="dropdown-item convertClosed"
                                                    value="{{ $applicationClient->id }}">convert to closed</button>
                                                <button class="dropdown-item editapplication"
                                                    data-bs-target="#editApplication" data-bs-toggle="modal"
                                                    value="{{ $applicationClient->id }}">Edit</button>
                                            @elseif ($applicationClient->stage === 7)
                                                <button class="dropdown-item new"
                                                    value="{{ $applicationClient->id }}">To Be Applied</button>
                                                <button class="dropdown-item convertClosed"
                                                    value="{{ $applicationClient->id }}">convert to closed</button>
                                                <button class="dropdown-item editapplication"
                                                    data-bs-target="#editApplication" data-bs-toggle="modal"
                                                    value="{{ $applicationClient->id }}">Edit</button>
                                            @endif
                                                </div>
                                            </div>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<div class="modal right fade" id="addApplication" tabindex="-1" role="dialog" aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center">Add Application</h4>
                <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">

                        <form method="POST" action="/application">
                            @csrf

                            <h4>Application</h4>
                            <input type="hidden" name="clientId" value="{{ $userId }}">

                            <div class="form-group row">
                                <div class="col">
                                    <label for="" class="form-control-label">Institute<span
                                            class="text-danger">*</span></label>
                                    <select class="form-control AddInstitute" name="institute"
                                        style="width: 100%">
                                        <option value="">Select Institute</option>
                                        @foreach ($institute as $addinstitute)
                                            <option value="{{ $addinstitute->id }}">{{ $addinstitute->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                </div>
                                <div class="col">
                                    <label for="" class="form-control-label">Course<span
                                            class="text-danger">*</span></label>
                                    <select class="form-control course" name="course">

                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">

                                <div class="col">
                                    <label for="" class="form-control-label">Intake<span
                                            class="text-danger">*</span></label>
                                    <select class="form-control  intake" name="intake"
                                        style="width: 100%">

                                    </select>
                                </div>
                                <div class="col">
                                    <label for="" class="form-control-label">Location<span
                                            class="text-danger">*</span></label>
                                    <select class="form-control location" name="location">

                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">

                                <div class="col">
                                    <label for="" class="form-control-label">Finish Date</label>
                                    <input type="date" name="finishDate" id="" class="form-control">
                                </div>
                                <div class="col">
                                    <label for="" class="form-control-label">Tution Fee</label>
                                    <input type="text" class="form-control" name="tutionFee"
                                        placeholder="Tution Fee" value="0">
                                </div>
                            </div>
                            <div class="form-group row">

                                <div class="col">
                                    <label for="" class="form-control-label">Student Id</label>
                                    <input type="text" name="studentId" id="" class="form-control"
                                        placeholder="Student Id">
                                </div>
                                <div class="col">
                                    <label for="" class="form-control-label">Super Agent</label>
                                    <select class="form-control" name="supAgent">
                                        <option value="">Select</option>
                                        @foreach ($agent as $addsuperAgent)
                                            <option value="{{ $addsuperAgent->id }}">{{ $addsuperAgent->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col">
                                    <label for="" class="form-control-label">Sub Agent</label>
                                    <select class="form-control" name="subAgent">
                                        <option value="">Select</option>
                                        @foreach ($agent as $addsubAgent)
                                            <option value="{{ $addsubAgent->id }}">{{ $addsubAgent->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col">
                                    <label for="" class="form-control-label">Assign User</label>
                                    <select class="form-control" name="assignUser">
                                        <option value="">No Consultant</option>
                                        @foreach ($user as $adduser)
                                            <option value="{{ $adduser->userName }}">{{ $adduser->userName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <h4>Checklist</h4>
                            <div class="col-md-12">
                                <label for="">Checklist</label>
                                <select name="" id="checklistselect" class="form-control">
                                 <option value="">Choose checklist</option>
                                    @foreach ($application_checklist as $application_checklist )
                                    <option value="{{$application_checklist->id}}">{{$application_checklist->type}}</option>
                                    @endforeach
                                </select>
                             </div>
                            <div class="col-md-12 bg-light">
                                <div class="well" id="">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label for="">Document Checklists</label>
                                            <select multiple class="form-control select-lg" id="source"></select>
                                        </div>
                                        <div class="col-md-1 select-arrows">
                                            <p class="lead"><br></p>
                                            <input type="button" class="btn btn-default" id="btnAllRight"
                                                value=">>"><br>
                                            <input type="button" class="btn btn-default" id="btnRight"
                                                value=">"><br>
                                            <input type="button" class="btn btn-default" id="btnLeft"
                                                value="<"><br>
                                            <input type="button" class="btn btn-default" id="btnAllLeft"
                                                value="<<">
                                        </div>
                                        <div class="col-md-5">
                                            <label for=""> Required Documents For The Application</label>
                                            <select name="destination[]" multiple class="form-control select-lg"
                                                id="destination">
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit"
                                    class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                <button type="button" class="btn btn-secondary btn-rounded">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal right fade" id="editApplication" tabindex="-1" role="dialog" aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center"> Application</h4>
                <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">

                        <form method="POST" action="/Updateapplication">
                            @csrf
                            @method('PUT')
                            <h4>Application</h4>
                            <input type="hidden" name="id" id="id">
                            <input type="hidden" name="clientId" value="{{ $userId }}">
                            <div class="form-group row">

                                <div class="col">
                                    <label for="" class="form-control-label">Institute<span
                                            class="text-danger">*</span></label>
                                    <select class="form-control AddInstitute" name="institute"
                                        style="width: 100%" id="institute">
                                        <option value="">Select</option>
                                        @foreach ($institute as $institute)
                                            <option value="{{ $institute->id }}">{{ $institute->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col">
                                    <label for="" class="form-control-label">Course<span
                                            class="text-danger">*</span></label>
                                    <select class="form-control course" name="course" id="course">

                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">

                                <div class="col">
                                    <label for="" class="form-control-label">Intake<span
                                            class="text-danger">*</span></label>
                                    <select class="form-control selectSearchedit intake" name="intake"
                                        id="intake" style="width: 100%">

                                    </select>
                                </div>
                                <div class="col">
                                    <label for="" class="form-control-label">Location<span
                                            class="text-danger">*</span></label>
                                    <select class="form-control location" name="location" id="location">

                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col">
                                    <label for="" class="form-control-label">Finish Date</label>
                                    <input type="date" name="finishDate" id="finishDate" class="form-control">
                                </div>
                                <div class="col">
                                    <label for="" class="form-control-label">Tution Fee</label>
                                    <input type="text" class="form-control" name="tutionFee"
                                        placeholder="Tution Fee" value="0" id="tutionFee">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col">
                                    <label for="" class="form-control-label">Student Id</label>
                                    <input type="text" name="studentId" class="form-control"
                                        placeholder="Student Id" id="studentId">
                                </div>
                                <div class="col">
                                    <label for="" class="form-control-label">Super Agent</label>
                                    <select class="form-control" name="supAgent" id="supAgent">
                                        <option value="">Select</option>
                                        @foreach ($agent as $superAgent)
                                            <option value="{{ $superAgent->id }}">{{ $superAgent->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col">
                                    <label for="" class="form-control-label">Sub Agent</label>
                                    <select class="form-control" name="subAgent" id="subAgent">
                                        <option value="">Select</option>
                                        @foreach ($agent as $subAgent)
                                            <option value="{{ $subAgent->id }}">{{ $subAgent->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col">
                                    <label for="" class="form-control-label">Assign User</label>
                                    <select class="form-control" name="assignUser" id="assignUser">
                                        <option value="">No Consultant</option>
                                        @foreach ($user as $userassigned)
                                            <option value="{{ $userassigned->userName }}">
                                                {{ $userassigned->userName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="text-center py-3">
                                <button type="submit"
                                    class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                <button type="button" class="btn btn-secondary btn-rounded">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="action" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <p id="actionpapp"></p>
            </div>
            <div class="modal-footer">
                <a id="actionbtnapp" class="btn btn-primary">Yes</a>
                <button type="button" id="colseactionapp" class="btn btn-secondary"
                    data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="assignuser" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center">Assign Consultant</h4>
                <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/assignUserApp" method="post">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="appId">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="" class="form-label">Consultant</label>
                        <select name="assignUsers" class="form-control" id="assignUserApplication">
                            @foreach ($user as $user)
                                <option value="{{ $user->userName }}">{{ $user->userName }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>
                <div class="modal-footer">

                    <button type="submit" class="btn btn-primary">Assign</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    // $('.selectSearch').select2({
    //     dropdownParent: $('#addApplication'),

    // });
    // $('#clientSearchedit').select2({
    //     dropdownParent: $('#editApplication'),
    //     minimumInputLength: 3,
    // });
    // $('.selectSearchedit').select2({
    //     dropdownParent: $('#editApplication'),

    // });
    $('.convertClosed').click(function() {
        $("#action").modal('show');
        $('#actionbtnapp').attr('href', "/applicationClosed/" + $(this).val());
        $('#actionpapp').text("Do you really want to Convert To closed.");
    });
    $('.new').click(function() {
        $("#action").modal('show');
        $('#actionbtnapp').attr('href', "/application/applied/" + $(this).val());
        $('#actionpapp').text("Do you really want to Reopen Application.");
    });
    $('.applyoffer').click(function() {
        $("#action").modal('show');
        $('#actionbtnapp').attr('href', "/application/offerprocessing/" + $(this).val());
        $('#actionpapp').text("Do you really want to Convert To offer letter processing.");
    });
    $('.offerIssued').click(function() {
        $("#action").modal('show');
        $('#actionbtnapp').attr('href', "/application/offerissued/" + $(this).val());
        $('#actionpapp').text("Do you really want to Convert To offer letter Issued.");
    });
    $('.COEprocessing').click(function() {
        $("#action").modal('show');
        $('#actionbtnapp').attr('href', "/application/COE/" + $(this).val());
        $('#actionpapp').text("Do you really want to Convert To COE Processing.");
    });
    $('.coeIssued').click(function() {
        $("#action").modal('show');
        $('#actionbtnapp').attr('href', "/application/COEIssued/" + $(this).val());
    });
    $('.enrolled').click(function() {
        $("#action").modal('show');
        $('#actionbtnapp').attr('href', "/application/Enrolled/" + $(this).val());
        $('#actionpapp').text("Do you really want to Convert To Enrolled.");
    });
    $('.Completed').click(function() {
        $("#action").modal('show');
        $('#actionbtnapp').attr('href', "/application/completed/" + $(this).val());
        $('#actionpapp').text("Do you really want to Convert To Completed.");
    });
    $('#btnAllRight').click(function() {
        $('#destination').html($('#source').html());
        $('#source').html('');
    })
    $('#btnAllLeft').click(function() {
        $('#source').html($('#destination').html());
        $('#destination').html('');
    });
    $('#btnRight').click(function() {

        let option = "";
        $('#source').val().map(function(checklist) {
            option += ' <option value="' + checklist + '">' + checklist + '</option>';
            $('#source').find('[value="' + checklist + '"]').remove();
        });
        $('#destination').append(option);
    });
    $('#btnLeft').click(function() {

        let option = "";
        $('#destination').val().map(function(checklist) {
            option += ' <option value="' + checklist + '">' + checklist + '</option>';
            $('#destination').find('[value="' + checklist + '"]').remove();
        });
        $('#source').append(option);
    });
    // ajax for getting data of institue id
    $('.AddInstitute').change(function() {

        $.ajax({
            type: "GET",
            url: "/fetchInstitue/" + $(this).val(),
            success: function(response) {
                let locationHtml = "";
                let Intake = "";
                let Course = "";
                response.location.forEach((location) => {
                    locationHtml += "<option value='" + location.id + "'>" + location
                        .street + "," + location.subrub + "," + location.state +
                        "</option>";
                });
                response.intake.forEach((intake) => {
                    Intake += "<option value='" + intake.intakeDate + "'>" + intake
                        .intakeDate + "</option>";
                });
                response.course.forEach((course) => {
                    Course += "<option value='" + course.courseName + "'>" + course
                        .courseName + "</option>";
                });

                $('.location').html(locationHtml);
                $('.intake').html(Intake);
                $('.course').html(Course);




            }
        })



    });
    //ajax to fetch edit data\
    $('.editapplication').click(function() {
        $.ajax({
            type: "GET",
            url: '/editApplication/' + $(this).val(),
            success: function(response) {
                $.ajax({
                    type: "GET",
                    url: "fetchInstitue/" + response.application.instuteId,
                    success: function(responseInstitute) {
                        let locationHtml = "";
                        let Intake = "";
                        let Course = "";
                        responseInstitute.location.forEach((location) => {
                            locationHtml += "<option value='" + location.id +
                                "'>" + location.street + "," + location.subrub +
                                "," + location.state + "</option>";
                        });
                        responseInstitute.intake.forEach((intake) => {
                            Intake += "<option value='" + intake.intakeDate +
                                "'>" + intake.intakeDate + "</option>";
                        });
                        responseInstitute.course.forEach((course) => {
                            Course += "<option value='" + course.courseName +
                                "'>" + course.courseName + "</option>";
                        });

                        $('.location').html(locationHtml);
                        $('.intake').html(Intake);
                        $('.course').html(Course);

                    }
                });
                $('#assignUser').val(response.application.assignUser);
                $('#studentId').val(response.application.studentId);
                $('#institute').val(response.application.instuteId);
                $("#clientSearchedit").val(response.application.clientId).trigger('change');
                $(".selectSearchedit").val(response.application.instuteId).trigger('change');
                $('#supAgent').val(response.application.superAgent);
                $('#subAgent').val(response.application.subAgent);
                $('#tutionFee').val(response.application.tutionFee);
                $('#finishDate').val(response.application.finishDate);
                $('#intake').val(response.application.intake);
                $('#location').val(response.application.instituteLocation);
                $('#course').val(response.application.course);
                $('#id').val(response.application.id);
            }
        });
    })
    $('.assign').click(function() {
        $('#assignuser').modal('show');
        $('#appId').val($(this).val());
    })
    $('.assignEdit').click(function() {
        $('#assignuser').modal('show');
        $.ajax({
            type: "GET",
            url: '/editApplication/' + $(this).val(),
            success: function(response) {
                $('#assignUserApplication').val(response.application.assignUser)
            }
        });


    })
    $('#checklistselect').change(function() {
                $.ajax({
                    type: "GET",
                    url: "/editchecklist/" + $(this).val(),
                    success: function(response) {
                        console.log(response);

                        let option = "";
                        let checklist = response.checklist.checklist.split(',');
                        checklist.map(function(checklists) {
                            option += '<option value="' + checklists + '">' +
                                checklists + '</option>';
                        });
                        $('#source').html(option);
                    }
                })
            });
            $('#btnAllRight').click(function() {
                $('#destination').html($('#source').html());
                $('#source').html('');
            })
            $('#btnAllLeft').click(function() {
                $('#source').html($('#destination').html());
                $('#destination').html('');
            });
            $('#btnRight').click(function() {

                let option = "";
                $('#source').val().map(function(checklist) {
                    option += ' <option value="' + checklist + '">' + checklist + '</option>';
                    $('#source').find('[value="' + checklist + '"]').remove();
                });
                $('#destination').append(option);
            });
            $('#btnLeft').click(function() {

                let option = "";
                $('#destination').val().map(function(checklist) {
                    option += ' <option value="' + checklist + '">' + checklist + '</option>';
                    $('#destination').find('[value="' + checklist + '"]').remove();
                });
                $('#source').append(option);
            });
</script>
