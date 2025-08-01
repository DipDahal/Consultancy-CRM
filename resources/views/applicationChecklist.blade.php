@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span> Application
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Application</li>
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
                                    class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded" data-bs-toggle="modal" data-bs-target="#addchecklist">Add Checklist</button>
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
                                            <th>Id</th>
                                            <th>Application Category</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($checklist as $checklist)
                                            <tr>

                                                <td>{{"ATI". sprintf("%04d",$checklist->id)  }}</td>
                                                <td>{{ $checklist->type }}</td>

                                                <td class="text-center">
                                                    <div class="dropdown dropdown-action">
                                                        <a href="" class="action-icon dropdown-toggle"
                                                            data-bs-toggle="dropdown" aria-expanded="false"><i
                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                        <div class="dropdown-menu dropdown-menu-right">


                                                            <button type="button" value="{{ $checklist->id }}"
                                                                class="dropdown-item edit-checklist" id=""
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editchecklist">Edit</button>

                                                            <button type="button" value="{{ $checklist->id }}"
                                                                class="dropdown-item delete-checklist" data-bs-toggle="modal"
                                                                data-bs-target="#deletechecklist">Delete</button>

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
    <div class="modal right fade" id="addchecklist" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add checklist</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/') }}/checklist">
                                @csrf
                                <h4>checklist Details</h4>
                                <div class="form-group row">
                                    <div class="col">
                                        <label class="col-form-label"> Type</label>
                                        <input class="form-control" type="text" name="type" placeholder="Type">
                                        <span class="text-danger">
                                            @error('type')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label class="col-form-label">Checklist</label>
                                        <input class="form-control checklistitem"  name="checklist[]"type="text"  placeholder="checklist">
                                        <div class="col AddInput"  >

                                        </div>
                                        <button type="button" class="btn btn-primary mt-2 inputAddBtn" >Add</button>

                                    </div>
                                </div>
                                {{-- <input type="hidden" name="checklistlength" id="checklistLength"> --}}
                                <div class="text-center py-3">
                                    <button type="submit" name="submit" id="submitAdd"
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
    <div class="modal right fade" id="editchecklist" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">edit checklist</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/') }}/editchecklist">
                                @csrf
                                <h4>checklist Details</h4>
                                <div class="form-group row">
                                    <input type="hidden" name="id" id="editId">
                                    <div class="col">
                                        <label class="col-form-label"> Type</label>
                                        <input class="form-control" type="text" name="type" placeholder="Type" id="type">
                                        <span class="text-danger">
                                            @error('type')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label class="col-form-label">Checklist</label>
                                        <input class="form-control checklistitem"  name="checklist[]"type="text"  placeholder="checklist">
                                        <div class="col AddInput">

                                        </div>
                                        <button type="button" class="btn btn-primary mt-2 inputAddBtn" >Add</button>

                                    </div>
                                </div>
                                <div class="text-center py-3">
                                    <button type="submit" name="submit" id="submitAdd"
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
    <div class="modal fade " id="deletechecklist" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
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

    <script>
        $(document).ready(function() {
            @if (session('status'))
                $('#success').modal('show');
            @endif
            $('.inputAddBtn').click(function(){

                let innerHtml = `<div class="row mt-2 checklist" >
                                                <div class="col" style="width: 90%">
                                                    <input type="text" class="form-control checklistitem" name="checklist[]" placeholder="Checklist">
                                                </div>
                                                <div  style="width: 10%">

                                                    <button type="button" class="btn btn-danger  remove" style="font-size:30; ">x</button>
                                                </div>
                                            </div>`;
                $('.AddInput').append(innerHtml);
                $('.remove').click(function(){
                $($('.checklist')[$(this).index()].remove());
                });
            })


            $('.delete-checklist').click(function() {

                const checklistId = $(this).val();

                $("#deletebutton").attr("href", "/checklistDelete/" + checklistId);

            })
            $('.edit-checklist').click(function() {
                const checklistId = $(this).val();

                $.ajax({
                    type: 'GET',
                    url: "/editchecklist/" + checklistId,
                    success: function(response) {
                        console.log(response);
                        // $('#name').val(response.category.title);
                        $('#editId').val(response.checklist.id);
                        $('#type').val(response.checklist.type);
                       const checklistResponse = response.checklist.checklist.split(",");
                       if(checklistResponse.length == 1){
                        $('.AddInput').html(" ");
                        $('.checklistitem').val(checklistResponse[0]);
                       }else{
                        for(let i =0; i< checklistResponse.length; i++){
                            console.log(checklistResponse[i]);
                            if(i == 0){
                                $('.checklistitem').val(checklistResponse[i]);
                            }else{
                                let innerHtml = `<div class="row mt-2 checklist" >
                                                <div class="col" style="width: 90%">
                                                    <input type="text" class="form-control checklistitem" name="checklist[]" placeholder="Checklist" value='`+checklistResponse[i]+`'>
                                                </div>
                                                <div  style="width: 10%">

                                                    <button type="button" class="btn btn-danger  remove" style="font-size:30; ">x</button>
                                                </div>
                                            </div>`;
                                $('.AddInput').append(innerHtml);
                                $('.remove').click(function(){
                $($('.checklist')[$(this).index()].remove());
                });

                            }
                        }

                       }

                    }

                })
            })

            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            })
            $('#closeDelete').click(function() {
                $('#deleteBranch').modal('hide');
            })
        })
    </script>
@endsection
