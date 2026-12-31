@extends('layouts.main')

@section('content')

    <main class="py-5">
        <div class="container">

            <div class="d-flex align-items-center mb-4">
                <h2 class="mb-0">Customer details</h2>

                <div class="ml-auto">
                    <a href="{{ route('customers.index') }}"
                        class="btn btn-outline-secondary">
                        Back
                    </a>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6">
                    <p>
                        <strong>First name:</strong>
                        {{ $customer->first_name }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p>
                        <strong>Last name:</strong>
                        {{ $customer->last_name }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p>
                        <strong>Email:</strong>
                        {{ $customer->email }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p>
                        <strong>Phone:</strong>
                        {{ $customer->phone ?? 'Not provided' }}
                    </p>
                </div>

                <div class="col-md-12">
                    <p>
                        <strong>Address:</strong>
                        {{ $customer->address }}
                    </p>
                </div>

            </div>

            <hr>

            <h4 class="mb-3">Vehicles</h4>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>Registration</th>
                            <th>Make</th>
                            <th>Model</th>
                            <th>Year</th>
                        </tr>
                    </thead>

                    <tbody>

                        @if ($customer->vehicles->isEmpty())
                            <tr>
                                <td colspan="4" class="text-center">
                                    No vehicles registered.
                                </td>
                            </tr>
                        @endif

                        @foreach ($customer->vehicles as $vehicle)
                            <tr>
                                <td>{{ $vehicle->registration_number }}</td>
                                <td>{{ $vehicle->make }}</td>
                                <td>{{ $vehicle->model }}</td>
                                <td>{{ $vehicle->year }}</td>
                            </tr>
                        @endforeach

                    </tbody>

                </table>
            </div>

        </div>
    </main>

@endsection