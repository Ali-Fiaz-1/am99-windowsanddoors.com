<?php defined("ROOT_PATH") or exit;

/** Round country-flag badge (inline SVG, no external file). */
function flag_svg(string $code, string $class = 'h-7 w-7'): string
{
    $star = function (float $cx, float $cy, float $r, float $rot = -90): string {
        $p = [];
        for ($i = 0; $i < 10; $i++) {
            $rr = $i % 2 ? $r * 0.4 : $r;
            $a = deg2rad($rot + $i * 36);
            $p[] = round($cx + $rr * cos($a), 2) . ',' . round($cy + $rr * sin($a), 2);
        }
        return '<polygon points="' . implode(' ', $p) . '"/>';
    };
    $body = match ($code) {
        'DE' => '<rect width="24" height="8" fill="#111"/><rect width="24" height="8" y="8" fill="#DD0000"/><rect width="24" height="8" y="16" fill="#FFCE00"/>',
        'BE' => '<rect width="8" height="24" fill="#111"/><rect width="8" height="24" x="8" fill="#FDDA24"/><rect width="8" height="24" x="16" fill="#EF3340"/>',
        'IT' => '<rect width="8" height="24" fill="#009246"/><rect width="8" height="24" x="8" fill="#F4F5F0"/><rect width="8" height="24" x="16" fill="#CE2B37"/>',
        'TR' => '<rect width="24" height="24" fill="#E30A17"/><circle cx="10" cy="12" r="5.2" fill="#fff"/><circle cx="11.5" cy="12" r="4.2" fill="#E30A17"/><g fill="#fff">' . $star(15.2, 12, 2.4) . '</g>',
        'CN' => '<rect width="24" height="24" fill="#DE2910"/><g fill="#FFDE00">' . $star(7, 7.5, 3.6) . $star(12.5, 3.6, 1.1, -70) . $star(14.4, 6, 1.1, -40) . $star(14.4, 9, 1.1, -10) . $star(12.5, 11.3, 1.1, 20) . '</g>',
        default => '<rect width="24" height="24" fill="#888"/>',
    };
    $id = 'fc' . $code . mt_rand(100, 999);
    return '<svg viewBox="0 0 24 24" class="' . $class . ' shrink-0 rounded-full ring-1 ring-white/30 shadow-[0_2px_8px_rgba(0,0,0,.4)]" role="img" aria-label="' . $code . ' flag"><clipPath id="' . $id . '"><circle cx="12" cy="12" r="12"/></clipPath><g clip-path="url(#' . $id . ')">' . $body . '</g></svg>';
}
