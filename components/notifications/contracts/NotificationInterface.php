<?php

namespace components\notifications\contracts;

interface NotificationInterface
{
    /**
     * @param string $to
     * @param string $body
     * @return bool
     */
    public function send(string $to, string $body): bool;
}
