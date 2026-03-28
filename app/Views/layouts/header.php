<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'RecipeHub') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<!-- ── NAVBAR ─────────────────────────────────────────────────── -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">

    <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">
      <i class="bi bi-book-half me-1"></i>RecipeHub
    </a>

    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">

      <!-- Live search bar -->
      <div class="mx-auto position-relative" style="width:320px;">
        <input type="text" id="nav-search" class="form-control form-control-sm"
               placeholder="Search recipes..." autocomplete="off">
        <div id="search-results" class="search-dropdown list-group shadow"></div>
      </div>

      <ul class="navbar-nav ms-3">
        <li class="nav-item">
          <a class="nav-link" href="<?= base_url('recipes') ?>">
            <i class="bi bi-grid me-1"></i>Browse
          </a>
        </li>

        <?php if (session()->get('logged_in')): ?>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('recipe/add') ?>">
              <i class="bi bi-plus-circle me-1"></i>Add Recipe
            </a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle me-1"></i>
              <?= esc(session()->get('username')) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href="<?= base_url('user/profile') ?>">
                  <i class="bi bi-person me-2"></i>My Profile
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item text-danger" href="<?= base_url('user/logout') ?>">
                  <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a>
              </li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('user/login') ?>">
              <i class="bi bi-box-arrow-in-right me-1"></i>Login
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link btn btn-outline-light btn-sm px-3 ms-1"
               href="<?= base_url('user/register') ?>">Register</a>
          </li>
        <?php endif; ?>
      </ul>

    </div>
  </div>
</nav>

<!-- ── FLASH MESSAGES ─────────────────────────────────────────── -->
<div class="container mt-3">
  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i>
      <?= esc(session()->getFlashdata('success')) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i>
      <?= esc(session()->getFlashdata('error')) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('info')): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
      <i class="bi bi-info-circle-fill me-2"></i>
      <?= esc(session()->getFlashdata('info')) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>
</div>

<!-- ── PAGE CONTENT ───────────────────────────────────────────── -->
<main class="container my-4">