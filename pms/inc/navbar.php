<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container px-4 px-lg-5">
        <a class="navbar-brand" href="#!">EraaSoft PMS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span
                class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                <li class="nav-item"><a class="nav-link active" aria-current="page" href="/pms/index.php">Products</a></li>
                <?php if(!check_session_exists('user')):?>
                    <li class="nav-item"><a class="nav-link" href="/pms/views/auth/register.php">Register</a></li>
                    <li class="nav-item"><a class="nav-link" href="/pms/views/auth/login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="/pms/views/about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="/pms/views/contact.php">Contact</a></li>
                    <?php else:?>
                        <li class="nav-item"><a class="nav-link" href="/pms/views/addProduct.php">Add Product</a></li>
                        <li class="nav-item"><a class="nav-link" href="/pms/views/orders.php">Orders</a></li>
                        <li class="nav-item"><a class="nav-link" href="/pms/views/inbox.php">Inbox</a></li>
                        <li class="nav-item"><a class="nav-link" href="/pms/handlers/auth/logoutHandler.php">Logout</a></li>


                <?php endif;?>
            </ul>
            <form class="d-flex" action="/pms/views/cart.php" method="POST">
                <button class="btn btn-outline-dark" type="submit">
                    <i class="bi-cart-fill me-1"></i>
                    Cart
                    <span class="badge bg-dark text-white ms-1 rounded-pill"><?= get_cart_quantity() ?></span>
                </button>
            </form>
        </div>
    </div>
</nav>