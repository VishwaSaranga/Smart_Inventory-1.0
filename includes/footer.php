    </div> <!-- End Container -->
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmDeletion(event) {
            if (!confirm("Are you sure you want to delete this product? This action cannot be undone.")) {
                event.preventDefault();
            }
        }
    </script>
</body>
</html>
