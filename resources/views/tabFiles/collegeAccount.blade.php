<div class="row">
    <div class="col-md-12">
        <div class="card mb-0">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title position-relative">Recent Invoice <br> <span
                            class="position-absolute top-0 end-0 "> <button
                                class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                id="add-GeneralCollege" data-bs-toggle="modal"
                                data-bs-target="#addInvoicesGeneralStudentCollege">Create
                                Invoice</button></span>
                    </h5>
                    <script>
                        $(document).ready(function() {
                            $('.printInvGeneralStCol').click(function() {
                                var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                var id = 'printInvGeneralStCol' + spanValue;
                                id = id.replace(/\s+/g, '');
                                spanValue = Number(spanValue);
                                var strLink = "/printInvoiceFromTableStCol/{{ $clientId }}/" + spanValue;
                                document.getElementById(id).setAttribute("href", strLink);
                            });
                        });
                    </script>
                    <script>
                        $(document).ready(function() {
                            calculatStudentCollege();
                        });

                        function calculatStudentCollege() {
                            $('#customDatatableInvoiceStudentCollege tbody tr').each(function(i, element) {
                                var html = $(this).closest("tr").find('td:eq(8)').text();
                                if (html.trim() == 'Paid') {

                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudentCollege').hide();
                                }
                                if (html.trim() == 'Outstanding') {
                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudentCollege').show();
                                }
                            });
                        }
                    </script>
                    <script>
                        $(document).ready(function() {
                            //for fetching client data using ajax
                            $('.detailsGeneralStudentCollege').hide();
                            $('.has-detailsGeneralStudentCollege').hover(function() {
                                $('.detailsGeneralStudentCollege').hide();
                            });


                            $(".has-detailsGeneralStudentCollege").click(function() {
                                if ($(this).find("> .detailsGeneralStudentCollege").css('display') == 'none') {
                                    $(this).find("> .detailsGeneralStudentCollege").show();
                                } else {
                                    $(this).find("> .detailsGeneralStudentCollege").hide();
                                }
                            });
                        });
                        //for reopen leads
                    </script>
                    <script>
                        $(document).ready(function() {
                            $('.hideme').hide();
                            calculatStudentCollege();
                            $('.customDatatableInvoiceStudentCollege').DataTable({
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
                                    $('.outstandingAmountChangeInvoiceStudentCollege').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/outstandingAmountChangeInvoiceStudentCollege/' +
                                                spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                $('#invoiceIdForPaymentStudentCollege').val(response
                                                    .outstandingAmountChangeStudentCollege
                                                    .invoiceId);
                                                $('#outstandingAmountForUpdateStudentCollege').val(
                                                    response
                                                    .outstandingAmountChangeStudentCollege
                                                    .outstandingAmount);
                                                $('#paymentAmountGeneralStudentCollege').val(
                                                    response
                                                    .outstandingAmountChangeStudentCollege
                                                    .outstandingAmount);
                                                $('#remainingAmountStudentCollege').val('0.00');
                                            }
                                        });
                                    });
                                    $('.has-detailsGeneralStudentCollege').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/descriptionHoverClientGeneralStudentCollege/' +
                                                spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                var len = 0;
                                                $('#userTableGeneralStudentCollege tbody')
                                                    .empty(); // Empty <tbody>
                                                if (response['dataStudentCollege'] != null) {
                                                    len = response['dataStudentCollege'].length;
                                                }
                                                if (len > 0) {
                                                    for (var i = 0; i < len; i++) {
                                                        var username = response[
                                                                'dataStudentCollege'][i]
                                                            .description;
                                                        var name = response['dataStudentCollege'][i]
                                                            .Amount;
                                                        var email = response['dataStudentCollege'][
                                                            i
                                                        ].GST;

                                                        var tr_str = "<tr>" +
                                                            "<td align='center'>" + username +
                                                            "</td>" +
                                                            "<td align='center'>" + name + "</td>" +
                                                            "<td align='center'>" + email +
                                                            "</td>" +
                                                            "</tr>";

                                                        $("#userTableGeneralStudentCollege tbody")
                                                            .append(
                                                                tr_str);
                                                    }
                                                } else {
                                                    var tr_str = "<tr>" +
                                                        "<td align='center' colspan='4'>No record found.</td>" +
                                                        "</tr>";

                                                    $("#userTableGeneralStudentCollege tbody")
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
                        <table id="customDatatableInvoiceStudentCollege"
                            class="table table-striped table-nowrap custom-table mb-0 customDatatableInvoiceStudentCollege">
                            <thead>
                                <th></th>
                                <th>Invoice ID</th>
                                <th>Application Details</th>
                                <th>Invoice Date</th>
                                <th>Tuition Fee</th>
                                <th>Sub Total</th>
                                <th>Total GST</th>
                                <th>Commission</th>
                                <th>Status</th>
                                <th>Outstanding Amount</th>
                                <th></th>
                            </thead>
                            <tbody>
                                @foreach ($invoiceGeneralStudentCollege as $row)
                                    <tr>
                                        <td></td>
                                        <td> <span id="GeneralIdStudentCollege">{{ $row['invoiceId'] }}
                                            </span> </td>
                                        <td>{{ $row['applications'] }}</td>
                                        <td>{{ $row['invoiceDate'] }}</td>
                                        <td>{{ $row['tution'] }} </td>
                                        <td>{{ $row['totalWithGST'] }} </td>
                                        <td>{{ $row['totalGST'] }} </td>
                                        <td>{{ $row['subTotalOther'] }} </td>
                                        <td id="statOutPaymentStudentCollege">{{ $row['status'] }}</td>
                                        <td class="outstandingAmountChangeInvoiceStudentCollege">
                                            {{ $row['outstandingAmount'] }} &nbsp; <button type="button"
                                                class="btn btn-success btn-sm addPaymentsGeneralButtonStudentCollege"
                                                id="addPaymentsGeneralButtonStudentCollege" data-bs-toggle="modal"
                                                data-bs-target="#addPaymentsGeneralStudentCollege">
                                                <iconify-icon icon="el:edit"></iconify-icon>
                                                &nbsp;Add Payment
                                            </button></td>
                                        <td class="text-center">
                                            <div class="dropdown dropdown-action">
                                                <a href="" class="action-icon dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class='bx bx-dots-vertical-rounded'></i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <button type="button"
                                                        class="dropdown-item edit-branch viewClientPaymentClassStCol"
                                                        id="" data-bs-toggle="modal"
                                                        onclick="viewClientPaymentStCol()"
                                                        data-bs-target="#edit_contactsGeneral">View
                                                        Payments</button>
                                                    <a href="" target="_blank"
                                                        class="dropdown-item printInvGeneralStCol"
                                                        id="printInvGeneralStCol{{ $row['invoiceId'] }}">
                                                        Print Invoice
                                                    </a>
                                                    <button type="button" class="dropdown-item deleteuserGeneral"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deletemodalGeneral">Download
                                                        Invoice(PDF)</button>
                                                    <!--<button type="button" class="dropdown-item deleteuserGeneral"-->
                                                    <!--    data-bs-toggle="modal" data-bs-target="#deletemodalGeneral">Mail-->
                                                    <!--    Invoice</button>-->
                                                    <button type="button" class="dropdown-item editClientInvCollege"
                                                        data-bs-toggle="modal" data-bs-target="#deletemodalGeneral">Edit
                                                        Invoice</button>
                                                    <button type="button"
                                                        class="dropdown-item deletemodalGenStVisaColl"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deletemodalGeneral">Delete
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
                    .has-detailsGeneralStudentCollege {
                        position: relative;
                    }

                    .detailsGeneralStudentCollege {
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
                        $('.hideme').hide();
                        $('.customDatatablePaymentStudentCollege').DataTable({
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
                                $('.assignInvoiceToPaymentStudentCollege').click(function() {
                                    var paymentId = $(this).closest("tr").find('td:eq(1)').text();
                                    var paymAmt = $(this).closest("tr").find('td:eq(3)').text();
                                    $.ajax({
                                        type: 'GET',
                                        url: '/assignInvoiceGeneralPaymentStudentCollege/' +
                                            {{ $clientId }},
                                        dataType: 'json',
                                        success: function(response) {
                                            $('#idPaymentStudentCollege').val(paymentId);
                                            $('#payAmtGenCol').val(paymAmt);
                                            var len = 0;
                                            if (response['statusdataStudentCollege'] != null) {
                                                len = response['statusdataStudentCollege']
                                                    .length;
                                            }
                                            if (len > 0) {
                                                for (var i = 0; i < len; i++) {
                                                    var inv_id = response[
                                                        'statusdataStudentCollege'][
                                                        i
                                                    ].invoiceId;
                                                    var inv_amount = response[
                                                            'statusdataStudentCollege'][i]
                                                        .outstandingAmount;
                                                    $("#invoiceIdPaymentStatusStudentCollege")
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
                        assignPaymentsStudentCollege();
                    });

                    function assignPaymentsStudentCollege() {
                        $('#customDatatablePaymentStudentCollege tbody tr').each(function(i, element) {
                            var html = $(this).closest("tr").find('td:eq(6)').text();
                            if (html.trim() == 'Uninvoiced') {
                                $(this).closest("tr").find('.assignInvoicePaymentButtonStudentCollege').show();
                            } else {
                                $(this).closest("tr").find('.assignInvoicePaymentButtonStudentCollege').hide();
                            }
                        });
                    }
                </script>
                <script>
                    $(document).ready(function() {
                        $('#changeStatusFormPaymentStudentCollege').click(function() {
                            var str = $("#invoiceIdPaymentStatusStudentCollege option:selected").text();
                            var arr = str.split(' ');
                            $('#invoiceIdForStatusInputStudentCollege').val(arr[3]);
                            $('#outStandingForStatusInputStudentCollege').val(arr[6]);
                        });
                        $('#invoiceIdPaymentStatusStudentCollege').on('change', function() {
                            // $("#invoiceIdPaymentStatus").select(function() {
                            var str = $("#invoiceIdPaymentStatusStudentCollege option:selected").text();
                            var arr = str.split(' ');
                            $('#invoiceIdForStatusInputStudentCollege').val(arr[3]);
                            $('#outStandingForStatusInputStudentCollege').val(arr[6]);
                            // });
                        });
                    });
                </script>
                <script>
                    $(document).ready(function() {

                        $(document).on("keyup", '.paymentFeeGeneralStudentCollege', function() {
                            var out_amount = 0;
                            var paying_amount = 0;
                            var total_amount = 0;
                            out_amount = parseFloat($('#outstandingAmountForUpdateStudentCollege').val());
                            paying_amount = parseFloat($('#paymentAmountGeneralStudentCollege').val());
                            if ($('#paymentAmountGeneralStudentCollege').val != '' || $(
                                    '#paymentAmountGeneralStudentCollege').val !=
                                null) {

                                total_amount = parseFloat(out_amount - paying_amount);
                            } else {
                                total_amount = out_amount;
                            }
                            $('#remainingAmountStudentCollege').val(total_amount.toFixed(2));
                        });


                    });
                    $(document).ready(function() {


                    });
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

                    <h5 class="card-title position-relative"> Recent Payments<br> <span
                            class="position-absolute top-0 end-0 "> <button
                                class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                id="add-Courses" data-bs-toggle="modal"
                                data-bs-target="#addPaymentsGeneralStudentCollegePayOnly">Add
                                Payment</button></span>
                    </h5>

                    <div class="table-responsive">
                        <table id="customDatatablePaymentStudentCollege"
                            class="table table-striped table-nowrap custom-table mb-0 customDatatablePaymentStudentCollege">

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
                                @foreach ($paymentClientStudentCollege as $row)
                                    <tr>
                                        <td></td>
                                        <td> {{ $row['id'] }} </td>
                                        <td>{{ $row['paymentDate'] }}</td>
                                        <td>{{ $row['paymentAmount'] }} </td>
                                        <td>{{ $row['paymentMethod'] }} </td>
                                        <td>{{ $row['paymentType'] }} </td>
                                        <td>{{ $row['invoiceId'] }} </td>
                                        <td class="assignInvoiceToPaymentStudentCollege">
                                            <button type="button"
                                                class="btn btn-success btn-sm assignInvoicePaymentButtonStudentCollege"
                                                id="assignInvoicePaymentButtonStudentCollege" data-bs-toggle="modal"
                                                data-bs-target="#stageChangeGeneralPaymentStudentCollege">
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
                                                        class="dropdown-item printPayGenStCol"
                                                        id="printPayGenStCol{{ $row['id'] }}">
                                                        View Receipt
                                                    </a>
                                                    <!--<button type="button" value="{{ $row['id'] }}"-->
                                                    <!--    class="dropdown-item " data-bs-toggle="modal"-->
                                                    <!--    data-bs-target="#">Mail-->
                                                    <!--    Receipt</button>-->
                                                    <button type="button"
                                                        class="dropdown-item edit-branch editPayGenStCol"
                                                        id="add-editPayGen" data-bs-toggle="modal"
                                                        data-bs-target="#editPayGenStCol">
                                                        Edit
                                                    </button>
                                                    <button type="button" value="{{ $row['id'] }}"
                                                        class="dropdown-item deletePayGenStCol" data-bs-toggle="modal"
                                                        data-bs-target="#deletePayGenStCol">Delete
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

                            $(document).on("keyup", '.paymentFeeGeneralStudentFutureCollege', function() {
                                var out_amount = 0;
                                var paying_amount = 0;
                                var total_amount = 0;
                                out_amount = parseFloat($('#outstandingAmountForUpdateStudentFutureCollege').val());
                                paying_amount = parseFloat($('#paymentAmountGeneralStudentFutureCollege').val());
                                if ($('#paymentAmountGeneralStudentFutureCollege').val != '' || $(
                                        '#paymentAmountGeneralStudentFutureCollege').val !=
                                    null) {

                                    total_amount = parseFloat(out_amount - paying_amount);
                                } else {
                                    total_amount = out_amount;
                                }
                                $('#remainingAmountStudentFutureCollege').val(total_amount.toFixed(2));
                            });
                        });
                    </script>

                    <script>
                        $(document).ready(function() {
                            calculatStudentFutureCollege();
                        });

                        function calculatStudentFutureCollege() {
                            $('#customDatatableInvoiceStudentFutureCollege tbody tr').each(function(i, element) {
                                var html = $(this).closest("tr").find('td:eq(8)').text();
                                if (html.trim() == 'Paid') {

                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudentFutureCollege').hide();
                                }
                                if (html.trim() == 'Outstanding') {
                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudentFutureCollege').show();
                                }
                            });
                        }
                    </script>
                    <style>
                        .has-detailsGeneralStudentFutureCollege {
                            position: relative;
                        }

                        .detailsGeneralStudentFutureCollege {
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
                            $('.detailsGeneralStudentFutureCollege').hide();
                            $('.has-detailsGeneralStudentFutureCollege').hover(function() {
                                $('.detailsGeneralStudentFutureCollege').hide();
                            });


                            $(".has-detailsGeneralStudentFutureCollege").click(function() {
                                if ($(this).find("> .detailsGeneralStudentFutureCollege").css('display') == 'none') {
                                    $(this).find("> .detailsGeneralStudentFutureCollege").show();
                                } else {
                                    $(this).find("> .detailsGeneralStudentFutureCollege").hide();
                                }
                            });
                        });
                        //for reopen leads
                    </script>
                    <script>
                        $(document).ready(function() {
                            $('.hideme').hide();
                            $('.customDatatableInvoiceStudentFutureCollege').DataTable({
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
                                    $('.outstandingAmountChangeInvoiceStudentFutureCollege').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/outstandingAmountChangeInvoiceStudentFutureCollege/' +
                                                spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                $('#invoiceIdForPaymentStudentFutureCollege').val(
                                                    response
                                                    .outstandingAmountChangeStudentFutureCollege
                                                    .invoiceId);
                                                $('#outstandingAmountForUpdateStudentFutureCollege')
                                                    .val(response
                                                        .outstandingAmountChangeStudentFutureCollege
                                                        .outstandingAmount);
                                                $('#paymentAmountGeneralStudentFutureCollege').val(
                                                    response
                                                    .outstandingAmountChangeStudentFutureCollege
                                                    .outstandingAmount);
                                                $('#remainingAmountStudentFutureCollege').val(
                                                    '0.00');
                                            }
                                        });
                                    });
                                    $('.has-detailsGeneralStudentFutureCollege').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/descriptionHoverClientGeneralStudentFutureCollege/' +
                                                spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                var len = 0;
                                                $('#userTableGeneralStudentFutureCollege tbody')
                                                    .empty(); // Empty <tbody>
                                                if (response['dataStudentFutureCollege'] != null) {
                                                    len = response['dataStudentFutureCollege']
                                                        .length;
                                                }
                                                if (len > 0) {
                                                    for (var i = 0; i < len; i++) {
                                                        var username = response[
                                                                'dataStudentFutureCollege'][i]
                                                            .description;
                                                        var name = response[
                                                                'dataStudentFutureCollege'][i]
                                                            .Amount;
                                                        var email = response[
                                                            'dataStudentFutureCollege'][i].GST;

                                                        var tr_str = "<tr>" +
                                                            "<td align='center'>" + username +
                                                            "</td>" +
                                                            "<td align='center'>" + name + "</td>" +
                                                            "<td align='center'>" + email +
                                                            "</td>" +
                                                            "</tr>";

                                                        $("#userTableGeneralStudentFutureCollege tbody")
                                                            .append(
                                                                tr_str);
                                                    }
                                                } else {
                                                    var tr_str = "<tr>" +
                                                        "<td align='center' colspan='4'>No record found.</td>" +
                                                        "</tr>";

                                                    $("#userTableGeneralStudentFutureCollege tbody")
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
                        <table id="customDatatableInvoiceStudentFutureCollege"
                            class="table table-striped table-nowrap custom-table mb-0 customDatatableInvoiceStudentFutureCollege">
                            <thead>
                                <th></th>
                                <th>Invoice ID</th>
                                <th>Application Details</th>
                                <th>Invoice Date</th>
                                <th>Tuition Fee</th>
                                <th>Sub Total</th>
                                <th>Total GST</th>
                                <th>Commission</th>
                                <th>Status</th>
                                <th>Outstanding Amount</th>
                                <th></th>
                            </thead>
                            <tbody>
                                @foreach ($invoiceClientFutureCollege as $row)
                                    <tr>
                                        <td></td>
                                        <td> <span id="GeneralIdStudentFutureCollege">{{ $row['invoiceId'] }}
                                            </span> </td>
                                        <td>{{ $row['applications'] }}</td>
                                        <td>{{ $row['invoiceDate'] }}</td>
                                        <td>{{ $row['tution'] }}</td>
                                        <td>{{ $row['subTotal'] }}</td>
                                        <td>{{ $row['totalGST'] }}</td>
                                        <td>{{ $row['subTotalOther'] }} </td>
                                        <td id="statOutPaymentStudentFutureCollege">{{ $row['status'] }}</td>
                                        <td class="outstandingAmountChangeInvoiceStudentFutureCollege">
                                            {{ $row['outstandingAmount'] }} &nbsp; <button type="button"
                                                class="btn btn-success btn-sm addPaymentsGeneralButtonStudentFutureCollege"
                                                id="addPaymentsGeneralButtonStudentFutureCollege"
                                                data-bs-toggle="modal"
                                                data-bs-target="#addPaymentsGeneralStudentFutureCollege">
                                                <iconify-icon icon="el:edit"></iconify-icon>
                                                &nbsp;Add Payment
                                            </button></td>
                                        <td class="text-center">
                                            <div class="dropdown dropdown-action">
                                                <a href="" class="action-icon dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class='bx bx-dots-vertical-rounded'></i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <button type="button"
                                                        class="dropdown-item edit-branch viewClientPaymentClassStCol"
                                                        id="" data-bs-toggle="modal"
                                                        onclick="viewClientPaymentStCol()"
                                                        data-bs-target="#edit_contactsGeneral">View
                                                        Payments</button>
                                                    <a href="" target="_blank"
                                                        class="dropdown-item printInvGeneralStCol"
                                                        id="printInvGeneralStCol{{ $row['invoiceId'] }}">
                                                        Print Invoice
                                                    </a>
                                                    <button type="button" class="dropdown-item deleteuserGeneral"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deletemodalGeneral">Download
                                                        Invoice(PDF)</button>
                                                    <!--<button type="button" class="dropdown-item deleteuserGeneral"-->
                                                    <!--    data-bs-toggle="modal"-->
                                                    <!--    data-bs-target="#deletemodalGeneral">Mail-->
                                                    <!--    Invoice</button>-->
                                                    <button type="button" class="dropdown-item editClientInvCollege"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deletemodalGeneral">Edit
                                                        Invoice</button>
                                                    <button type="button"
                                                        class="dropdown-item deletemodalGenStVisaColl"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deletemodalGeneral">Delete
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
<div class="modal right fade" id="addPaymentsGeneralStudentCollege" tabindex="-1" role="dialog"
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
                            action="/clientViewPaymentAddGeneralStudentCollege/{{ $clientId }}/{{ $AuthUser->userName }}"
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
                                        name="paymentDateGeneralStudentCollege" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                            <!--  Bootstrap table-->
                            <div class="row">
                                <div class="col-md-12">
                                    <table style="width: 100%" id="insertAndDeleteTablePaymentGeneralStudentCollege">
                                        <div class="form-group row">
                                            <input type="hidden" name="invoiceIdForPaymentStudentCollege"
                                                id="invoiceIdForPaymentStudentCollege" value="Uninvoiced">
                                            <input type="hidden" name="outstandingAmountForUpdateStudentCollege"
                                                id="outstandingAmountForUpdateStudentCollege" value="Nothing">
                                            <input type="hidden" name="remainingAmountStudentCollege"
                                                id="remainingAmountStudentCollege">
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
                                                            name='paymentAmountGeneralStudentCollege'
                                                            placeholder='Enter Amount'
                                                            id="paymentAmountGeneralStudentCollege"
                                                            class="form-control paymentFeeGeneralStudentCollege"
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
                                                            name='paymentMethodGeneralStudentCollege'
                                                            placeholder='Enter Payment Method'
                                                            id="paymentMethodGeneralStudentCollege"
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
                                                            name="paymentTypeGeneralStudentCollege"
                                                            id="paymentTypeGeneralStudentCollege" required>
                                                            <option value="">Select Payment
                                                                Type</option>
                                                            <option value="College / Super Agent to Company">
                                                                College / Super Agent to Company
                                                            </option>
                                                            <option value="Company to College / Super Agent">
                                                                Company to College / Super Agent
                                                            </option>
                                                            <option value="Client to College / Super Agent">
                                                                Client to College / Super Agent
                                                            </option>
                                                            <option value="College / Super Agent to Client">
                                                                College / Super Agent to Client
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
                                                        <textarea rows="5" name="paymentDescriptionGeneralStudentCollege" class="form-control" style="resize: none;"
                                                            placeholder="Description" id="descriptionGeneralStudentCollege" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="generalSavePaymentStudentCollege"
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
<div class="modal right fade" id="addPaymentsGeneralStudentCollegePayOnly" tabindex="-1" role="dialog"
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
                            action="/clientViewPaymentAddGeneralStudentCollegePayOnly/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label class="col-form-label"> Applications <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group mb-3">
                                        <select class="custom-select form-control" id="paymentApplicationPO"
                                            name="paymentApplicationPO" required>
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
                                        id="paymentDateGeneralStudentCollegePO"
                                        name="paymentDateGeneralStudentCollegePO" value="<?php echo date('Y-m-d'); ?>"
                                        required>
                                </div>
                            </div>
                            <!--  Bootstrap table-->
                            <div class="row">
                                <div class="col-md-12">
                                    <table style="width: 100%" id="insertAndDeleteTablePaymentGeneralStudentCollege">
                                        <div class="form-group row">
                                            <input type="hidden" name="iddPOStCol" id="iddPOStCol"
                                                value="Uninvoiced">
                                            <input type="hidden" name="paymentInvoiceIdPOStCol"
                                                id="paymentInvoiceIdPOStCol" value="Uninvoiced">
                                            <input type="hidden" name="invoiceIdForPaymentStudentCollegePO"
                                                id="invoiceIdForPaymentStudentCollegePO" value="Uninvoiced">
                                            <input type="hidden" name="outstandingAmountForUpdateStudentCollegePO"
                                                id="outstandingAmountForUpdateStudentCollegePO" value="Nothing">
                                            <input type="hidden" name="remainingAmountStudentCollegePO"
                                                id="remainingAmountStudentCollegePO">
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
                                                            name='paymentAmountGeneralStudentCollegePO'
                                                            placeholder='Enter Amount'
                                                            id="paymentAmountGeneralStudentCollegePO"
                                                            class="form-control paymentFeeGeneralStudentCollegePO"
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
                                                            name='paymentMethodGeneralStudentCollegePO'
                                                            placeholder='Enter Payment Method'
                                                            id="paymentMethodGeneralStudentCollegePO"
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
                                                            name="paymentTypeGeneralStudentCollegePO"
                                                            id="paymentTypeGeneralStudentCollegePO" required>
                                                            <option value="">Select Payment
                                                                Type</option>
                                                            <option value="College / Super Agent to Company">
                                                                College / Super Agent to Company
                                                            </option>
                                                            <option value="Company to College / Super Agent">
                                                                Company to College / Super Agent
                                                            </option>
                                                            <option value="Client to College / Super Agent">
                                                                Client to College / Super Agent
                                                            </option>
                                                            <option value="College / Super Agent to Client">
                                                                College / Super Agent to Client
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
                                                        <textarea rows="5" name="paymentDescriptionGeneralStudentCollegePO" class="form-control" style="resize: none;"
                                                            placeholder="Description" id="descriptionGeneralStudentCollegePO" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="generalSavePaymentStudentCollege"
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
<div class="modal" id="stageChangeGeneralPaymentStudentCollege" data-backdrop="static" tabindex="-1"
    role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <form action="/changeStatusForPaymentStudentCollege/{{ $clientId }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <h4>Assign Invoice</h4>
                            <div class="form-group row">
                                <div class="alert alert-warning" role="alert">
                                    Create Invoice First if Empty!
                                </div>
                                <div class="col-sm-12">
                                    <label class="col-form-label">Invoice</label>
                                    <input type="hidden" name="idPaymentStudentCollege"
                                        id="idPaymentStudentCollege">
                                    <input type="hidden" name="invoiceIdForStatusInputStudentCollege"
                                        id="invoiceIdForStatusInputStudentCollege">
                                    <input type="hidden" name="outStandingForStatusInputStudentCollege"
                                        id="outStandingForStatusInputStudentCollege">
                                    <input type="hidden" name="payAmtGenCol" id="payAmtGenCol">
                                    <select class="form-control" id="invoiceIdPaymentStatusStudentCollege"
                                        name="invoiceIdPaymentStatusStudentCollege">
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="changeStatusFormPaymentStudentCollege"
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
<div class="modal right fade" id="addInvoicesGeneralStudentCollege" tabindex="-1" role="dialog"
    aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center">Add College Invoice</h4>
                <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <form method="POST"
                            action="/clientViewAccountAddGenralStudentCollege/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="form-group row">
                                <input type="hidden" name="invoiceGeneralHiddenStVisaColl"
                                    id="invoiceGeneralHiddenStVisaColl">
                                <div class="col-sm-6">
                                    <label class="col-form-label"> Applications <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group mb-3">
                                        <select class="custom-select form-control" id="invoiceApplication"
                                            name="invoiceApplication" required>
                                            @foreach ($aapss as $aap)
                                            <option value="{{ $aap->id }}">{{ $aap->name }},
                                                {{ $aap->course }}, {{ 'AP' . sprintf('%04d', $aap->id) }}</option>
                                        @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="col-form-label"> Invoice Date <span class="text-danger">*</span>
                                    </label>
                                    <input class="form-control" type="date" name="dateCollege" id="dateCollege"
                                        value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                            <div class="p-3 mb-2 bg-light text-dark clearfix" style="margin: -10px; padding: -20px">
                                <span>
                                    Commission on Tuition Fee
                                </span>
                                <button type="button" class="btn btn-success btn-sm pull-right" id="removeCom">
                                    <span class="iconPlus">
                                        <iconify-icon icon="akar-icons:circle-minus-fill"></iconify-icon>
                                        Remove
                                    </span>
                                    <span class="iconMinus">
                                        <iconify-icon icon="akar-icons:circle-plus-fill"></iconify-icon>
                                        Add
                                    </span>
                                </button>
                            </div>


                            <div class="form-group row" id="commissionWrapper">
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
                                                    <b>Tution Fee</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder="Tution Fee"
                                                    id="tutionFee" name="tutionFee"
                                                    onKeyUp="numberOnlyDecimal('tutionFee')" required>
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
                                                    name="description" id="descriptionCol">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Enrollment &nbsp; Fee</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text"
                                                    placeholder="Enrollment Fee" name="enrollmentFee"
                                                    id="enrollmentFee" onKeyUp="numberOnlyDecimal('enrollmentFee')">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Commission % </b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <input class="form-control" type="text"
                                                    placeholder="Commission Percent " name="commission"
                                                    id="commission" onKeyUp="numberOnlyDecimal('commission')">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">%</span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Material &nbsp; &nbsp; &nbsp; Fee</b> <span
                                                        class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder="Material Fee"
                                                    name="materialFee" id="materialFee"
                                                    onKeyUp="numberOnlyDecimal('materialFee')">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Commission Amount</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder="0.00"
                                                    name="commissionAmount" id="commissionAmount" readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text form-control">GST &nbsp;
                                                        <label class="container-checkbox">
                                                            <input type="hidden" name="gstGeneralStudentCollege[]"
                                                                class="gst1GeneralStudentCollege form-control"
                                                                value="off">
                                                            <input type="checkbox" name='gst1GeneralStudentCollege[]'
                                                                class="gstGeneralStudentCollege" id="checkboxComm"
                                                                onchange="numberOnlyDecimal('checkboxComm')" />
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
                                                    <b>COE Fee</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder="COE Fee"
                                                    name="COEFee" id="COEFee"
                                                    onKeyUp="numberOnlyDecimal('COEFee')">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Commission GST</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder="0.00"
                                                    name="commissionGST" id="commissionGST" readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text form-control">GST &nbsp;
                                                        <label class="container-checkbox">
                                                            <input type="hidden"
                                                                name="gstGeneralStudentCollegecommissionGST[]"
                                                                class="gst1GeneralStudentCollegecommissionGST form-control"
                                                                value="off">
                                                            <input type="checkbox"
                                                                name='gst1GeneralStudentCollegecommissionGST[]'
                                                                class="gstGeneralStudentCollegecommissionGST"
                                                                id="checkboxGST"
                                                                onchange="numberOnlyDecimal('checkboxGST')" />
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
                                                    <b>Other Fee</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder="Other Fee"
                                                    name="otherFee" id="otherFee"
                                                    onKeyUp="numberOnlyDecimal('otherFee')">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Sub Total</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder=""
                                                    name="subTotal" id="subTotal" readonly>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- nextCommission --}}
                            <div class="p-3 mb-2 bg-light text-dark clearfix" style="margin: -10px; padding: -20px">
                                <span>
                                    Other Commission
                                </span>
                                <button type="button" class="btn btn-success btn-sm pull-right" id="removeComOther">
                                    <span class="iconPlusOther">
                                        <iconify-icon icon="akar-icons:circle-minus-fill"></iconify-icon>
                                        Remove
                                    </span>
                                    <span class="iconMinusOther">
                                        <iconify-icon icon="akar-icons:circle-plus-fill"></iconify-icon>
                                        Add
                                    </span>
                                </button>
                            </div>


                            <div class="form-group row" id="commissionWrapperOther">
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
                                                    <b>Amount</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder="0.00"
                                                    name="otherAmount" id="otherAmount"
                                                    onkeyup="numberOnlyDecimalForOtherComm('otherAmount')">
                                                <div class="input-group-append">
                                                    <span class="input-group-text form-control"> <small>include</small>
                                                        GST &nbsp;
                                                        <label class="container-checkbox">
                                                            <input type="hidden" name="gstotherCommission[]"
                                                                class="gst1otherCommission form-control"
                                                                value="off">
                                                            <input type="checkbox" name='gst1otherCommission[]'
                                                                class="gstotherCommission" id="gst1Commission" />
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
                                                    <b>Description</b></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <input class="form-control" type="text" placeholder="Description"
                                                    name="descriptionOther" id="otherDescrption">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>GST</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder="0.00"
                                                    name="commissionGSTOther" id="commissionGSTOther" readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text form-control">GST &nbsp;
                                                        <label class="container-checkbox">
                                                            <input type="hidden" name="gstotherGST[]"
                                                                class="gst1otherGST form-control" value="off">
                                                            <input type="checkbox" name='gst1otherGST[]'
                                                                id="gstotherGST" class="gstotherGST"
                                                                onchange="numberOnlyDecimalForOtherComm('gstotherGST')" />
                                                            <span class="checkmark"></span>
                                                        </label>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="p-3 mb-2 bg-light text-dark clearfix" style="margin: -10px; padding: -20px">
                                <span>
                                    Total Commission
                                </span>
                            </div>
                            <div class="form-group row" id="commissionWrapperOther">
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
                                                    <b>Sub Total</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder="0.00"
                                                    name="subTotalCollege" id="subTotalCollege" readonly>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Total with GST</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder="0.00"
                                                    name="totalGSTCollege" id="totalGSTCollege" readonly>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Total GST</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder="0.00"
                                                    name="totGST" id="totGST" readonly>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <label class="col-form-label"
                                                    style="font-size: 1.1em; padding-left:12px; padding-top:5px;">
                                                    <b>Payable to College</b> <span class="text-danger">* &nbsp;
                                                    </span></label>
                                            </div>

                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text form-control">$</span>
                                                </div>
                                                <input class="form-control" type="text" placeholder="0.00"
                                                    name="payableCollege" id="payableCollege" readonly>
                                            </div>
                                            <input type="hidden" name="hideData" id="hideData">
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
    var numberOnlyDecimalForOtherComm = function(elementId) {
        var myTextBox = document.getElementById(elementId);
        var myDataHidden = document.getElementById("hideData");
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
        var amount = document.getElementById("otherAmount");
        myDataHidden.value = amount.value;
        var gstAmount = document.getElementById("commissionGSTOther");
        var res = parseFloat(0.00);
        if ($('#gstotherGST').is(":checked")) {
            var newAmount = amount.value;
            if (newAmount != "") {
                var am = parseFloat(newAmount);
                res = parseFloat((am * 0.1).toFixed(2));
                gstAmount.value = " " + res;
            } else {
                gstAmount.value = "0.00";
            }
        } else if ($('#gstotherGST').not(":checked")) {
            gstAmount.value = "0.00";
        }
        var subTotalsss = document.getElementById("commissionAmount");
        var totalWithGst = document.getElementById("otherAmount");
        var totGst = document.getElementById("commissionGSTOther");
        var payAmount = document.getElementById("commissionGST");

        var sub = subTotalsss.value;
        var gst = totalWithGst.value;
        var totgs = totGst.value;
        var pay = payAmount.value;

        if (sub != "") {
            sub = parseFloat(subTotalsss.value);
        } else {
            sub = parseFloat(0.00);
        }
        if (gst != "") {
            gst = parseFloat(totalWithGst.value);
        } else {
            gst = parseFloat(0.00);
        }
        if (totgs != "") {
            totgs = parseFloat(totGst.value);
        } else {
            totgs = parseFloat(0.00);
        }
        if (pay != "") {
            pay = parseFloat(payAmount.value);
        } else {
            pay = parseFloat(0.00);
        }

        var totalAmountGst = parseFloat(sub + gst);
        var totalGst = parseFloat(totgs + pay);
        var totalWithG = parseFloat(totalAmountGst + totalGst);

        var subTotalCol = document.getElementById("subTotalCollege");
        var totalWithGstCol = document.getElementById("totalGSTCollege");
        var totGstCol = document.getElementById("totGST");
        var payAmountCol = document.getElementById("payableCollege");

        var subTotalAmount = document.getElementById("subTotal");

        var totSubAmount = subTotalAmount.value;
        if (totSubAmount > 0) {
            totSubAmount = parseFloat(subTotalAmount.value);
        } else {
            totSubAmount = parseFloat(0.00);
        }
        var grandPayable = totSubAmount - totalWithG;

        subTotalCol.value = parseFloat((totalAmountGst).toFixed(2));
        totalWithGstCol.value = parseFloat((totalWithG).toFixed(2));
        totGstCol.value = parseFloat((totalGst).toFixed(2));
        payAmountCol.value = parseFloat((grandPayable).toFixed(2));
    }
</script>
<script>
    $(document).ready(function() {
        var amount = document.getElementById("otherAmount");
        $('#otherAmount').focusout(function(e) {
            if ($('#gst1Commission').is(":checked")) {
                var newAmountN = amount.value;
                if (newAmountN != "") {
                    var amo = parseFloat(newAmountN);
                    var ress = amo * 0.1;
                    var result = parseFloat((amo - ress).toFixed(2));
                    amount.value = result;
                }
            } else if ($('#gst1Commission').not(":checked")) {
                var myDataHidden = document.getElementById("hideData");
                var newAmountN = amount.value;
                if (newAmountN != "") {
                    amount.value = myDataHidden.value;
                }
            }
        });
        $('#gst1Commission').change(function(e) {
            var gstAmountForCheck = document.getElementById("commissionGSTOther");
            if ($('#gst1Commission').is(":checked")) {
                var newAmountN = amount.value;
                if (newAmountN != "") {
                    var amo = parseFloat(newAmountN);
                    var ress = amo * 0.1;
                    var result = parseFloat((amo - ress).toFixed(2));
                    amount.value = result;
                    $("#gstotherGST").prop("checked", false);
                    gstAmountForCheck.value = null;

                }
            } else if ($('#gst1Commission').not(":checked")) {
                var myDataHidden = document.getElementById("hideData");
                var newAmountN = amount.value;
                if (newAmountN != "") {
                    amount.value = myDataHidden.value;
                    $("#gstotherGST").prop("checked", false);
                    gstAmountForCheck.value = null;
                }
            }
        });
        var subTotalsss = document.getElementById("commissionAmount");
        var totalWithGst = document.getElementById("otherAmount");
        var totGst = document.getElementById("commissionGSTOther");
        var payAmount = document.getElementById("commissionGST");

        var sub = subTotalsss.value;
        var gst = totalWithGst.value;
        var totgs = totGst.value;
        var pay = payAmount.value;

        if (sub != "") {
            sub = parseFloat(subTotalsss.value);
        } else {
            sub = parseFloat(0.00);
        }
        if (gst != "") {
            gst = parseFloat(totalWithGst.value);
        } else {
            gst = parseFloat(0.00);
        }
        if (totgs != "") {
            totgs = parseFloat(totGst.value);
        } else {
            totgs = parseFloat(0.00);
        }
        if (pay != "") {
            pay = parseFloat(payAmount.value);
        } else {
            pay = parseFloat(0.00);
        }

        var totalAmountGst = parseFloat(sub + gst);
        var totalGst = parseFloat(totgs + pay);
        var totalWithG = parseFloat(totalAmountGst + totalGst);

        var subTotalCol = document.getElementById("subTotalCollege");
        var totalWithGstCol = document.getElementById("totalGSTCollege");
        var totGstCol = document.getElementById("totGST");
        var payAmountCol = document.getElementById("payableCollege");

        var subTotalAmount = document.getElementById("subTotal");

        var totSubAmount = subTotalAmount.value;
        if (totSubAmount > 0) {
            totSubAmount = parseFloat(subTotalAmount.value);
        } else {
            totSubAmount = parseFloat(0.00);
        }
        var grandPayable = totSubAmount - totalWithG;

        subTotalCol.value = parseFloat((totalAmountGst).toFixed(2));
        totalWithGstCol.value = parseFloat((totalWithG).toFixed(2));
        totGstCol.value = parseFloat((totalGst).toFixed(2));
        payAmountCol.value = parseFloat((grandPayable).toFixed(2));


    });
</script>
<script>
    var numberOnlyDecimal = function(elementId) {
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
        if ($('#checkboxComm').is(":checked")) {
            var tutionFee = document.getElementById("tutionFee");
            var enrollmentFee = document.getElementById("enrollmentFee");
            var materialFee = document.getElementById("materialFee");
            var COEFee = document.getElementById("COEFee");
            var otherFee = document.getElementById("otherFee");
            var subTotal = document.getElementById("subTotal");
            var commissionPerc = document.getElementById("commission");
            var commissionAmount = document.getElementById("commissionAmount");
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

            var commissionGST = document.getElementById("commissionGST");

            var forGST = commissionAmount.value;
            if (parseFloat(forGST) > 0) {
                tutionper = parseFloat(commissionPerc.value);
                newtution = parseFloat(forGST);
                tutionCom = newtution;
                if ($('#checkboxGST').is(":checked")) {
                    var amoun = parseFloat((tutionCom * 0.1).toFixed(2));
                    commissionGST.value = "" + amoun;
                } else if ($('#checkboxGST').not(":checked")) {
                    commissionGST.value = "0.00";
                }
            }
        } else if ($('#checkboxComm').not(":checked")) {
            var tutionFee = document.getElementById("tutionFee");
            var enrollmentFee = document.getElementById("enrollmentFee");
            var materialFee = document.getElementById("materialFee");
            var COEFee = document.getElementById("COEFee");
            var otherFee = document.getElementById("otherFee");
            var subTotal = document.getElementById("subTotal");
            var commissionPerc = document.getElementById("commission");
            var commissionAmount = document.getElementById("commissionAmount");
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

            var commissionGST = document.getElementById("commissionGST");

            var forGST = commissionAmount.value;
            if (parseFloat(forGST) > 0) {
                tutionper = parseFloat(commissionPerc.value);
                tution = parseFloat(tution);
                tutionCom = (tution * tutionper) / 100;
                if ($('#checkboxGST').is(":checked")) {
                    var amoun = parseFloat((tutionCom * 0.1).toFixed(2));
                    commissionGST.value = "" + amoun;
                } else if ($('#checkboxGST').not(":checked")) {
                    commissionGST.value = "0.00";
                }
            }

        }
        var subTotalsss = document.getElementById("commissionAmount");
        var totalWithGst = document.getElementById("otherAmount");
        var totGst = document.getElementById("commissionGSTOther");
        var payAmount = document.getElementById("commissionGST");

        var sub = subTotalsss.value;
        var gst = totalWithGst.value;
        var totgs = totGst.value;
        var pay = payAmount.value;

        if (sub != "") {
            sub = parseFloat(subTotalsss.value);
        } else {
            sub = parseFloat(0.00);
        }
        if (gst != "") {
            gst = parseFloat(totalWithGst.value);
        } else {
            gst = parseFloat(0.00);
        }
        if (totgs != "") {
            totgs = parseFloat(totGst.value);
        } else {
            totgs = parseFloat(0.00);
        }
        if (pay != "") {
            pay = parseFloat(payAmount.value);
        } else {
            pay = parseFloat(0.00);
        }

        var totalAmountGst = parseFloat(sub + gst);
        var totalGst = parseFloat(totgs + pay);
        var totalWithG = parseFloat(totalAmountGst + totalGst);

        var subTotalCol = document.getElementById("subTotalCollege");
        var totalWithGstCol = document.getElementById("totalGSTCollege");
        var totGstCol = document.getElementById("totGST");
        var payAmountCol = document.getElementById("payableCollege");

        var subTotalAmount = document.getElementById("subTotal");

        var totSubAmount = subTotalAmount.value;
        if (totSubAmount > 0) {
            totSubAmount = parseFloat(subTotalAmount.value);
        } else {
            totSubAmount = parseFloat(0.00);
        }
        var grandPayable = totSubAmount - totalWithG;

        subTotalCol.value = parseFloat((totalAmountGst).toFixed(2));
        totalWithGstCol.value = parseFloat((totalWithG).toFixed(2));
        totGstCol.value = parseFloat((totalGst).toFixed(2));
        payAmountCol.value = parseFloat((grandPayable).toFixed(2));


    }
</script>

<script>
    $(document).ready(function() {
        $(".iconPlus").show();
        $(".iconMinus").hide();
        const wrapper = document.getElementById("commissionWrapper");
        const btn = document.getElementById("removeCom");

        btn.addEventListener("click", toggleDisplay);

        function toggleDisplay() {
            if (wrapper.style.display !== "none") {
                wrapper.style.display = "none";
                var tutionFee = document.getElementById("tutionFee");
                var enrollmentFee = document.getElementById("enrollmentFee");
                var materialFee = document.getElementById("materialFee");
                var COEFee = document.getElementById("COEFee");
                var otherFee = document.getElementById("otherFee");
                var subTotal = document.getElementById("subTotal");
                var commissionPerc = document.getElementById("commission");
                var commissionAmount = document.getElementById("commissionAmount");
                var commissionGST = document.getElementById("commissionGST");

                tutionFee.value = null;
                enrollmentFee.value = null;
                materialFee.value = null;
                COEFee.value = null;
                subTotal.value = null;
                commissionPerc.value = null;
                commissionAmount.value = null;
                otherFee.value = null;
                subTotal.value = null;
                commissionGST.value = null;
                $("#checkboxGST").prop("checked", false).trigger("change");
                $("#checkboxComm").prop("checked", false).trigger("change");
                $(".iconPlus").hide();
                $(".iconMinus").show();
            } else {
                wrapper.style.display = "block";
                var tutionFee = document.getElementById("tutionFee");
                var enrollmentFee = document.getElementById("enrollmentFee");
                var materialFee = document.getElementById("materialFee");
                var COEFee = document.getElementById("COEFee");
                var otherFee = document.getElementById("otherFee");
                var subTotal = document.getElementById("subTotal");
                var commissionPerc = document.getElementById("commission");
                var commissionAmount = document.getElementById("commissionAmount");
                var commissionGST = document.getElementById("commissionGST");

                tutionFee.value = null;
                enrollmentFee.value = null;
                materialFee.value = null;
                COEFee.value = null;
                subTotal.value = null;
                commissionPerc.value = null;
                commissionAmount.value = null;
                otherFee.value = null;
                subTotal.value = null;
                commissionGST.value = null;
                $("#checkboxGST").prop("checked", false).trigger("change");
                $("#checkboxComm").prop("checked", false).trigger("change");
                $(".iconPlus").show();
                $(".iconMinus").hide();
            }
        }
    });
</script>
<script>
    $(document).ready(function() {
        $(".iconPlusOther").show();
        $(".iconMinusOther").hide();
        const wrapper = document.getElementById("commissionWrapperOther");
        const btn = document.getElementById("removeComOther");

        btn.addEventListener("click", toggleDisplay);

        function toggleDisplay() {
            if (wrapper.style.display !== "none") {
                wrapper.style.display = "none";
                var othAmt = document.getElementById("otherAmount");
                var dsesc = document.getElementById("otherDescrption");
                var comm = document.getElementById("commissionGSTOther");
                othAmt.value = null;
                comm.value = null;
                dsesc.value = null;

                $("#gstotherGST").prop("checked", false).trigger("change");
                $("#gst1Commission").prop("checked", false).trigger("change");
                $(".iconPlusOther").hide();
                $(".iconMinusOther").show();
            } else {
                wrapper.style.display = "block";
                var othAmt = document.getElementById("otherAmount");
                var dsesc = document.getElementById("otherDescrption");
                var comm = document.getElementById("commissionGSTOther");
                othAmt.value = null;
                comm.value = null;
                dsesc.value = null;

                $("#gstotherGST").prop("checked", false).trigger("change");
                $("#gst1Commission").prop("checked", false).trigger("change");
                $(".iconPlusOther").show();
                $(".iconMinusOther").hide();
            }
        }
    });
</script>
<div class="modal right fade" id="addPaymentsGeneralStudentFutureCollege" tabindex="-1" role="dialog"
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
                            action="/clientViewPaymentAddGeneralStudentFutureCollege/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label class="col-form-label"> Applications <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group mb-3">
                                        <select class="custom-select form-control" id="inputGroupSelect02"
                                            name="invoiceApplicationFuture" required>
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
                                        name="paymentDateGeneralStudentFutureCollege" value="<?php echo date('Y-m-d'); ?>"
                                        required>
                                </div>
                            </div>
                            <h4></h4>
                            <!--  Bootstrap table-->
                            <div class="row">
                                <div class="col-md-12">

                                    <table style="width: 100%"
                                        id="insertAndDeleteTablePaymentGeneralStudentFutureCollege">
                                        <div class="form-group row">
                                            <input type="hidden" name="invoiceIdForPaymentStudentFutureCollege"
                                                id="invoiceIdForPaymentStudentFutureCollege" value="Uninvoiced">
                                            <input type="hidden"
                                                name="outstandingAmountForUpdateStudentFutureCollege"
                                                id="outstandingAmountForUpdateStudentFutureCollege" value="Nothing">
                                            <input type="hidden" name="remainingAmountStudentFutureCollege"
                                                id="remainingAmountStudentFutureCollege">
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
                                                            name='paymentAmountGeneralStudentFutureCollege'
                                                            placeholder='Enter Amount'
                                                            id="paymentAmountGeneralStudentFutureCollege"
                                                            class="form-control paymentFeeGeneralStudentFutureCollege"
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
                                                            name='paymentMethodGeneralStudentFutureCollege'
                                                            placeholder='Enter Payment Method'
                                                            id="paymentMethodGeneralStudentFutureCollege"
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
                                                            name="paymentTypeGeneralStudentFutureCollege"
                                                            id="paymentTypeGeneralStudentFutureCollege" required>
                                                            <option value="">Select Payment
                                                                Type</option>
                                                            <option value="College / Super Agent to Company">
                                                                College / Super Agent to Company
                                                            </option>
                                                            <option value="Company to College / Super Agent">
                                                                Company to College / Super Agent
                                                            </option>
                                                            <option value="Client to College / Super Agent">
                                                                Client to College / Super Agent
                                                            </option>
                                                            <option value="College / Super Agent to Client">
                                                                College / Super Agent to Client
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
                                                        <textarea rows="5" name="paymentDescriptionGeneralStudentFutureCollege" class="form-control"
                                                            style="resize: none;" placeholder="Description" id="descriptionGeneralStudentFutureCollege" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="generalSavePaymentStudentFutureCollege"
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
