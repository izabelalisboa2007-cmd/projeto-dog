<?php
header('Content-Type: application/json');

$raca = isset($_GET['raca']) ? strtolower(trim($_GET['raca'])) : 'akita';

$url = "https://dog.ceo/api/breed/" . $raca . "/images/random";

$response = @file_get_contents($url);

if ($response === FALSE) {
    echo json_encode([
        'success' => false,
        'mensagem' => 'Raça não encontrada!'
    ]);
    exit;
}

$dados = json_decode($response, true);

if ($dados['status'] == 'success') {
    echo json_encode([
        'success' => true,
        'imagem' => $dados['message'],
        'raca' => ucfirst($raca)
    ]);
} else {
    echo json_encode(['success' => false, 'mensagem' => 'Erro na API']);
}