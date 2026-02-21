// assets/js/main.js
// Arquivo principal com funções globais do sistema - CORRIGIDO

// =====================================================
// INICIALIZAÇÃO
// =====================================================

document.addEventListener('DOMContentLoaded', function() {
    console.log('Sistema BM-5 CCSBM inicializado com sucesso!');
    inicializarMenuHamburguer();
    inicializarTooltips();
    inicializarNotificacoes();
});

// =====================================================
// MENU HAMBURGUER PARA MOBILE
// =====================================================

function inicializarMenuHamburguer() {
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    if (!menuToggle || !sidebar || !overlay) return;
    
    menuToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        e.preventDefault();
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
        
        const icon = this.querySelector('i');
        if (sidebar.classList.contains('active')) {
            icon.className = 'fas fa-times';
        } else {
            icon.className = 'fas fa-bars';
        }
    });
    
    overlay.addEventListener('click', function() {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
        const icon = menuToggle.querySelector('i');
        if (icon) icon.className = 'fas fa-bars';
    });
    
    // Fechar menu ao clicar em um link
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                const icon = menuToggle.querySelector('i');
                if (icon) icon.className = 'fas fa-bars';
            }
        });
    });
    
    // Fechar menu ao redimensionar para desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            const icon = menuToggle.querySelector('i');
            if (icon) icon.className = 'fas fa-bars';
        }
    });
    
    // Impedir que cliques dentro do sidebar fechem o menu
    sidebar.addEventListener('click', function(e) {
        e.stopPropagation();
    });
}

// =====================================================
// FUNÇÕES DE MODAL
// =====================================================

function abrirModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Animação de entrada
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

// =====================================================
// FUNÇÕES DE NOTIFICAÇÃO
// =====================================================

