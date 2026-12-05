<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<section class="section-pad"><div class="container"><p class="eyebrow mb-1">Area Admin</p><h2><?= esc($title) ?></h2><div class="detail-card mt-4"><div class="table-responsive"><table class="table align-middle"><thead><tr><?php foreach($headers as $h): ?><th><?= esc($h) ?></th><?php endforeach ?></tr></thead><tbody><?php foreach($rows as $row): ?><tr><?php foreach(array_values($row) as $value): ?><td><?= esc((string)$value) ?></td><?php endforeach ?></tr><?php endforeach ?></tbody></table></div></div></div></section>
<?= $this->endSection() ?>
