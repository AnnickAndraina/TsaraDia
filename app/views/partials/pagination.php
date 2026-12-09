<?php
$currentPage = (int)$pgRes['page'];
$pages = (int)$pgRes['pages'];
$total = (int)$pgRes['total'];
$from = $total === 0 ? 0 : ($currentPage - 1) * (int)$pgRes['parPage'] + 1;
$to = $from === 0 ? 0 : $from + count($pgRes['rows']) - 1;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mt-4 gap-2">
  <p class="text-muted mb-0">Affichage de <?= $from ?> à <?= $to ?> sur <?= $total ?> <?= h($pgLabel) ?></p>

  <?php if ($pages > 1):
    $start = max(1, $currentPage - 2);
    $end = min($pages, $currentPage + 2);
  ?>
  <nav aria-label="Pagination des <?= h($pgLabel) ?>">
    <ul class="pagination mb-0">
      <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= h($pgLink(['page' => max(1, $currentPage - 1)])) ?>"
           <?= $currentPage <= 1 ? 'tabindex="-1" aria-disabled="true"' : '' ?>>Précédent</a>
      </li>

      <?php if ($start > 1): ?>
        <li class="page-item"><a class="page-link" href="<?= h($pgLink(['page' => 1])) ?>">1</a></li>
        <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link">…</span></li><?php endif; ?>
      <?php endif; ?>

      <?php for ($i = $start; $i <= $end; $i++): ?>
        <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
          <a class="page-link" href="<?= h($pgLink(['page' => $i])) ?>"
             <?= $i === $currentPage ? 'aria-current="page"' : '' ?>><?= $i ?></a>
        </li>
      <?php endfor; ?>

      <?php if ($end < $pages): ?>
        <?php if ($end < $pages - 1): ?><li class="page-item disabled"><span class="page-link">…</span></li><?php endif; ?>
        <li class="page-item"><a class="page-link" href="<?= h($pgLink(['page' => $pages])) ?>"><?= $pages ?></a></li>
      <?php endif; ?>

      <li class="page-item <?= $currentPage >= $pages ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= h($pgLink(['page' => min($pages, $currentPage + 1)])) ?>"
           <?= $currentPage >= $pages ? 'tabindex="-1" aria-disabled="true"' : '' ?>>Suivant</a>
      </li>
    </ul>
  </nav>
  <?php endif; ?>
</div>
