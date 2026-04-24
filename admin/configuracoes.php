<?php require 'config.php'; 
// Busca os dados atuais
$sql = $db->query("SELECT * FROM configuracoes WHERE id = 1");
$conf = $sql->fetch();

// Se o formulário for enviado, atualiza
if($_POST){
    $tel = $_POST['txt_tel'];
    $email = $_POST['txt_email'];
    $end = $_POST['txt_end'];
    $wpp = $_POST['txt_wpp'];

    $update = $db->prepare("UPDATE configuracoes SET telefone=?, email_contato=?, endereco=?, whatsapp=? WHERE id=1");
    $update->execute([$tel, $email, $end, $wpp]);
    header("Location: configuracoes.php?msg=sucesso");
}
?>
<main class="col-md-10 p-4">
    <h2><i class="bi bi-gear"></i> Dados da Imobiliária</h2>
    <p class="text-muted">Essas informações aparecem no rodapé e na página de contato do site.</p>

    <form method="post" class="card p-4 shadow-sm">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Telefone Fixo</label>
                <input type="text" name="txt_tel" class="form-control" value="<?php echo $conf['telefone']; ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>WhatsApp de Vendas</label>
                <input type="text" name="txt_wpp" class="form-control" value="<?php echo $conf['whatsapp']; ?>">
            </div>
            <div class="col-md-12 mb-3">
                <label>E-mail Geral</label>
                <input type="email" name="txt_email" class="form-control" value="<?php echo $conf['email_contato']; ?>">
            </div>
            <div class="col-md-12 mb-3">
                <label>Endereço da Sede</label>
                <input type="text" name="txt_end" class="form-control" value="<?php echo $conf['endereco']; ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-success fw-bold">ATUALIZAR DADOS</button>
    </form>
</main>