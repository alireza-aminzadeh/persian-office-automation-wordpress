<?php
/**
 * Daily Note Entity
 *
 * @package OfficeAutomation
 */

namespace PersianOfficeAutomation\Domain\Entity;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DailyNote {

    private $id;
    private $user_id;
    private $note_date;
    private $title;
    private $content;
    private $mood;
    private $color;
    private $is_pinned;
    private $tags;
    private $created_at;
    private $updated_at;

    public static function moodOptions(): array {
        return [
            'great'     => [ 'label' => 'عالی', 'emoji' => '😊' ],
            'good'      => [ 'label' => 'خوب', 'emoji' => '🙂' ],
            'neutral'   => [ 'label' => 'معمولی', 'emoji' => '😐' ],
            'sad'       => [ 'label' => 'غمگین', 'emoji' => '😔' ],
            'stressed'  => [ 'label' => 'استرس', 'emoji' => '😤' ],
            'energetic' => [ 'label' => 'پرانرژی', 'emoji' => '💪' ],
        ];
    }

    public function __construct( array $data = [] ) {
        $this->id         = isset( $data['id'] ) ? (int) $data['id'] : null;
        $this->user_id    = isset( $data['user_id'] ) ? (int) $data['user_id'] : 0;
        $this->note_date  = $data['note_date'] ?? '';
        $this->title      = $data['title'] ?? '';
        $this->content    = $data['content'] ?? '';
        $this->mood       = $data['mood'] ?? 'neutral';
        $this->color      = $data['color'] ?? '#8b5cf6';
        $this->is_pinned  = isset( $data['is_pinned'] ) ? (bool) $data['is_pinned'] : false;
        $this->tags       = $data['tags'] ?? '';
        $this->created_at = $data['created_at'] ?? '';
        $this->updated_at = $data['updated_at'] ?? '';
    }

    public static function fromArray( array $row ): self {
        return new self( $row );
    }

    public function getId()         { return $this->id; }
    public function getUserId()       { return $this->user_id; }
    public function getNoteDate()     { return $this->note_date; }
    public function getTitle()        { return $this->title; }
    public function getContent()      { return $this->content; }
    public function getMood()         { return $this->mood; }
    public function getColor()        { return $this->color; }
    public function isPinned()        { return $this->is_pinned; }
    public function getTags()         { return $this->tags; }
    public function getCreatedAt()    { return $this->created_at; }
    public function getUpdatedAt()    { return $this->updated_at; }

    public function getMoodLabel(): string {
        $options = self::moodOptions();
        return $options[ $this->mood ]['label'] ?? 'معمولی';
    }

    public function getMoodEmoji(): string {
        $options = self::moodOptions();
        return $options[ $this->mood ]['emoji'] ?? '😐';
    }

    public function getTagsArray(): array {
        if ( empty( $this->tags ) ) {
            return [];
        }
        return array_filter( array_map( 'trim', explode( ',', $this->tags ) ) );
    }

    public function toArray(): array {
        return [
            'id'         => $this->id,
            'user_id'    => $this->user_id,
            'note_date'  => $this->note_date,
            'title'      => $this->title,
            'content'    => $this->content,
            'mood'       => $this->mood,
            'color'      => $this->color,
            'is_pinned'  => $this->is_pinned ? 1 : 0,
            'tags'       => $this->tags,
        ];
    }
}
