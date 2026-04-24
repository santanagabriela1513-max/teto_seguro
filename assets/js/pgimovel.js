
function ajustarCampos(categoria) {
    const campos = document.getElementById('campos_construcao');
    if (categoria === 'Terrenos' || categoria === 'Terreno') {
        campos.style.display = 'none';
        document.getElementsByName('txt_quartos')[0].value = 0;
        document.getElementsByName('txt_banheiros')[0].value = 0;
        document.getElementsByName('txt_vagas')[0].value = 0;
    } else {
        campos.style.display = 'flex';
    }
}


function excluirFoto(idFoto) {
    if(confirm('Deseja apagar esta foto da galeria?')) {
        fetch('excluir_foto.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'idfoto=' + idFoto
        })
        .then(response => response.text())
        .then(data => {
            if(data.trim() === 'sucesso') { document.getElementById('foto_box_' + idFoto).remove(); }
            else { alert('Erro ao apagar a foto.'); }
        });
    }
}


function excluirFotoCapa(idImovel, nomeArquivo) {
    if(confirm('Deseja remover a FOTO DE CAPA?')) {
        fetch('remover_capa.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'idimovel=' + idImovel + '&arquivo=' + nomeArquivo
        })
        .then(response => response.text())
        .then(data => {
            if(data.trim() === 'sucesso') {
                document.getElementById('capa_box_' + idImovel).innerHTML = '<div class="bg-light border rounded d-flex align-items-center justify-content-center text-muted" style="width: 70px; height: 70px; font-size: 0.7rem;">Sem Capa</div>';
            } else {
                alert('Erro ao remover a capa.');
            }
        });
    }
}
