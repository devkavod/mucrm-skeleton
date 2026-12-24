<?php
$framework = \Composer\InstalledVersions::getPrettyVersion('devkavod/mucrm-framework');
?>

<main style="width: 100%; max-width: 640px;">
    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 32px;">
        <img src="<?= e(src('images/icon.png')) ?>" alt="" width="48" height="48" />
        <span style="font-size: 1.5rem; font-weight: 700; color: #f8fafc;">MUCRM</span>
    </div>

    <h1 style="margin: 0 0 8px; font-size: 1.5rem; color: #f8fafc;"><?= e(__('app.tagline')) ?></h1>
    <p style="margin: 0 0 32px; color: #94a3b8;">
        <?= e(__('app.powered_by', ['version' => (string) $framework])) ?> —
        <?= e(__('app.name')) ?>
    </p>

    <h2 style="margin: 0 0 12px; font-size: 1rem; color: #f8fafc;"><?= e(__('app.next_steps')) ?></h2>
    <ol style="margin: 0 0 32px; padding-left: 20px;">
        <li>Configure o banco, o cache e o e-mail no <code>.env</code>.</li>
        <li>Crie as tabelas: <code>php mucrm migrate</code>.</li>
        <li>Adicione rotas em <code>routes/web.php</code> e handlers em <code>app/http/</code>.</li>
        <li>Edite esta página em <code>themes/default/home.mucrm.php</code>.</li>
    </ol>

    <p style="margin: 0; font-size: .875rem; color: #64748b;">
        <?= e(__('app.docs')) ?>:
        <a href="https://mucrm.com.br/docs" target="_blank" rel="noopener">mucrm.com.br/docs</a>
    </p>
</main>
