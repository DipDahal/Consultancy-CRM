@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span>Send Email
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Email</li>
                    </ul>
                </div>
            </div>

            <div class="page-header pt-3 mb-0 ">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-0">
                            <div class="card-header">
                                compose a new message
                            </div>

                            <div class="card-body">
                                <form action="" method="post" enctype='multipart/form-data'>
                                    @csrf
                                <div class="form-group">
                                    <label for="" class="form-label">Client</label>
                                    <select name="client" id="client" class="form-control">
                                        <option value="">Select Client</option>
                                        @foreach ($client as $client)
                                            <option value="{{$client->emailAddress}}">{{$client->emailAddress}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="" class="form-label">Subject</label>
                                    <input type="text"  id="subject" name="subject" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="" class="form-label">Message</label>
                                    <textarea name="message" id="message" cols="30" rows="10"></textarea>
                                    <script>

                                    </script>
                                </div>

                                <div class="float-right">
                                    <button type="submit" class="btn btn-primary">Send</button>
                                </div>
                            </form>
                            </div>
                        </div>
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
    <script>

        $(document).ready(function(response){
            // $message = $('#message').val();
            CKEDITOR.replace('message');


            // CKEDITOR.replace('message');
            @if(session('status'))
            $('#success').modal('show');
              @endif
              $('#closeAlert').click(function(){
                $('#success').modal('hide');
              });
        });

        </script>
@endsection
