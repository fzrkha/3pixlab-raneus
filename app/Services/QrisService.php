<?php

namespace App\Services;

use InvalidArgumentException;

class QrisService
{
    /**
     * Parse string EMVCo TLV menjadi array [tag => value]
     */
    public static function parseTlv(string $payload): array
    {
        $payload = trim($payload);
        $tags = [];
        $index = 0;
        $length = strlen($payload);

        while ($index < $length) {
            if ($index + 4 > $length) {
                throw new InvalidArgumentException('Format TLV QRIS tidak lengkap.');
            }

            $tag = substr($payload, $index, 2);
            $lenStr = substr($payload, $index + 2, 2);

            if (!ctype_digit($lenStr)) {
                throw new InvalidArgumentException("Panjang tag {$tag} pada QRIS tidak valid.");
            }

            $valLen = (int) $lenStr;
            $index += 4;

            if ($index + $valLen > $length) {
                throw new InvalidArgumentException("Nilai tag {$tag} melebihi panjang payload QRIS.");
            }

            $value = substr($payload, $index, $valLen);
            $tags[$tag] = $value;
            $index += $valLen;
        }

        return $tags;
    }

    /**
     * Susun kembali array [tag => value] menjadi string EMVCo TLV
     */
    public static function buildTlv(array $tags): string
    {
        $result = '';
        foreach ($tags as $tag => $value) {
            $tagStr = str_pad((string) $tag, 2, '0', STR_PAD_LEFT);
            $valStr = (string) $value;
            $lenStr = str_pad((string) strlen($valStr), 2, '0', STR_PAD_LEFT);
            $result .= $tagStr . $lenStr . $valStr;
        }
        return $result;
    }

    /**
     * Validasi format QRIS EMVCo & ekstrak nama/kota merchant
     */
    public static function validateAndExtractInfo(string $staticPayload): array
    {
        $staticPayload = trim($staticPayload);

        if (!str_starts_with($staticPayload, '000201')) {
            throw new InvalidArgumentException('Kode bukan format QRIS standar (harus diawali 000201).');
        }

        $tags = self::parseTlv($staticPayload);

        if (!isset($tags['58']) || $tags['58'] !== 'ID') {
            throw new InvalidArgumentException('Kode negara pada QRIS harus Indonesia (5802ID).');
        }

        if (!isset($tags['53']) || $tags['53'] !== '360') {
            throw new InvalidArgumentException('Mata uang pada QRIS harus Rupiah (5303360).');
        }

        if (isset($tags['63'])) {
            $withoutCrc = substr($staticPayload, 0, -4);
            $expectedCrc = self::calculateCrc16($withoutCrc);
            if (strtoupper($tags['63']) !== $expectedCrc) {
                throw new InvalidArgumentException('Checksum CRC16 QRIS tidak valid. Pastikan gambar QRIS jelas dan tidak terpotong.');
            }
        }

        return [
            'merchant_name' => $tags['59'] ?? 'Merchant QRIS',
            'merchant_city' => $tags['60'] ?? 'Indonesia',
        ];
    }

    /**
     * Konversi QRIS Statis menjadi QRIS Dinamis dengan nominal DP (Rupiah)
     */
    public static function convertStaticToDynamic(string $staticPayload, int $amount): string
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Nominal transaksi harus lebih dari 0.');
        }

        $tags = self::parseTlv($staticPayload);

        // Hapus tag CRC lama (63)
        unset($tags['63']);

        // Ubah Point of Initiation Method: 11 (Statis) -> 12 (Dinamis)
        $tags['01'] = '12';

        // Sisipkan / perbarui Tag 54 (Transaction Amount) sesuai urutan tag EMVCo
        $orderedTags = [];
        $amountInserted = false;
        $amountStr = (string) $amount;

        foreach ($tags as $tag => $value) {
            if ($tag === '54') {
                $orderedTags['54'] = $amountStr;
                $amountInserted = true;
                continue;
            }

            if (!$amountInserted && (int) $tag > 54) {
                $orderedTags['54'] = $amountStr;
                $amountInserted = true;
            }

            $orderedTags[$tag] = $value;
        }

        if (!$amountInserted) {
            $orderedTags['54'] = $amountStr;
        }

        $payloadWithoutCrc = self::buildTlv($orderedTags) . '6304';
        $crc = self::calculateCrc16($payloadWithoutCrc);

        return $payloadWithoutCrc . $crc;
    }

    /**
     * Hitung CRC16-CCITT-FALSE sesuai spesifikasi EMVCo QRIS
     */
    public static function calculateCrc16(string $str): string
    {
        $crc = 0xFFFF;
        $strlen = strlen($str);

        for ($c = 0; $c < $strlen; $c++) {
            $crc ^= ord($str[$c]) << 8;
            for ($i = 0; $i < 8; $i++) {
                if ($crc & 0x8000) {
                    $crc = ($crc << 1) ^ 0x1021;
                } else {
                    $crc = $crc << 1;
                }
            }
        }

        $hex = $crc & 0xFFFF;
        return strtoupper(str_pad(dechex($hex), 4, '0', STR_PAD_LEFT));
    }
}