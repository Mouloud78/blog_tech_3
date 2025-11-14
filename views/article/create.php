{{ include('layouts/header.php', { title: 'Article' }) }}

<div class="container_article">
  <h1>Créer votre article du Blog :</h1>

  <form action="{{ base }}/article/create" method="post" enctype="multipart/form-data" class="form__article">
    {% if errors.title is defined %}
    <span class="error">{{ errors.title }}</span>
    {% endif %}

    <label for="title">
      Titre :
      <input type="text" name="title" required>
    </label>
    {% if errors.content is defined %}
    <span class="error">{{ errors.content }}</span>
    {% endif %}

    <label for="content">
      Contenu :
    </label>
    <textarea name="content" required></textarea>
    {% if errors.image is defined %}
    <span class="error">{{ errors.image }}</span>
    {% endif %}
    <label>
      <label for="image" style="margin-bottom: 15px;">
        Image :
        <input type="file" name="image" required">
      </label>
      {% if errors.category is defined %}
      <span class="error">{{ errors.category }}</span>
      {% endif %}

      <select name="category_id" id="category_id" required style="margin-bottom: 15px; padding:8px;">
        <option value="">Catégorie</option>
        {% for cat in categories %}
        <option value="{{ cat.id }}">{{ cat.name }}</option>
        {% endfor %}
      </select>
      <input type="submit" value="Publier l'article">
  </form>

</div>

{{ include('layouts/footer.php') }}