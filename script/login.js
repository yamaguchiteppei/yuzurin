// 👁️ パスワード表示・非表示切り替え
function togglePassword(id, icon) {
    const input = document.getElementById(id);
    const text = icon.querySelector('.toggle-text');
    if (input.type === "password") {
        input.type = "text";
        icon.style.opacity = "0.7";
        text.textContent = "非表示";
    } else {
        input.type = "password";
        icon.style.opacity = "1";
        text.textContent = "表示";
    }
}
