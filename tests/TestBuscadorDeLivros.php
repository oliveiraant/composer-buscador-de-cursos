<?php
namespace Acao03\BuscadorDeLivros\Tests;

use Acao03\BuscadorDeLivros\Buscador;
use GuzzleHttp\ClientInterface;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use Symfony\Component\DomCrawler\Crawler;

class TestBuscadorDeLivros extends TestCase
{
    private $httpClientMock;
    private $url = 'url-teste';

    protected function setUp(): void
    {
        $html = <<<FIM
        <html>
            <body>
                <h3><a title="Livro Teste 1">Livro Teste 1</a></h3>
                <h3><a title="Livro Teste 2">Livro Teste 2</a></h3>
                <h3><a title="Livro Teste 3">Livro Teste 3</a></h3>
            </body>
        </html>
        FIM;


        $stream = $this->createMock(StreamInterface::class);
        $stream
            ->expects($this->once())
            ->method('__toString')
            ->willReturn($html);

        $response = $this->createMock(ResponseInterface::class);
        $response
            ->expects($this->once())
            ->method('getBody')
            ->willReturn($stream);

        $httpClient = $this
            ->createMock(ClientInterface::class);
        $httpClient
            ->expects($this->once())
            ->method('request')
            ->with('GET', $this->url)
            ->willReturn($response);

        $this->httpClientMock = $httpClient;
    }

    public function testBuscadorDeveRetornarLivros()
    {
        $crawler = new Crawler();
        $buscador = new Buscador($this->httpClientMock, $crawler);
        $livros = $buscador->buscar($this->url);

        $this->assertCount(3, $livros);
        $this->assertEquals('Livro Teste 1', $livros[0]);
        $this->assertEquals('Livro Teste 2', $livros[1]);
        $this->assertEquals('Livro Teste 3', $livros[2]);
    }
}