<?php
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $salarioCLT = (float) $_POST["salario"];
    $valeTransporte = (float) $_POST["vale_transporte"];
    $valeAlimentacao = (float) $_POST["vale_alimentacao"];
    $planoSaude = (float) $_POST["plano_saude"];
    $contabilidade = (float) $_POST["contabilidade"];

    // --- Encargos CLT que o PJ precisa repor ---
    $decimoTerceiro = $salarioCLT / 12; // 1/12
    $ferias = ($salarioCLT / 12) + (($salarioCLT / 12) / 3); // 1/12 + 1/3 desse valor
    $fgts = $salarioCLT * 0.08; // 8%
    $inss_empresa = $salarioCLT * 0.20; // 20%

    // --- Benefícios adicionais pagos pela empresa ---
    $beneficios = $valeTransporte + $valeAlimentacao + $planoSaude;

    // --- Custos do PJ ---
    $inss_pj = $salarioCLT * 0.11; // simplificado, 11% sobre salário
    $imposto_simples = $salarioCLT * 0.06; // média Simples Nacional: 6%
    $custos_pj = $inss_pj + $imposto_simples + $contabilidade;

    // --- Total que o PJ precisa cobrar ---
    $totalNecessario = $salarioCLT + $decimoTerceiro + $ferias + $fgts + $inss_empresa + $beneficios + $custos_pj;

    $resultado = "
    <h3>Resultado:</h3>
    <p>Salário CLT Desejado: R$ " . number_format($salarioCLT, 2, ',', '.') . "</p>
    <p><b>Encargos CLT que o PJ precisa repor:</b></p>
    <ul>
        <li>13º Salário (1/12): R$ " . number_format($decimoTerceiro, 2, ',', '.') . "</li>
        <li>Férias + 1/3: R$ " . number_format($ferias, 2, ',', '.') . "</li>
        <li>FGTS (8%): R$ " . number_format($fgts, 2, ',', '.') . "</li>
        <li>INSS Empresa (20%): R$ " . number_format($inss_empresa, 2, ',', '.') . "</li>
    </ul>
    <p><b>Benefícios:</b></p>
    <ul>
        <li>Vale-Transporte: R$ " . number_format($valeTransporte, 2, ',', '.') . "</li>
        <li>Vale-Alimentação: R$ " . number_format($valeAlimentacao, 2, ',', '.') . "</li>
        <li>Plano de Saúde: R$ " . number_format($planoSaude, 2, ',', '.') . "</li>
    </ul>
    <p><b>Custos PJ:</b></p>
    <ul>
        <li>INSS PJ (11%): R$ " . number_format($inss_pj, 2, ',', '.') . "</li>
        <li>Imposto Simples (6%): R$ " . number_format($imposto_simples, 2, ',', '.') . "</li>
        <li>Contabilidade: R$ " . number_format($contabilidade, 2, ',', '.') . "</li>
    </ul>
    <h2>💰 Salário PJ equivalente: R$ " . number_format($totalNecessario, 2, ',', '.') . "</h2>
    ";
}
?>

<form method="post">
    <h2>Calculadora de Equivalência Salarial CLT vs PJ</h2>
    <label>Salário Bruto CLT Desejado:</label>
    <input type="number" step="0.01" name="salario" required><br><br>

    <label>Vale-Transporte (média mensal):</label>
    <input type="number" step="0.01" name="vale_transporte" value="0"><br><br>

    <label>Vale-Alimentação/Refeição (média mensal):</label>
    <input type="number" step="0.01" name="vale_alimentacao" value="0"><br><br>

    <label>Plano de Saúde (média mensal):</label>
    <input type="number" step="0.01" name="plano_saude" value="0"><br><br>

    <label>Taxa de Contabilidade:</label>
    <input type="number" step="0.01" name="contabilidade" value="0"><br><br>

    <button type="submit">Calcular</button>
</form>

<div>
    <?php echo $resultado; ?>
</div>
