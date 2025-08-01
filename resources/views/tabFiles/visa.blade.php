<div class="row">
    <div class="col-md-12">
        <div class="card mb-0">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title position-relative">Manage Visa <br> <span
                            class="position-absolute top-0 end-0 "> <button
                                class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                id="add-accounts" data-bs-toggle="modal" data-bs-target="#addVisa">Add
                                Visa</button></span></h5>

                    <div class="table-responsive">
                        <table class="table table-striped table-nowrap custom-table mb-0 customDatatable"
                            id="tableVisa">
                            <thead>
                                <th></th>
                                <th> ID</th>
                                <th>Date applied</th>
                                <th>Visa Type</th>
                                <th>Immigration Fee</th>
                                <th>Granted Date</th>
                                <th>Expiry Date</th>
                                <th>Service Charge</th>
                                <th>Status</th>
                                <th>Assigned To</th>
                                <th>Actions</th>
                            </thead>
                            <tbody>
                                @foreach ($visaClient as $visaClient)
                                    <tr>
                                        <td></td>
                                        <td>{{ $visaClient->id }}</td>
                                        <td>{{ $visaClient->appliedDate }}</td>
                                        <td>{{ $visaClient->type . ' (' . $visaClient->class . ')' }}</td>
                                        <td>{{ $visaClient->immigrationFee }}</td>
                                        <td>{{ $visaClient->grantedDate }}</td>
                                        <td>{{ $visaClient->expiry }}</td>
                                        <td>{{ $visaClient->serviceCharge }}</td>

                                        <td>
                                            @if ($visaClient->stage === 0)
                                                To be applied
                                            @elseif ($visaClient->stage === 1)
                                                Offer letter processing
                                            @elseif ($visaClient->stage === 2)
                                                offer letter issued
                                            @elseif ($visaClient->stage === 3)
                                                Coe processing
                                            @elseif ($visaClient->stage === 4)
                                                Coe issued
                                            @elseif ($visaClient->stage === 5)
                                                Enrolled
                                            @elseif ($visaClient->stage === 6)
                                                Completed
                                            @elseif ($visaClient->stage === 7)
                                                Closed
                                            @endif
                                        </td>

                                        <td>
                                            @if ($visaClient->assignUser === null)
                                                <button class="btn btn-success btn-sm assign" style="font-size: 12px;"
                                                    data-bs-toggle="modal" data-bs-target="#assignUser"
                                                    value="{{ $visaClient->id }}">Assign
                                                    User</button>
                                            @else
                                                <button class="btn btn-primary btn-sm assignEdit"
                                                    style="font-size: 12px;" value="{{ $visaClient->id }}"
                                                    data-bs-toggle="modal" data-bs-target="#edituser"><i
                                                        class='bx bxs-edit' style="font-size: 16px;"></i>
                                                    {{ ' ' . $visaClient->assignUser }}</button>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="dropdown dropdown-action">
                                                <a href="" class="action-icon dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class='bx bx-dots-vertical-rounded'></i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    @if ($visaClient->stage === 0)
                                                        <button class="dropdown-item applyoffer"
                                                            value="{{ $visaClient->id }}">Apply Offer</button>
                                                        <button class="dropdown-item convertClosed"
                                                            value="{{ $visaClient->id }}">convert to closed</button>
                                                        <button class="dropdown-item editapplication"
                                                            data-bs-target="#editApplication" data-bs-toggle="modal"
                                                            value="{{ $visaClient->id }}">Edit</button>
                                                    @elseif ($visaClient->stage === 1)
                                                        <button class="dropdown-item offerIssued"
                                                            value="{{ $visaClient->id }}">offer letter Issued</button>
                                                        <button class="dropdown-item new"
                                                            value="{{ $visaClient->id }}">Revert Status</button>
                                                        <button class="dropdown-item convertClosed"
                                                            value="{{ $visaClient->id }}">convert to closed</button>
                                                        <button class="dropdown-item editapplication"
                                                            data-bs-target="#editApplication" data-bs-toggle="modal"
                                                            value="{{ $visaClient->id }}">Edit</button>
                                                    @elseif ($visaClient->stage === 2)
                                                        <button class="dropdown-item COEprocessing"
                                                            value="{{ $visaClient->id }}">COE Processing</button>
                                                        <button class="dropdown-item applyoffer"
                                                            value="{{ $visaClient->id }}">Revert Status</button>
                                                        <button class="dropdown-item convertClosed"
                                                            value="{{ $visaClient->id }}">convert to closed</button>
                                                        <button class="dropdown-item editapplication"
                                                            data-bs-target="#editApplication" data-bs-toggle="modal"
                                                            value="{{ $visaClient->id }}">Edit</button>
                                                    @elseif ($visaClient->stage === 3)
                                                        <button class="dropdown-item coeIssued"
                                                            value="{{ $visaClient->id }}">COE Issued</button>
                                                        <button class="dropdown-item offerIssued"
                                                            value="{{ $visaClient->id }}">Revert Status</button>
                                                        <button class="dropdown-item convertClosed"
                                                            value="{{ $visaClient->id }}">convert to closed</button>
                                                        <button class="dropdown-item editapplication"
                                                            data-bs-target="#editApplication" data-bs-toggle="modal"
                                                            value="{{ $visaClient->id }}">Edit</button>
                                                    @elseif ($visaClient->stage === 4)
                                                        <button class="dropdown-item enrolled"
                                                            value="{{ $visaClient->id }}">Enrolled</button>
                                                        <button class="dropdown-item COEprocessing"
                                                            value="{{ $visaClient->id }}">Revert Status</button>
                                                        <button class="dropdown-item convertClosed"
                                                            value="{{ $visaClient->id }}">convert to closed</button>
                                                        <button class="dropdown-item editapplication"
                                                            data-bs-target="#editApplication" data-bs-toggle="modal"
                                                            value="{{ $visaClient->id }}">Edit</button>
                                                    @elseif ($visaClient->stage === 5)
                                                        <button class="dropdown-item Completed"
                                                            value="{{ $visaClient->id }}">Completed</button>
                                                        <button class="dropdown-item coeIssued"
                                                            value="{{ $visaClient->id }}">Revert Status</button>
                                                        <button class="dropdown-item convertClosed"
                                                            value="{{ $visaClient->id }}">convert to closed</button>
                                                        <button class="dropdown-item editapplication"
                                                            data-bs-target="#editApplication" data-bs-toggle="modal"
                                                            value="{{ $visaClient->id }}">Edit</button>
                                                    @elseif ($visaClient->stage === 6)
                                                        <button class="dropdown-item enrolled"
                                                            value="{{ $visaClient->id }}">Revert Status</button>
                                                        <button class="dropdown-item convertClosed"
                                                            value="{{ $visaClient->id }}">convert to closed</button>
                                                        <button class="dropdown-item editapplication"
                                                            data-bs-target="#editApplication" data-bs-toggle="modal"
                                                            value="{{ $visaClient->id }}">Edit</button>
                                                    @elseif ($visaClient->stage === 7)
                                                        <button class="dropdown-item new"
                                                            value="{{ $visaClient->id }}">To Be Applied</button>
                                                        <button class="dropdown-item convertClosed"
                                                            value="{{ $visaClient->id }}">convert to closed</button>
                                                        <button class="dropdown-item editapplication"
                                                            data-bs-target="#editApplication" data-bs-toggle="modal"
                                                            value="{{ $visaClient->id }}">Edit</button>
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
<div class="modal right fade" id="addVisa" tabindex="-1" role="dialog" aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center">Add Visa</h4>
                <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">

                        <form method="POST" action="/visa">
                            @csrf
                            <h4>VisaDetails</h4>
                            <input type="hidden" name="clientId" id="clientSearch" value="{{ $userId }}">
                            <div class="form-group row">
                                <div class="col">
                                    <label for="" class="form-control-label">Visa Type<span
                                            class="text-danger">*</span></label>
                                    <select class="form-control" name="visaType" id="visaType">
                                        @foreach ($visaTypes as $addvisaTypes)
                                            <option value="{{ $addvisaTypes->id }}">
                                                {{ $addvisaTypes->type . ' subclass(' . $addvisaTypes->class . ')' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col">
                                    <label for="" class="form-label">Immigration Fee <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">$</span>
                                        <input type="text" class="form-control"
                                            aria-label="Amount (to the nearest dollar)" name="immigrationFee"
                                            id="immigrationFee">
                                        <span class="input-group-text">.00</span>
                                    </div>
                                </div>
                                <div class="col">
                                    <label for="" class="form-label">Service Fee Charged <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">$</span>
                                        <input type="text" class="form-control"
                                            aria-label="Amount (to the nearest dollar)" name="serviceCharge"
                                            id="serviceCharge">
                                        <span class="input-group-text">.00</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col">
                                    <label for="" class="col-form-label">Transaction Reference No.</label>
                                    <input type="text" class="form-control" name="TRN"
                                        placeholder="Transaction Reference No.">
                                </div>
                                <div class="col">
                                    <label for="" class="col-form-label">Assign User</label>
                                    <select name="assignUser" id="" class="form-control">
                                        <option value="">none</option>
                                        @foreach ($user as $userAdd)
                                            <option value="{{ $userAdd->userName }}">{{ $userAdd->userName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <h4>Dependent</h4>
                            <div class="form-group">
                                <label for="">No of Dependent <span class="text-danger">*</span></label>
                                <input type="radio" name="dependent" value="yes"><label
                                    for="">yes</label>
                                <input type="radio" name="dependent" value="no" checked><label
                                    for="">no</label><br>
                                <input type="text" class="form-control mt-2" name="dependentnumber"
                                    id="dependentnumber">
                            </div>
                            <h4>Checklist</h4>
                            <div class="col-md-12 bg-light">
                                <div class="well" id="">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label for="">Document Checklists</label>
                                            <select multiple class="form-control select-lg" id="sourceVisa"></select>
                                        </div>
                                        <div class="col-md-1 select-arrows">
                                            <p class="lead"><br></p>
                                            <input type="button" class="btn btn-default" id="btnAllRightVisa"
                                                value=">>"><br>
                                            <input type="button" class="btn btn-default" id="btnRightVisa"
                                                value=">"><br>
                                            <input type="button" class="btn btn-default" id="btnLeftVisa"
                                                value="<"><br>
                                            <input type="button" class="btn btn-default" id="btnAllLeftVisa"
                                                value="<<">
                                        </div>
                                        <div class="col-md-5">
                                            <label for=""> Required Documents For The Application</label>
                                            <select name="destination[]" multiple class="form-control select-lg"
                                                id="destinationVisa">
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h4 class="mt-2">Notes</h4>
                            <div class="form-group">
                                <textarea name="notes" id="" class="form-control" style="resize: none;"></textarea>
                                <input type="checkbox" name="notify" class="mt-2" id="notify"><label
                                    for="" class="ms-1">Notify Client [ <span id="emailNotify"></span>
                                    ]</label><br>

                            </div>
                            <div class="form-group" id="messageSection">
                                <div class="col">
                                    <label for="" class="col-form-label">Select Template</label>
                                    <select name="" id="" class="form-control">
                                        <option value="">select Template</option>
                                    </select>
                                </div>
                                <div class="col mt-2">
                                    <textarea name="message" id="message" cols="30" rows="10" class="form-control" style="resize: none;">

                                    </textarea>
                                    <script></script>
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

<div class="modal fade" id="grantedmodal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="" method="post" id="grantedform">
                @csrf
                @method('PUT')
                <div class="modal-header" id="grantedheader"></div>
                <div class="modal-body">
                    <div class="form-group">
                        <div class="col">
                            <label for="" class="col-form-label">Transaction Reference number(TRN)</label><br>
                            <input type="text" name="trn" id="trngranted" class="form-control"><br>
                            <label for="" class="col-form-label">Expiry Date</label><br>
                            <input type="date" name="expiry" id="expirygranted" class="form-control"><br>
                            <input type="hidden" name="id" id="grantedid">
                            <input type="checkbox" name="notify" class="mt-2" id="notifygranted"><label
                                for="" class="ms-1">Notify Client [ <span
                                    id="emailNotifygranted"></span>]</label><br>
                        </div>
                    </div>
                    <div class="form-group" id="grantedmessagesection">
                        <div class="col">
                            <label for="" class="col-form-label">Select Template</label>
                            <select name="" id="templategranted" class="form-control">
                                <option value="">select Template</option>
                                @foreach ($template as $templategranted)
                                    <option value="{{ $templategranted->id }}">{{ $templategranted->subject }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col mt-2">
                            <textarea name="messagegranted" id="messagegranted" cols="30" rows="10" class="form-control"
                                style="resize: none;"></textarea>
                            <script>
                                CKEDITOR.replace('messagegranted');
                            </script>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Convert</button>
                    <button type="button" class="btn btn-secondary" id="closegranted"
                        data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="appliedmodal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="" method="post" id="appliedform">
                @csrf
                @method('PUT')
                <div class="modal-header" id="appliedheader"></div>
                <div class="modal-body">
                    <div class="form-group">
                        <div class="col">
                            <label for="" class="col-form-label">Transaction Reference number(TRN)</label><br>
                            <input type="text" name="trn" id="trnapplied" class="form-control"><br>
                            <input type="hidden" name="id" id="appliedid">
                            <input type="checkbox" name="notify" class="mt-2" id="notifyapplied"><label
                                for="" class="ms-1">Notify Client [ <span
                                    id="emailNotifyapplied"></span>]</label><br>
                        </div>
                    </div>
                    <div class="form-group" id="appliedmessagesection">
                        <div class="col">
                            <label for="" class="col-form-label">Select Template</label>
                            <select name="" id="templateapplied" class="form-control">
                                <option value="">select Template</option>
                                @foreach ($template as $template)
                                    <option value="{{ $template->id }}">{{ $template->subject }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col mt-2">
                            <textarea name="messageapplied" id="messageapplied" cols="30" rows="10" class="form-control"
                                style="resize: none;"></textarea>
                            <script>
                                CKEDITOR.replace('messageapplied');
                            </script>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Convert</button>
                    <button type="button" class="btn btn-secondary" id="closeapplied"
                        data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="actionVisa" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <p id="actionpVisa"></p>
            </div>
            <div class="modal-footer">
                <a id="actionbtnVisa" class="btn btn-primary">Yes</a>
                <button type="button" id="colseactionVisa" class="btn btn-secondary"
                    data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- for assigning user --}}
<div class="modal fade" id="assignuserVisa" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center">Assign User</h4>
                <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/visa/assignuser" method="post">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="idVisa">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="" class="form-label">Users</label>
                        <select name="assignUser" class="form-control" id="userVisa">
                            @foreach ($user as $usersAssign)
                                <option value="{{ $usersAssign->userName }}">{{ $usersAssign->userName }}</option>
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
    $(document).ready(function() {

        $.ajax({
            type: "GET",
            url: "/editLead/" + $("#clientSearch").val(),
            success: function(response) {

                    $('#emailNotify').text(response.lead.emailAddress);
                    $('#notify').val(response.lead.emailAddress);
                    name = response.lead.firstName + " " + response.lead.middleName + " " +
                        response.lead.lastName;
            }
        });
        $('.withdraw').click(function() {
            $('#actionVisa').modal('show');
            $('#actionpVisa').text('Do you really Want to withdraw visa Application?');
            $('#actionbtnVisa').attr('href', '/visa/' + $(this).val());
        });
        $('.drafted').click(function() {
            $('#actionVisa').modal('show');
            $('#actionpVisa').text('Do you really Want to Convert to Drafted?');
            $('#actionbtnVisa').attr('href', '/visa/drafted/' + $(this).val());
        });
        $('.ready').click(function() {
            $('#actionVisa').modal('show');
            $('#actionpVisa').text('Do you really Want to Convert to Ready to apply?');
            $('#actionbtnVisa').attr('href', '/visa/ready/' + $(this).val());
        });
        $('.applied').click(function() {
            $('#appliedheader').text('Applied');
            $('#appliedform').attr('action', '/visa/applied');
            $('#appliedid').val($(this).val());
            let today = new Date();
            let dd = String(today.getDate()).padStart(2, '0');
            let mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
            let yyyy = today.getFullYear();
            $.ajax({
                type: "GET",
                url: "/visa/editmail/" + $(this).val(),
                success: function(response) {
                    $('#trnapplied').val(response.visa.trn);
                    $("#emailNotifyapplied").text(response.visa.emailAddress);
                    $('#appliedmessagesection').hide();
                    if ($('#notifyapplied').prop('checked') == true) {
                        $('#appliedmessagesection').show();
                        let message = `<p><strong>Dear ` + response.visa.firstName + ` ` +
                            response.visa.middleName + ` ` + response.visa.lastName + `, </strong></p>
                                    <p>We have applied for your visa application . Here are the details for your visa :</p>
                                    <p><strong>Visa Type : </strong> ` + response.visa.type + ` (` + response.visa
                            .class + `)<br />
                                    <strong>Immigration Fee : </strong> $` + response.visa.ImmigrationFee + `<br />
                                    <strong>Visa Service Fee : </strong> $` + response.visa.serviceFee + `<br />
                                    <strong>Reference No. : </strong> ` + response.visa.trn + `<br />
                                    <strong>No. of Dependant : </strong> ` + response.visa.dependent + `<br />
                                    <strong>Date Applied : </strong> ` + mm + '/' + dd + '/' + yyyy + `<br />`;
                        CKEDITOR.instances.messageapplied.setData(message);
                    } else {
                        $('#appliedmessagesection').hide();
                    }
                    $('#notifyapplied').change(function() {
                        if ($(this).prop('checked') == true) {
                            $('#appliedmessagesection').show();
                            let message = `<p><strong>Dear ` + response.visa
                                .firstName + ` ` + response.visa.middleName + ` ` +
                                response.visa.lastName + `, </strong></p>
                                    <p>We have applied for your visa application . Here are the details for your visa :</p>
                                    <p><strong>Visa Type : </strong> ` + response.visa.type + ` (` + response.visa
                                .class + `)<br />
                                    <strong>Immigration Fee : </strong> $` + response.visa.ImmigrationFee + `<br />
                                    <strong>Visa Service Fee : </strong> $` + response.visa.serviceFee + `<br />
                                    <strong>Reference No. : </strong> ` + response.visa.trn + `<br />
                                    <strong>No. of Dependant : </strong> ` + response.visa.dependent + `<br />
                                    <strong>Date Applied : </strong> ` + mm + '/' + dd + '/' + yyyy + `<br />`;

                            CKEDITOR.instances.messageapplied.setData(message);

                        } else {
                            $('#appliedmessagesection').hide();
                        }
                    });
                }

            });



        });
        $('.opened').click(function() {
            $('#appliedheader').text('Case Opened');
            $('#appliedform').attr('action', '/visa/opened');
            $('#appliedid').val($(this).val());
            let today = new Date();
            let dd = String(today.getDate()).padStart(2, '0');
            let mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
            let yyyy = today.getFullYear();
            $.ajax({
                type: "GET",
                url: "/visa/editmail/" + $(this).val(),
                success: function(response) {

                    $('#trnapplied').val(response.visa.trn);
                    $("#emailNotifyapplied").text(response.visa.emailAddress);
                    $('#appliedmessagesection').hide();
                    if ($('#notifyapplied').prop('checked') == true) {
                        $('#appliedmessagesection').show();
                        let message = `<p><strong>Dear ` + response.visa.firstName + ` ` +
                            response.visa.middleName + ` ` + response.visa.lastName + `, </strong></p>
                                    <p>Your visa application for  ` + response.visa.type + ` (` + response.visa.class + `) has been moved to bridging case opened. Here are the details for your visa  :</p>
                                    <p><strong>Visa Type : </strong> ` + response.visa.type + ` (` + response.visa
                            .class + `)<br />
                                    <strong>Reference No. : </strong> ` + response.visa.trn + `<br />
                                    <strong>Opened date : </strong> ` + mm + '/' + dd + '/' + yyyy + `<br />`;
                        CKEDITOR.instances.messageapplied.setData(message);
                    } else {
                        $('#appliedmessagesection').hide();
                    }
                    $('#notifyapplied').change(function() {
                        if ($(this).prop('checked') == true) {
                            $('#appliedmessagesection').show();
                            let message = `<p><strong>Dear ` + response.visa
                                .firstName + ` ` + response.visa.middleName + ` ` +
                                response.visa.lastName + `, </strong></p>
                                    <p>Your visa application for ` + response.visa.type + ` (` + response.visa.class + `) has been moved to bridging case opened. Here are the details for your visa  :</p>
                                    <p><strong>Visa Type : </strong> ` + response.visa.type + ` (` + response.visa
                                .class + `)<br />
                                    <strong>Reference No. : </strong> ` + response.visa.trn + `<br />
                                    <strong>Opened date : </strong> ` + mm + '/' + dd + '/' + yyyy + `<br />`;

                            CKEDITOR.instances.messageapplied.setData(message);

                        } else {
                            $('#appliedmessagesection').hide();
                        }
                    });
                }

            });



        });
        $('.rejected').click(function() {
            $('#appliedheader').text('Rejected');
            $('#appliedform').attr('action', '/visa/rejected');
            $('#appliedid').val($(this).val());
            let today = new Date();
            let dd = String(today.getDate()).padStart(2, '0');
            let mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
            let yyyy = today.getFullYear();
            $.ajax({
                type: "GET",
                url: "/visa/editmail/" + $(this).val(),
                success: function(response) {

                    $('#trnapplied').val(response.visa.trn);
                    $("#emailNotifyapplied").text(response.visa.emailAddress);
                    $('#appliedmessagesection').hide();
                    if ($('#notifyapplied').prop('checked') == true) {
                        $('#appliedmessagesection').show();
                        let message = `<p><strong>Dear ` + response.visa.firstName + ` ` +
                            response.visa.middleName + ` ` + response.visa.lastName + `, </strong></p>
                                    <p>Unfortunately, your ` + response.visa.type + ` (` + response.visa.class + `) application has been rejected. Please enquiry with us for further steps.</p>
                                    <p><strong>Visa Type : </strong> ` + response.visa.type + ` (` + response.visa
                            .class + `)<br />
                                    <strong>Reference No. : </strong> ` + response.visa.trn + `<br />
                                    <strong>Opened date : </strong> ` + mm + '/' + dd + '/' + yyyy + `<br />`;
                        CKEDITOR.instances.messageapplied.setData(message);
                    } else {
                        $('#appliedmessagesection').hide();
                    }
                    $('#notifyapplied').change(function() {
                        if ($(this).prop('checked') == true) {
                            $('#appliedmessagesection').show();
                            let message = `<p><strong>Dear ` + response.visa
                                .firstName + ` ` + response.visa.middleName + ` ` +
                                response.visa.lastName + `, </strong></p>
                                <p>Unfortunately, your ` + response.visa.type + ` (` + response.visa.class + `) application has been rejected. Please enquiry with us for further steps.</p>
                                    <p><strong>Visa Type : </strong> ` + response.visa.type + ` (` + response.visa
                                .class + `)<br />
                                    <strong>Reference No. : </strong> ` + response.visa.trn + `<br />
                                    <strong>Rejected date : </strong> ` + mm + '/' + dd + '/' + yyyy + `<br />`;

                            CKEDITOR.instances.messageapplied.setData(message);

                        } else {
                            $('#appliedmessagesection').hide();
                        }
                    });
                }

            });



        });
        $('.granted').click(function() {
            $('#grantedheader').text('Rejected');
            $('#grantedform').attr('action', '/visa/granted');
            $('#grantedid').val($(this).val());
            let today = new Date();
            let dd = String(today.getDate()).padStart(2, '0');
            let mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
            let yyyy = today.getFullYear();
            $.ajax({
                type: "GET",
                url: "/visa/editmail/" + $(this).val(),
                success: function(response) {

                    $('#trngranted').val(response.visa.trn);
                    $("#emailNotifygranted").text(response.visa.emailAddress);
                    $('#grantedmessagesection').hide();
                    if ($('#notifygranted').prop('checked') == true) {
                        $('#grantedmessagesection').show();
                        let message = `<p><strong>Dear ` + response.visa.firstName + ` ` +
                            response.visa.middleName + ` ` + response.visa.lastName + `, </strong></p>
                                    <p>Congratulation, you have been successfully granted ` + response.visa.type +
                            ` (` + response.visa.class + `). Here are the details for your visa :</p>
                                    <p><strong>Visa Type : </strong> ` + response.visa.type + ` (` + response.visa
                            .class + `)<br />
                                    <strong>Immigration Fee : </strong> $` + response.visa.ImmigrationFee + `<br />
                                    <strong>Visa Service Fee : </strong> $` + response.visa.serviceFee + `<br />
                                    <strong>Reference No. : </strong> ` + response.visa.trn + `<br />
                                    <strong>No. of Dependant : </strong> ` + response.visa.dependent + `<br />
                                    <strong>Date Granted : </strong> ` + mm + '/' + dd + '/' + yyyy + `<br />
                                    <strong>Expiry Date : </strong> ` + $('#expirygranted').val() + `<br />`;
                        CKEDITOR.instances.messagegranted.setData(message);
                    } else {
                        $('#grantedmessagesection').hide();
                    }
                    $('#notifygranted').change(function() {
                        if ($(this).prop('checked') == true) {
                            $('#grantedmessagesection').show();
                            let message = `<p><strong>Dear ` + response.visa
                                .firstName + ` ` + response.visa.middleName + ` ` +
                                response.visa.lastName + `, </strong></p>
                                <p>Congratulation, you have been successfully granted ` + response.visa.type + ` (` +
                                response.visa.class + `). Here are the details for your visa :</p>
                                    <p><strong>Visa Type : </strong> ` + response.visa.type + ` (` + response.visa
                                .class + `)<br />
                                    <strong>Immigration Fee : </strong> $` + response.visa.ImmigrationFee + `<br />
                                    <strong>Visa Service Fee : </strong> $` + response.visa.serviceFee + `<br />
                                    <strong>Reference No. : </strong> ` + response.visa.trn + `<br />
                                    <strong>No. of Dependant : </strong> ` + response.visa.dependent + `<br />
                                    <strong>Date Granted : </strong> ` + mm + '/' + dd + '/' + yyyy + `<br />
                                    <strong>Expiry Date : </strong> ` + $('#expirygranted').val() + `<br />`;

                            CKEDITOR.instances.messagegranted.setData(message);

                        } else {
                            $('#grantedmessagesection').hide();
                        }
                    });
                }

            });



        });
        $('#templateapplied').change(function() {
            $.ajax({
                type: 'get',
                url: '/email/editTemplate/' + $(this).val(),
                success: function(response) {
                    CKEDITOR.instances.messageapplied.setData(response.email.Message);
                }
            });
        });
        $('#templategranted').change(function() {
            $.ajax({
                type: 'get',
                url: '/email/editTemplate/' + $(this).val(),
                success: function(response) {
                    CKEDITOR.instances.messagegranted.setData(response.email.Message);
                }
            });
        });


        $('#dependentnumber').hide();
        $('input[name=dependent]').change(function() {
            if ($(this).val() == 'yes') {
                $('#dependentnumber').show();
            } else {
                $('#dependentnumber').hide();
            }
        });
        //for selecting visatype
        $.ajax({
            type: "GET",
            url: "/visa/types/" + $('#visaType').val(),
            success: function(response) {

                $('#immigrationFee').val(response.visa.ImmigrationFee);
                $('#serviceCharge').val(response.visa.serviceFee);
                let option = "";
                let checklist = response.visa.checklist.split(',');
                checklist.map(function(checklists) {
                    option += '<option value="' + checklists + '">' + checklists +
                        '</option>';
                });
                $('#sourceVisa').html(option);
            }
        })
        $('#visaType').change(function() {
            $.ajax({
                type: "GET",
                url: "/visa/types/" + $(this).val(),
                success: function(response) {

                    $('#immigrationFee').val(response.visa.ImmigrationFee);
                    $('#serviceCharge').val(response.visa.serviceFee);
                    let option = "";
                    let checklist = response.visa.checklist.split(',');
                    checklist.map(function(checklists) {
                        option += '<option value="' + checklists + '">' +
                            checklists + '</option>';
                    });

                    $('#sourceVisa').html(option);
                }
            })
        });
        //checklist Buttons
        $('#btnAllRightVisa').click(function() {
            $('#destinationVisa').append($('#sourceVisa').html());
            $('#sourceVisa').html('');
        })
        $('#btnAllLeftVisa').click(function() {
            $('#sourceVisa').append($('#destinationVisa').html());
            $('#destinationVisa').html('');
        });
        $('#btnRightVisa').click(function() {

            let option = "";
            $('#sourceVisa').val().map(function(checklist) {
                option += ' <option value="' + checklist + '">' + checklist + '</option>';
                $('#sourceVisa').find('[value="' + checklist + '"]').remove();
            });
            $('#destinationVisa').append(option);
        });
        $('#btnLeftVisa').click(function() {

            let option = "";
            $('#destinationVisa').val().map(function(checklist) {
                option += ' <option value="' + checklist + '">' + checklist + '</option>';
                $('#destinationVisa').find('[value="' + checklist + '"]').remove();
            });
            $('#sourceVisa').append(option);
        });
        $('#closeapplied').click(function() {
            $('#appliedmodal').modal('hide');
        })
        $('#closegranted').click(function() {
            $('#grantedmodal').modal('hide');
        })
        $('#colseactionVisa').click(function() {
            $('#actionVisa').modal('hide');
        })
        $('#messageSection').hide();
        $('#notify').change(function() {
            if ($(this).prop('checked') == true) {
                $('#messageSection').show();
                let message = `<p><strong>Dear ` + name + `, </strong></p>
                        <p>Thank you for enquiring with us for your visa. Here are the details for your visa :</p>

                        <p><strong>Visa Type : </strong> ` + $('#visaType').text() + `<br />
                        <strong>Immigration Fee : </strong> $` + $('#immigrationFee').val() + `<br/>
                        <strong>Visa Service Fee : </strong> $` + $('#serviceCharge').val() + `<br/>
                        <strong>No.of Dependent : ` + $('#dependentnumber').val() + `</strong></p>`;


                $('#message').val(message);
                CKEDITOR.replace('message');

            } else {
                $('#messageSection').hide();
            }
        });
        $('.assignUservisa').click(function() {
            $('#id').val($(this).val());
        });

    });
</script>
