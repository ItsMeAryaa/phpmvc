<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= BASEURL; ?>/css/bootstrap.min.css" />
    <link rel="stylesheet" href="<?= BASEURL; ?>/css/styleHome.css" />
    <link rel="stylesheet" href="<?= BASEURL; ?>/icons/font/bootstrap-icons.min.css" />
    <link rel="icon" href="<?= BASEURL; ?>/images/Aryaa.png" />
    <title><?= $data['judul'] ?></title>
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container">
            <a class="navbar-brand" href="<?= BASEURL; ?>">PHP MVC</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link <?= $data['judul'] == 'Home' ? 'active' : ''; ?>" aria-current="page"
                            href="<?= BASEURL; ?>">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $data['judul'] == 'About' ? 'active' : ''; ?>"
                            href="<?= BASEURL; ?>/about">
                            About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $data['judul'] == 'Mahasiswa' ? 'active' : ''; ?>"
                            href="<?= BASEURL; ?>/mahasiswa">
                            Mahasiswa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $data['judul'] == 'Dosen' ? 'active' : ''; ?>"
                            href="<?= BASEURL; ?>/dosen">
                            Dosen
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>