<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<div class="container py-5">

    <h2 class="mb-4">
        Sản phẩm bán chạy
    </h2>

    <div class="row g-4">

        <?php foreach($products as $product): ?>

            <div class="col-lg-3 col-md-4 col-sm-6">

                <div class="card product-card h-100">

                    <img src="<?= $product['image'] ?>"
                         class="card-img-top product-image"
                         alt="<?= $product['name'] ?>">

                    <div class="card-body text-center">

                        <h5>
                            <?= $product['name'] ?>
                        </h5>

                        <p class="product-price">
                            <?= number_format($product['price'],0,',','.') ?>đ
                        </p>

                        <button class="btn btn-warning">
                            🛒 Mua ngay
                        </button>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>
</body>
</html>