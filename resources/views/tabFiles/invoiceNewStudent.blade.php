<div class="tab-content  bg-light" id="myTabContentInvoiceSt">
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
                                    style="display: flex; flex-direction:column;" id="invIdInvSt"> Invoice Id
                                    <span style="color: gray; font-size:12px;" id="invoiceIdGenSt"></span></span>
                                    <input type="hidden" name="" id="valueInvSt">
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-star'></i> <span
                                    style="display: flex; flex-direction:column;"> Invoice
                                    Date <span style="color: gray; font-size:12px;" id="dateGenSt"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-star-half'></i><span
                                    style="display: flex; flex-direction:column;"> Application ID
                                    <span style="color: gray; font-size:12px;" id="applicationGenSt"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-phone'></i><span
                                    style="display: flex; flex-direction:column;"> Total Amount
                                    <span style="color: gray; font-size:12px;" id="amountGenSt"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bx-desktop'></i><span
                                    style="display: flex; flex-direction:column;"> Total GST<span
                                        style="color: gray; font-size:12px;" id="gstGenSt"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-file-blank'></i><span
                                    style="display: flex; flex-direction:column;"> Final Total
                                    <span style="color: gray; font-size:12px;" id="finalGenSt"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-calendar'></i><span
                                    style="display: flex; flex-direction:column;"> Total Paid
                                    <span style="color: gray; font-size:12px;" id="paidGenSt"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-user'></i><span
                                    style="display: flex; flex-direction:column;"> Status
                                    <span style="color: gray; font-size:12px;" id="statusGenSt"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-user'></i><span
                                    style="display: flex; flex-direction:column;"> Outstanding Amount
                                    <span style="color: gray; font-size:12px;" id="outstandingGenSt"></span></span>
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
                            <h5 class="card-title position-relative">Student Invoice Payment <span
                                    class="position-absolute top-0 end-0 ">
                                    <a href="" target="_blank"
                                        class="btn btn-gradient-primary btn-flat pull-right marginRight"
                                        data-toggle="modal" data-target="#condat-modal"
                                        style="margin: 2px; padding: 8px;" data-url="" id="printBtnGenSt">
                                        <iconify-icon icon="fluent:print-20-filled" width="18"></iconify-icon> Print
                                        Invoice
                                    </a>
                                    <a href=""
                                        class="btn btn-gradient-primary btn-flat pull-right marginRight addPaymentInvSt"
                                        data-bs-toggle="modal" data-bs-target="#addPaymentInvoiceSt"
                                        style="margin: 2px; padding: 8px;" data-url="" id="addPaymentInvSt">
                                        <iconify-icon icon="ant-design:pay-circle-filled" width="18"></iconify-icon>
                                        Add Payment
                                    </a>
                                    <!--<a href="#" class="btn btn-gradient-primary btn-flat pull-right marginRight"-->
                                    <!--    data-toggle="modal" data-target="#condat-modal"-->
                                    <!--    style="margin: 2px; padding: 8px;" data-url="">-->
                                    <!--    <iconify-icon icon="fluent:calendar-mail-16-regular" width="18">-->
                                    <!--    </iconify-icon> Mail Invoice-->
                                    <!--</a>-->

                            </h5>

                            <div class="table-responsive">
                                <table class="table table-striped table-nowrap custom-table mb-0 userTableDemoSt"
                                    id="userTableDemoSt">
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
<div class="modal right fade" id="addPaymentInvoiceSt" tabindex="-1" role="dialog" aria-modal="true">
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
                            action="/invclientViewPaymentSt/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <table style="width: 100%" id="invinsertAndDeleteTablePaymentGeneralSt">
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
                                                <select class="form-control" id="payGenAppViewSt" name="payGenAppViewSt"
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
                                                    name="invpaymentDateGeneralSt" value="<?php echo date('Y-m-d'); ?>"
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

                                    <table style="width: 100%" id="invinsertAndDeleteTablePaymentGeneralSt">
                                        <div class="form-group row">
                                            <input type="hidden" name="invinvoiceIdForPaymentSt"
                                                id="invinvoiceIdForPaymentSt" value="Uninvoiced">
                                            <input type="hidden" name="invoutstandingAmountForUpdateSt"
                                                id="invoutstandingAmountForUpdateSt" value="Nothing">
                                            <input type="hidden" name="invremainingAmountSt" id="invremainingAmountSt">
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
                                                        <input type="text" name='invpaymentAmountGeneralSt'
                                                            placeholder='Enter Amount' id="invpaymentAmountGeneralSt"
                                                            class="form-control invpaymentFeeGeneralSt" step="0.00"
                                                            min="0" value="" autocomplete="off"
                                                            required />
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
                                                        <input type="text" name='invpaymentMethodGeneralSt'
                                                            placeholder='Enter Payment Method'
                                                            id="invpaymentMethodGeneralSt" class="form-control"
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

                                                        <select class="form-control" name="invpaymentTypeGeneralSt"
                                                            id="invpaymentTypeGeneralSt" required>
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
                                                        <textarea rows="5" name="invpaymentDescriptionGeneralSt" class="form-control" style="resize: none;"
                                                            placeholder="Description" id="invdescriptionGeneralSt" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="invgeneralSavePaymentSt"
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
        $('.viewClientPaymentClassSt').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $.ajax({
                type: 'GET',
                url: '/clientViewInvoicesSt/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    if (response['invoiceGeneralSt'] != null) {
                        $('#invoiceIdGenSt').text(response['invoiceGeneralSt'][0].invoiceId);
                        $('#dateGenSt').text(response['invoiceGeneralSt'][0].invoiceDate);
                        $('#applicationGenSt').text(response['invoiceGeneralSt'][0]
                            .applications);
                        $('#amountGenSt').text(response['invoiceGeneralSt'][0].Amount);
                        $('#gstGenSt').text(response['invoiceGeneralSt'][0].gstTotal);
                        $('#finalGenSt').text(response['invoiceGeneralSt'][0].finalTotal);
                        $('#statusGenSt').text(response['invoiceGeneralSt'][0].status);
                        $('#outstandingGenSt').text(response['invoiceGeneralSt'][0]
                            .outstandingAmount);
                        $('#valueInvSt').val(response['invoiceGeneralSt'][0].invoiceId);
                        var scrt_var = $('#valueInvSt').val();
                        var strLink = "/printInvoiceSt/{{ $clientId }}/" + scrt_var;
                        document.getElementById("printBtnGenSt").setAttribute("href", strLink);
                    }
                }
            });
        });
        $('.addPaymentInvSt').click(function() {
            var out_amount = $('#outstandingGenSt').text();
            var inv = $('#invoiceIdGenSt').text();
            $('#invpaymentAmountGeneralSt').val(out_amount);
            $('#invoutstandingAmountForUpdateSt').val(out_amount);
            $('#invinvoiceIdForPaymentSt').val(inv);
        });
        $(document).on("keyup", '.invpaymentFeeGeneralSt', function() {
            var out_amount = 0;
            var paying_amount = 0;
            var total_amount = 0;
            out_amount = parseFloat($('#invoutstandingAmountForUpdateSt').val());
            paying_amount = parseFloat($('#invpaymentAmountGeneralSt').val());
            if ($('#invpaymentAmountGeneralSt').val != '' || $('#invpaymentAmountGeneralSt').val != null) {

                total_amount = parseFloat(out_amount - paying_amount);
            } else {
                total_amount = out_amount;
            }
            $('#invremainingAmountSt').val(total_amount.toFixed(2));
        });
    });
