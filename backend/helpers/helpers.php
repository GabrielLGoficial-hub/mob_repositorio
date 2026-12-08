<?php
if (!function_exists('sendResponse')) {
    function sendResponse(string $message)
    {
        $formatedMessage = toUTF8($message);
        echo json_encode($formatedMessage, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_QUOT);
    }
}

if (!function_exists('toUTF8')) {
    function toUTF8(mixed $data)
    {
        if (is_array($data)) {
            $encoding = array_map('mb_detect_encoding', $data);
            return array_map(fn($v) => mb_convert_encoding($v, 'UTF-8', $encoding), $data);
        } else {
            $encoding = mb_detect_encoding($data);
            return mb_convert_encoding($data, 'UTF-8', $encoding);
        }
    }
}

if (!function_exists('throwError')) {
    function throwError(string $message, int $code = 500)
    {
        $formatedMessage = toUTF8($message);
        throw new Exception($formatedMessage, $code);
    }
}
