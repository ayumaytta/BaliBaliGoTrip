@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <h2 class="mb-4">
        Dashboard
    </h2>

    <div class="row">

        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Destinations</h6>
                    <h2>{{ $totalDestinations }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Tour Packages</h6>
                    <h2>{{ $totalPackages }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Bookings</h6>
                    <h2>{{ $totalBookings }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Testimonials</h6>
                    <h2>{{ $totalTestimonials }}</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm border-0">

        <div class="card-header">
            Booking Terbaru
        </div>

        <div class="card-body">

            <table class="table table-striped">

                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Paket</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($latestBookings as $booking)

                    <tr>
                        <td>{{ $booking->name }}</td>
                        <td>{{ $booking->tourPackage->title ?? '-' }}</td>
                        <td>{{ $booking->created_at->format('d M Y') }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="text-center">
                            Belum ada booking.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection