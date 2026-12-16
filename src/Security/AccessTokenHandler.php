<?php

namespace App\Security;

use Doctrine\DBAL\Connection;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Http\AccessToken\AccessTokenHandlerInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;

final class AccessTokenHandler implements AccessTokenHandlerInterface
{
    public const LIFETIME = 604800;

    public function __construct(private readonly Connection $connection)
    {
    }

    public function getUserBadgeFrom(string $accessToken): UserBadge
    {
        $email = $this->connection->fetchOne(
            'SELECT u.email FROM access_token t INNER JOIN user u ON u.id = t.user_id WHERE t.token_hash = :hash AND t.expires_at > :now',
            ['hash' => hash('sha256', $accessToken), 'now' => self::now()->format('Y-m-d H:i:s')],
        );

        if (!is_string($email)) {
            throw new BadCredentialsException('Jeton invalide ou expiré.');
        }

        return new UserBadge($email);
    }

    public function issue(int $userId): string
    {
        $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
        $now = self::now();

        $this->connection->insert('access_token', [
            'token_hash' => hash('sha256', $token),
            'user_id' => $userId,
            'created_at' => $now->format('Y-m-d H:i:s'),
            'expires_at' => $now->modify('+' . self::LIFETIME . ' seconds')->format('Y-m-d H:i:s'),
        ]);

        return $token;
    }

    public function revoke(string $token): void
    {
        $this->connection->delete('access_token', ['token_hash' => hash('sha256', $token)]);
    }

    private static function now(): \DateTimeImmutable
    {
        return new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
    }
}
