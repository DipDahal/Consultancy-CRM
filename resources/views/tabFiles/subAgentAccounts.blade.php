<div class="row">
    <div class="col-md-12">
        <div class="card mb-0">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title position-relative">Recent Invoice <br> <span
                            class="position-absolute top-0 end-0 "> <button
                                class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                id="add-GeneralCollegeAg" data-bs-toggle="modal"
                                data-bs-target="#addInvoicesGeneralStudentCollegeAg">Create
                                Invoice</button></span>
                    </h5>
                    <script>
                        $(document).ready(function() {
                            calculatStudentCollegeAg();
                        });

                        function calculatStudentCollegeAg() {
                            $('#customDatatableInvoiceStudentCollegeAg tbody tr').each(function(i, element) {
                                var html = $(this).closest("tr").find('td:eq(8)').text();
                                if (html.trim() == 'Paid') {

                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudentCollegeAg').hide();
                                }
                                if (html.trim() == 'Outstanding') {
                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudentCollegeAg').show();
                                }
                            });
                        }
                    </script>
                    <script>
                        $(document).ready(function() {
                            //for fetching client data using ajax
                            $('.detailsGeneralStudentCollegeAg').hide();
                            $('.has-detailsGeneralStudentCollegeAg').hover(function() {
                                $('.detailsGeneralStudentCollegeAg').hide();
                            });


                            $(".has-detailsGeneralStudentCollegeAg").click(function() {
                                if ($(this).find("> .detailsGeneralStudentCollegeAg").css('display') == 'none') {
                                    $(this).find("> .detailsGeneralStudentCollegeAg").show();
                                } else {
                                    $(this).find("> .detailsGeneralStudentCollegeAg").hide();
                                }
                            });
                        });
                        //for reopen leads
                    </script>
                    <script>
                        $(document).ready(function() {
                            $('.hidemeAg').hide();
                            calculatStudentCollege();
                            $('.customDatatableInvoiceStudentCollegeAg').DataTable({
                                dom: 'B<"clear">lfrtip',
                                buttons: [
                                    'copy',
                                    'csv',
                                    'excel',
                                    'pdf',
                                    'spacer',
                                ],
                                columnDefs: [{
                                    orderable: false,
                                    className: 'select-checkbox',
                                    targets: 0
                                }],
                                select: {
                                    style: 'multi',
                                    selector: 'td:first-child'
                                },
                                'order': [
                                    [1, 'dsc']
                                ],
                                "fnDrawCallback": function(oSettings) {
                                    $('.outstandingAmountChangeInvoiceStudentCollegeAg').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/outstandingAmountChangeInvoiceStudentCollegeAg/' +
                                                spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                $('#invoiceIdForPaymentStudentCollegeAg').val(
                                                    response
                                                    .outstandingAmountChangeStudentCollegeAg
                                                    .invoiceId);
                                                $('#outstandingAmountForUpdateStudentCollegeAg')
                                                    .val(
                                                        response
                                                        .outstandingAmountChangeStudentCollegeAg
                                                        .outstandingAmount);
                                                $('#paymentAmountGeneralStudentCollegeAg').val(
                                                    response
                                                    .outstandingAmountChangeStudentCollegeAg
                                                    .outstandingAmount);
                                                $('#remainingAmountStudentCollegeAg').val('0.00');
                                            }
                                        });
                                    });
                                    $('.has-detailsGeneralStudentCollegeAg').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/descriptionHoverClientGeneralStudentCollegeAg/' +
                                                spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                var len = 0;
                                                $('#userTableGeneralStudentCollegeAg tbody')
                                                    .empty(); // Empty <tbody>
                                                if (response['dataStudentCollegeAg'] != null) {
                                                    len = response['dataStudentCollegeAg'].length;
                                                }
                                                if (len > 0) {
                                                    for (var i = 0; i < len; i++) {
                                                        var username = response[
                                                                'dataStudentCollegeAg'][i]
                                                            .description;
                                                        var name = response['dataStudentCollegeAg'][
                                                                i
                                                            ]
                                                            .Amount;
                                                        var email = response['dataStudentCollegeAg']
                                                            [
                                                                i
                                                            ].GST;

                                                        var tr_str = "<tr>" +
                                                            "<td align='center'>" + username +
                                                            "</td>" +
                                                            "<td align='center'>" + name + "</td>" +
                                                            "<td align='center'>" + email +
                                                            "</td>" +
                                                            "</tr>";

                                                        $("#userTableGeneralStudentCollegeAg tbody")
                                                            .append(
                                                                tr_str);
                                                    }
                                                } else {
                                                    var tr_str = "<tr>" +
                                                        "<td align='center' colspan='4'>No record found.</td>" +
                                                        "</tr>";

                                                    $("#userTableGeneralStudentCollegeAg tbody")
                                                        .append(
                                                            tr_str);
                                                }

                                            }
                                        })
                                    });

                                }
                            });
                        });
                    </script>
                    <div class="table-responsive">
                        <table id="customDatatableInvoiceStudentCollegeAg"
                            class="table table-striped table-nowrap custom-table mb-0 customDatatableInvoiceStudentCollegeAg">
                            <thead>
                                <th></th>
                                <th>Invoice ID</th>
                                <th>Application Details</th>
                                <th>Invoice Date</th>
                                <th>Commission</th>
                                <th>Agent Commission</th>
                                <th>Total GST</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Outstanding Amount</th>
                                <th></th>
                            </thead>
                            <tbody>
                                @foreach ($invoiceGeneralStudentCollegeAg as $row)
                                    <tr>
                                        <td></td>
                                        <td> <span id="GeneralIdStudentCollegeAg">{{ $row['invoiceId'] }}
                                            </span> </td>
                                        <td>{{ $row['applications'] }}</td>
                                        <td>{{ $row['invoiceDate'] }}</td>
                                        <td>{{ $row['tution'] }} </td>
                                        <td>{{ $row['commissionAmount'] }} </td>
                                        <td>{{ $row['commissionGST'] }} </td>
                                        <td>{{ $row['dueDate'] }} </td>
                                        <td id="statOutPaymentStudentCollegeAg">{{ $row['status'] }}</td>
                                        <td class="outstandingAmountChangeInvoiceStudentCollegeAg">
                                            {{ $row['outstandingAmount'] }} &nbsp; <button type="button"
                                                class="btn btn-success btn-sm addPaymentsGeneralButtonStudentCollegeAg"
                                                id="addPaymentsGeneralButtonStudentCollegeAg" data-bs-toggle="modal"
                                                data-bs-target="#addPaymentsGeneralStudentCollegeAg">
                                                <iconify-icon icon="el:edit"></iconify-icon>
                                                &nbsp;Add Payment
                                            </button></td>
                                        <td class="text-center">
                                            <div class="dropdown dropdown-action">
                                                <a href="" class="action-icon dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class='bx bx-dots-vertical-rounded'></i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <button type="button" value="{{ $row['id'] }}"
                                                        class="dropdown-item edit-branch viewClientPaymentClassAgn"
                                                        id="" data-bs-toggle="modal"
                                                        onclick="viewClientPaymentAgn()"
                                                        data-bs-target="#edit_contactsGeneral">View
                                                        Payments</button>
                                                    {{-- <a href="" target="_blank"
                                                        class="dropdown-item printInvGeneralAgn"
                                                        id="printInvGeneralAgn{{ $row['invoiceId'] }}">
                                                        Print Invoice
                                                    </a> --}}
                                                    {{-- <a href="" target="_blank" class="dropdown-item downloadInvGeneral"  id="downloadInvGeneral{{ $row['invoiceId'] }}">
                                                                Download Invoice(PDF)
                                                            </a> --}}

                                                    <!--<button type="button" value="{{ $row['id'] }}"-->
                                                    <!--    class="dropdown-item deleteuserGeneralAgn"-->
                                                    <!--    data-bs-toggle="modal"-->
                                                    <!--    data-bs-target="#deletemodalGeneralAgn">Mail-->
                                                    <!--    Invoice</button> -->
                                                    <button type="button" value="{{ $row['id'] }}"
                                                        class="dropdown-item editClientInvCollegeAg"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deletemodalGeneralAgn">Edit
                                                        Invoice</button>
                                                    <button type="button" value="{{ $row['id'] }}"
                                                        class="dropdown-item deletemodalGenStVisaCollAg"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deletemodalGeneralAgn">Delete
                                                        Invoice</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>


                <style>
                    .has-detailsGeneralStudentCollegeAg {
                        position: relative;
                    }

                    .detailsGeneralStudentCollegeAg {
                        position: absolute;
                        top: 0;
                        transform: translateY(25%) scale(1);
                        transition: transform 0.1s ease-in;
                        transform-origin: left;
                        display: inline;
                        background: white;
                        z-index: 20;
                        min-width: 100%;
                        padding: 1rem;
                        border: 1px solid black;
                    }
                </style>
                <script>
                    $(document).ready(function() {
                        $('.hidemeAg').hide();
                        $('.customDatatablePaymentStudentCollegeAg').DataTable({
                            dom: 'B<"clear">lfrtip',
                            buttons: [
                                'copy',
                                'csv',
                                'excel',
                                'pdf',
                                'spacer',
                            ],
                            columnDefs: [{
                                orderable: false,
                                className: 'select-checkbox',
                                targets: 0
                            }],
                            select: {
                                style: 'multi',
                                selector: 'td:first-child'
                            },
                            'order': [
                                [1, 'dsc']
                            ],
                            "fnDrawCallback": function(oSettings) {
                                $('.assignInvoiceToPaymentStudentCollegeAg').click(function() {
                                    var paymentId = $(this).closest("tr").find('td:eq(1)').text();
                                    var paymAmt = $(this).closest("tr").find('td:eq(3)').text();
                                    $.ajax({
                                        type: 'GET',
                                        url: '/assignInvoiceGeneralPaymentStudentCollegeAg/' +
                                            {{ $clientId }},
                                        dataType: 'json',
                                        success: function(response) {
                                            $('#idPaymentStudentCollegeAg').val(paymentId);
                                            $('#payAmtGenColAg').val(paymAmt);
                                            var len = 0;
                                            if (response['statusdataStudentCollegeAg'] !=
                                                null) {
                                                len = response['statusdataStudentCollegeAg']
                                                    .length;
                                            }
                                            if (len > 0) {
                                                for (var i = 0; i < len; i++) {
                                                    var inv_id = response[
                                                        'statusdataStudentCollegeAg'][
                                                        i
                                                    ].invoiceId;
                                                    var inv_amount = response[
                                                            'statusdataStudentCollegeAg'][i]
                                                        .outstandingAmount;
                                                    $("#invoiceIdPaymentStatusStudentCollegeAg")
                                                        .append(
                                                            '<option value=' +
                                                            inv_id +
                                                            '> Id = ' +
                                                            inv_id + " Amount = " + inv_amount +
                                                            '</option>');
                                                }
                                            }
                                        }
                                    });
                                });



                            }
                        });
                    });
                </script>

                <script>
                    $(document).ready(function() {
                        assignPaymentsStudentCollegeAg();
                    });

                    function assignPaymentsStudentCollegeAg() {
                        $('#customDatatablePaymentStudentCollegeAg tbody tr').each(function(i, element) {
                            var html = $(this).closest("tr").find('td:eq(6)').text();
                            if (html.trim() == 'Uninvoiced') {

                                $(this).closest("tr").find('.assignInvoicePaymentButtonStudentCollegeAg').show();
                            } else {
                                $(this).closest("tr").find('.assignInvoicePaymentButtonStudentCollegeAg').hide();
                            }
                        });
                    }
                </script>
                <script>
                    $(document).ready(function() {
                        $('#changeStatusFormPaymentStudentCollegeAg').click(function() {
                            var str = $("#invoiceIdPaymentStatusStudentCollegeAg option:selected").text();
                            var arr = str.split(' ');
                            $('#invoiceIdForStatusInputStudentCollegeAg').val(arr[3]);
                            $('#outStandingForStatusInputStudentCollegeAg').val(arr[6]);
                        });
                        $('#invoiceIdPaymentStatusStudentCollegeAg').on('change', function() {
                            // $("#invoiceIdPaymentStatus").select(function() {
                            var str = $("#invoiceIdPaymentStatusStudentCollegeAg option:selected").text();
                            var arr = str.split(' ');
                            $('#invoiceIdForStatusInputStudentCollegeAg').val(arr[3]);
                            $('#outStandingForStatusInputStudentCollegeAg').val(arr[6]);
                            // });
                        });
                    });
                </script>
                <script>
                    // For Add Contact Validation Ends Here

                    $(document).ready(function() {
                        //for fetching client data using ajax

                        $(document).on("keyup", '.paymentFeeGeneralStudentCollegeAg', function() {
                            var out_amount = 0;
                            var paying_amount = 0;
                            var total_amount = 0;
                            out_amount = parseFloat($('#outstandingAmountForUpdateStudentCollegeAg').val());
                            paying_amount = parseFloat($('#paymentAmountGeneralStudentCollegeAg').val());
                            if ($('#paymentAmountGeneralStudentCollegeAg').val != '' || $(
                                    '#paymentAmountGeneralStudentCollegeAg').val !=
                                null) {

                                total_amount = parseFloat(out_amount - paying_amount);
                            } else {
                                total_amount = out_amount;
                            }
                            $('#remainingAmountStudentCollegeAg').val(total_amount.toFixed(2));
                        });


                    });
                    $(document).ready(function() {


                    });
                    //for reopen leads
                </script>
                <!--<div class="col-md-4 status-change-bottom-bar">-->
                <!--    <div class="input-group mb-3">-->
                <!--        <div class="input-group-append">-->
                <!--            <div class="input-group-append">-->
                <!--                <button class="btn btn-secondary form-control"></iconify-icon>-->
                <!--                    Convert To-->
                <!--                </button>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--        <select class="custom-select form-control" id="inputGroupSelect02Ag">-->
                <!--            <option selected>Active</option>-->
                <!--            <option value="1">Void</option>-->
                <!--        </select>-->
                <!--        <div class="input-group-append">-->
                <!--            <div class="input-group-append">-->
                <!--                <button class="btn btn- btn-success btn-outline-success form-control"-->
                <!--                    style="color: antiquewhite" type="button">Apply-->
                <!--                </button>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card mb-0">
            <div class="card">
                <div class="card-body">

                    <h5 class="card-title position-relative"> Recent Payments<br> <span
                            class="position-absolute top-0 end-0 "> <button
                                class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                id="add-Courses" data-bs-toggle="modal"
                                data-bs-target="#addPaymentsGeneralStudentCollegeAgPayOnly">Add
                                Payment</button></span>
                    </h5>

                    <div class="table-responsive">
                        <table id="customDatatablePaymentStudentCollegeAg"
                            class="table table-striped table-nowrap custom-table mb-0 customDatatablePaymentStudentCollegeAg">

                            <thead>
                                <th></th>
                                <th>Payment ID</th>
                                <th>Payment Date</th>
                                <th>Amount</th>
                                <th>Payment Method</th>
                                <th>Payment Type</th>
                                <th>Invoice Id</th>
                                <th></th>
                                <th>Description</th>
                                <th></th>
                            </thead>
                            <tbody>
                                @foreach ($paymentClientStudentCollegeAg as $row)
                                    <tr>
                                        <td></td>
                                        <td> {{ $row['id'] }} </td>
                                        <td>{{ $row['paymentDate'] }}</td>
                                        <td>{{ $row['paymentAmount'] }} </td>
                                        <td>{{ $row['paymentMethod'] }} </td>
                                        <td>{{ $row['paymentType'] }} </td>
                                        <td>{{ $row['invoiceId'] }} </td>
                                        <td class="assignInvoiceToPaymentStudentCollegeAg">
                                            <button type="button"
                                                class="btn btn-success btn-sm assignInvoicePaymentButtonStudentCollegeAg"
                                                id="assignInvoicePaymentButtonStudentCollegeAg" data-bs-toggle="modal"
                                                data-bs-target="#stageChangeGeneralPaymentStudentCollegeAg">
                                                <iconify-icon icon="el:edit"></iconify-icon>
                                                &nbsp;Assign Invoice
                                            </button>
                                        </td>
                                        <td>{{ $row['paymentDescription'] }} </td>
                                        <td class="text-center">
                                            <div class="dropdown dropdown-action">
                                                <a href="" class="action-icon dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class='bx bx-dots-vertical-rounded'></i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a href="" target="_blank"
                                                        class="dropdown-item printPayGenStColAg"
                                                        id="printPayGenStColAg{{ $row['id'] }}">
                                                        View Receipt
                                                    </a>
                                                    <!--<button type="button" value="{{ $row['id'] }}"-->
                                                    <!--    class="dropdown-item " data-bs-toggle="modal"-->
                                                    <!--    data-bs-target="#">Mail-->
                                                    <!--    Receipt</button>-->
                                                    <button type="button"
                                                        class="dropdown-item edit-branch editPayGenStColAg"
                                                        id="add-editPayGen" data-bs-toggle="modal"
                                                        data-bs-target="#editPayGenStColAg">
                                                        Edit
                                                    </button>
                                                    <button type="button" value="{{ $row['id'] }}"
                                                        class="dropdown-item deletePayGenStColAg"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deletePayGenStColAg">Delete
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <!--<div class="col-md-4 status-change-bottom-bar">-->
                <!--    <div class="input-group mb-3">-->
                <!--        <div class="input-group-append">-->
                <!--            <div class="input-group-append">-->
                <!--                <button class="btn btn-secondary form-control"></iconify-icon>-->
                <!--                    Convert To-->
                <!--                </button>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--        <select class="custom-select form-control" id="inputGroupSelect02">-->
                <!--            <option selected>Active</option>-->
                <!--            <option value="1">Void</option>-->
                <!--        </select>-->
                <!--        <div class="input-group-append">-->
                <!--            <div class="input-group-append">-->
                <!--                <button class="btn btn- btn-success btn-outline-success form-control"-->
                <!--                    style="color: antiquewhite" type="button">Apply-->
                <!--                </button>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card mb-0">
            <div class="card">
                <div class="card-body">

                    <h5 class="card-title position-relative">Future Invoices <br> <span
                            class="position-absolute top-0 end-0 "> </span></h5>
                    <script>
                        // For Add Contact Validation Ends Here

                        $(document).ready(function() {
                            //for fetching client data using ajax

                            $(document).on("keyup", '.paymentFeeGeneralStudentFutureCollegeAg', function() {
                                var out_amount = 0;
                                var paying_amount = 0;
                                var total_amount = 0;
                                out_amount = parseFloat($('#outstandingAmountForUpdateStudentFutureCollegeAg').val());
                                paying_amount = parseFloat($('#paymentAmountGeneralStudentFutureCollegeAg').val());
                                if ($('#paymentAmountGeneralStudentFutureCollegeAg').val != '' || $(
                                        '#paymentAmountGeneralStudentFutureCollegeAg').val !=
                                    null) {

                                    total_amount = parseFloat(out_amount - paying_amount);
                                } else {
                                    total_amount = out_amount;
                                }
                                $('#remainingAmountStudentFutureCollegeAg').val(total_amount.toFixed(2));
                            });
                        });
                    </script>

                    <script>
                        $(document).ready(function() {
                            calculatStudentFutureCollegeAg();
                        });

                        function calculatStudentFutureCollegeAg() {
                            $('#customDatatableInvoiceStudentFutureCollegeAg tbody tr').each(function(i, element) {
                                var html = $(this).closest("tr").find('td:eq(8)').text();
                                if (html.trim() == 'Paid') {

                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudentFutureCollegeAg').hide();
                                }
                                if (html.trim() == 'Outstanding') {
                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudentFutureCollegeAg').show();
                                }
                            });
                        }
                    </script>
                    <style>
                        .has-detailsGeneralStudentFutureCollegeAg {
                            position: relative;
                        }

                        .detailsGeneralStudentFutureCollegeAg {
                            position: absolute;
                            top: 0;
                            transform: translateY(25%) scale(1);
                            transition: transform 0.1s ease-in;
                            transform-origin: left;
                            display: inline;
                            background: white;
                            z-index: 20;
                            min-width: 100%;
                            padding: 1rem;
                            border: 1px solid black;
                        }
                    </style>
                    <script>
                        $(document).ready(function() {
                            //for fetching client data using ajax
                            $('.detailsGeneralStudentFutureCollegeAg').hide();
                            $('.has-detailsGeneralStudentFutureCollegeAg').hover(function() {
                                $('.detailsGeneralStudentFutureCollegeAg').hide();
                            });


                            $(".has-detailsGeneralStudentFutureCollegeAg").click(function() {
                                if ($(this).find("> .detailsGeneralStudentFutureCollegeAg").css('display') == 'none') {
                                    $(this).find("> .detailsGeneralStudentFutureCollegeAg").show();
                                } else {
                                    $(this).find("> .detailsGeneralStudentFutureCollegeAg").hide();
                                }
                            });
                        });
                        //for reopen leads
                    </script>
                    <script>
                        $(document).ready(function() {
                            $('.hideme').hide();
                            $('.customDatatableInvoiceStudentFutureCollegeAg').DataTable({
                                dom: 'B<"clear">lfrtip',
                                buttons: [
                                    'copy',
                                    'csv',
                                    'excel',
                                    'pdf',
                                    'spacer',
                                ],
                                columnDefs: [{
                                    orderable: false,
                                    className: 'select-checkbox',
                                    targets: 0
                                }],
                                select: {
                                    style: 'multi',
                                    selector: 'td:first-child'
                                },
                                'order': [
                                    [1, 'dsc']
                                ],
                                "fnDrawCallback": function(oSettings) {
                                    $('.outstandingAmountChangeInvoiceStudentFutureCollegeAg').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/outstandingAmountChangeInvoiceStudentFutureCollegeAg/' +
                                                spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                $('#invoiceIdForPaymentStudentFutureCollegeAg').val(
                                                    response
                                                    .outstandingAmountChangeStudentFutureCollegeAg
                                                    .invoiceId);
                                                $('#outstandingAmountForUpdateStudentFutureCollegeAg')
                                                    .val(response
                                                        .outstandingAmountChangeStudentFutureCollegeAg
                                                        .outstandingAmount);
                                                $('#paymentAmountGeneralStudentFutureCollegeAg')
                                                    .val(
                                                        response
                                                        .outstandingAmountChangeStudentFutureCollegeAg
                                                        .outstandingAmount);
                                                $('#remainingAmountStudentFutureCollegeAg').val(
                                                    '0.00');
                                            }
                                        });
                                    });
                                    $('.has-detailsGeneralStudentFutureCollegeAg').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/descriptionHoverClientGeneralStudentFutureCollegeAg/' +
                                                spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                var len = 0;
                                                $('#userTableGeneralStudentFutureCollegeAg tbody')
                                                    .empty(); // Empty <tbody>
                                                if (response['dataStudentFutureCollegeAg'] !=
                                                    null) {
                                                    len = response['dataStudentFutureCollegeAg']
                                                        .length;
                                                }
                                                if (len > 0) {
                                                    for (var i = 0; i < len; i++) {
                                                        var username = response[
                                                                'dataStudentFutureCollegeAg'][i]
                                                            .description;
                                                        var name = response[
                                                                'dataStudentFutureCollegeAg'][i]
                                                            .Amount;
                                                        var email = response[
                                                            'dataStudentFutureCollegeAg'][i].GST;

                                                        var tr_str = "<tr>" +
                                                            "<td align='center'>" + username +
                                                            "</td>" +
                                                            "<td align='center'>" + name + "</td>" +
                                                            "<td align='center'>" + email +
                                                            "</td>" +
                                                            "</tr>";

                                                        $("#userTableGeneralStudentFutureCollegeAg tbody")
                                                            .append(
                                                                tr_str);
                                                    }
                                                } else {
                                                    var tr_str = "<tr>" +
                                                        "<td align='center' colspan='4'>No record found.</td>" +
                                                        "</tr>";

                                                    $("#userTableGeneralStudentFutureCollegeAg tbody")
                                                        .append(
                                                            tr_str);
                                                }

                                            }
                                        })
                                    });

                                }
                            });
                        });
                    </script>
                    <div class="table-responsive">
                        <table id="customDatatableInvoiceStudentFutureCollegeAg"
                            class="table table-striped table-nowrap custom-table mb-0 customDatatableInvoiceStudentFutureCollegeAg">
                            <thead>
                                <th></th>
                                <th>Invoice ID</th>
                                <th>Application Details</th>
                                <th>Invoice Date</th>
                                <th>Commission</th>
                                <th>Agent Commission</th>
                                <th>Total GST</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Outstanding Amount</th>
                                <th></th>
                            </thead>
                            <tbody>
                                @foreach ($invoiceClientFutureCollegeAg as $row)
                                    <tr>
                                        <td></td>
                                        <td> <span id="GeneralIdStudentFutureCollegeAg">{{ $row['invoiceId'] }}
                                            </span> </td>
                                        <td>{{ $row['applications'] }}</td>
                                        <td>{{ $row['invoiceDate'] }}</td>
                                        <td>{{ $row['tution'] }} </td>
                                        <td>{{ $row['commissionAmount'] }} </td>
                                        <td>{{ $row['commissionGST'] }} </td>
                                        <td>{{ $row['dueDate'] }} </td>
                                        <td id="statOutPaymentStudentFutureCollegeAg">{{ $row['status'] }}</td>
                                        <td class="outstandingAmountChangeInvoiceStudentFutureCollegeAg">
                                            {{ $row['outstandingAmount'] }} &nbsp; <button type="button"
                                                class="btn btn-success btn-sm addPaymentsGeneralButtonStudentFutureCollegeAg"
                                                id="addPaymentsGeneralButtonStudentFutureCollegeAg"
                                                data-bs-toggle="modal"
                                                data-bs-target="#addPaymentsGeneralStudentFutureCollegeAg">
                                                <iconify-icon icon="el:edit"></iconify-icon>
                                                &nbsp;Add Payment
                                            </button></td>
                                        <td class="text-center">
                                            <div class="dropdown dropdown-action">
                                                <a href="" class="action-icon dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class='bx bx-dots-vertical-rounded'></i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <button type="button" value="{{ $row['id'] }}"
                                                        class="dropdown-item edit-branch viewClientPaymentClassAgn"
                                                        id="" data-bs-toggle="modal"
                                                        onclick="viewClientPaymentAgn()"
                                                        data-bs-target="#edit_contactsGeneral">View
                                                        Payments</button>
                                                    <!--{{-- <a href="" target="_blank"-->
                                                    <!--        class="dropdown-item printInvGeneralAgn"-->
                                                    <!--        id="printInvGeneralAgn{{ $row['invoiceId'] }}">-->
                                                    <!--        Print Invoice-->
                                                    <!--    </a> --}}-->
                                                    <!--{{-- <a href="" target="_blank" class="dropdown-item downloadInvGeneral"  id="downloadInvGeneral{{ $row['invoiceId'] }}">-->
                                                    <!--                Download Invoice(PDF)-->
                                                    <!--            </a> --}}-->

                                                    <!--{{-- <button type="button" value="{{ $row['id'] }}"-->
                                                    <!--        class="dropdown-item deleteuserGeneralAgn"-->
                                                    <!--        data-bs-toggle="modal"-->
                                                    <!--        data-bs-target="#deletemodalGeneralAgn">Mail-->
                                                    <!--        Invoice</button> --}}-->
                                                    <button type="button" value="{{ $row['id'] }}"
                                                        class="dropdown-item editClientInvCollegeAg"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deletemodalGeneralAgn">Edit
                                                        Invoice</button>
                                                    <button type="button" value="{{ $row['id'] }}"
                                                        class="dropdown-item deletemodalGenStVisaCollAg"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deletemodalGeneralAgn">Delete
                                                        Invoice</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <!--<div class="col-md-4 status-change-bottom-bar">-->
                <!--    <div class="input-group mb-3">-->
                <!--        <div class="input-group-append">-->
                <!--            <div class="input-group-append">-->
                <!--                <button class="btn btn-secondary form-control"></iconify-icon>-->
                <!--                    Convert To-->
                <!--                </button>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--        <select class="custom-select form-control" id="inputGroupSelect02">-->
                <!--            <option selected>Active</option>-->
                <!--            <option value="1">Void</option>-->
                <!--        </select>-->
                <!--        <div class="input-group-append">-->
                <!--            <div class="input-group-append">-->
                <!--                <button class="btn btn- btn-success btn-outline-success form-control"-->
                <!--                    style="color: antiquewhite" type="button">Apply-->
                <!--                </button>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->
            </div>
        </div>
    </div>
