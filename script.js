async function sendEmail() {
    const receiver = document.getElementById("receiver").value.trim();
    const subject = document.getElementById("subject").value.trim();
    const description = document.getElementById("description").value.trim();

    const loading = document.getElementById("loading");
    const status = document.getElementById("status");
    const preview = document.getElementById("preview");

    // Clear UI
    status.innerText = "";
    preview.classList.add("hide");
    loading.classList.remove("hide");

    // ---- Frontend Validation ----
    if (!receiver || !subject || !description) {
        loading.classList.add("hide");
        status.innerHTML = `<span style="color:#ff6b6b;">Please fill all fields.</span>`;
        return;
    }

    try {
        const res = await fetch("/send-email", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                receiver,
                subject,
                description
            })
        });

        const data = await res.json();

        loading.classList.add("hide");

        if (!res.ok) {
            status.innerHTML = `<span style="color:#ff6b6b;">${data.detail}</span>`;
            return;
        }

        // SUCCESS
        status.innerHTML = `<span style="color:#4efc4e;">Email Sent Successfully! ✔</span>`;

        if (navigator.vibrate) {
            navigator.vibrate(80);
        }

        preview.innerText = data.final_body;
        preview.classList.remove("hide");

        status.style.animation = "successGlow 1s ease";

    } catch (err) {
        loading.classList.add("hide");
        status.innerHTML = `<span style="color:#ff6b6b;">${err.message}</span>`;
    }
}
