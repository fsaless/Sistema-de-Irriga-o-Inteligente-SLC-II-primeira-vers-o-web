<?php

namespace pa\Controllers;

use pa\Controllers\BaseController;

class Main extends BaseController
{
    public function index()
    {

        $this->view('layouts/html_header');

        // PAGINA DE CADASTRO OK
        // $this->view('html_cadastro');

        // PAGINA DE LOGIN OK
        // $this->view('html_login');
        // $this->view('html_sobre');
        
        $this->view('html_contatos');

        // CONFIGURAR WIFI
        // $this->view('html_config_wifi');



        // TELA PRINCIPAL(Sem login)
        // $this->view('html_main_banner');
        // $this->view('html_slide');


        // PAGINA COM GRAFICOS 
        // $this->view('html_banner');
        // $this->view('html_graficos');
        // $this->view('html_status');

        //  FOOTER
        // $this->view('footer');

        $this->view('layouts/html_footer');
    }
}
