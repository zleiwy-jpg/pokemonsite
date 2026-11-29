<?php
function renderBreadcrumbs($currentPage = 'Ana Sayfa', $currentUrl = '') {
    $baseUrl = rtrim(SITE_BASE_URL, '/');
    ?>
    <nav aria-label="Breadcrumb" class="breadcrumbs">
        <ol itemscope itemtype="https://schema.org/BreadcrumbList">
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a href="<?= $baseUrl ?>/" itemprop="item">
                    <span itemprop="name">Ana Sayfa</span>
                </a>
                <meta itemprop="position" content="1">
            </li>
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <span itemprop="name"><?= htmlspecialchars($currentPage) ?></span>
                <meta itemprop="position" content="2">
            </li>
        </ol>
    </nav>
    <?php
}
?>
