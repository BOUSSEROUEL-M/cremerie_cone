{{ include('layouts/header.php', {'title': 'Mes commandes'}) }}

<h1>Mes commandes</h1>

{% if orders %}

    {% for order in orders %}

        <section class="account shops-page__content">

            <h2>{{order.shop_name}}</h2>

            <dl class="account__details">

                <div class="account__row">
                    <dt class="account__label">Commande</dt>
                    <dd class="account__value">
                        {{order.order_number}}
                    </dd>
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

                <div class="account__row">
                    <dt class="account__label">Total</dt>
                    <dd class="account__value">
                        {{order.total|number_format(2, '.', ' ')}} $
                    </dd>
                </div>

            </dl>

            <div class="account__actions">

                <a class="button-blue"
                href="{{base}}/account/orders/show?id={{order.id}}">
                    Voir les détails
                </a>

            </div>

        </section>

    {% endfor %}

{% else %}

    <section class="account shops-page__content">
        <p>Vous n'avez aucune commande pour l'instant.</p>
    </section>

{% endif %}

{{ include('layouts/footer.php') }}