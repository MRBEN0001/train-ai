<div class="row">
    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                            @php
                                // Pull account balance directly from database for accuracy
                                $accountBalance = \App\Models\Account::where('user_id', me()->id)->value('balance') ?? 0;
                            @endphp
                            <h3 class="mb-0">{{ config('app.currency') . number_format($accountBalance, 2) }}</h3>
                            <!-- <p class="text-success ml-2 mb-0 font-weight-medium">+3.5%</p> -->
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="icon icon-box-success ">
                            <span class="mdi mdi-arrow-top-right icon-item"></span>
                        </div>
                    </div>
                </div>
                <h6 class="text-muted font-weight-normal">Account Balance</h6>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                            @php
                                // Pull earned total directly from database for accuracy
                                $earnedTotal = \App\Models\Account::where('user_id', me()->id)->value('earned_total') ?? 0;
                            @endphp
                            <h3 class="mb-0">{{ config('app.currency') . number_format($earnedTotal, 2) }}</h3>
                            <!-- <p class="text-success ml-2 mb-0 font-weight-medium">+11%</p> -->
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="icon icon-box-success">
                            <span class="mdi mdi-arrow-top-right icon-item"></span>
                        </div>
                    </div>
                </div>
                <h6 class="text-muted font-weight-normal">Earning Balance</h6>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                            @php
                                // Pull referral commission directly from database - sum from referral_commissions table for accuracy
                                $referralCommissionTotal = \App\Models\ReferralCommission::where('user_id', me()->id)->sum('commission') ?? 0;
                            @endphp
                            <h3 class="mb-0">{{ config('app.currency') . number_format($referralCommissionTotal, 2) }}</h3>
                            <!-- <p class="text-danger ml-2 mb-0 font-weight-medium">-2.4%</p> -->
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="icon icon-box-danger">
                            <span class="mdi mdi-arrow-top-right icon-item"></span>
                        </div>
                    </div>
                </div>
                <h6 class="text-muted font-weight-normal">Referral Commission</h6>
            </div>
        </div>
    </div>
    {{-- <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                            <h3 class="mb-0">{{me()->coins?->count()}}</h3>
                            <!-- <p class="text-success ml-2 mb-0 font-weight-medium">+3.5%</p> -->
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="icon icon-box-success ">
                            <span class="mdi mdi-arrow-top-right icon-item"></span>
                        </div>
                    </div>
                </div>
                <h6 class="text-muted font-weight-normal">Total Asset</h6>
            </div>
        </div>
    </div> --}}
</div>
<div class="row">
    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                            <h3 class="mb-0">{{ config('app.currency') . number_format(me()->investments()->where('status', investmentStatuses()['active'])->sum('amount') ?? 0, 2) }}</h3>
                            <!-- <p class="text-success ml-2 mb-0 font-weight-medium">+3.5%</p> -->
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="icon icon-box-info">
                            <span class="mdi mdi-chart-line icon-item"></span>
                        </div>
                    </div>
                </div>
                <h6 class="text-muted font-weight-normal">Amount Invested</h6>
            </div>
        </div>
    </div>
    {{-- <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                            @php
                                // Pull AG tokens directly from database - sum from ag_tokens table for accuracy
                                $agTokensTotal = \App\Models\AgToken::where('user_id', me()->id)->sum('amount') ?? 0;
                            @endphp
                            <h3 class="mb-0">{{ number_format($agTokensTotal, 0) }} AG</h3>
                            <!-- <p class="text-success ml-2 mb-0 font-weight-medium">+3.5%</p> -->
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="icon icon-box-warning">
                            <span class="mdi mdi-coin icon-item"></span>
                        </div>
                    </div>
                </div>
                <h6 class="text-muted font-weight-normal">AG Tokens Earned</h6>
            </div>
        </div>
    </div> --}}
</div>