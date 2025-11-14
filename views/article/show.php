{{ include('layouts/header.php', { title: article.title }) }}

<section class="article-details">
  <div class="article-container">
    <h1>{{ article.title }}</h1>

    <p><strong>Créé le :</strong> {{ article.created_at }}</p>

    {% if article.image %}
    <img style="width:100%;border-radius:5px;" src="/{{ article.image }}" alt="Image de l'article">
    {% endif %}

    <div class="article-content">
      <p>{{ article.content|nl2br }}</p>
    </div>
  </div>
</section>

{% if user is defined and user.id is defined %}
<section class="comment-form">
  <h3>Laisser un commentaire</h3>
  <form action="{{ base }}/comment/store" method="POST">
    <input type="hidden" name="article_id" value="{{ article.id }}">
    <textarea name="commentaire" required placeholder="Votre commentaire..."></textarea>
    <button type="submit">Envoyer</button>
  </form>
</section>
{% else %}
<p class="comments"><a href="{{ base }}/login">Connectez-vous</a> pour laisser un commentaire.</p>
{% endif %}

<section class="comments-section">
  <h3>Commentaires</h3>

  {% if comments is empty %}
  <p>Aucun commentaire pour cet article.</p>
  {% else %}
  {% for com in comments %}
  <div class="comment">
    <p><strong>{{ com.name|e }}</strong> le {{ com.created_at }}</p>
    <p>{{ com.content|nl2br }}</p>
  </div>
  {% endfor %}
  {% endif %}
</section>

{{ include('layouts/footer.php') }}