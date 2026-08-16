<?php

namespace Tests\Feature;

use App\Http\Controllers\ReaderController;
use Tests\TestCase;

class EbookPortalTest extends TestCase
{
    public function test_landing_page_is_accessible(): void
    {
        $this->get('/')
            ->assertOk();
    }

    public function test_valid_login_redirects_to_portal(): void
    {
        $this->post('/login', [
            'email' => 'budi@email.com',
            'password' => 'demo123',
        ])->assertRedirect('/portal');
    }

    public function test_token_validation_accepts_valid_book_token(): void
    {
        $controller = app(ReaderController::class);

        $this->assertNotNull($controller->validateToken('ebook-budi-001'));
    }
}
