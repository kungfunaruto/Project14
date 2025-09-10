// navbar.js
async function loadNavbar() {
  const response = await fetch(`navbar.html?v=${Date.now()}`);
  const data = await response.text();
  document.getElementById('navbar-container').innerHTML = data;

  const member = localStorage.getItem("member");

  // ✅ ถ้าเป็น admin -> สร้างปุ่ม Users Management เพิ่มเข้าไปในเมนู
  if (member === "admin") {
    const navMenu = document.querySelector("ul"); // สมมุติว่ามี <ul> ครอบเมนู
    if (navMenu) {
      const li = document.createElement("li");
      li.innerHTML = `<a href="users.html">Users</a>`;
      navMenu.appendChild(li);
    }
  }


  // Hamburger toggle
  const hamburger = document.getElementById('hamburger');
  const mobileMenu = document.getElementById('mobile-menu');
  if (hamburger) {
    hamburger.addEventListener('click', () => {
      mobileMenu.style.display = mobileMenu.style.display === 'flex' ? 'none' : 'flex';
    });
  }

  // ตรวจสอบ login
  const isLoggedIn = localStorage.getItem("isLoggedIn") === "true";
  const username = localStorage.getItem("username") || "User";

  const authDesktop = document.getElementById("auth-desktop");
  const authMobile = document.getElementById("auth-mobile");
  if (authDesktop && authMobile) {
    if (isLoggedIn) {
      authDesktop.innerHTML = `
        <div class="profile-dropdown">
          <span class="profile-dropdown-btn">${username}</span>
          <div class="profile-dropdown-content">
            <a href="profile.html">My Profile</a>
            <a href="#" id="logout-btn">Logout</a>
          </div>
        </div>
      `;
      authMobile.innerHTML = `
        <div class="profile-dropdown-mobile">
          <span class="profile-dropdown-btn">${username}</span>
          <div class="profile-dropdown-content-mobile">
            <a href="profile.html">My Profile</a>
            <a href="#" id="logout-btn-mobile">Logout</a>
          </div>
        </div>
      `;

      document.getElementById("logout-btn")?.addEventListener("click", () => {
        localStorage.removeItem("isLoggedIn");
        localStorage.removeItem("username");
        localStorage.removeItem("member"); // ✅ เคลียร์ member ด้วย
        location.reload();
      });
      document.getElementById("logout-btn-mobile")?.addEventListener("click", () => {
        localStorage.removeItem("isLoggedIn");
        localStorage.removeItem("username");
        localStorage.removeItem("member"); // ✅ เคลียร์ member ด้วย
        location.reload();
      });
    } else {
      authDesktop.innerHTML = `<a href="login.html">Log In</a>`;
      authMobile.innerHTML = `<a href="login.html">Log In</a>`;
    }
  }
}

// เรียกใช้ทันที
loadNavbar();