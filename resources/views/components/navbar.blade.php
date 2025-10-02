<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/bs.min.css" />
    <title>Website SMKN 4 Tasikmalaya</title>
  </head>
  <body>
<div class="container-fluid">
      <nav class="navbar navbar-expand-lg bg-success-subtle my-4 rounded">
        <a class="navbar-brand" href="#">
          <img
            src="https://lh6.googleusercontent.com/proxy/J0uUgN9rljxwFf9UmlAP1z5COJfb0t5Y5DMSdr5AhvayemVcRVMF8PAbUOEM-4nwGnCZsNm6Vy4X2ppOnx0SKyU"
            alt="Bootstrap"
            width="50"
            height="50"
          />
        </a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
<li class="nav-item">
              <a class="nav-link {{ request()->is('home') ? "active" : false}}" aria-current="page" href="/home"
                >Beranda</a
              >
            </li>
            <li class="nav-item">
              <a
                class="nav-link {{ request()->is('profil') ? "active" : false}}"
                href="/profil">Profil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->is('ekstrakurikuler') ? "active" : false}}" href="/ekstrakurikuler">Ekstrakurikuler</a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->is('galeri') ? "active" : false}}" href="/galeri">Galeri</a>
            </li>

            <li class="nav-item">
              <a class="nav-link {{ request()->is('kontak') ? "active" : false}}" href="/kontak">Kontak</a>
            </li>
          </ul>
        </div>
      </nav>
    </div>

  </body>
