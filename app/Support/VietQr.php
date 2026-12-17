<?php

namespace App\Support;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class VietQr
{
    /**
     * Danh sách ngân hàng hỗ trợ VietQR (NAPAS 247): mã BIN => tên hiển thị.
     *
     * @var array<string, string>
     */
    public const BANKS = [
        '970436' => 'Vietcombank',
        '970415' => 'VietinBank',
        '970418' => 'BIDV',
        '970405' => 'Agribank',
        '970407' => 'Techcombank',
        '970422' => 'MB Bank',
        '970416' => 'ACB',
        '970403' => 'Sacombank',
        '970432' => 'VPBank',
        '970423' => 'TPBank',
        '970441' => 'VIB',
        '970437' => 'HDBank',
        '970443' => 'SHB',
        '970440' => 'SeABank',
        '970426' => 'MSB',
        '970431' => 'Eximbank',
        '970448' => 'OCB',
        '970449' => 'LPBank',
        '970428' => 'Nam A Bank',
        '970409' => 'Bac A Bank',
        '970412' => 'PVcomBank',
        '970425' => 'ABBank',
        '970427' => 'VietABank',
        '970438' => 'BaoVietBank',
        '970429' => 'SCB',
        '970400' => 'SaigonBank',
        '970419' => 'NCB',
        '970452' => 'KienlongBank',
        '970454' => 'BVBank',
        '970446' => 'Co-opBank',
        '970430' => 'PGBank',
        '970433' => 'VietBank',
    ];

    /**
     * Chuỗi dữ liệu VietQR (EMVCo) để ngân hàng quét ra đúng tài khoản nhận.
     */
    public static function payload(string $bin, string $accountNumber, ?string $accountName = null, ?string $note = null): string
    {
        $bin = preg_replace('/\D+/', '', $bin) ?? '';
        $accountNumber = preg_replace('/\s+/', '', $accountNumber) ?? '';

        $merchant = self::tlv('00', 'A000000727')
            .self::tlv('01', self::tlv('00', $bin).self::tlv('01', $accountNumber))
            .self::tlv('02', 'QRIBFTTA');

        $payload = self::tlv('00', '01')
            .self::tlv('01', '11')
            .self::tlv('38', $merchant)
            .self::tlv('53', '704')
            .self::tlv('58', 'VN');

        $name = self::ascii($accountName, 25);
        if ($name !== '') {
            $payload .= self::tlv('59', $name);
        }

        $memo = self::ascii($note, 25);
        if ($memo !== '') {
            $payload .= self::tlv('62', self::tlv('08', $memo));
        }

        $payload .= '6304';

        return $payload.self::crc16($payload);
    }

    /**
     * SVG mã QR cho chuỗi dữ liệu, có cache 1 ngày.
     */
    public static function svg(string $payload): string
    {
        if ($payload === '') {
            return '';
        }

        return (string) Cache::remember('vietqr.svg.'.md5($payload), now()->addDay(), function () use ($payload): string {
            try {
                $options = new QROptions([
                    'outputType' => QRCode::OUTPUT_MARKUP_SVG,
                    'outputBase64' => false,
                    'eccLevel' => EccLevel::M,
                    'addQuietzone' => true,
                    'quietzoneSize' => 2,
                    'svgAddXmlHeader' => false,
                ]);

                return (string) (new QRCode($options))->render($payload);
            } catch (\Throwable $e) {
                return '';
            }
        });
    }

    public static function bankName(?string $bin): string
    {
        return self::BANKS[(string) $bin] ?? 'Ngân hàng';
    }

    private static function tlv(string $id, string $value): string
    {
        return $id.str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT).$value;
    }

    /**
     * Bỏ dấu tiếng Việt, viết hoa, chỉ giữ chữ/số/khoảng trắng cho các trường EMVCo.
     */
    private static function ascii(?string $text, int $maxLength): string
    {
        $text = strtoupper(Str::ascii(trim((string) $text)));
        $text = preg_replace('/[^A-Z0-9 ]+/', ' ', $text) ?? '';
        $text = trim(preg_replace('/\s+/', ' ', $text) ?? '');

        return mb_substr($text, 0, $maxLength);
    }

    /**
     * CRC-16/CCITT-FALSE (poly 0x1021, init 0xFFFF) theo chuẩn EMVCo.
     */
    private static function crc16(string $data): string
    {
        $crc = 0xFFFF;
        $length = strlen($data);

        for ($i = 0; $i < $length; $i++) {
            $crc ^= ord($data[$i]) << 8;

            for ($j = 0; $j < 8; $j++) {
                $crc = ($crc & 0x8000) ? (($crc << 1) ^ 0x1021) : ($crc << 1);
                $crc &= 0xFFFF;
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }
}
