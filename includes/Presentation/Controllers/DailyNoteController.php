<?php
/**
 * Daily Note Controller
 *
 * @package OfficeAutomation
 */

namespace PersianOfficeAutomation\Presentation\Controllers;

use PersianOfficeAutomation\Common\JalaliDate;
use PersianOfficeAutomation\Domain\Entity\DailyNote;
use PersianOfficeAutomation\Infrastructure\Repository\DailyNoteRepository;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DailyNoteController {

    private $repo;

    public function __construct() {
        $this->repo = new DailyNoteRepository();
    }

    public function render() {
        if ( ! current_user_can( 'read' ) ) {
            wp_die( 'شما مجوز دسترسی به این بخش را ندارید.' );
        }

        $userId = get_current_user_id();

        $nowJalali = JalaliDate::toEnglishNumbers( JalaliDate::now( 'Y/m/d' ) );
        list( $currentYear, $currentMonth, $currentDay ) = array_map( 'intval', explode( '/', $nowJalali ) );

        // phpcs:disable WordPress.Security.NonceVerification.Recommended
        $year   = isset( $_GET['y'] ) ? absint( wp_unslash( $_GET['y'] ) ) : $currentYear;
        $month  = isset( $_GET['m'] ) ? absint( wp_unslash( $_GET['m'] ) ) : $currentMonth;
        $day    = isset( $_GET['d'] ) ? absint( wp_unslash( $_GET['d'] ) ) : $currentDay;
        $action = isset( $_GET['action'] ) ? sanitize_text_field( wp_unslash( $_GET['action'] ) ) : '';
        $id     = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
        $search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
        // phpcs:enable WordPress.Security.NonceVerification.Recommended

        if ( $month < 1 ) {
            $month = 1;
        }
        if ( $month > 12 ) {
            $month = 12;
        }
        if ( $year < 1300 ) {
            $year = 1300;
        }
        if ( $year > 1500 ) {
            $year = 1500;
        }

        $daysInMonth = JalaliDate::getDaysInJalaliMonth( $year, $month );
        if ( $day < 1 ) {
            $day = 1;
        }
        if ( $day > $daysInMonth ) {
            $day = $daysInMonth;
        }

        $firstDayOfWeek = JalaliDate::getFirstDayOfWeek( $year, $month );

        $selectedJalali    = sprintf( '%d/%02d/%02d', $year, $month, $day );
        $selectedGregorian = JalaliDate::jalaliToGregorianString( $selectedJalali );

        $startDateJalali = sprintf( '%d/%02d/01', $year, $month );
        $endDateJalali   = sprintf( '%d/%02d/%02d', $year, $month, $daysInMonth );
        $dbStart         = JalaliDate::jalaliToGregorianString( $startDateJalali );
        $dbEnd           = JalaliDate::jalaliToGregorianString( $endDateJalali );

        $monthNotes   = $this->repo->findBetween( $userId, $dbStart, $dbEnd );
        $notesPerDay  = [];
        foreach ( $monthNotes as $note ) {
            $jDate = JalaliDate::toEnglishNumbers( JalaliDate::toJalali( $note->getNoteDate(), 'Y/m/d' ) );
            list( $jy, $jm, $jd ) = array_map( 'intval', explode( '/', $jDate ) );
            if ( $jm === $month && $jy === $year ) {
                if ( ! isset( $notesPerDay[ $jd ] ) ) {
                    $notesPerDay[ $jd ] = 0;
                }
                $notesPerDay[ $jd ]++;
            }
        }

        $notesForDay = $this->repo->findByUserAndDate( $userId, $selectedGregorian );
        $editingNote = ( $action === 'edit' && $id ) ? $this->repo->findByIdForUser( $id, $userId ) : null;
        $recentNotes = $search !== '' ? $this->repo->search( $userId, $search ) : $this->repo->findRecent( $userId, 20 );

        $nextMonth = $month + 1;
        $nextYear  = $year;
        if ( $nextMonth > 12 ) {
            $nextMonth = 1;
            $nextYear++;
        }
        $prevMonth = $month - 1;
        $prevYear  = $year;
        if ( $prevMonth < 1 ) {
            $prevMonth = 12;
            $prevYear--;
        }

        $baseUrl   = admin_url( 'admin.php?page=persian-oa-daily-notes' );
        $nextLink  = add_query_arg( [ 'y' => $nextYear, 'm' => $nextMonth, 'd' => 1 ], $baseUrl );
        $prevLink  = add_query_arg( [ 'y' => $prevYear, 'm' => $prevMonth, 'd' => 1 ], $baseUrl );
        $todayLink = $baseUrl;

        $message = '';
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if ( isset( $_GET['msg'] ) ) {
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            $msg_key = sanitize_text_field( wp_unslash( $_GET['msg'] ) );
            $messages = [
                'saved'   => '✅ یادداشت با موفقیت ذخیره شد.',
                'updated' => '✅ یادداشت بروزرسانی شد.',
                'deleted' => '🗑️ یادداشت حذف شد.',
            ];
            $message = $messages[ $msg_key ] ?? '';
        }

        $moodOptions = DailyNote::moodOptions();

        require PERSIAN_OA_PLUGIN_DIR . 'includes/Presentation/Views/daily-notes.php';
    }

    public function handleSave() {
        if ( ! current_user_can( 'read' ) ) {
            wp_die( 'شما مجوز دسترسی به این بخش را ندارید.' );
        }

        check_admin_referer( 'persian_oa_save_daily_note', 'persian_oa_daily_note_nonce' );

        $userId = get_current_user_id();

        // phpcs:disable WordPress.Security.NonceVerification.Missing
        $id       = isset( $_POST['note_id'] ) ? absint( $_POST['note_id'] ) : 0;
        $title    = isset( $_POST['note_title'] ) ? sanitize_text_field( wp_unslash( $_POST['note_title'] ) ) : '';
        $content  = isset( $_POST['note_content'] ) ? wp_kses_post( wp_unslash( $_POST['note_content'] ) ) : '';
        $mood     = isset( $_POST['note_mood'] ) ? sanitize_text_field( wp_unslash( $_POST['note_mood'] ) ) : 'neutral';
        $tags     = isset( $_POST['note_tags'] ) ? sanitize_text_field( wp_unslash( $_POST['note_tags'] ) ) : '';
        $isPinned = ! empty( $_POST['note_is_pinned'] ) ? 1 : 0;
        $jalali   = isset( $_POST['note_date_jalali'] ) ? sanitize_text_field( wp_unslash( $_POST['note_date_jalali'] ) ) : '';
        $gregorian = isset( $_POST['note_date'] ) ? sanitize_text_field( wp_unslash( $_POST['note_date'] ) ) : '';
        // phpcs:enable WordPress.Security.NonceVerification.Missing

        if ( empty( $gregorian ) && ! empty( $jalali ) ) {
            $gregorian = JalaliDate::jalaliToGregorianString( $jalali );
        }
        if ( empty( $gregorian ) ) {
            $gregorian = gmdate( 'Y-m-d' );
        }

        if ( trim( wp_strip_all_tags( $content ) ) === '' ) {
            wp_die( 'متن یادداشت نمی‌تواند خالی باشد.' );
        }

        $validMoods = array_keys( DailyNote::moodOptions() );
        if ( ! in_array( $mood, $validMoods, true ) ) {
            $mood = 'neutral';
        }

        $data = [
            'user_id'   => $userId,
            'note_date' => $gregorian,
            'title'     => $title,
            'content'   => $content,
            'mood'      => $mood,
            'color'     => '#8b5cf6',
            'is_pinned' => $isPinned,
            'tags'      => $tags,
        ];

        if ( $id ) {
            $existing = $this->repo->findByIdForUser( $id, $userId );
            if ( ! $existing ) {
                wp_die( 'یادداشت یافت نشد.' );
            }
            $data['id'] = $id;
            $note       = new DailyNote( $data );
            $this->repo->update( $note );
            $msg = 'updated';
        } else {
            $note = new DailyNote( $data );
            $this->repo->save( $note );
            $msg = 'saved';
        }

        $redirectJalali = JalaliDate::toEnglishNumbers( JalaliDate::toJalali( $gregorian, 'Y/m/d' ) );
        list( $ry, $rm, $rd ) = array_map( 'intval', explode( '/', $redirectJalali ) );

        wp_safe_redirect(
            add_query_arg(
                [
                    'page' => 'persian-oa-daily-notes',
                    'y'    => $ry,
                    'm'    => $rm,
                    'd'    => $rd,
                    'msg'  => $msg,
                ],
                admin_url( 'admin.php' )
            )
        );
        exit;
    }

    public function handleDelete() {
        if ( ! current_user_can( 'read' ) ) {
            wp_die( 'شما مجوز دسترسی به این بخش را ندارید.' );
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $id    = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';

        if ( ! wp_verify_nonce( $nonce, 'persian_oa_delete_daily_note_' . $id ) ) {
            wp_die( 'درخواست نامعتبر.' );
        }

        $userId = get_current_user_id();
        $note   = $this->repo->findByIdForUser( $id, $userId );

        if ( $note ) {
            $this->repo->delete( $id, $userId );
            $redirectJalali = JalaliDate::toEnglishNumbers( JalaliDate::toJalali( $note->getNoteDate(), 'Y/m/d' ) );
            list( $ry, $rm, $rd ) = array_map( 'intval', explode( '/', $redirectJalali ) );
        } else {
            $nowJalali = JalaliDate::toEnglishNumbers( JalaliDate::now( 'Y/m/d' ) );
            list( $ry, $rm, $rd ) = array_map( 'intval', explode( '/', $nowJalali ) );
        }

        wp_safe_redirect(
            add_query_arg(
                [
                    'page' => 'persian-oa-daily-notes',
                    'y'    => $ry,
                    'm'    => $rm,
                    'd'    => $rd,
                    'msg'  => 'deleted',
                ],
                admin_url( 'admin.php' )
            )
        );
        exit;
    }
}
