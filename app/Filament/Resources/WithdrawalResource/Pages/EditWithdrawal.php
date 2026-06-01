<?php

namespace App\Filament\Resources\WithdrawalResource\Pages;

use Filament\Pages\Actions;
use App\Models\CompanyWallet;
use App\Models\Coin;
use Illuminate\Support\Facades\Log;
use App\Mail\WithdrawalApproaveMail;
use Illuminate\Support\Facades\Mail;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\WithdrawalResource;

class EditWithdrawal extends EditRecord
{
    protected static string $resource = WithdrawalResource::class;

    protected function getActions(): array
    {
        return [
            Actions\Action::make('approve')
                ->action(function (array $data) {
                    $this->record->update([
                        'status' => withdrawalStatuses()['approaved'],
                    ]);

                    // Get the user's coin wallet for this withdrawal
                    $selectedCoin = Coin::where('user_id', $this->record->user->id)
                        ->where('company_wallet_id', $this->record->company_wallet_id)
                        ->first();
                    $coinName = CompanyWallet::find($this->record->company_wallet_id);

                    try {
                        Mail::to($this->record->user->email)->send(new WithdrawalApproaveMail([
                            'name' => $this->record->user->name,
                            'amount' => $this->record->amount,
                            'net_amount' => $this->record->net_amount,
                            'fee' => $this->record->fee,
                            'bank_name' => $selectedCoin ? $selectedCoin->bank_name : 'N/A',
                            'account_name' => $selectedCoin ? $selectedCoin->account_name : 'N/A',
                            'account_number' => $selectedCoin ? $selectedCoin->account_number : 'N/A',
                            'wallet_address' => $selectedCoin ? $selectedCoin->wallet_address : 'N/A',
                            'coin' => $coinName ? $coinName->coin : 'N/A'
                        ]));
                        $this->notify('success', 'Withdrawal Approved');
                    } catch (\Throwable $error) {
                        Log::error('SMTP network error:' . $error->getMessage());
                        $this->notify('success', 'Withdrawal Approved!');
                        return back();
                    }
                })
        ];
    }
}
