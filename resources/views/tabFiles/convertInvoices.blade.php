<script>
    $(document).ready(function() {
        $('.addConvertInvoice').click(function(event) {
            event.preventDefault();
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $.ajax({
                type: 'GET',
                url: '/convertInvoiceFromQuote/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    var len = 0;
                    var counter = 0;
                    $('#invoiceQuoteHidden').val(response['convertToInvoiceGeneral'][0]
                        .invoiceId);
                    $('#quoteIdData').val(response['convertToInvoiceGeneral'][0]
                        .invoiceId);
                    $('#quoteIdDataSt').val(response['convertToInvoiceGeneral'][0]
                        .invoiceId);
                    $('#quoteIdDataStVis').val(response['convertToInvoiceGeneral'][0]
                        .invoiceId);
                    // $('#invoiceQuoteHidden').val(response['convertToInvoiceGeneral'][0]
                    //     .applications);
                    $('#notesQuotes').val(response['convertToInvoiceGeneral'][0]
                        .notes);
                    $('#invoiceDateQuotes').val(response['convertToInvoiceGeneral'][0]
                        .invoiceDate);
                    $('#invoiceDueDateQuotes').val(response['convertToInvoiceGeneral'][0]
                        .dueDate);
                    $('#invoiceDateGeneral').val(response['convertToInvoiceGeneral'][0]
                        .invoiceDate);
                    $('#invoiceDueDateGeneral').val(response['convertToInvoiceGeneral'][0]
                        .dueDate);
                    $('#invoiceDateGeneralStudent').val(response['convertToInvoiceGeneral'][
                        0
                    ].invoiceDate);
                    $('#invoiceDueDateGeneralStudent').val(response[
                        'convertToInvoiceGeneral'][0].dueDate);
                    $('#invoiceDateGeneralStudentVis').val(response[
                        'convertToInvoiceGeneral'][
                        0
                    ].invoiceDate);
                    $('#invoiceDueDateGeneralStudentVis').val(response[
                        'convertToInvoiceGeneral'][0].dueDate);

                    // $('#insertAndDeleteTableGeneral  tbody').empty(); // Empty <tbody>
                    if (response['convertToInvoiceGeneral'] != null) {
                        len = response['convertToInvoiceGeneral'].length;
                    }
                    var rowCountQ = document.getElementById('insertAndDeleteTableQuotes')
                        .rows.length;
                    var rowCount = document.getElementById('insertAndDeleteTableGeneral')
                        .rows.length;
                    var rowCountSt = document.getElementById(
                            'insertAndDeleteTableGeneralStudent')
                        .rows.length;
                    var rowCountStVis = document.getElementById(
                            'insertAndDeleteTableGeneralStudentVis')
                        .rows.length;
                    if (rowCountQ > 1) {
                        for (var i = 0; i < rowCountQ; i++) {
                            var hangoutButton = document.getElementById(
                                "deleteRowQuotes");
                            hangoutButton.click();
                        }
                    }
                    if (rowCount > 1) {
                        for (var i = 0; i < rowCount; i++) {
                            var hangoutButton = document.getElementById(
                                "deleteRowGeneral");
                            hangoutButton.click();
                        }
                    }
                    if (rowCountSt > 1) {
                        for (var i = 0; i < rowCountSt; i++) {
                            var hangoutButton = document.getElementById(
                                "deleteRowGeneralStudent");
                            hangoutButton.click();
                        }
                    }
                    if (rowCountStVis > 1) {
                        for (var i = 0; i < rowCountStVis; i++) {
                            var hangoutButton = document.getElementById(
                                "deleteRowGeneralStudentVis");
                            hangoutButton.click();
                        }
                    }
                    $('#insertAndDeleteTableQuotes tbody').empty();
                    $('#insertAndDeleteTableGeneral tbody').empty();
                    $('#insertAndDeleteTableGeneralStudent tbody').empty();
                    $('#insertAndDeleteTableGeneralStudentVis tbody').empty();
                    var newRow = '';
                    var newRowSt = '';
                    var col = '';
                    var cols = '';
                    var colsSt = '';
                    var colsStVis = '';
                    let mainValue = "";
                    let mainValueSt = "";
                    if (len > 0) {
                        for (var i = 0; i < len; i++) {
                            var username = response['convertToInvoiceGeneral'][i]
                                .description;
                            var name = response['convertToInvoiceGeneral'][i].Amount;
                            var email = response['convertToInvoiceGeneral'][i].GST;
                            // table columns for quotes
                            counter++;
                            col +=
                                '<tr><td><div class="input-group mb-3 counterVarQuote">' +
                                counter +
                                '</div></td>';
                            col +=
                                '<td><div class="input-group mb-3"><input type="text" class="form-control" placeholder="Enter Description" value="' +
                                username +
                                '"  name="invoicedescriptionQuotes[]" aria-label="description" aria-describedby="basic-addon1" required></div></td>';
                            col +=
                                '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span></div><input type="text" name="amountQuotes[]" placeholder="Enter Amount" id="amountQuotes_0" class="form-control feeQuotes" step="0.00" min="0" value="' +
                                name +
                                '"  autocomplete="off" required/></td></div></td>';
                            col +=
                                '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span> </div><input type="text" placeholder="10% of Amount" class="form-control gst_valQuotes" id="gst_valQuotes_0" value="' +
                                email +
                                '"  name="gst_valQuotes[]" readonly><div class="input-group-append"><span class="input-group-text form-control">GST &nbsp;<label class="container-checkbox"><input type="hidden" name="gstQuotes[]" class="gst1Quotes form-control" value="off"><input type="checkbox" name="gst1Quotes[]" class="gstQuotes" /><span class="checkmark"></span></label> </span></div></div></td>';


                            // Table columns for general
                            cols += '<tr><td><div class="input-group mb-3 counterVar">' +
                                counter +
                                '</div></td>';
                            cols +=
                                '<td><div class="input-group mb-3"><input type="text" value="' +
                                username +
                                '" class="form-control" placeholder="Enter Description" name="invoicedescriptionGeneral[]" aria-label="descriptionGeneral" aria-describedby="basic-addon1General" required></div></td>';
                            cols +=
                                '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span></div><input type="text" value="' +
                                name +
                                '" name="amountGeneral[]" placeholder="Enter Amount" id="amountGeneral_0" class="form-control feeGeneral" step="0.00" min="0" value="" autocomplete="off" required/></td></div></td>';
                            cols +=
                                '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span> </div><input type="text" value="' +
                                email +
                                '" placeholder="10% of Amount" class="form-control gst_valGeneral" id="gst_valGeneral_0" name="gst_valGeneral[]" readonly><div class="input-group-append"><span class="input-group-text form-control">GST &nbsp;<label class="container-checkbox"><input type="hidden" name="gstGeneral[]" class="gst1General form-control" value="off"><input type="checkbox" name="gst1General[]" class="gstGeneral" /><span class="checkmark"></span></label> </span></div></div></td></tr>';

                            // student row
                            colsSt +=
                                '<tr><td><div class="input-group mb-3 counterVarStudent">' +
                                counter +
                                '</div></td>';
                            colsSt +=
                                '<td><div class="input-group mb-3"><input type="text" class="form-control" placeholder="Enter Description" value="' +
                                username +
                                '"  name="invoicedescriptionGeneralStudent[]" aria-label="descriptionGeneralStudent" aria-describedby="basic-addon1GeneralStudent" required></div></td>';
                            colsSt +=
                                '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span></div><input type="text" name="amountGeneralStudent[]" placeholder="Enter Amount" id="amountGeneralStudent_0" class="form-control feeGeneralStudent" step="0.00" min="0" value="' +
                                name +
                                '"  autocomplete="off" required/></td></div></td></tr>';
                            // visa Row
                            colsStVis +=
                                '<tr><td><div class="input-group mb-3 counterVarStudentVis">' +
                                counter +
                                '</div></td>';
                            colsStVis +=
                                '<td><div class="input-group mb-3"><input type="text" class="form-control" placeholder="Enter Description" value="' +
                                username +
                                '" name="invoicedescriptionGeneralStudentVis[]" aria-label="descriptionGeneralStudentVis" aria-describedby="basic-addon1GeneralStudentVis" required></div></td>';
                            colsStVis +=
                                '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span></div><input type="text" name="amountGeneralStudentVis[]" placeholder="Enter Amount" id="amountGeneralStudentVis_0" class="form-control feeGeneralStudentVis" step="0.00" min="0" value="' +
                                name + '" autocomplete="off" required/></td></div></td>';
                            colsStVis +=
                                '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span> </div><input type="text" placeholder="10% of Amount" class="form-control gst_valGeneralStudentVis" id="gst_valGeneralStudentVis_0" name="gst_valGeneralStudentVis[]" value="' +
                                email +
                                '" readonly><div class="input-group-append"><span class="input-group-text form-control">GST &nbsp;<label class="container-checkbox"><input type="hidden" name="gstGeneralStudentVis[]" class="gst1GeneralStudentVis form-control" value="off"><input type="checkbox" name="gst1GeneralStudentVis[]" class="gstGeneralStudentVis" /><span class="checkmark"></span></label> </span></div></div></td></tr>';

                        }
                        $("#insertAndDeleteTableQuotes").append(col);
                        $("#insertAndDeleteTableGeneral").append(cols);
                        $("#insertAndDeleteTableGeneralStudent").append(colsSt);
                        $("#insertAndDeleteTableGeneralStudentVis").append(colsStVis);

                        $(document).on("change", '.gstQuotes', function() {

                            if ($(this).is(":checked")) {
                                nearestAmount = $(this).closest('tr').find(
                                    '.feeQuotes').val();
                                gst_val = parseFloat(nearestAmount * 0.1);
                                $(this).closest('tr').find('.gst_valQuotes').val(
                                    gst_val.toFixed(2));
                                $(this).siblings('.gst1Quotes').val('on');
                            } else if ($(this).not(":checked")) {
                                $(this).closest('tr').find('.gst_valQuotes').val(
                                    '0.00');
                                $(this).siblings('.gst1Quotes').val('off');
                            }
                        });
                        $(document).on("keyup", '.feeQuotes', function() {
                            if ($(this).closest('tr').find('.gstQuotes').is(
                                    ":checked")) {
                                nearestAmount = $(this).closest('tr').find(
                                    '.feeQuotes').val();
                                gst_val = parseFloat(nearestAmount * 0.1);
                                $(this).closest('tr').find('.gst_valQuotes').val(
                                    gst_val.toFixed(2));
                                calc_totalQ();
                            } else if ($(this).not(":checked")) {
                                $(this).closest('tr').find('.gst_valQuotes').val(
                                    '0.00');
                                calc_totalQ();
                            }
                        });

                        function calcQ() {
                            $('#insertAndDeleteTableQuotes tbody tr').each(function(i,
                                element) {
                                var html = $(this).html();
                                if (html != '') {
                                    calc_totalQ();
                                }
                            });
                        }
                        calc_totalQ();

                        function calc_totalQ() {
                            total = 0;
                            gst_sum = 0;
                            $('.feeQuotes').each(function() {
                                var gstAmount = $(this).closest('tr').find(
                                    '.gst_valQuotes').val();
                                var am = parseFloat(gstAmount);
                                if (am > 0) {
                                    $(this).closest('tr').find('.gstQuotes').prop(
                                        "checked", true);
                                }
                                if (($(this).val()) != '') {
                                    total += parseFloat($(this).val());
                                    if ($(this).closest('tr').find('.gstQuotes').is(
                                            ':checked')) {
                                        gst_sum += parseFloat($(this).val() * 0.1);
                                    }
                                } else {
                                    total += 0;
                                    if ($(this).closest('tr').find('.gstQuotes').is(
                                            ':checked')) {
                                        gst_sum += parseFloat($(this).val() * 0.1);
                                    }
                                }

                            });
                            $('#sub_totalQuotes').val(total.toFixed(2));
                            $('#tax_amountQuotes').val(gst_sum.toFixed(2));
                            $('#total_amountQuotes').val((gst_sum + total).toFixed(2));
                        }
                        // general calculation js
                        $(document).on("change", '.gstGeneral', function() {
                            if ($(this).is(":checked")) {
                                nearestAmount = $(this).closest('tr').find(
                                    '.feeGeneral').val();
                                gst_val = parseFloat(nearestAmount * 0.1);
                                $(this).closest('tr').find('.gst_valGeneral').val(
                                    gst_val.toFixed(2));
                                $(this).siblings('.gst1General').val('on');
                            } else if ($(this).not(":checked")) {
                                $(this).closest('tr').find('.gst_valGeneral').val(
                                    '0.00');
                                $(this).siblings('.gst1General').val('off');
                            }
                        });
                        $(document).on("keyup", '.feeGeneral', function() {
                            if ($(this).closest('tr').find('.gst').is(":checked")) {
                                nearestAmount = $(this).closest('tr').find(
                                    this).val();
                                gst_val = parseFloat(nearestAmount * 0.1);
                                $(this).closest('tr').find('.gst_valGeneral').val(
                                    gst_val.toFixed(2));
                                calc_totaGInv();
                            } else if ($(this).not(":checked")) {
                                $(this).closest('tr').find('.gst_valGeneral').val(
                                    '0.00');
                                calc_totalGInv();
                            }
                        });

                        function calcGInv() {
                            $('#insertAndDeleteTableGeneral tbody tr').each(function(i,
                                element) {
                                var html = $(this).html();
                                if (html != '') {
                                    calc_totalGInv();
                                }
                            });
                        }
                        calc_totalGInv();

                        function calc_totalGInv() {
                            total = 0;
                            gst_sum = 0;
                            $('.feeGeneral').each(function() {
                                var gstAmount = $(this).closest('tr').find(
                                    '.gst_valGeneral').val();
                                var am = parseFloat(gstAmount);
                                if (am > 0) {
                                    $(this).closest('tr').find('.gstGeneral').prop(
                                        "checked", true);
                                }
                                if (($(this).val()) != '') {
                                    total += parseFloat($(this).val());
                                    if ($(this).closest('tr').find('.gstGeneral')
                                        .is(':checked')) {
                                        gst_sum += parseFloat($(this).val() * 0.1);
                                    }
                                } else {
                                    total += 0;
                                    if ($(this).closest('tr').find('.gstGeneral')
                                        .is(':checked')) {
                                        gst_sum += parseFloat($(this).val() * 0.1);
                                    }
                                }
                            });
                            $('#sub_totalGeneral').val(total.toFixed(2));
                            $('#tax_amountGeneral').val(gst_sum.toFixed(2));
                            $('#total_amountGeneral').val((gst_sum + total).toFixed(2));
                        }
                        //student calculation
                        $(document).on("change", '.gstGeneralStudent', function() {

                            if ($(this).is(":checked")) {
                                nearestAmount = $(this).closest('tr').find(
                                    '.feeGeneralStudent').val();
                                gst_val = parseFloat(nearestAmount * 0.1);
                                $(this).closest('tr').find('.gst_valGeneralStudent')
                                    .val(gst_val.toFixed(2));
                                $(this).siblings('.gst1GeneralStudent').val('on');
                            } else if ($(this).not(":checked")) {
                                $(this).closest('tr').find('.gst_valGeneralStudent')
                                    .val('0.00');
                                $(this).siblings('.gst1GeneralStudent').val('off');
                            }
                        });
                        $(document).on("keyup", '.feeGeneralStudent', function() {
                            if ($(this).closest('tr').find('.gst').is(":checked")) {
                                nearestAmount = $(this).closest('tr').find(
                                    '.feeGeneralStudent').val();
                                gst_val = parseFloat(nearestAmount * 0.1);
                                $(this).closest('tr').find('.gst_valGeneralStudent')
                                    .val(gst_val.toFixed(2));
                                calc_totalGStudent();
                            } else if ($(this).not(":checked")) {
                                $(this).closest('tr').find('.gst_valGeneralStudent')
                                    .val('0.00');
                                calc_totalGStudent();
                            }
                        });
                        $(document).on("keyup", '.discountAmt', function() {
                            calc_totalGStudent();

                        });

                        function calcGStudent() {
                            $('#insertAndDeleteTableGeneralStudent tbody tr').each(function(
                                i, element) {
                                var html = $(this).html();
                                if (html != '') {
                                    calc_totalGStudent();
                                }
                            });
                        }
                        calc_totalGStudent();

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
                                    if ($(this).closest('tr').find(
                                            '.gstGeneralStudent').is(':checked')) {
                                        gst_sum += parseFloat($(this).val() * 0.1);
                                    }
                                } else {
                                    total += 0;
                                    if ($(this).closest('tr').find(
                                            '.gstGeneralStudent').is(':checked')) {
                                        gst_sum += parseFloat($(this).val() * 0.1);
                                    }
                                }

                            });
                            $('#sub_totalGeneralStudent').val(total.toFixed(2));
                            // $('#tax_amountGeneralStudent').val(gst_sum.toFixed(2));
                            $('#total_amountGeneralStudent').val((total - discount).toFixed(
                                2));
                        }
                        // Visa Calculation
                        $(document).on("change", '.gstGeneralStudentVis', function() {

                            if ($(this).is(":checked")) {
                                nearestAmount = $(this).closest('tr').find(
                                    '.feeGeneralStudentVis').val();
                                gst_val = parseFloat(nearestAmount * 0.1);
                                $(this).closest('tr').find(
                                    '.gst_valGeneralStudentVis').val(gst_val
                                    .toFixed(2));
                                $(this).siblings('.gst1GeneralStudentVis').val(
                                    'on');
                            } else if ($(this).not(":checked")) {
                                $(this).closest('tr').find(
                                    '.gst_valGeneralStudentVis').val('0.00');
                                $(this).siblings('.gst1GeneralStudentVis').val(
                                    'off');
                            }
                        });
                        $(document).on("keyup", '.feeGeneralStudentVis', function() {
                            if ($(this).closest('tr').find('.gst').is(":checked")) {
                                nearestAmount = $(this).closest('tr').find(
                                    '.feeGeneralStudentVis').val();
                                gst_val = parseFloat(nearestAmount * 0.1);
                                $(this).closest('tr').find(
                                    '.gst_valGeneralStudentVis').val(gst_val
                                    .toFixed(2));
                                calc_totalGStudentVis();
                            } else if ($(this).not(":checked")) {
                                $(this).closest('tr').find(
                                    '.gst_valGeneralStudentVis').val('0.00');
                                calc_totalGStudentVis();
                            }
                        });

                        function calcGStudentVis() {
                            $('#insertAndDeleteTableGeneralStudentVis tbody tr').each(
                                function(i, element) {
                                    var html = $(this).html();
                                    if (html != '') {
                                        calc_totalGStudentVis();
                                    }
                                });
                        }
                        calc_totalGStudentVis();

                        function calc_totalGStudentVis() {
                            total = 0;
                            gst_sum = 0;
                            $('.feeGeneralStudentVis').each(function() {
                                var gstAmount = $(this).closest('tr').find(
                                    '.gst_valGeneralStudentVis').val();
                                var am = parseFloat(gstAmount);
                                if (am > 0) {
                                    $(this).closest('tr').find(
                                        '.gstGeneralStudentVis').prop(
                                        "checked", true);
                                }
                                if (($(this).val()) != '') {
                                    total += parseFloat($(this).val());
                                    if ($(this).closest('tr').find(
                                            '.gstGeneralStudentVis').is(
                                            ':checked')) {
                                        gst_sum += parseFloat($(this).val() * 0.1);
                                    }
                                } else {
                                    total += 0;
                                    if ($(this).closest('tr').find(
                                            '.gstGeneralStudentVis').is(
                                            ':checked')) {
                                        gst_sum += parseFloat($(this).val() * 0.1);
                                    }
                                }

                            });
                            $('#sub_totalGeneralStudentVis').val(total.toFixed(2));
                            $('#tax_amountGeneralStudentVis').val(gst_sum.toFixed(2));
                            $('#total_amountGeneralStudentVis').val((gst_sum + total)
                                .toFixed(2));
                        }
                    }
                }
            });
        });
    });
    $(".generalInvoiceBtn").click(function(event) {
        $('#invoiceQuoteHidden').val('');
        $('#sub_totalQuotes').val('');
        $('#tax_amountQuotes').val('');
        $('#total_amountQuotes').val('');
        $('#notesQuotes').val('');
        $('#sub_totalGeneralStudent').val('');
        $('#tax_amountGeneralStudent').val('');
        $('#total_amountGeneralStudent').val('');
        $('#invoiceGeneralHiddenStVisa').val('');
        $('#sub_totalGeneralStudentVis').val('');
        $('#tax_amountGeneralStudentVis').val('');
        $('#total_amountGeneralStudentVis').val('');
        $('#invoiceDateQuotes').val("<?php echo date('Y-m-d'); ?>");
        $('#insertAndDeleteTableQuotes  tbody').empty();
        $('#insertRowQuotes').click();
        $('#invoiceDateGeneralStudent').val("<?php echo date('Y-m-d'); ?>");
        $('#insertAndDeleteTableGeneralStudent  tbody').empty();
        $('#insertRowGeneralStudent').click();
        $('#invoiceDateGeneralStudentVis').val("<?php echo date('Y-m-d'); ?>");
        $('#insertAndDeleteTableGeneralStudentVis  tbody').empty();
        $('#insertRowGeneralStudentVis').click();
        $('#convertInvoice').modal('hide');
        $('#tabSubMenu button[data-bs-target="#general"]').tab('show');
        $('#addInvoicesGeneral').modal('show');
    });
    $(".generalInvoiceBtnSt").click(function(event) {
        $('#invoiceQuoteHidden').val('');
        $('#sub_totalQuotes').val('');
        $('#tax_amountQuotes').val('');
        $('#total_amountQuotes').val('');
        $('#notesQuotes').val('');
        $('#invoiceGeneralHidden').val('');
        $('#sub_totalGeneral').val('');
        $('#total_amountGeneral').val('');
        $('#tax_amountGeneral').val('');
        $('#invoiceGeneralHiddenStVisa').val('');
        $('#sub_totalGeneralStudentVis').val('');
        $('#tax_amountGeneralStudentVis').val('');
        $('#total_amountGeneralStudentVis').val('');
        $('select').val('');
        $('#invoiceDateQuotes').val("<?php echo date('Y-m-d'); ?>");
        $('#insertAndDeleteTableQuotes  tbody').empty();
        $('#insertRowQuotes').click();
        $('#invoiceDateGeneral').val("<?php echo date('Y-m-d'); ?>");
        $('#insertAndDeleteTableGeneral  tbody').empty();
        $('#insertRowGeneral').click();
        $('#invoiceDateGeneralStudentVis').val("<?php echo date('Y-m-d'); ?>");
        $('#insertAndDeleteTableGeneralStudentVis  tbody').empty();
        $('#insertRowGeneralStudentVis').click();
        $('#convertInvoice').modal('hide');
        $('#tabSubMenu button[data-bs-target="#studentAccount"]').tab('show');
        $('#addInvoicesGeneralStudent').modal('show');
    });
    $(".generalInvoiceBtnVis").click(function(event) {
        $('#invoiceQuoteHidden').val('');
        $('#sub_totalQuotes').val('');
        $('#tax_amountQuotes').val('');
        $('#total_amountQuotes').val('');
        $('#notesQuotes').val('');
        $('#invoiceGeneralHidden').val('');
        $('#sub_totalGeneral').val('');
        $('#total_amountGeneral').val('');
        $('#tax_amountGeneral').val('');
        $('#invoiceGeneralHiddenSt').val('');
        $('#sub_totalGeneralStudent').val('');
        $('#tax_amountGeneralStudent').val('');
        $('#total_amountGeneralStudent').val('');
        $('#invoiceDateQuotes').val("<?php echo date('Y-m-d'); ?>");
        $('#insertAndDeleteTableQuotes  tbody').empty();
        $('#insertRowQuotes').click();
        $('#invoiceDateGeneral').val("<?php echo date('Y-m-d'); ?>");
        $('#insertAndDeleteTableGeneral  tbody').empty();
        $('#insertRowGeneral').click();
        $('#invoiceDateGeneralStudent').val("<?php echo date('Y-m-d'); ?>");
        $('#insertAndDeleteTableGeneralStudent  tbody').empty();
        $('#insertRowGeneralStudent').click();
        $('#convertInvoice').modal('hide');
        $('#tabSubMenu button[data-bs-target="#visaAccount"]').tab('show');
        $('#addInvoicesGeneralStudentVis').modal('show');
    });
