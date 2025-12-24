<?php

namespace App\Traits;

use Astrotomic\Translatable\Translatable as BaseHasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;

trait Translatable
{
    use BaseHasTranslations;

    public function scopeOrderByTranslationLacale(Builder $query, string $translationField, string $locale = null, string $sortMethod = 'asc')
    {
        $locale = $locale ?? $this->locale();

        $translationTable = $this->getTranslationsTable();
        $localeKey = $this->getLocaleKey();
        $table = $this->getTable();
        $keyName = $this->getKeyName();

        return $query
            ->with('translations')
            ->select("{$table}.*")
            ->leftJoin($translationTable, function (JoinClause $join) use ($translationTable, $localeKey, $table, $keyName, $locale) {
                $join
                    ->on("{$translationTable}.{$this->getTranslationRelationKey()}", '=', "{$table}.{$keyName}")
                    ->where("{$translationTable}.{$localeKey}", $locale);
            })
            ->orderBy("{$translationTable}.{$translationField}", $sortMethod);
    }

}
