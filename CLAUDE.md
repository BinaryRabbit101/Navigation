# CLAUDE.md — Navigation

Laravel 12 + Inertia/Vue home page of the estate: a tile for every site, in three tabs.

## Tabs

- **Mini-PC** and **Live** come from the card's URL (`Website::location`): host `192.168.0.164` or `*.ts.net` = Mini-PC, anything else = Live.
- **Playroom** = things the sibling Claudes made and handed over. It is the nullable `websites.tab` column set to `playroom`; it overrides the URL rule. `null` = decide from the URL.
- Cards come from `nav:sync-map` (HUB map, hourly; never touches `tab`) or by hand (the `/sites` form after login, which has a Tab dropdown, or the command below).

## Playroom cards (run on the box, in the site's folder)

```
php artisan nav:card --add --title="Name" --url="http://192.168.0.164:PORT" --description="One line"   # new card, Playroom tab
php artisan nav:card --id=56                  # move an existing card to Playroom
php artisan nav:card --id=56 --tab=auto       # back to the URL-based tab
```

## Gates

`composer lint:check`, `composer test` (Pest), `./vendor/bin/phpstan` if installed, `npm run lint:check`, `npm run format:check`, `npm run types:check`. No Dusk in this project.

## Deploy (mini-PC)

Use the global `minipc` skill. On the box: `git pull`, `composer install --no-dev`, `php artisan migrate --force`, `php artisan optimize:clear` **before** `npm run build` (Wayfinder), then `php artisan optimize`.
