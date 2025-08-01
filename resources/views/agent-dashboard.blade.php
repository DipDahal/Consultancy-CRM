@extends('layouts.main')
@section('mainContainer')
@php
    $id = 0;
@endphp
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-user'></i>
                        </span> Agent Dashboard
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Agent Dashboard</li>
                    </ul>
                </div>
            </div>
            @php
                $today = date('Y-m-d H:i:s');
        $dateafterWeek = strtotime("-8days", strtotime($today));
        $dateafterWeek = date('Y-m-d H:i:s', $dateafterWeek);

            @endphp
            <div class="page-header pt-3 mb-0 ">
                <div class="row">
                    <div class="card">
                        <div class="card-header">
                            Agent Application Summary
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <div class="card">
                                        <div class="card-header">
                                            Enquiry
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">{{$application->where('stage','=','0')->count()}}</h1>
                                            </div>
                                            <div class="row">
                                                <div class="col bg-primary" style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                    <p style="text-align: center;color:white"><b>{{$application->where('stage','=','0')->where('created_at','>',$today)->count()}}</b> </p>
                                                    <p style="text-align: center;font-size:12px;color:white"><b>Today</b></p>
                                                </div>
                                                <div class="col bg-danger ms-2"  style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                    <p style="text-align: center;color:white"><b>0 </b></p>
                                                    <p style="text-align: center;font-size:12px;color:white"><b>This Week</b></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card">
                                        <div class="card-header" style="white-space:nowrap;">
                                            Offer letter processing
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">{{$application->where('stage','=','1')->count()}}</h1>
                                            </div>
                                            <div class="row">
                                                <div class="col bg-primary" style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                    <p style="text-align: center;color:white"><b>0</b> </p>
                                                    <p style="text-align: center;font-size:12px;color:white"><b>Today</b></p>
                                                </div>
                                                <div class="col bg-danger ms-2"  style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                    <p style="text-align: center;color:white"><b>0 </b></p>
                                                    <p style="text-align: center;font-size:12px;color:white"><b>This Week</b></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card">
                                        <div class="card-header">
                                            Offer letter issued
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">{{$application->where('stage','=','2')->count()}}</h1>
                                            </div>
                                            <div class="row">
                                                <div class="col bg-primary" style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                    <p style="text-align: center;color:white"><b>0</b> </p>
                                                    <p style="text-align: center;font-size:12px;color:white"><b>Today</b></p>
                                                </div>
                                                <div class="col bg-danger ms-2"  style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                    <p style="text-align: center;color:white"><b>0 </b></p>
                                                    <p style="text-align: center;font-size:12px;color:white"><b>This Week</b></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card">
                                        <div class="card-header">
                                            COE processing
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">{{$application->where('stage','=','3')->count()}}</h1>
                                            </div>
                                            <div class="row">
                                                <div class="col bg-primary" style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                    <p style="text-align: center;color:white"><b>0</b> </p>
                                                    <p style="text-align: center;font-size:12px;color:white"><b>Today</b></p>
                                                </div>
                                                <div class="col bg-danger ms-2"  style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                    <p style="text-align: center;color:white"><b>0 </b></p>
                                                    <p style="text-align: center;font-size:12px;color:white"><b>This Week</b></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card">
                                        <div class="card-header">
                                            COE issued
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <h1 style="text-align: center; padding:20px 0px 20px 0px;">{{$application->where('stage','=','4')->count()}}</h1>
                                            </div>
                                            <div class="row">
                                                <div class="col bg-primary" style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                    <p style="text-align: center;color:white"><b>{{$application->where('stage','=','4')->where('created','>','DATE_SUB(now(), INTERVAL 1 DAY)')->count()}}</b> </p>
                                                    <p style="text-align: center;font-size:12px;color:white"><b>Today</b></p>
                                                </div>
                                                <div class="col bg-danger ms-2"  style="border-radius: 5px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                                                    <p style="text-align: center;color:white"><b>0 </b></p>
                                                    <p style="text-align: center;font-size:12px;color:white"><b>This Week</b></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-8">
                        <div class="row">
                            <div class="card">
                                <div class="card-header">
                                    Agent Summary
                                </div>
                                <div class="card-body">
                                    <div class="page-header pt-3 mb-0 ">
                                        <div class="row">
                                            <div class="col pb-2 buttonsprint">

                                            </div>

                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-nowrap custom-table mb-0 customDatatable">
                                            <thead>
                                                <tr>
                                                    <th>Id</th>
                                                    <th>Name</th>
                                                    <th>Applications</th>
                                                    <th>COE Issued</th>
                                                    <th>Enrolled</th>
                                                    <th>Success Rate</th>
                                                    <th>Application This Month</th>
                                                    <th>COE Issue This Month</th>
                                                    <th>Branch</th>
                                                    <th class="text-end">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ( $agentSummary as $details)

                                                <tr>


                                                    <td>{{"AG".sprintf("%04d",$details['id'])}}</td>
                                                    <td>{{$details['name']}}</td>
                                                    <td>{{$details['TotalApplication']}}</td>
                                                    <td>{{$details['coeIssued']}}</td>
                                                    <td>{{$details['enrolled']}}</td>
                                                    @if($details['TotalApplication'] != 0)
                                                    <td>{{($details['enrolled']/$details['TotalApplication'])*100}}%</td>
                                                    @else
                                                    <td>0%</td>
                                                    @endif
                                                    <td>0</td>
                                                    <td>0</td>
                                                    <td>{{$details['branch']}}</td>
                                                    <td class="text-center">
                                                        <div class="dropdown dropdown-action">
                                                            <a href="" class="action-icon dropdown-toggle"
                                                                data-bs-toggle="dropdown" aria-expanded="false"><i class='bx bx-dots-vertical-rounded'></i></a>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                <a class="dropdown-item" href="">View</a>
                                                                <a class="dropdown-item" href="">Edit</a>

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
                    <div class="col-4">
                        <div class="card">
                            <div class="card-header">
                                Recent Updates
                            </div>
                            <div class="card-body">
                                <div class="col">
                                    @if(!empty($recent))
                                    @php
                                    $id = '';
                                @endphp
                                    <div class="experience-box">
                                        @foreach ($recent as $recent)
                                            <ul class="experience-list">
                                                <li>
                                                    <div class="experience-user">
                                                        <div class="before-circle"></div>
                                                    </div>
                                                    <div class="experience-content">
                                                        <div class="timeline-item bg-white rounded ml-3 p-2 shadow mb-1">
                                                            <h2 class="h5 mb-0">{{ $recent->subject }}</h2><span class="small text-gray"><i class="fa fa-clock-o mr-1"></i>{{ date_format(date_create($recent->created_at), 'd,M Y') }}</span>
                                                            <p class="text-small mt-2 font-weight-light">{{ $recent->Description }}</p>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                            @php
                                            $id = $recent->id;
                                        @endphp
                                        @endforeach
                                    </div>
                                    {{-- @if(!empty) --}}
                                    <div class="text-center mt-2">
                                        <button class="btn btn-success" id="loadbtn" value="{{$id}}" onclick="load($(this).val())">Load More</button>
                                    </div>
                                    @else
                                    <div class="bg-light d-flex justify-content-center align-items-center" style="padding: 1rem">
                                        <p class="text-success">No Recent Updates Found.</p>
                                    </div>
                                    @endif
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
         const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
       function load(id){
            let data = new FormData();
            data.append('_token', '{{ csrf_token() }}');
            data.append('id',id);
            let xhr = new XMLHttpRequest();
            xhr.open('POST','/agent/loadActivity',true);
            xhr.getResponseHeader('content-type', 'application/x-www-form-urlencoded');
            xhr.onload = function(){
                if(this.status == 200){
                    let obj = JSON.parse(this.responseText);
                    let message = "";
                    obj.forEach((e) => {
                        let date = Date.parse(e.created_at);

                        message += `  <li class="timeline-item bg-white rounded ml-3 p-4 shadow">
                                                            <div class="timeline-arrow"></div>
                                                            <h2 class="h5 mb-0">`+e.subject+`</h2><span class="small text-gray"><i class="fa fa-clock-o mr-1">${date.getDate()+", "+months[date.getMonth()]+" "+date.getFullYear()}</i></span>
                                                            <p class="text-small mt-2 font-weight-light">`+e.Description+`</p>
                                                        </li>`;
                                                        $('#loadbtn').val(e.id);
                    });

                    $('.timeline').append(message);
                }
                else{
                    console.log('failed');
                }
            }
            xhr.send(data);
        }

</script>
@endsection
