document.addEventListener('DOMContentLoaded', () => {

    /* (Home Page) */
    const welcomeHeader = document.getElementById('welcome-heading');
    if (welcomeHeader) {
        let userName = prompt("Welcome to P4P Legends & Kenya Boxing Hub! What is your name?");
        if (userName && userName.trim() !== "") {
            welcomeHeader.textContent = `Welcome, ${userName.trim()}! Featured Boxers & Community`;
        } else {
            welcomeHeader.textContent = "Welcome, Boxing Fan! Featured Boxers & Community";
        }
    }

    /* (Register Page) */
    const profileForm = document.getElementById('profile-form');
    const jsClientMsg = document.getElementById('js-client-msg');

    if (profileForm) {
        profileForm.addEventListener('submit', (e) => {
            const fullName = document.getElementById('fullname').value.trim();
            const email = document.getElementById('email').value.trim();
            const userRole = document.getElementById('user_role').value;
            const favoriteBoxer = document.getElementById('favorite_boxer').value;

            if (fullName === "" || email === "" || userRole === "" || favoriteBoxer === "") {
                e.preventDefault();
                jsClientMsg.className = "alert alert-error";
                jsClientMsg.textContent = "⚠️ JS Validation: Please complete all required fields (*).";
                jsClientMsg.style.display = "block";
                return false;
            }

            if (!email.includes("@") || !email.includes(".")) {
                e.preventDefault();
                jsClientMsg.className = "alert alert-error";
                jsClientMsg.textContent = "⚠️ JS Validation: Please enter a valid email address.";
                jsClientMsg.style.display = "block";
                return false;
            }
        });
    }

    /* 3. Dynamic Feature */
    const toggleButtons = document.querySelectorAll('.toggle-stats-btn');
    toggleButtons.forEach(button => {
        button.addEventListener('click', () => {
            const statsContainer = button.previousElementSibling;
            if (statsContainer.style.display === "none" || statsContainer.style.display === "") {
                statsContainer.style.display = "block";
                button.textContent = "Hide Stats";
            } else {
                statsContainer.style.display = "none";
                button.textContent = "Show Record & Stats";
            }
        });
    });

    /* 4. Dynamic Feature:Dark Mode */
    const themeToggleBtn = document.getElementById('theme-toggle');
    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            themeToggleBtn.textContent = document.body.classList.contains('dark-mode') ? "Light Mode" : "Dark Mode";
        });
    }
});