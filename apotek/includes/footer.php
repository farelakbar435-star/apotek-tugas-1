<?php // includes/footer.php ?>
</main>
<footer class="footer">
    <p>&copy; 2026 Apotek Sehat Mandiri | Kelompok 7 | Pemrograman Web - Universitas Indo Global Mandiri</p>
</footer>
<script>
document.querySelectorAll('.btn-hapus').forEach((btn) => {
    btn.addEventListener('click', (event) => {
        if (!confirm('Yakin ingin menghapus data ini?')) {
            event.preventDefault();
        }
    });
});

setTimeout(() => {
    document.querySelectorAll('.alert').forEach((el) => {
        el.style.display = 'none';
    });
}, 4000);
</script>
</body>
</html>
