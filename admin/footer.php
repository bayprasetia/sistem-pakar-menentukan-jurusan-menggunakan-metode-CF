</main>
        </div> </div> <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            
            // Toggle Sidebar
            sidebar.classList.toggle('-translate-x-full');
            
            // Toggle Overlay
            if (sidebar.classList.contains('-translate-x-full')) {
                overlay.classList.add('hidden');
                document.body.style.overflow = 'auto'; // Mengizinkan scroll kembali
            } else {
                overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden'; // Mengunci scroll body saat sidebar buka
            }
        }
    </script>
</body>
</html>