@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-check-square'></i>
                        </span> Tasks
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Task</li>
                    </ul>
                </div>
            </div>
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0 position-relative">
                        Filter Options <span class="position-absolute top-0 end-0"><button id="filterbtn"
                                class="btn btn-primary">Filter</button></span>
                    </h3>
                </div>
                <div class="form-group row">
                    <div class="col-lg">
                        <label class="col-form-label"> Status </label>
                        <select class="form-control" id="status">
                            <option value="3">All</option>

                            <option value="0">Pending</option>
                            <option value="1">Complete</option>
                            <option value="2">Cancelled</option>

                        </select>
                    </div>
                    <div class="col-lg">
                        <label class="col-form-label"> Sort By<span class="text-danger"></span></label>
                        <select class="form-control" id='sort'>
                            <option value="1">Assigned Date</option>
                            <option value="2">Due Date</option>


                        </select>
                    </div>
                    <div class="col-lg">
                        <label class="col-form-label"> Choose Priority<span class="text-danger"></span></label>
                        <select class="form-control" id="priority-sort">
                            <option value="1">Low </option>
                            <option value="2">Medium</option>
                            <option value="3">High</option>


                        </select>
                    </div>
                    <div class="col-lg">
                        <label class="col-form-label"> Assigned To<span class="text-danger"></span></label>
                        <select class="form-control" id="assign">
                            <option value="not">Not Assigned</option>
                            @foreach ($user as $users)
                                <option value="{{ $users->userName }}">
                                    {{ $users->userName }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>

            <div class="page-header pt-3 mb-0 ">
                <div class="row">

                    <div class="col text-end">
                        <ul class="list-inline-item ps-0">
                            <li class="list-inline-item">
                                <button
                                    class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                    id="add-task" data-bs-toggle="modal" data-bs-target="#add_task">New
                                    task</button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-0">
                        <div class="card-body">
                            <div class="table-responsive" id="table_task">
                                @if ($task->count() > 0)
                                <table class="table table-striped table-nowrap custom-table mb-0" >
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Priority</th>
                                            <th>Due Date</th>
                                            <th>Assigned To</th>

                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($task as $task )
                                        <tr>
                                            <td>{{$task->title}}</td>
                                            <td>
                                                @if($task->Priority === 1)
                                                <p class="badge badge-primary">Low</p>
                                                @elseif($task->Priority === 2)
                                                <p class="badge badge-warning">Medium</p>
                                                @elseif($task->Priority === 3)
                                                <p class="badge badge-danger">High</p>
                                                @endif
                                            </td>
                                            <td>{{$task->Duedate}}</td>
                                            <td>{{$task->user}}</td>
                                            <td class="text-center">
                                                <div class="dropdown dropdown-action">
                                                    <a href="" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bx bx-dots-vertical-rounded">
                                                        </i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-right">
                                                        <button class="dropdown-item viewtask"  data-bs-toggle="modal" data-bs-target="#viewTask" value="{{$task->id}}">View</button>
                                                        <button class="dropdown-item editTask" data-bs-toggle="modal" data-bs-target="#edit_task" value="{{$task->id}}">Edit</button>
                                                        @if ($task->status === 0)

                                                        <button class="dropdown-item canceltask" value="{{$task->id}}" data-bs-toggle="modal" data-bs-target="#cancelTask">Cancel</button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                                @else
                                <div class="card-body">
                                    <div class="bg-warning pt-4 pb-4 ps-4 pe-4 rounded">
                                        <h5 class="text-white"><b>No Filtered Records!</b></h5>
                                        <p class="text-white">You can search for the Task by providing the details in the
                                            form.</p>
                                    </div>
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
    <div class="modal right fade" id="edit_task" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Edit Tasks</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/') }}/task/edit">
                                @method('PUT')
                                @csrf
                                <input type="hidden" name="id" id="id">
                                <h4>Task Details</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Task Title </label>
                                        <input class="form-control" type="text" name="Title" id="Title"
                                            placeholder="Task Title" value="{{ old('Title') }}">
                                        <span class="text-danger">
                                            @error('Title')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Priority</label>
                                        <select class="form-control" name="priority" id="priority"
                                            value="{{ old('priority') }}">
                                            <option value="1">Low</option>
                                            <option value="2">Medium</option>
                                            <option value="3">High</option>
                                        </select>
                                        <span class="text-danger">
                                            @error('priority')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col-sm-6">
                                        <label class="col-form-label">Due Date </label>
                                        <div class="cal-icon"><input class="form-control" type="date" id="duedate"
                                                name="duedate" value="{{ old('duedate') }}"></div>
                                        <span class="text-danger">
                                            @error('duedate')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                </div>

                                <h4>Assign</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Assign User </label><br>
                                        <select class="form-control" multiple name="user[]" id="userEdit"
                                            value="{{ old('user') }}" style="width:100%">
                                            @foreach ($user as $usertype)
                                                <option value="{{ $usertype->usertypeName }}">
                                                    {{ $usertype->userName }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">
                                            @error('user')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Assign Branch </label>
                                        <select class="form-control" name="branch" id="branch"
                                            value="{{ old('branch') }}">
                                            <option value="">select Branch</option>
                                            @foreach ($branch as $branchassign)
                                                <option value="{{ $branchassign->name }}">{{ $branchassign->name }}</option>
                                            @endforeach


                                        </select>
                                        <span class="text-danger">
                                            @error('branch')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                </div>
                                <h4>Description Information</h4>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label class="col-form-label">Description </label>
                                        <textarea class="form-control" rows="3" id="description" name="description" placeholder="Description"
                                            style="resize: none;" name="description" value="{{ old('description') }}"></textarea>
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
    <div class="modal right fade" id="add_task" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Tasks</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/') }}/task">
                                @csrf
                                <h4>Task Details</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Task Title </label>
                                        <input class="form-control" type="text" name="Title"
                                            placeholder="Task Title" value="{{ old('Title') }}">
                                        <span class="text-danger">
                                            @error('Title')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Priority</label>
                                        <select class="form-control" name="priority"
                                            value="{{ old('priority') }}">
                                            <option value="1">Low</option>
                                            <option value="2">Medium</option>
                                            <option value="3">High</option>
                                        </select>
                                        <span class="text-danger">
                                            @error('priority')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col-sm-6">
                                        <label class="col-form-label">Due Date </label>
                                        <div class="cal-icon"><input class="form-control" type="date"
                                                name="duedate" value="{{ old('duedate') }}"></div>
                                        <span class="text-danger">
                                            @error('duedate')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Tagged Client</label><br>
                                        <select name="client" id="clientAdd" class="form-control" style="width:100%;">
                                            <option value="">Select Client</option>
                                            @foreach ($client as $client )
                                                <option value="{{$client->id}}">{{$client->firstName ." ".$client->middleName." ".$client->lastName."(".$client->phoneNumber.")"}}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">
                                            @error('client')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>

                                <h4>Assign</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Assign User </label><br>
                                        <select class="form-control" multiple name="user[]" id="user"
                                            value="{{ json_encode(old('user'))}}" style="width: 100%;">

                                            @foreach ($user as $user)
                                                <option value="{{ $user->userName }}">
                                                    {{ $user->userName }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">
                                            @error('user')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Assign Branch </label>
                                        <select class="form-control" name="branch"
                                            value="{{ old('branch') }}">
                                            <option value="">select Branch</option>
                                            <option value="Head Office">Head Office</option>
                                            @foreach ($branch as $branch)
                                                <option value="{{ $branch->name }}">{{ $branch->name }}</option>
                                            @endforeach


                                        </select>
                                        <span class="text-danger">
                                            @error('branch')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                </div>
                                <h4>Description Information</h4>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label class="col-form-label">Description </label>
                                        <textarea class="form-control" rows="3"  name="description" placeholder="Description"
                                            style="resize: none;"  name="description" value="{{ old('description') }}"></textarea>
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
                    <p>{{ session('status') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" id="closeAlert" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade " id="completeTasks" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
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
    </div>
    </div>
    <script>
        $(document).ready(function() {
            @if (session('status'))
                $('#success').modal('show');
            @endif
            $('#clientAdd').select2({
        dropdownParent: $('#add_task'),
        minimumInputLength: 3,
        });
            $('#clientEdit').select2({
        dropdownParent: $('#add_task'),
        minimumInputLength: 3,
        });

            $('#filterbtn').click(function() {
                const sortby = $('#sort').val();
                const priority = $('#priority-sort').val();
                const assignto = $('#assign').val();
                const status = $('#status').val();
                $.ajax({
                    type: 'GET',
                    url: "/filtertask/" + sortby + "/" + priority + "/" + assignto + '/' + status,
                    success: function(response) {

                        const TaskResponse = response.task;

                        let top = `<table class="table table-striped table-nowrap custom-table mb-0 customDatatable" >
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Priority</th>
                                            <th>Due Date</th>
                                            <th>Assigned To</th>

                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>`;
                        let Bottom = `</tbody></table>`;
                        var responsemap = "";
                        TaskResponse.map((task) => {
                            let responsepriority = "";
                            if (task.Priority == 1) {
                                responsepriority =
                                    '<p class="badge badge-primary">Low</p>';
                            } else if (task.Priority == 2) {
                                responsepriority =
                                    '<p class="badge badge-warning">Medium</p>';
                            } else if (task.Priority == 3) {
                                responsepriority =
                                    '<p class="badge badge-danger">High</p>';
                            }

                            let responsecancel = "";
                            if (task.status == 0) {
                                responsecancel =
                                    '<button class="dropdown-item canceltask" value="' +
                                    task.id +
                                    '" data-bs-toggle="modal" data-bs-target="#cancelTask">Cancel</button>';
                            }
                            responsemap = responsemap + '<tr> <td>' + task.title +
                                '</td><td>' + responsepriority + ' </td> <td>' + task
                                .Duedate + '</td><td>' + task.user +
                                '</td> <td class="text-center"> <div class="dropdown dropdown-action"> <a href="" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="bx bx-dots-vertical-rounded"></i></a><div class="dropdown-menu dropdown-menu-right"><button class="dropdown-item viewtask" value="' +
                                task.id +
                                '" data-bs-toggle="modal" data-bs-target="#viewTask">View</button> <button class="dropdown-item editTask" value="' +
                                task.id +
                                '" data-bs-toggle="modal" data-bs-target="#edit_task">Edit</button>' +
                                responsecancel + '</div> </div></td></tr>';



                        });

                        if (responsemap == "") {
                            $('#table_task').html(`<div class="card-body">
                                    <div class="bg-warning pt-4 pb-4 ps-4 pe-4 rounded">
                                        <h5 class="text-white"><b>No Filtered Records!</b></h5>
                                        <p class="text-white">You can search for the Task by providing the details in the
                                            form.</p>
                                    </div>
                                </div>`);
                        } else {

                            $('#table_task').html(top + responsemap + Bottom);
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
                        $('.editTask').click(function() {
                            $.ajax({
                                type: 'GET',
                                url: "/viewTask/" + $(this).val(),
                                success: function(response) {
                                    $('#id').val(response.task.id);
                                    $('#Title').val(response.task.title);
                                    $('#priority').val(response.task.Priority);
                                    $('#duedate').val(response.task.Duedate);
                                    $('#branch').val(response.task.branch);
                                    $('#description').val(response.task.description);
                                    let user = response.task.user.split(',');
                                    $('#userEdit').val(user);

                                }
                            });
                        });
                        $('.canceltask').click(function() {

                            const TaskId = $(this).val();
                            $("#cancelButton").attr("href", "/cancelTask/" + TaskId);

                        })
                    }

                });
            });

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
                        $('.editTask').click(function() {
                            $.ajax({
                                type: 'GET',
                                url: "/viewTask/" + $(this).val(),
                                success: function(response) {
                                    $('#id').val(response.task.id);
                                    $('#Title').val(response.task.title);
                                    $('#priority').val(response.task.Priority);
                                    $('#duedate').val(response.task.Duedate);
                                    $('#branch').val(response.task.branch);
                                    $('#description').val(response.task.description);
                                    let user = response.task.user.split(',');
                                    $('#userEdit').val(user);

                                }
                            });
                        });
                        $('.canceltask').click(function() {

                            const TaskId = $(this).val();
                            $("#cancelButton").attr("href", "/cancelTask/" + TaskId);

                        })

            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            });
            $('#user').select2({
                dropdownParent:$('#add_task')
            });
            $('#userEdit').select2({
                dropdownParent:$('#edit_task')
            });

            // var multipleCancelButton = new Choices('#user', {
            //     removeItemButton: true,
            //     maxItemCount: 5,
            //     searchResultLimit: 5,
            //     renderChoiceLimit: 5
            // });
            // var multipleCancelButtonEdit = new Choices('#userEdit', {
            //     removeItemButton: true,
            //     maxItemCount: 5,
            //     searchResultLimit: 5,
            //     renderChoiceLimit: 5
            // });
            $('#closeTask').click(function() {
                $('#cancelTask').modal('hide');
            })
            $('#closecom').click(function() {
                $('#completeTasks').modal('hide');
            })
            $('.canceltask').click(function() {

                const TaskId = $(this).val();
                $("#cancelButton").attr("href", "/cancelTask/" + TaskId);

            })
            $('.completeTask').click(function() {

                const TaskId = $(this).val();
                $("#completeButton").attr("href", "/completeTask/" + TaskId);

            });
            // $('')


        });
    </script>
@endsection
