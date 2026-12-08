<?php
if (!function_exists('setLogMessage')) {
    function setLogMessage(string $message, string $path)
    {
        try {
            createLoggerPath($path);
            $resource = createFile($path);

            if (is_array($resource)) {
                throw new Exception($resource['error'], $resource['code']);
            }
            if (!fwrite($resource, $message . PHP_EOL)) {
                throw new Exception("Não foi possivel escrever no arqquivo $path", 500);
            }
        } catch (Exception $e) {
            return [
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ];
        }
    }
}

if (!function_exists('createLoggerPath')) {
    function createLoggerPath(string $path)
    {
        if (!is_dir(dirname($path))) {
            @mkdir(dirname($path), recursive: true);
        }
    }
}

if (!function_exists('createFile')) {
    function createFile(string $path)
    {
        try {
            $resource = fopen($path, 'a+');

            if ($resource === false) {
                throw new Exception("Não foi possivel criar o arquivo $path");
            }
            return $resource;
        } catch (Exception $e) {
            return [
                'error' => $e->getMessage(),
                'code' => 500
            ];
        }
    }
}
