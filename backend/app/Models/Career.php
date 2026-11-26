<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

final class Career extends Model
{
    // =========================================================================
    // 1. TABLE CONFIGURATION
    // =========================================================================
    protected static string $table = 'career';

    protected static array $fillable = [
        'title',
        'experience',
        'no_of_openings',
        'location',
        'description',
        'skill',
        'status',
    ];

    // =========================================================================
    // 2. ADMIN PANEL LOGIC (Called by App\Controllers\CareerController)
    // =========================================================================

    /**
     * Admin list page: ALL careers (active & inactive) for the DataTables grid.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function allOrdered(): array
    {
        $sql = 'SELECT id, title, experience, no_of_openings, location, status, created_at
                FROM `career`
                ORDER BY id DESC';

        return Database::connection()->query($sql)->fetchAll();
    }

    // =========================================================================
    // 3. FRONTEND / PUBLIC API LOGIC (use from a CareerApiController)
    // =========================================================================

    /**
     * Frontend list: ONLY active careers (status = 1).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function activeList(): array
    {
        $sql = 'SELECT id, title, experience, no_of_openings, location, description, skill, created_at
                FROM `career`
                WHERE status = 1
                ORDER BY id DESC';

        return Database::connection()->query($sql)->fetchAll();
    }

    /**
     * Frontend details: one active career by ID.
     *
     * @return array<string, mixed>|null
     */
    public static function findActive(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, title, experience, no_of_openings, location, description, skill, created_at
             FROM `career`
             WHERE id = ? AND status = 1
             LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }
}