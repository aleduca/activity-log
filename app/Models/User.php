<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Contracts\Activity;
use Spatie\Activitylog\Models\Concerns\CausesActivity;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
	/** @use HasFactory<UserFactory> */
	use HasFactory, Notifiable, LogsActivity, CausesActivity;

	// protected static $recordEvents = ['updated', 'created', 'deleted'];

	public function getActivitylogOptions(): LogOptions
	{
		return LogOptions::defaults()->setDescriptionForEvent(
			fn ($event) => "Esse model foi {$event}: " . User::class
		)->logOnlyDirty()
		->logOnly(['name', 'email']);
		// ->useLogName('Model: ' . User::class);
	}

	// public function beforeActivityLogged(Activity $activity, string $eventName)
	// {
	// $activity->description = "activity.logs.message.{$eventName}";
	// $activity->properties = ['name' => 'Alexandre', 'is_admin' => true];
	// }

	/**
	 * Get the attributes that should be cast.
	 *
	 * @return array<string, string>
	 */
	protected function casts(): array
	{
		return [
			'email_verified_at' => 'datetime',
			'password' => 'hashed',
		];
	}
}
