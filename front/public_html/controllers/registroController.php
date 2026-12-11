<?php
require_once __DIR__ . '/../../../backend/config/config.php';
require_once __DIR__ . '/../../../backend/helpers/helpers.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        die("Acesso negado!");
    }

    $data = json_decode(file_get_contents('php://input'), true);
    $name = $data['nome'] ?? null;
    $pass = $data['senha'] ?? null;
    $passConfirm = $data['confirmarSenha'] ?? null;
    $ocupation = $data['tipo'] ?? null;
    $registrationDataTime = date("Y-m-d H:i:s");

    if ($name === null || $pass === null || $passConfirm === null || $ocupation === null) {
        throwError("parametros nulos...");
    }

    $ocupationWhiteList = [
        'administrador',
        'usuario',
        'lider',
        'organizacao'
    ];

    if (!in_array($ocupation, $ocupationWhiteList)) {
        throwError("O ocupação não existe...");
    }

    if ($pass != $passConfirm) {
        throwError("A senhas estão divergentes...");
        exit;
    }

    $safePass = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "SELECT COUNT(1) as countUsers FROM adm_usuarios WHERE usuario_nome = ?";
    $userData = select($sql, [$name]);

    if (array_key_exists('erro', $userData)) {
        throwError($userData['erro'], $userData['codigo']);
    }

    if ($userData[0]['countUsers'] > 0) {
        throwError("Ja existe um usuario com o mesmo nome cadastrado...");
    }

    $sql = "INSERT INTO adm_usuarios(usuarios_nome,usuarios_senha,flagTipoUsuario,dataCadastro) VALUES(?,?,?,?)";
    $rowsAffected = query($sql, [$name, $safePass, $ocupation, $registrationDataTime]);

    if ($rowsAffected === 0) {
        throwError("Não foi possivel criar nova linha de registro...");
    }

    sendResponse([
        'success' => true,
        'message' => "Usuario criado com sucesso."
    ]);
} catch (Exception $e) {
    sendResponse([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
