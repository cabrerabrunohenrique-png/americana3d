<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['erro' => 'Metodo nao permitido']);
    exit;
}

$accessToken = getenv('MP_ACCESS_TOKEN') ?: 'APP_USR-1367513480153519-123114-e8b2718b25231cd910e38ab3b0b57895-2558911192';
$webhookSecret = getenv('MP_WEBHOOK_SECRET') ?: '6e821d1c3b8f8df9c738d034854ccffea57d47af72364190ff922ae6a99d96e2';

$rawBody = file_get_contents('php://input') ?: '';
$payload = json_decode($rawBody, true) ?: [];

file_put_contents(
    __DIR__ . '/webhook_mp.log',
    date('c') . " | RECEBIDO | id={$dataId} | body={$rawBody}\n",
    FILE_APPEND
);

$dataId = (string) ($_GET['data.id'] ?? $_GET['data_id'] ?? $payload['data']['id'] ?? '');
$xSignature = (string) ($_SERVER['HTTP_X_SIGNATURE'] ?? '');
$xRequestId = (string) ($_SERVER['HTTP_X_REQUEST_ID'] ?? '');

if ($dataId === '') {
    http_response_code(400);
    echo json_encode(['erro' => 'data.id ausente']);
    exit;
}

$ts = '';
$v1 = '';
foreach (explode(',', $xSignature) as $parte) {
    $par = explode('=', trim($parte), 2);
    if (count($par) === 2) {
        if ($par[0] === 'ts') {
            $ts = trim($par[1]);
        } elseif ($par[0] === 'v1') {
            $v1 = trim($par[1]);
        }
    }
}

if ($webhookSecret !== '' && $webhookSecret !== 'COLE_SUA_ASSINATURA_SECRETA_DO_PAINEL') {
    if ($ts === '' || $v1 === '') {
        http_response_code(401);
        echo json_encode(['erro' => 'Assinatura ausente']);
        exit;
    }

    $idManifest = ctype_alnum($dataId) ? strtolower($dataId) : $dataId;
    $manifest = "id:{$idManifest};request-id:{$xRequestId};ts:{$ts};";
    $hashCalculado = hash_hmac('sha256', $manifest, $webhookSecret);

    if (!hash_equals($hashCalculado, $v1)) {
        http_response_code(401);
        echo json_encode(['erro' => 'Assinatura invalida']);
        exit;
    }
}

    $ch = curl_init('https://mercadopago.com' . rawurlencode($dataId));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 12,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer {$accessToken}",
            'Content-Type: application/json',
        ],
    ]);


$resposta = curl_exec($ch);
$httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200 && is_string($resposta)) {
    $order = json_decode($resposta, true);
    $status = (string) ($order['status'] ?? '');
    $referencia = (string) ($order['external_reference'] ?? '');

    if ($status === 'processed') {
        // Atualize aqui seu banco de dados usando $referencia e $dataId
    }

    file_put_contents(
        __DIR__ . '/webhook_mp.log',
        date('c') . " | id={$dataId} | ref={$referencia} | status={$status}\n",
        FILE_APPEND
    );
}

http_response_code(200);
echo json_encode(['recebido' => true]);
