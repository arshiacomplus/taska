
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eye-icon');

    if (input.type === "password") {
        input.type = "text";
        icon.className = 'bx bx-show fs-5';
    } else {
        input.type = "password";
        icon.className = 'bx bx-hide fs-5';
    }
}