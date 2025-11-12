<?php $this->layout('layouts::default'); ?>

<?php $this->start('main_c'); ?>
<style>
body {
  background-color: #f4f6f8;
}

/* Seção */
.produtos {
  padding: 60px 20px;
}

/* Título */
.produtos h2 {
  font-size: 2rem;
  font-weight: 700;
  text-align: center;
  color: #0d6efd;
  margin-bottom: 50px;
}

/* Card */
.card {
  border: none;
  border-radius: 10px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
  transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}

/* Imagem do carro */
.card img {
  border-radius: 10px 10px 0 0;
  height: 180px;
  object-fit: cover;
}

/* Texto do card */
.card-body h3 {
  font-size: 1.2rem;
  color: #212529;
  font-weight: 600;
}

.card-body p {
  color: #555;
  margin-bottom: 15px;
}

/* Botão */
.card-body a {
  text-decoration: none;
}

.card-body .btn {
  background-color: #0d6efd;
  border: none;
  transition: background-color 0.2s ease;
}

.card-body .btn:hover {
  background-color: #0b5ed7;
}
</style>
<section class="produtos">
  <div class="container">
    <h2>🚘 Lista de Carros</h2>
    <div class="row justify-content-center">
      <?php if (!empty($produto) && is_array($produto)): ?>
        <?php foreach ($produto as $item): ?>
          <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card">
              <img src="<?= $this->asset(htmlspecialchars($item['Imagem'])); ?>" alt="<?= htmlspecialchars($item['Nome']) ?>" class="card-img-top">
              <div class="card-body text-center">
                <h3><?= htmlspecialchars($item['Nome']) ?></h3>
                <p>Preço: <strong>R$ <?= number_format($item['Preco'], 2, ',', '.') ?></strong></p>
                <a href="/produto/<?= urlencode($item['Nome']) ?>" class="btn btn-primary btn-sm">Ver detalhes</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center">
          <p class="text-muted">Nenhum carro encontrado.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php $this->stop(); ?>
