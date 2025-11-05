// ===================
// FUNÇÕES DE COMPRA
// ===================

// Função para comprar produto com confirmação
function buyProduct(productId) {
    // Buscar informações do produto
    const productCard = event.target.closest('.product-card');
    const productName = productCard.querySelector('.product-name').textContent;
    const productPrice = productCard.querySelector('.product-price').textContent;
    
    openModal(
        'Confirmar Compra',
        `Tem certeza que deseja comprar "${productName}" por ${productPrice}?\n\nSeus pontos serão zerados após a compra.`,
        () => {
            // Fazer a compra
            fetch('purchase.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    product_id: productId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Compra realizada com sucesso! 🎉', 'success');
                    updateUserPoints(data.new_points);
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                showNotification('Erro ao processar compra', 'error');
            });
        }
    );
}

// Função para atualizar pontos do usuário
function updateUserPoints(newPoints) {
    const pointsElements = document.querySelectorAll('.points, .user-points, .current-points');
    pointsElements.forEach(element => {
        if (element.querySelector('span')) {
            element.querySelector('span').textContent = formatPoints(newPoints);
        } else {
            element.innerHTML = `<i class="fas fa-coins"></i> ${formatPoints(newPoints)} pontos`;
        }
    });
}

// Função para formatar pontos
function formatPoints(points) {
    return new Intl.NumberFormat('pt-BR').format(points);
}

// ===================
// FUNÇÕES DE NOTIFICAÇÃO
// ===================

// Função para mostrar notificações
function showNotification(message, type = 'info') {
    // Remover notificação existente
    const existingNotification = document.querySelector('.notification');
    if (existingNotification) {
        existingNotification.remove();
    }

    // Criar nova notificação
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
            <span>${message}</span>
            <button class="notification-close" onclick="this.parentElement.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;

    // Adicionar estilos da notificação se ainda não existirem
    if (!document.querySelector('#notification-styles')) {
        const styles = document.createElement('style');
        styles.id = 'notification-styles';
        styles.textContent = `
            .notification {
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 9999;
                min-width: 300px;
                border-radius: 10px;
                padding: 1rem;
                color: white;
                font-weight: bold;
                animation: slideIn 0.3s ease;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            }
            .notification.success {
                background: linear-gradient(45deg, #27ae60, #2ecc71);
            }
            .notification.error {
                background: linear-gradient(45deg, #e74c3c, #c0392b);
            }
            .notification.info {
                background: linear-gradient(45deg, #3498db, #2980b9);
            }
            .notification-content {
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .notification-close {
                background: none;
                border: none;
                color: white;
                cursor: pointer;
                margin-left: auto;
                padding: 5px;
                font-size: 1rem;
            }
            .notification-close:hover {
                opacity: 0.7;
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
        `;
        document.head.appendChild(styles);
    }

    document.body.appendChild(notification);

    // Auto remover após 5 segundos
    setTimeout(() => {
        if (notification.parentElement) {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

// ===================
// FUNÇÕES DE MODAL
// ===================

// Abrir modal
function openModal(title, message, confirmCallback) {
    const modal = document.getElementById('purchaseModal');
    if (!modal) return;
    
    const confirmText = document.getElementById('confirmText');
    const confirmBtn = document.getElementById('confirmPurchase');
    
    modal.querySelector('h3').innerHTML = `<i class="fas fa-shopping-cart"></i> ${title}`;
    confirmText.textContent = message;
    
    // Remover listeners antigos
    const newConfirmBtn = confirmBtn.cloneNode(true);
    confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);
    
    newConfirmBtn.onclick = () => {
        confirmCallback();
        closeModal();
    };
    
    modal.style.display = 'block';
}

// Fechar modal
function closeModal() {
    const modal = document.getElementById('purchaseModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

// Fechar modal clicando fora
window.onclick = function(event) {
    const modal = document.getElementById('purchaseModal');
    if (event.target === modal) {
        closeModal();
    }
}

// ===================
// FUNÇÕES ADMIN
// ===================

// Função para deletar item (admin)
function deleteItem(type, id) {
    if (!confirm('Tem certeza que deseja excluir este item?')) {
        return;
    }
    
    fetch('delete.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            type: type,
            id: id
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Item excluído com sucesso!', 'success');
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        showNotification('Erro ao excluir item', 'error');
    });
}

// Função para editar produto (placeholder - implementar depois)
function editProduct(id) {
    showNotification('Função de edição em desenvolvimento', 'info');
}

// Função para editar categoria (placeholder - implementar depois)
function editCategory(id) {
    showNotification('Função de edição em desenvolvimento', 'info');
}

// Função para editar cargo (placeholder - implementar depois)
function editRole(id) {
    showNotification('Função de edição em desenvolvimento', 'info');
}

// ===================
// FUNÇÕES DE UPLOAD
// ===================

// Função para preview de imagem
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            let preview = document.getElementById('imagePreview');
            if (!preview) {
                preview = document.createElement('img');
                preview.id = 'imagePreview';
                preview.style.maxWidth = '200px';
                preview.style.maxHeight = '200px';
                preview.style.marginTop = '10px';
                preview.style.borderRadius = '10px';
                preview.style.border = '2px solid rgba(255, 107, 53, 0.5)';
                input.parentNode.appendChild(preview);
            }
            preview.src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// ===================
// VALIDAÇÃO DE FORMULÁRIOS
// ===================

// Validar formulário de produto
function validateProductForm(form) {
    const name = form.querySelector('#name').value.trim();
    const price = form.querySelector('#price').value;
    
    if (!name) {
        showNotification('Por favor, preencha o nome do produto', 'error');
        return false;
    }
    
    if (!price || price < 1) {
        showNotification('Por favor, defina um preço válido', 'error');
        return false;
    }
    
    return true;
}

// Validar formulário de categoria
function validateCategoryForm(form) {
    const name = form.querySelector('#name').value.trim();
    
    if (!name) {
        showNotification('Por favor, preencha o nome da categoria', 'error');
        return false;
    }
    
    return true;
}

// Validar formulário de cargo
function validateRoleForm(form) {
    const roleId = form.querySelector('#discord_role_id').value.trim();
    const roleName = form.querySelector('#role_name').value.trim();
    const points = form.querySelector('#points_value').value;
    
    if (!roleId) {
        showNotification('Por favor, preencha o ID do cargo', 'error');
        return false;
    }
    
    if (roleId.length < 10) {
        showNotification('ID do cargo inválido (muito curto)', 'error');
        return false;
    }
    
    if (!roleName) {
        showNotification('Por favor, preencha o nome do cargo', 'error');
        return false;
    }
    
    if (!points || points < 1) {
        showNotification('Por favor, defina um valor de pontos válido', 'error');
        return false;
    }
    
    return true;
}

// ===================
// EVENT LISTENERS
// ===================

document.addEventListener('DOMContentLoaded', function() {
    console.log('🎮 Mercadão do Porão carregado!');
    
    // Adicionar event listener para upload de imagem
    const imageInput = document.querySelector('input[type="file"]');
    if (imageInput) {
        imageInput.addEventListener('change', function() {
            previewImage(this);
        });
    }
    
    // Smooth scroll para links âncora
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Validação de formulários
    const productForm = document.querySelector('form[action*="products.php"]');
    if (productForm) {
        productForm.addEventListener('submit', function(e) {
            if (!validateProductForm(this)) {
                e.preventDefault();
            }
        });
    }
    
    const categoryForm = document.querySelector('form[action*="categories.php"]');
    if (categoryForm) {
        categoryForm.addEventListener('submit', function(e) {
            if (!validateCategoryForm(this)) {
                e.preventDefault();
            }
        });
    }
    
    const roleForm = document.querySelector('form[action*="roles.php"]');
    if (roleForm) {
        roleForm.addEventListener('submit', function(e) {
            if (!validateRoleForm(this)) {
                e.preventDefault();
            }
        });
    }
    
    // Adicionar confirmação para botões de deletar
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const confirmed = confirm('Tem certeza que deseja excluir este item?');
            if (confirmed) {
                // Executar a função de delete que já está no onclick
                this.onclick();
            }
        });
    });
    
    // Fechar modais com ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
    
    // Animação de entrada dos cards
    const cards = document.querySelectorAll('.product-card, .stat-card, .history-item');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '0';
                entry.target.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    entry.target.style.transition = 'all 0.5s ease';
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, 100);
                
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1
    });
    
    cards.forEach(card => observer.observe(card));
    
    // Auto-hide notifications quando clicadas
    document.addEventListener('click', function(e) {
        if (e.target.closest('.notification')) {
            e.target.closest('.notification').remove();
        }
    });
    
    // Mostrar mensagens de erro da URL
    const urlParams = new URLSearchParams(window.location.search);
    const error = urlParams.get('error');
    const success = urlParams.get('success');
    
    if (error === 'auth_failed') {
        showNotification('Falha na autenticação com Discord', 'error');
    } else if (error === 'not_member') {
        showNotification('Você precisa ser membro do servidor', 'error');
    } else if (error === 'login_required') {
        showNotification('Você precisa fazer login primeiro', 'info');
    } else if (error === 'access_denied') {
        showNotification('Acesso negado', 'error');
    }
    
    if (success === '1') {
        showNotification('Operação realizada com sucesso!', 'success');
    }
});

// ===================
// FUNÇÕES UTILITÁRIAS
// ===================

// Copiar texto para clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showNotification('Copiado para área de transferência!', 'success');
    }).catch(err => {
        console.error('Erro ao copiar:', err);
        showNotification('Erro ao copiar', 'error');
    });
}

// Formatar data
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Debounce function (útil para buscas)
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Verificar se elemento está visível na tela
function isInViewport(element) {
    const rect = element.getBoundingClientRect();
    return (
        rect.top >= 0 &&
        rect.left >= 0 &&
        rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
        rect.right <= (window.innerWidth || document.documentElement.clientWidth)
    );
}

// Log de debug (remover em produção)
console.log('%c🎮 Mercadão do Porão', 'color: #ff6b35; font-size: 20px; font-weight: bold;');
console.log('%cSistema de loja integrado com Discord', 'color: #5865f2; font-size: 12px;');
console.log('%cVersão 1.0.0', 'color: #2ecc71; font-size: 10px;');