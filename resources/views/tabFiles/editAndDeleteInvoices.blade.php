{{-- Edit and Delete General Invoice Here --}}
<script>
    $(document).ready(function() {
        $('.editClientInvGen').click(function(event) {
            event.preventDefault();
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $.ajax({
                type: 'GET',
                url: '/editinvoicesGeneral/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    var len = 0;
                    var counter = 0;
                    $('#invoiceGeneralHidden').val(response['editInvoiceGeneral'][0]
                        .invoiceId);
                    $('#invoiceApplicationGener').val(response['editInvoiceGeneral'][0]
                        .applications);
                    $('#invoiceDateGeneral').val(response['editInvoiceGeneral'][0]
                        .invoiceDate);
                    $('#invoiceDueDateGeneral').val(response['editInvoiceGeneral'][0]
                        .dueDate);
                    $('#invoiceApplicationGener').val(response['editInvoiceGeneral'][0]
                        .applicationId);
                    // $('#insertAndDeleteTableGeneral  tbody').empty(); // Empty <tbody>
                    if (response['editInvoiceGeneral'] != null) {
                        len = response['editInvoiceGeneral'].length;
                    }
                    var rowCount = document.getElementById(
                            'insertAndDeleteTableGeneral')
                        .rows.length;
                    if (rowCount > 1) {
                        for (var i = 0; i < rowCount; i++) {
                            var hangoutButton = document.getElementById(
                                "deleteRowGeneral");
                            hangoutButton.click();
                        }
                    }
                    $('#insertAndDeleteTableGeneral tbody').empty();
                    var newRow = '';
                    var cols = '';
                    if (len > 0) {
                        for (var i = 0; i < len; i++) {
                            var username = response['editInvoiceGeneral'][i]
                                .description;
                            var name = response['editInvoiceGeneral'][i].Amount;
                            var email = response['editInvoiceGeneral'][i].GST;
                            // table columns for quotes
                            counter++;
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

                        }
                        $("#insertAndDeleteTableGeneral").append(cols);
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
                    }
                }
            });
        });
        $(".editClientInvGen").click(function(event) {
            $('#tabSubMenu button[data-bs-target="#general"]').tab('show');
            $('#addInvoicesGeneral').modal('show');
        });
        $('.deletemodalGen').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $("#actionId").modal('show');
            $('#actionp').text('Do you really want to Delete Client ?')
            $('#actionbtn').attr('href', "/clientDeleteGeneral/" + spanValue + "/" +
                {{ $clientId }});
        });
    });
</script>
{{-- Edit and delete General Invoice ends here --}}
{{-- Edit and delete Student Invoice starts Here --}}
<script>
    $(document).ready(function() {
        $('.editClientInvGenSt').click(function(event) {
            event.preventDefault();
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $.ajax({
                type: 'GET',
                url: '/editinvoicesGeneralSt/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    var len = 0;
                    var counter = 0;
                    $('#invoiceGeneralHiddenSt').val(response['editInvoiceGeneralSt'][0]
                        .invoiceId);
                    $('#invoiceApplicationStud').val(response['editInvoiceGeneralSt'][0]
                        .applications);
                    $('#invoiceDateGeneralStudent').val(response['editInvoiceGeneralSt'][
                        0
                    ].invoiceDate);
                    $('#invoiceApplicationStud').val(response['editInvoiceGeneralSt'][
                        0
                    ].applicationId);
                    $('#invoiceDueDateGeneralStudent').val(response[
                        'editInvoiceGeneralSt'][0].dueDate);
                    $('#tax_amountGeneralStudent').val(response[
                        'editInvoiceGeneralSt'][0].gstTotal);

                    // $('#insertAndDeleteTableGeneral  tbody').empty(); // Empty <tbody>
                    if (response['editInvoiceGeneralSt'] != null) {
                        len = response['editInvoiceGeneralSt'].length;
                    }
                    var rowCount = document.getElementById(
                            'insertAndDeleteTableGeneralStudent')
                        .rows.length;
                    if (rowCount > 1) {
                        for (var i = 0; i < rowCount; i++) {
                            var hangoutButton = document.getElementById(
                                "deleteRowGeneralStudent");
                            hangoutButton.click();
                        }
                    }
                    $('#insertAndDeleteTableGeneralStudent tbody').empty();
                    var newRow = '';
                    var cols = '';
                    if (len > 0) {
                        for (var i = 0; i < len; i++) {
                            var username = response['editInvoiceGeneralSt'][i]
                                .description;
                            var name = response['editInvoiceGeneralSt'][i].Amount;
                            var email = response['editInvoiceGeneralSt'][i].GST;
                            // table columns for quotes
                            counter++;
                            // Table columns for general
                            cols +=
                                '<tr><td><div class="input-group mb-3 counterVarStudent">' +
                                counter +
                                '</div></td>';
                            cols +=
                                '<td><div class="input-group mb-3"><input type="text" class="form-control" placeholder="Enter Description" value="' +
                                username +
                                '"  name="invoicedescriptionGeneralStudent[]" aria-label="descriptionGeneralStudent" aria-describedby="basic-addon1GeneralStudent" required></div></td>';
                            cols +=
                                '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span></div><input type="text" name="amountGeneralStudent[]" placeholder="Enter Amount" id="amountGeneralStudent_0" class="form-control feeGeneralStudent" step="0.00" min="0" value="' +
                                name +
                                '"  autocomplete="off" required/></td></div></td></tr>';
                        }
                        $("#insertAndDeleteTableGeneralStudent").append(cols);
                        // general calculation js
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
                    }
                }
            });
        });
        $(".editClientInvGenSt").click(function(event) {
            $('#tabSubMenu button[data-bs-target="#studentAccount"]').tab('show');
            $('#addInvoicesGeneralStudent').modal('show');
        });
        $('.deletemodalGenSt').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $("#actionId").modal('show');
            $('#actionp').text('Do you really want to Delete Client ?')
            $('#actionbtn').attr('href', "/clientDeleteGeneralSt/" + spanValue + "/" +
                {{ $clientId }});
        });
    });
