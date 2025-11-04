// パスワードの表示 / 非表示
function togglePassword(id, icon) {
    const input = document.getElementById(id);
    if (input.type === "password") {
        input.type = "text";
        icon.textContent = "";
    } else {
        input.type = "password";
        icon.textContent = "";
    }
}

// 登録前にパスワード確認
document.getElementById("registerForm").addEventListener("submit", function(e) {
    const pw = document.getElementById("password").value;
    const pwc = document.getElementById("password_confirm").value;
    if (pw !== pwc) {
        e.preventDefault();
        alert("パスワードが一致しません。もう一度確認してください。");
    } else if (pw.length < 8) {
        e.preventDefault();
        alert("パスワードは8文字以上にしてください。");
    }
});
