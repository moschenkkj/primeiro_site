<?php
namespace Services;

use Controller\TemplateRender;

class PageServices {

    public function getAbout(): void {
        TemplateRender::run()->renderMake('pages::about', []);
    }

    public function getProdutos(): void {
        $jsonPath = __DIR__ . '/../../public/data/produtos.json';

        if (file_exists($jsonPath)) {
            $json = file_get_contents($jsonPath);
            $produtos = json_decode($json, true);
        } else {
            $produtos = [];
        }

        TemplateRender::run()->renderMake('pages::produtos', [
            "produto" => $produtos
        ]);
    }
    public function getHome(){
    }
} 

?>
