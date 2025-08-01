<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name=”viewport” content=”width=device-width, initial-scale=1.0">


    <title>Dashboard - EduTech</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/edutechlogo.jpg')}}">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css')}}">
    <link rel=”stylesheet” href="{{ asset('assets/css/bootstrap-responsive.css')}}">

    {{-- <link rel="stylesheet" href="assets/css/font-awesome.min.css"> --}}

    <link rel="stylesheet" href="{{ asset('assets/css/feather.css')}}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/line-awesome.min.css')}}">

    <link rel="stylesheet" href="{{ asset('assets/css/select2.min.css')}}">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css')}}">

    <link rel="stylesheet" href="{{ asset('assets/css/dataTables.bootstrap4.min.css')}}">

    <link rel="stylesheet" href="{{ asset('assets/css/theme-settings.css')}}">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css')}}" class="themecls">
    <link rel="stylesheet" href="{{ asset('assets/css/login.css')}}" >
    <link rel="stylesheet" href="{{ asset('assets/css/institute.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/css/profile.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/css/clientStyle.css?v=1') }}">

    <link rel="stylesheet" href="{{asset('assets/css/timeline.css')}}">

 {{-- Phone Number Format --}}
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css" />


    <script src="{{ asset('assets/js/jquery-3.6.0.min.js')}}"></script>

    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    {{-- DATATABLES --}}

    <link href="https://nightly.datatables.net/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />

    <link href="https://cdn.datatables.net/select/1.3.3/css/select.dataTables.css" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">


    {{-- DATATABLES ENDS --}}

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
    <script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.8.2/chart.min.js" integrity="sha512-zjlf0U0eJmSo1Le4/zcZI51ks5SjuQXkU0yOdsOBubjSmio9iCUp8XPLkEAADZNBdR9crRy3cniZ65LF2w8sRA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" href="{{asset('assets/toaster/toastr.min.css')}}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script src="{{ asset('assets\js\jquery.slimscroll.min.js')}}"></script>
<script src="{{asset('assets/ckeditor/ckeditor.js')}}"></script>
<script src="{{ asset('assets/js/select2.min.js') }}"></script>
</head>

