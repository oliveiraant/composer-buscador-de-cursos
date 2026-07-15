#!/usr/bin/env php
<?php

namespace Acao03\BuscadorDeLivros;

require 'vendor/autoload.php';


use GuzzleHttp\Client;
use Acao03\BuscadorDeLivros\Buscador;
use Symfony\Component\DomCrawler\Crawler;


$client = new \GuzzleHttp\Client();
$crawler = new Crawler();

$buscador = new Buscador($client, $crawler);
$livros = $buscador->buscar('https://books.toscrape.com/');


foreach ($livros as $livro) {
    echo $livro . "\n";
}