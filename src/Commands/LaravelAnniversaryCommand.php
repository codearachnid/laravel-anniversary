<?php

namespace AlwaysCurious\LaravelAnniversary\Commands;

use Illuminate\Console\Command;

class LaravelAnniversaryCommand extends Command
{
    public $signature = 'anniversary';

    public $description = 'Determine if today is a special day.';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
