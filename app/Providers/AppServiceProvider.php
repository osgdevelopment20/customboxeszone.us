<?php

namespace App\Providers;
use Livewire\Livewire;
use App\Http\Livewire\PageRenderer;
use App\Observers\AdminAlertObserver;
use App\Services\CartService;
use App\Support\SubmissionTypes;
use App\Support\WebPush\PushSender;
use App\Support\WebPush\WebPushSender;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
     $this->app->singleton(CartService::class);
     $this->app->bind(PushSender::class, WebPushSender::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        
        Livewire::component('page-renderer', PageRenderer::class);

        // Browser alerts to dashboard staff for new submissions.
        foreach (SubmissionTypes::all() as $type) {
            $type['model']::observe(AdminAlertObserver::class);
        }
    }
}
