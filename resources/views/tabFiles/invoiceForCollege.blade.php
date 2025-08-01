<div class="tab-content  bg-light" id="myTabContentInvoiceStCol">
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
                                    style="display: flex; flex-direction:column;" id="invIdInvStCol"> Invoice Id
                                    <span style="color: gray; font-size:12px;" id="invoiceIdGenStCol"></span></span>
                                    <input type="hidden" name="" id="valueInvStCol">
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-star'></i> <span
                                    style="display: flex; flex-direction:column;"> Invoice
                                    Date <span style="color: gray; font-size:12px;" id="dateGenStCol"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-star-half'></i><span
                                    style="display: flex; flex-direction:column;"> Application ID
                                    <span style="color: gray; font-size:12px;" id="applicationGenStCol"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-phone'></i><span
                                    style="display: flex; flex-direction:column;"> Total Amount
                                    <span style="color: gray; font-size:12px;" id="amountGenStCol"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bx-desktop'></i><span
                                    style="display: flex; flex-direction:column;"> Total Amount<span
                                        style="color: gray; font-size:12px;" id="gstGenStCol"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-file-blank'></i><span
                                    style="display: flex; flex-direction:column;"> College Payable Amount
                                    <span style="color: gray; font-size:12px;" id="finalGenStCol"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-calendar'></i><span
                                    style="display: flex; flex-direction:column;"> Total Paid
                                    <span style="color: gray; font-size:12px;" id="paidGenStCol"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-user'></i><span
                                    style="display: flex; flex-direction:column;"> Status
                                    <span style="color: gray; font-size:12px;" id="statusGenStCol"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-user'></i><span
                                    style="display: flex; flex-direction:column;"> Outstanding Amount
                                    <span style="color: gray; font-size:12px;" id="outstandingGenStCol"></span></span>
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
                                        style="margin: 2px; padding: 8px;" data-url="" id="printBtnGenStCol">
                                        <iconify-icon icon="fluent:print-20-filled" width="18"></iconify-icon> Print
                                        Invoice
                                    </a>
                                    <a href=""
                                        class="btn btn-gradient-primary btn-flat pull-right marginRight addPaymentInvStCol"
                                        data-bs-toggle="modal" data-bs-target="#addPaymentInvoiceStCol"
                                        style="margin: 2px; padding: 8px;" data-url="" id="addPaymentInvStCol">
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
                                <table class="table table-striped table-nowrap custom-table mb-0 userTableDemoStCol"
                                    id="userTableDemoStCol">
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
<div class="modal right fade" id="addPaymentInvoiceStCol" tabindex="-1" role="dialog" aria-modal="true">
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
                            action="/invclientViewPaymentStCol/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <table style="width: 100%" id="invinsertAndDeleteTablePaymentGeneralStCol">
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
                                                <select class="form-control" id="payGenAppViewCol" name="payGenAppViewCol"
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
                                                    name="invpaymentDateGeneralStCol" value="<?php echo date('Y-m-d'); ?>"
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

                                    <table style="width: 100%" id="invinsertAndDeleteTablePaymentGeneralStCol">
                                        <div class="form-group row">
                                            <input type="hidden" name="invinvoiceIdForPaymentStCol"
                                                id="invinvoiceIdForPaymentStCol" value="Uninvoiced">
                                            <input type="hidden" name="invoutstandingAmountForUpdateStCol"
                                                id="invoutstandingAmountForUpdateStCol" value="Nothing">
                                            <input type="hidden" name="invremainingAmountStCol" id="invremainingAmountStCol">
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
                                                        <input type="text" name='invpaymentAmountGeneralStCol'
                                                            placeholder='Enter Amount' id="invpaymentAmountGeneralStCol"
                                                            class="form-control invpaymentFeeGeneralStCol" step="0.00"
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
                                                        <input type="text" name='invpaymentMethodGeneralStCol'
                                                            placeholder='Enter Payment Method'
                                                            id="invpaymentMethodGeneralStCol" class="form-control"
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

                                                        <select class="form-control" name="invpaymentTypeGeneralStCol"
                                                            id="invpaymentTypeGeneralStCol" required>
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
                                                        <textarea rows="5" name="invpaymentDescriptionGeneralStCol" class="form-control" style="resize: none;"
                                                            placeholder="Description" id="invdescriptionGeneralStCol" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="invgeneralSavePaymentStCol"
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
        $('.viewClientPaymentClassStCol').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $.ajax({
                type: 'GET',
                url: '/clientViewInvoicesStCol/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    if (response['invoiceGeneralStCol'] != null) {
                        $('#invoiceIdGenStCol').text(response['invoiceGeneralStCol'][0].invoiceId);
                        $('#dateGenStCol').text(response['invoiceGeneralStCol'][0].invoiceDate);
                        $('#applicationGenStCol').text(response['invoiceGeneralStCol'][0]
                            .applications);
                        $('#amountGenStCol').text(response['invoiceGeneralStCol'][0].subTotal);
                        $('#gstGenStCol').text(response['invoiceGeneralStCol'][0].totalWithGST);
                        $('#finalGenStCol').text(response['invoiceGeneralStCol'][0].payableToCollege);
                        $('#statusGenStCol').text(response['invoiceGeneralStCol'][0].status);
                        $('#outstandingGenStCol').text(response['invoiceGeneralStCol'][0]
                            .outstandingAmount);
                        $('#valueInvStCol').val(response['invoiceGeneralStCol'][0].invoiceId);
                        var scrt_var = $('#valueInvStCol').val();
                        var strLink = "/printInvoiceStCol/{{ $clientId }}/" + scrt_var;
                        document.getElementById("printBtnGenStCol").setAttribute("href", strLink);
                    }
                }
            });
        });
        $('.addPaymentInvStCol').click(function() {
            var out_amount = $('#outstandingGenStCol').text();
            var inv = $('#invoiceIdGenStCol').text();
            $('#invpaymentAmountGeneralStCol').val(out_amount);
            $('#invoutstandingAmountForUpdateStCol').val(out_amount);
            $('#invinvoiceIdForPaymentStCol').val(inv);
        });
        $(document).on("keyup", '.invpaymentFeeGeneralStCol', function() {
            var out_amount = 0;
            var paying_amount = 0;
            var total_amount = 0;
            out_amount = parseFloat($('#invoutstandingAmountForUpdateStCol').val());
            paying_amount = parseFloat($('#invpaymentAmountGeneralStCol').val());
            if ($('#invpaymentAmountGeneralStCol').val != '' || $('#invpaymentAmountGeneralStCol').val != null) {

                total_amount = parseFloat(out_amount - paying_amount);
            } else {
                total_amount = out_amount;
            }
            $('#invremainingAmountStCol').val(total_amount.toFixed(2));
        });
    });
