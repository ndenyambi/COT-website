<?php

namespace App\Providers;

use App\Models\News;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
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
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Setting paginators main view.
        Paginator::defaultView('components.paginator');
        Paginator::defaultSimpleView('components.paginator');

        // Passing 2 latest news to the footer.
        View::composer('layouts.app', function ($view) {
            $footer_news = News::latest()->limit(2)->get();
            $view->with('footer_news', $footer_news);
        });
    }
}