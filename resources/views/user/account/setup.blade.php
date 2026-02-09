@extends('layouts.dashboard')
@section('content')
@include('layouts.includes.account-summary')

<div class="row">
  <div class="col-md-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Wallet Address Setup*</h4>
        <p class="card-description" id="card-description">
          @if(count($companyWallets) > 0)
            <strong>Important:</strong> Please enter your <strong>USDT wallet address on NEAR blockchain</strong>. Make sure you are using a NEAR blockchain address, not Ethereum, BSC, or any other network. Using the wrong network address will result in loss of funds.
          @else
            No wallet configuration found. Please contact admin.
          @endif
        </p>
        <form action="{{ route('account.store') }}" class="forms-sample" method="post" id="walletForm">
          @csrf
          @forelse ($companyWallets as $companyWallet)
          <div class="form-group">
            <label for="wallet_{{ $companyWallet->id }}">{{ $companyWallet->coin }}{{ $companyWallet->abbr ? ' (' . $companyWallet->abbr . ')' : '' }} - NEAR Blockchain Address :</label>
            @php
              $existingCoin = isset($userCoins[$companyWallet->id]) ? $userCoins[$companyWallet->id] : null;
              $existingAddress = $existingCoin ? $existingCoin->wallet_address : '';
            @endphp
            <textarea class="form-control wallet-input" id="wallet_{{ $companyWallet->id }}" 
                      placeholder="Enter your {{ $companyWallet->coin }} address on NEAR blockchain (e.g., yourname.near or 0x...)" 
                      name="{{ $companyWallet->id }}" 
                      rows="3">{{ old($companyWallet->id, $existingAddress) }}</textarea>
            <small class="form-text text-muted">⚠️ Make sure this is a NEAR blockchain address, not Ethereum or other networks!</small>
          </div>
          @empty
          <h6>Please contact admin if you are having problem setting up your wallet</h6>
          @endforelse
          @if (count($companyWallets) > 0)
          <button type="submit" class="btn btn-primary mr-2">Submit</button>
          @endif
        </form>
      </div>
    </div>
  </div>
</div>
<script>
  document.getElementById('walletForm').addEventListener('submit', function(e) {
    const inputs = document.querySelectorAll('.wallet-input');
    let isAnyFieldFilled = false;

    // Check if at least one input field has a value
    inputs.forEach(input => {
      if (input.value.trim() !== '') {
        isAnyFieldFilled = true;
      }
    });

    if (!isAnyFieldFilled) {
      e.preventDefault(); // Prevent form submission
      $("#card-description")
        .html("<strong>Error:</strong> Please enter your <strong>USDT wallet address on NEAR blockchain</strong> before submitting the form.");
    }
  });
</script>
@endsection
