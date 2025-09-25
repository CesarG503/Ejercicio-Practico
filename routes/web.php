<?php 
    use lib\Route;
    use App\Controller\HomeController;

    Route::get("/Home", [HomeController::class,"index"]);
    

    Route::get('/', function() {
        return "prueba de ruta raiz";
    });

    Route::dispatch();

?>
