<?php
/**
 * Daily Note Repository Implementation
 *
 * @package OfficeAutomation
 */

namespace PersianOfficeAutomation\Infrastructure\Repository;

use PersianOfficeAutomation\Domain\Entity\DailyNote;
use PersianOfficeAutomation\Domain\Repository\DailyNoteRepositoryInterface;

// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DailyNoteRepository implements DailyNoteRepositoryInterface {

    private $table;

    public function __construct() {
        global $wpdb;
        $this->table = $wpdb->prefix . 'persian_oa_daily_notes';
    }

    public function findByIdForUser( int $id, int $userId ): ?DailyNote {
        global $wpdb;
        $row = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM {$this->table} WHERE id = %d AND user_id = %d",
                $id,
                $userId
            ),
            ARRAY_A
        );
        return $row ? DailyNote::fromArray( $row ) : null;
    }

    public function findByUserAndDate( int $userId, string $date ): array {
        global $wpdb;
        $rows = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$this->table} WHERE user_id = %d AND note_date = %s ORDER BY is_pinned DESC, updated_at DESC",
                $userId,
                $date
            ),
            ARRAY_A
        );
        return array_map( [ DailyNote::class, 'fromArray' ], $rows ?: [] );
    }

    public function findBetween( int $userId, string $start, string $end ): array {
        global $wpdb;
        $rows = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$this->table} WHERE user_id = %d AND note_date >= %s AND note_date <= %s ORDER BY note_date ASC, updated_at DESC",
                $userId,
                $start,
                $end
            ),
            ARRAY_A
        );
        return array_map( [ DailyNote::class, 'fromArray' ], $rows ?: [] );
    }

    public function findRecent( int $userId, int $limit = 15 ): array {
        global $wpdb;
        $rows = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$this->table} WHERE user_id = %d ORDER BY note_date DESC, updated_at DESC LIMIT %d",
                $userId,
                $limit
            ),
            ARRAY_A
        );
        return array_map( [ DailyNote::class, 'fromArray' ], $rows ?: [] );
    }

    public function search( int $userId, string $query, int $limit = 50 ): array {
        global $wpdb;
        $like = '%' . $wpdb->esc_like( $query ) . '%';
        $rows = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$this->table} WHERE user_id = %d AND (title LIKE %s OR content LIKE %s OR tags LIKE %s) ORDER BY note_date DESC LIMIT %d",
                $userId,
                $like,
                $like,
                $like,
                $limit
            ),
            ARRAY_A
        );
        return array_map( [ DailyNote::class, 'fromArray' ], $rows ?: [] );
    }

    public function save( DailyNote $note ): int {
        global $wpdb;
        $data = $note->toArray();
        unset( $data['id'] );
        $wpdb->insert( $this->table, $data );
        return (int) $wpdb->insert_id;
    }

    public function update( DailyNote $note ): bool {
        global $wpdb;
        $data = $note->toArray();
        $id   = (int) $data['id'];
        unset( $data['id'] );
        return (bool) $wpdb->update( $this->table, $data, [ 'id' => $id, 'user_id' => $note->getUserId() ] );
    }

    public function delete( int $id, int $userId ): bool {
        global $wpdb;
        return (bool) $wpdb->delete( $this->table, [ 'id' => $id, 'user_id' => $userId ], [ '%d', '%d' ] );
    }
}
// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter
