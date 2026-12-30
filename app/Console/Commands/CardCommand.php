<?php

namespace App\Console\Commands;

use App\Models\Website;
use Illuminate\Console\Command;

class CardCommand extends Command
{
    protected $signature = 'nav:card
        {--add : Create a new card (needs --title and --url)}
        {--id= : Id of an existing card to move}
        {--title= : Title of the new card}
        {--url= : Address of the new card}
        {--description= : Short description of the new card}
        {--tab=playroom : Tab to put the card on: playroom, or "auto" to decide from the URL again}';

    protected $description = 'Add a card, or move an existing one, to the Playroom tab (or back to the URL-based tab)';

    public function handle(): int
    {
        $tab = (string) $this->option('tab');

        if (! in_array($tab, [Website::TAB_PLAYROOM, 'auto'], true)) {
            $this->error('--tab must be "playroom" or "auto".');

            return self::FAILURE;
        }

        $value = $tab === 'auto' ? null : $tab;

        if ($this->option('add')) {
            if (! $this->option('title') || ! $this->option('url')) {
                $this->error('--add needs --title and --url.');

                return self::FAILURE;
            }

            $card = Website::create([
                'title' => (string) $this->option('title'),
                'url' => (string) $this->option('url'),
                'description' => $this->option('description') ?: null,
                'sort_order' => ((int) Website::max('sort_order')) + 1,
                'tab' => $value,
            ]);
        } elseif ($this->option('id')) {
            $card = Website::find((int) $this->option('id'));

            if ($card === null) {
                $this->error("No card #{$this->option('id')}.");

                return self::FAILURE;
            }

            $card->update(['tab' => $value]);
        } else {
            $this->error('Pass --add (with --title and --url) or --id=<card id>.');

            return self::FAILURE;
        }

        $this->info("#{$card->id} {$card->title} is on the {$card->location} tab.");

        return self::SUCCESS;
    }
}
