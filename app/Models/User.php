<?php

namespace App\Models;

use Tabel\Database\Model;

class User extends Model {

    protected static string $table = 'users';

    protected static bool $timestamps = true;

    /**
     * Columns that may be mass-assigned with create() / fill() / update($data).
     *
     * `role` is deliberately NOT listed: if it were, `User::create($request->all())`
     * would let any visitor register as an admin. Set it explicitly from trusted code:
     *
     *     $user = new User();
     *     $user->role = 'admin';
     *
     * or use User::create([...]) and then `$user->role = ...; $user->save();`.
     */
    protected static array $fillable = [
        'username',
        'email',
        'password',
    ];

    /**
     * Columns left out of toArray() / toJson() / json_encode().
     */
    protected static array $hidden = [
        'password',
    ];
}
