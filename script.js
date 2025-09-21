// Eduardo Doces - JavaScript Interativo
document.addEventListener('DOMContentLoaded', function() {
    
    // =========================
    // MODAL DE PRODUTOS
    // =========================
    
    // Função para abrir modal de produto
    window.abrirModalProduto = function(produtoId) {
        // Buscar detalhes do produto via AJAX
        fetch(`api/produto-detalhes.php?id=${produtoId}`)
            .then(response => response.json())
            .then(produto => {
                if (produto.sucesso) {
                    mostrarModal(produto.dados);
                } else {
                    alert('Erro ao carregar detalhes do produto');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Erro ao carregar detalhes do produto');
            });
    };
    
    // Função para mostrar modal
    function mostrarModal(produto) {
        // Criar modal se não existir
        let modal = document.getElementById('produtoModal');
        if (!modal) {
            modal = criarModal();
        }
        
        // Preencher conteúdo do modal
        modal.querySelector('.modal-titulo').textContent = produto.nome;
        modal.querySelector('.modal-categoria').textContent = produto.categoria_nome;
        modal.querySelector('.modal-preco').textContent = `R$ ${produto.preco_formatado}`;
        modal.querySelector('.modal-descricao').textContent = produto.descricao;
        
        // Atualizar link do WhatsApp
        const whatsappLink = modal.querySelector('.modal-whatsapp');
        const mensagem = `Olá! Gostaria de saber mais sobre: ${produto.nome}`;
        const whatsappUrl = `https://wa.me/5511999999999?text=${encodeURIComponent(mensagem)}`;
        whatsappLink.href = whatsappUrl;
        
        // Mostrar modal
        modal.style.display = 'flex';
        modal.classList.add('modal-show');
        
        // Focar no botão de fechar para acessibilidade
        modal.querySelector('.modal-fechar').focus();
    }
    
    // Função para criar estrutura do modal
    function criarModal() {
        const modal = document.createElement('div');
        modal.id = 'produtoModal';
        modal.className = 'modal-overlay';
        modal.innerHTML = `
            <div class="modal-conteudo">
                <div class="modal-header">
                    <h3 class="modal-titulo">Carregando...</h3>
                    <button class="modal-fechar" onclick="fecharModal()">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="modal-info">
                        <span class="modal-categoria">Categoria</span>
                        <span class="modal-preco">R$ 0,00</span>
                    </div>
                    <p class="modal-descricao">Descrição do produto...</p>
                    <div class="modal-acoes">
                        <a href="#" class="modal-whatsapp" target="_blank">
                            💬 Pedir via WhatsApp
                        </a>
                        <a href="contato.php" class="modal-contato">
                            📧 Solicitar Orçamento
                        </a>
                    </div>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        // Event listeners
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                fecharModal();
            }
        });
        
        return modal;
    }
    
    // Função para fechar modal
    window.fecharModal = function() {
        const modal = document.getElementById('produtoModal');
        if (modal) {
            modal.classList.remove('modal-show');
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }
    };
    
    // Fechar modal com ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            fecharModal();
        }
    });
    
    // =========================
    // BUSCA DE PRODUTOS
    // =========================
    
    const formBusca = document.getElementById('formBusca');
    const inputBusca = document.getElementById('busca');
    const selectCategoria = document.getElementById('categoria');
    const containerResultados = document.querySelector('.produtos-grid');
    
    if (formBusca && inputBusca && containerResultados) {
        // Busca em tempo real
        let timeoutBusca;
        
        function executarBusca() {
            clearTimeout(timeoutBusca);
            timeoutBusca = setTimeout(() => {
                const termo = inputBusca.value.trim();
                const categoria = selectCategoria ? selectCategoria.value : '';
                
                // Mostrar loading
                containerResultados.innerHTML = `
                    <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #4a5568;">
                        🔍 Buscando produtos...
                    </div>
                `;
                
                // Fazer busca via AJAX
                const params = new URLSearchParams();
                if (termo) params.append('busca', termo);
                if (categoria) params.append('categoria', categoria);
                
                fetch(`api/buscar-produtos.php?${params}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.sucesso) {
                            exibirResultados(data.produtos);
                        } else {
                            containerResultados.innerHTML = `
                                <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #e53e3e;">
                                    ❌ Erro ao buscar produtos
                                </div>
                            `;
                        }
                    })
                    .catch(error => {
                        console.error('Erro na busca:', error);
                        containerResultados.innerHTML = `
                            <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #e53e3e;">
                                ❌ Erro de conexão
                            </div>
                        `;
                    });
            }, 300);
        }
        
        // Event listeners para busca
        inputBusca.addEventListener('input', executarBusca);
        if (selectCategoria) {
            selectCategoria.addEventListener('change', executarBusca);
        }
        
        // Prevenir submit do formulário
        formBusca.addEventListener('submit', function(e) {
            e.preventDefault();
            executarBusca();
        });
    }
    
    // Função para exibir resultados da busca
    function exibirResultados(produtos) {
        if (produtos.length === 0) {
            containerResultados.innerHTML = `
                <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #4a5568;">
                    🔍 Nenhum produto encontrado
                </div>
            `;
            return;
        }
        
        containerResultados.innerHTML = produtos.map(produto => `
            <div class="produto-card" data-categoria="${produto.categoria_slug}">
                <div class="produto-imagem">
                    🍰
                </div>
                <div class="produto-info">
                    <h3>${produto.nome}</h3>
                    <p class="produto-categoria">${produto.categoria_nome}</p>
                    <p class="produto-preco">R$ ${produto.preco_formatado}</p>
                    <p class="produto-descricao">${produto.descricao_resumida}</p>
                    <button onclick="abrirModalProduto(${produto.id})" class="btn-detalhes">
                        Ver Detalhes
                    </button>
                </div>
            </div>
        `).join('');
    }
    
    // =========================
    // FILTROS ORIGINAIS (para compatibilidade)
    // =========================
    
    const filtros = document.querySelectorAll('.filtro-btn');
    const produtos = document.querySelectorAll('.produto-card');

    // Função para filtrar produtos
    function filtrarProdutos(categoria) {
        produtos.forEach(produto => {
            const produtoCategoria = produto.querySelector('.categoria')?.textContent.toLowerCase() || 
                                   produto.getAttribute('data-categoria') || '';
            
            if (categoria === 'todos' || produtoCategoria === categoria) {
                produto.classList.remove('hidden');
                produto.style.animation = 'fadeInUp 0.6s ease forwards';
            } else {
                produto.classList.add('hidden');
            }
        });
    }

    // Event listeners para os botões de filtro
    filtros.forEach(filtro => {
        filtro.addEventListener('click', function() {
            // Remove classe active de todos os botões
            filtros.forEach(btn => btn.classList.remove('active'));
            
            // Adiciona classe active ao botão clicado
            this.classList.add('active');
            
            // Filtra produtos
            const categoria = this.getAttribute('data-categoria');
            filtrarProdutos(categoria);
        });
    });
    
    // =========================
    // ANIMAÇÕES E INTERAÇÕES
    // =========================
    
    // Animação de scroll suave para links âncora
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Animação de entrada para elementos
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
            }
        });
    }, observerOptions);
    
    // Observar elementos para animação
    document.querySelectorAll('.produto-card, .categoria-card, section').forEach(el => {
        if (!el.style.opacity) {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'all 0.6s ease';
        }
        observer.observe(el);
    });
    
    // Observar produtos originais
    produtos.forEach(produto => {
        observer.observe(produto);
    });
    
    // =========================
    // NAVEGAÇÃO MÓVEL
    // =========================
    
    // Menu hamburger para mobile
    const nav = document.querySelector('nav ul');
    if (nav && window.innerWidth <= 768) {
        const menuButton = document.createElement('button');
        menuButton.innerHTML = '☰';
        menuButton.className = 'menu-mobile';
        menuButton.style.cssText = `
            display: block;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            position: absolute;
            right: 1rem;
            top: 1rem;
        `;
        
        nav.parentElement.appendChild(menuButton);
        nav.style.display = 'none';
        
        menuButton.addEventListener('click', function() {
            const isVisible = nav.style.display === 'block';
            nav.style.display = isVisible ? 'none' : 'block';
            this.innerHTML = isVisible ? '☰' : '✕';
        });
    }
    
    // =========================
    // UTILITÁRIOS
    // =========================
    
    // Máscara para telefone
    document.querySelectorAll('input[type="tel"]').forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                if (value.length <= 10) {
                    value = value.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
                } else {
                    value = value.replace(/(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3');
                }
                e.target.value = value;
            }
        });
    });
    
    // Validação de email em tempo real
    document.querySelectorAll('input[type="email"]').forEach(input => {
        input.addEventListener('blur', function() {
            const email = this.value;
            const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            
            if (email && !isValid) {
                this.style.borderColor = '#e53e3e';
                this.setCustomValidity('Por favor, insira um email válido');
            } else {
                this.style.borderColor = '#d69e2e';
                this.setCustomValidity('');
            }
        });
    });
    
    // Contador de caracteres para textarea
    document.querySelectorAll('textarea[maxlength]').forEach(textarea => {
        const maxLength = textarea.getAttribute('maxlength');
        const counter = document.createElement('div');
        counter.style.cssText = `
            text-align: right;
            font-size: 0.8rem;
            color: #4a5568;
            margin-top: 0.25rem;
        `;
        
        textarea.parentElement.appendChild(counter);
        
        function updateCounter() {
            const remaining = maxLength - textarea.value.length;
            counter.textContent = `${remaining} caracteres restantes`;
            counter.style.color = remaining < 50 ? '#e53e3e' : '#4a5568';
        }
        
        textarea.addEventListener('input', updateCounter);
        updateCounter();
    });
    
    // =========================
    // PERFORMANCE
    // =========================
    
    // Lazy loading para imagens
    document.querySelectorAll('img[data-src]').forEach(img => {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        imageObserver.observe(img);
    });
    
    // Debounce para eventos de resize
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            // Atualizar layout responsivo se necessário
            if (window.innerWidth > 768) {
                const nav = document.querySelector('nav ul');
                const menuButton = document.querySelector('.menu-mobile');
                if (nav && menuButton) {
                    nav.style.display = '';
                    menuButton.style.display = 'none';
                }
            }
        }, 250);
    });
    
    console.log('🍰 Eduardo Doces - Sistema carregado com sucesso!');
});

