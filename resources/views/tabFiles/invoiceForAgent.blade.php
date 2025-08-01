<div class="tab-content  bg-light" id="myTabContentInvoiceAgn">
    <div class="tab-pane fade show active" id="dashboard" role="tabpanel" aria-labelledby="dashboard-tab">
        <div class="row">
            <div class="col-md-4">
                <div class="card" style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title position-relative"
                            style="border-bottom: 4px solid rgb(17, 17, 185); padding-bottom:20px;">
                            General Information <span class="position-absolute top-0 end-0 ">
                                <button class="btn btn-primary"><i class='bx bxs-edit'></i></button></span></h5>
                        <ul style="list-style: none; width:100%;" class="flex justify-content-start">
                            <li style="display: flex; flex-direction:row;"><i class='bx bx-radio-circle'></i> <span
                                    style="display: flex; flex-direction:column;" id="invIdInvAgn"> Invoice Id
                                    <span style="color: gray; font-size:12px;" id="invoiceIdGenAgn"
                                        class="invoiceIdGenAgn"></span></span>
                                <input type="hidden" id="valueInvAgn">
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-star'></i> <span
                                    style="display: flex; flex-direction:column;"> Invoice
                                    Date <span style="color: gray; font-size:12px;" id="dateGenAgn"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-star-half'></i><span
                                    style="display: flex; flex-direction:column;"> Application ID
                                    <span style="color: gray; font-size:12px;" id="applicationGenAgn"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-phone'></i><span
                                    style="display: flex; flex-direction:column;"> Agent Commission
                                    <span style="color: gray; font-size:12px;" id="amountGenAgn"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bx-desktop'></i><span
                                    style="display: flex; flex-direction:column;"> Total GST<span
                                        style="color: gray; font-size:12px;" id="gstGenAgn"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-file-blank'></i><span
                                    style="display: flex; flex-direction:column;"> My Commission
                                    <span style="color: gray; font-size:12px;" id="finalGenAgn"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-calendar'></i><span
                                    style="display: flex; flex-direction:column;"> Total Paid
                                    <span style="color: gray; font-size:12px;" id="paidGenAgn"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-user'></i><span
                                    style="display: flex; flex-direction:column;"> Status
                                    <span style="color: gray; font-size:12px;" id="statusGenAgn"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-user'></i><span
                                    style="display: flex; flex-direction:column;"> Outstanding Amount
                                    <span style="color: gray; font-size:12px;" id="outstandingGenAgn"></span></span>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
            <style>
                svg[icon='ant-design:mail-twotone'] {
                    font-size: 48px;
                    color: #ba3329;
                }
            </style>


            <div class="col-md-8">
                <div class="col">

                    <div class="card card-margin">
                        <div class="card-body">
                            <h5 class="card-title position-relative">Invoice Payment <span
                                    class="position-absolute top-0 end-0 ">
                                    {{-- <a href="" target="_blank"
                                        class="btn btn-gradient-primary btn-flat pull-right marginRight"
                                        data-toggle="modal" data-target="#condat-modal"
                                        style="margin: 2px; padding: 8px;" data-url="" id="printBtnGenAgn">
                                        <iconify-icon icon="fluent:print-20-filled" width="18"></iconify-icon> Print
                                        Invoice
                                    </a> --}}

                                    <a href=""
                                        class="btn btn-gradient-primary btn-flat pull-right marginRight addPaymentInvAgn"
                                        data-bs-toggle="modal" data-bs-target="#addPaymentInvoiceAgn"
                                        style="margin: 2px; padding: 8px;" data-url="" id="addPaymentInvAgn">
                                        <iconify-icon icon="ant-design:pay-circle-filled" width="18"></iconify-icon>
                                        Add Payment
                                    </a>
                                    <!--{{-- <a href="#" class="btn btn-gradient-primary btn-flat pull-right marginRight"-->
                                    <!--    data-toggle="modal" data-target="#condat-modal"-->
                                    <!--    style="margin: 2px; padding: 8px;" data-url="">-->
                                    <!--    <iconify-icon icon="fluent:calendar-mail-16-regular" width="18">-->
                                    <!--    </iconify-icon> Mail Invoice-->
                                    <!--</a> --}}-->

                            </h5>

                            <div class="table-responsive">
                                <table class="table table-striped table-nowrap custom-table mb-0 userTableDemoAgn"
                                    id="userTableDemoAgn">
                                    <thead>
                                        <th>Payment ID</th>
                                        <th>Payment Date</th>
                                        <th>Amount</th>
                                        <th>Paid Through</th>
                                        <th>Payment Type</th>
                                        <th>Description</th>
                                    </thead>
                                    <tbody>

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
{{-- Create General Payments Modal starts here --}}
<div class="modal right fade" id="addPaymentInvoiceAgn" tabindex="-1" role="dialog" aria-modal="true">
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
                            action="/invclientViewPaymentAgn/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <table style="width: 100%" id="invinsertAndDeleteTablePaymentGeneralAgn">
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
                                                <select class="form-control" id="payGenAppViewAg" name="payGenAppViewAg"
                                                    required>
                                                    @foreach ($payOptionView as $payOptionView)
                                                        <option value="{{ $payOptionView->id }}">
                                                            {{ $payOptionView->name }},
                                                            {{ $payOptionView->course }},
                                                            {{ 'AP' . sprintf('%04d', $payOptionView->id) }}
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
                                                    name="invpaymentDateGeneralAgn" value="<?php echo date('Y-m-d'); ?>"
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

                                    <table style="width: 100%" id="invinsertAndDeleteTablePaymentGeneralAgn">
                                        <div class="form-group row">
                                            <input type="hidden" name="invinvoiceIdForPaymentAgn"
                                                id="invinvoiceIdForPaymentAgn" value="Uninvoiced">
                                            <input type="hidden" name="invoutstandingAmountForUpdateAgn"
                                                id="invoutstandingAmountForUpdateAgn" value="Nothing">
                                            <input type="hidden" name="invremainingAmountAgn"
                                                id="invremainingAmountAgn">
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
                                                        <input type="text" name='invpaymentAmountGeneralAgn'
                                                            placeholder='Enter Amount' id="invpaymentAmountGeneralAgn"
                                                            class="form-control invpaymentFeeGeneralAgn"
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
                                                        <input type="text" name='invpaymentMethodGeneralAgn'
                                                            placeholder='Enter Payment Method'
                                                            id="invpaymentMethodGeneralAgn" class="form-control"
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

                                                        <select class="form-control" name="invpaymentTypeGeneralAgn"
                                                            id="invpaymentTypeGeneralAgn" required>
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
                                                        <textarea rows="5" name="invpaymentDescriptionGeneralAgn" class="form-control" style="resize: none;"
                                                            placeholder="Description" id="invdescriptionGeneralAgn" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="invgeneralSavePaymentAgn"
                                    class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                    <button type="button" class="btn btn-secondary btn-rounded"
                                    aria-label="close" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- Create PaymentsModal ends here --}}
