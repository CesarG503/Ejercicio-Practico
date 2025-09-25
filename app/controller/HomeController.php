<?php

namespace app\controller;
class HomeController{ // el nombre de la clase debe ser igual al nombre del archivo


    public function index(){
        return $this->view('HomeView', ['title' => 'Ruta de inicio', 'usuario' => 'Cesar']);
    }

  
    public function view($vista, $data=[]){
        extract($data);
        if(file_exists("../app/views/$vista.php")){
            ob_start();
            include "../app/views/$vista.php";
            $content = ob_get_clean();
            return $content;
        }
        else{
            echo "vista no encotrada ../app/views/$vista.php";
        }
        return "hola desde la pagina Home";
    }
}
?>
