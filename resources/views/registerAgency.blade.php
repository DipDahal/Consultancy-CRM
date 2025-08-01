<!DOCTYPE html>
<html>

<head>
    <title>EduTech register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <style>
        .gradient-custom-2 {
            /* fallback for old browsers */
            background: #fccb90;

            /* Chrome 10-25, Safari 5.1-6 */
            background: -webkit-linear-gradient(to right, #ee7724, #d8363a, #dd3675, #b44593);

            /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
            background: linear-gradient(to right, #ee7724, #d8363a, #dd3675, #b44593);
        }

        @media (min-width: 768px) {
            .gradient-form {
                height: 100vh !important;
            }
        }

        @media (min-width: 769px) {
            .gradient-custom-2 {
                border-top-right-radius: .3rem;
                border-bottom-right-radius: .3rem;
            }
        }
    </style>
    <style>
        .circle {
            width: 1rem;
            height: 1rem;
            border: 2px solid #d4d4d4;
            background: #d4d4d4;
            border-radius: 50%;
        }

        .circle:hover {
            background-color: red;
            border: 2px solid red;
            cursor: pointer;

        }

        .circle.active {
            background-color: red;
            border: 2px solid red;
        }

        .progress-background {
            width: 100%;
            height: .3rem;
            background-color: #d4d4d4;
            margin-top: -4.7%;
        }

        .progress-line {
            width: 1%;
            height: .3rem;
            background-color: red;

            /* margin-top: -6%; */
        }

        .tabs-list {
            display: flex;
            flex-direction: row;
            list-style: none;
            justify-content: space-between;


        }

        .tabs-list li {
            /* margin: 0;
            padding: 0; */
            margin-left: -9%;
        }
        .tab-pane{
            transition: .3s opacity ease-out;
        }
    </style>
</head>

<body>
    <section class="h-100 gradient-form" style="background-color: #eee;">
        <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-xl-10">
                    <div class="card rounded-3 text-black">
                        <div class="row g-0">
                            <div class="col-lg-8">
                                <div class="card-body">
                                    <form action="" method="post">
                                        @csrf
                                    <h4 class="text-center" id="text">Company Details</h4>
                                    <ul class="tabs-list mt-4">
                                        <li>

                                            <div class="d-flex flex-column ">

                                                <div class="circle active mt-1"></div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="d-flex flex-column align-items-center">


                                                <div class="circle mt-1"></div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="d-flex flex-column align-items-center">


                                                <div class="circle mt-1"></div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="d-flex flex-column align-items-center">


                                                <div class="circle mt-1"></div>
                                            </div>
                                        </li>


                                    </ul>
                                    <div class="progress-background">

                                        <div class="progress-line"></div>
                                    </div>
                                    <div class="tab-content mt-5" id="myTabContent">
                                        <div class="tab-pane fade show active" id="1" role="tabpanel"
                                            aria-labelledby="home-tab">
                                            <div class="row form-group">
                                                <div class="col">
                                                    <label for="form-label">Company Name <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" name="companyName"
                                                        placeholder="companyName" value="{{old('companyName')}}">
                                                    @error('companyName')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col">
                                                    <label for="form-label">Short Name <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" name="shortName"
                                                        placeholder="Short Name" value="{{old('shortName')}}">
                                                    @error('shortName')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col">
                                                    <label for="form-label">Domain <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" placeholder="example"
                                                        name="domain" value="{{old('domain')}}">
                                                    @error('domain')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col">
                                                    <label for="form-label">ABN/Registration No.<span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" placeholder="ABN"
                                                        name="abn" value="{{old('abn')}}">
                                                    @error('abn')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col">
                                                    <label for="form-label">Email <span
                                                            class="text-danger">*</span></label>
                                                    <input type="email" class="form-control" placeholder="Email"
                                                        name="companyEmail" value="{{old('companyEmail')}}">
                                                    @error('companyEmail')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col">
                                                    <label for="form-label">Phone<span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" placeholder="Phone"
                                                        name="companyPhone" value="{{old('companyPhone')}}">
                                                    @error('companyPhone')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                        </div>
                                        <div class="tab-pane fade " id="2" role="tabpanel"
                                            aria-labelledby="profile-tab">
                                            <div class="row form-group">
                                                <div class="col">
                                                    <label for="form-label">Street<span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" placeholder="street"
                                                        name="street" value="{{old('street')}}">
                                                    @error('street')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col">
                                                    <label for="form-label">Subrub<span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" placeholder="Subrub"
                                                        name="subrub" value="{{old('subrub')}}">
                                                    @error('subrub')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col">
                                                    <label for="form-label">Postcode<span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" placeholder="postcode"
                                                        name="postcode" value="{{old('postcode')}}">
                                                    @error('postcode')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col">
                                                    <label for="form-label">State<span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" placeholder="state"
                                                        name="state" value="{{old('state')}}">
                                                    @error('state')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col">
                                                    <label for="form-label">Country <span
                                                            class="text-danger">*</span></label>
                                                    <select name="country" id="" class="form-control" ">
                                                    <option value="">Select Country</option>
                                                        @foreach ($country as $country)
                                                            <option value="{{ $country->name }}"  @if (old('country') === $country->name)
                                                                selected
                                                            @endif>{{ $country->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('country')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                        </div>
                                        <div class="tab-pane fade" id="3" role="tabpanel"
                                            aria-labelledby="contact-tab">
                                            <div class="row form-group">
                                                <div class="col">
                                                    <label for="form-label" class="form-label">First name<span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control"
                                                        placeholder="First Name" name="firstName" value="{{old('firstName')}}">
                                                    @error('firstName')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col">
                                                    <label for="" class="form-label">Middle Name</label>
                                                    <input type="text" name="middleName" id=""
                                                        class="form-control" placeholder="Middle Name(If any)" value="{{old('middleName')}}">
                                                </div>
                                                <div class="col">
                                                    <label class="form-label">Last Name<span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control"
                                                        placeholder="Last Name" name="lastName" value="{{old('lastName')}}">
                                                    @error('lastName')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col">
                                                    <label for="form-label">Admin Email<span
                                                            class="text-danger">*</span></label>
                                                    <input type="email" class="form-control"
                                                        placeholder="Admin Email" name="adminEmail" value="{{old('adminEmail')}}">
                                                    @error('adminEmail')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col">
                                                    <label for="" class="form-label">Username</label>
                                                    <input type="text" name="userName" id=""
                                                        class="form-control" value="{{old('userName')}}">
                                                    @error('userName')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col">
                                                    <label for="form-label">Password<span
                                                            class="text-danger">*</span></label>
                                                    <input type="password" class="form-control"
                                                        placeholder="Password" name="password">
                                                    @error('password')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col">
                                                    <label for="form-label">Confirm Password<span
                                                            class="text-danger">*</span></label>
                                                    <input type="password" class="form-control"
                                                        placeholder="Confirm Password" name="password_confirmation">
                                                    @error('password_confirmation')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="4" role="tabpanel"
                                            aria-labelledby="contact-tab">
                                            <div class="row form-group">
                                                <div class="col">
                                                    <label class="form-label">Reply Email</label>
                                                    <input type="email" name="replyEmail" class="form-control"
                                                        placeholder="Reply Email" value="{{old('replyEmail')}}">
                                                    @error('replyEmail')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="col">
                                                    <label for="" class="form-label">Gender</label>
                                                    <div class="row">

                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio"
                                                                name="gender" id="male" value="male" @if(old('gender') === "male")
                                                                checked
                                                                @endif
                                                                >
                                                            <label class="form-check-label"
                                                                for="male">Male</label>
                                                        </div>
                                                        <div class="form-check ms-2">
                                                            <input class="form-check-input" type="radio"
                                                                name="gender" id="female" value="female" @if (old('gender') === 'female')
                                                                    checked
                                                                @endif>
                                                            <label class="form-check-label"
                                                                for="female">Female</label>
                                                        </div>
                                                    </div>
                                                    @error('gender')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col">

                                                    <label for="" class="form-label">Subscription (500$/year)
                                                    </label>
                                                    <select name="subscription" class="form-control">

                                                        <option value="1" @if (old('subscription') === 1)
                                                            selected
                                                        @endif>1 Year </option>
                                                        <option value="2"  @if (old('subscription') === 2)
                                                        selected
                                                    @endif>2 Year</option>
                                                        <option value="3" @if (old('subscription') === 3)
                                                        selected
                                                    @endif>3 Year</option>
                                                        <option value="4" @if (old('subscription') === 4)
                                                        selected
                                                    @endif>4 Year</option>
                                                        <option value="5"  @if (old('subscription') === 5)
                                                        selected
                                                    @endif>5 Year</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-end pb-5">
                                                <script src="https://checkout.stripe.com/checkout.js" class="stripe-button"
                                                    data-key="pk_test_51LjPcmIVAZoSq9NQQr9PdiHZ3ngS3GTSNpeYiGTueQl9qkT36aIxo13FEUCySEzdrp9R7QEJCDVVEE0yx70u6dqF0032UhqFhd"
                                                    ; data-name="Edutech"
                                                    data-image="https://dcassetcdn.com/design_img/2464934/51618/51618_12958669_2464934_22561a94_image.jpg"
                                                    data-currency="USD"></script>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-primary"
                                            id="pre-btn">Previous</button>
                                        <button type="button" class="btn btn-primary" id="next-btn">Next</button>
                                    </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-lg-4 d-flex align-items-center gradient-custom-2">
                                <div class="text-white px-3 py-4  mx-md-4">
                                    <h4 class="mb-4">We are more than just a company</h4>
                                    <p class="small mb-0">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed
                                        do eiusmod
                                        tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
                                        quis nostrud
                                        exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <div class="modal fade" id="success" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <p id="showSuccess">{{ session('status') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" id="closeAlert" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            @if (session('status'))
                $('#success').modal('show');
            @endif

            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            })
                    let i = 1;


                    $('#pre-btn').prop('disabled', true);

                    $('#next-btn').click(function() {
                            $('#pre-btn').prop('disabled', false);
                            if (i < 4) {
                                i = i + 1;
                                let index = i - 1;
                                $('.circle:eq(' + index + ')').css('background', 'red');
                                $('.circle:eq(' + index + ')').css('border-color', 'red');

                                    if (i == 1) {
                                        $('#text').text('Company Details');
                                        $('.progress-line').css('width', '1%');
                                        $('#1').addClass('show').addClass('active');
                                        $('#2').removeClass('show').removeClass('active');
                                        $('#3').removeClass('show').removeClass('active');
                                        $('#4').removeClass('show').removeClass('active')
                                    }
                                    if (i == 2) {
                                        $('#text').text('Address');
                                        $('.progress-line').css('width', '33%');
                                        $('#2').addClass('show').addClass('active');
                                        $('#1').removeClass('show').removeClass('active');
                                        $('#3').removeClass('show').removeClass('active');
                                        $('#4').removeClass('show').removeClass('active');

                                    }
                                    if (i == 3) {
                                        $('#text').text('Admin Details');
                                        $('.progress-line').css('width', '66%');
                                        $('#3').addClass('show').addClass('active');
                                        $('#1').removeClass('show').removeClass('active');
                                        $('#2').removeClass('show').removeClass('active');
                                        $('#4').removeClass('show').removeClass('active')
                                    }
                                    if (i == 4) {
                                        $(this).prop('disabled', true);

                                        $('#text').text('Additional Details');
                                        $('.progress-line').css('width', '100%');
                                        $('#4').addClass('show').addClass('active');
                                        $('#1').removeClass('show').removeClass('active');
                                        $('#3').removeClass('show').removeClass('active');
                                        $('#2').removeClass('show').removeClass('active')
                                    }



                            }

                            }); $('#pre-btn').click(function() {
                            $('#next-btn').prop('disabled', false);
                            if (i > 1) {
                                i = i - 1;

                                $('.circle:eq(' + i + ')').css('background', '#d4d4d4');
                                $('.circle:eq(' + i + ')').css('border-color', '#d4d4d4');
                                if (i == 1) {
                                    $(this).prop('disabled', true);
                                    $('#text').text('Company Details');
                                    $('.progress-line').css('width', '1%');
                                    $('#1').addClass('show').addClass('active');
                                    $('#2').removeClass('show').removeClass('active');
                                    $('#3').removeClass('show').removeClass('active');
                                    $('#4').removeClass('show').removeClass('active')
                                }
                                if (i == 2) {
                                    $('#text').text('Address');
                                    $('.progress-line').css('width', '33%');
                                    $('#2').addClass('show').addClass('active');
                                    $('#1').removeClass('show').removeClass('active');
                                    $('#3').removeClass('show').removeClass('active');
                                    $('#4').removeClass('show').removeClass('active');

                                }
                                if (i == 3) {
                                    $('#text').text('Admin Details');
                                    $('.progress-line').css('width', '66%');
                                    $('#3').addClass('show').addClass('active');
                                    $('#1').removeClass('show').removeClass('active');
                                    $('#2').removeClass('show').removeClass('active');
                                    $('#4').removeClass('show').removeClass('active')
                                }
                                if (i == 4) {
                                    $('#text').text('Additional Details');
                                    $('.progress-line').css('width', '100%');
                                    $('#4').addClass('show').addClass('active');
                                    $('#1').removeClass('show').removeClass('active');
                                    $('#3').removeClass('show').removeClass('active');
                                    $('#2').removeClass('show').removeClass('active')
                                }

                            }

                        });
                    });
    </script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets\js\jquery.slimscroll.min.js') }}"></script>
</body>

</html>
