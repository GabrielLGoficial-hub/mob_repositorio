<?php
require_once __DIR__ . "/../config/config.php";

var_dump(getSecret());

$n = query("INSERT INTO adm_usuarios(usuario_nome,usuario_senha,flagTipoUsuario,dataCadastro)VALUES(?,?,?,?)", ['gabriel', 'teste', 'administrador', date('Y-m-d H:i:s')]);

echo print_r(select("SELECT * FROM adm_usuarios WHERE usuario_nome = ?", ['gabriel']));
