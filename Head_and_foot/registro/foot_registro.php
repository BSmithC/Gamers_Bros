<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script para mostrar/ocultar el campo de clave de administrador
        document.getElementById('showAdminPass').addEventListener('change', function() {
            const adminPassContainer = document.getElementById('adminPassContainer');
            if (this.checked) {
                adminPassContainer.classList.remove('d-none');
            } else {
                adminPassContainer.classList.add('d-none');
                document.getElementById('adminpass').value = ''; // Limpia el campo cuando se oculta
            }
        });
    </script>
</body>
</html>