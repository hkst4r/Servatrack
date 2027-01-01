@extends('layouts.main')

@section('content')

    <main class="py-5">
        <div class="container">

            <h2 class="mb-4">Edit customer</h2>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    Please correct the errors below.
                </div>
            @endif

            <form action="{{ route('customers.update', $customer->id) }}"
                method="POST">

                @method('PUT')

                @csrf

                @include('customers._form')

            </form>

        </div>
    </main>

@endsection