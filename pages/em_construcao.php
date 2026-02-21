<?php
$modulo = $_GET['modulo'] ?? 'modulo';
$nome_modulo = ucfirst($modulo);
?>

<div style="text-align: center; padding: 80px 20px; background: white; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <i class="fas fa-tools" style="font-size: 80px; color: #e74c3c; margin-bottom: 20px;"></i>
    <h2 style="color: #2c3e50; margin-bottom: 15px;">Módulo em Construção</h2>
    <p style="color: #7f8c8d; font-size: 1.1rem; margin-bottom: 30px;">
        O módulo <strong><?php echo $nome_modulo; ?></strong> está sendo desenvolvido.
    </p>
    <a href="index.php?modulo=dashboard" class="btn btn-primary">
        <i class="fas fa-home"></i> Ir para Dashboard
    </a>
</div>

<style>
.btn-primary {
    background-color: #e74c3c;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}
.btn-primary:hover {
    background-color: #c0392b;
}
</style>