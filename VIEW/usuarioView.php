<?php
class UsuarioView {
    public function redirect($url){
        header("Location: $url");
        exit;
    }

    public function sendResponse($data, $statusCode=200){
        http_response_code($statusCode);
        echo json_encode($data);
    }
}
