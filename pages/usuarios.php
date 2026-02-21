<?php
// pages/usuarios.php
// Gerenciamento de usuários com permissões de módulos - MOSTRA TODOS OS MÓDULOS

require_once 'config/database.php';
require_once 'config/session.php';

// Verificar permissão básica (apenas master e admin podem acessar esta página)
if (!in_array($_SESSION['usuario_tipo'], ['master', 'admin'])) {
    header("Location: index.php?modulo=dashboard&erro=acesso_negado");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$usuario_tipo = $_SESSION['usuario_tipo'];
$usuario_id = $_SESSION['usuario_id'];

// Buscar TODOS os módulos disponíveis no sistema (inclusive os não prontos)
$query = "SELECT * FROM modulos_sistema ORDER BY ordem, nome";
$stmt = $db->query($query);
$modulos_disponiveis = $stmt->fetchAll();

// Se a tabela modulos_sistema não existir ou estiver vazia, usar lista padrão
if (empty($modulos_disponiveis)) {
    $modulos_disponiveis = [
        ['nome' => 'dashboard', 'titulo' => 'Dashboard Principal', 'icone' => 'chart-pie', 'status' => 'ativo'],
        ['nome' => 'eventos', 'titulo' => 'Eventos', 'icone' => 'calendar-alt', 'status' => 'ativo'],
        ['nome' => 'jornalismo', 'titulo' => 'Jornalismo', 'icone' => 'newspaper', 'status' => 'desenvolvimento'],
        ['nome' => 'marketing', 'titulo' => 'Marketing', 'icone' => 'bullhorn', 'status' => 'desenvolvimento'],
        ['nome' => 'aniversario', 'titulo' => 'Aniversário', 'icone' => 'birthday-cake', 'status' => 'desenvolvimento'],
        ['nome' => 'contratos', 'titulo' => 'Contratos', 'icone' => 'file-signature', 'status' => 'desenvolvimento'],
        ['nome' => 'atribuicoes', 'titulo' => 'Atribuições', 'icone' => 'tasks', 'status' => 'desenvolvimento'],
        ['nome' => 'checklist', 'titulo' => 'Checklist', 'icone' => 'check-square', 'status' => 'desenvolvimento'],
        ['nome' => 'cautela', 'titulo' => 'Cautela', 'icone' => 'clipboard-list', 'status' => 'desenvolvimento'],
        ['nome' => 'cerimonial', 'titulo' => 'Cerimonial', 'icone' => 'users', 'status' => 'desenvolvimento'],
        ['nome' => 'apresentacao', 'titulo' => 'Apresentação', 'icone' => 'tv', 'status' => 'ativo'],
        ['nome' => 'gestao', 'titulo' => 'Gestão', 'icone' => 'cogs', 'status' => 'desenvolvimento'],
        ['nome' => 'usuarios', 'titulo' => 'Usuários', 'icone' => 'users-cog', 'status' => 'ativo'],
        ['nome' => 'perfil', 'titulo' => 'Meu Perfil', 'icone' => 'user', 'status' => 'ativo']
    ];
}

// Buscar usuários com suas permissões de módulos
$query = "SELECT u.*, 
          GROUP_CONCAT(um.modulo_nome SEPARATOR ',') as modulos_permitidos
          FROM usuarios u 
          LEFT JOIN usuarios_modulos um ON u.id = um.usuario_id
          GROUP BY u.id
          ORDER BY u.id DESC";
$stmt = $db->query($query);
$usuarios = $stmt->fetchAll();

// Processar modulos_permitidos para cada usuário
foreach ($usuarios as &$usuario) {
    $usuario['modulos_array'] = $usuario['modulos_permitidos'] ? explode(',', $usuario['modulos_permitidos']) : [];
}
?>

<div class="usuarios-page">
    <div class="filters" style="background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 5px solid #e74c3c;">
        <h3 style="margin-bottom: 15px; color: #2c3e50; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-users-cog" style="color: #e74c3c;"></i> Gerenciar Usuários e Permissões
        </h3>
        <div class="filter-group" style="display: flex; flex-wrap: wrap; gap: 15px;">
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <button class="btn btn-success" onclick="abrirModalUsuario()" style="padding: 12px 25px; background: #27ae60; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-user-plus"></i> Novo Usuário
                </button>
            </div>
            <div class="filter-item" style="flex: 2; min-width: 300px;">
                <input type="text" id="buscar-usuario" placeholder="Buscar usuário por nome, email ou cargo..." style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
        </div>
    </div>
    
    <div class="events-table-container" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 15px rgba(0,0,0,0.1);">
        <div class="table-responsive" style="overflow-x: auto;">
            <table class="usuarios-table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #2c3e50; color: white;">
                        <th style="padding: 15px; text-align: left;">ID</th>
                        <th style="padding: 15px; text-align: left;">Nome</th>
                        <th style="padding: 15px; text-align: left;">Email</th>
                        <th style="padding: 15px; text-align: left;">Tipo</th>
                        <th style="padding: 15px; text-align: left;">Cargo</th>
                        <th style="padding: 15px; text-align: left;">Módulos Liberados</th>
                        <th style="padding: 15px; text-align: left;">Status</th>
                        <th style="padding: 15px; text-align: left;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px;">#<?php echo $usuario['id']; ?></td>
                        <td style="padding: 15px;"><?php echo htmlspecialchars($usuario['nome']); ?></td>
                        <td style="padding: 15px;"><?php echo htmlspecialchars($usuario['email']); ?></td>
                        <td style="padding: 15px;">
                            <span class="badge" style="display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; 
                                <?php 
                                if ($usuario['tipo'] == 'master') echo 'background: #e74c3c; color: white;';
                                elseif ($usuario['tipo'] == 'admin') echo 'background: #3498db; color: white;';
                                else echo 'background: #95a5a6; color: white;';
                                ?>">
                                <?php 
                                if ($usuario['tipo'] == 'master') echo 'Master';
                                elseif ($usuario['tipo'] == 'admin') echo 'Administrador';
                                else echo 'Usuário';
                                ?>
                            </span>
                        </td>
                        <td style="padding: 15px;"><?php echo htmlspecialchars($usuario['cargo'] ?? '-'); ?></td>
                        <td style="padding: 15px;">
                            <div style="display: flex; flex-wrap: wrap; gap: 5px; max-width: 300px;">
                                <?php 
                                $modulos_exibidos = array_slice($usuario['modulos_array'], 0, 3);
                                foreach ($modulos_exibidos as $modulo): 
                                ?>
                                <span style="background: #ecf0f1; color: #2c3e50; padding: 3px 8px; border-radius: 15px; font-size: 0.75rem; font-weight: 600;">
                                    <?php echo ucfirst($modulo); ?>
                                </span>
                                <?php endforeach; ?>
                                <?php if (count($usuario['modulos_array']) > 3): ?>
                                <span style="background: #ecf0f1; color: #2c3e50; padding: 3px 8px; border-radius: 15px; font-size: 0.75rem; font-weight: 600;">
                                    +<?php echo count($usuario['modulos_array']) - 3; ?>
                                </span>
                                <?php endif; ?>
                                <?php if (empty($usuario['modulos_array'])): ?>
                                <span style="color: #7f8c8d; font-style: italic;">Nenhum</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td style="padding: 15px;">
                            <?php if ($usuario['ativo']): ?>
                                <span style="color: #27ae60; font-weight: 600; background: #e9f7ef; padding: 4px 10px; border-radius: 20px;">Ativo</span>
                            <?php else: ?>
                                <span style="color: #e74c3c; font-weight: 600; background: #fdedec; padding: 4px 10px; border-radius: 20px;">Inativo</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 15px;">
                            <div style="display: flex; gap: 8px;">
                                <button class="action-btn edit" onclick="editarUsuario(<?php echo $usuario['id']; ?>)" title="Editar" style="width: 35px; height: 35px; border-radius: 50%; background: #f39c12; border: none; color: white; cursor: pointer; transition: all 0.3s;">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <?php if ($usuario_tipo == 'master' && $usuario['id'] != $usuario_id): ?>
                                <button class="action-btn delete" onclick="excluirUsuario(<?php echo $usuario['id']; ?>)" title="Excluir" style="width: 35px; height: 35px; border-radius: 50%; background: #e74c3c; border: none; color: white; cursor: pointer; transition: all 0.3s;">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal de Usuário -->
<div class="modal" id="usuarioModal">
    <div class="modal-content" style="background: white; border-radius: 10px; max-width: 800px; width: 95%; max-height: 90vh; overflow-y: auto;">
        <div class="modal-header" style="background: #2c3e50; color: white; padding: 20px; border-radius: 10px 10px 0 0; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 10;">
            <h3 id="usuarioModalTitle" style="margin: 0; display: flex; align-items: center; gap: 8px;"><i class="fas fa-user-plus" style="color: #e74c3c;"></i> Novo Usuário</h3>
            <button class="close-modal" onclick="fecharModal('usuarioModal')" style="background: none; border: none; color: white; font-size: 1.8rem; cursor: pointer;">&times;</button>
        </div>
        <div class="modal-body" style="padding: 25px;">
            <form id="usuarioForm">
                <input type="hidden" id="usuario-id">
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-user" style="color: #e74c3c;"></i> Nome Completo *</label>
                    <input type="text" id="usuario-nome" required placeholder="Digite o nome completo" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-envelope" style="color: #e74c3c;"></i> E-mail *</label>
                    <input type="email" id="usuario-email" required placeholder="email@exemplo.com" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label id="senha-label" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-lock" style="color: #e74c3c;"></i> Senha *</label>
                    <input type="password" id="usuario-senha" placeholder="Mínimo 6 caracteres" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                    <small id="senha-helper" style="color: #7f8c8d; display: block; margin-top: 5px;">Para novo usuário, a senha é obrigatória</small>
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-tag" style="color: #e74c3c;"></i> Tipo de Usuário *</label>
                    <select id="usuario-tipo" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                        <option value="">Selecione...</option>
                        <option value="usuario">Usuário Comum</option>
                        <option value="admin">Administrador</option>
                        <?php if ($usuario_tipo == 'master'): ?>
                        <option value="master">Master</option>
                        <?php endif; ?>
                    </select>
                    <small style="color: #7f8c8d; display: block; margin-top: 5px;">
                        <?php if ($usuario_tipo == 'master'): ?>
                        <i class="fas fa-info-circle"></i> Master: Acesso total | Admin: Gerencia usuários | Usuário: Acesso básico
                        <?php elseif ($usuario_tipo == 'admin'): ?>
                        <i class="fas fa-info-circle"></i> Admin: Pode criar apenas Admin e Usuários (não pode criar Master)
                        <?php endif; ?>
                    </small>
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-briefcase" style="color: #e74c3c;"></i> Cargo/Função</label>
                    <input type="text" id="usuario-cargo" placeholder="Ex: Jornalista, Analista, Coordenador..." style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                
                <!-- Seção de Permissões de Módulos - TODOS OS MÓDULOS DISPONÍVEIS -->
                <div style="margin: 30px 0 20px; border-top: 2px solid #e74c3c; padding-top: 20px;">
                    <h4 style="color: #2c3e50; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-cubes" style="color: #e74c3c;"></i> Módulos do Sistema
                    </h4>
                    <p style="color: #7f8c8d; margin-bottom: 15px; font-size: 0.9rem;">
                        Selecione os módulos que este usuário terá acesso. Usuários do tipo Master e Admin têm acesso a todos os módulos automaticamente.
                        <span style="display: block; margin-top: 5px; color: #e67e22;">
                            <i class="fas fa-info-circle"></i> Módulos em desenvolvimento também estão listados para você já ir configurando as permissões futuras.
                        </span>
                    </p>
                    
                    <div id="modulos-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 10px; max-height: 400px; overflow-y: auto; padding: 15px; background: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">
                        <?php foreach ($modulos_disponiveis as $modulo): 
                            $status_class = $modulo['status'] != 'ativo' ? 'status-dev' : '';
                            $status_text = $modulo['status'] != 'ativo' ? ' (Em desenvolvimento)' : '';
                        ?>
                        <label class="modulo-checkbox <?php echo $status_class; ?>" style="display: flex; align-items: center; gap: 8px; padding: 8px; background: white; border-radius: 5px; border: 1px solid <?php echo $modulo['status'] == 'ativo' ? '#eee' : '#f39c12'; ?>; cursor: pointer; transition: all 0.3s; <?php echo $modulo['status'] != 'ativo' ? 'border-left: 4px solid #f39c12;' : ''; ?>">
                            <input type="checkbox" name="modulos[]" value="<?php echo htmlspecialchars($modulo['nome']); ?>" class="modulo-input" style="width: 18px; height: 18px; cursor: pointer; accent-color: #e74c3c;">
                            <span>
                                <i class="fas fa-<?php echo $modulo['icone']; ?>" style="color: #e74c3c; width: 20px; margin-right: 5px;"></i>
                                <?php echo htmlspecialchars($modulo['titulo']); ?>
                                <?php if ($modulo['status'] != 'ativo'): ?>
                                <small style="color: #f39c12; font-size: 0.7rem; margin-left: 5px;">(em breve)</small>
                                <?php endif; ?>
                            </span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    
                    <div style="margin-top: 15px; display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap;">
                        <button type="button" class="btn btn-sm btn-secondary" onclick="selecionarTodosModulos()" style="padding: 8px 15px; background: #95a5a6; border: none; border-radius: 4px; color: white; cursor: pointer;">
                            <i class="fas fa-check-double"></i> Selecionar Todos
                        </button>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="limparTodosModulos()" style="padding: 8px 15px; background: #95a5a6; border: none; border-radius: 4px; color: white; cursor: pointer;">
                            <i class="fas fa-times"></i> Limpar Todos
                        </button>
                        <button type="button" class="btn btn-sm btn-info" onclick="selecionarModulosAtivos()" style="padding: 8px 15px; background: #3498db; border: none; border-radius: 4px; color: white; cursor: pointer;">
                            <i class="fas fa-rocket"></i> Apenas Módulos Prontos
                        </button>
                    </div>
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-circle" style="color: #e74c3c;"></i> Status</label>
                    <select id="usuario-ativo" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                        <option value="1">Ativo</option>
                        <option value="0">Inativo</option>
                    </select>
                </div>
            </form>
        </div>
        <div class="modal-footer" style="background: #f8f9fa; padding: 20px; border-top: 1px solid #ddd; display: flex; justify-content: flex-end; gap: 10px; position: sticky; bottom: 0;">
            <button class="btn btn-danger" onclick="fecharModal('usuarioModal')" style="padding: 10px 20px; background: #e74c3c; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer;">Cancelar</button>
            <button class="btn btn-success" onclick="salvarUsuario()" style="padding: 10px 20px; background: #27ae60; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer;">Salvar Usuário</button>
        </div>
    </div>
</div>

<style>
/* Estilo para os checkboxes de módulo */
.modulo-checkbox {
    transition: all 0.3s;
    position: relative;
}

.modulo-checkbox:hover {
    background: #fef5f5 !important;
    border-color: #e74c3c !important;
    transform: translateY(-2px);
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.modulo-checkbox:has(input:checked) {
    background: #fef5f5 !important;
    border-color: #e74c3c !important;
    font-weight: 500;
}

.modulo-checkbox.status-dev {
    opacity: 0.9;
    background: #fff9e6;
}

.modulo-checkbox.status-dev:hover {
    background: #fff3d4 !important;
}

/* Scroll personalizado para a área de módulos */
#modulos-container::-webkit-scrollbar {
    width: 8px;
}

#modulos-container::-webkit-scrollbar-track {
    background: #ecf0f1;
    border-radius: 10px;
}

