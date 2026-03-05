<?php

namespace App\Filament\Widgets;

use App\Models\Berita;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestBeritaWidget extends TableWidget
{
    protected static ?string $heading = 'Berita Terbaru';

    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Berita::query()->latest()->limit(5)
            )
            ->columns([
                ImageColumn::make('thumbnail')
                    ->disk('public')
                    ->circular()
                    ->size(40),
                TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->limit(60)
                    ->weight('bold'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'warning',
                        'published' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('published_at')
                    ->label('Tanggal Publish')
                    ->dateTime('d M Y H:i')
                    ->placeholder('-')
                    ->since(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->since(),
            ])
            ->paginated(false)
            ->defaultSort('created_at', 'desc');
    }
}
