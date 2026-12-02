<?php
$pageTitle = 'Fonctionnalités | NovaBank';
$pageStylesheets = ['features.css'];
$activePage = 'features';
require __DIR__ . '/../../views/layout/header.php';

$features = [
    'Inscription / Connexion',
    'Tableau de bord',
    'Comptes',
    'Virements',
    'Historique',
    'Marché boursier',
    'Achat / Vente',
    'Graphiques en direct',
    'Favoris',
    'Portefeuille / Investissements',
    'Classement (Top 10)',
    'Multi-devises (USD / CAD)',
    'Mode sombre / clair',
    'Paramètres / suppression de compte',
    'Mode Noël',
];
?>

<main class="features-page">
    <section class="features-hero" aria-labelledby="features-title">
        <span class="features-eyebrow">NovaBank en un coup d’œil</span>
        <h1 id="features-title">Toutes les <span>fonctionnalités</span></h1>
        <p>Les outils essentiels pour gérer votre compte et découvrir l’investissement, réunis au même endroit.</p>
    </section>

    <section class="features-list" aria-label="Fonctionnalités de NovaBank">
        <?php foreach ($features as $index => $feature): ?>
            <article class="feature-item">
                <span class="feature-number" aria-hidden="true"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <h2><?= htmlspecialchars($feature, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h2>
            </article>
        <?php endforeach; ?>
    </section>

    <div class="features-actions">
        <a class="features-back-link" href="index.php">Retour à l’accueil</a>
        <a class="features-primary-link" href="<?= !empty($_SESSION['user']) ? 'index.php' : 'index.php?action=registerPage' ?>">
            <?= !empty($_SESSION['user']) ? 'Accéder au tableau de bord' : 'Commencer gratuitement' ?>
        </a>
    </div>
</main>

<?php require __DIR__ . '/../../views/layout/footer.php'; ?>