#modulos-container::-webkit-scrollbar-thumb {
    background: #e74c3c;
    border-radius: 10px;
}

#modulos-container::-webkit-scrollbar-thumb:hover {
    background: #c0392b;
}

.btn-info {
    background: #3498db;
    color: white;
    border: none;
    transition: all 0.3s;
}

.btn-info:hover {
    background: #2980b9;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(52,152,219,0.3);
}
</style>

<script>
// Função para abrir o modal de usuário
function abrirModalUsuario(usuarioId = null) {
    document.getElementById('usuarioForm').reset();
    document.getElementById('usuario-id').value = '';
    document.getElementById('usuario-senha').required = true;
    document.getElementById('senha-label').innerHTML = '<i class="fas fa-lock" style="color: #e74c3c;"></i> Senha *';
    document.getElementById('senha-helper').style.display = 'block';
    
    // Habilitar todos os checkboxes
    document.querySelectorAll('.modulo-input').forEach(cb => {
        cb.disabled = false;
    });
    
    // Limitar opções baseado no tipo do usuário logado
    const tipoSelect = document.getElementById('usuario-tipo');
    const options = tipoSelect.options;
    
    <?php if ($usuario_tipo == 'admin'): ?>
    // Admin não pode criar Master
    for (let i = 0; i < options.length; i++) {
        if (options[i].value === 'master') {
            options[i].disabled = true;
            options[i].style.display = 'none';
        }
    }
    <?php endif; ?>
    
    // Adicionar evento de change no tipo de usuário
    tipoSelect.onchange = function() {
        const tipo = this.value;
        const checkboxes = document.querySelectorAll('.modulo-input');
        
        // Se for Master ou Admin, desabilitar checkboxes (acesso total)
        if (tipo === 'master' || tipo === 'admin') {
            checkboxes.forEach(cb => {
                cb.checked = true;
                cb.disabled = true;
            });
        } else {
            // Se for usuário comum, habilitar checkboxes
            checkboxes.forEach(cb => {
                cb.disabled = false;
            });
        }
    };
    
    if (usuarioId) {
        document.getElementById('usuarioModalTitle').innerHTML = '<i class="fas fa-user-edit" style="color: #e74c3c;"></i> Editar Usuário';
        carregarDadosUsuario(usuarioId);
    } else {
        document.getElementById('usuarioModalTitle').innerHTML = '<i class="fas fa-user-plus" style="color: #e74c3c;"></i> Novo Usuário';
        document.getElementById('usuario-ativo').value = '1';
        
        // Resetar checkboxes
        document.querySelectorAll('.modulo-input').forEach(cb => {
            cb.checked = false;
            cb.disabled = false;
        });
    }
    
    abrirModal('usuarioModal');
}

