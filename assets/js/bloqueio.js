// bloqueio.js - Força o recarregamento se o usuário usar o botão voltar
window.addEventListener("pageshow", function (event) {
    var clicouNoVoltar = event.persisted || 
                         (typeof window.performance != "undefined" && 
                          window.performance.navigation.type === 2);
    if (clicouNoVoltar) {
        window.location.reload();
    }
});