<?php require_once('../inc/header.php'); ?>

<section class="py-5">
    <div class="container px-3 px-lg-5 mt-5"></div>
    <div class="text-center">
        <h1 class="display-4 fw-bolder">Contact</h1>
    </div>
    <div class="container px-2 px-lg-5 mt-5"></div>
    <div class="row">
        <div class="col-8 mx-auto">
            <form action="../handlers/contactAddHandler.php" method="POST" class="form border my-2 p-3">
                <div class="mb-3">
                    <div class="mb-3">
                        <label for="">Name</label>
                        <input type="text" name="name" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="">Message</label>
                        <textarea placeholder="Write your message here..." name="message" class="form-control" rows="7"></textarea>
                    </div>
                    <div class="mb-3">
                        <input type="submit" value="Send" class="btn btn-success">
                    </div>
                </div>
            </form>
        </div>
    </div>
    </div>
</section>
<?php require_once('../inc/footer.php'); ?>