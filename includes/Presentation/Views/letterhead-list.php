<?php
/**
 * Letterhead Templates - List View
 * phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 *
 * @package OfficeAutomation
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
use PersianOfficeAutomation\Common\UIHelper;
use PersianOfficeAutomation\Common\JalaliDate;

$apply_to_labels = [
    'all'      => 'همه نامه‌ها',
    'incoming' => 'نامه وارده',
    'outgoing' => 'نامه صادره',
    'internal' => 'مکاتبات داخلی',
];
?>
<div class="persian-oa-wrap">
    <div class="persian-oa-header">
        <div class="persian-oa-header-content">
            <div>
                <h1 class="persian-oa-title">
                    <span class="persian-oa-title-icon"><?php echo wp_kses_post( UIHelper::getTitleIcon( '🖋️' ) ); ?></span>
                    سربرگ‌های نامه‌ها
                </h1>
                <p class="persian-oa-subtitle">مدیریت قالب‌های سربرگ برای چاپ نامه‌ها</p>
            </div>
            <div>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=persian-oa-letterheads&action=new' ) ); ?>"
                   class="persian-oa-btn persian-oa-btn-primary">
                    ➕ سربرگ جدید
                </a>
            </div>
        </div>
    </div>

    <?php if ( $message ): ?>
    <div class="persian-oa-card persian-oa-mb-4" style="background: #d4edda; border-right: 4px solid #28a745; padding: 16px;">
        <strong style="color: #155724;"><?php echo esc_html( $message ); ?></strong>
    </div>
    <?php endif; ?>

    <div class="persian-oa-card">
        <?php if ( empty( $letterheads ) ): ?>
        <div style="text-align: center; padding: 80px 40px; color: var(--persian-oa-gray-500);">
            <div style="font-size: 64px; margin-bottom: 20px;">🖋️</div>
            <h3 style="font-size: 20px; font-weight: 600; margin-bottom: 12px;">هنوز سربرگی تعریف نشده</h3>
            <p style="margin-bottom: 24px;">اولین قالب سربرگ خود را بسازید تا روی تمام نامه‌ها قابل استفاده باشد.</p>
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=persian-oa-letterheads&action=new' ) ); ?>"
               class="persian-oa-btn persian-oa-btn-primary persian-oa-btn-lg">
                ➕ ایجاد اولین سربرگ
            </a>
        </div>
        <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px; padding: 24px;">
            <?php foreach ( $letterheads as $lh ): ?>
            <div class="persian-oa-letterhead-card" style="border: 2px solid <?php echo esc_attr( $lh->isDefault() ? 'var(--persian-oa-primary)' : 'var(--persian-oa-gray-200)' ); ?>; border-radius: 12px; overflow: hidden; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.06); transition: all 0.2s;">
                <!-- Card Preview -->
                <div style="background: linear-gradient(135deg, var(--persian-oa-gray-50), #fff); padding: 20px; border-bottom: 1px solid var(--persian-oa-gray-100);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 12px; border-bottom: 2px solid <?php echo esc_attr( $lh->getHeaderColor() ); ?>;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <?php if ( $lh->showLogo() && $lh->getLogoUrl() ): ?>
                                <img src="<?php echo esc_url( $lh->getLogoUrl() ); ?>" alt="لوگو" style="max-width: 40px; max-height: 40px; object-fit: contain;">
                            <?php else: ?>
                                <div style="width: 40px; height: 40px; background: var(--persian-oa-gray-100); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 20px;">🏛️</div>
                            <?php endif; ?>
                            <div>
                                <div style="font-weight: 700; font-size: 12px;"><?php echo esc_html( $lh->getOrgName() ?: get_bloginfo( 'name' ) ); ?></div>
                                <?php if ( $lh->getOrgSubtitle() ): ?>
                                <div style="font-size: 10px; color: var(--persian-oa-gray-500);"><?php echo esc_html( $lh->getOrgSubtitle() ); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if ( $lh->showBasmala() ): ?>
                        <div style="font-family: 'Nastaliq', serif; font-size: 14px; color: var(--persian-oa-gray-700);"><?php echo esc_html( $lh->getBasmala() ); ?></div>
                        <?php endif; ?>
                    </div>
                    <div style="margin-top: 8px; height: 24px; background: repeating-linear-gradient(90deg, var(--persian-oa-gray-100) 0, var(--persian-oa-gray-100) 60px, transparent 60px, transparent 80px); border-radius: 2px;"></div>
                    <div style="margin-top: 4px; height: 24px; background: repeating-linear-gradient(90deg, var(--persian-oa-gray-100) 0, var(--persian-oa-gray-100) 90px, transparent 90px, transparent 100px); border-radius: 2px;"></div>
                    <?php if ( $lh->showFooter() && $lh->getFooterText() ): ?>
                    <div style="margin-top: 12px; padding-top: 8px; border-top: 1px solid <?php echo esc_attr( $lh->getHeaderColor() ); ?>; font-size: 10px; text-align: center; color: var(--persian-oa-gray-500);">
                        <?php echo esc_html( mb_strimwidth( $lh->getFooterText(), 0, 60, '...' ) ); ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Card Info -->
                <div style="padding: 16px 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--persian-oa-gray-900);">
                            <?php echo esc_html( $lh->getName() ); ?>
                        </h3>
                        <div style="display: flex; gap: 6px;">
                            <?php if ( $lh->isDefault() ): ?>
                            <span class="persian-oa-badge persian-oa-badge-success" style="font-size: 11px;">⭐ پیش‌فرض</span>
                            <?php endif; ?>
                            <span class="persian-oa-badge persian-oa-badge-primary" style="font-size: 11px;">
                                <?php echo esc_html( $apply_to_labels[ $lh->getApplyTo() ] ?? $lh->getApplyTo() ); ?>
                            </span>
                        </div>
                    </div>

                    <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px;">
                        <?php if ( $lh->showLogo() ): ?>
                        <span style="background: var(--persian-oa-gray-100); color: var(--persian-oa-gray-600); padding: 3px 8px; border-radius: 20px; font-size: 11px;">🖼️ لوگو</span>
                        <?php endif; ?>
                        <?php if ( $lh->showBasmala() ): ?>
                        <span style="background: var(--persian-oa-gray-100); color: var(--persian-oa-gray-600); padding: 3px 8px; border-radius: 20px; font-size: 11px;">✍️ بسمله</span>
                        <?php endif; ?>
                        <?php if ( $lh->showFooter() ): ?>
                        <span style="background: var(--persian-oa-gray-100); color: var(--persian-oa-gray-600); padding: 3px 8px; border-radius: 20px; font-size: 11px;">📄 فوتر</span>
                        <?php endif; ?>
                    </div>

                    <div style="display: flex; gap: 8px;">
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=persian-oa-letterheads&action=edit&id=' . $lh->getId() ) ); ?>"
                           class="persian-oa-btn persian-oa-btn-outline" style="flex: 1; justify-content: center;">
                            ✏️ ویرایش
                        </a>
                        <a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=persian_oa_delete_letterhead&id=' . $lh->getId() ), 'persian_oa_delete_letterhead_' . $lh->getId() ) ); ?>"
                           class="persian-oa-btn persian-oa-btn-outline"
                           style="color: var(--persian-oa-danger); border-color: var(--persian-oa-danger);"
                           onclick="return confirm('آیا از حذف این سربرگ مطمئن هستید؟')">
                            🗑️
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
