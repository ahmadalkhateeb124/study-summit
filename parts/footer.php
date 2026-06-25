    <!-- Bootstrap Bundle JS -->
    <script src="<?= $base_url ?>assets/js/bootstrap.bundle.min.js"></script>
    <!-- Main JS File العام -->
    <script src="<?= $base_url ?>assets/js/main.js?time=<?= date('H:i') ?>"></script>
    <script>
        function change_language(lang) {
            document.cookie = "lang=" + lang + "; path=/";
            location.reload();
        }
    </script>
</body>
</html>