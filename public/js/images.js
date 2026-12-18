function main() {
    const fieldset = document.querySelector(".shop-form__images");

    if (!fieldset) {
        return;
    }

    const champs = getImages(fieldset);

    const boutonAjout = creerBouton("Ajouter une image", "button-blue");

    champs[champs.length - 1].after(boutonAjout);

    champs.forEach((champ, index) => {

        if (index === 0 || champ.querySelector("img")) {
            return;
        }

        masquerImage(champ);

        const boutonRetrait = creerBouton(
            "Retirer cette image",
            "button-cancel"
        );

        champ.append(boutonRetrait);

        boutonRetrait.addEventListener("click", () => {
            masquerImage(champ);
            majBoutonAjout(champs, boutonAjout);
        });
    });

    champs.forEach(initialiserApercu);

    boutonAjout.addEventListener("click", () => {
        afficherImage(champs);
        majBoutonAjout(champs, boutonAjout);
    });

    majBoutonAjout(champs, boutonAjout);
}

/**
 * Récupère les champs d'images.
 * @param {HTMLFieldSetElement} fieldset
 * @returns {HTMLElement[]}
 */
function getImages(fieldset) {
    return Array.from(fieldset.querySelectorAll(".shop-form__image"));
}

/**
 * Crée un bouton.
 * @param {string} texte
 * @param {string} classe
 * @returns {HTMLButtonElement}
 */
function creerBouton(texte, classe) {
    const bouton = document.createElement("button");

    bouton.type = "button";
    bouton.textContent = texte;
    bouton.className = classe;

    return bouton;
}

/**
 * Vide et masque un champ d'image.
 * @param {HTMLElement} champ
 */
function masquerImage(champ) {
    const input = champ.querySelector('input[type="file"]');

    input.value = "";
    input.dispatchEvent(new Event("change"));

    champ.hidden = true;
}

/**
 * Affiche le prochain champ disponible.
 * @param {HTMLElement[]} champs
 */
function afficherImage(champs) {
    const champ = champs.find(champ => champ.hidden);

    if (champ) {
        champ.hidden = false;
    }
}

/**
 * Masque le bouton d'ajout lorsque les trois champs sont visibles.
 * @param {HTMLElement[]} champs
 * @param {HTMLButtonElement} bouton
 */
function majBoutonAjout(champs, bouton) {
    bouton.hidden = !champs.some(champ => champ.hidden);
}

/**
 * Actualise l'aperçu du fichier sélectionné.
 * @param {HTMLInputElement} input
 * @param {HTMLImageElement} apercu
 */
function actualiserApercu(input, apercu) {
    if (apercu.hasAttribute("src")) {
        URL.revokeObjectURL(apercu.src);
        apercu.removeAttribute("src");
    }

    apercu.hidden = true;

    const fichier = input.files[0];

    if (!fichier || fichier.size > 2 * 1024 * 1024) {
        return;
    }

    apercu.src = URL.createObjectURL(fichier);
}

/**
 * Initialise l'aperçu d'un champ d'image.
 * @param {HTMLElement} champ
 */
function initialiserApercu(champ) {
    const input = champ.querySelector('input[type="file"]');
    const apercu = document.createElement("img");

    apercu.className = "shop-form__preview";
    apercu.alt = "Aperçu de l'image sélectionnée";
    apercu.hidden = true;

    input.after(apercu);

    input.addEventListener("change", () => {
        actualiserApercu(input, apercu);
    });

    apercu.addEventListener("load", () => {
        apercu.hidden = false;
    });

    apercu.addEventListener("error", () => {
        apercu.hidden = true;

        if (input.files.length > 0) {
            input.setCustomValidity("Impossible de charger cette image.");
            input.reportValidity();
        }
    });
}

main();