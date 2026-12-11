<?php
declare(strict_types=1);

namespace M2Collective\FilamentSDK\Schemas\Concerns;

use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

trait HasActiveRecord
{
    /**
     * @param Schema $schema
     * @return Model|array|null
     */
    protected static function getActiveRecord(Schema $schema): Model|array|null
    {
        return $schema?->getRecord();
    }
}
