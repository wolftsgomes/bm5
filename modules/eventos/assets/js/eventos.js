
const API_URL = window.API_URL || (() => {
    const host = window.location.host;
    const protocol = window.location.protocol + '//';
    
    // Fallback caso a variável global não exista
    if (host.includes('localhost') || host.includes('127.0.0.1')) {
        return protocol + host + '/bm5/api/';
    } else {
        return protocol + host + '/api/';
    }
})();

console.log('API URL (eventos.js):', API_URL);

// =====================================================
// INICIALIZAÇÃO
// =====================================================

document.addEventListener('DOMContentLoaded', function() {
    console.log('Módulo Eventos inicializado');
    carregarEventos();
    inicializarCheckboxes();
    inicializarUpload();
    inicializarEventListeners();
});

function inicializarEventListeners() {
    // Fechar modais com ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                if (modal.style.display === 'flex') {
                    fecharModal(modal.id);
                }
            });
        }
    });

    // Fechar modal ao clicar fora
    window.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            fecharModal(e.target.id);
        }
    });
}

// =====================================================
// FUNÇÕES DE CARREGAMENTO DE EVENTOS
// =====================================================

function carregarEventos() {
    const params = new URLSearchParams();
    
    // Coletar valores dos filtros
    const tipo = document.getElementById('filter-type')?.value;
    const status = document.getElementById('filter-status')?.value;
    const dataInicio = document.getElementById('filter-date-start')?.value;
    const dataFim = document.getElementById('filter-date-end')?.value;
    const municipio = document.getElementById('filter-municipio')?.value;
    const ubm = document.getElementById('filter-ubm')?.value;
    const cerimonial = document.getElementById('filter-cerimonial')?.value;
    const tipoApoio = document.getElementById('filter-tipo-apoio')?.value;
    
    if (tipo && tipo !== '') params.append('tipo', tipo);
    if (status && status !== '') params.append('status', status);
    if (dataInicio && dataInicio !== '') params.append('data_inicio', dataInicio);
    if (dataFim && dataFim !== '') params.append('data_fim', dataFim);
    if (municipio && municipio !== '') params.append('municipio', municipio);
    if (ubm && ubm !== '') params.append('ubm', ubm);
    if (cerimonial && cerimonial !== '') params.append('cerimonial', cerimonial);
    if (tipoApoio && tipoApoio !== '') params.append('tipo_apoio', tipoApoio);
    
    const tbody = document.getElementById('events-table-body');
    if (tbody) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9" style="text-align: center; padding: 30px;">
                    <div class="spinner" style="border: 4px solid #f3f3f3; border-top: 4px solid #e74c3c; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 0 auto 15px;"></div>
                    <p style="margin-top: 10px; color: #7f8c8d;">Carregando eventos...</p>
                </td>
            </tr>
        `;
    }
    
    // CORREÇÃO: Usar API_URL dinâmica
    fetch(`${API_URL}eventos.php?acao=listar&${params.toString()}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`Erro HTTP: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                atualizarTabelaEventos(data.data);
            } else {
                mostrarErro('Erro ao carregar eventos: ' + (data.erro || 'Erro desconhecido'));
            }
        })
        .catch(error => {
            console.error('Erro detalhado:', error);
            console.error('URL tentada:', `${API_URL}eventos.php?acao=listar&${params.toString()}`);
            mostrarErro('Erro de conexão: ' + error.message);
        });
}

function atualizarTabelaEventos(eventos) {
    const tbody = document.getElementById('events-table-body');
    if (!tbody) return;
    
    if (!eventos || eventos.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9" style="text-align: center; padding: 40px;">
                    <i class="fas fa-calendar-times" style="font-size: 48px; color: #ccc; margin-bottom: 10px;"></i>
                    <p style="color: #7f8c8d; margin-bottom: 15px;">Nenhum evento encontrado</p>
                    <button class="btn btn-primary" onclick="abrirModalEvento()" style="margin-top: 10px;">
                        <i class="fas fa-plus"></i> Novo Evento
                    </button>
                </td>
            </tr>
        `;
        return;
    }
    
    let html = '';
    
    eventos.forEach(evento => {
        const dataFormatada = formatarData(evento.data);
        const statusClass = `status-${evento.status || 'planejado'}`;
        const statusTexto = capitalize(evento.status || 'planejado');
        
        html += `
            <tr>
                <td><span class="badge" style="background: #e74c3c; color: white; padding: 3px 8px; border-radius: 4px; font-family: monospace;">CCSBM-${new Date(evento.data).getFullYear()}-${String(evento.id).padStart(4, '0')}</span></td>
                <td><strong>${escapeHtml(evento.nome)}</strong></td>
                <td><span class="event-type" style="background: ${getTipoColor(evento.tipo)}20; color: ${getTipoColor(evento.tipo)}; padding: 4px 10px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">${escapeHtml(evento.tipo || 'N/A')}</span></td>
                <td><i class="fas fa-calendar-alt" style="color: #3498db; margin-right: 5px;"></i> ${dataFormatada}</td>
                <td><i class="fas fa-map-marker-alt" style="color: #e74c3c; margin-right: 5px;"></i> ${escapeHtml(evento.local)}</td>
                <td>${escapeHtml(evento.municipio)}</td>
                <td><span class="badge" style="background: #2c3e50; color: white; padding: 3px 8px; border-radius: 4px;">${escapeHtml(evento.ubm || 'N/A')}</span></td>
                <td><span class="${statusClass}">${statusTexto}</span></td>
                <td class="actions">
                    <button class="action-btn view" onclick="verEvento(${evento.id})" title="Visualizar" style="background: #3498db;">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="action-btn edit" onclick="editarEvento(${evento.id})" title="Editar" style="background: #f39c12;">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="action-btn status" onclick="abrirModalStatus(${evento.id})" title="Alterar Status" style="background: #27ae60;">
                        <i class="fas fa-tag"></i>
                    </button>
                    <button class="action-btn history" onclick="verHistorico(${evento.id})" title="Histórico" style="background: #9b59b6;">
                        <i class="fas fa-history"></i>
                    </button>
                    ${window.usuarioTipo === 'master' ? `
                        <button class="action-btn delete" onclick="excluirEvento(${evento.id})" title="Excluir" style="background: #e74c3c;">
                            <i class="fas fa-trash"></i>
                        </button>
                    ` : ''}
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

function getTipoColor(tipo) {
    const cores = {
        'Solenidade Militar': '#e74c3c',
        'Formatura': '#3498db',
        'Evento Esportivo': '#27ae60',
        'Ação Social / Comunitária': '#f39c12',
        'Evento Educacional': '#9b59b6',
        'Evento Comemorativo': '#e67e22',
        'Audiência Pública': '#1abc9c',
        'Outro': '#95a5a6'
    };
    return cores[tipo] || '#95a5a6';
}

// =====================================================
// FUNÇÕES DE FILTRO
// =====================================================

function aplicarFiltros() {
    carregarEventos();
}

function limparFiltros() {
    document.getElementById('filter-type').value = '';
    document.getElementById('filter-status').value = '';
    document.getElementById('filter-date-start').value = '';
    document.getElementById('filter-date-end').value = '';
    document.getElementById('filter-municipio').value = '';
    document.getElementById('filter-ubm').value = '';
    document.getElementById('filter-cerimonial').value = '';
    document.getElementById('filter-tipo-apoio').value = '';
    carregarEventos();
}

// =====================================================
// FUNÇÕES DE MODAL
// =====================================================

function abrirModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        modal.style.opacity = '0';
        setTimeout(() => {
            modal.style.opacity = '1';
        }, 10);
    }
}

function fecharModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.opacity = '0';
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }, 200);
    }
}

function abrirModalEvento(eventoId = null) {
    // Resetar formulário
    document.getElementById('eventForm').reset();
    document.getElementById('event-id').value = '';
    
    // Resetar campos especiais
    document.getElementById('cerimonial-outro-group').style.display = 'none';
    document.getElementById('apoio-outro-group').style.display = 'none';
    document.getElementById('apoio-campos').style.display = 'none';
    
    // Valores padrão
    const hoje = new Date().toISOString().split('T')[0];
    document.getElementById('event-date').value = hoje;
    document.getElementById('event-time-start').value = '08:00';
    document.getElementById('event-time-end').value = '17:00';
    document.getElementById('event-authorities').value = 'Não';
    document.getElementById('event-precisa-apoio').value = '1';
    document.getElementById('event-cerimonial-tipo').value = '';
    document.getElementById('event-responsible').value = 'Cel BM Paulo Correia';
    
    // Desmarcar checkboxes
    document.querySelectorAll('input[name="apoio[]"]').forEach(cb => {
        cb.checked = false;
        cb.disabled = false;
    });
    
    // Habilitar campos
    document.querySelectorAll('#eventForm input, #eventForm select, #eventForm textarea').forEach(el => {
        el.disabled = false;
    });
    
    if (eventoId) {
        document.getElementById('modal-title').innerHTML = '<i class="fas fa-edit" style="color: #e74c3c;"></i> Editar Evento';
        carregarDadosEvento(eventoId);
    } else {
        document.getElementById('modal-title').innerHTML = '<i class="fas fa-plus" style="color: #e74c3c;"></i> Novo Evento';
        document.querySelector('#eventModal .btn-success').style.display = 'inline-flex';
        
        const historicoBtn = document.getElementById('ver-historico-btn');
        if (historicoBtn) historicoBtn.remove();
        
        toggleApoioCampos();
    }
    
    abrirModal('eventModal');
}

function fecharModalEvento() {
    fecharModal('eventModal');
}

function abrirModalStatus(eventoId) {
    document.getElementById('status_evento_id').value = eventoId;
    document.getElementById('novo_status').value = '';
    document.getElementById('status_observacao').value = '';
    document.getElementById('status_senha').value = '';
    abrirModal('statusModal');
}

function abrirModalUpload() {
    abrirModal('uploadModal');
}

// =====================================================
// FUNÇÕES CRUD
// =====================================================

function carregarDadosEvento(eventoId) {
    mostrarLoading('Carregando dados do evento...');
    
    fetch(`${API_URL}eventos.php?acao=get&id=${eventoId}`)
        .then(response => {
            if (!response.ok) throw new Error('Erro na requisição');
            return response.json();
        })
        .then(data => {
            esconderLoading();
            
            if (data.success) {
                const e = data.data;
                
                document.getElementById('event-id').value = e.id;
                document.getElementById('event-name').value = e.nome || '';
                document.getElementById('event-type').value = e.tipo || '';
                document.getElementById('event-date').value = e.data || '';
                document.getElementById('event-time-start').value = e.hora_inicio || '';
                document.getElementById('event-time-end').value = e.hora_termino || '';
                document.getElementById('event-location').value = e.local || '';
                document.getElementById('event-municipio').value = e.municipio || '';
                document.getElementById('event-responsible').value = e.comandante_responsavel || 'Cel BM Paulo Correia';
                document.getElementById('event-ubm').value = e.ubm || '';
                document.getElementById('event-public').value = e.publico_estimado || '';
                document.getElementById('event-authorities').value = e.autoridades || 'Não';
                document.getElementById('event-additional').value = e.informacoes_adicionais || '';
                
                document.getElementById('event-cerimonial-tipo').value = e.responsavel_cerimonial_tipo || '';
                if (e.responsavel_cerimonial_tipo === 'outro') {
                    document.getElementById('event-cerimonial-outro').value = e.responsavel_cerimonial_outro || '';
                    document.getElementById('cerimonial-outro-group').style.display = 'block';
                }
                
                const precisaApoio = e.precisa_apoio == 1;
                document.getElementById('event-precisa-apoio').value = precisaApoio ? '1' : '0';
                
                document.querySelectorAll('input[name="apoio[]"]').forEach(cb => cb.checked = false);
                
                if (precisaApoio && e.apoio_necessario) {
                    const apoios = e.apoio_necessario.split(',');
                    document.querySelectorAll('input[name="apoio[]"]').forEach(checkbox => {
                        const valor = checkbox.value;
                        checkbox.checked = apoios.some(a => a.includes(valor));
                        if (valor === 'Outro' && checkbox.checked) {
                            document.getElementById('apoio-outro-group').style.display = 'block';
                            const outroTexto = apoios.find(a => a.includes('Outro:'));
                            if (outroTexto) {
                                document.getElementById('event-apoio-outro').value = outroTexto.replace('Outro:', '').trim();
                            }
                        }
                    });
                }
                
                toggleApoioCampos();
                
                document.querySelector('#eventModal .btn-success').style.display = 'inline-flex';
                
                const historicoBtn = document.getElementById('ver-historico-btn');
                if (historicoBtn) historicoBtn.remove();
                
            } else {
                alert('❌ Erro ao carregar dados: ' + (data.erro || 'Erro desconhecido'));
            }
        })
        .catch(error => {
            esconderLoading();
            console.error('Erro detalhado:', error);
            alert('Erro ao carregar dados do evento: ' + error.message);
        });
}

function salvarEvento() {
    const form = document.getElementById('eventForm');
    if (!form.checkValidity()) {
        alert('Por favor, preencha todos os campos obrigatórios.');
        return;
    }
    
    if (!document.getElementById('event-cerimonial-tipo').value) {
        alert('Selecione o responsável pelo cerimonial.');
        return;
    }
    
    const apoio = [];
    document.querySelectorAll('input[name="apoio[]"]:checked').forEach(checkbox => {
        apoio.push(checkbox.value);
    });
    
    const dados = {
        id: document.getElementById('event-id').value,
        nome: document.getElementById('event-name').value,
        tipo: document.getElementById('event-type').value,
        data: document.getElementById('event-date').value,
        hora_inicio: document.getElementById('event-time-start').value,
        hora_termino: document.getElementById('event-time-end').value,
        local: document.getElementById('event-location').value,
        municipio: document.getElementById('event-municipio').value,
        comandante_responsavel: document.getElementById('event-responsible').value,
        ubm: document.getElementById('event-ubm').value,
        publico_estimado: document.getElementById('event-public').value,
        autoridades: document.getElementById('event-authorities').value,
        informacoes_adicionais: document.getElementById('event-additional').value,
        precisa_apoio: document.getElementById('event-precisa-apoio').value,
        apoio: apoio,
        apoio_outro: document.getElementById('event-apoio-outro')?.value || '',
        cerimonial_tipo: document.getElementById('event-cerimonial-tipo').value,
        cerimonial_outro: document.getElementById('event-cerimonial-outro')?.value || ''
    };
    
    console.log('Dados a enviar:', dados);
    
    mostrarLoading('Salvando evento...');
    
    fetch(`${API_URL}eventos.php?acao=salvar`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(dados)
    })
    .then(response => {
        if (!response.ok) throw new Error(`Erro HTTP: ${response.status}`);
        return response.json();
    })
    .then(data => {
        esconderLoading();
        
        if (data.success) {
            mostrarNotificacao('✅ Evento salvo com sucesso!', 'success');
            fecharModalEvento();
            carregarEventos();
        } else {
            alert('❌ Erro: ' + (data.erro || 'Erro desconhecido'));
        }
    })
    .catch(error => {
        esconderLoading();
        console.error('Erro detalhado:', error);
        alert('Erro ao salvar evento: ' + error.message);
    });
}

function verEvento(eventoId) {
    mostrarLoading('Carregando detalhes do evento...');
    
    fetch(`${API_URL}eventos.php?acao=get&id=${eventoId}`)
        .then(response => {
            if (!response.ok) throw new Error('Erro na requisição');
            return response.json();
        })
        .then(data => {
            esconderLoading();
            
            if (data.success) {
                const e = data.data;
                
                document.querySelectorAll('#eventForm input, #eventForm select, #eventForm textarea').forEach(el => {
                    el.disabled = true;
                });
                document.querySelectorAll('input[name="apoio[]"]').forEach(el => {
                    el.disabled = true;
                });
                
                document.querySelector('#eventModal .btn-success').style.display = 'none';
                
                document.getElementById('event-id').value = e.id;
                document.getElementById('event-name').value = e.nome || '';
                document.getElementById('event-type').value = e.tipo || '';
                document.getElementById('event-date').value = e.data || '';
                document.getElementById('event-time-start').value = e.hora_inicio || '';
                document.getElementById('event-time-end').value = e.hora_termino || '';
                document.getElementById('event-location').value = e.local || '';
                document.getElementById('event-municipio').value = e.municipio || '';
                document.getElementById('event-responsible').value = e.comandante_responsavel || '';
                document.getElementById('event-ubm').value = e.ubm || '';
                document.getElementById('event-public').value = e.publico_estimado || '';
                document.getElementById('event-authorities').value = e.autoridades || 'Não';
                document.getElementById('event-additional').value = e.informacoes_adicionais || '';
                
                document.getElementById('event-cerimonial-tipo').value = e.responsavel_cerimonial_tipo || '';
                if (e.responsavel_cerimonial_tipo === 'outro') {
                    document.getElementById('event-cerimonial-outro').value = e.responsavel_cerimonial_outro || '';
                    document.getElementById('cerimonial-outro-group').style.display = 'block';
                }
                
                const precisaApoio = e.precisa_apoio == 1;
                document.getElementById('event-precisa-apoio').value = precisaApoio ? '1' : '0';
                
                document.querySelectorAll('input[name="apoio[]"]').forEach(cb => cb.checked = false);
                
                if (precisaApoio && e.apoio_necessario) {
                    const apoios = e.apoio_necessario.split(',');
                    document.querySelectorAll('input[name="apoio[]"]').forEach(checkbox => {
                        const valor = checkbox.value;
                        checkbox.checked = apoios.some(a => a.includes(valor));
                        if (valor === 'Outro' && checkbox.checked) {
                            document.getElementById('apoio-outro-group').style.display = 'block';
                            const outroTexto = apoios.find(a => a.includes('Outro:'));
                            if (outroTexto) {
                                document.getElementById('event-apoio-outro').value = outroTexto.replace('Outro:', '').trim();
                            }
                        }
                    });
                }
                
                toggleApoioCampos();
                
                const modalFooter = document.querySelector('#eventModal .modal-footer');
                if (!document.getElementById('ver-historico-btn')) {
                    const historicoBtn = document.createElement('button');
                    historicoBtn.id = 'ver-historico-btn';
                    historicoBtn.className = 'btn btn-primary';
                    historicoBtn.innerHTML = '<i class="fas fa-history"></i> Ver Histórico';
                    historicoBtn.onclick = function() { 
                        fecharModal('eventModal');
                        setTimeout(() => verHistorico(eventoId), 300);
                    };
                    modalFooter.insertBefore(historicoBtn, modalFooter.firstChild);
                }
                
                document.getElementById('modal-title').innerHTML = '<i class="fas fa-eye" style="color: #e74c3c;"></i> Visualizar Evento';
                abrirModal('eventModal');
                
            } else {
                alert('❌ Erro ao carregar dados: ' + (data.erro || 'Erro desconhecido'));
            }
        })
        .catch(error => {
            esconderLoading();
            console.error('Erro detalhado:', error);
            alert('Erro ao carregar detalhes: ' + error.message);
        });
}

function editarEvento(eventoId) {
    abrirModalEvento(eventoId);
}

function excluirEvento(eventoId) {
    if (!confirm('⚠️ Tem certeza que deseja excluir este evento? Esta ação não pode ser desfeita.')) {
        return;
    }
    
    mostrarLoading('Excluindo evento...');
    
    fetch(`${API_URL}eventos.php?acao=excluir`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: eventoId })
    })
    .then(response => {
        if (!response.ok) throw new Error('Erro na requisição');
        return response.json();
    })
    .then(data => {
        esconderLoading();
        
        if (data.success) {
            mostrarNotificacao('✅ Evento excluído com sucesso!', 'success');
            carregarEventos();
        } else {
            alert('❌ Erro: ' + (data.erro || 'Erro desconhecido'));
        }
    })
    .catch(error => {
        esconderLoading();
        console.error('Erro detalhado:', error);
        alert('Erro ao excluir evento: ' + error.message);
    });
}

// =====================================================
// FUNÇÕES DE STATUS
// =====================================================

function salvarStatus() {
    const dados = {
        evento_id: document.getElementById('status_evento_id').value,
        status: document.getElementById('novo_status').value,
        observacao: document.getElementById('status_observacao').value,
        senha: document.getElementById('status_senha').value
    };
    
    if (!dados.status) {
        alert('Selecione um status');
        return;
    }
    
    if (!dados.senha) {
        alert('Digite sua senha para assinar a alteração');
        return;
    }
    
    const btnSalvar = document.querySelector('#statusModal .btn-success');
    const textoOriginal = btnSalvar.innerHTML;
    btnSalvar.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processando...';
    btnSalvar.disabled = true;
    
    fetch(`${API_URL}status.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(dados)
    })
    .then(response => {
        if (!response.ok) throw new Error('Erro na requisição');
        return response.json();
    })
    .then(data => {
        if (data.success) {
            mostrarNotificacao('✅ Status alterado com sucesso!', 'success');
            fecharModal('statusModal');
            carregarEventos();
        } else {
            alert('❌ Erro: ' + (data.erro || 'Erro desconhecido'));
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao alterar status: ' + error.message);
    })
    .finally(() => {
        btnSalvar.innerHTML = textoOriginal;
        btnSalvar.disabled = false;
    });
}

