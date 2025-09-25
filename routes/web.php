<?php 
use lib\Route;
use app\controller\HomeController;

Route::get("/Home", [HomeController::class, "index"]);

Route::get("/", function() {
    $controller = new HomeController();
    return $controller->view('HomeView', ['title' => 'Ruta de inicio', 'usuario' => 'Cesar']);
});

Route::get("/contactar", function() {
    $controller = new HomeController();
    return $controller->view('Contactar', ['title' => 'Contactar', 'usuario' => 'Cesar']);
});

Route::get("/inicio", function() {
    $controller = new HomeController();
    return $controller->view('Inicio', ['title' => 'Inicio', 'usuario' => 'Cesar']);
});

Route::get("/lenguaje", function() {
    $controller = new HomeController();
    return $controller->view('Lenguaje', ['title' => 'Lenguaje', 'usuario' => 'Cesar']);
});

Route::dispatch();

?>