<script>
    $(document).ready(function() {
        $('.viewClientPaymentClassAgn').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $.ajax({
                type: 'GET',
                url: '/clientViewInvoicesAgn/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    if (response['invoiceGeneralAgn'] != null) {
                        $('#invoiceIdGenAgn').text(response['invoiceGeneralAgn'][0]
                            .invoiceId);
                        $('#dateGenAgn').text(response['invoiceGeneralAgn'][0].invoiceDate);
                        $('#applicationGenAgn').text(response['invoiceGeneralAgn'][0]
                            .applications);
                        $('#amountGenAgn').text(response['invoiceGeneralAgn'][0].commissionAmount);
                        $('#gstGenAgn').text(response['invoiceGeneralAgn'][0].commissionGST);
                        $('#finalGenAgn').text(response['invoiceGeneralAgn'][0].tution);
                        $('#statusGenAgn').text(response['invoiceGeneralAgn'][0].status);
                        $('#outstandingGenAgn').text(response['invoiceGeneralAgn'][0]
                            .outstandingAmount);
                        $('#valueInvAgn').val(response['invoiceGeneralAgn'][0].invoiceId);
                        var scrt_var = $('#valueInvAgn').val();
                        var strLink = "/printInvoiceAgn/{{ $clientId }}/" + scrt_var;
                        document.getElementById("printBtnGenAgn").setAttribute("href",
                            strLink);
                    }
                }
            });
        });
        $('.addPaymentInvAgn').click(function() {
            var out_amount = $('#outstandingGenAgn').text();
            var inv = $('#invoiceIdGenAgn').text();
            $('#invpaymentAmountGeneralAgn').val(out_amount);
            $('#invoutstandingAmountForUpdateAgn').val(out_amount);
            $('#invinvoiceIdForPaymentAgn').val(inv);
        });
        $(document).on("keyup", '.invpaymentFeeGeneralAgn', function() {
            var out_amount = 0;
            var paying_amount = 0;
            var total_amount = 0;
            out_amount = parseFloat($('#invoutstandingAmountForUpdateAgn').val());
            paying_amount = parseFloat($('#invpaymentAmountGeneralAgn').val());
            if ($('#invpaymentAmountGeneralAgn').val != '' || $('#invpaymentAmountGeneralAgn').val !=
                null) {

                total_amount = parseFloat(out_amount - paying_amount);
            } else {
                total_amount = out_amount;
            }
            $('#invremainingAmountAgn').val(total_amount.toFixed(2));
        });
    });
