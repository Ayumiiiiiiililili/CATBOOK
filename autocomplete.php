<?php
require_once 'conexao.php';

$term = $_GET['term'] ?? '';
if (strlen($term) < 2) {
  echo json_encode([]);
  exit;
}

$sql = "SELECT li_titulo, li_autor FROM livros WHERE li_titulo LIKE :term OR li_autor LIKE :term LIMIT 10";
$stmt = $conexao->prepare($sql);
$stmt->bindValue(':term', "%$term%", PDO::PARAM_STR);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($result);
?>


<script>
document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('search-input');
  const suggestionsBox = document.getElementById('suggestions');

  input.addEventListener('input', () => {
    const val = input.value.trim();
    if (val.length < 2) {
      suggestionsBox.style.display = 'none';
      suggestionsBox.innerHTML = '';
      return;
    }

    fetch('autocomplete.php?term=' + encodeURIComponent(val))
      .then(resp => resp.json())
      .then(data => {
        if (data.length === 0) {
          suggestionsBox.style.display = 'none';
          suggestionsBox.innerHTML = '';
          return;
        }

        suggestionsBox.innerHTML = '';
        data.forEach(item => {
          const div = document.createElement('div');
          div.textContent = `${item.li_titulo} - ${item.li_autor}`;
          div.style.padding = '5px 10px';
          div.style.cursor = 'pointer';
          div.addEventListener('click', () => {
            input.value = item.li_titulo;
            suggestionsBox.style.display = 'none';
            // opcional: enviar form automaticamente aqui
            // input.form.submit();
          });
          suggestionsBox.appendChild(div);
        });
        suggestionsBox.style.display = 'block';
      });
  });

  document.addEventListener('click', e => {
    if (!input.contains(e.target) && !suggestionsBox.contains(e.target)) {
      suggestionsBox.style.display = 'none';
    }
  });
});
</script>