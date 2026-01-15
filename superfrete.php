<?php
header('Content-Type: application/json; charset=utf-8');

function json_exit($code, $data) {
  http_response_code($code);
  echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  exit;
}

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!is_array($data)) {
  json_exit(400, ["ok"=>false, "message"=>"Body inválido (JSON).", "raw"=>$raw]);
}

/* =========================
   CONFIG (MUDE SÓ ISSO)
========================= */
$TOKEN = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpYXQiOjE3Njc2NTc4ODcsInN1YiI6ImFzWDJleWk1M3VRQWpQaGNsZ2ZtamFYZEZTRTMifQ.PjPcs_efrBWjkjdco-hvy8pX9udzGsSxVEf9C4z0f1Y"; // <- 1) MUDE AQUI
$BASE_URL = "https://api.superfrete.com/api/v0/calculator"; // <- 2) sandbox
// $BASE_URL = "https://api.superfrete.com/api/v0/calculator"; // produção

/* =========================
   Normalização de CEP
========================= */
function cep_only($v) {
  if (is_array($v)) $v = $v["postal_code"] ?? "";
  return preg_replace('/\D/', '', (string)$v);
}

$from = cep_only($data["from"] ?? "");
$to   = cep_only($data["to"] ?? "");
$services = (string)($data["services"] ?? "1,2");
$options  = $data["options"] ?? [
  "own_hand" => false,
  "receipt" => false,
  "insurance_value" => 0,
  "use_insurance_value" => false
];

$products = $data["products"] ?? null;
$package  = $data["package"] ?? null;

if (strlen($from) !== 8 || strlen($to) !== 8) {
  json_exit(400, ["ok"=>false, "message"=>"CEP origem/destino inválido.", "from"=>$from, "to"=>$to]);
}

if ((!is_array($products) || !count($products)) && !is_array($package)) {
  json_exit(400, ["ok"=>false, "message"=>"Envie products[] (peso/dimensões) ou package."]);
}

$payload = [
  "from" => ["postal_code" => $from],
  "to"   => ["postal_code" => $to],
  "services" => $services,
  "options" => $options,
];

if (is_array($products) && count($products)) $payload["products"] = $products;
if (is_array($package)) $payload["package"] = $package;

$ch = curl_init($BASE_URL);
curl_setopt_array($ch, [
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_POST => true,
  CURLOPT_POSTFIELDS => json_encode($payload),
  CURLOPT_HTTPHEADER => [
    "Authorization: Bearer {$TOKEN}",
    "User-Agent: Superfrete (integracao@superfrete.com)", // recomendado pela própria SuperFrete :contentReference[oaicite:1]{index=1}
    "Accept: application/json",
    "Content-Type: application/json",
  ],
  CURLOPT_TIMEOUT => 30,
]);

$res = curl_exec($ch);
$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$err = curl_error($ch);
curl_close($ch);

if ($res === false) {
  json_exit(500, ["ok"=>false, "message"=>"Erro cURL", "curl_error"=>$err]);
}

$decoded = json_decode($res, true);
if ($decoded === null) {
  json_exit(500, ["ok"=>false, "message"=>"API não retornou JSON", "http"=>$http, "raw"=>$res]);
}

if ($http < 200 || $http >= 300) {
  // AQUI VAI O ERRO REAL PRA VOCÊ VER (token/cep/medidas)
  json_exit($http, ["ok"=>false, "message"=>"Erro na API SuperFrete", "http"=>$http, "api"=>$decoded]);
}

json_exit(200, ["ok"=>true, "api"=>$decoded]);
