@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div>
                    <span>
                        @if ($errors->any())
                            <h5 style="color: red;">{{ $errors->first() }}</h5>
                        @endif
                        @if (Session::has('message'))
                            <div class="alert alert-info">{{ Session::get('message') }}</div>
                        @endif
                    </span>
                </div>
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-mobile'></i>
                        </span> Contacts
                    </h3>
                </div>
                <div class="col text-end">

                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Contacts</li>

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
                                <a href="/contact/search">
                                    <button
                                        class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded">Advanced Search</button>
                                </a>
                            </li>
                            <li class="list-inline-item">
                                <button
                                    class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                    id="add-task" data-bs-toggle="modal" data-bs-target="#import_contact">Import
                                    Contact</button>
                            </li>
                            <li class="list-inline-item">
                                <button
                                    class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                    id="add-task" data-bs-toggle="modal" data-bs-target="#addLead">New
                                    Contact</button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            {{-- <div class="alert alert-success" id="showOrHide">
                <strong id="messageCopy"></strong>
            </div> --}}

            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-0">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-nowrap custom-table mb-0 customDatatable" >
                                    <thead>
                                        <th><label class="container-checkbox">
                                                <input type="checkbox" name=""  id ="select_all">
                                                <span class="checkmark"></span>
                                            </label>
                                        </th>
                                        <th>ID</th>
                                        <th>Added Date</th>
                                        <th> Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>DOB</th>
                                        <th>country</th>
                                        <th>Referred By</th>
                                        <th>Added By</th>
                                        <th>branch</th>
                                        <th>stage</th>
                                        <th class="text-middle">Actions</th>
                                    </thead>
                                    <tbody>
                                        @foreach ($contacts as $row)
                                            <tr>
                                                <td class="text-start checkbox">
                                                    <label class="container-checkbox">
                                                        <input type="checkbox" name="Checkbox[]" class="contactCheckbox" value="{{$row->id}}">
                                                        <span class="checkmark"></span>
                                                    </label>
                                                </td>
                                                <td> {{ $row->id }} </td>
                                                <td> {{date('d/m/Y',strtotime($row->created_at))  }} </td>
                                                <td>{{ $row->firstName }} {{ $row->middleName }} {{ $row->lastName }}
                                                </td>
                                                <td>{{ $row->phoneNumber }} </td>
                                                <td>{{ $row->emailAddress }} </td>
                                                <td>{{ $row->dateOfBirth }} </td>
                                                <td>{{ $row->country }} </td>
                                                <td>{{ $row->referredBy }} </td>
                                                <td>{{ $row->Addedby }} </td>
                                                 <td>{{ $row->branch }} </td>
                                                <td>@if($row->status === 0)
                                                    New Lead
                                                    @elseif($row->status === 1)
                                                    Follow Up
                                                     @elseif($row->status === 2)
                                                     Clients
                                                      @elseif($row->status === 3)
                                                      Closed
                                                      @endif
                                                </td>




                                                <td class="text-center">
                                                    <div class="dropdown dropdown-action">
                                                        <a href="" class="action-icon dropdown-toggle"
                                                            data-bs-toggle="dropdown" aria-expanded="false"><i
                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                        <div class="dropdown-menu dropdown-menu-right">


                                                            <a class="dropdown-item"
                                                                href="/clientView/{{ $row->id }}">View</a>

                                                            <button type="button" value="{{ $row->id }}"
                                                                class="dropdown-item clientEdit"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editlead">Edit</button>
                                                            <button class="dropdown-item clientDelete"
                                                             value="{{$row->id}}">Delete</button>
                                                             @if($row->status === 0)
                                                             <button class="dropdown-item leadsIdEdit" data-bs-toggle="modal" data-bs-target="#followupmodal"
                                                             value="{{$row->id}}"> Add To Follow up</button>
                                                    @elseif($row->status === 1)
                                                    <button class="dropdown-item clientConvert"
                                                    value="{{$row->id}}">Convert to client</button>
                                                    <button class="dropdown-item clientClosed"
                                                    value="{{$row->id}}">convert to closed</button>
                                                     @elseif($row->status === 2)
                                                     <button class="dropdown-item clientClosed"
                                                             value="{{$row->id}}">Convert to closed</button>
                                                      @elseif($row->status === 3)
                                                      <button class="dropdown-item reopenLead"
                                                      value="{{$row->id}}">Reopen Lead</button>
                                                      @else
                                                      <button class="dropdown-item reopenLead"
                                                      value="{{$row->id}}"> Convert to New Lead</button>
                                                      @endif

                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                            </div>
                            <div class="row mt-4">
                                <div class="col-md-4">
                                    <form action="lead/multiple/stage" method="post" id="stageForm">
                                        @method('put')
                                        @csrf
                                        <input type="hidden" name="checkbox" id="checkboxval">
                                    <div class="d-flex">
                                        <span class="text-white bg-primary pt-2 ps-2 pe-2 pb-2" style="border-radius: 5px 0px 0px 5px;">Convert </span>
                                        <select name="stage" id="" class="form-control">
                                            <option value="0"> New lead</option>
                                            <option value="1">Follow up</option>
                                            <option value="2"> Clients</option>
                                            <option value="3"> Closed</option>
                                        </select>
                                        <button type="submit" class="bg-success text-white" style="border: none; border-radius:0px 5px 5px 0px;">Apply</button>
                                    </div>
                                </form>
                                </div>
                                <div class="col-md-4">
                                    <form action="lead/multiple/assign" method="post" id="userForm">
                                        @method('put')
                                        @csrf
                                        <input type="hidden" name="checkbox" id="checkboxvalassign">
                                    <div class="d-flex">
                                        <span class="text-white bg-primary pt-2 ps-2 pe-2 pb-2" style="border-radius: 5px 0px 0px 5px; ">Assign </span>
                                        <select name="" id="" class="form-control">
                                            @foreach ($user as $userbottom )
                                                <option value="{{$userbottom->userName}}">{{$userbottom->userName}}</option>
                                            @endforeach
                                        </select>
                                        <button class="bg-success text-white" style="border: none; border-radius:0px 5px 5px 0px;">Apply</button>
                                    </div>
                                    </form>
                                </div>
                                <div class="col-md-4">
                                    <form action="lead/multiple/branch" method="post" id="branchForm">
                                        @method('put')
                                        @csrf
                                        <input type="hidden" name="checkbox" id="checkboxvalbranch">
                                    <div class="d-flex">
                                        <span class="text-white bg-primary pt-2 ps-2 pe-2 pb-2" style="border-radius: 5px 0px 0px 5px;">Branch </span>
                                        <select name="branch" id="" class="form-control">
                                            <option value="Head Office"> Head Office</option>
                                            @foreach ($branch as $branchbottom )
                                                <option value="{{$branchbottom->name}}">{{$branchbottom->name}}</option>
                                            @endforeach
                                        </select>
                                        <button class="bg-success text-white" style="border: none; border-radius:0px 5px 5px 0px;">Apply</button>
                                    </div>
                                    </form>
                                </div>


                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>



    <div class="modal right fade" id="addLead" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Contacts</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="/contacts">
                                @csrf
                                <h4>Lead/Contacts Details</h4>
                                <div class="form-group row">
                                    <div class="col-sm">
                                        <label class="col-form-label"> First Name <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="Fname"
                                            placeholder="First Name" value="{{ old('Fname') }}">
                                        @error('Fname')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm">
                                        <label class="col-form-label">Middle Name</label>
                                        <input class="form-control" type="text" name="Mname"
                                            placeholder="Middle Name (if any)" value="{{ old('Mname') }}">
                                    </div>
                                    <div class="col-sm">
                                        <label class="col-form-label">Last Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="Lname"
                                            placeholder="Last Name" value="{{ old('Lname') }}">
                                        @error('Lname')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>


                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Email <span class="text-danger">*</span></label>
                                        <input class="form-control" type="email" name="email" placeholder="Email "
                                            value="{{ old('email') }}">
                                        @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Phone <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="phone" placeholder="phone"
                                            value="{{ old('phone') }}">
                                        @error('phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Dob </label>
                                        <input class="form-control" type="date" name="dob" placeholder="dob"
                                            value="{{ old('dob') }}">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Sex <span class="text-danger">*</span></label>
                                        <div class="col">
                                            <input type="radio" name="sex" value="Male"
                                                @if (old('sex') === 'Male') checked
                                        @else
                                        checked @endif>
                                            <label class="col-form-label"> Male</label>
                                            <input type="radio" name="sex" value="Female"
                                                @if (old('sex') === 'Female') checked @endif>
                                            <label class="col-form-label"> Female</label>
                                        </div>
                                        @error('sex')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Passport No.</label>
                                        <input class="form-control" type="text" name="Passport"
                                            placeholder="Passport No." value="{{ old('Passport') }}">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Referred by</label>
                                        <input class="form-control" type="text" name="Referred"
                                            placeholder="Referred By" value="{{ old('Referred') }}">
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Branch</label>
                                        <select class="form-control" name="branch" value="{{ old('branch') }}">
                                            <option value="Head Office">Head Office</option>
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
                                        <select class="form-control" name="marketingManager"
                                            value="{{ old('marketingManager') }}">
                                            <option value="">None</option>
                                            @foreach ($users as $usersEdit)
                                                <option value="{{ $usersEdit->userName }}">
                                                    {{ $usersEdit->firstName . $usersEdit->middleName . $usersEdit->lastName }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">Do you currently hold / Have you held
                                            a visa for your intended country of visit.</label>
                                        <input type="radio" name="visahold" id="" value="1"
                                            class="me-1" @if (old('visahold') === '1') checked @endif><label
                                            for="">Yes</label>
                                        <input type="radio" name="visahold" id="" value="0"
                                            class="me-1"
                                            @if (old('visahold') === '0') checked
                                        @else
                                        checked @endif><label
                                            for="">No</label>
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
                                            value="{{ old('street') }}">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Subrub<span class="text-danger"></span></label>
                                        <input class="form-control" type="text" name="subrub" placeholder="subrub"
                                            value="{{ old('subrub') }}">
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> state <span class="text-danger"></span></label>
                                        <input class="form-control" type="text" name="state" placeholder="state "
                                            value="{{ old('state') }}">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Postcode <span class="text-danger"></span></label>
                                        <input class="form-control" type="text" name="postcode"
                                            placeholder="Postcode" value="{{ old('postcode') }}">
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Country</label>
                                        <select class="form-control" name="country" value="{{ old('country') }}">
                                            <option value="">Select Country</option>
                                            @foreach ($country as $countriesedit)
                                                <option value="{{ $countriesedit->name }}">{{ $countriesedit->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Category</label>
                                        <select class="form-control" name="category" value="{{ old('category') }}">
                                            <option value="">None</option>
                                            @foreach ($category as $categoriesedit)
                                                <option value="{{ $categoriesedit->title }}">
                                                    {{ $categoriesedit->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <h4>Description</h4>
                                <div class="form-group row">
                                    <div class="col">
                                        <label class="col-form-label">Description</label>
                                        <textarea name="description" class="form-control" style="resize: none;" placeholder="Description"
                                            value="{{ old('description') }}"></textarea>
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
    {{-- for editing lead --}}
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
                                            <option value="Head Office">Head Office</option>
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
    <div class="modal fade" id="action" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <p id="actionp"></p>
                </div>
                <div class="modal-footer">
                    <a id="actionbtn" class="btn btn-primary">Yes</a>
                    <button type="button" id="colseaction" class="btn btn-secondary"
                        data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal right fade" id="import_contact" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <button type="button" class="close md-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Import Contact</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form action="{{ route('import') }}" method="POST" enctype="multipart/form-data"
                                onsubmit="return requiredFileImport();">
                                @csrf
                                <h4>File</h4>

                                <div class="form-group ">
                                    <label class="col-form-label">File <span class="text-danger">*</span></label>
                                    <input class="form-control" name="file" type="file" placeholder="Prefix"
                                        class="custom-file-input" id="file" />
                                </div>

                                <div class="text-center py-3">
                                    <button type="submit" class="btn btn-secondary btn-rounded">Import Contacts</button>
                                    <button type="button" class="btn btn-secondary btn-rounded">Cancel</button>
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
                    <p id="showSuccess">{{ session('status') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" id="closeAlert" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="followupmodal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    Add to follow up
                </div>
                <div class="modal-body">
                    <div class="row bg-light">
                        <div class="col">
                            <div class="row">
                                <div class="col">

                                    <p>Client Id <span>:</span><span class="clientId"></span> </p>
                                </div>
                                <div class="col">

                                    <p>Email <span>:</span><span id="clientEmail"></span></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">

                                    <p>Name <span>:</span><span id="clientName"></span> </p>
                                </div>
                                <div class="col">

                                    <p>Phone <span>:</span><span id="clientPhone"></span> </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <h5><b>Do you want to assign/update user?</b></h5>
                            <div class="form-group">
                                <input type="radio" name="assign" id="assignedyes" class="me-1"
                                    value="1"><label for="">Yes</label>
                                <input type="radio" name="assign" id="assignedno" class="me-1"
                                    value="0"checked><label for="">No</label>
                            </div>
                        </div>
                    </div>
                    <form action="/followup" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" class="clientId">
                        <div class="row " id="assignuserfollow">
                            <div class="form-group">
                                <label for="" class="form-label">Users</label>
                                <select name="assignUsers" id="usershome" class="form-control">
                                    <option value="">None</option>
                                    @foreach ($user as $usersAssign)
                                        <option value="{{ $usersAssign->userName }}">{{ $usersAssign->userName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="" class="form-label">Note</label>
                                <textarea name="note" id="notehome" class="form-control" style="resize: none;" placeholder="note"></textarea>
                            </div>
                            <div class="form-group">
                                <input type="checkbox" id="followCheckedithome"> Set followup Date and Time
                            </div>
                            <div class="form-group" id="followupAssignedithome">
                                <label for="" class="form-label">
                                    Follow Up Date and Time
                                </label>
                                <br>
                                <label for="" class="form-label">
                                    Date
                                </label>
                                <input type="date" name="followupDate" id="followupDatehome" class="form-control">
                                <label for="" class="form-label">
                                    Time
                                </label>
                                <input type="time" name="followupTime" id="followupTimehome"
                                    class="form-control">
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Follow up category</label>
                            <select name="category" id="categoryhome" class="form-control">
                                @foreach ($category as $categoriesFollow)
                                    <option value="{{ $categoriesFollow->title }}">{{ $categoriesFollow->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" type="submit">Yes</button>
                    <button type="button" id="closefollowup" class="btn btn-secondary"
                        data-dismiss="modal">Close</button>
                </div>
            </div>
            </form>
        </div>
    </div>

    <script>
        function importValidation() {
            var myTextBox = document.getElementById('file');
            var contents = $('#file');
            var value = myTextBox.value;
            if ((value) == "") {
                myTextBox.style.backgroundColor = '#FFCCCC';
                myTextBox.style.borderColor = 'red';
            } else {
                myTextBox.style.borderColor = '#ced4da';
                myTextBox.style.backgroundColor = 'white';
                $(contents).parent().next(".validation").remove();
            }

        }

        // For Add Contact Validation Ends Here
        $(document).ready(function() {
            @if (session('show'))
                @if(session('show') === "Add")
                $('#addLead').modal('show');
                @elseif (session('show') === "Import")
                $('#import_contact').modal('show');
                @endif
            @endif
            @if (session('status'))
            $('#success').modal('show');
            @endif

             //for fetching client data using ajax
            $('.clientEdit').click(function() {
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
            //for reopen leads
            $('.reopenLead').click(function() {
                $("#action").modal('show');
                $('#actionbtn').attr('href', "/reopenLead/" + $(this).val());
                $('#actionp').text('Do you really want to ' + $(this).text() + ".")
            });
            $('.clientDelete').click(function() {
                $("#action").modal('show');
                $('#actionp').text('Do you really want to Delete Client ?')
                $('#actionbtn').attr('href', "/clientDelete/" + $(this).val());
            });
            $('#closeAlert').click(function(){
            $('#success').modal('hide');
            });


        $('.clientConvert').click(function() {
                $("#action").modal('show');
                $('#actionbtn').attr('href', "/clientConvert/" + $(this).val());
                $('#actionp').text('Do you really want to ' + $(this).text() + "?")
            })
            $("#colseaction").click(function() {
                $('#action').modal('hide');
            });
            $('.clientClosed').click(function() {
                $("#action").modal('show');
                $('#actionbtn').attr('href', "/clientClosed/" + $(this).val());
                $('#actionp').text('Do you really want to ' + $(this).text() + "?")
            })
            $('.reopenLead').click(function() {
                $("#action").modal('show');
                $('#actionbtn').attr('href', "/reopenLead/" + $(this).val());
                $('#actionp').text('Do you really want to ' + $(this).text() + "?")
            });
            $('#followupAssign').hide();
            $('#followCheck').change(function() {
                var followCheck = $('#followCheck').prop('checked');
                if (followCheck == true) {
                    $('#followupAssign').show();
                } else {
                    $('#followupAssign').hide();
                }
            });
            $('.leadsIdEdit').click(function() {
                $('#leadidedit').val($(this).val());
                $.ajax({
                    type: 'GET',
                    url: "/editLead/" + $(this).val(),
                    success: function(response) {
                        $('#User').val(response.lead.assignedTo);
                        $('#note').val(response.lead.Note);
                        if (response.lead.followup != null) {
                            $('#followCheckedit').prop('checked', true);
                            $('#followupAssignedit').show();
                            var datetime = (response.lead.followup).split(' ');
                            $('#followupTime').val(datetime[1]);
                            $('#followupDate').val(datetime[0]);

                        } else {
                            $('#followCheckedit').prop('checked', false);
                            $('#followupAssignedit').hide();
                            $('#followupTime').val('');
                            $('#followupDate').val('');
                        }



                    }
                });
            });
            let checkboxvalue = [];
            $('#select_all').click(function(){
                let checked = $('#select_all').is(':checked');
                if(checked == true){
                    $('.contactCheckbox').prop('checked',false);
                    checkboxvalue.splice(0, checkboxvalue.length);
                    $('.contactCheckbox').prop('checked',true);
                    let contactcheckbox = $('.contactCheckbox');
                    for(let i =0; i<contactcheckbox.length; i++){

                        checkboxvalue.push($('.contactCheckbox:eq('+i+')').val());


                    }

                }else{
                    $('.contactCheckbox').prop('checked',false);
                    checkboxvalue.splice(0, checkboxvalue.length);


                }

            });
            $('.contactCheckbox').click(function(){
                $('#select_all').prop('checked',false);
                if($(this).is(':checked') == true){
                    checkboxvalue.push($(this).val());


                }else{
                   let index = checkboxvalue.indexOf($(this).val())
                    checkboxvalue.splice(index,1);


                }
            });
            $('#stageForm').submit(function(e){
                // e.preventDefault();
                if(checkboxvalue.length > 0){
                    $('#checkboxval').val(checkboxvalue.toString());
                    // $(this).submit();

                }else{
                    e.preventDefault();
                    toastr.options = {
                                "closeButton": true,
                                "debug": false,
                                "newestOnTop": false,
                                "progressBar": true,
                                "positionClass": "toast-top-right",
                                "preventDuplicates": false,
                                "onclick": null,
                                "showDuration": "300",
                                "hideDuration": "1000",
                                "timeOut": "5000",
                                "extendedTimeOut": "1000",
                                "showEasing": "swing",
                                "hideEasing": "linear",
                                "showMethod": "fadeIn",
                                "hideMethod": "fadeOut"
                            }

                            toastr["error"]('Please check any one stage checkbox to proceed.');
                }
            });
            $('#userForm').submit(function(e){
                if(checkboxvalue.length > 0){
                    $('#checkboxvalassign').val(checkboxvalue.toString());

                }else{
                    e.preventDefault();
                    toastr.options = {
                                "closeButton": true,
                                "debug": false,
                                "newestOnTop": false,
                                "progressBar": true,
                                "positionClass": "toast-top-right",
                                "preventDuplicates": false,
                                "onclick": null,
                                "showDuration": "300",
                                "hideDuration": "1000",
                                "timeOut": "5000",
                                "extendedTimeOut": "1000",
                                "showEasing": "swing",
                                "hideEasing": "linear",
                                "showMethod": "fadeIn",
                                "hideMethod": "fadeOut"
                            }

                            toastr["error"]('Please check any one stage checkbox to proceed.');
                }
            });
            $('#branchForm').submit(function(e){
                if(checkboxvalue.length > 0){
                    $('#checkboxvalbranch').val(checkboxvalue.toString());


                }else{
                    e.preventDefault();
                    toastr.options = {
                                "closeButton": true,
                                "debug": false,
                                "newestOnTop": false,
                                "progressBar": true,
                                "positionClass": "toast-top-right",
                                "preventDuplicates": false,
                                "onclick": null,
                                "showDuration": "300",
                                "hideDuration": "1000",
                                "timeOut": "5000",
                                "extendedTimeOut": "1000",
                                "showEasing": "swing",
                                "hideEasing": "linear",
                                "showMethod": "fadeIn",
                                "hideMethod": "fadeOut"
                            }

                            toastr["error"]('Please check any one stage checkbox to proceed.');
                }
            });
        });


    </script>
    <script>
        var requiredFileImport = function(elementId) {
            var myTextBo = document.getElementById('file');
            var content = $('#file');
            var valid = true;
            if (!$(content).val()) {
                $(content).css('border-color', 'red');
                if ($(content).parent().next(".validation").length == 0) // only add if not added
                {
                    valid = false;
                }
                $(content).focus();
                focusSet = true;
                valid = false;
            }
            var validExts = new Array(".xlsx", ".xls");
            var fileExt = myTextBo.value;
            fileExt = fileExt.substring(fileExt.lastIndexOf('.'));
            if (validExts.indexOf(fileExt) < 0) {
                alert("Invalid file selected, valid files are of " +
                    validExts.toString() + " types.");
                valid = false;
            }
    
            return valid;
        };
    </script>
@endsection
