<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\IPD\IpdManualService;
use Illuminate\Support\Facades\DB;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('layouts.app', function ($view) {
            $bedStatusService = [];//app(\App\Services\Ipd\BedStatusService::class);
            $bedStatusCount = '';//$bedStatusService->getTodayBedCount();

            $pendingServices = IpdManualService::with('ipdConsultation') // eager load relationship
                ->where('status', 0)
                ->orderBy('created_at', 'desc')
                ->get();
            $pendingServicesCount = $pendingServices->count();
            $view->with([
                'bedStatusCount' => $bedStatusCount,
                'pendingServices' => $pendingServices,
                'pendingServicesCount' => $pendingServicesCount,
            ]);
        });
    }
}
