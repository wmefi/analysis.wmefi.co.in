<?php

namespace App\Traits;

trait Token {

    public function encodeId($id) {
        $str = '0123456789abcdef';
        $rand = rand(1, 9);
        $token = md5($id) . $id . substr(str_shuffle($str), 0, $rand);
        $token[1] = $rand;
        return $token;
    }

}  