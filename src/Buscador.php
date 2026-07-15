<?php

namespace Acao03\BuscadorDeLivros;

use GuzzleHttp\ClientInterface;
use Symfony\Component\DomCrawler\Crawler;

class Buscador
{
    /**
     * @var Crawler
     */
    private $crawler;
    /**
     * @var ClientInterface
     */
    private $httpClient;

    public function __construct(ClientInterface $httpClient, Crawler $crawler)
    {
        $this->httpClient = $httpClient;
        $this->crawler = $crawler;
    }
    public function buscar(string $url): array
    {
        $resposta = $this->httpClient->request('GET', $url);

        $html = "";
        $html = $resposta->getBody();

        $this->crawler->addHtmlContent((string) $html);

        $elementosLivros = $this->crawler->filter('h3 a');
        $livros = [];

        foreach ($elementosLivros as $elemento) {
            $livros[] = $elemento->textContent;
        }

        return $livros;
    }
}
