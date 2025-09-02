<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string $location
 * @property string|null $description
 * @property string|null $image
 * @property numeric|null $length
 * @property numeric|null $width
 * @property numeric|null $speed
 * @property numeric|null $capacity
 * @property string|null $material
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $installation_date
 * @property \Illuminate\Support\Carbon|null $last_maintenance
 * @property array<array-key, mixed>|null $specifications
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $dimension
 * @property-read mixed $formatted_capacity
 * @property-read mixed $image_url
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor byLocation($location)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor byType($type)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereCapacity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereInstallationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereLastMaintenance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereLength($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereMaterial($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereSpecifications($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereSpeed($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conveyor whereWidth($value)
 * @mixin \Eloquent
 */
	class Conveyor extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class User extends \Eloquent {}
}