// Função para carregar dados do usuário para edição
function carregarDadosUsuario(usuarioId) {
    mostrarLoading();
    
    fetch(`api/usuarios.php?acao=get&id=${usuarioId}`)
        .then(response => response.json())
        .then(data => {
            esconderLoading();
            
            if (data.success) {
                document.getElementById('usuario-id').value = data.data.id;
                document.getElementById('usuario-nome').value = data.data.nome;
                document.getElementById('usuario-email').value = data.data.email;
                document.getElementById('usuario-tipo').value = data.data.tipo;
                document.getElementById('usuario-cargo').value = data.data.cargo || '';
                document.getElementById('usuario-ativo').value = data.data.ativo;
                
                // Carregar módulos do usuário
                if (data.data.modulos && data.data.modulos.length > 0) {
                    document.querySelectorAll('.modulo-input').forEach(cb => {
                        cb.checked = data.data.modulos.includes(cb.value);
                    });
                }
                
                // Disparar evento change no tipo para ajustar checkboxes
                document.getElementById('usuario-tipo').dispatchEvent(new Event('change'));
                
                document.getElementById('usuario-senha').required = false;
                document.getElementById('senha-label').innerHTML = '<i class="fas fa-lock" style="color: #e74c3c;"></i> Nova Senha (deixe em branco para manter)';
                document.getElementById('senha-helper').style.display = 'none';
            } else {
                alert('Erro ao carregar dados: ' + data.erro);
            }
        })
        .catch(error => {
            esconderLoading();
            console.error('Erro:', error);
            alert('Erro ao carregar dados do usuário');
        });
}

