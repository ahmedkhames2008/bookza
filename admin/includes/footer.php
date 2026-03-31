</main>

    <footer class="admin-footer">
        <div class="footer-line"></div>
        <p>© <?= date('Y') ?> BOOKZA | ARCHIVE MANAGEMENT SYSTEM | V 1.0</p>
    </footer>

    <style>
        .admin-footer {
            margin-top: auto;
            padding: 40px 20px;
            background: #050505;
            text-align: center;
            border-top: 1px solid rgba(212, 175, 55, 0.05);
        }
        .footer-line {
            width: 50px;
            height: 1px;
            background: var(--gold);
            margin: 0 auto 20px;
            opacity: 0.3;
        }
        .admin-footer p {
            color: #444;
            font-size: 0.65rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin: 0;
        }
        #sidebar {
            transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');

        if(sidebarToggle) {
            sidebarToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                sidebar.classList.toggle('active');
            });
        }

        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 992) {
                if (sidebar.classList.contains('active')) {
                    if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                        sidebar.classList.remove('active');
                    }
                }
            }
        });

        const currentUrl = window.location.href;
        const navLinks = document.querySelectorAll('.nav-item-admin');
        navLinks.forEach(link => {
            if (currentUrl.includes(link.getAttribute('href'))) {
                link.classList.add('active');
            }
        });
    </script>
</body>
</html>