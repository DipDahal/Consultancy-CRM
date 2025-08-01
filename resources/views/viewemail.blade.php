@extends('layout.emailmain')
@section('emailcontainer')
<div class="page-header py-3 mb-0">
    <div class="row align-items-center">
        <div class="col">
            <h3 class="page-title">View Message</h3>
        </div>
        <div class="col-auto float-end ms-auto">
            <a href="#" data-bs-toggle="modal" data-bs-target="#compose-mail"
                class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"><i
                    class="fa fa-plus"></i> Compose</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="card mb-0">
            <div class="card-body">
                <div class="mailview-content">
                    <div class="mailview-header">
                        <div class="row">
                            <div class="col-sm-9">
                                <div class="text-ellipsis m-b-10">
                                    <span class="mail-view-title">Edu Tech</span>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="mail-view-action">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-white btn-sm" data-bs-toggle="tooltip"
                                            title="Delete"> <i class='bx bxs-trash' ></i></button>
                                        <button type="button" class="btn btn-white btn-sm" data-bs-toggle="tooltip"
                                            title="Reply"> <i class='bx bx-reply'></i></button>
                                        <button type="button" class="btn btn-white btn-sm" data-bs-toggle="tooltip"
                                            title="Forward"> <i class='bx bxs-share-alt' ></i></button>
                                    </div>
                                    <button type="button" class="btn btn-white btn-sm" data-bs-toggle="tooltip"
                                        title="Print"> <i class='bx bxs-printer' ></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="sender-info">
                            <div class="sender-img">
                                <img width="40" alt=""
                                    src="https://crms-laravel.dreamguystech.com/template/public/assets/img/profiles/avatar-02.jpg"
                                    class="rounded-circle">
                            </div>
                            <div class="receiver-details float-start">
                                <span class="sender-name">John Doe (<a href="/cdn-cgi/l/email-protection"
                                        class="__cf_email__"
                                        data-cfemail="ff9590979195909abf9a879e928f939ad19c9092">[email&#160;protected]</a>)</span>
                                <span class="receiver-name">
                                    to
                                    <span>me</span>, <span>Richard</span>, <span>Paul</span>
                                </span>
                            </div>
                            <div class="mail-sent-time">
                                <span class="mail-time">18 Feb 2019 9:42 AM</span>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                    <div class="mailview-inner">
                        <p>Hello Richard,</p>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                            labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                            laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in
                            voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat
                            cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                            labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
                            laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in
                            voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat
                            cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                        <p>Thanks,<br>
                            John Doe</p>
                    </div>
                </div>
                <div class="mail-attachments">
                    <p><i class='bx bx-paperclip' ></i>2 Attachments - <a href="#">View all</a> | <a
                            href="#">Download all</a></p>
                    <ul class="attachments clearfix">
                        <li>
                            <div class="attach-file"><i class='bx bxs-file-pdf' ></i></div>
                            <div class="attach-info"> <a href="#" class="attach-filename">daily_meeting.pdf</a>
                                <div class="attach-fileize"> 842 KB</div>
                            </div>
                        </li>
                        <li>
                            <div class="attach-file"><i class='bx bxs-file-doc' ></i></div>
                            <div class="attach-info"> <a href="#" class="attach-filename">documentation.docx</a>
                                <div class="attach-fileize"> 2,305 KB</div>
                            </div>
                        </li>
                        <li>
                            <div class="attach-file"><img
                                    src="https://crms-laravel.dreamguystech.com/template/public/assets/img/placeholder.jpg"
                                    alt="Attachment"></div>
                            <div class="attach-info"> <a href="#" class="attach-filename">webdesign.png</a>
                                <div class="attach-fileize"> 1.42 MB</div>
                            </div>
                        </li>
                        <li>
                            <div class="attach-file"><img
                                    src="https://crms-laravel.dreamguystech.com/template/public/assets/img/placeholder.jpg"
                                    alt="Attachment"></div>
                            <div class="attach-info"> <a href="#" class="attach-filename">webdevelopment.png</a>
                                <div class="attach-fileize"> 1.1 MB</div>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="mailview-footer">
                    <div class="row">
                        <div class="col-sm-6 left-action">
                            <button type="button" class="btn btn-white"><i class='bx bx-reply'></i> Reply</button>
                            <button type="button" class="btn btn-white"><i class='bx bxs-share-alt' ></i> Forward</button>
                        </div>
                        <div class="col-sm-6 right-action">
                            <button type="button" class="btn btn-white"><i class='bx bxs-printer' ></i> Print</button>
                            <button type="button" class="btn btn-white"><i class='bx bxs-trash' ></i>
                                Delete</button>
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
@endsection