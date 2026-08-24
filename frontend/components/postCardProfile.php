<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archive</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geom:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/ff10207f5c.js" crossorigin="anonymous"></script>
</head>

<body>

    <?php function renderPostCard($colourClass, $id, $title, $body, $username, $voteCount, $saveCount, $commentCount)
    {
    ?>
        <a href="../pages/postDetails.php?id=<?= $id ?>" class="d-flex flex-column <?php echo $colourClass ?> postCard px-3 py-4 px-md-5 pt-md-4 pb-md-4">
            <h2> <?php echo $title ?></h2>
            <h4> <?php echo $username ?></h4>
            <p class="bodyPreview"><?php echo $body ?>...</p>
            <div class="cardIcons d-flex gap-4">
                <div class=" commentIcon d-flex align-items-center gap-2">
                    <i class="fa-regular fa-comment fa-lg"></i>
                    <p><?php echo $commentCount ?></p>
                </div>
                <div class="heartIcon d-flex align-items-center gap-2">
                    <i class="fa-regular fa-heart fa-lg"></i>
                    <p><?php echo $voteCount ?></p>
                </div>
                <div class="bookmarkIcon d-flex align-items-center gap-2">
                    <i class="fa-regular fa-bookmark fa-lg"></i>
                    <p><?php echo $saveCount ?></p>
                </div>

            </div>
        </a>
    <?php }
    ?>

    <!-- <script src="../script.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>