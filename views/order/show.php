{{ include('layouts/header.php', {'title': 'Détails de la commande'}) }}

<h1>Détails de la commande</h1>

<section class="account shops-page__content">

  <h2>{{shop_name}}</h2>

  <dl class="account__details">

    <div class="account__row">
      <dt class="account__label">Commande</dt>
      <dd class="account__value">{{order.order_number}}</dd>
    </div>

    <div class="account__row">
      <dt class="account__label">Date</dt>
      <dd class="account__value">
        {{order.created_at|date('d/m/Y')}}
      </dd>
    </div>

    <div class="account__row">
      <dt class="account__label">Statut</dt>
      <dd class="account__value">
        {% if order.status == 'payee' %}
            Payée
        {% elseif order.status == 'annulee' %}
            Annulée
        {% else %}
            {{order.status}}
        {% endif %}
      </dd>
    </div>

  </dl>

  <h2>Produits</h2>

  <table class="order-items">

    <thead>
      <tr>
        <th>Produit</th>
        <th>Qté</th>
        <th>Prix unitaire</th>
        <th>Sous-total</th>
      </tr>
    </thead>

    <tbody>

      {% for item in items %}

        <tr>
          <td>{{item.product_name}}</td>
          <td>{{item.quantity}}</td>
          <td>{{item.unit_price|number_format(2, '.', ' ')}} $</td>
          <td>{{item.subtotal|number_format(2, '.', ' ')}} $</td>
        </tr>

      {% endfor %}

    </tbody>

    <tfoot>
      <tr>
          <th colspan="3">Total de la commande</th>
          <td>{{total|number_format(2, '.', ' ')}} $</td>
      </tr>
    </tfoot>

  </table>

  <div class="account__actions">

      <a class="button-blue"
          href="{{base}}/account/orders">
          Retour à mes commandes
      </a>

  </div>

</section>

{{ include('layouts/footer.php') }}