@extends('layouts.dashboard')
@section('content')
@include('layouts.includes.account-summary')

<div class="row">
    <div class="col-md-8 grid-margin stretch-card">
        <div class="card">
            @include('layouts.includes.alert')

            <div class="card-body">
                <h4 class="card-title">Fund Account*</h4>
                <p class="card-description" id="deposit-description">
                    Enter amount, make payment to the selected company account, upload your payment receipt, then submit.
                </p>
                <form class="form" action="/deposits" method="post" enctype="multipart/form-data" id="fundAccountForm">
                    @csrf

                    <div class="form-group">
                        <label for="amount" class="col-sm-3 col-form-label">Amount</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control required-deposit-field" id="amount" placeholder="Enter amount paid" name="amount" min="1" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-9">
                            <div class="alert alert-info" id="companyAccountDetails">
                                @if($companyAccount)
                                    <strong>Bank Name:</strong> {{ $companyAccount->bank_name ?? 'N/A' }}<br>
                                    <strong>Account Name:</strong> {{ $companyAccount->account_name ?? 'N/A' }}<br>
                                    <strong>Account Number:</strong> {{ $companyAccount->account_number ?? 'N/A' }}
                                @else
                                    No company account is available. Please contact admin.
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="payment_receipt" class="col-sm-3 col-form-label">Payment Receipt</label>
                        <div class="col-sm-9">
                            <input type="file" class="form-control required-deposit-field" id="payment_receipt" name="payment_receipt" accept="image/png,image/jpeg,image/jpg,image/webp" required>
                            <small class="form-text text-muted">Upload a clear screenshot or photo of your payment receipt.</small>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-sm-9">
                            <button type="submit" class="btn btn-primary mr-2" @if(!$companyAccount) disabled @endif>Submit</button>
                            <a href="javascript:history.back()" class="btn btn-secondary mr-2">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
<script>
    document.getElementById('fundAccountForm').addEventListener('submit', function(e) {
        const requiredFields = document.querySelectorAll('.required-deposit-field');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!field.value || field.value.trim() === '') {
                isValid = false;
            }
        });

        if (!isValid) {
            e.preventDefault();
            document.getElementById('deposit-description').innerHTML = '<strong>Error:</strong> Please fill amount and upload your payment receipt before submitting.';
        }
    });
</script>
@endsection