@extends('layouts.main')

@section('content')

    <main class="py-5">
        <div class="container">

            <div class="d-flex align-items-center mb-4">
                <h2 class="mb-0">Customers</h2>

                <div class="ml-auto">
                    <button class="btn btn-success" disabled>
                        + Add customer
                    </button>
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
                        <tr>
                            <td colspan="4" class="text-center">
                                No customers found.
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

        </div>
    </main>

@endsection