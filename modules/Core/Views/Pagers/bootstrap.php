<?php
$pager->setSurroundCount(10);
$allLinks = $pager->links();
$totalLinks = count($allLinks);
$maxButtons = 10;

if ($totalLinks > $maxButtons) {
    $activeIdx = 0;
    foreach ($allLinks as $idx => $lnk) {
        if (!empty($lnk['active'])) {
            $activeIdx = $idx;
            break;
        }
    }
    $startIdx = max(0, $activeIdx - intdiv($maxButtons, 2));
    if ($startIdx + $maxButtons > $totalLinks) {
        $startIdx = max(0, $totalLinks - $maxButtons);
    }
    $visibleLinks = array_slice($allLinks, $startIdx, $maxButtons);
} else {
    $visibleLinks = $allLinks;
}

$hasPrev = $pager->hasPreviousPage();
$hasNext = $pager->hasNextPage();
?>
<nav class="pager-plain" aria-label="Pagination">
  <a class="pager-plain-link <?= !$hasPrev ? 'is-disabled' : '' ?>"
     href="<?= $hasPrev ? $pager->getFirst() : 'javascript:void(0)' ?>"
     aria-label="First" title="Halaman Pertama">&laquo;&laquo;</a>
  <a class="pager-plain-link <?= !$hasPrev ? 'is-disabled' : '' ?>"
     href="<?= $hasPrev ? $pager->getPreviousPage() : 'javascript:void(0)' ?>"
     aria-label="Previous" title="Sebelumnya">&laquo;</a>

  <?php foreach ($visibleLinks as $link): ?>
    <a
      class="pager-plain-link <?= $link['active'] ? 'is-active' : '' ?>"
      href="<?= $link['uri'] ?>"
      <?= $link['active'] ? 'aria-current="page"' : '' ?>
    >
      <?= $link['title'] ?>
    </a>
  <?php endforeach ?>

  <a class="pager-plain-link <?= !$hasNext ? 'is-disabled' : '' ?>"
     href="<?= $hasNext ? $pager->getNextPage() : 'javascript:void(0)' ?>"
     aria-label="Next" title="Berikutnya">&raquo;</a>
  <a class="pager-plain-link <?= !$hasNext ? 'is-disabled' : '' ?>"
     href="<?= $hasNext ? $pager->getLast() : 'javascript:void(0)' ?>"
     aria-label="Last" title="Halaman Terakhir">&raquo;&raquo;</a>
</nav>

<style>
  .pager-plain {
    display: flex;
    justify-content: center;
    gap: .6rem;
    flex-wrap: wrap;
  }

  .pager-plain-link {
    color: var(--bs-primary);
    text-decoration: none;
    padding: .4rem .7rem;
    background: #f1f5f9;
    border: 1px solid #dbe3ec;
    border-radius: .5rem;
    line-height: 1.2;
    min-width: 2.1rem;
    text-align: center;
  }

  .pager-plain-link:hover {
    background: #e6edf5;
    color: var(--bs-primary);
    text-decoration: none;
  }

  .pager-plain-link.is-active {
    color: #fff;
    font-weight: 700;
    background: var(--bs-primary);
    border-color: var(--bs-primary);
    pointer-events: none;
  }

  .pager-plain-link.is-disabled {
    pointer-events: none;
    opacity: .55;
  }
</style>
