document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("calc-form");
    const num1Input = document.getElementById("num1");
    const num2Input = document.getElementById("num2");
    const operatorSelect = document.getElementById("operator");
    const resultEl = document.getElementById("calc-result");
    const expressionEl = document.getElementById("calc-expression");
    const clearBtn = document.getElementById("clear-btn");

    if (!form) return;

    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const num1 = num1Input.value.trim();
        const num2 = num2Input.value.trim();
        const operator = operatorSelect.value;

        if (num1 === "" || num2 === "") {
            showError("Enter both numbers");
            return;
        }

        try {
            const response = await fetch("php/calculator.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ num1, num2, operator })
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                showError(data.error || "Calculation error");
                return;
            }

            resultEl.classList.remove("error");
            expressionEl.textContent = `${data.expression} =`;
            resultEl.textContent = data.result;
        } catch (err) {
            showError("Server connection failed");
        }
    });

    clearBtn.addEventListener("click", () => {
        form.reset();
        resultEl.classList.remove("error");
        expressionEl.textContent = "Ready";
        resultEl.textContent = "0";
        num1Input.focus();
    });

    function showError(message) {
        expressionEl.textContent = "Error";
        resultEl.textContent = message;
        resultEl.classList.add("error");
    }


    const nameForm = document.getElementById("name-form");
    const nameInput = document.getElementById("user-name");
    const nameStatusEl = document.getElementById("name-status");
    const nameResultEl = document.getElementById("name-result");
    const nameClearBtn = document.getElementById("name-clear-btn");

    if (nameForm) {
        nameForm.addEventListener("submit", async (e) => {
            e.preventDefault();

            const name = nameInput.value.trim();

            if (name === "") {
                nameStatusEl.textContent = "Error";
                nameResultEl.textContent = "Please enter your name!";
                nameResultEl.classList.add("error");
                return;
            }

            try {
                const response = await fetch("php/name.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ name })
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    nameStatusEl.textContent = "Error";
                    nameResultEl.textContent = data.error || "Invalid input";
                    nameResultEl.classList.add("error");
                    return;
                }

                nameResultEl.classList.remove("error");
                nameStatusEl.textContent = "Success";
                nameResultEl.textContent = data.message;
            } catch (err) {
                nameStatusEl.textContent = "Error";
                nameResultEl.textContent = "Server connection failed";
                nameResultEl.classList.add("error");
            }
        });

        nameClearBtn.addEventListener("click", () => {
            nameForm.reset();
            nameResultEl.classList.remove("error");
            nameStatusEl.textContent = "Ready";
            nameResultEl.textContent = "Hello!";
            nameInput.focus();
        });
    }

    const domainForm = document.getElementById("domain-form");
const domainInput = document.getElementById("domain-input");
const domainStatusEl = document.getElementById("domain-status");
const domainResultEl = document.getElementById("domain-result");
const domainClearBtn = document.getElementById("domain-clear-btn");

if (domainForm) {
    domainForm.addEventListener("submit", async (e) => {
        e.preventDefault();

        const domain = domainInput.value.trim();

        if (domain === "") {
            domainStatusEl.textContent = "Error";
            domainResultEl.textContent = "Enter a domain";
            domainResultEl.classList.add("error");
            return;
        }

        try {
            const response = await fetch("php/domain.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ domain })
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                domainStatusEl.textContent = "Error";
                domainResultEl.textContent = data.error || "Check failed";
                domainResultEl.classList.add("error");
                return;
            }

            domainResultEl.classList.remove("error");
            domainStatusEl.textContent = data.statusText;
            domainResultEl.textContent = data.message;
        } catch (err) {
            domainStatusEl.textContent = "Error";
            domainResultEl.textContent = "Server connection failed";
            domainResultEl.classList.add("error");
        }
    });

    domainClearBtn.addEventListener("click", () => {
        domainForm.reset();
        domainResultEl.classList.remove("error");
        domainStatusEl.textContent = "Ready";
        domainResultEl.textContent = "example.com";
        domainInput.focus();
    });
}
});