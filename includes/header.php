<?php
require_once __DIR__ . '/functions.php';
$page_title=$page_title??'Customer Loyalty Rewards';$me=current_user();
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($page_title)?> | BoxRewards</title><link rel="stylesheet" href="<?=e(url('assets/css/style.css'))?>"></head><body>
<header class="topbar"><a class="brand" href="<?=e(url())?>">🎁 BoxRewards</a><nav>
<?php if ($me): ?>
<a href="<?=e(url($me['role']==='admin'?'admin/dashboard.php':'customer/dashboard.php'))?>">Dashboard</a><span class="nav-name"><?=e($me['username'])?></span><form method="post" action="<?=e(url('logout.php'))?>" class="inline"><?=csrf_field()?><button class="link-button">Logout</button></form>
<?php else: ?><a href="<?=e(url('login.php'))?>">Login</a><a href="<?=e(url('register.php'))?>">Register</a><?php endif; ?></nav></header>
<div class="layout"><?php if ($me): ?><aside class="sidebar"><h3><?=e(ucfirst($me['role']))?> Menu</h3>
<?php if ($me['role']==='admin'): ?>
<a href="<?=e(url('admin/dashboard.php'))?>">Overview</a><a href="<?=e(url('admin/products.php'))?>">Products</a><a href="<?=e(url('admin/generate_codes.php'))?>">Generate Codes</a><a href="<?=e(url('admin/product_codes.php'))?>">Product Codes</a><a href="<?=e(url('admin/customers.php'))?>">Customers</a><a href="<?=e(url('admin/rewards.php'))?>">Rewards</a><a href="<?=e(url('admin/redemptions.php'))?>">Redemptions</a><a href="<?=e(url('admin/transactions.php'))?>">Transactions</a><a href="<?=e(url('admin/reports.php'))?>">Reports & Fraud</a>
<?php else: ?>
<a href="<?=e(url('customer/dashboard.php'))?>">Overview</a><a href="<?=e(url('customer/claim_code.php'))?>">Claim Code</a><a href="<?=e(url('customer/rewards.php'))?>">Rewards</a><a href="<?=e(url('customer/history.php'))?>">History</a><a href="<?=e(url('customer/profile.php'))?>">Profile</a>
<?php endif; ?></aside><?php endif; ?><main class="main"><?php show_notice(); ?>
