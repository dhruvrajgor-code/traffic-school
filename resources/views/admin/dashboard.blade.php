@extends('admin.layouts.app')

@section('content')

<h3 class="mb-4">Dashboard</h3>

<div class="row">

    <div class="col-md-3">

        <div class="card shadow-sm">

            <div class="card-body text-center">

                <h5>Total Users</h5>

                <h2>120</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card shadow-sm">

            <div class="card-body text-center">

                <h5>Total Courses</h5>

                <h2>15</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card shadow-sm">

            <div class="card-body text-center">

                <h5>Orders</h5>

                <h2>45</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card shadow-sm">

            <div class="card-body text-center">

                <h5>Revenue</h5>

                <h2>$1200</h2>

            </div>

        </div>

    </div>

</div>

@endsection