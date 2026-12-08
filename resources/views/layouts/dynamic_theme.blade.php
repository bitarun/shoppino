@php
    $rawColor = getSetting('brand_color');
    $hasCustomBrandColor = is_string($rawColor) && preg_match('/^#[0-9a-fA-F]{6}$/', trim($rawColor)) && strtolower(trim($rawColor)) !== '#6844f0';
    $brandHex = (is_string($rawColor) && preg_match('/^#[0-9a-fA-F]{6}$/', trim($rawColor))) ? strtolower(trim($rawColor)) : '#6844f0';

    $r = hexdec(substr($brandHex, 1, 2));
    $g = hexdec(substr($brandHex, 3, 2));
    $b = hexdec(substr($brandHex, 5, 2));

    // Convert RGB -> HSL to generate a full harmonious light-to-dark palette (50..900)
    $rn = $r / 255;
    $gn = $g / 255;
    $bn = $b / 255;
    $maxC = max($rn, $gn, $bn);
    $minC = min($rn, $gn, $bn);
    $delta = $maxC - $minC;

    $h = 0;
    if ($delta > 0) {
        if ($maxC === $rn) {
            $h = 60 * fmod((($gn - $bn) / $delta), 6);
        } elseif ($maxC === $gn) {
            $h = 60 * ((($bn - $rn) / $delta) + 2);
        } else {
            $h = 60 * ((($rn - $gn) / $delta) + 4);
        }
    }
    if ($h < 0) {
        $h += 360;
    }

    $l = ($maxC + $minC) / 2;
    $s = ($delta == 0) ? 0 : ($delta / (1 - abs(2 * $l - 1)));

    $hslToHex = function ($hue, $sat, $light) {
        $hue = fmod(max(0, $hue), 360);
        $sat = max(0, min(1, $sat));
        $light = max(0, min(1, $light));

        $c = (1 - abs(2 * $light - 1)) * $sat;
        $x = $c * (1 - abs(fmod($hue / 60, 2) - 1));
        $m = $light - $c / 2;

        if ($hue < 60) { [$r1, $g1, $b1] = [$c, $x, 0]; }
        elseif ($hue < 120) { [$r1, $g1, $b1] = [$x, $c, 0]; }
        elseif ($hue < 180) { [$r1, $g1, $b1] = [0, $c, $x]; }
        elseif ($hue < 240) { [$r1, $g1, $b1] = [0, $x, $c]; }
        elseif ($hue < 300) { [$r1, $g1, $b1] = [$x, 0, $c]; }
        else { [$r1, $g1, $b1] = [$c, 0, $x]; }

        $rr = (int) round(($r1 + $m) * 255);
        $gg = (int) round(($g1 + $m) * 255);
        $bb = (int) round(($b1 + $m) * 255);

        return sprintf('#%02x%02x%02x', max(0, min(255, $rr)), max(0, min(255, $gg)), max(0, min(255, $bb)));
    };

    $satBoost = min(1, max(0.35, $s * 1.05));
    $shades = [
        '50'  => $hslToHex($h, min(1, $satBoost * 0.85), 0.96),
        '100' => $hslToHex($h, min(1, $satBoost * 0.90), 0.91),
        '200' => $hslToHex($h, min(1, $satBoost * 0.95), 0.83),
        '300' => $hslToHex($h, $satBoost, 0.72),
        '400' => $hslToHex($h, $satBoost, 0.61),
        '500' => $hslToHex($h, $satBoost, 0.52),
        '600' => $brandHex,
        '700' => $hslToHex($h, $satBoost, max(0.14, $l * 0.80)),
        '800' => $hslToHex($h, $satBoost, max(0.10, $l * 0.64)),
        '900' => $hslToHex($h, $satBoost, max(0.07, $l * 0.48)),
    ];

    $hexToRgb = function ($hexStr) {
        $clean = ltrim($hexStr, '#');
        return hexdec(substr($clean, 0, 2)) . ' ' . hexdec(substr($clean, 2, 2)) . ' ' . hexdec(substr($clean, 4, 2));
    };
@endphp

