<div class="sidebar">
  <div class="sidebar-header">
    <h5 class="text-white"><i class="fas fa-shoe-prints me-2"></i>UMKM Sepatu Cibaduyut</h5>
  </div>
  <div class="sidebar-menu">
    <ul class="nav flex-column">
      <li class="nav-item">
        <a class="nav-link <?= isset($activeMenu) && $activeMenu == 'dashboard' ? 'active' : '' ?>" href="<?= BASE_URL ?>/?controller=dashboard">
          <i class="fas fa-tachometer-alt me-2"></i>Dashboard
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= isset($activeMenu) && $activeMenu == 'peta' ? 'active' : '' ?>" href="<?= BASE_URL ?>/?controller=peta">
          <i class="fas fa-map-marked-alt me-2"></i>Peta Interaktif
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= isset($activeMenu) && ($activeMenu == 'workshop' || $activeMenu == 'supplier') ? 'active' : '' ?>" href="#" data-bs-toggle="collapse" data-bs-target="#dataMenu">
          <i class="fas fa-database me-2"></i>Data Master <i class="fas fa-chevron-down float-end mt-1"></i>
        </a>
        <div class="collapse <?= isset($activeMenu) && ($activeMenu == 'workshop' || $activeMenu == 'supplier') ? 'show' : '' ?>" id="dataMenu">
          <ul class="nav flex-column ms-4">
            <li class="nav-item">
              <a class="nav-link <?= isset($activeMenu) && $activeMenu == 'workshop' ? 'active' : '' ?>" href="<?= BASE_URL ?>/?controller=workshop">
                <i class="fas fa-industry me-2"></i>Workshop
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= isset($activeMenu) && $activeMenu == 'supplier' ? 'active' : '' ?>" href="<?= BASE_URL ?>/?controller=supplier">
                <i class="fas fa-truck-loading me-2"></i>Supplier
              </a>
            </li>
          </ul>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= isset($activeMenu) && $activeMenu == 'analisis' ? 'active' : '' ?>" href="#" data-bs-toggle="collapse" data-bs-target="#analisisMenu">
          <i class="fas fa-chart-line me-2"></i>Analisis Spasial <i class="fas fa-chevron-down float-end mt-1"></i>
        </a>
        <div class="collapse <?= isset($activeMenu) && $activeMenu == 'analisis' ? 'show' : '' ?>" id="analisisMenu">
          <ul class="nav flex-column ms-4">
            <li class="nav-item">
              <a class="nav-link" href="<?= BASE_URL ?>/?controller=analisis&action=jarak">
                <i class="fas fa-ruler-combined me-2"></i>Analisis Jarak
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= BASE_URL ?>/?controller=analisis&action=rute">
                <i class="fas fa-route me-2"></i>Rute Optimal
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= BASE_URL ?>/?controller=analisis&action=kluster">
                <i class="fas fa-layer-group me-2"></i>Kluster Industri
              </a>
            </li>
          </ul>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= isset($activeMenu) && $activeMenu == 'laporan' ? 'active' : '' ?>" href="<?= BASE_URL ?>/?controller=laporan">
          <i class="fas fa-file-alt me-2"></i>Laporan
        </a>
      </li>
    </ul>
  </div>
</div>