@extends('emails.emailmain')
@section('emailcontainer')
    <div class="page-header py-3 mb-0">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="page-title">Inbox</h3>
            </div>
            <div class="col-auto float-end ms-auto">
                <a href="email.html#" data-bs-toggle="modal" data-bs-target="#compose-mail"
                    class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"><i
                        class='bx bx-plus-medical'></i>Compose</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-0">
                <div class="card-body">
                    <div class="email-header">
                        <div class="row mobile-view">
                            <div class="top-action-left">
                                <div class="float-start">
                                    <div class="btn-group dropdown-action">
                                        <button type="button" class="btn btn-white dropdown-toggle"
                                            data-bs-toggle="dropdown">Select <i class='bx bx-chevron-down'></i></button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="">All</a>
                                            <a class="dropdown-item" href="">None</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="">Read</a>
                                            <a class="dropdown-item" href="">Unread</a>
                                        </div>
                                    </div>
                                    <div class="btn-group dropdown-action">
                                        <button type="button" class="btn btn-white dropdown-toggle"
                                            data-bs-toggle="dropdown">Actions <i class='bx bx-chevron-down'></i></button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="">Reply</a>
                                            <a class="dropdown-item" href="">Forward</a>
                                            <a class="dropdown-item" href="">Archive</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="">Mark As Read</a>
                                            <a class="dropdown-item" href="">Mark As Unread</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="">Delete</a>
                                        </div>
                                    </div>
                                    <div class="btn-group dropdown-action">
                                        <button type="button" class="btn btn-white dropdown-toggle"
                                            data-bs-toggle="dropdown"> <i class='bx bxs-folder'></i><i
                                                class='bx bx-chevron-down'></i></button>
                                        <div role="menu" class="dropdown-menu">
                                            <a class="dropdown-item" href="">Social</a>
                                            <a class="dropdown-item" href="">Forums</a>
                                            <a class="dropdown-item" href="">Updates</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="">Spam</a>
                                            <a class="dropdown-item" href="">Trash</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="">New</a>
                                        </div>
                                    </div>
                                    <div class="btn-group dropdown-action">
                                        <button type="button" data-bs-toggle="dropdown"
                                            class="btn btn-white dropdown-toggle"><i class='bx bxs-purchase-tag'></i>
                                            <i class='bx bx-chevron-down'></i></button>
                                        <div role="menu" class="dropdown-menu">
                                            <a class="dropdown-item" href="">Work</a>
                                            <a class="dropdown-item" href="">Family</a>
                                            <a class="dropdown-item" href="">Social</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="">Primary</a>
                                            <a class="dropdown-item" href="">Promotions</a>
                                            <a class="dropdown-item" href="">Forums</a>
                                        </div>
                                    </div>
                                    <button type="button" title="Refresh" data-bs-toggle="tooltip"
                                        class="btn btn-white d-md-inline-block mb-3"><i class='bx bx-refresh'></i></button>
                                </div>
                                <div class="float-start d-none  d-sm-block">
                                    <input type="text" placeholder="Search Messages"
                                        class="form-control search-message">
                                </div>
                            </div>
                            <div class="row top-action-right">
                                <div class="col">
                                    <input type="text" placeholder="Search Messages"
                                        class="form-control search-message">
                                </div>
                                <div class="col">
                                    <div class="btn-group">
                                        <a class="btn btn-white"><i class='bx bx-chevron-left'></i></a>
                                        <a class="btn btn-white"><i class='bx bx-chevron-right'></i></a>
                                    </div>
                                    <p class="text-muted d-md-inline-block">Showing 10 of 112 </p>
                                </div>
                            </div>
                        </div>
                        <div class="row web-view">
                            <div class="col top-action-left">
                                <div class="float-start">
                                    <div class="btn-group dropdown-action">
                                        <button type="button" class="btn btn-white dropdown-toggle"
                                            data-bs-toggle="dropdown">Select <i class='bx bx-chevron-down'></i></button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="">All</a>
                                            <a class="dropdown-item" href="">None</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="">Read</a>
                                            <a class="dropdown-item" href="">Unread</a>
                                        </div>
                                    </div>
                                    <div class="btn-group dropdown-action">
                                        <button type="button" class="btn btn-white dropdown-toggle"
                                            data-bs-toggle="dropdown">Actions <i class='bx bx-chevron-down'></i></button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="">Reply</a>
                                            <a class="dropdown-item" href="">Forward</a>
                                            <a class="dropdown-item" href="">Archive</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="">Mark As Read</a>
                                            <a class="dropdown-item" href="">Mark As Unread</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="">Delete</a>
                                        </div>
                                    </div>
                                    <div class="btn-group dropdown-action">
                                        <button type="button" class="btn btn-white dropdown-toggle"
                                            data-bs-toggle="dropdown"><i class='bx bxs-folder'></i><i
                                                class='bx bx-chevron-down'></i></button>
                                        <div role="menu" class="dropdown-menu">
                                            <a class="dropdown-item" href="">Social</a>
                                            <a class="dropdown-item" href="">Forums</a>
                                            <a class="dropdown-item" href="">Updates</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="">Spam</a>
                                            <a class="dropdown-item" href="">Trash</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="">New</a>
                                        </div>
                                    </div>
                                    <div class="btn-group dropdown-action">
                                        <button type="button" data-bs-toggle="dropdown"
                                            class="btn btn-white dropdown-toggle"><i class='bx bxs-purchase-tag-alt'></i>
                                            <i class='bx bx-chevron-down'></i></button>
                                        <div role="menu" class="dropdown-menu">
                                            <a class="dropdown-item" href="">Work</a>
                                            <a class="dropdown-item" href="">Family</a>
                                            <a class="dropdown-item" href="">Social</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="">Primary</a>
                                            <a class="dropdown-item" href="">Promotions</a>
                                            <a class="dropdown-item" href="">Forums</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="float-start d-none d-sm-block">
                                    <input type="text" placeholder="Search Messages"
                                        class="form-control search-message">
                                </div>
                            </div>
                            <div class="col-auto top-action-right">
                                <div class="text-end">
                                    <button type="button" title="Refresh" data-bs-toggle="tooltip"
                                        class="btn btn-white d-none d-md-inline-block"><i
                                            class='bx bx-refresh'></i></button>
                                    <div class="btn-group">
                                        <a class="btn btn-white"><i class='bx bx-chevron-left'></i></a>
                                        <a class="btn btn-white"><i class='bx bx-chevron-right'></i></a>

                                    </div>
                                </div>
                                <div class="text-end pt-2">
                                    <span class="text-muted d-none d-md-inline-block">Showing 10 of 112
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="email-content pt-3">
                        <div class="table-responsive">
                            <table class="table table-inbox table-hover">
                                <thead>
                                    <tr>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($mails as $item)
                                    <tr class="unread clickable-row" data-href="/viewmail">
                                        <td>
                                            <label class="container-checkbox">
                                                <input type="checkbox">
                                                <span class="checkmark"></span>
                                            </label>
                                        </td>
                                       
                                            
                                        <td class="name">{{$item->to}}</td>
                                        <td class="subject">{{$item ->subject}} </td>

                                        <td class="mail-date">{{$item ->created_at}}</td>
                                       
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
@endsection
