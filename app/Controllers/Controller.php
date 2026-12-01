<?php

namespace App\Controllers;

use Tabel\Core\Auth;

/**
 * Base class for the application's controllers.
 *
 * Extends the framework's MainController, which provides (see its docblocks):
 *
 *   request(), input(), raw(), all(), validate(), validateOrFail(), check(),
 *   json(), success(), error(), handleUpload(), paginate(), middleware(),
 *   fail(), failErrors(), ok(), attempt(), csv()
 *
 * Put behaviour shared by every controller here.
 *
 * @property \App\Models\User|null $user the signed-in user, null for guests
 */
abstract class Controller extends \Tabel\Controllers\MainController {

    public function __construct() {
        parent::__construct();

        // Auth::user() is null for guests and is loaded once per request.
        $this->user = Auth::user();

        // your logic here, e.g. $this->middleware('auth') for controllers that need a login
    }
}
