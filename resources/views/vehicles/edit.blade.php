@extends('layouts.main')

@section('content')

    <main class="py-5">
        <div class="container">

            <h2 class="mb-4">Edit vehicle</h2>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    Please correct the errors below.
                </div>
            @endif

            <form action="{{ route('vehicles.update', $vehicle->id) }}"
                method="POST">

                @method('PUT')

                @csrf

                @include('vehicles._form')

            </form>

        </div>
    </main>

@endsection