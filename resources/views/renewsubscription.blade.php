@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span>Send Email
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Renew Subscription</li>
                    </ul>
                </div>
            </div>

            <div class="page-header pt-3 mb-0 ">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-4">
                                <div class="card">
                                    <div class="card-header">
                                        General Information
                                    </div>
                                    <div class="card-body">
                                        <ul>
                                            <li class=""><b>Agency Id</b><br><span style="color: rgb(150, 147, 147)">{{$Agency->id}}</span></li>
                                            <li class=""><b>Agency Name</b><span style="color: rgb(150, 147, 147)">{{$Agency->name}}</span></li>
                                            <li class=""><b>Start Date</b><span style="color: rgb(150, 147, 147)">{{$Agency->subscriptionDate}}</span></li>
                                            <li class=""><b>End Date</b><span style="color: rgb(150, 147, 147)">{{$Agency->endDate}}</span></li>
                                            <li class=""><b>Subscription Remaining</b><span style="color: rgb(150, 147, 147)"></span></li>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-8">
                                <div class="card">
                                    <div class="card-header">
                                        Renew Subscription
                                    </div>
                                    <div class="card-body">
                                        <form action="" method="post">
                                            @csrf
                                            <label for=""><b>Base Subscription:</b><span>$500</span></label><br>
                                            <label for=""><b>Current Users:</b><span>{{$Agency->userLimit}}*$10=</span> <span>${{$Agency->userLimit * 10}}</span></label><br>
                                            <label for=""><b>Base Subscription:</b><span>$500</span></label>
                                            <div class="form-group">
                                                <label for="" class="form-label">Duration of Subscription</label>
                                                <select name="duration" id="" class="form-control">
                                                    <option value="1">1 Year</option>
                                                    <option value="2">2 Year</option>
                                                    <option value="3">3 Year</option>
                                                    <option value="4">4 Year</option>
                                                    <option value="5">5 Year</option>
                                                </select>
                                            </div>
                                            <script src="https://checkout.stripe.com/checkout.js"
                                            class="stripe-button"
                                            data-key = "pk_test_51LjPcmIVAZoSq9NQQr9PdiHZ3ngS3GTSNpeYiGTueQl9qkT36aIxo13FEUCySEzdrp9R7QEJCDVVEE0yx70u6dqF0032UhqFhd";
                                            data-name = "Edutech"
                                            data-image="https://dcassetcdn.com/design_img/2464934/51618/51618_12958669_2464934_22561a94_image.jpg"
                                            data-currency = "USD"
                                            ></script>
                                        </form>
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

    <div class="modal fade" id="success" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <p>{{ session('status') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" id="closeAlert" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <script>

        $(document).ready(function(response){

            @if(session('status'))
            $('#success').modal('show');
              @endif
        });

        </script>
@endsection
