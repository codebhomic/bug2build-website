<header class="header">
    <a href="./" class="logo">Bug2Build</a>
    <nav class="nav">
        <?php
        $navItems = [
            ["Home", SITE_URL, "cnpvyndp"],
            ["About", SITE_URL."about_us.php", "fhtaantg"],
            ["Events", SITE_URL."events", "fpmskzsv"],
            ["Team", SITE_URL."teams", "dxjqoygy"],
            ["Contributors", SITE_URL."contributors", "hrjifpbq"],
            ["Partnership", SITE_URL."partnership", "hrjifpbq"],
            ["Contact", SITE_URL."#contact", "rhvddzym"]
        ];

        foreach ($navItems as $item) {
            echo "<a href='{$item[1]}'>{$item[0]}</a>";
        }
        ?>
    </nav>

    <div class="hamburger" id="hamburger">
        <span></span><span></span><span></span>
    </div>
</header>

<div class="overlay" id="overlay"></div>

<aside class="sidebar" id="sidebar">
    <div class="particle-container" id="particleContainer"></div>
    <div class="close-btn" id="closeBtn">&times;</div>

    <div class="sidebar-header">
        <div class="sidebar-logo">BUG2BUILD</div>
        <div class="sidebar-tagline">Build Your Future</div>
    </div>

    <ul class="sidebar-nav">
        <?php
        foreach ($navItems as $item) {
            echo "
    <li>
      <a href='{$item[1]}'>
        <div class='nav-icon-wrapper'>
          <lord-icon src='https://cdn.lordicon.com/{$item[2]}.json'
            trigger='hover'
            colors='primary:#ffffff,secondary:#9f49f0'
            style='width: 28px; height: 28px'></lord-icon>
        </div>
        <span class='nav-text'>{$item[0]}</span>
      </a>
    </li>";
        }
        ?>
    </ul>
</aside>