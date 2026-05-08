<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class I18nPublishCommand extends Command
{
    protected $signature = 'i18n:publish';

    protected $description = 'Publish reviewed AI translations into lang files.';

    public function handle(): int
    {
        $this->info('Reviewed translations are already stored in lang files in this scaffold.');

        return self::SUCCESS;
    }
}
