// assets/js/config.js
const SISTEMA = {
    BASE_URL: 'https://limegreen-gazelle-936949.hostingersite.com',
    API_URL: 'https://limegreen-gazelle-936949.hostingersite.com/api'
};

// Função helper para chamadas API
async function apiFetch(endpoint, options = {}) {
    const url = `${SISTEMA.API_URL}/${endpoint}`;
    console.log('Chamando API:', url);
    
    try {
        const response = await fetch(url, options);
        const text = await response.text();
        
        try {
            return JSON.parse(text);
        } catch(e) {
            console.error('Resposta não é JSON:', text.substring(0, 200));
            throw new Error('API retornou HTML em vez de JSON');
        }
    } catch(error) {
        console.error('Erro na requisição:', error);
        throw error;
    }
}