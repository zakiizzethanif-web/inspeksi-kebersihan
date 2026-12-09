</div>
<footer class="footer">
  <span>© <?= date('Y') ?> CleanTrack · Direktorat Jenderal Perhubungan Udara — Kementerian Perhubungan RI</span>
  <span>Sistem Pengawasan Kebersihan Bandar Udara</span>
</footer>

<nav class="mobile-bottom-nav" aria-label="Navigasi Mobile">
  <a class="<?= $current==='index.php'?'active':'' ?>" href="index.php">
    <span class="nav-ico">▦</span>
    <span class="nav-lbl">Dashboard</span>
  </a>
  <a class="<?= in_array($current,['checklist.php','save_checklist.php','detail.php'])?'active':'' ?>" href="checklist.php">
    <span class="nav-ico">☑</span>
    <span class="nav-lbl">Inspeksi</span>
  </a>
  <a class="<?= $current==='temuan.php'?'active':'' ?>" href="temuan.php">
    <span class="nav-ico">⚑</span>
    <span class="nav-lbl">Temuan</span>
  </a>
  <a class="<?= $current==='laporan.php'?'active':'' ?>" href="laporan.php">
    <span class="nav-ico">▥</span>
    <span class="nav-lbl">Laporan</span>
  </a>
</nav>
</main></div>
<script src="assets/app.js"></script>
</body></html>