<?php

function escortCardMeta($img, $index = 0)
{
    $hasAge = !empty($img['age']);
    $hash = crc32(isset($img['id']) ? $img['id'] : (string) $index);

    return array(
        'available' => true,
        'video' => ($hash % 3) === 0,
        'verified' => isset($img['verified']) ? $img['verified'] : false,
        'vip' => isset($img['vip']) ? $img['vip'] : false,
    );
}

function renderEscortCard($img, $index = 0, $forceVip = false)
{
    $title = htmlspecialchars($img['title'] ?: 'İsimsiz');
    $age = !empty($img['age']) ? ' - ' . htmlspecialchars($img['age']) . ' yaş' : '';
    $district = isset($img['district']) ? htmlspecialchars($img['district']) : 'İstanbul';
    $meta = escortCardMeta($img, $index);
    $isVip = $forceVip || $meta['vip'];
    $cardClass = 'escort-card' . ($isVip ? ' escort-card-vip' : '');
    $clicks = isset($img['clicks']) ? $img['clicks'] : 0;
    
    // SEO-optimized alt text
    $altText = $title . ' escort ' . $district . ' - ' . ($isVip ? 'VIP ' : '') . 'profil';
    ?>
    <a href="profile.php?id=<?= urlencode($img['id']) ?>" class="<?= $cardClass ?>" data-description="<?= htmlspecialchars(isset($img['description']) ? $img['description'] : '') ?>">
        <div class="escort-card-media">
            <img src="uploads/<?= htmlspecialchars($img['filename']) ?>" alt="<?= $altText ?>" loading="lazy">

            <?php if ($meta['verified']): ?>
                <span class="escort-badge escort-badge-verified escort-badge-top-left" title="Doğrulanmış">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                </span>
            <?php endif; ?>

            <?php if ($isVip): ?>
                <span class="escort-badge escort-badge-vip-top">VIP</span>
            <?php endif; ?>

        </div>

        <div class="escort-card-body">
            <h3 class="escort-card-name">
                <?= $title ?>
            </h3>
            <p class="escort-card-location"><?= $district ?><?= $age ?></p>
            <p class="escort-card-clicks">👁 <?= $clicks ?> baxış</p>
        </div>
    </a>
    <?php
}

function renderEscortCardEmpty($label = 'Yakında')
{
    ?>
    <article class="escort-card escort-card-empty">
        <div class="escort-card-media escort-card-media-empty">
            <span><?= htmlspecialchars($label) ?></span>
        </div>
        <div class="escort-card-body">
            <h3 class="escort-card-name escort-card-name-muted"><?= htmlspecialchars($label) ?></h3>
            <p class="escort-card-location">Escort · İstanbul</p>
        </div>
    </article>
    <?php
}

function renderAgencyCard($name, $filename = null, $vip = true)
{
    ?>
    <article class="agency-card">
        <div class="agency-card-media<?= $filename ? '' : ' agency-card-media-empty' ?>">
            <?php if ($filename): ?>
                <img src="uploads/<?= htmlspecialchars($filename) ?>" alt="<?= htmlspecialchars($name) ?>" loading="lazy">
            <?php else: ?>
                <span>Yakında</span>
            <?php endif; ?>

            <?php if ($vip): ?>
                <span class="escort-badge escort-badge-crown agency-crown" title="VIP">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm2.7-2h8.6l.9-5.4-2.1 2.2L12 8l-3.1 2.8-2.1-2.2L7.7 14z"/></svg>
                </span>
            <?php endif; ?>
        </div>
        <h3 class="agency-card-name"><?= htmlspecialchars($name) ?></h3>
    </article>
    <?php
}