</div>
<div class="modal right fade" id="addPaymentsGeneralStudentCollegeAg" tabindex="-1" role="dialog"
    aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center">Add Payment</h4>
                <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <form method="POST"
                            action="/clientViewPaymentAddGeneralStudentCollegeAg/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label class="col-form-label"> Applications <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group mb-3">
                                        <select class="custom-select form-control" id="inputGroupSelect02"
                                            name="paymentApplication" required>
                                            <!--<option value="No Application">No Application</option>-->
                                        @foreach($aap as $aapsubagent)
                                            <option value="{{$aapsubagent->id}}">{{$aapsubagent->name}}, {{$aapsubagent->course}}, {{"AP".sprintf('%04d',$aapsubagent->id)}}</option>
                                        @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="col-form-label"> Payment Date <span class="text-danger">*</span>
                                    </label>
                                    <input class="form-control" type="date"
                                        name="paymentDateGeneralStudentCollegeAg" value="<?php echo date('Y-m-d'); ?>"
                                        required>
                                </div>
                            </div>
                            <!--  Bootstrap table-->
                            <div class="row">
                                <div class="col-md-12">
                                    <table style="width: 100%"
                                        id="insertAndDeleteTablePaymentGeneralStudentCollegeAg">
                                        <div class="form-group row">
                                            <input type="hidden" name="invoiceIdForPaymentStudentCollegeAg"
                                                id="invoiceIdForPaymentStudentCollegeAg" value="Uninvoiced">
                                            <input type="hidden" name="outstandingAmountForUpdateStudentCollegeAg"
                                                id="outstandingAmountForUpdateStudentCollegeAg" value="Nothing">
                                            <input type="hidden" name="remainingAmountStudentCollegeAg"
                                                id="remainingAmountStudentCollegeAg">
                                            <tr>
                                                <td style="width: 25%">
                                                    <div class="input-group mb-3">
                                                        <span style="font-size: 13px;">
                                                            <b>Amount</b> <span class="text-danger">*</span>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control">$</span>
                                                        </div>
                                                        <input type="text"
                                                            name='paymentAmountGeneralStudentCollegeAg'
                                                            placeholder='Enter Amount'
                                                            id="paymentAmountGeneralStudentCollegeAg"
                                                            class="form-control paymentFeeGeneralStudentCollegeAg"
                                                            step="0.00" min="0" value=""
                                                            autocomplete="off" required />
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 25%">
                                                    <div class="input-group mb-3">
                                                        <span style="font-size: 13px;"> <b>Payment
                                                                Method</b> <span class="text-danger">*</span>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control"></span>
                                                        </div>
                                                        <input type="text"
                                                            name='paymentMethodGeneralStudentCollegeAg'
                                                            placeholder='Enter Payment Method'
                                                            id="paymentMethodGeneralStudentCollegeAg"
                                                            class="form-control" required />
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 25%">
                                                    <div class="input-group mb-3">
                                                        <span style="font-size: 13px;"> <b>Payment
                                                                Type</b> <span class="text-danger">*</span>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control"></span>
                                                        </div>

                                                        <select class="form-control"
                                                            name="paymentTypeGeneralStudentCollegeAg"
                                                            id="paymentTypeGeneralStudentCollegeAg" required>
                                                            <option value="">Select Payment
                                                                Type</option>
                                                            <option value="Sub Agent to Company">
                                                                Sub Agent to Company
                                                            </option>
                                                            <option value="Company to Sub Agent">
                                                                Company to Sub Agent
                                                            </option>
                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 25%">
                                                    <div class="input-group mb-3">
                                                        <span style="font-size: 13px;">
                                                            <b>Description</b> <span class="text-danger">*</span>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <textarea rows="5" name="paymentDescriptionGeneralStudentCollegeAg" class="form-control" style="resize: none;"
                                                            placeholder="Description" id="descriptionGeneralStudentCollegeAg" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="generalSavePaymentStudentCollegeAg"
                                    class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                <button type="button" class="btn btn-secondary btn-rounded" aria-label="close"
                                    data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal right fade" id="addPaymentsGeneralStudentCollegeAgPayOnly" tabindex="-1" role="dialog"
    aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center">Add Payment</h4>
                <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <form method="POST"
                            action="/clientViewPaymentAddGeneralStudentCollegeAgPayOnly/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label class="col-form-label"> Applications <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group mb-3">
                                        <select class="custom-select form-control" id="inputGroupSelect02"
                                            name="paymentApplicationAgPo" required>
                                            @foreach($aapss as $aap)
                                            <option value="{{$aap->id}}">{{$aap->name}}, {{$aap->course}}, {{"AP".sprintf('%04d',$aap->id)}}</option>
                                        @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="col-form-label"> Payment Date <span class="text-danger">*</span>
                                    </label>
                                    <input class="form-control" type="date"
                                        id="paymentDateGeneralStudentCollegeAgPO"
                                        name="paymentDateGeneralStudentCollegeAgPO" value="<?php echo date('Y-m-d'); ?>"
                                        required>
                                </div>
                            </div>
                            <!--  Bootstrap table-->
                            <div class="row">
                                <div class="col-md-12">
                                    <table style="width: 100%"
                                        id="insertAndDeleteTablePaymentGeneralStudentCollegeAg">
                                        <div class="form-group row">
                                            <input type="hidden" name="iddPOStColAg" id="iddPOStColAg"
                                                value="Uninvoiced">
                                            <input type="hidden" name="paymentInvoiceIdPOStColAg"
                                                id="paymentInvoiceIdPOStColAg" value="Uninvoiced">
                                            <input type="hidden" name="invoiceIdForPaymentStudentCollegeAgPO"
                                                id="invoiceIdForPaymentStudentCollegeAgPO" value="Uninvoiced">
                                            <input type="hidden" name="outstandingAmountForUpdateStudentCollegeAgPO"
                                                id="outstandingAmountForUpdateStudentCollegeAgPO" value="Nothing">
                                            <input type="hidden" name="remainingAmountStudentCollegeAgPO"
                                                id="remainingAmountStudentCollegeAgPO">
                                            <tr>
                                                <td style="width: 25%">
                                                    <div class="input-group mb-3">
                                                        <span style="font-size: 13px;">
                                                            <b>Amount</b> <span class="text-danger">*</span>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control">$</span>
                                                        </div>
                                                        <input type="text"
                                                            name='paymentAmountGeneralStudentCollegeAgPO'
                                                            placeholder='Enter Amount'
                                                            id="paymentAmountGeneralStudentCollegeAgPO"
                                                            class="form-control paymentFeeGeneralStudentCollegeAgPO"
                                                            step="0.00" min="0" value=""
                                                            autocomplete="off" required />
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 25%">
                                                    <div class="input-group mb-3">
                                                        <span style="font-size: 13px;"> <b>Payment
                                                                Method</b> <span class="text-danger">*</span>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control"></span>
                                                        </div>
                                                        <input type="text"
                                                            name='paymentMethodGeneralStudentCollegeAgPO'
                                                            placeholder='Enter Payment Method'
                                                            id="paymentMethodGeneralStudentCollegeAgPO"
                                                            class="form-control" required />
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 25%">
                                                    <div class="input-group mb-3">
                                                        <span style="font-size: 13px;"> <b>Payment
                                                                Type</b> <span class="text-danger">*</span>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control"></span>
                                                        </div>

                                                        <select class="form-control"
                                                            name="paymentTypeGeneralStudentCollegeAgPO"
                                                            id="paymentTypeGeneralStudentCollegeAgPO" required>
                                                            <option value="">Select Payment
                                                                Type</option>
                                                            <option value="Sub Agent to Company">
                                                                Sub Agent to Company
                                                            </option>
                                                            <option value="Company to Sub Agent">
                                                                Company to Sub Agent
                                                            </option>
                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 25%">
                                                    <div class="input-group mb-3">
                                                        <span style="font-size: 13px;">
                                                            <b>Description</b> <span class="text-danger">*</span>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <textarea rows="5" name="paymentDescriptionGeneralStudentCollegeAgPO" class="form-control"
                                                            style="resize: none;" placeholder="Description" id="descriptionGeneralStudentCollegeAgPO" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="generalSavePaymentStudentCollegeAg"
                                    class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                <button type="button" class="btn btn-secondary btn-rounded" aria-label="close"
                                    data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal" id="stageChangeGeneralPaymentStudentCollegeAg" data-backdrop="static" tabindex="-1"
    role="dialog" aria-labelledby="exampleModalLabelAg" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <form action="/changeStatusForPaymentStudentCollegeAg/{{ $clientId }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <h4>Assign Invoice and Pay</h4>
                            <div class="form-group row">
                                <div class="alert alert-warning" role="alert">
                                    Create Invoice First if Empty!
                                </div>
                                <div class="col-sm-12">
                                    <label class="col-form-label">Invoice</label>
                                    <input type="hidden" name="idPaymentStudentCollegeAg"
                                        id="idPaymentStudentCollegeAg">
                                    <input type="hidden" name="invoiceIdForStatusInputStudentCollegeAg"
                                        id="invoiceIdForStatusInputStudentCollegeAg">
                                    <input type="hidden" name="outStandingForStatusInputStudentCollegeAg"
                                        id="outStandingForStatusInputStudentCollegeAg">
                                    <input type="hidden" name="payAmtGenColAg" id="payAmtGenColAg"> <select
                                        class="form-control" id="invoiceIdPaymentStatusStudentCollegeAg"
                                        name="invoiceIdPaymentStatusStudentCollegeAg">
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="changeStatusFormPaymentStudentCollegeAg"
                                    class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Assign
                                    Invoice</button>&nbsp;&nbsp;
                                <button type="button" class="btn btn-secondary btn-rounded" aria-label="close"
                                    data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- Create Invoice Here --}}
