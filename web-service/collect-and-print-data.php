<?php

// Collects products by selected type
function collectArray($type) {
    global $data;

    $collect = [];

    if (count($data) > 0) {
        foreach ($data as $item) {
            if ($item["type"] === $type) {
                array_push($collect, $item);
            }
        }

        if (count($collect) > 0) {
            return $collect;
        }
    }

    return [];
}

// Collects best seller products only
function collectBestSeller() {
    global $data;

    $collect = [];

    if (count($data) > 0) {
        foreach ($data as $item) {
            if ($item["tag"] === "Best Seller") {
                array_push($collect, $item);
            }
        }

        if (count($collect) > 0) {
            return $collect;
        }
    }

    return [];
}

// Prints one product card
function printCard($item) {

    $imagePath = $item["img"];

    if ($imagePath === "") {
        $imageHTML = '
        <div class="product-placeholder">
            <i class="fa-solid fa-image"></i>
            <span>Add image</span>
        </div>';
    } else {
        $imageHTML = '<img src="' . $imagePath . '" alt="' . $item["name"] . '" class="product-image">';
    }

    echo '
    <article class="product-card fade-up">
        <div class="product-tag">' . $item["tag"] . '</div>
        <div class="product-image-box">
            ' . $imageHTML . '
        </div>
        <div class="product-text">
            <h3 class="product-name">' . $item["name"] . '</h3>
            <p class="product-price">$' . $item["price"] . '</p>
        </div>
    </article>
    ';
}

// Prints selected products or all products
function printHTML() {
    global $data;

    if (isset($_GET["type"])) {
        $collectedData = collectArray($_GET["type"]);
    } else {
        $collectedData = $data;
    }

    if (count($collectedData) > 0) {
        foreach ($collectedData as $item) {
            printCard($item);
        }
    } else {
        echo '<p class="error-text">No such product in our store</p>';
    }
}