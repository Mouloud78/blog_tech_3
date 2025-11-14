{{ include('layouts/header.php', { title: 'Dashboard' }) }}
<h1 style="margin-inline:100px;margin-bottom:-120px">Dashboard : </h1>
<table>
  <thead>
    <tr>
      <th>Utilisateur</th>
      <th>IP</th>
      <th>Action</th>
      <th>Page Consultée</th>
      <th>Date et Heure</th>
    </tr>
  </thead>
  <tbody>
    {% if logs is not empty %}
    {% for log in logs %}
    <tr>
      <td>{{ log.user_name }}</td>
      <td>{{ log.ip_address }}</td>
      <td>{{ log.action }}</td>
      <td><a href="{{ base }}{{ log.page }}" target="_blank">{{ log.page }}</a></td>
      <td>{{ log.created_at|date("d/m/Y H:i:s") }}</td>
    </tr>
    {% endfor %}
    {% else %}
    <tr class="no-logs">
      <td colspan="4">Aucun log disponible.</td>
    </tr>
    {% endif %}
  </tbody>
</table>

{{ include('layouts/footer.php') }}