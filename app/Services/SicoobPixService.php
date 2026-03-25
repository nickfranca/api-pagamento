<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SicoobPixService
{
    private $certificadoPatch;

    public function __construct()
    {
        // construtor que encontra onde os certificados estão
        $this->certificadoPatch = storage_path('app/certificados/certificado.pem');
    }

    private function getAccessToken()
    {
        $response = Http::withOptions([
            // mTLS: Envia o certificado na requisição
            'cert' => $this->certificadoPatch,
            'verify' => false, 
        ])
        ->asForm()
        ->post(env('SICOOB_TOKEN_URL'), [
            'grant_type' => 'client_credentials',
            'client_id'  => env('SICOOB_CLIENT_ID'),
            // os escopos do painel
            'scope'      => 'cob.write cob.read pix.read webhook.read webhook.write'
        ]);

        if ($response->failed()) {
            throw new \Exception('Falha ao gerar o Token Sicoob: ' . $response->body());
        }

        return $response->json('access_token');
    }

    
    public function criarCobranca($valor, $descricaoDoPedido)
    {
        // 1. Pega o token de autorização
        $token = $this->getAccessToken();

        // 2. Gera um TXID único para essa transação (exigência do Banco Central: a-z, A-Z, 0-9, de 26 a 35 caracteres)
        $txid = Str::random(30);

        // 3. Monta os dados da cobrança (padrão BACEN)
        $payload = [
            'calendario' => [
                'expiracao' => 3600 // Tempo que o QR Code será válido em segundos (ex: 1 hora)
            ],
            'valor' => [
                'original' => number_format($valor, 2, '.', '') // Formato: "100.00"
            ],
            'chave' => env('SICOOB_PIX_CHAVE'),
            'solicitacaoPagador' => $descricaoDoPedido
        ];

        // 4. Faz a requisição PUT para o endpoint /cob/{txid}
        $response = Http::withOptions([
            'cert' => $this->certificadoPatch,
            'verify' => false,
        ])
        ->withToken($token)
        ->put(env('SICOOB_PIX_URL') . '/cob/' . $txid, $payload);

        if ($response->failed()) {
            throw new \Exception('Falha ao criar cobrança: ' . $response->body());
        }

        // Retorna os dados da cobrança, incluindo o "Pix Copia e Cola" (brcode)
        return $response->json();
    }

    public function registrarWebhook($urlDoSeuSistema)
    {
        $token = $this->getAccessToken();
        $chavePix = env('SICOOB_PIX_CHAVE');

        $response = Http::withOptions([
            'cert' => $this->certificadoPatch,
            'verify' => false,
        ])
        ->withToken($token)
        // O Endpoint do webhook usa a sua chave PIX na URL
        ->put(env('SICOOB_PIX_URL') . '/webhook/' . $chavePix, [
            'webhookUrl' => $urlDoSeuSistema
        ]);

        if ($response->failed()) {
            throw new \Exception('Falha ao registrar Webhook: ' . $response->body());
        }

        return $response->json();
    }
}