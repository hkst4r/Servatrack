<div class="row">

    <div class="col-md-6">
        <div class="form-group">
            <label for="first_name">First name *</label>

            <input type="text" name="first_name" id="first_name"
                value="{{ old('first_name', $customer->first_name) }}"
                class="form-control @error('first_name') is-invalid @enderror"
                maxlength="255" required>

            @error('first_name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="last_name">Last name *</label>

            <input type="text" name="last_name" id="last_name"
                value="{{ old('last_name', $customer->last_name) }}"
                class="form-control @error('last_name') is-invalid @enderror"
                maxlength="255" required>

            @error('last_name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="email">Email *</label>

            <input type="email" name="email" id="email"
                value="{{ old('email', $customer->email) }}"
                class="form-control @error('email') is-invalid @enderror"
                maxlength="255" required>

            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="phone">Phone</label>

            <input type="tel" name="phone" id="phone"
                value="{{ old('phone', $customer->phone) }}"
                class="form-control @error('phone') is-invalid @enderror"
                maxlength="20" placeholder="Optional">

            @error('phone')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-group">
            <label for="address">Address *</label>

            <textarea name="address" id="address" rows="3"
                class="form-control @error('address') is-invalid @enderror"
                maxlength="255" required>{{ old('address', $customer->address) }}</textarea>

            @error('address')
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
        <a href="{{ route('customers.index') }}"
            class="btn btn-outline-secondary">
            Cancel
        </a>

        <button type="submit" class="btn btn-success">
            Save
        </button>
    </div>

</div>