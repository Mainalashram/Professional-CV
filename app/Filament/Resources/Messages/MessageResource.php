<?php

namespace App\Filament\Resources\Messages;

use App\Enums\MessageStatus;
use App\Filament\Resources\Concerns\HasTranslatedLabels;
use App\Filament\Resources\Messages\Pages\ListMessages;
use App\Filament\Resources\Messages\Pages\ViewMessage;
use App\Models\Message;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/**
 * Messages come from the site's contact form; the panel reads them, replies and moves them through statuses.
 * الرسائل تأتي من نموذج التواصل في الموقع، وهنا تُقرأ ويُرد عليها وتتغير حالتها
 */
class MessageResource extends Resource
{
    use HasTranslatedLabels;

    protected static ?string $model = Message::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInbox;

    protected static ?int $navigationSort = 0;

    /**
     * The number of new messages, beside the section in the menu.
     * عدد الرسائل الجديدة بجانب اسم القسم في القائمة
     */
    public static function getNavigationBadge(): ?string
    {
        return ($new = Message::query()->where('status', MessageStatus::New)->count()) ? (string) $new : null;
    }

    /**
     * Stands alone at the top of the menu, outside the content group.
     * يظهر وحده في أعلى القائمة، خارج مجموعة المحتوى
     */
    public static function getNavigationGroup(): ?string
    {
        return null;
    }

    /**
     * Messages are only written on the site.
     * الرسائل تُكتب من الموقع فقط
     */
    public static function canCreate(): bool
    {
        return false;
    }

    /**
     * The page of one message.
     * صفحة الرسالة الواحدة
     */
    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('admin.sections.sender'))->columnSpanFull()->schema([
                Grid::make(['default' => 1, 'md' => 4])->schema([
                    TextEntry::make('name'),
                    TextEntry::make('email')->url(fn (Message $record) => "mailto:{$record->email}")->copyable(),
                    TextEntry::make('phone')->placeholder('—')->copyable()->copyableState(fn (?string $state) => $state)->formatStateUsing(self::ltr(...)),
                    TextEntry::make('locale')->formatStateUsing(fn (string $state) => config("app.locales.{$state}.name")),
                ]),
            ]),
            Section::make(__('admin.sections.message'))->columnSpanFull()->schema([
                TextEntry::make('body')->hiddenLabel()->extraAttributes(['dir' => 'auto', 'style' => 'white-space: pre-line']),
                Grid::make(['default' => 1, 'md' => 4])->schema([
                    TextEntry::make('status')->badge(),
                    TextEntry::make('created_at')->dateTime(),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->description(fn (Message $record) => $record->email)
                    ->searchable(['name', 'email'])
                    ->weight(fn (Message $record) => $record->status === MessageStatus::New ? 'bold' : null),
                TextColumn::make('body')->searchable()->limit(60),
                TextColumn::make('status')->badge(),
                TextColumn::make('created_at')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(MessageStatus::class),
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * Keeps a phone number in its written order inside right-to-left text.
     * يحافظ على ترتيب رقم الهاتف داخل النص العربي
     */
    public static function ltr(?string $state): ?string
    {
        return $state === null ? null : "\u{2066}{$state}\u{2069}";
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMessages::route('/'),
            'view' => ViewMessage::route('/{record}'),
        ];
    }
}
