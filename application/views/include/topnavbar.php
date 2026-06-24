<nav class="topnav navbar navbar-expand shadow navbar-light bg-white" id="sidenavAccordion">
  <a class="navbar-brand d-none d-sm-block" href="#">
    <!--<i class="fas fa-utensils"></i>-->&nbsp; Pallet System
  </a>

  <button class="btn btn-icon btn-transparent-dark order-1 order-lg-0 mr-lg-2" id="sidebarToggle">
    <i data-feather="menu"></i>
  </button>


  <!-- 🔹 Center: Time + Greeting -->
  <div class="mx-auto text-center">
    <div id="lk-greeting" class="fw-semibold text-secondary" style="font-size: 0.85rem;"></div>
    <div id="lk-time" class="fw-bold text-dark" style="font-size: 1.2rem;"></div>
  </div>

  <!-- 👤 User Dropdown -->
  <ul class="navbar-nav align-items-center ml-auto">
    <li class="nav-item dropdown no-caret me-3 dropdown-user">
      <a class="btn btn-icon btn-transparent-dark dropdown-toggle" id="navbarDropdownUserImage"
        href="javascript:void(0);" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="far fa-user fa-lg"></i>
      </a>

      <div class="dropdown-menu dropdown-menu-right border-0 shadow animated--fade-in-up"
        aria-labelledby="navbarDropdownUserImage">
        <h6 class="dropdown-header d-flex align-items-center">
          <img class="dropdown-user-img" src="<?php echo base_url() ?>images/user.jpg" />
          <div class="dropdown-user-details">
            <div class="dropdown-user-details-name">
              <?php echo ucfirst($_SESSION['name']); ?>
            </div>
            <div class="dropdown-user-details-email">
              <?php echo $_SESSION['typename']; ?>
            </div>
          </div>
        </h6>

        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="<?php echo base_url() ?>Welcome/Logout">
          <div class="dropdown-item-icon"><i data-feather="log-out"></i></div>
          Logout
        </a>
      </div>
    </li>
  </ul>
</nav>

<!-- 🕰️ Live Sri Lanka Clock + Greeting Script -->
<script>
  (function lkClock() {
    const elTime = document.getElementById('lk-time');
    const elGreeting = document.getElementById('lk-greeting');
    if (!elTime) return;

    function tick() {
      const opts = {
        timeZone: 'Asia/Colombo',
        weekday: 'short',
        year: 'numeric', month: 'short', day: '2-digit',
        hour: '2-digit', minute: '2-digit', second: '2-digit',
        hour12: true
      };
      const now = new Date();
      const lkNow = new Date(now.toLocaleString('en-US', { timeZone: 'Asia/Colombo' }));

      // 🕓 Time Display
      const d = lkNow.toLocaleString('en-LK', opts);
      elTime.textContent = d.replace(',', '');

      // 🌅 Greeting based on LK time
      const hr = lkNow.getHours();
      let greet = '';
      if (hr < 12) greet = 'Good Morning ☀️';
      else if (hr < 18) greet = 'Good Afternoon 🌤️';
      else greet = 'Good Evening 🌙';
      elGreeting.textContent = greet;
    }

    tick();
    setInterval(tick, 1000);
  })();
</script>