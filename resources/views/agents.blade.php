@extends('layouts.main')
@section('mainContainer')

    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-user'></i>
                        </span> Agents
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Agents</li>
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
                                    id="add-task" data-bs-toggle="modal" data-bs-target="#agent_account">Add Agent Account</button>
                                <button
                                    class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                    id="add-task" data-bs-toggle="modal" data-bs-target="#add_agent">New
                                    Agent</button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

{{-- {{$error}} --}}
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-0">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-nowrap custom-table mb-0 customDatatable">
                                    <thead>
                                        <tr>
                                            <th>Agent Id</th>
                                            <th>Agent Name</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>Website</th>
                                            <th>Branch</th>
                                            <th>Added By</th>
                                            <th>Linked user</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($agent as $agents )

                                        <tr>

                                            <td>
                                               {{"AG".sprintf("%04d",$agents->id)}}
                                            </td>
                                            <td>{{$agents->name}}</td>
                                            <td>
                                                {{$agents->phone}}
                                            </td>
                                            <td>{{$agents->email}}</td>
                                            <td> <a href="{{$agents->website}}">
                                                {{$agents->website}}
                                            </a>
                                            </td>
                                            <td>{{$agents->branch}}</td>
                                            <td>{{$agents->addedBy}}</td>
                                            <td><span class="badge badge-primary badge-sm">{{$agents->linkeduser}}</span></td>
                                            <td class="text-center">
                                                <div class="dropdown dropdown-action">
                                                    <a href="" class="action-icon dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                            class='bx bx-dots-vertical-rounded'></i></a>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                        <button class="dropdown-item viewAgent" value="{{$agents->id}}" data-bs-toggle="modal" data-bs-target="#view_modal">View</button>
                                                        <button class="dropdown-item editAgent" value="{{$agents->id}}" data-bs-toggle="modal" data-bs-target="#edit_agent">Edit</button>
                                                        <button class="dropdown-item deleteAgent" value="{{$agents->id}}" data-bs-toggle="modal" data-bs-target="#deleteagents">Delete</button>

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

