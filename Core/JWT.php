<?php

namespace Core;

class JWT{
    private string $secret;

    public function __construct(string $secret)
    {
        $this->secret = $secret;
    }
    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    private function base64UrlDecode(string $data): string|false
    {
        $pad = 4 - (strlen($data) % 4);
        if($pad < 4){
            $data .= str_repeat('=', $pad);
        }
        return base64_decode(strtr($data, '-_', '+/'));
    }
    public function encode($payload): string
    {
        $header = ['alg' => 'HS256', 'typ' => 'JWT'];
        $headerEncoded = $this->base64UrlEncode(json_encode($header));
        $payloadEncoded = $this->base64UrlEncode(json_encode($payload));
        $signature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", $this->secret, true);
        $signatureEncoded = $this->base64UrlEncode($signature);
        return "$headerEncoded.$payloadEncoded.$signatureEncoded";
    }
    public function decode(string $jwt): ?array
    {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) return null;
        
        [$headerEncoded, $payloadEncoded, $signatureEncoded] = $parts;

        $signature = $this->base64UrlDecode($signatureEncoded);
        if ($signature === false) return null;

        $validSignature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", $this->secret, true);
        if (!hash_equals($signature, $validSignature)) return null;

        $payloadJson = $this->base64UrlDecode($payloadEncoded);
        if ($payloadJson === false) return null;

        $payload = json_decode($payloadJson, true);
        if (!is_array($payload)) return null;

        if (isset($payload['exp']) && time() > $payload['exp']) return null;

        return $payload;
    }
}