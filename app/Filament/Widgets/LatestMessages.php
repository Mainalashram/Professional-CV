<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Messages\MessageResource;
use App\Models\Message;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/**
 * The last five messages, on the panel's first page.
 * آخر خمس رسائل، في الصفحة الأولى من اللوحة
 */
class LatestMessages extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('admin.dashboard.latest_messages'))
            ->query(fn () => Message::query()->latest()->limit(5))
            ->recordUrl(fn (Message $record): string => MessageResource::getUrl('view', ['record' => $record]))
            ->paginated(false)
            ->emptyStateHeading(__('admin.dashboard.no_messages'))
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('body')->limit(60),
                TextColumn::make('status')->badge(),
                TextColumn::make('created_at')->since(),
            ]);
    }
}
