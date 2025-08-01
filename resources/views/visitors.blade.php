@extends('layouts.main')
@section('mainContainer')
    <!-- Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Delete Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="category_delete_id" id="category_id" value="DELETE">
                    <h5>Are you sure you want to delete this user?</h5>
                </div>
                <div class="modal-footer">
                    <a href="usersDelete/" type="submit" class="btn btn-danger">Delete</a>
                </div>
            </div>
        </div>
    </div>

    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                @if ($errors->any())
                    <h5 style="color: red;">{{ $errors->first() }}</h5>
                @endif
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-user'></i>
                        </span> Visitors
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active">Visitors</li>
                    </ul>
                </div>
            </div>

            <div class="page-header pt-3 mb-0 ">
                <div class="row">
                    <div class="col text-end">
                        <ul class="list-inline-item ps-0">
                            <li class="list-inline-item">
                                <button
                                    class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                    id="add-task" data-bs-toggle="modal" data-bs-target="#add_users">New
                                    Visitor</button>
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
                                <table class="table table-striped table-nowrap custom-table mb-0" id="datatable">
                                    <thead>
                                        <th><label class="container-checkbox">
                                                <input type="checkbox" name="category_all" class="select_all">
                                                <span class="checkmark"></span>
                                            </label>
                                        </th>
                                        <th class='hideme'>ID</th>
                                        <th>Full Name</th>
                                        <th>Email</th>
                                        <th>Phone Number</th>
                                        <th>Check In Date</th>
                                        <th>Check Out Date</th>
                                        <th>Comments</th>
                                        <th>Branch</th>
                                        <th>Visitor Type</th>
                                        <th>Address</th>
                                        <th class='hideme'>Postcode</th>
                                        <th class='hideme'>Country</th>
                                        <th class='hideme'>Phone Number</th>
                                        {{-- <th class='hideme'>category</th> --}}
                                        <th>Action</th>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $row)
                                            <tr>
                                                <td class="text-start checkbox">
                                                    <label class="container-checkbox">
                                                        <input type="checkbox">
                                                        <span class="checkmark"></span>
                                                    </label>
                                                </td>

                                                <td class='hideme'> {{ $row['id'] }} </td>
                                                <td>{{ $row['firstName'] }} {{ $row['middleName'] }} {{ $row['lastName'] }}
                                                </td>
                                                <td>{{ $row['email'] }} </td>
                                                <td>{{ $row['phoneNumber'] }} </td>
                                                <td>{{ $row['checkinDate'] }} </td>
                                                <td>{{ $row['checkoutDate'] }} </td>
                                                <td>{{ $row['comments'] }} </td>
                                                <td>{{ $row['branch'] }} </td>
                                                <td>{{ $row['visitorType'] }} </td>
                                                <td>{{ $row['street'] }} {{ $row['district'] }} {{ $row['state'] }}</td>
                                                <td class='hideme'>{{ $row['postCode'] }} </td>
                                                <td class='hideme'>{{ $row['country'] }} </td>
                                                <td class='hideme'>{{ $row['phoneNumber'] }} </td>
                                                {{-- <td class='hideme'>{{$row['category']}} </td> --}}
                                                <td class="text-center">
                                                    <div class="dropdown dropdown-action">
                                                        <a href="" class="action-icon dropdown-toggle"
                                                            data-bs-toggle="dropdown" aria-expanded="false"><i
                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                        <div class="dropdown-menu dropdown-menu-right">
                                                            <button type="button" value="{{ $row['id'] }}"
                                                                class="dropdown-item edit-branch" id=""
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#edit_contacts">Edit</button>
                                                            <a class="dropdown-item"
                                                                href="/usersDelete/{{ $row['id'] }}">Delete</a>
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
    <div class="modal right fade" id="add_users" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Visitors</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form action="{{ url('/visitors') }}" method="POST" id="usersForm"
                                enctype="multipart/form-data" onsubmit="return ValidateTextBox();">
                                @csrf
                                <div class="form-group row">
                                    <h4>Personal Details <span class="text-danger"></span></h4>
                                    <table style="width:100%">
                                        <div class="form-group row">
                                            <tr>
                                                <div class="col-sm-12">
                                                    <td>
                                                        <label class="col-form-label" style="font-size: 1.1em; ">
                                                            <b>&nbsp;&nbsp;&nbsp;Full
                                                                Name </b> <span class="text-danger">* &nbsp;
                                                            </span></label>
                                                    </td>
                                                </div>
                                                <div class="col-sm-12">
                                                    <td>
                                                        <input class="form-control" type="text"
                                                            placeholder="First Name" name="firstName" id="firstName"
                                                            onkeyup="checkInput();">
                                                    </td>
                                                </div>
                                                <div class="col-sm-12">
                                                    <td>
                                                        <input class="form-control" type="text"
                                                            placeholder="Middle name (if any)" name="middleName">
                                                    </td>
                                                </div>
                                                <div class="col-sm-12">
                                                    <td>
                                                        <input class="form-control" type="text"
                                                            placeholder="Last name" name="lastName" id="lastName"
                                                            onkeyup="checkInput1();">
                                                    </td>
                                                </div>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                                <div class="form-group row">
                                    <table style="width:100%">
                                        <div class="form-group row">
                                            <th style="width:15%"></th>
                                            <th style="width:35%"></th>
                                            <th style="width:15%"></th>
                                            <th style="width:35%"></th>
                                            <tr>
                                                <div class="col-sm-12">
                                                    <td>
                                                        <label class="col-form-label"
                                                            style="font-size: 1.1em; ">&nbsp;&nbsp;&nbsp; <b>Email</b>
                                                            <span class="text-danger">* &nbsp;&nbsp; </span></label>
                                                    </td>
                                                </div>
                                                <td>
                                                    <input class="form-control" type="email" placeholder="Email"
                                                        name="email" id="email" onkeyup="checkInput2();">
                                                </td>
                                                <td>
                                                    <label class="col-form-label"
                                                        style="font-size: 1.1em; padding-left:30px;"> <b>Phone No</b>
                                                        <span class="text-danger">*</span></label>
                                                </td>
                                                <td>
                                                    <div class="col-sm-12">
                                                        <input id="phone" type="tel" name="phoneNumber"
                                                        class="form-control" onKeyUp="checkInput3()" />
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                                <div class="form-group row">
                                    <table style="width:100%">
                                        <div class="form-group row">
                                            <th style="width:15%"></th>
                                            <th style="width:35%"></th>
                                            <th style="width:15%"></th>
                                            <th style="width:35%"></th>
                                            <tr>
                                                <div class="col-sm-12">
                                                    <td>
                                                        <label class="col-form-label"
                                                            style="font-size: 1.1em; ">&nbsp;&nbsp; <b>CheckInDate</b>
                                                            <span class="text-danger">* </span></label>
                                                    </td>
                                                </div>
                                                <td>
                                                    <input class="form-control" type="date" name="checkinDate"
                                                        id="checkinDate" onchange="checkInput4();">
                                                </td>
                                                <div class="col-sm-12">
                                                    <td>
                                                        <label class="col-form-label"
                                                            style="font-size: 1.1em; "><b>CheckOutDate</b>
                                                            <span class="text-danger">* </span></label>
                                                    </td>
                                                </div>
                                                <td>
                                                    <input class="form-control" type="date" name="checkoutDate"
                                                        id="checkoutDate" onchange="checkInput5();">
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                                <div class="form-group row">
                                    <h4>Branch & Visitor Type</h4>
                                    <table>
                                        <th style="width:20%"></th>
                                        <th style="width:15%"></th>
                                        <th style="width:15%"></th>
                                        <th style="width:15%"></th>
                                        <tr>
                                            <td>
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Visitor Type</b> <span class="text-danger"> * &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td colspan="2">
                                                <select class="form-control" name="userType" id="userType"
                                                    onchange="checkInput7()">
                                                    <option value="">Select Option</option>
                                                    <option>Branch Admin</option>
                                                    <option>staff</option>
                                                    <option>consultant</option>
                                                    <option>Accountant</option>
                                                    <option>Marketing Manager</option>

                                                </select>
                                            </td>
                                            <td>
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Branch</b> <span class="text-danger"> * &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td colspan="2">
                                                <select class="form-control" name="branch" id="branch"
                                                    onchange="checkInput6()">
                                                    <option value="">Select Option</option>
                                                    <option>Head Office</option>
                                                    <option>Branch 1</option>
                                                    <option>Branch 2</option>
                                                    <option>Branch 3</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="form-group row">
                                    <h4>Contact Details</h4>
                                    <table>
                                        <th style="width:15%"></th>
                                        <th style="width:35%"></th>
                                        <th style="width:20%"></th>
                                        <th style="width:30%"></th>
                                        <tr>
                                            <td>
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Street</b> <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="Street Name"
                                                    name="street">
                                            </td>
                                            <td>
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:30px;"> <b>Suburb</b> <span
                                                        class="text-danger"> </span></label>
                                            </td>
                                            <td>
                                                <div class="col-sm-12">
                                                    <input class="form-control" type="text"
                                                        placeholder="Suburb/District" name="district">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>State</b> <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" placeholder="State"
                                                    name="state">
                                            </td>
                                            <td>
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:30px; padding-top:8px;">
                                                    <b>Postcode</b> <span class="text-danger"></span></label>
                                            </td>
                                            <td>
                                                <div class="col-sm-12">
                                                    <input class="form-control" type="text" placeholder="Postcode"
                                                        name="postCode">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Country</b> <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                    </span></label>
                                            </td>
                                            <td>
                                                <select id="country" name="country" class="form-control">
                                                    <option value="">Select Country</option>
                                                    @foreach ($country as $countries)
                                                        <option value="{{ $countries->code }}">{{ $countries->name }}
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
                                    </table>
                                </div>
                                <div class="form-group row">
                                    <h4>Comments</h4>
                                    <table>
                                        <th style="width:15%"></th>
                                        <th style="width:35%"></th>
                                        <th style="width:20%"></th>
                                        <th style="width:30%"></th>
                                        <tr>
                                            <td>
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:30px;"> <b>Comments</b>
                                                </label>
                                            </td>
                                            <td colspan="2">
                                                <textarea class="form-control" rows="6" id="description" placeholder="Comments" name="description"
                                                    onkeyup="return checkInput8();"></textarea>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="text-center py-3">
                                    <button type="submit" form="usersForm"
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
@endsection

