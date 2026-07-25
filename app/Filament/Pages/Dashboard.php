<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\View\View;

class Dashboard extends BaseDashboard
{
    public function render(): View
    {
        $user = auth()->user();

        return view('filament.pages.dashboard', [
            'isAdmin' => $user->hasRole('admin'),
        ]);
    }
}
