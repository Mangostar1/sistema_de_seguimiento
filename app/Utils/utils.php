<?php

class Utils{

    public static function encryptParameter($simple_string)
    {
        $ciphering = "AES-128-CTR";
        $iv_length = openssl_cipher_iv_length($ciphering);
        $options = 0;
        $encryption_iv = '1234342312323512';
        $encryption_key = "gfd23f23fasfasfsdgsadffed2ASd3f23fasdfadf13f23fadefaesf";
        $simple_string = $simple_string;
        $encryption = base64_encode(base64_encode(base64_encode(openssl_encrypt($simple_string, $ciphering,
            $encryption_key, $options, $encryption_iv))));
        return $encryption;
    }

    public static function decryptParameter($encryption)
    {
        $decryption_iv = '1234342312323512';
        $decryption_key = "gfd23f23fasfasfsdgsadffed2ASd3f23fasdfadf13f23fadefaesf";
        $ciphering = "AES-128-CTR";
        $options = 0;
        //$encryption = $encryption;
        $encryption = base64_decode(base64_decode(base64_decode($encryption)));
        $decryption = openssl_decrypt($encryption, $ciphering, $decryption_key, $options, $decryption_iv);
        //$decryption =  explode("@", $decryption);
        return $decryption;
    }
}