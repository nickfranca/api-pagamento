<?php

return [
    'client_id'      => env('SICOOB_CLIENT_ID'),
    'client_secret'  => env('SICOOB_CLIENT_SECRET'),
    'base_url'       => env('SICOOB_BASE_URL', 'https://api.sicoob.com.br/pix-pagamentos/v2'),
    'auth_url'       => env('SICOOB_AUTH_URL', 'https://auth.sicoob.com.br/auth/realms/cooperado/protocol/openid-connect/token'),
    'cert_path'      => env('SICOOB_CERT_PATH', 'certs/certificado.pem'),
    'key_path'       => env('SICOOB_KEY_PATH', 'certs/certificado.key'),
    'cert_passphrase'=> env('SICOOB_CERT_PASSPHRASE', ''),
];
