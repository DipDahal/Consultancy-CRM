<script>
    $(document).ready(function() {
        $('.editPayGen').click(function(event) {
            event.preventDefault();
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            var invoiceOrNot = $(this).closest("tr").find('td:eq(6)').text();
            $.ajax({
                type: 'GET',
                url: '/editPayGen/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    var len = 0;
                    var counter = 0;
                    $('#paymentDateGeneralPO').val(response['editInvGen'][0]
                        .paymentDate);
                    $('#paymentAmountGeneralPO').val(response['editInvGen'][0]
                        .paymentAmount);
                    $('#paymentMethodGeneralPO').val(response['editInvGen'][0]
                        .paymentMethod);
                    $('#paymentTypeGeneralPO').val(response['editInvGen'][0]
                        .paymentType);
                    $('#descriptionGeneralPO').val(response['editInvGen'][0]
                        .paymentDescription);
                    $('#iddPO').val(response['editInvGen'][0]
                        .id);
                    $('#paymentInvoiceIdPO').val(invoiceOrNot);
                    // $('#paymentMethodGeneral').val(response['editInvGen'][0]
                    //     .dueDate);
                    // $('#paymentMethodGeneral').val(response['editInvGen'][0]
                    //     .dueDate);
                }
            });
        });
        $(".editPayGen").click(function(event) {
            $('#tabSubMenu button[data-bs-target="#general"]').tab('show');
            $('#addPaymentsGeneralPayOnly').modal('show');
        });
        $('#addPaymentsGeneralPayOnly').on('hidden.bs.modal', function() {
            $('#iddPO').val('Uninvoiced');
            $('#paymentInvoiceIdPO').val('Uninvoiced');
            $('#invoiceIdForPaymentPO').val('Uninvoiced');
            $('#outstandingAmountForUpdatePO').val('Nothing');
            $('#descriptionGeneralPO').val('');
            $('#descriptionGeneralPO').val('');
            $('#remainingAmountPO').val('');
            $('#paymentDateGeneralPO').val("<?php echo date('Y-m-d'); ?>");
        });
        $('.deletePayGen').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            var invoiceOrNot = $(this).closest("tr").find('td:eq(6)').text();
            if (invoiceOrNot.toUpperCase().trim() == "UNINVOICED") {
                $("#actionId").modal('show');
                $('#actionp').text('Do you really want to Delete Client ?');
                $('#actionbtn').attr('href', "/deletePayGeneral/" + spanValue + "/" +
                    {{ $clientId }});
            } else {
                alert("The Payment is Invoiced, It cannot be deleted");
            }

        });
        $('.printPayGen').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            var id = 'printPayGen' + spanValue;
            id = id.replace(/\s+/g, '');
            spanValue = Number(spanValue);
            var strLink = "/printPayGeneral/{{ $clientId }}/" + spanValue;
            document.getElementById(id).setAttribute("href", strLink);
        });
    });