@section('scripts')
    <script>
        // For Add Contact Validation
        function checkInput() {
            var myTextBox = document.getElementById('firstName');
            var contents = $('#firstName');
            var value = myTextBox.value;
            if ((value) == "") {
                myTextBox.style.backgroundColor = '#FFCCCC';
                myTextBox.style.borderColor = 'red';
            } else {
                myTextBox.style.borderColor = '#ced4da';
                myTextBox.style.backgroundColor = 'white';
                $(contents).parent().next(".validation").remove();
            }

        }

        function checkInput1() {
            var myTextBox = document.getElementById('lastName');
            var contents = $('#lastName');
            var value = myTextBox.value;
            if ((value) == "") {
                myTextBox.style.backgroundColor = '#FFCCCC';
                myTextBox.style.borderColor = 'red';
            } else {
                myTextBox.style.borderColor = '#ced4da';
                myTextBox.style.backgroundColor = 'white';
                $(contents).parent().next(".validation").remove();
            }

        }

        function checkInput2() {
            var myTextBox = document.getElementById('email');
            var contents = $('#email');
            var value = myTextBox.value;
            if ((value) == "") {
                myTextBox.style.backgroundColor = '#FFCCCC';
                myTextBox.style.borderColor = 'red';
            } else {
                myTextBox.style.borderColor = '#ced4da';
                myTextBox.style.backgroundColor = 'white';
                $(contents).parent().next(".validation").remove();
            }

        }

        function checkInput3() {
            var myTextBox = document.getElementById('phoneNumber');
            var contents = $('#phoneNumber');
            var value = myTextBox.value;
            if ((value) == "") {
                myTextBox.style.backgroundColor = '#FFCCCC';
                myTextBox.style.borderColor = 'red';
            } else {
                myTextBox.style.borderColor = '#ced4da';
                myTextBox.style.backgroundColor = 'white';
                $(contents).parent().next(".validation").remove();
            }

        }

        function checkInput4() {
            var myTextBox = document.getElementById('checkinDate');
            var contents = $('#checkinDate');
            var value = myTextBox.value;
            if ((value) == "") {
                myTextBox.style.backgroundColor = '#FFCCCC';
                myTextBox.style.borderColor = 'red';
            } else {
                myTextBox.style.borderColor = '#ced4da';
                myTextBox.style.backgroundColor = 'white';
                $(contents).parent().next(".validation").remove();
            }

        }

        function checkInput5() {
            var myTextBox = document.getElementById('checkoutDate');
            var contents = $('#checkoutDate');
            var value = myTextBox.value;
            if ((value) == "") {
                myTextBox.style.backgroundColor = '#FFCCCC';
                myTextBox.style.borderColor = 'red';
            } else {
                myTextBox.style.borderColor = '#ced4da';
                myTextBox.style.backgroundColor = 'white';
                $(contents).parent().next(".validation").remove();
            }

        }

        function checkInput6() {
            var myTextBox = document.getElementById('branch');
            var contents = $('#branch');
            var value = myTextBox.value;
            if ((value) == "") {
                myTextBox.style.backgroundColor = '#FFCCCC';
                myTextBox.style.borderColor = 'red';
            } else {
                myTextBox.style.borderColor = '#ced4da';
                myTextBox.style.backgroundColor = 'white';
                $(contents).parent().next(".validation").remove();
            }

        }

        function checkInput7() {
            var myTextBox = document.getElementById('userType');
            var contents = $('#userType');
            var value = myTextBox.value;
            if ((value) == "") {
                myTextBox.style.backgroundColor = '#FFCCCC';
                myTextBox.style.borderColor = 'red';
            } else {
                myTextBox.style.borderColor = '#ced4da';
                myTextBox.style.backgroundColor = 'white';
                $(contents).parent().next(".validation").remove();
            }

        }

        function checkInput8() {
            var myTextBox = document.getElementById('description');
            var contents = $('#description');
            var value = myTextBox.value;
            if ((value) == "") {
                myTextBox.style.backgroundColor = '#FFCCCC';
                myTextBox.style.borderColor = 'red';
            } else {
                myTextBox.style.borderColor = '#ced4da';
                myTextBox.style.backgroundColor = 'white';
                $(contents).parent().next(".validation").remove();
            }

        }

        function ValidateTextBox() {
            var myTextBo = document.getElementById('firstName');
            var content = $('#firstName');
            var myTextBox = document.getElementById('lastName');
            var contents = $('#lastName');
            var myTextBox1 = document.getElementById('email');
            var contents1 = $('#email');
            var myTextBox2 = document.getElementById('phoneNumber');
            var contents2 = $('#phoneNumber');
            var myTextBox3 = document.getElementById('checkinDate');
            var contents3 = $('#checkinDate');
            var myTextBox4 = document.getElementById('checkoutDate');
            var contents4 = $('#checkoutDate');
            var myTextBox5 = document.getElementById('branch');
            var contents5 = $('#branch');
            var myTextBox6 = document.getElementById('userType');
            var contents6 = $('#userType');
            var myTextBox7 = document.getElementById('description');
            var contents7 = $('#description');
            var valid = true;
            if (!$(content).val()) {
                $(content).css('border-color', 'red');
                if ($(content).parent().next(".validation").length == 0) // only add if not added
                {
                    valid = false;
                }
                $(content).focus();
                focusSet = true;
                valid = false;
            }
            if (!$(contents).val()) {
                $(contents).css('border-color', 'red');
                if ($(contents).parent().next(".validation").length == 0) // only add if not added
                {
                    valid = false;
                }
                $(contents).focus();
                focusSet = true;
                valid = false;
            }
            if (!$(contents1).val()) {
                $(contents1).css('border-color', 'red');
                if ($(contents1).parent().next(".validation").length == 0) // only add if not added
                {
                    valid = false;
                }
                $(contents1).focus();
                focusSet = true;
                valid = false;
            }
            if (!$(contents2).val()) {
                $(contents2).css('border-color', 'red');
                if ($(contents2).parent().next(".validation").length == 0) // only add if not added
                {
                    valid = false;
                }
                $(contents2).focus();
                focusSet = true;
                valid = false;
            }
            if (!$(contents3).val()) {
                $(contents3).css('border-color', 'red');
                if ($(contents3).parent().next(".validation").length == 0) // only add if not added
                {
                    valid = false;
                }
                $(contents3).focus();
                focusSet = true;
                valid = false;
            }
            if (!$(contents4).val()) {
                $(contents4).css('border-color', 'red');
                if ($(contents4).parent().next(".validation").length == 0) // only add if not added
                {
                    valid = false;
                }
                $(contents4).focus();
                focusSet = true;
                valid = false;
            }
            if (!$(contents5).val()) {
                $(contents5).css('border-color', 'red');
                if ($(contents5).parent().next(".validation").length == 0) // only add if not added
                {
                    valid = false;
                }
                $(contents5).focus();
                focusSet = true;
                valid = false;
            }
            if (!$(contents6).val()) {
                $(contents6).css('border-color', 'red');
                if ($(contents6).parent().next(".validation").length == 0) // only add if not added
                {
                    valid = false;
                }
                $(contents6).focus();
                focusSet = true;
                valid = false;
            }
            if (!$(contents7).val()) {
                $(contents7).css('border-color', 'red');
                if ($(contents7).parent().next(".validation").length == 0) // only add if not added
                {
                    valid = false;
                }
                $(contents7).focus();
                focusSet = true;
                valid = false;
            }
            return valid;
        };
        // For Add Users Validation Ends Here 

        $(document).ready(function() {
            @if (session('status'))
                $('#success').modal('show');
            @endif
            $('.deleteCategoryBtn').click(function(e) {
                e.preventDefault();
                var category_id = $(this).val();
                $('#category_id').val(category_id);
                $('#deleteModal').modal('show');
            });
        });

        $(document).ready(function() {
            $('#datatable').DataTable();
        });

        $('.select_all').on('change', function() {
            $('.checkbox').prop('checked', $(this).prop("checked"));
        });
        //deselect "checked all", if one of the listed checkbox category is unchecked amd select "checked all" if all of the listed checkbox category is checked
        $('.checkbox').change(function() { //".checkbox" change 
            if ($('.checkbox:checked').length == $('.checkbox').length) {
                $('.select_all').prop('checked', true);
            } else {
                $('.select_all').prop('checked', false);
            }
        });

        $(document).ready(function() {
            var div = document.getElementById('showOrHide');
            div.style.display = 'none';
            $('.select_all').click(function() {
                $('.checkbox').prop('checked', true);
                // $('#datatable_example input[type=checkbox]').prop('checked', true);
            });
        });

        $(document).ready(function() {
            $('#datatable').DataTable({
                dom: 'Bfrtip',
                "bDestroy": true,
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        });

        $('#datatable .hideme').hide();
        $(document).ready(function() {
            // Prepare the preview for profile picture
            $("#wizard-picture").change(function() {
                readURL(this);
            });
        });

        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('#wizardPicturePreview').attr('src', e.target.result).fadeIn('slow');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
