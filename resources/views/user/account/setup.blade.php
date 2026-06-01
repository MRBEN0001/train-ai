@extends('layouts.dashboard')
@section('content')
@include('layouts.includes.account-summary')

<div class="row">
  <div class="col-md-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        @include('layouts.includes.alert')
        <h4 class="card-title">Bank Details Setup*</h4>
        <p class="card-description" id="card-description">
          <strong>Important:</strong> Please enter your correct Nigerian bank details. Withdrawals will be paid to these details.
        </p>
        <form action="{{ route('account.store') }}" class="forms-sample" method="post" id="bankDetailsForm">
          @csrf
          @php
            $existingCoin = $userCoins->first();
          @endphp
          <div class="form-group">
            <label for="bank_name">Bank Name</label>
            <input type="text" class="form-control bank-input" id="bank_name" name="bank_name"
                   placeholder="Enter bank name"
                   value="{{ old('bank_name', $existingCoin?->bank_name) }}" required>
          </div>
          <div class="form-group">
            <label for="account_name">Account Name</label>
            <input type="text" class="form-control bank-input" id="account_name" name="account_name"
                   placeholder="Enter account name"
                   value="{{ old('account_name', $existingCoin?->account_name) }}" required>
          </div>
          <div class="form-group">
            <label for="account_number">Account Number</label>
            <input type="text" class="form-control bank-input" id="account_number" name="account_number"
                   placeholder="Enter account number"
                   value="{{ old('account_number', $existingCoin?->account_number) }}" required>
          </div>
          <button type="submit" class="btn btn-primary mr-2">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
  document.getElementById('bankDetailsForm').addEventListener('submit', function(e) {
    const inputs = document.querySelectorAll('.bank-input');
    let areAllFieldsFilled = true;

    inputs.forEach(input => {
      if (input.value.trim() === '') {
        areAllFieldsFilled = false;
      }
    });

    if (!areAllFieldsFilled) {
      e.preventDefault();
      $("#card-description")
        .html("<strong>Error:</strong> Please enter your bank name, account name, and account number before submitting the form.");
    }
  });
</script>
@endsection
