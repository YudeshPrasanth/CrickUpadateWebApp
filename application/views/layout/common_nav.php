    <!-- Sidebar Backdrop -->
    <div class="sidebar-backdrop"></div>

    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="sidebar-nav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" href="<?= base_url('home') ?>">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="collapse" data-bs-target="#matchesCollapse">
                        <i class="fas fa-trophy"></i> Matches
                    </a>
                    <div class="collapse show" id="matchesCollapse">
                        <div class="sidebar-dropdown">
                            <a class="dropdown-item" href="<?= base_url('matches/live_scores') ?>"><i class="fas fa-bolt"></i> Live Matches</a>
                            <a class="dropdown-item" href="<?= base_url('matches/upcoming') ?>"><i class="fas fa-calendar-alt"></i> Upcoming Matches</a>
                            <hr />
                            <a class="dropdown-item" href="<?= base_url('matches/tournaments') ?>"><i class="fas fa-flag"></i> Tournaments</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('news') ?>">
                        <i class="fas fa-newspaper"></i> News
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('stats') ?>">
                        <i class="fas fa-chart-bar"></i> Stats
                    </a>
                </li> -->
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('teams') ?>">
                        <i class="fas fa-users"></i> Teams
                    </a>
                </li>
                <li class="nav-item mt-3">
                    <a href="<?= base_url('auth/login') ?>" class="btn btn-outline-primary w-100 mb-2">Sign In</a>
                    <a href="<?= base_url('auth/register') ?>" class="btn btn-primary w-100">Register</a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <button class="navbar-toggler me-2" type="button">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand" href="<?= base_url('home') ?>">
                <i class="fas fa-cricket"></i> Cricket
            </a>
            <div class="desktop-nav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= base_url('home') ?>">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="matchesDropdown" role="button" data-bs-toggle="dropdown">
                            Matches
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="matchesDropdown">
                            <li><a class="dropdown-item" href="<?= base_url('score') ?>">Live Matches</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('upcoming') ?>">Upcoming</a></li>
                            <li><hr class="dropdown-divider" /></li>
                            <li><a class="dropdown-item" href="<?= base_url('tournment') ?>">Tournaments</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('news') ?>">News</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('stats') ?>">Stats</a>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('teams') ?>">Teams</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <a href="<?= base_url('login') ?>" class="btn btn-primary">Get Started</a>
                </div>
            </div>
        </div>
    </nav>
