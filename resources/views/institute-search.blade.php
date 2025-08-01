@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-user'></i>
                        </span> Contacts
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active"><a href="/contacts">clients</a></li>
                        <li class="breadcrumb-item active">Search</li>
                    </ul>
                </div>

            </div>
            <div class="card mt-4">
                <div class="card-header">
                    <div class="col ">
                        <h5 class="page-title m-0 position-relative">
                            <form action="" id="advancedForm" method="post">
                            <b>Filter options</b><small>(Tick the field you would like to show in the search
                                list(Max:5))</small> <span
                                class="position-absolute top-0 end-0 bottom-0"><button type="submit" id="filterbtn"
                                    class="btn btn-primary btn-sm">search</button></span>
                                    @csrf
                        </h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="form-group">



                                <label for="">institute</label>
                                <select name="institute" id="instituteInput" class="form-control">
                                    <option value="">All</option>
                                    @foreach ($institute as $instituteleadsearch)
                                        <option value="{{ $instituteleadsearch->id }}">
                                            {{ $instituteleadsearch->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">



                                <label for="">Course Name</label>
                              <input type="text" name="course" id="courseInput" class="form-control">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">



                                <label for="">subrub </label>
                               <input type="text" name="subrub" id="subrubInput" class="form-control">
                            </div>
                        </div>


                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="form-group">



                                <label for="">state </label>
                                <input type="text" name="state" id="stateInput" class="form-control">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">



                                <label for="">postcode </label>
                               <input type="text" name="postcode" id="postcodeInput" class="form-control">
                            </div>
                        </div>


                        <div class="col">
                            <div class="form-group">



                                <label for="">Country</label>
                                <select name="country" id="countryInput" class="form-control">
                                    <option value="">All</option>
                                    @foreach ($country as $countryleadsearch)
                                        <option value="{{ $countryleadsearch->name }}">
                                            {{ $countryleadsearch->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="form-group">



                                <label for="">Tuition Fee</label>
                                <div class="row">
                                    <div class="col">
                                        <input type="text" class="form-control" placeholder="From" name="tutionfrom" id="tutionformInput" >
                                    </div>
                                    <div class="col">
                                        <input type="text" class="form-control" placeholder="To" name="tutionto" id="tutiontoInput" >
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">



                                <label for="">Super Agent</label>
                               <select name="super" id="superInput" class="form-control">
                                <option value="">All</option>
                                <option value="none">None</option>
                                @foreach ($agent as $agent )
                                    <option value="{{$agent->name}}">{{$agent->name}}</option>
                                @endforeach
                               </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">



                                <label for="">Assessment Level</label>
                               <select name="assessment" id="assessmentInput" class="form-control">
                                <option value="">All</option>
                                <option value="NA">Not Available</option>
                                <option value="A 1">Assessment Level 1</option>
                                <option value="A 2">Assessment Level 2</option>
                                <option value="A 3">Assessment Level 3</option>

                               </select>
                            </div>
                        </div>


                    </div>

                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Filtered Client</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive" id="advancedTable">

                        <div class="bg-warning pt-4 pb-4 ps-4 pe-4 rounded">

                            <h5 class="text-white"><b>No Filtered Records!</b></h5>
                            <p class="text-white">You can search for the application by providing the details in the form.</p>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    </div>
    <script>
        $(document).ready(function(){
            $('#advancedForm').submit(function(e){
                e.preventDefault();

                let from = new FormData();
                from.append('assessment', $('#assessmentInput').val());
                from.append('_token', '{{ csrf_token() }}');
                let xhr = new XMLHttpRequest();
                xhr.open('POST', '/course/advanceSearch', true);
                    xhr.getResponseHeader('content-type', 'application/x-www-form-urlencoded');

                    xhr.onload = function() {
                        let obj = JSON.parse(this.responseText);
                        let top = `<table class="table table-striped table-nowrap custom-table mb-0 " id="datatable" >
                            <thead>
                                <tr>
                                <th>Course Id</th>
                                <th>Institue Name</th>
                                <th>Course Name</th>
                                <th>Level</th>
                                <th>Tution Fee</th>
                                <th>Fee for COE</th>
                                </tr>
</tr>
                            </thead>
                            <tbody>`;

                        let bottom=`</tbody>
                        </table>`;
                        let main = "";
                        console.log(obj);
                        obj.course.forEach(element => {
                            main += `<tr><td>${element.id}</td><td>${element.name}</td><td>${element.courseName}</td><td>${element.level}</td><td>${element.tutionFee}</td><td>${element.feeForCoe}</td></tr>`
                        });
                        $('#advancedTable').html(top+main+bottom);
                        $('#datatable').DataTable({
                            dom: 'lBfrtip',
            "bDestroy": true,
            buttons: [
                 {
                    extend: "excel",
                    text:"Export To Excel"
                },
            ]
                        })
                    }
                    xhr.send(from);
            });
           $('#instituteInput').select2({
            minimumInputLength:3
           });
        });
    </script>
@endsection
