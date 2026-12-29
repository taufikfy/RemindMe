<?php

declare(strict_types=1);

namespace App\Libraries;

use PDO;
use Throwable;

/**
 * Ensures the isolated PostgreSQL schema (default: `remindme`), all 17 RemindMe tables,
 * CodeIgniter 4 `ci_sessions` table, and a 1-click Demo Recruiter account exist automatically
 * on first boot — allowing RemindMe to share an existing Neon PostgreSQL database cleanly
 * without colliding with any tables in the `public` schema.
 */
class PostgresBootstrapper
{
    private const MARKER_VERSION = 'v2';

    public static function databaseUrl(): string
    {
        foreach (['DATABASE_URL', 'POSTGRES_URL', 'DB_URL'] as $key) {
            $val = getenv($key) ?: ($_ENV[$key] ?? ($_SERVER[$key] ?? ''));
            if (is_string($val) && trim($val) !== '') {
                return trim($val);
            }
        }

        return '';
    }

    public static function schemaName(): string
    {
        $raw = (string) (getenv('DB_SCHEMA') ?: ($_ENV['DB_SCHEMA'] ?? ($_SERVER['DB_SCHEMA'] ?? 'remindme')));
        $clean = preg_replace('/[^a-z0-9_]/i', '', $raw) ?: 'remindme';

        return strtolower($clean);
    }

    /**
     * @return array{host:string,port:int,dbname:string,user:string,pass:string,schema:string}|null
     */
    public static function parseUrl(?string $url = null): ?array
    {
        $url ??= self::databaseUrl();
        if ($url === '' || ! str_starts_with($url, 'postgres')) {
            return null;
        }

        $parts = parse_url($url);
        if (! is_array($parts) || empty($parts['host']) || empty($parts['path'])) {
            return null;
        }

        return [
            'host'   => (string) $parts['host'],
            'port'   => (int) ($parts['port'] ?? 5432),
            'dbname' => ltrim((string) $parts['path'], '/'),
            'user'   => urldecode((string) ($parts['user'] ?? '')),
            'pass'   => urldecode((string) ($parts['pass'] ?? '')),
            'schema' => self::schemaName(),
        ];
    }

