<?php

namespace Tests\Unit;

use App\Services\Totp;
use PHPUnit\Framework\TestCase;

class TotpTest extends TestCase
{
    /** RFC 6238 appendix B: secret "12345678901234567890", T = 59 s → 94287082 (8 digits). */
    public function test_matches_rfc6238_vector(): void
    {
        $secret = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';

        $this->assertSame('94287082', Totp::code($secret, 59, 8));
        $this->assertSame('287082', Totp::code($secret, 59, 6));
        $this->assertSame('081804', Totp::code($secret, 1111111109, 6));
    }

    public function test_generated_secret_is_valid_base32_and_verifies(): void
    {
        $secret = Totp::secret();

        $this->assertMatchesRegularExpression('/^[A-Z2-7]{16}$/', $secret);
        $this->assertTrue(Totp::verify($secret, Totp::code($secret)));
        $this->assertFalse(Totp::verify($secret, '000000') && Totp::verify($secret, '999999'));
    }
}
