function addItem(sectionId, templateHtml) {
    const container = document.getElementById(sectionId);
    const newItem = document.createElement('div');
    newItem.classList.add('botoes-dinamicos');
    
    const removeButtonStyle = `
        background-color: #f44336; 
        color: white; 
        padding: 10px 15px; 
        border: none; 
        border-radius: 5px; 
        cursor: pointer; 
        font-weight: bold;
    `;
    
    const removeButtonHtml = `
        <button type="button" style="${removeButtonStyle}" onclick="this.closest('.botoes-dinamicos').remove(); updateItemIndices('${sectionId}');">Remover</button>
    `;
    
    newItem.innerHTML = templateHtml + `
        <div class="btn-remover" style="display: flex; justify-content: flex-end; margin-top: 10px; margin-bottom: 10px;">
            ${removeButtonHtml}
        </div>
    `;

    container.appendChild(newItem);
    updateItemIndices(sectionId);
}

function updateItemIndices(sectionId) {
    const container = document.getElementById(sectionId);
    const items = container.querySelectorAll('.botoes-dinamicos');
    items.forEach((item, index) => {
        item.querySelectorAll('input, select').forEach(input => {
            const originalName = input.getAttribute('data-name-base');
            if (originalName) {
                input.name = originalName + (index + 1);
                input.id = originalName + (index + 1);
            }
        });
    });
}

const formacaoAcademicaTemplate = `
    <div class="container-infos">
        <div class="flex-item">
            <label for="curso">Curso:</label>
            <input type="text" data-name-base="curso" required>
        </div>
        <div class="flex-item">
            <label for="instituicao">Instituição:</label>
            <input type="text" data-name-base="instituicao" required>
        </div>
    </div>
    <div class="container-infos">
        <div class="flex-item">
            <label for="statusCurso">Status do Curso:</label>
            <select class="custom-select" data-name-base="statusCurso" required>
                <option value=""></option>
                <option value="concluido">Concluído</option>
                <option value="em_andamento">Em andamento</option>
            </select>
        </div>
        <div class="flex-item">
            <label for="anoConclusao">Ano de Conclusão:</label>
            <input type="text" data-name-base="anoConclusao">
        </div>
    </div>

`;

const experienciaProfissionalTemplate = `
    <div class="container-infos">
        <div class="flex-item">
            <label for="empresa">Empresa:</label>
            <input type="text" data-name-base="empresa" required>
        </div>
        <div class="flex-item">
            <label for="empresaCargo">Cargo:</label>
            <input type="text" data-name-base="empresaCargo" required>
        </div>
    </div>
    <div class="container-infos">
        <div class="flex-item">
            <label for="empresaEntrada">Ano de Entrada:</label>
            <input type="text" data-name-base="empresaEntrada" required>
        </div>
        <div class="flex-item">
            <label for="empresaSaida">Ano de Saída:</label>
            <input type="text" data-name-base="empresaSaida">
        </div>
    </div>
    <div>
        <label for="empresaAtividades">Principais atividades desempenhadas no cargo:</label>
        <input type="text" data-name-base="empresaAtividades">
    </div>

`;

const qualificacoesCursosTemplate = `
    <div class="container-infos">
        <div class="flex-item">
            <label for="addCurso">Nome:</label>
            <input type="text" data-name-base="addCurso" required>
        </div>
        <div class="flex-item">
            <label for="addCursoLocal">Instituição:</label>
            <input type="text" data-name-base="addCursoLocal">
        </div>
    </div>
    <div>
        <label for="addCursoano">Ano de Conclusão:</label>
        <input type="text" data-name-base="addCursoano">
    </div>

`;
const addButtonStyle = `
    background-color: #4CAF50; 
    color: white; 
    padding: 10px 15px; 
    border: none; 
    border-radius: 5px; 
    cursor: pointer; 
    font-weight: bold;
`;

document.addEventListener('DOMContentLoaded', (event) => {
    
    addItem('formacao-academica-container', formacaoAcademicaTemplate);
    addItem('experiencia-profissional-container', experienciaProfissionalTemplate);
    addItem('qualificacoes-cursos-container', qualificacoesCursosTemplate);

    
    const addFormacao = document.getElementById('add-formacao-academica');
    addFormacao.setAttribute('style', addButtonStyle);
    addFormacao.onclick = () => addItem('formacao-academica-container', formacaoAcademicaTemplate);

    const addExperiencia = document.getElementById('add-experiencia-profissional');
    addExperiencia.setAttribute('style', addButtonStyle);
    addExperiencia.onclick = () => addItem('experiencia-profissional-container', experienciaProfissionalTemplate);

    const addQualificacoes = document.getElementById('add-qualificacoes-cursos');
    addQualificacoes.setAttribute('style', addButtonStyle);
    addQualificacoes.onclick = () => addItem('qualificacoes-cursos-container', qualificacoesCursosTemplate);
});


document.querySelector('form').addEventListener('submit', (e) => {
    updateItemIndices('formacao-academica-container');
    updateItemIndices('experiencia-profissional-container');
    updateItemIndices('qualificacoes-cursos-container');
});