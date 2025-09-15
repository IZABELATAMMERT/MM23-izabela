<?php

use App\Controllers\PublicController;
Use App\Router;

Router::addRoute("/", [PublicController::class, "index"]);
   

Router::addRoute("/us", [PublicController::class, "us"]);

//kui tahad teha uut veebsaiti lisada uus see uleval, public controlleris uut funktsiooni jne //