// Import Firebase v9 modules
import { initializeApp } from "https://www.gstatic.com/firebasejs/9.6.10/firebase-app.js";
import {
  getAuth,
  signInWithPopup,
  GoogleAuthProvider,
  onAuthStateChanged
} from "https://www.gstatic.com/firebasejs/9.6.10/firebase-auth.js";

// Firebase config
const firebaseConfig = {
  apiKey: "AIzaSyDknt1GFveMzV7ygDceoCT1GXXszsP0Mcw",
  authDomain: "skillforge-bc078.firebaseapp.com",
  projectId: "skillforge-bc078",
  appId: "1:36964247879:web:8df3f96c67192b35158462"
};

// Initialize Firebase
const app = initializeApp(firebaseConfig);
const auth = getAuth(app);
const provider = new GoogleAuthProvider();
provider.setCustomParameters({ prompt: "select_account" }); // Force account chooser

// UI Functions
function setupPasswordToggle() {
  document.querySelectorAll('.form-group input[type="password"]').forEach((input) => {
    const wrapper = input.parentElement;

    const toggle = document.createElement("span");
    toggle.textContent = "Show";
    toggle.style.cursor = "pointer";
    toggle.style.fontSize = "12px";
    toggle.style.position = "absolute";
    toggle.style.right = "10px";
    toggle.style.top = "50%";
    toggle.style.transform = "translateY(-50%)";
    toggle.style.color = "#002aff";

    wrapper.style.position = "relative";
    wrapper.appendChild(toggle);

    toggle.addEventListener("click", () => {
      input.type = input.type === "password" ? "text" : "password";
      toggle.textContent = input.type === "password" ? "Show" : "Hide";
    });
  });
}

function setupFormValidation() {
  document.querySelectorAll("form").forEach((form) => {
    form.addEventListener("submit", (e) => {
      const requiredFields = form.querySelectorAll("input[required]");
      let allValid = true;

      requiredFields.forEach((input) => {
        if (!input.value.trim()) {
          allValid = false;
          input.style.borderBottom = "1px solid red";
        } else {
          input.style.borderBottom = "1px solid #ccc";
        }
      });

      if (!allValid) {
        e.preventDefault();
        alert("Please fill in all required fields.");
      }
    });
  });
}

function setupInputFocusEffect() {
  document.querySelectorAll(".form-group input").forEach((input) => {
    input.addEventListener("focus", () => {
      input.style.borderBottom = "2px solid #002aff";
    });
    input.addEventListener("blur", () => {
      input.style.borderBottom = input.value.trim()
        ? "1px solid #ccc"
        : "1px solid red";
    });
  });
}

// Google Sign-In Logic
let isSigningIn = false;

function setupGoogleSignIn() {
  const googleBtn = document.getElementById("google-btn");

  if (googleBtn) {
    googleBtn.addEventListener("click", async (e) => {
      e.preventDefault();

      if (isSigningIn) return;
      isSigningIn = true;

      try {
        const result = await signInWithPopup(auth, provider);
        const user = result.user;
        // ✅ Send user info to PHP
fetch("http://localhost/skillforge/save_user.php", {
  method: "POST",
  headers: {
    "Content-Type": "application/json"
  },
  body: JSON.stringify({
    name: user.displayName,
    email: user.email,
    uid: user.uid
  })
})
.then(res => res.text())
.then(data => {
  console.log("PHP response:", data);
})
.catch(err => {
  console.error("Error posting to PHP:", err);
});

        alert(`Welcome ${user.displayName}!`);
        window.location.href = "dashboard.php";
      } catch (error) {
        console.error("Google sign-in error:", error.message);
        alert("Login failed: " + error.message);
      } finally {
        isSigningIn = false;
      }
    });
  }
}

// Monitor login status
function monitorAuthState() {
  onAuthStateChanged(auth, (user) => {
    if (user) {
      console.log("Logged in as:", user.email);
    } else {
      console.log("Not signed in");
      // Optional: redirect to login.html
    }
  });
}

// Init
window.addEventListener("DOMContentLoaded", () => {
  setupPasswordToggle();
  setupFormValidation();
  setupInputFocusEffect();
  setupGoogleSignIn();
  monitorAuthState();
});
