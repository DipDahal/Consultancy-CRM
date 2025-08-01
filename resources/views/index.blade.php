@extends('layouts.main')
@section('mainContainer')
    {{-- <style>
        @media only screen and (max-width: 768px) {

            /* For mobile phones: */
            [class*="col-"] {
                width: 100%;
            },
            .row{
                display:flex;
                flex-direction:column;

            }
        }
    </style> --}}
    <style>
        .task-title{
            color: #000;
            border: none;
            background: transparent;

        }
        .task-title:hover{
            text-decoration: underline;
            cursor: pointer;
        }
    </style>

    <div class="page-wrapper">
        <div class="content container-fluid">

            <div class="crms-title row bg-white mb-4">
                <div class="col">
                    <h3 class="page-title">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-dashboard'></i>
                        </span> <span>Dashboard</span>
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="/home">Dashboard</a></li>

                    </ul>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs nav-tabs-solid  " style="background: transparent;">
                        <li class="nav-item"><a class="nav-link active" href="#dashboard" data-bs-toggle="tab">My
                                Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="#recent" data-bs-toggle="tab">Recent Activity</a>
                        </li>
                        <h4 class="position-absolute top-4 end-0 me-2">Welcome
                            {{ $AuthUser->firstName . ' ' . $AuthUser->middleName . ' ' . $AuthUser->lastName }},</h4>
                    </ul>



                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="dashboard" role="tabpanel" aria-labelledby="home-tab">
                            <div class="row">
                                <div class="col">
                                    <div class="card" style="min-height: 70vh; max-height:70vh;">
                                        <div class="card-header">
                                            Task list
                                            <button class="btn btn-primary btn-sm" id="filter">Filter</button>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group row">

                                                <div class="col-sm">

                                                    <select class="form-control form-control-sm" id='sort'>

                                                        <option value="1">Assigned Date</option>
                                                        <option value="2">Due Date</option>


                                                    </select>
                                                </div>
                                                <div class="col-sm">

                                                    <select class="form-control form-control-sm" id="priority">

                                                        <option value="1">Low </option>
                                                        <option value="2">Medium</option>
                                                        <option value="3">High</option>


                                                    </select>
                                                </div>
                                                <div class="col-sm">

                                                    <select class="form-control form-control-sm" id="assign">
                                                        <option value="not">Not Assigned</option>
                                                        @foreach ($user as $users)
                                                            <option value="{{ $users->userName }}">
                                                                {{ $users->userName }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                            </div>
                                            <div class="mt-2" id="taskcontent">
                                                @if($task->count() === 0)
                                                <div class="d-flex bg-light justify-content-center align-items-center text-success" style="height: 20rem;">
                                                    No Task To Display.
                                                </div>
                                                @else
                                                @foreach ($task as $task)
                                                <div class="d-flex align-item-center bg-light mt-1" style="height: 100%;">
                                                    <div class=" d-flex align-items-center ms-1" >
                                                        <p class="badge badge-danger">{{date_format(date_create($task->Duedate),"Y/m/d")}}</p>
                                                    </div>
                                                    <div class="d-flex align-items-center ms-1">
                                                        @if($task->Priority === 1)
                                                        <p class="badge badge-primary ">Low</p>
                                                        @elseif ($task->Priority === 2)
                                                        <p class="badge badge-warning ">Medium</p>
                                                        @elseif($task->Priority === 3)
                                                        <p class="badge badge-danger ">High</p>
                                                        @endif
                                                    </div>
                                                    <button class="ms-1 viewtask task-title" id=""  data-bs-toggle="modal" data-bs-target="#viewTask" value="{{$task->id}}">
                                                        {{$task->title}}
                                                    </button>
                                                </div>
                                                @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card" style="min-height: 70vh; max-height:70vh;  overflow: auto;">
                                        <div class="card-header">
                                            Events <span class="position-absolute top-4 end-0 me-2"><button
                                                    class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#add_event">Add Event</button></span>
                                        </div>
                                        <div class="card-body">

                                            <div class="row">

                                                <div class="col-6">
                                                    <div class="row">
                                                        <div class="col-8">
                                                            <button class="btn btn-primary btn-sm"><i
                                                                    class='bx bx-chevron-left' style="font-size:1.2rem;"
                                                                    id="btn-remove"></i></button>
                                                            <button class="btn btn-primary btn-sm"><i
                                                                    class='bx bx-chevron-right' style="font-size:1.2rem;"
                                                                    id="btn-add"></i></button>
                                                        </div>
                                                        <div class="col-4">
                                                            <button class="btn btn-success btn-sm"
                                                                id="today">Today</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <h4 id="DateText"></h4>

                                                </div>
                                            </div>
                                            <div class="col mt-2" id="eventContent">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-7">
                                    <div class="card">
                                        <div class="card-header">
                                            My Leads
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            Leads
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">
                                                                    {{ $lead->count() }}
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
                                                        <div class="card-header">
                                                            Follow up
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">
                                                                    {{ $lead->where('status', '=', '1')->count() }}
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
                                                        <div class="card-header">
                                                            Clients
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">
                                                                    {{ $lead->where('status', '=', '2')->count() }}</h1>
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
                                <div class="col-5">
                                    <div class="card">
                                        <div class="card-header">
                                            Leads Overall Summary
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-6">
                                                    <p>Leads By Category</p>
                                                    <canvas id="leadsGraph"></canvas>

                                                </div>
                                                <div class="col-6">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            New Lead
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">
                                                                    {{ $newLead->count() }}</h1>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col bg-primary"
                                                                    style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                    <p style="text-align: center;color:white">
                                                                        <b>{{ $newLead->where('assignedTo', '!=', '')->count() }}</b>
                                                                    </p>
                                                                    <p
                                                                        style="text-align: center;font-size:10px;color:white">
                                                                        <b>Assigned</b>
                                                                    </p>

                                                                </div>
                                                                <div class="col bg-danger ms-2"
                                                                    style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                    <p style="text-align: center;color:white">
                                                                        <b>{{ $newLead->where('assignedTo', '=', '')->count() }}</b>
                                                                    </p>
                                                                    <p
                                                                        style="text-align: center;font-size:10px;color:white;">
                                                                        <b>UnAssigned</b>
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
                            </div>
                            <div class="row">
                                {{-- Application Section --}}
                                <div class="card">
                                    <div class="card-header">
                                        My Collage Application Summary
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col">
                                                <div class="card">
                                                    <div class="card-header">
                                                        To Be Applied
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <h1 style="text-align: center; padding:20px 0px 20px 0px;">0
                                                            </h1>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col bg-primary"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0</b> </p>
                                                                <p style="text-align: center;font-size:12px;color:white">
                                                                    <b>Today</b>
                                                                </p>
                                                            </div>
                                                            <div class="col bg-danger ms-2"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0 </b></p>
                                                                <p style="text-align: center;font-size:12px;color:white">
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
                                                        Offer letter processing
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <h1 style="text-align: center; padding:20px 0px 20px 0px;">0
                                                            </h1>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col bg-primary"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0</b> </p>
                                                                <p style="text-align: center;font-size:12px;color:white">
                                                                    <b>Today</b>
                                                                </p>
                                                            </div>
                                                            <div class="col bg-danger ms-2"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0 </b></p>
                                                                <p style="text-align: center;font-size:12px;color:white">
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
                                                        Offer letter issued
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <h1 style="text-align: center; padding:20px 0px 20px 0px;">0
                                                            </h1>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col bg-primary"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0</b> </p>
                                                                <p style="text-align: center;font-size:12px;color:white">
                                                                    <b>Today</b>
                                                                </p>
                                                            </div>
                                                            <div class="col bg-danger ms-2"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0 </b></p>
                                                                <p style="text-align: center;font-size:12px;color:white">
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
                                                        COE processing
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <h1 style="text-align: center; padding:20px 0px 20px 0px;">0
                                                            </h1>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col bg-primary"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0</b> </p>
                                                                <p style="text-align: center;font-size:12px;color:white">
                                                                    <b>Today</b>
                                                                </p>
                                                            </div>
                                                            <div class="col bg-danger ms-2"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0 </b></p>
                                                                <p style="text-align: center;font-size:12px;color:white">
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
                                                        COE Issued
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <h1 style="text-align: center; padding:20px 0px 20px 0px;">0
                                                            </h1>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col bg-primary"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0</b> </p>
                                                                <p style="text-align: center;font-size:12px;color:white">
                                                                    <b>Today</b>
                                                                </p>
                                                            </div>
                                                            <div class="col bg-danger ms-2"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0 </b></p>
                                                                <p style="text-align: center;font-size:12px;color:white">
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
                                {{-- Visa Section --}}
                                <div class="card">
                                    <div class="card-header">
                                        My Visa Application Summary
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
                                                                {{ $visaEnquiry->count() }}
                                                            </h1>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col bg-primary"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white">
                                                                    <b>{{ $visaEnqiryToday }}</b> </p>
                                                                <p style="text-align: center;font-size:12px;color:white">
                                                                    <b>Today</b>
                                                                </p>
                                                            </div>
                                                            <div class="col bg-danger ms-2"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0 </b></p>
                                                                <p style="text-align: center;font-size:12px;color:white">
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
                                                                {{ $visaApplied->count() }}
                                                            </h1>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col bg-primary"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white">
                                                                    <b></b>
                                                                </p>
                                                                <p style="text-align: center;font-size:12px;color:white">
                                                                    <b>Today</b>
                                                                </p>
                                                            </div>
                                                            <div class="col bg-danger ms-2"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0 </b></p>
                                                                <p style="text-align: center;font-size:12px;color:white">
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
                                                                {{ $visaOpened->count() }}
                                                            </h1>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col bg-primary"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0</b> </p>
                                                                <p style="text-align: center;font-size:12px;color:white">
                                                                    <b>Today</b>
                                                                </p>
                                                            </div>
                                                            <div class="col bg-danger ms-2"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0 </b></p>
                                                                <p style="text-align: center;font-size:12px;color:white">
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
                                                                {{ $visaGranted->count() }}
                                                            </h1>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col bg-primary"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0</b> </p>
                                                                <p style="text-align: center;font-size:12px;color:white">
                                                                    <b>Today</b>
                                                                </p>
                                                            </div>
                                                            <div class="col bg-danger ms-2"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0 </b></p>
                                                                <p style="text-align: center;font-size:12px;color:white">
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
                                                                {{ $visaRejected->count() }}
                                                            </h1>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col bg-primary"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0</b> </p>
                                                                <p style="text-align: center;font-size:12px;color:white">
                                                                    <b>Today</b>
                                                                </p>
                                                            </div>
                                                            <div class="col bg-danger ms-2"
                                                                style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                                <p style="text-align: center;color:white"><b>0 </b></p>
                                                                <p style="text-align: center;font-size:12px;color:white">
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
                        </div>
                        <div class="tab-pane fade" id="recent" role="tabpane" aria-labelledby="profile-tab">
                            <div class="row">
                                <div class="col">
                                    <div class="card">
                                        <div class="card-header">
                                            Recent Activity
                                        </div>
                                        <div class="card-body">
                                            <ul class="timeline">
                                                @php
                                                    $id = 0;
                                                @endphp
                                                @foreach ($recent as $recent)
                                                    <li class="timeline-item bg-white rounded ml-3 p-4 shadow">
                                                         <div class="timeline-arrow"></div>


                                                            <h2 class="h5 mb-0">{{ $recent->subject }}</h2><span
                                                            class="small text-gray"><i
                                                            class="fa fa-clock-o mr-1"></i>{{ date_format(date_create($recent->Created_at), 'd,M Y') }}</span>
                                                            <p class="text-small mt-2 font-weight-light">
                                                                {{ $recent->Description }}</p>

                                                    </li>
                                                    <?php
                                                    $id = $recent->id;
                                                    ?>
                                                @endforeach

                                            </ul><!-- End -->
                                            <div class="text-center">
                                                <button class="btn btn-success" id="loadbtn" value="{{$id}}" onclick="load($(this).val())">Load More</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="col">
                                        <div class="card">
                                            <div class="card-header">
                                                Active Clients
                                            </div>
                                            @php
                                                $clients = $lead->where('active', '=', 1);
                                                //    echo $clients;
                                            @endphp
                                            <div class="card-body">
                                                @if (empty($clients))
                                                    <div
                                                        class="d-flex align-items-center bg-light rounded pt-2 pb-2 ps-2 pe-2 ">
                                                        No Active Clients
                                                    </div>
                                                @else
                                                    <div class="table-responsive">
                                                        <table class="table table-striped table-nowrap custom-table mb-0">
                                                            <thead>
                                                                <tr>
                                                                    <th>Id</th>
                                                                    <th>Name</th>
                                                                    <th>Email</th>

                                                                </tr>
                                                            </thead>

                                                            <tbody>
                                                                @foreach ($clients as $clients)
                                                                    <tr>
                                                                        <td>{{ $clients->id }}</td>
                                                                        <td>{{ $clients->firstName . ' ' . $clients->middleName . ' ' . $clients->lastName }}
                                                                        </td>
                                                                        <td>{{ $clients->emailAddress }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>

                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="card">
                                            <div class="card-header">
                                                Visa Expiring Contacts
                                            </div>
                                            <div class="card-body">
                                                @if ($expire === '')
                                                    <div
                                                        class="d-flex align-items-center bg-light rounded pt-2 pb-2 ps-2 pe-2 ">
                                                        No Visa Expiring Contacts
                                                    </div>
                                                @else
                                                    <div class="table-responsive">
                                                        <table class="table table-striped table-nowrap custom-table mb-0">
                                                            <thead>
                                                                <tr>
                                                                    <th>Name</th>
                                                                    <th>VisaType</th>
                                                                    <th>Visa expiry Date</th>

                                                                </tr>
                                                            </thead>

                                                            <tbody>
                                                                @foreach ($expire as $expire)
                                                                    <tr>
                                                                        <td>{{ $expire->firstName . ' ' . $expire->middleName . ' ' . $expire->lastName }}
                                                                        </td>
                                                                        <td>{{ $expire->type . '(' . $expire->class . ')' }}
                                                                        </td>
                                                                        <td>{{ $expire->expiry }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>

                                                    </div>
                                                @endif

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
    <div class="modal right fade" id="add_event" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Event</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/') }}/add/event">
                                @csrf
                                <div class="row form-group">
                                    <div class="col">
                                        <label for="" class="form-label">Title <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="title" id="" class="form-control">
                                    </div>

                                </div>
                                <div class="row form-group">
                                    <div class="col">
                                        <label for="" class="form-label">Start Date & Time <span
                                                class="text-danger">*</span></label>
                                        <input type="datetime-local" name="startDate" id=""
                                            class="form-control">
                                    </div>
                                    <div class="col">
                                        <label for="" class="form-label">Number of Hours <span
                                                class="text-danger">*</span></label>
                                        <select name="hour" id="" class="form-control">
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                            <option value="9">9</option>
                                            <option value="10">10</option>
                                            <option value="11">11</option>
                                            <option value="12">12</option>
                                        </select>
                                    </div>

                                </div>
                                <div class="row form-group">
                                    <div class="col">
                                        <label for="" class="form-label">Color <span
                                                class="text-danger">*</span></label>
                                        <input type="color" name="color" id=""
                                            class="form-control form-control-color">
                                    </div>
                                    <div class="col">
                                        <label for="" class="form-label">Assign User <span
                                                class="text-danger">*</span></label>
                                        <select name="assign" id="" class="form-control">
                                            @foreach ($user as $usereventadd )
                                            @if($usereventadd->userName === session('LoggedIn'))
                                            <option value="{{$usereventadd->userName}}">Assign to self</option>
                                            @else
                                            <option value="{{$usereventadd->userName}}">{{$usereventadd->userName}}</option>
                                            @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="text-center py-3">
                                    <button type="submit" name="submit"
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
    <div class="modal right fade" id="edit_event" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Edit Event</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/') }}/update/event">
                                @csrf
                                @method('PUT')
                                <div class="row form-group">
                                    <input type="hidden" name="id" id="eventId">
                                    <div class="col">
                                        <label for="" class="form-label">Title <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="title" id="eventTitle" class="form-control">
                                    </div>

                                </div>
                                <div class="row form-group">
                                    <div class="col">
                                        <label for="" class="form-label">Start Date & Time <span
                                                class="text-danger">*</span></label>
                                        <input type="datetime-local" name="startDate" id="eventStart"
                                            class="form-control">
                                    </div>
                                    <div class="col">
                                        <label for="" class="form-label">Number of Hours <span
                                                class="text-danger">*</span></label>
                                        <select name="hour" id="eventHour" class="form-control">
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                            <option value="9">9</option>
                                            <option value="10">10</option>
                                            <option value="11">11</option>
                                            <option value="12">12</option>
                                        </select>
                                    </div>

                                </div>
                                <div class="row form-group">
                                    <div class="col">
                                        <label for="" class="form-label">Color <span
                                                class="text-danger">*</span></label>
                                        <input type="color" name="color" id="eventColor"
                                            class="form-control form-control-color">
                                    </div>
                                    <div class="col">
                                        <label for="" class="form-label">Assign User <span
                                                class="text-danger">*</span></label>
                                        <select name="assign" id="eventAssign" class="form-control">
                                            @foreach ($user as $userevent )
                                            @if($userevent->userName === session('LoggedIn'))
                                            <option value="{{$userevent->userName}}">Assign to self</option>
                                            @else
                                            <option value="{{$userevent->userName}}">{{$userevent->userName}}</option>
                                            @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="text-center py-3">
                                    <button type="submit" name="submit"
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
                    <p>{{ session('status') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" id="closeAlert" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="viewTask" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Task Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <span><button class="btn btn-danger canceltask" id="cancel_btn" value=""
                                    data-bs-toggle="modal"
                                    data-bs-target="#cancelTask">Cancel</button></span><span><button
                                    class="btn btn-primary completeTask" id="completeTask" data-bs-toggle="modal"
                                    data-bs-target="#completeTasks">Mark as complete</button></span>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item" id="taskTitle">Title</li>
                            <li class="list-group-item">Priority <span class="badge badge-primary"
                                    id="taskPriority">Low</span></li>
                            <li class="list-group-item">Assigned To <span class="badge badge-primary"
                                    id="taskAssign">jivan subedi</span></li>
                        </ul>
                        <div class="card-footer d-flex justify-content-between">
                            <span>Due</span>
                            <span id="taskDue">2077/10/3|jivan subedi</span>
                        </div>
                    </div>





                </div>
            </div>

        </div>
    </div>
    <div class="modal fade " id="completeTasks" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"aria-hidden="true">
        <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                Do you really want to complete task?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="closecom">No</button>
                <a href="" class="btn btn-primary" id="completeButton">Yes</a>
            </div>
        </div>
    </div>
</div>
<div class="modal fade " id="cancelTask" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                Do you really want to cancel task?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="closeTask">No</button>
                <a href="" class="btn btn-primary" id="cancelButton">Yes</a>
            </div>
        </div>
    </div>
</div>
    <script>
        function load(id) {
            let data = new FormData();
            data.append('_token', '{{ csrf_token() }}');
            data.append('id', id);
            let xhr = new XMLHttpRequest();
            xhr.open('POST', '/all/loadActivity', true);
            xhr.getResponseHeader('content-type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (this.status == 200) {
                    let obj = JSON.parse(this.responseText);
                    let message = "";
                    obj.forEach((e) => {
                        message += `  <li class="timeline-item bg-white rounded ml-3 p-4 shadow">
                                                            <div class="timeline-arrow"></div>
                                                            <h2 class="h5 mb-0">` + e.subject + `</h2><span class="small text-gray"><i class="fa fa-clock-o mr-1"></i></span>
                                                            <p class="text-small mt-2 font-weight-light">` + e
                            .Description + `</p>
                                                        </li>`;
                        $('#loadbtn').val(e.id);
                    });

                    $('.timeline').append(message);
                } else {
                    console.log('failed');
                }
            }
            xhr.send(data);
        }
        const data = {
            labels: [
                @foreach ($category as $category)
                    '{{ $category->title }}',
                @endforeach
            ],
            datasets: [{
                label: 'Leads By Category',
                data: [

                    {{ $data }}

                ],
                backgroundColor: [
                    'rgb(255, 99, 132)',
                    'rgb(54, 162, 235)',
                    'rgb(255, 205, 86)'
                ],
                hoverOffset: 4
            }]
        };
        const ctx = $('#leadsGraph');
        const myChart = new Chart(ctx, {
            type: 'doughnut',
            data: data,
        })
        $(document).ready(function() {
            const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            @if (session('status'))
                $('#success').modal('show');
            @endif
            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            })
            @if ($errors->has('title') ||
                $errors->has('startDate') ||
                $errors->has('hour') ||
                $errors->has('assign') ||
                $errors->has('color'))
                $('#add_event').modal('show');
            @endif
            const DateTodaybeforestart = new Date();
            DateTodaybeforestart.setDate(DateTodaybeforestart.getDate() - 4);
            const DateTodayAfterstart = new Date();
            DateTodayAfterstart.setDate(DateTodayAfterstart.getDate() + 2);
            $('#DateText').text(months[DateTodaybeforestart.getMonth()] + " " + DateTodaybeforestart.getDate() +
                "-" + months[DateTodayAfterstart.getMonth()] + " " + DateTodayAfterstart.getDate() + ", " +
                DateTodayAfterstart.getFullYear());
            let xhr = new XMLHttpRequest();
            xhr.open('GET', '/event/' + DateTodaybeforestart.getFullYear() + '-' + (DateTodaybeforestart
            .getMonth() + 1) + '-' + DateTodaybeforestart.getDate() + '/' + DateTodayAfterstart
            .getFullYear() + '-' + (DateTodayAfterstart.getMonth() + 1) + '-' + DateTodayAfterstart
            .getDate(), true);
            xhr.onload = function() {
                if (this.responseText == "") {

                    $('#eventContent').html(` <div class="d-flex bg-light justify-content-center align-items-center text-success" style="height: 20.5rem;">
                                                    No Event To Display.
                                                </div>`);
                } else {

                    $('#eventContent').html(this.responseText);
                    $('.edit-event').click(function(){

                        $.ajax({
                            type:"GET",
                            url:'/event/'+$(this).val(),
                            success:function(response){
                               $('#eventTitle').val(response.title);
                               $('#eventStart').val(response.startDate);
                               $('#eventHour').val(response.hour);
                               $('#eventColor').val(response.color);
                               $('#eventId').val(response.id);
                                $('#eventAssign').val(response.assignTo);

                            }
                        })
                    });
                }
            }
            xhr.send();

            $('#today').click(function() {

                const DateTodaybefore = new Date();
                DateTodaybefore.setDate(DateTodaybefore.getDate() - 4);
                const DateTodayAfter = new Date();
                DateTodayAfter.setDate(DateTodayAfter.getDate() + 2);
                $('#DateText').text(months[DateTodaybefore.getMonth()] + " " + DateTodaybefore.getDate() +
                    "-" + months[DateTodayAfter.getMonth()] + " " + DateTodayAfter.getDate() + ", " +
                    DateTodayAfter.getFullYear());
                let ajax = new XMLHttpRequest();
                ajax.open('GET', '/event/' + DateTodaybefore.getFullYear() + '-' + (DateTodaybefore
                        .getMonth() + 1) + '-' + DateTodaybefore.getDate() + '/' + DateTodayAfter
                    .getFullYear() + '-' + (DateTodayAfter.getMonth() + 1) + '-' + DateTodayAfter
                    .getDate(), true);
                ajax.onload = function() {

                    if (this.responseText == "") {

                        $('#eventContent').html(` <div class="d-flex bg-light justify-content-center align-items-center text-success" style="height: 20.5rem;">
    No Event To Display.
</div>`);
                    } else {

                        $('#eventContent').html(this.responseText);
                        $.ajax({
                            type:"GET",
                            url:'/event/'+$(this).val(),
                            success:function(response){
                               $('#eventTitle').val(response.title);
                               $('#eventStart').val(response.startDate);
                               $('#eventHour').val(response.hour);
                               $('#eventColor').val(response.color);
                               $('#eventId').val(response.id);
                                $('#eventAssign').val(response.assignTo);

                            }
                        // })
                    });
                    }
                }
                ajax.send();

            });
            $('#btn-add').click(function() {
                let exsistDate = $('#DateText').text();
                const myarray = exsistDate.split('-');
                const Month = myarray[1].split(" ");
                const Day = Month[1].split(",");
                const addDate = new Date(Month[0] + " " + Day[0] + " " + Month[2]);
                addDate.setDate(addDate.getDate() + 1);
                let firstDate = addDate.getFullYear() + "-" + (addDate.getMonth() + 1) + "-" + addDate
                    .getDate();
                let start = months[addDate.getMonth()] + " " + addDate.getDate();
                addDate.setDate(addDate.getDate() + 6);
                let lastDate = addDate.getFullYear() + "-" + (addDate.getMonth() + 1) + "-" + addDate
                    .getDate();
                const end = months[addDate.getMonth()] + " " + addDate.getDate() + ", " + addDate
                    .getFullYear();
                $('#DateText').text(start + "-" + end);
                let ajax = new XMLHttpRequest();
                ajax.open('GET', '/event/' + firstDate + '/' + lastDate, true);
                ajax.onload = function() {

                    if (this.responseText == "") {

                        $('#eventContent').html(` <div class="d-flex bg-light justify-content-center align-items-center text-success" style="height: 20.5rem;">
    No Event To Display.
</div>`);
                    } else {

                        $('#eventContent').html(this.responseText);
                        $.ajax({
                            type:"GET",
                            url:'/event/'+$(this).val(),
                            success:function(response){
                               $('#eventTitle').val(response.title);
                               $('#eventStart').val(response.startDate);
                               $('#eventHour').val(response.hour);
                               $('#eventColor').val(response.color);
                               $('#eventId').val(response.id);
                                $('#eventAssign').val(response.assignTo);

                            }
                        // })
                    });
                    }
                }
                ajax.send();




            })
            $('#btn-remove').click(function() {
                let exsistDate = $('#DateText').text();
                const myarray = exsistDate.split('-');
                const Month = myarray[0].split(" ");
                const Day = myarray[1].split(",");
                const test = myarray[1].split(" ");
                let start = "";
                let end = "";
                let firstDate = "";
                let lastDate = ""
                if (Month[0] == "Dec" && test[0] == "Jan") {
                    const addDate = new Date(Month[0] + " " + Month[1] + " " + (Day[1] - 1));
                    addDate.setDate(addDate.getDate() - 1);
                    lastDate = addDate.getFullYear() + "-" + (addDate.getMonth() + 1) + "-" + addDate
                        .getDate();
                    end = months[addDate.getMonth()] + " " + addDate.getDate() + ", " + addDate
                    .getFullYear();
                    addDate.setDate(addDate.getDate() - 6);

                    firstDate = addDate.getFullYear() + "-" + (addDate.getMonth() + 1) + "-" + addDate
                        .getDate();
                    start = months[addDate.getMonth()] + " " + addDate.getDate();

                } else {
                    const addDate = new Date(Month[0] + " " + Month[1] + " " + Day[1]);
                    addDate.setDate(addDate.getDate() - 1);
                    lastDate = addDate.getFullYear() + "-" + (addDate.getMonth() + 1) + "-" + addDate
                        .getDate();
                    end = months[addDate.getMonth()] + " " + addDate.getDate() + ", " + addDate
                    .getFullYear();
                    addDate.setDate(addDate.getDate() - 6);
                    firstDate = addDate.getFullYear() + "-" + (addDate.getMonth() + 1) + "-" + addDate
                        .getDate();
                    start = months[addDate.getMonth()] + " " + addDate.getDate();
                }
                $('#DateText').text(start + "-" + end)

                let ajax = new XMLHttpRequest();
                ajax.open('GET', '/event/' + firstDate + '/' + lastDate, true);
                ajax.onload = function() {

                    if (this.responseText == "") {

                        $('#eventContent').html(` <div class="d-flex bg-light justify-content-center align-items-center text-success" style="height: 20.5rem;">
    No Event To Display.
</div>`);
                    } else {

                        $('#eventContent').html(this.responseText);
                        $.ajax({
                            type:"GET",
                            url:'/event/'+$(this).val(),
                            success:function(response){
                               $('#eventTitle').val(response.title);
                               $('#eventStart').val(response.startDate);
                               $('#eventHour').val(response.hour);
                               $('#eventColor').val(response.color);
                               $('#eventId').val(response.id);
                                $('#eventAssign').val(response.assignTo);

                            }
                        // })
                    });
                    }
                }
                ajax.send();


            })
            $('.viewtask').click(function() {
                            const TaskId = $(this).val();
                            $.ajax({
                                type: 'GET',
                                url: "/viewTask/" + TaskId,
                                success: function(responseview) {
                                    console.log(responseview)
                                    let responseviewPriority = "";
                                    let responseviewClass = "";
                                    if (responseview.task.Priority == 1) {
                                        responseviewPriority = "Low"
                                        responseviewClass = "badge-primary";
                                    } else if (responseview.task.Priority ==
                                        2) {
                                        responseviewPriority = "Medium";
                                        responseviewClass = "badge-warning";
                                    } else if (responseview.task.Priority ==
                                        3) {
                                        responseviewPriority = "High";
                                        responseviewClass = "badge-danger";
                                    }

                                    $('#taskTitle').text(responseview.task
                                        .title);
                                    $('#taskPriority').text(
                                        responseviewPriority);
                                    $('#taskPriority').addClass(
                                        responseviewClass);

                                    $('#taskAssign').text(responseview.task
                                        .user);
                                    $('#taskDue').text(responseview.task
                                        .Duedate + '|' + responseview
                                        .task.branch);
                                    if (responseview.task.status == 2) {
                                        $('#cancel_btn').val("");
                                        $('#cancel_btn').text("Cancelled");
                                        $('#cancel_btn').prop('disabled',true);
                                        $('#completeTask').val("");
                                        $('#completeTask').hide();
                                    } else if (responseview.task.status ==
                                        1) {
                                        $('#cancel_btn').val("");
                                        $('#cancel_btn').hide();
                                        $('#completeTask').val("");
                                        $('#completeTask').prop("disabled",true);
                                        $('#completeTask').text(
                                        "completed");
                                    } else {
                                        $('#cancel_btn').show();
                                        $('#completeTask').show();
                                        $('#completeTask').prop("disabled",false);
                                        $('#cancel_btn').prop("disabled",false);
                                        $('#completeTask').text(
                                        "Mark as complete");
                                        $('#cancel_btn').text("cancel");
                                        $('#cancel_btn').val(responseview
                                            .task.id);
                                        $('#completeTask').val(responseview
                                            .task.id);
                                    }
                                }
                            })
                        });
                        $('.canceltask').click(function() {

const TaskId = $(this).val();
$("#cancelButton").attr("href", "/cancelTask/" + TaskId);

})
$('.completeTask').click(function() {

const TaskId = $(this).val();
$("#completeButton").attr("href", "/completeTask/" + TaskId);

});
$('#filter').click(function(){
$.ajax({
    type:"GET",
    url:"/filtertask/"+$('#sort').val()+"/"+$('#priority').val()+"/"+$('#assign').val()+"/3",
    success:function(response){
        console.log(response);
        let main = "";
        response.task.forEach(element=>{
            let priority = "";
            if(element.Priority == 1){
                priority = '<p class="badge badge-primary ">Low</p>';
            }else if(element.Priority == 2){
                priority = '<p class="badge badge-warning ">Medium</p>';

            }else if(element.Priority == 3){
                priority = '<p class="badge badge-High ">High</p>';
            }
            main += `<div class="d-flex align-items-center bg-light mt-1" style="height: 100%;">
                                                    <div class=" d-flex align-items-center ms-1" >
                                                        <p class="badge badge-danger">${element.Duedate}</p>
                                                    </div>
                                                    <div class="d-flex align-items-center ms-1">
                                                        ${priority}
                                                    </div>
                                                    <button class="ms-1 viewtask task-title"   data-bs-toggle="modal" data-bs-target="#viewTask" value="${element.id}">
                                                       ${element.title}
                                                    </button>
                                                </div>`;
        });
        if(main == ""){
            $('#taskcontent').html(` <div class="d-flex bg-light justify-content-center align-items-center text-success" style="height: 20rem;">
                                                    No Task To Display.
                                                </div>`);
        }else{
            $('#taskcontent').html(main);
        }
        $('.viewtask').click(function() {
                            const TaskId = $(this).val();
                            $.ajax({
                                type: 'GET',
                                url: "/viewTask/" + TaskId,
                                success: function(responseview) {
                                    console.log(responseview)
                                    let responseviewPriority = "";
                                    let responseviewClass = "";
                                    if (responseview.task.Priority == 1) {
                                        responseviewPriority = "Low"
                                        responseviewClass = "badge-primary";
                                    } else if (responseview.task.Priority ==
                                        2) {
                                        responseviewPriority = "Medium";
                                        responseviewClass = "badge-warning";
                                    } else if (responseview.task.Priority ==
                                        3) {
                                        responseviewPriority = "High";
                                        responseviewClass = "badge-danger";
                                    }

                                    $('#taskTitle').text(responseview.task
                                        .title);
                                    $('#taskPriority').text(
                                        responseviewPriority);
                                    $('#taskPriority').addClass(
                                        responseviewClass);

                                    $('#taskAssign').text(responseview.task
                                        .user);
                                    $('#taskDue').text(responseview.task
                                        .Duedate + '|' + responseview
                                        .task.branch);
                                    if (responseview.task.status == 2) {
                                        $('#cancel_btn').val("");
                                        $('#cancel_btn').text("Cancelled");
                                        $('#cancel_btn').prop('disabled',true);
                                        $('#completeTask').val("");
                                        $('#completeTask').hide();
                                    } else if (responseview.task.status ==
                                        1) {
                                        $('#cancel_btn').val("");
                                        $('#cancel_btn').hide();
                                        $('#completeTask').val("");
                                        $('#completeTask').prop("disabled",true);
                                        $('#completeTask').text(
                                        "completed");
                                    } else {
                                        $('#cancel_btn').show();
                                        $('#completeTask').show();
                                        $('#completeTask').prop("disabled",false);
                                        $('#cancel_btn').prop("disabled",false);
                                        $('#completeTask').text(
                                        "Mark as complete");
                                        $('#cancel_btn').text("cancel");
                                        $('#cancel_btn').val(responseview
                                            .task.id);
                                        $('#completeTask').val(responseview
                                            .task.id);
                                    }
                                }
                            })
                        });
                        $('.canceltask').click(function() {

const TaskId = $(this).val();
$("#cancelButton").attr("href", "/cancelTask/" + TaskId);

})
$('.completeTask').click(function() {

const TaskId = $(this).val();
$("#completeButton").attr("href", "/completeTask/" + TaskId);

});
    }
})
});


        });
    </script>
@endsection
