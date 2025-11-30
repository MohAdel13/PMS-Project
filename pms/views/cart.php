<?php
require_once('../inc/header.php');
$cart = get_cart();
?>

<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <?php if (!is_null($cart)): ?>
            <div class="row">
                <div class="col-12">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Product</th>
                                <th scope="col">Price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Total</th>
                                <th scope="col">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            foreach ($cart['cartItems'] as $item):
                                ?>
                                <tr>
                                    <th scope="row"><?= $i ?></th>
                                    <td><?= $item['name']; ?></td>
                                    <td><?= $item['price'] . " " . $cart['currency']; ?></td>
                                    <td>
                                        <!-- <input id="quantity" onchange={handle} type="number" value="<?= $item['quantity']; ?>"> -->
                                        <input type="number" data-id="<?= $item['product-id'] ?>" value="<?= $item['quantity'] ?>" class="quantity_input">
                                    </td>
                                    <script>
                                        // const Qinput = document.getElementById('quantity')
                                        // Qinput.addEventListener('change', (e) => {
                                        //     console.log(e.target.value);
                                        // })
                                        document.querySelectorAll('.quantity_input').forEach(input => {
                                            input.addEventListener('change', (e) => {

                                                let id = e.target.dataset.id;       // ← Here's the ID
                                                let newQty = e.target.value;        // ← Quantity

                                                fetch("../handlers/checkoutHandler.php", {
                                                    method: "POST",
                                                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                                                    body: "product-id=" + id + "&quantity=" + newQty
                                                });
                                            });
                                        });

                                    </script>
                                    <td><?= ($item['quantity'] * $item['price']) . " " . $cart['currency']; ?></td>
                                    <td>
                                        <form action="../handlers/cartRemoveHandler.php" method="POST">
                                            <input name="product-id" value="<?= $item['product-id']; ?>" type="hidden">
                                            <button class="btn btn-danger" type="submit">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php
                                $i++;
                            endforeach;
                            ?>

                            <tr>
                                <td colspan="2">
                                    Total Price
                                </td>
                                <td colspan="3">
                                    <h3><?= $cart['total'] . " " . $cart['currency']; ?></h3>
                                </td>
                                <td>
                                    <a href="checkout.php" class="btn btn-primary">Checkout</a>
                                </td>
                            </tr>
                    </table>
                </div>
            </div>
        <?php else: ?>

            <div style="padding:20px; text-align:center; border-radius:8px; margin:20px 0;">
                <h3>Your cart is empty 🛒</h3>
                <p>Start shopping and add products to your cart!</p>
                <a href="../index.php"
                    style="display:inline-block; padding:10px 20px; background:#000; color:#fff; text-decoration:none; border-radius:5px;">
                    Browse Products
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require_once('../inc/footer.php'); ?>