@if($hasCustomBrandColor)
<style id="shopino-dynamic-palette">
    :root,
    .sp,
    .adm {
        --brand-50: {{ $shades['50'] }};
        --brand-100: {{ $shades['100'] }};
        --brand-200: {{ $shades['200'] }};
        --brand-300: {{ $shades['300'] }};
        --brand-400: {{ $shades['400'] }};
        --brand-500: {{ $shades['500'] }};
        --brand-600: {{ $shades['600'] }};
        --brand-700: {{ $shades['700'] }};
        --brand-800: {{ $shades['800'] }};
        --brand-900: {{ $shades['900'] }};

        --brand-50-rgb: {{ $hexToRgb($shades['50']) }};
        --brand-100-rgb: {{ $hexToRgb($shades['100']) }};
        --brand-200-rgb: {{ $hexToRgb($shades['200']) }};
        --brand-300-rgb: {{ $hexToRgb($shades['300']) }};
        --brand-400-rgb: {{ $hexToRgb($shades['400']) }};
        --brand-500-rgb: {{ $hexToRgb($shades['500']) }};
        --brand-600-rgb: {{ $hexToRgb($shades['600']) }};
        --brand-700-rgb: {{ $hexToRgb($shades['700']) }};
        --brand-800-rgb: {{ $hexToRgb($shades['800']) }};
        --brand-900-rgb: {{ $hexToRgb($shades['900']) }};
    }

    /* پنل مدیریت: همگام‌سازی کامل متغیرهای طیف رنگ و المان‌های مستقیم */
    .adm {
        --b50: var(--brand-50);
        --b100: var(--brand-100);
        --b200: var(--brand-200);
        --b300: var(--brand-300);
        --b400: var(--brand-400);
        --b500: var(--brand-500);
        --b600: var(--brand-600);
        --b700: var(--brand-700);
        --b800: var(--brand-800);
    }

    .adm .modal .btn-primary,
    .adm .select2-container--default .select2-results__option--highlighted[aria-selected],
    .adm .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background: var(--brand-600) !important;
        color: #ffffff !important;
    }

    .adm .modal .form-control:focus {
        border-color: var(--brand-500) !important;
        box-shadow: 0 0 0 4px var(--brand-100) !important;
    }

    /* سایدبار پنل مدیریت: آیتم فعال (متن، آیکون و پس‌زمینه) */
    .adm-nav li.active > a {
        background-color: var(--brand-50) !important;
        color: var(--brand-700) !important;
        font-weight: 700 !important;
    }
    .adm-nav li.active > a svg,
    .adm-nav li.active > a i {
        color: var(--brand-600) !important;
        stroke: var(--brand-600) !important;
    }
    .adm-nav a:hover {
        color: var(--brand-700) !important;
    }
    .adm-avatar {
        background: linear-gradient(135deg, var(--brand-500), var(--brand-700)) !important;
    }

    /* فرانت‌اند: بازتعریف کلاس‌های Tailwind برند و گرادیان‌ها با طیف خودکار */
    .sp :focus-visible {
        outline-color: var(--brand-500);
    }

    .bg-brand-50 { background-color: rgb(var(--brand-50-rgb) / var(--tw-bg-opacity, 1)) !important; }
    .bg-brand-100 { background-color: rgb(var(--brand-100-rgb) / var(--tw-bg-opacity, 1)) !important; }
    .bg-brand-500 { background-color: rgb(var(--brand-500-rgb) / var(--tw-bg-opacity, 1)) !important; }
    .bg-brand-600 { background-color: rgb(var(--brand-600-rgb) / var(--tw-bg-opacity, 1)) !important; }

    .text-brand-200 { color: rgb(var(--brand-200-rgb) / var(--tw-text-opacity, 1)) !important; }
    .text-brand-300 { color: rgb(var(--brand-300-rgb) / var(--tw-text-opacity, 1)) !important; }
    .text-brand-500 { color: rgb(var(--brand-500-rgb) / var(--tw-text-opacity, 1)) !important; }
    .text-brand-600 { color: rgb(var(--brand-600-rgb) / var(--tw-text-opacity, 1)) !important; }
    .text-brand-700 { color: rgb(var(--brand-700-rgb) / var(--tw-text-opacity, 1)) !important; }
    .text-brand-800 { color: rgb(var(--brand-800-rgb) / var(--tw-text-opacity, 1)) !important; }

    .border-brand-200 { border-color: rgb(var(--brand-200-rgb) / var(--tw-border-opacity, 1)) !important; }
    .border-brand-500 { border-color: rgb(var(--brand-500-rgb) / var(--tw-border-opacity, 1)) !important; }
    .border-brand-600 { border-color: rgb(var(--brand-600-rgb) / var(--tw-border-opacity, 1)) !important; }
    .border-t-brand-600 { border-top-color: rgb(var(--brand-600-rgb) / var(--tw-border-opacity, 1)) !important; }

    .ring-brand-100 { --tw-ring-color: rgb(var(--brand-100-rgb) / var(--tw-ring-opacity, 1)) !important; }
    .ring-brand-500 { --tw-ring-color: rgb(var(--brand-500-rgb) / var(--tw-ring-opacity, 1)) !important; }
    .accent-brand-600 { accent-color: var(--brand-600) !important; }

    .from-brand-50 {
        --tw-gradient-from: var(--brand-50) var(--tw-gradient-from-position) !important;
        --tw-gradient-to: rgba({{ $r }}, {{ $g }}, {{ $b }}, 0) var(--tw-gradient-to-position) !important;
        --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to) !important;
    }
    .from-brand-50\/60 {
        --tw-gradient-from: rgba({{ $r }}, {{ $g }}, {{ $b }}, 0.08) var(--tw-gradient-from-position) !important;
        --tw-gradient-to: rgba({{ $r }}, {{ $g }}, {{ $b }}, 0) var(--tw-gradient-to-position) !important;
        --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to) !important;
    }
    .from-brand-500 {
        --tw-gradient-from: var(--brand-500) var(--tw-gradient-from-position) !important;
        --tw-gradient-to: rgba({{ $r }}, {{ $g }}, {{ $b }}, 0) var(--tw-gradient-to-position) !important;
        --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to) !important;
    }
    .from-brand-600 {
        --tw-gradient-from: var(--brand-600) var(--tw-gradient-from-position) !important;
        --tw-gradient-to: rgba({{ $r }}, {{ $g }}, {{ $b }}, 0) var(--tw-gradient-to-position) !important;
        --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to) !important;
    }
    .via-brand-800 {
        --tw-gradient-to: rgba({{ $r }}, {{ $g }}, {{ $b }}, 0) var(--tw-gradient-to-position) !important;
        --tw-gradient-stops: var(--tw-gradient-from), var(--brand-800) var(--tw-gradient-via-position), var(--tw-gradient-to) !important;
    }
    .to-brand-800 {
        --tw-gradient-to: var(--brand-800) var(--tw-gradient-to-position) !important;
    }

    /* کادر اسلایدر محصولات شگفت‌انگیز: طیف از رنگ برند به سمت مشکی/تیره (نه سفید) */
    section[data-carousel].from-brand-600.to-ink-900,
    .from-brand-600.via-brand-800.to-ink-900 {
        background-image: linear-gradient(to left, {{ $shades['600'] }} 0%, {{ $shades['800'] }} 48%, #151826 100%) !important;
    }

    /* آیکون فلش منو و زیرمنوی کاربر در هدر هنگام هاور */
    #category-bar .cat-item:hover > a svg,
    #category-bar .cat-item:focus-within > a svg,
    #cat-more:hover > button svg,
    #cat-more:focus-within > button svg,
    header .group:hover > #account-trigger,
    header .group:focus-within > #account-trigger,
    header .group:hover > #account-trigger svg,
    header .group:focus-within > #account-trigger svg {
        color: var(--brand-700) !important;
    }

    header .group:hover > #account-trigger,
    header .group:focus-within > #account-trigger {
        background-color: var(--brand-50) !important;
    }

    /* سایه کارت محصولات و مقالات/اخبار هنگام هاور */
    .hover\:shadow-lift:hover,
    .shadow-lift {
        --tw-shadow: 0 2px 4px rgba(21, 24, 38, .05), 0 18px 40px -16px rgba({{ $r }}, {{ $g }}, {{ $b }}, .32) !important;
        box-shadow: 0 2px 4px rgba(21, 24, 38, .05), 0 18px 40px -16px rgba({{ $r }}, {{ $g }}, {{ $b }}, .32) !important;
    }

    /* دکمه‌های sp-btn-primary و sp-btn-ghost و اسلایدر محدوده قیمت */
    .sp-btn-primary {
        background-color: var(--brand-600) !important;
        border-color: var(--brand-600) !important;
        color: #ffffff !important;
    }
    .sp-btn-primary:hover {
        background-color: var(--brand-700) !important;
        border-color: var(--brand-700) !important;
    }
    .sp-btn-ghost {
        background-color: var(--brand-50) !important;
        color: var(--brand-700) !important;
    }
    .sp-btn-ghost:hover {
        background-color: var(--brand-100) !important;
    }
    .sp-range::-webkit-slider-thumb {
        border-color: var(--brand-600) !important;
    }
    .sp-range::-moz-range-thumb {
        border-color: var(--brand-600) !important;
    }
    #range-fill {
        background-color: var(--brand-500) !important;
    }

    /* پروفایل کاربری: تب فعال و پوشه انتخاب‌شده در علاقه‌مندی‌ها */
    .sp .profile-tab:hover {
        color: var(--brand-700) !important;
    }
    .sp .profile-tab.active {
        border-bottom-color: var(--brand-600) !important;
        color: var(--brand-700) !important;
    }
    .sp .folder-item.active .folder-link {
        background-color: var(--brand-50) !important;
        color: var(--brand-700) !important;
        box-shadow: 0 0 0 2px var(--brand-600) !important;
    }

    .hover\:bg-brand-50:hover { background-color: rgb(var(--brand-50-rgb) / var(--tw-bg-opacity, 1)) !important; }
    .hover\:bg-brand-500:hover { background-color: rgb(var(--brand-500-rgb) / var(--tw-bg-opacity, 1)) !important; }
    .hover\:bg-brand-600:hover { background-color: rgb(var(--brand-600-rgb) / var(--tw-bg-opacity, 1)) !important; }
    .hover\:bg-brand-700:hover { background-color: rgb(var(--brand-700-rgb) / var(--tw-bg-opacity, 1)) !important; }
    .hover\:text-brand-300:hover { color: rgb(var(--brand-300-rgb) / var(--tw-text-opacity, 1)) !important; }
    .hover\:text-brand-700:hover { color: rgb(var(--brand-700-rgb) / var(--tw-text-opacity, 1)) !important; }
    .hover\:text-brand-800:hover { color: rgb(var(--brand-800-rgb) / var(--tw-text-opacity, 1)) !important; }
    .hover\:border-brand-300:hover { border-color: rgb(var(--brand-300-rgb) / var(--tw-border-opacity, 1)) !important; }
    .hover\:border-brand-400:hover { border-color: rgb(var(--brand-400-rgb) / var(--tw-border-opacity, 1)) !important; }
    .focus\:ring-brand-400:focus { --tw-ring-color: rgb(var(--brand-400-rgb) / var(--tw-ring-opacity, 1)) !important; }
    .focus-within\:ring-brand-400:focus-within { --tw-ring-color: rgb(var(--brand-400-rgb) / var(--tw-ring-opacity, 1)) !important; }
    .peer:checked ~ .peer-checked\:bg-brand-600 { background-color: rgb(var(--brand-600-rgb) / var(--tw-bg-opacity, 1)) !important; }

    /* SweetAlert2 & المان‌های خاص اسلایدر، هیرو و تب‌های صفحه محصول */
    .swal2-styled.swal2-confirm { background: var(--brand-600) !important; }
    .swal2-styled:focus { box-shadow: 0 0 0 3px rgba({{ $r }}, {{ $g }}, {{ $b }}, 0.3) !important; }
    .swal2-timer-progress-bar { background: var(--brand-600) !important; }

    .hero-poster:hover { box-shadow: 0 2px 4px rgba(20, 16, 40, .08), 0 18px 36px -14px rgba({{ $r }}, {{ $g }}, {{ $b }}, .45) !important; }
    .hero-poster-empty { border-color: var(--brand-200) !important; background: linear-gradient(135deg, var(--brand-50) 0%, var(--brand-100) 100%) !important; color: var(--brand-600) !important; }
    #slider [data-slider-tab].bg-brand-50::after { background: var(--brand-600) !important; }

    .sp .tab-item:hover { color: var(--brand-700) !important; }
    .sp .tab-item.active { border-bottom-color: var(--brand-600) !important; color: var(--brand-700) !important; }
</style>
@endif
