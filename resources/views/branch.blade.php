@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span> Branch
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Branch</li>
                    </ul>
                </div>
            </div>

            <div class="page-header pt-3 mb-0 ">
                <div class="row">
                    <div class="col buttonsprint">

                    </div>
                    <div class="col text-end">
                        <ul class="list-inline-item ps-0">
                            <li class="list-inline-item">
                                <button
                                    class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                    id="add-task" data-bs-toggle="modal" data-bs-target="#add_branch">Add Branch</button>
                            </li>
                        </ul>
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
                                            <th>Branch Id</th>
                                            <th>Branch Name</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>Website</th>
                                            <th>Added By</th>
                                            <th class="hideme">Invoice To</th>
                                            <th class="hideme">Street</th>
                                            <th class="hideme">Postcode</th>
                                            <th class="hideme">State </th>
                                            <th class="hideme">Country</th>
                                            <th class="hideme">created_at</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($branches as $branch)
                                            <tr>

                                                <td>{{"BR".sprintf('%04d',$branch->id)}}</td>
                                                <td>{{ $branch->name }}</td>
                                                <td>{{ $branch->phone }}</td>
                                                <td>{{ $branch->email }}</td>
                                                <td>{{ $branch->website }}</td>
                                                <td>{{ $branch->addedby }}</td>
                                                <td class="hideme">{{ $branch->invoice }}</td>
                                                <td class="hideme">{{$branch->street}}</td>
                                                <td class="hideme">{{$branch->postcode}}</td>
                                                <td class="hideme">{{$branch->state}}</td>
                                                <td class="hideme">{{$branch->country}}</td>
                                                <td class="hideme">{{$branch->created_at}}</td>
                                                <td class="text-center">
                                                    <div class="dropdown dropdown-action">
                                                        <a href="" class="action-icon dropdown-toggle"
                                                            data-bs-toggle="dropdown" aria-expanded="false"><i
                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                        <div class="dropdown-menu dropdown-menu-right">

                                                            <button type="button" value="{{ $branch->id }}"
                                                                class="dropdown-item view-branch" id=""
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#view_modal">View</button>
                                                            <button type="button" value="{{ $branch->id }}"
                                                                class="dropdown-item edit-branch" id=""
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#edit_branch">Edit</button>
                                                            {{-- <a class="dropdown-item" href="/branchDelete/{{$branch->id}}">Delete</a> --}}
                                                            <button type="button" value="{{ $branch->id }}"
                                                                class="dropdown-item deletebranch" data-bs-toggle="modal"
                                                                data-bs-target="#deleteBranch">Delete</button>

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
    <div class="modal right fade" id="add_branch" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Branch</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/') }}/branch">
                                @csrf
                                <h4>Branch Details</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="Branch-name" id="task-name"
                                            placeholder="Branch Name" value="{{ old('Branch-name') }}">
                                        <span class="text-danger">
                                            @error('Branch-name')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Phone Number <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="tel" name="Branch-phone" id="phone"
                                            placeholder="Phone Number" value="{{ old('Branch-phone') }}">
                                        <span class="text-danger">
                                            @error('Branch-phone')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Email <span class="text-danger">*</span></label>
                                        <input class="form-control" type="email" name="Branch-Email" id="task-name"
                                            placeholder="Email " value="{{ old('Branch-Email') }}">
                                        <span class="text-danger">
                                            @error('Branch-Email')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Website</label>
                                        <input class="form-control" type="text" name="Branch-website" id="task-name"
                                            placeholder="Website" value="{{ old('Branch-website') }}">
                                    </div>

                                </div>




                                <h4>Address Information</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Street <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="Branch-street" id="task-name"
                                            placeholder="Street" value="{{ old('Branch-street') }}">
                                        <span class="text-danger">
                                            @error('Branch-street')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Subrub<span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="Branch-subrub" id="task-name"
                                            placeholder="subrub" value="{{ old('Branch-subrub') }}">
                                        <span class="text-danger">
                                            @error('Branch-subrub')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> state <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="Branch-state" id="task-name"
                                            placeholder="state " value="{{ old('Branch-state') }}">
                                        <span class="text-danger">
                                            @error('Branch-state')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Postcode <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="Branch-postcode" id="task-name"
                                            placeholder="Postcode" value="{{ old('Branch-postcode') }}">
                                        <span class="text-danger">
                                            @error('Branch-postcode')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Country <span class="text-danger">*</span></label>
                                        <select class="form-control" name="Branch-country"
                                            value="{{ old('Branch-country') }}">
                                            <option value="">select country</option>
                                            @foreach ($country as $countries)
                                                <option value="{{ $countries->code }}">{{ $countries->name }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">
                                            @error('Branch-country')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                                <h4>Invoice To</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Invoice To </label>
                                        <input class="form-control" type="text" name="Invoice-to"
                                            placeholder="Invoice To" value="{{ old('Invoice-to') }}">
                                    </div>
                                </div>
                                <h4>Agent Information</h4>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label class="col-form-label">Agent Description </label>
                                        <textarea class="form-control" rows="3" name="Agent-Description" placeholder="Description"
                                            value="{{ old('Agent-Description') }}"></textarea>
                                    </div>
                                </div>

                                <div class="text-center py-3">
                                    <button type="submit" name="submit"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                     <button type="button" class="btn btn-secondary btn-rounded" aria-label="close"
                                    data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal right fade" id="edit_branch" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Edit Branch</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/') }}/editBranch">
                                @csrf
                                @method('PUT')
                                <h4>Branch Details</h4>
                                <input type="hidden" name="Branch-id" id="Branch-id">
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="Branch-name" id="Branch-name"
                                            placeholder="Branch Name" value="{{ old('Branch-name') }}">
                                        <span class="text-danger">
                                            @error('Branch-name')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Phone Number <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="tel" name="Branch-phone" id="Branch-phone"
                                            placeholder="Phone Number" value="{{ old('Branch-phone') }}">
                                        <span class="text-danger">
                                            @error('Branch-phone')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Email <span class="text-danger">*</span></label>
                                        <input class="form-control" type="email" name="Branch-Email" id="Branch-Email"
                                            placeholder="Email " value="{{ old('Branch-Email') }}">
                                        <span class="text-danger">
                                            @error('Branch-Email')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Website</label>
                                        <input class="form-control" type="text" name="Branch-website"
                                            id="Branch-website" placeholder="Website"
                                            value="{{ old('Branch-website') }}">
                                    </div>

                                </div>




                                <h4>Address Information</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Street <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="Branch-street"
                                            id="Branch-street"placeholder="Street" value="{{ old('Branch-street') }}">
                                        <span class="text-danger">
                                            @error('Branch-street')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Subrub<span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="Branch-subrub"
                                            id="Branch-subrub" placeholder="subrub" value="{{ old('Branch-subrub') }}">
                                        <span class="text-danger">
                                            @error('Branch-subrub')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> state <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="Branch-state" id="Branch-state"
                                            placeholder="state " value="{{ old('Branch-state') }}">
                                        <span class="text-danger">
                                            @error('Branch-state')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Postcode <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="Branch-postcode"
                                            id="Branch-postcode" placeholder="Postcode"
                                            value="{{ old('Branch-postcode') }}">
                                        <span class="text-danger">
                                            @error('Branch-postcode')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Country <span class="text-danger">*</span></label>
                                        <select class="form-control" name="Branch-country" id="Branch-country"
                                            value="{{ old('Branch-country') }}">
                                            <option value="">select country</option>
                                            @foreach ($country as $countries)
                                                <option value="{{ $countries->code }}">{{ $countries->name }}</option>
                                            @endforeach


                                        </select>
                                        <span class="text-danger">
                                            @error('Branch-country')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                                <h4>Invoice To</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Invoice To </label>
                                        <input class="form-control" type="text" name="Invoice-to" id="Invoice-to"
                                            placeholder="Invoice To" value="{{ old('Invoice-to') }}">
                                    </div>
                                </div>
                                <h4>Agent Information</h4>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label class="col-form-label">Agent Description </label>
                                        <textarea class="form-control" rows="3" id="Agent-Description" name="Agent-Description"
                                            placeholder="Description" value="{{ old('Agent-Description') }}"></textarea>
                                    </div>
                                </div>

                                <div class="text-center py-3">
                                    <button type="submit" name="submit"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                      <button type="button" class="btn btn-secondary btn-rounded" aria-label="close"
                                    data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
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
                    <p>{{ session('status') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" id="closeAlert" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade " id="deleteBranch" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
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
    <div class="modal fade" id="view_modal" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Details</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal" ></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col">
                            <div class="card" style="width: 18rem;">
                                <div class="card-body">
                                    <h5 class="card-title position-relative Branch-name"
                                        style="border-bottom: 4px solid rgb(17, 17, 185); padding-bottom:20px;"></h5>
                                    <ul Class="list-group list-group-flush">
                                        <li class="list-group-item"
                                            style="display: flex; flex-direction:row; align-items:center;"><i
                                                class='bx bx-building me-2' style="font-size: 20px;"></i> <span
                                                style="display: flex; flex-direction:column; font-size:18px;"> Branch Id
                                                <span style="color: gray; font-size:14px; "
                                                    class="Branch-id"></span></span>
                                        </li>
                                        <li class="list-group-item"
                                            style="display: flex; flex-direction:row; align-items:center;"><i
                                                class='bx bxs-calendar me-2' style="font-size: 20px;"></i><span
                                                style="display: flex; flex-direction:column; font-size:18px;"> Created At
                                                <span
                                                    style="color: gray; font-size:14px; "class="Branch-created"s>dd</span></span>
                                        </li>
                                        <li class="list-group-item"
                                            style="display: flex; flex-direction:row; align-items:center;"><i
                                                class='bx bx-file me-2' style="font-size: 20px;"></i> <span
                                                style="display: flex; flex-direction:column; font-size:18px;"> Description
                                                <span
                                                    style="color: gray; font-size:14px; "class="Branch-Description"></span></span>
                                        </li>


                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="row">
                                <div class="col">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title position-relative"
                                                style="border-bottom: 4px solid rgb(17, 17, 185); padding-bottom:20px;">
                                                Company details<span class="position-absolute top-0 end-0 ">
                                                    <button class="btn btn-primary" id="editfromModal"><i
                                                            class='bx bxs-edit'></i></button></span></h5>
                                            <ul Class="list-group list-group-flush">
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style="font-size:18px;"> Branch Id
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Branch-id"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"><span
                                                        style=" font-size:18px;"> Branch Name
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Branch-name"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style=" font-size:18px;">Phone Number
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Branch-phone"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style=" font-size:18px;">Email
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Branch-Email"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style=" font-size:18px;">Website
                                                        <span style="color: gray; font-size:14px; "><a href=""
                                                                class="Branch-website"></a></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style=" font-size:18px;">Invoice To
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Invoice-to"></span></span>
                                                </li>


                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title position-relative"
                                                style="border-bottom: 4px solid rgb(17, 17, 185); padding-bottom:20px;">
                                                Address details</h5>
                                            <ul Class="list-group list-group-flush">
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style="font-size:18px;"> Street
                                                        <span style="color: gray; font-size:14px;"
                                                            class="Branch-street"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"><span
                                                        style=" font-size:18px;"> Subrub
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Branch-subrub"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style=" font-size:18px;">Postcode
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Branch-postcode"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style=" font-size:18px;">state
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Branch-state"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style=" font-size:18px;">country
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Branch-country"></span></span>
                                                </li>




                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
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

            $('#editfromModal').click(function(){
                const ModalBranchId= $(this).val();
                $('.edit-branch').val(ModalBranchId);
                $('#view_modal').modal('hide');
                $('.edit-branch').trigger('click');
            });
            $('.deletebranch').click(function() {

                const branchId = $(this).val();
                $("#deletebutton").attr("href", "/branchDelete/" + branchId);

            })
            $('.edit-branch').click(function() {
                const branchId = $(this).val();

                $.ajax({
                    type: 'GET',
                    url: "/editBranch/" + branchId,
                    success: function(response) {
                        $('#Branch-id').val(response.branch.id);
                        $('#Branch-name').val(response.branch.name);
                        $('#Branch-phone').val(response.branch.phone);
                        $('#Branch-Email').val(response.branch.email);
                        $('#Branch-website').val(response.branch.website);
                        $('#Branch-street').val(response.branch.street);
                        $('#Branch-subrub').val(response.branch.subrub);
                        $('#Branch-state').val(response.branch.state);
                        $('#Branch-postcode').val(response.branch.postcode);
                        $('#Branch-country').val(response.branch.country);
                        $('#Invoice-to').val(response.branch.invoice);
                        $('#Agent-Description').val(response.branch.agent);
                    }

                })
            })
            $('.view-branch').click(function() {
                const branchId = $(this).val();

                $.ajax({
                    type: 'GET',
                    url: "/viewBranch/" + branchId,
                    success: function(response) {

                        $('.Branch-id').text(response.branch.id);
                        $('#editfromModal').val(response.branch.id);
                        $('.Branch-name').text(response.branch.name);
                        $('.Branch-phone').text(response.branch.phone);
                        $('.Branch-Email').text(response.branch.email);
                        $('.Branch-website').text(response.branch.website);
                        $('.Branch-website').attr('href', response.branch.website);
                        $('.Branch-street').text(response.branch.street);
                        $('.Branch-subrub').text(response.branch.subrub);
                        $('.Branch-state').text(response.branch.state);
                        $('.Branch-postcode').text(response.branch.postcode);
                        $('.Branch-country').text(response.branch.country);
                        $('.Invoice-to').text(response.branch.invoice);
                        $('.Branch-Description').text(response.branch.agent);
                        $('.Branch-created').text(response.branch.created_at);


                    }

                })
            })
            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            })
            $('#closeDelete').click(function() {
                $('#deleteBranch').modal('hide');
            })
            @if(session('show'))
            $('#addLead').modal('show');
            @endif
        })
    </script>
@endsection
