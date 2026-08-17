<?php
/**
 * Letterhead Templates - Create / Edit Form
 * phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 *
 * @package OfficeAutomation
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
use PersianOfficeAutomation\Common\UIHelper;

$is_edit   = isset( $letterhead ) && $letterhead;
$page_title = $is_edit ? 'ویرایش سربرگ' : 'سربرگ جدید';

$v_name       = $is_edit ? $letterhead->getName() : '';
$v_org_name   = $is_edit ? $letterhead->getOrgName() : get_bloginfo( 'name' );
$v_org_sub    = $is_edit ? $letterhead->getOrgSubtitle() : get_bloginfo( 'description' );
$v_basmala    = $is_edit ? $letterhead->getBasmala() : 'بسمه تعالی';
$v_footer     = $is_edit ? $letterhead->getFooterText() : get_bloginfo( 'description' );
$v_color      = $is_edit ? $letterhead->getHeaderColor() : '#000000';
$v_default    = $is_edit ? $letterhead->isDefault() : false;
$v_show_logo  = $is_edit ? $letterhead->showLogo() : true;
$v_show_bas   = $is_edit ? $letterhead->showBasmala() : true;
$v_show_foot  = $is_edit ? $letterhead->showFooter() : true;
$v_apply_to   = $is_edit ? $letterhead->getApplyTo() : 'all';
$v_logo_id    = $is_edit ? $letterhead->getLogoAttachmentId() : 0;
$v_logo_url   = $is_edit ? $letterhead->getLogoUrl() : '';
$v_lh_id      = $is_edit ? $letterhead->getId() : 0;
?>
<div class="persian-oa-wrap">
    <div class="persian-oa-header">
        <div class="persian-oa-header-content">
            <div>
                <h1 class="persian-oa-title">
                    <span class="persian-oa-title-icon"><?php echo wp_kses_post( UIHelper::getTitleIcon( '🖋️' ) ); ?></span>
                    <?php echo esc_html( $page_title ); ?>
                </h1>
                <p class="persian-oa-subtitle">
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=persian-oa-letterheads' ) ); ?>" style="color: var(--persian-oa-primary);">سربرگ‌ها</a>
                    / <?php echo esc_html( $page_title ); ?>
                </p>
            </div>
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=persian-oa-letterheads' ) ); ?>"
               class="persian-oa-btn persian-oa-btn-outline">← بازگشت</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 24px; margin-top: 24px; align-items: start;">

        <!-- Form -->
        <div class="persian-oa-card">
            <div style="padding: 32px;">
                <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" id="persian-oa-lh-form">
                    <input type="hidden" name="action" value="persian_oa_save_letterhead">
                    <input type="hidden" name="letterhead_id" value="<?php echo esc_attr( (string) $v_lh_id ); ?>">
                    <input type="hidden" name="lh_logo_attachment_id" id="lh_logo_attachment_id" value="<?php echo esc_attr( (string) $v_logo_id ); ?>">
                    <input type="hidden" name="lh_logo_remove" id="lh_logo_remove" value="0">
                    <?php wp_nonce_field( 'persian_oa_save_letterhead', 'persian_oa_letterhead_nonce' ); ?>

                    <div style="display: grid; gap: 24px;">

                        <!-- Name -->
                        <div>
                            <label class="persian-oa-label" for="lh_name">نام قالب سربرگ <span style="color:red">*</span></label>
                            <input type="text" id="lh_name" name="lh_name" class="persian-oa-input"
                                   value="<?php echo esc_attr( $v_name ); ?>"
                                   placeholder="مثال: سربرگ رسمی سازمان" required>
                        </div>

                        <!-- Org Name / Subtitle -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div>
                                <label class="persian-oa-label" for="lh_org_name">نام سازمان</label>
                                <input type="text" id="lh_org_name" name="lh_org_name" class="persian-oa-input"
                                       value="<?php echo esc_attr( $v_org_name ); ?>"
                                       oninput="updatePreview()">
                                <p class="persian-oa-hint">در صورت خالی بودن از عنوان سایت استفاده می‌شود.</p>
                            </div>
                            <div>
                                <label class="persian-oa-label" for="lh_org_subtitle">زیرعنوان سازمان</label>
                                <input type="text" id="lh_org_subtitle" name="lh_org_subtitle" class="persian-oa-input"
                                       value="<?php echo esc_attr( $v_org_sub ); ?>"
                                       placeholder="مثال: اداره کل ..."
                                       oninput="updatePreview()">
                            </div>
                        </div>

                        <!-- Basmala -->
                        <div>
                            <label class="persian-oa-label" for="lh_basmala">متن بسمله</label>
                            <input type="text" id="lh_basmala" name="lh_basmala" class="persian-oa-input"
                                   value="<?php echo esc_attr( $v_basmala ); ?>"
                                   oninput="updatePreview()">
                        </div>

                        <!-- Footer Text -->
                        <div>
                            <label class="persian-oa-label" for="lh_footer_text">متن فوتر سربرگ</label>
                            <textarea id="lh_footer_text" name="lh_footer_text" class="persian-oa-input" rows="2"
                                      placeholder="آدرس، تلفن، وب‌سایت..."
                                      oninput="updatePreview()"><?php echo esc_textarea( $v_footer ); ?></textarea>
                        </div>

                        <!-- Color -->
                        <div>
                            <label class="persian-oa-label" for="lh_header_color">رنگ خط جداکننده</label>
                            <div style="display: flex; gap: 12px; align-items: center;">
                                <input type="color" id="lh_header_color" name="lh_header_color"
                                       value="<?php echo esc_attr( $v_color ); ?>"
                                       style="width: 60px; height: 40px; border: none; cursor: pointer; border-radius: 6px;"
                                       oninput="updatePreview()">
                                <span style="font-size: 14px; color: var(--persian-oa-gray-500);">رنگ خط زیر هدر و بالای فوتر سربرگ</span>
                            </div>
                        </div>

                        <!-- Logo Upload -->
                        <div>
                            <label class="persian-oa-label">لوگو سربرگ</label>
                            <div style="display: flex; gap: 16px; align-items: flex-start;">
                                <div id="lh_logo_preview_wrap">
                                    <?php if ( $v_logo_url ): ?>
                                    <div style="position: relative; display: inline-block;">
                                        <img id="lh_logo_preview_img" src="<?php echo esc_url( $v_logo_url ); ?>"
                                             alt="لوگو" style="width: 64px; height: 64px; object-fit: contain; border: 2px solid var(--persian-oa-gray-200); border-radius: 8px; padding: 4px; background: #fff;">
                                        <button type="button" onclick="removeLhLogo()"
                                                style="position: absolute; top: -8px; right: -8px; background: var(--persian-oa-danger); color: white; border: none; border-radius: 50%; width: 22px; height: 22px; cursor: pointer; font-size: 13px; line-height: 1;">×</button>
                                    </div>
                                    <?php else: ?>
                                    <div id="lh_logo_placeholder" style="width: 64px; height: 64px; background: var(--persian-oa-gray-100); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 28px;">🏛️</div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <input type="file" name="lh_logo" id="lh_logo" accept="image/*"
                                           style="display:none;" onchange="handleLhLogoPreview(this)">
                                    <label for="lh_logo" class="persian-oa-btn persian-oa-btn-outline" style="cursor:pointer; display:inline-block;">
                                        📷 انتخاب لوگو
                                    </label>
                                    <p class="persian-oa-hint">JPG, PNG, SVG — حداکثر 2 مگابایت</p>
                                </div>
                            </div>
                        </div>

                        <!-- Checkboxes -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <input type="checkbox" name="lh_show_logo" id="lh_show_logo" value="1"
                                       <?php checked( $v_show_logo ); ?>
                                       style="width: 18px; height: 18px;" onchange="updatePreview()">
                                <span style="font-size: 14px; color: var(--persian-oa-gray-700);">نمایش لوگو</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <input type="checkbox" name="lh_show_basmala" id="lh_show_basmala" value="1"
                                       <?php checked( $v_show_bas ); ?>
                                       style="width: 18px; height: 18px;" onchange="updatePreview()">
                                <span style="font-size: 14px; color: var(--persian-oa-gray-700);">نمایش بسمله</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <input type="checkbox" name="lh_show_footer" id="lh_show_footer" value="1"
                                       <?php checked( $v_show_foot ); ?>
                                       style="width: 18px; height: 18px;" onchange="updatePreview()">
                                <span style="font-size: 14px; color: var(--persian-oa-gray-700);">نمایش فوتر</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <input type="checkbox" name="lh_is_default" id="lh_is_default" value="1"
                                       <?php checked( $v_default ); ?>
                                       style="width: 18px; height: 18px;">
                                <span style="font-size: 14px; color: var(--persian-oa-gray-700);">⭐ سربرگ پیش‌فرض</span>
                            </label>
                        </div>

                        <!-- Apply To -->
                        <div>
                            <label class="persian-oa-label" for="lh_apply_to">اعمال روی</label>
                            <select id="lh_apply_to" name="lh_apply_to" class="persian-oa-select">
                                <option value="all"      <?php selected( $v_apply_to, 'all' ); ?>>همه نامه‌ها</option>
                                <option value="incoming" <?php selected( $v_apply_to, 'incoming' ); ?>>نامه‌های وارده</option>
                                <option value="outgoing" <?php selected( $v_apply_to, 'outgoing' ); ?>>نامه‌های صادره</option>
                                <option value="internal" <?php selected( $v_apply_to, 'internal' ); ?>>مکاتبات داخلی</option>
                            </select>
                        </div>

                        <button type="submit" class="persian-oa-btn persian-oa-btn-primary persian-oa-btn-lg">
                            💾 <?php echo $is_edit ? 'بروزرسانی سربرگ' : 'ذخیره سربرگ'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Live Preview -->
        <div style="position: sticky; top: 80px;">
            <div class="persian-oa-card">
                <div style="padding: 20px; border-bottom: 1px solid var(--persian-oa-gray-200);">
                    <h3 style="margin: 0; font-size: 16px; font-weight: 700;">👁️ پیش‌نمایش زنده</h3>
                </div>
                <div style="padding: 24px;">
                    <div id="lh_live_preview" style="background: white; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; font-size: 13px; min-height: 200px;">
                        <!-- Preview header -->
                        <div id="prev_header" style="display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 10px; border-bottom: 2px solid <?php echo esc_attr( $v_color ); ?>;" id="prev_header_wrap">
                            <div id="prev_right" style="display: flex; flex-direction: column; align-items: center; gap: 4px; width: 100px;">
                                <div id="prev_logo_wrap" style="<?php echo $v_show_logo && $v_logo_url ? '' : 'display:none;'; ?>">
                                    <img id="prev_logo" src="<?php echo esc_url( $v_logo_url ); ?>" alt="" style="max-width: 36px; max-height: 36px; object-fit: contain;">
                                </div>
                                <div id="prev_org_name" style="font-weight: 700; font-size: 11px; text-align: center;"><?php echo esc_html( $v_org_name ?: get_bloginfo( 'name' ) ); ?></div>
                                <div id="prev_org_sub" style="font-size: 10px; color: #888; text-align: center;"><?php echo esc_html( $v_org_sub ); ?></div>
                            </div>
                            <div id="prev_basmala" style="font-family: 'Nastaliq', serif; font-size: 16px; <?php echo $v_show_bas ? '' : 'display:none;'; ?>"><?php echo esc_html( $v_basmala ); ?></div>
                            <div style="width: 80px; font-size: 10px; color: #555; line-height: 1.8;">
                                <div>شماره: ۱۴۰۳/۱/۱</div>
                                <div>تاریخ: ۱۴۰۳/۰۱/۰۱</div>
                                <div>پیوست: ندارد</div>
                            </div>
                        </div>
                        <!-- Preview body lines -->
                        <div style="margin: 12px 0; height: 10px; background: #f0f0f0; border-radius: 3px;"></div>
                        <div style="height: 10px; background: #f0f0f0; border-radius: 3px; width: 80%;"></div>
                        <div style="height: 10px; background: #f0f0f0; border-radius: 3px; margin-top: 6px; width: 90%;"></div>
                        <!-- Preview footer -->
                        <div id="prev_footer_wrap" style="margin-top: 16px; padding-top: 8px; border-top: 2px solid <?php echo esc_attr( $v_color ); ?>; text-align: center; font-size: 10px; color: #666; <?php echo $v_show_foot ? '' : 'display:none;'; ?>">
                            <span id="prev_footer_text"><?php echo esc_html( mb_strimwidth( $v_footer, 0, 70, '...' ) ); ?></span>
                        </div>
                    </div>

                    <p style="font-size: 12px; color: var(--persian-oa-gray-400); margin-top: 12px; text-align: center;">پیش‌نمایش تقریبی — ظاهر نهایی ممکن است تفاوت داشته باشد</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
wp_add_inline_style( 'persian-oa-admin', '
.persian-oa-hint { font-size: 12px; color: var(--persian-oa-gray-400); margin-top: 4px; }
' );

wp_add_inline_script( 'persian-oa-admin', "
function updatePreview() {
    var orgName   = document.getElementById('lh_org_name').value || '" . esc_js( get_bloginfo( 'name' ) ) . "';
    var orgSub    = document.getElementById('lh_org_subtitle').value;
    var basmala   = document.getElementById('lh_basmala').value;
    var footer    = document.getElementById('lh_footer_text').value;
    var color     = document.getElementById('lh_header_color').value;
    var showLogo  = document.getElementById('lh_show_logo').checked;
    var showBas   = document.getElementById('lh_show_basmala').checked;
    var showFoot  = document.getElementById('lh_show_footer').checked;

    document.getElementById('prev_org_name').textContent = orgName;
    document.getElementById('prev_org_sub').textContent  = orgSub;
    document.getElementById('prev_basmala').textContent  = basmala;
    document.getElementById('prev_footer_text').textContent = footer.substring(0, 70) + (footer.length > 70 ? '...' : '');

    document.getElementById('prev_basmala').style.display     = showBas  ? '' : 'none';
    document.getElementById('prev_footer_wrap').style.display = showFoot ? '' : 'none';
    if (!showLogo) {
        document.getElementById('prev_logo_wrap').style.display = 'none';
    }

    document.getElementById('prev_header').style.borderBottomColor = color;
    document.getElementById('prev_footer_wrap').style.borderTopColor = color;
}

function handleLhLogoPreview(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var wrap = document.getElementById('lh_logo_preview_wrap');
            wrap.innerHTML = '<div style=\"position:relative;display:inline-block;\">' +
                '<img id=\"lh_logo_preview_img\" src=\"' + e.target.result + '\" alt=\"لوگو\" style=\"width:64px;height:64px;object-fit:contain;border:2px solid #ddd;border-radius:8px;padding:4px;background:#fff;\">' +
                '<button type=\"button\" onclick=\"removeLhLogo()\" style=\"position:absolute;top:-8px;right:-8px;background:#dc2626;color:white;border:none;border-radius:50%;width:22px;height:22px;cursor:pointer;font-size:13px;line-height:1;\">×</button>' +
                '</div>';
            document.getElementById('prev_logo').src = e.target.result;
            document.getElementById('prev_logo_wrap').style.display = '';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function removeLhLogo() {
    document.getElementById('lh_logo_remove').value = '1';
    document.getElementById('lh_logo_attachment_id').value = '0';
    document.getElementById('lh_logo_preview_wrap').innerHTML = '<div id=\"lh_logo_placeholder\" style=\"width:64px;height:64px;background:#f3f4f6;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:28px;\">🏛️</div>';
    document.getElementById('prev_logo_wrap').style.display = 'none';
}
" );
?>
