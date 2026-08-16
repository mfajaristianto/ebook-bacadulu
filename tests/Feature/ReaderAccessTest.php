<?php

namespace Tests\Feature;

use App\Http\Controllers\ReaderController;
use Carbon\Carbon;
use Tests\TestCase;

class ReaderAccessTest extends TestCase
{
    public function test_valid_token_is_accepted(): void
    {
        $controller = app(ReaderController::class);

        $this->assertTrue($controller->isTokenActive(Carbon::now()->addDays(7)));
    }

    public function test_expired_token_is_rejected(): void
    {
        $controller = app(ReaderController::class);

        $this->assertFalse($controller->isTokenActive(Carbon::now()->subDay()));
    }
}
