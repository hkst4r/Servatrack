@extends('layouts.main')

@section('content')

    <main class="py-5">
        <div class="container">

            <div class="d-flex align-items-center mb-4">
                <h2 class="mb-0">Vehicle details</h2>

                <div class="ml-auto">

                    <a href="{{ route('vehicles.index') }}"
                        class="btn btn-outline-secondary">
                        Back
                    </a>

                    <a href="{{ route('vehicles.edit', $vehicle->id) }}"
                        class="btn btn-success">
                        Edit
                    </a>

                </div>
            </div>

            <div class="row">

                <div class="col-md-6">
                    <p>
                        <strong>Registration:</strong>
                        {{ $vehicle->registration_number }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p>
                        <strong>Make:</strong>
                        {{ $vehicle->make }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p>
                        <strong>Model:</strong>
                        {{ $vehicle->model }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p>
                        <strong>Year:</strong>
                        {{ $vehicle->year }}
                    </p>
                </div>

                <div class="col-md-12">
                    <p>
                        <strong>Customer:</strong>

                        <a href="{{ route('customers.show', $vehicle->customer_id) }}">
                            {{ $vehicle->customer->first_name }}
                            {{ $vehicle->customer->last_name }}
                        </a>
                    </p>
                </div>

            </div>

            <hr>

            <h4 class="mb-3">Service history</h4>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>Service type</th>
                            <th>Service date</th>
                            <th>Mileage</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @if ($vehicle->services->isEmpty())
                            <tr>
                                <td colspan="4" class="text-center">
                                    No services recorded.
                                </td>
                            </tr>
                        @endif

                        @foreach ($vehicle->services as $service)
                            <tr>
                                <td>{{ $service->service_type }}</td>
                                <td>{{ $service->service_date }}</td>
                                <td>{{ $service->mileage }} km</td>

                                <td>
                                    <button class="btn btn-sm btn-outline-info" disabled>
                                        Show
                                    </button>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                </table>
            </div>

        </div>
    </main>

@endsection