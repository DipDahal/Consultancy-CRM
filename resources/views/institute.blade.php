@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span> Institute
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Institute</li>

                    </ul>
                </div>
            </div>

            <div class="page-header pt-3 mb-0 ">
                <div class="row">
                    <div class="col buttonsprint"></div>
                    <div class="col text-end">
                        <ul class="list-inline-item ps-0">
                            <li class="list-inline-item">

                                <button
                                    class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                    id="add-task" data-bs-toggle="modal" data-bs-target="#add_institute">Add Institute
                                </button>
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
                                <table class="table table-striped table-nowrap custom-table mb-0 customDatatable" >
                                    <thead>

                                        <th>Institute Name</th>
                                        <th>Short Name</th>
                                        <th>Email</th>
                                        <th>Website</th>
                                        <th>Invoice To</th>
                                        <th>Assessment Level</th>
                                        <th>Actions</th>
                                    </thead>
                                    <tbody>
                                        @foreach ($institutes as $row)
                                            <tr>

                                                <td>{{ $row['name'] }}</td>
                                                <td>{{ $row['shortName'] }} </td>
                                                <td>{{ $row['email'] }} </td>
                                                <td>{{ $row['website'] }} </td>
                                                <td>{{ $row['invoiceTo'] }} </td>
                                                <td>{{ $row['assessmentLevel'] }} </td>
                                                <td class="text-center">
                                                    <div class="dropdown dropdown-action">
                                                        <a href="" class="action-icon dropdown-toggle"
                                                            data-bs-toggle="dropdown" aria-expanded="false"><i
                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                        <div class="dropdown-menu dropdown-menu-right">
                                                            <a class="dropdown-item"
                                                                href="/generalInformation/{{$row['id']}}">View</a>
                                                            <button type="button" value="{{ $row['id'] }}"
                                                                class="dropdown-item edit-institutes"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#edit_institute">Edit</button>
                                                            <button type="button" value="{{ $row['id'] }}"
                                                                class="dropdown-item delete-institute"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#deletemodal">Delete</button>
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
    <div class="modal right fade" id="add_institute" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Institute</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form action="{{ url('/institutes') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <h4>Institute Details</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="name"
                                            placeholder="Institute Name" value="{{old('name')}}">
                                            <span class="text-danger">
                                                @error('name')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Short Name <span class="text-danger"></span></label>
                                        <input class="form-control" type="text" name="shortName"
                                            placeholder="Short Name (if any)" value="{{old('shortName')}}">
                                    </div>

                                </div>


                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Email <span class="text-danger">*</span></label>
                                        <input class="form-control" type="email" name="email"
                                            placeholder="Official Email " value="{{old('email')}}">
                                            <span class="text-danger">
                                                @error('email')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Website</label>
                                        <input class="form-control" type="text" name="website"
                                            placeholder="Website" value="{{old('website')}}">
                                            <span class="text-danger">
                                                @error('website')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Phone Number <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="phoneNumber"
                                            placeholder="Phone" value="{{old('phoneNumber')}}">
                                            <span class="text-danger">
                                                @error('phoneNumber')
                                                    {{ $message }}
                                                @enderror
                                            </span>

                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Invoice to<span
                                                class="text-danger"></span></label>
                                        <label class="">
                                            &nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="invoice-checkbox"
                                                class="checkmark">&nbsp;&nbsp;<span class="different-invoice">Different
                                                Invoice Name?</span>
                                        </label>
                                        </label>
                                        <input class="form-control" type="text" name="invoiceTo" id="chk"
                                            placeholder="Invoice to?" value="{{old('invoiceTo')}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Assessment Level<span class="text-danger">*</span>
                                        </label>
                                        <select  name="assessmentLevel" class="form-control">
                                            <option value="NA" @if (old('assessmentLevel') === "NA")
                                                selected
                                            @endif>Not Available</option>
                                            <option value="A 1"  @if (old('assessmentLevel') === "A 1")
                                            selected
                                        @endif>Assessment Level 1</option>
                                            <option value="A 2"  @if (old('assessmentLevel') === "A 2")
                                            selected
                                        @endif>Assessment Level 2</option>
                                            <option value="A 3"  @if (old('assessmentLevel') === "A 3")
                                            selected
                                        @endif>Assessment Level 3</option>
                                        </select>
                                        <span class="text-danger">
                                            @error('assessmentLevel')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>

                                <h4>Address Information</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Street <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="street"
                                            placeholder="Street" value="{{old('street')}}">
                                            <span class="text-danger">
                                                @error('street')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Subrub<span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="district"
                                            placeholder="subrub" value="{{old('district')}}">
                                            <span class="text-danger">
                                                @error('district')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> State <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="state"
                                            placeholder="state " value="{{old('state')}}">
                                            <span class="text-danger">
                                                @error('state')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Postcode <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="postCode"
                                             placeholder="Postcode" value="{{old('postCode')}}" >
                                            <span class="text-danger">
                                                @error('postCode')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Country <span class="text-danger">*</span></label>
                                        <select name="country" class="form-control">
                                            <option value="">Select Country</option>
                                            @foreach ($country as $countries)
                                                <option value="{{ $countries->name }}" @if (old('country') ===  $countries->name)
                                                    selected
                                                @endif>{{ $countries->name }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">
                                            @error('country')
                                                {{ $message }}
                                            @enderror
                                        </span>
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
    <div class="modal right fade" id="edit_institute" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Edit Institute</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form action="{{ url('/institutes/update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <h4>Institute Details</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <input type="hidden" name="id" id="instituteId" value="{{old('id')}}">
                                        <label class="col-form-label"> Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="nameEdit" id="name"
                                            placeholder="Institute Name" value="{{old('nameEdit')}}">
                                            <span class="text-danger">
                                                @error('nameEdit')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Short Name <span class="text-danger"></span></label>
                                        <input class="form-control" type="text" name="shortName"
                                            id="shortName" placeholder="Short Name (if any)" value="{{old('shortName')}}">
                                    </div>

                                </div>


                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Email <span class="text-danger">*</span></label>
                                        <input class="form-control" type="email" name="emailEdit" id="email"
                                            placeholder="Official Email " value="{{old('emailEdit')}}">
                                            <span class="text-danger">
                                                @error('emailEdit')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Website</label>
                                        <input class="form-control" type="text" name="website" id="website"
                                            placeholder="Website" value="{{old('website')}}">

                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Phone Number <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="phoneNumberEdit"
                                            id="phoneNumber" placeholder="Phone"value="{{old('phoneNumberEdit')}}">
                                            <span class="text-danger">
                                                @error('phoneNumberEdit')
                                                    {{ $message }}
                                                @enderror
                                            </span>

                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Assessment Level<span class="text-danger">*</span>
                                        </label>
                                        <select id="assessmentLevel" name="assessmentLevelEdit" class="form-control">

                                            <option value="NA"
                                            @if(old('assessmentLevelEdit') === "NA")
                                            selected
                                            @endif
                                            >Not Available</option>
                                            <option value="A 1"
                                            @if(old('assessmentLevelEdit') === "A 1")
                                            selected
                                            @endif>Assessment Level 1</option>
                                            <option value="A 2"
                                            @if(old('assessmentLevelEdit') === "A 2")
                                            selected
                                            @endif
                                            >Assessment Level 2</option>
                                            <option value="A 3"
                                            @if(old('assessmentLevelEdit') === "A 3")
                                            selected
                                            @endif>Assessment Level 3</option>
                                        </select>
                                        <span class="text-danger">
                                            @error('assessmentLevelEdit')
                                                {{ $message }}
                                            @enderror
                                        </span>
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
                    <p id="textSuccess">{{ session('status') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" id="closeAlert" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade " id="deletemodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    Do you really want to Delete Institute?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="closeuser" data-dismiss="modal">No</button>
                    <a href="" class="btn btn-primary" id="deleteBtn">Yes</a>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            @if (session('status'))
                $('#success').modal('show');
            @endif
            @if (session('add'))
                $('#add_institute').modal('show');
            @endif
            @if($errors->has('name')||$errors->has('email')||$errors->has('phoneNumber')||$errors->has('assessmentLevel')||$errors->has('street')||$errors->has('district')||$errors->has('state')||$errors->has('postCode')||$errors->has('country'))
            $('#add_institute').modal('show');
            @endif
            @if($errors->has('nameEdit')||$errors->has('emailEdit')||$errors->has('phoneNumberEdit')||$errors->has('assessmentLevelEdit'))
            $('#edit_institute').modal('show');
            @endif
            $('.delete-institute').click(function(){
                $('#deleteBtn').attr('href','/institutes/delete/'+$(this).val());
            });
            $('#closeuser').click(function(){
                $('#deletemodal').modal('hide');
            });
            $('#closeAlert').click(function(){
                $('#success').modal('hide');
            });
            $('.edit-institutes').click(function(){
                $.ajax({
                    type:'get',
                    url:'/fetchInstitues/'+$(this).val(),
                    success:function(response){
                       $('#instituteId').val(response.instituteInfo.id)
                        $('#name').val(response.instituteInfo.name);
                        $('#shortName').val(response.instituteInfo.shortName);
                        $('#email').val(response.instituteInfo.email);
                        $('#website').val(response.instituteInfo.website);
                        $('#phoneNumber').val(response.instituteInfo.phoneNumber);
                        $('#assessmentLevel').val(response.instituteInfo.assessmentLevel);

                    }
                });
            });
        });





    </script>
@endsection
