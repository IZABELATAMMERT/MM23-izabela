<?php

use App\Controllers\ArticleController;
use App\Controllers\PublicController;
use App\Router;

Router::get("/", [PublicController::class, "index"]);
   
Router::get("/us", [PublicController::class, "us"]);

Router::get("/form", [PublicController::class, "form"]);

Router::post("/answer", [PublicController::class, "answer"]);

Router::get("/articles", [ArticleController::class, "index"]);

//kui tahad teha uut veebsaiti lisada uus see uleval, public controlleris uut funktsiooni jne //