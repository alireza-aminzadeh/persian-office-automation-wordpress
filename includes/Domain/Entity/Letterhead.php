<?php
/**
 * Letterhead Entity
 *
 * @package OfficeAutomation
 */

namespace PersianOfficeAutomation\Domain\Entity;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Letterhead {

    private $id;
    private $name;
    private $is_default;
    private $logo_attachment_id;
    private $org_name;
    private $org_subtitle;
    private $basmala;
    private $footer_text;
    private $header_color;
    private $show_logo;
    private $show_basmala;
    private $show_footer;
    private $apply_to;
    private $created_by;
    private $created_at;
    private $updated_at;

    public function __construct( array $data = [] ) {
        $this->id                 = isset( $data['id'] ) ? (int) $data['id'] : null;
        $this->name               = $data['name'] ?? '';
        $this->is_default         = isset( $data['is_default'] ) ? (bool) $data['is_default'] : false;
        $this->logo_attachment_id = isset( $data['logo_attachment_id'] ) ? (int) $data['logo_attachment_id'] : null;
        $this->org_name           = $data['org_name'] ?? '';
        $this->org_subtitle       = $data['org_subtitle'] ?? '';
        $this->basmala            = $data['basmala'] ?? 'بسمه تعالی';
        $this->footer_text        = $data['footer_text'] ?? '';
        $this->header_color       = $data['header_color'] ?? '#000000';
        $this->show_logo          = isset( $data['show_logo'] ) ? (bool) $data['show_logo'] : true;
        $this->show_basmala       = isset( $data['show_basmala'] ) ? (bool) $data['show_basmala'] : true;
        $this->show_footer        = isset( $data['show_footer'] ) ? (bool) $data['show_footer'] : true;
        $this->apply_to           = $data['apply_to'] ?? 'all';
        $this->created_by         = isset( $data['created_by'] ) ? (int) $data['created_by'] : 0;
        $this->created_at         = $data['created_at'] ?? '';
        $this->updated_at         = $data['updated_at'] ?? '';
    }

    public function getId()               { return $this->id; }
    public function getName()             { return $this->name; }
    public function isDefault()           { return $this->is_default; }
    public function getLogoAttachmentId() { return $this->logo_attachment_id; }
    public function getOrgName()          { return $this->org_name; }
    public function getOrgSubtitle()      { return $this->org_subtitle; }
    public function getBasmala()          { return $this->basmala; }
    public function getFooterText()       { return $this->footer_text; }
    public function getHeaderColor()      { return $this->header_color; }
    public function showLogo()            { return $this->show_logo; }
    public function showBasmala()         { return $this->show_basmala; }
    public function showFooter()          { return $this->show_footer; }
    public function getApplyTo()          { return $this->apply_to; }
    public function getCreatedBy()        { return $this->created_by; }
    public function getCreatedAt()        { return $this->created_at; }

    public function setName( $name )                         { $this->name = $name; }
    public function setIsDefault( $val )                     { $this->is_default = (bool) $val; }
    public function setLogoAttachmentId( $id )               { $this->logo_attachment_id = $id ? (int) $id : null; }
    public function setOrgName( $val )                       { $this->org_name = $val; }
    public function setOrgSubtitle( $val )                   { $this->org_subtitle = $val; }
    public function setBasmala( $val )                       { $this->basmala = $val; }
    public function setFooterText( $val )                    { $this->footer_text = $val; }
    public function setHeaderColor( $val )                   { $this->header_color = $val; }
    public function setShowLogo( $val )                      { $this->show_logo = (bool) $val; }
    public function setShowBasmala( $val )                   { $this->show_basmala = (bool) $val; }
    public function setShowFooter( $val )                    { $this->show_footer = (bool) $val; }
    public function setApplyTo( $val )                       { $this->apply_to = $val; }

    public function getLogoUrl() {
        if ( $this->logo_attachment_id ) {
            return wp_get_attachment_image_url( $this->logo_attachment_id, 'full' );
        }
        return '';
    }

    public function toArray() {
        return [
            'id'                 => $this->id,
            'name'               => $this->name,
            'is_default'         => $this->is_default ? 1 : 0,
            'logo_attachment_id' => $this->logo_attachment_id,
            'org_name'           => $this->org_name,
            'org_subtitle'       => $this->org_subtitle,
            'basmala'            => $this->basmala,
            'footer_text'        => $this->footer_text,
            'header_color'       => $this->header_color,
            'show_logo'          => $this->show_logo ? 1 : 0,
            'show_basmala'       => $this->show_basmala ? 1 : 0,
            'show_footer'        => $this->show_footer ? 1 : 0,
            'apply_to'           => $this->apply_to,
            'created_by'         => $this->created_by,
        ];
    }
}
