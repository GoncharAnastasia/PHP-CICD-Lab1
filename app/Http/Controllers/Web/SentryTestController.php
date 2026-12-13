<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use RuntimeException;

class SentryTestController extends Controller
{
    public function __invoke()
    {
        abort_unless(app()->environment('local'), 404);

        throw new RuntimeException('NovaShop Lab 9: Sentry test exception');
    }
}
