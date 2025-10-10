<div class="top-navbar">
    <div class="xp-topbar">
        <div class="row align-items-center">
            <div class="col-2 col-md-1 col-lg-1 order-2 order-md-1 align-self-center">
                <div class="xp-menubar">
                    <span class="material-icons text-white">signal_cellular_alt</span>
                </div>
            </div>
            <div class="col-md-5 col-lg-3 order-3 order-md-2">
                <?php
                // Hide search bar on Dashboard and Service Report pages
                $hideSearchPages = ['Dashboard', 'Service Report'];
                if (!in_array($pageTitle, $hideSearchPages)):
                ?>
                    <div class="xp-searchbar">
                        <form>
                            <div class="input-group">
                                <input type="search" class="form-control" id="searchInput" placeholder="Search">
                                <div class="input-group-append">
                                    <button class="btn" type="submit" id="button-addon2"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3">
                                            <path d="M784-120 532-372q-30 24-69 38t-83 14q-109 0-184.5-75.5T120-580q0-109 75.5-184.5T380-840q109 0 184.5 75.5T640-580q0 44-14 83t-38 69l252 252-56 56ZM380-400q75 0 127.5-52.5T560-580q0-75-52.5-127.5T380-760q-75 0-127.5 52.5T200-580q0 75 52.5 127.5T380-400Z" />
                                        </svg></button>
                                </div>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-auto ml-auto order-1 order-md-3 pr-4">
                <a href="../authentication/logout.php"
                    class="btn btn-logout btn-sm"
                    title="Logout">
                    <span class="material-icons align-middle" style="vertical-align: middle;">logout</span>
                    <span class="d-none d-md-inline align-middle">Logout</span>
                </a>
            </div>

        </div>
    </div>
    <div class="xp-breadcrumbbar text-center">
        <h4 class="page-title"><?php echo isset($pageTitle) ? $pageTitle : '' ?></h4>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Service</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo isset($breadcrumb) ? $breadcrumb : '' ?></li>
        </ol>
    </div>
</div>

<style>
    .btn-logout {
        background-color: #961623ff;
        /* Bootstrap danger red */
        color: #fff;
        border: none;
        transition: 0.3s;
    }

    .btn-logout:hover {
        background-color: #dc3545;
        /* Darker red */
        color: #fff;
        box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
    }
</style>