<?php
/**
 * Letterhead Repository Interface
 *
 * @package OfficeAutomation
 */

namespace PersianOfficeAutomation\Domain\Repository;

use PersianOfficeAutomation\Domain\Entity\Letterhead;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

interface LetterheadRepositoryInterface {

    public function findById( int $id ): ?Letterhead;

    /** @return Letterhead[] */
    public function findAll(): array;

    /** @return Letterhead[] */
    public function findByApplyTo( string $apply_to ): array;

    public function findDefault(): ?Letterhead;

    public function save( Letterhead $letterhead ): int;

    public function update( Letterhead $letterhead ): bool;

    public function delete( int $id ): bool;

    public function clearDefault(): void;
}
