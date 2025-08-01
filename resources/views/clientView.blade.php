@extends('layouts/main')
@section('mainContainer')
    <style>
        .info {
            background-color: #e7f3fe;
            border-left: 6px solid #2196F3;
            height: 100px;
            padding: 20px;
        }

        #overlay {
            position: fixed;
            z-index: 99999;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.9);
            transition: 1s 0.4s;
        }

        #progress {
            height: 1px;
            background: #fff;
            position: absolute;
            width: 0;
            top: 50%;
        }

        #progstat {
            font-size: 0.7em;
            letter-spacing: 3px;
            position: absolute;
            top: 50%;
            margin-top: -40px;
            width: 100%;
            text-align: center;
            color: #fff;
        }

        .glow {
            position: absolute;
            top: 50%;
            left: 50%;
        }
    </style>
    <div id="overlay">
        <div class="d-flex justify-content-center glow">
            <div class="spinner-grow text-primary" role="status">
                <span class="sr-only">Loading...</span>
            </div>
            <div class="spinner-grow text-secondary" role="status">
                <span class="sr-only">Loading...</span>
            </div>
            <div class="spinner-grow text-success" role="status">
                <span class="sr-only">Loading...</span>
            </div>
            <div class="spinner-grow text-danger" role="status">
                <span class="sr-only">Loading...</span>
            </div>
            <div class="spinner-grow text-warning" role="status">
                <span class="sr-only">Loading...</span>
            </div>
            <div class="spinner-grow text-info" role="status">
                <span class="sr-only">Loading...</span>
            </div>
            <div class="spinner-grow text-light" role="status">
                <span class="sr-only">Loading...</span>
            </div>
            <div class="spinner-grow text-dark" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <div id="progstat"></div>
        <div id="progress"></div>
    </div>
    <script>
        ;
        (function() {
            function id(v) {
                return document.getElementById(v);
            }

            function loadbar() {
                var ovrl = id("overlay"),
                    prog = id("progress"),
                    stat = id("progstat"),
                    img = document.images,
                    c = 0;
                tot = img.length;

                function imgLoaded() {
                    c += 1;
                    var perc = ((100 / tot * c) << 0) + "%";
                    prog.style.width = perc;
                    stat.innerHTML = "Loading " + perc;
                    if (c === tot) return doneLoading();
                }

                function doneLoading() {
                    ovrl.style.opacity = 0;
                    setTimeout(function() {
                        ovrl.style.display = "none";
                    }, 1200);
                }
                for (var i = 0; i < tot; i++) {
                    var tImg = new Image();
                    tImg.onload = imgLoaded;
                    tImg.onerror = imgLoaded;
                    tImg.src = img[i].src;
                }
            }
            document.addEventListener('DOMContentLoaded', loadbar, false);
        }());
    </script>
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="row bg-white">
                <div class="row">
                    @if (Session::has('message'))
                        <div class="alert alert-info">{{ Session::get('message') }}</div>
                    @endif
                    <div class="col-2 pt-1 pb-1">
                        <div class="profile-img-wrap">
                            <div class="profile-img">
                                <a data-bs-target="#" data-bs-toggle="modal" href="profile.html#"><img alt=""
                                        src="/images/default.jpg"></a>

                            </div>
                        </div>
                    </div>
                    <div class="col pt-2">
                        <div class="row">
                            <div class="col">
                                <h4 style="font-weight: 400;">{{ $leadPersonalData->firstName }}</h4>
                                <h3>{{ $leadPersonalData->lastName }}</h2>
                            </div>
                            <div class="col">
                                <p class=""> <span style="text-align: center;"> Phone</span><br> <span
                                        class="text-primary">{{ $leadPersonalData->phoneNumber }}</span></p>
                            </div>
                            <div class="col">
                                <p> <span style="text-align: center;"> Email</span><br> <span
                                        class="text-primary">{{ $leadPersonalData->emailAddress }}</span></p>
                            </div>
                            <div class="col">
                                <p class=""> <span style="text-align: center;"> Address</span><br> <span
                                        class="text-primary" style="white-space: nowrap;">{{ $leadPersonalData->street }} ,
                                        {{ $leadPersonalData->district }} ,{{ $leadPersonalData->postCode }}</span><br>
                                    <span class="text-primary" style="white-space: nowrap;">{{ $leadPersonalData->state }} ,
                                        {{ $leadPersonalData->country }}</span>
                                </p>
                            </div>
                            <div class="col d-flex justify-content-end align-items-center">
                                {{-- <div class="btn-group ">
                                    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">Action </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="#">Edit</a>
                                        <a class="dropdown-item" href="#">Email</a>
                                        <a class="dropdown-item" href="#">Sms</a>
                                        <a class="dropdown-item" href="#">Book appoinment</a>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                        <script>
                            //redirect to specific tab
                            $(document).ready(function() {
                                $('#tabMenu button[data-bs-target="#{{ old('tab') }}"]').tab('show');
                                $('#tabSubMenu button[data-bs-target="#{{ old('tab1') }}"]').tab('show');
                            });
                        </script>
                        <div class="col hoverAhref" style="background-color: darkslategrey;">
                            <ul class="nav nav-tabs nav-tabs-solid  nav-justified" style="background: transparent;"
                                id="tabMenu">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" style="background-color: darkslategrey; color:white; border: none;"
                                        href="#overview" data-bs-toggle="tab" aria-selected="true" role="tab"
                                        aria-controls="#overview" onclick="tabFunction()">Overview</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link hoverMe" style="color:white;" id="personalAccount-tab"
                                        data-bs-toggle="tab" data-bs-target="#personalAccount" type="button" role="tab"
                                        aria-controls="personalAccount" aria-selected="false"
                                        onclick="tabFunction()">Personal Details</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link hoverMe" style="color:white;" id="collegeApp-tab"
                                        data-bs-toggle="tab" data-bs-target="#collegeApp" type="button" role="tab"
                                        aria-controls="collegeApp" aria-selected="false" onclick="tabFunction()">College
                                        Application</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link hoverMe" style="color:white;" id="visaApp-tab"
                                        data-bs-toggle="tab" data-bs-target="#visaApp" type="button" role="tab"
                                        aria-controls="visaApp" aria-selected="false" onclick="tabFunction()">Visa
                                        Application</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link hoverMe" style="color:white;" id="accounts-tab"
                                        data-bs-toggle="tab" data-bs-target="#accounts" type="button" role="tab"
                                        onclick="tabFunction()" aria-controls="accounts" aria-selected="false">Accounts
                                        Section</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link hoverMe" style="color:white;" id="documentAcc-tab"
                                        data-bs-toggle="tab" data-bs-target="#documentAcc" type="button" role="tab"
                                        aria-controls="documentAcc" aria-selected="false"
                                        onclick="tabFunction()">Documents Section</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link hoverMe" style="color:white;" id="taskAcc-tab"
                                        data-bs-toggle="tab" data-bs-target="#taskAcc" type="button" role="tab"
                                        aria-controls="taskAcc" aria-selected="false"
                                        onclick="tabFunction()">Tasks</button>
                                </li>
                                {{-- <li class="nav-item" role="presentation">
                                    <button class="nav-link hoverMe" style="color:white;" id="notesAcc-tab"
                                        data-bs-toggle="tab" data-bs-target="#notesAcc" type="button" role="tab"
                                        aria-controls="notesAcc" aria-selected="false"
                                        onclick="tabFunction()">Notes</button>
                                </li> --}}
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $($("#myTabContent")).show();
                    $($("#myTabContentInvoice")).hide();
                    $($("#myTabContentInvoiceSt")).hide();
                    $($("#myTabContentInvoiceStCol")).hide();
                    $($("#myTabContentInvoiceAgn")).hide();
                    $($("#myTabContentInvoiceVis")).hide();
                });

                function tabFunction() {
                    $($("#myTabContent")).show();
                    $($("#myTabContentInvoice")).hide();
                    $($("#myTabContentInvoiceSt")).hide();
                    $($("#myTabContentInvoiceStCol")).hide();
                    $($("#myTabContentInvoiceAgn")).hide();
                    $($("#myTabContentInvoiceVis")).hide();
                }
            </script>
            @include('tabFiles.invoiceNewGeneral')
            @include('tabFiles.invoiceNewStudent')
            @include('tabFiles.invoiceForCollege')
            @include('tabFiles.invoiceForAgent')
            @include('tabFiles.invoiceForVisa')
            @include('paymentController.editDeletePrintPayment')
            <div class="tab-content  bg-light" id="myTabContent">
                <div class="tab-pane fade" id="accounts" role="tabpanel" aria-labelledby="accounts-tab">
                    <div class="col hoverAhref" style="background-color: black;">
                        <ul class="nav nav-tabs nav-tabs-solid  nav-justified" style="background: transparent;"
                            id="tabSubMenu">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active  hoverMe" style="color: white;" id="quotestab"
                                    data-bs-toggle="tab" data-bs-target="#quotes" type="button" role="tab"
                                    aria-controls="personalDetails" aria-selected="false">Quotes</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link  hoverMe" style="color: white;" id="general-tab"
                                    data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab"
                                    aria-controls="general" aria-selected="false">General Accounts</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link  hoverMe" style="color: white;" id="studentAccount-tab"
                                    data-bs-toggle="tab" data-bs-target="#studentAccount" type="button" role="tab"
                                    aria-controls="studentAccount" aria-selected="false">Students Accounts</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link  hoverMe" style="color: white;" id="visaAccount-tab"
                                    data-bs-toggle="tab" data-bs-target="#visaAccount" type="button" role="tab"
                                    aria-controls="visaAccount" aria-selected="false">Visa Accounts</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link  hoverMe" style="color: white;" id="collegeAccount-tab"
                                    data-bs-toggle="tab" data-bs-target="#collegeAccount" type="button" role="tab"
                                    aria-controls="collegeAccount" aria-selected="false">College Accounts</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link  hoverMe" style="color: white;" id="subAgentAccount-tab"
                                    data-bs-toggle="tab" data-bs-target="#subAgentAccount" type="button" role="tab"
                                    aria-controls="subAgentAccount" aria-selected="false">Subagent Accounts</button>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content  bg-light" id="myTabContentQuotes">
                        <div class="tab-pane fade show active" id="quotes" role="tabpanel"
                            aria-labelledby="accounts-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card mb-0">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class="card-title position-relative">Recent Quotes <br> <span
                                                        class="position-absolute top-0 end-0 "> <button
                                                            class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                                            id="add-quotes" data-bs-toggle="modal"
                                                            data-bs-target="#addQuotes">Create Quotes</button></span>
                                                </h5>

                                                <div class="table-responsive">
                                                    <table
                                                        class="table table-striped table-nowrap custom-table mb-0 customDatatable"
                                                        id="tableQuote">
                                                        <thead>
                                                            <th>
                                                            </th>
                                                            <th>Quote ID</th>
                                                            <th>Quote Date</th>
                                                            <th>Description</th>
                                                            <th>Total Amount</th>
                                                            <th>Total GST</th>
                                                            <th>Expiry Date</th>
                                                            <th>Stage</th>
                                                            <th></th>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($quotes as $row)
                                                                <tr>
                                                                    <td></td>
                                                                    <td> <span id="quoteId">{{ $row['invoiceId'] }}
                                                                        </span> </td>
                                                                    <td>{{ $row['invoiceDate'] }}</td>
                                                                    <td class='has-details'>
                                                                        <span class="details">
                                                                            <table id="userTable"
                                                                                style='border-collapse: collapse;'>
                                                                                <thead>
                                                                                    <th>Description</th>
                                                                                    <th>Quote Amount ($)</th>
                                                                                    <th>GST ($)</th>
                                                                                </thead>
                                                                                <tbody>

                                                                                </tbody>
                                                                            </table>
                                                                        </span>
                                                                        <iconify-icon icon="emojione-monotone:letter-i">
                                                                        </iconify-icon> &nbsp;{{ $row['description'] }}

                                                                    </td>
                                                                    <td>{{ $row['finalTotal'] }} </td>
                                                                    <td>{{ $row['gstTotal'] }} </td>
                                                                    <td>{{ $row['dueDate'] }} &nbsp; <button
                                                                            type="button"
                                                                            class="btn btn-success btn-sm daysCalculate">
                                                                        </button> <button type="button"
                                                                            class="btn btn-danger btn-sm daysCalculateDanger">
                                                                        </button> </td>
                                                                    <td class="changeStageQuoteBtn">
                                                                        {{ $row['stage'] }}&nbsp; <button type="button"
                                                                            class="btn btn-success btn-sm"
                                                                            id="add-stageChange" data-bs-toggle="modal"
                                                                            data-bs-target="#stageChange">
                                                                            <iconify-icon icon="el:edit"></iconify-icon>
                                                                            &nbsp;change stage
                                                                        </button></td>
                                                                    <td class="text-center">
                                                                        <div class="dropdown dropdown-action">
                                                                            <a href=""
                                                                                class="action-icon dropdown-toggle"
                                                                                data-bs-toggle="dropdown"
                                                                                aria-expanded="false"><i
                                                                                    class='bx bx-dots-vertical-rounded'></i></a>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                                <button type="button"
                                                                                    class="dropdown-item edit-branch addConvertInvoice"
                                                                                    id="add-convertInvoice"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#convertInvoice">
                                                                                    Convert to Invoice
                                                                                </button>
                                                                                <button type="button"
                                                                                    class="dropdown-item edit-branch addConvertInvoice"
                                                                                    id="add-convertInvoice"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#addQuotes">
                                                                                    Edit Quote
                                                                                </button>
                                                                                <a href="" target="_blank"
                                                                                    class="dropdown-item printInvGeneralQuote"
                                                                                    id="printInvGeneralQuote{{ $row['invoiceId'] }}">
                                                                                    Print Quote
                                                                                </a>

                                                                                <!--<button type="button"-->
                                                                                <!--    value="{{ $row['id'] }}"-->
                                                                                <!--    class="dropdown-item deleteuser"-->
                                                                                <!--    data-bs-toggle="modal"-->
                                                                                <!--    data-bs-target="#deletemodal">Mail-->
                                                                                <!--    Quote</button>-->
                                                                                <button type="button"
                                                                                    value="{{ $row['id'] }}"
                                                                                    class="dropdown-item deletemodalQuo"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#deletemodalQ">Delete
                                                                                    Quote</button>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <script>
                                                $(document).ready(function() {
                                                    daysRemaining();
                                                });

                                                function daysRemaining() {
                                                    $('#tableQuote tbody tr').each(function(i, element) {
                                                        var html = $(this).closest("tr").find('td:eq(6)').text();
                                                        var customerId = $(this).find(".daysCalculate").html();
                                                        $(this).find(".daysCalculateDanger").hide();
                                                        $(this).find(".daysCalculate").hide();
                                                        var parts = html.split('-');
                                                        var mydate = new Date(parts[0], parts[1] - 1, parts[2]);
                                                        var date2 = new Date();
                                                        var Difference_In_Time = mydate.getTime() - date2.getTime();
                                                        var Difference_In_Days = Math.ceil(Difference_In_Time / (1000 * 3600 * 24));
                                                        if (Difference_In_Days > 0) {
                                                            $(this).closest("tr").find('.daysCalculate').html(Difference_In_Days + " Day/s Remaining");
                                                            $(this).closest("tr").find('.daysCalculate').show();
                                                        } else {
                                                            $(this).closest("tr").find('.daysCalculateDanger').html("Due Time Over");
                                                            $(this).closest("tr").find('.daysCalculateDanger').show();
                                                        }
                                                    });
                                                }
                                            </script>
                                            <script>
                                                $(document).ready(function() {
                                                    //for fetching client data using ajax
                                                    $('.details').hide();
                                                    $('.has-details').hover(function() {
                                                        $('.details').hide();
                                                    });

                                                    $('.has-details').click(function() {
                                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                                        $.ajax({
                                                            type: 'GET',
                                                            url: '/descriptionHoverClient/' + spanValue + '/' + {{ $clientId }},
                                                            dataType: 'json',
                                                            success: function(response) {
                                                                var len = 0;
                                                                $('#userTable tbody').empty(); // Empty <tbody>
                                                                if (response['data'] != null) {
                                                                    len = response['data'].length;
                                                                }
                                                                if (len > 0) {
                                                                    for (var i = 0; i < len; i++) {
                                                                        var username = response['data'][i].description;
                                                                        var name = response['data'][i].Amount;
                                                                        var email = response['data'][i].GST;

                                                                        var tr_str = "<tr>" +
                                                                            "<td align='center'>" + username + "</td>" +
                                                                            "<td align='center'>" + name + "</td>" +
                                                                            "<td align='center'>" + email + "</td>" +
                                                                            "</tr>";

                                                                        $("#userTable tbody").append(tr_str);
                                                                    }
                                                                } else {
                                                                    var tr_str = "<tr>" +
                                                                        "<td align='center' colspan='4'>No record found.</td>" +
                                                                        "</tr>";

                                                                    $("#userTable tbody").append(tr_str);
                                                                }

                                                            }
                                                        })
                                                    });
                                                    $(".has-details").click(function() {
                                                        if ($(this).find("> .details").css('display') == 'none') {
                                                            $(this).find("> .details").show();
                                                        } else {
                                                            $(this).find("> .details").hide();
                                                        }
                                                    });
                                                });
                                                //for reopen leads
                                            </script>

                                            <style>
                                                .has-details {
                                                    position: relative;
                                                }

                                                .details {
                                                    position: absolute;
                                                    top: 0;
                                                    transform: translateY(25%) scale(1);
                                                    transition: transform 0.1s ease-in;
                                                    transform-origin: left;
                                                    display: inline;
                                                    background: white;
                                                    z-index: 20;
                                                    min-width: 100%;
                                                    padding: 1rem;
                                                    border: 1px solid black;
                                                }

                                                /*
                                                                                                                                                                                                                                                                        .has-details:hover span {
                                                                                                                                                                                                                                                                            transform: translateY(25%) scale(1);
                                                                                                                                                                                                                                                                        } */
                                            </style>
                                            <!--<div class="col-md-4 status-change-bottom-bar">-->
                                            <!--    <div class="input-group mb-3">-->
                                            <!--        <div class="input-group-append">-->
                                            <!--            <div class="input-group-append">-->
                                            <!--                <button class="btn btn-secondary form-control"></iconify-icon>-->
                                            <!--                    Convert To-->
                                            <!--                </button>-->
                                            <!--            </div>-->
                                            <!--        </div>-->
                                            <!--        <select class="custom-select form-control" id="inputGroupSelect02">-->
                                            <!--            <option selected>Active</option>-->
                                            <!--            <option value="1">Void</option>-->
                                            <!--        </select>-->
                                            <!--        <div class="input-group-append">-->
                                            <!--            <div class="input-group-append">-->
                                            <!--                <button-->
                                            <!--                    class="btn btn- btn-success btn-outline-success form-control"-->
                                            <!--                    style="color: antiquewhite" type="button">Apply-->
                                            <!--                </button>-->
                                            <!--            </div>-->
                                            <!--        </div>-->
                                            <!--    </div>-->
                                            <!--</div>-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="actionId" tabindex="-1" role="dialog">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <p id="actionp"></p>
                                    </div>
                                    <div class="modal-footer">
                                        <a id="actionbtn" class="btn btn-primary">Yes</a>
                                        <button type="button" id="colseaction" class="btn btn-secondary btn-rounded"
                                            aria-label="close" data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal" id="stageChange" data-backdrop="static" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <form action="/changeStageQuotes/{{ $clientId }}" method="POST"
                                                    id="changeStageForm" enctype="multipart/form-data">
                                                    @csrf
                                                    <h4>Change Stage</h4>
                                                    <div class="form-group row">
                                                        <div class="col-sm-12">
                                                            <label class="col-form-label">Stage</label>
                                                            <input type="hidden" name="invoiceIdQuote"
                                                                id="invoiceIdQuote">
                                                            <select class="form-control" name="stages">
                                                                <option value="New" selected>New</option>
                                                                <option value="Accepted">Accepted</option>
                                                                <option value="Rejected">Rejected</option>
                                                                <option value="Invoiced">Invoiced</option>
                                                                <option value="Cancelled">Cancelled</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="text-center py-3">
                                                        <button type="submit" id="changeStageForm"
                                                            class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Change
                                                            Stage</button>&nbsp;&nbsp;
                                                        <button type="button" class="btn btn-secondary btn-rounded"
                                                            aria-label="close" data-bs-dismiss="modal">Cancel</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal" id="convertInvoice" data-bs-backdrop="static" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title text-center"></h4>
                                        <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"
                                            id="closeModalQuote"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-sm-4 col-md-4">
                                                <div class="thumbnailInvoice">
                                                    <button class="generalInvoiceBtn">
                                                        <img src="/images/general.png" alt="" style=""
                                                            ALIGN="left">
                                                        <div class="caption">
                                                            <h4><b>General <br> Invoice</b> </h4>
                                                        </div>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 col-md-4">
                                                <div class="thumbnailInvoice">
                                                    <button class="generalInvoiceBtnSt">
                                                        <img src="/images/invoice.png" alt="" style=""
                                                            ALIGN="left">
                                                        <div class="caption">
                                                            <h4><b>Student <br> Invoice</b> </h4>
                                                        </div>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 col-md-4">
                                                <div class="thumbnailInvoice">
                                                    <button class="generalInvoiceBtnVis">
                                                        <img src="/images/college.jpg" alt="" style=""
                                                            ALIGN="left">
                                                        <div class="caption">
                                                            <h4><b>Visa <br> Invoice</b> </h4>
                                                        </div>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @include('tabFiles.convertInvoices')
                        @include('tabFiles.editAndDeleteInvoices')
                        <script>
                            $(document).ready(function() {
                                $('#changeStatusFormPayment').click(function() {
                                    var str = $("#invoiceIdPaymentStatus option:selected").text();
                                    var arr = str.split(' ');
                                    $('#invoiceIdForStatusInput').val(arr[3]);
                                    $('#outStandingForStatusInput').val(arr[6]);
                                });
                                $('#invoiceIdPaymentStatus').on('change', function() {
                                    // $("#invoiceIdPaymentStatus").select(function() {
                                    var str = $("#invoiceIdPaymentStatus option:selected").text();
                                    var arr = str.split(' ');
                                    $('#invoiceIdForStatusInput').val(arr[3]);
                                    $('#outStandingForStatusInput').val(arr[6]);
                                    // });
                                });
                            });
                        </script>
                        <div class="modal" id="stageChangeGeneralPayment" data-backdrop="static" tabindex="-1"
                            role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <form action="/changeStatusForPayment/{{ $clientId }}" method="POST"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <h4>Assign Invoice</h4>
                                                    <div class="form-group row">
                                                        <div class="alert alert-warning" role="alert">
                                                            Create Invoice First if Empty!
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <label class="col-form-label">Invoice</label>
                                                            <input type="hidden" name="idPayment" id="idPayment">
                                                            <input type="hidden" name="invoiceIdForStatusInput"
                                                                id="invoiceIdForStatusInput">
                                                            <input type="hidden" name="outStandingForStatusInput"
                                                                id="outStandingForStatusInput">
                                                            <input type="hidden" name="payAmtGen" id="payAmtGen">
                                                            <select class="form-control" id="invoiceIdPaymentStatus"
                                                                name="invoiceIdPaymentStatus">
                                                                <option value=""></option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="text-center py-3">
                                                        <button type="submit" id="changeStatusFormPayment"
                                                            class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Assign
                                                            Invoice</button>&nbsp;&nbsp;
                                                        <button type="button" class="btn btn-secondary btn-rounded"
                                                            aria-label="close" data-bs-dismiss="modal">Cancel</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            // For Add Contact Validation Ends Here
                            $(document).ready(function() {
                                //for fetching client data using ajax
                                $('.changeStageQuoteBtn').click(function() {
                                    var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                    $.ajax({
                                        type: 'GET',
                                        url: '/getStageChangeQuote/' + spanValue + '/' + {{ $clientId }},
                                        dataType: 'json',
                                        success: function(response) {
                                            $('#invoiceIdQuote').val(response.stageChange.invoiceId);
                                        }
                                    });
                                });

                            });
                            //for reopen leads
                        </script>
                        {{-- General Account Here --}}
                        <div class="tab-pane fade" id="general" role="tabpanel" aria-labelledby="accounts-tab">
                            <div class="row divSize">
                                <div class="col-sm-6 col-md-4">
                                    <div class="thumbnail">
                                        <img src="/images/total.png" alt="" style="" ALIGN="left">
                                        <div class="caption">
                                            <h4><b>Total Invoice Amount</b> </h4>
                                            <h4> &nbsp;&nbsp; <b>${{ $totalInvoiceAmount }}</b> </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="thumbnail">
                                        <img src="/images/paid.png" alt="" style="" ALIGN="left">
                                        <div class="caption">
                                            <h4><b>Total Paid Amount</b> </h4>
                                            <h4> &nbsp;&nbsp; <b>${{ $totalPaymentAmount }}</b> </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="thumbnail">
                                        <img src="/images/due.png" alt="" style="" ALIGN="left">
                                        <div class="caption">
                                            <h4><b>Total Due Amount</b> </h4>
                                            <h4> &nbsp;&nbsp; <b>${{ $totalRemainingAmount }}</b> </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card mb-0">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class="card-title position-relative">Recent Invoice <br> <span
                                                        class="position-absolute top-0 end-0 "> <button
                                                            class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                                            id="add-General" data-bs-toggle="modal"
                                                            data-bs-target="#addInvoicesGeneral">Create
                                                            Invoice</button></span>
                                                </h5>
                                                <div class="table-responsive">
                                                    <table id="customDatatableInvoice"
                                                        class="table table-striped nowrap custom-table mb-0 customDatatableInvoice"
                                                        width="100%">
                                                        <thead>
                                                            <th></th>
                                                            <th>Invoice ID</th>
                                                            <th>Invoice Date</th>
                                                            <th>Description</th>
                                                            <th>Total Amount</th>
                                                            <th>Total GST</th>
                                                            <th>Status</th>
                                                            <th>Outstanding Amount</th>
                                                            <th></th>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($invoiceGeneral as $row)
                                                                <tr>
                                                                    <td></td>
                                                                    <td> <span id="GeneralId">{{ $row['invoiceId'] }}
                                                                        </span> </td>
                                                                    <td>{{ $row['invoiceDate'] }}</td>
                                                                    <td class='has-detailsGeneral'>
                                                                        <span class="detailsGeneral">
                                                                            <table id="userTableGeneral"
                                                                                style='border-collapse: collapse;'>
                                                                                <thead>
                                                                                    <th>Description</th>
                                                                                    <th>Quote Amount ($)</th>
                                                                                    <th>GST ($)</th>
                                                                                </thead>
                                                                                <tbody>

                                                                                </tbody>
                                                                            </table>
                                                                        </span>
                                                                        <iconify-icon icon="emojione-monotone:letter-i">
                                                                        </iconify-icon> &nbsp;{{ $row['description'] }}

                                                                    </td>
                                                                    <td>{{ $row['finalTotal'] }} </td>
                                                                    <td>{{ $row['gstTotal'] }} </td>
                                                                    <td id="statOutPayment">{{ $row['status'] }}</td>
                                                                    <td class="outstandingAmountChangeInvoice">
                                                                        {{ $row['outstandingAmount'] }} &nbsp; <button
                                                                            type="button"
                                                                            class="btn btn-success btn-sm addPaymentsGeneralButton"
                                                                            id="addPaymentsGeneralButton"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#addPaymentsGeneral">
                                                                            <iconify-icon icon="el:edit"></iconify-icon>
                                                                            &nbsp;Add Payment
                                                                        </button></td>
                                                                    <td class="text-center">
                                                                        <div class="dropdown dropdown-action">
                                                                            <a href=""
                                                                                class="action-icon dropdown-toggle"
                                                                                data-bs-toggle="dropdown"
                                                                                aria-expanded="false"><i
                                                                                    class='bx bx-dots-vertical-rounded'></i></a>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                                <button type="button"
                                                                                    value="{{ $row['id'] }}"
                                                                                    class="dropdown-item edit-branch viewClientPaymentClass"
                                                                                    id="" data-bs-toggle="modal"
                                                                                    onclick="viewClientPayment()"
                                                                                    data-bs-target="#edit_contactsGeneral">View
                                                                                    Payments</button>
                                                                                <a href="" target="_blank"
                                                                                    class="dropdown-item printInvGeneral"
                                                                                    id="printInvGeneral{{ $row['invoiceId'] }}">
                                                                                    Print Invoice
                                                                                </a>
                                                                                <!--{{-- <a href="" target="_blank" class="dropdown-item downloadInvGeneral"  id="downloadInvGeneral{{ $row['invoiceId'] }}">-->
                                                                                <!--        Download Invoice(PDF)-->
                                                                                <!--    </a> --}}-->

                                                                                <!--<button type="button"-->
                                                                                <!--    value="{{ $row['id'] }}"-->
                                                                                <!--    class="dropdown-item deleteuserGeneral"-->
                                                                                <!--    data-bs-toggle="modal"-->
                                                                                <!--    data-bs-target="#deletemodalGeneral">Mail-->
                                                                                <!--    Invoice</button>-->
                                                                                <button type="button"
                                                                                    value="{{ $row['id'] }}"
                                                                                    class="dropdown-item editClientInvGen"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#editClientInvGen">Edit
                                                                                    Invoice</button>
                                                                                <button type="button"
                                                                                    value="{{ $row['id'] }}"
                                                                                    class="dropdown-item deletemodalGen"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#deletemodalGeneral">Delete
                                                                                    Invoice</button>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <script>
                                                $(document).ready(function() {
                                                    $('.printInvGeneral').click(function() {
                                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                                        var id = 'printInvGeneral' + spanValue;
                                                        id = id.replace(/\s+/g, '');
                                                        spanValue = Number(spanValue);
                                                        var strLink = "/printInvoiceFromTable/{{ $clientId }}/" + spanValue;
                                                        document.getElementById(id).setAttribute("href", strLink);
                                                    });
                                                    $('.printInvGeneralQuote').click(function() {
                                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                                        var id = 'printInvGeneralQuote' + spanValue;
                                                        id = id.replace(/\s+/g, '');
                                                        spanValue = Number(spanValue);
                                                        var strLink = "/printInvoiceFromTableQuote/{{ $clientId }}/" + spanValue;
                                                        document.getElementById(id).setAttribute("href", strLink);
                                                    });
                                                    // $('.downloadInvGeneral').click(function() {
                                                    //     var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                                    //     var id = 'downloadInvGeneral'+spanValue;
                                                    //     id = id.replace(/\s+/g, '');
                                                    //     spanValue = Number(spanValue);
                                                    //     var strLink = "/generalInvoicePdf/{{ $clientId }}/" + spanValue;
                                                    //     document.getElementById(id).setAttribute("href", strLink);
                                                    // });
                                                });
                                            </script>

                                            <script>
                                                $(document).ready(function() {
                                                    //for fetching client data using ajax
                                                    $('.detailsGeneral').hide();
                                                    $('.has-detailsGeneral').hover(function() {
                                                        $('.detailsGeneral').hide();
                                                    });

                                                    $('.has-detailsGeneral').click(function() {
                                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                                        $.ajax({
                                                            type: 'GET',
                                                            url: '/descriptionHoverClientGeneral/' + spanValue + '/' + {{ $clientId }},
                                                            dataType: 'json',
                                                            success: function(response) {
                                                                var len = 0;
                                                                $('#userTableGeneral tbody').empty(); // Empty <tbody>
                                                                if (response['data'] != null) {
                                                                    len = response['data'].length;
                                                                }
                                                                if (len > 0) {
                                                                    for (var i = 0; i < len; i++) {
                                                                        var username = response['data'][i].description;
                                                                        var name = response['data'][i].Amount;
                                                                        var email = response['data'][i].GST;

                                                                        var tr_str = "<tr>" +
                                                                            "<td align='center'>" + username + "</td>" +
                                                                            "<td align='center'>" + name + "</td>" +
                                                                            "<td align='center'>" + email + "</td>" +
                                                                            "</tr>";

                                                                        $("#userTableGeneral tbody").append(tr_str);
                                                                    }
                                                                } else {
                                                                    var tr_str = "<tr>" +
                                                                        "<td align='center' colspan='4'>No record found.</td>" +
                                                                        "</tr>";

                                                                    $("#userTableGeneral tbody").append(tr_str);
                                                                }

                                                            }
                                                        })
                                                    });
                                                    $(".has-detailsGeneral").click(function() {
                                                        if ($(this).find("> .detailsGeneral").css('display') == 'none') {
                                                            $(this).find("> .detailsGeneral").show();
                                                        } else {
                                                            $(this).find("> .detailsGeneral").hide();
                                                        }
                                                    });
                                                });
                                                //for reopen leads
                                            </script>

                                            <style>
                                                .has-detailsGeneral {
                                                    position: relative;
                                                }

                                                .detailsGeneral {
                                                    position: absolute;
                                                    top: 0;
                                                    transform: translateY(25%) scale(1);
                                                    transition: transform 0.1s ease-in;
                                                    transform-origin: left;
                                                    display: inline;
                                                    background: white;
                                                    z-index: 20;
                                                    min-width: 100%;
                                                    padding: 1rem;
                                                    border: 1px solid black;
                                                }
                                            </style>
                                            <script>
                                                $(document).ready(function() {
                                                    calculat();
                                                });

                                                function calculat() {
                                                    $('#customDatatableInvoice tbody tr').each(function(i, element) {
                                                        var html = $(this).closest("tr").find('td:eq(6)').text();
                                                        if (html.trim() == 'Paid') {

                                                            $(this).closest("tr").find('.addPaymentsGeneralButton').hide();
                                                        }
                                                        if (html.trim() == 'Outstanding') {
                                                            $(this).closest("tr").find('.addPaymentsGeneralButton').show();
                                                        }
                                                    });
                                                }
                                            </script>

                                            <script>
                                                $(document).ready(function() {
                                                    $('.hideme').hide();
                                                    $('.customDatatableInvoice').DataTable({
                                                        dom: 'B<"clear">lfrtip',
                                                        buttons: [
                                                            'copy',
                                                            'csv',
                                                            'excel',
                                                            'pdf',
                                                            'spacer',
                                                        ],
                                                        columnDefs: [{
                                                            orderable: false,
                                                            className: 'select-checkbox',
                                                            targets: 0
                                                        }],
                                                        select: {
                                                            style: 'multi',
                                                            selector: 'td:first-child'
                                                        },
                                                        'order': [
                                                            [1, 'dsc']
                                                        ],
                                                        "fnDrawCallback": function(oSettings) {

                                                            $('.outstandingAmountChangeInvoice').click(function() {
                                                                var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                                                $.ajax({
                                                                    type: 'GET',
                                                                    url: '/outstandingAmountChangeInvoice/' + spanValue + '/' +
                                                                        {{ $clientId }},
                                                                    dataType: 'json',
                                                                    success: function(response) {
                                                                        $('#invoiceIdForPayment').val(response
                                                                            .outstandingAmountChange
                                                                            .invoiceId);
                                                                        $('#outstandingAmountForUpdate').val(response
                                                                            .outstandingAmountChange
                                                                            .outstandingAmount);
                                                                        $('#paymentAmountGeneral').val(response
                                                                            .outstandingAmountChange
                                                                            .outstandingAmount);
                                                                        $('#remainingAmount').val('0.00');
                                                                    }
                                                                });
                                                            });
                                                            $('.assignInvoiceToPayment').click(function() {
                                                                var paymentId = $(this).closest("tr").find('td:eq(1)').text();
                                                                var payAmtGen = $(this).closest("tr").find('td:eq(3)').text();
                                                                $.ajax({
                                                                    type: 'GET',
                                                                    url: '/assignInvoiceGeneralPayment/' + {{ $clientId }},
                                                                    dataType: 'json',
                                                                    success: function(response) {
                                                                        $('#idPayment').val(paymentId);
                                                                        $('#payAmtGen').val(payAmtGen);
                                                                        var len = 0;
                                                                        if (response['statusdata'] != null) {
                                                                            len = response['statusdata'].length;
                                                                        }
                                                                        if (len > 0) {
                                                                            for (var i = 0; i < len; i++) {
                                                                                var inv_id = response['statusdata'][i]
                                                                                    .invoiceId;
                                                                                var inv_amount = response['statusdata'][i]
                                                                                    .outstandingAmount;
                                                                                $("#invoiceIdPaymentStatus").append(
                                                                                    '<option value=' + inv_id +
                                                                                    '> Id = ' +
                                                                                    inv_id + " Amount = " + inv_amount +
                                                                                    '</option>');
                                                                            }
                                                                        }
                                                                    }
                                                                });
                                                            });
                                                        }
                                                    });
                                                });
                                                // For Add Contact Validation Ends Here
                                                $(document).ready(function() {
                                                    //for fetching client data using ajax
                                                    $(document).on("keyup", '.paymentFeeGeneral', function() {
                                                        var out_amount = 0;
                                                        var paying_amount = 0;
                                                        var total_amount = 0;
                                                        out_amount = parseFloat($('#outstandingAmountForUpdate').val());
                                                        paying_amount = parseFloat($('#paymentAmountGeneral').val());
                                                        if ($('#paymentAmountGeneral').val != '' || $('#paymentAmountGeneral').val != null) {

                                                            total_amount = parseFloat(out_amount - paying_amount);
                                                        } else {
                                                            total_amount = out_amount;
                                                        }
                                                        $('#remainingAmount').val(total_amount.toFixed(2));
                                                    });
                                                });
                                            </script>
                                            <!--<div class="col-md-4 status-change-bottom-bar">-->
                                            <!--    <div class="input-group mb-3">-->
                                            <!--        <div class="input-group-append">-->
                                            <!--            <div class="input-group-append">-->
                                            <!--                <button class="btn btn-secondary form-control">-->
                                            <!--                    Convert To-->
                                            <!--                </button>-->
                                            <!--            </div>-->
                                            <!--        </div>-->
                                            <!--        <select class="custom-select form-control" id="inputGroupSelect02">-->
                                            <!--            <option selected>Active</option>-->
                                            <!--            <option value="1">Void</option>-->
                                            <!--        </select>-->
                                            <!--        <div class="input-group-append">-->
                                            <!--            <div class="input-group-append">-->
                                            <!--                <button-->
                                            <!--                    class="btn btn- btn-success btn-outline-success form-control"-->
                                            <!--                    style="color: antiquewhite" type="button">Apply-->
                                            <!--                </button>-->
                                            <!--            </div>-->
                                            <!--        </div>-->
                                            <!--    </div>-->
                                            <!--</div>-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card mb-0">
                                        <div class="card">
                                            <div class="card-body">

                                                <h5 class="card-title position-relative"> Recent Payments<br> <span
                                                        class="position-absolute top-0 end-0 "> <button
                                                            class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                                            id="add-Courses" data-bs-toggle="modal"
                                                            data-bs-target="#addPaymentsGeneralPayOnly">Add
                                                            Payment</button></span>
                                                </h5>
                                                <script>
                                                    $(document).ready(function() {
                                                        $('.hideme').hide();
                                                        $('.customDatatablePayment').DataTable({
                                                            dom: 'B<"clear">lfrtip',
                                                            buttons: [
                                                                'copy',
                                                                'csv',
                                                                'excel',
                                                                'pdf',
                                                                'spacer',
                                                            ],
                                                            columnDefs: [{
                                                                orderable: false,
                                                                className: 'select-checkbox',
                                                                targets: 0
                                                            }],
                                                            select: {
                                                                style: 'multi',
                                                                selector: 'td:first-child'
                                                            },
                                                            'order': [
                                                                [1, 'dsc']
                                                            ],
                                                            "fnDrawCallback": function(oSettings) {

                                                                $('#customDatatablePayment tbody tr').each(function(i, element) {
                                                                    var html = $(this).closest("tr").find('td:eq(6)').text();
                                                                    if (html.trim() == 'Uninvoiced') {

                                                                        $(this).closest("tr").find('.assignInvoicePaymentButton').show();
                                                                    } else {
                                                                        $(this).closest("tr").find('.assignInvoicePaymentButton').hide();
                                                                    }
                                                                });

                                                            }
                                                        });
                                                    });
                                                </script>

                                                <div class="table-responsive">
                                                    <table id="customDatatablePayment"
                                                        class="table table-striped table-nowrap custom-table mb-0 customDatatablePayment">

                                                        <thead>
                                                            <th></th>
                                                            <th>Payment ID</th>
                                                            <th>Payment Date</th>
                                                            <th>Amount</th>
                                                            <th>Payment Method</th>
                                                            <th>Payment Type</th>
                                                            <th>Invoice Id</th>
                                                            <th></th>
                                                            <th>Description</th>
                                                            <th></th>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($paymentClient as $row)
                                                                <tr>
                                                                    <td></td>
                                                                    <td> {{ $row['id'] }} </td>
                                                                    <td>{{ $row['paymentDate'] }}</td>
                                                                    <td>{{ $row['paymentAmount'] }} </td>
                                                                    <td>{{ $row['paymentMethod'] }} </td>
                                                                    <td>{{ $row['paymentType'] }} </td>
                                                                    <td>{{ $row['invoiceId'] }} </td>
                                                                    <td class="assignInvoiceToPayment">
                                                                        <button type="button"
                                                                            class="btn btn-success btn-sm assignInvoicePaymentButton"
                                                                            id="assignInvoicePaymentButton"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#stageChangeGeneralPayment">
                                                                            <iconify-icon icon="el:edit"></iconify-icon>
                                                                            &nbsp;Assign Invoice
                                                                        </button>
                                                                    </td>
                                                                    <td>{{ $row['paymentDescription'] }} </td>
                                                                    <td class="text-center">
                                                                        <div class="dropdown dropdown-action">
                                                                            <a href=""
                                                                                class="action-icon dropdown-toggle"
                                                                                data-bs-toggle="dropdown"
                                                                                aria-expanded="false"><i
                                                                                    class='bx bx-dots-vertical-rounded'></i></a>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                                <a href="" target="_blank"
                                                                                    class="dropdown-item printPayGen"
                                                                                    id="printPayGen{{ $row['id'] }}">
                                                                                    View Receipt
                                                                                </a>
                                                                                <!--<button type="button"-->
                                                                                <!--    value="{{ $row['id'] }}"-->
                                                                                <!--    class="dropdown-item "-->
                                                                                <!--    data-bs-toggle="modal"-->
                                                                                <!--    data-bs-target="#">Mail-->
                                                                                <!--    Receipt</button>-->
                                                                                <button type="button"
                                                                                    class="dropdown-item edit-branch editPayGen"
                                                                                    id="add-editPayGen"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#editPayGen">
                                                                                    Edit
                                                                                </button>
                                                                                <button type="button"
                                                                                    value="{{ $row['id'] }}"
                                                                                    class="dropdown-item deletePayGen"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#deletePayGen">Delete
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <!--<div class="col-md-4 status-change-bottom-bar">-->
                                            <!--    <div class="input-group mb-3">-->
                                            <!--        <div class="input-group-append">-->
                                            <!--            <div class="input-group-append">-->
                                            <!--                <button class="btn btn-secondary form-control"></iconify-icon>-->
                                            <!--                    Convert To-->
                                            <!--                </button>-->
                                            <!--            </div>-->
                                            <!--        </div>-->
                                            <!--        <select class="custom-select form-control" id="inputGroupSelect02">-->
                                            <!--            <option selected>Active</option>-->
                                            <!--            <option value="1">Void</option>-->
                                            <!--        </select>-->
                                            <!--        <div class="input-group-append">-->
                                            <!--            <div class="input-group-append">-->
                                            <!--                <button-->
                                            <!--                    class="btn btn- btn-success btn-outline-success form-control"-->
                                            <!--                    style="color: antiquewhite" type="button">Apply-->
                                            <!--                </button>-->
                                            <!--            </div>-->
                                            <!--        </div>-->
                                            <!--    </div>-->
                                            <!--</div>-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card mb-0">
                                        <div class="card">
                                            <div class="card-body">

                                                <h5 class="card-title position-relative">Future Invoices <br> <span
                                                        class="position-absolute top-0 end-0 "> </span></h5>

                                                <script>
                                                    $(document).ready(function() {
                                                        //for fetching client data using ajax
                                                        $('.detailsGeneralFuture').hide();
                                                        $('.has-detailsGeneralFuture').hover(function() {
                                                            $('.detailsGeneralFuture').hide();
                                                        });


                                                        $(".has-detailsGeneralFuture").click(function() {
                                                            if ($(this).find("> .detailsGeneralFuture").css('display') == 'none') {
                                                                $(this).find("> .detailsGeneralFuture").show();
                                                            } else {
                                                                $(this).find("> .detailsGeneralFuture").hide();
                                                            }
                                                        });
                                                    });
                                                    //for reopen leads
                                                </script>

                                                <style>
                                                    .has-detailsGeneralFuture {
                                                        position: relative;
                                                    }

                                                    .detailsGeneralFuture {
                                                        position: absolute;
                                                        top: 0;
                                                        transform: translateY(25%) scale(1);
                                                        transition: transform 0.1s ease-in;
                                                        transform-origin: left;
                                                        display: inline;
                                                        background: white;
                                                        z-index: 20;
                                                        min-width: 100%;
                                                        padding: 1rem;
                                                        border: 1px solid black;
                                                    }
                                                </style>
                                                <script>
                                                    $(document).ready(function() {
                                                        calculatFuture();
                                                    });

                                                    function calculatFuture() {
                                                        $('#customDatatableInvoiceFuture tbody tr').each(function(i, element) {
                                                            var html = $(this).closest("tr").find('td:eq(6)').text();
                                                            if (html.trim() == 'Paid') {

                                                                $(this).closest("tr").find('.addPaymentsGeneralButtonFuture').hide();
                                                            }
                                                            if (html.trim() == 'Outstanding') {
                                                                $(this).closest("tr").find('.addPaymentsGeneralButtonFuture').show();
                                                            }
                                                        });
                                                    }
                                                </script>

                                                <script>
                                                    $(document).ready(function() {
                                                        $('.hideme').hide();
                                                        $('.customDatatableInvoiceFuture').DataTable({
                                                            dom: 'B<"clear">lfrtip',
                                                            buttons: [
                                                                'copy',
                                                                'csv',
                                                                'excel',
                                                                'pdf',
                                                                'spacer',
                                                            ],
                                                            columnDefs: [{
                                                                orderable: false,
                                                                className: 'select-checkbox',
                                                                targets: 0
                                                            }],
                                                            select: {
                                                                style: 'multi',
                                                                selector: 'td:first-child'
                                                            },
                                                            'order': [
                                                                [1, 'dsc']
                                                            ],
                                                            "fnDrawCallback": function(oSettings) {

                                                                $('.has-detailsGeneralFuture').click(function() {
                                                                    var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                                                    $.ajax({
                                                                        type: 'GET',
                                                                        url: '/descriptionHoverClientGeneralFuture/' + spanValue +
                                                                            '/' +
                                                                            {{ $clientId }},
                                                                        dataType: 'json',
                                                                        success: function(response) {
                                                                            var len = 0;
                                                                            $('#userTableGeneralFuture tbody')
                                                                                .empty(); // Empty <tbody>
                                                                            if (response['dataFuture'] != null) {
                                                                                len = response['dataFuture'].length;
                                                                            }
                                                                            if (len > 0) {
                                                                                for (var i = 0; i < len; i++) {
                                                                                    var username = response['dataFuture'][i]
                                                                                        .description;
                                                                                    var name = response['dataFuture'][i].Amount;
                                                                                    var email = response['dataFuture'][i].GST;

                                                                                    var tr_str = "<tr>" +
                                                                                        "<td align='center'>" + username +
                                                                                        "</td>" +
                                                                                        "<td align='center'>" + name + "</td>" +
                                                                                        "<td align='center'>" + email +
                                                                                        "</td>" +
                                                                                        "</tr>";

                                                                                    $("#userTableGeneralFuture tbody").append(
                                                                                        tr_str);
                                                                                }
                                                                            } else {
                                                                                var tr_str = "<tr>" +
                                                                                    "<td align='center' colspan='4'>No record found.</td>" +
                                                                                    "</tr>";

                                                                                $("#userTableGeneralFuture tbody").append(
                                                                                    tr_str);
                                                                            }

                                                                        }
                                                                    })
                                                                });

                                                                $('.outstandingAmountChangeInvoiceFuture').click(function() {
                                                                    var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                                                    $.ajax({
                                                                        type: 'GET',
                                                                        url: '/outstandingAmountChangeInvoiceFuture/' + spanValue +
                                                                            '/' +
                                                                            {{ $clientId }},
                                                                        dataType: 'json',
                                                                        success: function(response) {
                                                                            $('#invoiceIdForPaymentFuture').val(response
                                                                                .outstandingAmountChangeFuture
                                                                                .invoiceId);
                                                                            $('#outstandingAmountForUpdateFuture').val(response
                                                                                .outstandingAmountChangeFuture
                                                                                .outstandingAmount);
                                                                            $('#paymentAmountGeneralFuture').val(response
                                                                                .outstandingAmountChangeFuture
                                                                                .outstandingAmount);
                                                                            $('#remainingAmountFuture').val('0.00');
                                                                        }
                                                                    });
                                                                });
                                                            }
                                                        });
                                                    });
                                                    // For Add Contact Validation Ends Here
                                                    $(document).ready(function() {
                                                        //for fetching client data using ajax
                                                        $(document).on("keyup", '.paymentFeeGeneralFuture', function() {
                                                            var out_amount = 0;
                                                            var paying_amount = 0;
                                                            var total_amount = 0;
                                                            out_amount = parseFloat($('#outstandingAmountForUpdateFuture').val());
                                                            paying_amount = parseFloat($('#paymentAmountGeneralFuture').val());
                                                            if ($('#paymentAmountGeneralFuture').val != '' || $('#paymentAmountGeneralFuture').val !=
                                                                null) {

                                                                total_amount = parseFloat(out_amount - paying_amount);
                                                            } else {
                                                                total_amount = out_amount;
                                                            }
                                                            $('#remainingAmountFuture').val(total_amount.toFixed(2));
                                                        });
                                                    });
                                                </script>
                                                <div class="table-responsive">
                                                    <table id="customDatatableInvoiceFuture"
                                                        class="table table-striped nowrap custom-table mb-0 customDatatableInvoiceFuture"
                                                        width="100%">
                                                        <thead>
                                                            <th></th>
                                                            <th>Invoice ID</th>
                                                            <th>Invoice Date</th>
                                                            <th>Description</th>
                                                            <th>Total Amount</th>
                                                            <th>Total GST</th>
                                                            <th>Status</th>
                                                            <th>Outstanding Amount</th>
                                                            <th></th>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($invoiceClientInvoiceFuture as $row)
                                                                <tr>
                                                                    <td></td>
                                                                    <td> <span
                                                                            id="GeneralIdFuture">{{ $row['invoiceId'] }}
                                                                        </span> </td>
                                                                    <td>{{ $row['invoiceDate'] }}</td>
                                                                    <td class='has-detailsGeneralFuture'>
                                                                        <span class="detailsGeneralFuture">
                                                                            <table id="userTableGeneralFuture"
                                                                                style='border-collapse: collapse;'>
                                                                                <thead>
                                                                                    <th>Description</th>
                                                                                    <th>Quote Amount ($)</th>
                                                                                    <th>GST ($)</th>
                                                                                </thead>
                                                                                <tbody>

                                                                                </tbody>
                                                                            </table>
                                                                        </span>
                                                                        <iconify-icon icon="emojione-monotone:letter-i">
                                                                        </iconify-icon> &nbsp;{{ $row['description'] }}

                                                                    </td>
                                                                    <td>{{ $row['finalTotal'] }} </td>
                                                                    <td>{{ $row['gstTotal'] }} </td>
                                                                    <td id="statOutPaymentFuture">{{ $row['status'] }}
                                                                    </td>
                                                                    <td class="outstandingAmountChangeInvoiceFuture">
                                                                        {{ $row['outstandingAmount'] }} &nbsp;
                                                                        <button type="button"
                                                                            class="btn btn-success btn-sm addPaymentsGeneralButtonFuture"
                                                                            id="addPaymentsGeneralButtonFuture"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#addPaymentsGeneralFuture">
                                                                            <iconify-icon icon="el:edit"></iconify-icon>
                                                                            &nbsp;Add Payment
                                                                        </button>
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <div class="dropdown dropdown-action">
                                                                            <a href=""
                                                                                class="action-icon dropdown-toggle"
                                                                                data-bs-toggle="dropdown"
                                                                                aria-expanded="false"><i
                                                                                    class='bx bx-dots-vertical-rounded'></i></a>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                                <button type="button"
                                                                                    value="{{ $row['id'] }}"
                                                                                    class="dropdown-item edit-branch viewClientPaymentClass"
                                                                                    id="" data-bs-toggle="modal"
                                                                                    onclick="viewClientPayment()"
                                                                                    data-bs-target="#edit_contactsGeneral">View
                                                                                    Payments</button>
                                                                                <a href="" target="_blank"
                                                                                    class="dropdown-item printInvGeneral"
                                                                                    id="printInvGeneral{{ $row['invoiceId'] }}">
                                                                                    Print Invoice
                                                                                </a>
                                                                                <!--{{-- <a href="" target="_blank" class="dropdown-item downloadInvGeneral"  id="downloadInvGeneral{{ $row['invoiceId'] }}">-->
                                                                                <!--        Download Invoice(PDF)-->
                                                                                <!--    </a> --}}-->

                                                                                <!--<button type="button"-->
                                                                                <!--    value="{{ $row['id'] }}"-->
                                                                                <!--    class="dropdown-item deleteuserGeneral"-->
                                                                                <!--    data-bs-toggle="modal"-->
                                                                                <!--    data-bs-target="#deletemodalGeneral">Mail-->
                                                                                <!--    Invoice</button>-->
                                                                                <button type="button"
                                                                                    value="{{ $row['id'] }}"
                                                                                    class="dropdown-item editClientInvGen"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#editClientInvGen">Edit
                                                                                    Invoice</button>
                                                                                <button type="button"
                                                                                    value="{{ $row['id'] }}"
                                                                                    class="dropdown-item deletemodalGen"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#deletemodalGeneral">Delete
                                                                                    Invoice</button>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <!--<div class="col-md-4 status-change-bottom-bar">-->
                                            <!--    <div class="input-group mb-3">-->
                                            <!--        <div class="input-group-append">-->
                                            <!--            <div class="input-group-append">-->
                                            <!--                <button class="btn btn-secondary form-control"></iconify-icon>-->
                                            <!--                    Convert To-->
                                            <!--                </button>-->
                                            <!--            </div>-->
                                            <!--        </div>-->
                                            <!--        <select class="custom-select form-control" id="inputGroupSelect02">-->
                                            <!--            <option selected>Active</option>-->
                                            <!--            <option value="1">Void</option>-->
                                            <!--        </select>-->
                                            <!--        <div class="input-group-append">-->
                                            <!--            <div class="input-group-append">-->
                                            <!--                <button-->
                                            <!--                    class="btn btn- btn-success btn-outline-success form-control"-->
                                            <!--                    style="color: antiquewhite" type="button">Apply-->
                                            <!--                </button>-->
                                            <!--            </div>-->
                                            <!--        </div>-->
                                            <!--    </div>-->
                                            <!--</div>-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Future Payment --}}
                        <div class="modal right fade" id="addPaymentsGeneralFuture" tabindex="-1" role="dialog"
                            aria-modal="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title text-center">Add Payment</h4>
                                        <button type="button" class="btn-close xs-close"
                                            data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <form method="POST"
                                                    action="/clientViewPaymentAddGeneralFuture/{{ $clientId }}/{{ $AuthUser->userName }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @method('POST')
                                                    <table style="width: 100%"
                                                        id="insertAndDeleteTablePaymentGeneralFuture">
                                                        <div class="form-group row">
                                                            <tr>
                                                                <td style="width: 15%">
                                                                    <div class="input-group mb-3">
                                                                        <span style="font-size: 13px;"> <b>Applications</b>
                                                                            <span class="text-danger">*</span> </span>
                                                                    </div>
                                                                </td>
                                                                <td style="width: 45%">
                                                                    <div class="input-group mb-3">
                                                                        <select class="form-control" id="payGenAppFut" name="payGenAppFut" required>
                                                                            {{-- <option value="No Application">No Application</option> --}}
                                                                             @foreach ($payOption as $payOption)
                                                                                <option value="{{ $payOption->id }}">
                                                                                    {{ $payOption->name }},
                                                                                    {{ $payOption->course }},
                                                                                    {{ 'AP' . sprintf('%04d', $payOption->id) }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </td>
                                                                <td style="width: 15%">
                                                                    <div class="input-group mb-3">
                                                                        <span style="font-size: 13px;"> <b>Payment Date</b>
                                                                            <span class="text-danger">*</span> </span>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <span
                                                                                class="input-group-text form-control">$</span>
                                                                        </div>
                                                                        <input class="form-control" type="date"
                                                                            name="paymentDateGeneralFuture"
                                                                            value="<?php echo date('Y-m-d'); ?>" required />
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </div>
                                                    </table>
                                                    <h4></h4>
                                                    <!--  Bootstrap table-->
                                                    <div class="row">
                                                        <div class="col-md-12">

                                                            <table style="width: 100%"
                                                                id="insertAndDeleteTablePaymentGeneralFuture">
                                                                <div class="form-group row">
                                                                    <input type="hidden" name="invoiceIdForPaymentFuture"
                                                                        id="invoiceIdForPaymentFuture" value="Uninvoiced">
                                                                    <input type="hidden"
                                                                        name="outstandingAmountForUpdateFuture"
                                                                        id="outstandingAmountForUpdateFuture"
                                                                        value="Nothing">
                                                                    <input type="hidden" name="remainingAmountFuture"
                                                                        id="remainingAmountFuture">
                                                                    <tr>
                                                                        <td style="width: 25%">
                                                                            <div class="input-group mb-3">
                                                                                <span style="font-size: 13px;">
                                                                                    <b>Amount</b> <span
                                                                                        class="text-danger">*</span>
                                                                                </span>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="input-group mb-3">
                                                                                <div class="input-group-prepend">
                                                                                    <span
                                                                                        class="input-group-text form-control">$</span>
                                                                                </div>
                                                                                <input type="text"
                                                                                    name='paymentAmountGeneralFuture'
                                                                                    placeholder='Enter Amount'
                                                                                    id="paymentAmountGeneralFuture"
                                                                                    class="form-control paymentFeeGeneralFuture"
                                                                                    step="0.00" min="0"
                                                                                    value="" autocomplete="off"
                                                                                    required />
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 25%">
                                                                            <div class="input-group mb-3">
                                                                                <span style="font-size: 13px;"> <b>Payment
                                                                                        Method</b> <span
                                                                                        class="text-danger">*</span>
                                                                                </span>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="input-group mb-3">
                                                                                <div class="input-group-prepend">
                                                                                    <span
                                                                                        class="input-group-text form-control"></span>
                                                                                </div>
                                                                                <input type="text"
                                                                                    name='paymentMethodGeneralFuture'
                                                                                    placeholder='Enter Payment Method'
                                                                                    id="paymentMethodGeneralFuture"
                                                                                    class="form-control" required />
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 25%">
                                                                            <div class="input-group mb-3">
                                                                                <span style="font-size: 13px;"> <b>Payment
                                                                                        Type</b> <span
                                                                                        class="text-danger">*</span>
                                                                                </span>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="input-group mb-3">
                                                                                <div class="input-group-prepend">
                                                                                    <span
                                                                                        class="input-group-text form-control"></span>
                                                                                </div>

                                                                                <select class="form-control"
                                                                                    name="paymentTypeGeneralFuture"
                                                                                    id="paymentTypeGeneralFuture" required>
                                                                                    <option value="">Select Payment
                                                                                        Type</option>
                                                                                    <option value="Client to Company">
                                                                                        Client to Company
                                                                                    </option>
                                                                                    <option value="Company to Client">
                                                                                        Company to Client
                                                                                    </option>
                                                                                    <option value="Client to Company">
                                                                                        Client to College
                                                                                    </option>
                                                                                    <option value="Company to Client">
                                                                                        College to Client
                                                                                    </option>
                                                                                </select>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 25%">
                                                                            <div class="input-group mb-3">
                                                                                <span style="font-size: 13px;">
                                                                                    <b>Description</b> <span
                                                                                        class="text-danger">*</span>
                                                                                </span>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="input-group mb-3">
                                                                                <textarea rows="5" name="paymentDescriptionGeneralFuture" class="form-control" style="resize: none;"
                                                                                    placeholder="Description" id="descriptionGeneralFuture" required></textarea>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                </div>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="text-center py-3">
                                                        <button type="submit" id="generalSavePaymentFuture"
                                                            class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                                        <button type="button" class="btn btn-secondary btn-rounded"
                                                            aria-label="close" data-bs-dismiss="modal">Cancel</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Create General Payments Modal starts here --}}
                        <div class="modal right fade" id="addPaymentsGeneral" tabindex="-1" role="dialog"
                            aria-modal="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title text-center">Add Payment</h4>
                                        <button type="button" class="btn-close xs-close"
                                            data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <form method="POST"
                                                    action="/clientViewPaymentAddGeneral/{{ $clientId }}/{{ $AuthUser->userName }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @method('POST')
                                                    <table style="width: 100%" id="insertAndDeleteTablePaymentGeneral">
                                                        <div class="form-group row">
                                                            <tr>
                                                                <td style="width: 15%">
                                                                    <div class="input-group mb-3">
                                                                        <span style="font-size: 13px;"> <b>Applications</b>
                                                                            <span class="text-danger">*</span> </span>
                                                                    </div>
                                                                </td>
                                                                <td style="width: 45%">
                                                                    <div class="input-group mb-3">
                                                                        <select class="form-control" id="payGenApp"
                                                                            name="payGenApp" required>
                                                                            @foreach ($payOptionView as $payOptionView)
                                                                            <option value="{{ $payOptionView->id }}">
                                                                                {{ $payOptionView->name }},
                                                                                {{ $payOptionView->course }},
                                                                                {{ 'AP' . sprintf('%04d', $payOptionView->id) }}
                                                                            </option>
                                                                        @endforeach
                                                                        </select>
                                                                    </div>
                                                                </td>
                                                                <td style="width: 15%">
                                                                    <div class="input-group mb-3">
                                                                        <span style="font-size: 13px;"> <b>Payment Date</b>
                                                                            <span class="text-danger">*</span> </span>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <span
                                                                                class="input-group-text form-control">$</span>
                                                                        </div>
                                                                        <input class="form-control" type="date"
                                                                            name="paymentDateGeneral"
                                                                            value="<?php echo date('Y-m-d'); ?>" required />
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </div>
                                                    </table>
                                                    <h4></h4>
                                                    <!--  Bootstrap table-->
                                                    <div class="row">
                                                        <div class="col-md-12">

                                                            <table style="width: 100%"
                                                                id="insertAndDeleteTablePaymentGeneral">
                                                                <div class="form-group row">
                                                                    <input type="hidden" name="invoiceIdForPayment"
                                                                        id="invoiceIdForPayment" value="Uninvoiced">
                                                                    <input type="hidden"
                                                                        name="outstandingAmountForUpdate"
                                                                        id="outstandingAmountForUpdate" value="Nothing">
                                                                    <input type="hidden" name="remainingAmount"
                                                                        id="remainingAmount">
                                                                    <tr>
                                                                        <td style="width: 25%">
                                                                            <div class="input-group mb-3">
                                                                                <span style="font-size: 13px;">
                                                                                    <b>Amount</b> <span
                                                                                        class="text-danger">*</span>
                                                                                </span>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="input-group mb-3">
                                                                                <div class="input-group-prepend">
                                                                                    <span
                                                                                        class="input-group-text form-control">$</span>
                                                                                </div>
                                                                                <input type="text"
                                                                                    name='paymentAmountGeneral'
                                                                                    placeholder='Enter Amount'
                                                                                    id="paymentAmountGeneral"
                                                                                    class="form-control paymentFeeGeneral"
                                                                                    step="0.00" min="0"
                                                                                    value="" autocomplete="off"
                                                                                    required />
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 25%">
                                                                            <div class="input-group mb-3">
                                                                                <span style="font-size: 13px;"> <b>Payment
                                                                                        Method</b> <span
                                                                                        class="text-danger">*</span>
                                                                                </span>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="input-group mb-3">
                                                                                <div class="input-group-prepend">
                                                                                    <span
                                                                                        class="input-group-text form-control"></span>
                                                                                </div>
                                                                                <input type="text"
                                                                                    name='paymentMethodGeneral'
                                                                                    placeholder='Enter Payment Method'
                                                                                    id="paymentMethodGeneral"
                                                                                    class="form-control" required />
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 25%">
                                                                            <div class="input-group mb-3">
                                                                                <span style="font-size: 13px;"> <b>Payment
                                                                                        Type</b> <span
                                                                                        class="text-danger">*</span>
                                                                                </span>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="input-group mb-3">
                                                                                <div class="input-group-prepend">
                                                                                    <span
                                                                                        class="input-group-text form-control"></span>
                                                                                </div>

                                                                                <select class="form-control"
                                                                                    name="paymentTypeGeneral"
                                                                                    id="paymentTypeGeneral" required>
                                                                                    <option value="">Select Payment
                                                                                        Type</option>
                                                                                    <option value="Client to Company">
                                                                                        Client to Company
                                                                                    </option>
                                                                                    <option value="Company to Client">
                                                                                        Company to Client
                                                                                    </option>
                                                                                    <option value="Client to Company">
                                                                                        Client to College
                                                                                    </option>
                                                                                    <option value="Company to Client">
                                                                                        College to Client
                                                                                    </option>
                                                                                </select>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 25%">
                                                                            <div class="input-group mb-3">
                                                                                <span style="font-size: 13px;">
                                                                                    <b>Description</b> <span
                                                                                        class="text-danger">*</span>
                                                                                </span>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="input-group mb-3">
                                                                                <textarea rows="5" name="paymentDescriptionGeneral" class="form-control" style="resize: none;"
                                                                                    placeholder="Description" id="descriptionGeneral" required></textarea>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                </div>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="text-center py-3">
                                                        <button type="submit" id="generalSavePayment"
                                                            class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                                        <button type="button" class="btn btn-secondary btn-rounded"
                                                            aria-label="close" data-bs-dismiss="modal">Cancel</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal right fade" id="addPaymentsGeneralPayOnly" tabindex="-1" role="dialog"
                            aria-modal="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title text-center">Add Payment</h4>
                                        <button type="button" class="btn-close xs-close"
                                            data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <form method="POST"
                                                    action="/clientViewPaymentAddGeneralPayOnly/{{ $clientId }}/{{ $AuthUser->userName }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @method('POST')
                                                    <table style="width: 100%" id="insertAndDeleteTablePaymentGeneralPO">
                                                        <div class="form-group row">
                                                            <tr>
                                                                <td style="width: 15%">
                                                                    <div class="input-group mb-3">
                                                                        <span style="font-size: 13px;"> <b>Applications</b>
                                                                            <span class="text-danger">*</span> </span>
                                                                    </div>
                                                                </td>
                                                                <td style="width: 45%">
                                                                    <div class="input-group mb-3">
                                                                        <select class="form-control" id="payGenAppPayOnly"
                                                                            name="payGenAppPayOnly" required>
                                                                            @foreach ($payOptionViewNew as $payOptionViewNew)
                                                                            <option value="{{ $payOptionViewNew->id }}">
                                                                                {{ $payOptionViewNew->name }},
                                                                                {{ $payOptionViewNew->course }},
                                                                                {{ 'AP' . sprintf('%04d', $payOptionViewNew->id) }}
                                                                            </option>
                                                                        @endforeach
                                                                        </select>
                                                                    </div>
                                                                </td>
                                                                <td style="width: 15%">
                                                                    <div class="input-group mb-3">
                                                                        <span style="font-size: 13px;"> <b>Payment Date</b>
                                                                            <span class="text-danger">*</span> </span>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <span
                                                                                class="input-group-text form-control">$</span>
                                                                        </div>
                                                                        <input class="form-control" type="date"
                                                                            name="paymentDateGeneralPO"
                                                                            id="paymentDateGeneralPO"
                                                                            value="<?php echo date('Y-m-d'); ?>" required />
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </div>
                                                    </table>
                                                    <h4></h4>
                                                    <!--  Bootstrap table-->
                                                    <div class="row">
                                                        <div class="col-md-12">

                                                            <table style="width: 100%"
                                                                id="insertAndDeleteTablePaymentGeneral">
                                                                <div class="form-group row">
                                                                    <input type="hidden" name="iddPO" id="iddPO"
                                                                        value="Uninvoiced">
                                                                    <input type="hidden" name="paymentInvoiceIdPO"
                                                                        id="paymentInvoiceIdPO" value="Uninvoiced">
                                                                    <input type="hidden" name="invoiceIdForPaymentPO"
                                                                        id="invoiceIdForPaymentPO" value="Uninvoiced">
                                                                    <input type="hidden"
                                                                        name="outstandingAmountForUpdatePO"
                                                                        id="outstandingAmountForUpdatePO" value="Nothing">
                                                                    <input type="hidden" name="remainingAmountPO"
                                                                        id="remainingAmountPO">
                                                                    <tr>
                                                                        <td style="width: 25%">
                                                                            <div class="input-group mb-3">
                                                                                <span style="font-size: 13px;">
                                                                                    <b>Amount</b> <span
                                                                                        class="text-danger">*</span>
                                                                                </span>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="input-group mb-3">
                                                                                <div class="input-group-prepend">
                                                                                    <span
                                                                                        class="input-group-text form-control">$</span>
                                                                                </div>
                                                                                <input type="text"
                                                                                    name='paymentAmountGeneralPO'
                                                                                    placeholder='Enter Amount'
                                                                                    id="paymentAmountGeneralPO"
                                                                                    class="form-control paymentFeeGeneral"
                                                                                    step="0.00" min="0"
                                                                                    value="" autocomplete="off"
                                                                                    required />
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 25%">
                                                                            <div class="input-group mb-3">
                                                                                <span style="font-size: 13px;"> <b>Payment
                                                                                        Method</b> <span
                                                                                        class="text-danger">*</span>
                                                                                </span>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="input-group mb-3">
                                                                                <div class="input-group-prepend">
                                                                                    <span
                                                                                        class="input-group-text form-control"></span>
                                                                                </div>
                                                                                <input type="text"
                                                                                    name='paymentMethodGeneralPO'
                                                                                    placeholder='Enter Payment Method'
                                                                                    id="paymentMethodGeneralPO"
                                                                                    class="form-control" required />
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 25%">
                                                                            <div class="input-group mb-3">
                                                                                <span style="font-size: 13px;"> <b>Payment
                                                                                        Type</b> <span
                                                                                        class="text-danger">*</span>
                                                                                </span>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="input-group mb-3">
                                                                                <div class="input-group-prepend">
                                                                                    <span
                                                                                        class="input-group-text form-control"></span>
                                                                                </div>

                                                                                <select class="form-control"
                                                                                    name="paymentTypeGeneralPO"
                                                                                    id="paymentTypeGeneralPO" required>
                                                                                    <option value="">Select Payment
                                                                                        Type</option>
                                                                                    <option value="Client to Company">
                                                                                        Client to Company
                                                                                    </option>
                                                                                    <option value="Company to Client">
                                                                                        Company to Client
                                                                                    </option>
                                                                                    <option value="Client to Company">
                                                                                        Client to College
                                                                                    </option>
                                                                                    <option value="Company to Client">
                                                                                        College to Client
                                                                                    </option>
                                                                                </select>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 25%">
                                                                            <div class="input-group mb-3">
                                                                                <span style="font-size: 13px;">
                                                                                    <b>Description</b> <span
                                                                                        class="text-danger">*</span>
                                                                                </span>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="input-group mb-3">
                                                                                <textarea rows="5" name="paymentDescriptionGeneralPO" class="form-control" style="resize: none;"
                                                                                    placeholder="Description" id="descriptionGeneralPO" required></textarea>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                </div>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="text-center py-3">
                                                        <button type="submit" id="generalSavePayment"
                                                            class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                                        <button type="button" class="btn btn-secondary btn-rounded"
                                                            aria-label="close" data-bs-dismiss="modal">Cancel</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Create PaymentsModal ends here --}}
                        {{-- General Account ends Here --}}
                        <style>
                            .divSize {
                                max-height: 180px;
                                /* display: inline; */
                            }

                            .thumbnail img {
                                /* max-width:100%; */
                                max-height: 100px;
                                object-fit: contain;
                                /* position: relative; */
                            }

                            .thumbnailInvoice img {
                                /* max-width:100%; */
                                max-height: 250px;
                                max-width: 100%;
                                min-width: 100%;
                                object-fit: contain;
                                /* position: relative; */
                            }
                        </style>

                        <div class="tab-pane fade" id="studentAccount" role="tabpanel"
                            aria-labelledby="studentAccount-tab">
                            <div class="row divSize">
                                <div class="col-sm-6 col-md-4">
                                    <div class="thumbnail">
                                        <img src="/images/total.png" alt="" style="" ALIGN="left">
                                        <div class="caption">
                                            <h4><b>Total Invoice Amount</b> </h4>
                                            <h4> &nbsp;&nbsp; <b>${{ $totalInvoiceAmountStudent }}</b> </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="thumbnail">
                                        <img src="/images/paid.png" alt="" style="" ALIGN="left">
                                        <div class="caption">
                                            <h4><b>Total Paid Amount</b> </h4>
                                            <h4> &nbsp;&nbsp; <b>${{ $totalPaymentAmountStudent }}</b> </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="thumbnail">
                                        <img src="/images/due.png" alt="" style="" ALIGN="left">
                                        <div class="caption">
                                            <h4><b>Total Due Amount</b> </h4>
                                            <h4> &nbsp;&nbsp; <b>${{ $totalRemainingAmountStudent }}</b> </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @include('tabFiles.studentAccount')
                        </div>
                        <div class="tab-pane fade" id="visaAccount" role="tabpanel"
                            aria-labelledby="visaAccount-tab">
                            <div class="row divSize">
                                <div class="col-sm-6 col-md-4">
                                    <div class="thumbnail">
                                        <img src="/images/total.png" alt="" style="" ALIGN="left">
                                        <div class="caption">
                                            <h4><b>Total Invoice Amount</b> </h4>
                                            <h4> &nbsp;&nbsp; <b>${{ $totalInvoiceAmountVis }}</b> </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="thumbnail">
                                        <img src="/images/paid.png" alt="" style="" ALIGN="left">
                                        <div class="caption">
                                            <h4><b>Total Paid Amount</b> </h4>
                                            <h4> &nbsp;&nbsp; <b>${{ $totalPaymentAmountVis }}</b> </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="thumbnail">
                                        <img src="/images/due.png" alt="" style="" ALIGN="left">
                                        <div class="caption">
                                            <h4><b>Total Due Amount</b> </h4>
                                            <h4> &nbsp;&nbsp; <b>${{ $totalRemainingAmountVis }}</b> </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @include('tabFiles.visaAccount')
                        </div>
                        <div class="tab-pane fade" id="collegeAccount" role="tabpanel"
                            aria-labelledby="collegeAccount-tab">
                            <div class="row divSize">
                                <div class="col-sm-6 col-md-4">
                                    <div class="thumbnail">
                                        <img src="/images/total.png" alt="" style="" ALIGN="left">
                                        <div class="caption">
                                            <h4><b>Total Invoice Amount</b> </h4>
                                            <h4> &nbsp;&nbsp; <b>${{ $totalAmountCollege }}</b> </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="thumbnail">
                                        <img src="/images/paid.png" alt="" style="" ALIGN="left">
                                        <div class="caption">
                                            <h4><b>Total Paid Amount</b> </h4>
                                            <h4> &nbsp;&nbsp; <b>${{ $totalPaymentCollege }}</b> </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="thumbnail">
                                        <img src="/images/due.png" alt="" style="" ALIGN="left">
                                        <div class="caption">
                                            <h4><b>Total Due Amount</b> </h4>
                                            <h4> &nbsp;&nbsp; <b>${{ $remamountCollege }}</b> </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @include('tabFiles.collegeAccount')
                        </div>
                        <div class="tab-pane fade" id="subAgentAccount" role="tabpanel"
                            aria-labelledby="subAgentAccount-tab">
                            <div class="row divSize">
                                <div class="col-sm-6 col-md-4">
                                    <div class="thumbnail">
                                        <img src="/images/total.png" alt="" style="" ALIGN="left">
                                        <div class="caption">
                                            <h4><b>Total Invoice Amount</b> </h4>
                                            <h4> &nbsp;&nbsp; <b>${{ $totalAmountCollegeAg }}</b> </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="thumbnail">
                                        <img src="/images/paid.png" alt="" style="" ALIGN="left">
                                        <div class="caption">
                                            <h4><b>Total Paid Amount</b> </h4>
                                            <h4> &nbsp;&nbsp; <b>${{ $totalPaymentCollegeAg }}</b> </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="thumbnail">
                                        <img src="/images/due.png" alt="" style="" ALIGN="left">
                                        <div class="caption">
                                            <h4><b>Total Due Amount</b> </h4>
                                            <h4> &nbsp;&nbsp; <b>${{ $remamountCollegeAg }}</b> </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @include('tabFiles.subAgentAccounts')
                        </div>
                    </div>
                </div>
                {{-- College account tab --}}
                <div class="tab-pane fade" id="collegeApp" role="tabpanel" aria-labelledby="collegeApp-tab">
                      @include('tabFiles.Application')
                </div>
                {{-- College account tab --}}
                {{-- Overview  tab --}}
                <div class="tab-pane fade show active" id="overview" role="tabpanel"
                    aria-labelledby="overview-tab">
                 @include('tabFiles.overview')
                </div>
                {{-- Overview tab ends --}}
                {{-- personal account tab --}}
                <div class="tab-pane fade" id="personalAccount" role="tabpanel"
                    aria-labelledby="personalAccount-tab">
                    <div class="row">
                        <div class="content container-fluid">
                            <div class="page-header pt-3 mb-0">
                                <div class="card ">
                                    <div class="tab-content p-0">
                                        <div id="emp_profile" class="pro-overview tab-pane fade show active">
                                            <div class="row">
                                                <div class="col-md-6 d-flex">
                                                    <div class="card profile-box flex-fill">
                                                        <div class="card-body">
                                                            <h3 class="card-title">Personal Informations <a
                                                                    data-bs-target="#modalPersonalInfo"
                                                                    data-bs-toggle="modal" class="edit-icon"
                                                                    href="#" id="personalInf"><i
                                                                        class='bx bxs-pencil'></i></a>
                                                            </h3>
                                                            <ul class="personal-info">
                                                                <li>
                                                                    <div class="title">Passport No.</div>
                                                                    <div class="text">
                                                                        {{ $leadPersonalData->passportNo }}
                                                                    </div>
                                                                </li>
                                                                <li>
                                                                    <div class="title">Passport Exp Date.</div>
                                                                    <div class="text">
                                                                        {{ $profileInfo->passportExpire }}</div>
                                                                </li>
                                                                <li>
                                                                    <div class="title">Nationality</div>
                                                                    <div class="text">
                                                                        {{ $profileInfo->nationality }}</div>
                                                                </li>
                                                                <li>
                                                                    <div class="title">Religion</div>
                                                                    <div class="text">{{ $profileInfo->religion }}
                                                                    </div>
                                                                </li>
                                                                <li>
                                                                    <div class="title">Marital status</div>
                                                                    <div class="text">
                                                                        {{ $profileInfo->maritalStatus }}</div>
                                                                </li>
                                                                @if ($profileInfo->maritalStatus == 'Married')
                                                                    <li>
                                                                        <div class="title">Employment of spouse</div>
                                                                        <div class="text">
                                                                            {{ $profileInfo->empOfSpouse }}</div>
                                                                    </li>
                                                                    <li>
                                                                        <div class="title">No. of children</div>
                                                                        <div class="text">
                                                                            {{ $profileInfo->noOfChildren }}</div>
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
                                                                    data-bs-target="#modalPersonalEmergency"
                                                                    data-bs-toggle="modal" class="edit-icon"
                                                                    href="#"><i class='bx bxs-pencil'></i></a>
                                                            </h3>
                                                            <h5 class="section-title">Primary</h5>
                                                            <ul class="personal-info">
                                                                <li>
                                                                    <div class="title">Name</div>
                                                                    <div class="text">
                                                                        {{ $emergency->emergencyPrimaryName }}</div>
                                                                </li>
                                                                <li>
                                                                    <div class="title">Relationship</div>
                                                                    <div class="text">
                                                                        {{ $emergency->emergencyPrimaryRel }}</div>
                                                                </li>
                                                                <li>
                                                                    <div class="title">Phone </div>
                                                                    <div class="text">
                                                                        {{ $emergency->emergencyPrimaryPhone1 }},
                                                                        {{ $emergency->emergencyPrimaryPhone2 }}</div>
                                                                </li>
                                                            </ul>
                                                            <hr>
                                                            <h5 class="section-title">Secondary</h5>
                                                            <ul class="personal-info">
                                                                <li>
                                                                    <div class="title">Name</div>
                                                                    <div class="text">
                                                                        {{ $emergency->emergencySecName }}</div>
                                                                </li>
                                                                <li>
                                                                    <div class="title">Relationship</div>
                                                                    <div class="text">
                                                                        {{ $emergency->emergencySecRel }}</div>
                                                                </li>
                                                                <li>
                                                                    <div class="title">Phone </div>
                                                                    <div class="text">
                                                                        {{ $emergency->emergencySecPhone1 }},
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
                                                            <h3 class="card-title">Bank information <a
                                                                    data-bs-target="#modalPersonalBank"
                                                                    data-bs-toggle="modal" class="edit-icon"
                                                                    href="#"><i class='bx bxs-pencil'></i></a>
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
                                                                    data-bs-target="#modalPersonalFamily"
                                                                    data-bs-toggle="modal" class="edit-icon"
                                                                    href="#">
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
                                                                    data-bs-target="#modalPersonalEducation"
                                                                    data-bs-toggle="modal" class="edit-icon"
                                                                    href="#">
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
                                                                                    <a href="profile.html#/"
                                                                                        class="name">
                                                                                        {{ $item->eduUnivName }} </a>
                                                                                    <div>{{ $item->eduDegree }} &nbsp;
                                                                                        {{ $item->eduDegreeName }} </div>
                                                                                    <span
                                                                                        class="time">{{ $item->eduYearFrom }}
                                                                                        to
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
                                                            <h3 class="card-title">Experience <a
                                                                    data-bs-target="#modalPersonalExperience"
                                                                    data-bs-toggle="modal" class="edit-icon"
                                                                    href="#">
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
                                                                                    <a href="profile.html#/"
                                                                                        class="name">
                                                                                        {{ $item->expOrgName }} </a>
                                                                                    <div>Position -
                                                                                        {{ $item->expOrgPosition }} &nbsp;
                                                                                        <span
                                                                                            class="time">{{ $item->expJoinDate }}
                                                                                            to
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
                        <div class="modal fade" id="modalLoginProfilePic" tabindex="-1" role="dialog"
                            aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog cascading-modal modal-avatar modal-sm" role="document">
                                <!--Content-->
                                <div class="modal-content modalstructure">

                                    <!--Header-->
                                    <div class="modal-header">
                                        <img src="/images/{{ $AuthUser->avatar }}" alt="avatar"
                                            class="rounded-circle img-responsive imagecenter"
                                            style="height: 100px; width: 100px; object-fit: contain; " />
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
                                                        <img src="/images/{{ $AuthUser->avatar }}"
                                                            style="object-fit: contain;" class="picture-src"
                                                            id="wizardPicturePreview" title="">
                                                        <input type="file" name="avatar" id="wizard-picture"
                                                            class="form-control">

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
                        <div class="modal fade" id="modalLoginAvatar" tabindex="-1" role="dialog"
                            aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog cascading-modal modal-avatar modal-sm" role="document">
                                <!--Content-->
                                <div class="modal-content modalstructure">

                                    <!--Header-->
                                    <div class="modal-header">
                                        <img src="/images/{{ $AuthUser->avatar }}" alt="avatar"
                                            class="rounded-circle img-responsive imagecenter"
                                            style="height: 100px; width: 100px;object-fit: contain; " />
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
                                            <form method="POST"
                                                action="{{ url('profilePersonal/' . $AuthUser->id) }}"
                                                id="profilePersonal" enctype="multipart/form-data">
                                                @csrf
                                                @method('POST')
                                                <table style="width:100%">
                                                    <div class="form-group row">
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; ">
                                                                    <b>UserName</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="First Name" name="profileUsername"
                                                                    id="profile-username"
                                                                    value="{{ $AuthUser->userName }}"
                                                                    onKeyUp="requiredAndCharacterInput('profile-username')"
                                                                    readonly>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; ">
                                                                    <b>Join Date</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <label><input class="form-control phoneLegthControl"
                                                                        type="date" id="dateOfJoin"
                                                                        name="dateOfJoin"
                                                                        value="{{ $profile[0]->dateOfJoin }}"
                                                                        onKeyUp="requiredOnly('dateOfJoin')">
                                                                </label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; ">
                                                                    <b>Phone No</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input id="phone" type="tel"
                                                                    name="phoneNumber"
                                                                    class="form-control phoneLegthControl"
                                                                    onKeyUp="requiredPhoneNumber('phone')"
                                                                    value="{{ $AuthUser->phoneNumber }}" />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Email</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="email"
                                                                    placeholder="Email" name="emailAddress"
                                                                    value="{{ $AuthUser->email }}">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Birthday</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <label><input class="form-control phoneLegthControl"
                                                                        type="date" id="duedate"
                                                                        name="dateOfBirth"
                                                                        value="{{ $profile[0]->DOB }}"
                                                                        onKeyUp="requiredOnly('duedate')">
                                                                </label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Address</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Street Name" name="street"
                                                                    id="contactStreet" value="{{ $AuthUser->street }}"
                                                                    onKeyUp="requiredCharacterNumberDash('contactStreet')">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>

                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    id="contactDistrict" placeholder="Suburb/District"
                                                                    name="district" value="{{ $AuthUser->district }}"
                                                                    onKeyUp="requiredCharacterNumberDash('contactDistrict')">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="State" name="state"
                                                                    id="contactState" value="{{ $AuthUser->state }}"
                                                                    onKeyUp="requiredCharacterNumberDash('contactState')">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>

                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Postcode" name="postCode"
                                                                    id="contactPostCode"
                                                                    value="{{ $AuthUser->postCode }}"
                                                                    onKeyUp="requiredCharacterNumberDash('contactPostCode')">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td>
                                                                <select id="country" name="country"
                                                                    class="form-control" onchange="checkInput7()">
                                                                    <option value="">Select Country</option>
                                                                    @foreach ($country as $countries)
                                                                        <option value="{{ $countries->code }}"
                                                                            {{ $countries->code == $AuthUser->country ? 'selected' : '' }}>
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
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Reports
                                                                        to</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Reports to" name="reportTo"
                                                                    id="reportTo"
                                                                    onKeyUp="requiredAndCharacterInput('contactStreet')"
                                                                    value=" {{ $profile[0]->reportsTo }}">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Gender</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                @if ($AuthUser->sex == 1)
                                                                    <label><input type="radio" name="sex"
                                                                            value="Male" checked>
                                                                        Male</label>
                                                                    &nbsp; &nbsp;
                                                                    <label><input type="radio" name="sex"
                                                                            value="Female">
                                                                        Female</label> &nbsp; &nbsp;
                                                                @else
                                                                    <label><input type="radio" name="sex"
                                                                            value="Male">
                                                                        Male</label>
                                                                    &nbsp; &nbsp;
                                                                    <label><input type="radio" name="sex"
                                                                            value="Female" checked>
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
                        <div class="modal fade" id="modalPersonalInfo" tabindex="-1" role="dialog"
                            aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog cascading-modal modal-avatar modal-sm" role="document">
                                <!--Content-->
                                <div class="modal-content modalstructure">

                                    <!--Header-->
                                    <div class="modal-header">
                                        <img src="/images/{{ $AuthUser->avatar }}" alt="avatar"
                                            class="rounded-circle img-responsive imagecenter"
                                            style="height: 100px; width: 100px;object-fit: contain; " />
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
                                            <form method="POST"
                                                action="/profilePersonalInfoClient/{{ $clientId }}"
                                                id="profilePersonalInfoClient" enctype="multipart/form-data">
                                                @csrf
                                                @method('POST')
                                                <table style="width:100%">
                                                    <div class="form-group row">
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>UserName</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="First Name" name="profileUsernameInfo"
                                                                    id="profile-usernameInfo"
                                                                    value="{{ $AuthUser->userName }}"
                                                                    onKeyUp="requiredCharacterNumberDash('profile-usernameInfo')"
                                                                    readonly />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; ">
                                                                    <b>PassportNo</b>
                                                                    <span class="text-danger">
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Passport Number"
                                                                    name="profilePassportInfo" id="profilePassportInfo"
                                                                    value="{{ $leadPersonalData->passportNo }}"
                                                                    onKeyUp="requiredCharacterNumberDash('profilePassportInfo')" />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label" style="font-size: 1.1em;">
                                                                    <b>Passport
                                                                        Expiry Date</b>
                                                                </label>
                                                            </td>
                                                            <td>
                                                                <label><input class="form-control phoneLegthControl"
                                                                        type="date" id="passportExpiry"
                                                                        name="passportExpiry"
                                                                        value="{{ $profileInfo->passportExpire }}"
                                                                        onKeyUp="requiredOnly('passportExpiry')" />
                                                                </label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; ">
                                                                    <b>Nationality</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Nationality" name="nationality"
                                                                    id="nationality"
                                                                    value="{{ $profileInfo->nationality }}"
                                                                    onKeyUp="requiredCharacterNumberDash('nationality')" />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Religion</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Religion Eg: Hindu" name="religion"
                                                                    id="religion"
                                                                    value="{{ $profileInfo->religion }}"
                                                                    onKeyUp="requiredCharacterNumberDash('religion')" />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Marital
                                                                        Status</b>
                                                                    <span class="text-danger">
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                @if ($profileInfo->maritalStatus == 'Married')
                                                                    <label><input type="radio" id="maritalStatus1"
                                                                            name="maritalStatus" value="Single">
                                                                        Single</label>
                                                                    &nbsp; &nbsp;
                                                                    <label><input type="radio" id="maritalStatus2"
                                                                            name="maritalStatus" value="Married"
                                                                            checked>
                                                                        Married</label> &nbsp; &nbsp;
                                                                @else
                                                                    <label><input type="radio" id="maritalStatus1"
                                                                            name="maritalStatus" value="Single" checked>
                                                                        Single</label>
                                                                    &nbsp; &nbsp;
                                                                    <label><input type="radio" id="maritalStatus2"
                                                                            name="maritalStatus" value="Married">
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
                                                                <input class="form-control Married hideOrSHowlabel"
                                                                    type="text"
                                                                    placeholder="Occupation Eg: Housewife"
                                                                    name="occupation"
                                                                    value="{{ $profileInfo->empOfSpouse }}"
                                                                    id="occupation"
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
                                                                <input class="form-control Married hideOrSHowlabel"
                                                                    type="text" min="0" max="9"
                                                                    maxlength="1" placeholder="Children if any?"
                                                                    name="children"
                                                                    value="{{ $profileInfo->noOfChildren }}"
                                                                    id="children" onKeyUp="numberOnly('children')" />
                                                            </td>
                                                        </tr>

                                                    </div>
                                                </table>
                                                <div class="text-center py-3">
                                                    <button type="submit" form="profilePersonalInfoClient"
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
                                            class="rounded-circle img-responsive imagecenter"
                                            style="height: 100px; width: 100px; object-fit: contain;" />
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
                                            <form method="POST"
                                                action="/profilePersonalEmergencyClient/{{ $clientId }}"
                                                id="profilePersonalEmergency" enctype="multipart/form-data">
                                                @csrf
                                                @method('POST')
                                                <table style="width:100%">
                                                    <div class="form-group row">
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>UserName</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Name" name="profileUsernameEmergencyP"
                                                                    id="profile-usernameEmergencyP"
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
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Name</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Name" name="profileNameEmergencyP"
                                                                    id="profileNameEmergencyP"
                                                                    value="{{ $emergency->emergencyPrimaryName }}"
                                                                    onKeyUp="requiredCharacterNumberDash('profileNameEmergencyP')"
                                                                    required />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Relation</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Relation"
                                                                    name="profileRelationEmergencyP"
                                                                    id="profileRelationEmergencyP"
                                                                    value="{{ $emergency->emergencyPrimaryRel }}"
                                                                    onKeyUp="requiredCharacterNumberDash('profileRelationEmergencyP')"
                                                                    required />
                                                            </td>
                                                        </tr>
                                                        <td>
                                                            <label class="col-form-label" style="font-size: 1.1em; ">
                                                                <b>Phone No</b>
                                                                <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                </span></label>
                                                        </td>
                                                        <td>
                                                            <input id="emergencyPhone" type="tel"
                                                                name="phoneNumberPrimary1"
                                                                class="form-control phoneLegthControl"
                                                                onKeyUp="requiredPhoneNumber('emergencyPhone')"
                                                                value="{{ $emergency->emergencyPrimaryPhone1 }}"
                                                                required />
                                                        </td>
                                                        <tr>

                                                            <td>

                                                            </td>
                                                            <td>
                                                                <input id="emergencyPhone2" type="tel"
                                                                    name="phoneNumberPrimary2"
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
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Name</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Name" name="profileNameEmergencyS"
                                                                    id="profileNameEmergencyS"
                                                                    value="{{ $emergency->emergencySecName }}"
                                                                    onKeyUp="requiredCharacterNumberDash('profileNameEmergencyS')" />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Relation</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Relation"
                                                                    name="profileRelationEmergencyS"
                                                                    id="profileRelationEmergencyS"
                                                                    value="{{ $emergency->emergencySecRel }}"
                                                                    onKeyUp="requiredCharacterNumberDash('profileRelationEmergencyS')" />
                                                            </td>
                                                        </tr>
                                                        <td>
                                                            <label class="col-form-label" style="font-size: 1.1em; ">
                                                                <b>Phone No</b>
                                                                <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                </span></label>
                                                        </td>
                                                        <td>
                                                            <input id="emergencyPhoneSec" type="tel"
                                                                name="emergencyPhoneSec"
                                                                class="form-control phoneLegthControl"
                                                                onKeyUp="requiredPhoneNumber('emergencyPhoneSec')"
                                                                value="{{ $emergency->emergencySecPhone1 }}" />
                                                        </td>
                                                        <tr>

                                                            <td>

                                                            </td>
                                                            <td>
                                                                <input id="emergencyPhoneSec2" type="tel"
                                                                    name="emergencyPhoneSec2"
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
                        <div class="modal fade" id="modalPersonalBank" tabindex="-1" role="dialog"
                            aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog cascading-modal modal-avatar modal-sm" role="document">
                                <!--Content-->
                                <div class="modal-content modalstructure">

                                    <!--Header-->
                                    <div class="modal-header">
                                        <img src="/images/{{ $AuthUser->avatar }}" alt="avatar"
                                            class="rounded-circle img-responsive imagecenter"
                                            style="height: 100px; width: 100px; object-fit: contain;" />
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
                                            <form method="POST"
                                                action="/profilePersonalBankClient/{{ $clientId }}"
                                                id="profilePersonalBankInfo" enctype="multipart/form-data">
                                                @csrf
                                                @method('POST')
                                                <table style="width:100%">
                                                    <div class="form-group row">
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>UserName</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Name" name="profileUsernameBank"
                                                                    id="profileUsernameBank"
                                                                    value="{{ $AuthUser->userName }}"
                                                                    onKeyUp="requiredCharacterNumberDash('profileUsernameBank')"
                                                                    readonly />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Bank Name</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Bank Name" name="profileNameBank"
                                                                    id="profileNameBank"
                                                                    value="{{ $panno->bankName }}"
                                                                    onKeyUp="requiredCharacterNumberDash('profileNameBank')"
                                                                    required />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Branch</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Bank Branch" name="branchBank"
                                                                    id="branchBank" value="{{ $panno->bankBranch }}"
                                                                    onKeyUp="requiredCharacterNumberDash('branchBank')"
                                                                    required />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Account No
                                                                    </b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Bank Account Number"
                                                                    name="accountNoBranch" id="accountNoBranch"
                                                                    value="{{ $panno->bankAcc }}"
                                                                    onKeyUp="requiredCharacterNumberDash('accountNoBranch')"
                                                                    required />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>PAN No </b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Enter PAN No" name="PANNoBranch"
                                                                    id="PANNoBranch" value="{{ $panno->bankPan }}"
                                                                    onKeyUp="requiredCharacterNumberDash('PANNoBranch')"
                                                                    required />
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
                        <div class="modal fade" id="modalPersonalFamily" tabindex="-1" role="dialog"
                            aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog cascading-modal modal-avatar modal-sm" role="document">
                                <!--Content-->
                                <div class="modal-content modalstructure">

                                    <!--Header-->
                                    <div class="modal-header">
                                        <img src="/images/{{ $AuthUser->avatar }}" alt="avatar"
                                            class="rounded-circle img-responsive imagecenter"
                                            style="height: 100px; width: 100px; object-fit: contain;" />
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
                                            <form method="POST"
                                                action="/profilePersonalFamilyClient/{{ $clientId }}"
                                                id="profileFamily" enctype="multipart/form-data">
                                                @csrf
                                                @method('POST')
                                                <table style="width:100%">
                                                    <div class="form-group row">
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>UserName</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Name" name="profileFamilyUsername"
                                                                    id="profileFamilyUsername"
                                                                    value="{{ $AuthUser->userName }}"
                                                                    onKeyUp="requiredCharacterNumberDash('profileFamilyUsername')"
                                                                    readonly />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Name</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Name" name="profilefamilyName"
                                                                    id="profilefamilyName"
                                                                    onKeyUp="requiredCharacterNumberDash('profilefamilyName')"
                                                                    required />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Relation</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Relation" name="profileFamilyRelation"
                                                                    id="profileFamilyRelation"
                                                                    onKeyUp="requiredCharacterNumberDash('profileFamilyRelation')"
                                                                    required />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>DOB</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <label><input class="form-control phoneLegthControl"
                                                                        type="date" id="dateOfBirthFamily"
                                                                        name="dateOfBirthFamily"
                                                                        onKeyUp="requiredOnly('dateOfBirthFamily')"
                                                                        required>
                                                                </label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Phone No</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input id="familyPhone" type="tel"
                                                                    name="phoneFamily"
                                                                    class="form-control phoneLegthControl"
                                                                    onKeyUp="requiredPhoneNumber('familyPhone')"
                                                                    required />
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
                                            class="rounded-circle img-responsive imagecenter"
                                            style="height: 100px; width: 100px; object-fit: contain;" />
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
                                            <form method="POST"
                                                action="/profilePersonalEducationClient/{{ $clientId }}"
                                                id="profileEducation" enctype="multipart/form-data">
                                                @csrf
                                                @method('POST')
                                                <table style="width:100%">
                                                    <div class="form-group row">
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>UserName</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Username" name="profileEducation"
                                                                    id="profileEducation"
                                                                    value="{{ $AuthUser->userName }}"
                                                                    onKeyUp="requiredCharacterNumberDash('profileEducation')"
                                                                    readonly />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Degree</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Degree eg: Bachelor"
                                                                    name="profileEduDegree" id="profileEduDegree"
                                                                    onKeyUp="requiredCharacterNumberDash('profileEduDegree')"
                                                                    required />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Colleges /
                                                                        University</b>
                                                                </label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="University/College Name/School/Institute"
                                                                    name="profileUniversity" id="profileUniversity"
                                                                    onKeyUp="requiredCharacterNumberDash('profileUniversity')"
                                                                    required />
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Stream</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Stream eg: Computer Science"
                                                                    name="profileEduStream" id="profileEduStream"
                                                                    onKeyUp="requiredCharacterNumberDash('profileEduStream')"
                                                                    required />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Start
                                                                        Date</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>

                                                            <td>
                                                                <input id="eduYearFrom" type="month"
                                                                    name="eduYearFrom"
                                                                    class="form-control phoneLegthControl"
                                                                    onKeyUp="requiredOnly('eduYearFrom')" required />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>End Date</b>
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
                                            class="rounded-circle img-responsive imagecenter"
                                            style="height: 100px; width: 100px; object-fit: contain; " />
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
                                            <form method="POST"
                                                action="/profilePersonalExperienceClient/{{ $clientId }}"
                                                id="profileExperience" enctype="multipart/form-data">
                                                @csrf
                                                @method('POST')
                                                <table style="width:100%">
                                                    <div class="form-group row">
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>UserName</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Username" name="profileExperience"
                                                                    id="profileExperience"
                                                                    value="{{ $AuthUser->userName }}"
                                                                    onKeyUp="requiredCharacterNumberDash('profileExperience')"
                                                                    readonly />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Company
                                                                        Name</b>
                                                                </label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Organization Name"
                                                                    name="profileOrganization" id="profileOrganization"
                                                                    onKeyUp="requiredCharacterNumberDash('profileOrganization')"
                                                                    required />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Job Title</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>
                                                            <td>
                                                                <input class="form-control" type="text"
                                                                    placeholder="Position eg: Software Developer"
                                                                    name="profilePosition" id="profilePosition"
                                                                    onKeyUp="requiredCharacterNumberDash('profilePosition')"
                                                                    required />
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Currently
                                                                        Employed
                                                                        <span class="text-danger">
                                                                        </span></label>
                                                            </td>
                                                            <td>
                                                                <label><input type="radio" id="currentEmployee"
                                                                        name="currentEmployee" value="yes">
                                                                    Yes</label>
                                                                &nbsp; &nbsp;
                                                                <label><input type="radio" id="currentEmployee"
                                                                        name="currentEmployee" value="no" checked>
                                                                    No</label> &nbsp; &nbsp;
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <label class="col-form-label"
                                                                    style="font-size: 1.1em; "> <b>Join
                                                                        Date</b>
                                                                    <span class="text-danger"> &nbsp;&nbsp;&nbsp;
                                                                    </span></label>
                                                            </td>

                                                            <td>
                                                                <input id="expYearFrom" type="month"
                                                                    name="expYearFrom"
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
                        {{-- Experience Ends here --}}
                        <script>
                            $(document).ready(function() {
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
                                if (input.files && input.files[0]) {
                                    var reader = new FileReader();

                                    reader.onload = function(e) {
                                        $('#wizardPicturePreview').attr('src', e.target.result).fadeIn('slow');
                                    }
                                    reader.readAsDataURL(input.files[0]);
                                }
                            }
                        </script>
                        <script src="https://code.iconify.design/iconify-icon/1.0.0-beta.3/iconify-icon.min.js"></script>
                    </div>
                </div>
                {{-- personal account tab ends --}}
                {{-- visa app account tab --}}
                <div class="tab-pane fade" id="visaApp" role="tabpanel" aria-labelledby="visaApp-tab">
                    @include('tabFiles.visa')
                </div>
                {{-- visa app account tab ends --}}
                {{-- Document tab --}}
                <div class="tab-pane fade" id="documentAcc" role="tabpanel" aria-labelledby="documentAcc-tab">
                      @include('tabFiles.document')
                </div>
                {{-- Document tab ends --}}
                {{-- Task tab --}}
                <div class="tab-pane fade" id="taskAcc" role="tabpanel" aria-labelledby="taskAcc-tab">
                      @include('tabFiles.task')
                </div>
                {{-- Task tab ends --}}
                {{-- Notes tab --}}
                {{-- <div class="tab-pane fade" id="notesAcc" role="tabpanel" aria-labelledby="notesAcc-tab">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-0">
                                <div class="card">
                                    <div class="card-body">

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                {{-- Notes tab ends --}}
            </div>
        </div>
    </div>
    <div class="modal right fade" id="addInvoicesGeneral" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Invoice</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST"
                                action="/clientViewAccountAddGenral/{{ $clientId }}/{{ $AuthUser->userName }}"
                                enctype="multipart/form-data">
                                @csrf
                                @method('POST')
                                <div class="form-group row">
                                    <input type="hidden" name="quoteIdData" id="quoteIdData">
                                    <input type="hidden" name="invoiceGeneralHidden" id="invoiceGeneralHidden"
                                        value="">
                                    <div class="col-sm-4">
                                        <label class="col-form-label"> Applications <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-control" id="invoiceApplicationGener"
                                            name="invoiceApplicationGener" required>
                                        @foreach($aap as $aap)
                                            <option value="{{$aap->id}}">{{$aap->name}}, {{$aap->course}}, {{"AP".sprintf('%04d',$aap->id)}}</option>
                                        @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="col-form-label"> Invoice Date <span class="text-danger">*</span>
                                        </label>
                                        <input class="form-control" type="date" name="invoiceDateGeneral"
                                            id="invoiceDateGeneral" value="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="col-form-label"> Due Date <span class="text-danger">*</span>
                                        </label>
                                        <input class="form-control" type="date" name="invoiceDueDateGeneral"
                                            id="invoiceDueDateGeneral" value="{{ old('dob') }}" required>
                                    </div>
                                </div>
                                <h4></h4>
                                <!--  Bootstrap table-->
                                <div class="row">
                                    <div class="col-md-12">
                                        <table style="width:100%" id="insertAndDeleteTableGeneral">

                                            <div class="form-group row">
                                                <thead>
                                                    <th style="width:5%">#</th>
                                                    <th style="width: 35%; text-align: center">Description</th>
                                                    <th style="width: 25%;text-align: center">Amount</th>
                                                    <th style="width: 35%;text-align: center">GST</th>
                                                </thead>
                                                <tr>
                                                    <td>
                                                        <div class="input-group mb-3 counterVar">
                                                            1
                                                        </div>

                                                    </td>
                                                    <td>
                                                        <div class="input-group mb-3">
                                                            <input type="text" class="form-control"
                                                                name="invoicedescriptionGeneral[]"
                                                                id="invoicedescriptionGeneral"
                                                                placeholder="Enter Description"
                                                                aria-label="descriptionGeneral"
                                                                aria-describedby="basic-addon1General" required>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text form-control">$</span>
                                                            </div>
                                                            <input type="text" name='amountGeneral[]'
                                                                placeholder='Enter Amount' id="amountGeneral_0"
                                                                class="form-control feeGeneral" step="0.00"
                                                                min="0" value="" autocomplete="off"
                                                                required />
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text form-control">$</span>
                                                            </div>
                                                            <input type="text" placeholder="10% of Amount"
                                                                class="form-control gst_valGeneral"
                                                                name="gst_valGeneral[]" id="gst_valGeneral_0" readonly>
                                                            <div class="input-group-append">
                                                                <span class="input-group-text form-control">GST &nbsp;
                                                                    <label class="container-checkbox">
                                                                        <input type="hidden" name="gstGeneral[]"
                                                                            class="gst1General form-control"
                                                                            value="off">
                                                                        <input type="checkbox" name='gst1General[]'
                                                                            class="gstGeneral" />
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </div>
                                        </table>
                                    </div>
                                </div>
                                <div class="modal-header">

                                </div>
                                <div style="margin-bottom: 20px;">

                                </div>
                                <div>
                                    <table>
                                        <tr>
                                            <td style="width: 25%"></td>
                                            <td style="width: 30%"></td>
                                            <td style="width: 10%">
                                                <div class="input-group mb-3">
                                                    <span style="font-size: 13px"> <b>Sub Total</b> </span>
                                                </div>
                                            </td>
                                            <td style="width: 35%">
                                                <div class="float-right">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control">$</span>
                                                        </div>
                                                        <input type="number" name='sub_totalGeneral'
                                                            placeholder='0.00' class="form-control"
                                                            id="sub_totalGeneral" readonly />
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%"></td>
                                            <td style="width: 30%"></td>
                                            <td style="width: 10%">
                                                <div class="input-group mb-3">
                                                    <span style="font-size: 13px"> <b>Total GST</b> </span>
                                                </div>
                                            </td>
                                            <td style="width: 35%">
                                                <div class="float-right">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control">$</span>
                                                        </div>
                                                        <input type="number" name='tax_amountGeneral'
                                                            id="tax_amountGeneral" placeholder='0.00'
                                                            class="form-control" readonly />
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%"></td>
                                            <td style="width: 30%"></td>
                                            <td style="width: 10%">
                                                <div class="input-group mb-3">
                                                    <span style="font-size: 13px"> <b>Final Total</b> </span>
                                                </div>
                                            </td>
                                            <td style="width: 35%">
                                                <div class="float-right">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control">$</span>
                                                        </div>
                                                        <input type="number" name='total_amountGeneral'
                                                            id="total_amountGeneral" placeholder='0.00'
                                                            class="form-control" readonly />
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                    </table>
                                </div>
                                <!-- Add rows button-->
                                <div class="py-3">
                                    <a class="border-0 btn btn-secondary btn-gradient-primary btn-rounded"
                                        id="insertRowGeneral" href="#">Add new
                                        row</a>
                                    <span style="text-align: right; right: 0">
                                        <a class="border-0 btn btn-secondary btn-gradient-primary btn-rounded"
                                            id="deleteRowGeneral" href="#">Delete
                                            row</a>
                                    </span>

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
    {{-- create invoice ends Here --}}
    {{-- Add Quotes Modal here --}}
    <div class="modal right fade" id="addQuotes" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Quotes</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST"
                                action="/clientViewAccountAddQuotes/{{ $clientId }}/{{ $AuthUser->userName }}"
                                enctype="multipart/form-data">
                                @csrf
                                @method('POST')
                                <div class="form-group row">
                                    <input type="hidden" name="invoiceQuoteHidden" id="invoiceQuoteHidden"
                                        value="">
                                    <div class="col-sm-6">
                                        <label class="col-form-label"> Quotes Date <span class="text-danger">*</span>
                                        </label>
                                        <input class="form-control" type="date" name="invoiceDateQuotes"
                                            id="invoiceDateQuotes" value="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="col-form-label">Quotes Expiry Date <span
                                                class="text-danger">*</span>
                                        </label>
                                        <input class="form-control" type="date" name="invoiceDueDateQuotes"
                                            id="invoiceDueDateQuotes" value="{{ old('dob') }}" required>
                                    </div>
                                </div>
                                <h4></h4>
                                <!--  Bootstrap table-->
                                <div class="row">
                                    <div class="col-md-12">
                                        <table style="width:100%" id="insertAndDeleteTableQuotes">

                                            <div class="form-group row">
                                                <thead>
                                                    <th style="width:5%">#</th>
                                                    <th style="width: 35%; text-align: center">Description</th>
                                                    <th style="width: 25%;text-align: center">Amount</th>
                                                    <th style="width: 35%;text-align: center">GST</th>
                                                </thead>
                                                <tr>
                                                    <td>
                                                        <div class="input-group mb-3 counterVarQuote">
                                                            1
                                                        </div>

                                                    </td>
                                                    <td>
                                                        <div class="input-group mb-3">
                                                            <input type="text" class="form-control"
                                                                name="invoicedescriptionQuotes[]"
                                                                placeholder="Enter Description"
                                                                aria-label="descriptionQuotes"
                                                                aria-describedby="basic-addon1" required>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text form-control">$</span>
                                                            </div>
                                                            <input type="text" name='amountQuotes[]'
                                                                placeholder='Enter Amount' id="amountQuotes_0"
                                                                class="form-control feeQuotes" step="0.00"
                                                                min="0" value="" autocomplete="off"
                                                                required />
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text form-control">$</span>
                                                            </div>
                                                            <input type="text" placeholder="10% of Amount"
                                                                class="form-control gst_valQuotes"
                                                                name="gst_valQuotes[]" id="gst_valQuotes_0" readonly>
                                                            <div class="input-group-append">
                                                                <span class="input-group-text form-control">GST &nbsp;
                                                                    <label class="container-checkbox">
                                                                        <input type="hidden" name="gstQuotes[]"
                                                                            class="gst1Quotes form-control"
                                                                            value="off">
                                                                        <input type="checkbox" name='gst1Quotes[]'
                                                                            class="gstQuotes" />
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </div>
                                        </table>

                                    </div>
                                </div>
                                <div class="modal-header">

                                </div>
                                <div style="margin-bottom: 20px;">

                                </div>
                                <div>
                                    <table>

                                        <tr>
                                            <td rowspan="3">
                                                <div class="form-group ps-2 pe-2">
                                                    <label for="" class="form-label"> <b> Notes</b></label>
                                                    <textarea class="form-control" name="notesQuotes" id="notesQuotes" cols="30" rows="6"></textarea>
                                                </div>

                                            </td>
                                            <td style="width: 10%">
                                                <div class="input-group mb-3">
                                                    <span style="font-size: 13px"> <b>Sub Total</b> </span>
                                                </div>
                                            </td>
                                            <td style="width: 35%">
                                                <div class="float-right">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control">$</span>
                                                        </div>
                                                        <input type="number" name='sub_totalQuotes'
                                                            placeholder='0.00' class="form-control"
                                                            id="sub_totalQuotes" readonly />
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            {{-- <td style="width: 25%"></td> --}}
                                            <td style="width: 10%">
                                                <div class="input-group mb-3">
                                                    <span style="font-size: 13px"> <b>Total GST</b> </span>
                                                </div>
                                            </td>
                                            <td style="width: 35%">
                                                <div class="float-right">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control">$</span>
                                                        </div>
                                                        <input type="number" name='tax_amountQuotes'
                                                            id="tax_amountQuotes" placeholder='0.00'
                                                            class="form-control" readonly />
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            {{-- <td style="width: 25%"></td> --}}
                                            <td style="width: 10%">
                                                <div class="input-group mb-3">
                                                    <span style="font-size: 13px"> <b>Final Total</b> </span>
                                                </div>
                                            </td>
                                            <td style="width: 35%">
                                                <div class="float-right">
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control">$</span>
                                                        </div>
                                                        <input type="number" name='total_amountQuotes'
                                                            id="total_amountQuotes" placeholder='0.00'
                                                            class="form-control" readonly />
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                    </table>
                                </div>
                                <!-- Add rows button-->


                                <div class="py-3">
                                    <a class="border-0 btn btn-secondary btn-gradient-primary btn-rounded"
                                        id="insertRowQuotes" href="#">Add new
                                        row</a>
                                    <span style="text-align: right; right: 0">
                                        <a class="border-0 btn btn-secondary btn-gradient-primary btn-rounded"
                                            id="deleteRowQuotes" href="#">Delete
                                            row</a>
                                    </span>

                                </div>
                                <div class="text-center py-3">
                                    <button type="submit"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                    <button type="button" class="btn btn-secondary btn-rounded" aria-label="close"
                                        data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>
                        <script>
                            $(".cancelBtn").click(function() {
                                $("#addQuotes").modal('hide');
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Quotes Modal Ends Here --}}
    <div class="modal fade" id="success" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <p id="showSuccess">{{ session('status') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" id="closeAlert" class="btn btn-secondary"
                        data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="deleteclient" data-backdrop="static" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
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


    <!--Modal: profile Picture with Avatar Form-->
    <div class="modal fade" id="modalProfilePic" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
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
                        <form method="POST" {{-- action="{{ url('clientProfile/{{ $clientId}}') }}" --}} id="profilePersonalAvatar"
                            enctype="multipart/form-data">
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
                                <button type="button" class="btn btn-secondary btn-rounded" aria-label="close"
                                    data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>

                </div>

            </div>
            <!--/.Content-->
        </div>
    </div>
    <!--Modal: Login with Avatar Form-->
    <script>
        $(".super-agent-class").mouseenter(function() {
            if (!$(".super-agent-block").hasClass('click-display')) {
                $(".super-agent-block").addClass('hover-display');
                //$(".super-agent-class .fa-info-circle").css('color','#1b9bff');
                $(".super-agent-class .fa-info-circle").css('color', '#3c8dbc');
            }
            $(".super-agent-block").removeClass('click-display-none');
            $(".super-agent-block").removeClass('hover-display-none');
        });
        $(".super-agent-class").mouseleave(function() {

            if (!$(".super-agent-block").hasClass('click-display')) {
                $(".super-agent-class .fa-info-circle").css('color', '#444');
                $(".super-agent-block").addClass('hover-display-none');
            }

            $(".super-agent-block").removeClass('hover-display')
        });
        $(".super-agent-class").on("click", function() {
            $(".super-agent-block").removeClass('hover-display-none');
            $(".super-agent-block").removeClass('hover-display');
            if ($(".super-agent-block").hasClass('click-display')) {
                $(".super-agent-block").removeClass('click-display');
                $(".super-agent-block").addClass('click-display-none');
            } else {
                $(".super-agent-block").addClass('click-display');
                $(".super-agent-block").removeClass('click-display-none');
            }

        });
    </script>
    <script type="text/javascript">
        $(function() {
            $('#datetimepicker2').datetimepicker({
                locale: 'ru'
            });
        });
    </script>
    <script src="https://code.iconify.design/iconify-icon/1.0.0/iconify-icon.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#addApplicationModal").on('hidden.bs.modal', () => $("#addApplication").modal('show'))
            @if (session('status'))
                $('#success').modal('show');
            @endif
            $('.delete-client').click(function() {
                const checklistId = $(this).val();
                $("#deletebutton").attr("href", "/clientDelete/" + checklistId);
            });
            $('.activeCheckbox').change(function() {
                let status = 0;
                if ($(this).prop('checked') == true) {
                    status = 1;
                } else {
                    status = 0;
                }
                $.ajax({
                    type: "GET",
                    url: "/clientActive/" + $(this).val() + "/" + status,
                    success: function(response) {
                        if (response.status == 200) {
                            $('#showSuccess').text('Status Changed Successfully.');
                            $('#success').modal('show');
                        }
                    }
                });
            });
            $('.edit-client').click(function() {
                $('#id').val($(this).val());
                $.ajax({
                    type: 'GET',
                    url: '/editclient/' + $(this).val(),
                    success: function(response) {
                        $('#Fname').val(response.lead.firstName);
                        $('#Mname').val(response.lead.middleName);
                        $('#Lname').val(response.lead.lastName);
                        $('#email').val(response.lead.emailAddress);
                        $('#phone').val(response.lead.phoneNumber);
                        $('#dob').val(response.lead.dateOfBirth);
                        $('#Referred').val(response.lead.referredBy);
                        $('#Passport').val(response.lead.passportNo);
                        $('#branch').val(response.lead.branch);
                        $('#marketingManager').val(response.lead.marketingManager);
                        $('#street').val(response.lead.street);
                        $('#postcode').val(response.lead.postCode);
                        $('#subrub').val(response.lead.district);
                        $('#state').val(response.lead.state);
                        $('#country').val(response.lead.country);
                        $('#category').val(response.lead.category);
                        $('#description').val(response.lead.description);
                        if (response.lead.visaHold == 1) {
                            $('#visaholdyes').attr('checked', true);
                        } else {
                            $('#visaholdno').attr('checked', true);
                        }
                        if (response.lead.sex == 'Male') {
                            $('#male').attr('checked', true);
                        } else {
                            $('#female').attr('checked', true);
                        }
                    }
                })
            });
            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            })
            $('#closeDelete').click(function() {
                $('#deleteclient').modal('hide');
            })
            $('#closeDeleteApplication').click(function() {
                $('#addApplicationModal').modal('hide');
            })
            $('.selectSearch').select2();

        })
    </script>
    {{-- <script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script> --}}