<body id="skin-color" class="inter">

    <div class="main-wrapper">
        <div class="header" id="heading">

            <div class="header-left">
                <a href="/home" class="d-flex justify-content-center align-items-center "
                    style="height:100%; color:black; ">
                    <h3 class="sidebar-logo">
                        {{$Agency->shortName}}
                    </h3>
                    {{-- <h4 class="mini-sidebar-logo">EDU</h4> --}}
                </a>
            </div>



            <a id="toggle_btn" href="javascript:void(0);" style="height:100%;">

                <div class="d-flex align-items-center" style="height:100%;">

                    <i class='bx bx-menu-alt-left' style="font-size: 35px;"></i>
                </div>

            </a>
           <div class="page-title-box">
                <div class="top-nav-search">
                    <a href="javascript:void(0);" class="responsive-search">
                        <i class='bx bx-search-alt-2'></i>
                    </a>

                        <input class="form-control" type="text" placeholder="Search Client" id="searchClient">
                        <div id="result">


                        </div>


                </div>

            </div>

         <!--<a id="mobile_btn" class="mobile_btn d-flex align-items-center"  style="height:100%;"><i class='bx bx-menu-alt-left' style="font-size: 35px;"></i></a>-->
            <a id="mobile_btn" class="mobile_btn" href="#sidebar">
                <div class="d-flex align-items-center" style="height:100%;">

                    <i class='bx bx-menu-alt-left' style="font-size: 35px;"></i>
                </div>
            </a>
            <ul class="nav user-menu">

                <li class="nav-item">
                </li>

                <!--<li class="nav-item dropdown">-->
                <!--    <a href="index.html#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">-->
                <!--        <i class='bx bxs-calendar'></i> <span class="badge rounded-pill">3</span>-->
                <!--    </a>-->
                <!--    <div class="dropdown-menu notifications">-->
                <!--        <div class="topnav-dropdown-header">-->
                <!--            <span class="notification-title">Remainders</span>-->
                <!--            <a href="javascript:void(0)" class="clear-noti"> Clear All </a>-->
                <!--        </div>-->
                <!--        <div class="noti-content">-->
                <!--            <ul class="notification-list">-->

                <!--                <li class="notification-message">-->
                <!--                    <a href="activities.html">-->
                <!--                        <div class="media d-flex">-->
                <!--                            <span class="avatar flex-shrink-0">-->
                <!--                                {{-- <img alt="" src="/uploads/{{ Auth::user()->avatar }} "> --}}-->
                <!--                            </span>-->
                <!--                            <div class="media-body flex-grow-1">-->
                <!--                                <p class="noti-details"><span class="noti-title">Bernardo-->
                <!--                                        Galaviz</span> added new task <span class="noti-title">Private-->
                <!--                                        chat module</span></p>-->
                <!--                                <p class="noti-time"><span class="notification-time">2 days ago</span>-->
                <!--                                </p>-->
                <!--                            </div>-->
                <!--                        </div>-->
                <!--                    </a>-->
                <!--                </li>-->
                <!--            </ul>-->
                <!--        </div>-->
                <!--        <div class="topnav-dropdown-footer">-->
                <!--            <a href="activities.html">View all Notifications</a>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</li>-->
                <!--<li class="nav-item dropdown">-->
                <!--    <a href="index.html#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">-->
                <!--        <i class='bx bxs-bell'></i> <span class="badge rounded-pill">3</span>-->
                <!--    </a>-->
                <!--    <div class="dropdown-menu notifications">-->
                <!--        <div class="topnav-dropdown-header">-->
                <!--            <span class="notification-title">Notifications</span>-->
                <!--            <a href="javascript:void(0)" class="clear-noti"> Clear All </a>-->
                <!--        </div>-->
                <!--        <div class="noti-content">-->
                <!--            <ul class="notification-list">-->

                <!--                <li class="notification-message">-->
                <!--                    <a href="activities.html">-->
                <!--                        <div class="media d-flex">-->
                <!--                            <span class="avatar flex-shrink-0">-->
                <!--                                <img alt="" src="assets/img/profiles/avatar-13.jpg">-->
                <!--                            </span>-->
                <!--                            <div class="media-body flex-grow-1">-->
                <!--                                <p class="noti-details"><span class="noti-title">Bernardo-->
                <!--                                        Galaviz</span> added new task <span class="noti-title">Private-->
                <!--                                        chat module</span></p>-->
                <!--                                <p class="noti-time"><span class="notification-time">2 days ago</span>-->
                <!--                                </p>-->
                <!--                            </div>-->
                <!--                        </div>-->
                <!--                    </a>-->
                <!--                </li>-->
                <!--            </ul>-->
                <!--        </div>-->
                <!--        <div class="topnav-dropdown-footer">-->
                <!--            <a href="activities.html">View all Notifications</a>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</li>-->


                <!--<li class="nav-item dropdown">-->
                <!--    <a href="" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">-->
                <!--        <i class='bx bxs-message-alt'></i> <span class="badge rounded-pill">8</span>-->
                <!--    </a>-->
                <!--    <div class="dropdown-menu notifications">-->
                <!--        <div class="topnav-dropdown-header">-->
                <!--            <span class="notification-title">Messages</span>-->
                <!--            <a href="javascript:void(0)" class="clear-noti"> Clear All </a>-->
                <!--        </div>-->
                <!--        <div class="noti-content">-->
                <!--            <ul class="notification-list">-->

                <!--                <li class="notification-message">-->
                <!--                    <a href="index.html#">-->
                <!--                        <div class="list-item">-->
                <!--                            <div class="list-left">-->
                <!--                                <span class="avatar">-->
                <!--                                    <img alt="" src="assets/img/profiles/avatar-08.jpg">-->
                <!--                                </span>-->
                <!--                            </div>-->
                <!--                            <div class="list-body">-->
                <!--                                <span class="message-author"> Catherine Manseau </span>-->
                <!--                                <span class="message-time">27 Feb</span>-->
                <!--                                <div class="clearfix"></div>-->
                <!--                                <span class="message-content">Lorem ipsum dolor sit amet, consectetur-->
                <!--                                    adipiscing</span>-->
                <!--                            </div>-->
                <!--                        </div>-->
                <!--                    </a>-->
                <!--                </li>-->
                <!--            </ul>-->
                <!--        </div>-->
                <!--        <div class="topnav-dropdown-footer">-->
                <!--            <a href="index.html#">View all Messages</a>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</li>-->

                <li class="nav-item dropdown has-arrow main-drop">
                    <a href="index.html#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                        <span class="user-img">
                            <img alt="" src="/images/{{$AuthUser->avatar}}">
                            <span class="status online"></span></span>
                        <span>{{$AuthUser->userName}}</span>
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="/profile">My Profile</a>
                        <a class="dropdown-item" href="/Logout">
                           Logout
                        </a>


                    </div>
                </li>
            </ul>
            <div class="dropdown mobile-user-menu">
                <a href="" class="nav-link dropdown-toggle d-flex align-items-center" style="height:100%"
                    data-bs-toggle="dropdown" aria-expanded="false"><i class='bx bx-dots-vertical-rounded'
                        style="font-size: 30px;"></i></a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="profile.html">My Profile</a>

                    <a class="dropdown-item" href="login.html">Logout</a>
                </div>
            </div>
        </div>
        <div class="sidebar" id="sidebar">
            <div class="sidebar-inner slimscroll">
                 <div class="top-nav-search mobile-view">
                    <a href="javascript:void(0);" class="responsive-search">
                        <i class='bx bx-search-alt-2'></i>
                    </a>

                        <input class="form-control" type="text" placeholder="Search Client" id="searchClient">
                        <div id="result">


                        </div>

                </div>
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <li class="nav-item nav-profile">
                            <a href="" class="nav-link">
                                <div class="nav-profile-image">
                                    <img src="/images/{{ $AuthUser->avatar}}" alt="profile">
                                </div>
                                <div class="nav-profile-text d-flex flex-column">
                                    <span class="font-weight-bold mb-2">{{  $AuthUser->userName }}</span>
                                    <span class="text-white text-small">{{ $AuthUser->userType}}</span>

                                </div>
                                <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
                            </a>
                        </li>

                        <li>
                            <a href="/home" class="active"><i class='bx bxs-dashboard'></i>
                                <span>Dashboard</span></a>
                        </li>


                        <li class="submenu">
                            <a href=""><i class='bx bx-mobile-alt'></i>
                                <span> Contacts</span> <span class=" menu-arrow"><i
                                        class='bx bx-chevron-down'></i></span></a>
                            <ul class="sub-menus">
                                <li><a href="/contacts">View All</a></li>
                                <li><a href="/contact/add">Add Contact</a></li>
                                <li><a href="/contact/import">Import Contacts</a></li>
                                <li><a href="/contact/search">Advanced Search</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href=""><i class='bx bxs-user'></i>
                                <span> Leads Manager</span> <span class=" menu-arrow"><i
                                        class='bx bx-chevron-down'></i></span></a>
                                        <ul class="sub-menus">
                                <li><a href="/lead">Lead Dashboard</a></li>
                                <li><a href="/lead/tracker">Lead Tracker</a></li>
                                <li><a href="/lead/add">Add Lead</a></li>
                                <li><a href="/category">Category</a></li>
                                <li><a href="/lead/report">Lead Report</a></li>
                                <li><a href="/lead/advanceSearch">Advanced Search</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href=""><i class='bx bxs-graduation'></i>
                                <span> Application Manager</span> <span class=" menu-arrow"><i
                                        class='bx bx-chevron-down'></i></span></a>
                            <ul class="sub-menus">
                                <li><a href="/application">Application Dashboard</a></li>
                                <li><a href="/application/tracker">Application Tracker</a></li>
                                <li><a href="/application/add">Add Application</a></li>
                                <li><a href="/noapplication">No Application Clients</a></li>
                                <li><a href="/checklist">Checklist</a></li>
                                <li><a href="/application/report">Application Report</a></li>
                                <li><a href="/application/advancedSearch">Filter Application</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href=""><i class='bx bxs-plane-take-off'></i>
                                <span> Visa Manager</span> <span class=" menu-arrow"><i
                                    class='bx bx-chevron-down'></i></span></a>
                                    <ul class="sub-menus">
                                        <li><a href="/visa">Visa Dashboard</a></li>
                                        <li><a href="/visa/tracker">Visa Tracker</a></li>

                                        <li><a href="/visa/add">Add Visa</a></li>
                                        <li><a href="/visa/types">Visa Type</a></li>

                                        <li><a href="/visa/advanced">Advanced Search</a></li>
                                    </ul>
                                </li>

                        <li>
                            <a href="/task"><i class='bx bxs-check-square'></i> <span>Task Manager</span></a>
                        </li>
                         @if (strtoupper($AuthUser->userType) === "BRANCH ADMIN" || strtoupper($AuthUser->userType) === "SUB ADMIN")
                        <li class="submenu">
                            <a href=""><i class='bx bxs-envelope'></i>
                                <span> Email Marketing</span> <span class=" menu-arrow"><i
                                        class='bx bx-chevron-down'></i></span></a>
                            <ul class="sub-menus">
                                <li><a href="/email/sendMail/">Send Mail</a></li>
                                <li><a href="/email/templates">Email Templates</a></li>
                                <li><a href="/email">Email Logs</a></li>
                                                       </ul>
                        </li>
                        @endif

                        <li class="submenu">
                            <a href=""><i class='bx bx-money'></i>
                                <span> Accounts</span> <span class=" menu-arrow"><i
                                        class='bx bx-chevron-down'></i></span></a>
                            <ul class="sub-menus">
                                <li><a href="/accounts/overview">Account Overview</a></li>
                                <li><a href="#">
                                    <span> Client Invoices</span> <span class=" menu-arrow"><i
                                            class='bx bx-chevron-down'></i></span></a>
                                            <ul class="sub-menus">
                                                <li><a href="/accounts/general">General Accounts</a></li>
                                                <li><a href="/accounts/student">Student Accounts</a></li>
                                                <li><a href="/accounts/visa">Visa Accounts</a></li>
                                            </ul>
                                            </li>
                                            @if (strtoupper($AuthUser->userType) !== "MARKETING MANAGER" || strtoupper($AuthUser->userType) !== "CONSULTANT")
                                <li><a href="/accounts/collage">Collage Invoices</a></li>
                                @endif
                                @if (strtoupper($AuthUser->userType) !== "CONSULTANT" )
                                <li><a href="/accounts/sub-agent">Sub Agent Invoice</a></li>
                                @endif
                               <li><a href="/accounts/Payment">Payments</a></li>

                            </ul>
                        </li>

                        <li class="submenu">
                            <a href="/institutes"><i class='bx bxs-building'></i>
                                <span> Institute</span> <span class=" menu-arrow"><i
                                        class='bx bx-chevron-down'></i></span>
                            </a>
                            <ul class="sub-menus">
                                <li><a href="/institutes">Institute List</a></li>
                                <li><a href="/institutes/add"> Add Institute</a></li>


                                <li><a href="/course/advanced">Advanced search</a></li>

                            </ul>
                        </li>
                        @if (strtoupper($AuthUser->userType) !== "MARKETING MANAGER" )
                        <li class="submenu">
                            <a href=""><i class='bx bxs-user'></i>
                                <span> Agents</span> <span class=" menu-arrow"><i
                                        class='bx bx-chevron-down'></i></span></a>
                            <ul class="sub-menus">
                                <li><a href="/agent/Dashboard">Agents Dashboard</a></li>
                                <li><a href="/agent">View All</a></li>

                            </ul>
                        </li>
                        @endif
                        @if (strtoupper($AuthUser->userType) === "BRANCH ADMIN" || strtoupper($AuthUser->userType) === "SUB ADMIN")
                        <li class="submenu">
                            <a href=""><i class='bx bxs-user'></i>
                                <span> users</span> <span class=" menu-arrow"><i
                                        class='bx bx-chevron-down'></i></span></a>
                            <ul class="sub-menus">
                                <li><a href="/users">View All</a></li>
                                <li><a href="/usersAdd">Add</a></li>
                                <li><a href="/PurchaseExtra">Purchase Extra users</a></li>

                            </ul>
                        </li>

                        <li>
                            <a href="/branch"><i class='bx bxs-buildings'></i> <span>Branch</span></a>
                        </li>

                        <li class="submenu">
                            <a href=""><i class='bx bxs-cog'></i>
                                <span> Settings</span> <span class=" menu-arrow"><i
                                        class='bx bx-chevron-down'></i></span></a>
                            <ul class="sub-menus">
                                <li><a href="/settings/profile">Company Profile</a></li>
                                <li><a href="/settings/sendMail">Send Email</a></li>
                                <li><a href="/settings/bank">Bank Details</a></li>
                                <li><a href="/settings/subscription">Renew Subscription</a></li>
                            </ul>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>

