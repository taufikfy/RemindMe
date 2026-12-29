<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\Session\Handlers\BaseHandler;
use Config\Session as SessionConfig;
use PDO;
use Throwable;

/**
 * Serverless & PgBouncer-safe PostgreSQL session handler for Neon on Vercel.
 * Avoids session-level pg_advisory_lock() (incompatible with Neon transaction pooling)
 * and BYTEA hex/escape mismatches by storing base64-encoded session payloads in TEXT.
 */
class NeonSessionHandler extends BaseHandler
{
    private ?PDO $pdo = null;
    private string $schema = 'remindme';
    private int $ttl = 7200;

    public function __construct(SessionConfig $config, string $ipAddress)
    {
        parent::__construct($config, $ipAddress);
        $this->ttl = max(300, (int) $config->expiration);
    }

    private function connect(): ?PDO
    {
        if ($this->pdo !== null) {
            return $this->pdo;
        }

        $cfg = PostgresBootstrapper::parseUrl();
        if ($cfg === null || ! extension_loaded('pdo_pgsql')) {
            return null;
        }

        $this->schema = $cfg['schema'];

        try {
            $dsn = sprintf(
                'pgsql:host=%s;port=%d;dbname=%s;sslmode=require;connect_timeout=8',
                $cfg['host'],
                $cfg['port'],
                $cfg['dbname']
            );
            $this->pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);

            return $this->pdo;
        } catch (Throwable) {
            return null;
        }
    }

    public function open($path, $name): bool
    {
        return $this->connect() !== null;
    }

    public function close(): bool
    {
        return true;
    }

    public function read($id): string|false
    {
        $pdo = $this->connect();
        if ($pdo === null) {
            return '';
        }

        try {
            $stmt = $pdo->prepare("SELECT data FROM \"{$this->schema}\".rm_sessions WHERE id = :id AND expires_at > :now LIMIT 1");
            $stmt->execute([
                ':id'  => (string) $id,
                ':now' => time(),
            ]);
            $encoded = $stmt->fetchColumn();
            if (! is_string($encoded) || $encoded === '') {
                $this->fingerprint = md5('');

                return '';
            }

            $decoded = base64_decode($encoded, true);
            $result  = is_string($decoded) ? $decoded : '';
            $this->fingerprint = md5($result);

            return $result;
        } catch (Throwable) {
            $this->fingerprint = md5('');

            return '';
        }
    }

    public function write($id, $data): bool
    {
        $pdo = $this->connect();
        if ($pdo === null) {
            return false;
        }

        try {
            $payload = base64_encode((string) $data);
            $expires = time() + $this->ttl;

            $stmt = $pdo->prepare("
                INSERT INTO \"{$this->schema}\".rm_sessions (id, data, expires_at)
                VALUES (:id, :data, :expires)
                ON CONFLICT (id) DO UPDATE SET data = EXCLUDED.data, expires_at = EXCLUDED.expires_at
            ");
            $stmt->execute([
                ':id'      => (string) $id,
                ':data'    => $payload,
                ':expires' => $expires,
            ]);
            $this->fingerprint = md5((string) $data);

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    public function destroy($id): bool
    {
        $pdo = $this->connect();
        if ($pdo === null) {
            return true;
        }

        try {
            $stmt = $pdo->prepare("DELETE FROM \"{$this->schema}\".rm_sessions WHERE id = :id");
            $stmt->execute([':id' => (string) $id]);
        } catch (Throwable) {
            // Ignore cleanup errors
        }

        return $this->destroyCookie();
    }

    public function gc($max_lifetime): int|false
    {
        $pdo = $this->connect();
        if ($pdo === null) {
            return 0;
        }

        try {
            $stmt = $pdo->prepare("DELETE FROM \"{$this->schema}\".rm_sessions WHERE expires_at < :now");
            $stmt->execute([':now' => time()]);

            return $stmt->rowCount();
        } catch (Throwable) {
            return 0;
        }
    }
}
