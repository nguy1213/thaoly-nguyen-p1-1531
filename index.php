<?php
include "stock/stock.php";
include "web-service/collect-and-print-data.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capital Store Catalog</title>
    <?php include "includes/styles.php"; ?>
</head>

<body id="top">

    <?php include "includes/navigation.php"; ?>
    <?php include "includes/masthead.php"; ?>

    <main>

        <!-- About Capital -->
        <section class="about section-space" id="about">
            <div class="container">
                <div class="section-top">
                    <h2 class="section-title">About Capital</h2>
                </div>

                <div class="about-grid">

                    <article class="about-box dark-box fade-up">
                        <div class="about-icon">
                            <i class="fa-solid fa-city"></i>
                        </div>
                        <h3 class="about-title">Born in Ottawa</h3>
                        <p class="section-text">
                            Capital makes hats and caps for real life and real personalities.
                            Clean, comfortable, confident, and designed for everyday wear.
                        </p>
                    </article>

                    <article class="about-box orange-box fade-up">
                        <div class="about-icon">
                            <i class="fa-solid fa-repeat"></i>
                        </div>
                        <h3 class="about-title">Style Worth Repeating</h3>
                        <p class="section-text">
                            Our goal is simple. Make great hats that people actually want to wear again and again.
                            Easy style, good quality, and zero drama.
                        </p>
                    </article>

                    <article class="about-box gray-box fade-up">
                        <div class="about-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <h3 class="about-title">Made for Real People</h3>
                        <p class="section-text">
                            Young people want personality. Kids want fun. Parents want comfort and durability.
                            Capital keeps everyone happy without trying too hard.
                        </p>
                    </article>

                </div>
            </div>
        </section>

        <!-- Best sellers starts here -->
        <section class="catalog-section section-space" id="catalog">
            <div class="container">
                <div class="section-top section-row">
                    <h2 class="section-title">Best Sellers</h2>
                    <a href="index.php" class="see-all-button">See All</a>
                </div>

                <div class="product-grid best-grid">
                    <?php
                    $bestData = collectBestSeller();
                    $bestData = array_slice($bestData, 0, 2);

                    foreach ($bestData as $item) {
                        printCard($item);
                    }
                    ?>
                </div>
            </div>
        </section>

        <?php if (isset($_GET["type"])): ?>

            <!-- Selected collection starts here -->
            <section class="catalog-section section-space">
                <div class="container">

                    <?php
                    $selectedType = $_GET["type"];
                    $selectedData = collectArray($selectedType);
                    ?>

                    <div class="section-top section-row">
                        <h2 class="section-title">
                            <?php
                            if ($selectedType === "man") {
                                echo "Men Collection";
                            } elseif ($selectedType === "woman") {
                                echo "Women Collection";
                            } elseif ($selectedType === "kid") {
                                echo "Kids Collection";
                            } else {
                                echo "Collection";
                            }
                            ?>
                        </h2>
                        <a href="index.php" class="see-all-button">See All</a>
                    </div>

                    <p class="section-text section-copy">
                        <?php
                        if ($selectedType === "man") {
                            echo "Sharp design with everyday comfort. Clean shapes, solid materials, and easy confidence.";
                        } elseif ($selectedType === "woman") {
                            echo "Stylish, wearable, and comfortable pieces that finish a look without overthinking it.";
                        } elseif ($selectedType === "kid") {
                            echo "Built for movement, mess, and nonstop energy with playful style and comfy fit.";
                        } else {
                            echo "No such product in our store.";
                        }
                        ?>
                    </p>

                    <div class="product-grid">
                        <?php
                        if (count($selectedData) > 0) {
                            foreach ($selectedData as $item) {
                                printCard($item);
                            }
                        } else {
                            echo '<p class="error-text">No such product in our store</p>';
                        }
                        ?>
                    </div>

                </div>
            </section>

        <?php else: ?>

            <!-- Men starts here -->
            <section class="catalog-section section-space">
                <div class="container">
                    <div class="section-top section-row">
                        <h2 class="section-title">Men Collection</h2>
                        <a href="index.php?type=man" class="see-all-button">See All</a>
                    </div>

                    <p class="section-text section-copy">Sharp design with everyday comfort. Clean shapes, solid materials, and easy confidence.</p>

                    <div class="product-grid">
                        <?php
                        $manData = collectArray("man");
                        foreach ($manData as $item) {
                            printCard($item);
                        }
                        ?>
                    </div>
                </div>
            </section>

            <!-- Women starts here -->
            <section class="catalog-section section-space">
                <div class="container">
                    <div class="section-top section-row">
                        <h2 class="section-title">Women Collection</h2>
                        <a href="index.php?type=woman" class="see-all-button">See All</a>
                    </div>

                    <p class="section-text section-copy">Stylish, wearable, and comfortable pieces that finish a look without overthinking it.</p>

                    <div class="product-grid">
                        <?php
                        $womanData = collectArray("woman");
                        foreach ($womanData as $item) {
                            printCard($item);
                        }
                        ?>
                    </div>
                </div>
            </section>

            <!-- Kids starts here -->
            <section class="catalog-section section-space">
                <div class="container">
                    <div class="section-top section-row">
                        <h2 class="section-title">Kids Collection</h2>
                        <a href="index.php?type=kid" class="see-all-button">See All</a>
                    </div>

                    <p class="section-text section-copy">Built for movement, mess, and nonstop energy with playful style and comfy fit.</p>

                    <div class="product-grid">
                        <?php
                        $kidData = collectArray("kid");
                        foreach ($kidData as $item) {
                            printCard($item);
                        }
                        ?>
                    </div>
                </div>
            </section>

        <?php endif; ?>

    </main>

    <!-- Back to top button -->
    <a href="#top" class="back-top" aria-label="Back to top">
        <i class="fa-solid fa-arrow-up"></i>
    </a>

    <?php include "includes/footer.php"; ?>
    <?php include "includes/scripts.php"; ?>

</body>
</html>