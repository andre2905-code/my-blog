<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Schema;

class AppServiceProvider extends ServiceProvider
{
	/**
	 * Register any application services.
	 */
	public function register(): void
	{
		//
	}

	/**
	 * Bootstrap any application services.
	 */
	public function boot(): void
	{
		// if (App::runningInConsole()) {
		//	return;
		// }

		if (! Schema::hasTable('categories')) {
			return;
		}

		View::share('categories', Category::all());

		Carbon::setLocale('pt_BR');
	}
}
