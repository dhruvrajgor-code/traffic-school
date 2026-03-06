<!DOCTYPE html>
<html>

<head>

    <title>Admin Panel</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        background: #f4f6f9;
    }

    .sidebar {
        width: 220px;
        height: 100vh;
        position: fixed;
        background: #212529;
        padding-top: 20px;
    }

    .sidebar a {
        color: #fff;
        display: block;
        padding: 12px 20px;
        text-decoration: none;
    }

    .sidebar a:hover {
        background: #343a40;
    }

    .main-content {
        margin-left: 220px;
    }

    .navbar {
        background: white;
        border-bottom: 1px solid #ddd;
    }

    .logo {
        text-align: center;
        margin-bottom: 20px;
    }
    </style>

</head>

<body>

    @include('admin.partials.sidebar')

    <div class="main-content">

        @include('admin.partials.navbar')

        <div class="container-fluid mt-4">

            @yield('content')

        </div>

    </div>

</body>


</html>