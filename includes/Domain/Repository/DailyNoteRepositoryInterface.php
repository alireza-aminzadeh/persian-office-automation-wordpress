<?php
/**
 * Daily Note Repository Interface
 *
 * @package OfficeAutomation
 */

namespace PersianOfficeAutomation\Domain\Repository;

use PersianOfficeAutomation\Domain\Entity\DailyNote;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

interface DailyNoteRepositoryInterface {

    public function findByIdForUser( int $id, int $userId ): ?DailyNote;

    /** @return DailyNote[] */
    public function findByUserAndDate( int $userId, string $date ): array;

    /** @return DailyNote[] */
    public function findBetween( int $userId, string $start, string $end ): array;

    /** @return DailyNote[] */
    public function findRecent( int $userId, int $limit = 15 ): array;

    /** @return DailyNote[] */
    public function search( int $userId, string $query, int $limit = 50 ): array;

    public function save( DailyNote $note ): int;

    public function update( DailyNote $note ): bool;

    public function delete( int $id, int $userId ): bool;
}