<div class="modal right fade" id="addInvoicesGeneralStudentCollegeAg" tabindex="-1" role="dialog"
    aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center">Add SubAgent Invoice</h4>
                <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <form method="POST"
                            action="/clientViewAccountAddGenralStudentCollegeAg/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="form-group row">
                                <input type="hidden" name="invoiceGeneralHiddenStVisaCollAg"
                                    id="invoiceGeneralHiddenStVisaCollAg">
                                <div class="col-sm-6">
                                    <label class="col-form-label"> Applications <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group mb-3">
                                        <select class="custom-select form-control" id="inputGroupSelect02"
                                            name="invoiceApplicationAg" required>
                                              <!--<option value="No Application">No Application</option>-->
                                        @foreach($aapss as $aap)
                                            <option value="{{$aap->id}}">{{$aap->name}}, {{$aap->course}}, {{"AP".sprintf('%04d',$aap->id)}}</option>
                                        @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="col-form-label"> Invoice Date <span class="text-danger">*</span>
                                    </label>
                                    <input class="form-control" type="date" name="dateCollegeAg"
                                        value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                            <div class="p-3 mb-2 bg-light text-dark clearfix" style="margin: -10px; padding: -20px">
                                <span>
                                    Commission
                                </span>
                            </div>
                            <div class="form-group row" id="commissionWrapperAg">
                                <table>
                                    <th style="width:15%"></th>
                                    <th style="width:35%"></th>
                                    <th style="width:20%"></th>
                                    <th style="width:30%"></th>
                                    <tr>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Your Commission</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder="Commission"
                                                    id="tutionFeeAg" name="tutionFeeAg"
                                                    onKeyUp="numberOnlyDecimalAg('tutionFeeAg')">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Description</b></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <input class="form-control" type="text" placeholder="Description"
                                                    name="descriptionAg" id="descriptionAg">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Agent Commission % Share </b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <input class="form-control" type="text"
                                                    placeholder="Commission Percent " name="commissionAg"
                                                    id="commissionAg" onKeyUp="numberOnlyDecimalAg('commissionAg')">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">%</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Agent Commission Amount</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder="0.00"
                                                    name="commissionAmountAg" id="commissionAmountAg" readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text form-control">GST &nbsp;
                                                        <label class="container-checkbox">
                                                            <input type="hidden" name="gstGeneralStudentCollegeAg[]"
                                                                class="gst1GeneralStudentCollegeAg form-control"
                                                                value="off">
                                                            <input type="checkbox"
                                                                name='gst1GeneralStudentCollegeAg[]'
                                                                class="gstGeneralStudentCollegeAg" id="checkboxCommAg"
                                                                onchange="numberOnlyDecimalAg('checkboxCommAg')" />
                                                            <span class="checkmark"></span>
                                                        </label>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Agent Commission GST</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder="0.00"
                                                    name="commissionGSTAg" id="commissionGSTAg" readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text form-control">GST &nbsp;
                                                        <label class="container-checkbox">
                                                            <input type="hidden"
                                                                name="gstGeneralStudentCollegecommissionGSTAg[]"
                                                                class="gst1GeneralStudentCollegecommissionGSTAg form-control"
                                                                value="off">
                                                            <input type="checkbox"
                                                                name='gst1GeneralStudentCollegecommissionGSTAg[]'
                                                                class="gstGeneralStudentCollegecommissionGSTAg"
                                                                id="checkboxGSTAg"
                                                                onchange="numberOnlyDecimalAg('checkboxGSTAg')" />
                                                            <span class="checkmark"></span>
                                                        </label>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Due Date</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <input class="form-control" type="date" name="dueDateCollegeAg"
                                                    value="<?php echo date('Y-m-d'); ?>" required>
                                            </div>

                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit"
                                    class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Add</button>&nbsp;&nbsp;
                                <button type="button" class="btn btn-secondary btn-rounded" aria-label="close"
                                    data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    var numberOnlyDecimalForOtherCommAg = function(elementId) {
        var myTextBox = document.getElementById(elementId);
        var myDataHidden = document.getElementById("hideDataAg");
        var contents = $('#' + elementId);
        var value = myTextBox.value;
        if ((value) == "") {
            myTextBox.style.backgroundColor = '#FFCCCC';
            myTextBox.style.borderColor = 'red';
        } else {
            myTextBox.style.borderColor = '#ced4da';
            myTextBox.style.backgroundColor = 'white';
            $(contents).parent().next(".validation").remove();
        }
        var amount = document.getElementById("otherAmountAg");
        myDataHidden.value = amount.value;
        var gstAmount = document.getElementById("commissionGSTOtherAg");
        var res = parseFloat(0.00);
        if ($('#gstotherGSTAg').is(":checked")) {
            var newAmount = amount.value;
            if (newAmount != "") {
                var am = parseFloat(newAmount);
                res = parseFloat((am * 0.1).toFixed(2));
                gstAmount.value = " " + res;
            } else {
                gstAmount.value = "0.00";
            }
        } else if ($('#gstotherGSTAg').not(":checked")) {
            gstAmount.value = "0.00";
        }
    }
