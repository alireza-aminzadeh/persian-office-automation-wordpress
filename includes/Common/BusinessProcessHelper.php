<?php
/**
 * Business process feature flag helper.
 *
 * @package PersianOfficeAutomation\Common
 */

namespace PersianOfficeAutomation\Common;

class BusinessProcessHelper {

    const OPTION_KEY = 'persian_oa_business_process_settings';

    /**
     * Whether business process management modules are enabled.
     */
    public static function isEnabled(): bool {
        $settings = get_option( self::OPTION_KEY, [ 'enabled' => 0 ] );
        return ! empty( $settings['enabled'] );
    }

    /**
     * Default settings structure.
     *
     * @return array<string, int>
     */
    public static function getDefaults(): array {
        return [
            'enabled' => 0,
        ];
    }

    /**
     * Merged settings for display.
     *
     * @return array<string, int>
     */
    public static function getSettings(): array {
        return array_merge( self::getDefaults(), (array) get_option( self::OPTION_KEY, [] ) );
    }
}
