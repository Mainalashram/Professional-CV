<?php

namespace App\Filament\Resources\Certificates;

use App\Filament\Resources\Certificates\Pages\ManageCertificates;
use App\Filament\Resources\Concerns\HasTranslatedLabels;
use App\Filament\Support\ContentTable;
use App\Filament\Support\Translated;
use App\Models\Certificate;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * Certificates in the panel: the form of one, and the list of all.
 * قسم الشهادات في اللوحة: نموذج الشهادة الواحدة وقائمة كل الشهادات
 */
class CertificateResource extends Resource
{
    use HasTranslatedLabels;

    protected static ?string $model = Certificate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckBadge;

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Translated::tabs(fn (string $locale, bool $isDefault) => [
                TextInput::make("title.{$locale}")->required($isDefault)->maxLength(255)->placeholder(__('admin.placeholders.certificate')),
                TextInput::make("issuer.{$locale}")->maxLength(255)->placeholder(__('admin.placeholders.issuer')),
                Textarea::make("description.{$locale}")->rows(3)->maxLength(500),
            ]),
            TextInput::make('year')->integer()->minValue(1950)->maxValue(now()->year)->placeholder(__('admin.placeholders.certificate_year')),
            FileUpload::make('file')
                ->disk(Certificate::DISK)
                ->directory('certificates')
                ->visibility('public')
                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(5120)
                // The model removes replaced files once the change is saved.
                // الموديل يحذف الملف المستبدل بعد حفظ التعديل
                ->deleteUploadedFileUsing(null)
                ->helperText(__('admin.help.certificate_file')),
        ]);
    }

    public static function table(Table $table): Table
    {
        return ContentTable::configure($table, [
            TextColumn::make('title')->searchable(query: Translated::search('title', 'issuer')),
            TextColumn::make('issuer')->placeholder('—'),
            TextColumn::make('year')->placeholder('—'),
            IconColumn::make('file')->state(fn (Certificate $record): bool => filled($record->file))->boolean(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCertificates::route('/'),
        ];
    }
}
