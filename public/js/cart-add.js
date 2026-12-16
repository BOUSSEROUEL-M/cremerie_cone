/**
 * Initialise les formulaires d'ajout au panier.
 * @returns {void}
 */
function main(){

  const forms = document.querySelectorAll('.cart-add-form');

  forms.forEach(function(form){
      form.addEventListener('submit', addToCart);
  });
}

/**
 * Envoie le produit au serveur sans recharger la page.
 * @param {Event} event - Événement de soumission.
 * @returns {Promise<void>}
 */
async function addToCart(event){

  event.preventDefault();

  const form = event.currentTarget;
  const data = new FormData(form);

  data.append('ajax', '1');

  try{

    const response = await fetch(form.action, {
        method: 'POST',
        body: data
    });

    const result = await response.json();

    if(!response.ok || !result.success){
        throw new Error();
    }

    updateCartCount(result.cartCount);
    showCartMessage("Produit ajouté au panier !");

  }catch(error){

    showCartMessage("Impossible d'ajouter le produit au panier.");
  }
}

/**
 * Actualise le compteur d'articles du panier.
 * @param {number} count - Nombre total d'articles.
 * @returns {void}
 */
function updateCartCount(count){

  const cart = document.querySelector('.nav__cart');
  let counter = cart.querySelector('.nav__cart-count');

  if(!counter){

    counter = document.createElement('span');
    counter.classList.add('nav__cart-count');
    cart.appendChild(counter);
  }

  counter.textContent = count;

  cart.setAttribute('aria-label', `Mon panier (${count} articles)`);
}

let messageTimeout;

/**
 * Affiche un message temporaire.
 * @param {string} message - Message à afficher.
 * @returns {void}
 */
function showCartMessage(message){

  const notification = document.querySelector('#cart-message');

  notification.textContent = message;
  notification.classList.add('visible');

  clearTimeout(messageTimeout);

  messageTimeout = setTimeout(function(){
      notification.classList.remove('visible');
  }, 3000);
}

main();