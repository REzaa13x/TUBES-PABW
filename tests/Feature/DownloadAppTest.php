<?php

namespace Tests\Feature;

use Tests\TestCase;

class DownloadAppTest extends TestCase
{
    private const APK = 'https://github.com/REzaa13x/Assement-flutter/releases/download/v1.0.0-android/DonGiv-1.0.0.apk';

    public function test_download_page_is_public_and_uses_the_official_release(): void
    {
        $this->get('/download-app')
            ->assertOk()
            ->assertSee('Kebaikan dalam')
            ->assertSee('Genggaman')
            ->assertSee('Scan untuk membuka')
            ->assertSee('56,1 MB')
            ->assertSee('4 Desember 2026')
            ->assertSee('Android 7.0 ke atas')
            ->assertSee('href="'.self::APK.'"', false)
            ->assertSee('images/download-app/qr.svg');
    }

    public function test_home_download_buttons_lead_to_the_download_page(): void
    {
        $html = view('home', ['campaigns' => collect(), 'urgentCampaigns' => collect()])->render();

        $this->assertSame(3, substr_count($html, 'href="'.route('download-app').'"'));
        $this->assertStringNotContainsString(self::APK, $html);
    }
}
