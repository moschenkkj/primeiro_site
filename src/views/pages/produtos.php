<section class="produtos">
  <h2>Lista de Produtos</h2>
  <div class="grid-produtos">
    <?php foreach ($produto as $item): ?>
      <div class="produto">
        <img src="<?= $item['Imagem'] ?>" alt="<?= $item['Nome'] ?>">
        <h3><?= $item['Nome'] ?></h3>
        <p>Preço: R$ <?= number_format($item['Preço'], 2, ',', '.') ?></p>
        <a href="/produto/<?= urlencode($item['Nome']) ?>">Ver detalhes</a>
      </div>
    <?php endforeach; ?>
  </div>
</section>
