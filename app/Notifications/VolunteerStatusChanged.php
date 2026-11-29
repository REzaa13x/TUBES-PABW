<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Campaign; 
use App\Models\Volunteer; 

class VolunteerStatusChanged extends Notification
{
    use Queueable;

    protected $campaignTitle;
    protected $status;
    protected $campaignSlug; 

    public function __construct($campaignTitle, $status, $campaignSlug)
    {
        $this->campaignTitle = $campaignTitle;
        $this->status = $status;
        $this->campaignSlug = $campaignSlug;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return $this->toArray($notifiable);
    }

    public function toArray($notifiable)
    {
        $isApproved = $this->status === 'approved';
        $targetUrl = route('volunteer.application.status', $this->campaignSlug);

        return [
            'title'    => $isApproved ? 'Lamaran Diterima! 🎉' : 'Lamaran Belum Diterima',
            'message'  => $isApproved 
                ? "Selamat! Anda resmi diterima sebagai relawan untuk program \"{$this->campaignTitle}\". Silakan cek detail keputusan dan petunjuk kegiatan selanjutnya." 
                : "Mohon maaf, lamaran Anda untuk program \"{$this->campaignTitle}\" belum dapat kami terima saat ini.",
            'status'   => $this->status,
            'url'      => $targetUrl,
            'category' => 'relawan',
            'icon'     => $isApproved ? 'fas fa-handshake' : 'fas fa-times-circle',
            'color'    => $isApproved ? 'text-emerald-500' : 'text-rose-500',
        ];
    }
}