<div class="modal fade right" id="agent_account" tabindex="-1" role="dialog" aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center">Agent Account</h4>
                <button class="btn-close xs-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <form action="/agentAccount" method="post">
                        @csrf
                        <h4>Agent Details</h4>
                        <div class="bg-light bg-gradient mb-2">

                            <div class="row ms-1 me-1">
                                <div class="col">
                                    <span>Id :</span>&nbsp;<span class="agentId"></span>
                                </div>
                                <div class="col">
                                    <span>Name :</span>&nbsp;<span class="agentName"></span>
                                </div>
                            </div>
                            <div class="row ms-1 me-1 ">
                                <div class="col">
                                    <span>Phone :</span>&nbsp;<span class="agentPhone"></span>
                                </div>
                                <div class="col">
                                    <span>Email :</span>&nbsp;<span class="agentEmail"></span>
                                </div>
                            </div>
                            <div class="row ms-1 me-1 ">
                                <div class="col">
                                    <span>Branch :</span>&nbsp;<span class="agentBranch"></span>
                                </div>
                                <div class="col">
                                    <span>Website :</span>&nbsp;<span class="agentWebsite"></span>
                                </div>
                            </div>
                        </div>
                        <h4>Account Information</h4>
                        <div class="form-group row">
                            <input type="hidden" name="id" class="agentId">
                            <input type="hidden" name="phone" class="agentPhone">
                            <input type="hidden" name="email" class="agentEmail">
                            <input type="hidden" name="street" class="agentstreet">
                            <input type="hidden" name="subrub" class="agentsubrub">
                            <input type="hidden" name="state" class="agentstate">
                            <input type="hidden" name="postcode" class="agentpostcode">
                            <input type="hidden" name="country" class="agentcountry">
                            <div class="form-group row">
                                <div class="col-sm">
                                    <label class="col-form-label"> First Name <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" type="text" name="Fname"
                                        placeholder="First Name" value="{{ old('Fname') }}">
                                    @error('Fname')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-sm">
                                    <label class="col-form-label">Middle Name</label>
                                    <input class="form-control" type="text" name="Mname"
                                        placeholder="Middle Name (if any)" value="{{ old('Mname') }}">
                                </div>
                                <div class="col-sm">
                                    <label class="col-form-label">Last Name <span class="text-danger">*</span></label>
                                    <input class="form-control" type="text" name="Lname"
                                        placeholder="Last Name" value="{{ old('Lname') }}">
                                    @error('Lname')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                            <div class="col">
                                <label for="" class="form-label">Agent</label>
                                <select name="agents" id="agentselect" class="form-control" >

                                    <option value="">Select Agent</option>
                                    @foreach ($agent as $Agentsitem )
                                    <option value="{{$Agentsitem->id}}">{{$Agentsitem->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" id=""  value="{{ old('username') }}" class="form-control">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col">
                                <label for="" class="form-label">Password</label>
                                <input type="password" class="form-control" name="password"  value="{{ old('password') }}">
                            </div>
                            <div class="col">
                                <label for="" class="form-label">Sex</label><br>
                                <input type="radio" name="sex" class="me-1" id="" value="male"
                                @if(  old('sex') == 'male')
                                checked
                                @elseif (old('sex') == 'female')
                                @else
                                checked
                                @endif
                                ><label for="">Male</label>
                                <input type="radio" name="sex" class="me-1" id="" value="female"
                                @if(old('sex') == 'female')
                                checked
                                @endif
                                ><label for="">Female</label>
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
    <div class="modal right fade" id="add_agent" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Agent</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="/agent">
                                @csrf
                                <h4> Agent Details</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="name" 
                                            placeholder="Agent Name" onKeyUp="requiredAndCharacterInput('name')" required>
                                            <span class="text-danger">
                                             @error('name')
                                                {{ $message }}
                                                @enderror
                                            </span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Phone Number <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="tel" name="phone" 
                                            placeholder="Phone Number" onKeyUp="requiredPhoneNumber('phone')" required/>
                                        @error('phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Email <span class="text-danger">*</span></label>
                                        <input class="form-control" type="email" name="email" placeholder="Email " required>
                                        @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Website </label>
                                        <input class="form-control" type="text" name="website" placeholder="Website" onKeyUp="webiteValidate('website')">
                                        @error('website')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Agent commission <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="commission"
                                            placeholder="commission ">
                                        @error('commission')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> branch <span class="text-danger">*</span></label>
                                        <select class="form-control" name="branch">
                                            <option value="Head Office">Head Office</option>
                                            @foreach ($branch as $branches)
                                                    <option value="{{$branches->name}}">{{$branches->name}}</option>

                                                    @endforeach
                                        </select>
                                        @error('branch')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>

                                <h4>Address Information</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Street <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="street" placeholder="Street">
                                        @error('street')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Subrub<span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="subrub" placeholder="subrub">
                                        @error('subrub')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> state <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="state" placeholder="state">
                                        @error('state')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Postcode <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="postcode"
                                            placeholder="Postcode">
                                        @error('postcode')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Country</label>
                                        <select class="form-control" name="country">
                                            @foreach ($country as $countryitem)
                                            <option value="{{$countryitem->name}}">{{$countryitem->name}}</option>
                                        @endforeach
                                        </select>
                                        @error('country')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <h4>Invoice To</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Invoice To <span
                                                class="text-danger"></span></label>
                                        <input class="form-control" type="text" name="invoice"
                                            placeholder="Invoice To">
                                        @error('invoice')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <h4>Agent Information</h4>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label class="col-form-label">Agent Description </label>
                                        <textarea class="form-control" rows="3" name="description" placeholder="Description"></textarea>
                                        @error('description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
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
    <div class="modal right fade" id="edit_agent" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Edit Agent</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="/updateAgent">
                                @csrf
                                @method('PUT')
                                <h4> Agent Details</h4>
                                <input type="hidden" name="id" id="id"  value="{{old('id')}}">
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Name <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="nameEdit" id="name" placeholder="Agent Name"  value="{{old('nameEdit')}}">
                                        @error('nameEdit')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Phone Number <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="number" name="phoneEdit" id="phone"
                                            placeholder="Phone Number"  value="{{old('phoneEdit')}}">
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Email <span class="text-danger">*</span></label>
                                        <input class="form-control" type="email" name="emailEdit" id="email" placeholder="Email"  value="{{old('emailEdit')}}">
                                        @error('emailEdit')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Website </label>
                                        <input class="form-control" type="text" name="websiteEdit" id="website" placeholder="Website"  value="{{old('websiteEdit')}}">
                                        @error('websiteEdit')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Agent commission <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="commissionEdit" id="commission"
                                            placeholder="commission "  value="{{old('commissionEdit')}}">
                                            @error('commissionEdit')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> branch <span class="text-danger">*</span></label>
                                        <select class="form-control" name="branch" id="branchEdit">
                                            <option value="Head Office">Head Office</option> 
                                            @foreach ($branch as $branch)
                                                <option value="{{ $branch->name }}">{{ $branch->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('branchEdit')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror

                                    </div>
                                </div>
                                <h4>Address Information</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Street <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="streetEdit" id="street" placeholder="Street"  value="{{old('streetEdit')}}">
                                        @error('streetEdit')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Subrub<span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="subrubEdit" id="subrub" placeholder="subrub"  value="{{old('subrubEdit')}}">
                                        @error('subrubEdit')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> state <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="stateEdit" id="state" placeholder="state "  value="{{old('stateEdit')}}">
                                        @error('stateEdit')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Postcode <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="postcodeEdit" id="postcode"
                                            placeholder="Postcode"  value="{{old('postcodeEdit')}}">
                                            @error('postcodeEdit')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Country</label>
                                        <select class="form-control" name="countryEdit" id="country" >
                                            @foreach ($country as $country)
                                            <option value="{{$country->name}}">{{$country->name}}</option>
                                        @endforeach
                                        </select>
                                        @error('countryEdit')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    </div>
                                </div>
                                <h4>Invoice To</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Invoice To <span
                                                class="text-danger"></span></label>
                                        <input class="form-control" type="text" name="invoice" id="invoice"
                                            placeholder="Invoice To" value="{{old('invoice')}}">
                                    </div>
                                </div>
                                <h4>Agent Information</h4>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label class="col-form-label">Agent Description </label>
                                        <textarea class="form-control" rows="3" name="description" id="description" placeholder="Description" value="{{old('description')}}"></textarea>
                                    </div>
                                </div>

                                <div class="text-center py-3">
                                    <button type="submit"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                 <button type="button" id="colseaction" class="btn btn-secondary btn-rounded"
                                            aria-label="close" data-bs-dismiss="modal">Cancel</button>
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
    <div class="modal fade " id="deleteagents" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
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

    <div class="modal fade" id="view_modal" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Details</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal" ></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col">
                            <div class="card" style="width: 18rem;">
                                <div class="card-body">
                                    <h5 class="card-title position-relative Agent-name"
                                        style="border-bottom: 4px solid rgb(17, 17, 185); padding-bottom:20px;"></h5>
                                    <ul Class="list-group list-group-flush">
                                        <li class="list-group-item"
                                            style="display: flex; flex-direction:row; align-items:center;"><i
                                                class='bx bx-building me-2' style="font-size: 20px;"></i> <span
                                                style="display: flex; flex-direction:column; font-size:18px;"> Agent Id
                                                <span style="color: gray; font-size:14px; "
                                                    class="Agent-id"></span></span>
                                        </li>
                                        <li class="list-group-item"
                                            style="display: flex; flex-direction:row; align-items:center;"><i
                                                class='bx bxs-calendar me-2' style="font-size: 20px;"></i><span
                                                style="display: flex; flex-direction:column; font-size:18px;"> Created At
                                                <span
                                                    style="color: gray; font-size:14px; "class="Agent-created"></span></span>
                                        </li>
                                        <li class="list-group-item"
                                            style="display: flex; flex-direction:row; align-items:center;"><i
                                                class='bx bx-file me-2' style="font-size: 20px;"></i> <span
                                                style="display: flex; flex-direction:column; font-size:18px;"> Description
                                                <span
                                                    style="color: gray; font-size:14px; "class="Agent-description"></span></span>
                                        </li>


                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="row">
                                <div class="col">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title position-relative"
                                                style="border-bottom: 4px solid rgb(17, 17, 185); padding-bottom:20px;">
                                                Company details<span class="position-absolute top-0 end-0 ">
                                                    <button class="btn btn-primary editAgent Agent-Id" data-bs-toggle="modal" data-bs-target="#edit_agent"><i
                                                            class='bx bxs-edit'></i></button></span></h5>
                                            <ul Class="list-group list-group-flush">
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style="font-size:18px;"> Agent Id
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Agent-id"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"><span
                                                        style=" font-size:18px;"> Agent Name
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Agent-name"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style=" font-size:18px;">Phone Number
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Agent-phone"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style=" font-size:18px;">Email
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Agent-email"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style=" font-size:18px;">Website
                                                        <span style="color: gray; font-size:14px; "><a href=""
                                                                class="Agent-website"></a></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style=" font-size:18px;">Invoice To
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Invoice-to"></span></span>
                                                </li>


                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title position-relative"
                                                style="border-bottom: 4px solid rgb(17, 17, 185); padding-bottom:20px;">
                                                Address details</h5>
                                            <ul Class="list-group list-group-flush">
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style="font-size:18px;"> Street
                                                        <span style="color: gray; font-size:14px;"
                                                            class="Agent-street"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"><span
                                                        style=" font-size:18px;"> Subrub
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Agent-subrub"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style=" font-size:18px;">Postcode
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Agent-postcode"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style=" font-size:18px;">state
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Agent-state"></span></span>
                                                </li>
                                                <li class="list-group-item"
                                                    style="display: flex; flex-direction:row; align-items:center;"> <span
                                                        style=" font-size:18px;">country
                                                        <span style="color: gray; font-size:14px; "
                                                            class="Agent-country"></span></span>
                                                </li>




                                            </ul>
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
    <script>
        $(document).ready(function(){
            @if ($errors->has('name')||$errors->has('phone')||$errors->has('email')||$errors->has('website')||$errors->has('commission')||$errors->has('branch')||$errors->has('street')||$errors->has('subrub')||$errors->has('country')||$errors->has('postcode')||$errors->has('state'))
            $('#add_agent').modal('show');
            @endif
            @if ($errors->has('nameEdit')||$errors->has('phoneEdit')||$errors->has('emailEdit')||$errors->has('websiteEdit')||$errors->has('commissionEdit')||$errors->has('branchEdit')||$errors->has('streetEdit')||$errors->has('subrubEdit')||$errors->has('countryEdit')||$errors->has('postcodeEdit')||$errors->has('stateEdit'))
            $('#edit_agent').modal('show');
            @endif
            @if (session('status'))
                $('#success').modal('show');
            @endif
            @if(session('show'))
            $('#add_agent').modal('show');
            @endif
            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            });
            $('#closeDelete').click(function() {
                $('#deleteagents').modal('hide');
            });
            //for deleting agent
            $('.deleteAgent').click(function() {

            $("#deletebutton").attr("href", "/agentDelete/" + $(this).val());

            });
            // fetching data for edit agent using ajax
            $('.editAgent').click(function(){
                $.ajax({
                    type:"GET",
                    url:'/editAgent/'+ $(this).val(),
                    success: function(response){
                        $('#name').val(response.agent.name);
                        $('#email').val(response.agent.email);
                        $('#id').val(response.agent.id);
                        $('#phone').val(response.agent.phone);
                        $('#website').val(response.agent.website);
                        $('#branch').val(response.agent.branch);
                        $('#commission').val(response.agent.commission);
                        $('#street').val(response.agent.street);
                        $('#subrub').val(response.agent.subrub);
                        $('#state').val(response.agent.state);
                        $('#postcode').val(response.agent.postcode);
                        $('#country').val(response.agent.country);
                        $('#invoice').val(response.agent.invoice);
                        $('#description').val(response.agent.description);
                    }
                })
            });
            $('#agentselect').change(function(){
                if($(this).val() == ""){
                    $('.agentId').text('');
                    $('.agentId').val('');
                        $('.agentName').text('');
                        $('.agentPhone').text('');
                        $('.agentEmail').text('');
                        $('.agentWebsite').text('');
                        $('.agentBranch').text('');
                        $('.agentName').val('');
                        $('.agentPhone').val('');
                        $('.agentEmail').val('');
                        $('.agentstreet').val('');
                        $('.agentsubrub').val('');
                        $('.agentstate').val('');
                        $('.agentpostcode').val('');
                        $('.agentcountry').val('');
                }else{


                $.ajax({
                    type:"GET",
                    url:'/editAgent/'+ $(this).val(),
                    success: function(response){
                        $('.agentId').text(response.agent.id);
                        $('.agentId').val(response.agent.id);
                        $('.agentName').text(response.agent.name);
                        $('.agentPhone').text(response.agent.phone);
                        $('.agentEmail').text(response.agent.email);
                        $('.agentWebsite').text(response.agent.website);
                        $('.agentBranch').text(response.agent.branch);
                        $('.agentName').val(response.agent.name);
                        $('.agentPhone').val(response.agent.phone);
                        $('.agentEmail').val(response.agent.email);
                        $('.agentstreet').val(response.agent.street);
                        $('.agentsubrub').val(response.agent.subrub);
                        $('.agentstate').val(response.agent.state);
                        $('.agentpostcode').val(response.agent.postcode);
                        $('.agentcountry').val(response.agent.country);

                    }
                });
            }
            });
            $('.viewAgent').click(function(){
                $.ajax({
                    type:"GET",
                    url:'/editAgent/'+ $(this).val(),
                    success: function(response){
                        $('.Agent-id').text(response.agent.id);
                        $('.Agent-Id').val(response.agent.id);
                        $('.Agent-name').text(response.agent.name);
                        $('.Agent-phone').text(response.agent.phone);
                        $('.Agent-email').text(response.agent.email);
                        $('.Agent-website').text(response.agent.website);
                        $('.Agent-branch').text(response.agent.branch);
                        $('.Agent-street').text(response.agent.street);
                        $('.Agent-subrub').text(response.agent.subrub);
                        $('.Agent-state').text(response.agent.state);
                        $('.Agent-postcode').text(response.agent.postcode);
                        $('.Agent-country').text(response.agent.country);
                        $('.Agent-description').text(response.agent.description);
                        $('.Invoice-to').text(response.agent.invoice);
                        $('.Agent-created').text(new Date(response.agent.created_at));

                    }
                });
            });

        });
    </script>
@endsection