// =====================================================
// FUNÇÕES DE HISTÓRICO
// =====================================================

function verHistorico(eventoId) {
    document.getElementById('historicoContent').innerHTML = `
        <div style="text-align: center; padding: 40px;">
            <div class="spinner" style="border: 4px solid #f3f3f3; border-top: 4px solid #e74c3c; border-radius: 50%; width: 50px; height: 50px; animation: spin 1s linear infinite; margin: 0 auto 15px;"></div>
            <p style="color: #7f8c8d;">Carregando histórico...</p>
        </div>
    `;
    abrirModal('historicoModal');
    
    fetch(`${API_URL}eventos.php?acao=historico&evento_id=${eventoId}`)
        .then(response => {
            if (!response.ok) throw new Error('Erro na requisição');
            return response.json();
        })
        .then(data => {
            if (data.success) {
                mostrarHistorico(data.data, eventoId);
            } else {
                document.getElementById('historicoContent').innerHTML = `
                    <div style="text-align: center; padding: 40px; color: #e74c3c;">
                        <i class="fas fa-exclamation-circle" style="font-size: 48px; margin-bottom: 15px;"></i>
                        <p>Erro ao carregar histórico: ${data.erro}</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            document.getElementById('historicoContent').innerHTML = `
                <div style="text-align: center; padding: 40px; color: #e74c3c;">
                    <i class="fas fa-exclamation-circle" style="font-size: 48px; margin-bottom: 15px;"></i>
                    <p>Erro de conexão ao carregar histórico</p>
                </div>
            `;
        });
}

function mostrarHistorico(historico, eventoId) {
    if (!historico || historico.length === 0) {
        document.getElementById('historicoContent').innerHTML = `
            <div style="text-align: center; padding: 40px;">
                <i class="fas fa-history" style="font-size: 48px; color: #ccc; margin-bottom: 15px;"></i>
                <p style="color: #7f8c8d;">Nenhum registro histórico encontrado para este evento.</p>
            </div>
        `;
        return;
    }
    
    let html = `
        <div style="margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 5px;">
            <strong>Evento ID: #${eventoId}</strong> - Total de ${historico.length} registro(s)
        </div>
        <div class="timeline" style="max-height: 400px; overflow-y: auto; padding-right: 10px;">
    `;
    
    historico.forEach(item => {
        const data = new Date(item.data_alteracao || item.data).toLocaleString('pt-BR');
        let icone = 'fa-plus-circle';
        let cor = '#27ae60';
        let titulo = '';
        
        if (item.status_anterior === 'N/A' || item.descricao === 'Criação do evento') {
            icone = 'fa-plus-circle';
            cor = '#27ae60';
            titulo = 'Evento Criado';
        } else {
            icone = 'fa-tag';
            cor = '#e74c3c';
            titulo = 'Status Alterado';
        }
        
        html += `
            <div class="timeline-item" style="position: relative; padding-left: 50px; margin-bottom: 25px;">
                <div class="timeline-icon" style="position: absolute; left: 10px; width: 30px; height: 30px; border-radius: 50%; background: ${cor}; display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                    <i class="fas ${icone}"></i>
                </div>
                <div class="timeline-content" style="background: white; padding: 15px; border-radius: 8px; border-left: 4px solid ${cor}; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <div class="timeline-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; flex-wrap: wrap; gap: 10px;">
                        <strong style="color: #2c3e50;">${escapeHtml(item.usuario_nome || 'Sistema')}</strong>
                        <small style="color: #7f8c8d;">${data}</small>
                    </div>
                    <div class="timeline-body">
                        <p><strong style="color: ${cor};">${titulo}</strong></p>
                        ${item.status_anterior && item.status_novo ? `
                        <p style="margin: 5px 0;">
                            Status: 
                            <span style="background: #fef5f5; color: #e74c3c; padding: 2px 8px; border-radius: 4px; font-size: 0.85rem; font-weight: 600;">${capitalize(item.status_anterior)}</span> 
                            <i class="fas fa-arrow-right" style="margin: 0 5px; color: #7f8c8d;"></i> 
                            <span style="background: #e8f8f5; color: #27ae60; padding: 2px 8px; border-radius: 4px; font-size: 0.85rem; font-weight: 600;">${capitalize(item.status_novo)}</span>
                        </p>
                        ` : ''}
                        ${item.observacao ? `
                        <div style="margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 5px;">
                            <strong>Observação:</strong>
                            <p style="margin: 5px 0 0 0; color: #2c3e50;">${escapeHtml(item.observacao)}</p>
                        </div>
                        ` : ''}
                    </div>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    document.getElementById('historicoContent').innerHTML = html;
}

// =====================================================
// FUNÇÕES DE UPLOAD
// =====================================================

function inicializarUpload() {
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');
    
    if (uploadArea && fileInput) {
        uploadArea.addEventListener('click', () => fileInput.click());
        
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.style.borderColor = '#e74c3c';
            uploadArea.style.backgroundColor = '#fef5f5';
            uploadArea.style.transform = 'scale(1.02)';
        });
        
        uploadArea.addEventListener('dragleave', (e) => {
            e.preventDefault();
            uploadArea.style.borderColor = '#ddd';
            uploadArea.style.backgroundColor = '#f9f9f9';
            uploadArea.style.transform = 'scale(1)';
        });
        
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.style.borderColor = '#ddd';
            uploadArea.style.backgroundColor = '#f9f9f9';
            uploadArea.style.transform = 'scale(1)';
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                uploadArquivo(files[0]);
            }
        });
        
        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                uploadArquivo(this.files[0]);
            }
        });
    }
}

