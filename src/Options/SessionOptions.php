<?php

declare(strict_types=1);

namespace Dot\Session\Options;

use Laminas\Stdlib\AbstractOptions;

/**
 * @extends AbstractOptions<int>
 */
class SessionOptions extends AbstractOptions
{
    protected int $rememberMeInactive = 1800;

    public function getRememberMeInactive(): int
    {
        return $this->rememberMeInactive;
    }

    public function setRememberMeInactive(int $rememberMeInactive): void
    {
        $this->rememberMeInactive = $rememberMeInactive;
    }
}
