<?php
/**
 * Letterhead Header Partial
 *
 * Variables expected:
 *   $lh_letter          - Correspondence entity (has getNumber(), getLetterDate() etc.)
 *   $lh_attachments     - array of attachments
 *   $lh_letter_date     - formatted date string (Jalali)
 *   $lh_letter_type     - 'incoming' | 'outgoing' | 'internal'
 *   $lh_paper_id        - HTML id of the paper element
 *   $lh_toggle_btn_id   - HTML id of the toggle button
 *
 * phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 *
 * @package OfficeAutomation
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

use PersianOfficeAutomation\Infrastructure\Repository\LetterheadRepository;
use PersianOfficeAutomation\Common\JalaliDate;

$_lh_repo    = new LetterheadRepository();
$_lh_list    = $_lh_repo->findByApplyTo( $lh_letter_type );
$_default_lh = null;

foreach ( $_lh_list as $_l ) {
    if ( $_l->isDefault() ) {
        $_default_lh = $_l;
        break;
    }
}
if ( ! $_default_lh && ! empty( $_lh_list ) ) {
    $_default_lh = $_lh_list[0];
}

$_logo_url   = '';
$_org_name   = get_bloginfo( 'name' );
$_org_sub    = '';
$_basmala    = 'بسمه تعالی';
$_footer_txt = get_bloginfo( 'description' );
$_hdr_color  = '#000000';
$_show_logo  = true;
$_show_bas   = true;
$_show_foot  = true;
$_lh_id      = 0;

if ( $_default_lh ) {
    $_logo_url   = $_default_lh->getLogoUrl();
    $_org_name   = $_default_lh->getOrgName() ?: get_bloginfo( 'name' );
    $_org_sub    = $_default_lh->getOrgSubtitle();
    $_basmala    = $_default_lh->getBasmala();
    $_footer_txt = $_default_lh->getFooterText() ?: get_bloginfo( 'description' );
    $_hdr_color  = $_default_lh->getHeaderColor();
    $_show_logo  = $_default_lh->showLogo();
    $_show_bas   = $_default_lh->showBasmala();
    $_show_foot  = $_default_lh->showFooter();
    $_lh_id      = $_default_lh->getId();
}

$_letter_number = $lh_letter ? JalaliDate::convertNumbers( $lh_letter->getNumber() ) : '';
$_letter_date   = $lh_letter_date ?? '';
$_has_attach    = ! empty( $lh_attachments );
?>

<!-- ===== Letterhead Header (hidden by default) ===== -->
<div class="persian-oa-letterhead-header" id="<?php echo esc_attr( isset( $lh_paper_id ) ? $lh_paper_id . '-lh-header' : 'persian-oa-lh-header' ); ?>" style="display: none;">
    <div class="persian-oa-lh-right">
        <?php if ( $_show_logo && $_logo_url ): ?>
            <img src="<?php echo esc_url( $_logo_url ); ?>" alt="لوگو" class="persian-oa-lh-logo">
        <?php endif; ?>
        <div class="persian-oa-lh-org-name"><?php echo esc_html( $_org_name ); ?></div>
        <?php if ( $_org_sub ): ?>
            <div class="persian-oa-lh-org-subtitle"><?php echo esc_html( $_org_sub ); ?></div>
        <?php endif; ?>
    </div>
    <?php if ( $_show_bas ): ?>
    <div class="persian-oa-lh-center">
        <div class="persian-oa-lh-basmala"><?php echo esc_html( $_basmala ); ?></div>
    </div>
    <?php endif; ?>
    <div class="persian-oa-lh-left">
        <div class="persian-oa-lh-meta-row">
            <span>شماره:</span>
            <span><?php echo esc_html( $_letter_number ); ?></span>
        </div>
        <div class="persian-oa-lh-meta-row">
            <span>تاریخ:</span>
            <span><?php echo esc_html( $_letter_date ); ?></span>
        </div>
        <div class="persian-oa-lh-meta-row">
            <span>پیوست:</span>
            <span><?php echo esc_html( $_has_attach ? 'دارد' : 'ندارد' ); ?></span>
        </div>
    </div>
    <!-- Divider line -->
    <div class="persian-oa-lh-divider" style="border-color: <?php echo esc_attr( $_hdr_color ); ?>;"></div>

    <?php if ( count( $_lh_list ) > 1 ): ?>
    <div class="persian-oa-lh-selector">
        <select onchange="switchLetterhead(this.value, '<?php echo esc_js( $lh_paper_id ?? 'persian-oa-paper-content' ); ?>')" style="font-size: 12px; padding: 4px 8px; border: 1px solid #ccc; border-radius: 4px;">
            <?php foreach ( $_lh_list as $_l ): ?>
            <option value="<?php echo esc_attr( (string) $_l->getId() ); ?>" <?php selected( $_l->getId(), $_lh_id ); ?>>
                <?php echo esc_html( $_l->getName() ); ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php endif; ?>
</div>

<!-- ===== Letterhead Footer (hidden by default) ===== -->
<?php if ( $_show_foot ): ?>
<div class="persian-oa-letterhead-footer" id="<?php echo esc_attr( isset( $lh_paper_id ) ? $lh_paper_id . '-lh-footer' : 'persian-oa-lh-footer' ); ?>" style="display: none; border-color: <?php echo esc_attr( $_hdr_color ); ?>;">
    <div class="persian-oa-lh-footer-content">
        <?php echo esc_html( $_footer_txt ); ?>
    </div>
</div>
<?php endif; ?>

<?php
// Pass letterhead data to JS for dynamic switching
$_lh_data = [];
foreach ( $_lh_list as $_l ) {
    $_lh_data[ $_l->getId() ] = [
        'logo_url'    => $_l->getLogoUrl(),
        'org_name'    => $_l->getOrgName() ?: get_bloginfo( 'name' ),
        'org_sub'     => $_l->getOrgSubtitle(),
        'basmala'     => $_l->getBasmala(),
        'footer_text' => $_l->getFooterText() ?: get_bloginfo( 'description' ),
        'color'       => $_l->getHeaderColor(),
        'show_logo'   => $_l->showLogo(),
        'show_basmala'=> $_l->showBasmala(),
        'show_footer' => $_l->showFooter(),
    ];
}
?>
<script>
var persianOaLetterheads = <?php echo wp_json_encode( $_lh_data ); ?>;
</script>
