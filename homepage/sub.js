document.getElementById("subscribeForm").addEventListener("submit", function(event) {
    event.preventDefault();
    const message = document.getElementById("message");
    message.classList.add("show");
    setTimeout(() => {
        message.classList.remove("show");
    }, 3000); // Hide message after 3 seconds
});