function uploadArquivo(arquivo) {
    if (!arquivo.name.match(/\.(xlsx|xls)$/i)) {
        alert('Por favor, selecione um arquivo .xlsx ou .xls');
        return;
    }
    
    if (arquivo.size > 10 * 1024 * 1024) {
        alert('Arquivo muito grande. Máximo permitido: 10MB');
        return;
    }
    
    const formData = new FormData();
    formData.append('arquivo', arquivo);
    
    mostrarLoading('Enviando arquivo...');
    
    fetch(`${API_URL}upload.php`, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) throw new Error('Erro na requisição');
        return response.json();
    })
    .then(data => {
        esconderLoading();
        
        if (data.success) {
            let mensagem = `✅ Upload realizado! ${data.importados || 0} eventos importados.`;
            if (data.erros && data.erros.length > 0) {
                mensagem += `\n\n⚠️ Atenção: ${data.erros.length} erro(s) encontrado(s).`;
                console.warn('Erros no upload:', data.erros);
            }
            mostrarNotificacao(mensagem, 'success');
            fecharModal('uploadModal');
            carregarEventos();
        } else {
            alert('❌ Erro no upload: ' + (data.erro || 'Erro desconhecido'));
        }
    })
    .catch(error => {
        esconderLoading();
        console.error('Erro no upload:', error);
        alert('Erro ao fazer upload: ' + error.message);
    });
}

