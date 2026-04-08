//validação pra enviar
document.querySelector('form').addEventListener('submit', function(event) {
    const nome = document.querySelector('input[name="nome"]').value.trim();
    const email = document.querySelector('input[name="email"]').value.trim();
    const data = document.querySelector('input[name="data_nascimento"]').value;
    
    if (nome === '') {
        alert('Por favor, preencha o nome');
        event.preventDefault();
        return false;
    }
    
    if (nome.length < 3) {
        alert('Nome deve ter pelo menos 3 letras');
        event.preventDefault();
        return false;
    }
    
    if (email === '') {
        alert('Por favor, preencha o email');
        event.preventDefault();
        return false;
    }
    
    if (email.indexOf('@') === -1 || email.indexOf('.') === -1) {
        alert('Digite um email válido (ex: nome@email.com)');
        event.preventDefault();
        return false;
    }
    
    if (data === '') {
        alert('Por favor, preencha a data de nascimento');
        event.preventDefault();
        return false;
    }
    
    //valida~ção pro formato da data (dd//mm//aaaa)
    const partesData = data.split('-');
    if (partesData.length !== 3) {
        alert('Formato de data inválido');
        event.preventDefault();
        return false;
    }
    
    const ano = partesData[0];
    const mes = partesData[1];
    const dia = partesData[2];
    
    //nao deixa o caba doido colocar mais de 4 digitos no ano
    if (ano.length !== 4) {
        alert('O ano deve ter exatamente 4 dígitos');
        event.preventDefault();
        return false;
    }
    
    //vê se a data é válida
    const dataObj = new Date(ano, mes - 1, dia);
    if (dataObj.getFullYear() != ano || dataObj.getMonth() != mes - 1 || dataObj.getDate() != dia) {
        alert('Data de nascimento inválida');
        event.preventDefault();
        return false;
    }
    
    //18 anos
    const hoje = new Date();
    let idade = hoje.getFullYear() - ano;
    const mesAtual = hoje.getMonth() + 1;
    const diaAtual = hoje.getDate();
    
    if (mesAtual < mes || (mesAtual === mes && diaAtual < dia)) {
        idade--;
    }
    
    if (idade < 18) {
        alert('Você deve ter pelo menos 18 anos');
        event.preventDefault();
        return false;
    }
    
    return true;
});

//validação da data
const dataInput = document.querySelector('input[name="data_nascimento"]');
if (dataInput) {
    dataInput.addEventListener('change', function() {
        const data = this.value;
        if (data) {
            const partesData = data.split('-');
            if (partesData.length === 3) {
                const ano = partesData[0];
                if (ano.length !== 4) {
                    alert('O ano deve ter exatamente 4 dígitos');
                    this.value = '';
                }
            }
        }
    });
}

//um estilo pra dar feedback nos campos do form
const inputs = document.querySelectorAll('.form-group input');
inputs.forEach(input => {
    input.addEventListener('focus', function() {
        this.style.borderColor = '#3498db';
    });
    
    input.addEventListener('blur', function() {
        if (this.value === '') {
            this.style.borderColor = '#ddd';
        } else {
            this.style.borderColor = '#28a745';
        }
    });
});