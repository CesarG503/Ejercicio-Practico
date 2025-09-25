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

Route::post("/contactar", function() {
    $email = $_POST['email'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $dui = $_POST['dui'] ?? '';

    $errores = [];

    if (!preg_match('/^[\w\.-]+@[\w\.-]+\.\w{2,}$/', $email)) {
        $errores[] = "El correo electrónico no es válido.";
    }

    if (!preg_match('/^[0-9]{4}-[0-9]{4}$/', $telefono)) {
        $errores[] = "El número de teléfono debe tener el formato ####-####.";
    }

    if (!preg_match('/^[0-9]{8}-[0-9]$/', $dui)) {
        $errores[] = "El número de DUI debe tener el formato ########-#";
    }

    $controller = new HomeController();
    if (empty($errores)) {
        $mensaje = "<p style='color:green;'>Formulario enviado correctamente.</p>";
        $mensaje .= "<p><strong>Correo:</strong> $email</p>";
        $mensaje .= "<p><strong>Teléfono:</strong> $telefono</p>";
        $mensaje .= "<p><strong>DUI:</strong> $dui</p>";
        return $controller->view('Contactar', ['mensaje' => $mensaje, 'title' => 'Contactar', 'usuario' => 'Cesar']);
    } else {
        $erroresStr = "<ul>";
        foreach ($errores as $error) {
            $erroresStr .= "<li style='color:red;'>$error</li>";
        }
        $erroresStr .= "</ul>";
        return $controller->view('Contactar', ['errores' => $erroresStr, 'title' => 'Contactar', 'usuario' => 'Cesar', 'email' => $email, 'telefono' => $telefono, 'dui' => $dui]);
    }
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
