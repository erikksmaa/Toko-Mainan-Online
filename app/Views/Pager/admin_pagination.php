<?php
/**
 * CI4 PagerRenderer - VERIFIED methods from source:
 * - setSurroundCount(int)      → set pages window
 * - hasPreviousPage(): bool    → current > 1
 * - hasNextPage(): bool        → current < last_in_window (use getPageCount() for total)
 * - getPreviousPage(): ?string → URL of page current-1
 * - getNextPage(): ?string     → URL of page current+1
 * - getFirst(): string         → URL of page 1
 * - getLast(): string          → URL of last page
 * - links(): array             → [{uri, title, active}]
 * - getPageCount(): int        → total pages
 * - getCurrentPageNumber(): int → current page number
 * - getPerPageStart(): ?int    → first item index on page
 * - getPerPageEnd(): ?int      → last item index on page
 * - getTotal(): ?int           → total items
 */
$pager->setSurroundCount(2);
$totalPages  = $pager->getPageCount();
$currentPage = $pager->getCurrentPageNumber();
?>

<?php if ($totalPages > 1): ?>
<nav aria-label="Paginasi" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
    <div style="font-size:0.82rem;color:var(--text-muted);">
        Halaman <strong style="color:var(--dark);"><?= $currentPage ?></strong>
        dari <strong style="color:var(--dark);"><?= $totalPages ?></strong>
        <?php if ($pager->getPerPageStart() !== null): ?>
        &nbsp;&mdash;&nbsp; data ke <strong style="color:var(--dark);"><?= $pager->getPerPageStart() ?></strong>–<strong style="color:var(--dark);"><?= $pager->getPerPageEnd() ?></strong>
        <?php endif ?>
    </div>
    <ul style="display:flex;gap:4px;list-style:none;margin:0;padding:0;flex-wrap:wrap;">

        <?php if ($pager->hasPreviousPage()): ?>
        <li>
            <a href="<?= $pager->getPreviousPage() ?>"
               style="display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border:1.5px solid var(--border);border-radius:8px;font-size:0.82rem;color:var(--text);background:var(--body-bg);text-decoration:none;transition:all 0.15s;"
               onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)';"
               onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text)';">
                <i class="fa-solid fa-chevron-left" style="font-size:0.7rem;"></i>
            </a>
        </li>
        <?php endif ?>

        <?php foreach ($pager->links() as $link): ?>
        <li>
            <a href="<?= $link['uri'] ?>"
               style="display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 8px;border:1.5px solid <?= $link['active'] ? 'var(--primary)' : 'var(--border)' ?>;border-radius:8px;font-size:0.82rem;font-weight:<?= $link['active'] ? '700' : '500' ?>;color:<?= $link['active'] ? '#fff' : 'var(--text)' ?>;background:<?= $link['active'] ? 'var(--primary)' : 'var(--body-bg)' ?>;text-decoration:none;transition:all 0.15s;"
               <?php if (!$link['active']): ?>
               onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)';"
               onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text)';"
               <?php endif ?>>
                <?= $link['title'] ?>
            </a>
        </li>
        <?php endforeach ?>

        <?php if ($currentPage < $totalPages): ?>
        <li>
            <a href="<?= $pager->getNextPage() ?>"
               style="display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border:1.5px solid var(--border);border-radius:8px;font-size:0.82rem;color:var(--text);background:var(--body-bg);text-decoration:none;transition:all 0.15s;"
               onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)';"
               onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text)';">
                <i class="fa-solid fa-chevron-right" style="font-size:0.7rem;"></i>
            </a>
        </li>
        <?php endif ?>

    </ul>
</nav>
<?php endif ?>
