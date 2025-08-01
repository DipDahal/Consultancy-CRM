@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span> Email Logs
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Email Logs</li>
                    </ul>
                </div>
            </div>

            <div class="page-header pt-3 mb-0 ">
                <div class="row">
                    <div class="col buttonsprint">

                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-0">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped custom-table mb-0 customDatatable">
                                        <thead>
                                            <tr>

                                                <th>Id</th>
                                                <th>Send To</th>
                                                <th>Subject </th>
                                                <th>Send Date</th>
                                                <th>Send By</th>
                                                <th class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($email as $email)
                                                <tr>
                                                    <td>{{ $email->id }}</td>
                                                    <td>{{ $email->to }}</td>
                                                    <td>{{ $email->subject }}</td>
                                                    <td>
                                                        {{-- @php
                                                            $new = srtToTime($email->created_at);
                                                    @endphp --}}

                                                    {{-- {{date('Y/m/d',$new)}} --}}
                                                    {{$email->created_at}}
                                                </td>
                                                    <td>{{ $email->sentBy }}</td>
                                                    <td class="text-center">
                                                        <div class="dropdown dropdown-action">
                                                            <a href="" class="action-icon dropdown-toggle"
                                                                data-bs-toggle="dropdown" aria-expanded="false"><i
                                                                    class='bx bx-dots-vertical-rounded'></i></a>
                                                            <div class="dropdown-menu dropdown-menu-right">


                                                                <button type="button" value="{{ $email->id }}"
                                                                    class="dropdown-item view-email" id=""
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#viewEmail">View</button>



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
    </div>
    <div class="modal right fade" id="viewEmail" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Read Mail</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="col">
                        <div class="row border" >
                            <div class="col-9">
                                <div class="col">
                                    <h2 id="subject">test</h2>
                                </div>
                                <div class="col">
                                    <p><b>To:</b><span id="email">email</span></p>
                                </div>
                            </div>
                            <div class="col-3 d-flex align-items-center">
                                <span id="date"></span>
                            </div>
                        </div>
                    </div>
                    <div class="col mt-2">
                        <div id="message">

                        </div>
                        <div class="col" id="Attachment">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
       $(document).ready(function(){

           $('.view-email').click(function(){

               $.ajax({
                   type:'GET',
                   url:'/email/viewEmail/'+$(this).val(),
                   success: function(response){
                    $('#message').html(response.email.body);
                    $('#email').text(response.email.to);
                    $('#subject').text(response.email.subject);
                    $('#date').text(new Date(response.email.created_at).toDateString());


                    if(response.email.attachments != null){
                        let arr = response.email.attachments;
                   arr= arr.replace("[",'');
                   arr= arr.replace("]",'');
                   arr= arr.replace(/["]+/g, '')
                   arr= arr.replace(/[/]+/g, '')
                  arr = arr.split(',')
                        let top = `<h4>Attachment</h4>`;


                            let attachments = "";
                        arr.map((files)=>{


                            attachments += ` <div class="d-flex justify-content-between bg-light rounded align-items-center pb-2 pt-2 ps-2 pe-2 mt-2"><div>`+files.replace('public\\attachment\\','')+`</div>
                                <a href="download/`+files.replace(/[\\]+/g, '_')+`"">

                                    <i class='bx bx-download' style="font-size: 24px;"></i>
                                </a></div>`;
                        })
                        $('#Attachment').html(top+attachments);
                    }
                    else{
                        $('#Attachment').html('');
                    }


                    }
                });
            });
        });

    </script>
@endsection
