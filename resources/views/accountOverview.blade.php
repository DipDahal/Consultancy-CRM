@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span> Account Overview
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Account Overview</li>
                    </ul>
                </div>
            </div>




            <div class="row mt-2">
                <div class="col-md-12">
                    <div class="card mb-0">
                        <div class="card-body">
                            <form action="" method="post" id="mainForm">
                                @csrf
                            <div class="d-flex justify-content-between">
                                <div class="form-group">
                                    <label for="">Current Period</label>
                                    <input type="text" name="current" id="current" class="form-control daterange">
                                </div>
                                <div>
                                    Compared To
                                </div>
                                <div class="form-group">
                                    <label for="">Previous Period</label>
                                    <input type="text" name="previous" id="previous" class="form-control datepicker">
                                </div>
                            </div>
                        </form>
                            <div class="row">
                                <div class="col">
                                    <div class="card">
                                        <div class="card-header">
                                            Collage Invoices
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col" id="collageTotal">
                                                    $0.00
                                                </div>
                                                <div class="col">
                                                    <span class="" style="color:grey;" id="collageTotalPrevious">$0.00</span>
                                                </div>
                                            </div>
                                            <canvas id="collage1" style="width: 100%"></canvas>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            Paid Invoice
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col" id="collagePaid">
                                                    $0.00
                                                </div>
                                                <div class="col">
                                                    <span class="" style="color:grey;" id="collagePaidPrevious">$0.00</span>
                                                </div>
                                            </div>
                                            <canvas id="collage2" style="width: 100%"></canvas>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            No of Invoice
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col" id="collageInvoice">
                                                    0
                                                </div>
                                                <div class="col">
                                                    <span class="" style="color:grey;" id="colllageInvoicePrevious">0</span>
                                                </div>
                                            </div>
                                            <canvas id="collage3" style="width: 100%"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card">
                                        <div class="card-header">
                                            Client Invoices
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col" id="clientTotal">
                                                    $0.00
                                                </div>
                                                <div class="col">
                                                    <span class="" style="color:grey;" id="clientTotalPrevious">$0.00</span>
                                                </div>
                                            </div>
                                            <canvas id="Client1" style="width: 100%"></canvas>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            Paid Invoice
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col" id="clientPaid">
                                                    $0.00
                                                </div>
                                                <div class="col">
                                                    <span class="" style="color:grey;" id="clientPaidPrevious">$0.00</span>
                                                </div>
                                            </div>
                                            <canvas id="Client2" style="width: 100%"></canvas>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            Discount Given
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col" id="discount">
                                                    $0.00
                                                </div>
                                                <div class="col">
                                                    <span class="" style="color:grey;" id="discountPrevious">$0.00</span>
                                                </div>
                                            </div>
                                            <canvas id="Client3" style="width: 100%"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card">
                                        <div class="card-header">
                                            Sub Agent Invoices
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col" id="agentTotal">
                                                    $0.00
                                                </div>
                                                <div class="col">
                                                    <span class="" style="color:grey;" id="agentTotalPrevious">$0.00</span>
                                                </div>
                                            </div>
                                            <canvas id="SubAgent1" style="width: 100%"></canvas>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            Paid Invoice
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col" id="agentPaid">
                                                    $0.00
                                                </div>
                                                <div class="col">
                                                    <span class="" style="color:grey;" id="agentPaidPrevious">$0.00</span>
                                                </div>
                                            </div>
                                            <canvas id="SubAgent2" style="width: 100%"></canvas>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            No of Invoice
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col" id="agentInvoice">
                                                    $0.00
                                                </div>
                                                <div class="col">
                                                    <span class="" style="color:grey;" id="agentInvoicePrevious">$0.00</span>
                                                </div>
                                            </div>
                                            <canvas id="SubAgent3" style="width: 100%"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    </div>
<script>
    const labels = ['jan1','jan2','jan3','jan4','jan1','jan2','jan3','jan4','jan1','jan2','jan3','jan4','jan1','jan2','jan3','jan4'];