</script>
{{-- Edit and delete Student Invoice ends here --}}
{{-- Edit and delete Visa Invoice starts Here --}}
<script>
    $(document).ready(function() {
        $('.editClientInvGenStVisa').click(function(event) {
            event.preventDefault();
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $.ajax({
                type: 'GET',
                url: '/editinvoicesGeneralStVisa/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    var len = 0;
                    var counter = 0;
                    $('#invoiceGeneralHiddenStVisa').val(response[
                            'editInvoiceGeneralStVisa'][0]
                        .invoiceId);
                    $('#paymentApplicationAnother').val(response['editInvoiceGeneralStVisa']
                        [0]
                        .applications);
                    $('#invoiceDateGeneralStudentVis').val(response[
                        'editInvoiceGeneralStVisa'][
                        0
                    ].invoiceDate);
                    $('#invoiceDueDateGeneralStudentVis').val(response[
                        'editInvoiceGeneralStVisa'][0].dueDate);
                        
                    $('#paymentApplicationAnother').val(response[
                        'editInvoiceGeneralStVisa'][0].applicationId);
                        
                    // $('#insertAndDeleteTableGeneral  tbody').empty(); // Empty <tbody>
                    if (response['editInvoiceGeneralStVisa'] != null) {
                        len = response['editInvoiceGeneralStVisa'].length;
                    }
                    var rowCount = document.getElementById(
                            'insertAndDeleteTableGeneralStudentVis')
                        .rows.length;
                    if (rowCount > 1) {
                        for (var i = 0; i < rowCount; i++) {
                            var hangoutButton = document.getElementById(
                                "deleteRowGeneralStudentVis");
                            hangoutButton.click();
                        }
                    }
                    $('#insertAndDeleteTableGeneralStudentVis tbody').empty();
                    var newRow = '';
                    var cols = '';
                    if (len > 0) {
                        for (var i = 0; i < len; i++) {
                            var username = response['editInvoiceGeneralStVisa'][i]
                                .description;
                            var name = response['editInvoiceGeneralStVisa'][i].Amount;
                            var email = response['editInvoiceGeneralStVisa'][i].GST;
                            // table columns for quotes
                            counter++;
                            // Table columns for general
                            // visa Row
                            cols +=
                                '<tr><td><div class="input-group mb-3 counterVarStudentVis">' +
                                counter +
                                '</div></td>';
                            cols +=
                                '<td><div class="input-group mb-3"><input type="text" class="form-control" placeholder="Enter Description" value="' +
                                username +
                                '" name="invoicedescriptionGeneralStudentVis[]" aria-label="descriptionGeneralStudentVis" aria-describedby="basic-addon1GeneralStudentVis" required></div></td>';
                            cols +=
                                '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span></div><input type="text" name="amountGeneralStudentVis[]" placeholder="Enter Amount" id="amountGeneralStudentVis_0" class="form-control feeGeneralStudentVis" step="0.00" min="0" value="' +
                                name + '" autocomplete="off" required/></td></div></td>';
                            cols +=
                                '<td><div class="input-group mb-3"><div class="input-group-prepend"><span class="input-group-text form-control">$</span> </div><input type="text" placeholder="10% of Amount" class="form-control gst_valGeneralStudentVis" id="gst_valGeneralStudentVis_0" name="gst_valGeneralStudentVis[]" value="' +
                                email +
                                '" readonly><div class="input-group-append"><span class="input-group-text form-control">GST &nbsp;<label class="container-checkbox"><input type="hidden" name="gstGeneralStudentVis[]" class="gst1GeneralStudentVis form-control" value="off"><input type="checkbox" name="gst1GeneralStudentVis[]" class="gstGeneralStudentVis" /><span class="checkmark"></span></label> </span></div></div></td></tr>';
                        }
                        $("#insertAndDeleteTableGeneralStudentVis").append(cols);
                        // general calculation js
                        //student calculation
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
        $(".editClientInvGenStVisa").click(function(event) {
            $('#tabSubMenu button[data-bs-target="#visaAccount"]').tab('show');
            $('#addInvoicesGeneralStudentVis').modal('show');
        });
        $('.deletemodalGenStVisa').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $("#actionId").modal('show');
            $('#actionp').text('Do you really want to Delete Client ?')
            $('#actionbtn').attr('href', "/clientDeleteGeneralStVisa/" + spanValue + "/" +
                {{ $clientId }});
        });
    });
</script>
{{-- Edit and delete College Invoice --}}
<script>
    $(document).ready(function() {
        $('.editClientInvCollege').click(function(event) {
            event.preventDefault();
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $.ajax({
                type: 'GET',
                url: '/editinvoicesGeneralStVisaColl/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    var len = 0;
                    var counter = 0;
                    $('#invoiceGeneralHiddenStVisaColl').val(response[
                        'editInvoiceGeneralStVisaColl'][0].invoiceId);
                    $('#invoiceApplication').val(response['editInvoiceGeneralStVisaColl'][0]
                        .applicationId);
                    $('#dateCollege').val(response['editInvoiceGeneralStVisaColl'][0]
                        .invoiceDate);
                    $('#tutionFee').val(response['editInvoiceGeneralStVisaColl'][0].tution);
                    $('#descriptionCol').val(response['editInvoiceGeneralStVisaColl'][0]
                        .description);
                    $('#enrollmentFee').val(response['editInvoiceGeneralStVisaColl'][0]
                        .enrollment);
                    $('#commission').val(response['editInvoiceGeneralStVisaColl'][0]
                        .commissionPercent);
                    $('#materialFee').val(response['editInvoiceGeneralStVisaColl'][0]
                        .material);
                    $('#commissionAmount').val(response['editInvoiceGeneralStVisaColl'][0]
                        .commissionAmount);
                    $('#COEFee').val(response['editInvoiceGeneralStVisaColl'][0].coe);
                    $('#commissionGST').val(response['editInvoiceGeneralStVisaColl'][0]
                        .commissionGST);
                    $('#otherFee').val(response['editInvoiceGeneralStVisaColl'][0]
                        .otherFee);
                    $('#subTotal').val(response['editInvoiceGeneralStVisaColl'][0]
                        .subTotal);
                    $('#otherAmount').val(response['editInvoiceGeneralStVisaColl'][0]
                        .amount);
                    $('#otherDescrption').val(response['editInvoiceGeneralStVisaColl'][0]
                        .descriptionOther);
                    $('#commissionGSTOther').val(response['editInvoiceGeneralStVisaColl'][0]
                        .GST);
                    $('#subTotalCollege').val(response['editInvoiceGeneralStVisaColl'][0]
                        .subTotalOther);
                    $('#totalGSTCollege').val(response['editInvoiceGeneralStVisaColl'][0]
                        .totalWithGST);
                    $('#totGST').val(response['editInvoiceGeneralStVisaColl'][0].totalGST);
                    $('#payableCollege').val(response['editInvoiceGeneralStVisaColl'][0]
                        .payableToCollege);

                    checkBoxAll();

                    function checkBoxAll() {
                        var gstAmount = $('#commissionAmount').val();
                        var tution = $('#tutionFee').val();
                        var comPer = $('#commission').val();
                        var comPercent = parseFloat(comPer);
                        var am = parseFloat(gstAmount);
                        var tut = parseFloat(tution);
                        var per = parseFloat((tut * comPercent) / 100);
                        if (am > 0) {
                            if (am < per) {
                                $("#checkboxComm").prop("checked", true);
                            }
                        }
                        var gstAmount1 = $('#commissionGST').val();
                        var am1 = parseFloat(gstAmount1);
                        if (am1 > 0) {
                            $("#checkboxGST").prop("checked", true);
                        }

                        var gstAmount3 = $('#commissionGSTOther').val();
                        var am3 = parseFloat(gstAmount3);
                        if (am3 > 0) {
                            $("#gstotherGST").prop("checked", true);
                        }

                    }
                }


            });
        });
        $(".editClientInvCollege").click(function(event) {
            $('#tabSubMenu button[data-bs-target="#collegeAccount"]').tab('show');
            $('#addInvoicesGeneralStudentCollege').modal('show');
        });
        $('.deletemodalGenStVisaColl').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $("#actionId").modal('show');
            $('#actionp').text('Do you really want to Delete Client ?')
            $('#actionbtn').attr('href', "/clientDeleteGeneralStVisaColl/" + spanValue + "/" +
                {{ $clientId }});
        });
        $('#addInvoicesGeneralStudentCollege').on('hidden.bs.modal', function() {
            $('input[type=date]').val('');
            $('input[type=text]').val('');
            $('#myCheckbox').prop('checked', false);
            $('#checkboxGST').prop('checked', false);
            $('#gstotherGST').prop('checked', false);
            $('#checkboxComm').prop('checked', false);
            $('#dateCollege').val("<?php echo date('Y-m-d'); ?>");
        });
    });