</script>
<script>
    $(document).ready(function() {
        var amount = document.getElementById("otherAmountAg");
        $('#otherAmountAg').focusout(function(e) {
            if ($('#gst1CommissionAg').is(":checked")) {
                var newAmountN = amount.value;
                if (newAmountN != "") {
                    var amo = parseFloat(newAmountN);
                    var ress = amo * 0.1;
                    var result = amo - ress;
                    amount.value = result;
                }
            } else if ($('#gst1CommissionAg').not(":checked")) {
                var myDataHidden = document.getElementById("hideDataAg");
                var newAmountN = amount.value;
                if (newAmountN != "") {
                    amount.value = myDataHidden.value;
                }
            }
        });
        $('#gst1CommissionAg').change(function(e) {
            var gstAmountForCheck = document.getElementById("commissionGSTOtherAg");
            if ($('#gst1Commission').is(":checked")) {
                var newAmountN = amount.value;
                if (newAmountN != "") {
                    var amo = parseFloat(newAmountN);
                    var ress = amo * 0.1;
                    var result = parseFloat((amo - ress).toFixed(2));
                    amount.value = result;
                    $("#gstotherGSTAg").prop("checked", false);
                    gstAmountForCheck.value = null;

                }
            } else if ($('#gst1CommissionAg').not(":checked")) {
                var myDataHidden = document.getElementById("hideDataAg");
                var newAmountN = amount.value;
                if (newAmountN != "") {
                    amount.value = myDataHidden.value;
                    $("#gstotherGSTAg").prop("checked", false);
                    gstAmountForCheck.value = null;
                }
            }
        });
    });
