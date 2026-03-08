<?php
if (!isset($is_homepage)) {
    $is_homepage = false;
}
?>

<footer id="footer" class="main-footer">
    <div class="footer-content">
        <div class="footer-col">
            <h3>MikroHub Semarang</h3>
            <p>Platform digital untuk UMKM kreatif karya mahasiswa Semarang.</p>
            <div class="social-icons">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
        </div>

        <?php if ($is_homepage): ?>
        <div class="footer-col">
            <h3>Menu Cepat</h3>
            <ul>
                <li><a href="about.php">Tentang Kami</a></li>
                <li><a href="team.php">Tim Pengembang</a></li>
                <li><a href="umkm_list.php">Daftar UMKM</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h3>Kontak</h3>
            <ul>
                <li><i class="fas fa-envelope"></i> microhub.smg@mail.com</li>
                <li><i class="fas fa-map-marker-alt"></i> Semarang, Jawa Tengah</li>
            </ul>
        </div>
        <?php else: ?>
        <div class="footer-col" style="width: 60%; text-align: right;">
            <h3>Navigasi</h3>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> </a></li>
            </ul>
        </div>
        <?php endif; ?>
    </div>
    <div class="footer-bottom">
        &copy; <?php echo date("Y"); ?> MikroHub Semarang Student. Time To Change.
    </div>
</footer>