// =========================
// CSS DINÂMICO PARA MODAL
// =========================

// Adicionar estilos CSS para o modal
const modalStyles = `
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 1000;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .modal-overlay.modal-show {
        opacity: 1;
    }
    
    .modal-conteudo {
        background: white;
        border-radius: 12px;
        max-width: 500px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        transform: scale(0.7);
        transition: transform 0.3s ease;
    }
    
    .modal-show .modal-conteudo {
        transform: scale(1);
    }
    
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .modal-titulo {
        margin: 0;
        color: #d69e2e;
        font-size: 1.5rem;
        font-weight: 600;
    }
    
    .modal-fechar {
        background: none;
        border: none;
        font-size: 2rem;
        cursor: pointer;
        color: #4a5568;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s ease;
    }
    
    .modal-fechar:hover {
        background: #f7fafc;
        color: #e53e3e;
    }
    
    .modal-body {
        padding: 1.5rem;
    }
    
    .modal-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding: 1rem;
        background: #f7fafc;
        border-radius: 8px;
    }
    
    .modal-categoria {
        color: #4a5568;
        font-size: 0.9rem;
    }
    
    .modal-preco {
        font-size: 1.25rem;
        font-weight: 700;
        color: #d69e2e;
    }
    
    .modal-descricao {
        color: #4a5568;
        line-height: 1.6;
        margin-bottom: 1.5rem;
    }
    
    .modal-acoes {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    
    .modal-whatsapp,
    .modal-contato {
        flex: 1;
        min-width: 200px;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        text-align: center;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .modal-whatsapp {
        background: #25d366;
        color: white;
    }
    
    .modal-whatsapp:hover {
        background: #1ea952;
        transform: translateY(-2px);
    }
    
    .modal-contato {
        background: #d69e2e;
        color: white;
    }
    
    .modal-contato:hover {
        background: #b7791f;
        transform: translateY(-2px);
    }
    
    @media (max-width: 768px) {
        .modal-conteudo {
            margin: 1rem;
            width: calc(100% - 2rem);
        }
        
        .modal-acoes {
            flex-direction: column;
        }
        
        .modal-whatsapp,
        .modal-contato {
            min-width: auto;
        }
    }
`;

// Adicionar estilos ao documento
const styleSheet = document.createElement('style');
styleSheet.textContent = modalStyles;
document.head.appendChild(styleSheet);
