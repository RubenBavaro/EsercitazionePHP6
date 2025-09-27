<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST["nome"]);
    $eta = (int)$_POST["eta"];
    $frequenza = $_POST["frequenza"];

    if ($eta < 18 || $eta > 64) {
        $mensile = 35;
    } else {
        $mensile = 45;
    }

    $mesi = [
        "mensile" => 1,
        "bimestrale" => 2,
        "trimestrale" => 3,
        "annuale" => 12
    ];

    $sconti = [
        "mensile" => 0,      
        "bimestrale" => 5,   
        "trimestrale" => 10, 
        "annuale" => 20      
    ];

    $prezzo_periodo = $mensile * $mesi[$frequenza];

    $sconto = $sconti[$frequenza];
    $prezzo_scontato = $prezzo_periodo - ($prezzo_periodo * $sconto / 100);

    $periodi_in_un_anno = 12 / $mesi[$frequenza];
    $totale_annuo = $prezzo_scontato * $periodi_in_un_anno;
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Palestra - Calcolo Prezzo Annuo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-md-6">
            <div class="card shadow p-4">
                <h1 class="text-center mb-4">Iscrizione Palestra</h1>
                <form method="post" action="">
                    <div class="form-group">
                        <label>Nome</label>
                        <input type="text" name="nome" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Età</label>
                        <input type="number" name="eta" min="1" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Frequenza di pagamento</label>
                        <select name="frequenza" class="form-control" required>
                            <option value="mensile">Mensile</option>
                            <option value="bimestrale">Bimestrale (-5%)</option>
                            <option value="trimestrale">Trimestrale (-10%)</option>
                            <option value="annuale">Annuale (-20%)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Calcola</button>
                </form>

                <?php if (!empty($totale_annuo)) : ?>
                    <div class="mt-4">
                        <h3>Risultato:</h3>
                        <p><b>Nome:</b> <?= $nome ?></p>
                        <p><b>Età:</b> <?= $eta ?></p>
                        <p><b>Frequenza scelta:</b> <?= ucfirst($frequenza) ?></p>
                        <p><b>Prezzo annuo totale:</b> <span class="text-success"><?= number_format($totale_annuo, 2) ?> €</span></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
