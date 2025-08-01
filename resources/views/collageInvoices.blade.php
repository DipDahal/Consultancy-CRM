@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span> Collage Invoices
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Collage Invoices</li>
                    </ul>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-12">
                    <div class="card mb-0">
                        <div class="card-body">
                            <ul class="nav nav-tabs nav-tabs-solid">
                                <li class="nav-item"><a class="nav-link active" href="#pendingInvoice"
                                        data-bs-toggle="tab">Pending Invoices</a></li>
                                <li class="nav-item"><a class="nav-link" href="#paidInvoice" data-bs-toggle="tab">Paid
                                        Invoices</a></li>
                                <li class="nav-item"><a class="nav-link" href="#futureInvoice" data-bs-toggle="tab">Future
                                        Invoices</a></li>
                                <li class="nav-item"><a class="nav-link" href="#advancedSearch" data-bs-toggle="tab">Advanced
                                        Search</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane show active" id="pendingInvoice">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="card" style="height: 6rem; overflow:hidden;">

                                                <div class="row">
                                                    <div
                                                        class="col-md-4 bg-primary d-flex align-items-center justify-content-center"style="height:6rem;">
                                                        <i class='bx bxs-file' style="font-size:4rem; color:white;"></i>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <div class="col mt-2">
                                                            Total Invoice Amount
                                                        </div>
                                                        <div class="col">
                                                            <h3>${{$totalAmount}}</h3>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card" style="height: 6rem; overflow:hidden;">

                                                <div class="row">
                                                    <div
                                                        class="col-md-4 bg-danger d-flex align-items-center justify-content-center"style="height:6rem;">
                                                        <i class='bx bx-money' style="font-size:4rem; color:white;"></i>

                                                    </div>
                                                    <div class="col-md-8">
                                                        <div class="col mt-2">
                                                            Total Paid Amount
                                                        </div>
                                                        <div class="col">
                                                            <h3>${{$totalPaid}}</h3>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card" style="height: 6rem; overflow:hidden;">

                                                <div class="row">
                                                    <div
                                                        class="col-md-4 bg-success d-flex align-items-center justify-content-center"style="height:6rem;">
                                                        <i class='bx bx-cart' style="font-size:4rem; color:white;"></i>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <div class="col mt-2">
                                                            Total Due Amount
                                                        </div>
                                                        <div class="col">
                                                            <h3>${{$totalDue}}</h3>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="row">
                                            <div class="col">
                                                <h4>Pending Invoices</h4>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col">
                                                <div class="table-responsive">
                                                    <table
                                                        class="table table-striped table-nowrap custom-table mb-0 customDatatable">
                                                        <thead>
                                                            <tr>
                                                                <th>Invoice Id</th>
                                                                <th>Invoice Date</th>
                                                                <th>Client Name</th>
                                                                <th>Institute Name</th>
                                                                <th>Course Name</th>
                                                                <th>Invoice To</th>
                                                                <th>Tuition Fee</th>
                                                                <th>Sub Total</th>
                                                                <th>Total GST</th>
                                                                <th>Paid Amount </th>
                                                                <th>Outstanding</th>
                                                                <th class="text-end"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            @foreach ($pending as $pending)
                                                                <tr>
                                                                    <td>CI{{sprintf('%04d',$pending->id)}}</td>
                                                                    <td>{{$pending->invoiceDate}}</td>
                                                                    <td>{{$pending->firstName}} {{$pending->middleName}} {{$pending->lastName}}</td>
                                                                    <td>{{$pending->name}}</td>
                                                                    <td>{{$pending->course}}</td>
                                                                    <td>{{$pending->invoiceTo}}</td>
                                                                    <td>${{$pending->tution}}</td>
                                                                    <td>${{$pending->subTotal}}</td>
                                                                    <td>${{$pending->GST}}</td>
                                                                    <td>${{($pending->subTotal)-($pending->outstandingAmount)}}</td>
                                                                    <td>${{$pending->outstandingAmount}}</td>
                                                                    <td class="text-center">
                                                                        <div class="dropdown dropdown-action">
                                                                            <a href=""
                                                                                class="action-icon dropdown-toggle"
                                                                                data-bs-toggle="dropdown"
                                                                                aria-expanded="false"><i
                                                                                    class='bx bx-dots-vertical-rounded'></i></a>
                                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                                <button class="dropdown-item addPayment"
                                                                                    value="{{ $pending->id }}">Add payment</button>
                                                                                <a href="" class="dropdown-item" >View Payments</a>
                                                                                <a href="" class="dropdown-item" >Print Invoice</a>
                                                                                <a href="" class="dropdown-item" >Download PDF</a>
                                                                                <a href="" class="dropdown-item" >Mail Invoice</a>
                                                                                <a href="" class="dropdown-item" >Invoice Summary</a>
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
                                                <h4>Paid Invoices</h4>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col">
                                                <div class="table-responsive">
                                                    <table
                                                        class="table table-striped table-nowrap custom-table mb-0 customDatatable">
                                                        <thead>
                                                            <tr>
                                                                <th>Invoice Id</th>
                                                                <th>Invoice Date</th>
                                                                <th>Client Name</th>
                                                                <th>Institute Name</th>
                                                                <th>Course Name</th>
                                                                <th>Invoice To</th>
                                                                <th>Tuition Fee</th>
                                                                <th>Sub Total</th>
                                                                <th>Total GST</th>
                                                                <th class="text-end"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($paid as $paid)
                                                            <tr>
                                                                <td>CI{{sprintf('%04d',$paid->id)}}</td>
                                                                <td>{{$paid->invoiceDate}}</td>
                                                                <td>{{$paid->firstName}} {{$paid->middleName}} {{$paid->lastName}}</td>
                                                                <td>{{$paid->name}}</td>
                                                                <td>{{$paid->course}}</td>
                                                                <td>{{$paid->invoiceTo}}</td>
                                                                <td>${{$paid->tution}}</td>
                                                                <td>${{$paid->subTotal}}</td>
                                                                <td>${{$paid->GST}}</td>

                                                                <td class="text-center">
                                                                    <div class="dropdown dropdown-action">
                                                                        <a href=""
                                                                            class="action-icon dropdown-toggle"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <button class="dropdown-item addPayment"
                                                                                value="{{ $paid->id }}">Add payment</button>
                                                                            <a href="" class="dropdown-item" >View Payments</a>
                                                                            <a href="" class="dropdown-item" >Print Invoice</a>
                                                                            <a href="" class="dropdown-item" >Download PDF</a>
                                                                            <a href="" class="dropdown-item" >Mail Invoice</a>
                                                                            <a href="" class="dropdown-item" >Invoice Summary</a>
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
                                                <h4>Future Invoices</h4>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col">
                                                <div class="table-responsive">
                                                    <table
                                                        class="table table-striped table-nowrap custom-table mb-0 customDatatable">
                                                        <thead>
                                                            <tr>
                                                                <th>Invoice Id</th>
                                                                <th>Invoice Date</th>
                                                                <th>Client Name</th>
                                                                <th>Institute Name</th>
                                                                <th>Course Name</th>
                                                                <th>Invoice To</th>
                                                                <th>Tuition Fee</th>
                                                                <th>Sub Total</th>
                                                                <th>Total GST</th>
                                                                <th>Outstanding</th>
                                                                <th class="text-end"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($future as $future)
                                                            <tr>
                                                                <td>CI{{sprintf('%04d',$future->id)}}</td>
                                                                <td>{{$future->invoiceDate}}</td>
                                                                <td>{{$future->firstName}} {{$future->middleName}} {{$future->lastName}}</td>
                                                                <td>{{$future->name}}</td>
                                                                <td>{{$future->course}}</td>
                                                                <td>{{$future->invoiceTo}}</td>
                                                                <td>${{$future->tution}}</td>
                                                                <td>${{$future->subTotal}}</td>
                                                                <td>${{$future->GST}}</td>
                                                                <td>${{$future->outstandingAmounts}}</td>

                                                                <td class="text-center">
                                                                    <div class="dropdown dropdown-action">
                                                                        <a href=""
                                                                            class="action-icon dropdown-toggle"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <button class="dropdown-item addPayment"
                                                                                value="{{ $future->id }}">Add payment</button>
                                                                            <a href="" class="dropdown-item" >View Payments</a>
                                                                            <a href="" class="dropdown-item" >Print Invoice</a>
                                                                            <a href="" class="dropdown-item" >Download PDF</a>
                                                                            <a href="" class="dropdown-item" >Mail Invoice</a>
                                                                            <a href="" class="dropdown-item" >Invoice Summary</a>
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
                                                        <label for="">Status</label>
                                                        <select name="status" id="" class="form-control">
                                                            <option value="">All</option>
                                                            <option value="pending">pending</option>
                                                            <option value="paid">Paid</option>
                                                            <option value="future">future</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group">
                                                        <label for="">Super Agent</label>
                                                        <select name="superAgent" id="" class="form-control">
                                                        <option value="">All</option>
                                                        @foreach ($agent as $agent )
                                                            <option value="{{$agent->id}}">{{$agent->name}}</option>
                                                        @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group">



                                                        <label for="">Institute Name</label>
                                                        <select name="institute"  class="form-control select">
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



                                                        <label for="">Client Name</label>
                                                        <select name="client"  class="form-control select">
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
                                                        <label for="">Invoice Date </label>
                                                       <input type="text" name="invoice"  class="form-control daterange">
                                                    </div>
                                                </div>


                                                <div class="col">
                                                    <div class="form-group">



                                                        <label for="">Total Amount</label>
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
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Filtered Collage Invoice</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive" id="advancedTable">

                                                <div class="bg-warning pt-4 pb-4 ps-4 pe-4 rounded">

                                                    <h5 class="text-white"><b>No Filtered Records!</b></h5>
                                                    <p class="text-white">You can search for the collage Invoice by providing the details in the form.</p>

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
                    url: "/accounts/collage/advanced",
                    data: $(this).serialize(),
                    success: function(result) {
                        const top = `<table class="table table-striped table-nowrap custom-table mb-0"id="datatableAdvanced" CELLSPACING="0">
                                                    <thead>
                                                        <tr>
                                                            <th> Invoice Id</th>
                                                            <th> Invoice Date</th>
                                                            <th>Client Name</th>
                                                            <th>Institute Name</th>
                                                            <th>Course Name</th>
                                                            <th>Invoice To</th>
                                                            <th>Tution Fee</th>
                                                            <th>Sub Total</th>
                                                            <th>Total GST</th>
                                                            <th>Outstanding</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>`;

                        const bottom = `</tbody>
                                    </table>`;
                        let main = "";
                        result.forEach(element => {
                            main +=  `<tr><td>${element.id}</td><td>${element.invoiceDate}</td><td>${element.firstName} ${element.middleName} ${element.lastName}</td><td>${element.name}</td><td>${element.course}</td><td>${element.invoiceTo}</td><td>${element.tution}</td><td>${element.subTotal}</td><td>${element.GST}</td><td>${element.outstandingAmount}</td></tr>`;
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


        });
    </script>
@endsection
