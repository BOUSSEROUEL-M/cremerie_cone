function main() {
    const inputs = document.querySelectorAll('input[type="password"]');

    inputs.forEach(input => {
        const button = creerButton();

        insererButton(input, button);

        button.addEventListener("click", () => {
            basculerVisibilite(input, button);
        });
    });
}

/**
 * Crée un bouton pour afficher le mot de passe.
 * @returns {HTMLButtonElement}
 */
function creerButton() {
  const button = document.createElement("button");

  button.type = "button";
  button.className = "button-cancel password-toggle";
  button.textContent = "Afficher";

  return button;
}

/**
 * Regroupe le champ mot de passe et son bouton.
 * @param {HTMLInputElement} input
 * @param {HTMLButtonElement} button
 */
function insererButton(input, button) {
  const wrapper = document.createElement("div");

  wrapper.className = "password-field";

  input.before(wrapper);
  wrapper.append(input, button);
}

/**
 * Valide le mot de passe en temps réel via l'API.
 * @param {HTMLInputElement} input - Le champ mot de passe.
 * @returns {void}
 */

async function validerMotdePasse(input) {
  const feedback = document.createElement("p");
  feedback.id = "password-feedback";
  input.insertAdjacentElement("afterend", feedback);

  input.addEventListener("input", async () => {
    if (input.value === "") {
      feedback.textContent = "";
      return;
    }

    try {
      const url = new URL("/api/validate-password", window.location.origin);

      const response = await fetch(url, {
        method: "POST",
        headers: { "Content-Type": "text/plain" },
        body: input.value,
      });

      const text = await response.text();
      feedback.textContent = response.ok ? "Mot de passe valide" : text;
      feedback.style.color = response.ok ? "green" : "red";
    } catch (error) {
      console.error("Erreur mauvais mot de passe ", error);
    }
  });
}

/**
 * Affiche ou masque le mot de passe.
 * @param {HTMLInputElement} input
 * @param {HTMLButtonElement} button
 */
function basculerVisibilite(input, button) {
  if (input.type === "password") {
    input.type = "text";
    button.textContent = "Masquer";
  } else {
    input.type = "password";
    button.textContent = "Afficher";
  }
}

main();