</script>
<script>
    $(document).ready(function() {
        const table = $("#userTableDemoSt").DataTable();
        table.clear().draw(); // Empty <tbody>
        $('.viewClientPaymentClassSt').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $.ajax({
                type: 'GET',
                url: '/clientViewPaymentSt/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    var len = 0;
                    if (response['paymentGeneralSt'] != null) {
                        len = response['paymentGeneralSt'].length;
                    }

                    table.clear().draw(); // Empty <tbody>
                    var tr_str = [];
                    var pay = parseFloat(0.00);
                    if (len > 0) {
                        for (var i = 0; i < len; i++) {
                            var payId = response[
                                    'paymentGeneralSt'][i]
                                .id;
                            var payDate = response['paymentGeneralSt'][i]
                                .paymentDate;
                            var amount = response['paymentGeneralSt'][i].paymentAmount;
                            var paidBy = response['paymentGeneralSt'][i].paymentMethod;
                            var paymentType = response['paymentGeneralSt'][i].paymentType;
                            var description = response['paymentGeneralSt'][i]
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
                        }
                    }
                    $('#paidGenSt').text(pay);
                }
            });
        });
    });
</script>
<script>
    function viewClientPaymentSt() {
        $($("#myTabContent")).hide();
        $($("#myTabContentInvoice")).hide();
        $($("#myTabContentInvoiceSt")).show();
        $($("#myTabContentInvoiceAgn")).hide();
        $($("#myTabContentInvoiceVis")).hide();
        $($("#myTabContentInvoiceStCol")).hide();
    }
</script>

