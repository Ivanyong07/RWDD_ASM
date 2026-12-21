const API_BASE = "http://127.0.0.1:8000/backend/api";

/* ==============================
   Login / Register tab switching
============================== */
function showForm(name) {
  hideMessage();
  document.getElementById("login").style.display = name === "login" ? "block" : "none";
  document.getElementById("register").style.display = name === "register" ? "block" : "none";
  document.getElementById("otp").style.display = name === "otp" ? "block" : "none";  
  document.getElementById("swap-page").style.display = name === "otp" ? "none" : "flex"; // hide tabs on the OTP step

  document.querySelectorAll("#swap-page a").forEach((a) => {
    a.classList.toggle("active", a.dataset.target === name);
  });
}

document.querySelectorAll("#swap-page a").forEach((a) => {
  a.addEventListener("click", (e) => {
    e.preventDefault();
    showForm(a.dataset.target);
  });
});

/* ==============================
   Message box (error / success)
   Usage: showMessage("error", "Wrong email or password");
          showMessage("success", "Account created! Please login.");
============================== */
function showMessage(type, text) {
  const box = document.getElementById("auth-message");
  box.className = "auth-message " + type; // "error" or "success"
  box.textContent = text;
  box.hidden = false;
}

function hideMessage() {
  const box = document.getElementById("auth-message");
  box.hidden = true;
  box.textContent = "";
}

/* ==============================
   Read messages from the URL (for PHP redirects)
   Example: index.html?form=register&error=Email+already+exists
            index.html?success=Account+created
============================== */
function showMessageFromUrl() {
  const params = new URLSearchParams(window.location.search);

  if (params.get("form") === "register") showForm("register");
  if (params.get("form") === "otp") showForm("otp");  

  if (params.get("error")) showMessage("error", params.get("error"));
  else if (params.get("success")) showMessage("success", params.get("success"));
}

/* ==============================
   TODO (backend team): connect forms to the API
   Example using API_BASE:
     fetch(API_BASE + "/Login.php", { method: "POST", body: new FormData(form) })
============================== */

/* ==============================
   Stop double clicking: a form can only be submitted once
============================== */
document.querySelectorAll("form").forEach((form) => {
  form.addEventListener("submit", (e) => {
    if (form.dataset.sending === "1") {
      e.preventDefault(); // the 2nd click is ignored
      return;
    }
    form.dataset.sending = "1";
    const btn = form.querySelector('input[type="submit"], button[type="submit"]');
    if (btn) setTimeout(() => (btn.disabled = true), 0);
  });
});

// if the user comes back with the browser Back button, make the forms usable again
window.addEventListener("pageshow", () => {
  document.querySelectorAll("form").forEach((form) => {
    form.dataset.sending = "0";
    form.querySelectorAll('input[type="submit"], button[type="submit"]').forEach((b) => (b.disabled = false));
  });
});

/* ==============================
   Init
============================== */
showMessageFromUrl();

// ===== Register form: show browser warning bubble for age and TP number =====
function setBubbleMessage(input, message) {
  if (!input) return;

  input.addEventListener("input", () => {
    input.setCustomValidity("");
    // leave the browser's own "Please fill out this field" for empty values
    if (!input.validity.valid && !input.validity.valueMissing) {
      input.setCustomValidity(message);
    }
  });
}

setBubbleMessage(
  document.getElementById("reg-age"),
  "Age must be a whole number between 18 and 100"
);

setBubbleMessage(
  document.getElementById("reg-tp"),
  "TP number must start with TP followed by 6 digits (example: TP012345)"
);