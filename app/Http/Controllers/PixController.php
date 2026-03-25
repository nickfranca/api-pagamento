<?php

namespace App\Http\Controllers;

use App\Services\SicoobPixService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // Adicionado para gerar o Log de pagamento

class PixController extends Controller
{
    public function gerarPix(SicoobPixService $pixService)
    {
        try {
            $valorDoPedido = 150.50; 
            $descricao = "Pedido #9988 - Sua Loja";

            // Chama o Service que você já fez para gerar a cobrança
            $cobranca = $pixService->criarCobranca($valorDoPedido, $descricao);

            $copiaECola = $cobranca['pixCopiaECola'] ?? $cobranca['brcode']; 
            
            return view('home.index', [
                'copiaECola' => $copiaECola,
                'txid' => $cobranca['txid']
            ]);

        } catch (\Exception $e) {
            return back()->withError('Erro ao gerar PIX: ' . $e->getMessage());
        }
    }

    public function receberWebhookSicoob(Request $request)
    {
        // 1. Pega os dados que o banco mandou
        $payload = $request->all();

        // 2. Como não vamos usar banco de dados, vamos gravar um aviso no arquivo de LOG do Laravel
        // Você poderá ver esses avisos depois abrindo o arquivo: storage/logs/laravel.log
        Log::info('PIX PAGO RECEBIDO DO SICOOB:', $payload);

        // 3. Regra de Ouro do BACEN: Responder rápido com status 200 (OK)
        return response()->json(['status' => 'sucesso'], 200);
    }
}