</script>
<script>
    $(document).ready(function() {
        const table = $("#userTableDemoAgn").DataTable();
        table.clear().draw(); // Empty <tbody>
        $('.viewClientPaymentClassAgn').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $.ajax({
                type: 'GET',
                url: '/clientViewPaymentAgn/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    var len = 0;
                    if (response['paymentGeneralAgn'] != null) {
                        len = response['paymentGeneralAgn'].length;
                    }

                    table.clear().draw(); // Empty <tbody>
                    var tr_str = [];
                    var pay = parseFloat(0.00);
                    if (len > 0) {
                        for (var i = 0; i < len; i++) {
                            var payId = response[
                                    'paymentGeneralAgn'][i]
                                .id;
                            var payDate = response['paymentGeneralAgn'][i]
                                .paymentDate;
                            var amount = response['paymentGeneralAgn'][i].paymentAmount;
                            var paidBy = response['paymentGeneralAgn'][i].paymentMethod;
                            var paymentType = response['paymentGeneralAgn'][i].paymentType;
                            var description = response['paymentGeneralAgn'][i]
                                .paymentDescription;

                            pay += parseFloat(amount);



                            // table.row.add( /* array or object */ ).draw();
                            // const tr = $("<tr><td>1</td><td>2</td></tr>");
                            tr_str[i] = $("<tr>" +
                                "<td>" + payId +
                                "</td>" +
                                "<td>" + payDate + "</td>" +
                                "<td>" + amount +
                                "<td>" + paidBy +
                                "<td>" + paymentType +
                                "<td>" + description +
                                "</td>" +
                                "</tr>");


                            table.row.add(tr_str[i]).draw();

                            // $("#userTableDemo tbody")
                            //     .append(
                            //         tr_str);
                        }
                    }
                    $('#paidGenAgn').text(pay);
                }
            });
        });
    });
</script>
<script>
    function viewClientPaymentAgn() {
        $($("#myTabContent")).hide();
        $($("#myTabContentInvoice")).hide();
        $($("#myTabContentInvoiceSt")).hide();
        $($("#myTabContentInvoiceStCol")).hide();
        $($("#myTabContentInvoiceVis")).hide();
        $($("#myTabContentInvoiceAgn")).show();
    }
</script>
