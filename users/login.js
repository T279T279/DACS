document.addEventListener("DOMContentLoaded", () => {
  const tabBtns = document.querySelectorAll(".auth-tab-btn");
  const loginForm = document.querySelector(".auth-form--login");
  const registerForm = document.querySelector(".auth-form--register");

  function activate(tab) {
    tabBtns.forEach(btn => btn.classList.remove("is-active"));
    document
      .querySelector(`.auth-tab-btn[data-target="${tab}"]`)
      .classList.add("is-active");

    loginForm.classList.toggle("is-active", tab === "login");
    registerForm.classList.toggle("is-active", tab === "register");
  }

  tabBtns.forEach(btn => {
    btn.addEventListener("click", () => activate(btn.dataset.target));
  });

  // Nếu URL có ?mode=register hoặc server set sẵn
  if (
    window.location.search.includes("mode=register") ||
    window.initialAuthMode === "register"
  ) {
    activate("register");
  }
});