</script>
<script>
    $(function() {
        // delete selected quote
        $('.deletemodalQuo').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $("#actionId").modal('show');
            $('#actionp').text('Do you really want to Delete Client ?')
            $('#actionbtn').attr('href', "/clientDeleteQuote/" + spanValue + "/" + {{ $clientId }});
        });
        //clear modal cache, so that new content can be loaded
        $('#closeModalQuote').click(function(e) {
            e.preventDefault();
            $('#invoiceQuoteHidden').val('');
            $('#sub_totalQuotes').val('');
            $('#tax_amountQuotes').val('');
            $('#total_amountQuotes').val('');
            $('#notesQuotes').val('');
            $('#invoiceGeneralHidden').val('');
            $('#sub_totalGeneral').val('');
            $('#total_amountGeneral').val('');
            $('#tax_amountGeneral').val('');
            $('input[type=text]').val('');
            $('input[type=hidden]').val('');
            $('input[type=date]').val('');
            $('#invoiceGeneralHiddenSt').val('');
            $('#sub_totalGeneralStudent').val('');
            $('#tax_amountGeneralStudent').val('');
            $('#total_amountGeneralStudent').val('');
            $('#invoiceGeneralHiddenStVisa').val('');
            $('#sub_totalGeneralStudentVis').val('');
            $('#tax_amountGeneralStudentVis').val('');
            $('#total_amountGeneralStudentVis').val('');
            $('#invoiceDateQuotes').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableQuotes  tbody').empty();
            $('#insertRowQuotes').click();
            $('#invoiceDateGeneral').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneral  tbody').empty();
            $('#insertRowGeneral').click();
            $('#invoiceDateGeneralStudent').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneralStudent  tbody').empty();
            $('#insertRowGeneralStudent').click();
            $('#invoiceDateGeneralStudentVis').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneralStudentVis  tbody').empty();
            $('#insertRowGeneralStudentVis').click();
        });

        $('#addInvoicesGeneral').on('hidden.bs.modal', function() {
            $('#invoiceQuoteHidden').val('');
            $('#sub_totalQuotes').val('');
            $('#tax_amountQuotes').val('');
            $('#total_amountQuotes').val('');
            $('#notesQuotes').val('');
            $('#invoiceGeneralHidden').val('');
            $('#sub_totalGeneral').val('');
            $('#total_amountGeneral').val('');
            $('#tax_amountGeneral').val('');
            $('input[type=text]').val('');
            $('input[type=hidden]').val('');
            $('input[type=date]').val('');
            $('#invoiceGeneralHiddenSt').val('');
            $('#sub_totalGeneralStudent').val('');
            $('#tax_amountGeneralStudent').val('');
            $('#total_amountGeneralStudent').val('');
            $('#invoiceGeneralHiddenStVisa').val('');
            $('#sub_totalGeneralStudentVis').val('');
            $('#tax_amountGeneralStudentVis').val('');
            $('#total_amountGeneralStudentVis').val('');
            $('#invoiceDateQuotes').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableQuotes  tbody').empty();
            $('#insertRowQuotes').click();
            $('#invoiceDateGeneralStudent').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneralStudent  tbody').empty();
            $('#insertRowGeneralStudent').click();
            $('#invoiceDateGeneralStudentVis').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneralStudentVis  tbody').empty();
            $('#insertRowGeneralStudentVis').click();
            $('#invoiceDateGeneral').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneral  tbody').empty();
            $('#insertRowGeneral').click();

        });
        $('#addInvoicesGeneralStudent').on('hidden.bs.modal', function() {
            $('#invoiceQuoteHidden').val('');
            $('#sub_totalQuotes').val('');
            $('#tax_amountQuotes').val('');
            $('#total_amountQuotes').val('');
            $('#notesQuotes').val('');
            $('#invoiceGeneralHidden').val('');
            $('#sub_totalGeneral').val('');
            $('#total_amountGeneral').val('');
            $('#tax_amountGeneral').val('');
            $('input[type=text]').val('');
            $('input[type=hidden]').val('');
            $('input[type=date]').val('');
            $('#invoiceGeneralHiddenSt').val('');
            $('#sub_totalGeneralStudent').val('');
            $('#tax_amountGeneralStudent').val('');
            $('#total_amountGeneralStudent').val('');
            $('#invoiceGeneralHiddenStVisa').val('');
            $('#sub_totalGeneralStudentVis').val('');
            $('#tax_amountGeneralStudentVis').val('');
            $('#total_amountGeneralStudentVis').val('');
            $('input[type=date]').val('');
            $('#invoiceDateQuotes').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableQuotes  tbody').empty();
            $('#insertRowQuotes').click();
            $('#invoiceDateGeneral').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneral  tbody').empty();
            $('#insertRowGeneral').click();
            $('#invoiceDateGeneralStudentVis').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneralStudentVis  tbody').empty();
            $('#insertRowGeneralStudentVis').click();
            $('#invoiceDateGeneral').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneral  tbody').empty();
            $('#insertRowGeneral').click();
            $('#invoiceDateGeneralStudent').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneralStudent  tbody').empty();
            $('#insertRowGeneralStudent').click();

        });
        $('#addInvoicesGeneralStudentVis').on('hidden.bs.modal', function() {
            $('input[type=text]').val('');
            $('input[type=hidden]').val('');
            $('#invoiceQuoteHidden').val('');
            $('#sub_totalQuotes').val('');
            $('#tax_amountQuotes').val('');
            $('#total_amountQuotes').val('');
            $('#notesQuotes').val('');
            $('#invoiceGeneralHidden').val('');
            $('#sub_totalGeneral').val('');
            $('#total_amountGeneral').val('');
            $('#tax_amountGeneral').val('');
            $('input[type=text]').val('');
            $('input[type=hidden]').val('');
            $('input[type=date]').val('');
            $('#invoiceGeneralHiddenSt').val('');
            $('#sub_totalGeneralStudent').val('');
            $('#tax_amountGeneralStudent').val('');
            $('#total_amountGeneralStudent').val('');
            $('#invoiceGeneralHiddenStVisa').val('');
            $('#sub_totalGeneralStudentVis').val('');
            $('#tax_amountGeneralStudentVis').val('');
            $('#total_amountGeneralStudentVis').val('');
            $('input[type=date]').val('');
            $('#invoiceDateQuotes').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableQuotes  tbody').empty();
            $('#insertRowQuotes').click();
            $('#invoiceDateGeneral').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneral  tbody').empty();
            $('#insertRowGeneral').click();
            $('#invoiceDateGeneralStudent').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneralStudent  tbody').empty();
            $('#insertRowGeneralStudent').click();
            $('#invoiceDateGeneral').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneral  tbody').empty();
            $('#insertRowGeneral').click();
            $('#invoiceDateGeneralStudent').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneralStudent  tbody').empty();
            $('#insertRowGeneralStudent').click();
            $('#invoiceDateGeneralStudentVis').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneralStudentVis  tbody').empty();
            $('#insertRowGeneralStudentVis').click();

        });
        $('#addQuotes').on('hidden.bs.modal', function() {
            $('#invoiceQuoteHidden').val('');
            $('#sub_totalQuotes').val('');
            $('#tax_amountQuotes').val('');
            $('#total_amountQuotes').val('');
            $('#notesQuotes').val('');
            $('#invoiceGeneralHidden').val('');
            $('#sub_totalGeneral').val('');
            $('#total_amountGeneral').val('');
            $('#tax_amountGeneral').val('');
            $('input[type=text]').val('');
            $('input[type=hidden]').val('');
            $('input[type=date]').val('');
            $('#invoiceGeneralHiddenSt').val('');
            $('#sub_totalGeneralStudent').val('');
            $('#tax_amountGeneralStudent').val('');
            $('#total_amountGeneralStudent').val('');
            $('#invoiceGeneralHiddenStVisa').val('');
            $('#sub_totalGeneralStudentVis').val('');
            $('#tax_amountGeneralStudentVis').val('');
            $('#total_amountGeneralStudentVis').val('');
            $('#invoiceDateQuotes').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableQuotes  tbody').empty();
            $('#insertRowQuotes').click();
            $('#invoiceDateGeneral').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneral  tbody').empty();
            $('#insertRowGeneral').click();
            $('#invoiceDateGeneralStudent').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneralStudent  tbody').empty();
            $('#insertRowGeneralStudent').click();
            $('#invoiceDateGeneralStudentVis').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneralStudentVis  tbody').empty();
            $('#insertRowGeneralStudentVis').click();
            $('#invoiceDateGeneral').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneral  tbody').empty();
            $('#insertRowGeneral').click();
            $('#invoiceDateGeneralStudent').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneralStudent  tbody').empty();
            $('#insertRowGeneralStudent').click();
            $('#invoiceDateGeneralStudentVis').val("<?php echo date('Y-m-d'); ?>");
            $('#insertAndDeleteTableGeneralStudentVis  tbody').empty();
            $('#insertRowGeneralStudentVis').click();
        });
    });
</script>
