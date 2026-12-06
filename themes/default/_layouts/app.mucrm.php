<!DOCTYPE html>
<html lang="pt-BR">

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
    </style>

    <?= stack_styles() ?>
</head>

<body>
    <?= $content ?? '' ?>

    <?= stack_scripts() ?>
</body>

</html>
