<?php
/**
 * Menú Sidebar - ERP-CR
 * Generado desde configuración
 */
?>
<ul class="nav-list">
    <?php foreach (getMenuItems() as $item): ?>
        <?php if (isset($item['separator'])): ?>
            <li class="nav-separator"></li>
        <?php elseif (isset($item['header'])): ?>
            <li class="nav-header"><?= e($item['header']) ?></li>
        <?php else: ?>
            <li class="nav-item">
                <a href="<?= url($item['url']) ?>" class="nav-link <?= isActiveMenu($item['url']) ?>">
                    <span class="nav-icon"><?= e($item['icon'] ?? '●') ?></span>
                    <span class="nav-text"><?= e($item['label']) ?></span>
                    <?php if (isset($item['badge'])): ?>
                        <span class="nav-badge"><?= e($item['badge']) ?></span>
                    <?php endif; ?>
                </a>
            </li>
        <?php endif; ?>
    <?php endforeach; ?>
</ul>

<?php
// Funciones helper para el menú
function getMenuItems() {
    return require APP_PATH . '/app/config/menu.php';
}

function isActiveMenu($url) {
    $current = $_GET['modulo'] ?? 'dashboard';
    $current = rtrim($current, '/');
    $url = rtrim($url, '/');
    
    if ($current === $url) return 'active';
    if (strpos($current, $url) === 0 && $url !== 'dashboard') return 'active';
    
    return '';
}
?>