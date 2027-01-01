<div class="row">

    <div class="col-md-6">
        <div class="form-group">
            <label for="registration_number">Registration number *</label>

            <input type="text" name="registration_number"
                id="registration_number"
                value="{{ old('registration_number', $vehicle->registration_number) }}"
                class="form-control @error('registration_number') is-invalid @enderror"
                maxlength="255" required>

            @error('registration_number')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="make">Make *</label>

            <input type="text" name="make" id="make"
                value="{{ old('make', $vehicle->make) }}"
                class="form-control @error('make') is-invalid @enderror"
                maxlength="255" required>

            @error('make')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="model">Model *</label>

            <input type="text" name="model" id="model"
                value="{{ old('model', $vehicle->model) }}"
                class="form-control @error('model') is-invalid @enderror"
                maxlength="255" required>

            @error('model')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="year">Year *</label>

            <input type="number" name="year" id="year"
                value="{{ old('year', $vehicle->year) }}"
                class="form-control @error('year') is-invalid @enderror"
                min="1901" max="{{ date('Y') }}" required>

            @error('year')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-group">
            <label for="customer_id">Customer *</label>

            <select name="customer_id" id="customer_id"
                class="form-control @error('customer_id') is-invalid @enderror"
                required>

                <option value="">Select a customer</option>

                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}"
                        {{ old('customer_id', $vehicle->customer_id) == $customer->id ? 'selected' : '' }}>
                        {{ $customer->first_name }} {{ $customer->last_name }}
                    </option>
                @endforeach

            </select>

            @error('customer_id')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

</div>

<hr>

<div class="d-flex align-items-center">

    <small>* Required field</small>

    <div class="ml-auto">
        <a href="{{ route('vehicles.index') }}"
            class="btn btn-outline-secondary">
            Cancel
        </a>

        <button type="submit" class="btn btn-success">
            Save
        </button>
    </div>

</div>