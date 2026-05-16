<?php $pager->setSurroundCount(2); ?>

<nav style="display:flex; gap:4px; align-items:center;">
    <?php if ($pager->hasPrevious()): ?>
    <a href="<?= $pager->getPrevious() ?>"
        style="padding:5px 10px; border:0.5px solid #d1d5db; border-radius:6px; font-size:12px; color:#374151; text-decoration:none; display:flex; align-items:center;">
        <i class="ti ti-chevron-left" style="font-size:13px;"></i>
    </a>
    <?php endif; ?>

    <?php foreach ($pager->links() as $link): ?>
    <a href="<?= $link['uri'] ?>"
        style="padding:5px 10px; border:0.5px solid <?= $link['active'] ? '#185FA5' : '#d1d5db' ?>; border-radius:6px; font-size:12px; color:<?= $link['active'] ? '#fff' : '#374151' ?>; background:<?= $link['active'] ? '#185FA5' : '#fff' ?>; text-decoration:none;">
        <?= $link['title'] ?>
    </a>
    <?php endforeach; ?>

    <?php if ($pager->hasNext()): ?>
    <a href="<?= $pager->getNext() ?>"
        style="padding:5px 10px; border:0.5px solid #d1d5db; border-radius:6px; font-size:12px; color:#374151; text-decoration:none; display:flex; align-items:center;">
        <i class="ti ti-chevron-right" style="font-size:13px;"></i>
    </a>
    <?php endif; ?>
</nav>