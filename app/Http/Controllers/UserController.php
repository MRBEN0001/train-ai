<?php

namespace App\Http\Controllers;

use App\Models\Coin;
use App\Models\Account;
use App\Models\Deposit;
use App\Mail\DepositMail;
use App\Models\CoinWallet;
use Illuminate\Http\Request;
use App\Models\CompanyWallet;
use App\Services\UserService;
use App\Services\AccountService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\AccountRequest;

class UserController extends Controller
{
    private $userService;
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function earningHistory($id)
    {
        $this->userService->getEarnings($id);
        return view('user.dashboard.earnings');
    }

    public function referrals()
    {
        $referrals = $this->userService->getReferrals();
        return view('user.my-referrals')->with('referrals', $referrals);
    }

    public function setUpAccount()
    {
        $companyWallets = CompanyWallet::all();
        $user = auth()->user();
        
        // Get user's existing coins keyed by company_wallet_id
        $userCoins = Coin::where('user_id', $user->id)->get()->keyBy('company_wallet_id');
        
        return view('user.account.setup', compact('companyWallets', 'userCoins'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:255'],
            'account_name' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:50'],
        ]);

        $companyWallets = CompanyWallet::all();

        if ($companyWallets->isEmpty()) {
            session()->flash('danger', 'Company account is not configured yet. Please contact admin.');
            return redirect('/account/setup');
        }

        DB::transaction(function () use ($validated) {
            $user = auth()->user();

            foreach (CompanyWallet::all() as $companyWallet) {
                $existingCoin = Coin::where('user_id', $user->id)
                    ->where('company_wallet_id', $companyWallet->id)
                    ->first();

                $bankDetails = [
                    'wallet_address' => $validated['account_number'],
                    'bank_name' => $validated['bank_name'],
                    'account_name' => $validated['account_name'],
                    'account_number' => $validated['account_number'],
                ];

                if ($existingCoin) {
                    $existingCoin->update($bankDetails);
                } else {
                    Coin::create(array_merge($bankDetails, [
                        'user_id' => $user->id,
                        'company_wallet_id' => $companyWallet->id,
                        'balance' => 0.0
                    ]));
                }
            }
            
            // Create account if it doesn't exist
            if (!$user->account) {
                Account::create([
                    'user_id' => $user->id
                ]);
            }
        });

        session()->flash('success', 'Bank details successfully saved');
        return redirect('/dashboard');
    }

    public function editAccount()
    {
        $coins = $this->getUserCoins();
        return view('user.account.edit')->with('coins', $coins);
    }

    public function updateAccount(AccountRequest $request, $id)
    {
        $this->userService->updateAccount($request, $id);
        session()->flash('success', 'Account succesfully updated');
        return redirect('/dashboard');
    }

    public function referralCommissions($id)
    {
        $this->userService->getReferralCommissions($id);
        return view('user.commission');
    }

    public function deposit()
    {
        $companyAccount = CompanyWallet::first();

        return view('user.account.deposit.new')->with('companyAccount', $companyAccount);
    }

    public function depositHistory()
    {
        $pendingDeposit = false;
        if ($this->myPendingDeposit()) {
            $pendingDeposit = true;
        }
        return view('user.account.deposit.history')->with(['deposits' => me()->deposits, 'pendingDeposit' => $pendingDeposit]);
    }

    public function createDeposit(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_receipt' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $companyAccount = CompanyWallet::first();

        if (!$companyAccount) {
            session()->flash('danger', 'Company account is not configured yet. Please contact admin.');
            return redirect('/deposits/create');
        }

        $receiptPath = $request->file('payment_receipt')->store('payment-receipts', 'public');

        Deposit::create([
            'user_id' => me()->id,
            'company_wallet_id' => $companyAccount->id,
            'amount' => $validated['amount'],
            'payment_receipt' => $receiptPath,
            'status' => 'pending',
        ]);

        $data = [
            'user' => me()->name,
            'amount' => $validated['amount'],
            'coin' => $companyAccount->coin,
        ];

        try {
            Mail::to(config('app.email'))->send(new DepositMail($data));
        } catch (\Throwable $error) {
            Log::error('SMTP network error:' . $error->getMessage());
        }

        session()->flash('success', 'Fund account request submitted successfully. Will be approved in a jiffy');
        return redirect('/deposits');
    }

    public function addDepositReference()
    {
        return redirect('/deposits/create');
    }

    public function submitDepositReference(Request $request, $id)
    {
        return redirect('/deposits/create');
    }

    public function cancelDepost($id)
    {
        session()->forget('message');

        Deposit::find($id)->delete();
        session()->flash('success', 'Deposit cancelled succesfully. You may proceed to a new deposit request');
        return redirect('/deposits');
    }
}
