<?php

namespace Panda\SecurityLayer\Adapters\WordPress;

class WpRateLimiter
{
    public function hit(string $key, int $limit, int $window): void
    {
        $transientKey = 'psl_rl_' . md5($key);

        $data = get_transient($transientKey);

        if (!$data) {
            set_transient($transientKey, 1, $window);
            return;
        }

        if ($data >= $limit) {
            throw new \RuntimeException('Rate limit exceeded.');
        }

        set_transient($transientKey, $data + 1, $window);
    }
}