</script>
<script>
    $(document).ready(function() {
        $('.editPayGenSt').click(function(event) {
            event.preventDefault();
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            var invoiceOrNot = $(this).closest("tr").find('td:eq(6)').text();
            $.ajax({
                type: 'GET',
                url: '/editPayGenSt/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    var len = 0;
                    var counter = 0;
                    $('#paymentDateGeneralStudentPO').val(response['editInvGenSt'][0]
                        .paymentDate);
                    $('#paymentAmountGeneralStudentPO').val(response['editInvGenSt'][0]
                        .paymentAmount);
                    $('#paymentMethodGeneralStudentPO').val(response['editInvGenSt'][0]
                        .paymentMethod);
                    $('#paymentTypeGeneralStudentPO').val(response['editInvGenSt'][0]
                        .paymentType);
                    $('#descriptionGeneralStudentPO').val(response['editInvGenSt'][0]
                        .paymentDescription);
                    $('#iddPOSt').val(response['editInvGenSt'][0]
                        .id);
                    $('#paymentInvoiceIdPOSt').val(invoiceOrNot);
                    // $('#paymentMethodGeneral').val(response['editInvGenSt'][0]
                    //     .dueDate);
                    // $('#paymentMethodGeneral').val(response['editInvGenSt'][0]
                    //     .dueDate);
                }
            });
        });
        $(".editPayGenSt").click(function(event) {
            $('#tabSubMenu button[data-bs-target="#studentAccount"]').tab('show');
            $('#addPaymentsGeneralStudentPayOnly').modal('show');
        });
        $('#addPaymentsGeneralStudentPayOnly').on('hidden.bs.modal', function() {
            $('#iddSt').val('Uninvoiced');
            $('#paymentInvoiceIdPOSt').val('Uninvoiced');
            $('#invoiceIdForPaymentStudentPO').val('Uninvoiced');
            $('#outstandingAmountForUpdateStudentPO').val('Nothing');
            $('#remainingAmountStudentPO').val('');
            $('#paymentAmountGeneralStudentPO').val('');
            $('#paymentMethodGeneralStudentPO').val('');
            $('#paymentTypeGeneralStudentPO').val('');
            $('#descriptionGeneralStudentPO').val('');
            $('#paymentDateGeneralStudentPO').val("<?php echo date('Y-m-d'); ?>");
        });
        $('.deletePayGenSt').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            var invoiceOrNot = $(this).closest("tr").find('td:eq(6)').text();
            if (invoiceOrNot.toUpperCase().trim() == "UNINVOICED") {
                $("#actionId").modal('show');
                $('#actionp').text('Do you really want to Delete Client ?');
                $('#actionbtn').attr('href', "/deletePayGeneralSt/" + spanValue + "/" +
                    {{ $clientId }});
            } else {
                alert("The Payment is Invoiced, It cannot be deleted");
            }

        });
        $('.printPayGenSt').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            var id = 'printPayGenSt' + spanValue;
            id = id.replace(/\s+/g, '');
            spanValue = Number(spanValue);
            var strLink = "/printPayGeneralSt/{{ $clientId }}/" + spanValue;
            document.getElementById(id).setAttribute("href", strLink);
        });
    });
</script>
<script>
    $(document).ready(function() {
        $('.editPayGenStCol').click(function(event) {
            event.preventDefault();
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            var invoiceOrNot = $(this).closest("tr").find('td:eq(6)').text();
            $.ajax({
                type: 'GET',
                url: '/editPayGenStCol/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    var len = 0;
                    var counter = 0;
                    $('#paymentDateGeneralStudentCollegePO').val(response['editInvGenStCol'][0]
                        .paymentDate);
                    $('#paymentAmountGeneralStudentCollegePO').val(response['editInvGenStCol'][0]
                        .paymentAmount);
                    $('#paymentMethodGeneralStudentCollegePO').val(response['editInvGenStCol'][0]
                        .paymentMethod);
                    $('#paymentTypeGeneralStudentCollegePO').val(response['editInvGenStCol'][0]
                        .paymentType);
                    $('#descriptionGeneralStudentCollegePO').val(response['editInvGenStCol'][0]
                        .paymentDescription);
                    $('#iddPOStCol').val(response['editInvGenStCol'][0]
                        .id);
                    $('#paymentInvoiceIdPOStCol').val(invoiceOrNot);
                }
            });
        });
        $(".editPayGenStCol").click(function(event) {
            $('#tabSubMenu button[data-bs-target="#collegeAccount"]').tab('show');
            $('#addPaymentsGeneralStudentCollegePayOnly').modal('show');
        });
        $('#addPaymentsGeneralStudentCollegePayOnly').on('hidden.bs.modal', function() {
            $('#paymentApplicationPO').val('');
            $('#iddPOStCol').val('Uninvoiced');
            $('#paymentInvoiceIdPOStCol').val('Uninvoiced');
            $('#invoiceIdForPaymentStudentCollegePO').val('Uninvoiced');
            $('#outstandingAmountForUpdateStudentCollegePO').val('Nothing');
            $('#remainingAmountStudentCollegePO').val('');
            $('#paymentAmountGeneralStudentCollegePO').val('');
            $('#paymentMethodGeneralStudentCollegePO').val('');
            $('#paymentTypeGeneralStudentCollegePO').val('');
            $('#descriptionGeneralStudentCollegePO').val('');
            $('#paymentDateGeneralStudentCollegePO').val("<?php echo date('Y-m-d'); ?>");
        });
        $('.deletePayGenStCol').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            var invoiceOrNot = $(this).closest("tr").find('td:eq(6)').text();
            if (invoiceOrNot.toUpperCase().trim() == "UNINVOICED") {
                $("#actionId").modal('show');
                $('#actionp').text('Do you really want to Delete Client ?');
                $('#actionbtn').attr('href', "/deletePayGeneralStCol/" + spanValue + "/" +
                    {{ $clientId }});
            } else {
                alert("The Payment is Invoiced, It cannot be deleted");
            }

        });
        $('.printPayGenStCol').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            var id = 'printPayGenStCol' + spanValue;
            id = id.replace(/\s+/g, '');
            spanValue = Number(spanValue);
            var strLink = "/printPayGeneralStCol/{{ $clientId }}/" + spanValue;
            document.getElementById(id).setAttribute("href", strLink);
        });
    });
