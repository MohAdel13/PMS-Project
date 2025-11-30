<?php
    require_once('../inc/header.php');
    if (!check_session_exists("user")) {
        header("Location: ../index.php");
        die();
    }

    $messages = get_contacts();
?>

<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <?php if (!$messages): ?>
            <div id="emptyState" class="card p-4 text-center">
                <h4 class="mb-1">No messages yet</h4>
                <p class="mb-0 text-muted">Customer messages will appear here when they are submitted.</p>
            </div>
        <?php else: ?>
            <div id="tableWrap" class="table-responsive card p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:18%;">Name</th>
                            <th style="width:22%;">Email</th>
                            <th>Message</th>
                            <th scope="col">Delete</th>
                        </tr>
                    </thead>
                    <tbody id="messages-body">
                        <?php foreach ($messages as $message): ?>
                            <tr>
                                <td><?= $message['name'] ?></td>
                                <td><?= $message['email'] ?></td>
                                <td class="msg-text"><?= $message['message'] ?></td>
                                <td>
                                <form action="../handlers/contactRemoveHandler.php" method="POST">
                                    <input name="contact-id" value="<?= $message['contact-id']; ?>" type="hidden">
                                    <button class="btn btn-danger" type="submit">Delete</button>
                                </form>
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