function inicializarNotificacoes() {
    if (!document.getElementById('notificacao-container')) {
        const container = document.createElement('div');
        container.id = 'notificacao-container';
        container.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10000;
        `;
        document.body.appendChild(container);
    }
}

function mostrarNotificacao(mensagem, tipo = 'info', tempo = 5000) {
    const container = document.getElementById('notificacao-container');
    if (!container) return;
    
    const cores = {
        info: '#3498db',
        success: '#27ae60',
        warning: '#f39c12',
        error: '#e74c3c'
    };
    
    const icones = {
        info: 'fa-info-circle',
        success: 'fa-check-circle',
        warning: 'fa-exclamation-triangle',
        error: 'fa-exclamation-circle'
    };
    
    const notificacao = document.createElement('div');
    notificacao.className = 'notificacao';
    notificacao.style.cssText = `
        background: ${cores[tipo]};
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 300px;
        max-width: 400px;
        animation: slideIn 0.3s ease;
        cursor: pointer;
        border-left: 4px solid rgba(255,255,255,0.5);
        font-weight: 500;
    `;
    
    notificacao.innerHTML = `
        <i class="fas ${icones[tipo]}" style="font-size: 1.3rem;"></i>
        <span style="flex: 1;">${mensagem}</span>
        <i class="fas fa-times" style="cursor: pointer; opacity: 0.7; font-size: 1.1rem;"></i>
    `;
    
    notificacao.querySelector('.fa-times').addEventListener('click', (e) => {
        e.stopPropagation();
        fecharNotificacao(notificacao);
    });
    
    notificacao.addEventListener('click', () => {
        fecharNotificacao(notificacao);
    });
    
    container.appendChild(notificacao);
    
    setTimeout(() => {
        if (notificacao.parentNode) {
            fecharNotificacao(notificacao);
        }
    }, tempo);
}

function fecharNotificacao(notificacao) {
    notificacao.style.animation = 'slideOut 0.3s ease';
    setTimeout(() => {
        if (notificacao.parentNode) {
            notificacao.remove();
        }
    }, 300);
}

// =====================================================
// FUNÇÕES DE LOADING
// =====================================================

function mostrarLoading(mensagem = 'Processando...') {
    if (document.querySelector('.loading-overlay')) return;
    
    const loader = document.createElement('div');
    loader.className = 'loading-overlay';
    loader.innerHTML = `
        <div style="background: white; padding: 30px 40px; border-radius: 12px; text-align: center; box-shadow: 0 15px 35px rgba(0,0,0,0.2); border-top: 4px solid #e74c3c;">
            <div class="spinner" style="border: 4px solid #f3f3f3; border-top: 4px solid #e74c3c; border-radius: 50%; width: 60px; height: 60px; animation: spin 1s linear infinite; margin: 0 auto 20px;"></div>
            <p style="color: #2c3e50; font-weight: 500; font-size: 1.1rem; margin: 0;">${mensagem}</p>
        </div>
    `;
    loader.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10000;
        animation: fadeIn 0.2s ease;
        backdrop-filter: blur(3px);
    `;
    document.body.appendChild(loader);
}

function esconderLoading() {
    const loader = document.querySelector('.loading-overlay');
    if (loader) {
        loader.style.animation = 'fadeOut 0.2s ease';
        setTimeout(() => loader.remove(), 200);
    }
}

// =====================================================
// FUNÇÕES DE FORMATAÇÃO
// =====================================================

function formatarData(data) {
    if (!data) return '';
    const partes = data.split('-');
    if (partes.length === 3) {
        return `${partes[2]}/${partes[1]}/${partes[0]}`;
    }
    return data;
}

function formatarDataHora(data) {
    if (!data) return '';
    const d = new Date(data);
    return d.toLocaleString('pt-BR');
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function capitalize(str) {
    if (!str) return '';
    return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
}

function truncate(str, length = 50) {
    if (!str) return '';
    if (str.length <= length) return str;
    return str.substring(0, length) + '...';
}

// =====================================================
// FUNÇÕES DE TOOLTIP
// =====================================================

function inicializarTooltips() {
    document.querySelectorAll('[data-tooltip]').forEach(el => {
        let tooltip = null;
        
        el.addEventListener('mouseenter', function(e) {
            const texto = this.dataset.tooltip;
            if (!texto) return;
            
            tooltip = document.createElement('div');
            tooltip.className = 'tooltip-custom';
            tooltip.textContent = texto;
            tooltip.style.cssText = `
                position: absolute;
                background: #2c3e50;
                color: white;
                padding: 6px 12px;
                border-radius: 4px;
                font-size: 12px;
                z-index: 10000;
                pointer-events: none;
                white-space: nowrap;
                animation: fadeIn 0.2s ease;
                border-left: 3px solid #e74c3c;
                box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            `;
            
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.top = rect.top - tooltip.offsetHeight - 8 + 'px';
            tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
        });
        
        el.addEventListener('mouseleave', function() {
            if (tooltip) {
                tooltip.remove();
                tooltip = null;
            }
        });
    });
}

// =====================================================
// ESTILOS CSS ADICIONAIS (APENAS UMA VEZ)
// =====================================================

// Verificar se o estilo já existe antes de adicionar
if (!document.getElementById('main-styles')) {
    const style = document.createElement('style');
    style.id = 'main-styles';
    style.textContent = `
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .status-planejado { color: #f39c12; background: #fef5e7; padding: 4px 10px; border-radius: 20px; font-weight: 600; display: inline-block; }
        .status-agendado { color: #3498db; background: #ebf5fb; padding: 4px 10px; border-radius: 20px; font-weight: 600; display: inline-block; }
        .status-realizado { color: #27ae60; background: #e9f7ef; padding: 4px 10px; border-radius: 20px; font-weight: 600; display: inline-block; }
        .status-cancelado { color: #e74c3c; background: #fdedec; padding: 4px 10px; border-radius: 20px; font-weight: 600; display: inline-block; }
        .status-reagendado { color: #9b59b6; background: #f4ecf7; padding: 4px 10px; border-radius: 20px; font-weight: 600; display: inline-block; }
        .tooltip-custom { z-index: 10000; }
        .loading-overlay { z-index: 10000; }
        .notificacao { z-index: 10001; }
    `;
    document.head.appendChild(style);
}

// =====================================================
// EXPORTAÇÃO DAS FUNÇÕES
// =====================================================

window.abrirModal = abrirModal;
window.fecharModal = fecharModal;
window.mostrarLoading = mostrarLoading;
window.esconderLoading = esconderLoading;
window.mostrarNotificacao = mostrarNotificacao;
window.formatarData = formatarData;
window.formatarDataHora = formatarDataHora;
window.escapeHtml = escapeHtml;
window.capitalize = capitalize;
window.truncate = truncate;