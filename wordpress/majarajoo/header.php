<!DOCTYPE html>
<html lang="fa" dir="rtl" data-theme="light">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#588e80">
  <?php wp_head(); ?>
  <script>document.documentElement.classList.add('js');</script>
</head>
<body <?php body_class(); ?>>
  <div class="scroll-progress" id="progress" aria-hidden="true"></div>

  <header class="site-header" id="header">
    <div class="container header-inner">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
        <span class="logo-mark" aria-hidden="true"></span>
        <span data-lang="fa">ماجراجو</span>
        <span data-lang="en">Majarajoo</span>
      </a>

      <nav class="nav" id="nav">
        <a href="#destinations"><span data-lang="fa">مقصدها</span><span data-lang="en">Destinations</span></a>
        <a href="#packages"><span data-lang="fa">پکیج‌ها</span><span data-lang="en">Packages</span></a>
        <a href="#steps"><span data-lang="fa">مراحل رزرو</span><span data-lang="en">How to book</span></a>
        <a href="#about"><span data-lang="fa">درباره ما</span><span data-lang="en">About</span></a>
        <a href="#contact"><span data-lang="fa">تماس</span><span data-lang="en">Contact</span></a>
      </nav>

      <div class="header-actions">
        <button class="pill-btn" id="langToggle" type="button">English</button>
        <button class="icon-btn" id="themeToggle" type="button" aria-label="Toggle theme">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
        </button>
        <button class="menu-toggle" id="menuToggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="nav">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>