<script>
    var requiredAndCharacterInput = function(elementId) {
        var myTextBox = document.getElementById(elementId);
        var contents = $('#' + elementId);
        var value = myTextBox.value;
        if ((value) == "") {
            myTextBox.style.backgroundColor = '#FFCCCC';
            myTextBox.style.borderColor = 'red';
        } else {
            myTextBox.style.borderColor = '#ced4da';
            myTextBox.style.backgroundColor = 'white';
            $(contents).parent().next(".validation").remove();
        }
        contents.bind("keypress", function(event) {
            if (event.charCode != 0) {
                var regex = new RegExp("^[a-zA-Z ]+$");
                var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
                if (!regex.test(key)) {
                    event.preventDefault();
                    return false;
                }
                contents.css('text-transform', 'capitalize');
            }
        });
    }
</script>
<script>
    var requiredOnly = function(elementId) {
        var myTextBox = document.getElementById(elementId);
        var contents = $('#' + elementId);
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
</script>
<script>
    var requiredCharacterNumberDash = function(elementId) {
        var myTextBox = document.getElementById(elementId);
        var contents = $('#' + elementId);
        var value = myTextBox.value;
        if ((value) == "") {
            myTextBox.style.backgroundColor = '#FFCCCC';
            myTextBox.style.borderColor = 'red';
        } else {
            myTextBox.style.borderColor = '#ced4da';
            myTextBox.style.backgroundColor = 'white';
            $(contents).parent().next(".validation").remove();
        }
        contents.bind("keypress", function(event) {
            if (event.charCode != 0) {
                var regex = new RegExp("^[a-zA-Z0-9\- ]+$");
                var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
                if (!regex.test(key)) {
                    event.preventDefault();
                    return false;
                }
                contents.css('text-transform', 'capitalize');
            }
        });
    }
</script>
<script>
    var numberOnly = function(elementId) {
        var myTextBox = document.getElementById(elementId);
        var contents = $('#' + elementId);
        var value = myTextBox.value;
        if ((value) == "") {
            myTextBox.style.backgroundColor = '#FFCCCC';
            myTextBox.style.borderColor = 'red';
        } else {
            myTextBox.style.borderColor = '#ced4da';
            myTextBox.style.backgroundColor = 'white';
            $(contents).parent().next(".validation").remove();
        }
        contents.bind("keypress", function(event) {
            if (event.charCode != 0) {
                var regex = new RegExp("^[0-9\- ]+$");
                var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
                if (!regex.test(key)) {
                    event.preventDefault();
                    return false;
                }
                contents.css('text-transform', 'capitalize');
            }
        });
    }
</script>
<script>
    var requiredPhoneNumber = function(elementId) {
        var myTextBox = document.getElementById(elementId);
        var contents = $('#' + elementId);
        var value = myTextBox.value;
        if ((value) == "") {
            myTextBox.style.backgroundColor = '#FFCCCC';
            myTextBox.style.borderColor = 'red';
        } else {
            myTextBox.style.borderColor = '#ced4da';
            myTextBox.style.backgroundColor = 'white';
            $(contents).parent().next(".validation").remove();
        }
        contents.bind("keypress", function(event) {
            if (event.charCode != 0) {
                var regex = new RegExp("^[0-9\-\+\(\) ]+$");
                var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
                if (!regex.test(key)) {
                    event.preventDefault();
                    return false;
                }
                contents.css('text-transform', 'capitalize');
            }
        });
    }
</script>
<script>
    var CharacterInput = function(elementId) {
        var myTextBox = document.getElementById(elementId);
        var contents = $('#' + elementId);
        var value = myTextBox.value;
        contents.bind("keypress", function(event) {
            if (event.charCode != 0) {
                var regex = new RegExp("^[a-zA-Z\- ]+$");
                var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
                if (!regex.test(key)) {
                    event.preventDefault();
                    return false;
                }
                contents.css('text-transform', 'capitalize');
            }
        });
    }
</script>
<script>
    var onlyCharcterInput = function(elementId) {
        var myTextBox = document.getElementById(elementId);
        var contents = $('#' + elementId);
        var value = myTextBox.value;
        contents.bind("keypress", function(event) {
            if (event.charCode != 0) {
                var regex = new RegExp("^[a-zA-Z ]+$");
                var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
                if (!regex.test(key)) {
                    event.preventDefault();
                    return false;
                }
                contents.css('text-transform', 'capitalize');
            }
        });

    }
</script>
<script>
    var commissionValidate = function(elementId) {
        var myTextBox = document.getElementById(elementId);
        var contents = $('#' + elementId);
        var value = myTextBox.value;
        contents.bind("keypress", function(event) {
            if (event.charCode != 0) {
                var regex = new RegExp("^[0-9 ]+$");
                var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
                if (!regex.test(key)) {
                    event.preventDefault();
                    return false;
                }
                contents.css('text-transform', 'capitalize');
            }
        });

    }
</script>
<script>
    var requiredFileImport = function(elementId) {
        var myTextBo = document.getElementById('file');
        var content = $('#file');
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
        var validExts = new Array(".xlsx", ".xls");
        var fileExt = myTextBo.value;
        fileExt = fileExt.substring(fileExt.lastIndexOf('.'));
        if (validExts.indexOf(fileExt) < 0) {
            alert("Invalid file selected, valid files are of " +
                validExts.toString() + " types.");
            valid = false;
        }

        return valid;
    };
</script>

<script>
    $(document).ready(function() {
        $('#insertAndDeleteTable tbody').on('keyup change', function() {
            calc();
        });
        $(function() {

            // Start counting from the third row
            var counter = 2;

            $("#insertRow").on("click", function(event) {
                event.preventDefault();

                var newRow = $("<tr>");
                var cols = '';

                // Table columns
                cols += '<td><div class="input-group mb-3">' + counter + '</div></td>';
                cols +=
                    '<td><div class="input-group mb-3"><input type="text" class="form-control" placeholder="Enter Description" name="invoicedescription[]" aria-label="description" aria-describedby="basic-addon1" required></div></td>';
                cols +=
                    '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span></div><input type="text" name="amount[]" placeholder="Enter Amount" id="amount_0" class="form-control fee" step="0.00" min="0" value="" autocomplete="off" required/></td></div></td>';
                cols +=
                    '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span> </div><input type="text" placeholder="10% of Amount" class="form-control gst_val" name="gst_val" readonly><div class="input-group-append"><span class="input-group-text form-control">GST &nbsp;<label class="container-checkbox"><input type="hidden" name="gst[]" class="gst1 form-control" value="off"><input type="checkbox" name="gst1[]" class="gst" /><span class="checkmark"></span></label> </span></div></div></td>';
                // Insert the columns inside a row
                newRow.append(cols);
                // Insert the row inside a table
                $("#insertAndDeleteTable").append(newRow);
                // Increase counter after each row insertion
                counter++;
            });
            // Remove row when delete btn is clicked
            $("#deleteRow").on("click", function(event) {
                if (counter > 2) {
                    $("#insertAndDeleteTable tr:eq(" + (counter - 1) + ")").remove();
                    counter--;
                    calc_total();
                }
            });
        });
    });
    $(document).on("change", '.gst', function() {

        if ($(this).is(":checked")) {
            nearestAmount = $(this).closest('tr').find('.fee').val();
            gst_val = parseFloat(nearestAmount * 0.1);
            $(this).closest('tr').find('.gst_val').val(gst_val.toFixed(2));
            $(this).siblings('.gst1').val('on');
        } else if ($(this).not(":checked")) {
            $(this).closest('tr').find('.gst_val').val('0.00');
            $(this).siblings('.gst1').val('off');
        }
    });
    $(document).on("keyup", '.fee', function() {
        if ($(this).closest('tr').find('.gst').is(":checked")) {
            nearestAmount = $(this).closest('tr').find('.fee').val();
            gst_val = parseFloat(nearestAmount * 0.1);
            $(this).closest('tr').find('.gst_val').val(gst_val.toFixed(2));
            calc_total();
        } else if ($(this).not(":checked")) {
            $(this).closest('tr').find('.gst_val').val('0.00');
            calc_total();
        }
    });

    function calc() {
        $('#insertAndDeleteTable tbody tr').each(function(i, element) {
            var html = $(this).html();
            if (html != '') {
                calc_total();
            }
        });
    }

    function calc_total() {
        total = 0;
        gst_sum = 0;
        $('.fee').each(function() {
            if (($(this).val()) != '') {
                total += parseFloat($(this).val());
                if ($(this).closest('tr').find('.gst').is(':checked')) {
                    gst_sum += parseFloat($(this).val() * 0.1);
                }
            } else {
                total += 0;
                if ($(this).closest('tr').find('.gst').is(':checked')) {
                    gst_sum += parseFloat($(this).val() * 0.1);
                }
            }

        });
        $('#sub_total').val(total.toFixed(2));
        $('#tax_amount').val(gst_sum.toFixed(2));
        $('#total_amount').val((gst_sum + total).toFixed(2));
    }
</script>

<script>
    $(document).ready(function() {
        $('#insertAndDeleteTableQuotes tbody').on('keyup change', function() {
            calcQ();
        });
        $(function() {

            // Start counting from the third row
            var counter = 0;
            var counterVar = 0;

            $("#insertRowQuotes").on("click", function(event) {
                event.preventDefault();

                var rowCount = document.getElementById('insertAndDeleteTableQuotes').rows.length;
                if(rowCount>0){
                    counterVar = parseInt(rowCount);
                }
                else
                {
                    counterVar = 1;
                }

                var newRow = $("<tr>");
                var cols = '';


                // Table columns
                cols += '<td><div class="input-group mb-3 counterVarQuote">' + counterVar +
                    '</div></td>';
                cols +=
                    '<td><div class="input-group mb-3"><input type="text" class="form-control" placeholder="Enter Description" name="invoicedescriptionQuotes[]" aria-label="description" aria-describedby="basic-addon1" required></div></td>';
                cols +=
                    '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span></div><input type="text" name="amountQuotes[]" placeholder="Enter Amount" id="amountQuotes_0" class="form-control feeQuotes" step="0.00" min="0" value="" autocomplete="off" required/></td></div></td>';
                cols +=
                    '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span> </div><input type="text" placeholder="10% of Amount" class="form-control gst_valQuotes" id="gst_valQuotes_0" name="gst_valQuotes[]" readonly><div class="input-group-append"><span class="input-group-text form-control">GST &nbsp;<label class="container-checkbox"><input type="hidden" name="gstQuotes[]" class="gst1Quotes form-control" value="off"><input type="checkbox" name="gst1Quotes[]" class="gstQuotes" /><span class="checkmark"></span></label> </span></div></div></td>';
                // Insert the columns inside a row
                newRow.append(cols);
                counterVar = counterVar + 1;
                counter = counterVar;
                // Insert the row inside a table
                $("#insertAndDeleteTableQuotes").append(newRow);
                // Increase counter after each row insertion
            });
            // Remove row when delete btn is clicked
            $("#deleteRowQuotes").on("click", function(event) {
                if (counter > 2) {
                    $("#insertAndDeleteTableQuotes tr:eq(" + (counter - 1) + ")").remove();
                    counter--;
                    calc_totalQ();
                }
            });
        });
    });
    $(document).on("change", '.gstQuotes', function() {

        if ($(this).is(":checked")) {
            nearestAmount = $(this).closest('tr').find('.feeQuotes').val();
            gst_val = parseFloat(nearestAmount * 0.1);
            $(this).closest('tr').find('.gst_valQuotes').val(gst_val.toFixed(2));
            $(this).siblings('.gst1Quotes').val('on');
        } else if ($(this).not(":checked")) {
            $(this).closest('tr').find('.gst_valQuotes').val('0.00');
            $(this).siblings('.gst1Quotes').val('off');
        }
    });
    $(document).on("keyup", '.feeQuotes', function() {
        if ($(this).closest('tr').find('.gstQuotes').is(":checked")) {
            nearestAmount = $(this).closest('tr').find('.feeQuotes').val();
            gst_val = parseFloat(nearestAmount * 0.1);
            $(this).closest('tr').find('.gst_valQuotes').val(gst_val.toFixed(2));
            calc_totalQ();
        } else if ($(this).not(":checked")) {
            $(this).closest('tr').find('.gst_valQuotes').val('0.00');
            calc_totalQ();
        }
    });

    function calcQ() {
        $('#insertAndDeleteTableQuotes tbody tr').each(function(i, element) {
            var html = $(this).html();
            if (html != '') {
                calc_totalQ();
            }
        });
    }

    function calc_totalQ() {
        total = 0;
        gst_sum = 0;
        $('.feeQuotes').each(function() {
            if (($(this).val()) != '') {
                total += parseFloat($(this).val());
                if ($(this).closest('tr').find('.gstQuotes').is(':checked')) {
                    gst_sum += parseFloat($(this).val() * 0.1);
                }
            } else {
                total += 0;
                if ($(this).closest('tr').find('.gstQuotes').is(':checked')) {
                    gst_sum += parseFloat($(this).val() * 0.1);
                }
            }

        });
        $('#sub_totalQuotes').val(total.toFixed(2));
        $('#tax_amountQuotes').val(gst_sum.toFixed(2));
        $('#total_amountQuotes').val((gst_sum + total).toFixed(2));
    }
</script>
<script>
    $(document).ready(function() {
        $('#insertAndDeleteTableGeneral tbody').on('keyup change', function() {
            calcG();
        });
        $(function() {

            // Start counting from the third row
            var counter = 0;
            var counterVar = 0;

            $("#insertRowGeneral").on("click", function(event) {
                event.preventDefault();
                var rowCount = document.getElementById('insertAndDeleteTableGeneral').rows.length;
                if(rowCount>0){
                    counterVar = parseInt(rowCount);
                }
                else
                {
                    counterVar = 1;
                }

                var newRow = $("<tr>");
                var cols = '';


                // Table columns

                cols += '<td><div class="input-group mb-3 counterVar">' + counterVar +
                    '</div></td>';
                cols +=
                    '<td><div class="input-group mb-3"><input type="text" class="form-control" placeholder="Enter Description" name="invoicedescriptionGeneral[]" aria-label="descriptionGeneral" aria-describedby="basic-addon1General" required></div></td>';
                cols +=
                    '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span></div><input type="text" name="amountGeneral[]" placeholder="Enter Amount" id="amountGeneral_0" class="form-control feeGeneral" step="0.00" min="0" value="" autocomplete="off" required/></td></div></td>';
                cols +=
                    '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span> </div><input type="text" placeholder="10% of Amount" class="form-control gst_valGeneral" id="gst_valGeneral_0" name="gst_valGeneral[]" readonly><div class="input-group-append"><span class="input-group-text form-control">GST &nbsp;<label class="container-checkbox"><input type="hidden" name="gstGeneral[]" class="gst1General form-control" value="off"><input type="checkbox" name="gst1General[]" class="gstGeneral" /><span class="checkmark"></span></label> </span></div></div></td>';
                // Insert the columns inside a row
                newRow.append(cols);
                counterVar = counterVar + 1;
                counter = counterVar;
                // Insert the row inside a table
                $("#insertAndDeleteTableGeneral").append(newRow);


                // Increase counter after each row insertion
            });
            // Remove row when delete btn is clicked
            $("#deleteRowGeneral").on("click", function(event) {
                if (counter > 2) {
                    $("#insertAndDeleteTableGeneral tr:eq(" + (counter - 1) + ")").remove();
                    counter--;
                    calc_totalG();
                }
            });
        });
    });
    $(document).on("change", '.gstGeneral', function() {

        if ($(this).is(":checked")) {
            nearestAmount = $(this).closest('tr').find('.feeGeneral').val();
            gst_val = parseFloat(nearestAmount * 0.1);
            $(this).closest('tr').find('.gst_valGeneral').val(gst_val.toFixed(2));
            $(this).siblings('.gst1General').val('on');
        } else if ($(this).not(":checked")) {
            $(this).closest('tr').find('.gst_valGeneral').val('0.00');
            $(this).siblings('.gst1General').val('off');
        }
    });
    $(document).on("keyup", '.feeGeneral', function() {
        if ($(this).closest('tr').find('.gst').is(":checked")) {
            nearestAmount = $(this).closest('tr').find('.feeGeneral').val();
            gst_val = parseFloat(nearestAmount * 0.1);
            $(this).closest('tr').find('.gst_valGeneral').val(gst_val.toFixed(2));
            calc_totaGl();
        } else if ($(this).not(":checked")) {
            $(this).closest('tr').find('.gst_valGeneral').val('0.00');
            calc_totalG();
        }
    });

    function calcG() {
        $('#insertAndDeleteTableGeneral tbody tr').each(function(i, element) {
            var html = $(this).html();
            if (html != '') {
                calc_totalG();
            }
        });
    }

    function calc_totalG() {
        total = 0;
        gst_sum = 0;
        $('.feeGeneral').each(function() {
            if (($(this).val()) != '') {
                total += parseFloat($(this).val());
                if ($(this).closest('tr').find('.gstGeneral').is(':checked')) {
                    gst_sum += parseFloat($(this).val() * 0.1);
                }
            } else {
                total += 0;
                if ($(this).closest('tr').find('.gstGeneral').is(':checked')) {
                    gst_sum += parseFloat($(this).val() * 0.1);
                }
            }

        });
        $('#sub_totalGeneral').val(total.toFixed(2));
        $('#tax_amountGeneral').val(gst_sum.toFixed(2));
        $('#total_amountGeneral').val((gst_sum + total).toFixed(2));
    }
</script>
@endsection
