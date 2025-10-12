<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlanetController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('planeten', function () {
    echo request('planeet');
        $planets = [
        ['name' => 'Mars','description' => 'Mars is the fourth planet from the Sun and the second-smallest planet in the Solar System, being larger than only Mercury.'],
        ['name' => 'Venus','description' => 'Venus is the second planet from the Sun. It is named after the Roman goddess of love and beauty.'],
        ['name' => 'Earth','description' => 'Our home planet is the third planet from the Sun, and the only place we know of so far thats inhabited by living things.'],
        ['name' => 'Jupiter','description' => 'Jupiter is a gas giant and doesn\'t have a solid surface, but it may have a solid inner core about the size of Earth.'],
    ];
    
    
    return view('planeten', ['planets' => $planets]);

});

route::get('/planets/{planet}', function(string $planet){

     $planets = [
        ['name' => 'Mars','description' => 'Mars is the fourth planet from the Sun and the second-smallest planet in the Solar System, being larger than only Mercury.'],
        ['name' => 'Venus','description' => 'Venus is the second planet from the Sun. It is named after the Roman goddess of love and beauty.'],
        ['name' => 'Earth','description' => 'Our home planet is the third planet from the Sun, and the only place we know of so far that\'s inhabited by living things.'],
        ['name' => 'Jupiter','description' => 'Jupiter is a gas giant and doesn\'t have a solid surface, but it may have a solid inner core about the size of Earth.'],
    ];

    foreach($planets as $p){
        if(strtolower($p['name']) == strtolower($planet)){
            return $p['name'] . ' - ' . $p['description'];
        }
    }

    return 'Planeet niet gevonden';

});

Route::get('planetts', [PlanetController::class, 'index']);
Route::get('/planetts/{planet}', [PlanetController::class, 'show']);

?>