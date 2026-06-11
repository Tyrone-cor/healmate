<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class LegalPageController extends Controller
{
    public function privacy(): Response
    {
        return Inertia::render('legal/privacy');
    }

    public function disclaimer(): Response
    {
        return Inertia::render('legal/disclaimer');
    }
}