</script>
<script>
    $(document).ready(function() {
        $('.editPayGenStColAg').click(function(event) {
            event.preventDefault();
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            var invoiceOrNot = $(this).closest("tr").find('td:eq(6)').text();
            $.ajax({
                type: 'GET',
                url: '/editPayGenStColAg/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    var len = 0;
                    var counter = 0;
                    $('#paymentDateGeneralStudentCollegeAgPO').val(response['editInvGenStCol'][0]
                        .paymentDate);
                    $('#paymentAmountGeneralStudentCollegeAgPO').val(response['editInvGenStCol'][0]
                        .paymentAmount);
                    $('#paymentMethodGeneralStudentCollegeAgPO').val(response['editInvGenStCol'][0]
                        .paymentMethod);
                    $('#paymentTypeGeneralStudentCollegeAgPO').val(response['editInvGenStCol'][0]
                        .paymentType);
                    $('#descriptionGeneralStudentCollegeAgPO').val(response['editInvGenStCol'][0]
                        .paymentDescription);
                    $('#iddPOStColAg').val(response['editInvGenStCol'][0]
                        .id);
                    $('#paymentInvoiceIdPOStColAg').val(invoiceOrNot);
                }
            });
        });
        $(".editPayGenStColAg").click(function(event) {
            $('#tabSubMenu button[data-bs-target="#subAgentAccount"]').tab('show');
            $('#addPaymentsGeneralStudentCollegeAgPayOnly').modal('show');
        });
        $('#addPaymentsGeneralStudentCollegeAgPayOnly').on('hidden.bs.modal', function() {
            $('#paymentApplicationAgPo').val('');
            $('#iddPOStColAg').val('Uninvoiced');
            $('#paymentInvoiceIdPOStColAg').val('Uninvoiced');
            $('#invoiceIdForPaymentStudentCollegeAgPO').val('Uninvoiced');
            $('#outstandingAmountForUpdateStudentCollegeAgPO').val('Nothing');
            $('#remainingAmountStudentCollegeAgPO').val('');
            $('#paymentAmountGeneralStudentCollegeAgPO').val('');
            $('#paymentMethodGeneralStudentCollegeAgPO').val('');
            $('#paymentTypeGeneralStudentCollegeAgPO').val('');
            $('#descriptionGeneralStudentCollegeAgPO').val('');
            $('#paymentDateGeneralStudentCollegeAgPO').val("<?php echo date('Y-m-d'); ?>");
        });
        $('.deletePayGenStColAg').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            var invoiceOrNot = $(this).closest("tr").find('td:eq(6)').text();
            if (invoiceOrNot.toUpperCase().trim() == "UNINVOICED") {
                $("#actionId").modal('show');
                $('#actionp').text('Do you really want to Delete Client ?');
                $('#actionbtn').attr('href', "/deletePayGeneralStColAg/" + spanValue + "/" +
                    {{ $clientId }});
            } else {
                alert("The Payment is Invoiced, It cannot be deleted");
            }

        });
        $('.printPayGenStColAg').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            var id = 'printPayGenStColAg' + spanValue;
            id = id.replace(/\s+/g, '');
            spanValue = Number(spanValue);
            var strLink = "/printPayGeneralStColAg/{{ $clientId }}/" + spanValue;
            document.getElementById(id).setAttribute("href", strLink);
        });
    });
