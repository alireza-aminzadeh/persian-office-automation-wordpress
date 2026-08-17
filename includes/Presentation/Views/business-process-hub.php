<?php
/**
 * Business Process Management Hub
 * phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use PersianOfficeAutomation\Common\UIHelper;
use PersianOfficeAutomation\Common\BusinessProcessHelper;

if ( ! BusinessProcessHelper::isEnabled() ) {
    wp_die( 'مدیریت فرآیندهای کسب و کار غیرفعال است. از تنظیمات → فرآیندهای کسب و کار آن را فعال کنید.' );
}

$workflow_url = add_query_arg(
    [
        'page'  => 'persian-oa-settings',
        'tab'   => 'workflow',
    ],
    admin_url( 'admin.php' )
);
$org_chart_url = add_query_arg( 'page', 'persian-oa-org-chart', admin_url( 'admin.php' ) );
?>

<div class="persian-oa-wrap">
    <div class="persian-oa-header">
        <div class="persian-oa-header-content">
            <div>
                <h1 class="persian-oa-title">
                    <span class="persian-oa-title-icon"><?php echo wp_kses_post( UIHelper::getTitleIcon( '🔄' ) ); ?></span>
                    مدیریت فرآیندهای کسب و کار
                </h1>
                <p class="persian-oa-subtitle">
                    تعریف و پیکربندی فرآیندهای سازمانی
                </p>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
        <a href="<?php echo esc_url( $workflow_url ); ?>" class="persian-oa-card" style="text-decoration: none; color: inherit; display: block; transition: box-shadow 0.2s;">
            <div style="padding: 28px;">
                <div style="font-size: 36px; margin-bottom: 12px;">📋</div>
                <h3 style="margin: 0 0 8px; font-size: 18px; font-weight: 700;">تعریف فرآیندها</h3>
                <p style="margin: 0; font-size: 14px; color: var(--persian-oa-gray-600); line-height: 1.6;">
                    ایجاد و ویرایش گردش‌های کاری چندمرحله‌ای، SLA و مراحل تأیید
                </p>
            </div>
        </a>

        <a href="<?php echo esc_url( $org_chart_url ); ?>" class="persian-oa-card" style="text-decoration: none; color: inherit; display: block; transition: box-shadow 0.2s;">
            <div style="padding: 28px;">
                <div style="font-size: 36px; margin-bottom: 12px;">🌳</div>
                <h3 style="margin: 0 0 8px; font-size: 18px; font-weight: 700;">چارت سازمانی</h3>
                <p style="margin: 0; font-size: 14px; color: var(--persian-oa-gray-600); line-height: 1.6;">
                    ساختار سازمانی برای ارجاع به مدیر مستقیم در مراحل فرآیند
                </p>
            </div>
        </a>
    </div>
</div>
