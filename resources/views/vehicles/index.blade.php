@extends('layouts.main')

@section('content')

    <main class="py-5">
        <div class="container">

            @if (session('message'))
                <div class="alert alert-success" role="alert">
                    {{ session('message') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <div class="d-flex align-items-center mb-4">
                <h2 class="mb-0">Vehicles</h2>

                <div class="ml-auto">
                    <a href="{{ route('vehicles.create') }}"
                        class="btn btn-success">
                        + Add vehicle
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>Registration</th>
                            <th>Make</th>
                            <th>Model</th>
                            <th>Year</th>
                            <th>Customer</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @if ($vehicles->isEmpty())
                            <tr>
                                <td colspan="6" class="text-center">
                                    No vehicles found.
                                </td>
                            </tr>
                        @endif

                        @foreach ($vehicles as $vehicle)
                            <tr>
                                <td>{{ $vehicle->registration_number }}</td>
                                <td>{{ $vehicle->make }}</td>
                                <td>{{ $vehicle->model }}</td>
                                <td>{{ $vehicle->year }}</td>

                                <td>
                                    <a href="{{ route('customers.show', $vehicle->customer_id) }}">
                                        {{ $vehicle->customer->first_name }}
                                        {{ $vehicle->customer->last_name }}
                                    </a>
                                </td>

                                <td>
                                    <a href="{{ route('vehicles.show', $vehicle->id) }}"
                                        class="btn btn-sm btn-outline-info">
                                        Show
                                    </a>

                                    <a href="{{ route('vehicles.edit', $vehicle->id) }}"
                                        class="btn btn-sm btn-outline-secondary">
                                        Edit
                                    </a>

                                    <a href="{{ route('vehicles.destroy', $vehicle->id) }}"
                                        class="btn-delete btn btn-sm btn-outline-danger">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                </table>
            </div>

            <form id="form-delete" method="POST" style="display: none">
                @csrf
                @method('DELETE')
            </form>

        </div>
    </main>

@endsection