// Função para salvar usuário
function salvarUsuario() {
    const nome = document.getElementById('usuario-nome').value;
    const email = document.getElementById('usuario-email').value;
    const tipo = document.getElementById('usuario-tipo').value;
    const senha = document.getElementById('usuario-senha').value;
    const usuarioId = document.getElementById('usuario-id').value;
    
    if (!nome || !email || !tipo) {
        alert('Preencha todos os campos obrigatórios');
        return;
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('E-mail inválido');
        return;
    }
    
    if (!usuarioId && (!senha || senha.length < 6)) {
        alert('A senha deve ter pelo menos 6 caracteres');
        return;
    }
    
    // Coletar módulos selecionados
    const modulos = [];
    document.querySelectorAll('.modulo-input:checked').forEach(cb => {
        modulos.push(cb.value);
    });
    
    const dados = {
        id: usuarioId,
        nome: nome,
        email: email,
        tipo: tipo,
        cargo: document.getElementById('usuario-cargo').value,
        ativo: document.getElementById('usuario-ativo').value,
        modulos: modulos
    };
    
    if (senha) {
        dados.senha = senha;
    }
    
    mostrarLoading();
    
    fetch('api/usuarios.php?acao=salvar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(dados)
    })
    .then(response => response.json())
    .then(data => {
        esconderLoading();
        
        if (data.success) {
            mostrarNotificacao(usuarioId ? '✅ Usuário atualizado!' : '✅ Usuário criado!', 'success');
            fecharModal('usuarioModal');
            location.reload();
        } else {
            alert('❌ Erro: ' + data.erro);
        }
    })
    .catch(error => {
        esconderLoading();
        console.error('Erro:', error);
        alert('Erro ao salvar usuário');
    });
}

