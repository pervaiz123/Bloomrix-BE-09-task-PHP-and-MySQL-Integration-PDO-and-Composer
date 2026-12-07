<?php

declare(strict_types=1);

namespace BloomRix\BE09\Security;

use LogicException;

final class Csrf
{
    /**
     * Generate or retrieve the current session token.
     */
    public static function token(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            throw new LogicException(
                'A session must be started before generating a CSRF token.'
            );
        }

        if (
            !isset($_SESSION['csrf_token'])
            || !is_string($_SESSION['csrf_token'])
        ) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Verify a submitted token using a timing-safe comparison.
     */
    public static function verify(mixed $submittedToken): bool
    {
        return (
            is_string($submittedToken)
            && isset($_SESSION['csrf_token'])
            && is_string($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $submittedToken)
        );
    }
}