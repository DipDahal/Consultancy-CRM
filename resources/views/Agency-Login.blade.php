@extends('layouts.headerForUser')
@section('content')
    <div class="container-fluid" style="height: 85vh;">
        <div class="contact-form-inner no-bottom-radius col-md-12">

            <span class="text-center">

                <div class="container">

                    <div
                        style=" font-size: 35px;

                        text-align: center;

                            margin-bottom: 25px;

                        font-weight: 300;">

                        <img src="{{ asset('assets/img/edutechlogo.jpg') }}" alt="" class="sidebar-logo"
                            style=" width:auto; height:150px;">

                    </div>

                </div>
            </span>



            <h2 class="title text-center text-green" style="/*padding-top: 20px;*/">

                <strong class="text-uppercase">Edutech Solutions</strong>

            </h2>
            {{-- <h2 class="section-heading text-uppercase text-center text-green">Sign in to your workplace </h2> --}}

            <hr>
            <style>
                #email-section .urlSection{
                    background-color: #154C79;
                    padding-top: 10px;
                    padding-bottom: 8px;
                }
            </style>
            <div id="email-section">
                <div class="alert alert-info alert-dismissible urlSection">
                    <h4 class="text-white"><i class="icon fa fa-info"></i> Enter your workspace's url.</h4>
                </div>
                <div class="row">
                    <div class="col d-flex justify-content-center">
                        <form action="" method="post">
                            @csrf

                            <div class="form-group">

                                <div class="input-group mb-3">
                                    @if (session('fail'))
                                        <div class="alert alert-danger" role="alert">
                                            {{ session('fail') }}
                                        </div>
                                    @endif
                                    <input type="text" class="form-control" placeholder="Domain" name="domain"
                                        aria-label="Recipient's username" aria-describedby="basic-addon2">
                                    <div class="input-group-append">
                                        <span class="input-group-text" id="basic-addon2">.edutech.com.au</span>
                                    </div>

                                </div>

                                @error('domain')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror

                                <div class="form-group " id="next-div">

                                    <style>
                                        .backColor{
                                            background-color: #154C79;
                                            color: white;

                                        }
                                    </style>
                                    <button type="submit" class="btn backColor">

                                        Continue &nbsp;<i class="fa fa-arrow-right"></i>

                                    </button>
                                </div>

                        </form>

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
       @if (session('status'))
                $('#success').modal('show');
        @endif
        $('#closeAlert').click(function() {
                $('#success').modal('hide');
            })
    </script>
    {{-- </div> --}}
@endsection
