document.addEventListener("DOMContentLoaded", function () {
    const alerts = document.querySelectorAll('.alert');

    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = "transform 0.4s ease, opacity 0.4s ease";
            alert.style.opacity = "0";
            alert.style.transform = "translateX(120%)";

            setTimeout(function () {
                alert.remove();
            }, 400);
        }, 4000);
    });
});