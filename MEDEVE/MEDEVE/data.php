<?php
session_start();

$usuarios = [
    [
        "usuario" => "cliente",
        "senha" => "123",
        "perfil" => "cliente"
    ],
    [
        "usuario" => "empresa",
        "senha" => "123",
        "perfil" => "empresa"
    ],
    [
        "usuario" => "admin",
        "senha" => "123",
        "perfil" => "proprietario"
    ]
];

$contas_dir = 'data';
if (is_dir($contas_dir)) {
    if (file_exists($contas_dir . '/contas.json')) {
        $contas = json_decode(file_get_contents($contas_dir . '/contas.json'), true) ?: [];
    } else {
        $contas = [
            ["id" => 1, "descricao" => "Mensalidade", "valor" => 200.00, "tipo" => "Receber"],
            ["id" => 2, "descricao" => "Conta de Luz", "valor" => 120.00, "tipo" => "Pagar"]
        ];
    }
} else {
    $contas = [];
}
$GLOBALS['contas'] = &$contas;
$GLOBALS['usuarios'] = $usuarios;

function gerarId() {
    global $contas;
    return count($contas) + 1;
}
?>