// =====================================================
// FUNÇÕES DE EXPORTAÇÃO
// =====================================================

function exportarEventos(formato) {
    const params = new URLSearchParams({
        formato: formato,
        tipo_evento: document.getElementById('filter-type')?.value || '',
        status: document.getElementById('filter-status')?.value || '',
        data_inicio: document.getElementById('filter-date-start')?.value || '',
        data_fim: document.getElementById('filter-date-end')?.value || '',
        municipio: document.getElementById('filter-municipio')?.value || '',
        ubm: document.getElementById('filter-ubm')?.value || ''
    });
    
    window.location.href = `${API_URL}exportar.php?` + params.toString();
}

// =====================================================
// FUNÇÕES AUXILIARES DO FORMULÁRIO
// =====================================================

function inicializarCheckboxes() {
    document.querySelectorAll('input[name="apoio[]"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.value === 'Outro (especifique)') {
                document.getElementById('apoio-outro-group').style.display = this.checked ? 'block' : 'none';
            }
            
            if (this.value === 'Não necessita de apoio' && this.checked) {
                document.querySelectorAll('input[name="apoio[]"]').forEach(cb => {
                    if (cb.value !== 'Não necessita de apoio') {
                        cb.checked = false;
                    }
                });
            }
            
            if (this.value !== 'Não necessita de apoio' && this.checked) {
                const naoNecessita = Array.from(document.querySelectorAll('input[name="apoio[]"]'))
                    .find(cb => cb.value === 'Não necessita de apoio');
                if (naoNecessita) {
                    naoNecessita.checked = false;
                }
            }
        });
    });
}

