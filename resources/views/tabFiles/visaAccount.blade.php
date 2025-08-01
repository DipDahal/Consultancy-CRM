<div class="row">
    <div class="col-md-12">
        <div class="card mb-0">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title position-relative">Recent Invoice <br> <span
                            class="position-absolute top-0 end-0 "> <button
                                class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                id="add-General" data-bs-toggle="modal"
                                data-bs-target="#addInvoicesGeneralStudentVis">Create
                                Invoice</button></span>
                    </h5>
                    <script>
                        $(document).ready(function() {
                            calculatStudentVis();
                        });

                        function calculatStudentVis() {
                            $('#customDatatableInvoiceStudentVis tbody tr').each(function(i, element) {
                                var html = $(this).closest("tr").find('td:eq(6)').text();
                                if (html.trim() == 'Paid') {

                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudentVis').hide();
                                }
                                if (html.trim() == 'Outstanding') {
                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudentVis').show();
                                }
                            });
                        }
                    </script>
                    <script>
                        $(document).ready(function() {
                            //for fetching client data using ajax
                            $('.detailsGeneralStudentVis').hide();
                            $('.has-detailsGeneralStudentVis').hover(function() {
                                $('.detailsGeneralStudentVis').hide();
                            });


                            $(".has-detailsGeneralStudentVis").click(function() {
                                if ($(this).find("> .detailsGeneralStudentVis").css('display') == 'none') {
                                    $(this).find("> .detailsGeneralStudentVis").show();
                                } else {
                                    $(this).find("> .detailsGeneralStudentVis").hide();
                                }
                            });
                        });
                        //for reopen leads
                    </script>
                    <script>
                        $(document).ready(function() {
                            $('.hideme').hide();
                            $('.customDatatableInvoiceStudentVis').DataTable({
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
                                    $('.outstandingAmountChangeInvoiceStudentVis').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/outstandingAmountChangeInvoiceStudentVis/' +
                                                spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                $('#invoiceIdForPaymentStudentVis').val(response
                                                    .outstandingAmountChangeStudentVis
                                                    .invoiceId);
                                                $('#outstandingAmountForUpdateStudentVis').val(
                                                    response
                                                    .outstandingAmountChangeStudentVis
                                                    .outstandingAmount);
                                                $('#paymentAmountGeneralStudentVis').val(response
                                                    .outstandingAmountChangeStudentVis
                                                    .outstandingAmount);
                                                $('#remainingAmountStudentVis').val('0.00');
                                            }
                                        });
                                    });
                                    $('.has-detailsGeneralStudentVis').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/descriptionHoverClientGeneralStudentVis/' +
                                                spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                var len = 0;
                                                $('#userTableGeneralStudentVis tbody')
                                                    .empty(); // Empty <tbody>
                                                if (response['dataStudentVis'] != null) {
                                                    len = response['dataStudentVis'].length;
                                                }
                                                if (len > 0) {
                                                    for (var i = 0; i < len; i++) {
                                                        var username = response['dataStudentVis'][i]
                                                            .description;
                                                        var name = response['dataStudentVis'][i]
                                                            .Amount;
                                                        var email = response['dataStudentVis'][i]
                                                            .GST;

                                                        var tr_str = "<tr>" +
                                                            "<td align='center'>" + username +
                                                            "</td>" +
                                                            "<td align='center'>" + name + "</td>" +
                                                            "<td align='center'>" + email +
                                                            "</td>" +
                                                            "</tr>";

                                                        $("#userTableGeneralStudentVis tbody")
                                                            .append(
                                                                tr_str);
                                                    }
                                                } else {
                                                    var tr_str = "<tr>" +
                                                        "<td align='center' colspan='4'>No record found.</td>" +
                                                        "</tr>";

                                                    $("#userTableGeneralStudentVis tbody").append(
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
                        <table id="customDatatableInvoiceStudentVis"
                            class="table table-striped table-nowrap custom-table mb-0 customDatatableInvoiceStudentVis">
                            <thead>
                                <th></th>
                                <th>Invoice ID</th>
                                <th>Invoice Date</th>
                                <th>Visa Details</th>
                                <th>Total Amount</th>
                                <th>Total GST</th>
                                <th>Status</th>
                                <th>Outstanding Amount</th>
                                <th></th>
                            </thead>
                            <tbody>
                                @foreach ($invoiceGeneralVisa as $row)
                                    <tr>
                                        <td></td>
                                        <td> <span id="GeneralIdStudentVis">{{ $row['invoiceId'] }}
                                            </span> </td>
                                        <td>{{ $row['invoiceDate'] }}</td>
                                        <td class='has-detailsGeneralStudentVis'>
                                            <span class="detailsGeneralStudentVis">
                                                <table id="userTableGeneralStudentVis"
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
                                        <td id="statOutPaymentStudentVis">{{ $row['status'] }}</td>
                                        <td class="outstandingAmountChangeInvoiceStudentVis">
                                            {{ $row['outstandingAmount'] }} &nbsp; <button type="button"
                                                class="btn btn-success btn-sm addPaymentsGeneralButtonStudentVis"
                                                id="addPaymentsGeneralButtonStudentVis" data-bs-toggle="modal"
                                                data-bs-target="#addPaymentsGeneralStudentVis">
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
                                                        class="dropdown-item edit-branch viewClientPaymentClassVis"
                                                        id="" data-bs-toggle="modal"
                                                        onclick="viewClientPaymentVis()"
                                                        data-bs-target="#edit_contactsGeneral">View
                                                        Payments</button>
                                                    <a href="" target="_blank"
                                                        class="dropdown-item printInvGeneralSt"
                                                        id="printInvGeneralSt{{ $row['invoiceId'] }}">
                                                        Print Invoice
                                                    </a>
                                                    <!--{{-- <button type="button" class="dropdown-item deleteuserGeneral"-->
                                                    <!--    data-bs-toggle="modal"-->
                                                    <!--    data-bs-target="#deletemodalGeneral">Download-->
                                                    <!--    Invoice(PDF)</button> --}}-->
                                                    <!--<button type="button" class="dropdown-item deleteuserGeneral"-->
                                                    <!--    data-bs-toggle="modal" data-bs-target="#deletemodalGeneral">Mail-->
                                                    <!--    Invoice</button>-->
                                                    <button type="button" class="dropdown-item editClientInvGenStVisa"
                                                        data-bs-toggle="modal" data-bs-target="#deletemodalGeneral">Edit
                                                        Invoice</button>
                                                    <button type="button" class="dropdown-item deletemodalGenStVisa"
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
                        $('.printInvGeneralStVis').click(function() {
                            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                            var id = 'printInvGeneralStVis' + spanValue;
                            id = id.replace(/\s+/g, '');
                            spanValue = Number(spanValue);
                            var strLink = "/printInvoiceFromTableStVis/{{ $clientId }}/" + spanValue;
                            document.getElementById(id).setAttribute("href", strLink);
                        });
                    });
                </script>

                <style>
                    .has-detailsGeneralStudentVis {
                        position: relative;
                    }

                    .detailsGeneralStudentVis {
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
                        assignPaymentsStudentVis();
                        $('.customDatatablePaymentStudentVis').DataTable({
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
                                $('.assignInvoiceToPaymentStudentVis').click(function() {
                                    var paymentId = $(this).closest("tr").find('td:eq(1)').text();
                                    var payAmtGen = $(this).closest("tr").find('td:eq(3)').text();
                                    $.ajax({
                                        type: 'GET',
                                        url: '/assignInvoiceGeneralPaymentStudentVis/' +
                                            {{ $clientId }},
                                        dataType: 'json',
                                        success: function(response) {
                                            $('#idPaymentStudentVis').val(paymentId);
                                            $('#payAmtGenStuVis').val(payAmtGen);
                                            var len = 0;
                                            if (response['statusdataStudentVis'] != null) {
                                                len = response['statusdataStudentVis'].length;
                                            }
                                            if (len > 0) {
                                                for (var i = 0; i < len; i++) {
                                                    var inv_id = response[
                                                        'statusdataStudentVis'][
                                                        i
                                                    ].invoiceId;
                                                    var inv_amount = response[
                                                            'statusdataStudentVis'][i]
                                                        .outstandingAmount;
                                                    $("#invoiceIdPaymentStatusStudentVis")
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
                        assignPaymentsStudentVis();
                    });

                    function assignPaymentsStudentVis() {
                        $('#customDatatablePaymentStudentVis tbody tr').each(function(i, element) {
                            var html = $(this).closest("tr").find('td:eq(6)').text();
                            if (html.trim() == 'Uninvoiced') {

                                $(this).closest("tr").find('.assignInvoicePaymentButtonStudentVis').show();
                            } else {
                                $(this).closest("tr").find('.assignInvoicePaymentButtonStudentVis').hide();
                            }
                        });
                    }
                </script>
                <script>
                    $(document).ready(function() {
                        $('#changeStatusFormPaymentStudentVis').click(function() {
                            var str = $("#invoiceIdPaymentStatusStudentVis option:selected").text();
                            var arr = str.split(' ');
                            $('#invoiceIdForStatusInputStudentVis').val(arr[3]);
                            $('#outStandingForStatusInputStudentVis').val(arr[6]);
                        });
                        $('#invoiceIdPaymentStatusStudentVis').on('change', function() {
                            // $("#invoiceIdPaymentStatus").select(function() {
                            var str = $("#invoiceIdPaymentStatusStudentVis option:selected").text();
                            var arr = str.split(' ');
                            $('#invoiceIdForStatusInputStudentVis').val(arr[3]);
                            $('#outStandingForStatusInputStudentVis').val(arr[6]);
                            // });
                        });
                    });
                </script>
                <script>
                    // For Add Contact Validation Ends Here

                    $(document).ready(function() {
                        //for fetching client data using ajax

                        $(document).on("keyup", '.paymentFeeGeneralStudentVis', function() {
                            var out_amount = 0;
                            var paying_amount = 0;
                            var total_amount = 0;
                            out_amount = parseFloat($('#outstandingAmountForUpdateStudentVis').val());
                            paying_amount = parseFloat($('#paymentAmountGeneralStudentVis').val());
                            if ($('#paymentAmountGeneralStudentVis').val != '' || $('#paymentAmountGeneralStudentVis')
                                .val !=
                                null) {

                                total_amount = parseFloat(out_amount - paying_amount);
                            } else {
                                total_amount = out_amount;
                            }
                            $('#remainingAmountStudentVis').val(total_amount.toFixed(2));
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
                                data-bs-target="#addPaymentsGeneralStudentVisPayOnly">Add
                                Payment</button></span>
                    </h5>

                    <div class="table-responsive">
                        <table id="customDatatablePaymentStudentVis"
                            class="table table-striped table-nowrap custom-table mb-0 customDatatablePaymentStudentVis">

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
                                @foreach ($paymentClientVisa as $row)
                                    <tr>
                                        <td></td>
                                        <td> {{ $row['id'] }} </td>
                                        <td>{{ $row['paymentDate'] }}</td>
                                        <td>{{ $row['paymentAmount'] }} </td>
                                        <td>{{ $row['paymentMethod'] }} </td>
                                        <td>{{ $row['paymentType'] }} </td>
                                        <td>{{ $row['invoiceId'] }} </td>
                                        <td class="assignInvoiceToPaymentStudentVis">
                                            <button type="button"
                                                class="btn btn-success btn-sm assignInvoicePaymentButtonStudentVis"
                                                id="assignInvoicePaymentButtonStudentVis" data-bs-toggle="modal"
                                                data-bs-target="#stageChangeGeneralPaymentStudentVis">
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
                                                        class="dropdown-item printPayGenStColAgVis"
                                                        id="printPayGenStColAgVis{{ $row['id'] }}">
                                                        View Receipt
                                                    </a>
                                                    <!--<button type="button" value="{{ $row['id'] }}"-->
                                                    <!--    class="dropdown-item " data-bs-toggle="modal"-->
                                                    <!--    data-bs-target="#">Mail-->
                                                    <!--    Receipt</button>-->
                                                    <button type="button"
                                                        class="dropdown-item edit-branch editPayGenStColAgVis"
                                                        id="add-editPayGen" data-bs-toggle="modal"
                                                        data-bs-target="#editPayGenStColAgVis">
                                                        Edit
                                                    </button>
                                                    <button type="button" value="{{ $row['id'] }}"
                                                        class="dropdown-item deletePayGenStColAgVis"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deletePayGenStColAgVis">Delete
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

                            $(document).on("keyup", '.paymentFeeGeneralStudentFutureVis', function() {
                                var out_amount = 0;
                                var paying_amount = 0;
                                var total_amount = 0;
                                out_amount = parseFloat($('#outstandingAmountForUpdateStudentFutureVis').val());
                                paying_amount = parseFloat($('#paymentAmountGeneralStudentFutureVis').val());
                                if ($('#paymentAmountGeneralStudentFutureVis').val != '' || $(
                                        '#paymentAmountGeneralStudentFutureVis').val !=
                                    null) {

                                    total_amount = parseFloat(out_amount - paying_amount);
                                } else {
                                    total_amount = out_amount;
                                }
                                $('#remainingAmountStudentFutureVis').val(total_amount.toFixed(2));
                            });
                        });
                    </script>

                    <script>
                        $(document).ready(function() {
                            calculatStudentFutureVis();
                        });

                        function calculatStudentFutureVis() {
                            $('#customDatatableInvoiceStudentFutureVis tbody tr').each(function(i, element) {
                                var html = $(this).closest("tr").find('td:eq(6)').text();
                                if (html.trim() == 'Paid') {

                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudentFutureVis').hide();
                                }
                                if (html.trim() == 'Outstanding') {
                                    $(this).closest("tr").find('.addPaymentsGeneralButtonStudentFutureVis').show();
                                }
                            });
                        }
                    </script>
                    <style>
                        .has-detailsGeneralStudentFutureVis {
                            position: relative;
                        }

                        .detailsGeneralStudentFutureVis {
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
                            $('.detailsGeneralStudentFutureVis').hide();
                            $('.has-detailsGeneralStudentFutureVis').hover(function() {
                                $('.detailsGeneralStudentFutureVis').hide();
                            });


                            $(".has-detailsGeneralStudentFutureVis").click(function() {
                                if ($(this).find("> .detailsGeneralStudentFutureVis").css('display') == 'none') {
                                    $(this).find("> .detailsGeneralStudentFutureVis").show();
                                } else {
                                    $(this).find("> .detailsGeneralStudentFutureVis").hide();
                                }
                            });
                        });
                        //for reopen leads
                    </script>
                    <script>
                        $(document).ready(function() {
                            $('.hideme').hide();
                            $('.customDatatableInvoiceStudentFutureVis').DataTable({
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
                                    $('.outstandingAmountChangeInvoiceStudentFutureVis').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/outstandingAmountChangeInvoiceStudentFutureVis/' +
                                                spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                $('#invoiceIdForPaymentStudentFutureVis').val(
                                                    response
                                                    .outstandingAmountChangeStudentFutureVis
                                                    .invoiceId);
                                                $('#outstandingAmountForUpdateStudentFutureVis')
                                                    .val(
                                                        response
                                                        .outstandingAmountChangeStudentFutureVis
                                                        .outstandingAmount);
                                                $('#paymentAmountGeneralStudentFutureVis').val(
                                                    response
                                                    .outstandingAmountChangeStudentFutureVis
                                                    .outstandingAmount);
                                                $('#remainingAmountStudentFutureVis').val('0.00');
                                            }
                                        });
                                    });
                                    $('.has-detailsGeneralStudentFutureVis').click(function() {
                                        var spanValue = $(this).closest("tr").find('td:eq(1)').text();
                                        $.ajax({
                                            type: 'GET',
                                            url: '/descriptionHoverClientGeneralStudentFutureVis/' +
                                                spanValue +
                                                '/' +
                                                {{ $clientId }},
                                            dataType: 'json',
                                            success: function(response) {
                                                var len = 0;
                                                $('#userTableGeneralStudentFutureVis tbody')
                                                    .empty(); // Empty <tbody>
                                                if (response['dataStudentFutureVis'] != null) {
                                                    len = response['dataStudentFutureVis'].length;
                                                }
                                                if (len > 0) {
                                                    for (var i = 0; i < len; i++) {
                                                        var username = response[
                                                                'dataStudentFutureVis']
                                                            [i]
                                                            .description;
                                                        var name = response['dataStudentFutureVis'][
                                                                i
                                                            ]
                                                            .Amount;
                                                        var email = response['dataStudentFutureVis']
                                                            [i]
                                                            .GST;

                                                        var tr_str = "<tr>" +
                                                            "<td align='center'>" + username +
                                                            "</td>" +
                                                            "<td align='center'>" + name + "</td>" +
                                                            "<td align='center'>" + email +
                                                            "</td>" +
                                                            "</tr>";

                                                        $("#userTableGeneralStudentFutureVis tbody")
                                                            .append(
                                                                tr_str);
                                                    }
                                                } else {
                                                    var tr_str = "<tr>" +
                                                        "<td align='center' colspan='4'>No record found.</td>" +
                                                        "</tr>";

                                                    $("#userTableGeneralStudentFutureVis tbody")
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
                        <table id="customDatatableInvoiceStudentFutureVis"
                            class="table table-striped table-nowrap custom-table mb-0 customDatatableInvoiceStudentFutureVis">
                            <thead>
                                <th></th>
                                <th>Invoice ID</th>
                                <th>Invoice Date</th>
                                <th>Visa Details</th>
                                <th>Total Amount</th>
                                <th>Total GST</th>
                                <th>Status</th>
                                <th>Outstanding Amount</th>
                                <th></th>
                            </thead>
                            <tbody>
                                @foreach ($invoiceClientVisaFuture as $row)
                                    <tr>
                                        <td></td>
                                        <td> <span id="GeneralIdStudentFutureVis">{{ $row['invoiceId'] }}
                                            </span> </td>
                                        <td>{{ $row['invoiceDate'] }}</td>
                                        <td class='has-detailsGeneralStudentFutureVis'>
                                            <span class="detailsGeneralStudentFutureVis">
                                                <table id="userTableGeneralStudentFutureVis"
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
                                        <td id="statOutPaymentStudentFutureVis">{{ $row['status'] }}</td>
                                        <td class="outstandingAmountChangeInvoiceStudentFutureVis">
                                            {{ $row['outstandingAmount'] }} &nbsp; <button type="button"
                                                class="btn btn-success btn-sm addPaymentsGeneralButtonStudentFutureVis"
                                                id="addPaymentsGeneralButtonStudentFutureVis" data-bs-toggle="modal"
                                                data-bs-target="#addPaymentsGeneralStudentFutureVis">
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
                                                        class="dropdown-item edit-branch viewClientPaymentClassVis"
                                                        id="" data-bs-toggle="modal"
                                                        onclick="viewClientPaymentVis()"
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
                                                    <button type="button"
                                                        class="dropdown-item editClientInvGenStVisa"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deletemodalGeneral">Edit
                                                        Invoice</button>
                                                    <button type="button" class="dropdown-item deletemodalGenStVisa"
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
<div class="modal right fade" id="addPaymentsGeneralStudentVis" tabindex="-1" role="dialog" aria-modal="true">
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
                            action="/clientViewPaymentAddGeneralStudentVis/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <table style="width: 100%" id="insertAndDeleteTablePaymentGeneralStudentVis">
                                <div class="form-group row">
                                    <tr>
                                        <td style="width: 15%">
                                            <div class="input-group mb-3">
                                                <span style="font-size: 13px;"> <b>Applications</b>
                                                    <span class="text-danger">*</span> </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <select class="custom-select form-control" id="inputGroupSelect02"
                                                    name="paymentApplicationInv" required>
                                                     @foreach($aapss as $aap)
                                            <option value="{{$aap->id}}">{{$aap->name}}, {{$aap->course}}, {{"AP".sprintf('%04d',$aap->id)}}</option>
                                        @endforeach
                                        
                                                </select>
                                            </div>
                                        </td>
                                        <td style="width: 15%; padding-left: 10px">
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
                                                    name="paymentDateGeneralStudentVis" value="<?php echo date('Y-m-d'); ?>"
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

                                    <table style="width: 100%" id="insertAndDeleteTablePaymentGeneralStudentVis">
                                        <div class="form-group row">
                                            <input type="hidden" name="invoiceIdForPaymentStudentVis"
                                                id="invoiceIdForPaymentStudentVis" value="Uninvoiced">
                                            <input type="hidden" name="outstandingAmountForUpdateStudentVis"
                                                id="outstandingAmountForUpdateStudentVis" value="Nothing">
                                            <input type="hidden" name="remainingAmountStudentVis"
                                                id="remainingAmountStudentVis">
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
                                                        <input type="text" name='paymentAmountGeneralStudentVis'
                                                            placeholder='Enter Amount'
                                                            id="paymentAmountGeneralStudentVis"
                                                            class="form-control paymentFeeGeneralStudentVis"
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
                                                        <input type="text" name='paymentMethodGeneralStudentVis'
                                                            placeholder='Enter Payment Method'
                                                            id="paymentMethodGeneralStudentVis" class="form-control"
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
                                                            name="paymentTypeGeneralStudentVis"
                                                            id="paymentTypeGeneralStudentVis" required>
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
                                                        <textarea rows="5" name="paymentDescriptionGeneralStudentVis" class="form-control" style="resize: none;"
                                                            placeholder="Description" id="descriptionGeneralStudentVis" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="generalSavePaymentStudentVis"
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
<div class="modal right fade" id="addPaymentsGeneralStudentVisPayOnly" tabindex="-1" role="dialog"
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
                            action="/clientViewPaymentAddGeneralStudentVisPayOnly/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <table style="width: 100%" id="insertAndDeleteTablePaymentGeneralStudentVisPO">
                                <div class="form-group row">
                                    <tr>
                                        <td style="width: 15%">
                                            <div class="input-group mb-3">
                                                <span style="font-size: 13px;"> <b>Applications</b>
                                                    <span class="text-danger">*</span> </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <select class="custom-select form-control"
                                                    id="paymentApplicationInvPO" name="paymentApplicationInvPO">
                                                     @foreach($aapss as $aap)
                                            <option value="{{$aap->id}}">{{$aap->name}}, {{$aap->course}}, {{"AP".sprintf('%04d',$aap->id)}}</option>
                                        @endforeach
                                        
                                                </select>
                                            </div>
                                        </td>
                                        <td style="width: 15%; padding-left: 10px">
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
                                                    id="paymentDateGeneralStudentVisPO"
                                                    name="paymentDateGeneralStudentVisPO" value="<?php echo date('Y-m-d'); ?>"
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

                                    <table style="width: 100%" id="insertAndDeleteTablePaymentGeneralStudentVis">
                                        <div class="form-group row">
                                            <input type="hidden" name="iddPOStColAgVis" id="iddPOStColAgVis"
                                                value="Uninvoiced">
                                            <input type="hidden" name="paymentInvoiceIdPOStColAgVis"
                                                id="paymentInvoiceIdPOStColAgVis" value="Uninvoiced">
                                            <input type="hidden" name="invoiceIdForPaymentStudentVisPO"
                                                id="invoiceIdForPaymentStudentVisPO" value="Uninvoiced">
                                            <input type="hidden" name="outstandingAmountForUpdateStudentVisPO"
                                                id="outstandingAmountForUpdateStudentVisPO" value="Nothing">
                                            <input type="hidden" name="remainingAmountStudentVisPO"
                                                id="remainingAmountStudentVisPO">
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
                                                        <input type="text" name='paymentAmountGeneralStudentVisPO'
                                                            placeholder='Enter Amount'
                                                            id="paymentAmountGeneralStudentVisPO"
                                                            class="form-control paymentFeeGeneralStudentVisPO"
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
                                                        <input type="text" name='paymentMethodGeneralStudentVisPO'
                                                            placeholder='Enter Payment Method'
                                                            id="paymentMethodGeneralStudentVisPO" class="form-control"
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
                                                            name="paymentTypeGeneralStudentVisPO"
                                                            id="paymentTypeGeneralStudentVisPO" required>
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
                                                        <textarea rows="5" name="paymentDescriptionGeneralStudentVisPO" class="form-control" style="resize: none;"
                                                            placeholder="Description" id="descriptionGeneralStudentVisPO" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="generalSavePaymentStudentVis"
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
<div class="modal" id="stageChangeGeneralPaymentStudentVis" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <form action="/changeStatusForPaymentStudentVis/{{ $clientId }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <h4>Assign Invoice</h4>
                            <div class="form-group row">
                                <div class="alert alert-warning" role="alert">
                                    Create Invoice First if Empty!
                                </div>
                                <div class="col-sm-12">
                                    <label class="col-form-label">Invoice</label>
                                    <input type="hidden" name="idPaymentStudentVis" id="idPaymentStudentVis">
                                    <input type="hidden" name="invoiceIdForStatusInputStudentVis"
                                        id="invoiceIdForStatusInputStudentVis">
                                    <input type="hidden" name="outStandingForStatusInputStudentVis"
                                        id="outStandingForStatusInputStudentVis">
                                    <input type="hidden" name="payAmtGenStuVis" id="payAmtGenStuVis">
                                    <select class="form-control" id="invoiceIdPaymentStatusStudentVis"
                                        name="invoiceIdPaymentStatusStudentVis">
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="changeStatusFormPaymentStudentVis"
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
<div class="modal right fade" id="addInvoicesGeneralStudentVis" tabindex="-1" role="dialog" aria-modal="true">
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
                            action="/clientViewAccountAddGenralStudentVis/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="form-group row">
                                <input type="hidden" name="quoteIdDataStVis" id="quoteIdDataStVis">
                                <input type="hidden" name="invoiceGeneralHiddenStVisa"
                                    id="invoiceGeneralHiddenStVisa">
                                <div class="col-sm-4">
                                    <label class="col-form-label"> Applications <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group mb-3">
                                        <select class="custom-select form-control" id="paymentApplicationAnother"
                                            name="paymentApplicationAnother" required>    
                                        @foreach($aapss as $aap)
                                            <option value="{{$aap->id}}">{{$aap->name}}, {{$aap->course}}, {{"AP".sprintf('%04d',$aap->id)}}</option>
                                        @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <label class="col-form-label"> Invoice Date <span class="text-danger">*</span>
                                    </label>
                                    <input class="form-control" type="date" name="invoiceDateGeneralStudentVis"
                                        id="invoiceDateGeneralStudentVis" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-sm-4">
                                    <label class="col-form-label"> Due Date <span class="text-danger">*</span>
                                    </label>
                                    <input class="form-control" type="date" name="invoiceDueDateGeneralStudentVis"
                                        id="invoiceDueDateGeneralStudentVis" value="{{ old('dob') }}" required>
                                </div>
                            </div>
                            <h4></h4>
                            <!--  Bootstrap table-->
                            <div class="row">
                                <div class="col-md-12">
                                    <table style="width:100%" id="insertAndDeleteTableGeneralStudentVis">

                                        <div class="form-group row">
                                            <thead>
                                                <th style="width:5%">#</th>
                                                <th style="width: 35%; text-align: center">Description</th>
                                                <th style="width: 25%;text-align: center">Amount</th>
                                                <th style="width: 35%;text-align: center">GST</th>
                                            </thead>
                                            <tr>
                                                <td>
                                                    <div class="input-group mb-3 counterVarStudentVis">
                                                        1
                                                    </div>

                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <input type="text" class="form-control"
                                                            name="invoicedescriptionGeneralStudentVis[]"
                                                            placeholder="Enter Description"
                                                            aria-label="descriptionGeneralStudentVis"
                                                            aria-describedby="basic-addon1GeneralStudentVis" required>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control">$</span>
                                                        </div>
                                                        <input type="text" name='amountGeneralStudentVis[]'
                                                            placeholder='Enter Amount' id="amountGeneralStudentVis_0"
                                                            class="form-control feeGeneralStudentVis" step="0.00"
                                                            min="0" value="" autocomplete="off"
                                                            required />
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text form-control">$</span>
                                                        </div>
                                                        <input type="text" placeholder="10% of Amount"
                                                            class="form-control gst_valGeneralStudentVis"
                                                            name="gst_valGeneralStudentVis[]"
                                                            id="gst_valGeneralStudentVis_0" readonly>
                                                        <div class="input-group-append">
                                                            <span class="input-group-text form-control">GST &nbsp;
                                                                <label class="container-checkbox">
                                                                    <input type="hidden"
                                                                        name="gstGeneralStudentVis[]"
                                                                        class="gst1GeneralStudentVis form-control"
                                                                        value="off">
                                                                    <input type="checkbox"
                                                                        name='gst1GeneralStudentVis[]'
                                                                        class="gstGeneralStudentVis" />
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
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
                                                    <input type="number" name='sub_totalGeneralStudentVis'
                                                        placeholder='0.00' class="form-control"
                                                        id="sub_totalGeneralStudentVis" readonly />
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 25%"></td>
                                        <td style="width: 30%"></td>
                                        <td style="width: 10%">
                                            <div class="input-group mb-3">
                                                <span style="font-size: 13px"> <b>Total GST</b> </span>
                                            </div>
                                        </td>
                                        <td style="width: 35%">
                                            <div class="float-right">
                                                <div class="input-group mb-3">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text form-control">$</span>
                                                    </div>
                                                    <input type="number" name='tax_amountGeneralStudentVis'
                                                        id="tax_amountGeneralStudentVis" placeholder='0.00'
                                                        class="form-control" readonly />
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
                                                    <input type="number" name='total_amountGeneralStudentVis'
                                                        id="total_amountGeneralStudentVis" placeholder='0.00'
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
                                    id="insertRowGeneralStudentVis" href="#">Add new
                                    row</a>
                                <span style="text-align: right; right: 0">
                                    <a class="border-0 btn btn-secondary btn-gradient-primary btn-rounded"
                                        id="deleteRowGeneralStudentVis" href="#">Delete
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
<div class="modal right fade" id="addPaymentsGeneralStudentFutureVis" tabindex="-1" role="dialog"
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
                            action="/clientViewPaymentAddGeneralStudentFutureVis/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <table style="width: 100%" id="insertAndDeleteTablePaymentGeneralStudentFutureVis">
                                <div class="form-group row">
                                    <tr>
                                        <td style="width: 15%">
                                            <div class="input-group mb-3">
                                                <span style="font-size: 13px;"> <b>Applications</b>
                                                    <span class="text-danger">*</span> </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group mb-3">
                                                <select class="custom-select form-control" id="inputGroupSelect02"
                                                    name="paymentApplicationFut" required>
                                                     @foreach($aapss as $aap)
                                            <option value="{{$aap->id}}">{{$aap->name}}, {{$aap->course}}, {{"AP".sprintf('%04d',$aap->id)}}</option>
                                        @endforeach
                                                </select>
                                            </div>
                                        </td>
                                        <td style="width: 15%; padding-left: 10px">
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
                                                    name="paymentDateGeneralStudentFutureVis"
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
                                        id="insertAndDeleteTablePaymentGeneralStudentFutureVis">
                                        <div class="form-group row">
                                            <input type="hidden" name="invoiceIdForPaymentStudentFutureVis"
                                                id="invoiceIdForPaymentStudentFutureVis" value="Uninvoiced">
                                            <input type="hidden" name="outstandingAmountForUpdateStudentFutureVis"
                                                id="outstandingAmountForUpdateStudentFutureVis" value="Nothing">
                                            <input type="hidden" name="remainingAmountStudentFutureVis"
                                                id="remainingAmountStudentFutureVis">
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
                                                            name='paymentAmountGeneralStudentFutureVis'
                                                            placeholder='Enter Amount'
                                                            id="paymentAmountGeneralStudentFutureVis"
                                                            class="form-control paymentFeeGeneralStudentFutureVis"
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
                                                            name='paymentMethodGeneralStudentFutureVis'
                                                            placeholder='Enter Payment Method'
                                                            id="paymentMethodGeneralStudentFutureVis"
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
                                                            name="paymentTypeGeneralStudentFutureVis"
                                                            id="paymentTypeGeneralStudentFutureVis" required>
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
                                                        <textarea rows="5" name="paymentDescriptionGeneralStudentFutureVis" class="form-control" style="resize: none;"
                                                            placeholder="Description" id="descriptionGeneralStudentFutureVis" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="generalSavePaymentStudentFutureVis"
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
        $('#insertAndDeleteTableGeneralStudentVis tbody').on('keyup change', function() {
            calcGStudentVis();
        });
        $(function() {

            // Start counting from the third row
            var counter = 0;
            var counterVar = 0;

            $("#insertRowGeneralStudentVis").on("click", function(event) {
                event.preventDefault();

                var rowCount = document.getElementById('insertAndDeleteTableGeneralStudentVis')
                    .rows.length;
                if (rowCount > 0) {
                    counterVar = parseInt(rowCount);
                } else {
                    counterVar = 1;
                }

                var newRow = $("<tr>");
                var cols = '';

                // Table columns
                cols += '<td><div class="input-group mb-3 counterVarStudentVis">' + counterVar +
                    '</div></td>';
                cols +=
                    '<td><div class="input-group mb-3"><input type="text" class="form-control" placeholder="Enter Description" name="invoicedescriptionGeneralStudentVis[]" aria-label="descriptionGeneralStudentVis" aria-describedby="basic-addon1GeneralStudentVis" required></div></td>';
                cols +=
                    '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span></div><input type="text" name="amountGeneralStudentVis[]" placeholder="Enter Amount" id="amountGeneralStudentVis_0" class="form-control feeGeneralStudentVis" step="0.00" min="0" value="" autocomplete="off" required/></td></div></td>';
                cols +=
                    '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span> </div><input type="text" placeholder="10% of Amount" class="form-control gst_valGeneralStudentVis" id="gst_valGeneralStudentVis_0" name="gst_valGeneralStudentVis[]" readonly><div class="input-group-append"><span class="input-group-text form-control">GST &nbsp;<label class="container-checkbox"><input type="hidden" name="gstGeneralStudentVis[]" class="gst1GeneralStudentVis form-control" value="off"><input type="checkbox" name="gst1GeneralStudentVis[]" class="gstGeneralStudentVis" /><span class="checkmark"></span></label> </span></div></div></td>';
                // Insert the columns inside a row
                newRow.append(cols);
                counterVar = counterVar + 1;
                counter = counterVar;
                // Insert the row inside a table
                $("#insertAndDeleteTableGeneralStudentVis").append(newRow);
                // Increase counter after each row insertion
            });
            // Remove row when delete btn is clicked
            $("#deleteRowGeneralStudentVis").on("click", function(event) {
                if (counter > 2) {
                    $("#insertAndDeleteTableGeneralStudentVis tr:eq(" + (counter - 1) + ")")
                        .remove();
                    counter--;
                    calc_totalGStudentVis();
                }
            });
        });
    });
    $(document).on("change", '.gstGeneralStudentVis', function() {

        if ($(this).is(":checked")) {
            nearestAmount = $(this).closest('tr').find('.feeGeneralStudentVis').val();
            gst_val = parseFloat(nearestAmount * 0.1);
            $(this).closest('tr').find('.gst_valGeneralStudentVis').val(gst_val.toFixed(2));
            $(this).siblings('.gst1GeneralStudentVis').val('on');
        } else if ($(this).not(":checked")) {
            $(this).closest('tr').find('.gst_valGeneralStudentVis').val('0.00');
            $(this).siblings('.gst1GeneralStudentVis').val('off');
        }
    });
    $(document).on("keyup", '.feeGeneralStudentVis', function() {
        if ($(this).closest('tr').find('.gst').is(":checked")) {
            nearestAmount = $(this).closest('tr').find('.feeGeneralStudentVis').val();
            gst_val = parseFloat(nearestAmount * 0.1);
            $(this).closest('tr').find('.gst_valGeneralStudentVis').val(gst_val.toFixed(2));
            calc_totalGStudentVis();
        } else if ($(this).not(":checked")) {
            $(this).closest('tr').find('.gst_valGeneralStudentVis').val('0.00');
            calc_totalGStudentVis();
        }
    });

    function calcGStudentVis() {
        $('#insertAndDeleteTableGeneralStudentVis tbody tr').each(function(i, element) {
            var html = $(this).html();
            if (html != '') {
                calc_totalGStudentVis();
            }
        });
    }

    function calc_totalGStudentVis() {
        total = 0;
        gst_sum = 0;
        $('.feeGeneralStudentVis').each(function() {
            if (($(this).val()) != '') {
                total += parseFloat($(this).val());
                if ($(this).closest('tr').find('.gstGeneralStudentVis').is(':checked')) {
                    gst_sum += parseFloat($(this).val() * 0.1);
                }
            } else {
                total += 0;
                if ($(this).closest('tr').find('.gstGeneralStudentVis').is(':checked')) {
                    gst_sum += parseFloat($(this).val() * 0.1);
                }
            }

        });
        $('#sub_totalGeneralStudentVis').val(total.toFixed(2));
        $('#tax_amountGeneralStudentVis').val(gst_sum.toFixed(2));
        $('#total_amountGeneralStudentVis').val((gst_sum + total).toFixed(2));
    }
</script>
