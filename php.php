<?php 

$email = $_POST['email'];
$senha = $_POST['senha'];
$site = "";

    if (isset($_POST['jogo'])) {
        $site = $_POST['jogo'];


        switch ($site) {
            case 'sh':
                header('Location: landingpage1/lp1.html');
                exit;
            case 'sim':
                header('Location: landingpage2/lp2.html');
                exit;
            case 'pz':
                header('Location: landingpage3/lp3.html');
                exit;
            default:
                echo "Opção inválida.";
                exit;
        }
    }

?>