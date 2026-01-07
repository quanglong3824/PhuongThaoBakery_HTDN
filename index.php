<?php
session_start();

// Include Database Config (Will implement later)
require_once 'config/db.php';

// Include Header
include 'includes/header.php';

// Routing Logic
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {
    case 'home':
        include 'views/home.php';
        break;
    case 'product_detail':
        include 'views/product_detail.php';
        break;
    case 'checkout':
        include 'views/checkout.php';
        break;
    case 'contact':
        include 'views/contact.php';
        break;
    case 'cart':
        include 'views/cart.php';
        break;
    case 'menu':
        include 'views/menu.php';
        break;
    case 'about':
        include 'views/about.php';
        break;
    case 'search':
        include 'views/search.php';
        break;
    case 'favorites':
        include 'views/favorites.php';
        break;
    case 'order_success':
        include 'views/order_success.php';
        break;
    case 'profile':
        include 'views/profile.php';
        break;
    case 'order_detail':
        include 'views/order_detail.php';
        break;
    case 'faq':
        include 'views/faq.php';
        break;
    case 'blog':
        include 'views/blog.php';
        break;
    case 'blog_detail':
        include 'views/blog_detail.php';
        break;
    case 'vouchers':
        include 'views/vouchers.php';
        break;
    case 'search':
        include 'views/search.php';
        break;
    case 'favorites':
        include 'views/favorites.php';
        break;
    default:
        include 'views/home.php';
        break;
}

// Include Footer
include 'includes/footer.php';
?>