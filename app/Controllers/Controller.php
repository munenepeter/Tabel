<?php

namespace App\Controllers;

/**
 * Base controller for application controllers.
 *
 * Extends the framework's main controller and provides the common
 * controller methods used throughout the application.
 * 
 * @var array validationErrors - Holds validation errors after input validation.
 *
 * @method mixed validate(array $rules)
 *     Validate request input against the given rules.
 *
 * @method \Tabel\Core\Request request()
 *     Get the current request instance.
 *
 * @method static middleware(mixed $middleware)
 *     Apply middleware to the controller.
 *
 * @method string|bool upload(
 *     array $file,
 *     string $location,
 *     int $max_size,
 *     array $mime_types
 * )
 *     Upload a file to the given location.
 *
 * @method array paginate(array $data, int $per_page)
 *     Paginate the given data.
 *
 * @method mixed json(mixed $values, int $code = 200, array $headers = [])
 *     Return a JSON response.
 *
 * @method mixed success(mixed $values, int $code = 200, array $headers = [])
 *     Return a successful JSON response.
 *
 * @method mixed error(mixed $values, int $code = 400, array $headers = [])
 *     Return an error JSON response.
 *
 * @method bool validateOrFail(
 *     array $rules,
 *     string $errorMessage = 'Validation failed'
 * )
 *     Validate request input and fail if validation fails.
 *
 * @method mixed input(string $key, mixed $default = null)
 *     Get a value from the request input.
 *
 * @method array all()
 *     Get all request input.
 *
 * @method string|bool handleUpload(
 *     string $field,
 *     string $location,
 *     array $options = []
 * )
 *     Upload a request file using the given options.
 */
abstract class Controller extends \Tabel\Controllers\MainController {
   
    public function __construct() {
        parent::__construct();
    }
    
    //add your own methods here ... for your project
}
