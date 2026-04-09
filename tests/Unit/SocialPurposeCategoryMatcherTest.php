<?php

namespace Tests\Unit;

use App\Services\SocialPurpose\SocialPurposeCategoryMatcher;
use Tests\TestCase;

class SocialPurposeCategoryMatcherTest extends TestCase
{
    private SocialPurposeCategoryMatcher $matcher;

    protected function setUp(): void
    {
        parent::setUp();
        $this->matcher = new SocialPurposeCategoryMatcher;
    }

    public function test_matches_limpieza(): void
    {
        $m = $this->matcher->match('Empresa de limpieza de oficinas y mantenimiento');

        $this->assertNotNull($m);
        $this->assertSame('limpieza', $m['id']);
    }

    public function test_matches_call_center(): void
    {
        $m = $this->matcher->match('Operamos un call center de telemarketing');

        $this->assertNotNull($m);
        $this->assertSame('call_center', $m['id']);
    }

    public function test_matches_perfumeria(): void
    {
        $m = $this->matcher->match('Venta de perfumes y cosméticos importados');

        $this->assertNotNull($m);
        $this->assertSame('perfumeria', $m['id']);
    }

    public function test_returns_null_when_no_clear_category(): void
    {
        $m = $this->matcher->match('negocio varios');

        $this->assertNull($m);
    }

    public function test_fallback_payload_is_defined(): void
    {
        $f = $this->matcher->fallbackPayload();

        $this->assertSame('generico', $f['id']);
        $this->assertNotEmpty($f['guidelines']);
    }
}
