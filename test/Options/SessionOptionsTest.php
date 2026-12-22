<?php

declare(strict_types=1);

namespace DotTest\Session\Options;

use Dot\Session\Options\SessionOptions;
use PHPUnit\Framework\TestCase;

class SessionOptionsTest extends TestCase
{
    public function testDefaultRememberMeInactive(): void
    {
        $this->assertSame(1800, (new SessionOptions())->getRememberMeInactive());
    }

    public function testSetRememberMeInactive(): void
    {
        $sessionOptions = new SessionOptions();
        $sessionOptions->setRememberMeInactive(100);
        $this->assertSame(100, $sessionOptions->getRememberMeInactive());
    }

    public function testConstructorSetsRememberMeInactive(): void
    {
        $sessionOptions = new SessionOptions(['rememberMeInactive' => 300]);
        $this->assertSame(300, $sessionOptions->getRememberMeInactive());
    }
}
