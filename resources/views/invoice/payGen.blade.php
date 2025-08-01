<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Invoice</title>
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/print.css') }}">
    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>

</head>

<body>
    <style>
        .page-break {
            page-break-after: always;
        }

        @media print {
            .hidden-print {
                display: none;
            }
        }
    </style>

    <div class="container">
        <div class="col-md-12">
            <div class="invoice">
                <!-- begin invoice-company -->
                <div class="invoice-company text-inverse f-w-600">
                    <span class="pull-right hidden-print">
                        {{-- <a href="javascript:;" class="btn btn-sm btn-white m-b-10 p-l-5"><i
                            class="fa fa-file t-plus-1 text-danger fa-fw fa-lg"></i> Export as PDF</a> --}}
                        <a href="javascript:;" onclick="window.print()" class="btn btn-sm btn-white m-b-10 p-l-5"><i
                                class="fa fa-print t-plus-1 fa-fw fa-lg"></i> Print</a>
                    </span>
                    {{ $Agency->name }}
                </div>
                <!-- end invoice-company -->
                <!-- begin invoice-header -->
                <div class="invoice-header">
                    <div class="invoice-to">
                        <small>from</small>
                        <address class="m-t-5 m-b-5">
                            <strong
                                class="text-inverse">{{ $clientView->firstName }}&nbsp;{{ $clientView->middleName }}&nbsp;{{ $clientView->lastName }}&nbsp;
                            </strong><br>
                            {{ $clientView->street }} &nbsp; {{ $clientView->subrub }}<br>
                            {{ $clientView->state }},&nbsp; {{ $clientView->postCode }}<br>
                            Phone: {{ $clientView->phoneNumber }}<br>
                            Email: {{ $clientView->emailAddress }}
                        </address>
                    </div>
                    <div class="invoice-from">
                        <small>to</small>
                        <address class="m-t-5 m-b-5">
                            <strong class="text-inverse">{{ $Agency->name }}</strong><br>
                            {{ $Agency->street }} &nbsp; {{ $Agency->subrub }}<br>
                            {{ $Agency->state }},&nbsp; {{ $Agency->postcode }}<br>
                            Phone: {{ $Agency->phone }}<br>
                            Email: {{ $Agency->email }}
                        </address>
                    </div>
                    <div class="invoice-date">
                        <strong class="text-inverse">Payment</strong><br>
                        <div class="date text-inverse m-t-5">
                            @foreach ($paymentUniq as $row)
                                @if ($invType == 'General')
                                    Payment ID: <i> G0{{ $row['id'] }}</i>
                                @endif
                                @if ($invType == 'Student')
                                    Payment ID: <i> S0{{ $row['id'] }}</i>
                                @endif
                                @if ($invType == 'College')
                                    Payment ID: <i> C0{{ $row['id'] }}</i>
                                @endif
                                @if ($invType == 'Agent')
                                    Payment ID: <i> A0{{ $row['id'] }}</i>
                                @endif
                                @if ($invType == 'Visa')
                                    Payment ID: <i> V0{{ $row['id'] }}</i>
                                @endif
                            @endforeach
                        </div>
                        <div class="invoice-detail">
                            @foreach ($paymentUniq as $row)
                                Date: {{ $row['paymentDate'] }}
                            @endforeach
                            <br>
                        </div>
                    </div>
                </div>
                <!-- end invoice-header -->
                <!-- begin invoice-content -->
                <div class="invoice-content">
                    <!-- begin table-responsive -->
                    <div class="table-responsive leftSide">
                        <table class="table table-invoice" style="width: 100%">
                            <thead>
                                <tr>
                                    <th style="text-align: left" width="80%">DESCRIPTION</th>
                                    <th style="text-align: center" width="20%">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payment as $row)
                                    <tr>
                                        <td style="text-align: left">
                                            <span class="text-inverse">{{ $row['paymentDescription'] }}</span><br>
                                        </td style="text-align: center">
                                        <td style="text-align: center">${{ $row['paymentAmount'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- end table-responsive -->
                    <!-- begin invoice-price -->
                    <div class="invoice-price">
                        <div class="invoice-price-left">
                            <div class="invoice-price-row">
                                <div class="sub-price">
                                    <small>SUBTOTAL</small>
                                    @foreach ($paymentUniq as $row)
                                        <span class="text-inverse">${{ $row['paymentAmount'] }}
                                    @endforeach

                                </div>
                            </div>
                        </div>
                        <div class="invoice-price-right">
                            <small>TOTAL</small>
                            @foreach ($paymentUniq as $row)
                                $<span class="f-w-600" id="finalCal">{{ $row['paymentAmount'] }}</span>
                            @endforeach

                        </div>
                    </div>
                    <!-- end invoice-price -->
                </div>

                <!-- end invoice-note -->
                <!-- begin invoice-footer -->
                <div class="invoice-footer">
                    <p class="text-center m-b-5 f-w-600" style="text-transform: uppercase;">
                        Thank you for taking the time.
                    </p>
                    <p class="text-center">
                        <span class="m-r-10"><i class="fa fa-fw fa-lg fa-globe"></i> edutech.encsfood.com</span>
                        <span class="m-r-10"><i class="fa fa-fw fa-lg fa-phone-volume"></i>
                            T:{{ $Agency->phone }}</span>
                        <span class="m-r-10"><i class="fa fa-fw fa-lg fa-envelope"></i> {{ $Agency->email }}</span>
                    </p>
                </div>
                <!-- end invoice-footer -->
            </div>
        </div>

        <script>
            $(document).ready(function() {
                $("#clickAfterPageLoad").trigger('click');
            });
        </script>
        <script>
            $(document).ready(function() {
                $('.paymentInv thead th').each(function(i) {
                    calculateColumn(i);
                });
            });

            function calculateColumn(index) {
                var total = 0;
                $('table tr').each(function() {
                    var value = parseInt($('td', this).eq(index).text());
                    if (!isNaN(value)) {
                        total += value;
                    }
                });
                var disc_amount = parseFloat($('#discountAm').text());
                var final_amount = parseFloat($('#finalCal').text());
                total += disc_amount;
                var rem_amount = final_amount - total;
                $('#totSubGen').text(total.toFixed(2));
                $('#remAmount').text(rem_amount.toFixed(2));
            }
        </script>
    </div>
</body>

</html>
