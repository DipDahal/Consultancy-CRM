@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span> No Application
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">clients</li>
                    </ul>
                </div>
            </div>

            <div class="page-header pt-3 mb-0 ">
                <div class="row">
                    <div class="col buttonsprint">

                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-0">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-nowrap custom-table mb-0 customDatatable">
                                    <thead>
                                        <tr>
                                            <th>Client Id</th>
                                            <th>Client Name</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>Country</th>
                                            <th>Referred By</th>
                                            <th>Added By</th>
                                            <th>Branch</th>
                                            <th>Active</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($client as $client)
                                            <tr>

                                                <td>{{"CL". sprintf("%04d",$client->id)  }}</td>
                                                <td>{{ $client->firstName." ".$client->middleName." ".$client->lastName }}</td>
                                                <td>{{$client->phoneNumber}}</td>
                                                <td>{{$client->emailAddress}}</td>
                                                <td>{{$client->country}}</td>
                                                <td>{{$client->referredBy}}</td>
                                                <td>{{$client->Addedby}}</td>
                                                <td>{{$client->branch}}</td>
                                                <td class="text-start checkbox">
                                                    <label class="container-checkbox">
                                                        <input type="checkbox" value="{{$client->id}}" class="activeCheckbox" @if ($client->active === 1)
                                                            checked
                                                        @endif>
                                                        <span class="checkmark"></span>
                                                    </label>
                                                </td>
                                                <td class="text-center">
                                                    <div class="dropdown dropdown-action">
                                                        <a href="" class="action-icon dropdown-toggle"
                                                            data-bs-toggle="dropdown" aria-expanded="false"><i
                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                        <div class="dropdown-menu dropdown-menu-right">
                                                            <button type="button" value="{{ $client->id }}"
                                                                class="dropdown-item delete-client" data-bs-toggle="modal"
                                                                data-bs-target="#deleteclient">Create Application</button>
                                                            <button type="button" value="{{ $client->id }}"
                                                                class="dropdown-item delete-client" data-bs-toggle="modal"
                                                                data-bs-target="#">View</button>
                                                            <button type="button" value="{{ $client->id }}"
                                                                class="dropdown-item edit-client" data-bs-toggle="modal"
                                                                data-bs-target="#editlead">Edit</button>
                                                            <button type="button" value="{{ $client->id }}"
                                                                class="dropdown-item delete-client" data-bs-toggle="modal"
                                                                data-bs-target="#deleteclient">Delete</button>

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

    </div>

    </div>
    <div class="modal fade" id="success" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <p id="showSuccess">{{ session('status') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" id="closeAlert" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade " id="deleteclient" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    Do you really want to delete ?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="closeDelete">No</button>
                    <a href="" class="btn btn-primary" id="deletebutton">Yes</a>
                </div>
            </div>
        </div>
    </div>
    <div class="modal right fade" id="editlead" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Edit client</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="/updateLead">
                                @csrf
                                @method('put')
                                <h4>Client Details</h4>
                                <input type="hidden" name="id" id="id">
                                <div class="form-group row">
                                    <div class="col-sm">
                                        <label class="col-form-label"> First Name <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="Fname" id="Fname"
                                            placeholder="First Name">
                                        @error('Fname')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm">
                                        <label class="col-form-label">Middle Name</label>
                                        <input class="form-control" type="text" name="Mname" id="Mname"
                                            placeholder="Middle Name (if any)">
                                    </div>
                                    <div class="col-sm">
                                        <label class="col-form-label">Last Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="Lname" id="Lname"
                                            placeholder="Last Name">
                                        @error('Lname')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>


                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Email <span class="text-danger">*</span></label>
                                        <input class="form-control" type="email" name="email" placeholder="Email"
                                            id="email">
                                        @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Phone <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="phone" placeholder="phone"
                                            id="phone">
                                        @error('phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Dob </label>
                                        <input class="form-control" type="date" name="dob" placeholder="dob"
                                            id="dob">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Sex <span class="text-danger">*</span></label>
                                        <div class="col">
                                            <input type="radio" name="sex" id="male" value="Male">
                                            <label class="col-form-label" for="male"> Male</label>
                                            <input type="radio" name="sex" id="female" value="Female">
                                            <label class="col-form-label" for="female"> Female</label>
                                        </div>
                                        @error('sex')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Passport No.</label>
                                        <input class="form-control" type="text" name="Passport" id="Passport"
                                            placeholder="Passport No.">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Referred by</label>
                                        <input class="form-control" type="text" name="Referred"
                                            placeholder="Referred By" id="Referred">
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Branch</label>
                                        <select class="form-control" name="branch" id="branch">
                                            @foreach ($branch as $branches)
                                                <option value="{{ $branches->name }}">{{ $branches->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('branch')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Marketing Manager</label>
                                        <select class="form-control" name="marketingManager" id="marketingManager">
                                            <option value="">None</option>
                                            @foreach ($users as $users)
                                                <option value="{{ $users->userName }}">
                                                    {{ $users->firstName . $users->middleName . $users->lastName }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">Do you currently hold / Have you held
                                            a visa for your intended country of visit.</label>
                                        <input type="radio" name="visahold" id="visaholdyes" value="1"
                                            class="me-1"><label for="">Yes</label>
                                        <input type="radio" name="visahold" id="visaholdno" value="0"
                                            class="me-1"><label for="">No</label>
                                    </div>
                                    @error('visahold')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>



                                <h4>Address Information</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Street <span class="text-danger"></span></label>
                                        <input class="form-control" type="text" name="street" placeholder="Street"
                                            id="street">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Subrub<span class="text-danger"></span></label>
                                        <input class="form-control" type="text" name="subrub" placeholder="subrub"
                                            id="subrub">
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> state <span class="text-danger"></span></label>
                                        <input class="form-control" type="text" name="state" placeholder="state "
                                            id="state">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Postcode <span class="text-danger"></span></label>
                                        <input class="form-control" type="text" name="postcode"
                                            placeholder="Postcode" id="postcode">
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Country</label>
                                        <select class="form-control" name="country" id="country">
                                            <option value="">Select Country</option>
                                            @foreach ($country as $countries)
                                                <option value="{{ $countries->name }}">{{ $countries->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Category</label>
                                        <select class="form-control" name="category" id="category">
                                            <option value="">None</option>
                                            @foreach ($category as $categories)
                                                <option value="{{ $categories->title }}">{{ $categories->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <h4>Description</h4>
                                <div class="form-group row">
                                    <div class="col">
                                        <label class="col-form-label">Description</label>
                                        <textarea name="description" class="form-control" style="resize: none;" placeholder="Description" id="description"></textarea>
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

    <script>
        $(document).ready(function() {
            @if (session('status'))
                $('#success').modal('show');
            @endif


            $('.delete-client').click(function() {

                const checklistId = $(this).val();

                $("#deletebutton").attr("href", "/clientDelete/" + checklistId);

            });
            $('.activeCheckbox').change(function(){
                let status = 0;
                if($(this).prop('checked') == true){
                    status = 1;

                }else{
                    status = 0;
                }
                $.ajax({
                    type:"GET",
                    url:"/clientActive/"+$(this).val()+"/"+status,
                    success: function(response){
                        if(response.status == 200){
                            $('#showSuccess').text('Status Changed Successfully.');
                            $('#success').modal('show');
                        }
                    }
                });
            });
            $('.edit-client').click(function() {
                $('#id').val($(this).val());
                $.ajax({
                    type: 'GET',
                    url: '/editclient/' + $(this).val(),
                    success: function(response) {
                        $('#Fname').val(response.lead.firstName);
                        $('#Mname').val(response.lead.middleName);
                        $('#Lname').val(response.lead.lastName);
                        $('#email').val(response.lead.emailAddress);
                        $('#phone').val(response.lead.phoneNumber);
                        $('#dob').val(response.lead.dateOfBirth);
                        $('#Referred').val(response.lead.referredBy);
                        $('#Passport').val(response.lead.passportNo);
                        $('#branch').val(response.lead.branch);
                        $('#marketingManager').val(response.lead.marketingManager);
                        $('#street').val(response.lead.street);
                        $('#postcode').val(response.lead.postCode);
                        $('#subrub').val(response.lead.district);
                        $('#state').val(response.lead.state);
                        $('#country').val(response.lead.country);
                        $('#category').val(response.lead.category);
                        $('#description').val(response.lead.description);
                        if (response.lead.visaHold == 1) {
                            $('#visaholdyes').attr('checked', true);
                        } else {
                            $('#visaholdno').attr('checked', true);
                        }
                        if (response.lead.sex == 'Male') {
                            $('#male').attr('checked', true);
                        } else {
                            $('#female').attr('checked', true);
                        }
                    }
                })
            });
            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            })
            $('#closeDelete').click(function() {
                $('#deleteclient').modal('hide');
            })
        })
    </script>
@endsection
