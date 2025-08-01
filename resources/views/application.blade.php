@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-mobile'></i>
                        </span> Applications Manager
                    </h3>
                </div>
                <div class="col text-end">

                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Application</li>

                    </ul>
                </div>
            </div>
            <div class="card mt-4">
                <div class="card-body">
                    <h4 class="mb-3 d-flex justify-content-between">application Manager <span><Button
                                class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addApplication">Add
                                application</Button></span></h4>
                    <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded " id="myTab">
                        <li class="nav-item"><button class="nav-link active" data-bs-target="#applicationDashboard"
                                data-bs-toggle="tab">application
                                Dashboard</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-target="#applicationTracker" data-bs-toggle="tab">application
                                Tracker</button>
                        </li>
                        <li class="nav-item"><button class="nav-link" data-bs-target="#applicationReport" data-bs-toggle="tab">application
                                Report</button>
                        </li>
                        <li class="nav-item"><button class="nav-link" data-bs-target="#AdvanceSearch" data-bs-toggle="tab">Advanced
                                search</button></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane show active" id="applicationDashboard">
                            <div class="page-header pt-3 mb-0 ">
                                <div class="row">
                                    <div class="card">
                                        <div class="card-header">
                                            Collage Application Summary
                                            {{ old('tab') }}
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col">
                                                    <div class="card">
                                                        <div class="card-header" style="white-space:nowrap;">
                                                            Enquiry
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">{{$applied->count()}}
                                                                </h1>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col bg-primary"
                                                                    style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                    <p style="text-align: center;color:white"><b>0</b> </p>
                                                                    <p
                                                                        style="text-align: center;font-size:12px;color:white">
                                                                        <b>Today</b>
                                                                    </p>
                                                                </div>
                                                                <div class="col bg-danger ms-2"
                                                                    style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                    <p style="text-align: center;color:white"><b>0 </b></p>
                                                                    <p
                                                                        style="text-align: center;font-size:12px;color:white">
                                                                        <b>This Week</b>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="card">
                                                        <div class="card-header" style="white-space:nowrap;">
                                                            Offer letter processing
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">{{$offerProcessing->count()}}
                                                                </h1>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col bg-primary"
                                                                    style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                    <p style="text-align: center;color:white"><b>0</b> </p>
                                                                    <p
                                                                        style="text-align: center;font-size:12px;color:white">
                                                                        <b>Today</b>
                                                                    </p>
                                                                </div>
                                                                <div class="col bg-danger ms-2"
                                                                    style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                    <p style="text-align: center;color:white"><b>0 </b></p>
                                                                    <p
                                                                        style="text-align: center;font-size:12px;color:white">
                                                                        <b>This Week</b>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="card">
                                                        <div class="card-header" style="white-space:nowrap;">
                                                            Offer letter issued
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">{{$offerIssued->count()}}
                                                                </h1>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col bg-primary"
                                                                    style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                    <p style="text-align: center;color:white"><b>0</b> </p>
                                                                    <p
                                                                        style="text-align: center;font-size:12px;color:white">
                                                                        <b>Today</b>
                                                                    </p>
                                                                </div>
                                                                <div class="col bg-danger ms-2"
                                                                    style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                    <p style="text-align: center;color:white"><b>0 </b></p>
                                                                    <p
                                                                        style="text-align: center;font-size:12px;color:white">
                                                                        <b>This Week</b>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="card">
                                                        <div class="card-header" style="white-space:nowrap;">
                                                            COE processing
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">{{$coeProcessing->count()}}
                                                                </h1>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col bg-primary"
                                                                    style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                    <p style="text-align: center;color:white"><b>0</b> </p>
                                                                    <p
                                                                        style="text-align: center;font-size:12px;color:white">
                                                                        <b>Today</b>
                                                                    </p>
                                                                </div>
                                                                <div class="col bg-danger ms-2"
                                                                    style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                    <p style="text-align: center;color:white"><b>0 </b></p>
                                                                    <p
                                                                        style="text-align: center;font-size:12px;color:white">
                                                                        <b>This Week</b>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="card">
                                                        <div class="card-header" style="white-space:nowrap;">
                                                            COE issued
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">
                                                                    {{$coeIssued->count()}}</h1>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col bg-primary"
                                                                    style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                    <p style="text-align: center;color:white"><b>0</b> </p>
                                                                    <p
                                                                        style="text-align: center;font-size:12px;color:white">
                                                                        <b>Today</b>
                                                                    </p>
                                                                </div>
                                                                <div class="col bg-danger ms-2"
                                                                    style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                    <p style="text-align: center;color:white"><b>0 </b></p>
                                                                    <p
                                                                        style="text-align: center;font-size:12px;color:white">
                                                                        <b>This Week</b>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="card">
                                                <div class="card-header">
                                                    Upcoming Enrollment
                                                </div>
                                                <div class="card-body">
                                                    <div class="page-header pt-3 mb-0 ">
                                                        <div class="row">
                                                            <div class="col pb-2 buttonsprint">

                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="table-responsive">
                                                        <table
                                                            class="table table-striped table-nowrap custom-table mb-0 customDatatable">
                                                            <thead>
                                                                <tr>


                                                                    <th>Id</th>
                                                                    <th>Client</th>
                                                                    <th>Collage</th>
                                                                    <th>Phone</th>
                                                                    <th>Course</th>
                                                                    <th>Start date</th>
                                                                    <th class="text-end">Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($upcoming as $upcoming)
                                                                <tr>
                                                                    <td>{{'AP' . sprintf('%04d', $upcoming->id)}}</td>
                                                                    <td>{{$upcoming->firstName}} {{$upcoming->middleName}} {{$upcoming->lastName}}</td>
                                                                    <td>{{$upcoming->name}}</td>
                                                                    <td>{{$upcoming->phoneNumber}}</td>
                                                                    <td>{{$upcoming->course}}</td>
                                                                    <td>{{$upcoming->intake}}</td>
                                                                    <td class="text-center">
                                                                        <div class="dropdown dropdown-action">
                                                                            <a href=""
                                                                            class="action-icon dropdown-toggle"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                            class='bx bx-dots-vertical-rounded'></i></a>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                                <a href="" class="dropdown-item">View</a>
                                                                                <button class="dropdown-item" value="{{$upcoming->clientId}}">Notify Client</button>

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
                                            <div class="card">
                                                <div class="card-header">
                                                    Course completion list
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table
                                                            class="table table-striped table-nowrap custom-table mb-0 customDatatableButtons">
                                                            <thead>
                                                                <tr>

                                                                    <th>Id</th>
                                                                    <th>Client</th>
                                                                    <th>Collage</th>
                                                                    <th>Phone</th>
                                                                    <th>Course</th>
                                                                    <th>Completion date</th>
                                                                    <th class="text-end">Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($completion as $completion)
                                                                <tr>
                                                                    <td>{{'AP' . sprintf('%04d', $completion->id)}}</td>
                                                                    <td>{{$completion->firstName}} {{$completion->middleName}} {{$completion->lastName}}</td>
                                                                    <td>{{$completion->name}}</td>
                                                                    <td>{{$completion->phoneNumber}}</td>
                                                                    <td>{{$completion->course}}</td>
                                                                    <td>{{$completion->finishDate}}</td>
                                                                    <td class="text-center">
                                                                        <div class="dropdown dropdown-action">
                                                                            <a href=""
                                                                            class="action-icon dropdown-toggle"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                            class='bx bx-dots-vertical-rounded'></i></a>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                                <a href="" class="dropdown-item">View</a>
                                                                                <button class="dropdown-item" value="{{$completion->clientId}}">Notify Client</button>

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
                                    <div class="col-4">
                                        <div class="card">
                                            <div class="card-header">
                                                Recent Updates
                                            </div>
                                            <div class="card-body">
                                                <div class="col">
                                                    @php
                                                    $id = '';
                                                @endphp
                                                    <div class="experience-box">
                                                        @foreach ($recent as $recent)
                                                            <ul class="experience-list">
                                                                <li>
                                                                    <div class="experience-user">
                                                                        <div class="before-circle"></div>
                                                                    </div>
                                                                    <div class="experience-content">
                                                                        <div class="timeline-item bg-white rounded ml-3 p-2 shadow mb-1">
                                                                            <h2 class="h5 mb-0">{{ $recent->subject }}</h2><span class="small text-gray"><i class="fa fa-clock-o mr-1"></i>{{ date_format(date_create($recent->created_at), 'd,M Y') }}</span>
                                                                            <p class="text-small mt-2 font-weight-light">{{ $recent->Description }}</p>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                            @php
                                                            $id = $recent->id;
                                                        @endphp
                                                        @endforeach
                                                    </div>
                                                    <div class="text-center mt-2">
                                                        <button class="btn btn-success" id="loadbtn" value="{{$id}}" onclick="load($(this).val())">Load More</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="applicationTracker">
                            <div class="card-body">
                                <ul class="nav nav-tabs nav-tabs-solid  nav-justified" style="background: transparent;">
                                    <li class="nav-item"><a class="nav-link active" href="#Applied"
                                            data-bs-toggle="tab">To be applied</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#offerProcess"
                                            data-bs-toggle="tab">offer letter Processing</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#offerIssued"
                                            data-bs-toggle="tab">offer letter issued</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#coeProcess"
                                            data-bs-toggle="tab">coe Processing</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#coeIssued"
                                            data-bs-toggle="tab">coe issued</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#enrolled"
                                            data-bs-toggle="tab">Enrolled</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#completed"
                                            data-bs-toggle="tab">completed</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#Closed"
                                            data-bs-toggle="tab">closed</a></li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane show active" id="Applied">
                                        <div class="row">
                                            <h4>To be Applied</h4>
                                            <div class="buttonsprint mb-3">

                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap mb-0 " id="datatable1">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th> Id</th>
                                                            <th>Added</th>
                                                            <th>Client Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Collage</th>
                                                            <th>Course</th>
                                                            <th>Start Date</th>
                                                            <th>Branch office</th>
                                                            <th>Assigned To</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                       @foreach ($applied as $applied)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name="category"
                                                                            class="checkboxone">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ $applied->id }}</td>
                                                                <td>
                                                                    <h6><span class="badge bg-primary "
                                                                            style="font-size: 11px;"><?php
                                                                            $addedDate = $applied->created_at;
                                                                            $TodayDate = new DateTime();
                                                                            $interval = $addedDate->diff($TodayDate);

                                                                            if ($interval->format('%y') == 0) {
                                                                                if ($interval->format('%m') == 0) {
                                                                                    if ($interval->format('%d') == 0) {
                                                                                        if ($interval->format('%h') == 0) {
                                                                                            if ($interval->format('%i') == 0) {
                                                                                                echo $interval->format('%s') . ' Seconds ago';
                                                                                            } else {
                                                                                                echo $interval->format('%i') . ' Minutes ago';
                                                                                            }
                                                                                        } else {
                                                                                            echo $interval->format('%h') . ' Hours ago';
                                                                                        }
                                                                                    } else {
                                                                                        echo $interval->format('%d') . ' Days ago';
                                                                                    }
                                                                                } else {
                                                                                    echo $interval->format('%m') . ' Months ago';
                                                                                }
                                                                            } else {
                                                                                echo $interval->format('%y') . ' Years ago';
                                                                            }



                                                                            ?></span>
                                                                    </h6>
                                                                </td>
                                                                <td>{{ $applied->firstName . ' ' . $applied->middleName . ' ' . $applied->lastName }}
                                                                </td>

                                                                <td>{{ $applied->phoneNumber }}</td>
                                                                <td>{{ $applied->emailAddress }}</td>

                                                                <td>{{ $applied->name }}</td>

                                                                <td>{{ $applied->course }}</td>
                                                                <td>{{ $applied->intake }}</td>
                                                                <td>{{ $applied->branch }}</td>

                                                                 <td>
                                                                    @if ($applied->assignUser === null)
                                                                        <button class="btn btn-success btn-sm assign"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignUser"
                                                                            value="{{ $applied->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm assignEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $applied->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $applied->assignUser }}</button>
                                                                    @endif

                                                                </td>
                                                                <td class="text-center">
                                                                    <div class="dropdown dropdown-action">
                                                                        <a href=""
                                                                            class="action-icon dropdown-toggle"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <button class="dropdown-item applyoffer"
                                                                                value="{{ $applied->id }}">Apply Offer</button>
                                                                            <button class="dropdown-item convertClosed"
                                                                                value="{{ $applied->id }}">convert to
                                                                                closed</button>
                                                                            <a class="dropdown-item"
                                                                                href="/clientView/{{ $applied->clientId }}">View</a>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $applied->id }}">Edit</button>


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
                                    <div class="tab-pane" id="offerProcess">
                                        <div class="row">
                                            <h4>Offer Letter Processing</h4>
                                            <div class="buttonsprint1 mb-3">
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap mb-0 " id="datatable1">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th> Id</th>
                                                            <th>Added</th>
                                                            <th>Client Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Collage</th>
                                                            <th>Course</th>
                                                            <th>Start Date</th>
                                                            <th>Branch office</th>
                                                            <th>Assigned To</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                       @foreach ($offerProcessing as $offerProcessing)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name="category"
                                                                            class="checkboxone">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ $offerProcessing->id }}</td>
                                                                <td>
                                                                    <h6><span class="badge bg-primary "
                                                                            style="font-size: 11px;"><?php
                                                                            $addedDate = $offerProcessing->created_at;
                                                                            $TodayDate = new DateTime();
                                                                            $interval = $addedDate->diff($TodayDate);

                                                                            if ($interval->format('%y') == 0) {
                                                                                if ($interval->format('%m') == 0) {
                                                                                    if ($interval->format('%d') == 0) {
                                                                                        if ($interval->format('%h') == 0) {
                                                                                            if ($interval->format('%i') == 0) {
                                                                                                echo $interval->format('%s') . ' Seconds ago';
                                                                                            } else {
                                                                                                echo $interval->format('%i') . ' Minutes ago';
                                                                                            }
                                                                                        } else {
                                                                                            echo $interval->format('%h') . ' Hours ago';
                                                                                        }
                                                                                    } else {
                                                                                        echo $interval->format('%d') . ' Days ago';
                                                                                    }
                                                                                } else {
                                                                                    echo $interval->format('%m') . ' Months ago';
                                                                                }
                                                                            } else {
                                                                                echo $interval->format('%y') . ' Years ago';
                                                                            }



                                                                            ?></span>
                                                                    </h6>
                                                                </td>
                                                                <td>{{ $offerProcessing->firstName . ' ' . $offerProcessing->middleName . ' ' . $offerProcessing->lastName }}
                                                                </td>

                                                                <td>{{ $offerProcessing->phoneNumber }}</td>
                                                                <td>{{ $offerProcessing->emailAddress }}</td>

                                                                <td>{{ $offerProcessing->name }}</td>

                                                                <td>{{ $offerProcessing->course }}</td>
                                                                <td>{{ $offerProcessing->intake }}</td>
                                                                <td>{{ $offerProcessing->branch }}</td>

                                                                 <td>
                                                                    @if ($offerProcessing->assignUser === null)
                                                                        <button class="btn btn-success btn-sm assign"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignUser"
                                                                            value="{{ $offerProcessing->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm assignEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $offerProcessing->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $offerProcessing->assignUser }}</button>
                                                                    @endif

                                                                </td>
                                                                <td class="text-center">
                                                                    <div class="dropdown dropdown-action">
                                                                        <a href=""
                                                                            class="action-icon dropdown-toggle"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <button class="dropdown-item offerIssued"
                                                                                value="{{ $offerProcessing->id }}">offer letter Issued</button>
                                                                            <button class="dropdown-item new"
                                                                                value="{{ $offerProcessing->id }}">Revert Status</button>
                                                                            <button class="dropdown-item convertClosed"
                                                                                value="{{ $offerProcessing->id }}">convert to
                                                                                closed</button>
                                                                            <a  class="dropdown-item" href="/clientView/{{ $offerProcessing->clientId }}">View</a>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $offerProcessing->id }}">Edit</button>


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
                                    <div class="tab-pane" id="offerIssued">
                                        <div class="row">
                                            <h4>Offer Letter Issued</h4>
                                            <div class="buttonsprint1 mb-3">
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap mb-0 " id="datatable1">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th> Id</th>
                                                            <th>Added</th>
                                                            <th>Client Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Collage</th>
                                                            <th>Course</th>
                                                            <th>Start Date</th>
                                                            <th>Branch office</th>
                                                            <th>Assigned To</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                       @foreach ($offerIssued as $offerIssued)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name="category"
                                                                            class="checkboxone">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ $offerIssued->id }}</td>
                                                                <td>
                                                                    <h6><span class="badge bg-primary "
                                                                            style="font-size: 11px;"><?php
                                                                            $addedDate = $offerIssued->created_at;
                                                                            $TodayDate = new DateTime();
                                                                            $interval = $addedDate->diff($TodayDate);

                                                                            if ($interval->format('%y') == 0) {
                                                                                if ($interval->format('%m') == 0) {
                                                                                    if ($interval->format('%d') == 0) {
                                                                                        if ($interval->format('%h') == 0) {
                                                                                            if ($interval->format('%i') == 0) {
                                                                                                echo $interval->format('%s') . ' Seconds ago';
                                                                                            } else {
                                                                                                echo $interval->format('%i') . ' Minutes ago';
                                                                                            }
                                                                                        } else {
                                                                                            echo $interval->format('%h') . ' Hours ago';
                                                                                        }
                                                                                    } else {
                                                                                        echo $interval->format('%d') . ' Days ago';
                                                                                    }
                                                                                } else {
                                                                                    echo $interval->format('%m') . ' Months ago';
                                                                                }
                                                                            } else {
                                                                                echo $interval->format('%y') . ' Years ago';
                                                                            }



                                                                            ?></span>
                                                                    </h6>
                                                                </td>
                                                                <td>{{ $offerIssued->firstName . ' ' . $offerIssued->middleName . ' ' . $offerIssued->lastName }}
                                                                </td>

                                                                <td>{{ $offerIssued->phoneNumber }}</td>
                                                                <td>{{ $offerIssued->emailAddress }}</td>

                                                                <td>{{ $offerIssued->name }}</td>

                                                                <td>{{ $offerIssued->course }}</td>
                                                                <td>{{ $offerIssued->intake }}</td>
                                                                <td>{{ $offerIssued->branch }}</td>

                                                                 <td>
                                                                    @if ($offerIssued->assignUser === null)
                                                                        <button class="btn btn-success btn-sm assign"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignUser"
                                                                            value="{{ $offerIssued->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm assignEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $offerIssued->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $offerIssued->assignUser }}</button>
                                                                    @endif

                                                                </td>
                                                                <td class="text-center">
                                                                    <div class="dropdown dropdown-action">
                                                                        <a href=""
                                                                            class="action-icon dropdown-toggle"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <button class="dropdown-item COEprocessing"
                                                                                value="{{ $offerIssued->id }}">COE Processing</button>
                                                                            <button class="dropdown-item applyoffer"
                                                                                value="{{ $offerIssued->id }}">Revert Status</button>
                                                                            <button class="dropdown-item convertClosed"
                                                                                value="{{ $offerIssued->id }}">convert to
                                                                                closed</button>
                                                                            <button class="dropdown-item"
                                                                                value="{{ $offerIssued->id }}">View</button>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $offerIssued->id }}">Edit</button>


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
                                    <div class="tab-pane" id="coeProcess">
                                        <div class="row">
                                            <h4>COE Processing</h4>
                                            <div class="buttonsprint1 mb-3">
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap mb-0 " id="datatable1">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th> Id</th>
                                                            <th>Added</th>
                                                            <th>Client Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Collage</th>
                                                            <th>Course</th>
                                                            <th>Start Date</th>
                                                            <th>Branch office</th>
                                                            <th>Assigned To</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                       @foreach ($coeProcessing as $coeProcessing)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name="category"
                                                                            class="checkboxone">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ $coeProcessing->id }}</td>
                                                                <td>
                                                                    <h6><span class="badge bg-primary "
                                                                            style="font-size: 11px;"><?php
                                                                            $addedDate = $coeProcessing->created_at;
                                                                            $TodayDate = new DateTime();
                                                                            $interval = $addedDate->diff($TodayDate);

                                                                            if ($interval->format('%y') == 0) {
                                                                                if ($interval->format('%m') == 0) {
                                                                                    if ($interval->format('%d') == 0) {
                                                                                        if ($interval->format('%h') == 0) {
                                                                                            if ($interval->format('%i') == 0) {
                                                                                                echo $interval->format('%s') . ' Seconds ago';
                                                                                            } else {
                                                                                                echo $interval->format('%i') . ' Minutes ago';
                                                                                            }
                                                                                        } else {
                                                                                            echo $interval->format('%h') . ' Hours ago';
                                                                                        }
                                                                                    } else {
                                                                                        echo $interval->format('%d') . ' Days ago';
                                                                                    }
                                                                                } else {
                                                                                    echo $interval->format('%m') . ' Months ago';
                                                                                }
                                                                            } else {
                                                                                echo $interval->format('%y') . ' Years ago';
                                                                            }



                                                                            ?></span>
                                                                    </h6>
                                                                </td>
                                                                <td>{{ $coeProcessing->firstName . ' ' . $coeProcessing->middleName . ' ' . $coeProcessing->lastName }}
                                                                </td>

                                                                <td>{{ $coeProcessing->phoneNumber }}</td>
                                                                <td>{{ $coeProcessing->emailAddress }}</td>

                                                                <td>{{ $coeProcessing->name }}</td>

                                                                <td>{{ $coeProcessing->course }}</td>
                                                                <td>{{ $coeProcessing->intake }}</td>
                                                                <td>{{ $coeProcessing->branch }}</td>

                                                                 <td>
                                                                    @if ($coeProcessing->assignUser === null)
                                                                        <button class="btn btn-success btn-sm assign"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignUser"
                                                                            value="{{ $coeProcessing->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm assignEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $coeProcessing->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $coeProcessing->assignUser }}</button>
                                                                    @endif

                                                                </td>
                                                                <td class="text-center">
                                                                    <div class="dropdown dropdown-action">
                                                                        <a href=""
                                                                            class="action-icon dropdown-toggle"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <button class="dropdown-item coeIssued"
                                                                                value="{{ $coeProcessing->id }}">COE Issued</button>
                                                                                <button class="dropdown-item offerIssued"
                                                                                value="{{ $coeProcessing->id }}">Revert Status</button>
                                                                            <button class="dropdown-item convertClosed"
                                                                                value="{{ $coeProcessing->id }}">convert to
                                                                                closed</button>
                                                                            <button class="dropdown-item"
                                                                                value="{{ $coeProcessing->id }}">View</button>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $coeProcessing->id }}">Edit</button>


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
                                    <div class="tab-pane" id="coeIssued">
                                        <div class="row">
                                            <h4>COE Issued</h4>
                                            <div class="buttonsprint1 mb-3">
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap mb-0 " id="datatable1">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th> Id</th>
                                                            <th>Added</th>
                                                            <th>Client Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Collage</th>
                                                            <th>Course</th>
                                                            <th>Start Date</th>
                                                            <th>Branch office</th>
                                                            <th>Assigned To</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                       @foreach ($coeIssued as $coeIssued)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name="category"
                                                                            class="checkboxone">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ $coeIssued->id }}</td>
                                                                <td>
                                                                    <h6><span class="badge bg-primary "
                                                                            style="font-size: 11px;"><?php
                                                                            $addedDate = $coeIssued->created_at;
                                                                            $TodayDate = new DateTime();
                                                                            $interval = $addedDate->diff($TodayDate);

                                                                            if ($interval->format('%y') == 0) {
                                                                                if ($interval->format('%m') == 0) {
                                                                                    if ($interval->format('%d') == 0) {
                                                                                        if ($interval->format('%h') == 0) {
                                                                                            if ($interval->format('%i') == 0) {
                                                                                                echo $interval->format('%s') . ' Seconds ago';
                                                                                            } else {
                                                                                                echo $interval->format('%i') . ' Minutes ago';
                                                                                            }
                                                                                        } else {
                                                                                            echo $interval->format('%h') . ' Hours ago';
                                                                                        }
                                                                                    } else {
                                                                                        echo $interval->format('%d') . ' Days ago';
                                                                                    }
                                                                                } else {
                                                                                    echo $interval->format('%m') . ' Months ago';
                                                                                }
                                                                            } else {
                                                                                echo $interval->format('%y') . ' Years ago';
                                                                            }



                                                                            ?></span>
                                                                    </h6>
                                                                </td>
                                                                <td>{{ $coeIssued->firstName . ' ' . $coeIssued->middleName . ' ' . $coeIssued->lastName }}
                                                                </td>

                                                                <td>{{ $coeIssued->phoneNumber }}</td>
                                                                <td>{{ $coeIssued->emailAddress }}</td>

                                                                <td>{{ $coeIssued->name }}</td>

                                                                <td>{{ $coeIssued->course }}</td>
                                                                <td>{{ $coeIssued->intake }}</td>
                                                                <td>{{ $coeIssued->branch }}</td>

                                                                 <td>
                                                                    @if ($coeIssued->assignUser === null)
                                                                        <button class="btn btn-success btn-sm assign"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignUser"
                                                                            value="{{ $coeIssued->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm assignEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $coeIssued->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $coeIssued->assignUser }}</button>
                                                                    @endif

                                                                </td>
                                                                <td class="text-center">
                                                                    <div class="dropdown dropdown-action">
                                                                        <a href=""
                                                                            class="action-icon dropdown-toggle"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <button class="dropdown-item enrolled"
                                                                                value="{{ $coeIssued->id }}">Enrolled</button>
                                                                                <button class="dropdown-item COEprocessing"
                                                                                value="{{ $coeIssued->id }}">Revert Status</button>
                                                                            <button class="dropdown-item convertClosed"
                                                                                value="{{ $coeIssued->id }}">convert to
                                                                                closed</button>
                                                                            <button class="dropdown-item"
                                                                                value="{{ $coeIssued->id }}">View</button>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $coeIssued->id }}">Edit</button>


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
                                    <div class="tab-pane" id="enrolled">
                                        <div class="row">
                                            <h4>Enrolled</h4>
                                            <div class="buttonsprint1 mb-3">
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap mb-0 " id="datatable1">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th> Id</th>
                                                            <th>Added</th>
                                                            <th>Client Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Collage</th>
                                                            <th>Course</th>
                                                            <th>Start Date</th>
                                                            <th>Branch office</th>
                                                            <th>Assigned To</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                       @foreach ($enrolled as $enrolled)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name="category"
                                                                            class="checkboxone">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ $enrolled->id }}</td>
                                                                <td>
                                                                    <h6><span class="badge bg-primary "
                                                                            style="font-size: 11px;"><?php
                                                                            $addedDate = $enrolled->created_at;
                                                                            $TodayDate = new DateTime();
                                                                            $interval = $addedDate->diff($TodayDate);

                                                                            if ($interval->format('%y') == 0) {
                                                                                if ($interval->format('%m') == 0) {
                                                                                    if ($interval->format('%d') == 0) {
                                                                                        if ($interval->format('%h') == 0) {
                                                                                            if ($interval->format('%i') == 0) {
                                                                                                echo $interval->format('%s') . ' Seconds ago';
                                                                                            } else {
                                                                                                echo $interval->format('%i') . ' Minutes ago';
                                                                                            }
                                                                                        } else {
                                                                                            echo $interval->format('%h') . ' Hours ago';
                                                                                        }
                                                                                    } else {
                                                                                        echo $interval->format('%d') . ' Days ago';
                                                                                    }
                                                                                } else {
                                                                                    echo $interval->format('%m') . ' Months ago';
                                                                                }
                                                                            } else {
                                                                                echo $interval->format('%y') . ' Years ago';
                                                                            }



                                                                            ?></span>
                                                                    </h6>
                                                                </td>
                                                                <td>{{ $enrolled->firstName . ' ' . $enrolled->middleName . ' ' . $enrolled->lastName }}
                                                                </td>

                                                                <td>{{ $enrolled->phoneNumber }}</td>
                                                                <td>{{ $enrolled->emailAddress }}</td>

                                                                <td>{{ $enrolled->name }}</td>

                                                                <td>{{ $enrolled->course }}</td>
                                                                <td>{{ $enrolled->intake }}</td>
                                                                <td>{{ $enrolled->branch }}</td>

                                                                 <td>
                                                                    @if ($enrolled->assignUser === null)
                                                                        <button class="btn btn-success btn-sm assign"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignUser"
                                                                            value="{{ $enrolled->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm assignEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $enrolled->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $enrolled->assignUser }}</button>
                                                                    @endif

                                                                </td>
                                                                <td class="text-center">
                                                                    <div class="dropdown dropdown-action">
                                                                        <a href=""
                                                                            class="action-icon dropdown-toggle"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <button class="dropdown-item Completed"
                                                                                value="{{ $enrolled->id }}">Completed</button>
                                                                                <button class="dropdown-item coeIssued"
                                                                                value="{{ $enrolled->id }}">Revert Status</button>
                                                                            <button class="dropdown-item convertClosed"
                                                                                value="{{ $enrolled->id }}">convert to
                                                                                closed</button>
                                                                            <button class="dropdown-item"
                                                                                value="{{ $enrolled->id }}">View</button>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $enrolled->id }}">Edit</button>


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
                                    <div class="tab-pane" id="completed">
                                        <div class="row">
                                            <h4>Completed</h4>
                                            <div class="buttonsprint1 mb-3">
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap mb-0 " id="datatable1">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th> Id</th>
                                                            <th>Added</th>
                                                            <th>Client Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Collage</th>
                                                            <th>Course</th>
                                                            <th>Start Date</th>
                                                            <th>Branch office</th>
                                                            <th>Assigned To</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                       @foreach ($completed as $completed)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name="category"
                                                                            class="checkboxone">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ $completed->id }}</td>
                                                                <td>
                                                                    <h6><span class="badge bg-primary "
                                                                            style="font-size: 11px;"><?php
                                                                            $addedDate = $completed->created_at;
                                                                            $TodayDate = new DateTime();
                                                                            $interval = $addedDate->diff($TodayDate);

                                                                            if ($interval->format('%y') == 0) {
                                                                                if ($interval->format('%m') == 0) {
                                                                                    if ($interval->format('%d') == 0) {
                                                                                        if ($interval->format('%h') == 0) {
                                                                                            if ($interval->format('%i') == 0) {
                                                                                                echo $interval->format('%s') . ' Seconds ago';
                                                                                            } else {
                                                                                                echo $interval->format('%i') . ' Minutes ago';
                                                                                            }
                                                                                        } else {
                                                                                            echo $interval->format('%h') . ' Hours ago';
                                                                                        }
                                                                                    } else {
                                                                                        echo $interval->format('%d') . ' Days ago';
                                                                                    }
                                                                                } else {
                                                                                    echo $interval->format('%m') . ' Months ago';
                                                                                }
                                                                            } else {
                                                                                echo $interval->format('%y') . ' Years ago';
                                                                            }



                                                                            ?></span>
                                                                    </h6>
                                                                </td>
                                                                <td>{{ $completed->firstName . ' ' . $completed->middleName . ' ' . $completed->lastName }}
                                                                </td>

                                                                <td>{{ $completed->phoneNumber }}</td>
                                                                <td>{{ $completed->emailAddress }}</td>

                                                                <td>{{ $completed->name }}</td>

                                                                <td>{{ $completed->course }}</td>
                                                                <td>{{ $completed->intake }}</td>
                                                                <td>{{ $completed->branch }}</td>

                                                                 <td>
                                                                    @if ($completed->assignUser === null)
                                                                        <button class="btn btn-success btn-sm assign"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignUser"
                                                                            value="{{ $completed->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm assignEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $completed->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $completed->assignUser }}</button>
                                                                    @endif

                                                                </td>
                                                                <td class="text-center">
                                                                    <div class="dropdown dropdown-action">
                                                                        <a href=""
                                                                            class="action-icon dropdown-toggle"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <button class="dropdown-item enrolled"
                                                                                value="{{ $completed->id }}">Revert Status</button>
                                                                            <button class="dropdown-item convertClosed"
                                                                                value="{{ $completed->id }}">convert to
                                                                                closed</button>
                                                                            <button class="dropdown-item"
                                                                                value="{{ $completed->id }}">View</button>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $completed->id }}">Edit</button>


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
                                    <div class="tab-pane" id="Closed">
                                        <div class="row">
                                            <h4>Closed</h4>
                                            <div class="buttonsprint1 mb-3">
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap mb-0 " id="datatable1">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th> Id</th>
                                                            <th>Added</th>
                                                            <th>Client Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Collage</th>
                                                            <th>Course</th>
                                                            <th>Start Date</th>
                                                            <th>Branch office</th>
                                                            <th>Assigned To</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                       @foreach ($closed as $closed)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name="category"
                                                                            class="checkboxone">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ $closed->id }}</td>
                                                                <td>
                                                                    <h6><span class="badge bg-primary "
                                                                            style="font-size: 11px;"><?php
                                                                            $addedDate = $closed->created_at;
                                                                            $TodayDate = new DateTime();
                                                                            $interval = $addedDate->diff($TodayDate);

                                                                            if ($interval->format('%y') == 0) {
                                                                                if ($interval->format('%m') == 0) {
                                                                                    if ($interval->format('%d') == 0) {
                                                                                        if ($interval->format('%h') == 0) {
                                                                                            if ($interval->format('%i') == 0) {
                                                                                                echo $interval->format('%s') . ' Seconds ago';
                                                                                            } else {
                                                                                                echo $interval->format('%i') . ' Minutes ago';
                                                                                            }
                                                                                        } else {
                                                                                            echo $interval->format('%h') . ' Hours ago';
                                                                                        }
                                                                                    } else {
                                                                                        echo $interval->format('%d') . ' Days ago';
                                                                                    }
                                                                                } else {
                                                                                    echo $interval->format('%m') . ' Months ago';
                                                                                }
                                                                            } else {
                                                                                echo $interval->format('%y') . ' Years ago';
                                                                            }



                                                                            ?></span>
                                                                    </h6>
                                                                </td>
                                                                <td>{{ $closed->firstName . ' ' . $closed->middleName . ' ' . $closed->lastName }}
                                                                </td>

                                                                <td>{{ $closed->phoneNumber }}</td>
                                                                <td>{{ $closed->emailAddress }}</td>

                                                                <td>{{ $closed->name }}</td>

                                                                <td>{{ $closed->course }}</td>
                                                                <td>{{ $closed->intake }}</td>
                                                                <td>{{ $closed->branch }}</td>

                                                                 <td>
                                                                    @if ($closed->assignUser === null)
                                                                        <button class="btn btn-success btn-sm assign"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignUser"
                                                                            value="{{ $closed->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm assignEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $closed->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $closed->assignUser }}</button>
                                                                    @endif

                                                                </td>
                                                                <td class="text-center">
                                                                    <div class="dropdown dropdown-action">
                                                                        <a href=""
                                                                            class="action-icon dropdown-toggle"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <button class="dropdown-item new"
                                                                                value="{{ $closed->id }}">To Be Applied</button>
                                                                            <button class="dropdown-item convertClosed"
                                                                                value="{{ $closed->id }}">convert to
                                                                                closed</button>
                                                                            <button class="dropdown-item"
                                                                                value="{{ $closed->id }}">View</button>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $closed->id }}">Edit</button>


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
                        <div class="tab-pane" id="applicationReport">
                            <div class="">
                                <div class="card-header">
                                    <form action="" method="post" id="reportform">

                                    <h5 class="page-title m-0 position-relative">
                                        Filter options <span
                                            class="position-absolute top-0 end-0 bottom-0"><button type="submit"
                                                class="btn btn-primary btn-sm">search</button></span>
                                    </h5>
                                </div>
                                <div class="card-body">
                                  <div class="col">
                                    <div class="form-group d-flex ">
                                        <label for="">Generate Application Report By</label>

                                        <select name="reportselect" id="Reportbyselect" class="form-control">
                                            <option value="status">Application status</option>
                                            <option value="institutes">Institute</option>
                                            <option value="marketingManager">Marketing Manager</option>
                                            <option value="AssignedTo">Assigned Users</option>
                                            <option value="subagent">subagent</option>
                                            <option value="branch">Branch</option>
                                        </select>
                                        @csrf
                                    </div>
                                    <div class="card">
                                        <div class="card-header" id="Reportbytext">
                                            Status
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label for="" class="form-label">Added/Updated Date</label>
                                                <input type="text" id="addedUpdatedDate" name="addedupdated" class="daterange form-control">
                                            </div>
                                            <div id="Reportby">
                                                <div class="row form-group">
                                                    <div class="col">
                                                        <label for="" class="form-label">Branch</label><br>
                                                        <select name="branch[]" id="" class="status form-control" multiple style="width:100%;">
                                                            <option value="Head Office">Head Office</option>
                                                            @foreach ($branch as $branchstatus )
                                                                <option value="{{$branchstatus->name}}">{{$branchstatus->name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col">
                                                        <label for="" class="form-label">Status</label><br>
                                                        <select name="stage" id="" class="form-control  " >
                                                            <option value="0">To be applied</option>
                                                            <option value="1">Offer letter processing</option>
                                                            <option value="2">Offer letter issued</option>
                                                            <option value="3">Coe Processing</option>
                                                            <option value="4">Coe issued</option>
                                                            <option value="5">Enrolled</option>
                                                            <option value="6">Completed</option>
                                                            <option value="7">Closed</option>
                                                        </select>
                                                    </div>
                                                    <div class="col">
                                                        <label for="" class="form-label">Collage</label><br>
                                                        <select name="collage[]" id="" class="form-control status" style="width:100%;" multiple >
                                                            @foreach ($institute as $institutestatustest )
                                                                <option value="{{$institutestatustest->id}}">{{$institutestatustest->name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row form-group">
                                                    <div class="col">
                                                        <label for="" class="form-label">Course Name</label>
                                                        <input type="text" name="course" id="" class="form-control">
                                                    </div>
                                                    <div class="col">
                                                        <label for="" class="form-label">Added by</label><br>
                                                        <select name="added[]" id="" class="form-control status" style="width:100%;" multiple >
                                                            @foreach ($user as $userstatus )
                                                                <option value="{{$userstatus->userName}}">{{$userstatus->userName}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col">
                                                        <label for="" class="form-label">Client Name</label><br>
                                                        <select name="client[]" id="" class="form-control status" style="width:100%;" multiple>
                                                            @foreach ($client as $clientstatus )
                                                                <option value="{{$clientstatus->id}}">{{$clientstatus->firstName}}{{$clientstatus->middleName}}{{$clientstatus->lastName}}({{$clientstatus->phoneNumber}})</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row form-group">
                                                    <div class="col">
                                                        <label for="" class="form-label">Intake Date</label>
                                                        <input type="text" name="intake" id="" class="form-control daterange">
                                                    </div>
                                                    <div class="col">
                                                        <label for="" class="form-label">Finish Date</label>
                                                        <input type="text" name="finish" id="" class="form-control daterange">
                                                    </div>
                                                    <div class="col">
                                                        <label for="" class="form-label">sub agent</label><br>
                                                        <select name="subagent[]" id="" class="form-control status" style="width:100%;"multiple>
                                                            @foreach ($agent as $agentstatus )
                                                                <option value="{{$agentstatus->name}}">{{$agentstatus->name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row form-group">
                                                    <div class="col">
                                                        <label for="" class="form-label">super agent</label><br>
                                                        <select name="superagent[]" id="" class="form-control status" multiple style="width:100%;" >
                                                            @foreach ($agent as $agentstatussuper )
                                                                <option value="{{$agentstatussuper->name}}">{{$agentstatussuper->name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col">
                                                        <label for="" class="form-label">Marketing Manager</label><br>
                                                        <select name="marketing[]" id="" class="form-control status" style="width:100%;" multiple>
                                                            @foreach ($users as $usersstatussuper )
                                                                <option value="{{$usersstatussuper->userName}}">{{$usersstatussuper->userName}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col">
                                                        <label for="" class="form-label">Assigned users</label><br>
                                                        <select name="assigned[]" id="" class="form-control status" style="width:100%;" multiple >
                                                            @foreach ($user as $userstatusassigned )
                                                                <option value="{{$userstatusassigned->userName}}">{{$userstatusassigned->userName}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                            </div>
                                        </form>

                                            <div class="table-responsive" id="reportTable">


                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </div>

                        </div>
                        <div class="tab-pane" id="AdvanceSearch">
                            <div class="card">
                                <div class="card-header">
                                    <div class="col ">
                                        <form action="" id="advancedForm" method="post">
                                            @csrf
                                        <h5 class="page-title m-0 position-relative">
                                            <b>Filter options</b><small>(Tick the field you would like to show in the search
                                                list(Max:5))</small> <span
                                                class="position-absolute top-0 end-0 bottom-0"><button id="filterbtn"
                                                    class="btn btn-primary btn-sm">search</button></span>
                                        </h5>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="branchCheckbox" class="checkbox">
                                                <label for="" class="form-label">Branch</label>
                                                <select name="branch" id="branchinput" class="form-control">
                                                    <option value="">All</option>
                                                    <option value="Head Office">Head Office</option>
                                                    @foreach ($branch as $branchAdvanced )
                                                        <option value="{{$branchAdvanced->name}}">{{$branchAdvanced->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="statusCheckbox" class="checkbox">
                                                <label for="" class="form-label">status</label>
                                                <select name="status" id="statusinput" class="form-control" >
                                                    <option value="">All</option>
                                                    <option value="0">To be applied</option>
                                                    <option value="1">Offer letter Processing</option>
                                                    <option value="2">offer letter issued</option>
                                                    <option value="3">COE processing</option>
                                                    <option value="4">COE Issued</option>
                                                    <option value="5">Enrolled</option>
                                                    <option value="6">Completed</option>
                                                    <option value="7">Closed</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="collageCheckbox" class="checkbox">
                                                <label for="" class="form-label">Collage Name</label>
                                                <select name="collage" id="collageinput" class="form-control" >
                                                    <option value="">All</option>
                                                    @foreach ($institute as $instituteTest)
                                                    <option value="{{$instituteTest->id}}">{{$instituteTest->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="courseCheckbox" class="checkbox">
                                                <label for="" class="form-group">Course Name</label>
                                                <input type="text" name="course" id="courseinput" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="addedCheckbox" class="checkbox">
                                                <label for="" class="form-group">Added By</label>
                                                <select name="added" id="addedinput" class="form-control">
                                                    <option value="">All</option>
                                                    @foreach ($user as $addedUser )
                                                        <option value="{{$addedUser->userName}}">{{$addedUser->userName}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="clientCheckbox" class="checkbox">
                                                <label for="" class="form-group">Client Name</label>
                                                <select name="client" id="clientinput" class="form-control">
                                                    <option value="">All</option>
                                                    @foreach ($client as $clientAdvanced )
                                                 <option value="{{$clientAdvanced->id}}">{{$clientAdvanced->firstName." ".$clientAdvanced->middleName." ".$clientAdvanced->lastName."(".$clientAdvanced->phoneNumber.")"}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="marketingCheckbox" class="checkbox">
                                                <label for="" class="form-group">Marketing Manager</label>
                                                <select name="marketing" id="marketinginput" class="form-control">
                                                    <option value="">All</option>
                                                    @foreach ($users as $usersAdvanced )
                                                 <option value="{{$usersAdvanced->userName}}">{{$usersAdvanced->userName}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="intakeCheckbox" class="checkbox">
                                                <label for="" class="form-group">Intake Date</label>
                                                <input type="text" name="intake" id="intakeinput" class="form-control daterange">
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="finishCheckbox" class="checkbox">
                                                <label for="" class="form-group">Finish Date</label>
                                                <input type="text" name="finish" id="finishinput" class="form-control daterange">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="superCheckbox" class="checkbox">
                                                <label for="" class="form-group">Super Agent</label>
                                                <select name="super[]" id="superinput" multiple class="form-control selectAgent" style="width: 100%; height:60px;">
                                                    @foreach ($agent as $agentAdvanced)
                                                        <option value="{{$agentAdvanced->id}}">{{$agentAdvanced->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="subCheckbox" class="checkbox">
                                                <label for="" class="form-group">sub Agent</label>
                                                <select name="sub[]" id="subinput" multiple class="form-control selectAgent" style="width: 100%; height:60px;">
                                                    @foreach ($agent as $agentsubAdvanced)
                                                        <option value="{{$agentsubAdvanced->id}}">{{$agentsubAdvanced->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="assignCheckbox" class="checkbox">
                                                <label for="" class="form-group">Assigned Users</label>
                                                <select name="assign" id="assigninput" class="form-control">
                                                    <option value="">All</option>
                                                    @foreach ($user as $usersAdvancedAssign )
                                                 <option value="{{$usersAdvancedAssign->userName}}">{{$usersAdvancedAssign->userName}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <h4>Filtered Client</h4>
                                </div>
                                <div class="card-body">
                                    <div id="advancedTable">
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

                                <div class="form-group row">
                                    <div class="col">
                                    <label for="" class="form-control-label">Client<span class="text-danger">*</span></label>
                                    <select class="form-control" id="clientSearch" name="clientId" style="width: 100%">
                                        <option value="">Select</option>
                                       @foreach ($client as $addclient )
                                           <option value="{{$addclient->id}}">{{$addclient->firstName." ".$addclient->middleName." ".$addclient->lastName}}</option>
                                       @endforeach
                                     </select>
                                   </div>
                                   <div class="col">
                                    <label for="" class="form-control-label">Institute<span class="text-danger">*</span></label>
                                    <select class="form-control selectSearch AddInstitute" name="institute" style="width: 100%">
                                        <option value="">Select</option>
                                        @foreach ($institute as $addinstitute )
                                            <option value="{{$addinstitute->id}}">{{$addinstitute->name}}</option>
                                        @endforeach
                                     </select>
                                   </div>
                                 </div>
                                <div class="form-group row">
                                    <div class="col">
                                    <label for="" class="form-control-label">Course<span class="text-danger">*</span></label>
                                    <select class="form-control course" name="course" >

                                     </select>
                                   </div>
                                   <div class="col">
                                    <label for="" class="form-control-label">Intake<span class="text-danger">*</span></label>
                                    <select class="form-control selectSearch intake" name="intake"  style="width: 100%">

                                     </select>
                                   </div>
                                 </div>
                                <div class="form-group row">
                                    <div class="col">
                                    <label for="" class="form-control-label">Location<span class="text-danger">*</span></label>
                                    <select class="form-control location" name="location" >

                                     </select>
                                   </div>
                                   <div class="col">
                                    <label for="" class="form-control-label">Finish Date</label>
                                   <input type="date" name="finishDate" id="" class="form-control">
                                   </div>
                                 </div>
                                <div class="form-group row">
                                    <div class="col">
                                    <label for="" class="form-control-label">Tution Fee</label>
                                   <input type="text" class="form-control" name="tutionFee" placeholder="Tution Fee" value="0">
                                   </div>
                                   <div class="col">
                                    <label for="" class="form-control-label">Student Id</label>
                                   <input type="text" name="studentId" id="" class="form-control" placeholder="Student Id">
                                   </div>
                                 </div>
                                 <div class="form-group row">
                                    <div class="col">
                                    <label for="" class="form-control-label">Super Agent</label>
                                    <select class="form-control" name="supAgent" >
                                        <option value="">Select</option>
                                        @foreach ($agent as $addsuperAgent )
                                            <option value="{{$addsuperAgent->id}}">{{$addsuperAgent->name}}</option>
                                        @endforeach
                                     </select>
                                   </div>
                                   <div class="col">
                                    <label for="" class="form-control-label">Sub Agent</label>
                                    <select class="form-control" name="subAgent">
                                        <option value="">Select</option>
                                        @foreach ($agent as $addsubAgent )
                                        <option value="{{$addsubAgent->id}}">{{$addsubAgent->name}}</option>
                                    @endforeach
                                     </select>
                                   </div>
                                 </div>
                                 <div class="form-group row">
                                    <div class="col">
                                    <label for="" class="form-control-label">Assign User</label>
                                    <select class="form-control" name="assignUser">
                                        <option value="">No Consultant</option>
                                        @foreach ($user as $adduser)
                                        <option value="{{$adduser->userName}}">{{$adduser->userName}}</option>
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
                                <div class="form-group row">
                                    <div class="col">
                                    <label for="" class="form-control-label">Client<span class="text-danger">*</span></label>
                                    <select class="form-control" id="clientSearchedit" name="clientId"  style="width: 100%">
                                        <option value="">Select</option>
                                       @foreach ($client as $client )
                                           <option value="{{$client->id}}">{{$client->firstName." ".$client->middleName." ".$client->lastName}}</option>
                                       @endforeach
                                     </select>
                                   </div>
                                   <div class="col">
                                    <label for="" class="form-control-label">Institute<span class="text-danger">*</span></label>
                                    <select class="form-control selectSearchedit AddInstitute" name="institute" style="width: 100%">
                                        <option value="">Select</option>
                                        @foreach ($institute as $institute )
                                            <option value="{{$institute->id}}">{{$institute->name}}</option>
                                        @endforeach
                                     </select>
                                   </div>
                                 </div>
                                <div class="form-group row">
                                    <div class="col">
                                    <label for="" class="form-control-label">Course<span class="text-danger">*</span></label>
                                    <select class="form-control course" name="course" id="course">

                                     </select>
                                   </div>
                                   <div class="col">
                                    <label for="" class="form-control-label">Intake<span class="text-danger">*</span></label>
                                    <select class="form-control selectSearchedit intake" name="intake" id="intake" style="width: 100%">

                                     </select>
                                   </div>
                                 </div>
                                <div class="form-group row">
                                    <div class="col">
                                    <label for="" class="form-control-label">Location<span class="text-danger">*</span></label>
                                    <select class="form-control location" name="location" id="location" >

                                     </select>
                                   </div>
                                   <div class="col">
                                    <label for="" class="form-control-label">Finish Date</label>
                                   <input type="date" name="finishDate" id="finishDate" class="form-control">
                                   </div>
                                 </div>
                                <div class="form-group row">
                                    <div class="col">
                                    <label for="" class="form-control-label">Tution Fee</label>
                                   <input type="text" class="form-control" name="tutionFee" placeholder="Tution Fee" value="0" id="tutionFee">
                                   </div>
                                   <div class="col">
                                    <label for="" class="form-control-label">Student Id</label>
                                   <input type="text" name="studentId"  class="form-control" placeholder="Student Id" id="studentId">
                                   </div>
                                 </div>
                                 <div class="form-group row">
                                    <div class="col">
                                    <label for="" class="form-control-label">Super Agent</label>
                                    <select class="form-control" name="supAgent" id="supAgent">
                                        <option value="">Select</option>
                                        @foreach ($agent as $superAgent )
                                            <option value="{{$superAgent->id}}">{{$superAgent->name}}</option>
                                        @endforeach
                                     </select>
                                   </div>
                                   <div class="col">
                                    <label for="" class="form-control-label">Sub Agent</label>
                                    <select class="form-control" name="subAgent" id="subAgent">
                                        <option value="">Select</option>
                                        @foreach ($agent as $subAgent )
                                        <option value="{{$subAgent->id}}">{{$subAgent->name}}</option>
                                    @endforeach
                                     </select>
                                   </div>
                                 </div>
                                 <div class="form-group row">
                                    <div class="col">
                                    <label for="" class="form-control-label">Assign User</label>
                                    <select class="form-control" name="assignUser" id="assignUser">
                                        <option value="">No Consultant</option>
                                        @foreach ($user as $userassigned)
                                        <option value="{{$userassigned->userName}}">{{$userassigned->userName}}</option>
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
                            <select name="assignUsers" class="form-control">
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

        $(document).ready(function() {
             $('#myTab button[data-bs-toggle="#{{ old('tab') }}"]').tab('show');

            @if (session('status'))
                $('#success').modal('show');
            @endif
            @if (session('add'))
                $('#addApplication').modal('show');
            @endif

            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            });
            $('#reportform').submit(function(e){
                e.preventDefault();

                if($('#Reportbyselect').val() == "institutes"){

                    $.ajax({
                    type:"POST",
                    url:"/application/report",
                    data:$(this).serialize(),
                    success: function(response){
                        let top = `
                        <table class="table table-striped custom-table mb-0 "
                                                id="datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>Institute Id</th>
                                                        <th>Institute Name</th>
                                                        <th>Total Added</th>
                                                        <th>To be applied</th>
                                                        <th>offer letter processing</th>
                                                        <th>Coe Processing</th>
                                                        <th>Coe Received</th>
                                                        <th>Enrolled</th>
                                                        <th>Cancelled</th>
                                                        <th>Success Rate</th>
                                                    </tr>
                                                </thead><tbody>`;
                        let bottom = `</tbody></table>`;
                        let main = ``;
                        response.forEach(element => {
                            main += `<tr><td>${element.id}</td><td>${element.name}</td><td>${element.total}</td><td>${element.applied}</td><td>${element.offerprocessing}</td><td>${element.offerreceived}</td><td>${element.coeprocessing}</td><td>${element.coereceived}</td><td>${element.enrolled}</td><td>${element.cancelled}</td></tr>`;

                        });
                        $('#reportTable').html(top+main+bottom);
                        $('#datatablereport').DataTable({
                            dom: 'lBfrtip',
            "bDestroy": true,
            buttons: [
                {
                    extend: "excel",
                    text: "Export To Excel"
                }
            ]
                        });

                }

            });
        }else if($('#Reportbyselect').val() == "branch"){
            $.ajax({
                    type:"POST",
                    url:"/application/report",
                    data:$(this).serialize(),
                    success: function(response){
                        let top = `
                        <table class="table table-striped custom-table mb-0 "
                                                id="datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>Branch Id</th>
                                                        <th>Branch Name</th>
                                                        <th>Total Added</th>
                                                        <th>To be applied</th>
                                                        <th>offer letter processing</th>
                                                        <th>Coe Processing</th>
                                                        <th>Coe Received</th>
                                                        <th>Enrolled</th>
                                                        <th>Cancelled</th>
                                                        <th>Success Rate</th>
                                                    </tr>
                                                </thead><tbody>`;
                        let bottom = `</tbody></table>`;
                        let main = ``;
                        response.forEach(element => {
                            main += `<tr><td>${element.id}</td><td>${element.name}</td><td>${element.total}</td><td>${element.applied}</td><td>${element.offerprocessing}</td><td>${element.offerreceived}</td><td>${element.coeprocessing}</td><td>${element.coereceived}</td><td>${element.enrolled}</td><td>${element.cancelled}</td></tr>`;

                        });
                        $('#reportTable').html(top+main+bottom);
                        $('#datatablereport').DataTable({
                            dom: 'lBfrtip',
            "bDestroy": true,
            buttons: [
                {
                    extend: "excel",
                    text: "Export To Excel"
                }
            ]
                        });

                }
            });
        }
        else if($('#Reportbyselect').val() == "marketingManager"){
            $.ajax({
                    type:"POST",
                    url:"/application/report",
                    data:$(this).serialize(),
                    success: function(response){
                        let top = `
                        <table class="table table-striped custom-table mb-0 "
                                                id="datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>User Id</th>
                                                        <th>Marketer Name</th>
                                                        <th>Total Added</th>
                                                        <th>To be applied</th>
                                                        <th>offer letter processing</th>
                                                        <th>Coe Processing</th>
                                                        <th>Coe Received</th>
                                                        <th>Enrolled</th>
                                                        <th>Cancelled</th>
                                                        <th>Success Rate</th>
                                                    </tr>
                                                </thead><tbody>`;
                        let bottom = `</tbody></table>`;
                        let main = ``;
                        response.forEach(element => {
                            main += `<tr><td>${element.id}</td><td>${element.name}</td><td>${element.total}</td><td>${element.applied}</td><td>${element.offerprocessing}</td><td>${element.offerreceived}</td><td>${element.coeprocessing}</td><td>${element.coereceived}</td><td>${element.enrolled}</td><td>${element.cancelled}</td></tr>`;

                        });
                        $('#reportTable').html(top+main+bottom);
                        $('#datatablereport').DataTable({
                            dom: 'lBfrtip',
            "bDestroy": true,
            buttons: [
                {
                    extend: "excel",
                    text: "Export To Excel"
                }
            ]
                        });

                }
            });
        }
        else if($('#Reportbyselect').val() == "AssignedTo"){
            $.ajax({
                    type:"POST",
                    url:"/application/report",
                    data:$(this).serialize(),
                    success: function(response){
                        let top = `
                        <table class="table table-striped custom-table mb-0 "
                                                id="datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>User Id</th>
                                                        <th>User Name</th>
                                                        <th>Total Added</th>
                                                        <th>To be applied</th>
                                                        <th>offer letter processing</th>
                                                        <th>Coe Processing</th>
                                                        <th>Coe Received</th>
                                                        <th>Enrolled</th>
                                                        <th>Cancelled</th>
                                                        <th>Success Rate</th>
                                                    </tr>
                                                </thead><tbody>`;
                        let bottom = `</tbody></table>`;
                        let main = ``;
                        response.forEach(element => {
                            main += `<tr><td>${element.id}</td><td>${element.name}</td><td>${element.total}</td><td>${element.applied}</td><td>${element.offerprocessing}</td><td>${element.offerreceived}</td><td>${element.coeprocessing}</td><td>${element.coereceived}</td><td>${element.enrolled}</td><td>${element.cancelled}</td></tr>`;

                        });
                        $('#reportTable').html(top+main+bottom);
                        $('#datatablereport').DataTable({
                            dom: 'lBfrtip',
            "bDestroy": true,
            buttons: [
                {
                    extend: "excel",
                    text: "Export To Excel"
                }
            ]
                        });

                }
            });
        }
        else if($('#Reportbyselect').val() == "subagent"){
            $.ajax({
                    type:"POST",
                    url:"/application/report",
                    data:$(this).serialize(),
                    success: function(response){
                        let top = `
                        <table class="table table-striped custom-table mb-0 "
                                                id="datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>Agent Id</th>
                                                        <th>Agent Name</th>
                                                        <th>Total Added</th>
                                                        <th>To be applied</th>
                                                        <th>offer letter processing</th>
                                                        <th>Coe Processing</th>
                                                        <th>Coe Received</th>
                                                        <th>Enrolled</th>
                                                        <th>Cancelled</th>
                                                        <th>Success Rate</th>
                                                    </tr>
                                                </thead><tbody>`;
                        let bottom = `</tbody></table>`;
                        let main = ``;
                        response.forEach(element => {
                            main += `<tr><td>${element.id}</td><td>${element.name}</td><td>${element.total}</td><td>${element.applied}</td><td>${element.offerprocessing}</td><td>${element.offerreceived}</td><td>${element.coeprocessing}</td><td>${element.coereceived}</td><td>${element.enrolled}</td><td>${element.cancelled}</td></tr>`;

                        });
                        $('#reportTable').html(top+main+bottom);
                        $('#datatablereport').DataTable({
                            dom: 'lBfrtip',
            "bDestroy": true,
            buttons: [
                {
                    extend: "excel",
                    text: "Export To Excel"
                }
            ]
                        });


                }
            });
        }else if($('#Reportbyselect').val() == "status"){
            $.ajax({
                    type:"POST",
                    url:"/application/report",
                    data:$(this).serialize(),
                    success: function(response){
                        console.log(response);
                        let top = `
                        <table class="table table-striped custom-table mb-0 "
                                                id="datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>Id</th>
                                                        <th>Client</th>
                                                        <th>Institute</th>
                                                        <th>Course</th>
                                                        <th>Start Date</th>
                                                        <th>Finish Date</th>
                                                        <th>Marketing Manager</th>
                                                        <th>Branch</th>
                                                        <th>Added by</th>
                                                    </tr>
                                                </thead><tbody>`;
                        let bottom = `</tbody></table>`;
                        let main = ``;
                        response.forEach(element =>{
                            main += `<tr><td>${element.id}</td><td>${element.firstName+" "+element.middleName+" "+element.lastName}</td><td>${element.name}</td><td>${element.course}</td><td>${element.intake}</td><td>${element.finishDate}</td><td>${element.marketingManager}</td><td>${element.branch}</td><td>${element.added}</td></tr>`;
                        });
                        $('#reportTable').html(top+main+bottom);
                        $('#datatablereport').DataTable({
                            dom: 'lBfrtip',
            "bDestroy": true,
            buttons: [
                {
                    extend: "excel",
                    text: "Export To Excel"
                }
            ]
                        });

                    }
            });

        }

            });
            let mainHtml = $('#Reportby').html();
            $('#Reportbyselect').change(function(){
                // let mainHtml = $('#Reportby').html();
                if($(this).val() == "institutes" || $(this).val() == "marketingManager" || $(this).val() == "AssignedTo" || $(this).val() == "subagent"||$(this).val() == "branch"){
                    if($(this).val() == "institutes"){
                        $('#Reportbytext').text('Institute');
                    }
                    if($(this).val() == "marketingManager"){
                        $('#Reportbytext').text('Marketing Manager');
                    }
                    if($(this).val() == "AssignedTo"){
                        $('#Reportbytext').text('Assigned To');
                    }
                    if($(this).val() == "subagent"){
                        $('#Reportbytext').text('Sub Agent');
                    }
                    $('#Reportby').html('');

                }
                else if($(this).val() == "status"){
                    $('#Reportbytext').text('Status');
                    $('#Reportby').html(mainHtml);
                    $('.status').select2();

                }


            });
        $('.status').select2();
        $('.selectAgent').select2();
        $('#clientSearch').select2({
        dropdownParent: $('#addApplication'),
        minimumInputLength: 3,
    });
        $('.selectSearch').select2({
        dropdownParent: $('#addApplication'),

    });
        $('#clientSearchedit').select2({
        dropdownParent: $('#editApplication'),
        minimumInputLength: 3,
    });
        $('.selectSearchedit').select2({
        dropdownParent: $('#editApplication'),

    });
    if ($('#branchCheckbox').is(':checked') == true) {
        $('#branchinput').prop('disabled', false)
        $('#branchCheckbox').val('branch');

    } else {
        $('#branchinput').prop('disabled', true);
        $('#branchCheckbox').val('');
    }
    if ($('#statusCheckbox').is(':checked') == true) {
        $('#statusinput').prop('disabled', false)
        $('#statusCheckbox').val('status');

    } else {
        $('#statusinput').prop('disabled', true);
        $('#statusCheckbox').val('');
    }
    if ($('#collageCheckbox').is(':checked') == true) {
        $('#collageinput').prop('disabled', false)
        $('#collageCheckbox').val('collage');

    } else {
        $('#collageinput').prop('disabled', true);
        $('#collageCheckbox').val('');
    }
    if ($('#courseCheckbox').is(':checked') == true) {
        $('#courseinput').prop('disabled', false)
        $('#courseCheckbox').val('course');

    } else {
        $('#courseinput').prop('disabled', true);
        $('#courseCheckbox').val('');
    }
    if ($('#addedCheckbox').is(':checked') == true) {
        $('#addedinput').prop('disabled', false)
        $('#addedCheckbox').val('added');

    } else {
        $('#addedinput').prop('disabled', true);
        $('#addedCheckbox').val('');
    }
    if ($('#clientCheckbox').is(':checked') == true) {
        $('#clientinput').prop('disabled', false)
        $('#clientCheckbox').val('client');

    } else {
        $('#clientinput').prop('disabled', true);
        $('#clientCheckbox').val('');
    }
    if ($('#marketingCheckbox').is(':checked') == true) {
        $('#marketinginput').prop('disabled', false)
        $('#marketingCheckbox').val('marketing');

    } else {
        $('#marketinginput').prop('disabled', true);
        $('#marketingCheckbox').val('');
    }
    if ($('#intakeCheckbox').is(':checked') == true) {
        $('#intakeinput').prop('disabled', false)
        $('#intakeCheckbox').val('intake');

    } else {
        $('#intakeinput').prop('disabled', true);
        $('#intakeCheckbox').val('');
    }
    if ($('#finishCheckbox').is(':checked') == true) {
        $('#finishinput').prop('disabled', false)
        $('#finishCheckbox').val('finish');

    } else {
        $('#finishinput').prop('disabled', true);
        $('#finishCheckbox').val('');
    }
    if ($('#superCheckbox').is(':checked') == true) {
        $('#superinput').prop('disabled', false)
        $('#superCheckbox').val('super');

    } else {
        $('#superinput').prop('disabled', true);
        $('#superCheckbox').val('');
    }
    if ($('#subCheckbox').is(':checked') == true) {
        $('#subinput').prop('disabled', false)
        $('#subCheckbox').val('sub');

    } else {
        $('#subinput').prop('disabled', true);
        $('#subCheckbox').val('');
    }
    if ($('#assignCheckbox').is(':checked') == true) {
        $('#assigninput').prop('disabled', false)
        $('#assignCheckbox').val('assign');

    } else {
        $('#assigninput').prop('disabled', true);
        $('#assignCheckbox').val('');
    }
    $('#branchCheckbox').change(function() {


let checked = false;
if ($(this).is(':checked') == true) {
    checked = false;
    $(this).val('branch');

} else {
    checked = true;
    $(this).val('');
}
$('#branchinput').prop('disabled', checked)

});
    $('#statusCheckbox').change(function() {


let checked = false;
if ($(this).is(':checked') == true) {
    checked = false;
    $(this).val('status');

} else {
    checked = true;
    $(this).val('');
}
$('#statusinput').prop('disabled', checked)

});
    $('#collageCheckbox').change(function() {


let checked = false;
if ($(this).is(':checked') == true) {
    checked = false;
    $(this).val('collage');

} else {
    checked = true;
    $(this).val('');
}
$('#collageinput').prop('disabled', checked)

});
    $('#courseCheckbox').change(function() {


let checked = false;
if ($(this).is(':checked') == true) {
    checked = false;
    $(this).val('course');

} else {
    checked = true;
    $(this).val('');
}
$('#courseinput').prop('disabled', checked)

});
    $('#addedCheckbox').change(function() {


let checked = false;
if ($(this).is(':checked') == true) {
    checked = false;
    $(this).val('added');

} else {
    checked = true;
    $(this).val('');
}
$('#addedinput').prop('disabled', checked)

});
    $('#clientCheckbox').change(function() {


let checked = false;
if ($(this).is(':checked') == true) {
    checked = false;
    $(this).val('client');

} else {
    checked = true;
    $(this).val('');
}
$('#clientinput').prop('disabled', checked)

});
    $('#marketingCheckbox').change(function() {


let checked = false;
if ($(this).is(':checked') == true) {
    checked = false;
    $(this).val('marketing');

} else {
    checked = true;
    $(this).val('');
}
$('#marketinginput').prop('disabled', checked)

});
    $('#intakeCheckbox').change(function() {


let checked = false;
if ($(this).is(':checked') == true) {
    checked = false;
    $(this).val('intake');

} else {
    checked = true;
    $(this).val('');
}
$('#intakeinput').prop('disabled', checked)

});
    $('#finishCheckbox').change(function() {


let checked = false;
if ($(this).is(':checked') == true) {
    checked = false;
    $(this).val('finish');

} else {
    checked = true;
    $(this).val('');
}
$('#finishinput').prop('disabled', checked)

});
    $('#superCheckbox').change(function() {


let checked = false;
if ($(this).is(':checked') == true) {
    checked = false;
    $(this).val('super');

} else {
    checked = true;
    $(this).val('');
}
$('#superinput').prop('disabled', checked)

});
    $('#subCheckbox').change(function() {


let checked = false;
if ($(this).is(':checked') == true) {
    checked = false;
    $(this).val('sub');

} else {
    checked = true;
    $(this).val('');
}
$('#subinput').prop('disabled', checked)

});
    $('#assignCheckbox').change(function() {


let checked = false;
if ($(this).is(':checked') == true) {
    checked = false;
    $(this).val('assign');

} else {
    checked = true;
    $(this).val('');
}
$('#assigninput').prop('disabled', checked)

});
     // for limiting checkbox
     $('.checkbox').click(function() {
                if ($('.checkbox:checked').length >= 5) {
                    $(".checkbox").not(":checked").attr("disabled", true);
                } else
                    $(".checkbox").not(":checked").removeAttr('disabled');
            });
    $('.convertClosed').click(function() {
                $("#action").modal('show');
                $('#actionbtn').attr('href', "/applicationClosed/" + $(this).val());
                $('#actionp').text("Do you really want to Convert To closed.");
            });
    $('.new').click(function() {
                $("#action").modal('show');
                $('#actionbtn').attr('href', "/application/applied/" + $(this).val());
                $('#actionp').text("Do you really want to Reopen Application.");
            });
            $('.applyoffer').click(function() {
                $("#action").modal('show');
                $('#actionbtn').attr('href', "/application/offerprocessing/" + $(this).val());
                $('#actionp').text("Do you really want to Convert To offer letter processing.");
            });
            $('.offerIssued').click(function() {
                $("#action").modal('show');
                $('#actionbtn').attr('href', "/application/offerissued/" + $(this).val());
                $('#actionp').text("Do you really want to Convert To offer letter Issued.");
            });
            $('.COEprocessing').click(function() {
                $("#action").modal('show');
                $('#actionbtn').attr('href', "/application/COE/" + $(this).val());
                $('#actionp').text("Do you really want to Convert To COE Processing.");
            });
            $('.coeIssued').click(function() {
                $("#action").modal('show');
                $('#actionbtn').attr('href', "/application/COEIssued/" + $(this).val());
                $('#actionp').text("Do you really want to Convert To COE Issued.");
            });
            $('.enrolled').click(function() {
                $("#action").modal('show');
                $('#actionbtn').attr('href', "/application/Enrolled/" + $(this).val());
                $('#actionp').text("Do you really want to Convert To Enrolled.");
            });
            $('.Completed').click(function() {
                $("#action").modal('show');
                $('#actionbtn').attr('href', "/application/completed/" + $(this).val());
                $('#actionp').text("Do you really want to Convert To Completed.");
            });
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
    // ajax for getting data of institue id
    $('.AddInstitute').change(function(){

        $.ajax({
            type:"GET",
            url:"fetchInstitue/"+$(this).val(),
            success:function(response){
                let locationHtml = "";
                let Intake = "";
                let Course = "";
                response.location.forEach((location) => {
                    locationHtml += "<option value='"+location.id+"'>"+location.street+","+location.subrub+","+location.state+"</option>";
                });
                response.intake.forEach((intake) => {
                    Intake += "<option value='"+intake.intakeDate+"'>"+intake.intakeDate+"</option>";
                });
                response.course.forEach((course) => {
                    Course += "<option value='"+ course.courseName +"'>"+ course.courseName +"</option>";
                });

                $('.location').html(locationHtml);
                $('.intake').html(Intake);
                $('.course').html(Course);




            }
        })



    });
    //ajax to fetch edit data\
    $('.editapplication').click(function(){
        $.ajax({
            type:"GET",
            url:'/editApplication/'+ $(this).val(),
            success:function(response){
                $.ajax({
                    type:"GET",
                    url:"fetchInstitue/"+response.application.instuteId,
                    success:function(responseInstitute){
                        let locationHtml = "";
                        let Intake = "";
                        let Course = "";
                        responseInstitute.location.forEach((location) => {
                            locationHtml += "<option value='"+location.id+"'>"+location.street+","+location.subrub+","+location.state+"</option>";
                        });
                        responseInstitute.intake.forEach((intake) => {
                            Intake += "<option value='"+intake.intakeDate+"'>"+intake.intakeDate+"</option>";
                        });
                        responseInstitute.course.forEach((course) => {
                            Course += "<option value='"+ course.courseName +"'>"+ course.courseName +"</option>";
                        });

                        $('.location').html(locationHtml);
                        $('.intake').html(Intake);
                        $('.course').html(Course);

                    }
                });
                $('#assignUser').val(response.application.assignUser);
                $('#studentId').val(response.application.studentId);
                // $('#institute').val(response.application.instuteId);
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
    $('.assign').click(function(){
        $('#assignuser').modal('show');
        $('#appId').val($(this).val());
    })
          // for data table
    var table = $('#datatable1').DataTable({
                dom: 'lBfrtip',
                "bDestroy": true,
                buttons: [
                    'copy', 'csv', 'excel', {
                        extend: "pdf",
                        className: "btn-primary"
                    }, 'print'
                ]
                //    table.buttons().container().appendTo('.buttonsprint1')
            })
            table.buttons().container().appendTo('.buttonsprint1');
            var table2 = $('#datatable2').DataTable({
                dom: 'lBfrtip',
                "bDestroy": true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]

            })
            table2.buttons().container().appendTo('.buttonsprint2');
            var table3 = $('#datatable3').DataTable({
                dom: 'lBfrtip',
                "bDestroy": true,
                buttons: [
                    'copy', 'csv', 'excel', {
                        extend: "pdf",
                        className: "btn-primary"
                    }, 'print'
                ]
                //    table.buttons().container().appendTo('.buttonsprint1')
            })
            table3.buttons().container().appendTo('.buttonsprint3');


    });
    $('#advancedForm').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: "POST",
                    url: "/application/advanced",
                    data: $(this).serialize(),
                    success: function(result) {

                        const top = `<table class="table table-striped table-nowrap custom-table mb-0"id="datatableAdvanced" CELLSPACING="0">
                                                    <thead>
                                                        <tr>
                                                            <th> Id</th>
                                                            <th>Client Name</th>
                                                            <th>DOB</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Collage Name</th>
                                                            <th>Course Name</th>
                                                            <th>Start date</th>
                                                            <th>Branch office</th>
                                                            <th>Actions</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>`;

                        const bottom = `</tbody>
                                    </table>`;
                        let main = "";
                        result.application.map((response) => {
                            main += `<tr><td>` + response.id + `</td><td>` + response.firstName + ` ` + response.middleName + ` ` + response.lastName + `</td><td>` +response.dateOfBirth+`</td><td>`+ response.phoneNumber +
                                `</td><td>` + response.emailAddress + `</td><td>` +response.name+`</td><td>` + response.course +
                                `</td><td>` + response.intake + `</td><td>` +
                                response.branch + `</td></tr>`;

                        });
                        $('#advancedTable').html(top + main + bottom);
                        $('#datatableAdvanced').DataTable({
                            dom: 'lfrtip',
                            "bDestroy": true,

                        });


                    }
                });

            });

    </script>
@endsection
