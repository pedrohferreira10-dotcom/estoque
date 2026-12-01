<?php

// Carregando no inicio de todas as paginas
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/funcoes.php';

// Inicia a sessão com opções de segurança
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'lax',
    'use_strict_mode' => true,
]);

// Conexão PDO com Banco de Dados
$pdo = conectar();