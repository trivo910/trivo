<?php

namespace App\Services\Content;

class ScoreRing
{
    public function render(int $score): string
    {
        $score = max(0, min(100, $score));
        // Render at four times the output resolution, then downsample for smooth edges.
        $image = imagecreatetruecolor(1600, 1600);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        imagefill($image, 0, 0, imagecolorallocatealpha($image, 255, 255, 255, 127));
        imagealphablending($image, true);
        $rgb = $score >= 90 ? [12, 171, 95] : ($score >= 50 ? [240, 145, 29] : [222, 47, 47]);
        $tint = imagecolorallocate($image, ...array_map(fn ($v) => (int) round(255 - (255 - $v) * .10), $rgb));
        $track = imagecolorallocate($image, ...array_map(fn ($v) => (int) round(255 - (255 - $v) * .22), $rgb));
        $color = imagecolorallocate($image, ...$rgb);
        imagefilledellipse($image, 800, 800, 1520, 1520, $track);
        if ($score === 100) imagefilledellipse($image, 800, 800, 1520, 1520, $color);
        elseif ($score > 0) imagefilledarc($image, 800, 800, 1520, 1520, 270, 270 + (int) round($score * 3.6), $color, IMG_ARC_PIE);
        imagefilledellipse($image, 800, 800, 1360, 1360, $tint);
        $font = base_path('vendor/dompdf/dompdf/lib/fonts/DejaVuSans.ttf');
        $text = (string) $score;
        $box = imagettfbbox(312, 0, $font, $text);
        imagettftext($image, 312, 0, (int) ((1600 - ($box[2] - $box[0])) / 2), (int) ((1600 - ($box[7] - $box[1])) / 2 - $box[1]), $color, $font, $text);
        $output = imagecreatetruecolor(400, 400);
        imagealphablending($output, false);
        imagesavealpha($output, true);
        imagefill($output, 0, 0, imagecolorallocatealpha($output, 255, 255, 255, 127));
        imagecopyresampled($output, $image, 0, 0, 0, 0, 400, 400, 1600, 1600);
        ob_start();
        imagepng($output);
        $png = ob_get_clean();
        imagedestroy($image);
        imagedestroy($output);

        return 'data:image/png;base64,'.base64_encode($png);
    }
}
