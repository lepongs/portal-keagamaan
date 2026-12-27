<?php

namespace App\Http\Controllers\Portal;

use App\Support\PortalData;
use Illuminate\Contracts\View\View;

class ProfileController extends PortalController
{
    public function index(): View
    {
        return view('public.profile', [
            'site' => PortalData::site(),
            'rector' => PortalData::rector(),
            'stats' => PortalData::stats(),
            'profile' => PortalData::profile(),
        ]);
    }
}
