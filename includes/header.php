<?php
// includes/header.php
$modulo_atual = $_GET['modulo'] ?? 'dashboard';

// Títulos e ícones dos módulos
$modulos_info = [
    'dashboard' => ['nome' => 'Dashboard Principal', 'icone' => 'chart-pie'],
    'eventos' => ['nome' => 'Eventos', 'icone' => 'calendar-alt'],
    'jornalismo' => ['nome' => 'Jornalismo', 'icone' => 'newspaper'],
    'marketing' => ['nome' => 'Marketing', 'icone' => 'bullhorn'],
    'aniversario' => ['nome' => 'Aniversário', 'icone' => 'birthday-cake'],
    'contratos' => ['nome' => 'Contratos', 'icone' => 'file-signature'],
    'atribuicoes' => ['nome' => 'Atribuições', 'icone' => 'tasks'],
    'checklist' => ['nome' => 'Checklist', 'icone' => 'check-square'],
    'cautela' => ['nome' => 'Cautela', 'icone' => 'clipboard-list'],
    'cerimonial' => ['nome' => 'Cerimonial', 'icone' => 'users'],
    'apresentacao' => ['nome' => 'Apresentação', 'icone' => 'tv'],
    'gestao' => ['nome' => 'Gestão', 'icone' => 'cogs'],
    'perfil' => ['nome' => 'Meu Perfil', 'icone' => 'user']
];

$titulo = $modulos_info[$modulo_atual]['nome'] ?? 'Sistema';
$icone = $modulos_info[$modulo_atual]['icone'] ?? 'home';
?>

<div class="header">
    <h2>
        <i class="fas fa-<?php echo $icone; ?>"></i> 
        <?php echo $titulo; ?>
    </h2>
    
    <div class="header-actions">
        <!-- Botões específicos por módulo serão adicionados via JavaScript -->
    </div>
</div>