    public static function ensureReady(bool $force = false): void
    {
        $cfg = self::parseUrl();
        if ($cfg === null || ! extension_loaded('pdo_pgsql')) {
            return;
        }

        $marker = sys_get_temp_dir() . '/remindme_pg_' . self::MARKER_VERSION . '_' . md5($cfg['host'] . '/' . $cfg['dbname'] . '/' . $cfg['schema']) . '.ok';
        if (! $force && is_file($marker)) {
            return;
        }

        try {
            $dsn = sprintf(
                'pgsql:host=%s;port=%d;dbname=%s;sslmode=require;connect_timeout=8',
                $cfg['host'],
                $cfg['port'],
                $cfg['dbname']
            );
            $pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);

            $schema = $cfg['schema'];
            $pdo->exec("CREATE SCHEMA IF NOT EXISTS \"{$schema}\"");
            $pdo->exec("SET search_path TO \"{$schema}\"");

            $pdo->exec("
                CREATE TABLE IF NOT EXISTS ci_sessions (
                    id VARCHAR(128) NOT NULL PRIMARY KEY,
                    ip_address VARCHAR(45) NOT NULL,
                    timestamp TIMESTAMPTZ DEFAULT CURRENT_TIMESTAMP NOT NULL,
                    data BYTEA DEFAULT '' NOT NULL
                );
                ALTER TABLE ci_sessions ALTER COLUMN ip_address TYPE VARCHAR(45);
                CREATE INDEX IF NOT EXISTS ci_sessions_timestamp_idx ON ci_sessions (timestamp);

                CREATE TABLE IF NOT EXISTS users (
                    id_user SERIAL PRIMARY KEY,
                    nama VARCHAR(100) NOT NULL,
                    email VARCHAR(120) NOT NULL,
                    profile_picture TEXT NULL DEFAULT '',
                    username VARCHAR(50) NULL DEFAULT '',
                    password VARCHAR(255) NOT NULL,
                    semester VARCHAR(10) NULL,
                    nim VARCHAR(30) NULL,
                    prodi VARCHAR(80) NULL,
                    instansi VARCHAR(100) NULL
                );

                CREATE TABLE IF NOT EXISTS matkuls (
                    id_matkul SERIAL PRIMARY KEY,
                    matkul VARCHAR(100) NOT NULL,
                    gambar TEXT NOT NULL DEFAULT 'kelas.svg',
                    semester INTEGER NOT NULL DEFAULT 1,
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
                );

                CREATE TABLE IF NOT EXISTS semesters (
                    id_semester SERIAL PRIMARY KEY,
                    semester INTEGER NOT NULL,
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
                );

                CREATE TABLE IF NOT EXISTS jadwalmatkuls (
                    id_jadwalmatkul SERIAL PRIMARY KEY,
                    matkul VARCHAR(100) NOT NULL,
                    semester INTEGER NOT NULL DEFAULT 1,
                    mulai VARCHAR(10) NOT NULL,
                    selesai VARCHAR(10) NOT NULL,
                    hari VARCHAR(20) NOT NULL,
                    ruangan VARCHAR(40) NOT NULL,
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
                );

                CREATE TABLE IF NOT EXISTS catatanmatkuls (
                    id_catatan SERIAL PRIMARY KEY,
                    catatan TEXT NULL,
                    id_matkul INTEGER NOT NULL REFERENCES matkuls(id_matkul) ON DELETE CASCADE ON UPDATE CASCADE,
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
                );

                CREATE TABLE IF NOT EXISTS materis (
                    id_materi SERIAL PRIMARY KEY,
                    materi VARCHAR(255) NOT NULL,
                    id_matkul INTEGER NOT NULL REFERENCES matkuls(id_matkul) ON DELETE CASCADE ON UPDATE CASCADE,
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
                );

                CREATE TABLE IF NOT EXISTS jadwalujians (
                    id_jadwalujian SERIAL PRIMARY KEY,
                    matkul VARCHAR(100) NOT NULL,
                    hari VARCHAR(20) NOT NULL,
                    mulai VARCHAR(10) NOT NULL,
                    selesai VARCHAR(10) NOT NULL,
                    ruangan VARCHAR(40) NOT NULL,
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
                );

                CREATE TABLE IF NOT EXISTS tugass (
                    id_tugas SERIAL PRIMARY KEY,
                    namatugas VARCHAR(120) NOT NULL,
                    deskripsi TEXT NOT NULL DEFAULT '',
                    deadline VARCHAR(100) NOT NULL DEFAULT '',
                    jam VARCHAR(20) NOT NULL DEFAULT '',
                    file VARCHAR(255) NOT NULL DEFAULT '',
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE,
                    id_matkul INTEGER NOT NULL REFERENCES matkuls(id_matkul) ON DELETE CASCADE ON UPDATE CASCADE
                );

                CREATE TABLE IF NOT EXISTS todolistusers (
                    id_todolistuser SERIAL PRIMARY KEY,
                    catatan TEXT NULL,
                    keterangan VARCHAR(255) NOT NULL DEFAULT '',
                    priority SMALLINT NOT NULL DEFAULT 0,
                    selesai SMALLINT NOT NULL DEFAULT 0,
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
                );

                CREATE TABLE IF NOT EXISTS grubs (
                    id_grub SERIAL PRIMARY KEY,
                    nama_grub VARCHAR(60) NOT NULL,
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
                );

                CREATE TABLE IF NOT EXISTS kalenders (
                    id_kalender SERIAL PRIMARY KEY,
                    catatan VARCHAR(255) NOT NULL,
                    tanggal DATE NULL,
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
                );

                CREATE TABLE IF NOT EXISTS projects (
                    id_project SERIAL PRIMARY KEY,
                    project VARCHAR(255) NOT NULL,
                    status VARCHAR(60) NOT NULL DEFAULT 'not_started',
                    deadline DATE NOT NULL,
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
                );

                CREATE TABLE IF NOT EXISTS todolistgroup (
                    id_todolistgroup SERIAL PRIMARY KEY,
                    catatan TEXT NULL,
                    keterangan VARCHAR(255) NOT NULL DEFAULT '',
                    priority SMALLINT NOT NULL DEFAULT 0,
                    selesai SMALLINT NOT NULL DEFAULT 0,
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
                );

                CREATE TABLE IF NOT EXISTS belajar (
                    id_belajar SERIAL PRIMARY KEY,
                    date DATE NOT NULL,
                    time TIME NOT NULL,
                    activity VARCHAR(255) NOT NULL,
                    notes VARCHAR(255) NOT NULL DEFAULT '',
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
                );

                CREATE TABLE IF NOT EXISTS timelinetugas (
                    id_timelinetugas SERIAL PRIMARY KEY,
                    matkul VARCHAR(255) NOT NULL,
                    deskripsi VARCHAR(255) NOT NULL DEFAULT '',
                    deadline DATE NOT NULL,
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
                );

                CREATE TABLE IF NOT EXISTS meeting (
                    id_meeting SERIAL PRIMARY KEY,
                    date DATE NOT NULL,
                    time TIME NOT NULL,
                    activity VARCHAR(255) NOT NULL,
                    notes VARCHAR(255) NOT NULL DEFAULT '',
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
                );

                CREATE TABLE IF NOT EXISTS message (
                    id_message SERIAL PRIMARY KEY,
                    message TEXT NOT NULL,
                    id_user INTEGER NOT NULL REFERENCES users(id_user) ON DELETE CASCADE ON UPDATE CASCADE
                );
            ");

            self::seedDemoUserIfMissing($pdo);
            @file_put_contents($marker, (string) time());
        } catch (Throwable) {
            // Let CodeIgniter surface database errors cleanly if connection fails.
        }
    }