</script>
<script>
    var numberOnlyDecimalAg = function(elementId) {
        var myTextBox = document.getElementById(elementId);
        var contents = $('#' + elementId);
        var value = myTextBox.value;
        if ((value) == "") {
            myTextBox.style.backgroundColor = '#FFCCCC';
            myTextBox.style.borderColor = 'red';
        } else {
            myTextBox.style.borderColor = '#ced4da';
            myTextBox.style.backgroundColor = 'white';
            $(contents).parent().next(".validation").remove();
        }
        contents.bind("keypress", function(event) {
            if (event.charCode != 0) {
                var regex = new RegExp("^[0-9\-\. ]+$");
                var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
                if (!regex.test(key)) {
                    event.preventDefault();
                    return false;
                }
            }
        });
        if ($('#checkboxCommAg').is(":checked")) {
            var tutionFee = document.getElementById("tutionFeeAg");
            var commissionPerc = document.getElementById("commissionAg");
            var commissionAmount = document.getElementById("commissionAmountAg");
            var total = parseFloat(0.00);
            var tutionper = parseFloat(0.00);
            var tutionCom = parseFloat(0.00);

            var tutionper = commissionPerc.value;
            var tution = tutionFee.value;
            if (tutionper != "") {
                tutionper = parseFloat(commissionPerc.value);
                tution = parseFloat(tution);
                tutionCom = (tution * tutionper) / 100;
                var newCom = tutionCom * 0.1;
                var minusCom = parseFloat((tutionCom - newCom).toFixed(2));

                commissionAmount.value = " " + minusCom;
            } else {
                commissionAmount.value = " 0.00";
            }

            if (tution != "") {
                tution = parseFloat(tution);
            } else {
                tution = parseFloat(0.00);
            }
            var enrol = enrollmentFee.value;
            if (enrol != "") {
                enrol = parseFloat(enrol);
            } else {
                enrol = parseFloat(0.00);
            }
            var material = materialFee.value;
            if (material != "") {
                material = parseFloat(material);
            } else {
                material = parseFloat(0.00);
            }
            var coe = COEFee.value;
            if (coe != "") {
                coe = parseFloat(coe);
            } else {
                coe = parseFloat(0.00);
            }
            var other = otherFee.value;
            if (other != "") {
                other = parseFloat(other);
            } else {
                other = parseFloat(0.00);
            }

            total = tution + enrol + material + coe + other;
            total = parseFloat((total).toFixed(2));
            subTotal.value = " " + total;

            var commissionGST = document.getElementById("commissionGSTAg");

            var forGST = commissionAmount.value;
            if (parseFloat(forGST) > 0) {
                tutionper = parseFloat(commissionPerc.value);
                newtution = parseFloat(forGST);
                tutionCom = newtution;
                if ($('#checkboxGSTAg').is(":checked")) {
                    var amoun = parseFloat((tutionCom * 0.1).toFixed(2));
                    commissionGST.value = "" + amoun;
                } else if ($('#checkboxGSTAg').not(":checked")) {
                    commissionGST.value = "0.00";
                }
            }
        } else if ($('#checkboxCommAg').not(":checked")) {
            var tutionFee = document.getElementById("tutionFeeAg");
            var commissionPerc = document.getElementById("commissionAg");
            var commissionAmount = document.getElementById("commissionAmountAg");
            var total = parseFloat(0.00);
            var tutionper = parseFloat(0.00);
            var tutionCom = parseFloat(0.00);

            var tutionper = commissionPerc.value;
            var tution = tutionFee.value;
            if (tutionper != "") {
                tutionper = parseFloat(commissionPerc.value);
                tution = parseFloat(tution);
                tutionCom = (tution * tutionper) / 100;
                tutionCom = parseFloat((tutionCom).toFixed(2));
                commissionAmount.value = " " + tutionCom;
            } else {
                commissionAmount.value = " 0.00";
            }

            if (tution != "") {
                tution = parseFloat(tution);
            } else {
                tution = parseFloat(0.00);
            }
            var enrol = enrollmentFee.value;
            if (enrol != "") {
                enrol = parseFloat(enrol);
            } else {
                enrol = parseFloat(0.00);
            }
            var material = materialFee.value;
            if (material != "") {
                material = parseFloat(material);
            } else {
                material = parseFloat(0.00);
            }
            var coe = COEFee.value;
            if (coe != "") {
                coe = parseFloat(coe);
            } else {
                coe = parseFloat(0.00);
            }
            var other = otherFee.value;
            if (other != "") {
                other = parseFloat(other);
            } else {
                other = parseFloat(0.00);
            }

            total = tution + enrol + material + coe + other;
            total = parseFloat((total).toFixed(2));
            subTotal.value = " " + total;

            var commissionGST = document.getElementById("commissionGSTAg");

            var forGST = commissionAmount.value;
            if (parseFloat(forGST) > 0) {
                tutionper = parseFloat(commissionPerc.value);
                tution = parseFloat(tution);
                tutionCom = (tution * tutionper) / 100;
                if ($('#checkboxGSTAg').is(":checked")) {
                    var amoun = parseFloat((tutionCom * 0.1).toFixed(2));

                    commissionGST.value = "" + amoun;
                } else if ($('#checkboxGSTAg').not(":checked")) {
                    commissionGST.value = "0.00";
                }
            }

        }

    }
