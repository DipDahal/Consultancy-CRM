@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span> Category
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Category</li>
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
                                    id="add-task" data-bs-toggle="modal" data-bs-target="#addCategory">Add Category</button>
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
                                            <th>Category Name</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($categories as $category)
                                            <tr>

                                                <td>{{ $category->id }}</td>
                                                <td>{{ $category->title }}</td>

                                                <td class="text-center">
                                                    <div class="dropdown dropdown-action">
                                                        <a href="" class="action-icon dropdown-toggle"
                                                            data-bs-toggle="dropdown" aria-expanded="false"><i
                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                        <div class="dropdown-menu dropdown-menu-right">


                                                            <button type="button" value="{{ $category->id }}"
                                                                class="dropdown-item edit-category" id=""
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editCategory">Edit</button>

                                                            <button type="button" value="{{ $category->id }}"
                                                                class="dropdown-item delete-Category" data-bs-toggle="modal"
                                                                data-bs-target="#deleteCategory">Delete</button>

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
    <div class="modal right fade" id="addCategory" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Category</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/') }}/category">
                                @csrf
                                <h4>Category Details</h4>
                                <div class="form-group row">
                                    <div class="col">
                                        <label class="col-form-label"> Category Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="name" placeholder="Category Name" required>
                                        <span class="text-danger">
                                            @error('name')
                                                {{ $message }}
                                            @enderror
                                        </span>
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
    <div class="modal right fade" id="editCategory" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Edit Category</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/') }}/editcategory">
                                @csrf
                                <h4>Category Details</h4>
                                <div class="form-group row">
                                    <div class="col">
                                        <label class="col-form-label"> Category Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="name" id="name" placeholder="Category Name" >
                                        <span class="text-danger">
                                            @error('name')
                                                {{ $message }}
                                            @enderror
                                        </span>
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
    <div class="modal fade " id="deleteCategory" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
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
            $('.delete-Category').click(function() {

                const categoryId = $(this).val();

                $("#deletebutton").attr("href", "/categoryDelete/" + categoryId);

            })
            $('.edit-category').click(function() {
                const categoryId = $(this).val();

                $.ajax({
                    type: 'GET',
                    url: "/editCategory/" + categoryId,
                    success: function(response) {
                        $('#name').val(response.category.title);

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
