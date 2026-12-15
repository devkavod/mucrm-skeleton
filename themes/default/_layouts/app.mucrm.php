<?php
$locale = \MUCRM\engine\support\translator::get_locale();
$htmlLang = str_replace('_', '-', $locale);
$flash = flash_message();
?>
<!DOCTYPE html>
<html lang="<?= e($htmlLang) ?>">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>" />
    <meta name="description" content="<?= e(description()) ?>" />
    <title><?= e(title()) ?></title>

    <link rel="icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: #0b0f17;
            color: #cbd5e1;
            line-height: 1.6;
        }
        a { color: #60a5fa; text-decoration: none; }
        a:hover { text-decoration: underline; }
        code {
            font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
            font-size: .875em;
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 4px;
            padding: 1px 6px;
            color: #e2e8f0;
        }
        .flash {
            position: fixed;
            top: 16px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 50;
            max-width: min(420px, calc(100vw - 32px));
            padding: 12px 16px;
            border-radius: 8px;
            border: 1px solid;
            font-size: .875rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .35);
        }
        .flash-success { border-color: #14532d; background: #052e16; color: #bbf7d0; }
        .flash-error { border-color: #7f1d1d; background: #450a0a; color: #fecaca; }
        .flash-warning { border-color: #78350f; background: #451a03; color: #fde68a; }
        .flash-info { border-color: #1e3a8a; background: #172554; color: #bfdbfe; }
    </style>

    <?= stack_styles() ?>
</head>

<body>
    <?php if ($flash): ?>
        <div
            class="flash flash-<?= e($flash['type'] ?? 'info') ?>"
            role="<?= ($flash['type'] ?? '') === 'error' ? 'alert' : 'status' ?>"
        >
            <?= e((string) ($flash['message'] ?? '')) ?>
        </div>
    <?php endif; ?>

    <?= $content ?? '' ?>

    <?= stack_scripts() ?>
</body>

</html>
