@extends('layouts.master')

@section('content')

<div class="container">

    <h2 class="mb-4">
        Laporan Dashboard
    </h2>

    <div class="row">

        <div class="col-md-4">
            <div class="card text-bg-success mb-3">
                <div class="card-body">
                    <h5>Review Positif</h5>
                    <h2>{{ $positive }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-bg-warning mb-3">
                <div class="card-body">
                    <h5>Review Netral</h5>
                    <h2>{{ $neutral }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-bg-danger mb-3">
                <div class="card-body">
                    <h5>Review Negatif</h5>
                    <h2>{{ $negative }}</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="row mt-4">

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5>Kupon Aktif</h5>
                    <h2>{{ $activeCoupons }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5>Kupon Kadaluarsa</h5>
                    <h2>{{ $expiredCoupons }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5>Total Penggunaan Kupon</h5>
                    <h2>{{ $couponUsage }}</h2>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection