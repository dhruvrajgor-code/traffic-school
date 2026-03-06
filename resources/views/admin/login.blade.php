<!DOCTYPE html>
<html>

<head>

    <title>Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container">

        <div class="row justify-content-center mt-5">

            <div class="col-md-4">

                <div class="card shadow">

                    <div class="card-body">

                        <div class="text-center mb-3">

                            <img src="{{ asset('images/logo.png') }}" width="120">

                            <h4 class="mt-2">Admin Login</h4>

                        </div>

                        <form method="POST" action="/admin/login">

                            @csrf

                            <div class="mb-3">

                                <input type="email" name="email" class="form-control" placeholder="Email">

                            </div>

                            <div class="mb-3">

                                <input type="password" name="password" class="form-control" placeholder="Password">

                            </div>

                            <button class="btn btn-dark w-100">

                                Login

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>


</html>