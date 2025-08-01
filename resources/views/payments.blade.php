@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span> Payment
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active">Payments</li>
                    </ul>
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-md-12">
                    <div class="card mb-0">
                        <div class="card-body">
                            <ul class="nav nav-tabs nav-tabs-solid">
                                <li class="nav-item"><a class="nav-link active" href="#pendingInvoice"
                                        data-bs-toggle="tab">Client Payments</a></li>
                                <li class="nav-item"><a class="nav-link" href="#paidInvoice" data-bs-toggle="tab">Institute Payments</a></li>
                                <li class="nav-item"><a class="nav-link" href="#futureInvoice" data-bs-toggle="tab">Sub Agent Payments</a></li>
                                <li class="nav-item"><a class="nav-link" href="#advancedSearch" data-bs-toggle="tab">Advanced
                                        Search</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane show active" id="pendingInvoice">

                                    <div class="row">
                                        <div class="row">
                                            <div class="col">
                                                <h4>Client Payments</h4>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col">
                                                <div class="table-responsive">
                                                    <table
                                                        class="table table-striped table-nowrap custom-table mb-0 customDatatable">
                                                        <thead>
                                                            <tr>
                                                                <th> Id</th>
                                                                <th> Date</th>
                                                                <th>Client Name</th>
                                                                <th>Amount</th>
                                                                <th>Type</th>
                                                                <th>Payment Method</th>

                                                                <th class="text-end"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            @foreach ($clientPayment as $clientPayment)
                                                                <tr>
                                                                    <td>CPI{{sprintf('%04d',$clientPayment->id)}}</td>
                                                                    <td>{{$clientPayment->paymentDate}}</td>
                                                                    <td>{{$clientPayment->firstName}} {{$clientPayment->middleName}} {{$clientPayment->lastName}}</td>
                                                                    <td>${{$clientPayment->paymentAmount}}</td>
                                                                    <td>{{$clientPayment->paymentType}}</td>

                                                                    <td>{{$clientPayment->paymentMethod}}</td>

                                                                    <td class="text-center">
                                                                        <div class="dropdown dropdown-action">
                                                                            <a href=""
                                                                                class="action-icon dropdown-toggle"
                                                                                data-bs-toggle="dropdown"
                                                                                aria-expanded="false"><i
                                                                                    class='bx bx-dots-vertical-rounded'></i></a>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                                <a href="" class="dropdown-item" >Print </a>
                                                                                <a href="" class="dropdown-item" >Edit</a>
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
                                <div class="tab-pane" id="paidInvoice">
                                    <div class="row">
                                        <div class="row">
                                            <div class="col">
                                                <h4>Institute Payments</h4>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col">
                                                <div class="table-responsive">
                                                    <table
                                                        class="table table-striped table-nowrap custom-table mb-0 customDatatable">
                                                        <thead>
                                                            <tr>
                                                                <th> Id</th>
                                                                <th> Date</th>
                                                                <th>Client Name</th>
                                                                <th>Institute Name</th>
                                                                <th>Amount</th>
                                                                <th>Type</th>
                                                                <th>Payment Method</th>
                                                                <th>Invoice</th>
                                                                <th class="text-end"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($collegePayment as $collegePayment)
                                                            <tr>
                                                                <td>CPI{{sprintf('%04d',$collegePayment->id)}}</td>
                                                                <td>{{$collegePayment->paymentDate}}</td>
                                                                <td>{{$collegePayment->firstName}} {{$collegePayment->middleName}} {{$collegePayment->lastName}}</td>
                                                                <td>{{$collegePayment->name}}</td>
                                                                <td>${{$collegePayment->paymentAmount}}</td>
                                                                <td>{{$collegePayment->paymentType}}</td>
                                                                <td>{{$collegePayment->paymentMethod}}</td>
                                                                <td>@if($collegePayment->invoiceId !== "Uninvoiced"  && $collegePayment->invoiceId !== "")
                                                                    <button class="btn btn-success">View</button>
                                                                @endif
                                                                </td>

                                                                <td class="text-center">
                                                                    <div class="dropdown dropdown-action">
                                                                        <a href=""
                                                                            class="action-icon dropdown-toggle"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <a href="" class="dropdown-item" >Print </a>
                                                                            <a href="" class="dropdown-item" >Edit</a>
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
                                <div class="tab-pane" id="futureInvoice">
                                    <div class="row">
                                        <div class="row">
                                            <div class="col">
                                                <h4>Sub Agent Payments</h4>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col">
                                                <div class="table-responsive">
                                                    <table
                                                        class="table table-striped table-nowrap custom-table mb-0 customDatatable">
                                                        <thead>
                                                            <tr>
                                                                <th> Id</th>
                                                                <th> Date</th>
                                                                <th>Sub Agent Name</th>
                                                                <th>Institute Name</th>
                                                                <th>Client Name</th>
                                                                <th>Amount</th>
                                                                <th>Type</th>
                                                                <th>Payment Method</th>

                                                                <th class="text-end"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($subAgent as $subAgent)
                                                            <tr>
                                                                <td>CPI{{sprintf('%04d',$subAgent->id)}}</td>
                                                                <td>{{$subAgent->paymentDate}}</td>
                                                                <td>{{$subAgent->agentName}}</td>
                                                                <td>{{$subAgent->name}}</td>
                                                                <td>{{$subAgent->firstName}} {{$subAgent->middleName}} {{$subAgent->lastName}}</td>
                                                                <td>${{$subAgent->paymentAmount}}</td>
                                                                <td>{{$subAgent->paymentType}}</td>
                                                                <td>{{$subAgent->paymentMethod}}</td>


                                                                <td class="text-center">
                                                                    <div class="dropdown dropdown-action">
                                                                        <a href=""
                                                                            class="action-icon dropdown-toggle"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <a href="" class="dropdown-item" >Print </a>
                                                                            <a href="" class="dropdown-item" >Edit</a>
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
                                <div class="tab-pane" id="advancedSearch">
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
                                                        <label for="">Payments</label>
                                                        <select name="payments" id="" class="form-control">
                                                            <option value="client">client</option>
                                                            <option value="college">college</option>
                                                            <option value="subAgent">sub agent</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group">

                                                        <label for="">Client Name</label><br>
                                                        <select name="client"  class="form-control selectSearch" style="width: 100%;">
                                                            <option value="">All</option>
                                                            @foreach ($client as $clientleadsearch)
                                                                <option value="{{ $clientleadsearch->id }}">
                                                                    {{ $clientleadsearch->firstName}} {{$clientleadsearch->middleName}} {{$clientleadsearch->lastName}}({{$clientleadsearch->phoneNumber}})</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group">



                                                        <label for="">Institute Name</label><br>
                                                        <select name="institute"  class="form-control selectSearch" style="width: 100%;">
                                                            <option value="">All</option>
                                                            @foreach ($institute as $instituteleadsearch)
                                                                <option value="{{ $instituteleadsearch->id }}">
                                                                    {{ $instituteleadsearch->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>



                                            </div>
                                            <div class="row">

                                                <div class="col">
                                                    <div class="form-group">
                                                        <label for="">payment Date </label>
                                                       <input type="text" name="paymentDate"  class="form-control daterange">
                                                    </div>
                                                </div>


                                                <div class="col">
                                                    <div class="form-group">
                                                        <label for="">Payment Amount</label>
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
                                                        <label for="">Payment Type</label>
                                                        <select name="type" id="" class="form-control">
                                                            <option value="">All</option>
                                                            <option value="1">Client To Company</option>
                                                            <option value="2">Company To Client</option>
                                                            <option value="3">Client To college</option>
                                                            <option value="4">college To Client</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Filtered Payments</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive" id="advancedTable">

                                                <div class="bg-warning pt-4 pb-4 ps-4 pe-4 rounded">

                                                    <h5 class="text-white"><b>No Filtered Records!</b></h5>
                                                    <p class="text-white">You can search for the payments by providing the details in the form.</p>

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

        </div>

    </div>

    </div>



    <script>
        $(document).ready(function() {
            $('#advancedForm').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: "POST",
                    url: "/accounts/payment/advanced",
                    data: $(this).serialize(),
                    success: function(result) {
                        const top = `<table class="table table-striped table-nowrap custom-table mb-0"id="datatableAdvanced" CELLSPACING="0">
                                                    <thead>
                                                        <tr>
                                                            <th> Id</th>
                                                                <th> Date</th>
                                                                <th>Client Name</th>
                                                                <th>Amount</th>
                                                                <th>Type</th>
                                                                <th>Payment Method</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>`;

                        const bottom = `</tbody>
                                    </table>`;
                        let main = "";
                        result.forEach(element => {
                            main +=  `<tr><td>${element.id}</td><td>${element.invoiceDate}</td><td>${element.firstName} ${element.middleName} ${element.lastName}</td><td>${element.phoneNumber}</td><td>${element.emailAddress}</td><td>$${element.gstTotal}</td><td>$${element.finalTotal - element.gstTotal}</td><td>$${element.outstandingAmount}</td></tr>`;
                        });

                        // console.log(top+main+bottom);
                        $('#advancedTable').html(top + main + bottom);
                        $('#datatableAdvanced').DataTable({
                            dom: 'lfrtip',
                            "bDestroy": true,

                        });


                    }
                });
            });
            $('.selectSearch').select2({
                minimumInputLength: 3
            })


        });
    </script>
@endsection
