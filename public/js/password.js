function main() {
  const inputs = document.querySelectorAll('input[type="password"]');

  inputs.forEach(input => {
    const button = creerButton();

    insererButton(input, button);

    button.addEventListener("click", () => {
        basculerVisibilite(input, button);
    });
  });

  const input = document.querySelector("[data-validation-url]");

  if (input) {
    const feedback = creerFeedback(input);

    input.addEventListener("input", () => {
        validerMotdePasse(input, feedback);
    });

    const confirmation = document.querySelector("#password_confirmation");

    if (confirmation) {
      const feedback = creerFeedback(confirmation);

      input.addEventListener("input", () => {
        verifierConfirmation(input, confirmation, feedback);
      });

      confirmation.addEventListener("input", () => {
        verifierConfirmation(input, confirmation, feedback);
      });
    }
  }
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
 * Crée la zone de rétroaction du mot de passe.
 * @param {HTMLInputElement} input
 * @returns {HTMLElement}
 */
function creerFeedback(input) {
  const feedback = document.createElement("div");

  feedback.className = "password-feedback";
  feedback.setAttribute("aria-live", "polite");

  input.parentElement.after(feedback);

  return feedback;
}

/**
 * Affiche les critères de validation du mot de passe.
 * @param {HTMLElement} feedback
 * @param {Object} resultat
 */
function afficherCriteres(feedback, resultat) {
  feedback.replaceChildren();

  const criteres = [
    {
        valide: resultat.length,
        texte: "Entre 8 et 20 caractères"
    },
    {
        valide: resultat.uppercase,
        texte: "Au moins une majuscule"
    },
    {
        valide: resultat.number,
        texte: "Au moins un chiffre"
    }
  ];

  criteres.forEach(critere => {
    const ligne = document.createElement("p");

    ligne.textContent = (critere.valide ? "✓ " : "○ ") + critere.texte;

    if (critere.valide) {
      ligne.className = "password-valid";
    }

    feedback.append(ligne);
  });
}

/**
 * Vérifie le mot de passe auprès de l'API.
 * @param {HTMLInputElement} input
 * @param {HTMLElement} feedback
 */
async function validerMotdePasse(input, feedback) {
  const password = input.value;

  if (password === "") {
      feedback.replaceChildren();
      return;
  }

  try {
    const response = await fetch(input.dataset.validationUrl, {
        method: "POST",
        body: new URLSearchParams({ password: password })
    });

    if (!response.ok) {
        throw new Error("Impossible de valider le mot de passe.");
    }

    const resultat = await response.json();

    if (input.value === password) {
        afficherCriteres(feedback, resultat);
    }

  } catch (error) {
    if (input.value === password) {
        feedback.textContent = error.message;
    }
  }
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

/**
 * Vérifie que les deux mots de passe correspondent.
 * @param {HTMLInputElement} input
 * @param {HTMLInputElement} confirmation
 * @param {HTMLElement} feedback
 */
function verifierConfirmation(input, confirmation, feedback) {
  let message = "";

  if (confirmation.value !== "" &&
    input.value !== confirmation.value) {

    message = "Les mots de passe ne correspondent pas.";
  }

  confirmation.setCustomValidity(message);
  feedback.textContent = message;
}

main();

