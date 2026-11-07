document.addEventListener("DOMContentLoaded", function () {
    const forms = document.querySelectorAll("form");
    forms.forEach(form => {
        form.addEventListener("submit", function (e) {
            const pass = form.querySelector("input[name='password']");
            if (pass && pass.value.length < 6) {
                e.preventDefault();
                alert("Қате: Пароль кемінде 6 символдан тұруы тиіс!");
            }
        });
    });
});