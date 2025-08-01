@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-mobile'></i>
                        </span> Visa Manager
                    </h3>
                </div>
                <div class="col text-end">

                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Visa</li>

                    </ul>
                </div>
            </div>
            <div class="card mt-4">
                <div class="card-body">
                    <h4 class="mb-3 d-flex justify-content-between">Visa Manager <span><Button class="btn btn-primary"
                                data-bs-toggle="modal" data-bs-target="#addVisa">Add
                                Visa</Button></span></h4>
                    <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded ">
                        <li class="nav-item"><a class="nav-link active" href="#visaDashboard" data-bs-toggle="tab">Visa
                                Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="#visaTracker" data-bs-toggle="tab">visa Tracker</a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="#visaReport" data-bs-toggle="tab">Visa Report</a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="#AdvanceSearch" data-bs-toggle="tab">Advanced
                                search</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane show active" id="visaDashboard">
                            <div class="page-header pt-3 mb-0 ">
                                <div class="row">
                                    <div class="card">
                                        <div class="card-header">
                                            Visa Summary
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            Enquiry
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">
                                                                    {{ $enquiry->count() }}</h1>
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
                                                        <div class="card-header">
                                                            Visa Applied
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">
                                                                    {{ $applied->count() }}</h1>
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
                                                        <div class="card-header">
                                                            Case Opened
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">
                                                                    {{ $opened->count() }}</h1>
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
                                                        <div class="card-header">
                                                            Granted
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">
                                                                    {{ $granted->count() }}</h1>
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
                                                        <div class="card-header">
                                                            Rejected
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">
                                                                    {{ $rejected->count() }}</h1>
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
                                                    Case opened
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
                                                                    <th>Name</th>
                                                                    <th>Phone</th>
                                                                    <th>VisaType</th>
                                                                    <th>Case Opened</th>
                                                                    <th class="text-end">Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($opened as $openedcase)
                                                                    <tr>
                                                                        <td>{{ 'VTI' . sprintf('%04d', $openedcase->id) }}
                                                                        </td>
                                                                        <td>{{ $openedcase->firstName . ' ' . $openedcase->middleName . ' ' . $openedcase->lastName }}
                                                                        </td>
                                                                        <td>{{ $openedcase->phoneNumber }}</td>
                                                                        <td>{{ $openedcase->type . ' sublclass(' . $openedcase->class . ')' }}
                                                                        </td>
                                                                        <td>{{ $openedcase->openedDate }}</td>
                                                                        <td class="text-center">
                                                                            <div class="dropdown dropdown-action">
                                                                                <a href=""
                                                                                    class="action-icon dropdown-toggle"
                                                                                    data-bs-toggle="dropdown"
                                                                                    aria-expanded="false"><i
                                                                                        class='bx bx-dots-vertical-rounded'></i></a>
                                                                                <div
                                                                                    class="dropdown-menu dropdown-menu-right">
                                                                                    <button class="dropdown-item"
                                                                                        value="{{ $openedcase->id }}">Notify
                                                                                        Client</button>
                                                                                    <a class="dropdown-item"
                                                                                        href="">View</a>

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
                                        <div class="row">
                                            <div class="card">
                                                <div class="card-header">
                                                    Expiring Visas
                                                </div>
                                                <div class="card-body">
                                                    <div class="page-header pt-3 mb-0 ">
                                                        <div class="row">
                                                            <div class="col pb-2 buttonsprint9">

                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="table-responsive">
                                                        <table class="table table-striped table-nowrap custom-table mb-0"
                                                            id="datatable9">
                                                            <thead>
                                                                <tr>

                                                                    <th>Id</th>
                                                                    <th>Name</th>
                                                                    <th>Phone</th>
                                                                    <th>VisaType</th>
                                                                    <th>Case Opened</th>
                                                                    <th class="text-end">Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($expire as $expirevisa)
                                                                    <tr>
                                                                        <td>{{ 'VTI' . sprintf('%04d', $expirevisa->id) }}
                                                                        </td>
                                                                        <td>{{ $expirevisa->firstName . ' ' . $expirevisa->middleName . ' ' . $expirevisa->lastName }}
                                                                        </td>
                                                                        <td>{{ $expirevisa->phoneNumber }}</td>
                                                                        <td>{{ $expirevisa->type . ' sublclass(' . $expirevisa->class . ')' }}
                                                                        </td>
                                                                        <td>{{ $expirevisa->expireDate }}</td>
                                                                        <td class="text-center">
                                                                            <div class="dropdown dropdown-action">
                                                                                <a href=""
                                                                                    class="action-icon dropdown-toggle"
                                                                                    data-bs-toggle="dropdown"
                                                                                    aria-expanded="false"><i
                                                                                        class='bx bx-dots-vertical-rounded'></i></a>
                                                                                <div
                                                                                    class="dropdown-menu dropdown-menu-right">
                                                                                    <button class="dropdown-item"
                                                                                        value="{{ $expirevisa->id }}">Notify
                                                                                        Client</button>
                                                                                    <a class="dropdown-item"
                                                                                        href="">View</a>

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
                        <div class="tab-pane" id="visaTracker">
                            <div class="card-body">
                                <ul class="nav nav-tabs nav-tabs-solid  nav-justified" style="background: transparent;">
                                    <li class="nav-item"><a class="nav-link active" href="#enquiry"
                                            data-bs-toggle="tab">Enquiry({{ $enquiry->count() }})</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#drafted"
                                            data-bs-toggle="tab">Drafted({{ $drafted->count() }})</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#ready" data-bs-toggle="tab">Ready
                                            to apply({{ $ready->count() }})</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#applied" data-bs-toggle="tab">Visa
                                            Appplied({{ $applied->count() }})</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#opened" data-bs-toggle="tab">Case
                                            Opened({{ $opened->count() }})</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#granted"
                                            data-bs-toggle="tab">Granted({{ $granted->count() }})</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#rejected"
                                            data-bs-toggle="tab">Rejected({{ $rejected->count() }})</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#withdrawn"
                                            data-bs-toggle="tab">Withdrawn({{ $withdrawn->count() }})</a></li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane show active" id="enquiry">
                                        <div class="row">
                                            <h4>Enquiry</h4>
                                            <div class="buttonsprint2 mb-3">

                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap custom-table mb-0"
                                                    id="datatable2" CELLSPACING=0>
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th>Id</th>
                                                            <th>Added</th>
                                                            <th>Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Visa Type</th>
                                                            <th>Visa Expiry Date</th>
                                                            <th>Service Fee</th>
                                                            <th>Added By</th>
                                                            <th>Assigned To</th>
                                                            <th class="text-end">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($enquiry as $enquiry)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name="category"
                                                                            class="checkboxone">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ 'VTI' . sprintf('%04d', $enquiry->id) }}</td>
                                                                <td>{{ $enquiry->created_at }}</td>
                                                                <td>{{ $enquiry->firstName . ' ' . $enquiry->middleName . ' ' . $enquiry->lastName }}
                                                                </td>
                                                                <td>{{ $enquiry->phoneNumber }}</td>
                                                                <td>{{ $enquiry->emailAddress }}</td>
                                                                <td>{{ $enquiry->type . ' subclass(' . $enquiry->class . ')' }}
                                                                </td>
                                                                <td>{{ $enquiry->expiry }}</td>
                                                                <td>{{ $enquiry->serviceCharge }}</td>
                                                                <td>{{ $enquiry->added }}</td>
                                                                <td>
                                                                    @if ($enquiry->assignUser === '' || $enquiry->assignUser === null)
                                                                        <button
                                                                            class="btn btn-success btn-sm assignUservisa"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignuser"
                                                                            value="{{ $enquiry->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button
                                                                            class="btn btn-primary btn-sm assignUservisa"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $enquiry->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignuser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $enquiry->assignUser }}</button>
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

                                                                            <button class="dropdown-item"
                                                                                value="{{ $enquiry->id }}">View</button>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $enquiry->id }}">Edit</button>
                                                                            <button class="dropdown-item  drafted"
                                                                                value="{{ $enquiry->id }}">To be
                                                                                Drafted</button>
                                                                            <button class="dropdown-item withdraw"
                                                                                value="{{ $enquiry->id }}">Withdraw</button>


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
                                    <div class="tab-pane" id="drafted">
                                        <div class="row">
                                            <h4>Drafted</h4>
                                            <div class="buttonsprint1 mb-3">
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap custom-table mb-0"
                                                    id="datatable1">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th>Id</th>
                                                            <th>Added</th>
                                                            <th>Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Visa Type</th>
                                                            <th>Visa Expiry Date</th>
                                                            <th>Service Fee</th>
                                                            <th>Added By</th>
                                                            <th>Assigned To</th>
                                                            <th class="text-end">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($drafted as $drafted)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name="category"
                                                                            class="checkboxone">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ 'VTI' . sprintf('%04d', $drafted->id) }}</td>
                                                                <td>{{ $drafted->created_at }}</td>
                                                                <td>{{ $drafted->firstName . ' ' . $drafted->middleName . ' ' . $drafted->lastName }}
                                                                </td>
                                                                <td>{{ $drafted->phoneNumber }}</td>
                                                                <td>{{ $drafted->emailAddress }}</td>
                                                                <td>{{ $drafted->type . ' subclass(' . $drafted->class . ')' }}
                                                                </td>
                                                                <td>{{ $drafted->expiry }}</td>
                                                                <td>{{ $drafted->serviceCharge }}</td>
                                                                <td>{{ $drafted->added }}</td>
                                                                <td>
                                                                    @if ($drafted->assignUser === '' || $drafted->assignUser === null)
                                                                        <button class="btn btn-success btn-sm leadsId"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignuser"
                                                                            value="{{ $drafted->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm leadsIdEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $drafted->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $drafted->assignUser }}</button>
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

                                                                            <button class="dropdown-item"
                                                                                value="{{ $drafted->id }}">View</button>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $drafted->id }}">Edit</button>
                                                                            <button class="dropdown-item ready"
                                                                                value="{{ $drafted->id }}">Ready to
                                                                                apply</button>
                                                                            <button class="dropdown-item Withdraw"
                                                                                value="{{ $drafted->id }}">Withdraw</button>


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
                                    <div class="tab-pane" id="ready">
                                        <div class="row">
                                            <h4>Ready To Apply</h4>
                                            <div class="buttonsprint8 mb-3">

                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap custom-table mb-0 "
                                                    id="datatable8" >
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th>Id</th>
                                                            <th>Added</th>
                                                            <th>Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Visa Type</th>
                                                            <th>Visa Expiry Date</th>
                                                            <th>Service Fee</th>
                                                            <th>Added By</th>
                                                            <th>Assigned To</th>
                                                            <th class="text-end">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($ready as $ready)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name="category"
                                                                            class="checkboxone">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ 'VTI' . sprintf('%04d', $ready->id) }}</td>
                                                                <td>{{ $ready->created_at }}</td>
                                                                <td>{{ $ready->firstName . ' ' . $ready->middleName . ' ' . $ready->lastName }}
                                                                </td>
                                                                <td>{{ $ready->phoneNumber }}</td>
                                                                <td>{{ $ready->emailAddress }}</td>
                                                                <td>{{ $ready->type . ' subclass(' . $ready->class . ')' }}
                                                                </td>
                                                                <td>{{ $ready->expiry }}</td>
                                                                <td>{{ $ready->serviceCharge }}</td>
                                                                <td>{{ $ready->added }}</td>
                                                                <td>
                                                                    @if ($ready->assignUser === '' || $ready->assignUser === null)
                                                                        <button class="btn btn-success btn-sm leadsId"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignuser"
                                                                            value="{{ $ready->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm leadsIdEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $ready->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $ready->assignUser }}</button>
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

                                                                            <button class="dropdown-item"
                                                                                value="{{ $ready->id }}">View</button>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $ready->id }}">Edit</button>
                                                                            <button class="dropdown-item applied" data-bs-target="#appliedmodal" data-bs-toggle="modal"
                                                                                value="{{ $ready->id }}">Apply</button>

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
                                    <div class="tab-pane" id="applied">
                                        <div class="row">
                                            <h4>Visa Applied</h4>
                                            <div class="buttonsprint3 mb-3">

                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap custom-table mb-0"
                                                    id="datatable3">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th>Id</th>
                                                            <th>Applied</th>
                                                            <th>Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Visa Type</th>

                                                            <th>Service Fee</th>
                                                            <th>Added By</th>
                                                            <th>Assigned To</th>
                                                            <th class="text-end">Actions</th>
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
                                                                <td>{{ 'VTI' . sprintf('%04d', $applied->id) }}</td>
                                                                <td>{{ $applied->appliedDate }}</td>
                                                                <td>{{ $applied->firstName . ' ' . $applied->middleName . ' ' . $applied->lastName }}
                                                                </td>
                                                                <td>{{ $applied->phoneNumber }}</td>
                                                                <td>{{ $applied->emailAddress }}</td>
                                                                <td>{{ $applied->type . ' subclass(' . $applied->class . ')' }}
                                                                </td>

                                                                <td>{{ $applied->serviceCharge }}</td>
                                                                <td>{{ $applied->added }}</td>
                                                                <td>
                                                                    @if ($applied->assignUser === '' || $applied->assignUser === null)
                                                                        <button class="btn btn-success btn-sm leadsId"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignuser"
                                                                            value="{{ $applied->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm leadsIdEdit"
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

                                                                            <button class="dropdown-item"
                                                                                value="{{ $applied->id }}">View</button>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $applied->id }}">Edit</button>
                                                                            <button class="dropdown-item opened" data-bs-target="#appliedmodal" data-bs-toggle="modal"
                                                                                value="{{ $applied->id }}">Case
                                                                                Opened</button>
                                                                            <button class="dropdown-item granted" data-bs-target="#grantedmodal" data-bs-toggle="modal"
                                                                                value="{{ $applied->id }}">Visa
                                                                                Granted</button>
                                                                            <button class="dropdown-item rejected" data-bs-target="#appliedmodal" data-bs-toggle="modal"
                                                                                value="{{ $applied->id }}">Visa
                                                                                Rejected</button>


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
                                    <div class="tab-pane" id="opened">
                                        <div class="row">
                                            <h4>Case Opened</h4>
                                            <div class="buttonsprint4 mb-3">

                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap custom-table mb-0"
                                                    id="datatable4">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th>Id</th>
                                                            <th>Opened</th>
                                                            <th>Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Visa Type</th>
                                                            <th>Service Fee</th>
                                                            <th>Added By</th>
                                                            <th>Assigned To</th>
                                                            <th class="text-end">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($opened as $opened)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name="category"
                                                                            class="checkboxone">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ 'VTI' . sprintf('%04d', $opened->id) }}</td>
                                                                <td>{{ $opened->openedDate }}</td>
                                                                <td>{{ $opened->firstName . ' ' . $opened->middleName . ' ' . $opened->lastName }}
                                                                </td>
                                                                <td>{{ $opened->phoneNumber }}</td>
                                                                <td>{{ $opened->emailAddress }}</td>
                                                                <td>{{ $opened->type . ' subclass(' . $opened->class . ')' }}
                                                                </td>
                                                                <td>{{ $opened->serviceCharge }}</td>
                                                                <td>{{ $opened->added }}</td>
                                                                <td>
                                                                    @if ($opened->assignUser === '' || $opened->assignUser === null)
                                                                        <button class="btn btn-success btn-sm leadsId"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignuser"
                                                                            value="{{ $opened->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm leadsIdEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $opened->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $opened->assignUser }}</button>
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

                                                                            <button class="dropdown-item"
                                                                                value="{{ $opened->id }}">View</button>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $opened->id }}">Edit</button>
                                                                            <button class="dropdown-item granted" data-bs-target="#grantedmodal" data-bs-toggle="modal"
                                                                                value="{{ $opened->id }}">Visa
                                                                                Granted</button>
                                                                            <button class="dropdown-item rejected"  data-bs-target="#appliedmodal" data-bs-toggle="modal"
                                                                                value="{{ $opened->id }}">Visa
                                                                                Rejected</button>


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
                                    <div class="tab-pane" id="granted">
                                        <div class="row">
                                            <h4>Visa Granted</h4>
                                            <div class="buttonsprint5 mb-3">

                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap custom-table mb-0"
                                                    id="datatable5">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th>Id</th>
                                                            <th>Granted</th>
                                                            <th>Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Visa Type</th>
                                                            <th>Visa Expiry Date</th>
                                                            <th>Service Fee</th>
                                                            <th>Added By</th>
                                                            <th>Assigned To</th>
                                                            <th class="text-end">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($granted as $granted)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name="category"
                                                                            class="checkboxone">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ 'VTI' . sprintf('%04d', $granted->id) }}</td>
                                                                <td>{{ $granted->grantedDate }}</td>
                                                                <td>{{ $granted->firstName . ' ' . $granted->middleName . ' ' . $granted->lastName }}
                                                                </td>
                                                                <td>{{ $granted->phoneNumber }}</td>
                                                                <td>{{ $granted->emailAddress }}</td>
                                                                <td>{{ $granted->type . ' subclass(' . $granted->class . ')' }}
                                                                </td>
                                                                <td>{{ $granted->expiry }}</td>
                                                                <td>{{ $granted->serviceCharge }}</td>
                                                                <td>{{ $granted->added }}</td>
                                                                <td>
                                                                    @if ($granted->assignUser === '' || $granted->assignUser === null)
                                                                        <button class="btn btn-success btn-sm leadsId"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignuser"
                                                                            value="{{ $granted->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm leadsIdEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $granted->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $granted->assignUser }}</button>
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

                                                                            <button class="dropdown-item"
                                                                                value="{{ $granted->id }}">View</button>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $granted->id }}">Edit</button>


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
                                    <div class="tab-pane" id="rejected">
                                        <div class="row">
                                            <h4>Visa Rejected</h4>
                                            <div class="buttonsprint6 mb-3">

                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap custom-table mb-0"
                                                    id="datatable6">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th>Id</th>
                                                            <th>Rejected</th>
                                                            <th>Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Visa Type</th>

                                                            <th>Service Fee</th>
                                                            <th>Added By</th>
                                                            <th>Assigned To</th>
                                                            <th class="text-end">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($rejected as $rejected)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name="category"
                                                                            class="checkboxone">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ 'VTI' . sprintf('%04d', $rejected->id) }}</td>
                                                                <td>{{ $rejected->grantedDate }}</td>
                                                                <td>{{ $rejected->firstName . ' ' . $rejected->middleName . ' ' . $rejected->lastName }}
                                                                </td>
                                                                <td>{{ $rejected->phoneNumber }}</td>
                                                                <td>{{ $rejected->emailAddress }}</td>
                                                                <td>{{ $rejected->type . ' subclass(' . $rejected->class . ')' }}
                                                                </td>

                                                                <td>{{ $rejected->serviceCharge }}</td>
                                                                <td>{{ $rejected->added }}</td>
                                                                <td>
                                                                    @if ($rejected->assignUser === '' || $rejected->assignUser === null)
                                                                        <button class="btn btn-success btn-sm leadsId"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignuser"
                                                                            value="{{ $rejected->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm leadsIdEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $rejected->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $rejected->assignUser }}</button>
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

                                                                            <button class="dropdown-item"
                                                                                value="{{ $rejected->id }}">View</button>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $rejected->id }}">Edit</button>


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
                                    <div class="tab-pane" id="withdrawn">
                                        <div class="row">
                                            <h4>Withdrawn</h4>
                                            <div class="buttonsprint7 mb-3">

                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap custom-table mb-0"
                                                    id="datatable7">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th>Id</th>
                                                            <th>Withdrawn</th>
                                                            <th>Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Visa Type</th>
                                                            <th>Service Fee</th>
                                                            <th>Added By</th>
                                                            <th>Assigned To</th>
                                                            <th class="text-end">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($withdrawn as $withdrawn)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name="category"
                                                                            class="checkboxone">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ 'VTI' . sprintf('%04d', $withdrawn->id) }}</td>
                                                                <td>{{ $withdrawn->grantedDate }}</td>
                                                                <td>{{ $withdrawn->firstName . ' ' . $withdrawn->middleName . ' ' . $withdrawn->lastName }}
                                                                </td>
                                                                <td>{{ $withdrawn->phoneNumber }}</td>
                                                                <td>{{ $withdrawn->emailAddress }}</td>
                                                                <td>{{ $withdrawn->type . ' subclass(' . $withdrawn->class . ')' }}
                                                                </td>
                                                                <td>{{ $withdrawn->serviceCharge }}</td>
                                                                <td>{{ $withdrawn->added }}</td>
                                                                <td>
                                                                    @if ($withdrawn->assignUser === '' || $withdrawn->assignUser === null)
                                                                        <button class="btn btn-success btn-sm leadsId"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignuser"
                                                                            value="{{ $withdrawn->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm leadsIdEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $withdrawn->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $withdrawn->assignUser }}</button>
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

                                                                            <button class="dropdown-item"
                                                                                value="{{ $withdrawn->id }}">View</button>
                                                                            <button class="dropdown-item editapplication"
                                                                                data-bs-target="#editApplication"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $withdrawn->id }}">Edit</button>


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
                        <div class="tab-pane" id="visaReport">
                            <div class="">
                                <div class="card-header">
                                    <h5 class="page-title m-0 position-relative">
                                        Filter options <span class="position-absolute top-0 end-0 bottom-0"><button
                                                id="filterBtnReport" class="btn btn-primary btn-sm">search</button></span>
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="col">
                                        <div class="form-group d-flex ">
                                            <label for="">Generate Lead Report By</label>
                                            <select name="" id="Reportbyselect" class="form-control">
                                                <option value="status">status</option>
                                                <option value="visaType">Visa Type</option>
                                                <option value="Assignuser">Assigned Users</option>
                                                <option value="Addedby">Added By</option>
                                                <option value="branch">Branch</option>
                                            </select>
                                        </div>
                                        <div class="card">
                                            <div class="card-header" id="Reportbytext">
                                                Status
                                            </div>
                                            <div class="card-body">
                                                <div class="form-group">
                                                    <label for="" class="form-label">Added/Updated Date</label>
                                                    <input type="text" id="addedUpdatedDate"
                                                        class="daterange form-control">
                                                </div>
                                                <div id="Reportby">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="form-group">
                                                                <label for="" class="form-label">Branch</label>
                                                                <select name="" id="branchStatus"
                                                                    class="form-control">
                                                                    <option value="all">All</option>
                                                                    @foreach ($branch as $branchleadreport)
                                                                        <option value="{{ $branchleadreport->name }}">
                                                                            {{ $branchleadreport->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col">
                                                            <div class="form-group">
                                                                <label for="" class="form-label">Added By</label>
                                                                <select name="" id="addedbyStatus"
                                                                    class="form-control">
                                                                    <option value="all">All</option>
                                                                    @foreach ($user as $userleadreport)
                                                                        <option value="{{ $userleadreport->userName }}">
                                                                            {{ $userleadreport->userName }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="form-group">
                                                                <label for="" class="form-label">Stage</label>
                                                                <select name="" id="stageStatus"
                                                                    class="form-control">
                                                                    <option value="all">All</option>
                                                                    <option value="0">Enquiry</option>
                                                                    <option value="1">Drafted</option>
                                                                    <option value="2">Ready To Apply</option>
                                                                    <option value="3">Visa Applied</option>
                                                                    <option value="4">Case Opened</option>
                                                                    <option value="5">Granted</option>
                                                                    <option value="6">Rejected</option>
                                                                    <option value="7">Withdrawn</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group">
                                                                <label for="" class="form-label">Visa Type</label>
                                                                <select name="" id="categoryStatus"
                                                                    class="form-control">
                                                                    <option value="all">All</option>
                                                                    @foreach ($visaTypes as $visaTypesleadreport)
                                                                        <option value="{{ $visaTypesleadreport->id }}">
                                                                            {{ $visaTypesleadreport->type . '(' . $visaTypesleadreport->class . ')' }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group">
                                                                <label for="" class="form-label">Assigned
                                                                    To</label>
                                                                <select name="" id="assignedtoStatus"
                                                                    class="form-control">
                                                                    <option value="all">All</option>
                                                                    @foreach ($user as $userassignedleadreport)
                                                                        <option
                                                                            value="{{ $userassignedleadreport->userName }}">
                                                                            {{ $userassignedleadreport->userName }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="table-responsive" id="reportTable">
                                                    <div class="exportButton">

                                                    </div>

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
                                        <h5 class="page-title m-0 position-relative">
                                            <b>Filter options</b><small>(Tick the field you would like to show in the search
                                                list(Max:5))</small>
                                            <form action="" id="advancedForm" method="post">
                                                @csrf
                                                <span class="position-absolute top-0 end-0 bottom-0"><button
                                                        id="filterbtn" class="btn btn-primary btn-sm"
                                                        type="submit">search</button></span>
                                        </h5>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">

                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="statusCheckbox"
                                                    class="checkbox" checked>
                                                <label for="">Stage</label>
                                                <select name="stage" id="statusInput" class="form-control">
                                                    <option value="">All</option>
                                                    <option value="0">Enquiry</option>
                                                    <option value="1">Drafted</option>
                                                    <option value="2">Ready to apply</option>
                                                    <option value="3">Visa Applied</option>
                                                    <option value="4">Case Opened</option>
                                                    <option value="5">Granted</option>
                                                    <option value="6">Rejected</option>
                                                    <option value="7">Withdrawn</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="addedcheckbox"
                                                    class="checkbox">
                                                <label for="">Added By</label>
                                                <select name="added" id="addedinput" class="form-control">
                                                    <option value="">All</option>
                                                    @foreach ($user as $userAdded)
                                                        <option value="{{ $userAdded->userName }}">
                                                            {{ $userAdded->userName }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="clientcheckbox"
                                                    class="checkbox">
                                                <label for="">Client</label>
                                                <select class="form-control" id="clientinput" name="client"
                                                    style="width: 100%">
                                                    <option value="">Select</option>
                                                    @foreach ($client as $advanceClient)
                                                        <option value="{{ $advanceClient->id }}">
                                                            {{ $advanceClient->firstName . ' ' . $advanceClient->middleName . ' ' . $advanceClient->lastName . ' (' . $advanceClient->phoneNumber . ')' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="expirycheckbox"
                                                    class="checkbox">
                                                <label for="">Expiry Date</label>
                                                <input type="text" class="daterange form-control" name="expiry"
                                                    id="expiryinput">
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <input type="checkbox" name="checkbox[]" id="servicecheckbox"
                                                    class="checkbox" checked>
                                                <label for="">Visa Service Fee</label>
                                                <div class="row">
                                                    <div class="col"><input type="text" class="form-control"
                                                            placeholder="from" name="visaFrom" id="visainputfrom"></div>
                                                    <div class="col"><input type="text" class="form-control"
                                                            placeholder="to" name="visaTo" id="visainputto"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <input type="checkbox" name="checkbox[]" id="visatypecheckbox"
                                                class="checkbox" checked>
                                            <label for="">Visa Type</label>
                                            <select name="visatype" id="visatypeInput" class="form-control">
                                                <option value="">All</option>
                                                @foreach ($visaTypes as $visaTypesadvance)
                                                    <option value="{{ $visaTypesadvance->id }}">
                                                        {{ $visaTypesadvance->type . '(' . $visaTypesadvance->class . ')' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col">
                                            <input type="checkbox" name="checkbox[]" id="branchcheckbox"
                                                class="checkbox" checked>
                                            <label for="">Branch</label>
                                            <select name="branch" id="branchinput" class="form-control">
                                                <option value="">All</option>
                                                @foreach ($branch as $branchAdvance)
                                                    <option value="{{ $branchAdvance->name }}">
                                                        {{ $branchAdvance->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col">
                                            <input type="checkbox" name="checkbox[]" id="assigncheckbox"
                                                class="checkbox">
                                            <label for="">Assigned to</label>
                                            <select name="assigned" id="assignedinput" class="form-control">
                                                <option value="">All</option>
                                                @foreach ($user as $userAssigned)
                                                    <option value="{{ $userAssigned->userName }}">
                                                        {{ $userAssigned->userName }}</option>
                                                @endforeach
                                            </select>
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
                                            <p class="text-white">You can search for the visa application by providing the
                                                details
                                                in the form.</p>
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
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="form-control-label">Client<span
                                                class="text-danger">*</span></label>
                                        <select class="form-control" id="clientSearch" name="clientId"
                                            style="width: 100%">
                                            <option value="">Select</option>
                                            @foreach ($client as $addclient)
                                                <option value="{{ $addclient->id }}">
                                                    {{ $addclient->firstName . ' ' . $addclient->middleName . ' ' . $addclient->lastName . ' (' . $addclient->phoneNumber . ')' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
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

    {{-- </div> --}}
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
                                <input type="checkbox" name="notify" class="mt-2" id="notifygranted"><label for="" class="ms-1">Notify Client [ <span id="emailNotifygranted"></span>]</label><br>
                            </div>
                        </div>
                        <div class="form-group" id="grantedmessagesection">
                            <div class="col">
                                <label for="" class="col-form-label">Select Template</label>
                                <select name="" id="templategranted" class="form-control">
                                    <option value="">select Template</option>
                                    @foreach ($template as $templategranted)
                                        <option value="{{$templategranted->id}}">{{$templategranted->subject}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col mt-2">
                                <textarea name="messagegranted" id="messagegranted" cols="30" rows="10" class="form-control" style="resize: none;"></textarea>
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
                                <input type="checkbox" name="notify" class="mt-2" id="notifyapplied"><label for="" class="ms-1">Notify Client [ <span id="emailNotifyapplied"></span>]</label><br>
                            </div>
                        </div>
                        <div class="form-group" id="appliedmessagesection">
                            <div class="col">
                                <label for="" class="col-form-label">Select Template</label>
                                <select name="" id="templateapplied" class="form-control">
                                    <option value="">select Template</option>
                                    @foreach ($template as $template)
                                        <option value="{{$template->id}}">{{$template->subject}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col mt-2">
                                <textarea name="messageapplied" id="messageapplied" cols="30" rows="10" class="form-control" style="resize: none;"></textarea>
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

    {{-- for assigning user --}}
    <div class="modal fade" id="assignuser" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Assign User</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/visa/assignuser" method="post">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="id">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="" class="form-label">Users</label>
                            <select name="assignUser" class="form-control" id="user">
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
        function load(id){
            let data = new FormData();
            data.append('_token', '{{ csrf_token() }}');
            data.append('id',id);
            let xhr = new XMLHttpRequest();
            xhr.open('POST','/visa/loadActivity',true);
            xhr.getResponseHeader('content-type', 'application/x-www-form-urlencoded');
            xhr.onload = function(){
                if(this.status == 200){
                    let obj = JSON.parse(this.responseText);
                    let message = "";
                    obj.forEach((e) => {
                        message += `  <li class="timeline-item bg-white rounded ml-3 p-4 shadow">
                                                            <div class="timeline-arrow"></div>
                                                            <h2 class="h5 mb-0">`+e.subject+`</h2><span class="small text-gray"><i class="fa fa-clock-o mr-1"></i></span>
                                                            <p class="text-small mt-2 font-weight-light">`+e.Description+`</p>
                                                        </li>`;
                                                        $('#loadbtn').val(e.id);
                    });

                    $('.timeline').append(message);
                }
                else{
                    console.log('failed');
                }
            }
            xhr.send(data);
        }
        $(document).ready(function() {
            if ($('#statusCheckbox').is(':checked') == true) {
                $('#statusInput').prop('disabled', false)
                $('#statusCheckbox').val('stage');

            } else {
                $('#statusInput').prop('disabled', true);
                $('#statusCheckbox').val('');
            }
            if ($('#addedcheckbox').is(':checked') == true) {
                $('#addedinput').prop('disabled', false)
                $('#addedcheckbox').val('added');

            } else {
                $('#addedinput').prop('disabled', true);
                $('#addedcheckbox').val('');
            }
            if ($('#clientcheckbox').is(':checked') == true) {
                $('#clientinput').prop('disabled', false)
                $('#clientcheckbox').val('client');

            } else {
                $('#clientinput').prop('disabled', true);
                $('#clientcheckbox').val('');
            }
            if ($('#expirycheckbox').is(':checked') == true) {
                $('#expiryinput').prop('disabled', false)
                $('#expirycheckbox').val('expiry');

            } else {
                $('#expiryinput').prop('disabled', true);
                $('#expirycheckbox').val('');
            }
            if ($('#servicecheckbox').is(':checked') == true) {
                $('#visainputfrom').prop('disabled', false)
                $('#visainputto').prop('disabled', false)
                $('#servicecheckbox').val('service');

            } else {
                $('#visainputfrom').prop('disabled', true);
                $('#visainputto').prop('disabled', true);
                $('#servicecheckbox').val('');
            }
            if ($('#visatypecheckbox').is(':checked') == true) {
                $('#visatypeInput').prop('disabled', false)
                $('#visatypecheckbox').val('visaType');

            } else {
                $('#visatypeInput').prop('disabled', true);
                $('#visatypecheckbox').val('');
            }
            if ($('#branchcheckbox').is(':checked') == true) {
                $('#branchinput').prop('disabled', false)
                $('#branchcheckbox').val('branch');

            } else {
                $('#branchinput').prop('disabled', true);
                $('#branchcheckbox').val('');
            }
            if ($('#assigncheckbox').is(':checked') == true) {
                $('#assignedinput').prop('disabled', false)
                $('#assigncheckbox').val('assigned');

            } else {
                $('#assignedinput').prop('disabled', true);
                $('#assigncheckbox').val('');
            }
            $('#statusCheckbox').change(function() {

                let checked = false;
                if ($(this).is(':checked') == true) {
                    checked = false;
                    $(this).val('stage');

                } else {
                    checked = true;
                    $(this).val('');
                }
                $('#statusInput').prop('disabled', checked)

            });
            $('#addedcheckbox').change(function() {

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
            $('#clientcheckbox').change(function() {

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
            $('#servicecheckbox').change(function() {

                let checked = false;
                if ($(this).is(':checked') == true) {
                    checked = false;
                    $(this).val('service');

                } else {
                    checked = true;
                    $(this).val('');
                }
                $('#visainputfrom').prop('disabled', checked)
                $('#visainputto').prop('disabled', checked)

            });
            $('#expirycheckbox').change(function() {


                let checked = false;
                if ($(this).is(':checked') == true) {
                    checked = false;
                    $(this).val('expiry');

                } else {
                    checked = true;
                    $(this).val('');
                }
                $('#expiryinput').prop('disabled', checked)

            });
            $('#visatypecheckbox').change(function() {


                let checked = false;
                if ($(this).is(':checked') == true) {
                    checked = false;
                    $(this).val('visaType');

                } else {
                    checked = true;
                    $(this).val('');
                }
                $('#visatypeInput').prop('disabled', checked)

            });
            $('#branchcheckbox').change(function() {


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
            $('#assigncheckbox').change(function() {


                let checked = false;
                if ($(this).is(':checked') == true) {
                    checked = false;
                    $(this).val('assigned');

                } else {
                    checked = true;
                    $(this).val('');
                }
                $('#assignedinput').prop('disabled', checked)

            });
            // for limiting checkbox
            $('.checkbox').click(function() {
                if ($('.checkbox:checked').length >= 5) {
                    $(".checkbox").not(":checked").attr("disabled", true);
                } else {

                    $(".checkbox").not(":checked").removeAttr('disabled');
                }
            });
            if ($('.checkbox:checked').length >= 5) {
                $(".checkbox").not(":checked").attr("disabled", true);
            } else {

                $(".checkbox").not(":checked").removeAttr('disabled');
            }
            // xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
            var name = "";
            $('#clientSearch').select2({
                dropdownParent: $('#addVisa'),
                minimumInputLength: 3,
            });
            $('#clientinput').select2({
                minimumInputLength: 3,
            });

            $('.withdraw').click(function() {
                $('#action').modal('show');
                $('#actionp').text('Do you really Want to withdraw visa Application?');
                $('#actionbtn').attr('href', '/visa/' + $(this).val());
            });
            $('.drafted').click(function() {
                $('#action').modal('show');
                $('#actionp').text('Do you really Want to Convert to Drafted?');
                $('#actionbtn').attr('href', '/visa/drafted/' + $(this).val());
            });
            $('.ready').click(function() {
                $('#action').modal('show');
                $('#actionp').text('Do you really Want to Convert to Ready to apply?');
                $('#actionbtn').attr('href', '/visa/ready/' + $(this).val());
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
                    type:"GET",
                    url:"/visa/editmail/"+$(this).val(),
                    success: function(response){
                        $('#trnapplied').val(response.visa.trn);
                        $("#emailNotifyapplied").text(response.visa.emailAddress);
                        $('#appliedmessagesection').hide();
                        if ($('#notifyapplied').prop('checked') == true) {
                                $('#appliedmessagesection').show();
                                    let message = `<p><strong>Dear `+response.visa.firstName+` `+response.visa.middleName+` `+response.visa.lastName+`, </strong></p>
                                    <p>We have applied for your visa application . Here are the details for your visa :</p>
                                    <p><strong>Visa Type : </strong> `+response.visa.type+` (`+response.visa.class+`)<br />
                                    <strong>Immigration Fee : </strong> $`+response.visa.ImmigrationFee+`<br />
                                    <strong>Visa Service Fee : </strong> $`+response.visa.serviceFee+`<br />
                                    <strong>Reference No. : </strong> `+response.visa.trn +`<br />
                                    <strong>No. of Dependant : </strong> `+response.visa.dependent+`<br />
                                    <strong>Date Applied : </strong> `+mm + '/' + dd + '/' + yyyy+`<br />`;
                            CKEDITOR.instances.messageapplied.setData(message);
                         } else {
                             $('#appliedmessagesection').hide();
                         }
                        $('#notifyapplied').change(function() {
                            if ($(this).prop('checked') == true) {
                                $('#appliedmessagesection').show();
                                let message = `<p><strong>Dear `+response.visa.firstName+` `+response.visa.middleName+` `+response.visa.lastName+`, </strong></p>
                                    <p>We have applied for your visa application . Here are the details for your visa :</p>
                                    <p><strong>Visa Type : </strong> `+response.visa.type+` (`+response.visa.class+`)<br />
                                    <strong>Immigration Fee : </strong> $`+response.visa.ImmigrationFee+`<br />
                                    <strong>Visa Service Fee : </strong> $`+response.visa.serviceFee+`<br />
                                    <strong>Reference No. : </strong> `+response.visa.trn+`<br />
                                    <strong>No. of Dependant : </strong> `+response.visa.dependent+`<br />
                                    <strong>Date Applied : </strong> `+mm + '/' + dd + '/' + yyyy+`<br />`;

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
                    type:"GET",
                    url:"/visa/editmail/"+$(this).val(),
                    success: function(response){

                        $('#trnapplied').val(response.visa.trn);
                        $("#emailNotifyapplied").text(response.visa.emailAddress);
                        $('#appliedmessagesection').hide();
                        if ($('#notifyapplied').prop('checked') == true) {
                                $('#appliedmessagesection').show();
                                    let message = `<p><strong>Dear `+response.visa.firstName+` `+response.visa.middleName+` `+response.visa.lastName+`, </strong></p>
                                    <p>Your visa application for  `+response.visa.type+` (`+response.visa.class+`) has been moved to bridging case opened. Here are the details for your visa  :</p>
                                    <p><strong>Visa Type : </strong> `+response.visa.type+` (`+response.visa.class+`)<br />
                                    <strong>Reference No. : </strong> `+response.visa.trn+`<br />
                                    <strong>Opened date : </strong> `+mm + '/' + dd + '/' + yyyy+`<br />`;
                            CKEDITOR.instances.messageapplied.setData(message);
                         } else {
                             $('#appliedmessagesection').hide();
                         }
                        $('#notifyapplied').change(function() {
                            if ($(this).prop('checked') == true) {
                                $('#appliedmessagesection').show();
                                let message = `<p><strong>Dear `+response.visa.firstName+` `+response.visa.middleName+` `+response.visa.lastName+`, </strong></p>
                                    <p>Your visa application for `+response.visa.type+` (`+response.visa.class+`) has been moved to bridging case opened. Here are the details for your visa  :</p>
                                    <p><strong>Visa Type : </strong> `+response.visa.type+` (`+response.visa.class+`)<br />
                                    <strong>Reference No. : </strong> `+response.visa.trn+`<br />
                                    <strong>Opened date : </strong> `+mm + '/' + dd + '/' + yyyy+`<br />`;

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
                    type:"GET",
                    url:"/visa/editmail/"+$(this).val(),
                    success: function(response){

                        $('#trnapplied').val(response.visa.trn);
                        $("#emailNotifyapplied").text(response.visa.emailAddress);
                        $('#appliedmessagesection').hide();
                        if ($('#notifyapplied').prop('checked') == true) {
                                $('#appliedmessagesection').show();
                                    let message = `<p><strong>Dear `+response.visa.firstName+` `+response.visa.middleName+` `+response.visa.lastName+`, </strong></p>
                                    <p>Unfortunately, your `+response.visa.type+` (`+response.visa.class+`) application has been rejected. Please enquiry with us for further steps.</p>
                                    <p><strong>Visa Type : </strong> `+response.visa.type+` (`+response.visa.class+`)<br />
                                    <strong>Reference No. : </strong> `+response.visa.trn+`<br />
                                    <strong>Opened date : </strong> `+mm + '/' + dd + '/' + yyyy+`<br />`;
                            CKEDITOR.instances.messageapplied.setData(message);
                         } else {
                             $('#appliedmessagesection').hide();
                         }
                        $('#notifyapplied').change(function() {
                            if ($(this).prop('checked') == true) {
                                $('#appliedmessagesection').show();
                                let message = `<p><strong>Dear `+response.visa.firstName+` `+response.visa.middleName+` `+response.visa.lastName+`, </strong></p>
                                <p>Unfortunately, your `+response.visa.type+` (`+response.visa.class+`) application has been rejected. Please enquiry with us for further steps.</p>
                                    <p><strong>Visa Type : </strong> `+response.visa.type+` (`+response.visa.class+`)<br />
                                    <strong>Reference No. : </strong> `+response.visa.trn+`<br />
                                    <strong>Rejected date : </strong> `+mm + '/' + dd + '/' + yyyy+`<br />`;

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
                    type:"GET",
                    url:"/visa/editmail/"+$(this).val(),
                    success: function(response){

                        $('#trngranted').val(response.visa.trn);
                        $("#emailNotifygranted").text(response.visa.emailAddress);
                        $('#grantedmessagesection').hide();
                        if ($('#notifygranted').prop('checked') == true) {
                                $('#grantedmessagesection').show();
                                    let message = `<p><strong>Dear `+response.visa.firstName+` `+response.visa.middleName+` `+response.visa.lastName+`, </strong></p>
                                    <p>Congratulation, you have been successfully granted `+response.visa.type+` (`+response.visa.class+`). Here are the details for your visa :</p>
                                    <p><strong>Visa Type : </strong> `+response.visa.type+` (`+response.visa.class+`)<br />
                                    <strong>Immigration Fee : </strong> $`+response.visa.ImmigrationFee+`<br />
                                    <strong>Visa Service Fee : </strong> $`+response.visa.serviceFee+`<br />
                                    <strong>Reference No. : </strong> `+response.visa.trn+`<br />
                                    <strong>No. of Dependant : </strong> `+response.visa.dependent+`<br />
                                    <strong>Date Granted : </strong> `+mm + '/' + dd + '/' + yyyy+`<br />
                                    <strong>Expiry Date : </strong> `+$('#expirygranted').val()+`<br />`;
                            CKEDITOR.instances.messagegranted.setData(message);
                         } else {
                             $('#grantedmessagesection').hide();
                         }
                        $('#notifygranted').change(function() {
                            if ($(this).prop('checked') == true) {
                                $('#grantedmessagesection').show();
                                let message = `<p><strong>Dear `+response.visa.firstName+` `+response.visa.middleName+` `+response.visa.lastName+`, </strong></p>
                                <p>Congratulation, you have been successfully granted `+response.visa.type+` (`+response.visa.class+`). Here are the details for your visa :</p>
                                    <p><strong>Visa Type : </strong> `+response.visa.type+` (`+response.visa.class+`)<br />
                                    <strong>Immigration Fee : </strong> $`+response.visa.ImmigrationFee+`<br />
                                    <strong>Visa Service Fee : </strong> $`+response.visa.serviceFee+`<br />
                                    <strong>Reference No. : </strong> `+response.visa.trn+`<br />
                                    <strong>No. of Dependant : </strong> `+response.visa.dependent+`<br />
                                    <strong>Date Granted : </strong> `+mm + '/' + dd + '/' + yyyy+`<br />
                                    <strong>Expiry Date : </strong> `+$('#expirygranted').val()+`<br />`;

                    CKEDITOR.instances.messagegranted.setData(message);

                        } else {
                        $('#grantedmessagesection').hide();
                        }
                    });
                }

                });



            });
            $('#templateapplied').change(function(){
                $.ajax({
                    type:'get',
                    url:'/email/editTemplate/'+$(this).val(),
                    success: function(response){
                        CKEDITOR.instances.messageapplied.setData(response.email.Message);
                    }
                });
            });
            $('#templategranted').change(function(){
                $.ajax({
                    type:'get',
                    url:'/email/editTemplate/'+$(this).val(),
                    success: function(response){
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
                    $('#source').html(option);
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
                        $('#source').html(option);
                    }
                })
            });
            //checklist Buttons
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

            // for limiting checkbox
            $('.checkbox').click(function() {
                if ($('.checkbox:checked').length >= 5) {
                    $(".checkbox").not(":checked").attr("disabled", true);
                } else
                    $(".checkbox").not(":checked").removeAttr('disabled');
            });
            $('#clientSearch').change(function() {
                $.ajax({
                    type: "GET",
                    url: "editLead/" + $(this).val(),
                    success: function(response) {
                        $('#emailNotify').text(response.lead.emailAddress);
                        $('#notify').val(response.lead.emailAddress);
                        name = response.lead.firstName + " " + response.lead.middleName + " " +
                            response.lead.lastName;
                    }
                })
            });
            //for notify
            $('#messageSection').hide();
            $('#notify').change(function() {
                if ($(this).prop('checked') == true) {
                    $('#messageSection').show();
                    let message = `<p><strong>Dear ` + name + `, </strong></p>
                        <p>Thank you for enquiring with us for your visa. Here are the details for your visa :</p>

                        <p><strong>Visa Type : </strong> ` + $('#visaType').val() + `<br />
                        <strong>Immigration Fee : </strong> $` + $('#immigrationFee').val() + `<br/>
                        <strong>Visa Service Fee : </strong> $` + $('#serviceCharge').val() + `<br/>
                        <strong>No.of Dependant : ` + $('#dependentnumber').val() + `</strong></p>`;


                    $('#message').val(message);
                    CKEDITOR.replace('message');

                } else {
                    $('#messageSection').hide();
                }
            });
            $('.assignUservisa').click(function(){
                $('#id').val($(this).val());
            });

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

            })
            table.buttons().container().appendTo('.buttonsprint1');
            var table2 = $('#datatable2').DataTable({
                dom: 'lBfrtip',
                "bDestroy": true,
                buttons: [
                    'copy', 'csv', 'excel', {
                        extend: "pdf",
                        className: "btn-primary"
                    }, 'print'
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
            })
            table3.buttons().container().appendTo('.buttonsprint3');
            var table4 = $('#datatable4').DataTable({
                dom: 'lBfrtip',
                "bDestroy": true,
                buttons: [
                    'copy', 'csv', 'excel','pdf', 'print'
                ]
            })
            table4.buttons().container().appendTo('.buttonsprint4');
            var table5 = $('#datatable5').DataTable({
                dom: 'lBfrtip',
                "bDestroy": true,
                buttons: [
                    'copy', 'csv', 'excel', {
                        extend: "pdf",
                        className: "btn-primary"
                    }, 'print'
                ]
            })
            table5.buttons().container().appendTo('.buttonsprint5');
            var table6 = $('#datatable6').DataTable({
                dom: 'lBfrtip',
                "bDestroy": true,
                buttons: [
                    'copy', 'csv', 'excel', {
                        extend: "pdf",
                        className: "btn-primary"
                    }, 'print'
                ]
            })
            table6.buttons().container().appendTo('.buttonsprint6');
            var table7 = $('#datatable7').DataTable({
                dom: 'lBfrtip',
                "bDestroy": true,
                buttons: [
                    'copy', 'csv', 'excel', {
                        extend: "pdf",
                        className: "btn-primary"
                    }, 'print'
                ]
            })
            table7.buttons().container().appendTo('.buttonsprint7');
            var table8 = $('#datatable8').DataTable({
                dom: 'lBfrtip',
                "bDestroy": true,
                buttons: [
                    'copy', 'csv', 'excel', {
                        extend: "pdf",
                        className: "btn-primary"
                    }, 'print'
                ]
            })
            table8.buttons().container().appendTo('.buttonsprint8');
            var table9 = $('#datatable9').DataTable({
                dom: 'lBfrtip',
                "bDestroy": true,
                buttons: [
                    'copy', 'csv', 'excel', {
                        extend: "pdf",
                        className: "btn-primary"
                    }, 'print'
                ]
            })
            table9.buttons().container().appendTo('.buttonsprint9');
            //for sending ajax request
            $('#advancedForm').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: "POST",
                    url: "/visa/advanced",
                    data: $(this).serialize(),
                    success: function(result) {
                        console.log(result);
                        const top = `<table class="table table-striped table-nowrap custom-table mb-0"id="datatableAdvanced" CELLSPACING="0">
                                                    <thead>
                                                        <tr>
                                                            <th>Visa Id</th>
                                                            <th>Client Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>Visa Type</th>
                                                            <th>service Charge</th>
                                                            <th>Branch office</th>
                                                            <th>Assigned To</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>`;

                        const bottom = `</tbody>
                                    </table>`;
                        let main = "";
                        result.visa.map((response) => {
                            main += `<tr><td>` + response.id + `</td><td>` + response
                                .firstName + ` ` + response.middleName + ` ` + response
                                .lastName + `</td><td>` + response.phoneNumber +
                                `</td><td>` + response.emailAddress + `</td>
                            <td>` + response.type + `(` + response.class + `)</td><td>` + response.category +
                                `</td><td>` + response.serviceCharge + `</td><td>` +
                                response.assignUser + `</td></tr>`;

                        });
                        $('#advancedTable').html(top + main + bottom);
                        $('#datatableAdvanced').DataTable({
                            dom: 'lfrtip',
                            "bDestroy": true,

                        });


                    }
                });
            });
            //for report by select
            const mainHtml = $('#Reportby').html();
            $('#Reportbyselect').change(function() {
                $('#Reportbytext').text($(this).val());
                if ($(this).val() == "status") {
                    $('#Reportby').html(mainHtml);

                } else {
                    $('#Reportby').html('');
                }
            });
            //for visa Report
            $("#filterBtnReport").click(function() {
                if ($('#Reportbyselect').val() == 'status') {
                    let date = ($('#addedUpdatedDate').val()).replace(/[ -]+/g, ",");
                    // alert("test/test, test".replace(/[/]+/g, "-"))
                    date = date.replace(/[/]+/g, "-");
                    $.ajax({
                        type: "GET",
                        url: "/visa/report/status/" + date + '/' + $('#branchStatus').val() + '/' +
                            $('#addedbyStatus').val() + '/' + $('#stageStatus').val() + '/' + $(
                                '#categoryStatus').val() + '/' + $('#assignedtoStatus').val(),
                        success: function(response) {
                            let responsemap = "";
                            response.visa.map((visa) => {
                                responsemap = responsemap + `<tr><td>` + visa.id +
                                    `</td><td>` + visa.firstName + " " + visa
                                    .middleName + " " + visa.lastName + `</td><td>` +
                                    visa.phoneNumber + `</td>
                                        <td>` + visa.emailAddress + `</td><td>` + visa.type + `(` + visa.class +
                                    `)</td><td>` + visa.expiry + `</td><td>` + visa
                                    .serviceFee + `</td><td>` + visa.branch +
                                    `</td><td>` + visa.added + `</td><td>` + visa
                                    .assignUser + `</td></tr>`
                            });


                            let html = `<table class="table table-striped custom-table mb-0 datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>Client Id</th>
                                                        <th>Client Name</th>
                                                        <th>Phone</th>
                                                        <th>Email</th>
                                                        <th>Visa Type</th>
                                                        <th>Visa Expiry</th>
                                                        <th>Service Charge</th>
                                                        <th>Branch</th>
                                                        <th>Added By</th>
                                                        <th>Assigned to</th>

                                                    </tr>
                                                </thead><tbody>` + responsemap + `</tbody></table>`;

                            $('#reportTable').html(html);

                        }
                    });
                } else {
                    let date = ($('#addedUpdatedDate').val()).replace(/[ -]+/g, ",");
                    date = date.replace(/[/]+/g, "-");

                    $.ajax({
                        type: "GET",
                        url: '/visa/report/' + $('#Reportbyselect').val() + '/' + date,
                        success: function(response) {
                            if (response.type == 'branch') {
                                var responsemap = "";
                                response.branch.map((branch) => {
                                    responsemap = responsemap + '<tr><td>' + branch.id +
                                        '</td><td>' + branch.name + '</td><td>' + branch
                                        .added + '</td><td>' + branch.enquiry +
                                        '</td>' +
                                        '<td>' + branch.drafted + '</td><td>' + branch
                                        .apply + '</td><td>' + branch.applied +
                                        '</td><td>' + branch.opened + '</td><td>' +
                                        branch.granted + '</td><td>' + branch.rejected +
                                        '</td><td>' + branch.withdrawn + '</td></tr>';
                                });


                                let html = `<table class="table table-striped custom-table mb-0 datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>Branch Id</th>
                                                        <th>Branch Name</th>
                                                        <th>Total Visa</th>
                                                        <th>Enquiry</th>
                                                        <th>Drafted</th>
                                                        <th>Ready to Apply</th>
                                                        <th>Visa Applied</th>
                                                        <th>Case Opened</th>
                                                        <th>Granted</th>
                                                        <th>Rejected</th>
                                                        <th>Withdrawn</th>

                                                    </tr>
                                                </thead><tbody>` + responsemap + `</tbody></table>`;

                                $('#reportTable').html(html);

                            } else if (response.type == 'visaType') {
                                var responsemap = "";
                                response.visatype.map((visaType) => {
                                    responsemap = responsemap + '<tr><td>' + visaType
                                        .id + '</td><td>' + visaType.name +
                                        '</td><td>' + visaType.added + '</td><td>' +
                                        visaType.enquiry + '</td>' +
                                        '<td>' + visaType.drafted + '</td><td>' +
                                        visaType.apply + '</td><td>' + visaType
                                        .applied + '</td><td>' + visaType.opened +
                                        '</td><td>' + visaType.granted + '</td><td>' +
                                        visaType.rejected + '</td><td>' + visaType
                                        .withdrawn + '</td></tr>';
                                });


                                let html = `<table class="table table-striped custom-table mb-0 datatablereport">
                                                <thead>
                                                    <tr> <th>VisaType Id</th>
                                                        <th>Visa Type</th>
                                                        <th>Total Visa</th>
                                                        <th>Enquiry</th>
                                                        <th>Drafted</th>
                                                        <th>Ready to Apply</th>
                                                        <th>Visa Applied</th>
                                                        <th>Case Opened</th>
                                                        <th>Granted</th>
                                                        <th>Rejected</th>
                                                        <th>Withdrawn</th>

                                                    </tr>
                                                </thead><tbody>` + responsemap + `</tbody></table>`;

                                $('#reportTable').html(html);
                            } else if (response.type == 'assignedTo') {
                                var responsemap = "";
                                response.assignedTo.map((user) => {
                                    responsemap = responsemap + '<tr><td>' + user.id +
                                        '</td><td>' + user.name + '</td><td>' + user
                                        .added + '</td><td>' + user.enquiry + '</td>' +
                                        '<td>' + user.drafted + '</td><td>' + user
                                        .apply + '</td><td>' + user.applied +
                                        '</td><td>' + user.opened + '</td><td>' + user
                                        .granted + '</td><td>' + user.rejected +
                                        '</td><td>' + user.withdrawn + '</td></tr>';
                                });


                                let html = `<table class="table table-striped custom-table mb-0 datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>user Id</th>
                                                        <th>user Name</th>
                                                        <th>Total Visa</th>
                                                        <th>Enquiry</th>
                                                        <th>Drafted</th>
                                                        <th>Ready to Apply</th>
                                                        <th>Visa Applied</th>
                                                        <th>Case Opened</th>
                                                        <th>Granted</th>
                                                        <th>Rejected</th>
                                                        <th>Withdrawn</th>

                                                    </tr>
                                                </thead><tbody>` + responsemap + `</tbody></table>`;

                                $('#reportTable').html(html);
                            } else if (response.type == 'Addedby') {
                                var responsemap = "";
                                response.Addedby.map((user) => {
                                    responsemap = responsemap + '<tr><td>' + user.id +
                                        '</td><td>' + user.name + '</td><td>' + user
                                        .added + '</td><td>' + user.enquiry + '</td>' +
                                        '<td>' + user.drafted + '</td><td>' + user
                                        .apply + '</td><td>' + user.applied +
                                        '</td><td>' + user.opened + '</td><td>' + user
                                        .granted + '</td><td>' + user.rejected +
                                        '</td><td>' + user.withdrawn + '</td></tr>';
                                });


                                let html = `<table class="table table-striped custom-table mb-0 datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>user Id</th>
                                                        <th>user Name</th>
                                                        <th>Total Visa</th>
                                                        <th>Enquiry</th>
                                                        <th>Drafted</th>
                                                        <th>Ready to Apply</th>
                                                        <th>Visa Applied</th>
                                                        <th>Case Opened</th>
                                                        <th>Granted</th>
                                                        <th>Rejected</th>
                                                        <th>Withdrawn</th>

                                                    </tr>
                                                </thead><tbody>` + responsemap + `</tbody></table>`;

                                $('#reportTable').html(html);
                            } else if (response.type == 'country') {
                                var responsemap = "";
                                response.country.map((country) => {
                                    responsemap = responsemap + '<tr><td>' + country
                                        .name + '</td><td>' + country.added +
                                        '</td><td>' + country.newlead + '</td>' +
                                        '<td>' + country.followup + '</td><td>' +
                                        country.clients + '</td><td>' + country.closed +
                                        '</td></tr>';
                                });


                                let html = `<table class="table table-striped custom-table mb-0 datatablereport">
                                                <thead>
                                                    <tr>

                                                        <th>country Name</th>
                                                        <th>Total Added</th>
                                                        <th>New lead</th>
                                                        <th>Follow up</th>
                                                        <th>Client</th>
                                                        <th>closed</th>

                                                    </tr>
                                                </thead><tbody>` + responsemap + `</tbody></table>`;

                                $('#reportTable').html(html);
                            }
                            let tableReport = $('.datatablereport').DataTable({
                                dom: 'lBrtip',
                                buttons: [{
                                    extend: "excel",
                                    text: 'Export to excel',
                                    className: ' btn btn-primary',
                                }]
                            });
                            tableReport.buttons().container().appendTo('.exportButton');
                        }

                    })
                }
            });
            @if (session('show'))
                @if (session('show') === 'Add')

                    $('#addVisa').modal('show');
                @elseif (session('show') === 'Tracker')
                    $('.nav-tabs a[href="#visaTracker"]').tab('show');
                @elseif (session('show') === 'Report')
                    $('.nav-tabs a[href="#visaReport"]').tab('show');
                @elseif (session('show') === 'Advanced')
                    $('.nav-tabs a[href="#AdvanceSearch"]').tab('show');
                @endif
            @endif
            @if (session('status'))
                $('#success').modal('show');
            @endif
            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            })
            $('#closeapplied').click(function() {
                $('#appliedmodal').modal('hide');
            })
            $('#closegranted').click(function() {
                $('#grantedmodal').modal('hide');
            })
            @if (session('show'))
                $('#addLead').modal('show');
            @endif
            // for date range picker


        });
    </script>
@endsection
