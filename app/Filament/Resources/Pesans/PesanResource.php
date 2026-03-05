<?php

namespace App\Filament\Resources\Pesans;

use App\Filament\Resources\Pesans\Pages\ListPesans;
use App\Filament\Resources\Pesans\Pages\ViewPesan;
use App\Filament\Resources\Pesans\Schemas\PesanForm;
use App\Filament\Resources\Pesans\Schemas\PesanInfolist;
use App\Filament\Resources\Pesans\Tables\PesansTable;
use App\Models\Pesan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PesanResource extends Resource
{
    protected static ?string $model = Pesan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return PesanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PesanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PesansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPesans::route('/'),
            'view' => ViewPesan::route('/{record}'),
        ];
    }
}