const data = {
  labels: labels,
  datasets: [{
    data: [65, 59, 80, 81, 56, 55, 40],

    borderColor: 'rgb(75, 192, 192)',

  }]
}
var myChart2 = new Chart($('#collage3'), {
                        type: 'line',
                        data:data,
                        options:{
                            plugins:{
                                legend:{
                                    display:false
                                }
                            }
                        }
                    })

        const myChart = new Chart($('#collage1'), {
            type: 'line',
            data: data,
            options:{
                plugins:{
                    legend:{
                        display:false
                    }
                }
            }
        })
        const myChart1 = new Chart($('#collage2'), {
            type: 'line',
            data: data,
            options:{
                plugins:{
                    legend:{
                        display:false
                    }
                }
            }
        })

        const myChart3 = new Chart($('#Client1'), {
            type: 'line',
            data: data,
            options:{
                plugins:{
                    legend:{
                        display:false
                    }
                }
            }
        })
        const myChart4 = new Chart($('#Client2'), {
            type: 'line',
            data: data,
            options:{
                plugins:{
                    legend:{
                        display:false
                    }
                }
            }
        })
        const myChart5 = new Chart($('#Client3'), {
            type: 'line',
            data: data,
            options:{
                plugins:{
                    legend:{
                        display:false
                    }
                }
            }
        })
        const myChart6 = new Chart($('#SubAgent1'), {
            type: 'line',
            data: data,
            options:{
                plugins:{
                    legend:{
                        display:false
                    }
                }
            }
        })
        const myChart7 = new Chart($('#SubAgent2'), {
            type: 'line',
            data: data,
            options:{
                plugins:{
                    legend:{
                        display:false
                    }
                }
            }
        })
        const myChart8 = new Chart($('#SubAgent3'), {
            type: 'line',
            data: data,
            options:{
                plugins:{
                    legend:{
                        display:false
                    }
                }
            }
        })
        const yesterday = new Date()

yesterday.setDate(yesterday.getDate() - 1)

        $(document).ready(function(){
            // myChart.title.remove();
            $(".datepicker").daterangepicker({maxDate: yesterday,
                ranges: {

           'Last 7 Days': [moment().subtract(6, 'days'), moment()],
           'Last 30 Days': [moment().subtract(29, 'days'), moment()],
           'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
            });
        });
        $('#mainForm').submit(function(e){
            e.preventDefault();
            $.ajax({
                type:'POST',
                url:'/accounts/overview',
                data:$(this).serialize(),
                success:function(response){
                    console.log(response);
                    $('#collageTotal').text("$"+response.collage.totalAmount)
                    $('#collageTotalPrevious').text("$"+response.collage.totalPrevious)
                    $('#collagePaid').text("$"+response.collage.paid)
                    $('#collagePaidPrevious').text("$"+response.collage.pending)
                    $('#collageInvoice').text(response.collage.invoice)
                    $('#collageInvoicePrevious').text(response.collage.invoicePrevious)
                    $('#agentTotal').text("$"+response.agent.totalAmount)
                    $('#agentTotalPrevious').text("$"+response.agent.totalPrevious)
                    $('#agentPaid').text("$"+response.agent.paid)
                    $('#agentPaidPrevious').text("$"+response.agent.pending)
                    $('#agentInvoice').text(response.agent.invoice)
                    $('#agentInvoicePrevious').text(response.agent.invoicePrevious)
                    $('#clientTotal').text("$"+response.client.totalAmount)
                    $('#clientTotalPrevious').text("$"+response.client.totalPrevious)
                    $('#clientPaid').text("$"+response.client.paid)
                    $('#clientPaidPrevious').text("$"+response.client.pending)
                    $('#discount').text("$"+response.client.discount)
                    $('#discountPrevious').text("$"+response.client.discountPrevious)
                    let data = [];
                    response.chart.collegeInvoice.map(element=>{
                        data.push(`${element}`)
                    });
                    let collegeTotal = [];
                    response.chart.collegeTotal.map(element=>{
                        collegeTotal.push(`${element}`)
                    });
                    let clientTotal = [];
                    response.chart.clientTotal.map(element=>{
                        clientTotal.push(`${element}`)
                    });
                    let clientDiscount = [];
                    response.chart.clientDiscount.map(element=>{
                        clientDiscount.push(`${element}`)
                    });
                    let agentTotal = [];
                    response.chart.agentTotal.map(element=>{
                        agentTotal.push(`${element}`)
                    });
                    let agentInvoice = [];
                    response.chart.agentInvoice.map(element=>{
                        agentInvoice.push(`${element}`)
                    });
                    // console.log(data);
                    myChart1.data.labels = response.daterange;
                    myChart1.update();
                    myChart2.data.labels = response.daterange;
                    myChart2.data.datasets[0].data = data;
                    myChart2.update();
                    myChart.data.labels = response.daterange;
                    myChart.data.datasets[0].data = collegeTotal;
                    myChart.update();
                    myChart3.data.labels = response.daterange;
                    myChart3.data.datasets[0].data = clientTotal;
                    myChart3.update();
                    myChart4.data.labels = response.daterange;
                    myChart4.update();
                    myChart5.data.labels = response.daterange;
                    myChart5.data.datasets[0].data = clientDiscount;
                    myChart5.update();
                    myChart6.data.labels = response.daterange;
                    myChart6.data.datasets[0].data = agentTotal;
                    myChart6.update();
                    myChart8.data.labels = response.daterange;
                    myChart8.data.datasets[0].data = agentInvoice;
                    myChart8.update();
                    myChart7.data.labels = response.daterange;
                    myChart7.update();
                    // chart.data.labels[5] = "Newly Added";
                // chart.update();

                }
            })

        });
        $('#current').change(function(){
            $('#mainForm').submit();
        });
        $('#previous').change(function(){
            $('#mainForm').submit();
        });
</script>

@endsection
