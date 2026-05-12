<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;

class OverviewController extends Controller
{
    public function index()
    {
        $activities = Activity::withCount('registrations')->latest()->get();

        return view('admin.activities.overview', compact('activities'));
    }

    public function show(Activity $activity)
    {
        $activity->load([
            'registrations.user',
            'registrations.attendance',
            'registrations.feedback'
        ]);

        return view('admin.activities.detail', compact('activity'));
    }
}
