<div class="tab-content  bg-light" id="myTabContentInvoiceVis">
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
                                    style="display: flex; flex-direction:column;" id="invIdInvVis"> Invoice Id
                                    <span style="color: gray; font-size:12px;" id="invoiceIdGenVis"
                                        class="invoiceIdGenVis"></span></span>
                                <input type="hidden" id="valueInvVis">
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-star'></i> <span
                                    style="display: flex; flex-direction:column;"> Invoice
                                    Date <span style="color: gray; font-size:12px;" id="dateGenVis"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-star-half'></i><span
                                    style="display: flex; flex-direction:column;"> Application ID
                                    <span style="color: gray; font-size:12px;" id="applicationGenVis"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-phone'></i><span
                                    style="display: flex; flex-direction:column;"> Total Amount
                                    <span style="color: gray; font-size:12px;" id="amountGenVis"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bx-desktop'></i><span
                                    style="display: flex; flex-direction:column;"> Total GST<span
                                        style="color: gray; font-size:12px;" id="gstGenVis"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-file-blank'></i><span
                                    style="display: flex; flex-direction:column;"> Final Total
                                    <span style="color: gray; font-size:12px;" id="finalGenVis"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-calendar'></i><span
                                    style="display: flex; flex-direction:column;"> Total Paid
                                    <span style="color: gray; font-size:12px;" id="paidGenVis"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-user'></i><span
                                    style="display: flex; flex-direction:column;"> Status
                                    <span style="color: gray; font-size:12px;" id="statusGenVis"></span></span>
                            </li>
                            <li style="display: flex; flex-direction:row;"><i class='bx bxs-user'></i><span
                                    style="display: flex; flex-direction:column;"> Outstanding Amount
                                    <span style="color: gray; font-size:12px;" id="outstandingGenVis"></span></span>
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
                                        style="margin: 2px; padding: 8px;" data-url="" id="printBtnGenVis">
                                        <iconify-icon icon="fluent:print-20-filled" width="18"></iconify-icon> Print
                                        Invoice
                                    </a> --}}

                                    <a href=""
                                        class="btn btn-gradient-primary btn-flat pull-right marginRight addPaymentInvVis"
                                        data-bs-toggle="modal" data-bs-target="#addPaymentInvoiceVis"
                                        style="margin: 2px; padding: 8px;" data-url="" id="addPaymentInvVis">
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
                                <table class="table table-striped table-nowrap custom-table mb-0 userTableDemoVis"
                                    id="userTableDemoVis">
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
<div class="modal right fade" id="addPaymentInvoiceVis" tabindex="-1" role="dialog" aria-modal="true">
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
                            action="/invclientViewPaymentVis/{{ $clientId }}/{{ $AuthUser->userName }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <table style="width: 100%" id="invinsertAndDeleteTablePaymentGeneralVis">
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
                                                <select class="form-control" id="payGenAppViewVis" name="payGenAppViewVis"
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
                                                    name="invpaymentDateGeneralVis" value="<?php echo date('Y-m-d'); ?>"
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

                                    <table style="width: 100%" id="invinsertAndDeleteTablePaymentGeneralVis">
                                        <div class="form-group row">
                                            <input type="hidden" name="invinvoiceIdForPaymentVis"
                                                id="invinvoiceIdForPaymentVis" value="Uninvoiced">
                                            <input type="hidden" name="invoutstandingAmountForUpdateVis"
                                                id="invoutstandingAmountForUpdateVis" value="Nothing">
                                            <input type="hidden" name="invremainingAmountVis"
                                                id="invremainingAmountVis">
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
                                                        <input type="text" name='invpaymentAmountGeneralVis'
                                                            placeholder='Enter Amount' id="invpaymentAmountGeneralVis"
                                                            class="form-control invpaymentFeeGeneralVis"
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
                                                        <input type="text" name='invpaymentMethodGeneralVis'
                                                            placeholder='Enter Payment Method'
                                                            id="invpaymentMethodGeneralVis" class="form-control"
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

                                                        <select class="form-control" name="invpaymentTypeGeneralVis"
                                                            id="invpaymentTypeGeneralVis" required>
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
                                                        <textarea rows="5" name="invpaymentDescriptionGeneralVis" class="form-control" style="resize: none;"
                                                            placeholder="Description" id="invdescriptionGeneralVis" required></textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </table>
                                </div>
                            </div>
                            <div class="text-center py-3">
                                <button type="submit" id="invgeneralSavePaymentVis"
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
        $('.viewClientPaymentClassVis').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $.ajax({
                type: 'GET',
                url: '/clientViewInvoicesVis/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    if (response['invoiceGeneralVis'] != null) {
                        $('#invoiceIdGenVis').text(response['invoiceGeneralVis'][0]
                            .invoiceId);
                        $('#dateGenVis').text(response['invoiceGeneralVis'][0].invoiceDate);
                        $('#applicationGenVis').text(response['invoiceGeneralVis'][0]
                            .applications);
                        $('#amountGenVis').text(response['invoiceGeneralVis'][0].subTotal);
                        $('#gstGenVis').text(response['invoiceGeneralVis'][0].gstTotal);
                        $('#finalGenVis').text(response['invoiceGeneralVis'][0].finalTotal);
                        $('#statusGenVis').text(response['invoiceGeneralVis'][0].status);
                        $('#outstandingGenVis').text(response['invoiceGeneralVis'][0]
                            .outstandingAmount);
                        $('#valueInvVis').val(response['invoiceGeneralVis'][0].invoiceId);
                        var scrt_var = $('#valueInvVis').val();
                        var strLink = "/printInvoiceVis/{{ $clientId }}/" + scrt_var;
                        document.getElementById("printBtnGenVis").setAttribute("href",
                            strLink);
                    }
                }
            });
        });
        $('.addPaymentInvVis').click(function() {
            var out_amount = $('#outstandingGenVis').text();
            var inv = $('#invoiceIdGenVis').text();
            $('#invpaymentAmountGeneralVis').val(out_amount);
            $('#invoutstandingAmountForUpdateVis').val(out_amount);
            $('#invinvoiceIdForPaymentVis').val(inv);
        });
        $(document).on("keyup", '.invpaymentFeeGeneralVis', function() {
            var out_amount = 0;
            var paying_amount = 0;
            var total_amount = 0;
            out_amount = parseFloat($('#invoutstandingAmountForUpdateVis').val());
            paying_amount = parseFloat($('#invpaymentAmountGeneralVis').val());
            if ($('#invpaymentAmountGeneralVis').val != '' || $('#invpaymentAmountGeneralVis').val !=
                null) {

                total_amount = parseFloat(out_amount - paying_amount);
            } else {
                total_amount = out_amount;
            }
            $('#invremainingAmountVis').val(total_amount.toFixed(2));
        });
    });
