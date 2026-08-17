<?php
/**
 * Daily Notes View — personal journal with Jalali calendar
 * phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use PersianOfficeAutomation\Common\JalaliDate;
use PersianOfficeAutomation\Common\UIHelper;

$monthNames = [
    1 => 'فروردین', 2 => 'اردیبهشت', 3 => 'خرداد', 4 => 'تیر', 5 => 'مرداد', 6 => 'شهریور',
    7 => 'مهر', 8 => 'آبان', 9 => 'آذر', 10 => 'دی', 11 => 'بهمن', 12 => 'اسفند',
];

$formNote      = $editingNote;
$formActionUrl = admin_url( 'admin-post.php' );
$dayUrlBase    = add_query_arg( [ 'page' => 'persian-oa-daily-notes', 'y' => $year, 'm' => $month ], admin_url( 'admin.php' ) );
?>

<div class="persian-oa-wrap persian-oa-daily-notes-wrap">
<style>
.persian-oa-daily-notes-wrap .persian-oa-daily-notes-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr);
    gap: 24px;
    align-items: start;
}
@media (max-width: 1100px) {
    .persian-oa-daily-notes-wrap .persian-oa-daily-notes-layout { grid-template-columns: 1fr; }
}
.persian-oa-daily-notes-wrap .persian-oa-dn-cal-head {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}
.persian-oa-daily-notes-wrap .persian-oa-dn-cal-head span {
    padding: 10px 4px;
    text-align: center;
    font-weight: 700;
    color: #64748b;
    font-size: 13px;
    border-left: 1px solid #e2e8f0;
}
.persian-oa-daily-notes-wrap .persian-oa-dn-cal-head span:first-child { border-left: none; }
.persian-oa-daily-notes-wrap .persian-oa-dn-cal-head .is-friday { color: #ef4444; background: #fef2f2; }
.persian-oa-daily-notes-wrap .persian-oa-dn-cal-body {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    background: #fff;
}
.persian-oa-daily-notes-wrap .persian-oa-dn-day {
    display: flex;
    flex-direction: column;
    min-height: 76px;
    padding: 8px 6px 28px;
    border-left: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
    text-decoration: none;
    color: inherit;
    box-sizing: border-box;
    position: relative;
    transition: background 0.15s ease;
}
.persian-oa-daily-notes-wrap .persian-oa-dn-day:nth-child(7n+1) { border-left: none; }
.persian-oa-daily-notes-wrap .persian-oa-dn-day:hover { background: #f8fafc; }
.persian-oa-daily-notes-wrap .persian-oa-dn-day.is-empty {
    background: #fafafa;
    pointer-events: none;
    min-height: 76px;
    border-left: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
}
.persian-oa-daily-notes-wrap .persian-oa-dn-day.is-empty:nth-child(7n+1) { border-left: none; }
.persian-oa-daily-notes-wrap .persian-oa-dn-day.is-friday { background: #fef2f2; }
.persian-oa-daily-notes-wrap .persian-oa-dn-day.is-today { background: #eff6ff; }
.persian-oa-daily-notes-wrap .persian-oa-dn-day.is-selected {
    background: #f5f3ff;
    box-shadow: inset 0 0 0 2px #8b5cf6;
}
.persian-oa-daily-notes-wrap .persian-oa-dn-day.has-notes .persian-oa-dn-day-num { color: #7c3aed; }
.persian-oa-daily-notes-wrap .persian-oa-dn-day-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 4px;
    margin-bottom: 4px;
}
.persian-oa-daily-notes-wrap .persian-oa-dn-day-num {
    font-weight: 700;
    font-size: 14px;
    color: #334155;
    line-height: 1.2;
}
.persian-oa-daily-notes-wrap .persian-oa-dn-day.is-friday .persian-oa-dn-day-num { color: #ef4444; }
.persian-oa-daily-notes-wrap .persian-oa-dn-today-badge {
    font-size: 9px;
    background: #3b82f6;
    color: #fff;
    padding: 1px 5px;
    border-radius: 4px;
    white-space: nowrap;
}
.persian-oa-daily-notes-wrap .persian-oa-dn-note-dot {
    position: absolute;
    bottom: 8px;
    left: 50%;
    transform: translateX(-50%);
    min-width: 20px;
    height: 20px;
    padding: 0 4px;
    background: #8b5cf6;
    color: #fff;
    border-radius: 999px;
    font-size: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    line-height: 1;
}
.persian-oa-daily-notes-wrap .persian-oa-daily-notes-empty { text-align: center; padding: 32px; color: var(--persian-oa-gray-500); }
.persian-oa-daily-notes-wrap .persian-oa-daily-notes-list { display: flex; flex-direction: column; gap: 16px; }
.persian-oa-daily-notes-wrap .persian-oa-daily-note-item { border: 1px solid var(--persian-oa-gray-200); border-radius: 12px; padding: 16px; background: #fafafa; }
.persian-oa-daily-notes-wrap .persian-oa-daily-note-item.is-pinned { border-color: #f59e0b; background: #fffbeb; }
.persian-oa-daily-notes-wrap .persian-oa-daily-note-item-header { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; flex-wrap: wrap; }
.persian-oa-daily-notes-wrap .persian-oa-daily-note-mood { font-size: 20px; }
.persian-oa-daily-notes-wrap .persian-oa-daily-note-content { font-size: 14px; line-height: 1.7; color: var(--persian-oa-gray-700); }
.persian-oa-daily-notes-wrap .persian-oa-daily-note-content p { margin: 0 0 8px; }
.persian-oa-daily-notes-wrap .persian-oa-daily-note-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px; }
.persian-oa-daily-notes-wrap .persian-oa-daily-note-tag { font-size: 11px; padding: 2px 8px; background: #ede9fe; color: #6d28d9; border-radius: 999px; }
.persian-oa-daily-notes-wrap .persian-oa-daily-note-actions { display: flex; gap: 8px; margin-top: 12px; flex-wrap: wrap; }
</style>
    <?php if ( $message ) : ?>
        <div class="persian-oa-alert persian-oa-alert-success" style="margin-bottom: 20px;">
            <?php echo esc_html( $message ); ?>
        </div>
    <?php endif; ?>

    <div class="persian-oa-header">
        <div class="persian-oa-header-content">
            <div>
                <h1 class="persian-oa-title">
                    <span class="persian-oa-title-icon"><?php echo wp_kses_post( UIHelper::getTitleIcon( '📓' ) ); ?></span>
                    یادداشت‌های روزانه فردی
                </h1>
                <p class="persian-oa-subtitle">
                    دفترچه خصوصی شما — فقط برای خودتان قابل مشاهده است
                </p>
            </div>
            <div class="persian-oa-header-actions" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                <a href="<?php echo esc_url( $todayLink ); ?>" class="button">امروز</a>
                <div class="button-group">
                    <a href="<?php echo esc_url( $prevLink ); ?>" class="button">
                        <span class="dashicons dashicons-arrow-right-alt2"></span> ماه قبل
                    </a>
                    <span class="button" style="font-weight: bold; min-width: 140px; text-align: center; background: #fff;">
                        <?php echo esc_html( $monthNames[ $month ] . ' ' . JalaliDate::convertNumbers( (string) $year ) ); ?>
                    </span>
                    <a href="<?php echo esc_url( $nextLink ); ?>" class="button">
                        ماه بعد <span class="dashicons dashicons-arrow-left-alt2"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="persian-oa-daily-notes-layout">
        <!-- Calendar -->
        <div class="persian-oa-card persian-oa-daily-notes-calendar">
            <div class="persian-oa-card-header" style="padding: 16px 20px; border-bottom: 1px solid var(--persian-oa-gray-200);">
                <h3 style="margin: 0; font-size: 16px;">📅 تقویم یادداشت‌ها</h3>
                <p style="margin: 4px 0 0; font-size: 12px; color: var(--persian-oa-gray-500);">
                    روزهای دارای یادداشت با نقطه بنفش مشخص شده‌اند
                </p>
            </div>
            <div style="padding: 0; overflow: hidden;">
                <div class="persian-oa-dn-cal-head" aria-hidden="true">
                    <span>شنبه</span>
                    <span>یکشنبه</span>
                    <span>دوشنبه</span>
                    <span>سه‌شنبه</span>
                    <span>چهارشنبه</span>
                    <span>پنج‌شنبه</span>
                    <span class="is-friday">جمعه</span>
                </div>
                <div class="persian-oa-dn-cal-body">
                    <?php
                    for ( $i = 0; $i < $firstDayOfWeek; $i++ ) {
                        echo '<span class="persian-oa-dn-day is-empty" aria-hidden="true"></span>';
                    }
                    for ( $d = 1; $d <= $daysInMonth; $d++ ) :
                        $isToday    = ( $year === $currentYear && $month === $currentMonth && $d === $currentDay );
                        $isSelected = ( $d === $day );
                        $hasNotes   = ! empty( $notesPerDay[ $d ] );
                        $isFriday   = ( ( $firstDayOfWeek + $d - 1 ) % 7 ) === 6;
                        $cellUrl    = add_query_arg( 'd', $d, $dayUrlBase );
                        $cellClass  = 'persian-oa-dn-day';
                        if ( $isToday ) {
                            $cellClass .= ' is-today';
                        }
                        if ( $isSelected ) {
                            $cellClass .= ' is-selected';
                        }
                        if ( $isFriday ) {
                            $cellClass .= ' is-friday';
                        }
                        if ( $hasNotes ) {
                            $cellClass .= ' has-notes';
                        }
                        ?>
                        <a href="<?php echo esc_url( $cellUrl ); ?>" class="<?php echo esc_attr( $cellClass ); ?>"
                           title="<?php echo esc_attr( 'انتخاب ' . JalaliDate::convertNumbers( (string) $d ) . ' ' . $monthNames[ $month ] ); ?>">
                            <span class="persian-oa-dn-day-top">
                                <span class="persian-oa-dn-day-num"><?php echo esc_html( JalaliDate::convertNumbers( $d ) ); ?></span>
                                <?php if ( $isToday ) : ?>
                                    <span class="persian-oa-dn-today-badge">امروز</span>
                                <?php endif; ?>
                            </span>
                            <?php if ( $hasNotes ) : ?>
                                <span class="persian-oa-dn-note-dot" title="<?php echo esc_attr( $notesPerDay[ $d ] . ' یادداشت' ); ?>">
                                    <?php echo esc_html( JalaliDate::convertNumbers( (string) $notesPerDay[ $d ] ) ); ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    <?php endfor; ?>
                </div>
            </div>
        </div>

        <!-- Notes panel -->
        <div class="persian-oa-daily-notes-panel">
            <!-- Selected day notes -->
            <div class="persian-oa-card" style="margin-bottom: 20px;">
                <div class="persian-oa-card-header" style="padding: 16px 20px; border-bottom: 1px solid var(--persian-oa-gray-200); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                    <div>
                        <h3 style="margin: 0; font-size: 16px;">
                            یادداشت‌های
                            <?php echo esc_html( JalaliDate::convertNumbers( $selectedJalali ) ); ?>
                        </h3>
                        <p style="margin: 4px 0 0; font-size: 12px; color: var(--persian-oa-gray-500);">
                            <?php echo esc_html( count( $notesForDay ) ); ?> یادداشت
                        </p>
                    </div>
                    <?php if ( $editingNote ) : ?>
                        <a href="<?php echo esc_url( add_query_arg( 'd', $day, $dayUrlBase ) ); ?>" class="button button-small">انصراف از ویرایش</a>
                    <?php endif; ?>
                </div>
                <div style="padding: 16px 20px;">
                    <?php if ( empty( $notesForDay ) && ! $editingNote ) : ?>
                        <div class="persian-oa-daily-notes-empty">
                            <span style="font-size: 40px;">📝</span>
                            <p>هنوز یادداشتی برای این روز ثبت نشده است.</p>
                        </div>
                    <?php else : ?>
                        <div class="persian-oa-daily-notes-list">
                            <?php foreach ( $notesForDay as $note ) :
                                if ( $editingNote && $editingNote->getId() === $note->getId() ) {
                                    continue;
                                }
                                $editUrl   = add_query_arg( [ 'action' => 'edit', 'id' => $note->getId(), 'd' => $day ], $dayUrlBase );
                                $deleteUrl = wp_nonce_url(
                                    admin_url( 'admin-post.php?action=persian_oa_delete_daily_note&id=' . $note->getId() ),
                                    'persian_oa_delete_daily_note_' . $note->getId()
                                );
                                ?>
                                <div class="persian-oa-daily-note-item <?php echo $note->isPinned() ? 'is-pinned' : ''; ?>">
                                    <div class="persian-oa-daily-note-item-header">
                                        <span class="persian-oa-daily-note-mood"><?php echo esc_html( $note->getMoodEmoji() ); ?></span>
                                        <?php if ( $note->getTitle() ) : ?>
                                            <strong><?php echo esc_html( $note->getTitle() ); ?></strong>
                                        <?php endif; ?>
                                        <?php if ( $note->isPinned() ) : ?>
                                            <span class="persian-oa-badge persian-oa-badge-warning" style="font-size: 11px;">📌 سنجاق</span>
                                        <?php endif; ?>
                                        <span style="margin-right: auto; font-size: 12px; color: var(--persian-oa-gray-500);">
                                            <?php echo esc_html( JalaliDate::format( $note->getUpdatedAt(), 'H:i' ) ); ?>
                                        </span>
                                    </div>
                                    <div class="persian-oa-daily-note-content">
                                        <?php echo wp_kses_post( wpautop( $note->getContent() ) ); ?>
                                    </div>
                                    <?php if ( $note->getTagsArray() ) : ?>
                                        <div class="persian-oa-daily-note-tags">
                                            <?php foreach ( $note->getTagsArray() as $tag ) : ?>
                                                <span class="persian-oa-daily-note-tag"><?php echo esc_html( $tag ); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="persian-oa-daily-note-actions">
                                        <a href="<?php echo esc_url( $editUrl ); ?>" class="button button-small">✏️ ویرایش</a>
                                        <a href="<?php echo esc_url( $deleteUrl ); ?>" class="button button-small"
                                           onclick="return confirm('آیا از حذف این یادداشت مطمئن هستید؟');">🗑️ حذف</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Add / Edit form -->
            <div class="persian-oa-card">
                <div class="persian-oa-card-header" style="padding: 16px 20px; border-bottom: 1px solid var(--persian-oa-gray-200);">
                    <h3 style="margin: 0; font-size: 16px;">
                        <?php echo $formNote ? '✏️ ویرایش یادداشت' : '➕ یادداشت جدید'; ?>
                    </h3>
                </div>
                <form method="post" action="<?php echo esc_url( $formActionUrl ); ?>" style="padding: 20px;">
                    <input type="hidden" name="action" value="persian_oa_save_daily_note">
                    <?php wp_nonce_field( 'persian_oa_save_daily_note', 'persian_oa_daily_note_nonce' ); ?>
                    <?php if ( $formNote ) : ?>
                        <input type="hidden" name="note_id" value="<?php echo esc_attr( $formNote->getId() ); ?>">
                    <?php endif; ?>
                    <input type="hidden" name="note_date" value="<?php echo esc_attr( $formNote ? $formNote->getNoteDate() : $selectedGregorian ); ?>">
                    <input type="hidden" name="note_date_jalali" value="<?php echo esc_attr( $selectedJalali ); ?>">

                    <div class="persian-oa-form-group" style="margin-bottom: 16px;">
                        <label class="persian-oa-label">عنوان (اختیاری)</label>
                        <input type="text" name="note_title" class="persian-oa-input" style="width: 100%;"
                               value="<?php echo $formNote ? esc_attr( $formNote->getTitle() ) : ''; ?>"
                               placeholder="مثلاً: جلسه با تیم، برنامه فردا...">
                    </div>

                    <div class="persian-oa-form-group" style="margin-bottom: 16px;">
                        <label class="persian-oa-label">متن یادداشت <span style="color: #ef4444;">*</span></label>
                        <textarea name="note_content" class="persian-oa-textarea" rows="6" style="width: 100%;" required
                                  placeholder="امروز چه گذشت؟ افکار، برنامه‌ها و نکات مهم خود را بنویسید..."><?php
                            echo $formNote ? esc_textarea( $formNote->getContent() ) : '';
                        ?></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div class="persian-oa-form-group">
                            <label class="persian-oa-label">حالت روحی</label>
                            <select name="note_mood" class="persian-oa-select" style="width: 100%;">
                                <?php foreach ( $moodOptions as $key => $opt ) : ?>
                                    <option value="<?php echo esc_attr( $key ); ?>"
                                        <?php selected( $formNote ? $formNote->getMood() : 'neutral', $key ); ?>>
                                        <?php echo esc_html( $opt['emoji'] . ' ' . $opt['label'] ); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="persian-oa-form-group">
                            <label class="persian-oa-label">برچسب‌ها</label>
                            <input type="text" name="note_tags" class="persian-oa-input" style="width: 100%;"
                                   value="<?php echo $formNote ? esc_attr( $formNote->getTags() ) : ''; ?>"
                                   placeholder="کار, شخصی, ایده (با ویرگول)">
                        </div>
                    </div>

                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px; cursor: pointer;">
                        <input type="checkbox" name="note_is_pinned" value="1"
                            <?php checked( $formNote && $formNote->isPinned() ); ?>>
                        <span>📌 سنجاق کردن این یادداشت</span>
                    </label>

                    <button type="submit" class="persian-oa-btn persian-oa-btn-primary">
                        <?php echo $formNote ? '💾 بروزرسانی یادداشت' : '✅ ذخیره یادداشت'; ?>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Recent / Search -->
    <div class="persian-oa-card" style="margin-top: 24px;">
        <div class="persian-oa-card-header" style="padding: 16px 20px; border-bottom: 1px solid var(--persian-oa-gray-200); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <h3 style="margin: 0; font-size: 16px;">
                <?php echo $search ? '🔍 نتایج جستجو' : '🕐 یادداشت‌های اخیر'; ?>
            </h3>
            <form method="get" action="" style="display: flex; gap: 8px;">
                <input type="hidden" name="page" value="persian-oa-daily-notes">
                <input type="text" name="s" class="persian-oa-input" placeholder="جستجو در یادداشت‌ها..."
                       value="<?php echo esc_attr( $search ); ?>" style="min-width: 220px;">
                <button type="submit" class="button">جستجو</button>
                <?php if ( $search ) : ?>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=persian-oa-daily-notes' ) ); ?>" class="button">پاک کردن</a>
                <?php endif; ?>
            </form>
        </div>
        <div style="padding: 0;">
            <?php if ( empty( $recentNotes ) ) : ?>
                <div style="padding: 40px; text-align: center; color: var(--persian-oa-gray-500);">
                    <?php echo $search ? 'نتیجه‌ای یافت نشد.' : 'هنوز یادداشتی ثبت نکرده‌اید.'; ?>
                </div>
            <?php else : ?>
                <div class="persian-oa-table-wrapper">
                    <table class="persian-oa-table">
                        <thead>
                            <tr>
                                <th>تاریخ</th>
                                <th>عنوان</th>
                                <th>حالت</th>
                                <th>خلاصه</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ( $recentNotes as $rNote ) :
                                $rJalali = JalaliDate::toEnglishNumbers( JalaliDate::toJalali( $rNote->getNoteDate(), 'Y/m/d' ) );
                                list( $rjY, $rjM, $rjD ) = array_map( 'intval', explode( '/', $rJalali ) );
                                $gotoUrl = add_query_arg( [ 'y' => $rjY, 'm' => $rjM, 'd' => $rjD ], admin_url( 'admin.php?page=persian-oa-daily-notes' ) );
                                $editUrl = add_query_arg( [ 'action' => 'edit', 'id' => $rNote->getId(), 'y' => $rjY, 'm' => $rjM, 'd' => $rjD ], admin_url( 'admin.php?page=persian-oa-daily-notes' ) );
                                $excerpt = wp_trim_words( wp_strip_all_tags( $rNote->getContent() ), 12, '...' );
                                ?>
                                <tr>
                                    <td>
                                        <a href="<?php echo esc_url( $gotoUrl ); ?>" style="font-weight: 600; color: var(--persian-oa-primary);">
                                            <?php echo esc_html( JalaliDate::convertNumbers( $rJalali ) ); ?>
                                        </a>
                                    </td>
                                    <td><?php echo esc_html( $rNote->getTitle() ?: '—' ); ?></td>
                                    <td><?php echo esc_html( $rNote->getMoodEmoji() . ' ' . $rNote->getMoodLabel() ); ?></td>
                                    <td style="color: var(--persian-oa-gray-600); font-size: 13px;"><?php echo esc_html( $excerpt ); ?></td>
                                    <td>
                                        <a href="<?php echo esc_url( $gotoUrl ); ?>" class="button button-small">مشاهده</a>
                                        <a href="<?php echo esc_url( $editUrl ); ?>" class="button button-small">ویرایش</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