</script>
<script>
    $(document).ready(function() {
        $('.editPayGenStColAgVis').click(function(event) {
            event.preventDefault();
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            var invoiceOrNot = $(this).closest("tr").find('td:eq(6)').text();
            $.ajax({
                type: 'GET',
                url: '/editPayGenStColAgVis/' + spanValue + '/' + {{ $clientId }},
                dataType: 'json',
                success: function(response) {
                    var len = 0;
                    var counter = 0;
                    $('#paymentDateGeneralStudentVisPO').val(response['editInvGenStColVis'][0]
                        .paymentDate);
                    $('#paymentAmountGeneralStudentVisPO').val(response['editInvGenStColVis'][0]
                        .paymentAmount);
                    $('#paymentMethodGeneralStudentVisPO').val(response['editInvGenStColVis'][0]
                        .paymentMethod);
                    $('#paymentTypeGeneralStudentVisPO').val(response['editInvGenStColVis'][0]
                        .paymentType);
                    $('#descriptionGeneralStudentVisPO').val(response['editInvGenStColVis'][0]
                        .paymentDescription);
                    $('#iddPOStColAgVis').val(response['editInvGenStColVis'][0]
                        .id);
                    $('#paymentInvoiceIdPOStColAgVis').val(invoiceOrNot);
                }
            });
        });
        $(".editPayGenStColAgVis").click(function(event) {
            $('#tabSubMenu button[data-bs-target="#visaAccount"]').tab('show');
            $('#addPaymentsGeneralStudentVisPayOnly').modal('show');
        });
        $('#addPaymentsGeneralStudentVisPayOnly').on('hidden.bs.modal', function() {
            $('#paymentApplicationInvPO').val('');
            $('#iddPOStColAgVis').val('Uninvoiced');
            $('#paymentInvoiceIdPOStColAgVis').val('Uninvoiced');
            $('#invoiceIdForPaymentStudentVisPO').val('Uninvoiced');
            $('#outstandingAmountForUpdateStudentVisPO').val('Nothing');
            $('#remainingAmountStudentVisPO').val('');
            $('#paymentAmountGeneralStudentVisPO').val('');
            $('#paymentMethodGeneralStudentVisPO').val('');
            $('#paymentTypeGeneralStudentVisPO').val('');
            $('#descriptionGeneralStudentVisPO').val('');
            $('#paymentDateGeneralStudentVisPO').val("<?php echo date('Y-m-d'); ?>");
        });
        $('.deletePayGenStColAgVis').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            var invoiceOrNot = $(this).closest("tr").find('td:eq(6)').text();
            if (invoiceOrNot.toUpperCase().trim() == "UNINVOICED") {
                $("#actionId").modal('show');
                $('#actionp').text('Do you really want to Delete Client ?');
                $('#actionbtn').attr('href', "/deletePayGeneralStColAgVis/" + spanValue + "/" +
                    {{ $clientId }});
            } else {
                alert("The Payment is Invoiced, It cannot be deleted");
            }

        });
        $('.printPayGenStColAgVis').click(function() {
            var spanValue = $(this).closest("tr").find('td:eq(1)').text();
            var id = 'printPayGenStColAgVis' + spanValue;
            id = id.replace(/\s+/g, '');
            spanValue = Number(spanValue);
            var strLink = "/printPayGeneralStColAgVis/{{ $clientId }}/" + spanValue;
            document.getElementById(id).setAttribute("href", strLink);
        });
    });
</script>