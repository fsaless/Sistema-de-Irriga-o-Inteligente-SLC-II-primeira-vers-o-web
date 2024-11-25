<?php

namespace pa\Controllers;
use pa\Controllers\BaseController;

class Main extends BaseController
{
    public function index(){
       
        $this->view('layouts/html_header');

        //PAGINA DE CADASTRO
        $this->view('html_cadastro');



        /* PAGINA COM GRAFICOS */
        // $this->view('html_banner');
        // $this->view('html_graficos');
        // $this->view('html_status');

        // /* PAGINA DE LOGIN */
        // $this->view('html_login');

        $this->view('layouts/html_header');
    }
}
