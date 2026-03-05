<?php

namespace App\Filament\Resources\Pesans\Schemas;

use Filament\Schemas\Schema;

class PesanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Detail Pesan')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('nama')
                            ->default('Anonim'),
                        \Filament\Infolists\Components\TextEntry::make('email')
                            ->default('-'),
                        \Filament\Infolists\Components\TextEntry::make('created_at')
                            ->dateTime()
                            ->label('Waktu Dikirim'),
                        \Filament\Infolists\Components\TextEntry::make('isi_pesan')
                            ->columnSpanFull(),
                    ])->columns(3)
            ]);
    }
}
