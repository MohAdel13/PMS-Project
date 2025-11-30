<?php
    require_once('../inc/header.php');
    if (!check_session_exists("user")) {
        header("Location: ../index.php");
        die();
    }

    $orders = get_orders();

?>

<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <?php if (!$orders): ?>
            <div id="emptyState" class="card p-4 text-center">
                <h4 class="mb-1">No Orders yet</h4>
                <p class="mb-0 text-muted">Customer orders will appear here when they are submitted.</p>
            </div>
        <?php else: ?>
            <div id="tableWrap" class="table-responsive card p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order-ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Notes</th>
                            <th style="width:22%;">Details</th>
                            <th>Total</th>
                            <th> Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?= $order['order-id'] ?></td>
                                <td><?= $order['name'] ?></td>
                                <td><?= $order['phone'] ?></td>
                                <td><?= $order['address'] ?></td>
                                <td><?= $order['notes'] ?></td>
                                <td>
                                    <?php 
                                        foreach($order['order-details']['cartItems'] as $item){

                                            echo $item['quantity']." x ".$item['name'];
                                            echo "<br>";
                                        }
                                        
                                    ?>
                                </td>
                                <td><?= $order['order-details']['total']." ". $order['order-details']['currency']?></td>
                                <td><?= $order['status']?></td>
                                <td>
                                    <?php if($order['status'] == 'pending'):?>
                                    <form action="../handlers/orderAcceptHandler.php" method="POST">
                                        <input name="order-id" value="<?= $order['order-id']; ?>" type="hidden">
                                        <button class="btn btn-success" type="submit">Accept</button>
                                    </form>
                                    <?php else:?>
                                    <form action="../handlers/orderCancelHandler.php" method="POST">
                                        <input name="order-id" value="<?= $order['order-id']; ?>" type="hidden">
                                        <button class="btn btn-danger" type="submit">Cancel</button>
                                    </form>
                                    <?php endif;?>
                            </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include "../inc/footer.php"; ?>