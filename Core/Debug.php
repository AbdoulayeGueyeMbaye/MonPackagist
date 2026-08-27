<?php

namespace App\Core;

class Debuger {

    public function debug(string $data) : Debuger {
        echo "<pre>";
        var_dump($data);
        echo "</pre>";
        die();
    }
}

?>