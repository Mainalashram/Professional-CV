<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/**
 * Where a message from the contact form stands. The panel shows each status in its own colour.
 * حالة الرسالة: جديدة أو مقروءة أو تم الرد عليها أو مؤرشفة، ولكل حالة لونها في اللوحة
 */
enum MessageStatus: string implements HasColor, HasLabel
{
    case New = 'new';
    case Read = 'read';
    case Replied = 'replied';
    case Archived = 'archived';

    public function getLabel(): string
    {
        return __("admin.message_status.{$this->value}");
    }

    public function getColor(): string
    {
        return match ($this) {
            self::New => 'info',
            self::Read => 'warning',
            self::Replied => 'success',
            self::Archived => 'gray',
        };
    }
}
