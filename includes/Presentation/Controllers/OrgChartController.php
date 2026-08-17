<?php
/**
 * Org Chart Controller
 * 
 * @package OfficeAutomation
 */

namespace PersianOfficeAutomation\Presentation\Controllers;

use PersianOfficeAutomation\Common\BusinessProcessHelper;

class OrgChartController {
    public function render() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'شما مجوز دسترسی به این بخش را ندارید.' );
        }
        if ( ! BusinessProcessHelper::isEnabled() ) {
            wp_die( 'مدیریت فرآیندهای کسب و کار غیرفعال است. از تنظیمات → فرآیندهای کسب و کار آن را فعال کنید.' );
        }
        echo '<div class="persian-oa-wrap"><div class="persian-oa-card"><div style="padding: 40px; text-align: center;"><h1>چارت سازمانی</h1><p>این بخش در حال راه‌اندازی است.</p></div></div></div>';
    }
}


