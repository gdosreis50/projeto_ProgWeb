<page backcolor="#FEFEFE" backtop="0" backbottom="30mm" footer="date;time;page" style="font-size: 12pt">
    <bookmark title="Lettre" level="0"></bookmark>
    <table cellspacing="0" style="width: 100%; text-align: center; font-size: 14px">
        <tr>
            <td style="width: 25%; border: 1px solid #2563eb;">
                <img style="width: 75px;" src="./img/logo-extend.jpg" alt="Logo"><br>
            </td>
            <td style="width: 75%; color: #fff; border: 1px solid #2563eb; background-color: #2563eb; font-size: 16pt; font-weight: bold;">Relatório de Publicações por Usuário</td>
        </tr>
    </table>
    <br>
    <br>
    <table cellspacing="0" style="width:100%; font-size:14px; font-family:Arial, sans-serif; margin: 0 auto;">
        <thead>
            <tr style="background-color:#f0f0f0; font-size:16px; font-weight:bold;">
                <td style="padding:12px 10px; width:40%; border-right:1px solid #ddd;">Nome do Usuário</td>
                <td style="padding:12px 10px; width:40%; border-right:1px solid #ddd;">Arroba do Usuário</td>
                <td style="padding:12px 10px; width:20%;">Quantidade de Publicações</td>
            </tr>
        </thead>
        <tbody>
            <?php
            include './config/conexaoAdmin.php';
            $sql = "select nome, arroba, count(idpost) total 
                from usuario, post 
                where usuario.idusuario = post.idusuario 
                group by usuario.idusuario";
            $result = $conexao->query($sql);
            $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
            $conexao->close();

            foreach ($rows as $linha) {
            ?>
                <tr style="border-bottom:1px solid #e5e5e5; transition:0.2s; cursor:pointer;"
                    onmouseover="this.style.backgroundColor='#f9f9f9';"
                    onmouseout="this.style.backgroundColor='white';">

                    <td style="padding:10px; width:25%; border-right:1px solid #eee;">
                        <?php echo $linha['nome']; ?>
                    </td>

                    <td style="padding:10px; width:40%; border-right:1px solid #eee; color:#555;">
                        <?php echo $linha['arroba']; ?>
                    </td>

                    <td style="text-align: center; padding:10px; width:15%; font-weight:bold; color:#333;">
                        <?php echo $linha['total']; ?>
                    </td>

                </tr>
            <?php } ?>
        </tbody>
    </table>
    <table cellspacing="0" style="width: 100%; margin-top: 10px; font-size: 10px;">
        <tr>
            <td style="width: 100%; background-color: #2563eb"></td>
        </tr>
    </table>
</page>