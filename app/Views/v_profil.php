<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<h3>Profil Pengguna</h3>
<ul>
    <li><strong>Username:</strong> <?= session()->get('username') ?></li>
    <li><strong>Role:</strong> <?= session()->get('role') ?></li>
    <li><strong>Email:</strong> <?= session()->get('email') ?></li>
    <li><strong>Waktu Login:</strong> <?= session()->get('waktu_login') ?></li>
    <li><strong>Status Login:</strong> <?= session()->get('status') ?></li>
</ul>

<?= $this->endSection() ?>