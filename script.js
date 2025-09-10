// Aguardar o carregamento completo da página
document.addEventListener('DOMContentLoaded', function() {
    
    // Funcionalidade do formulário de cadastro
    document.getElementById('cadastroForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Capturar os dados do formulário
        const nome = document.getElementById('nome').value;
        const email = document.getElementById('email').value;
        const senha = document.getElementById('senha').value;
        
        // Validação básica
        if (!nome || !email || !senha) {
            alert('Por favor, preencha todos os campos!');
            return;
        }
        
        // Validação adicional de email
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            alert('Por favor, insira um e-mail válido!');
            return;
        }
        
        // Validação de senha (mínimo 6 caracteres)
        if (senha.length < 6) {
            alert('A senha deve ter pelo menos 6 caracteres!');
            return;
        }
        
        // Exibir os dados em um alert
        const dadosUsuario = `Dados do Usuário Cadastrado:\n\n` +
                           `Nome: ${nome}\n` +
                           `E-mail: ${email}\n` +
                           `Senha: ${'*'.repeat(senha.length)}`;
        
        alert(dadosUsuario);
        
        // Opcional: Limpar o formulário após o cadastro
        this.reset();
        
        // Feedback visual de sucesso
        const submitBtn = document.querySelector('.submit-btn');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Cadastrado com Sucesso!';
        submitBtn.style.background = 'linear-gradient(135deg, #48bb78, #38a169)';
        
        setTimeout(() => {
            submitBtn.textContent = originalText;
            submitBtn.style.background = '';
        }, 2000);
    });
    
    // Adicionar efeitos visuais nos campos
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
        
        // Validação em tempo real
        input.addEventListener('input', function() {
            const label = this.parentElement.querySelector('label');
            
            if (this.value.length > 0) {
                label.style.color = '#667eea';
            } else {
                label.style.color = '#2d3748';
            }
        });
    });
    
    // Efeito de digitação no título
    const title = document.querySelector('.form-title');
    const originalTitle = title.textContent;
    title.textContent = '';
    
    let i = 0;
    const typeWriter = () => {
        if (i < originalTitle.length) {
            title.textContent += originalTitle.charAt(i);
            i++;
            setTimeout(typeWriter, 100);
        }
    };
    
    // Iniciar efeito de digitação após um pequeno delay
    setTimeout(typeWriter, 500);
});

// Função para validar formulário (pode ser chamada externamente)
function validarFormulario() {
    const nome = document.getElementById('nome').value;
    const email = document.getElementById('email').value;
    const senha = document.getElementById('senha').value;
    
    const erros = [];
    
    if (!nome.trim()) erros.push('Nome é obrigatório');
    if (!email.trim()) erros.push('E-mail é obrigatório');
    if (!senha.trim()) erros.push('Senha é obrigatória');
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email && !emailRegex.test(email)) erros.push('E-mail inválido');
    
    if (senha && senha.length < 6) erros.push('Senha deve ter pelo menos 6 caracteres');
    
    return {
        valido: erros.length === 0,
        erros: erros
    };
}