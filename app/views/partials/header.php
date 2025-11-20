<?php
$title = isset($page_title) ? 'CallOFF Games • '.$page_title : 'CallOFF Games';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $title; ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="icon" href="/images/logo.png">
<link rel="stylesheet" href="/css/styles.css">
</head>
<body>
<div class="site">
  <header class="topbar">
    <div class="container flex between center">
      <a href="/home" class="brand">
        <img src="/images/logo.png" alt="logo" class="logo" onerror="this.src='/images/logo.svg';this.onerror=null">
      </a>
      <nav class="nav">
        <a href="/home" class="nav-link">Home</a>
        <a href="/about" class="nav-link">About</a>
        <a href="/blog" class="nav-link">Blog</a>
        <a href="/games" class="nav-link">Games</a>
        <a href="/checklist" class="nav-link">Checklist</a>
        <a href="/signin" class="nav-link">Sign In</a>
        <a href="/signup" class="nav-link">Sign Up</a>
        <a href="/notifications" class="nav-link">Notifications</a>
        <a href="/ai" class="nav-link">AI Coach</a>
        <a href="/admin" class="nav-link">Admin</a>
      </nav>
    </div>
  </header>
  <?php if (!empty($_SESSION['flash'])): ?>
  <div class="flash"><?php echo $_SESSION['flash']; unset($_SESSION['flash']); ?></div>
  <?php endif; ?>
  <main>