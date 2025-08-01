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
</head>
<body>
	<section class="h-100 gradient-form" style="background-color: #eee;">
        <div class="container py-5 h-100">
          <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-xl-10">
              <div class="card rounded-3 text-black">
                <div class="row g-0">
                  <div class="col-lg-6">
                    <div class="card-body p-md-2 mx-md-4">
                      <div class="text-center">
                        <img src="{{asset($agency->logo)}}"
                          style="width: 100px; height:100px; object-fit:cover;" alt="logo">
                        <h4 class="mt-1 mb-1 ">{{$agency->name}}</h4>
                      </div>
                      @if(session('Activation'))
                      <div class="alert alert-warning" role="alert">
                        {{session('Activation')}} <a href="/Agency/Activation/{{$agency->id}}">Send Activation Link</a>
                      </div>
                      @endif
                      @if(session('fail'))
                      <div class="alert alert-danger" role="alert">
                        {{session('fail')}}
                      </div>
                      @endif
                        <p>Please login to your account</p>
                        <form action="" method="POST">
                            @csrf
                            <div class="form-outline mb-2">
                                <label class="form-label" for="email">Email</label>
                          <input type="email" name="email" id="email" class="form-control"
                            placeholder="Email" />
                        </div>

                        <div class="form-outline mb-4">
                            <label class="form-label" for="password">Password</label>
                          <input type="password" id="password" name="password" class="form-control" />
                        </div>

                        <div class="text-center pt-1 mb-2 pb-1">
                          <button class="btn btn-primary btn-block fa-lg gradient-custom-2 mb-3" type="submit">Log
                            in</button>
                            <a class="text-muted" href="/Agency/{{$agency->id}}/Forgot">Forgot password?</a>
                        </div>
                    </form>

                        <div class="d-flex align-items-center justify-content-center pb-4">
                            <p class="mb-0 me-2">Don't have an account?</p>
                            <a href="/Agency/register">Register</a>
                        </div>
                    </div>
                  </div>
                  <div class="col-lg-6 d-flex align-items-center gradient-custom-2">
                    <div class="text-white px-3 py-4 p-md-5 mx-md-4">

                      <h4 class="mb-4">We are more than just a company</h4>
                      <p class="small mb-0">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                        tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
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
                    <p>{{ session('status') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" id="closeAlert" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <script>
       @if (session('status'))
                $('#success').modal('show');
        @endif
        $('#closeAlert').click(function() {
                $('#success').modal('hide');
            })
    </script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets\js\jquery.slimscroll.min.js') }}"></script>
</body>
</html>
