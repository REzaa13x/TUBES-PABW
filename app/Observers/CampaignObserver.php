<?php

namespace App\Observers;

use App\Models\Campaign;
use App\Services\CampaignNotificationService;

class CampaignObserver
{
    /**
     * Handle the Campaign "created" event.
     */
    public function created(Campaign $campaign): void
    {
        if ($campaign->status === 'verified') {
            CampaignNotificationService::notifyForDonationCampaign($campaign);
        }
    }

    /**
     * Handle the Campaign "updated" event.
     */
    public function updated(Campaign $campaign): void
    {
        // If status changed to verified, notify users who prefer this category
        if ($campaign->status === 'verified' && $campaign->wasChanged('status')) {
            CampaignNotificationService::notifyForDonationCampaign($campaign);
        }
    }
}
