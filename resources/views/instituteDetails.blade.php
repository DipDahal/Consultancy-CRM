@extends('layouts.main')
@section('mainContainer')
    <style>
        .info {
            background-color: #e7f3fe;
            border-left: 6px solid #2196F3;
            height: 100px;
            padding: 20px;
        }
    </style>
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span> Institute
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="/institutes">Institute</a></li>
                        <li class="breadcrumb-item active">General Information</li>
                    </ul>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card mb-0">
                        <div class="card-body">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="dashboard-tab" data-bs-toggle="tab"
                                        data-bs-target="#dashboard" type="button" role="tab" aria-controls="home"
                                        aria-selected="true">Dashboard</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="courses-tab" data-bs-toggle="tab" data-bs-target="#courses"
                                        type="button" role="tab" aria-controls="courses"
                                        aria-selected="false">Courses</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="intakes-tab" data-bs-toggle="tab" data-bs-target="#intakes"
                                        type="button" role="tab" aria-controls="intakes"
                                        aria-selected="false">Intakes</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="requirements-tab" data-bs-toggle="tab"
                                        data-bs-target="#requirements" type="button" role="tab"
                                        aria-controls="requirements" aria-selected="false">Requirements</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="document-tab" data-bs-toggle="tab"
                                        data-bs-target="#document" type="button" role="tab" aria-controls="document"
                                        aria-selected="false">Documents</button>
                                </li>
                                {{-- <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="notes-tab" data-bs-toggle="tab" data-bs-target="#notes"
                                        type="button" role="tab" aria-controls="notes"
                                        aria-selected="false">Notes</button>
                                </li> --}}
                            </ul>
                            <div class="tab-content  bg-light" id="myTabContent">
                                <div class="tab-pane fade show active " id="dashboard" role="tabpanel"
                                    aria-labelledby="dashboard-tab">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="card" style="width: 18rem;">
                                                <div class="card-body">
                                                    <h5 class="card-title position-relative"
                                                        style="border-bottom: 4px solid rgb(17, 17, 185); padding-bottom:20px;">
                                                        General Information </h5>
                                                    <ul style="list-style: none; width:100%;"
                                                        class="flex justify-content-start">
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bx-radio-circle'></i> <span
                                                                style="display: flex; flex-direction:column;"> Institute Id
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ 'IN' . sprintf('%04d', $institute->id) }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-star'></i> <span
                                                                style="display: flex; flex-direction:column;"> Institute
                                                                Name <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->name }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-star-half'></i><span
                                                                style="display: flex; flex-direction:column;"> Short Name
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->shortName }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-phone'></i><span
                                                                style="display: flex; flex-direction:column;"> Phone No.
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->phoneNumber }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bx-desktop'></i><span
                                                                style="display: flex; flex-direction:column;"> Website<span
                                                                    style="color: gray; font-size:12px;"><a
                                                                        href="">{{ $institute->website }}</a></span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-file-blank'></i><span
                                                                style="display: flex; flex-direction:column;"> Invoice To
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->invoiceTo }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-calendar'></i><span
                                                                style="display: flex; flex-direction:column;"> Created At
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->created_at }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-user'></i><span
                                                                style="display: flex; flex-direction:column;"> Added
                                                                By<span
                                                                    style="color: gray; font-size:12px;">{{ $institute->addedBy }}</span></span>
                                                        </li>

                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-8">
                                            <div class="col">

                                            <div class="card card-margin">
                                                <div class="card-body">
                                                    <h5 class="card-title position-relative">Contact Person <span
                                                            class="position-absolute top-0 end-0 "> <button
                                                                class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                                                id="add-contact" data-bs-toggle="modal"
                                                                data-bs-target="#add_Contacts">Add
                                                                Contacts</button></span></h5>

                                                    <div class="table-responsive">
                                                        <table class="table table-striped table-nowrap custom-table mb-0"
                                                            id="datatable">
                                                            <thead>
                                                                <th>Name</th>
                                                                <th>Position</th>
                                                                <th>Phone Number</th>
                                                                <th>Additional Number</th>
                                                                <th>Email</th>
                                                                <th class="text-end">Actions</th>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($contactPerson as $row)
                                                                    <tr>

                                                                        <td>{{ $row['name'] }} </td>
                                                                        <td>{{ $row['position'] }} </td>
                                                                        <td>{{ $row['phoneOne'] }} </td>
                                                                        <td>{{ $row['phoneTwo'] }} </td>
                                                                        <td>{{ $row['email'] }} </td>
                                                                        <td class="text-center">
                                                                            <div class="dropdown dropdown-action">
                                                                                <a href=""
                                                                                    class="action-icon dropdown-toggle"
                                                                                    data-bs-toggle="dropdown"
                                                                                    aria-expanded="false"><i
                                                                                        class='bx bx-dots-vertical-rounded'></i></a>
                                                                                <div
                                                                                    class="dropdown-menu dropdown-menu-right">
                                                                                    <button type="button"
                                                                                        value="{{ $row['id'] }}"
                                                                                        class="dropdown-item editContact"
                                                                                        data-bs-toggle="modal"
                                                                                        data-bs-target="#edit_contacts">Edit</button>
                                                                                    <button
                                                                                        class="dropdown-item deleteContact"
                                                                                        data-bs-toggle="modal"
                                                                                        data-bs-target="#cancelTask"
                                                                                        value="{{ $row['id'] }}">Delete</button>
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
                                        <div class="col">
                                            <div class="card card-margin">
                                                <div class="card-body">
                                                    <h5 class="card-title position-relative">Institute Location<span
                                                            class="position-absolute top-0 end-0 "> <button
                                                                class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                                                id="add-location" data-bs-toggle="modal"
                                                                data-bs-target="#add_location">Add
                                                                Address</button></span></h5>

                                                    <div class="table-responsive">
                                                        <table class="table table-striped table-nowrap custom-table mb-0">
                                                            <thead>

                                                                <th>Address</th>
                                                                <th>state</th>
                                                                <th>Phone </th>
                                                                <th>Email</th>
                                                                <th class="text-end">Actions</th>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($location as $location )
                                                                <tr>
                                                                    <td>{{$location->street}}{{$location->subrub}}</td>
                                                                    <td>{{$location->state}}</td>
                                                                    <td>{{$location->phone}}</td>
                                                                    <td>{{$location->email}}</td>

                                                                        <td class="text-center">
                                                                            <div class="dropdown dropdown-action">
                                                                                <a href=""
                                                                                    class="action-icon dropdown-toggle"
                                                                                    data-bs-toggle="dropdown"
                                                                                    aria-expanded="false"><i
                                                                                        class='bx bx-dots-vertical-rounded'></i></a>
                                                                                <div
                                                                                    class="dropdown-menu dropdown-menu-right">
                                                                                    <button type="button"
                                                                                        value="{{ $location->id }}"
                                                                                        class="dropdown-item editlocation"
                                                                                        data-bs-toggle="modal"
                                                                                        data-bs-target="#edit_location">Edit</button>
                                                                                    <button
                                                                                        class="dropdown-item deletelocation"
                                                                                        data-bs-toggle="modal"
                                                                                        data-bs-target="#cancelTask"
                                                                                        value="{{ $location->id }}">Delete</button>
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


                                    <div class="row">
                                        <div class="col-6 col-md-4">
                                            <div class="card" style="width: 18rem;">
                                                <div class="card-body">
                                                    <h5 class="card-title position-relative"
                                                        style="border-bottom: 4px solid rgb(17, 17, 185); padding-bottom:20px;">
                                                        Super Agent<span class="position-absolute top-0 end-0 "> <button
                                                                class="btn btn-primary" data-bs-target="#superAgent" data-bs-toggle="modal">Add</button></span></h5>
                                                                @if (empty($super))
                                                                <div class="bg-light d-flex align-items-center justify-content-center" style="padding: 2rem">
                                                                    <p style="color: rgba(107, 204, 16, 0.973)">No Super Agent</p>
                                                                </div>
                                                                @else
                                                                    {{-- <table class="table table-striped table-nowrap  mb-0 ">
                                                                        <thead>
                                                                            <tr>
                                                                                <th></th>
                                                                                <th></th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach ($super as $super)
                                                                            <tr>
                                                                                <td>{{$super->name}}</td>
                                                                            </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table> --}}
                                                                    <ul style="margin-left: -1rem;">
                                                                        @foreach ($super as $super)
                                                                       <li class="d-flex justify-content-between" style="padding-top:0.5rem;padding-bottom:0.2rem; border-bottom:1px solid #eee; "><span>{{$super->name}}</span><span><button class="btn btn-danger btn-sm deleteAgent" style="font-size: 0.8rem;" data-bs-toggle="modal" data-bs-target="#cancelTask" value="{{$super->id}}"><i class='bx bxs-trash'></i></button></span></li>
                                                                       @endforeach
                                                                    </ul>
                                                                @endif

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="courses" role="tabpanel" aria-labelledby="profile-tab">
                                    <div class="row">
                                        <div class="col-6 col-md-4">
                                            <div class="card" style="width: 18rem;">
                                                <div class="card-body">
                                                    <h5 class="card-title position-relative"
                                                        style="border-bottom: 4px solid rgb(17, 17, 185); padding-bottom:20px;">
                                                        General Information </h5>
                                                    <ul style="list-style: none; width:100%;"
                                                        class="flex justify-content-start">
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bx-radio-circle'></i> <span
                                                                style="display: flex; flex-direction:column;"> Institute Id
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ 'IN' . sprintf('%04d', $institute->id) }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-star'></i> <span
                                                                style="display: flex; flex-direction:column;"> Institute
                                                                Name <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->name }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-star-half'></i><span
                                                                style="display: flex; flex-direction:column;"> Short Name
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->shortName }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-phone'></i><span
                                                                style="display: flex; flex-direction:column;"> Phone No.
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->phoneNumber }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bx-desktop'></i><span
                                                                style="display: flex; flex-direction:column;"> Website<span
                                                                    style="color: gray; font-size:12px;"><a
                                                                        href="">{{ $institute->website }}</a></span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-file-blank'></i><span
                                                                style="display: flex; flex-direction:column;"> Invoice To
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->invoiceTo }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-calendar'></i><span
                                                                style="display: flex; flex-direction:column;"> Created At
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->created_at }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-user'></i><span
                                                                style="display: flex; flex-direction:column;"> Added
                                                                By<span
                                                                    style="color: gray; font-size:12px;">{{ $institute->addedBy }}</span></span>
                                                        </li>

                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="card card-margin">
                                                <div class="card-body">
                                                    <h5 class="card-title position-relative">Manage Courses <span
                                                            class="position-absolute top-0 end-0 "> <button
                                                                class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                                                id="add-Courses" data-bs-toggle="modal"
                                                                data-bs-target="#add_Courses">Add
                                                                New Courses</button></span></h5>

                                                    <div class="table-responsive">
                                                        <table class="table table-striped table-nowrap custom-table mb-0"
                                                            id="datatable1">
                                                            <thead>
                                                                <th><label class="container-checkbox">
                                                                        <input type="checkbox" name="category_all"
                                                                            class="select_all">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </th>
                                                                <th>Course Name</th>
                                                                <th>Level</th>
                                                                <th>Tution Fee</th>
                                                                <th>Fee for coe</th>
                                                                <th>Com %</th>
                                                                <th>Merge Course</th>
                                                                <th class="text-end">Actions</th>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($courses as $row)
                                                                    <tr>
                                                                        <td class="text-start checkbox">
                                                                            <label class="container-checkbox">
                                                                                <input type="checkbox">
                                                                                <span class="checkmark"></span>
                                                                            </label>
                                                                        </td>

                                                                        <td>{{ $row['courseName'] }} </td>
                                                                        <td>{{ $row['level'] }} </td>
                                                                        <td>{{ $row['tutionFee'] }} </td>
                                                                        <td>{{ $row['feeForCoe'] }} </td>
                                                                        <td>{{ $row['commission'] }} </td>
                                                                        <td>{{ $row['mergeCourse'] }} </td>
                                                                        <td class="text-center">
                                                                            <div class="dropdown dropdown-action">
                                                                                <a href=""
                                                                                    class="action-icon dropdown-toggle"
                                                                                    data-bs-toggle="dropdown"
                                                                                    aria-expanded="false"><i
                                                                                        class='bx bx-dots-vertical-rounded'></i></a>
                                                                                <div
                                                                                    class="dropdown-menu dropdown-menu-right">
                                                                                    <button type="button"
                                                                                        value="{{ $row['id'] }}"
                                                                                        class="dropdown-item editCourse"
                                                                                        id=""
                                                                                        data-bs-toggle="modal"
                                                                                        data-bs-target="#edit_course">Edit</button>
                                                                                    <button class="dropdown-item deleteCourse" data-bs-toggle="modal" data-bs-target="#cancelTask" value="{{$row['id']}}">Delete</button>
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
                                <div class="tab-pane fade" id="intakes" role="tabpanel" aria-labelledby="intakes-tab">
                                    <div class="row">
                                        <div class="col-6 col-md-4">
                                            <div class="card" style="width: 18rem;">
                                                <div class="card-body">
                                                    <h5 class="card-title position-relative"
                                                        style="border-bottom: 4px solid rgb(17, 17, 185); padding-bottom:20px;">
                                                        General Information </h5>
                                                    <ul style="list-style: none; width:100%;"
                                                        class="flex justify-content-start">
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bx-radio-circle'></i> <span
                                                                style="display: flex; flex-direction:column;"> Institute Id
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ 'IN' . sprintf('%04d', $institute->id) }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-star'></i> <span
                                                                style="display: flex; flex-direction:column;"> Institute
                                                                Name <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->name }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-star-half'></i><span
                                                                style="display: flex; flex-direction:column;"> Short Name
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->shortName }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-phone'></i><span
                                                                style="display: flex; flex-direction:column;"> Phone No.
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->phoneNumber }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bx-desktop'></i><span
                                                                style="display: flex; flex-direction:column;"> Website<span
                                                                    style="color: gray; font-size:12px;"><a
                                                                        href="">{{ $institute->website }}</a></span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-file-blank'></i><span
                                                                style="display: flex; flex-direction:column;"> Invoice To
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->invoiceTo }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-calendar'></i><span
                                                                style="display: flex; flex-direction:column;"> Created At
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->created_at }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-user'></i><span
                                                                style="display: flex; flex-direction:column;"> Added
                                                                By<span
                                                                    style="color: gray; font-size:12px;">{{ $institute->addedBy }}</span></span>
                                                        </li>

                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="card card-margin">
                                                <div class="card-body">
                                                    <h5 class="card-title position-relative">Manage Intakes <span
                                                            class="position-absolute top-0 end-0 "> <button
                                                                class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                                                id="add-Intakes" data-bs-toggle="modal"
                                                                data-bs-target="#add_Intakes">Add New
                                                                Intakes</button></span></h5>

                                                    <div class="table-responsive">
                                                        <table class="table table-striped table-nowrap custom-table mb-0"
                                                            id="datatable2">
                                                            <thead>
                                                                <th><label class="container-checkbox">
                                                                        <input type="checkbox" name="category_all"
                                                                            class="select_all">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </th>

                                                                <th>Intake Date</th>
                                                                <th>Merge Intake</th>
                                                                <th>Description</th>
                                                                <th class="text-end">Actions</th>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($intake as $row)
                                                                    <tr>
                                                                        <td class="text-start checkbox">
                                                                            <label class="container-checkbox">
                                                                                <input type="checkbox">
                                                                                <span class="checkmark"></span>
                                                                            </label>
                                                                        </td>

                                                                        <td>{{ $row['intakeDate'] }} </td>
                                                                        <td>{{ $row['mergeIntake'] }} </td>
                                                                        <td>{{ $row['description'] }} </td>
                                                                        <td class="text-center">
                                                                            <div class="dropdown dropdown-action">
                                                                                <a href=""
                                                                                    class="action-icon dropdown-toggle"
                                                                                    data-bs-toggle="dropdown"
                                                                                    aria-expanded="false"><i
                                                                                        class='bx bx-dots-vertical-rounded'></i></a>
                                                                                <div
                                                                                    class="dropdown-menu dropdown-menu-right">
                                                                                    <button type="button"
                                                                                        value="{{ $row['id'] }}"
                                                                                        class="dropdown-item editIntake"
                                                                                        id=""
                                                                                        data-bs-toggle="modal"
                                                                                        data-bs-target="#edit_intake">Edit</button>
                                                                                    <button class="dropdown-item deleteIntake" data-bs-toggle="modal" data-bs-target="#cancelTask" value="{{$row['id']}}">Delete</button>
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
                                <div class="tab-pane fade" id="requirements" role="tabpanel"
                                    aria-labelledby="requirements-tab">
                                    <div class="row">
                                        <div class="col-6 col-md-4">
                                            <div class="card" style="width: 18rem;">
                                                <div class="card-body">
                                                    <h5 class="card-title position-relative"
                                                        style="border-bottom: 4px solid rgb(17, 17, 185); padding-bottom:20px;">
                                                        General Information </h5>
                                                    <ul style="list-style: none; width:100%;"
                                                        class="flex justify-content-start">
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bx-radio-circle'></i> <span
                                                                style="display: flex; flex-direction:column;"> Institute Id
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ 'IN' . sprintf('%04d', $institute->id) }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-star'></i> <span
                                                                style="display: flex; flex-direction:column;"> Institute
                                                                Name <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->name }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-star-half'></i><span
                                                                style="display: flex; flex-direction:column;"> Short Name
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->shortName }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-phone'></i><span
                                                                style="display: flex; flex-direction:column;"> Phone No.
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->phoneNumber }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bx-desktop'></i><span
                                                                style="display: flex; flex-direction:column;"> Website<span
                                                                    style="color: gray; font-size:12px;"><a
                                                                        href="">{{ $institute->website }}</a></span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-file-blank'></i><span
                                                                style="display: flex; flex-direction:column;"> Invoice To
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->invoiceTo }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-calendar'></i><span
                                                                style="display: flex; flex-direction:column;"> Created At
                                                                <span
                                                                    style="color: gray; font-size:12px;">{{ $institute->created_at }}</span></span>
                                                        </li>
                                                        <li style="display: flex; flex-direction:row;"><i
                                                                class='bx bxs-user'></i><span
                                                                style="display: flex; flex-direction:column;"> Added
                                                                By<span
                                                                    style="color: gray; font-size:12px;">{{ $institute->addedBy }}</span></span>
                                                        </li>

                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="card card-margin">
                                                <div class="card-body">
                                                    <h5 class="card-title position-relative">Requirements</h5>
                                                    <form method="POST" action="{{ url('/addRequirements') }}">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{$institute->id}}">
                                                        <div class="form-group">
                                                            <label class="col-form-label"> Turnaround Time <span
                                                                    class="text-danger">*</span></label>
                                                            <textarea class="form-control" name="turnAroundTime" id="turnaround" cols="30" rows="10"
                                                                style="resize:none;" ></textarea>
                                                            <script>
                                                                CKEDITOR.replace('turnaround');

                                                            </script>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-form-label"> Document Requirements <span
                                                                    class="text-danger">*</span></label>
                                                            <textarea class="form-control" name="documentsRequirement" id="requirement" cols="30" rows="10"
                                                                style="resize:none;"></textarea>
                                                            <script>
                                                                CKEDITOR.replace('requirement');

                                                            </script>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-form-label"> Minimum Requirements <span
                                                                    class="text-danger">*</span></label>
                                                            <textarea class="form-control" name="minimumRequirement" id="minreq" cols="30" rows="10"
                                                                style="resize:none;"></textarea>
                                                            <script>
                                                                CKEDITOR.replace('minreq');

                                                            </script>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-form-label"> Lodgement Procedure <span
                                                                    class="text-danger">*</span></label>
                                                            <textarea class="form-control" name="lodgementRequirement" id="lodgement" cols="30" rows="10"
                                                                style="resize:none;"></textarea>
                                                            <script>
                                                                CKEDITOR.replace('lodgement');
                                                            </script>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-form-label"> Commission Processing
                                                                Timeframe<span class="text-danger">*</span></label>
                                                            <textarea class="form-control" name="commissionRequirement" id="cpt" cols="30" rows="10"
                                                                style="resize:none;"></textarea>
                                                            <script>
                                                                CKEDITOR.replace('cpt')
                                                            </script>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-form-label"> Other Notes <span
                                                                    class="text-danger">*</span></label>
                                                            <textarea class="form-control" name="otherNotes" id="other" cols="30" rows="10"
                                                                style="resize:none;"></textarea>
                                                            <script>
                                                                CKEDITOR.replace('other');
                                                            </script>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Update</button>
                                                    </form>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="document" role="tabpanel"
                                    aria-labelledby="document-tab">
                                    <div class="col">
                                        <div class="info bg-primary ms-2 mt-2 me-2 mb-2 text-white rounded pt-1 ps-1 pb-1 pe-1">
                                            <div>
                                                <h4>
                                                    <strong>Info!</strong>
                                                </h4>
                                            </div>
                                            <div>
                                                <p>The supported mime types for the documents are Images, Word, TXT, PDF and
                                                    Excel files.</p>
                                            </div>
                                        </div>
                                        <div class="card mt-3">
                                            <div class="card-header">
                                                Upload New document To server
                                            </div>
                                            <div class="card-body">

                                                <div class="row">
                                                    <div class="col">
                                                        <button class="btn btn-success" id="addFiles">Add files</button>

                                                        <input type="file" name="" id="file" style="display: none;" multiple
                                                            accept=".jpg , .png, .csv, .doc, .docx, .xls, .txt">
                                                    </div>
                                                    <div class="col">

                                                        <button class="btn btn-primary" id="startUpload" value="">Start Upload</button>
                                                    </div>
                                                    <div class="col">

                                                        <button class="btn btn-warning" id="cancelUpload" >Cancel Upload</button>
                                                    </div>
                                                </div>
                                                <div class="col mt-2">
                                                    <ul class="list-group list-group-flush " id="fileContainer">


                                                    </ul>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="card mt-3">
                                            <div class="card-header">
                                                Uploaded files
                                            </div>
                                            <div class="card-body" id="filesview">
                                                <div class="bg-light pt-4 pb-4 ps-4 pe-4 d-flex align-items-center justify-content-center">
                                                    <p class="text-success">No file uploaded!</p>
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
        </div>
    </div>
    {{-- Modal Starts Here For Add Contacts Person --}}
    <div class="modal right fade" id="add_Contacts" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Contact Person</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/addContactPerson') }}" enctype="multipart/form-data"
                                id="addContactPerson">
                                @csrf
                                <input type="hidden" name="id" value="{{ $institute->id }}">
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="name"
                                            placeholder="Contact Person Name" value="" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Position <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="position"
                                            placeholder="Position of Contact Person" value="" required>
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col-sm-6">
                                        <label class="col-form-label">Phone Number <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="phoneOne"
                                            placeholder="Phone Number" value="" onKeyUp="checkInput2()" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Additional Number </label>
                                        <input class="form-control" type="text" name="phoneTwo"
                                            placeholder="Phone Number (if any)" value="">
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col">
                                        <label class="col-form-label">Email <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="email" placeholder="Email"
                                            value="" required>
                                    </div>
                                    <div class="text-center py-3">
                                        <button type="submit"
                                            class="border-0 btn btn-primary btn-gradient-primary btn-rounded buttonSubmitClass">Save</button>&nbsp;&nbsp;
                                        <button type="button" class="btn btn-secondary btn-rounded">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal right fade" id="edit_contacts" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Contact Person</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/updateContactPerson') }}">
                                @csrf
                                <input type="hidden" name="id" value="" id="contactId">
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="name" id="contact-name"
                                            placeholder="Contact Person Name" value="" onKeyUp="checkInput()"
                                            required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Position <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="position" id="contact-position"
                                            placeholder="Position of Contact Person" value=""
                                            onKeyUp="checkInput1()" required>
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col-sm-6">
                                        <label class="col-form-label">Phone Number <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="phoneOne" id="phone-number"
                                            placeholder="Phone Number" value="" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Additional Number </label>
                                        <input class="form-control" type="text" name="phoneTwo"
                                            id="additional-number" placeholder="Phone Number (if any)" value="">
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col">
                                        <label class="col-form-label">Email <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="email" id="contact-email"
                                            placeholder="Email" required>
                                    </div>
                                    <div class="text-center py-3">
                                        <button type="submit" id="buttonSubmitId"
                                            class="border-0 btn btn-primary btn-gradient-primary btn-rounded buttonSubmitClass">Save</button>&nbsp;&nbsp;
                                        <button type="button" class="btn btn-secondary btn-rounded">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Add Contact Person Ends Here --}}
    {{-- Modal Starts Here For Add Courses --}}
    <div class="modal right fade" id="add_Courses" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add New Courses</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/addCourses') }}" >
                                @csrf

                                <div class="form-group row">
                                    <input type="hidden" name="id" value="{{$institute->id}}">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Course Name <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="courseName"
                                            placeholder="Course Name">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Level <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="level"
                                            placeholder="Course Level">
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col-sm-6">
                                        <label class="col-form-label">Tution Fee <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="tutionFee"
                                            placeholder="Tution fee">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Fee for Coe <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="feeForCoe"
                                            placeholder="Fee For Coe">
                                    </div>

                                </div>
                                <div class="form-group row">

                                    <div class="col-sm-6">
                                        <label class="col-form-label">Com % <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="commission"
                                            placeholder="Commission" >
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Merge Course <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="mergeCourse"
                                            placeholder="Merge Course" >
                                    </div>
                                    <div class="text-center py-3">
                                        <button type="submit"
                                            class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                        <button type="button" class="btn btn-secondary btn-rounded">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal right fade" id="edit_course" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add New Courses</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/updateCourse') }}" >
                                @csrf

                                <div class="form-group row">
                                    <input type="hidden" name="id" id="courseId">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Course Name <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="courseName" id="courseName"
                                            placeholder="Course Name">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Level <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="level" id="courseLevel"
                                            placeholder="Course Level">
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col-sm-6">
                                        <label class="col-form-label">Tution Fee <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="tutionFee"
                                            placeholder="Tution fee" id="courseTutionFee">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Fee for Coe <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="feeForCoe"
                                            placeholder="Fee For Coe" id="courseCoe">
                                    </div>

                                </div>
                                <div class="form-group row">

                                    <div class="col-sm-6">
                                        <label class="col-form-label">Com % <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="commission" id="courseComission"
                                            placeholder="Commission" >
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Merge Course <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="mergeCourse" id="courseMerge"
                                            placeholder="Merge Course" >
                                    </div>
                                    <div class="text-center py-3">
                                        <button type="submit"
                                            class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                        <button type="button" class="btn btn-secondary btn-rounded">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Add Courses Ends Here --}}
    {{-- Modal Starts Here For Add New Intake --}}
    <div class="modal right fade" id="add_Intakes" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add New Intake</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/addIntakes') }}"enctype="multipart/form-data">
                                @csrf


                                <input type="hidden" name="id" value="{{$institute->id}}">
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Intake Date <span class="text-danger">*</span>
                                        </label>
                                        <div class="cal-icon"><input class="form-control" type="date"
                                                name="intakeDate" ></div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Merge Intake <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="intakeMerge"
                                            placeholder="Intake Merge">
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col">
                                        <label class="col-form-label">Description <span
                                                class="text-danger">*</span></label>
                                        <textarea class="form-control" name="intakeDescription"  placeholder="Intake Description"
                                            cols="5" rows="6" style="resize: none;"></textarea>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="text-center py-3">
                                        <button type="submit"
                                            class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                        <button type="button" class="btn btn-secondary btn-rounded">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal right fade" id="edit_intake" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Update Intake</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/updateIntake') }}"enctype="multipart/form-data"
                            >
                                @csrf


                                <input type="hidden" name="id" value="" id="intakeId">
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Intake Date <span class="text-danger">*</span>
                                        </label>
                                        <div class="cal-icon"><input class="form-control" type="date" id="intakeDate"
                                                name="intakeDate" ></div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Merge Intake <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="intakeMerge" id="intakeMerge"
                                            placeholder="Intake Merge">
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col">
                                        <label class="col-form-label">Description <span
                                                class="text-danger">*</span></label>
                                        <textarea class="form-control" name="intakeDescription"  placeholder="Intake Description" id="intakeDesc"
                                            cols="5" rows="6" style="resize: none;"></textarea>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="text-center py-3">
                                        <button type="submit"
                                            class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                        <button type="button" class="btn btn-secondary btn-rounded">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Add Intakes Ends Here --}}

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
    <div class="modal fade " id="cancelTask" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    Do you really want to Delete <span id="taskText"></span>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="closeTask">No</button>
                    <a href="" class="btn btn-primary" id="cancelButton">Yes</a>
                </div>
            </div>
        </div>
    </div>
    {{-- add institute location --}}
    <div class="modal right fade" id="edit_location" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Edit Location</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="/update/location" enctype="multipart/form-data">
                                @csrf
                                @method('put')
                                <input type="hidden" name="locationid" id="locationid">
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">street <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="street"
                                            placeholder="street" id="street" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">subrub <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="subrub"
                                            placeholder="subrub" id="subrub" required>
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col-sm-6">
                                        <label class="col-form-label">state<span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="state"
                                            placeholder="state" id="state" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">postcode</label>
                                        <input class="form-control" type="text" name="postcode"
                                            placeholder="postcode" id="postcode" value="">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">Country</label>
                                        <select name="country" id="country" class="form-control">
                                            @foreach ($country as $countryedit )
                                                <option value="{{$countryedit->name}}">{{$countryedit->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col">
                                        <label class="col-form-label">Email <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="email" placeholder="Email"
                                            value=""  id="email" required>

                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col">
                                        <label class="col-form-label">phone <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="phone" placeholder="phone"
                                        value="" required id="phone">
                                    </div>
                                </div>
                                    <div class="text-center py-3">
                                        <button type="submit"
                                            class="border-0 btn btn-primary btn-gradient-primary btn-rounded buttonSubmitClass">Save</button>&nbsp;&nbsp;
                                        <button type="button" class="btn btn-secondary btn-rounded">Cancel</button>
                                    </div>
                                </div>



                            </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal right fade" id="add_location" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Location</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="/add/location" enctype="multipart/form-data"
                                id="addContactPerson">
                                @csrf
                                <input type="hidden" name="id" value="{{ $institute->id }}">
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">street <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="street"
                                            placeholder="street" value="" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">subrub <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="subrub"
                                            placeholder="subrub" value="" required>
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col-sm-6">
                                        <label class="col-form-label">state<span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="state"
                                            placeholder="state"  required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">postcode</label>
                                        <input class="form-control" type="text" name="postcode"
                                            placeholder="postcode" value="">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">Country</label>
                                        <select name="country" id="country" class="form-control">
                                            @foreach ($country as $countryadd )
                                                <option value="{{$countryadd->name}}">{{$countryadd->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col">
                                        <label class="col-form-label">Email <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="email" placeholder="Email"
                                            value="" required>

                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label class="col-form-label">phone <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="phone" placeholder="phone"
                                            value="" required>
                                    </div>
                                </div>
                                    <div class="text-center py-3">
                                        <button type="submit"
                                            class="border-0 btn btn-primary btn-gradient-primary btn-rounded buttonSubmitClass">Save</button>&nbsp;&nbsp;
                                        <button type="button" class="btn btn-secondary btn-rounded">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade " id="superAgent" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">

        <div class="modal-content">
            <div class="modal-header">
                Super Agent
            </div>
            <div class="modal-body">
                <form action="/superAgent/add" method="POST" >
                    @csrf
                    <div class="col">
                        <input type="hidden" name="InstituteId" value="{{$institute->id}}">
                        <label for="" class="form-label">Super Agent</label>
                        <select name="agent" id="" class="form-control">
                            @foreach ($agent as $agent)
                                <option value="{{$agent->id}}">{{$agent->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" >Add</button>
                </form>
                <button type="button" class="btn btn-secondary" id="closeTask">Close</button>
            </div>
        </div>
    </div>
</div>
    <script>
        $(document).ready(function () {
            $('#myTab button[data-bs-target="#{{ old('tab') }}"]').tab('show');
        });
    </script>

    <script>
        let stop = false;
        var files = [];
        let button = document.getElementById('addFiles');
        let input = document.getElementById('file');
        let container = document.getElementById('fileContainer');
        button.onclick = () => {
            input.click();
        }
        $('#cancelUpload').click(function(){
            stop=true;
        });
        input.onchange = () => {
            let file = input.files;
            for (let i = 0; i < file.length; i++) {
                if (files.every(e => e.name !== file[i].name)) {
                    if(file[i].type == "text/plain" || file[i].type == "image/jpeg" || file[i].type == "image/png"||file[i].type == "application/pdf"||file[i].type == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" || file[i].type == "text/csv"||file[i].type == "application/vnd.openxmlformats-officedocument.wordprocessingml.document" || file[i].type == "application/msword"){
                        if((file[i].size/1024)/1024 <=5){
                            files.push(file[i]);
                        }else{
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

                            toastr["error"]("File size shouldn't more than 5MB.");
                        }

                    }else{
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

                            toastr["error"]('Unsupported format. The supported format are jpg,png,txt,excel,pdf and word.');
                    }
                }
            }

            showfile();
        }

        function showfile() {
            let fileshow = '';
            // console.log(files);
            files.forEach((e, i) => {
                console.log(files);
                let type = "";
                if (e.type == "image/jpeg" || e.type == "image/png") {
                    type = URL.createObjectURL(e)
                } else if (e.type == "text/plain") {
                    type = '{{ asset('assets/img/txt.png') }}';
                } else if (e.type == "application/pdf") {
                    type = '{{ asset('assets/img/pdf.png') }}';
                } else if (e.type == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" || e
                    .type == "text/csv") {
                    type = '{{ asset('assets/img/excel.png') }}';

                } else if (e.type == "application/vnd.openxmlformats-officedocument.wordprocessingml.document" || e
                    .type == "application/msword") {
                    type = '{{ asset('assets/img/word.png') }}';
                } else {

                }
                fileshow += `  <li class="list-group-item" style="padding-bottom: -1rem;">
                                        <div class="row">
                                            <div class="col-1" ><img src="${type}" class="rounded" width="60px" height="60px" style="object-fit:cover;"></div>
                                            <div class="col ms-2 ">
                                                <span>${e.name}</span>
                                                <div class="form-group row">
                                                    <div class="col">
                                                <select name="" id="" class="form-control type">
                                                    <option value="passport">Passport</option>
                                                    <option value="Academic Documents">Academic Documents</option>
                                                    <option value="English language profiency">English language profiency</option>
                                                    <option value="visa">visa</option>
                                                    <option value="Work Experience">Work Experience</option>
                                                    <option value="OHSC">OHSC</option>
                                                    <option value="financial documents">financial documents</option>
                                                    <option value="Marriage Documents">Marriage Documents</option>
                                                    <option value="Forms">Forms</option>
                                                    <option value="Medical">Medical</option>
                                                    <option value="Receipt">Receipt</option>
                                                    <option value="Offer letter">Offer letter</option>
                                                    <option value="COE">COE</option>
                                                    <option value="other">other</option>
                                                </select>
                                            </div>
                                                <div class="col">
                                                    <input type="text" name="" id="" class="form-control description" placeholder="description">
                                                </div>
                                            </div>

                                            </div>
                                            <div class="col-2 d-flex align-items-center" >
                                                <button class="btn btn-danger text-white " onclick="deleteFile(${i})">Delete</button>
                                            </div>

                                        </div>

                                    </li>`;



            });
            container.innerHTML = fileshow;

            $('#startUpload').click(function() {
                // stop = false;
                console.log(files);
                for(let i = 0; i< files.length; i++ ){
                    let url = window.location.pathname;
                    let id = url.substring(url.lastIndexOf('/') + 1);
                    // console.log(id);
                      let xhr = new XMLHttpRequest();
                    let from = new FormData();
                    from.append('description', $(".description:eq(" + i + ")").val());
                    from.append('type', $(".type:eq(" + i + ")").val());
                    from.append('_token', '{{ csrf_token() }}');
                    from.append('file', files[i]);
                    from.append('id',id);
                    xhr.open('POST', '/generalInformation/upload', true);
                    xhr.getResponseHeader('content-type', 'application/x-www-form-urlencoded');

                    xhr.onload = function() {
                        console.log(this.status)
                        if (this.status == 200) {
                            let obj = JSON.parse(this.responseText);

                            if(obj.error == true){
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

                            toastr["error"](obj.status);

                            }else{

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

                            toastr["success"](obj.status);

                            deleteFile(i);
                            showfile();

                        }

                        } else {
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

                            toastr["error"]('Some error occured!')
                        }
                    }

                    xhr.send(from);

                }

            });

        }

        function deleteFile(index) {
            files.splice(index,1);
            showfile();

        }

        $(document).ready(function() {
            $('.deleteAgent').click(function(){
                $("#cancelButton").attr("href", "superAgent/delete/" +  $(this).val());
                $('#taskText').text('Super Agent');
            });
            let url = window.location.pathname;
                    let id = url.substring(url.lastIndexOf('/') + 1);
            $.ajax({
                type:'GET',
                url:'/generalInformation/'+id+'/fetch',
                success:function(response){
                    if(response == {}){

                    }else{
                        let top =`<table class="table table-striped table-nowrap  mb-0 ">
                                                    <thead>
                                                        <tr>
                                                            <th>Uploaded on</th>
                                                            <th>File Name</th>
                                                            <th>Document Type</th>
                                                            <th>Description</th>
                                                            <th class="text-center">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>`;
                                                        let main = "";
                                                        response.forEach((element)=>{
                                                            let path = element.path.split('/');
                                                            let date = new Date(element.created_at);
                                                            date = date.getFullYear()+"/"+date.getMonth()+"/"+date.getDate()+" "+date.getHours()+":"+date.getMinutes();
                                                            main += `<tr><td>${date}</td><td>${path[2]}</td><td>${element.type}</td><td>${element.description}</td>
                                                                <td class="text-center">
                                                            <div class="dropdown dropdown-action">
                                                                <a href="" class="action-icon dropdown-toggle"
                                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                                        class='bx bx-dots-vertical-rounded'></i></a>
                                                                <div class="dropdown-menu dropdown-menu-right">
                                                                    <button type="button" class="dropdown-item Download">Download</button>
                                                                    <button type="button" class="dropdown-item edit" data-bs-toggle="modal" data-bs-target="#edit_branch">Edit</button>
                                                                    <button type="button" class="dropdown-item delete" data-bs-toggle="modal" data-bs-target="#deleteBranch">Delete</button>
                                                                </div>
                                                            </div>
                                                        </td></tr>`
                                                        });


                                           let bottom =  `</tbody>
                                                </table>`
                                                $('#filesview').html(top+main+bottom);

                    }
                }
            })

            $('.deletelocation').click(function(){
                $("#cancelButton").attr("href", "/delete/location/" +  $(this).val());
                $('#taskText').text('Location');
            });
            $('.editlocation').click(function(){
              alert($(this).val())
                $.ajax({
                    type:"GET",
                    url:"/edit/location/"+$(this).val(),
                    success: function(response){
                        $('#locationid').val(response.id);
                        $('#street').val(response.street);
                        $('#subrub').val(response.subrub);
                        $('#state').val(response.state);
                        $('#postcode').val(response.postcode);
                        $('#country').val(response.country);
                        $('#email').val(response.email);
                        $('#phone').val(response.phone);

                    }
                });
            });
            $('.editContact').click(function() {

                $.ajax({
                    type: "GET",
                    url: "editContactPerson/" + $(this).val(),
                    success: function(response) {
                        $('#contactId').val(response.contact.id);
                        $('#contact-name').val(response.contact.name);
                        $('#contact-position').val(response.contact.position);
                        $('#phone-number').val(response.contact.phoneOne);
                        $('#additional-number').val(response.contact.phoneTwo);
                        $('#contact-email').val(response.contact.email);
                    }
                });
            })
            $('.editCourse').click(function() {

                $.ajax({
                    type: "GET",
                    url: "editCourse/" + $(this).val(),
                    success: function(response) {
                        $('#courseId').val(response.course.id);
                        $('#courseName').val(response.course.courseName);
                        $('#courseLevel').val(response.course.level);
                        $('#courseTutionFee').val(response.course.tutionFee);
                        $('#courseCoe').val(response.course.feeForCoe);
                        $('#courseComission').val(response.course.commission);
                        $('#courseMerge').val(response.course.mergeCourse);
                    }
                });
            })
            $('.editIntake').click(function() {

                $.ajax({
                    type: "GET",
                    url: "editIntake/" + $(this).val(),
                    success: function(response) {
                        $('#intakeId').val(response.intake.id);
                        $('#intakeDate').val(response.intake.intakeDate);
                        $('#intakeMerge').val(response.intake.mergeIntake);
                        $('#intakeDesc').val(response.intake.description);

                    }
                });
            })


                $.ajax({
                    type: "GET",
                    url: "/fetchInstitues/" + {{$institute->id}},
                    success: function(response) {

                        CKEDITOR.instances.turnaround.setData(response.instituteInfo.turnAroundTime);
                        CKEDITOR.instances.requirement.setData(response.instituteInfo.documentsRequirement);
                        CKEDITOR.instances.minreq.setData(response.instituteInfo.minimumRequirement);
                        CKEDITOR.instances.lodgement.setData(response.instituteInfo.lodgementRequirement);
                        CKEDITOR.instances.cpt.setData(response.instituteInfo.commissionProcessing);
                        CKEDITOR.instances.other.setData(response.instituteInfo.otherNotes);






                    }
                });



            if($('#remainderCheck').prop('checked') == true){
                    $('#remainderBackground').show();
                  $('#remainder').prop('disabled',false);
                  $(this).val('remainder');
                }
                else{
                  $('#remainderBackground').hide();
                  $('#remainder').prop('disabled',true);
                  $(this).val('');
                }
            $('#remainderCheck').change(function(){
                if($(this).prop('checked') == true){
                    $('#remainderBackground').show();
                  $('#remainder').prop('disabled',false);
                  $(this).val('remainder');
                }
                else{
                  $('#remainderBackground').hide();
                  $('#remainder').prop('disabled',true);
                  $(this).val('');
                }
            });
            @if (session('status'))
                $('#success').modal('show');
            @endif

            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            });


            $('#closeTask').click(function() {
                $('#cancelTask').modal('hide');
            })
            $('.deleteContact').click(function() {


                $("#cancelButton").attr("href", "/deleteContactPerson/" +  $(this).val());
                $('#taskText').text('contact person')

            });
            $('.deleteCourse').click(function() {


                $("#cancelButton").attr("href", "/deleteCourse/" +  $(this).val());
                $('#taskText').text('Course')

            });
            $('.deleteIntake').click(function() {


                $("#cancelButton").attr("href", "/deleteIntake/" +  $(this).val());
                $('#taskText').text('Intake')

            });
        });
    </script>
@endsection