    private static function seedDemoUserIfMissing(PDO $pdo): void
    {
        $stmt = $pdo->prepare('SELECT id_user FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => 'demo@remindme.app']);
        if ($stmt->fetchColumn()) {
            return;
        }

        $insertUser = $pdo->prepare('
            INSERT INTO users (nama, email, profile_picture, username, password, semester, nim, prodi, instansi)
            VALUES (:nama, :email, :pic, :username, :password, :semester, :nim, :prodi, :instansi)
            RETURNING id_user
        ');
        $insertUser->execute([
            ':nama'     => 'Taufik (Demo Student)',
            ':email'    => 'demo@remindme.app',
            ':pic'      => '',
            ':username' => 'taufik_demo',
            ':password' => password_hash('demo123', PASSWORD_DEFAULT),
            ':semester' => '6',
            ':nim'      => '32602200001',
            ':prodi'    => 'Teknik Informatika',
            ':instansi' => 'UNISSULA Semarang',
        ]);
        $userId = (int) $insertUser->fetchColumn();

        if ($userId <= 0) {
            return;
        }

        // Seed 3 sample courses
        $insertMatkul = $pdo->prepare('
            INSERT INTO matkuls (matkul, gambar, semester, id_user)
            VALUES (:matkul, :gambar, :semester, :id_user)
            RETURNING id_matkul
        ');
        $matkulIds = [];
        foreach (['Deep Learning & Computer Vision', 'Rekayasa Perangkat Lunak', 'Sistem Basis Data'] as $name) {
            $insertMatkul->execute([
                ':matkul'   => $name,
                ':gambar'   => 'kelas.svg',
                ':semester' => 6,
                ':id_user'  => $userId,
            ]);
            $matkulIds[] = (int) $insertMatkul->fetchColumn();
        }

        $m1 = $matkulIds[0];
        $m2 = $matkulIds[1];
        $m3 = $matkulIds[2];

        // Sample schedules
        $pdo->prepare('INSERT INTO jadwalmatkuls (matkul, semester, mulai, selesai, hari, ruangan, id_user) VALUES (?, 6, ?, ?, ?, ?, ?)')
            ->execute(['Deep Learning & CV', '08:00', '10:30', 'Senin', 'Lab AI-02', $userId]);
        $pdo->prepare('INSERT INTO jadwalmatkuls (matkul, semester, mulai, selesai, hari, ruangan, id_user) VALUES (?, 6, ?, ?, ?, ?, ?)')
            ->execute(['Rekayasa Perangkat Lunak', '13:00', '15:00', 'Rabu', 'FTI-304', $userId]);
        $pdo->prepare('INSERT INTO jadwalmatkuls (matkul, semester, mulai, selesai, hari, ruangan, id_user) VALUES (?, 6, ?, ?, ?, ?, ?)')
            ->execute(['Sistem Basis Data', '09:30', '11:30', 'Kamis', 'Lab DB-01', $userId]);

        $d3 = date('Y-m-d', strtotime('+3 days'));
        $d5 = date('Y-m-d', strtotime('+5 days'));
        $d7 = date('Y-m-d', strtotime('+7 days'));

        // Sample tasks
        $pdo->prepare('INSERT INTO tugass (namatugas, deskripsi, deadline, jam, file, id_user, id_matkul) VALUES (?, ?, ?, ?, ?, ?, ?)')
            ->execute(['Laporan Grad-CAM ResNet-50', 'Analisis heatmap klasifikasi citra MRI 4 kelas dengan CLAHE.', $d3, '23:59', '', $userId, $m1]);
        $pdo->prepare('INSERT INTO tugass (namatugas, deskripsi, deadline, jam, file, id_user, id_matkul) VALUES (?, ?, ?, ?, ?, ?, ?)')
            ->execute(['Sprint Review RemindMe Web', 'Demo modul AI Quick-Add dan database PostgreSQL.', $d5, '16:00', '', $userId, $m2]);

        // Sample to-do items
        $pdo->prepare('INSERT INTO todolistusers (catatan, keterangan, priority, selesai, id_user) VALUES (?, ?, ?, ?, ?)')
            ->execute(['Finalisasi evaluasi akurasi model', 'Deep Learning', 1, 0, $userId]);
        $pdo->prepare('INSERT INTO todolistusers (catatan, keterangan, priority, selesai, id_user) VALUES (?, ?, ?, ?, ?)')
            ->execute(['Rapikan dokumentasi ERD & API', 'RPL', 0, 1, $userId]);

        // Sample study session, project, meeting, timeline, note
        $pdo->prepare('INSERT INTO belajar (date, time, activity, notes, id_user) VALUES (?, ?, ?, ?, ?)')
            ->execute([$d3, '19:30:00', 'Review Materi CNN & Transfer Learning', 'Fokus arsitektur ResNet-50 dan fine-tuning', $userId]);
        $pdo->prepare('INSERT INTO projects (project, status, deadline, id_user) VALUES (?, ?, ?, ?)')
            ->execute(['Capstone AI Student Planner', 'in_progress', $d7, $userId]);
        $pdo->prepare('INSERT INTO meeting (date, time, activity, notes, id_user) VALUES (?, ?, ?, ?, ?)')
            ->execute([$d3, '15:00:00', 'Weekly Sync Tim Capstone', 'Bahas pembagian modul UI & backend API', $userId]);
        $pdo->prepare('INSERT INTO timelinetugas (matkul, deskripsi, deadline, id_user) VALUES (?, ?, ?, ?)')
            ->execute(['Deep Learning', 'Submit Paper & Demo Interaktif', $d7, $userId]);
        $pdo->prepare('INSERT INTO catatanmatkuls (catatan, id_matkul, id_user) VALUES (?, ?, ?)')
            ->execute(['CLAHE meningkatkan kontras lokal citra MRI sebelum ekstraksi fitur oleh ResNet-50.', $m1, $userId]);
        $pdo->prepare('INSERT INTO kalenders (catatan, tanggal, id_user) VALUES (?, ?, ?)')
            ->execute(['Presentasi Progress Skripsi', $d5, $userId]);
        $pdo->prepare('INSERT INTO todolistgroup (catatan, keterangan, priority, selesai, id_user) VALUES (?, ?, ?, ?, ?)')
            ->execute(['Integrasi Gemini AI ke Dashboard', 'Tim Backend', 1, 0, $userId]);
    }
}
