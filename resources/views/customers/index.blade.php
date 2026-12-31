@extends('layouts.main')

@section('content')

    <main class="py-5">
        <div class="container">
    @if (session('message'))
    <div class="alert alert-success" role="alert">
        {{ session('message') }}
    </div>
    @endif
            <div class="d-flex align-items-center mb-4">
                <h2 class="mb-0">Customers</h2>

                <div class="ml-auto">
                    <a href="{{ route('customers.create') }}" class="btn btn-success">
    + Add customer
</a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>First name</th>
                            <th>Last name</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
    @if ($customers->isEmpty())
        <tr>
            <td colspan="4" class="text-center">
                No customers found.
            </td>
        </tr>
    @endif

    @foreach ($customers as $customer)
        <tr>
            <td>{{ $customer->first_name }}</td>
            <td>{{ $customer->last_name }}</td>
            <td>{{ $customer->email }}</td>
            <td>
                <button class="btn btn-sm btn-outline-info" disabled>
                    Show
                </button>

                <button class="btn btn-sm btn-outline-secondary" disabled>
                    Edit
                </button>

                <button class="btn btn-sm btn-outline-danger" disabled>
                    Delete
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