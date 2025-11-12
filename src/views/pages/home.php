<?php $this->layout('layouts::default'); ?>

<?php $this->start('main_c'); ?>
<h1>Olá <?= $this->e($nome_usuario)?> !</h1>
<p>Sejam bem vindos ao meu primeiro site!</p>
<a href="/about">Sobre nós</a>
<img src="<?= $this->asset("img/personagem.webp") ?>" alt=imagem>
<?php $this->stop(); ?>

<?php $this->start('footer_C'); ?>
<p>Davi.com</p>
<?php $this->stop(); ?>

