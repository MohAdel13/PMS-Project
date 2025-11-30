<?php
    require_once "../../inc/header.php";

    if(check_session_exists("user")){

        header("Location: ../../index.php");
        die();
    }

?>

<section class="py-5">
    <div class="container px-3 px-lg-5 mt-5"></div>
    <div class="text-center">
        <h1 class="display-4 fw-bolder">Login</h1>
    </div>
    <div class="container px-2 px-lg-5 mt-5"></div>
    <div class="row">
        <div class="col-8 mx-auto">
            <form method="POST" action="../../handlers/auth/loginHandler.php" class="form border my-2 p-3">
                <div class="mb-3">
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="mb-3">
                        <input type="submit" value="Login" class="btn btn-success">
                    </div>
                </div>
            </form>
        </div>
    </div>
    </div>
</section>

<?php require_once "../../inc/footer.php";?>