</script>
{{-- Edit and delete Agent Invoice --}}
<script>
    $(document).ready(function() {
        $('.editClientInvCollegeAg').click(function(event) {
            event.preventDefault();
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $.ajax({
                type: 'GET',
                url: '/editinvoicesGeneralStVisaCollAg/' + spanValue + '/' +
                    {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    var len = 0;
                    var counter = 0;
                    $('#invoiceGeneralHiddenStVisaCollAg').val(response[
                        'editInvoiceGeneralStVisaCollAg'][0].invoiceId);
                    $('#invoiceApplicationAg').val(response[
                            'editInvoiceGeneralStVisaCollAg'][0]
                        .applicationId);
                    $('#dateCollegeAg').val(response['editInvoiceGeneralStVisaCollAg'][0]
                        .invoiceDate);
                    $('#tutionFeeAg').val(response['editInvoiceGeneralStVisaCollAg'][0]
                        .tution);
                    $('#descriptionAg').val(response['editInvoiceGeneralStVisaCollAg'][0]
                        .description);
                    $('#commissionAg').val(response['editInvoiceGeneralStVisaCollAg'][0]
                        .commissionPercent);
                    $('#commissionAmountAg').val(response['editInvoiceGeneralStVisaCollAg'][
                            0
                        ]
                        .commissionAmount);
                    $('#commissionGSTAg').val(response['editInvoiceGeneralStVisaCollAg'][0]
                        .commissionGST);
                    $('#dueDateCollegeAg').val(response['editInvoiceGeneralStVisaCollAg'][0]
                        .dueDate);

                    checkBoxAllAg();

                    function checkBoxAllAg() {
                        var gstAmount = $('#commissionAmountAg').val();
                        var tution = $('#tutionFeeAg').val();
                        var comPer = $('#commissionAg').val();
                        var comPercent = parseFloat(comPer);
                        var am = parseFloat(gstAmount);
                        var tut = parseFloat(tution);
                        var per = parseFloat((tut * comPercent) / 100);
                        if (am > 0) {
                            if (am < per) {
                                $("#checkboxCommAg").prop("checked", true);
                            }
                        }
                        var gstAmount1 = $('#commissionGSTAg').val();
                        var am1 = parseFloat(gstAmount1);
                        if (am1 > 0) {
                            $("#checkboxGSTAg").prop("checked", true);
                        }
                    }
                }


            });
        });
        $(".editClientInvCollegeAg").click(function(event) {
            $('#tabSubMenu button[data-bs-target="#subAgentAccount"]').tab('show');
            $('#addInvoicesGeneralStudentCollegeAg').modal('show');
        });
        $('.deletemodalGenStVisaCollAg').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            $("#actionId").modal('show');
            $('#actionp').text('Do you really want to Delete Client ?')
            $('#actionbtn').attr('href', "/clientDeleteGeneralStVisaCollAg/" + spanValue + "/" +
                {{ $clientId }});
        });
        $('#addInvoicesGeneralStudentCollegeAg').on('hidden.bs.modal', function() {
            $('input[type=date]').val('');
            $('input[type=text]').val('');
            $('#myCheckbox').prop('checked', false);
            $('#checkboxGST').prop('checked', false);
            $('#gstotherGST').prop('checked', false);
            $('#checkboxComm').prop('checked', false);
            $('#dateCollege').val("<?php echo date('Y-m-d'); ?>");
        });
    });
</script>
