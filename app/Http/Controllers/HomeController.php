<?php

namespace App\Http\Controllers;

use App\Models\Collaborator;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home');
    }

    public function collaborators(): View
    {
        Gate::authorize('viewAny', Collaborator::class);

        return view('collaborators.index');
    }

    public function sectors(): View
    {
        Gate::authorize('viewAny', Sector::class);

        return view('sectors.index');
    }

    public function users(): View
    {
        Gate::authorize('viewAny', User::class);

        return view('users.index');
    }
}
