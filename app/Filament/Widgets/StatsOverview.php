<?php

namespace App\Filament\Widgets;

use App\Models\InstagramPost;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Service;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $newLeads = Lead::where('status', Lead::STATUS_NEW)->count();

        return [
            Stat::make('Total Services', Service::count())
                ->description('Active services listed')
                ->descriptionIcon('heroicon-m-wrench-screwdriver')
                ->color('success'),
            Stat::make('Total Projects', Project::count())
                ->description('Showcase projects completed')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('success'),
            Stat::make('New Leads', $newLeads)
                ->description('Awaiting contact')
                ->descriptionIcon('heroicon-m-envelope')
                ->color($newLeads > 0 ? 'danger' : 'success'),
            Stat::make('Total Leads Received', Lead::count())
                ->description('Total website inquiries')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
            Stat::make('Synced Instagram Posts', InstagramPost::count())
                ->description('Cached social feeds')
                ->descriptionIcon('heroicon-m-camera')
                ->color('warning'),
        ];
    }
}
