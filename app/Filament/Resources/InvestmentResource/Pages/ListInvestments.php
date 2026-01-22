<?php

namespace App\Filament\Resources\InvestmentResource\Pages;

use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Actions\CreateAction;
use App\Filament\Resources\InvestmentResource;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;

class ListInvestments extends ListRecords
{
    protected static string $resource = InvestmentResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    protected function getTableQuery(): Builder
    {
        // Sort by status: active first, then pending, then closed
        return parent::getTableQuery()->orderByRaw("CASE 
            WHEN status = ? THEN 1 
            WHEN status = ? THEN 2 
            WHEN status = ? THEN 3 
            ELSE 4 
        END", [
            investmentStatuses()['active'],
            investmentStatuses()['pending'],
            investmentStatuses()['closed']
        ]);
    }

    protected function getTableContentFooter(): ?View
    {
        return view ('filament/investment/footer');
    }

}
