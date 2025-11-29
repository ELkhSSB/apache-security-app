<!-- navbar.php -->
<style>
  :root {
    --primary-color: #0f172a;
    --secondary-color: #1e293b;
    --accent-color: #3b82f6;
    --text-primary: #f8fafc;
    --text-secondary: #cbd5e1;
    --nav-height: 70px;
  }

  * {
    box-sizing: border-box;
  }

  body {
    margin: 0;
  }

  .universal-navbar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: var(--nav-height);
    background: rgba(30, 41, 59, 0.95);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(59, 130, 246, 0.2);
    z-index: 1000;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
  }

  .nav-container {
    max-width: 1400px;
    margin: 0 auto;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
  }

  .nav-logo {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--text-primary);
    text-decoration: none;
    transition: all 0.3s ease;
  }

  .nav-logo:hover {
    color: var(--accent-color);
    transform: scale(1.05);
  }

  .logo-icon {
    width: 35px;
    height: 35px;
    background: linear-gradient(135deg, var(--accent-color), #8b5cf6);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    animation: logoGlow 3s ease-in-out infinite alternate;
  }

  @keyframes logoGlow {
    0% { box-shadow: 0 0 10px rgba(59, 130, 246, 0.3); }
    100% { box-shadow: 0 0 20px rgba(139, 92, 246, 0.6); }
  }

  .nav-menu {
    display: flex;
    align-items: center;
    gap: 8px;
    list-style: none;
  }

  .nav-link {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: rgba(30, 41, 59, 0.8);
    border: 1px solid rgba(59, 130, 246, 0.2);
    border-radius: 10px;
    color: var(--text-primary);
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s ease;
    position: relative;
  }

  .nav-link:hover {
    background: rgba(59, 130, 246, 0.1);
    border-color: var(--accent-color);
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
    transform: translateY(-2px);
  }

  .nav-icon {
    width: 20px;
    height: 20px;
    background: linear-gradient(135deg, #ff6b6b, #ee5a24);
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    transition: all 0.3s ease;
  }

  .nav-link:hover .nav-icon {
    transform: scale(1.1) rotate(5deg);
  }

  .nav-item.home .nav-icon { background: linear-gradient(135deg, #3b82f6, #8b5cf6); }
  .nav-item.xss .nav-icon { background: linear-gradient(135deg, #ff6b6b, #ee5a24); }
  .nav-item.sqli .nav-icon { background: linear-gradient(135deg, #feca57, #ff9ff3); }
  .nav-item.bruteforce .nav-icon { background: linear-gradient(135deg, #ff7675, #d63031); }
  .nav-item.admin .nav-icon { background: linear-gradient(135deg, #6c5ce7, #a29bfe); }
  .nav-item.login .nav-icon { background: linear-gradient(135deg, #00b894, #00cec9); }

  .mobile-menu-toggle {
    display: none;
    background: none;
    border: none;
    color: var(--text-primary);
    font-size: 1.5rem;
    cursor: pointer;
  }

  @media (max-width: 768px) {
    .mobile-menu-toggle {
      display: block;
    }

    .nav-menu {
      position: fixed;
      top: var(--nav-height);
      left: 0;
      right: 0;
      flex-direction: column;
      background: rgba(30, 41, 59, 0.98);
      gap: 12px;
      padding: 20px;
      transform: translateY(-100%);
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
    }

    .nav-menu.active {
      transform: translateY(0);
      opacity: 1;
      visibility: visible;
    }

    .nav-link {
      width: 100%;
    }
  }

  .nav-link.active {
    background: rgba(59, 130, 246, 0.2);
    border-color: var(--accent-color);
    color: var(--accent-color);
  }
</style>

<nav class="universal-navbar">
  <div class="nav-container">
    <a href="/" class="nav-logo">
      <div class="logo-icon">🛡️</div>
      <span>Apache Security</span>
    </a>

    <ul class="nav-menu" id="navMenu">
      <li class="nav-item home"><a href="/apache-security-app/" class="nav-link"><div class="nav-icon">🏠</div>Accueil</a></li>
      <li class="nav-item xss"><a href="/apache-security-app/attacks/xss/index.php" class="nav-link"><div class="nav-icon">⚠️</div>XSS</a></li>
      <li class="nav-item sqli"><a href="/apache-security-app/attacks/sqli/index.php" class="nav-link"><div class="nav-icon">💉</div>SQLi</a></li>
      <li class="nav-item bruteforce"><a href="/apache-security-app/attacks/brute_force.php" class="nav-link"><div class="nav-icon">🔓</div>Brute Force</a></li>
      <li class="nav-item admin"><a href="/apache-security-app/admin/" class="nav-link"><div class="nav-icon">⚙️</div>Admin</a></li>
      <li class="nav-item login"><a href="/apache-security-app/login.php" class="nav-link"><div class="nav-icon">👤</div>Connexion</a></li>
    </ul>

    <button class="mobile-menu-toggle" id="mobileToggle">☰</button>
  </div>
</nav>

<script>
  const mobileToggle = document.getElementById('mobileToggle');
  const navMenu = document.getElementById('navMenu');

  mobileToggle.addEventListener('click', function () {
    navMenu.classList.toggle('active');
    this.textContent = navMenu.classList.contains('active') ? '✕' : '☰';
  });

  document.addEventListener('click', function (e) {
    if (!e.target.closest('.universal-navbar')) {
      navMenu.classList.remove('active');
      mobileToggle.textContent = '☰';
    }
  });

  function setActivePage() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link');

    navLinks.forEach(link => {
      link.classList.remove('active');
      const href = link.getAttribute('href');

      if (href === currentPath || (href !== '/' && currentPath.startsWith(href))) {
        link.classList.add('active');
      }
    });
  }

  document.addEventListener('DOMContentLoaded', setActivePage);
</script>

