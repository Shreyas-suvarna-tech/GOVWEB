<nav class="topnav navbar navbar-light">
        <button type="button" class="navbar-toggler text-muted mt-2 p-0 mr-3 collapseSidebar">
          <i class="fe fe-menu navbar-toggler-icon"></i>
        </button>
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link text-muted my-2" href="#" id="modeSwitcher" data-mode="light">
              <i class="fe fe-sun fe-16"></i>
            </a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-muted pr-0" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <span class="avatar avatar-sm mt-2">
              <?php if ($row['a_dp'] == "") { ?>
                    <img src="assets/images/dp.jpg" alt="dp" class="avatar-img rounded-circle" style="height: 35px;width:35px">
                  <?php } else { ?>
                <img src="controller/<?php echo $row['a_dp']; ?>"  class="avatar-img rounded-circle" style="height: 35px;width:35px">
                <?php } ?>
              </span>
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
              <a class="dropdown-item" href="./profile.php">Profile</a>
              <a class="dropdown-item" href="controller/logout.php" onclick="return confirm('Are you sure, you want to logout?')">logout</a>
            </div>
          </li>
        </ul>
      </nav>