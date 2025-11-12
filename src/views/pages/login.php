 <?php $this->layout('layouts::default'); ?>

<?php $this->start('main_c') ?>
<form class="w-50 m-auto mt-3 border p-3" action="/login/auth" method="post">
    <h1>Login</h1>
    <input type="email" name="email" placeholder="Digite seu email">
    <input type="password" name="senha" placeholder="Digite sua senha">
    <button type="submit">Enviar</button>
</form>

<?php $this->stop() ?>


<?php $this->start('style'); ?>
<link href="<?= $this->asset('css/login.css'); ?>" rel="stylesheet">
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
    function Breno(){
        alert('Olá mundo!');
    }
</script>
<?php $this->stop(); ?>