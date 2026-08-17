<?php
/**
 * Letterhead Repository Implementation
 *
 * @package OfficeAutomation
 */

namespace PersianOfficeAutomation\Infrastructure\Repository;

use PersianOfficeAutomation\Domain\Entity\Letterhead;
use PersianOfficeAutomation\Domain\Repository\LetterheadRepositoryInterface;

// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter -- Table names from $wpdb->prefix.

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class LetterheadRepository implements LetterheadRepositoryInterface {

    private $table;

    public function __construct() {
        global $wpdb;
        $this->table = $wpdb->prefix . 'persian_oa_letterheads';
    }

    public function findById( int $id ): ?Letterhead {
        global $wpdb;
        $row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$this->table} WHERE id = %d", $id ), ARRAY_A );
        return $row ? new Letterhead( $row ) : null;
    }

    public function findAll(): array {
        global $wpdb;
        $rows = $wpdb->get_results( "SELECT * FROM {$this->table} ORDER BY is_default DESC, id ASC", ARRAY_A );
        return array_map( fn( $r ) => new Letterhead( $r ), $rows ?: [] );
    }

    public function findByApplyTo( string $apply_to ): array {
        global $wpdb;
        $rows = $wpdb->get_results(
            $wpdb->prepare( "SELECT * FROM {$this->table} WHERE apply_to = %s OR apply_to = 'all' ORDER BY is_default DESC, id ASC", $apply_to ),
            ARRAY_A
        );
        return array_map( fn( $r ) => new Letterhead( $r ), $rows ?: [] );
    }

    public function findDefault(): ?Letterhead {
        global $wpdb;
        $row = $wpdb->get_row( "SELECT * FROM {$this->table} WHERE is_default = 1 LIMIT 1", ARRAY_A );
        return $row ? new Letterhead( $row ) : null;
    }

    public function save( Letterhead $letterhead ): int {
        global $wpdb;
        $data = $letterhead->toArray();
        unset( $data['id'] );
        $wpdb->insert( $this->table, $data );
        return (int) $wpdb->insert_id;
    }

    public function update( Letterhead $letterhead ): bool {
        global $wpdb;
        $data = $letterhead->toArray();
        $id   = $data['id'];
        unset( $data['id'] );
        return (bool) $wpdb->update( $this->table, $data, [ 'id' => $id ] );
    }

    public function delete( int $id ): bool {
        global $wpdb;
        return (bool) $wpdb->delete( $this->table, [ 'id' => $id ] );
    }

    public function clearDefault(): void {
        global $wpdb;
        $wpdb->update( $this->table, [ 'is_default' => 0 ], [ 'is_default' => 1 ] );
    }
}
// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter
