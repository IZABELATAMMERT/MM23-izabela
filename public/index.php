<?php

if (preg_match("/\.(?:png|jpg|jpeg|gif|css|js)$/", $_SERVER["REQUEST_URI"])) {
    return false;  //serve the request resourse as-is
}

require __DIR__ . "/../helpers.php";

spl_autoload_register(function ($class){
    $class = substr($class, 4);
    require_once __DIR__ . "/./src/$class.php";
});

Use App\Router;

Router::addRoute("/", function (){
    $title = 'World news';
    $posts = [
    ['title' => 'World news 1', 'author' => 'Pets', 'published' => '12.09.2025', 'body' => 'Some world news 1 body'],
    ['title' => 'World news 2', 'author' => 'Maali', 'published' => '11.09.2025', 'body' => 'Some world news 2 body'],
    ['title' => 'World news 3', 'author' => 'Annika', 'published' => '10.09.2025', 'body' => 'Some world news 3 body'],
    ['title' => 'World news 4', 'author' => 'Mats', 'published' => '09.09.2025', 'body' => 'Some world news 4 body'],
    ];
    include __DIR__ . "/../views/index.php";
});

Router::addRoute("/", function (){
    $title = 'World news';
    $posts = [
    ['title' => 'World news 1', 'author' => 'Pets', 'published' => '12.09.2025', 'body' => 'Some world news 1 body'],
    ['title' => 'World news 2', 'author' => 'Maali', 'published' => '11.09.2025', 'body' => 'Some world news 2 body'],
    ['title' => 'World news 3', 'author' => 'Annika', 'published' => '10.09.2025', 'body' => 'Some world news 3 body'],
    ['title' => 'World news 4', 'author' => 'Mats', 'published' => '09.09.2025', 'body' => 'Some world news 4 body'],
    ];
 include __DIR__ . "/../views/index.php";
});


$router = new App\Router($_SERVER["REQUEST_URI"]);
$match = $router->match();
if($match) {
   if(call_user_func($match["action"]));
   call_user_func($match["action"]);
} else if(is_array($match["action"])){
    $className = $match["action"][0];
    $controller = new $className();
    $method = $match["action"];
}else {
    echo "404 page not found";
}