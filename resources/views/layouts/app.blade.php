@extends('layouts.admin')

@section('content')
    <h2 class="mb-4">Dashboard</h2>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Total Customer</h5>
                    <h3>{{ $totalCustomers }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Total Pet</h5>
                    <h3>{{ $totalPets }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Total Booking</h5>
                    <h3>{{ $totalBookings }}</h3>
                </div>
            </div>
        </div>
    </div>
@endsection
