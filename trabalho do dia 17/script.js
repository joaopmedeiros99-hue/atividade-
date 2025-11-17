// script.js
document.addEventListener('DOMContentLoaded', function() {
    const avaliacoesDiv = document.getElementById('avaliacoes');
    
    // URL do seu arquivo PHP que retorna os dados
    // Deve ser o caminho completo do seu arquivo get_avaliacoes.php
    const API_URL = 'http://localhost/apresentacao_faculdade/get_avaliacoes.php';

    // Função para renderizar estrelas
    function renderizarEstrelas(nota) {
        let estrelas = '';
        for (let i = 0; i < 5; i++) {
            estrelas += (i < nota) ? '⭐' : '☆'; // Estrela preenchida ou vazia
        }
        return estrelas;
    }

    // Função para carregar avaliações
    fetch(API_URL)
        .then(response => {
            // Verifica se a resposta foi bem sucedida
            if (!response.ok) {
                throw new Error('Erro na rede ou no servidor PHP.');
            }
            return response.json(); // Converte a resposta em JSON
        })
        .then(data => {
            if (data.length === 0) {
                avaliacoesDiv.innerHTML = '<p>Nenhuma avaliação encontrada no banco de dados.</p>';
                return;
            }
            
            // Itera sobre os dados recebidos e cria os elementos HTML
            data.forEach(avaliacao => {
                const item = document.createElement('div');
                item.classList.add('avaliacao-item');

                // Formata a data (se data_avaliacao for uma string válida)
                const dataFormatada = new Date(avaliacao.data_avaliacao).toLocaleDateString('pt-BR');
                
                item.innerHTML = `
                    <div class="avaliacao-nota">${renderizarEstrelas(avaliacao.nota)}</div>
                    <p><strong>"${avaliacao.comentario}"</strong></p>
                    <small>Por: ${avaliacao.avaliador_nome} em ${dataFormatada}</small>
                `;
                avaliacoesDiv.appendChild(item);
            });
        })
        .catch(error => {
            console.error('Erro ao buscar avaliações:', error);
            avaliacoesDiv.innerHTML = `<p style="color: red;">Erro ao carregar dados: ${error.message}. Verifique o XAMPP e o PHP.</p>`;
        });
});