@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span>Profile
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Company Profile</li>
                    </ul>
                </div>
            </div>

            <div class="page-header pt-3 mb-0 ">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-0">
                            <div class="card-header">
                               Profile
                            </div>

                            <div class="card-body">
                                <form action="" method="post" enctype='multipart/form-data'>
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col">
                                            <p>Company Information</p>
                                            <div class="form-group">
                                                <label for="" class="form-label">company Name<span class="text-danger">*</span></label>
                                                <input type="text" name="name" placeholder="name" class="form-control" value="{{$Agency->name}}">
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Phone Number<span class="text-danger">*</span></label>
                                                <input type="text" name="phone" placeholder="phone" class="form-control" value="{{$Agency->phone}}">
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Email <span class="text-danger">*</span></label>
                                                <input type="text" name="email" placeholder="email" class="form-control" value="{{$Agency->email}}">
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">ABN/Registration No.<span class="text-danger">*</span></label>
                                                <input type="text" name="ABN" placeholder="ABN" class="form-control" value="{{$Agency->ABN}}">
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Website <span class="text-danger"></span></label>
                                                <input type="text" name="website" placeholder="website" class="form-control" value="{{$Agency->website}}">
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Invoice to <span class="text-danger"></span></label>
                                                <input type="text" name="invoice" placeholder="invoice" class="form-control" value="{{$Agency->Invoice}}">
                                            </div>

                                        </div>
                                        <div class="col">
                                            <p>Address Information</p>
                                            <div class="form-group">
                                                <label for="" class="form-label">Street<span class="text-danger"></span></label>
                                                <input type="text" name="street" placeholder="street" class="form-control" value="{{$Agency->street}}">
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">subrub <span class="text-danger"></span></label>
                                                <input type="text" name="subrub" placeholder="subrub" class="form-control" value="{{$Agency->subrub}}">
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">postcode<span class="text-danger"></span></label>
                                                <input type="text" name="postcode" placeholder="postcode" class="form-control" value="{{$Agency->postcode}}">
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">state <span class="text-danger"></span></label>
                                                <input type="text" name="state" placeholder="state" class="form-control" value="{{$Agency->state}}">
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Country <span class="text-danger"></span></label>
                                                <select name="country" class="form-control" value="{{$Agency->country}}">
                                                    @foreach ($country as $country )
                                                        <option value="{{$country->name}}">{{$country->name}}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Logo <span class="text-danger"></span></label>
                                                <input type="file" name="logo" class="form-control" >

                                            </div>

                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="" class="form-label">Company Description</label>
                                                <textarea name="description" id="" cols="30" rows="10" class="form-control" style="resize: none" value=>{{$Agency->companyDescription}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <button class="btn btn-primary" type="submit">Update</button>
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

        $(document).ready(function(response){

            @if(session('status'))
            $('#success').modal('show');
              @endif
              $('#closeAlert').click(function(){
                $('#success').modal('hide');
              });
        });

        </script>
@endsection
