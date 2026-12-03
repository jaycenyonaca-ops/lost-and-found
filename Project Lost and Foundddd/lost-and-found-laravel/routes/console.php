<?php

use Illuminate\Support\Facades\Schedule;

// Run the expiry check every minute so records are removed close to their exact expiry time.
Schedule::command('reports:purge-expired')->everyMinute()->timezone('Asia/Jakarta');
