<?php

namespace App\Services;

use App\Models\User;
use App\Models\Campaign;
use App\Models\VolunteerCampaign;
use App\Models\VolunteerCategoryPreference;
use App\Models\RecommendationNotification;
use App\Notifications\PreferredCampaignNotification;

class CampaignNotificationService
{
    /**
     * Map category to possible synonyms / variants
     */
    public static function getCategoryVariants(string $category): array
    {
        $cat = strtolower(trim($category));
        
        $map = [
            'pendidikan' => ['Pendidikan', 'pendidikan'],
            'kesehatan'  => ['Kesehatan', 'kesehatan'],
            'lingkungan' => ['Lingkungan', 'lingkungan'],
            'sosial'     => ['Sosial', 'sosial', 'Sosial Kemanusiaan', 'sosial kemanusiaan'],
            'sosial kemanusiaan' => ['Sosial', 'sosial', 'Sosial Kemanusiaan', 'sosial kemanusiaan'],
            'bencana'    => ['Bencana', 'bencana', 'Bencana Alam', 'bencana alam', 'Tanggap Bencana'],
            'bencana alam' => ['Bencana', 'bencana', 'Bencana Alam', 'bencana alam', 'Tanggap Bencana'],
            'keagamaan'  => ['Keagamaan', 'keagamaan', 'Ibadah', 'ibadah'],
            'ibadah'     => ['Keagamaan', 'keagamaan', 'Ibadah', 'ibadah'],
        ];

        return $map[$cat] ?? [$category];
    }

    /**
     * Notify users (relawan & donatur) who prefer the category of a volunteer campaign
     */
    public static function notifyForVolunteerCampaign(VolunteerCampaign $campaign): int
    {
        if (!$campaign || !$campaign->kategori) {
            return 0;
        }

        $variants = self::getCategoryVariants($campaign->kategori);

        // Find users with preferred category
        $userIds = VolunteerCategoryPreference::whereIn('category', $variants)
            ->where('is_preferred', true)
            ->pluck('user_id')
            ->unique();

        $count = 0;
        foreach ($userIds as $userId) {
            $user = User::find($userId);
            if (!$user) continue;

            // Avoid duplicate notification for this user & volunteer campaign
            $alreadyNotified = $user->notifications()
                ->where('data', 'like', '%"campaign_id":' . $campaign->id . '%')
                ->where('data', 'like', '%"is_volunteer":true%')
                ->exists();

            if ($alreadyNotified) continue;

            // Check if already registered
            $alreadyApplied = \App\Models\VolunteerApplication::where('user_id', $user->id)
                ->where('volunteer_campaign_id', $campaign->id)
                ->exists();
            if ($alreadyApplied) continue;

            try {
                // Send standard notification
                $user->notify(new PreferredCampaignNotification($campaign, $campaign->kategori, true));

                // Also populate RecommendationNotification for the recommendation tab
                RecommendationNotification::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'campaign_id' => $campaign->id,
                    ],
                    [
                        'matching_category' => $campaign->kategori,
                        'reason' => "Kampanye '{$campaign->judul}' sesuai dengan kategori '{$campaign->kategori}' yang Anda minati di profil.",
                        'is_dismissed' => false,
                    ]
                );

                $count++;
            } catch (\Exception $e) {
                \Log::warning("Failed to notify user {$user->id} for volunteer campaign {$campaign->id}: " . $e->getMessage());
            }
        }

        return $count;
    }

    /**
     * Notify users (relawan & donatur) who prefer the category of a donation campaign
     */
    public static function notifyForDonationCampaign(Campaign $campaign): int
    {
        if (!$campaign || !$campaign->kategori || $campaign->status !== 'verified') {
            return 0;
        }

        $variants = self::getCategoryVariants($campaign->kategori);

        // Find users with preferred category
        $userIds = VolunteerCategoryPreference::whereIn('category', $variants)
            ->where('is_preferred', true)
            ->pluck('user_id')
            ->unique();

        $count = 0;
        foreach ($userIds as $userId) {
            $user = User::find($userId);
            if (!$user) continue;

            // Don't notify the campaign creator
            if ($campaign->user_id && $campaign->user_id == $user->id) continue;

            // Avoid duplicate notification
            $alreadyNotified = $user->notifications()
                ->where('data', 'like', '%"campaign_id":' . $campaign->id . '%')
                ->where('data', 'like', '%"is_volunteer":false%')
                ->exists();

            if ($alreadyNotified) continue;

            try {
                $user->notify(new PreferredCampaignNotification($campaign, $campaign->kategori, false));
                $count++;
            } catch (\Exception $e) {
                \Log::warning("Failed to notify user {$user->id} for donation campaign {$campaign->id}: " . $e->getMessage());
            }
        }

        return $count;
    }

    /**
     * Check and notify a specific user for existing active campaigns in their newly selected preferences
     */
    public static function notifyUserForPreferences(User $user, array $categories): int
    {
        $count = 0;

        foreach ($categories as $cat) {
            $variants = self::getCategoryVariants($cat);

            // 1. Volunteer campaigns
            $volunteerCampaigns = VolunteerCampaign::whereIn('kategori', $variants)
                ->where('status', 'Aktif')
                ->latest()
                ->take(3)
                ->get();

            foreach ($volunteerCampaigns as $vc) {
                $alreadyNotified = $user->notifications()
                    ->where('data', 'like', '%"campaign_id":' . $vc->id . '%')
                    ->where('data', 'like', '%"is_volunteer":true%')
                    ->exists();

                if (!$alreadyNotified) {
                    $user->notify(new PreferredCampaignNotification($vc, $vc->kategori, true));
                    RecommendationNotification::updateOrCreate(
                        [
                            'user_id' => $user->id,
                            'campaign_id' => $vc->id,
                        ],
                        [
                            'matching_category' => $vc->kategori,
                            'reason' => "Kampanye '{$vc->judul}' sesuai dengan kategori '{$vc->kategori}' yang Anda minati di profil.",
                            'is_dismissed' => false,
                        ]
                    );
                    $count++;
                }
            }

            // 2. Donation campaigns
            $donationCampaigns = Campaign::whereIn('kategori', $variants)
                ->where('status', 'verified')
                ->where('end_date', '>=', now())
                ->latest()
                ->take(3)
                ->get();

            foreach ($donationCampaigns as $dc) {
                if ($dc->user_id && $dc->user_id == $user->id) continue;

                $alreadyNotified = $user->notifications()
                    ->where('data', 'like', '%"campaign_id":' . $dc->id . '%')
                    ->where('data', 'like', '%"is_volunteer":false%')
                    ->exists();

                if (!$alreadyNotified) {
                    $user->notify(new PreferredCampaignNotification($dc, $dc->kategori, false));
                    $count++;
                }
            }
        }

        return $count;
    }
}
