@extends('layouts.main')
@section('mainContainer')


    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">

                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-user'></i>
                        </span> Users
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Users</li>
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
                                    id="add-task" data-bs-toggle="modal" data-bs-target="#add_users">New
                                    Users</button>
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
                                        <th><label class="container-checkbox">
                                                <input type="checkbox" name="category_all" class="select_all">
                                                <span class="checkmark"></span>
                                            </label>
                                        </th>
                                        <th>Full Name</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Usertype</th>
                                        <th>Address</th>


                                        <th></th>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $row)
                                            <tr>
                                                <td>{{$row['userid']}}</td>
                                                <td>{{ $row['firstName'] }} {{ $row['middleName'] }} {{ $row['lastName'] }}
                                                </td>
                                                <td>{{ $row['userName'] }} </td>

                                                <td>{{ $row['email'] }} </td>

                                                <td>{{ $row['userType'] }} </td>
                                                <td>{{ $row['street'] }} {{ $row['district'] }} {{ $row['state'] }}</td>


                                                <td class="text-center">
                                                    <div class="dropdown dropdown-action">
                                                        <a href="" class="action-icon dropdown-toggle"
                                                            data-bs-toggle="dropdown" aria-expanded="false"><i
                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                        <div class="dropdown-menu dropdown-menu-right">
                                                            <button type="button" value="{{ $row['id'] }}"
                                                                class="dropdown-item edit-branch"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editUsers">Edit</button>
                                                            <button type="button" value="{{ $row['id'] }}"
                                                                class="dropdown-item updatesignature" data-bs-toggle="modal"
                                                                data-bs-target="#updateSignature">Update Signature</button>
                                                            <button type="button" value="{{ $row['id'] }}"
                                                                class="dropdown-item updatepassword" data-bs-toggle="modal"
                                                                data-bs-target="#updatePassword">Update Password</button>
                                                            <button type="button" value="{{ $row['id'] }}"
                                                                class="dropdown-item deleteuser" data-bs-toggle="modal"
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
    </div>
    <div class="modal right fade" id="add_users" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Users</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form action="{{ url('/users') }}" method="POST" id="usersForm" enctype="multipart/form-data">
                                @csrf
                                <h4>Personal Details <span class="text-danger"></span></h4>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">First Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="firstName" class="form-control"
                                            placeholder="First Name" value="{{old('firstName')}}">
                                            @error('firstName')
                                            <span class="text-danger">{{ $message }}</span>
                                         @enderror



                                    </div>
                                    <div class="col">
                                        <label for="" class="col-form-label">Middle Name</label>
                                        <input type="text" name="middleName"  class="form-control"
                                            placeholder="Middle Name (if any)" value="{{old('middleName')}}">
                                    </div>
                                    <div class="col">
                                        <label for="" class="col-form-label">Last Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="lastName"  class="form-control"
                                            placeholder="Last Name" value="{{old('lastName')}}">
                                            @error('lastName')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">Username <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="userName" class="form-control"
                                            placeholder=" Username" value="{{old('userName')}}">
                                            @error('userName')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col">
                                        <label for="" class="col-form-label">Password <span
                                                class="text-danger">*</span></label>
                                        <input type="password" name="password" class="form-control"
                                            placeholder=" Password">
                                            @error('password')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">Email <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="email" placeholder="Email" name="email" value="{{old('Email')}}">
                                        @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    </div>
                                    <div class="col">
                                        <label for="" class="col-form-label">Reply Email<span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="email" placeholder="Reply Email"
                                            name="replyEmail"  value="{{old('replyEmail')}}">
                                            @error('replyEmail')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">Primary Branch <span class="text-danger">*</span></label>
                                        <select name="primaryBranch" class="form-control" value="{{old('primaryBranch')}}">
                                            <option value="Head office">Head Office</option>
                                            @foreach ($branch as $primaryaddBranch )
                                                <option value="{{$primaryaddBranch->name}}">{{$primaryaddBranch->name}}</option>
                                            @endforeach
                                        </select>
                                        @error('primaryBranch')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    </div>
                                    <div class="col">
                                        <label for="" class="col-form-label">Secondary Branch</label>
                                        <select name="secondaryBranch" class="form-control" value="{{old('secondaryBranch')}}">
                                            <option value="Head office">Head Office</option>
                                            @foreach ($branch as $secondaryaddBranch )
                                                <option value="{{$secondaryaddBranch->name}}">{{$secondaryaddBranch->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">Sex <span
                                                class="text-danger">*</span></label>
                                        <label><input type="radio" name="sex" value="Male" @if(old('sex') === "Male")
                                            checked
                                            @endif>
                                            Male</label> &nbsp; &nbsp;
                                        <label><input type="radio" name="sex" value="Female" @if(old('sex') === "Female")
                                            checked
                                            @endif>
                                            Female</label> &nbsp; &nbsp;
                                            @error('sex')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col">

                                    </div>

                                </div>

                                <h4>User Type</h4>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">User Type <span
                                                class="text-danger">*</span></label>
                                                <select class="form-control" name="userType" value="{{old('userType')}}" >
                                                <option value="">Select Option</option>
                                                <option value="Branch Admin">Branch Admin</option>
                                                <option value="Sub Admin">Accountant</option>
                                                <option value="Staff">staff</option>
                                                <option value="Consultant">consultant</option>
                                                <option value="Marketing Manager">Marketing Manager</option>

                                            </select>
                                            @error('userType')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>

                                <h4>Address Details</h4>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">Street </label>
                                                <input class="form-control" type="text" placeholder="Street Name"
                                                name="street" value="{{old('street')}}">
                                    </div>
                                    <div class="col">
                                        <label for="" class="col-form-label">Subrub </label>
                                                <input class="form-control" type="text"
                                                placeholder="Suburb/District" name="district" value="{{old('district')}}">
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">State </label>
                                                <input class="form-control" type="text" placeholder="State"
                                                name="state" value="{{old('state')}}">
                                    </div>
                                    <div class="col">
                                        <label for="" class="col-form-label">Postcode </label>
                                                <input class="form-control" type="text" placeholder="Postcode"
                                                name="postCode" value="{{old('postCode')}}">
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">Country </label>
                                                <select  name="country" class="form-control" value="{{old('country')}}">
                                                    <option value="">Select Country</option>
                                                    @foreach ($country as $countries)
                                                        <option value="{{ $countries->name }}">{{ $countries->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                    </div>
                                    <div class="col">
                                        <label for="" class="col-form-label">Phone no. <span
                                                class="text-danger">*</span></label>
                                                <input class="form-control" type="text" placeholder="Phone No"
                                                name="phoneNumber" value="{{old('phoneNumber')}}">
                                                @error('phoneNumber')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                    </div>

                                </div>

                                <h4>Profile Image</h4>
                                <div class="form-group row">
                                    <div class="container">


                                        <div class="picture-container">
                                            <div class="picture">
                                                <img src="https://lh3.googleusercontent.com/LfmMVU71g-HKXTCP_QWlDOemmWg4Dn1rJjxeEsZKMNaQprgunDTtEuzmcwUBgupKQVTuP0vczT9bH32ywaF7h68mF-osUSBAeM6MxyhvJhG6HKZMTYjgEv3WkWCfLB7czfODidNQPdja99HMb4qhCY1uFS8X0OQOVGeuhdHy8ln7eyr-6MnkCcy64wl6S_S6ep9j7aJIIopZ9wxk7Iqm-gFjmBtg6KJVkBD0IA6BnS-XlIVpbqL5LYi62elCrbDgiaD6Oe8uluucbYeL1i9kgr4c1b_NBSNe6zFwj7vrju4Zdbax-GPHmiuirf2h86eKdRl7A5h8PXGrCDNIYMID-J7_KuHKqaM-I7W5yI00QDpG9x5q5xOQMgCy1bbu3St1paqt9KHrvNS_SCx-QJgBTOIWW6T0DHVlvV_9YF5UZpN7aV5a79xvN1Gdrc7spvSs82v6gta8AJHCgzNSWQw5QUR8EN_-cTPF6S-vifLa2KtRdRAV7q-CQvhMrbBCaEYY73bQcPZFd9XE7HIbHXwXYA=s200-no"
                                                    class="picture-src" id="wizardPicturePreview" title="">
                                                    <input type="file" name="avatar" id="wizard-picture"
                                                    class="form-control" accept=".jpg,.jpeg,.png">
                                            </div>
                                            <div class="pic-text">
                                                <h5 class="">Choose Picture</h5>
                                                @error('avatar')
                                                <span class="text-danger">{{$message}}</span>
                                                @enderror
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="text-center py-3">
                                    <button type="submit"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                     <button type="button" class="btn btn-secondary btn-rounded" aria-label="close"
                                    data-bs-dismiss="modal">Cancel</button>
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
                    Do you really want to Delete User?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="closeuser" data-dismiss="modal">No</button>
                    <a href="" class="btn btn-primary" id="deleteBtn">Yes</a>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade right" id="extra" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Extra Users</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="/PurchaseExtra" method="POST">
                        @csrf
                        @method('PUT')
                        <h4>$10/users</h4>
                        <div class="form-group">
                            <label for="" class="form-label">No. of users</label>
                            <input type="text" class="form-control" name="Users">
                        </div>
                        <script src="https://checkout.stripe.com/checkout.js" class="stripe-button"
                            data-key="pk_test_51LjPcmIVAZoSq9NQQr9PdiHZ3ngS3GTSNpeYiGTueQl9qkT36aIxo13FEUCySEzdrp9R7QEJCDVVEE0yx70u6dqF0032UhqFhd"
                            ; data-name="Edutech"
                            data-image="https://dcassetcdn.com/design_img/2464934/51618/51618_12958669_2464934_22561a94_image.jpg"
                            data-currency="USD"></script>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal right fade" id="editUsers" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Edit Users</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form action="/editUsers" method="POST">
                                @csrf
                                @method('PUT')
                                <h4>Personal Details <span class="text-danger"></span></h4>
                                <div class="form-group row">
                                    <div class="col">
                                        <input type="hidden" name="id" id="id">
                                        <label for="" class="col-form-label">First Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="firstNameEdit" id="firstName" class="form-control"
                                            placeholder="First Name" value="{{old('firstNameEdit')}}">
                                            @error('firstNameEdit')

                                            <span class="text-danger">{{$message}}</span>
                                            @enderror
                                    </div>
                                    <div class="col">
                                        <label for="" class="col-form-label">Middle Name</label>
                                        <input type="text" name="middleName" id="middleName" class="form-control"
                                            placeholder="Middle Name (if any)" value="{{old('middleName')}}">
                                    </div>
                                    <div class="col">
                                        <label for="" class="col-form-label">Last Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="lastNameEdit" id="lastName" class="form-control"
                                            placeholder="Last Name" value="{{old('lastNameEdit')}}">
                                            @error('lastNameEdit')

                                            <span class="text-danger">{{$message}}</span>
                                            @enderror
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">Email <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="email" placeholder="Email" name="emailEdit"
                                            id="email" value="{{old('emailEdit')}}">
                                            @error('EmailEdit')

                                            <span class="text-danger">{{$message}}</span>
                                            @enderror
                                    </div>
                                    <div class="col">
                                        <label for="" class="col-form-label">Reply Email<span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="email" placeholder="Reply Email"
                                            name="replyEmailEdit" id="replyEmail" value="{{old('replyEmailEdit')}}">
                                            @error('replyEmailEdit')

                                            <span class="text-danger">{{$message}}</span>
                                            @enderror
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">Primary Branch <span class="text-danger">*</span></label>
                                        <select name="primaryBranchEdit" id="primaryBranch" class="form-control" value="{{old('primaryBranchEdit')}}">
                                            <option value="Head office">Head Office</option>
                                            @foreach ($branch as $primaryeditBranch )
                                                <option value="{{$primaryeditBranch->name}}">{{$primaryeditBranch->name}}</option>
                                            @endforeach
                                        </select>
                                        @error('primaryBranchEdit')

                                        <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col">
                                        <label for="" class="col-form-label">Secondary Branch</label>
                                        <select name="secondaryBranch" id="secondaryBranch" class="form-control" value="{{old('secondaryBranchEdit')}}">
                                            <option value="Head office">Head Office</option>
                                            @foreach ($branch as $secondaryeditBranch )
                                                <option value="{{$secondaryeditBranch->name}}">{{$secondaryeditBranch->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">

                                    <div class="col">
                                        <label for="" class="col-form-label">Sex <span
                                            class="text-danger">*</span> </label><br>
                                    <label><input type="radio" name="sexEdit" value="Male" id="male" @if(old('sexEdit') === "Male")
                                        checked
                                        @endif>
                                        Male</label> &nbsp; &nbsp;
                                    <label><input type="radio" name="sexEdit" value="Female" id="female"@if(old('sexEdit') === "Female")
                                        checked
                                        @endif>
                                        Female</label> &nbsp; &nbsp;
                                        @error('sexEdit')

                                        <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="col">

                                    </div>

                                </div>
                                <h4>User Type</h4>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">User Type <span
                                                class="text-danger">*</span></label>
                                                <select class="form-control" name="userTypeEdit" id="userType"
                                                value="{{old('userTypeEdit')}}">
                                                <option value="">Select Option</option>
                                                <option value="Branch Admin">Branch Admin</option>
                                                <option value="Sub Admin">Sub Admin</option>
                                                <option value="Staff">staff</option>
                                                <option value="Consultant">consultant</option>
                                                <option value="Marketing Manager">Marketing Manager</option>


                                            </select>
                                            @error('userTypeEdit')

                                            <span class="text-danger">{{$message}}</span>
                                            @enderror
                                    </div>

                                </div>

                                <h4>Address Details</h4>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">Street </label>
                                                <input class="form-control" type="text" placeholder="Street Name"
                                                name="street" id="street" value="{{old('street')}}">
                                    </div>
                                    <div class="col">
                                        <label for="" class="col-form-label">Subrub </label>
                                                <input class="form-control" type="text"
                                                placeholder="Suburb/District" name="district" id="district" value="{{old('district')}}">
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">State </label>
                                                <input class="form-control" type="text" placeholder="State"
                                                name="state" id="state" value="{{old('state')}}">
                                    </div>
                                    <div class="col">
                                        <label for="" class="col-form-label">Postcode </label>
                                                <input class="form-control" type="text" placeholder="Postcode"
                                                name="postCode" id="postcode" value="{{old('postCode')}}">
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="col-form-label">Country </label>
                                                <select id="country" name="country" class="form-control" value="{{old('country')}}">
                                                    <option value="">Select Country</option>
                                                    @foreach ($country as $countries)
                                                        <option value="{{ $countries->name }}">{{ $countries->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                    </div>
                                    <div class="col">
                                        <label for="" class="col-form-label">Phone no. <span
                                                class="text-danger">*</span></label>
                                                <input class="form-control" type="text" placeholder="Phone No"
                                                name="phoneNumberEdit" id="phoneNo" value="{{old('phoneNumberEdit')}}">
                                                @error('phoneNumberEdit')

                                                <span class="text-danger">{{$message}}</span>
                                                @enderror
                                    </div>

                                </div>


                                <div class="text-center py-3">
                                    <button type="submit"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                      <button type="button" class="btn btn-secondary btn-rounded" aria-label="close"
                                    data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="updatePassword" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    Update Password
                </div>
                <div class="modal-body">
                    <form action="/users/updatePassword" method="post">
                        @csrf
                        @method("PUT")
                        <div class="form-group">
                            <div class="col">
                                <input type="hidden" name="id" id="passwordId">
                                <label for="" class="form-label">New Password</label>
                                <input type="password" name="updatepassword" class="form-control" >
                                @error('updatepassword')
                                <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                            <div class="col">
                                <label for="" class="form-label">Confirm Password</label>
                                <input type="password" name="updatepassword_confirmation" class="form-control">
                            </div>
                        </div>

                </div>
                <div class="modal-footer">
                      <button type="button" class="btn btn-secondary " aria-label="close"
                                    data-bs-dismiss="modal">close</button>
                    <button type="submit"  class="btn btn-primary" data-dismiss="modal">Update</button>
                </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="updateSignature" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    Update Signature
                </div>
                <div class="modal-body">
                    <form action="/users/updateSignature" method="post">
                        @csrf
                        @method("PUT")
                        <div class="form-group">
                            <div class="col">
                                <input type="hidden" name="id" id="signatureId">
                                <label for="" class="form-label">Signature</label>
                                <textarea name="signature"  cols="30" rows="10" class="form-control">
                                </textarea>

                            <script>
                                CKEDITOR.replace('signature');

                            </script>
                            </div>

                        </div>

                </div>
                <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" aria-label="close"
                                    data-bs-dismiss="modal">close</button>
                    <button type="submit"  class="btn btn-primary" data-dismiss="modal">Update</button>
                </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
        $(document).ready(function() {
            //for showing modal while have status
            @if (session('status'))
                $('#success').modal('show');
            @endif
            @if ($errors->has('userName')||$errors->has('password')||$errors->has('firstName')||$errors->has('lastName')||$errors->has('replyEmail')||$errors->has('email')||$errors->has('primaryBranch')||$errors->has('sex')||$errors->has('userType')||$errors->has('phoneNumber')||$errors->has('avatar'))

            $('#add_users').modal('show');
            @endif
            @if ($errors->has('firstNameEdit')||$errors->has('lastNameEdit')||$errors->has('replyEmailEdit')||$errors->has('emailEdit')||$errors->has('primaryBranchEdit')||$errors->has('sexEdit')||$errors->has('userTypeEdit')||$errors->has('phoneNumberEdit'))
            $('#editUsers').modal('show');
            @endif
            @if($errors->has('updatepassword'))
            $('#updatePassword').modal('show');
            @endif

            //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
            //for closing the delete modal
            $('#closeuser').click(function() {
                $('#deletemodal').modal('hide');
            })
            //xxxxxxxxxxxxxxxxxxxxxxxxxxxxx
            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            })
            $('.deleteuser').click(function() {
                $("#deleteBtn").attr("href", "/users/" + $(this).val());
            });

            // Prepare the preview for profile picture
            $("#wizard-picture").change(function() {
                readURL(this);
            });
            $("#wizard-picture-edit").change(function() {
                readURLEdit(this);
            });
            @if (session('status'))
                $('#success').modal('show');
            @endif
            @if (session('show'))
                @if (session('show') === 'Add')
                    $('#add_users').modal('show');
                @elseif (session('show') === 'Extra')
                    $('#extra').modal('show');
                @endif
            @endif

            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            });
            $('#closePassword').click(function() {
                $('#updatePassword').modal('hide');
            });
            $('#closeSignature').click(function() {
                $('#updateSignature').modal('hide');
            });
            $('.updatepassword').click(function() {
                $('#passwordId').val($(this).val());
            });
            $('.updatesignature').click(function() {
                $('#signatureId').val($(this).val());

               $.ajax({
                type:"get",
                url:"/editUsers/"+$(this).val(),
                success: function(response){
                    CKEDITOR.instances.signature.setData(response.user.signature);


                }
            });

            });

            $('.edit-branch').click(function(){
               $.ajax({
                type:"get",
                url:"/editUsers/"+$(this).val(),
                success: function(response){
                    $('#firstName').val(response.user.firstName);
                    $('#middleName').val(response.user.middleName);
                    $('#lastName').val(response.user.lastName);
                    $('#userName').val(response.user.userName);
                    $('#userType').val(response.user.userType);
                    $('#email').val(response.user.email);
                    $('#replyEmail').val(response.user.replyEmail);
                    $('#primaryBranch').val(response.user.primaryBranch);
                    $('#secondaryBranch').val(response.user.secondaryBranch);
                    $('#state').val(response.user.state);
                    $('#subrub').val(response.user.district);
                    $('#country').val(response.user.country);
                    $('#street').val(response.user.street);
                    $('#phoneNo').val(response.user.phoneNumber);
                    $('#id').val(response.user.id);
                    $('#oldImage').val(response.user.avatar);
                    if(response.user.sex.toLowerCase() == "male"){
                        $('#male').attr('checked',true);
                    }else if(response.user.sex.toLowerCase() == "female"){
                        $('#female').attr('checked',true);
                    }

                }
               });
            });
        });

        function readURL(input) {
            if (input.files && input.files[0]) {
                if(input.files[0].type == "image/jpeg" ||input.files[0].type == "image/png"){
                    if((input.files[0].size/1024)/1024 <= 2){
                        $('#wizardPicturePreview').attr('src', URL.createObjectURL(input.files[0])).fadeIn('slow');

                    }
                    else{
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

                            toastr["error"]("File size shouldn't more than 2MB.");
                    }
                }
                else{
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

                            toastr["error"]("Only jpg and png format are supported.");
                  $('#wizard-picture').val('');
                }
            }
        }
        function readURLEdit(input) {
            if (input.files && input.files[0]) {
                if(input.files[0].type == "image/jpeg" ||input.files[0].type == "image/png"){
                    if((input.files[0].size/1024)/1024 <= 2){
                        $('#wizardPicturePreviewEdit').attr('src', URL.createObjectURL(input.files[0])).fadeIn('slow');

                    }
                    else{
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

                            toastr["error"]("File size shouldn't more than 2MB.");
                    }
                }
                else{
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

                            toastr["error"]("Only jpg and png format are supported.");
                  $('#wizard-picture-edit').val('');
                }
            }
        }

    </script>
@endsection
