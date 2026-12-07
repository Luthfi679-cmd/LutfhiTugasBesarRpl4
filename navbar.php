<?php
// Mengecek session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mengambil data session
$username = $_SESSION['username'] ?? 'User';
$nama = $_SESSION['nama'] ?? 'Admin';
$role = $_SESSION['role'] ?? '';
?>

<!doctype html>
<html lang="en">

<head>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">

        <a class="navbar-brand" href="#">Navbar</a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse"
             id="navbarSupportedContent">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <!-- HOME -->
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <?php if ($role === 'admin') { ?>

                    <!-- USER -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            User
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item"
                                   href="daftar_user.php">
                                    Daftar User
                                </a>
                            </li>

                            <li>
                                    Daftar User2
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item"
                                   href="form.php">
                                    Tambahkan User 1
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                   href="form2.php">
                                    Tambahkan User 2
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                   href="formall.php">
                                    Tambahkan User 3
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- SISWA -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            Siswa
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item"
                                   href="daftar_siswa.php">
                                    Daftar Siswa
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item"
                                   href="formall.php">
                                    Tambah Siswa
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- GURU -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            Guru
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item"
                                   href="daftar_guru.php">
                                    Daftar Guru
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item"
                                   href="formall.php">
                                    Tambah Guru
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- MAPEL -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            Mapel
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item"
                                   href="daftar_mapel.php">
                                    Daftar Mapel
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item"
                                   href="tambah_mapel.php">
                                    Tambah Mapel
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- MENGAJAR -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            Mengajar
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item"
                                   href="daftar_mengajar.php">
                                    Daftar Mengajar
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item"
                                   href="tambah_mengajar.php">
                                    Tambah Mengajar
                                </a>
                            </li>
                        </ul>
                    </li>

                <?php } elseif ($role === 'guru') { ?>

                    <!-- MENU GURU -->
                    <li class="nav-item">
                        <a class="nav-link"
                           href="daftar_kelas_guru.php">
                            Nilai Siswa
                        </a>
                    </li>

                <?php } elseif ($role === 'siswa') { ?>

                    <!-- MENU SISWA -->
                    <li class="nav-item">
                        <a class="nav-link"
                           href="lihat_nilai.php">
                            Nilai Siswa
                        </a>
                    </li>

                <?php } ?>

            </ul>

            

            
<!-- BAGIAN KANAN NAVBAR -->

<div class="d-flex align-items-center gap-2">

    <!-- SEARCH -->
    <form class="d-flex" role="search">
        <input class="form-control me-2"
               type="search"
               placeholder="Search"
               aria-label="Search">

        <button class="btn btn-outline-success"
                type="submit">
            Search
        </button>
    </form>

    <!-- MENU ROLE -->
    <div class="nav-item dropdown">

        <a class="nav-link dropdown-toggle"
           href="#"
           role="button"
           data-bs-toggle="dropdown"
           aria-expanded="false">

            <?= htmlspecialchars($nama); ?> (<?= htmlspecialchars(ucfirst($role)); ?>)

        </a>

        <ul class="dropdown-menu dropdown-menu-end">

            <li>
                <a class="dropdown-item" href="profil.php">
                    Profil
                </a>
            </li>

            <li>
                <a class="dropdown-item" href="pengaturan.php">
                    Pengaturan
                </a>
            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            <li>
                <a class="dropdown-item text-danger"
                   href="logout.php"
                   onclick="return confirm('Yakin ingin logout?')">
                    Logout
                </a>
            </li>

        </ul>

    </div>

</div>


        </div>
    </div>
</nav>