</script>
<div class="modal right fade" id="addPaymentsGeneralStudentFutureCollegeAg" tabindex="-1" role="dialog"
    aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center">Add Payment</h4>
                <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <form method="POST"
                            action="/clientViewPaymentAddGeneralStudentFutureCollegeAg/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label class="col-form-label"> Applications <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group mb-3">
                                        <select class="custom-select form-control" id="inputGroupSelect02"
                                            name="invoiceApplicationFutureAg" required>
                                            @foreach($aapss as $aap)
                                            <option value="{{$aap->id}}">{{$aap->name}}, {{$aap->course}}, {{"AP".sprintf('%04d',$aap->id)}}</option>
                                        @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="col-form-label"> Payment Date <span class="text-danger">*</span>
                                    </label>
                                    <input class="form-control" type="date"
                                        name="paymentDateGeneralStudentFutureCollegeAg" value="<?php echo date('Y-m-d'); ?>"
                                        required>
                                </div>
                            </div>
                            <table style="width: 100%" id="insertAndDeleteTablePaymentGeneralStudentFutureCollegeAg">
                                <div class="form-group row">
                                    <tr>
                                        <td style="width: 15%">
                                            <div class="input-group mb-3">
                                                <span style="font-size: 13px;"> <b>Payment Date</b>
                                                    <span class="text-danger">*</span> </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="date"
                                                    name="paymentDateGeneralStudentFutureCollegeAg"
                                                    value="<?php echo date('Y-m-d'); ?>" required />
                                            </div>
                                        </td>
                                    </tr>
                                </div>
                            </table>
                            <h4></h4>
                            <!--  Bootstrap table-->
                            <div class="row">
                                <div class="col-md-12">

                                    <table style="width: 100%"
                                        id="insertAndDeleteTablePaymentGeneralStudentFutureCollegeAg">
                                        <div class="form-group row">
                                            <input type="hidden" name="invoiceIdForPaymentStudentFutureCollegeAg"
                                                id="invoiceIdForPaymentStudentFutureCollegeAg" value="Uninvoiced">
                                            <input type="hidden"
                                                name="outstandingAmountForUpdateStudentFutureCollegeAg"
                                                id="outstandingAmountForUpdateStudentFutureCollegeAg" value="Nothing">
                                            <input type="hidden" name="remainingAmountStudentFutureCollegeAg"
                                                id="remainingAmountStudentFutureCollegeAg">
                                            <tr>
                                                <td style="width: 25%">
                                                    <div class="input-group mb-3">
                                                        <span style="font-size: 13px;">
                                                            <b>Amount</b> <span class="text-danger">*</span>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control">$</span>
                                                        </div>
                                                        <input type="text"
                                                            name='paymentAmountGeneralStudentFutureCollegeAg'
                                                            placeholder='Enter Amount'
                                                            id="paymentAmountGeneralStudentFutureCollegeAg"
                                                            class="form-control paymentFeeGeneralStudentFutureCollegeAg"
                                                            step="0.00" min="0" value=""
                                                            autocomplete="off" required />
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 25%">
                                                    <div class="input-group mb-3">
                                                        <span style="font-size: 13px;"> <b>Payment
                                                                Method</b> <span class="text-danger">*</span>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control"></span>
                                                        </div>
                                                        <input type="text"
                                                            name='paymentMethodGeneralStudentFutureCollegeAg'
                                                            placeholder='Enter Payment Method'
                                                            id="paymentMethodGeneralStudentFutureCollegeAg"
                                                            class="form-control" required />
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 25%">
                                                    <div class="input-group mb-3">
                                                        <span style="font-size: 13px;"> <b>Payment
                                                                Type</b> <span class="text-danger">*</span>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control"></span>
                                                        </div>

                                                        <select class="form-control"
                                                            name="paymentTypeGeneralStudentFutureCollegeAg"
                                                            id="paymentTypeGeneralStudentFutureCollegeAg" required>
                                                            <option value="">Select Payment
                                                                Type</option>
                                                            <option value="Sub Agent to Company">
                                                                Sub Agent to Company
                                                            </option>
                                                            <option value="Company to Sub Agent">
                                                                Company to Sub Agent
                                                            </option>
                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 25%">
                                                    <div class="input-group mb-3">
                                                        <span style="font-size: 13px;">
                                                            <b>Description</b> <span class="text-danger">*</span>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <textarea rows="5" name="paymentDescriptionGeneralStudentFutureCollegeAg" class="form-control"
                                                            style="resize: none;" placeholder="Description" id="descriptionGeneralStudentFutureCollegeAg" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="generalSavePaymentStudentFutureCollegeAg"
                                    class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                <button type="button" class="btn btn-secondary btn-rounded" aria-label="close"
                                    data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
