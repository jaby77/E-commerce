<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Sidebar Fully Open/Close</title>
<link
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
  rel="stylesheet"
/>
<style>
  body {
    margin: 0;
    font-family: Arial, sans-serif;
  }
  /* Sidebar */
  #sidebar {
    position: fixed;
    top: 0; left: 0;
    width: 260px;
    height: 100vh;
    background: linear-gradient(135deg, #7f0000 0%, #b71c1c 100%);
    color: #ffcdd2;
    box-shadow: 0 15px 20px rgba(183, 28, 28, 0.6);
    overflow-y: auto;
    transition: transform 0.4s ease;
    z-index: 1000;
  }

  /* Sidebar closed: slide fully left */
  #sidebar.closed {
    transform: translateX(-100%);
  }

  /* Logo header */
  .logo-header {
    background-color: #d32f2f;
    padding: 1rem;
    text-align: center;
    border-bottom: 1px solid rgba(255, 255, 255, 0.15);
  }
  .logo-header img {
    height: 52px;
  }

  /* Navigation */
  ul.nav {
    list-style: none;
    padding: 1rem;
    margin: 0;
  }
  .nav-item {
    margin-bottom: 1rem;
  }
  .nav-link {
    display: flex;
    align-items: center;
    gap: 1rem;
    color: #b71c1c;
    text-decoration: none;
    font-size: 1.05rem;
    padding: 0.75rem 1rem;
    border-radius: 12px;
    transition: background-color 0.3s, color 0.3s;
  }
  .nav-link i {
    min-width: 28px;
    font-size: 1.2rem;
    color: #b71c1c;
  }
  .nav-link:hover {
    background-color: #d32f2f;
    color: white;
    transform: translateX(5px);
    box-shadow: 0 0 10px #d32f2f;
  }
  .nav-link:hover i {
    color: white;
  }
  .nav-link.active {
    background-color: #b71c1c;
    color: white;
    font-weight: 700;
    box-shadow: inset 0 0 10px #7f0000;
  }
  .nav-link.active i {
    color: white;
  }

  /* Submenu */
  .collapse-menu {
    display: none;
    padding-left: 2.5rem;
  }
  .collapse-menu.show {
    display: block;
  }
  .collapse-menu .nav-link {
    color: #b71c1c;
  }
  .collapse-menu .nav-link:hover {
    background-color: #d32f2f;
    color: white;
    box-shadow: 0 0 8px #d32f2f;
  }
  .collapse-menu .nav-link i {
    color: #b71c1c;
  }
  .collapse-menu .nav-link:hover i {
    color: white;
  }

  /* Chevron */
  .toggle-collapse > .chevron {
    margin-left: auto;
    transition: transform 0.3s ease;
    color: #b71c1c;
  }
  .toggle-collapse[aria-expanded="true"] > .chevron {
    transform: rotate(180deg);
    color: white;
  }

  /* Toggle button */
  #sidebarToggleBtn {
    position: fixed;
    top: 10px;
    left: 270px;
    border-radius: 50%;
    border: 2px solid #ffcdd2;
    background: transparent;
    color: #ffcdd2;
    padding: 0.4rem 0.5rem;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(183, 28, 28, 0.6);
    transition: transform 0.35s ease, background 0.35s ease, color 0.35s ease;
    outline: none;
    font-size: 1.3rem;
    z-index: 1100;
  }
  #sidebarToggleBtn:hover,
  #sidebarToggleBtn:focus {
    background: #ffcdd2;
    color: #7f0000;
    transform: rotate(180deg) scale(1.1);
    box-shadow: 0 0 15px #ffcdd2;
  }

  /* Main content */
  #mainContent {
    margin-left: 260px;
    padding: 1.5rem;
    transition: margin-left 0.4s ease;
  }
  #mainContent.expanded {
    margin-left: 0;
  }

  /* Responsive */
  @media (max-width: 768px) {
    #sidebar {
      position: fixed;
      width: 260px;
      z-index: 1100;
    }
    #sidebarToggleBtn {
      left: 10px;
      top: 10px;
      z-index: 1200;
    }
  }
</style>
</head>
<body>

<nav id="sidebar" role="navigation" aria-label="Sidebar Navigation">
  <div class="logo-header">
    <img src="images/logo.png" alt="Brand Logo" />
  </div>

  <ul class="nav flex-column" role="menu">
    <li class="nav-item">
      <a href="index.html" class="nav-link active" title="Dashboard">
        <i class="fas fa-home"></i><span>Dashboard</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link toggle-collapse" role="button" aria-expanded="false" title="Tools" tabindex="0">
        <i class="fas fa-wrench"></i><span>Tools</span>
        <i class="fas fa-chevron-down chevron"></i>
      </a>
      <div class="collapse-menu" role="region" aria-label="Tools submenu">
        <a href="../admin/index.html" class="nav-link" title="Admin Dashboard">
          <i class="fas fa-database"></i><span>Admin</span>
        </a>
        <a href="../admin/view-orders.php" class="nav-link" title="See Orders">
          <i class="fas fa-eye"></i><span>See Orders</span>
        </a>
        <a href="../admin/manage-order.php" class="nav-link" title="Controller">
          <i class="fas fa-cogs"></i><span>Controller</span>
        </a>
      </div>
    </li>

    <li class="nav-item mb-4">
      <a href="../login.php" class="nav-link" title="Logout">
        <i class="fas fa-sign-out-alt"></i><span>Logout</span>
      </a>
    </li>
  </ul>
</nav>

<button id="sidebarToggleBtn" aria-label="Toggle Sidebar">
  <i class="fas fa-angle-double-left"></i>
</button>



<script>
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.getElementById('sidebarToggleBtn');
  const mainContent = document.getElementById('mainContent');

  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('closed');
    mainContent.classList.toggle('expanded');

    // Change icon direction
    const icon = toggleBtn.querySelector('i');
    if (sidebar.classList.contains('closed')) {
      icon.classList.remove('fa-angle-double-left');
      icon.classList.add('fa-angle-double-right');
    } else {
      icon.classList.remove('fa-angle-double-right');
      icon.classList.add('fa-angle-double-left');
    }
  });

  // Submenu toggle
  document.querySelectorAll('.toggle-collapse').forEach(button => {
    button.addEventListener('click', () => {
      const expanded = button.getAttribute('aria-expanded') === 'true';
      button.setAttribute('aria-expanded', !expanded);
      const submenu = button.nextElementSibling;
      if (submenu) submenu.classList.toggle('show');
    });
    button.addEventListener('keydown', e => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        button.click();
      }
    });
  });
</script>

</body>
</html>
