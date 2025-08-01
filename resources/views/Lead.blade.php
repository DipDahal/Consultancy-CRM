@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-mobile'></i>
                        </span> Leads Manager
                    </h3>
                </div>
                <div class="col text-end">

                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Leads</li>

                    </ul>
                </div>
            </div>
            <div class="card mt-4">
                <div class="card-body">
                    <h4 class="mb-3 d-flex justify-content-between">Lead Manager <span><Button class="btn btn-primary"
                                data-bs-toggle="modal" data-bs-target="#addLead">Add
                                Lead</Button></span></h4>
                    <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded ">
                        <li class="nav-item"><a class="nav-link active" href="#LeadDashboard" data-bs-toggle="tab">Lead
                                Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="#LeadTracker" data-bs-toggle="tab">Lead Tracker</a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="#LeadReport" data-bs-toggle="tab">Lead Report</a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="#AdvanceSearch" data-bs-toggle="tab" id="advanceSearchOpen">Advanced search</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane show active" id="LeadDashboard">
                            <div class="row">
                                <div class="col-8">
                                    <div class="row">
                                        <div class="card">
                                            <div class="card-header">
                                                Leads Summary
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                New Leads
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <a href="">
                                                                        <h1
                                                                            style="text-align: center; padding:20px 0px 20px 0px;">
                                                                            {{ $newlead->count() }}</h1>
                                                                    </a>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col bg-primary"
                                                                        style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                        <p style="text-align: center;color:white"><b>{{$today->where('status','=','0')->count()}}</b>

                                                                        </p>
                                                                        <p
                                                                            style="text-align: center;font-size:12px;color:white">
                                                                            <b>Today</b>
                                                                        </p>
                                                                    </div>
                                                                    <div class="col bg-danger ms-2"
                                                                        style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                        <p style="text-align: center;color:white"><b>{{$week->where('status','=','0')->count()}} </b>
                                                                        </p>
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
                                                                follow up
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <a href="">
                                                                        <h1
                                                                            style="text-align: center; padding:20px 0px 20px 0px;">
                                                                            {{ $followup->count() }}</h1>
                                                                    </a>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col bg-primary"
                                                                        style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                        <p style="text-align: center;color:white"><b></b>
                                                                        </p>
                                                                        <p
                                                                            style="text-align: center;font-size:12px;color:white">
                                                                            <b>Today</b>
                                                                        </p>
                                                                    </div>
                                                                    <div class="col bg-danger ms-2"
                                                                        style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                        <p style="text-align: center;color:white"><b>0 </b>
                                                                        </p>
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
                                                                clients
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <a href="">
                                                                        <h1
                                                                            style="text-align: center; padding:20px 0px 20px 0px;">
                                                                            {{ $clients->count() }}</h1>
                                                                    </a>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col bg-primary"
                                                                        style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                        <p style="text-align: center;color:white"><b>0</b>
                                                                        </p>
                                                                        <p
                                                                            style="text-align: center;font-size:12px;color:white">
                                                                            <b>Today</b>
                                                                        </p>
                                                                    </div>
                                                                    <div class="col bg-danger ms-2"
                                                                        style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                        <p style="text-align: center;color:white"><b>0 </b>
                                                                        </p>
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
                                                                closed
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <a href="">
                                                                        <h1
                                                                            style="text-align: center; padding:20px 0px 20px 0px;">
                                                                            {{ $closed->count() }}</h1>
                                                                    </a>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col bg-primary"
                                                                        style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                        <p style="text-align: center;color:white"><b>0</b>
                                                                        </p>
                                                                        <p
                                                                            style="text-align: center;font-size:12px;color:white">
                                                                            <b>Today</b>
                                                                        </p>
                                                                    </div>
                                                                    <div class="col bg-danger ms-2"
                                                                        style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                        <p style="text-align: center;color:white"><b>0 </b>
                                                                        </p>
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
                                        <div class="card">
                                            <div class="card-header">
                                                Traffic Overview
                                            </div>
                                            <div class="row">
                                                <div class="col pb-3">
                                                    <h4>Follow Up by category</h4>
                                                    <canvas id="followupCategory"></canvas>
                                                </div>

                                                <div class="col pb-3">
                                                    <h4>Leads by branch</h4>
                                                    <canvas id="LeadBranchChart"></canvas>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    {{-- <div class="row">
                                        <div class="card">
                                            <div class="card-header">
                                                Lead conversion
                                            </div>
                                            <div class="card-body">
                                                <canvas id=""></canvas>
                                            </div>
                                        </div>

                                    </div> --}}
                                    <div class="row">
                                        <div class="card">
                                            <div class="card-header">To Be Followed UP</div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-nowrap custom-table mb-0 "
                                                        id="followedup">
                                                        <thead>
                                                            <tr>

                                                                <th>Client Id</th>
                                                                <th>Added</th>
                                                                <th>Client Name</th>
                                                                <th>Phone no.</th>
                                                                <th>Email</th>
                                                                <th>Country</th>
                                                                <th>Category</th>
                                                                <th>Added by</th>
                                                                <th>Branch</th>

                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($followup as $followups)
                                                                <tr>

                                                                    <td>{{ $followups->id }}</td>
                                                                    <td>
                                                                        <h6><span class="badge bg-primary "
                                                                                style="font-size: 11px;"><?php
                                                                                $addedDate = $followups->created_at;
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

                                                                                // echo $interval->format('%s second(s)')

                                                                                ?></span>
                                                                        </h6>
                                                                    </td>
                                                                    <td>
                                                                        {{ $followups->firstName . ' ' . $followups->middleName . ' ' . $followups->lastName }}
                                                                    </td>
                                                                    <td>{{ $followups->phoneNumber }}</td>
                                                                    <td>{{ $followups->emailAddress }}</td>
                                                                    <td>{{ $followups->country }}</td>
                                                                    <td>{{ $followups->category }}</td>
                                                                    <td>{{ $followups->country }}</td>
                                                                    <td>{{ $followups->branch }}</td>
                                                                    {{-- <td>{{$followups->branch}}</td> --}}

                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="col-4 ">
                                    <div class="row">
                                        <div class="col ">

                                            <a href="" class="btn btn-primary" style="width: 100%;">

                                                <h4 class="title" style="margin-top: 0px;"><span>New Lead </span><small
                                                        class="count">({{ $newlead->count() }} )</small></h4>

                                            </a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col">
                                            @foreach ($leadlimit as $leadlimits)
                                                <div class="card mt-3">
                                                    <div class="card-header">
                                                        <a href="">
                                                            <h3>{{ $leadlimits->firstName . ' ' . $leadlimits->middleName . ' ' . $leadlimits->lastName }}
                                                            </h3>
                                                        </a>
                                                        <p class="d-flex justify-content-between">
                                                            <span>{{ $leadlimits->branch }}</span><span><?php
                                                            $addedDates = $leadlimits->created_at;
                                                            $TodayDates = new DateTime();
                                                            $intervals = $addedDates->diff($TodayDates);

                                                            if ($intervals->format('%y') == 0) {
                                                                if ($intervals->format('%m') == 0) {
                                                                    if ($intervals->format('%d') == 0) {
                                                                        if ($intervals->format('%h') == 0) {
                                                                            if ($intervals->format('%i') == 0) {
                                                                                echo $intervals->format('%s') . ' Seconds ago';
                                                                            } else {
                                                                                echo $intervals->format('%i') . ' Minutes ago';
                                                                            }
                                                                        } else {
                                                                            echo $intervals->format('%h') . ' Hours ago';
                                                                        }
                                                                    } else {
                                                                        echo $intervals->format('%d') . ' Days ago';
                                                                    }
                                                                } else {
                                                                    echo $intervals->format('%m') . ' Months ago';
                                                                }
                                                            } else {
                                                                echo $intervals->format('%y') . ' Years ago';
                                                            }

                                                            // echo $interval->format('%s second(s)')

                                                            ?>
                                                        </p>
                                                    </div>
                                                    <div style="min-height: 80px">
                                                        {{ $leadlimits->description }}
                                                    </div>
                                                    <div class="card-footer d-flex justify-content-between">
                                                        @if ($leadlimits->assignedTo === '' || $leadlimits->assignedTo === null)
                                                            <button class="btn btn-success btn-sm leadsId"
                                                                style="font-size: 12px;" data-bs-toggle="modal"
                                                                data-bs-target="#assignuser"
                                                                value="{{ $leadlimits->id }}">Assign User</button>
                                                        @else
                                                            <button class="btn btn-primary btn-sm leadsIdEdit"
                                                                style="font-size: 12px;" value="{{ $leadlimits->id }}"
                                                                data-bs-toggle="modal" data-bs-target="#edituser"><i
                                                                    class='bx bxs-edit' style="font-size: 16px;"></i>
                                                                {{ ' ' . $leadlimits->assignedTo }}</button>
                                                        @endif
                                                        <button class="btn btn-primary btn-sm followup"
                                                            data-bs-toggle="modal" data-bs-target="#followupmodal"
                                                            value="{{ $leadlimits->id }}">Follow Up</button>
                                                    </div>

                                                </div>
                                            @endforeach

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="LeadTracker">
                            <div class="card-body">
                                <ul class="nav nav-tabs nav-tabs-solid  nav-justified" style="background: transparent;">
                                    <li class="nav-item"><a class="nav-link active" href="#NewLead"
                                            data-bs-toggle="tab">New Lead</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#FollowUP"
                                            data-bs-toggle="tab">Follow UP</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#Clients"
                                            data-bs-toggle="tab">Clients</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#Closed"
                                            data-bs-toggle="tab">closed</a></li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane show active" id="NewLead">
                                        <div class="row">
                                            <h4>New Lead</h4>
                                            <div class="buttonsprint2 mb-3">

                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap custom-table mb-0"
                                                    id="datatable2" CELLSPACING=0>
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox"
                                                                        id="select_all">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th>client Id</th>
                                                            <th>Added</th>
                                                            <th>Client Name</th>
                                                            <th>Phone</th>
                                                            <th>email</th>
                                                            <th>country</th>
                                                            <th>category</th>
                                                            <th>Branch office</th>
                                                            <th>Assigned To</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($newlead as $newleads)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox"
                                                                            class="contactCheckbox" value="{{$newleads->id}}">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ "CL".sprintf("%04d",$newleads->id) }}</td>
                                                                <td>
                                                                    <h6><span class="badge bg-primary "
                                                                            style="font-size: 11px;"><?php
                                                                            $addedDate = $newleads->created_at;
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

                                                                            // echo $interval->format('%s second(s)')

                                                                            ?></span>
                                                                    </h6>
                                                                </td>
                                                                <td>{{ $newleads->firstName . ' ' . $newleads->middleName . ' ' . $newleads->lastName }}
                                                                </td>
                                                                <td>{{ $newleads->phoneNumber }}</td>
                                                                <td>{{ $newleads->emailAddress }}</td>
                                                                <td>{{ $newleads->country }}</td>
                                                                <td>{{ $newleads->category }}</td>
                                                                <td>{{ $newleads->branch }}</td>
                                                                <td>
                                                                    @if ($newleads->assignedTo === '')
                                                                        <button class="btn btn-success btn-sm leadsId"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignuser"
                                                                            value="{{ $newleads->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm leadsIdEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $newleads->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $newleads->assignedTo }}</button>
                                                                    @endif

                                                                </td>


                                                            </tr>
                                                        @endforeach

                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="row mt-4">
                                                <div class="col-md-6">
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

                                                <div class="col-md-6">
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


                                            </div>
                                        </div>

                                    </div>
                                    <div class="tab-pane" id="FollowUP">
                                        <div class="row">
                                            <h4>Follow Up</h4>
                                            <div class="buttonsprint1 mb-3">
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap custom-table mb-0"
                                                    id="datatable1">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox"
                                                                        id="selectAllFollow">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th>Client Id</th>
                                                            <th>Added</th>
                                                            <th>Client Name</th>
                                                            <th>Phone no.</th>
                                                            <th>Email</th>
                                                            <th>Country</th>
                                                            <th>Category</th>
                                                            <th>Added by</th>
                                                            <th>Branch</th>
                                                            <th>Assigned To</th>
                                                            <th class="text-end">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($followup as $followup)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" name=""
                                                                            class="checkboxfollow" value="{{$followup->id}}">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>{{ "CL".sprintf("%04d",$followup->id) }}</td>
                                                                <td>
                                                                    <h6><span class="badge bg-primary "
                                                                            style="font-size: 11px;"><?php
                                                                            $addedDate = $followup->created_at;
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
                                                                <td>
                                                                    {{ $followup->firstName . ' ' . $followup->middleName . ' ' . $followup->lastName }}
                                                                </td>
                                                                <td>{{ $followup->phoneNumber }}</td>
                                                                <td>{{ $followup->emailAddress }}</td>
                                                                <td>{{ $followup->country }}</td>
                                                                <td>{{ $followup->category }}</td>
                                                                <td>{{ $followup->Addedby }}</td>
                                                                <td>{{ $followup->branch }}</td>
                                                                <td>
                                                                    @if ($followup->assignedTo === '')
                                                                        <button class="btn btn-success btn-sm leadsId"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignuser"
                                                                            value="{{ $followup->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm leadsIdEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $followup->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $followup->assignedTo }}</button>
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
                                                                            <button class="dropdown-item clientConvert"
                                                                                value="{{ $followup->id }}">Convert to
                                                                                client</button>
                                                                            <button class="dropdown-item clientClosed"
                                                                                value="{{ $followup->id }}">Convert to
                                                                                closed</button>
                                                                            <button class="dropdown-item"
                                                                                value="{{ $followup->id }}">View</button>
                                                                            <button class="dropdown-item clientEdit"
                                                                                data-bs-target="#editlead"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $followup->id }}">Edit</button>
                                                                            <button class="dropdown-item clientDelete"
                                                                                value="{{ $followup->id }}">Delete</button>

                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="row mt-4">
                                                <div class="col-md-6">
                                                    <form action="lead/multiple/stage" method="post" id="stageFormfollow">
                                                        @method('put')
                                                        @csrf
                                                        <input type="hidden" name="checkbox" id="checkboxvalfollow">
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

                                                <div class="col-md-6">
                                                    <form action="lead/multiple/assign" method="post" id="userFormfollow">
                                                        @method('put')
                                                        @csrf
                                                        <input type="hidden" name="checkbox" id="checkboxvalassignfollow">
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


                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="Clients">
                                        <div class="row">
                                            <h4>Clients</h4>
                                            <div class="buttonsprint mb-3">

                                            </div>
                                            <div class="table-responsive">
                                                <table
                                                    class="table table-striped table-nowrap custom-table mb-0 customDatatable"
                                                    id="followedup">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox"
                                                                        id="selectAllClient">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th>Client Id</th>
                                                            <th>Client Name</th>
                                                            <th>Phone</th>
                                                            <th>Email</th>
                                                            <th>Country</th>
                                                            <th>Category</th>
                                                            <th>Referred By</th>
                                                            <th>Added By</th>
                                                            <th>Branch</th>
                                                            <th>AssignedTo</th>
                                                            <th>Active</th>
                                                            <th class="text-end">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($clients as $clients)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" class="checkboxclient" value="{{$clients->id}}">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>
                                                                    {{"CL". sprintf("%04d",$clients->id) }}
                                                                </td>
                                                                <td>{{ $clients->firstName . ' ' . $clients->middleName . ' ' . $clients->lastName }}
                                                                </td>
                                                                <td>
                                                                    {{ $clients->phoneNumber }}
                                                                </td>
                                                                <td>{{ $clients->emailAddress }}</td>
                                                                <td>{{ $clients->country }}</td>
                                                                <td>{{ $clients->category }}</td>
                                                                <td>{{ $clients->referredBy }}</td>
                                                                <td>{{ $clients->Addedby }}</td>
                                                                <td>{{ $clients->branch }}</td>
                                                                <td>
                                                                    @if ($clients->assignedTo === '')
                                                                        <button class="btn btn-success btn-sm leadsId"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignuser"
                                                                            value="{{ $clients->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm leadsIdEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $clients->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $clients->assignedTo }}</button>
                                                                    @endif

                                                                </td>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" class="activeCheckbox" @if ($clients->active === 1)
                                                                        checked
                                                                    @endif
                                                                        value="{{ $clients->id }}">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>

                                                                <td class="text-center">
                                                                    <div class="dropdown dropdown-action">
                                                                        <a href=""
                                                                            class="action-icon dropdown-toggle"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <button class="dropdown-item clientConvert"
                                                                                value="{{ $clients->id }}">convert to
                                                                                closed</button>
                                                                            <button class="dropdown-item"
                                                                                value="{{ $clients->id }}">View</button>
                                                                            <button class="dropdown-item clientEdit"
                                                                                data-bs-target="#editlead"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $clients->id }}">Edit</button>
                                                                            <button class="dropdown-item clientDelete"
                                                                                value="{{ $clients->id }}">Delete</button>

                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endforeach

                                                    </tbody>
                                                </table>

                                            </div>
                                            <div class="row mt-4">
                                                <div class="col-md-6">
                                                    <form action="lead/multiple/stage" method="post" id="stageFormclient">
                                                        @method('put')
                                                        @csrf
                                                        <input type="hidden" name="checkbox" id="checkboxvalclient">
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

                                                <div class="col-md-6">
                                                    <form action="lead/multiple/assign" method="post" id="userFormclient">
                                                        @method('put')
                                                        @csrf
                                                        <input type="hidden" name="checkbox" id="checkboxvalassignclient">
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


                                            </div>
                                        </div>

                                    </div>

                                    <div class="tab-pane" id="Closed">
                                        <div class="row">
                                            <h4>Closed</h4>
                                            <div class="buttonsprint3 mb-3">

                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-nowrap custom-table mb-0"
                                                    id="datatable3">
                                                    <thead>
                                                        <tr>
                                                            <th><label class="container-checkbox">
                                                                    <input type="checkbox" name="category_all"
                                                                        class="selectAll" id="selectAllclosed">
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </th>
                                                            <th>Client Id</th>
                                                            <th>Client Name</th>
                                                            <th>Phone</th>
                                                            <th>Email</th>
                                                            <th>Country</th>
                                                            <th>Category</th>
                                                            <th>Added By</th>
                                                            <th>Branch</th>
                                                            <th>AssignedTo</th>
                                                            <th class="text-end">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($closed as $closed)
                                                            <tr>
                                                                <td class="text-start checkbox">
                                                                    <label class="container-checkbox">
                                                                        <input type="checkbox" class="checkboxclosed"
                                                                            value="{{ $closed->id }}">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </td>
                                                                <td>
                                                                    {{"CL".sprintf("%04d",$closed->id) }}
                                                                </td>
                                                                <td>{{ $closed->firstName . ' ' . $closed->middleName . ' ' . $closed->lastName }}
                                                                </td>
                                                                <td>
                                                                    {{ $closed->phoneNumber }}
                                                                </td>
                                                                <td>{{ $closed->emailAddress }}</td>
                                                                <td>{{ $closed->country }}</td>
                                                                <td>{{ $closed->category }}</td>
                                                                <td>{{ $closed->Addedby }}</td>
                                                                <td>{{ $closed->branch }}</td>
                                                                <td>
                                                                    @if ($closed->assignedTo === '')
                                                                        <button class="btn btn-success btn-sm leadsId"
                                                                            style="font-size: 12px;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#assignuser"
                                                                            value="{{ $closed->id }}">Assign
                                                                            User</button>
                                                                    @else
                                                                        <button class="btn btn-primary btn-sm leadsIdEdit"
                                                                            style="font-size: 12px;"
                                                                            value="{{ $closed->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#edituser"><i
                                                                                class='bx bxs-edit'
                                                                                style="font-size: 16px;"></i>
                                                                            {{ ' ' . $closed->assignedTo }}</button>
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
                                                                            <button class="dropdown-item reopenLead"
                                                                                value="{{ $closed->id }}">Reopen
                                                                                Lead</button>
                                                                            <button class="dropdown-item"
                                                                                value="{{ $closed->id }}">View</button>
                                                                            <button class="dropdown-item clientEdit"
                                                                                data-bs-target="#editlead"
                                                                                data-bs-toggle="modal"
                                                                                value="{{ $closed->id }}">Edit</button>
                                                                            <button class="dropdown-item clientDelete"
                                                                                value="{{ $closed->id }}">Delete</button>

                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endforeach

                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="row mt-4">
                                                <div class="col-md-6">
                                                    <form action="lead/multiple/stage" method="post" id="stageFormclosed">
                                                        @method('put')
                                                        @csrf
                                                        <input type="hidden" name="checkbox" id="checkboxvalclosed">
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

                                                <div class="col-md-6">
                                                    <form action="lead/multiple/assign" method="post" id="userFormclosed">
                                                        @method('put')
                                                        @csrf
                                                        <input type="hidden" name="checkbox" id="checkboxvalassignclosed">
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


                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="tab-pane" id="LeadReport">
                            <div class="">
                                <div class="card-header">
                                    <h5 class="page-title m-0 position-relative">
                                        Filter options <span
                                            class="position-absolute top-0 end-0 bottom-0"><button id="filterBtnReport"
                                                class="btn btn-primary btn-sm">search</button></span>
                                    </h5>
                                </div>
                                <div class="card-body">
                                  <div class="col">
                                    <div class="form-group d-flex ">
                                        <label for="">Generate Visa Report By</label>
                                        <select name="" id="Reportbyselect" class="form-control">
                                            <option value="status">status</option>
                                            <option value="visaType">Visa Type</option>
                                            <option value="AssignedTo">Assigned Users</option>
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
                                                <input type="text" id="addedUpdatedDate" class="daterange form-control">
                                            </div>
                                            <div id="Reportby">
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="" class="form-label">Branch</label>
                                                            <select name="" id="branchStatus" class="form-control">
                                                                <option value="all">All</option>
                                                                @foreach ($branch as $branchleadreport )
                                                                <option value="{{$branchleadreport->name}}">{{$branchleadreport->name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="" class="form-label">Marketing Manager</label>
                                                            <select name="" id="marketingmanagerStatus" class="form-control">
                                                                <option value="all">All</option>
                                                                @foreach ($users as $usersleadreport )
                                                                <option value="{{$usersleadreport->userName}}">{{$usersleadreport->userName}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="" class="form-label">Added By</label>
                                                            <select name="" id="addedbyStatus" class="form-control">
                                                                <option value="all">All</option>
                                                                @foreach ($user as $userleadreport )
                                                                <option value="{{$userleadreport->userName}}">{{$userleadreport->userName}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="row">
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="" class="form-label">Stage</label>
                                                            <select name="" id="stageStatus" class="form-control">
                                                                <option value="all">All</option>
                                                                <option value="0">New Lead</option>
                                                                <option value="1">Follow Up</option>
                                                                <option value="2">Clients</option>
                                                                <option value="3">Closed</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="" class="form-label">Category</label>
                                                            <select name="" id="categoryStatus" class="form-control">
                                                                <option value="all">All</option>
                                                                @foreach ($category as $categoryleadreport )
                                                                    <option value="{{$categoryleadreport->title}}">{{$categoryleadreport->title}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="" class="form-label">Assigned To</label>
                                                            <select name="" id="assignedtoStatus" class="form-control">
                                                                <option value="all">All</option>
                                                                @foreach ($user as $userassignedleadreport )
                                                                    <option value="{{$userassignedleadreport->userName}}">{{$userassignedleadreport->userName}}</option>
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
            </div>

        </div>
    </div>
    </div>
    <div class="modal right fade" id="addLead" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Lead/Contacts</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="/lead">
                                @csrf
                                <h4>Lead/Contacts Details</h4>
                                <div class="form-group row">
                                    <div class="col-sm">
                                        <label class="col-form-label"> First Name <span
                                                class="text-danger" >*</span></label>
                                        <input class="form-control" type="text" name="Fname" id="firstName"
                                            placeholder="First Name" value="{{ old('Fname') }}" onKeyUp="requiredAndCharacterInput('firstName')" required>
                                        @error('Fname')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm">
                                        <label class="col-form-label">Middle Name</label>
                                        <input class="form-control" type="text" name="Mname" id="middleName"
                                            placeholder="Middle Name (if any)" value="{{ old('Mname') }}" onKeyUp="onlyCharcterInput('middleName')">
                                    </div>
                                    <div class="col-sm">
                                        <label class="col-form-label">Last Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="Lname" id="lastName"
                                            placeholder="Last Name" value="{{ old('Lname') }}" onKeyUp="requiredAndCharacterInput('lastName')" required>
                                        @error('Lname')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>


                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Email <span class="text-danger">*</span></label>
                                        <input class="form-control" type="email" name="email" placeholder="Email "
                                            value="{{ old('email') }}" required>
                                        @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Phone <span class="text-danger">*</span></label> <br>
                                        <input class="form-control" type="tel" id="phone" name="phone"
                                            value="{{ old('phone') }}" onKeyUp="requiredPhoneNumber('phone')" required>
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
                                        <input class="form-control" type="text" name="Referred" id="Referred"
                                            placeholder="Referred By" value="{{ old('Referred') }}" onKeyUp="CharacterInput('Referred')">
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
                                        <input class="form-control" type="text" name="street" id="street" placeholder="Street"
                                            value="{{ old('street') }}" onKeyUp="requiredCharacterNumberDash('street')">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Subrub<span class="text-danger"></span></label>
                                        <input class="form-control" type="text" name="subrub" id="subrub" placeholder="subrub"
                                            value="{{ old('subrub') }}" onKeyUp="requiredCharacterNumberDash('subrub')">
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> State <span class="text-danger"></span></label>
                                        <input class="form-control" type="text" name="state" id="state" placeholder="State "
                                            value="{{ old('state') }}"  onKeyUp="requiredCharacterNumberDash('state')">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Postcode <span class="text-danger"></span></label>
                                        <input class="form-control" type="text" name="postcode" id="postcode"
                                            placeholder="Postcode" value="{{ old('postcode') }}"  onKeyUp="requiredCharacterNumberDash('postcode')">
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
                <form action="/assignUser" method="post">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="leadid">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="" class="form-label">Users</label>
                            <select name="assignUsers" class="form-control">
                                @foreach ($user as $usersAssign)
                                    <option value="{{ $usersAssign->userName }}">{{ $usersAssign->userName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Note</label>
                            <textarea name="note" id="" class="form-control" style="resize: none;" placeholder="note"></textarea>
                        </div>
                        <div class="form-group">
                            <input type="checkbox" id="followCheck"> Set followup Date and Time
                        </div>
                        <div class="form-group" id="followupAssign">
                            <label for="" class="form-label">
                                Follow Up Date and Time
                            </label>
                            <br>
                            <label for="" class="form-label">
                                Date
                            </label>
                            <input type="date" name="followupDate" class="form-control">
                            <label for="" class="form-label">
                                Time
                            </label>
                            <input type="time" name="followupTime" id="" class="form-control">
                        </div>

                    </div>
                    <div class="modal-footer">

                        <button type="submit" class="btn btn-primary">Assign</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- for edit client --}}
    <div class="modal fade" id="edituser" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Edit Assign User</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="/assignUser" method="post">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="leadidedit">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="" class="form-label">Users</label>
                            <select name="assignUsers" id="User" class="form-control">
                                @foreach ($user as $usersAssigns)
                                    <option value="{{ $usersAssigns->userName }}">{{ $usersAssigns->userName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Note</label>
                            <textarea name="note" id="note" class="form-control" style="resize: none;" placeholder="note"></textarea>
                        </div>
                        <div class="form-group">
                            <input type="checkbox" id="followCheckedit"> Set followup Date and Time
                        </div>
                        <div class="form-group" id="followupAssignedit">
                            <label for="" class="form-label">
                                Follow Up Date and Time
                            </label>
                            <br>
                            <label for="" class="form-label">
                                Date
                            </label>
                            <input type="date" name="followupDate" id="followupDate" class="form-control">
                            <label for="" class="form-label">
                                Time
                            </label>
                            <input type="time" name="followupTime" id="followupTime" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">

                        <button type="submit" class="btn btn-primary">Assign</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- for followup --}}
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
            var xValues = [
                @foreach ($category as $categoryfollowup )
            '{{$categoryfollowup->title}}',

            @endforeach
            ];

        var yValues = [{{$data}}];
        var barColors = [
            "#b91d47",
            "#00aba9",
            "#2b5797",
            "#e8c3b9",
            "#1e7145"
        ];

        new Chart("followupCategory", {
            type: "doughnut",
            data: {
                labels: xValues,
                datasets: [{
                    backgroundColor: barColors,
                    data: yValues
                }]
            },
            options: {
                title: {
                    display: true,
                    text: "2018"
                }
            }
        });
            var xValuesBranch = ['Head Office',
                @foreach ($branch as $branchfollowup )
            '{{$branchfollowup->name}}',

            @endforeach
            ];

        var yValuesBranch = [{{$branchData}}];


        new Chart("LeadBranchChart", {
            type: "doughnut",
            data: {
                labels: xValuesBranch,
                datasets: [{
                    backgroundColor: barColors,
                    data: yValuesBranch
                }]
            },

        });

        $(document).ready(function() {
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
            $('#selectAllFollow').click(function(){
                console.log(checkboxvalue)
                let checked = $('#selectAllFollow').is(':checked');
                if(checked == true){
                    $('.checkboxfollow').prop('checked',false);
                    checkboxvalue.splice(0, checkboxvalue.length);
                    $('.checkboxfollow').prop('checked',true);
                    let contactcheckbox = $('.checkboxfollow');
                    for(let i =0; i<contactcheckbox.length; i++){

                        checkboxvalue.push($('.checkboxfollow:eq('+i+')').val());


                    }

                }else{
                    $('.checkboxfollow').prop('checked',false);
                    checkboxvalue.splice(0, checkboxvalue.length);


                }

            });
            $('.checkboxfollow').click(function(){
                $('#selectAllFollow').prop('checked',false);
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
            $('#userFormfollow').submit(function(e){
                if(checkboxvalue.length > 0){
                    $('#checkboxvalassignfollow').val(checkboxvalue.toString());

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
            $('#stageFormfollow').submit(function(e){

                if(checkboxvalue.length > 0){
                    $('#checkboxvalfollow').val(checkboxvalue.toString());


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
            $('#userFormclient').submit(function(e){
                if(checkboxvalue.length > 0){
                    $('#checkboxvalassignclient').val(checkboxvalue.toString());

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
            $('#stageFormclient').submit(function(e){

                if(checkboxvalue.length > 0){
                    $('#checkboxvalclient').val(checkboxvalue.toString());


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
            $('#selectAllClient').click(function(){
                let checked = $('#selectAllClient').is(':checked');
                if(checked == true){
                    $('.checkboxclient').prop('checked',false);
                    checkboxvalue.splice(0, checkboxvalue.length);
                    $('.checkboxclient').prop('checked',true);
                    let contactcheckbox = $('.checkboxclient');
                    for(let i =0; i<contactcheckbox.length; i++){

                        checkboxvalue.push($('.checkboxclient:eq('+i+')').val());


                    }

                }else{
                    $('.checkboxfollow').prop('checked',false);
                    checkboxvalue.splice(0, checkboxvalue.length);


                }

            });
            $('.checkboxclient').click(function(){
                $('#selectAllClient').prop('checked',false);
                if($(this).is(':checked') == true){
                    checkboxvalue.push($(this).val());


                }else{
                   let index = checkboxvalue.indexOf($(this).val())
                    checkboxvalue.splice(index,1);


                }
            });
            $('#userFormclosed').submit(function(e){
                if(checkboxvalue.length > 0){
                    $('#checkboxvalassignclosed').val(checkboxvalue.toString());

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
            $('#stageFormclosed').submit(function(e){

                if(checkboxvalue.length > 0){
                    $('#checkboxvalclosed').val(checkboxvalue.toString());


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
            $('#selectAllclosed').click(function(){
                let checked = $('#selectAllclosed').is(':checked');
                if(checked == true){
                    $('.checkboxclosed').prop('checked',false);
                    checkboxvalue.splice(0, checkboxvalue.length);
                    $('.checkboxclosed').prop('checked',true);
                    let contactcheckbox = $('.checkboxclosed');
                    for(let i =0; i<contactcheckbox.length; i++){

                        checkboxvalue.push($('.checkboxclosed:eq('+i+')').val());


                    }

                }else{
                    $('.checkboxfollow').prop('checked',false);
                    checkboxvalue.splice(0, checkboxvalue.length);


                }

            });
            $('.checkboxclosed').click(function(){
                $('#selectAllclosed').prop('checked',false);
                if($(this).is(':checked') == true){
                    checkboxvalue.push($(this).val());


                }else{
                   let index = checkboxvalue.indexOf($(this).val())
                    checkboxvalue.splice(index,1);


                }
            });

            //for assigning user
            //for disabaling the input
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
            //for showing follow up date and time
            $('#followupAssign').hide();
            $('#followCheck').change(function() {
                var followCheck = $('#followCheck').prop('checked');
                if (followCheck == true) {
                    $('#followupAssign').show();
                } else {
                    $('#followupAssign').hide();
                }
            })
            //for showing follow up date and time
            $('#followupAssignedit').hide();
            $('#followCheckedit').change(function() {
                var followCheck = $('#followCheckedit').prop('checked');
                if (followCheck == true) {
                    $('#followupAssignedit').show();
                } else {
                    $('#followupAssignedit').hide();
                }
            })
            // for fetching data for edit using ajax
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
            // for Conveting into client ,closed and deleting
            $('.clientConvert').click(function() {
                $("#action").modal('show');
                $('#actionbtn').attr('href', "/clientConvert/" + $(this).val());
                $('#actionp').text('Do you really want to ' + $(this).text() + ".")
            })
            $("#colseaction").click(function() {
                $('#action').modal('hide');
            });
            $('.clientClosed').click(function() {
                $("#action").modal('show');
                $('#actionbtn').attr('href', "/clientClosed/" + $(this).val());
                $('#actionp').text('Do you really want to ' + $(this).text() + ".")
            })
            $('.clientDelete').click(function() {
                $("#action").modal('show');
                $('#actionbtn').attr('href', "/clientDelete/" + $(this).val());
                $('#actionp').text('Do you really want to ' + $(this).text() + ".")
            })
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
            //for followup
            $('#followupAssignedithome').hide();
            $('#followCheckedithome').change(function() {
                var followCheck = $('#followCheckedithome').prop('checked');
                if (followCheck == true) {
                    $('#followupAssignedithome').show();
                } else {
                    $('#followupAssignedithome').hide();
                }
            })
            $("#assignuserfollow").hide();
            $('input[name="assign"]').change(function() {
                if ($(this).val() == 1) {
                    $("#assignuserfollow").show();
                } else {
                    $("#assignuserfollow").hide();
                }
            });
            $('.followup').click(function() {
                $.ajax({
                    type: 'GET',
                    url: '/editclient/' + $(this).val(),
                    success: function(response) {
                        $('.clientId').text(" " + response.lead.id);
                        $('.clientId').val(" " + response.lead.id);
                        $('#clientName').text(" " + response.lead.firstName + " " + response
                            .lead.middleName + " " + response.lead.lastName);
                        $('#clientPhone').text(" " + response.lead.phoneNumber);
                        $('#clientEmail').text(" " + response.lead.emailAddress);
                        if (response.lead.category != null) {
                            $('#categoryhome').val(response.lead.category);
                        }
                        if (response.lead.assignedTo != "") {
                            $('#assignedyes').prop('checked', true);

                            $("#assignuserfollow").show();
                            $('#usershome').val(response.lead.assignedTo);
                            $('#notehome').val(response.lead.Note);


                            if (response.lead.followup != null) {
                                $('#followCheckedithome').prop('checked', true);
                                $('#followupAssignedithome').show();
                                var datetime = (response.lead.followup).split(' ');
                                $('#followupTimehome').val(datetime[1]);
                                $('#followupDatehome').val(datetime[0]);

                            } else {
                                $('#followCheckedithome').prop('checked', false);
                                $('#followupAssignedithome').hide();
                                $('#followupTimehome').val('');
                                $('#followupDatehome').val('');
                            }
                        } else {
                            $('#assignedno').prop('checked', true);
                            $("#assignuserfollow").hide();

                        }


                    }
                });
            });
            // for changing active status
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
            $('#closefollowup').click(function() {
                $('#followupmodal').modal('hide');
            });
            //for report by select
            const mainHtml = $('#Reportby').html();
            $('#Reportbyselect').change(function(){
                $('#Reportbytext').text($(this).val());
              if($(this).val() == "status"){
                $('#Reportby').html(mainHtml);

              }else{
                $('#Reportby').html('');
              }
            });
            // fetching data for report using ajax
            $("#filterBtnReport").click(function(){
                if($('#Reportbyselect').val() == 'status'){
                    let date = ($('#addedUpdatedDate').val()).replace(/[ -]+/g, ",");
                    // alert("test/test, test".replace(/[/]+/g, "-"))
                  date = date.replace(/[/]+/g, "-");
                  $.ajax({
                    type:"GET",
                    url:"/leadReportStatus/"+ date+'/'+$('#branchStatus').val()+'/'+$('#marketingmanagerStatus').val()+'/'+$('#addedbyStatus').val()+'/'+$('#stageStatus').val()+'/'+$('#categoryStatus').val()+'/'+$('#assignedtoStatus').val(),
                    success: function(response){
                        let responsemap = "";
                                response.lead.map((lead)=>{
                                    responsemap = responsemap + `<tr><td>`+lead.id+`</td><td>`+lead.firstName+" "+lead.middleName+" "+lead.lastName+`</td><td>`+lead.phoneNumber+`</td>
                                        <td>`+lead.emailAddress+`</td><td>`+lead.category+`</td><td>`+lead.referredBy+`</td><td>`+lead.marketingManager+`</td><td>`+lead.branch+`</td><td>`+lead.Addedby+`</td><td>`+lead.assignedTo+`</td></tr>`
                                });


                                let html =`<table class="table table-striped custom-table mb-0 datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>Client Id</th>
                                                        <th>Client Name</th>
                                                        <th>Phone</th>
                                                        <th>Email</th>
                                                        <th>Category</th>
                                                        <th>Referred by</th>
                                                        <th>Marketing Manager</th>
                                                        <th>Branch</th>
                                                        <th>Added By</th>
                                                        <th>Assigned to</th>

                                                    </tr>
                                                </thead><tbody>`+ responsemap +`</tbody></table>`;

                                            $('#reportTable').html(html);

                    }
                  });
                }
                else{
                    let date = ($('#addedUpdatedDate').val()).replace(/[ -]+/g, ",");
                  date = date.replace(/[/]+/g, "-");

                    $.ajax({
                        type:"GET",
                        url:'/leadReport/'+ $('#Reportbyselect').val()+'/'+ date,
                        success: function(response){
                            if(response.type == 'branch'){
                                var responsemap = "";
                                response.branch.map((branch)=>{
                                    responsemap = responsemap + '<tr><td>'+branch.id+'</td><td>'+branch.name+'</td><td>'+branch.added+'</td><td>'+branch.newlead+'</td>'+
                                        '<td>'+branch.followup+'</td><td>'+branch.clients+'</td><td>'+branch.closed+'</td></tr>';
                                });


                                let html =`<table class="table table-striped custom-table mb-0 datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>Branch Id</th>
                                                        <th>Branch Name</th>
                                                        <th>Total Added</th>
                                                        <th>New lead</th>
                                                        <th>Follow up</th>
                                                        <th>Client</th>
                                                        <th>closed</th>

                                                    </tr>
                                                </thead><tbody>`+ responsemap +`</tbody></table>`;

                                            $('#reportTable').html(html);

                            }
                            else if(response.type == 'category'){
                                var responsemap = "";
                                response.category.map((category)=>{
                                    responsemap = responsemap + '<tr><td>'+category.id+'</td><td>'+category.title+'</td><td>'+category.added+'</td><td>'+category.newlead+'</td>'+
                                        '<td>'+category.followup+'</td><td>'+category.clients+'</td><td>'+category.closed+'</td></tr>';
                                });


                                let html =`<table class="table table-striped custom-table mb-0 datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>category Id</th>
                                                        <th>category Name</th>
                                                        <th>Total Added</th>
                                                        <th>New lead</th>
                                                        <th>Follow up</th>
                                                        <th>Client</th>
                                                        <th>closed</th>

                                                    </tr>
                                                </thead><tbody>`+ responsemap +`</tbody></table>`;

                                            $('#reportTable').html(html);
                            }
                            else if(response.type == 'marketingManager'){
                                var responsemap = "";
                                response.marketingManager.map((marketing)=>{
                                    responsemap = responsemap + '<tr><td>'+marketing.id+'</td><td>'+marketing.userName+'</td><td>'+marketing.added+'</td><td>'+marketing.newlead+'</td>'+
                                        '<td>'+marketing.followup+'</td><td>'+marketing.clients+'</td><td>'+marketing.closed+'</td></tr>';
                                });


                                let html =`<table class="table table-striped custom-table mb-0 datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>marketing Id</th>
                                                        <th>marketing Name</th>
                                                        <th>Total Added</th>
                                                        <th>New lead</th>
                                                        <th>Follow up</th>
                                                        <th>Client</th>
                                                        <th>closed</th>

                                                    </tr>
                                                </thead><tbody>`+ responsemap +`</tbody></table>`;

                                            $('#reportTable').html(html);
                            }
                            else if(response.type == 'assignedTo'){
                                var responsemap = "";
                                response.assignedTo.map((user)=>{
                                    responsemap = responsemap + '<tr><td>'+user.id+'</td><td>'+user.userName+'</td><td>'+user.added+'</td><td>'+user.newlead+'</td>'+
                                        '<td>'+user.followup+'</td><td>'+user.clients+'</td><td>'+user.closed+'</td></tr>';
                                });


                                let html =`<table class="table table-striped custom-table mb-0 datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>user Id</th>
                                                        <th>user Name</th>
                                                        <th>Total Added</th>
                                                        <th>New lead</th>
                                                        <th>Follow up</th>
                                                        <th>Client</th>
                                                        <th>closed</th>

                                                    </tr>
                                                </thead><tbody>`+ responsemap +`</tbody></table>`;

                                            $('#reportTable').html(html);
                            }
                            else if(response.type == 'Addedby'){
                                var responsemap = "";
                                response.Addedby.map((user)=>{
                                    responsemap = responsemap + '<tr><td>'+user.id+'</td><td>'+user.userName+'</td><td>'+user.added+'</td><td>'+user.newlead+'</td>'+
                                        '<td>'+user.followup+'</td><td>'+user.clients+'</td><td>'+user.closed+'</td></tr>';
                                });


                                let html =`<table class="table table-striped custom-table mb-0 datatablereport">
                                                <thead>
                                                    <tr>
                                                        <th>user Id</th>
                                                        <th>user Name</th>
                                                        <th>Total Added</th>
                                                        <th>New lead</th>
                                                        <th>Follow up</th>
                                                        <th>Client</th>
                                                        <th>closed</th>

                                                    </tr>
                                                </thead><tbody>`+ responsemap +`</tbody></table>`;

                                            $('#reportTable').html(html);
                            }
                            else if(response.type == 'country'){
                                var responsemap = "";
                                response.country.map((country)=>{
                                    responsemap = responsemap + '<tr><td>'+country.name+'</td><td>'+country.added+'</td><td>'+country.newlead+'</td>'+
                                        '<td>'+country.followup+'</td><td>'+country.clients+'</td><td>'+country.closed+'</td></tr>';
                                });


                                let html =`<table class="table table-striped custom-table mb-0 datatablereport">
                                                <thead>
                                                    <tr>

                                                        <th>country Name</th>
                                                        <th>Total Added</th>
                                                        <th>New lead</th>
                                                        <th>Follow up</th>
                                                        <th>Client</th>
                                                        <th>closed</th>

                                                    </tr>
                                                </thead><tbody>`+ responsemap +`</tbody></table>`;

                                            $('#reportTable').html(html);
                            }
                           let tableReport = $('.datatablereport').DataTable({
                                                dom:'lBrtip',
                                                buttons:[
                                                {extend:"excel",
                                                text:'Export to excel',
                                                className:' btn btn-primary',
                                            }
                                            ]
                                              });
                            tableReport.buttons().container().appendTo('.exportButton');
                        }

                    })
                }
            });
            // for limiting checkbox
            $('.checkbox').click(function(){
                if ($('.checkbox:checked').length >= 5) {
                    $(".checkbox").not(":checked").attr("disabled",true);
                }
                else{

                    $(".checkbox").not(":checked").removeAttr('disabled');
                }
                });
                if ($('.checkbox:checked').length >= 5) {
                    $(".checkbox").not(":checked").attr("disabled",true);
                }
                else{

                    $(".checkbox").not(":checked").removeAttr('disabled');
                }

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
                    'copy', 'csv', 'excel', {
                        extend: "pdf",
                        className: "btn-primary"
                    }, 'print'
                ]
                //    table.buttons().container().appendTo('.buttonsprint1')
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

            @if (session('status'))
                $('#success').modal('show');
            @endif
            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            })
            @if (session('show'))
                $('#addLead').modal('show');
            @endif
            @if (session('clickAdvanced'))
            $('.nav-tabs a[href="#AdvanceSearch"]').tab('show');

            @endif
            @if (session('clickReport'))
            $('.nav-tabs a[href="#LeadReport"]').tab('show');

            @endif
            @if (session('clickTracker'))
            $('.nav-tabs a[href="#LeadTracker"]').tab('show');

            @endif
            @if (session('clickAdd'))
           $('#addLead').modal('show');
            @endif
            // for date range picker


        });
    </script>
@endsection
