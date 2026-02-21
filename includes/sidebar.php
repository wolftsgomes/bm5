<?php
// includes/sidebar.php
$modulo_atual = $_GET['modulo'] ?? 'dashboard';
$usuario_tipo = $_SESSION['usuario_tipo'] ?? 'usuario';
$usuario_nome = $_SESSION['usuario_nome'] ?? 'Usuário';
?>

<aside class="sidebar">
    <div class="logo">
        <h1>BM-5 <span>CCSBM</span></h1>
        <span>Sistema Integrado</span>
    </div>
    
    <div class="user-info">
        <i class="fas fa-user-shield"></i>
        <div>
            <strong><?php echo htmlspecialchars($usuario_nome); ?></strong>
            <small>
                <?php 
                if ($usuario_tipo == 'master') echo '<i class="fas fa-crown"></i> Administrador Master';
                elseif ($usuario_tipo == 'admin') echo '<i class="fas fa-user-tie"></i> Administrador';
                else echo '<i class="fas fa-user"></i> Usuário';
                ?>
            </small>
        </div>
    </div>
    
    <ul class="nav-menu">
        <!-- DASHBOARD PRINCIPAL -->
        <li class="nav-item">
            <a href="index.php?modulo=dashboard" class="nav-link <?php echo $modulo_atual == 'dashboard' ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard Principal</span>
            </a>
        </li>
        
        <!-- MENU 1: EVENTOS -->
        <li class="nav-item">
            <a href="index.php?modulo=eventos" class="nav-link <?php echo $modulo_atual == 'eventos' ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i>
                <span>Eventos</span>
            </a>
        </li>
        
        <!-- MENU 2: JORNALISMO -->
        <li class="nav-item">
            <a href="index.php?modulo=jornalismo" class="nav-link <?php echo $modulo_atual == 'jornalismo' ? 'active' : ''; ?>">
                <i class="fas fa-newspaper"></i>
                <span>Jornalismo</span>
            </a>
        </li>
        
        <!-- MENU 3: MARKETING -->
        <li class="nav-item">
            <a href="index.php?modulo=marketing" class="nav-link <?php echo $modulo_atual == 'marketing' ? 'active' : ''; ?>">
                <i class="fas fa-bullhorn"></i>
                <span>Marketing</span>
            </a>
        </li>
        
        <!-- MENU 4: ANIVERSÁRIO -->
        <li class="nav-item">
            <a href="index.php?modulo=aniversario" class="nav-link <?php echo $modulo_atual == 'aniversario' ? 'active' : ''; ?>">
                <i class="fas fa-birthday-cake"></i>
                <span>Aniversário</span>
            </a>
        </li>
        
        <!-- MENU 5: CONTRATOS -->
        <li class="nav-item">
            <a href="index.php?modulo=contratos" class="nav-link <?php echo $modulo_atual == 'contratos' ? 'active' : ''; ?>">
                <i class="fas fa-file-signature"></i>
                <span>Contratos</span>
            </a>
        </li>
        
        <!-- MENU 6: ATRIBUIÇÕES -->
        <li class="nav-item">
            <a href="index.php?modulo=atribuicoes" class="nav-link <?php echo $modulo_atual == 'atribuicoes' ? 'active' : ''; ?>">
                <i class="fas fa-tasks"></i>
                <span>Atribuições</span>
            </a>
        </li>
        
        <!-- MENU 7: CHECKLIST -->
        <li class="nav-item">
            <a href="index.php?modulo=checklist" class="nav-link <?php echo $modulo_atual == 'checklist' ? 'active' : ''; ?>">
                <i class="fas fa-check-square"></i>
                <span>Checklist</span>
            </a>
        </li>
        
        <!-- MENU 8: CAUTELA -->
        <li class="nav-item">
            <a href="index.php?modulo=cautela" class="nav-link <?php echo $modulo_atual == 'cautela' ? 'active' : ''; ?>">
                <i class="fas fa-clipboard-list"></i>
                <span>Cautela</span>
            </a>
        </li>
        
        <!-- MENU 9: CERIMONIAL -->
        <li class="nav-item">
            <a href="index.php?modulo=cerimonial" class="nav-link <?php echo $modulo_atual == 'cerimonial' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Cerimonial</span>
            </a>
        </li>
        
        <!-- MENU 10: APRESENTAÇÃO -->
        <li class="nav-item">
            <a href="index.php?modulo=apresentacao" class="nav-link <?php echo $modulo_atual == 'apresentacao' ? 'active' : ''; ?>">
                <i class="fas fa-tv"></i>
                <span>Apresentação</span>
            </a>
        </li>
        
        <!-- MENU 11: GESTÃO (apenas master) -->
        <?php if ($usuario_tipo == 'master'): ?>
        <li class="nav-item">
            <a href="index.php?modulo=gestao" class="nav-link <?php echo $modulo_atual == 'gestao' ? 'active' : ''; ?>">
                <i class="fas fa-cogs"></i>
                <span>Gestão</span>
            </a>
        </li>
        <?php endif; ?>
        
        <!-- ========== MENU USUÁRIOS (ADICIONADO MANUALMENTE) ========== -->
        <?php if (in_array($usuario_tipo, ['master', 'admin'])): ?>
        <li class="nav-item">
            <a href="index.php?modulo=usuarios" class="nav-link <?php echo $modulo_atual == 'usuarios' ? 'active' : ''; ?>">
                <i class="fas fa-users-cog"></i>
                <span>Usuários</span>
            </a>
        </li>
        <?php endif; ?>
        
        <!-- MENU PERFIL -->
        <li class="nav-item">
            <a href="index.php?modulo=perfil" class="nav-link <?php echo $modulo_atual == 'perfil' ? 'active' : ''; ?>">
                <i class="fas fa-user-circle"></i>
                <span>Meu Perfil</span>
            </a>
        </li>
        
        <!-- SAIR -->
        <li class="nav-item">
            <a href="logout.php" class="nav-link" style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 10px;">
                <i class="fas fa-sign-out-alt"></i>
                <span>Sair</span>
            </a>
        </li>
    </ul>
    
    <div class="sidebar-footer">
        <small>© 2026 BM-5 CCSBM<br>Versão 2.0</small>
    </div>
</aside>