@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span> Email Templates
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Email Templates</li>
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
                                    data-bs-toggle="modal" data-bs-target="#addTemplate">Add
                                    Template</button>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-0">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped custom-table mb-0 customDatatable">
                                        <thead>
                                            <tr>

                                                <th>Id</th>
                                                <th>Subject </th>
                                                <th>Message</th>
                                                <th class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($email as $email)
                                                <tr>
                                                    <td>{{ $email->id }}</td>
                                                    <td>{{ $email->subject }}</td>
                                                    <td>{{ $email->Message }}</td>
                                                    <td class="text-center">
                                                        <div class="dropdown dropdown-action">
                                                            <a href="" class="action-icon dropdown-toggle"
                                                                data-bs-toggle="dropdown" aria-expanded="false"><i
                                                                    class='bx bx-dots-vertical-rounded'></i></a>
                                                            <div class="dropdown-menu dropdown-menu-right">


                                                                <button type="button" value="{{ $email->id }}"
                                                                    class="dropdown-item edit-email" id=""
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#editTemplate">Edit</button>

                                                                <button type="button" value="{{ $email->id }}"
                                                                    class="dropdown-item delete-email"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#deleteEmail">Delete</button>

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
    </div>
    <div class="modal right fade" id="addTemplate" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Template</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="/email/templates">
                                @csrf
                                <h4> Template Details</h4>
                                <div class="form-group">

                                    <label class="col-form-label">Subject<span class="text-danger">*</span></label>
                                    <input class="form-control" type="text" name="subject" placeholder="Subject"
                                        required>
                                    <span class="text-danger">
                                        @error('name')
                                            {{ $message }}
                                        @enderror
                                    </span>

                                </div>
                                <div class="form-group">

                                    <label class="col-form-label">Dear [FirstName], </label>
                                    <textarea class="form-control" id="Description" name="Message" placeholder="Message"></textarea>
                                    <script>
                                        CKEDITOR.replace('Description');
                                    </script>
                                    @error('description')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror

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
    <div class="modal right fade" id="editTemplate" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Edit Template</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="/email/templates/edit">
                                @method('PUT')
                                @csrf
                                <h4> Template Details</h4>
                                <div class="form-group">
                                    <input type="hidden" id="id" name="id">
                                    <label class="col-form-label">Subject<span class="text-danger">*</span></label>
                                    <input class="form-control" type="text" name="subject" id="subject" placeholder="Subject"
                                        required>
                                    <span class="text-danger">
                                        @error('name')
                                            {{ $message }}
                                        @enderror
                                    </span>

                                </div>
                                <div class="form-group">

                                    <label class="col-form-label">Dear [FirstName], </label>
                                    <textarea class="form-control" id="Message" name="Message" placeholder="Message"></textarea>

                                    @error('description')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror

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
    <div class="modal fade " id="deleteEmail" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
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
    <script>
        $(document).ready(function(){

            @if(session('status'))
            $('#success').modal('show');
            @endif
        $('.delete-email').click(function() {

            $("#deletebutton").attr("href", "/email/templates/delete/"+$(this).val());
        });
        $('.edit-email').click(function(){

            $.ajax({
                type:'GET',
                url:'/email/editTemplate/'+$(this).val(),
                success: function(response){
                    var instance = CKEDITOR.instances[Message];
                    if (instance) { delete CKEDITOR.instances[Message]; instance=null; }
                    CKEDITOR.replace('Message')
                    $('#subject').val(response.email.subject);
                    $('#Message').val(response.email.Message);
                    $('#id').val(response.email.id);
                }
            });
        });
        $('#closeAlert').click(function() {
            $('#success').modal('hide');
        })
        $('#closeDelete').click(function() {
            $('#deleteBranch').modal('hide');
        })
    });
    </script>
@endsection
