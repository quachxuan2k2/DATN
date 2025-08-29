<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Settings\HomePageSettings;
use Awcodes\Curator\Models\Media;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    //
    public function index()
    {

        // Hero Banners
        $heroBanners = HomePageSettings::get('banners')?->payload ?? [];
        $heroBannersMediaIds = array_column($heroBanners, 'cover');
        $heroBannersMedia = Media::whereIn('id', $heroBannersMediaIds)->get();
        $heroBanners = array_map(function ($banner) use ($heroBannersMedia) {
            $banner['cover'] = $heroBannersMedia->find($banner['cover']);
            return $banner;
        }, $heroBanners);
        // End of Hero Banners Section

        // Start of Professionals Section
        $experts = HomePageSettings::get('professionals')?->payload ?? [];
        $mediaIds = array_column($experts, 'avatar');
        $expertsMedia = Media::whereIn('id', $mediaIds)->get();
        $experts = array_map(function ($expert) use ($expertsMedia) {
            $expert['avatar'] = $expertsMedia->find($expert['avatar']);
            return $expert;
        }, $experts);
        // End of Professionals Section
    
        return view('pages.home.index', [
            'heroBanners' => $heroBanners,
            'experts' => $experts
        ]);
    }
}
