<div class="row">
    <div class="col-md-12">
        <div class="card mb-0">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title position-relative">Recent Invoice <br> <span
                            class="position-absolute top-0 end-0 "> <button
                                class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                id="add-General" data-bs-toggle="modal" data-bs-target="#addInvoicesGeneralStudent">Create
                                Invoice</button></span>
                    </h5>
                    <script>
                        $(document).ready(function() {
                            calculatStudent();
                        });

                        function calculatStudent() {
                            $('#customDatatableInvoiceStudent tbody tr').each(function(i, element) {
                                var html = $(this).closest("tr").find('td:eq(6)').text();
                                if (html.trim() == 'Paid') {

                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudent').hide();
                                }
                                if (html.trim() == 'Outstanding') {
                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudent').show();
                                }
                            });
                        }
                    </script>
                    <script>
                        $(document).ready(function() {
                            //for fetching client data using ajax
                            $('.detailsGeneralStudent').hide();
                            $('.has-detailsGeneralStudent').hover(function() {
                                $('.detailsGeneralStudent').hide();
                            });


                            $(".has-detailsGeneralStudent").click(function() {
                                if ($(this).find("> .detailsGeneralStudent").css('display') == 'none') {
                                    $(this).find("> .detailsGeneralStudent").show();
                                } else {
                                    $(this).find("> .detailsGeneralStudent").hide();
                                }
                            });
                        });
                        //for reopen leads
                    </script>
                    <script>
                        $(document).ready(function() {
                            $('.hideme').hide();
                            $('.customDatatableInvoiceStudent').DataTable({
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
                                    $('.outstandingAmountChangeInvoiceStudent').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/outstandingAmountChangeInvoiceStudent/' + spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                $('#invoiceIdForPaymentStudent').val(response
                                                    .outstandingAmountChangeStudent
                                                    .invoiceId);
                                                $('#outstandingAmountForUpdateStudent').val(response
                                                    .outstandingAmountChangeStudent
                                                    .outstandingAmount);
                                                $('#paymentAmountGeneralStudent').val(response
                                                    .outstandingAmountChangeStudent
                                                    .outstandingAmount);
                                                $('#remainingAmountStudent').val('0.00');
                                            }
                                        });
                                    });
                                    $('.has-detailsGeneralStudent').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/descriptionHoverClientGeneralStudent/' + spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                var len = 0;
                                                $('#userTableGeneralStudent tbody')
                                                    .empty(); // Empty <tbody>
                                                if (response['dataStudent'] != null) {
                                                    len = response['dataStudent'].length;
                                                }
                                                if (len > 0) {
                                                    for (var i = 0; i < len; i++) {
                                                        var username = response['dataStudent'][i]
                                                            .description;
                                                        var name = response['dataStudent'][i]
                                                            .Amount;
                                                        var email = response['dataStudent'][i].GST;

                                                        var tr_str = "<tr>" +
                                                            "<td align='center'>" + username +
                                                            "</td>" +
                                                            "<td align='center'>" + name + "</td>" +
                                                            "<td align='center'>" + email +
                                                            "</td>" +
                                                            "</tr>";

                                                        $("#userTableGeneralStudent tbody").append(
                                                            tr_str);
                                                    }
                                                } else {
                                                    var tr_str = "<tr>" +
                                                        "<td align='center' colspan='4'>No record found.</td>" +
                                                        "</tr>";

                                                    $("#userTableGeneralStudent tbody").append(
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
                        <table id="customDatatableInvoiceStudent"
                            class="table table-striped table-nowrap custom-table mb-0 customDatatableInvoiceStudent">
                            <thead>
                                <th></th>
                                <th>Invoice ID</th>
                                <th>Invoice Date</th>
                                <th>Description</th>
                                <th>Total Amount</th>
                                <th>Discount</th>
                                <th>Final Amount</th>
                                <th>Status</th>
                                <th>Outstanding Amount</th>
                                <th></th>
                            </thead>
                            <tbody>
                                @foreach ($invoiceGeneralStudent as $row)
                                    <tr>
                                        <td></td>
                                        <td> <span id="GeneralIdStudent">{{ $row['invoiceId'] }}
                                            </span> </td>
                                        <td>{{ $row['invoiceDate'] }}</td>
                                        <td class='has-detailsGeneralStudent'>
                                            <span class="detailsGeneralStudent">
                                                <table id="userTableGeneralStudent" style='border-collapse: collapse;'>
                                                    <thead>
                                                        <th>Description</th>
                                                        <th>Quote Amount ($)</th>
                                                        <th>GST ($)</th>
                                                    </thead>
                                                    <tbody>

                                                    </tbody>
                                                </table>
                                            </span>
                                            <iconify-icon icon="emojione-monotone:letter-i">
                                            </iconify-icon> &nbsp;{{ $row['description'] }}

                                        </td>
                                        <td>{{ $row['subTotal'] }} </td>
                                        <td>{{ $row['gstTotal'] }} </td>
                                        <td>{{ $row['finalTotal'] }} </td>
                                        <td id="statOutPaymentStudent">{{ $row['status'] }}</td>
                                        <td class="outstandingAmountChangeInvoiceStudent">
                                            {{ $row['outstandingAmount'] }} &nbsp; <button type="button"
                                                class="btn btn-success btn-sm addPaymentsGeneralButtonStudent"
                                                id="addPaymentsGeneralButtonStudent" data-bs-toggle="modal"
                                                data-bs-target="#addPaymentsGeneralStudent">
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
                                                        class="dropdown-item edit-branch viewClientPaymentClassSt"
                                                        id="" data-bs-toggle="modal"
                                                        onclick="viewClientPaymentSt()"
                                                        data-bs-target="#edit_contactsGeneral">View
                                                        Payments</button>
                                                    <a href="" target="_blank"
                                                        class="dropdown-item printInvGeneralSt"
                                                        id="printInvGeneralSt{{ $row['invoiceId'] }}">
                                                        Print Invoice
                                                    </a>
                                                    {{-- <button type="button" class="dropdown-item deleteuserGeneral"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deletemodalGeneral">Download
                                                        Invoice(PDF)</button> --}}
                                                    <!--<button type="button" class="dropdown-item deleteuserGeneral"-->
                                                    <!--    data-bs-toggle="modal" data-bs-target="#deletemodalGeneral">Mail-->
                                                    <!--    Invoice</button>-->
                                                    <button type="button" class="dropdown-item editClientInvGenSt"
                                                        data-bs-toggle="modal" data-bs-target="#">Edit
                                                        Invoice</button>
                                                    <button type="button" class="dropdown-item deletemodalGenSt"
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
                <script>
                    $(document).ready(function() {
                        $('.printInvGeneralSt').click(function() {
                            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                            var id = 'printInvGeneralSt' + spanValue;
                            id = id.replace(/\s+/g, '');
                            spanValue = Number(spanValue);
                            var strLink = "/printInvoiceFromTableSt/{{ $clientId }}/" + spanValue;
                            document.getElementById(id).setAttribute("href", strLink);
                        });
                    });
                </script>

                <style>
                    .has-detailsGeneralStudent {
                        position: relative;
                    }

                    .detailsGeneralStudent {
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
                        assignPaymentsStudent();
                        $('.customDatatablePaymentStudent').DataTable({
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
                                $('.assignInvoiceToPaymentStudent').click(function() {
                                    var paymentId = $(this).closest("tr").find('td:eq(1)').text();
                                    var payAmtGen = $(this).closest("tr").find('td:eq(3)').text();
                                    $.ajax({
                                        type: 'GET',
                                        url: '/assignInvoiceGeneralPaymentStudent/' +
                                            {{ $clientId }},
                                        dataType: 'json',
                                        success: function(response) {
                                            $('#idPaymentStudent').val(paymentId);
                                            $('#payAmtGenStu').val(payAmtGen);
                                            var len = 0;
                                            if (response['statusdataStudent'] != null) {
                                                len = response['statusdataStudent'].length;
                                            }
                                            if (len > 0) {
                                                for (var i = 0; i < len; i++) {
                                                    var inv_id = response['statusdataStudent'][
                                                        i
                                                    ].invoiceId;
                                                    var inv_amount = response[
                                                            'statusdataStudent'][i]
                                                        .outstandingAmount;
                                                    $("#invoiceIdPaymentStatusStudent").append(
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
                        assignPaymentsStudent();
                    });

                    function assignPaymentsStudent() {
                        $('#customDatatablePaymentStudent tbody tr').each(function(i, element) {
                            var html = $(this).closest("tr").find('td:eq(6)').text();
                            if (html.trim() == 'Uninvoiced') {

                                $(this).closest("tr").find('.assignInvoicePaymentButtonStudent').show();
                            } else {
                                $(this).closest("tr").find('.assignInvoicePaymentButtonStudent').hide();
                            }
                        });
                    }
                </script>
                <script>
                    $(document).ready(function() {
                        $('#changeStatusFormPaymentStudent').click(function() {
                            var str = $("#invoiceIdPaymentStatusStudent option:selected").text();
                            var arr = str.split(' ');
                            $('#invoiceIdForStatusInputStudent').val(arr[3]);
                            $('#outStandingForStatusInputStudent').val(arr[6]);
                        });
                        $('#invoiceIdPaymentStatusStudent').on('change', function() {
                            // $("#invoiceIdPaymentStatus").select(function() {
                            var str = $("#invoiceIdPaymentStatusStudent option:selected").text();
                            var arr = str.split(' ');
                            $('#invoiceIdForStatusInputStudent').val(arr[3]);
                            $('#outStandingForStatusInputStudent').val(arr[6]);
                            // });
                        });
                    });
                </script>
                <script>
                    // For Add Contact Validation Ends Here

                    $(document).ready(function() {
                        //for fetching client data using ajax

                        $(document).on("keyup", '.paymentFeeGeneralStudent', function() {
                            var out_amount = 0;
                            var paying_amount = 0;
                            var total_amount = 0;
                            out_amount = parseFloat($('#outstandingAmountForUpdateStudent').val());
                            paying_amount = parseFloat($('#paymentAmountGeneralStudent').val());
                            if ($('#paymentAmountGeneralStudent').val != '' || $('#paymentAmountGeneralStudent').val !=
                                null) {

                                total_amount = parseFloat(out_amount - paying_amount);
                            } else {
                                total_amount = out_amount;
                            }
                            $('#remainingAmountStudent').val(total_amount.toFixed(2));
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
                                data-bs-target="#addPaymentsGeneralStudentPayOnly">Add
                                Payment</button></span>
                    </h5>

                    <div class="table-responsive">
                        <table id="customDatatablePaymentStudent"
                            class="table table-striped table-nowrap custom-table mb-0 customDatatablePaymentStudent">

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
                                @foreach ($paymentClientStudent as $row)
                                    <tr>
                                        <td></td>
                                        <td> {{ $row['id'] }} </td>
                                        <td>{{ $row['paymentDate'] }}</td>
                                        <td>{{ $row['paymentAmount'] }} </td>
                                        <td>{{ $row['paymentMethod'] }} </td>
                                        <td>{{ $row['paymentType'] }} </td>
                                        <td>{{ $row['invoiceId'] }} </td>
                                        <td class="assignInvoiceToPaymentStudent">
                                            <button type="button"
                                                class="btn btn-success btn-sm assignInvoicePaymentButtonStudent"
                                                id="assignInvoicePaymentButtonStudent" data-bs-toggle="modal"
                                                data-bs-target="#stageChangeGeneralPaymentStudent">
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
                                                        class="dropdown-item printPayGenSt"
                                                        id="printPayGenSt{{ $row['id'] }}">
                                                        View Receipt
                                                    </a>
                                                    <!--<button type="button" value="{{ $row['id'] }}"-->
                                                    <!--    class="dropdown-item " data-bs-toggle="modal"-->
                                                    <!--    data-bs-target="#">Mail-->
                                                    <!--    Receipt</button>-->
                                                    <button type="button"
                                                        class="dropdown-item edit-branch editPayGenSt"
                                                        id="add-editPayGen" data-bs-toggle="modal"
                                                        data-bs-target="#editPayGenSt">
                                                        Edit
                                                    </button>
                                                    <button type="button" value="{{ $row['id'] }}"
                                                        class="dropdown-item deletePayGenSt" data-bs-toggle="modal"
                                                        data-bs-target="#deletePayGenSt">Delete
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

                            $(document).on("keyup", '.paymentFeeGeneralStudentFuture', function() {
                                var out_amount = 0;
                                var paying_amount = 0;
                                var total_amount = 0;
                                out_amount = parseFloat($('#outstandingAmountForUpdateStudentFuture').val());
                                paying_amount = parseFloat($('#paymentAmountGeneralStudentFuture').val());
                                if ($('#paymentAmountGeneralStudentFuture').val != '' || $(
                                        '#paymentAmountGeneralStudentFuture').val !=
                                    null) {

                                    total_amount = parseFloat(out_amount - paying_amount);
                                } else {
                                    total_amount = out_amount;
                                }
                                $('#remainingAmountStudentFuture').val(total_amount.toFixed(2));
                            });
                        });
                    </script>

                    <script>
                        $(document).ready(function() {
                            calculatStudentFuture();
                        });

                        function calculatStudentFuture() {
                            $('#customDatatableInvoiceStudentFuture tbody tr').each(function(i, element) {
                                var html = $(this).closest("tr").find('td:eq(6)').text();
                                if (html.trim() == 'Paid') {

                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudentFuture').hide();
                                }
                                if (html.trim() == 'Outstanding') {
                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudentFuture').show();
                                }
                            });
                        }
                    </script>
                    <style>
                        .has-detailsGeneralStudentFuture {
                            position: relative;
                        }

                        .detailsGeneralStudentFuture {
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
                            $('.detailsGeneralStudentFuture').hide();
                            $('.has-detailsGeneralStudentFuture').hover(function() {
                                $('.detailsGeneralStudentFuture').hide();
                            });


                            $(".has-detailsGeneralStudentFuture").click(function() {
                                if ($(this).find("> .detailsGeneralStudentFuture").css('display') == 'none') {
                                    $(this).find("> .detailsGeneralStudentFuture").show();
                                } else {
                                    $(this).find("> .detailsGeneralStudentFuture").hide();
                                }
                            });
                        });
                        //for reopen leads
                    </script>
                    <script>
                        $(document).ready(function() {
                            $('.hideme').hide();
                            $('.customDatatableInvoiceStudentFuture').DataTable({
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
                                    $('.outstandingAmountChangeInvoiceStudentFuture').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/outstandingAmountChangeInvoiceStudentFuture/' +
                                                spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                $('#invoiceIdForPaymentStudentFuture').val(response
                                                    .outstandingAmountChangeStudentFuture
                                                    .invoiceId);
                                                $('#outstandingAmountForUpdateStudentFuture').val(
                                                    response
                                                    .outstandingAmountChangeStudentFuture
                                                    .outstandingAmount);
                                                $('#paymentAmountGeneralStudentFuture').val(response
                                                    .outstandingAmountChangeStudentFuture
                                                    .outstandingAmount);
                                                $('#remainingAmountStudentFuture').val('0.00');
                                            }
                                        });
                                    });
                                    $('.has-detailsGeneralStudentFuture').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/descriptionHoverClientGeneralStudentFuture/' +
                                                spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                var len = 0;
                                                $('#userTableGeneralStudentFuture tbody')
                                                    .empty(); // Empty <tbody>
                                                if (response['dataStudentFuture'] != null) {
                                                    len = response['dataStudentFuture'].length;
                                                }
                                                if (len > 0) {
                                                    for (var i = 0; i < len; i++) {
                                                        var username = response['dataStudentFuture']
                                                            [i]
                                                            .description;
                                                        var name = response['dataStudentFuture'][i]
                                                            .Amount;
                                                        var email = response['dataStudentFuture'][i]
                                                            .GST;

                                                        var tr_str = "<tr>" +
                                                            "<td align='center'>" + username +
                                                            "</td>" +
                                                            "<td align='center'>" + name + "</td>" +
                                                            "<td align='center'>" + email +
                                                            "</td>" +
                                                            "</tr>";

                                                        $("#userTableGeneralStudentFuture tbody")
                                                            .append(
                                                                tr_str);
                                                    }
                                                } else {
                                                    var tr_str = "<tr>" +
                                                        "<td align='center' colspan='4'>No record found.</td>" +
                                                        "</tr>";

                                                    $("#userTableGeneralStudentFuture tbody")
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
                        <table id="customDatatableInvoiceStudentFuture"
                            class="table table-striped table-nowrap custom-table mb-0 customDatatableInvoiceStudentFuture">
                            <thead>
                                <th></th>
                                <th>Invoice ID</th>
                                <th>Invoice Date</th>
                                <th>Description</th>
                                <th>Total Amount</th>
                                <th>Total GST</th>
                                <th>Status</th>
                                <th>Outstanding Amount</th>
                                <th></th>
                            </thead>
                            <tbody>
                                @foreach ($invoiceClientFuture as $row)
                                    <tr>
                                        <td></td>
                                        <td> <span id="GeneralIdStudentFuture">{{ $row['invoiceId'] }}
                                            </span> </td>
                                        <td>{{ $row['invoiceDate'] }}</td>
                                        <td class='has-detailsGeneralStudentFuture'>
                                            <span class="detailsGeneralStudentFuture">
                                                <table id="userTableGeneralStudentFuture"
                                                    style='border-collapse: collapse;'>
                                                    <thead>
                                                        <th>Description</th>
                                                        <th>Quote Amount ($)</th>
                                                        <th>GST ($)</th>
                                                    </thead>
                                                    <tbody>

                                                    </tbody>
                                                </table>
                                            </span>
                                            <iconify-icon icon="emojione-monotone:letter-i">
                                            </iconify-icon> &nbsp;{{ $row['description'] }}

                                        </td>
                                        <td>{{ $row['finalTotal'] }} </td>
                                        <td>{{ $row['gstTotal'] }} </td>
                                        <td id="statOutPaymentStudentFuture">{{ $row['status'] }}</td>
                                        <td class="outstandingAmountChangeInvoiceStudentFuture">
                                            {{ $row['outstandingAmount'] }} &nbsp; <button type="button"
                                                class="btn btn-success btn-sm addPaymentsGeneralButtonStudentFuture"
                                                id="addPaymentsGeneralButtonStudentFuture" data-bs-toggle="modal"
                                                data-bs-target="#addPaymentsGeneralStudentFuture">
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
                                                        class="dropdown-item edit-branch viewClientPaymentClassSt"
                                                        id="" data-bs-toggle="modal"
                                                        onclick="viewClientPaymentSt()"
                                                        data-bs-target="#edit_contactsGeneral">View
                                                        Payments</button>
                                                    <a href="" target="_blank"
                                                        class="dropdown-item printInvGeneralSt"
                                                        id="printInvGeneralSt{{ $row['invoiceId'] }}">
                                                        Print Invoice
                                                    </a>
                                                    {{-- <button type="button" class="dropdown-item deleteuserGeneral"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#deletemodalGeneral">Download
                                                            Invoice(PDF)</button> --}}
                                                    <!--<button type="button" class="dropdown-item deleteuserGeneral"-->
                                                    <!--    data-bs-toggle="modal"-->
                                                    <!--    data-bs-target="#deletemodalGeneral">Mail-->
                                                    <!--    Invoice</button>-->
                                                    <button type="button" class="dropdown-item editClientInvGenSt"
                                                        data-bs-toggle="modal" data-bs-target="#">Edit
                                                        Invoice</button>
                                                    <button type="button" class="dropdown-item deletemodalGenSt"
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
<div class="modal right fade" id="addPaymentsGeneralStudent" tabindex="-1" role="dialog" aria-modal="true">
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
                            action="/clientViewPaymentAddGeneralStudent/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <table style="width: 100%" id="insertAndDeleteTablePaymentGeneralStudent">
                                <div class="form-group row">
                                    <tr>
                                        <td style="width: 15%">
                                            <div class="input-group mb-3">
                                                <span style="font-size: 13px;"> <b>Applications</b>
                                                    <span class="text-danger">*</span> </span>
                                            </div>
                                        </td>
                                        <td style="width: 45%">
                                            <div class="input-group mb-3">
                                                <select class="form-control" id="payGenAppSt" name="payGenAppSt"
                                                    required>
                                                    @foreach ($payOptionViewSt as $payOptionViewSt)
                                                        <option value="{{ $payOptionViewSt->id }}">
                                                            {{ $payOptionViewSt->name }},
                                                            {{ $payOptionViewSt->course }},
                                                            {{ 'AP' . sprintf('%04d', $payOptionViewSt->id) }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </td>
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
                                                    name="paymentDateGeneralStudent" value="<?php echo date('Y-m-d'); ?>"
                                                    required />
                                            </div>
                                        </td>
                                    </tr>
                                </div>
                            </table>
                            <h4></h4>
                            <!--  Bootstrap table-->
                            <div class="row">
                                <div class="col-md-12">

                                    <table style="width: 100%" id="insertAndDeleteTablePaymentGeneralStudent">
                                        <div class="form-group row">
                                            <input type="hidden" name="invoiceIdForPaymentStudent"
                                                id="invoiceIdForPaymentStudent" value="Uninvoiced">
                                            <input type="hidden" name="outstandingAmountForUpdateStudent"
                                                id="outstandingAmountForUpdateStudent" value="Nothing">
                                            <input type="hidden" name="remainingAmountStudent"
                                                id="remainingAmountStudent">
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
                                                        <input type="text" name='paymentAmountGeneralStudent'
                                                            placeholder='Enter Amount'
                                                            id="paymentAmountGeneralStudent"
                                                            class="form-control paymentFeeGeneralStudent"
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
                                                        <input type="text" name='paymentMethodGeneralStudent'
                                                            placeholder='Enter Payment Method'
                                                            id="paymentMethodGeneralStudent" class="form-control"
                                                            required />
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

                                                        <select class="form-control" name="paymentTypeGeneralStudent"
                                                            id="paymentTypeGeneralStudent" required>
                                                            <option value="">Select Payment
                                                                Type</option>
                                                            <option value="Client to Company">
                                                                Client to Company
                                                            </option>
                                                            <option value="Company to Client">
                                                                Company to Client
                                                            </option>
                                                            <option value="Client to Company">
                                                                Client to College
                                                            </option>
                                                            <option value="Company to Client">
                                                                College to Client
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
                                                        <textarea rows="5" name="paymentDescriptionGeneralStudent" class="form-control" style="resize: none;"
                                                            placeholder="Description" id="descriptionGeneralStudent" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="generalSavePaymentStudent"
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
<div class="modal right fade" id="addPaymentsGeneralStudentPayOnly" tabindex="-1" role="dialog"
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
                            action="/clientViewPaymentAddGeneralStudentPayOnly/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <table style="width: 100%" id="insertAndDeleteTablePaymentGeneralStudentPO">
                                <div class="form-group row">
                                    <tr>
                                        <td style="width: 15%">
                                            <div class="input-group mb-3">
                                                <span style="font-size: 13px;"> <b>Applications</b>
                                                    <span class="text-danger">*</span> </span>
                                            </div>
                                        </td>
                                        <td style="width: 45%">
                                            <div class="input-group mb-3">
                                                <select class="form-control" id="payGenAppPayOnlySt" name="payGenAppPayOnlySt"
                                                    required>
                                                    @foreach ($payOptionViewa as $payOptionViewa)
                                                        <option value="{{ $payOptionViewa->id }}">
                                                            {{ $payOptionViewa->name }},
                                                            {{ $payOptionViewa->course }},
                                                            {{ 'AP' . sprintf('%04d', $payOptionViewa->id) }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </td>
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
                                                    id="paymentDateGeneralStudentPO"
                                                    name="paymentDateGeneralStudentPO" value="<?php echo date('Y-m-d'); ?>"
                                                    required />
                                            </div>
                                        </td>
                                    </tr>
                                </div>
                            </table>
                            <h4></h4>
                            <!--  Bootstrap table-->
                            <div class="row">
                                <div class="col-md-12">

                                    <table style="width: 100%" id="insertAndDeleteTablePaymentGeneralStudent">
                                        <div class="form-group row">
                                            <input type="hidden" name="iddPOSt" id="iddPOSt" value="Uninvoiced">
                                            <input type="hidden" name="paymentInvoiceIdPOSt"
                                                id="paymentInvoiceIdPOSt" value="Uninvoiced">
                                            <input type="hidden" name="invoiceIdForPaymentStudentPO"
                                                id="invoiceIdForPaymentStudentPO" value="Uninvoiced">
                                            <input type="hidden" name="outstandingAmountForUpdateStudentPO"
                                                id="outstandingAmountForUpdateStudentPO" value="Nothing">
                                            <input type="hidden" name="remainingAmountStudentPO"
                                                id="remainingAmountStudentPO">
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
                                                        <input type="text" name='paymentAmountGeneralStudentPO'
                                                            placeholder='Enter Amount'
                                                            id="paymentAmountGeneralStudentPO"
                                                            class="form-control paymentFeeGeneralStudentPO"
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
                                                        <input type="text" name='paymentMethodGeneralStudentPO'
                                                            placeholder='Enter Payment Method'
                                                            id="paymentMethodGeneralStudentPO" class="form-control"
                                                            required />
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
                                                            name="paymentTypeGeneralStudentPO"
                                                            id="paymentTypeGeneralStudentPO" required>
                                                            <option value="">Select Payment
                                                                Type</option>
                                                            <option value="Client to Company">
                                                                Client to Company
                                                            </option>
                                                            <option value="Company to Client">
                                                                Company to Client
                                                            </option>
                                                            <option value="Client to Company">
                                                                Client to College
                                                            </option>
                                                            <option value="Company to Client">
                                                                College to Client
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
                                                        <textarea rows="5" name="paymentDescriptionGeneralStudentPO" class="form-control" style="resize: none;"
                                                            placeholder="Description" id="descriptionGeneralStudentPO" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="generalSavePaymentStudent"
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
<div class="modal" id="stageChangeGeneralPaymentStudent" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <form action="/changeStatusForPaymentStudent/{{ $clientId }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <h4>Assign Invoice</h4>
                            <div class="form-group row">
                                <div class="alert alert-warning" role="alert">
                                    Create Invoice First if Empty!
                                </div>
                                <div class="col-sm-12">
                                    <label class="col-form-label">Invoice</label>
                                    <input type="hidden" name="idPaymentStudent" id="idPaymentStudent">
                                    <input type="hidden" name="invoiceIdForStatusInputStudent"
                                        id="invoiceIdForStatusInputStudent">
                                    <input type="hidden" name="outStandingForStatusInputStudent"
                                        id="outStandingForStatusInputStudent">
                                    <input type="hidden" name="payAmtGenStu" id="payAmtGenStu">
                                    <select class="form-control" id="invoiceIdPaymentStatusStudent"
                                        name="invoiceIdPaymentStatusStudent">
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="changeStatusFormPaymentStudent"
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
<div class="modal right fade" id="addInvoicesGeneralStudent" tabindex="-1" role="dialog" aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center">Add Invoice</h4>
                <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <form method="POST"
                            action="/clientViewAccountAddGenralStudent/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="form-group row">
                                <input type="hidden" name="quoteIdDataSt" id="quoteIdDataSt">
                                <input type="hidden" name="invoiceGeneralHiddenSt" id="invoiceGeneralHiddenSt">
                                <div class="col-sm-4">
                                    <label class="col-form-label"> Applications <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control" id="invoiceApplicationStud"
                                        name="invoiceApplicationStud" required>
                                        
                                        @foreach($aap as $aap)
                                            <option value="{{$aap->id}}">{{$aap->name}}, {{$aap->course}}, {{"AP".sprintf('%04d',$aap->id)}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <label class="col-form-label"> Invoice Date <span class="text-danger">*</span>
                                    </label>
                                    <input class="form-control" type="date" name="invoiceDateGeneralStudent"
                                        id="invoiceDateGeneralStudent" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-sm-4">
                                    <label class="col-form-label"> Due Date <span class="text-danger">*</span>
                                    </label>
                                    <input class="form-control" type="date" name="invoiceDueDateGeneralStudent"
                                        id="invoiceDueDateGeneralStudent" value="{{ old('dob') }}" required>
                                </div>
                            </div>
                            <h4></h4>
                            <!--  Bootstrap table-->
                            <div class="row">
                                <div class="col-md-12">
                                    <table style="width:100%" id="insertAndDeleteTableGeneralStudent">

                                        <div class="form-group row">
                                            <thead>
                                                <th style="width:5%">#</th>
                                                <th style="width: 35%; text-align: center">Description</th>
                                                <th style="width: 25%;text-align: center">Amount</th>
                                                {{-- <th style="width: 35%;text-align: center">GST</th> --}}
                                            </thead>
                                            <tr>
                                                <td>
                                                    <div class="input-group mb-3 counterVarStudent">
                                                        1
                                                    </div>

                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <input type="text" class="form-control"
                                                            name="invoicedescriptionGeneralStudent[]"
                                                            placeholder="Enter Description"
                                                            aria-label="descriptionGeneralStudent"
                                                            aria-describedby="basic-addon1GeneralStudent" required>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control">$</span>
                                                        </div>
                                                        <input type="text" name='amountGeneralStudent[]'
                                                            placeholder='Enter Amount' id="amountGeneralStudent_0"
                                                            class="form-control feeGeneralStudent" step="0.00"
                                                            min="0" value="" autocomplete="off"
                                                            required />
                                                    </div>
                                                </td>
                                                {{-- <td>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control">$</span>
                                                        </div>
                                                        <input type="text" placeholder="10% of Amount"
                                                            class="form-control gst_valGeneralStudent"
                                                            name="gst_valGeneralStudent[]"
                                                            id="gst_valGeneralStudent_0" readonly>
                                                        <div class="input-group-append">
                                                            <span class="input-group-text form-control">GST &nbsp;
                                                                <label class="container-checkbox">
                                                                    <input type="hidden" name="gstGeneralStudent[]"
                                                                        class="gst1GeneralStudent form-control"
                                                                        value="off">
                                                                    <input type="checkbox" name='gst1GeneralStudent[]'
                                                                        class="gstGeneralStudent" />
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td> --}}
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="modal-header">

                            </div>
                            <div style="margin-bottom: 20px;">

                            </div>
                            <div>
                                <table>
                                    <tr>
                                        <td style="width: 25%"></td>
                                        <td style="width: 30%"></td>
                                        <td style="width: 10%">
                                            <div class="input-group mb-3">
                                                <span style="font-size: 13px"> <b>Sub Total</b> </span>
                                            </div>
                                        </td>
                                        <td style="width: 35%">
                                            <div class="float-right">
                                                <div class="input-group mb-3">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text form-control">$</span>
                                                    </div>
                                                    <input type="number" name='sub_totalGeneralStudent'
                                                        placeholder='0.00' class="form-control"
                                                        id="sub_totalGeneralStudent" readonly />
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 25%"></td>
                                        <td style="width: 30%"></td>
                                        <td style="width: 10%">
                                            <div class="input-group mb-3">
                                                <span style="font-size: 13px"> <b>Discount</b> </span>
                                            </div>
                                        </td>
                                        <td style="width: 35%">
                                            <div class="float-right">
                                                <div class="input-group mb-3">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text form-control">$</span>
                                                    </div>
                                                    <input type="number" name='tax_amountGeneralStudent'
                                                        id="tax_amountGeneralStudent" placeholder='0.00'
                                                        class="form-control discountAmt" />
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 25%"></td>
                                        <td style="width: 30%"></td>
                                        <td style="width: 10%">
                                            <div class="input-group mb-3">
                                                <span style="font-size: 13px"> <b>Final Total</b> </span>
                                            </div>
                                        </td>
                                        <td style="width: 35%">
                                            <div class="float-right">
                                                <div class="input-group mb-3">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text form-control">$</span>
                                                    </div>
                                                    <input type="number" name='total_amountGeneralStudent'
                                                        id="total_amountGeneralStudent" placeholder='0.00'
                                                        class="form-control" readonly />
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                </table>
                            </div>
                            <!-- Add rows button-->
                            <div class="py-3">
                                <a class="border-0 btn btn-secondary btn-gradient-primary btn-rounded"
                                    id="insertRowGeneralStudent" href="#">Add new
                                    row</a>
                                <span style="text-align: right; right: 0">
                                    <a class="border-0 btn btn-secondary btn-gradient-primary btn-rounded"
                                        id="deleteRowGeneralStudent" href="#">Delete
                                        row</a>
                                </span>

                            </div>
                            <div class="text-center py-3">
                                <button type="submit"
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
<div class="modal right fade" id="addPaymentsGeneralStudentFuture" tabindex="-1" role="dialog" aria-modal="true">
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
                            action="/clientViewPaymentAddGeneralStudentFuture/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <table style="width: 100%" id="insertAndDeleteTablePaymentGeneralStudentFuture">
                                <div class="form-group row">
                                    <tr>
                                        <td style="width: 15%">
                                            <div class="input-group mb-3">
                                                <span style="font-size: 13px;"> <b>Applications</b>
                                                    <span class="text-danger">*</span> </span>
                                            </div>
                                        </td>
                                        <td style="width: 45%">
                                            <div class="input-group mb-3">
                                                <select class="form-control" id="payGenAppFutSt" name="payGenAppFutSt"
                                                    required>
                                                    @foreach ($payOptionViewb as $payOptionViewSt)
                                                        <option value="{{ $payOptionViewSt->id }}">
                                                            {{ $payOptionViewSt->name }},
                                                            {{ $payOptionViewSt->course }},
                                                            {{ 'AP' . sprintf('%04d', $payOptionViewSt->id) }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </td>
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
                                                    name="paymentDateGeneralStudentFuture" value="<?php echo date('Y-m-d'); ?>"
                                                    required />
                                            </div>
                                        </td>
                                    </tr>
                                </div>
                            </table>
                            <h4></h4>
                            <!--  Bootstrap table-->
                            <div class="row">
                                <div class="col-md-12">

                                    <table style="width: 100%" id="insertAndDeleteTablePaymentGeneralStudentFuture">
                                        <div class="form-group row">
                                            <input type="hidden" name="invoiceIdForPaymentStudentFuture"
                                                id="invoiceIdForPaymentStudentFuture" value="Uninvoiced">
                                            <input type="hidden" name="outstandingAmountForUpdateStudentFuture"
                                                id="outstandingAmountForUpdateStudentFuture" value="Nothing">
                                            <input type="hidden" name="remainingAmountStudentFuture"
                                                id="remainingAmountStudentFuture">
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
                                                        <input type="text" name='paymentAmountGeneralStudentFuture'
                                                            placeholder='Enter Amount'
                                                            id="paymentAmountGeneralStudentFuture"
                                                            class="form-control paymentFeeGeneralStudentFuture"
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
                                                        <input type="text" name='paymentMethodGeneralStudentFuture'
                                                            placeholder='Enter Payment Method'
                                                            id="paymentMethodGeneralStudentFuture"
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
                                                            name="paymentTypeGeneralStudentFuture"
                                                            id="paymentTypeGeneralStudentFuture" required>
                                                            <option value="">Select Payment
                                                                Type</option>
                                                            <option value="Client to Company">
                                                                Client to Company
                                                            </option>
                                                            <option value="Company to Client">
                                                                Company to Client
                                                            </option>
                                                            <option value="Client to Company">
                                                                Client to College
                                                            </option>
                                                            <option value="Company to Client">
                                                                College to Client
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
                                                        <textarea rows="5" name="paymentDescriptionGeneralStudentFuture" class="form-control" style="resize: none;"
                                                            placeholder="Description" id="descriptionGeneralStudentFuture" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="generalSavePaymentStudentFuture"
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
{{-- create invoice ends Here --}}
<script>
    $(document).ready(function() {
        $('#insertAndDeleteTableGeneralStudent tbody').on('keyup change', function() {
            calcGStudent();
        });
        $(function() {

            // Start counting from the third row
            var counter = 0;
            var counterVar = 0;

            $("#insertRowGeneralStudent").on("click", function(event) {
                event.preventDefault();
                var rowCounts = document.getElementById('insertAndDeleteTableGeneralStudent')
                    .rows.length;
                if (rowCounts > 0) {
                    counterVar = parseInt(rowCounts);
                } else {
                    counterVar = 1;
                }

                var newRow = $("<tr>");
                var cols = '';


                // Table columns
                cols += '<td><div class="input-group mb-3 counterVarStudent">' + counterVar +
                    '</div></td>';
                cols +=
                    '<td><div class="input-group mb-3"><input type="text" class="form-control" placeholder="Enter Description" name="invoicedescriptionGeneralStudent[]" aria-label="descriptionGeneralStudent" aria-describedby="basic-addon1GeneralStudent" required></div></td>';
                cols +=
                    '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span></div><input type="text" name="amountGeneralStudent[]" placeholder="Enter Amount" id="amountGeneralStudent_0" class="form-control feeGeneralStudent" step="0.00" min="0" value="" autocomplete="off" required/></td></div></td>';
                // cols +=
                //     '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span> </div><input type="text" placeholder="10% of Amount" class="form-control gst_valGeneralStudent" id="gst_valGeneralStudent_0" name="gst_valGeneralStudent[]" readonly><div class="input-group-append"><span class="input-group-text form-control">GST &nbsp;<label class="container-checkbox"><input type="hidden" name="gstGeneralStudent[]" class="gst1GeneralStudent form-control" value="off"><input type="checkbox" name="gst1GeneralStudent[]" class="gstGeneralStudent" /><span class="checkmark"></span></label> </span></div></div></td>';
                // Insert the columns inside a row
                newRow.append(cols);

                counterVar = counterVar + 1;
                counter = counterVar;

                // Insert the row inside a table
                $("#insertAndDeleteTableGeneralStudent").append(newRow);
                // Increase counter after each row insertion
            });
            // Remove row when delete btn is clicked
            $("#deleteRowGeneralStudent").on("click", function(event) {
                if (counter > 2) {
                    $("#insertAndDeleteTableGeneralStudent tr:eq(" + (counter - 1) + ")")
                        .remove();
                    counter--;
                    calc_totalGStudent();
                }
            });
        });
    });
    $(document).on("change", '.gstGeneralStudent', function() {

        if ($(this).is(":checked")) {
            nearestAmount = $(this).closest('tr').find('.feeGeneralStudent').val();
            gst_val = parseFloat(nearestAmount * 0.1);
            $(this).closest('tr').find('.gst_valGeneralStudent').val(gst_val.toFixed(2));
            $(this).siblings('.gst1GeneralStudent').val('on');
        } else if ($(this).not(":checked")) {
            $(this).closest('tr').find('.gst_valGeneralStudent').val('0.00');
            $(this).siblings('.gst1GeneralStudent').val('off');
        }
    });
    $(document).on("keyup", '.feeGeneralStudent', function() {
        if ($(this).closest('tr').find('.gst').is(":checked")) {
            nearestAmount = $(this).closest('tr').find('.feeGeneralStudent').val();
            gst_val = parseFloat(nearestAmount * 0.1);
            $(this).closest('tr').find('.gst_valGeneralStudent').val(gst_val.toFixed(2));
            calc_totalGStudent();
        } else if ($(this).not(":checked")) {
            $(this).closest('tr').find('.gst_valGeneralStudent').val('0.00');
            calc_totalGStudent();
        }
    });
    $(document).on("keyup", '.discountAmt', function() {
        calc_totalGStudent();

    });

    function calcGStudent() {
        $('#insertAndDeleteTableGeneralStudent tbody tr').each(function(i, element) {
            var html = $(this).html();
            if (html != '') {
                calc_totalGStudent();
            }
        });
    }

    function calc_totalGStudent() {
        total = 0;
        gst_sum = 0;
        var dis = $('#tax_amountGeneralStudent').val();
        var discount = 0;
        if (dis != '') {
            discount = parseFloat($('#tax_amountGeneralStudent').val());
        }
        $('.feeGeneralStudent').each(function() {
            if (($(this).val()) != '') {
                total += parseFloat($(this).val());
                if ($(this).closest('tr').find('.gstGeneralStudent').is(':checked')) {
                    gst_sum += parseFloat($(this).val() * 0.1);
                }
            } else {
                total += 0;
                if ($(this).closest('tr').find('.gstGeneralStudent').is(':checked')) {
                    gst_sum += parseFloat($(this).val() * 0.1);
                }
            }

        });
        $('#sub_totalGeneralStudent').val(total.toFixed(2));
        // $('#tax_amountGeneralStudent').val(gst_sum.toFixed(2));
        $('#total_amountGeneralStudent').val((total - discount).toFixed(2));
    }
</script>
