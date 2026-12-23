<?php
session_start();
require_once __DIR__ . "/../model/movieModel.php";

// Only logged-in users have a cart
if (($_SESSION["role"] ?? "") !== "user") {
    header("Location: ../view/login.php");
    exit();
}

$redirect = "../view/user.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $id = (int)($_POST["id"] ?? 0);
    $movie = ($id > 0) ? getMovieById($id) : null;
    $cart = $_SESSION["cart"] ?? [];

    if ($movie === null) {
        $_SESSION["errors"] = ["general" => "Movie not found."];
    }
    // ---------- ADD TO CART ----------
    elseif ($action === "add") {
        $redirect = "../view/user.php?movie=" . $id;
        if (in_array($id, $cart)) {
            $_SESSION["errors"] = ["general" => "This movie is already in your cart."];
        } else {
            $cart[] = $id;
            $_SESSION["cart"] = $cart;
            $_SESSION["success"] = $movie["title"] . " added to cart.";
        }
    }
    // ---------- BUY NOW (add, then open the cart) ----------
    elseif ($action === "buy") {
        $redirect = "../view/user.php?page=cart";
        if (!in_array($id, $cart)) {
            $cart[] = $id;
            $_SESSION["cart"] = $cart;
        }
    }
    // ---------- REMOVE ----------
    elseif ($action === "remove") {
        $redirect = "../view/user.php?page=cart";
        $_SESSION["cart"] = array_values(array_diff($cart, [$id]));
        $_SESSION["success"] = $movie["title"] . " removed from cart.";
    }
    // ---------- CHECKOUT (placeholder) ----------
    elseif ($action === "checkout") {
        $redirect = "../view/user.php?page=cart";
        $_SESSION["success"] = "Buying " . $movie["title"] . " - checkout will be added later.";
    }
}

header("Location: " . $redirect);
exit();
?>
