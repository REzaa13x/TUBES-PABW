<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomNotification extends Notification
{
    use Queueable;

    protected $title;
    protected $message;
    protected $icon;
    protected $color;
    protected $url;
    protected $category;

    /**
     * Create a new notification instance.
     */
    public function __construct($title, $message, $icon = 'fas fa-bell', $color = 'text-blue-500', $url = '#', $category = null)
    {
        $this->title = $title;
        $this->message = $message;
        $this->icon = $icon;
        $this->color = $color;
        $this->url = $url;
        $this->category = $category;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database']; // Simpan notifikasi ke database
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase(object $notifiable): array
    {
        return $this->toArray($notifiable);
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->title)
            ->greeting($this->title)
            ->line($this->message)
            ->action('Lihat Detail', $this->url);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $category = $this->category;
        if (!$category) {
            $lowerTitle = strtolower($this->title);
            $lowerMessage = strtolower($this->message);
            if (str_contains($lowerTitle, 'relawan') || str_contains($lowerMessage, 'relawan') || str_contains($lowerTitle, 'lamaran')) {
                $category = 'relawan';
            } elseif (str_contains($lowerTitle, 'donasi') || str_contains($lowerMessage, 'donasi') || str_contains($lowerTitle, 'dana') || str_contains($lowerTitle, 'transfer')) {
                $category = 'donasi';
            } elseif (str_contains($lowerTitle, 'kampanye') || str_contains($lowerMessage, 'kampanye')) {
                $category = 'kampanye';
            } else {
                $category = 'sistem';
            }
        }

        return [
            'title'    => $this->title,
            'message'  => $this->message,
            'icon'     => $this->icon,
            'color'    => $this->color,
            'url'      => $this->url,
            'category' => $category,
        ];
    }
}