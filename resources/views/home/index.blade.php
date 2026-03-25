<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento via Pix</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-lg shadow-md max-w-md w-full text-center">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Pague com Pix</h1>
        <p class="text-gray-600 mb-6">Escaneie o QR Code abaixo com o aplicativo do seu banco:</p>

        <div id="qrcode" class="flex justify-center mb-6"></div>

        <p class="text-sm text-gray-500 mb-2">Ou utilize o Pix Copia e Cola:</p>

        <div class="flex items-center bg-gray-50 rounded border border-gray-300 p-2 mb-4">
            <input type="text" id="pixCopiaECola" value="{{ $copiaECola }}" class="bg-transparent w-full text-sm text-gray-700 outline-none" readonly>
            
            <button onclick="copiarPix()" class="ml-2 bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm transition-colors">
                Copiar
            </button>
        </div>

        <p class="text-xs text-gray-400 mt-4">Transação (TXID): {{ $txid }}</p>
    </div>

    <script>
        // 1. Pega o código Pix que o seu Controller do Laravel mandou
        const payloadPix = "{{ $copiaECola }}";

        // 2. Manda a biblioteca desenhar a imagem
        new QRCode(document.getElementById("qrcode"), {
            text: payloadPix,
            width: 220,
            height: 220,
            colorDark : "#000000",
            colorLight : "#ffffff",
            correctLevel : QRCode.CorrectLevel.M
        });

        // 3. Função do botão de copiar para a área de transferência
        function copiarPix() {
            var copyText = document.getElementById("pixCopiaECola");
            copyText.select();
            copyText.setSelectionRange(0, 99999); /* Para funcionar bem no celular */
            navigator.clipboard.writeText(copyText.value);
            
            alert("Código Pix copiado! Agora é só colar no app do seu banco.");
        }
    </script>
</body>
</html>