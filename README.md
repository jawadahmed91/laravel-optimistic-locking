# Protect concurrent draft updates with a version column

This Laravel 13 example contains a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use Laravel 13 and PHP 8.3 or newer. Enable PDO SQLite for the included tests and your production database driver for application integration.
2. Copy `RenameDraft.php` to `app/Services/RenameDraft.php`. Change its namespace to `App\Services` and import `App\Services\RenameDraft` wherever you use it.
3. Add a non-null integer `version` with default zero to your drafts migration and expose the current version in the edit response.
4. Authorize the edit, validate ID, title and version, then call `rename()`. If it returns false after a previously authorized read, respond with HTTP 409 and have the client reload.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   $updated = app(RenameDraft::class)->rename($workspace->id, $draft->id, $version, $title);
   abort_unless($updated, 409, 'The draft changed. Reload it before saving.');
   ~~~

6. Load the same draft in two sessions, then verify the second stale edit receives a conflict. Copy `RenameDraftTest.php` to `tests/Unit/RenameDraftTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=RenameDraftTest`.

[Laravel documentation](https://laravel.com/docs/13.x/queries)
