<?php

namespace Tests\Feature;

use Tests\TestCase;

class GoogleOAuthCallbackTest extends TestCase
{
    public function test_callback_redirects_to_home_when_user_cancels_google_oauth(): void
    {
        $response = $this->get('/auth/google/callback?error=access_denied');

        $response->assertRedirect('/?google_error=cancelado');
    }
}
