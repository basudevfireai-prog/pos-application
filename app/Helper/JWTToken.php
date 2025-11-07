<?php

namespace App\Helper;

use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTToken {
    public static function createToken($userEmail, $userID) {

        $key = env("JWT_KEY");
        $payload = [
            'iss' => 'laravel-token', // Issuer
            'iat' => time(), // Issued at
            'exp' => time() + 60*60, // Expiration time
            'userEmail' => $userEmail,
            'userID' => $userID,
        ];

        $token = JWT::encode($payload, $key, 'HS256');

        return $token;
    }

    public static function verifyToken($token): string|object {

        try{
            if(!$token){
                return 'unauthorized';
            }else{
                $key = env('JWT_KEY');
                $decode = JWT::decode($token, new Key($key, 'HS256'));
                return $decode;
            }

        }catch(Exception $e){
            return 'unauthorized';
        }

    }

    public static function passwordResetToken($userEmail, $userID) {

        $key = env("JWT_KEY");
        $payload = [
            'iss' => 'laravel-token', // Issuer
            'iat' => time(), // Issued at
            'exp' => time() + 60*20, // Expiration time
            'userEmail' => $userEmail,
            'userID' => '0',
        ];

        $token = JWT::encode($payload, $key, 'HS256');

        return $token;
    }
}
