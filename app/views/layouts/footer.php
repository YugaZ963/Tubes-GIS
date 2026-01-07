            </main>
            </div>
            </div>

            <!-- Footer -->
            <footer class="footer mt-auto py-3 bg-light text-center">
              <div class="container">
                <span class="text-muted">© <?= date('Y') ?> <?= APP_NAME ?> - Sistem Informasi Geografis untuk Optimasi Rantai Pasok</span>
              </div>
            </footer>

            <!-- Custom JavaScript -->
            <script src="<?= BASE_URL ?>/js/script.js"></script>
            <script>
              // JavaScript untuk toggle sidebar
              document.addEventListener('DOMContentLoaded', function() {
                const sidebarToggle = document.querySelector('.sidebar-toggle');
                const sidebar = document.querySelector('.sidebar');

                if (sidebarToggle) {
                  sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                  });
                }
              });
            </script>

            <!-- Halaman spesifik JavaScript -->
            <?php if (isset($pageScript)) echo $pageScript; ?>
            </body>

            </html>