function toggleCerimonialOutro() {
    const tipo = document.getElementById('event-cerimonial-tipo').value;
    const outroGroup = document.getElementById('cerimonial-outro-group');
    
    if (tipo === 'outro') {
        outroGroup.style.display = 'block';
        document.getElementById('event-cerimonial-outro').required = true;
    } else {
        outroGroup.style.display = 'none';
        document.getElementById('event-cerimonial-outro').required = false;
    }
}

function toggleApoioCampos() {
    const precisaApoio = document.getElementById('event-precisa-apoio').value === '1';
    const apoioCampos = document.getElementById('apoio-campos');
    
    if (precisaApoio) {
        apoioCampos.style.display = 'block';
        document.querySelectorAll('input[name="apoio[]"]').forEach(cb => cb.disabled = false);
    } else {
        apoioCampos.style.display = 'none';
        document.querySelectorAll('input[name="apoio[]"]').forEach(cb => {
            cb.checked = false;
            cb.disabled = true;
        });
        document.getElementById('apoio-outro-group').style.display = 'none';
    }
}

// =====================================================
// FUNÇÕES UTILITÁRIAS
// =====================================================

function mostrarErro(mensagem) {
    const tbody = document.getElementById('events-table-body');
    if (tbody) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9" style="text-align: center; padding: 50px;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 60px; color: #e74c3c; margin-bottom: 20px;"></i>
                    <h3 style="color: #2c3e50; margin-bottom: 10px;">Ops! Algo deu errado</h3>
                    <p style="color: #7f8c8d; margin-bottom: 20px; max-width: 500px; margin-left: auto; margin-right: auto;">${mensagem}</p>
                    <button class="btn btn-primary" onclick="carregarEventos()" style="padding: 12px 30px;">
                        <i class="fas fa-sync-alt"></i> Tentar novamente
                    </button>
                </td>
            </tr>
        `;
    }
}

// Funções auxiliares
function formatarData(data) {
    return window.formatarData ? window.formatarData(data) : data;
}

function formatarDataHora(data) {
    return window.formatarDataHora ? window.formatarDataHora(data) : data;
}

function escapeHtml(text) {
    return window.escapeHtml ? window.escapeHtml(text) : text;
}

function capitalize(str) {
    return window.capitalize ? window.capitalize(str) : str;
}

function mostrarLoading(mensagem) {
    if (window.mostrarLoading) window.mostrarLoading(mensagem);
}

function esconderLoading() {
    if (window.esconderLoading) window.esconderLoading();
}

function mostrarNotificacao(mensagem, tipo) {
    if (window.mostrarNotificacao) window.mostrarNotificacao(mensagem, tipo);
}

// =====================================================
// EXPORTAÇÃO DAS FUNÇÕES
// =====================================================

window.carregarEventos = carregarEventos;
window.aplicarFiltros = aplicarFiltros;
window.limparFiltros = limparFiltros;
window.abrirModalEvento = abrirModalEvento;
window.fecharModalEvento = fecharModalEvento;
window.abrirModalStatus = abrirModalStatus;
window.abrirModalUpload = abrirModalUpload;
window.salvarEvento = salvarEvento;
window.salvarStatus = salvarStatus;
window.verEvento = verEvento;
window.editarEvento = editarEvento;
window.excluirEvento = excluirEvento;
window.verHistorico = verHistorico;
window.exportarEventos = exportarEventos;
window.toggleCerimonialOutro = toggleCerimonialOutro;
window.toggleApoioCampos = toggleApoioCampos;