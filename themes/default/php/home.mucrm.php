<?php $framework = \Composer\InstalledVersions::getPrettyVersion('devkavod/mucrm-framework'); ?>

<main style="width: 100%; max-width: 640px;">
    <img src="<?= e(src('images/logo.png')) ?>" alt="MUCRM Game Framework" style="width: 280px; max-width: 100%; display: block; margin-bottom: 32px;" />

    <h1 style="margin: 0 0 8px; font-size: 1.5rem; color: #f8fafc;">Sua aplicação MUCRM está funcionando.</h1>
    <p style="margin: 0 0 32px; color: #94a3b8;">
        MUCRM Framework <?= e((string) $framework) ?> instalado em <code>vendor/</code>.
    </p>

    <h2 style="margin: 0 0 12px; font-size: 1rem; color: #f8fafc;">Próximos passos</h2>
    <ol style="margin: 0 0 32px; padding-left: 20px;">
        <li>Configure o banco e o e-mail em <code>config/system.php</code>.</li>
        <li>Crie as tabelas: <code>php mucrm migrate</code>.</li>
        <li>Adicione rotas em <code>routes/web.php</code> e handlers em <code>app/http/</code>.</li>
        <li>Edite esta página em <code>themes/default/php/home.mucrm.php</code>.</li>
    </ol>

    <p style="margin: 0; font-size: .875rem; color: #64748b;">
        Documentação: <a href="https://mucrm.com.br/docs" target="_blank" rel="noopener">mucrm.com.br/docs</a>
    </p>
</main>
