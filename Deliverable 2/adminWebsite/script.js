function validateLogin(){
    let valid = true;
    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value.trim();

    document.querySelectorAll(".error").forEach(
        function (message) {
            message.textContent = "";
        }
    )

    if (username === "") {
        document.getElementById("usernameError").textContent = "Username is required";
        valid = false;
    }
    if (password === "") {
        document.getElementById("passwordError").textContent = "Password is required";
        valid = false;
    }

    return valid;
}