</script>
<script>
    $(document).ready(function() {
        const table = $("#userTableDemoVis").DataTable();
        table.clear().draw(); // Empty <tbody>
        $('.viewClientPaymentClassVis').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $.ajax({
                type: 'GET',
                url: '/clientViewPaymentVis/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    var len = 0;
                    if (response['paymentGeneralVis'] != null) {
                        len = response['paymentGeneralVis'].length;
                    }

                    table.clear().draw(); // Empty <tbody>
                    var tr_str = [];
                    var pay = parseFloat(0.00);
                    if (len > 0) {
                        for (var i = 0; i < len; i++) {
                            var payId = response[
                                    'paymentGeneralVis'][i]
                                .id;
                            var payDate = response['paymentGeneralVis'][i]
                                .paymentDate;
                            var amount = response['paymentGeneralVis'][i].paymentAmount;
                            var paidBy = response['paymentGeneralVis'][i].paymentMethod;
                            var paymentType = response['paymentGeneralVis'][i].paymentType;
                            var description = response['paymentGeneralVis'][i]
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
                    $('#paidGenVis').text(pay);
                }
            });
        });
    });
</script>
<script>
    function viewClientPaymentVis() {
        $($("#myTabContent")).hide();
        $($("#myTabContentInvoice")).hide();
        $($("#myTabContentInvoiceSt")).hide();
        $($("#myTabContentInvoiceStCol")).hide();
        $($("#myTabContentInvoiceAgn")).hide();
        $($("#myTabContentInvoiceVis")).show();
    }
</script>
