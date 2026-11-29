<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PreferredCampaignNotification extends Notification
{
    use Queueable;

    protected $campaign;
    protected $category;
    protected $isVolunteer;

    /**
     * Create a new notification instance.
     */
    public function __construct($campaign, string $category, bool $isVolunteer = false)
    {
        $this->campaign = $campaign;
        $this->category = $category;
        $this->isVolunteer = $isVolunteer;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase(object $notifiable): array
    {
        return $this->toArray($notifiable);
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        $categoryName = $this->category;
        $campaignTitle = $this->isVolunteer
            ? ($this->campaign->judul ?? $this->campaign->name)
            : $this->campaign->title;

        $title = $this->isVolunteer
            ? "🤝 Relawan Baru: Kategori {$categoryName}"
            : "📢 Kampanye Donasi Baru: {$categoryName}";

        $message = $this->isVolunteer
            ? "Program relawan baru \"{$campaignTitle}\" dalam kategori {$categoryName} telah dibuka sesuai minat Anda di profil. Ayo bergabung dan berkontribusi langsung!"
            : "Kampanye donasi baru \"{$campaignTitle}\" dalam kategori {$categoryName} telah tersedia sesuai minat Anda di profil. Salurkan kepedulian dan donasi terbaik Anda!";

        $url = $this->isVolunteer
            ? route('volunteer.campaigns.show', $this->campaign->slug)
            : route('donations.details', $this->campaign->slug);

        $icon = match(strtolower($categoryName)) {
            'pendidikan' => 'fas fa-graduation-cap',
            'kesehatan'  => 'fas fa-heartbeat',
            'lingkungan' => 'fas fa-seedling',
            'sosial', 'sosial kemanusiaan' => 'fas fa-hands-helping',
            'bencana', 'bencana alam'      => 'fas fa-cloud-showers-heavy',
            'keagamaan', 'ibadah'          => 'fas fa-mosque',
            default => 'fas fa-bullhorn',
        };

        return [
            'title'             => $title,
            'message'           => $message,
            'category'          => $this->isVolunteer ? 'relawan' : 'kampanye',
            'icon'              => $icon,
            'color'             => 'text-blue-600',
            'url'               => $url,
            'campaign_id'       => $this->campaign->id,
            'is_volunteer'      => $this->isVolunteer,
            'matching_category' => $categoryName,
        ];
    }
}
