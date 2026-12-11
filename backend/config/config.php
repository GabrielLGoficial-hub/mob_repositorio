<?php
//modulo responsavel por criar as funcoes de conexao do banco
if (!function_exists('getSecret')) {
    function getSecret()
    {
        $caminhoSecret = __DIR__ . "/../../../.env";

        if (!file_exists($caminhoSecret)) {
            return false;
        }

        $conteudoSecret = file_get_contents($caminhoSecret);
        if (!$conteudoSecret) {
            return false;
        }

        $arraySecret = [];
        foreach (preg_split('/\r\n|\r|\n/', $conteudoSecret) as $conteudoSecret) {
            if (!isset($conteudoSecret[0]) && !isset($conteudoSecret[1])) {
                continue;
            }

            $partsSecret = explode("=", $conteudoSecret);
            if (count($partsSecret) !== 2) {
                continue;
            }

            $arraySecret[trim($partsSecret[0])] = trim($partsSecret[1]);
        }

        return [
            'host' => $arraySecret['HOST'],
            'user' => $arraySecret['USUARIO'],
            'pass' => $arraySecret['SENHA'],
            'banco' => $arraySecret['BANCO']
        ];
    }
}

if (!function_exists('conn')) {
    function conn()
    {
        try {
            echo print_r(getSecret());
            exit;
            return new PDO("mysql:host=" . getSecret()['host'] . ";dbname=" . getSecret()['banco'] . ";chaset=utf8;", getSecret()['user'], getSecret()['pass']);
        } catch (PDOException $e) {
            return ['erro' => $e->getMessage(), 'codigo' => $e->getCode()];
        }
    }
}

if (!function_exists('select')) {
    function select(string $sql, array $parametros = [])
    {
        try {
            $pdo = conn();
            if (is_array($pdo)) {
                return $pdo;
            }

            $stmt = $pdo->prepare($sql);
            $stmt->execute($parametros);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['erro' => $e->getMessage(), 'codigo' => $e->getCode()];
        }
    }
}

if (!function_exists('query')) {
    function query(string $sql, array $parametros = [])
    {
        try {
            $pdo = conn();
            $stmt = $pdo->prepare($sql);
            $stmt->execute($parametros);

            return $stmt->rowCount();
        } catch (PDOException $e) {
            return ['erro' => $e->getMessage(), 'codigo' => $e->getCode()];
        }
    }
}