// Função para editar usuário
function editarUsuario(usuarioId) {
    abrirModalUsuario(usuarioId);
}

// Função para excluir usuário
function excluirUsuario(usuarioId) {
    if (!confirm('Tem certeza que deseja excluir este usuário? Esta ação não pode ser desfeita.')) return;
    
    mostrarLoading();
    
    fetch('api/usuarios.php?acao=excluir', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: usuarioId })
    })
    .then(response => response.json())
    .then(data => {
        esconderLoading();
        
        if (data.success) {
            mostrarNotificacao('✅ Usuário excluído!', 'success');
            location.reload();
        } else {
            alert('❌ Erro: ' + data.erro);
        }
    })
    .catch(error => {
        esconderLoading();
        console.error('Erro:', error);
        alert('Erro ao excluir usuário');
    });
}

// Funções auxiliares para seleção de módulos
function selecionarTodosModulos() {
    document.querySelectorAll('.modulo-input:not(:disabled)').forEach(cb => {
        cb.checked = true;
    });
}

function limparTodosModulos() {
    document.querySelectorAll('.modulo-input:not(:disabled)').forEach(cb => {
        cb.checked = false;
    });
}

function selecionarModulosAtivos() {
    // Esta função precisaria saber quais módulos estão ativos
    // Por enquanto, vamos selecionar os módulos principais
    const modulosAtivos = ['dashboard', 'eventos', 'apresentacao', 'perfil', 'usuarios'];
    document.querySelectorAll('.modulo-input:not(:disabled)').forEach(cb => {
        cb.checked = modulosAtivos.includes(cb.value);
    });
}

// Busca em tempo real
document.getElementById('buscar-usuario')?.addEventListener('input', function(e) {
    const termo = e.target.value.toLowerCase();
    const linhas = document.querySelectorAll('.usuarios-table tbody tr');
    
    linhas.forEach(linha => {
        const texto = linha.textContent.toLowerCase();
        linha.style.display = texto.includes(termo) ? '' : 'none';
    });
});

// Funções de modal (fallback)
function abrirModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function fecharModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

function mostrarLoading(mensagem) {
    if (window.mostrarLoading) {
        window.mostrarLoading(mensagem);
    } else {
        console.log('Loading:', mensagem);
    }
}

function esconderLoading() {
    if (window.esconderLoading) {
        window.esconderLoading();
    }
}

function mostrarNotificacao(mensagem, tipo) {
    if (window.mostrarNotificacao) {
        window.mostrarNotificacao(mensagem, tipo);
    } else {
        alert(mensagem);
    }
}
</script>