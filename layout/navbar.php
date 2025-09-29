<div class="top-navbar">
    <div class="xp-topbar">
        <div class="row align-items-center"> 
            <div class="col-2 col-md-1 col-lg-1 order-2 order-md-1 align-self-center">
                <div class="xp-menubar">
                    <span class="material-icons text-white">signal_cellular_alt</span>
                </div>
            </div>
            <div class="col-md-5 col-lg-3 order-3 order-md-2">
                <div class="xp-searchbar">
                    <form>
                        <div class="input-group">
                            <input type="search" class="form-control" placeholder="Search">
                            <div class="input-group-append">
                                <button class="btn" type="submit" id="button-addon2">&#x1F50D;</button>
                            </div>
                        </div>
                    </form>
                </div>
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
    background-color: #961623ff; /* Bootstrap danger red */
    color: #fff;
    border: none;
    transition: 0.3s;
}

.btn-logout:hover {
    background-color: #dc3545; /* Darker red */
    color: #fff;
    box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
}


</style>
