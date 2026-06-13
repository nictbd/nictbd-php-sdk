<?php

namespace Nictbd;

class Signature
{
    public static function generate(
        string $storeId,
        string $tranId,
        string $amount,
        string $secretKey
    ): string {
        $rawString = $storeId . '|' . $tranId . '|' . $amount;

        return hash_hmac(
            'sha256',
            $rawString,
            $secretKey
        );
    }

    public static function verifyWebhook(
        string $tranId,
        string $amount,
        string $status,
        string $signature,
        string $secretKey
    ): bool {
        $rawString = $tranId . '|' . $amount . '|' . $status;

        $expected = hash_hmac(
            'sha256',
            $rawString,
            $secretKey
        );

        return hash_equals($expected, $signature);
    }

    public static function generateVerifySignature(
        string $storeId,
        string $tranId,
        string $secretKey
    ): string {
        $rawString = $storeId . '|' . $tranId;

        return hash_hmac(
            'sha256',
            $rawString,
            $secretKey
        );
    }
}
