<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Spatie\Activitylog\Contracts\Activity as ActivityContract;
use Spatie\Activitylog\Facades\Activity;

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
		Activity::beforeLogging(function (ActivityContract $activity) {
			$activity->properties = $activity->properties->put(
				'request',
				[
					'ip' => request()->ip(),
					'user_agent' => request()->userAgent(),
				]
			);
		});
	}
}
