<?php

//use Laravel\Fortify\FortifyServiceProvider;

use App\Providers\FortifyServiceProvider;

return [
    App\Providers\AppServiceProvider::class,
    FortifyServiceProvider::class,

];
