<?php

namespace AlwaysCurious\LaravelAnniversary;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use AlwaysCurious\LaravelAnniversary\Commands\LaravelAnniversaryCommand;

class LaravelAnniversaryServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('laravel-anniversary')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_laravel_anniversary_table')
            ->hasCommand(LaravelAnniversaryCommand::class);
    }
}
