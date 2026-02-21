// assets/js/apresentacao.js
// Controle da apresentação com transições dinâmicas

let slideAtual = 1;
let totalSlides = 3;
let timerInterval = null;
let tempoRestante = 30;
let apresentacaoAtiva = true;
let charts = {};

document.addEventListener('DOMContentLoaded', function() {
    inicializarGraficosApresentacao();
    iniciarTimer();
    
    // Event listener para teclas
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowRight') {
            proximoSlide();
        } else if (e.key === 'ArrowLeft') {
            slideAnterior();
        } else if (e.key === 'Escape') {
            sairApresentacao();
        } else if (e.key === ' ') {
            e.preventDefault();
            pausarApresentacao();
        }
    });
});

function inicializarGraficosApresentacao() {
    // Gráfico de Eventos por Tipo (Pizza)
    const ctxTipo = document.getElementById('graficoEventosTipo')?.getContext('2d');
    if (ctxTipo && dadosEventosTipo.length > 0) {
        charts.eventosTipo = new Chart(ctxTipo, {
            type: 'doughnut',
            data: {
                labels: dadosEventosTipo.map(item => item.tipo || 'Sem tipo'),
                datasets: [{
                    data: dadosEventosTipo.map(item => parseInt(item.total) || 0),
                    backgroundColor: [
                        '#e74c3c', '#3498db', '#2ecc71', '#f39c12', 
                        '#9b59b6', '#1abc9c', '#e67e22', '#95a5a6'
                    ],
                    borderColor: 'rgba(255,255,255,0.3)',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: 'white', font: { size: 12 } }
                    }
                }
            }
        });
    }
    
    // Gráfico de Cerimonial (Barras)
    const ctxCerimonial = document.getElementById('graficoCerimonial')?.getContext('2d');
    if (ctxCerimonial) {
        charts.cerimonial = new Chart(ctxCerimonial, {
            type: 'bar',
            data: {
                labels: ['BM5-CCSBM', 'Própria UBM', 'SECOM Prefeitura', 'SECOM Estado'],
                datasets: [{
                    label: 'Quantidade de Eventos',
                    data: [
                        dadosCerimonial.bm5,
                        dadosCerimonial.ubm,
                        dadosCerimonial.prefeitura,
                        dadosCerimonial.estado
                    ],
                    backgroundColor: [
                        '#e74c3c',
                        '#3498db',
                        '#f39c12',
                        '#2ecc71'
                    ],
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { color: 'white', stepSize: 1 },
                        grid: { color: 'rgba(255,255,255,0.1)' }
                    },
                    x: {
                        ticks: { color: 'white' },
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
    
    // Gráfico de Distribuição (Barra Horizontal)
    const ctxDist = document.getElementById('graficoDistribuicao')?.getContext('2d');
    if (ctxDist) {
        charts.distribuicao = new Chart(ctxDist, {
            type: 'bar',
            data: {
                labels: dadosEventosTipo.slice(0, 5).map(item => item.tipo || 'Sem tipo'),
                datasets: [{
                    label: 'Quantidade',
                    data: dadosEventosTipo.slice(0, 5).map(item => parseInt(item.total) || 0),
                    backgroundColor: '#e74c3c',
                    borderRadius: 5
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        ticks: { color: 'white' },
                        grid: { color: 'rgba(255,255,255,0.1)' }
                    },
                    y: {
                        ticks: { color: 'white' },
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
}

function iniciarTimer() {
    if (timerInterval) {
        clearInterval(timerInterval);
    }
    
    tempoRestante = 30;
    atualizarTimerDisplay();
    
    timerInterval = setInterval(function() {
        if (!apresentacaoAtiva) return;
        
        tempoRestante--;
        atualizarTimerDisplay();
        
        if (tempoRestante <= 0) {
            proximoSlide();
        }
    }, 1000);
}

function atualizarTimerDisplay() {
    document.querySelectorAll('.slide-timer').forEach(timer => {
        timer.textContent = tempoRestante + 's';
    });
}

function proximoSlide() {
    // Efeito de fade out
    document.querySelector('.apresentacao-slide.active').style.opacity = '0';
    
    setTimeout(() => {
        document.querySelector('.apresentacao-slide.active').classList.remove('active');
        
        slideAtual++;
        if (slideAtual > totalSlides) {
            slideAtual = 1;
        }
        
        document.getElementById(`slide${slideAtual}`).classList.add('active');
        
        // Efeito de fade in
        setTimeout(() => {
            document.querySelector('.apresentacao-slide.active').style.opacity = '1';
        }, 50);
        
        iniciarTimer();
    }, 500);
}

function slideAnterior() {
    document.querySelector('.apresentacao-slide.active').style.opacity = '0';
    
    setTimeout(() => {
        document.querySelector('.apresentacao-slide.active').classList.remove('active');
        
        slideAtual--;
        if (slideAtual < 1) {
            slideAtual = totalSlides;
        }
        
        document.getElementById(`slide${slideAtual}`).classList.add('active');
        
        setTimeout(() => {
            document.querySelector('.apresentacao-slide.active').style.opacity = '1';
        }, 50);
        
        iniciarTimer();
    }, 500);
}

function pausarApresentacao() {
    apresentacaoAtiva = !apresentacaoAtiva;
    const btn = document.getElementById('btnPausar');
    
    if (apresentacaoAtiva) {
        btn.innerHTML = '<i class="fas fa-pause"></i> Pausar';
        btn.classList.remove('btn-success');
        btn.classList.add('btn-dark');
    } else {
        btn.innerHTML = '<i class="fas fa-play"></i> Continuar';
        btn.classList.remove('btn-dark');
        btn.classList.add('btn-success');
    }
}

function sairApresentacao() {
    if (confirm('Deseja sair do modo apresentação?')) {
        window.location.href = '?modulo=dashboard';
    }
}

// Efeito de pulsação nos cards
setInterval(() => {
    document.querySelectorAll('.stat-card').forEach(card => {
        card.style.transform = 'scale(1.02)';
        setTimeout(() => {
            card.style.transform = 'scale(1)';
        }, 200);
    });
}, 5000);