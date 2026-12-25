<?php

namespace App\Models\Concerns;

/**
 * A start year and an end year. Without an end it is still going on; without a start only the end is shown.
 * سنة بداية وسنة نهاية: بدون نهاية يعني أنه مستمر، وبدون بداية تظهر سنة النهاية فقط
 */
trait HasPeriod
{
    public function initializeHasPeriod(): void
    {
        $this->mergeCasts(['start_year' => 'integer', 'end_year' => 'integer']);
    }

    public function period(): string
    {
        return collect([$this->start_year, $this->end_year ?? __('site.present')])->filter()->unique()->implode(' – ');
    }

    public function isCurrent(): bool
    {
        return $this->end_year === null;
    }
}