</script>
<script>
    $(document).ready(function() {
        const table = $("#userTableDemoStCol").DataTable();
        table.clear().draw(); // Empty <tbody>
        $('.viewClientPaymentClassStCol').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $.ajax({
                type: 'GET',
                url: '/clientViewPaymentStCol/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    var len = 0;
                    if (response['paymentGeneralStCol'] != null) {
                        len = response['paymentGeneralStCol'].length;
                    }

                    table.clear().draw(); // Empty <tbody>
                    var tr_str = [];
                    var pay = parseFloat(0.00);
                    if (len > 0) {
                        for (var i = 0; i < len; i++) {
                            var payId = response[
                                    'paymentGeneralStCol'][i]
                                .id;
                            var payDate = response['paymentGeneralStCol'][i]
                                .paymentDate;
                            var amount = response['paymentGeneralStCol'][i].paymentAmount;
                            var paidBy = response['paymentGeneralStCol'][i].paymentMethod;
                            var paymentType = response['paymentGeneralStCol'][i].paymentType;
                            var description = response['paymentGeneralStCol'][i]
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
                    $('#paidGenStCol').text(pay);
                }
            });
        });
    });
</script>
<script>
    function viewClientPaymentStCol() {
        $($("#myTabContent")).hide();
        $($("#myTabContentInvoice")).hide();
        $($("#myTabContentInvoiceSt")).hide();
        $($("#myTabContentInvoiceAgn")).hide();
        $($("#myTabContentInvoiceVis")).hide();
        $($("#myTabContentInvoiceStCol")).show();
    }
</script>

