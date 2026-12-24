<?php

namespace App\Http\Controllers;

use App\Models\Preparation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PreparationController extends Controller
{
    /**
     * Hidden preparations stay reachable for administrators, so they can be previewed before publication.
     */
    public function show(Request $request, string $locale, Preparation $preparation): View
    {
        $isAdminPreview = ! $preparation->is_published && $request->user()?->isAdmin();

        abort_unless($preparation->is_published || $isAdminPreview, 404);

        return view('pages.preparations.show', [
            'preparation' => $preparation,
            'otherPreparations' => Preparation::query()->published()->whereKeyNot($preparation->getKey())->ordered()->limit(3)->get(),
            'isAdminPreview' => $isAdminPreview,
        ]);
    }
}
