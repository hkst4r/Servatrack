@extends('layouts.main')

@section('content')

    <main class="py-5">
        <div class="container">

            <h2 class="mb-4">Add vehicle</h2>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    Please correct the errors below.
                </div>
            @endif

            <form action="{{ route('vehicles.store') }}" method="POST">

                @csrf

                @include('vehicles._form')

            </form>

        </div>
    </main>

@endsection