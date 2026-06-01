@extends('layouts.dashboard')
@section('content')
    @include('layouts.includes.account-summary')


    <div class="row">
        <div class="col-md-8 grid-margin stretch-card">
            <div class="card">
                @include('layouts.includes.alert')

                <div class="card-body">
                    <!-- <h4 class="card-title">Payment Reference*</h4> -->
                    <h4>{{ session('message') ?? 'Deposit Request Recieved!' }}</h4>

                    <p class="card-description">Follow the steps below to complete your deposit<br> 1.
                        Pay the sum of <strong>{{ config('app.currency') }}{{ $deposit->amount ?? '' }}</strong>
                        into the company account below.
                        <br>2. After payment, copy your transaction reference and
                        enter it in the input box below. <br> 3. Submit the transaction reference
                        {{-- <br> <strong>You will be notified once your investment is activated</strong> --}}
                    </p>

                    <span class="badge badge-lg btn-theme d-inline-block text-wrap text-break text-left"
                        style="background-color: #0C1A32; font-size:16px;">
                        Bank Name: {{ $deposit->companyWallet->bank_name ?? 'N/A' }}<br>
                        Account Name: {{ $deposit->companyWallet->account_name ?? 'N/A' }}<br>
                        Account Number: {{ $deposit->companyWallet->account_number ?? $walletAddress ?? 'N/A' }}
                    </span>

                    <form class="form" action="/deposits/{{ $deposit->id }}/reference" method="post">
                        @csrf

                        <div class="form-group">
                            <label for="exampleInputUsername1" class="col-sm-3 col-form-label">Transaction
                                Hash/reference:</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" placeholder="Enter your transaction reference"
                                    name="reference" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-9">
                                <button type="submit" class="btn btn-primary mr-2">Submit</button>
                                <a href="/deposits/{{ $deposit->id }}/cancel" type="button"
                                    class="btn btn-primary mr-2">Cancel deposit</a>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>

    </div>
@endsection
