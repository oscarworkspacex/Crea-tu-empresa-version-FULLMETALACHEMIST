<?php

namespace Tests\Unit;

use App\Services\GoogleOAuthStateCodec;
use Tests\TestCase;

class GoogleOAuthStateCodecTest extends TestCase
{
    public function test_encode_and_decode_round_trip_preserves_register_mode(): void
    {
        $codec = new GoogleOAuthStateCodec;
        $state = $codec->encodeAuthMode('register');

        $this->assertSame('register', $codec->decodeAuthMode($state));
    }

    public function test_encode_and_decode_round_trip_preserves_login_mode(): void
    {
        $codec = new GoogleOAuthStateCodec;
        $state = $codec->encodeAuthMode('login');

        $this->assertSame('login', $codec->decodeAuthMode($state));
    }

    public function test_decode_returns_login_for_invalid_state(): void
    {
        $codec = new GoogleOAuthStateCodec;

        $this->assertSame('login', $codec->decodeAuthMode(null));
        $this->assertSame('login', $codec->decodeAuthMode(''));
        $this->assertSame('login', $codec->decodeAuthMode('not-valid'));
    }
}
