<?php

namespace App\Models;

use Tabel\Database\Model;

class User extends Model {

    protected static string $table = 'users';

    protected static bool $timestamps = true;

    /**
     * Cols that may be mass-assigned via create() / fill().
     */
    protected static array $fillable = [
        'username',
        'email',
        'password',
        'role',
    ];

    /**
     * Cols stripped from toArray() / toJson().
     */
    protected static array $hidden = [
        'password',
    ];
}
