<?php

namespace App\Http\Livewire\Dashboard;

use App\Models\ActivityLog;
use Livewire\Component;

class RecentActivities extends Component
{
    public function render()
    {
        $activities = ActivityLog::with('user')
            ->latest()
            ->limit(6)
            ->get();

        return view('livewire.dashboard.recent-activities', [
            'activities' => $activities,
        ]);
    }
}
