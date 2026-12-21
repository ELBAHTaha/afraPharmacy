<?php

namespace App\Http\Controllers;

use App\Models\HealthTip;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HealthTipController extends Controller
{
    public function index(): View
    {
        return view('pages.tips.index', [
            'tips' => HealthTip::query()->published()->ordered()->get(),
        ]);
    }

    /**
     * Hidden tips stay reachable for administrators, so they can be previewed before publication.
     */
    public function show(Request $request, string $locale, HealthTip $healthTip): View
    {
        $isAdminPreview = ! $healthTip->is_published && $request->user()?->isAdmin();

        abort_unless($healthTip->is_published || $isAdminPreview, 404);

        return view('pages.tips.show', [
            'tip' => $healthTip,
            'otherTips' => HealthTip::query()->published()->whereKeyNot($healthTip->getKey())->ordered()->limit(3)->get(),
            'isAdminPreview' => $isAdminPreview,
        ]);
    }
}
