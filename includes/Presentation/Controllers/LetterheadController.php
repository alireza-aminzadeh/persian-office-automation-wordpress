<?php
/**
 * Letterhead Controller
 *
 * @package OfficeAutomation
 */

namespace PersianOfficeAutomation\Presentation\Controllers;

use PersianOfficeAutomation\Domain\Entity\Letterhead;
use PersianOfficeAutomation\Infrastructure\Repository\LetterheadRepository;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class LetterheadController {

    private $repo;

    public function __construct() {
        $this->repo = new LetterheadRepository();
    }

    public function render() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'شما مجوز دسترسی به این بخش را ندارید.' );
        }

        // phpcs:disable WordPress.Security.NonceVerification.Recommended
        $action = isset( $_GET['action'] ) ? sanitize_text_field( wp_unslash( $_GET['action'] ) ) : 'list';
        $id     = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
        // phpcs:enable WordPress.Security.NonceVerification.Recommended

        $message = '';
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if ( isset( $_GET['msg'] ) ) {
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            $msg_key = sanitize_text_field( wp_unslash( $_GET['msg'] ) );
            $messages = [
                'saved'   => '✅ سربرگ با موفقیت ذخیره شد.',
                'updated' => '✅ سربرگ با موفقیت بروز شد.',
                'deleted' => '🗑️ سربرگ حذف شد.',
            ];
            $message = $messages[ $msg_key ] ?? '';
        }

        if ( $action === 'new' || ( $action === 'edit' && $id ) ) {
            $letterhead = ( $action === 'edit' && $id ) ? $this->repo->findById( $id ) : null;
            $letterheads_for_preview = $this->repo->findAll();
            require PERSIAN_OA_PLUGIN_DIR . 'includes/Presentation/Views/letterhead-form.php';
        } else {
            $letterheads = $this->repo->findAll();
            require PERSIAN_OA_PLUGIN_DIR . 'includes/Presentation/Views/letterhead-list.php';
        }
    }

    public function handleSave() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'دسترسی غیرمجاز.' );
        }

        check_admin_referer( 'persian_oa_save_letterhead', 'persian_oa_letterhead_nonce' );

        // phpcs:disable WordPress.Security.NonceVerification.Missing -- checked above via check_admin_referer
        $id         = isset( $_POST['letterhead_id'] ) ? absint( $_POST['letterhead_id'] ) : 0;
        $name       = isset( $_POST['lh_name'] ) ? sanitize_text_field( wp_unslash( $_POST['lh_name'] ) ) : '';
        $org_name   = isset( $_POST['lh_org_name'] ) ? sanitize_text_field( wp_unslash( $_POST['lh_org_name'] ) ) : '';
        $org_sub    = isset( $_POST['lh_org_subtitle'] ) ? sanitize_text_field( wp_unslash( $_POST['lh_org_subtitle'] ) ) : '';
        $basmala    = isset( $_POST['lh_basmala'] ) ? sanitize_text_field( wp_unslash( $_POST['lh_basmala'] ) ) : 'بسمه تعالی';
        $footer     = isset( $_POST['lh_footer_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['lh_footer_text'] ) ) : '';
        $color      = isset( $_POST['lh_header_color'] ) ? sanitize_hex_color( wp_unslash( $_POST['lh_header_color'] ) ) : '#000000';
        $is_default = ! empty( $_POST['lh_is_default'] ) ? 1 : 0;
        $show_logo  = ! empty( $_POST['lh_show_logo'] ) ? 1 : 0;
        $show_bas   = ! empty( $_POST['lh_show_basmala'] ) ? 1 : 0;
        $show_foot  = ! empty( $_POST['lh_show_footer'] ) ? 1 : 0;
        $apply_to   = isset( $_POST['lh_apply_to'] ) ? sanitize_text_field( wp_unslash( $_POST['lh_apply_to'] ) ) : 'all';
        $logo_id    = isset( $_POST['lh_logo_attachment_id'] ) ? absint( $_POST['lh_logo_attachment_id'] ) : 0;
        $remove_logo = ! empty( $_POST['lh_logo_remove'] );
        // phpcs:enable WordPress.Security.NonceVerification.Missing

        // Handle logo upload
        if ( ! empty( $_FILES['lh_logo']['name'] ) ) {
            require_once ABSPATH . 'wp-admin/includes/image.php';
            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/media.php';
            $uploaded = media_handle_upload( 'lh_logo', 0 );
            if ( ! is_wp_error( $uploaded ) ) {
                if ( $logo_id ) {
                    wp_delete_attachment( $logo_id, true );
                }
                $logo_id = $uploaded;
            }
        } elseif ( $remove_logo && $logo_id ) {
            wp_delete_attachment( $logo_id, true );
            $logo_id = 0;
        }

        if ( $is_default ) {
            $this->repo->clearDefault();
        }

        $data = [
            'name'               => $name,
            'org_name'           => $org_name,
            'org_subtitle'       => $org_sub,
            'basmala'            => $basmala,
            'footer_text'        => $footer,
            'header_color'       => $color ?: '#000000',
            'is_default'         => $is_default,
            'show_logo'          => $show_logo,
            'show_basmala'       => $show_bas,
            'show_footer'        => $show_foot,
            'apply_to'           => $apply_to,
            'logo_attachment_id' => $logo_id ?: null,
            'created_by'         => get_current_user_id(),
        ];

        if ( $id ) {
            $data['id'] = $id;
            $lh = new Letterhead( $data );
            $this->repo->update( $lh );
            $msg = 'updated';
        } else {
            $lh = new Letterhead( $data );
            $this->repo->save( $lh );
            $msg = 'saved';
        }

        wp_safe_redirect( admin_url( 'admin.php?page=persian-oa-letterheads&msg=' . $msg ) );
        exit;
    }

    public function handleDelete() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'دسترسی غیرمجاز.' );
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $id    = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';

        if ( ! wp_verify_nonce( $nonce, 'persian_oa_delete_letterhead_' . $id ) ) {
            wp_die( 'درخواست نامعتبر.' );
        }

        if ( $id ) {
            $lh = $this->repo->findById( $id );
            if ( $lh && $lh->getLogoAttachmentId() ) {
                wp_delete_attachment( $lh->getLogoAttachmentId(), true );
            }
            $this->repo->delete( $id );
        }

        wp_safe_redirect( admin_url( 'admin.php?page=persian-oa-letterheads&msg=deleted' ) );
        exit;
    }
}
