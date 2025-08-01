@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span>Bank Details
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a>Settings</a></li>
                        <li class="breadcrumb-item active">Bank</li>
                    </ul>
                </div>
            </div>

            <div class="page-header pt-3 mb-0 ">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">


                                <ul class="nav nav-tabs nav-tabs-solid ">
                                    <li class="nav-item"><a class="nav-link active" href="#general"
                                            data-bs-toggle="tab">General Bank Details</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#collage" data-bs-toggle="tab">Collage
                                            Bank Details</a>
                                    </li>

                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane show active" id="general">
                                        <div class="alert alert-info" role="alert">
                                            This is General Bank Details. This will display entered Bank Details in all the
                                            invoices. If you have separate Bank Details for College Invoices please click on
                                            College Bank Details Tab.
                                        </div>
                                        <form action="" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="type" value="0">

                                            <div class="form-group">
                                                <label for="" class="form-label">Bank Name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="name" id="name" class="form-control">
                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Account Holder Name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="accountName" id="accname"
                                                    class="form-control">
                                                @error('accountName')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Account Number<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="accountNumber" id="number"
                                                    class="form-control">
                                                @error('accountNumber')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">BSB</label>
                                                <input type="text" name="BSB" id="bsb" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Description </label>
                                                <textarea name="description" id="description" class="form-control" cols="30" rows="10"></textarea>
                                            </div>
                                            <div class="d-flex justify-content-end">
                                                <button type="submit" class="btn btn-primary">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="tab-pane" id="collage">
                                        <div class="alert alert-info" role="alert">
                                            This is College Bank Details. It will be shown in College Invoices Only.
                                        </div>
                                        <form action="" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="type" value="1">
                                            <div class="form-group">
                                                <label for="" class="form-label">Bank Name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="name" id="collagename" class="form-control">
                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Account Holder Name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="accountName" id="collageaccName"
                                                    class="form-control">
                                                @error('accountName')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Account Number<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="accountNumber" id="colllagenumber"
                                                    class="form-control">
                                                @error('accountNumber')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">BSB</label>
                                                <input type="text" name="BSB" id="collagebsb"
                                                    class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Description </label>
                                                <textarea name="description" id="descriptionCollage" class="form-control" cols="30" rows="10"></textarea>
                                            </div>
                                            <div class="d-flex justify-content-end">
                                                <button type="submit" class="btn btn-primary">Update</button>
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
        $(document).ready(function(response) {
            CKEDITOR.replace('description');
            CKEDITOR.replace('descriptionCollage');
            @if (session('status'))
                $('#success').modal('show');
            @endif
            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            });
            $.ajax({
                type: "GET",
                url: "/bankDetails",
                success: function(response) {
                    response.bank.map((bank) => {
                        if (bank.type == 1) {

                            $('#collagename').val(bank.name)
                            $('#collagebsb').val(bank.bsb)
                            $('#colllagenumber').val(bank.accnumber)
                            $('#collageaccName').val(bank.accname)
                            CKEDITOR.instances['descriptionCollage'].setData(bank.description);

                        } else {
                            $('#name').val(bank.name)
                            $('#bsb').val(bank.bsb)
                            $('#number').val(bank.accnumber)
                            $('#accname').val(bank.accname)
                            CKEDITOR.instances['description'].setData(bank.description);

                        }
                    })

                }
            });
        });
    </script>
@endsection
