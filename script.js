document.addEventListener("DOMContentLoaded", function () {
    // Тіркелу және кіру формаларына интерактивті тексеру қосу
    const forms = document.querySelectorAll("form");

    forms.forEach(form => {
        form.addEventListener("submit", function (e) {
            const passwordInput = form.querySelector("input[name='password']");
            
            if (passwordInput && passwordInput.value.length < 6) {
                e.preventDefault();
                alert("Қате: Пароль кемінде 6 символдан тұруы тиіс!");
            } else {
                // Қарапайым интерактивті хабарлама
                console.log("Форма сәтті тексеріліп, жіберілді!");
            }
        });
    });

    // Басты беттегі карточкаларға интерактивті эффект қосу
    const cards = document.querySelectorAll(".card");
    cards.forEach(card => {
        card.addEventListener("mouseenter", () => {
            card.style.transform = "translateY(-5px)";
            card.style.transition = "transform 0.3s ease";
        });
        card.addEventListener("mouseleave", () => {
            card.style.transform = "translateY(0)";
        });
    });
});