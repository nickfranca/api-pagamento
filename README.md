
# Integração Pix Sicoob - Laravel (Ambiente Docker)

Este projeto é uma integração minimalista e *stateless* (sem banco de dados) com a API Pix do Sicoob. Ele permite gerar cobranças Pix dinâmicas (QR Code e Copia e Cola) e receber notificações automáticas de pagamento via Webhook.

A infraestrutura é inteiramente gerenciada via Docker, separando os serviços de PHP (App), Nginx, MySQL, phpMyAdmin e Redis.

## Sobre a Arquitetura
Para manter o sistema rápido e de fácil manutenção, utilizamos o padrão MVC com uma camada de Service:
* **Service (`SicoobPixService.php`)**: Responsável por toda a burocracia bancária (autenticação mTLS, payload BACEN e comunicação HTTP).
* **Controller (`PixController.php`)**: Orquestra o fluxo, pedindo a geração da cobrança e entregando para a View, além de receber os avisos do Webhook.
* **View (`home/index.blade.php`)**: Interface limpa que utiliza Javascript (`qrcode.js`) para renderizar o QR Code no navegador do cliente, poupando processamento do servidor.
* **Stateless**: Os recebimentos de Webhook são registrados diretamente no arquivo de Log do Laravel (`storage/logs/laravel.log`), sem a necessidade de tabelas de banco de dados.

## Pré-requisitos
* Docker e Docker Compose instalados na máquina.
* Conta Jurídica no Sicoob com acesso ao portal de Desenvolvedores (Client ID).
* Certificado Digital A1 convertido para `.pem` (ou `.pfx`).

## Configuração do Ambiente

1. **Certificado Digital:**
   Coloque o seu arquivo de certificado dentro da pasta segura do Laravel:
   `storage/app/certificados/certificado.pem`

2. **Variáveis de Ambiente (`.env`):**
   Copie o arquivo `.env.example` para `.env` e adicione as credenciais do Sicoob no final do arquivo:
   
   ```env
    APP_NAME="Api Sicoob"
    APP_KEY=
    APP_DEBUG=true
    APP_ENV=local
    APP_URL=http://localhost:9001

    CACHE_DRIVER=redis
    QUEUE_CONNECTION=redis
    SESSION_DRIVER=redis

    REDIS_HOST=redis
    REDIS_PASSWORD=null
    REDIS_PORT=6379

    SICOOB_CLIENT_ID="seu_client_id_aqui"
    SICOOB_TOKEN_URL="url_de_geracao_do_access_token_aqui"
    SICOOB_PIX_URL="url_base_da_api_pix_aqui"
    SICOOB_CERT_PASSWORD="senha_do_certificado_se_houver"
   ```

## Como Subir e Rodar o Projeto

Como o ambiente é baseado em Docker, todos os comandos devem ser executados na raiz do projeto, onde o `docker-compose.yml` está localizado.

1. **Construir e iniciar os contêineres em segundo plano:**
   ```bash
   docker compose up -d --build
   ```

2. **Instalar as dependências do Laravel via Composer (dentro do contêiner `app`):**
   ```bash
   docker compose exec app composer install
   ```

## Acessando o Sistema

Com os contêineres rodando, o servidor Nginx estará mapeando a aplicação para a porta 9001 da sua máquina.

* **Página de Pagamento (QR Code):**
  Acesse no seu navegador: `http://localhost:9001`


## Comandos Úteis do Artisan

Qualquer comando do Laravel deve ser executado injetando a instrução para dentro do serviço `app` (o contêiner do PHP).

**Registrar o Webhook no Banco:**
Para que o Sicoob saiba para onde enviar o aviso de pagamento, rode o comando abaixo informando a URL pública do seu sistema:

```bash
docker compose exec app php artisan sicoob:webhook [https://sua-url-publica.com.br/api/pix/webhook](https://sua-url-publica.com.br/api/pix/webhook)
```
*(Nota: Para testes locais, utilize uma ferramenta como o Ngrok para expor a porta 9001 e gerar uma URL pública temporária).*

**Ler os Logs de Pagamento (Webhook):**
Como a aplicação é *stateless*, os pagamentos confirmados estarão no log do Laravel. Você pode visualizar em tempo real rodando:

```bash
docker compose exec app tail -f storage/logs/laravel.log
```
