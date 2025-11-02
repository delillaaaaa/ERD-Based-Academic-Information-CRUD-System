<style>
    /* ===== SIDEBAR STYLING ===== */
    .app-sidebar {
        background: linear-gradient(135deg, #c6cef7aa); /* transparan lembut */
        backdrop-filter: blur(15px);
        border-right: 1px solid #19485F;
        min-height: 100vh;
        transition: all 0.3s ease;
        box-shadow: 0 0 25px rgba(0,0,0,0.08);
    }

    /* Logo dan nama brand */
    .brand-link {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 10px;
        padding: 20px;
        text-decoration: none;
        color: #333;
    }

    .brand-image {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .brand-text {
        font-weight: 700;
        font-size: 1.3rem;
        color: #333;
        letter-spacing: 1px;
    }

    /* Menu Utama */
    .sidebar-menu {
        padding-left: 0;
        list-style: none;
        margin-top: 10px;
    }

    .nav-item {
        position: relative;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        border-radius: 12px;
        margin: 5px 10px;
        color: #333;
        font-weight: 500;
        transition: all 0.25s ease;
    }

    .nav-link i {
        font-size: 1.2rem;
        color: #5b5b5b;
        transition: all 0.25s ease;
    }

    /* Efek hover elegan */
    .nav-link:hover {
        background: rgba(255, 255, 255, 0.6);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transform: translateX(5px);
        color: #19485F;
    }

    .nav-link:hover i {
        color: #19485F;
        transform: scale(1.15);
    }

    /* Aktif menu */

    .nav-link.active i {
        color: #fff;
    }

    /* Submenu (treeview) */
    .nav-treeview {
        margin-left: 15px;
        border-left: 2px solid rgba(255,255,255,0.2);
        padding-left: 10px;
        transition: all 0.3s ease;
    }

    .nav-treeview .nav-link {
        background: transparent;
        color: #444;
        font-size: 0.95rem;
    }

    .nav-treeview .nav-link:hover {
        background: rgba(255, 255, 255, 0.4);
        color: #19485F;
    }

    /* Panah menu */
    .nav-arrow {
        margin-left: auto;
        transition: transform 0.3s ease;
    }

    .menu-open > .nav-link .nav-arrow {
        transform: rotate(90deg);
    }
</style>

<aside class="app-sidebar shadow">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <a href="index.php?page=beranda" class="brand-link">
            <img src="./assets/img/letmiting.jpg" alt="Logo" class="brand-image" />
            <span class="brand-text">SIAKAD</span>
        </a>
    </div>
    <!--end::Sidebar Brand-->

    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation">
                <!-- Beranda -->
                <li class="nav-item">
                    <a href="index.php?page=beranda" class="nav-link active">
                        <i class="bi bi-house"></i>
                        <p>Beranda</p>
                    </a>
                </li>

                <!-- Data Master -->
                <li class="nav-item menu-open">
                    <a href="#" class="nav-link">
                        <i class="bi bi-database"></i>
                        <p>Data Master</p>
                        <i class="nav-arrow bi bi-chevron-right"></i>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="index.php?page=dosen_tampil" class="nav-link">
                                <i class="bi bi-person-badge"></i>
                                <p>Dosen</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="index.php?page=mahasiswa_tampil" class="nav-link">
                                <i class="bi bi-people"></i>
                                <p>Mahasiswa</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="index.php?page=krs_tampil" class="nav-link">
                                <i class="bi bi-clipboard-check"></i>
                                <p>KRS</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="index.php?page=matkul_tampil" class="nav-link">
                                <i class="bi bi-journal-text"></i>
                                <p>Mata Kuliah</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
</aside>
