@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col  p-0">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class="feather-user"></i>
                        </span> Profile
                    </h3>
                </div>
                <div class="col p-0 text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active"> Profile</li>
                    </ul>
                </div>
            </div>

            <div class="page-header pt-3 mb-0">
                <div class="card ">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="profile-view">
                                    <div class="profile-img-wrap">
                                        <div class="profile-img">
                                            <a data-bs-target="#modalLoginProfilePic" data-bs-toggle="modal"
                                                href="#"><img alt=""
                                                    src="/images/{{ $AuthUser->avatar }}"></a>

                                        </div>
                                    </div>
                                    <div class="profile-basic">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <div class="profile-info-left">
                                                    <h3 class="user-name m-t-0 mb-0">{{ $AuthUser->userName }}</h3>

                                                    <small class="text-muted">{{ $AuthUser->userType }}</small>
                                                    <div class="staff-id">User ID :EDC00{{ $AuthUser->id }}</div>
                                                    <div class="small doj text-muted">Date of Join :
                                                        {{ $profile->dateOfJoin }}
                                                    </div>
                                                    <div class="staff-msg"><button class="btn btn-custom" data-bs-target="#ChangePassword" data-bs-toggle="modal">Change Password</button></div>
                                                </div>
                                            </div>
                                            <div class="col-md-7">


                                                <ul class="personal-info">
                                                    <li>
                                                        <div class="title">Phone:</div>
                                                        <div class="text"><a
                                                                href="#">{{ $AuthUser->phoneNumber }}</a>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="title">Email:</div>
                                                        <div class="text"><a href=""><span
                                                                    class="__cf_email__"
                                                                    data-cfemail="7d171215131912183d18051c100d1118531e1210">{{ $AuthUser->email }}</span></a>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="title">Birthday:</div>
                                                        <div class="text">{{ $profile->DOB }}</div>
                                                    </li>
                                                    <li>
                                                        <div class="title">Address:</div>
                                                        <div class="text">{{ $AuthUser->street }}
                                                            {{ $AuthUser->district }} {{ $AuthUser->state }}
                                                            {{ $AuthUser->postCode }}{{ $AuthUser->country }}</div>
                                                    </li>
                                                    <li>
                                                        <div class="title">Gender:</div>
                                                        @if (Str::upper($AuthUser->sex) == "MALE")
                                                            <div class="text">Male</div>
                                                        @else
                                                            <div class="text">Female</div>
                                                        @endif
                                                    </li>
                                                    <li>
                                                        <div class="title">Reports to:</div>
                                                        <div class="text">
                                                            <div class="avatar-box">
                                                                <div class="avatar avatar-xs">
                                                                    {{-- <img src="/images/{{ Auth::user()->avatar }}"
                                                                        alt=""> --}}
                                                                </div>
                                                            </div>

                                                            {{ $profile->reportsTo }}

                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <div class="pro-edit"><a data-bs-target="#modalLoginAvatar" data-bs-toggle="modal"
                                                class="edit-icon" href="#"><i class='bx bxs-pencil'></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content p-0">

                        <div id="emp_profile" class="pro-overview tab-pane fade show active">
                            <div class="row">
                                <div class="col-md-6 d-flex">
                                    <div class="card profile-box flex-fill">
                                        <div class="card-body">
                                            <h3 class="card-title">Personal Informations <a
                                                    data-bs-target="#modalPersonalInfo" data-bs-toggle="modal"
                                                    class="edit-icon" href="#" id="personalInf"><i class='bx bxs-pencil'></i></a>
                                            </h3>
                                            <ul class="personal-info">
                                                <li>
                                                    <div class="title">Passport No.</div>
                                                    <div class="text">{{ $profileInfo->passportNo }}</div>
                                                </li>
                                                <li>
                                                    <div class="title">Passport Exp Date.</div>
                                                    <div class="text">{{ $profileInfo->passportExpire }}</div>
                                                </li>

                                                <li>
                                                    <div class="title">Nationality</div>
                                                    <div class="text">{{ $profileInfo->nationality }}</div>
                                                </li>
                                                <li>
                                                    <div class="title">Religion</div>
                                                    <div class="text">{{ $profileInfo->religion }}</div>
                                                </li>
                                                <li>
                                                    <div class="title">Marital status</div>
                                                    <div class="text">{{ $profileInfo->maritalStatus }}</div>
                                                </li>
                                                @if ($profileInfo->maritalStatus == 'Married')
                                                    <li>
                                                        <div class="title">Employment of spouse</div>
                                                        <div class="text">{{ $profileInfo->empOfSpouse }}</div>
                                                    </li>
                                                    <li>
                                                        <div class="title">No. of children</div>
                                                        <div class="text">{{ $profileInfo->noOfChildren }}</div>
                                                    </li>
                                                @endif

                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex">
                                    <div class="card profile-box flex-fill">
                                        <div class="card-body">
                                            <h3 class="card-title">Emergency Contact <a
                                                    data-bs-target="#modalPersonalEmergency" data-bs-toggle="modal"
                                                    class="edit-icon" href="#"><i class='bx bxs-pencil'></i></a>
                                            </h3>
                                            <h5 class="section-title">Primary</h5>
                                            <ul class="personal-info">
                                                <li>
                                                    <div class="title">Name</div>
                                                    <div class="text"> {{ $emergency->emergencyPrimaryName }}</div>
                                                </li>
                                                <li>
                                                    <div class="title">Relationship</div>
                                                    <div class="text">{{ $emergency->emergencyPrimaryRel }}</div>
                                                </li>
                                                <li>
                                                    <div class="title">Phone </div>
                                                    <div class="text">{{ $emergency->emergencyPrimaryPhone1 }},
                                                        {{ $emergency->emergencyPrimaryPhone2 }}</div>
                                                </li>
                                            </ul>
                                            <hr>
                                            <h5 class="section-title">Secondary</h5>
                                            <ul class="personal-info">
                                                <li>
                                                    <div class="title">Name</div>
                                                    <div class="text">{{ $emergency->emergencySecName }}</div>
                                                </li>
                                                <li>
                                                    <div class="title">Relationship</div>
                                                    <div class="text">{{ $emergency->emergencySecRel }}</div>
                                                </li>
                                                <li>
                                                    <div class="title">Phone </div>
                                                    <div class="text">{{ $emergency->emergencySecPhone1 }},
                                                        {{ $emergency->emergencySecPhone2 }}</div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 d-flex">
                                    <div class="card profile-box flex-fill">
                                        <div class="card-body">
                                            <h3 class="card-title">Bank information <a data-bs-target="#modalPersonalBank"
                                                    data-bs-toggle="modal" class="edit-icon" href="#"><i
                                                        class='bx bxs-pencil'></i></a>
                                            </h3>
                                            <ul class="personal-info">
                                                <li>
                                                    <div class="title">Bank name</div>
                                                    <div class="text">{{ $panno->bankName }}</div>
                                                </li>
                                                <li>
                                                    <div class="title">Bank account No.</div>
                                                    <div class="text">{{ $panno->bankAcc }}</div>
                                                </li>
                                                <li>
                                                    <div class="title">Bank Branch</div>
                                                    <div class="text">{{ $panno->bankBranch }}</div>
                                                </li>
                                                <li>
                                                    <div class="title">PAN No</div>
                                                    <div class="text">{{ $panno->bankPan }}</div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex">
                                    <div class="card profile-box flex-fill">
                                        <div class="card-body">
                                            <h3 class="card-title">Family Informations <a
                                                    data-bs-target="#modalPersonalFamily" data-bs-toggle="modal"
                                                    class="edit-icon" href="#">
                                                    <iconify-icon icon="bx:plus-medical"></iconify-icon>
                                                </a>
                                            </h3>
                                            <div class="table-responsive">
                                                <table class="table table-nowrap">
                                                    <thead>
                                                        <tr>
                                                            <th>Name</th>
                                                            <th>Relationship</th>
                                                            <th>Date of Birth</th>
                                                            <th>Phone</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($additionalfamily as $item)
                                                            <tr>
                                                                <td>{{ $item->familyName }}</td>
                                                                <td>{{ $item->familyRelation }}</td>
                                                                <td>{{ $item->familyDOB }}</td>
                                                                <td>{{ $item->familyPhone }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 d-flex">
                                    <div class="card profile-box flex-fill mb-0">
                                        <div class="card-body">
                                            <h3 class="card-title">Education Informations <a
                                                    data-bs-target="#modalPersonalEducation" data-bs-toggle="modal"
                                                    class="edit-icon" href="#">
                                                    <iconify-icon icon="bx:plus-medical"></iconify-icon>
                                                </a>
                                            </h3>
                                            <div class="experience-box">
                                                @foreach ($profileEducation as $item)
                                                    <ul class="experience-list">
                                                        <li>
                                                            <div class="experience-user">
                                                                <div class="before-circle"></div>
                                                            </div>
                                                            <div class="experience-content">
                                                                <div class="timeline-content">
                                                                    <a href="#/" class="name">
                                                                        {{ $item->eduUnivName }} </a>
                                                                    <div>{{ $item->eduDegree }} &nbsp;
                                                                        {{ $item->eduDegreeName }} </div>
                                                                    <span class="time">{{ $item->eduYearFrom }} to
                                                                        {{ $item->eduYearTo }}</span>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex">
                                    <div class="card profile-box flex-fill mb-0">
                                        <div class="card-body">
                                            <h3 class="card-title">Experience <a data-bs-target="#modalPersonalExperience"
                                                    data-bs-toggle="modal" class="edit-icon" href="#">
                                                    <iconify-icon icon="bx:plus-medical"></iconify-icon>
                                                </a>
                                            </h3>
                                            <div class="experience-box">
                                                @foreach ($profileExperience as $item)
                                                    <ul class="experience-list">
                                                        <li>
                                                            <div class="experience-user">
                                                                <div class="before-circle"></div>
                                                            </div>
                                                            <div class="experience-content">
                                                                <div class="timeline-content">
                                                                    <a href="#/" class="name">
                                                                        {{ $item->expOrgName }} </a>
                                                                    <div>Position - {{ $item->expOrgPosition }} &nbsp;
                                                                        <span class="time">{{ $item->expJoinDate }} to
                                                                            @if (is_null($item->expFinishDate))
                                                                                Present
                                                                            @else
                                                                                {{ $item->expFinishDate }}
                                                                            @endif
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                        </li>
                                                    </ul>
                                                @endforeach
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
        <!--Modal: profile Picture with Avatar Form-->
        <div class="modal fade" id="modalLoginProfilePic" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog cascading-modal modal-avatar modal-sm" role="document">
                <!--Content-->
                <div class="modal-content modalstructure">

                    <!--Header-->
                    <div class="modal-header">
                        <img src="/images/{{ $AuthUser->avatar }}" alt="avatar"
                            class="rounded-circle img-responsive imagecenter" style="height: 100px; width: 100px; " />
                        <div class="myIdentity">
                            <h6 class="mt-1 mb-2"> <b>{{ $AuthUser->userType }}</b> </h6>
                            <h6 class="mt-1 mb-2"> <i>Employee ID :EDC00{{ $AuthUser->id }}</i> </h6>
                        </div>
                        <div class="myIdentityLeft">
                            <h4 class="mt-1 mb-2">{{ $AuthUser->userName }}</h4>
                            <h6 class="mt-1 mb-2"> <i>{{ config('app.name') }}</i> </h6>

                        </div>
                    </div>
                    <!--Body-->

                    <div class="modal-body text-center mb-1">
                        <div class="bottomMargin">

                        </div>
                        <div class="modal-header">

                        </div>
                        <div class="md-form ml-0 mr-0">
                            <form method="POST" action="{{ url('profileAvatar/' . $AuthUser->id) }}"
                                id="profilePersonalAvatar" enctype="multipart/form-data">
                                @csrf
                                <div class="picture-container">
                                    <div class="picture">
                                        <img src="/images/{{ $AuthUser->avatar }}" class="picture-src"
                                            id="wizardPicturePreview" title="">
                                        <input type="file" name="avatar" id="wizard-picture" class="form-control">

                                    </div>
                                    <div class="pic-text">
                                        <h5 class="">Choose Picture</h5>
                                    </div>

                                </div>
                                <div class="text-center py-3">
                                    <button type="submit" form="profilePersonalAvatar"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                    <button type="button" class="btn btn-secondary btn-rounded"
                                                            aria-label="close" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
                <!--/.Content-->
            </div>
        </div>
        <!--Modal: Login with Avatar Form-->

        <!--Modal: personal Data with Avatar Form-->
        <div class="modal fade" id="modalLoginAvatar" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog cascading-modal modal-avatar modal-sm" role="document">
                <!--Content-->
                <div class="modal-content modalstructure">

                    <!--Header-->
                    <div class="modal-header">
                        <img src="/images/{{ $AuthUser->avatar }}" alt="avatar"
                            class="rounded-circle img-responsive imagecenter" style="height: 100px; width: 100px; " />
                        <div class="myIdentity">
                            <h6 class="mt-1 mb-2"> <b>{{ $AuthUser->userType }}</b> </h6>
                            <h6 class="mt-1 mb-2"> <i>Employee ID :EDC00{{ $AuthUser->id }}</i> </h6>
                        </div>
                        <div class="myIdentityLeft">
                            <h4 class="mt-1 mb-2">{{ $AuthUser->userName }}</h4>
                            <h6 class="mt-1 mb-2"> <i>{{ config('app.name') }}</i> </h6>

                        </div>
                    </div>
                    <!--Body-->

                    <div class="modal-body text-center mb-1">
                        <div class="bottomMargin">

                        </div>
                        <div class="modal-header">

                        </div>
                        <div class="md-form ml-0 mr-0">
                            <form method="POST" action="{{ url('profilePersonal/' . $AuthUser->id) }}"
                                id="profilePersonal" enctype="multipart/form-data">
                                @csrf
                                @method('POST')
                                <table style="width:100%">
                                    <div class="form-group row">
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>UserName</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="First Name"
                                                    name="profileUsername" id="profile-username"
                                                    value="{{ $AuthUser->userName }}"
                                                    onKeyUp="requiredAndCharacterInput('profile-username')" readonly>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Join Date</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <label><input class="form-control phoneLegthControl" type="date"
                                                        id="dateOfJoin" name="dateOfJoin"
                                                        value="{{ $profile->dateOfJoin }}"
                                                        onKeyUp="requiredOnly('dateOfJoin')" required>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Phone No</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input id="phone" type="tel" name="phoneNumber"
                                                    class="form-control phoneLegthControl"
                                                    onKeyUp="requiredPhoneNumber('phone')"
                                                    value="{{ $AuthUser->phoneNumber }}" required/>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Email</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="email" placeholder="Email"
                                                    name="emailAddress" value="{{ $AuthUser->email }}" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Birthday</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <label><input class="form-control phoneLegthControl" type="date"
                                                        id="duedate" name="dateOfBirth" value="{{ $profile->DOB }}"
                                                        onKeyUp="requiredOnly('duedate')" required>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Address</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Street Name"
                                                    name="street" id="contactStreet" value="{{ $AuthUser->street }}"
                                                    onKeyUp="requiredCharacterNumberDash('contactStreet')" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>

                                            </td>
                                            <td>
                                                <input class="form-control" type="text" id="contactDistrict"
                                                    placeholder="Suburb/District" name="district"
                                                    value="{{ $AuthUser->district }}"
                                                    onKeyUp="requiredCharacterNumberDash('contactDistrict')" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="State"
                                                    name="state" id="contactState" value="{{ $AuthUser->state }}"
                                                    onKeyUp="requiredCharacterNumberDash('contactState')" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>

                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Postcode"
                                                    name="postCode" id="contactPostCode"
                                                    value="{{ $AuthUser->postCode }}"
                                                    onKeyUp="requiredCharacterNumberDash('contactPostCode')" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td>
                                                <select id="country" name="country" class="form-control"
                                                    onchange="checkInput7()">
                                                    <option value="">Select Country</option>
                                                    @foreach ($country as $countries)
                                                        <option value="{{ $countries->code }}"
                                                            {{ $countries->name == $AuthUser->country ? 'selected' : '' }}>
                                                            {{ $countries->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger">
                                                    @error('Branch-country')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Reports
                                                        to</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Reports to"
                                                    name="reportTo" id="reportTo"
                                                    onKeyUp="requiredAndCharacterInput('contactStreet')"
                                                    value=" {{ $profile->reportsTo }}" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Gender</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                @if (Str::upper($AuthUser->sex) == "MALE")
                                                    <label><input type="radio" name="sex" value="male" checked>
                                                        Male</label>
                                                    &nbsp; &nbsp;
                                                    <label><input type="radio" name="sex" value="female">
                                                        Female</label> &nbsp; &nbsp;
                                                @else
                                                    <label><input type="radio" name="sex" value="male">
                                                        Male</label>
                                                    &nbsp; &nbsp;
                                                    <label><input type="radio" name="sex" value="female" checked>
                                                        Female</label> &nbsp; &nbsp;
                                                @endif

                                            </td>
                                        </tr>

                                    </div>
                                </table>
                                <div class="text-center py-3">
                                    <button type="submit" form="profilePersonal"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                    <button type="button" class="btn btn-secondary btn-rounded"
                                                            aria-label="close" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
                <!--/.Content-->
            </div>
        </div>
        <!--Modal: personal data with Avatar Form ends here-->
        {{-- Personal Information modal starts here --}}
        <div class="modal fade" id="modalPersonalInfo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog cascading-modal modal-avatar modal-sm" role="document">
                <!--Content-->
                <div class="modal-content modalstructure">

                    <!--Header-->
                    <div class="modal-header">
                        <img src="/images/{{ $AuthUser->avatar }}" alt="avatar"
                            class="rounded-circle img-responsive imagecenter" style="height: 100px; width: 100px; " />
                        <div class="myIdentity">
                            <h6 class="mt-1 mb-2"> <b>{{ $AuthUser->userType }}</b> </h6>
                            <h6 class="mt-1 mb-2"> <i>Employee ID :EDC00{{ $AuthUser->id }}</i> </h6>
                        </div>
                        <div class="myIdentityLeft">
                            <h4 class="mt-1 mb-2">{{ $AuthUser->userName }}</h4>
                            <h6 class="mt-1 mb-2"> <i>{{ config('app.name') }}</i> </h6>

                        </div>
                    </div>
                    <!--Body-->

                    <div class="modal-body text-center mb-1">
                        <div class="bottomMargin">

                        </div>
                        <div class="modal-header">

                        </div>
                        <div class="md-form ml-0 mr-0">
                            <form method="POST" action="{{ url('profilePersonalInfo/' . $AuthUser->id) }}"
                                id="profilePersonalInfo" enctype="multipart/form-data">
                                @csrf
                                @method('POST')
                                <table style="width:100%">
                                    <div class="form-group row">
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>UserName</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="First Name"
                                                    name="profileUsernameInfo" id="profile-usernameInfo"
                                                    value="{{ $AuthUser->userName }}"
                                                    onKeyUp="requiredCharacterNumberDash('profile-usernameInfo')"
                                                    readonly />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; ">
                                                    <b>PassportNo</b>
                                                    <span class="text-danger">
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Passport Number"
                                                    name="profilePassportInfo" id="profilePassportInfo"
                                                    value="{{ $profileInfo->passportNo }}"
                                                    onKeyUp="requiredCharacterNumberDash('profilePassportInfo')" />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em;"> <b>Passport
                                                        Expiry Date</b>
                                                </label>
                                            </td>
                                            <td>
                                                <label><input class="form-control phoneLegthControl" type="date"
                                                        id="passportExpiry" name="passportExpiry"
                                                        value="{{ $profileInfo->passportExpire }}"
                                                        onKeyUp="requiredOnly('passportExpiry')" />
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; ">
                                                    <b>Nationality</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Nationality"
                                                    name="nationality" id="nationality"
                                                    value="{{ $profileInfo->nationality }}"
                                                    onKeyUp="requiredCharacterNumberDash('nationality')" />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Religion</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text"
                                                    placeholder="Religion Eg: Hindu" name="religion" id="religion"
                                                    value="{{ $profileInfo->religion }}"
                                                    onKeyUp="requiredCharacterNumberDash('religion')" />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Marital
                                                        Status</b>
                                                    <span class="text-danger">
                                                    </span></label>
                                            </td>
                                            <td>
                                                @if ($profileInfo->maritalStatus == 'Married')
                                                    <label><input type="radio" id="maritalStatus1" name="maritalStatus"
                                                            value="Single">
                                                        Single</label>
                                                    &nbsp; &nbsp;
                                                    <label><input type="radio" id="maritalStatus2" name="maritalStatus"
                                                            value="Married" checked>
                                                        Married</label> &nbsp; &nbsp;
                                                @else
                                                    <label><input type="radio" id="maritalStatus1" name="maritalStatus"
                                                            value="Single" checked>
                                                        Single</label>
                                                    &nbsp; &nbsp;
                                                    <label><input type="radio" id="maritalStatus2" name="maritalStatus"
                                                            value="Married">
                                                        Married</label> &nbsp; &nbsp;
                                                @endif

                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <label class="col-form-label Married hideOrSHowlabel"
                                                    style="font-size: 1.1em; "> <b>Employment of spouse
                                                    </b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control Married hideOrSHowlabel" type="text"
                                                    placeholder="Occupation Eg: Housewife" name="occupation"
                                                    value="{{ $profileInfo->empOfSpouse }}" id="occupation"
                                                    onKeyUp="requiredCharacterNumberDash('occupation')" />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label Married hideOrSHowlabel"
                                                    style="font-size: 1.1em; "> <b>Children?
                                                    </b>
                                                </label>
                                            </td>
                                            <td>
                                                <input class="form-control Married hideOrSHowlabel" type="text"
                                                    min="0" max="9" maxlength="1"
                                                    placeholder="Children if any?" name="children"
                                                    value="{{ $profileInfo->noOfChildren }}" id="children"
                                                    onKeyUp="numberOnly('children')" />
                                            </td>
                                        </tr>

                                    </div>
                                </table>
                                <div class="text-center py-3">
                                    <button type="submit" form="profilePersonalInfo"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                    <button type="button" class="btn btn-secondary btn-rounded"
                                                            aria-label="close" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
                <!--/.Content-->
            </div>
        </div>
        {{-- Personal Information modal ends here --}}
        <div class="modal fade" id="modalPersonalEmergency" tabindex="-1" role="dialog"
            aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog cascading-modal modal-avatar modal-sm" role="document">
                <!--Content-->
                <div class="modal-content modalstructure">

                    <!--Header-->
                    <div class="modal-header">
                        <img src="/images/{{ $AuthUser->avatar }}" alt="avatar"
                            class="rounded-circle img-responsive imagecenter" style="height: 100px; width: 100px; " />
                        <div class="myIdentity">
                            <h6 class="mt-1 mb-2"> <b>{{ $AuthUser->userType }}</b> </h6>
                            <h6 class="mt-1 mb-2"> <i>Employee ID :EDC00{{ $AuthUser->id }}</i> </h6>
                        </div>
                        <div class="myIdentityLeft">
                            <h4 class="mt-1 mb-2">{{ $AuthUser->userName }}</h4>
                            <h6 class="mt-1 mb-2"> <i>{{ config('app.name') }}</i> </h6>

                        </div>
                    </div>
                    <!--Body-->

                    <div class="modal-body text-center mb-1">
                        <div class="bottomMargin">

                        </div>
                        <div class="modal-header">

                        </div>

                        <div class="md-form ml-0 mr-0">
                            <form method="POST" action="{{ url('profilePersonalEmergency/' . $AuthUser->id) }}"
                                id="profilePersonalEmergency" enctype="multipart/form-data">
                                @csrf
                                @method('POST')
                                <table style="width:100%">
                                    <div class="form-group row">
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>UserName</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Name"
                                                    name="profileUsernameEmergencyP" id="profile-usernameEmergencyP"
                                                    value="{{ $AuthUser->userName }}"
                                                    onKeyUp="requiredCharacterNumberDash('profile-usernameEmergencyP')"
                                                    readonly />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td>
                                                <h5 style="text-align: center">Primary</h5>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Name</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Name"
                                                    name="profileNameEmergencyP" id="profileNameEmergencyP"
                                                    value="{{ $emergency->emergencyPrimaryName }}"
                                                    onKeyUp="requiredCharacterNumberDash('profileNameEmergencyP')"
                                                    required />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Relation</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Relation"
                                                    name="profileRelationEmergencyP" id="profileRelationEmergencyP"
                                                    value="{{ $emergency->emergencyPrimaryRel }}"
                                                    onKeyUp="requiredCharacterNumberDash('profileRelationEmergencyP')"
                                                    required />
                                            </td>
                                        </tr>
                                        <td>
                                            <label class="col-form-label" style="font-size: 1.1em; "> <b>Phone No</b>
                                                <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                </span></label>
                                        </td>
                                        <td>
                                            <input id="emergencyPhone" type="tel" name="phoneNumberPrimary1"
                                                class="form-control phoneLegthControl"
                                                onKeyUp="requiredPhoneNumber('emergencyPhone')"
                                                value="{{ $emergency->emergencyPrimaryPhone1 }}" required />
                                        </td>
                                        <tr>

                                            <td>

                                            </td>
                                            <td>
                                                <input id="emergencyPhone2" type="tel" name="phoneNumberPrimary2"
                                                    class="form-control phoneLegthControl"
                                                    onKeyUp="requiredPhoneNumber('emergencyPhone2')"
                                                    value="{{ $emergency->emergencyPrimaryPhone2 }}" />
                                            </td>
                                        </tr>

                                    </div>

                                </table>
                                <br>
                                <div class="modal-content modalstructure">
                                </div>
                                <table style="width:100%">
                                    <div class="form-group row">
                                        <tr>
                                            <td></td>
                                            <td>
                                                <h5 style="text-align: center">Secondary</h5>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Name</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Name"
                                                    name="profileNameEmergencyS" id="profileNameEmergencyS"
                                                    value="{{ $emergency->emergencySecName }}"
                                                    onKeyUp="requiredCharacterNumberDash('profileNameEmergencyS')" />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Relation</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Relation"
                                                    name="profileRelationEmergencyS" id="profileRelationEmergencyS"
                                                    value="{{ $emergency->emergencySecRel }}"
                                                    onKeyUp="requiredCharacterNumberDash('profileRelationEmergencyS')" />
                                            </td>
                                        </tr>
                                        <td>
                                            <label class="col-form-label" style="font-size: 1.1em; "> <b>Phone No</b>
                                                <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                </span></label>
                                        </td>
                                        <td>
                                            <input id="emergencyPhoneSec" type="tel" name="emergencyPhoneSec"
                                                class="form-control phoneLegthControl"
                                                onKeyUp="requiredPhoneNumber('emergencyPhoneSec')"
                                                value="{{ $emergency->emergencySecPhone1 }}" />
                                        </td>
                                        <tr>

                                            <td>

                                            </td>
                                            <td>
                                                <input id="emergencyPhoneSec2" type="tel" name="emergencyPhoneSec2"
                                                    class="form-control phoneLegthControl"
                                                    onKeyUp="requiredPhoneNumber('emergencyPhoneSec2')"
                                                    value="{{ $emergency->emergencySecPhone2 }}" />
                                            </td>
                                        </tr>

                                    </div>

                                </table>

                                <div class="text-center py-3">
                                    <button type="submit" form="profilePersonalEmergency"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                    <button type="button" class="btn btn-secondary btn-rounded"
                                                            aria-label="close" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
                <!--/.Content-->
            </div>
        </div>
        {{-- Personal Information modal ends here --}}

        {{-- Bank Information starts here --}}
        <div class="modal fade" id="modalPersonalBank" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog cascading-modal modal-avatar modal-sm" role="document">
                <!--Content-->
                <div class="modal-content modalstructure">

                    <!--Header-->
                    <div class="modal-header">
                        <img src="/images/{{ $AuthUser->avatar }}" alt="avatar"
                            class="rounded-circle img-responsive imagecenter" style="height: 100px; width: 100px; " />
                        <div class="myIdentity">
                            <h6 class="mt-1 mb-2"> <b>{{ $AuthUser->userType }}</b> </h6>
                            <h6 class="mt-1 mb-2"> <i>Employee ID :EDC00{{ $AuthUser->id }}</i> </h6>
                        </div>
                        <div class="myIdentityLeft">
                            <h4 class="mt-1 mb-2">{{ $AuthUser->userName }}</h4>
                            <h6 class="mt-1 mb-2"> <i>{{ config('app.name') }}</i> </h6>

                        </div>
                    </div>
                    <!--Body-->

                    <div class="modal-body text-center mb-1">
                        <div class="bottomMargin">

                        </div>
                        <div class="modal-header">

                        </div>

                        <div class="md-form ml-0 mr-0">
                            <form method="POST" action="{{ url('profilePersonalBank/' . $AuthUser->id) }}"
                                id="profilePersonalBankInfo" enctype="multipart/form-data">
                                @csrf
                                @method('POST')
                                <table style="width:100%">
                                    <div class="form-group row">
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>UserName</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Name"
                                                    name="profileUsernameBank" id="profileUsernameBank"
                                                    value="{{ $AuthUser->userName }}"
                                                    onKeyUp="requiredCharacterNumberDash('profileUsernameBank')"
                                                    readonly />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Bank Name</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Bank Name"
                                                    name="profileNameBank" id="profileNameBank"
                                                    value="{{ $panno->bankName }}"
                                                    onKeyUp="requiredCharacterNumberDash('profileNameBank')" required />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Branch</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Bank Branch"
                                                    name="branchBank" id="branchBank" value="{{ $panno->bankBranch }}"
                                                    onKeyUp="requiredCharacterNumberDash('branchBank')" required />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Account No
                                                    </b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text"
                                                    placeholder="Bank Account Number" name="accountNoBranch"
                                                    id="accountNoBranch" value="{{ $panno->bankAcc }}"
                                                    onKeyUp="requiredCharacterNumberDash('accountNoBranch')" required />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>PAN No </b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Enter PAN No"
                                                    name="PANNoBranch" id="PANNoBranch" value="{{ $panno->bankPan }}"
                                                    onKeyUp="requiredCharacterNumberDash('PANNoBranch')" required />
                                            </td>
                                        </tr>
                                    </div>
                                </table>
                                <div class="text-center py-3">
                                    <button type="submit" form="profilePersonalBankInfo"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                    <button type="button" class="btn btn-secondary btn-rounded"
                                                            aria-label="close" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
                <!--/.Content-->
            </div>
        </div>
        {{-- Bank Information starts here --}}
        {{-- Family Info starts here --}}
        <div class="modal fade" id="modalPersonalFamily" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog cascading-modal modal-avatar modal-sm" role="document">
                <!--Content-->
                <div class="modal-content modalstructure">

                    <!--Header-->
                    <div class="modal-header">
                        <img src="/images/{{ $AuthUser->avatar }}" alt="avatar"
                            class="rounded-circle img-responsive imagecenter" style="height: 100px; width: 100px; " />
                        <div class="myIdentity">
                            <h6 class="mt-1 mb-2"> <b>{{ $AuthUser->userType }}</b> </h6>
                            <h6 class="mt-1 mb-2"> <i>Employee ID :EDC00{{ $AuthUser->id }}</i> </h6>
                        </div>
                        <div class="myIdentityLeft">
                            <h4 class="mt-1 mb-2">{{ $AuthUser->userName }}</h4>
                            <h6 class="mt-1 mb-2"> <i>{{ config('app.name') }}</i> </h6>

                        </div>
                    </div>
                    <!--Body-->

                    <div class="modal-body text-center mb-1">
                        <div class="bottomMargin">

                        </div>
                        <div class="modal-header">

                        </div>

                        <div class="md-form ml-0 mr-0">
                            <form method="POST" action="{{ url('/profilePersonalFamily') }}" id="profileFamily"
                                enctype="multipart/form-data">
                                @csrf
                                @method('POST')
                                <table style="width:100%">
                                    <div class="form-group row">
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>UserName</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Name"
                                                    name="profileFamilyUsername" id="profileFamilyUsername"
                                                    value="{{ $AuthUser->userName }}"
                                                    onKeyUp="requiredCharacterNumberDash('profileFamilyUsername')"
                                                    readonly />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Name</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Name"
                                                    name="profilefamilyName" id="profilefamilyName"
                                                    onKeyUp="requiredCharacterNumberDash('profilefamilyName')" required />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Relation</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Relation"
                                                    name="profileFamilyRelation" id="profileFamilyRelation"
                                                    onKeyUp="requiredCharacterNumberDash('profileFamilyRelation')"
                                                    required />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>DOB</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <label><input class="form-control phoneLegthControl" type="date"
                                                        id="dateOfBirthFamily" name="dateOfBirthFamily"
                                                        onKeyUp="requiredOnly('dateOfBirthFamily')" required>
                                                </label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Phone No</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input id="familyPhone" type="tel" name="phoneFamily"
                                                    class="form-control phoneLegthControl"
                                                    onKeyUp="requiredPhoneNumber('familyPhone')" required />
                                            </td>
                                        </tr>
                                    </div>
                                </table>
                                <div class="text-center py-3">
                                    <button type="submit" form="profileFamily"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                    <button type="button" class="btn btn-secondary btn-rounded"
                                                            aria-label="close" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
                <!--/.Content-->
            </div>
        </div>
        {{-- Family info ends here --}}
        {{-- Education info starts here --}}
        <div class="modal fade" id="modalPersonalEducation" tabindex="-1" role="dialog"
            aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog cascading-modal modal-avatar modal-sm" role="document">
                <!--Content-->
                <div class="modal-content modalstructure">

                    <!--Header-->
                    <div class="modal-header">
                        <img src="/images/{{ $AuthUser->avatar }}" alt="avatar"
                            class="rounded-circle img-responsive imagecenter" style="height: 100px; width: 100px; " />
                        <div class="myIdentity">
                            <h6 class="mt-1 mb-2"> <b>{{ $AuthUser->userType }}</b> </h6>
                            <h6 class="mt-1 mb-2"> <i>Employee ID :EDC00{{ $AuthUser->id }}</i> </h6>
                        </div>
                        <div class="myIdentityLeft">
                            <h4 class="mt-1 mb-2">{{ $AuthUser->userName }}</h4>
                            <h6 class="mt-1 mb-2"> <i>{{ config('app.name') }}</i> </h6>

                        </div>
                    </div>
                    <!--Body-->

                    <div class="modal-body text-center mb-1">
                        <div class="bottomMargin">

                        </div>
                        <div class="modal-header">

                        </div>

                        <div class="md-form ml-0 mr-0">
                            <form method="POST" action="{{ url('/profilePersonalEducation') }}" id="profileEducation"
                                enctype="multipart/form-data">
                                @csrf
                                @method('POST')
                                <table style="width:100%">
                                    <div class="form-group row">
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>UserName</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Username"
                                                    name="profileEducation" id="profileEducation"
                                                    value="{{ $AuthUser->userName }}"
                                                    onKeyUp="requiredCharacterNumberDash('profileEducation')" readonly />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Degree</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text"
                                                    placeholder="Degree eg: Bachelor" name="profileEduDegree"
                                                    id="profileEduDegree"
                                                    onKeyUp="requiredCharacterNumberDash('profileEduDegree')" required />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Colleges /
                                                        University</b>
                                                </label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text"
                                                    placeholder="University/College Name/School/Institute"
                                                    name="profileUniversity" id="profileUniversity"
                                                    onKeyUp="requiredCharacterNumberDash('profileUniversity')" required />
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Stream</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text"
                                                    placeholder="Stream eg: Computer Science" name="profileEduStream"
                                                    id="profileEduStream"
                                                    onKeyUp="requiredCharacterNumberDash('profileEduStream')" required />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Start
                                                        Date</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>

                                            <td>
                                                <input id="eduYearFrom" type="month" name="eduYearFrom"
                                                    class="form-control phoneLegthControl"
                                                    onKeyUp="requiredOnly('eduYearFrom')" required />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>End Date</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>

                                            <td>
                                                <input id="eduYearTo" type="month" name="eduYearTo"
                                                    class="form-control phoneLegthControl"
                                                    onKeyUp="requiredOnly('eduYearTo')" required />
                                            </td>
                                        </tr>
                                    </div>
                                </table>
                                <div class="text-center py-3">
                                    <button type="submit" form="profileEducation"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                    <button type="button" class="btn btn-secondary btn-rounded"
                                                            aria-label="close" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
                <!--/.Content-->
            </div>
        </div>
        {{-- Education info ends here --}}
        {{-- Experience Starts here --}}
        <div class="modal fade" id="modalPersonalExperience" tabindex="-1" role="dialog"
            aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog cascading-modal modal-avatar modal-sm" role="document">
                <!--Content-->
                <div class="modal-content modalstructure">

                    <!--Header-->
                    <div class="modal-header">
                        <img src="/images/{{ $AuthUser->avatar }}" alt="avatar"
                            class="rounded-circle img-responsive imagecenter" style="height: 100px; width: 100px; " />
                        <div class="myIdentity">
                            <h6 class="mt-1 mb-2"> <b>{{ $AuthUser->userType }}</b> </h6>
                            <h6 class="mt-1 mb-2"> <i>Employee ID :EDC00{{ $AuthUser->id }}</i> </h6>
                        </div>
                        <div class="myIdentityLeft">
                            <h4 class="mt-1 mb-2">{{ $AuthUser->userName }}</h4>
                            <h6 class="mt-1 mb-2"> <i>{{ config('app.name') }}</i> </h6>

                        </div>
                    </div>
                    <!--Body-->

                    <div class="modal-body text-center mb-1">
                        <div class="bottomMargin">

                        </div>
                        <div class="modal-header">

                        </div>

                        <div class="md-form ml-0 mr-0">
                            <form method="POST" action="{{ url('/profilePersonalExperience') }}"
                                id="profileExperience" enctype="multipart/form-data">
                                @csrf
                                @method('POST')
                                <table style="width:100%">
                                    <div class="form-group row">
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>UserName</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Username"
                                                    name="profileExperience" id="profileExperience"
                                                    value="{{ $AuthUser->userName }}"
                                                    onKeyUp="requiredCharacterNumberDash('profileExperience')" readonly />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Company
                                                        Name</b>
                                                </label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text"
                                                    placeholder="Organization Name" name="profileOrganization"
                                                    id="profileOrganization"
                                                    onKeyUp="requiredCharacterNumberDash('profileOrganization')"
                                                    required />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Job Title</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text"
                                                    placeholder="Position eg: Software Developer" name="profilePosition"
                                                    id="profilePosition"
                                                    onKeyUp="requiredCharacterNumberDash('profilePosition')" required />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Currently
                                                        Employed
                                                        <span class="text-danger">
                                                        </span></label>
                                            </td>
                                            <td>
                                                <label><input type="radio" id="currentEmployee" name="currentEmployee"
                                                        value="yes">
                                                    Yes</label>
                                                &nbsp; &nbsp;
                                                <label><input type="radio" id="currentEmployee" name="currentEmployee"
                                                        value="no" checked>
                                                    No</label> &nbsp; &nbsp;
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label" style="font-size: 1.1em; "> <b>Join
                                                        Date</b>
                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>

                                            <td>
                                                <input id="expYearFrom" type="month" name="expYearFrom"
                                                    class="form-control phoneLegthControl"
                                                    onKeyUp="requiredOnly('expYearFrom')" required />
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <label class="col-form-label no expYearToClass"
                                                    style="font-size: 1.1em; "> <b>Ending
                                                        Date</b>
                                                    <span class="text-danger">
                                                    </span></label>
                                            </td>

                                            <td>
                                                <input id="expYearTo" type="month" name="expYearTo"
                                                    class="form-control phoneLegthControl no expYearToClass"
                                                    onKeyUp="requiredOnly('expYearTo')" />
                                            </td>
                                        </tr>
                                    </div>
                                </table>
                                <div class="text-center py-3">
                                    <button type="submit" form="profileExperience"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                    <button type="button" class="btn btn-secondary btn-rounded"
                                                            aria-label="close" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
                <!--/.Content-->
            </div>
        </div>
        <div class="modal fade" id="ChangePassword" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        Change Password
                    </div>
                    <div class="modal-body">
                        <form action="/changePassword" method="post">
                            @csrf
                            @method("PUT")
                            <div class="form-group">
                                <div class="col">
                                    <label for="" class="form-label">Old Password</label>
                                    <input type="password" name="oldPassword" class="form-control" >
                                    @error('oldPassword')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                    <br>
                                    <label for="" class="form-label">New Password</label>
                                    <input type="password" name="newpassword" class="form-control" >
                                    @error('newpassword')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label for="" class="form-label">Confirm Password</label>
                                    <input type="password" name="newpassword_confirmation" class="form-control">
                                </div>
                            </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" id="closePassword" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit"  class="btn btn-primary" data-dismiss="modal">Update</button>
                    </form>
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
            $(document).ready(function() {
                @if (session('status'))
                    $('#success').modal('show');
            @endif
            $('#closeAlert').click(function() {
                    $('#success').modal('hide');
            });
                @if ($errors->has('oldPassword')||$errors->has('newpassword')||$errors->has('newpassword_confirmation'))
                $('#ChangePassword').modal('show');
                @endif
                $('#personalInf').click(function() {
                if (document.getElementById('maritalStatus1').checked) {

                    var inputValue = $('input[type="radio"]').attr("value");
                    var targetBox = $("." + inputValue);
                    $(".hideOrSHowlabel").not(targetBox).hide();
                    $(targetBox).show();

                } else if (document.getElementById('maritalStatus2').checked) {
                    //Female radio button is checked
                }
            });
                // Prepare the preview for profile picture
                $("#wizard-picture").change(function() {
                    readURL(this);
                });
                $('input[type="radio"]').click(function() {
                    var inputValue = $(this).attr("value");
                    var targetBox = $("." + inputValue);
                    $(".hideOrSHowlabel").not(targetBox).hide();
                    $(targetBox).show();
                });
                $('input[type="radio"]').click(function() {
                    var inputValue = $(this).attr("value");
                    var targetBox = $("." + inputValue);
                    $(".expYearToClass").not(targetBox).hide();
                    $(targetBox).show();
                });
            });

            function readURL(input) {
                if (input.files && input.files) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('#wizardPicturePreview').attr('src', e.target.result).fadeIn('slow');
                    }
                    reader.readAsDataURL(input.files);
                }
            }
        </script>
        <script src="https://code.iconify.design/iconify-icon/1.0.0-beta.3/iconify-icon.min.js"></script>
    @endsection
