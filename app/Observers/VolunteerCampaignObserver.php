<?php

namespace App\Observers;

use App\Models\VolunteerCampaign;
use App\Http\Controllers\Api\VolunteerRecommendationController;

class VolunteerCampaignObserver
{
    /**
     * Handle the VolunteerCampaign "created" event.
     */
    public function created(VolunteerCampaign $campaign): void
    {
        // 1. Notifikasi otomatis ke user yang memilih kategori minat ini di profil
        try {
            \App\Services\CampaignNotificationService::notifyForVolunteerCampaign($campaign);
        } catch (\Exception $e) {
            \Log::error("Gagal notifikasi minat relawan untuk kampanye {$campaign->id}: " . $e->getMessage());
        }

        // 2. Admin Notification untuk kampanye relawan baru
        try {
            \App\Models\AdminNotification::create([
                'title'               => '🤝 Program Relawan Diterbitkan',
                'message'             => 'Program relawan baru "' . ($campaign->judul ?? $campaign->name) . '" dalam kategori ' . $campaign->kategori . ' telah diterbitkan dan tampil publik.',
                'category'            => 'relawan',
                'priority'            => 'medium',
                'icon'                => '🤝',
                'type'                => 'volunteer_campaign_published',
                'action_label'        => 'Lihat Kampanye',
                'action_url'          => route('admin.relawan.show', $campaign->id),
                'related_campaign_id' => $campaign->id,
            ]);
        } catch (\Exception $e) {
            \Log::warning("Gagal buat admin notification untuk volunteer campaign {$campaign->id}: " . $e->getMessage());
        }
    }

    /**
     * Handle the VolunteerCampaign "updated" event.
     */
    public function updated(VolunteerCampaign $campaign): void
    {
        // Trigger ulang jika kategori berubah
        if ($campaign->isDirty('kategori')) {
            try {
                \App\Services\CampaignNotificationService::notifyForVolunteerCampaign($campaign);
            } catch (\Exception $e) {
                \Log::error("Gagal update notifikasi preferensi untuk kampanye {$campaign->id}: " . $e->getMessage());
            }
        }
    }

    /**
     * Handle the VolunteerCampaign "deleted" event.
     */
    public function deleted(VolunteerCampaign $campaign): void
    {
        // Hapus notifikasi rekomendasi yang terkait
        \App\Models\RecommendationNotification::where('campaign_id', $campaign->id)->delete();
    }

    /**
     * Handle the VolunteerCampaign "restored" event.
     */
    public function restored(VolunteerCampaign $campaign): void
    {
        //
    }

    /**
     * Handle the VolunteerCampaign "force deleted" event.
     */
    public function forceDeleted(VolunteerCampaign $campaign): void
    {
        //
    }
}
