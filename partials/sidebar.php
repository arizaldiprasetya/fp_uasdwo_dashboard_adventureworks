<!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-text mx-3">ADVENTUREWORKS</div>
            </a>

            <?php
            $currentPage  = $_GET['page'] ?? 'dashboard';
            $currentChart = $_GET['chart'] ?? '';
            ?>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Dashboard Utama
            </div>

            <!-- Nav Item - Dashboard -->
            <li class="nav-item <?= ($currentPage == 'dashboard') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= BASE_URL ?>index.php?page=dashboard">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Dashboard
            </div>

            <!-- Nav Item - Dashboard 1 -->
            <li class="nav-item <?= ($currentPage == 'dashboard1') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= BASE_URL ?>index.php?page=dashboard1">
                    <i class="fas fa-fw fa-chart-line"></i>
                    <span>Dashboard 1<br><small>Sales Overview</small></span>
                </a>
            </li>

            <!-- Nav Item - Dashboard 2 -->
            <li class="nav-item <?= ($currentPage == 'dashboard2') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= BASE_URL ?>index.php?page=dashboard2">
                    <i class="fas fa-fw fa-box"></i>
                    <span>Dashboard 2<br><small>Product Analysis</small></span>
                </a>
            </li>

            <!-- Nav Item - Dashboard 3 -->
            <li class="nav-item <?= ($currentPage == 'dashboard3') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= BASE_URL ?>index.php?page=dashboard3">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Dashboard 3<br><small>Customer & Territory</small></span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Charts
            </div>

            <!-- Nav Item - Charts -->
            <li class="nav-item <?= ($currentPage == 'charts') ? 'active' : '' ?>">
                <a class="nav-link <?= ($currentPage == 'charts') ? '' : 'collapsed' ?>" 
                href="#" data-toggle="collapse" data-target="#collapseCharts"
                aria-expanded="<?= ($currentPage == 'charts') ? 'true' : 'false' ?>"
                aria-controls="collapseCharts">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Charts</span>
                </a>

                <div id="collapseCharts"
                    class="collapse <?= ($currentPage == 'charts') ? 'show' : '' ?>"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Business Questions</h6>

                        <a class="collapse-item <?= ($currentChart=='1')?'active':'' ?>"
                        href="<?= BASE_URL ?>index.php?page=charts&chart=1">
                            Chart 1<br><small>Sales Growth by Country</small>
                        </a>

                        <a class="collapse-item <?= ($currentChart=='2')?'active':'' ?>"
                        href="<?= BASE_URL ?>index.php?page=charts&chart=2">
                            Chart 2<br><small>Orders per Month, Date & Day</small>
                        </a>

                        <a class="collapse-item <?= ($currentChart=='3')?'active':'' ?>"
                        href="<?= BASE_URL ?>index.php?page=charts&chart=3">
                            Chart 3<br><small>Delivery Time</small>
                        </a>

                        <a class="collapse-item <?= ($currentChart=='4')?'active':'' ?>"
                        href="<?= BASE_URL ?>index.php?page=charts&chart=4">
                            Chart 4<br><small>Top Products</small>
                        </a>

                        <a class="collapse-item <?= ($currentChart=='5')?'active':'' ?>"
                        href="<?= BASE_URL ?>index.php?page=charts&chart=5">
                            Chart 5<br><small>One-Time Customers</small>
                        </a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->