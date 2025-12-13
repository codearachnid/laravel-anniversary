<?php

namespace AlwaysCurious\LaravelAnniversary\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \AlwaysCurious\LaravelAnniversary\LaravelAnniversary
 */
class LaravelAnniversary extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \AlwaysCurious\LaravelAnniversary\LaravelAnniversary::class;
    }
}
