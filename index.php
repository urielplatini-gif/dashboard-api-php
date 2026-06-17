<?php
// Desactivamos los warnings por si la API se cae, para que no explote la pantalla
error_reporting(E_ALL ^ E_WARNING); 

// Le pegamos a las apis directo con file_get_contents a lo bruto
$url_dolar = "https://criptoya.com/api/dolar";
$res_dolar = file_get_contents($url_dolar);
$dolar = json_decode($res_dolar, true);

$url_btc = "https://criptoya.com/api/binanceP2P/btc/ars/1";
$res_btc = file_get_contents($url_btc);
$btc = json_decode($res_btc, true);

// Variables sueltas para usar abajo
$blue = $dolar['blue']['ask'];
$tarjeta = $dolar['tarjeta']['price'];
$oficial = $dolar['oficial']['ask'];
$btc_ars = $btc['ask'];

// Lógica del conversor acoplada acá arriba
$pesos = $_POST['pesos'] ?? '';
$resultado = 0;

if (isset($_POST['calcular'])) {
    if ($pesos > 0 && $blue > 0) {
        $resultado = $pesos / $blue;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard de Precios</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-zinc-900 text-white p-8">

    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-6 text-amber-500">Precios en Tiempo Real</h1>

        <div class="grid grid-cols-2 gap-4 mb-8">
            <div class="bg-zinc-800 p-4 rounded">
                <span class="text-sm text-zinc-400">Dólar Blue</span>
                <div class="text-xl font-bold text-emerald-400">$<?php echo number_format($blue, 2); ?></div>
            </div>

            <div class="bg-zinc-800 p-4 rounded">
                <span class="text-sm text-zinc-400">Dólar Tarjeta</span>
                <div class="text-xl font-bold text-blue-400">$<?php echo number_format($tarjeta, 2); ?></div>
            </div>

            <div class="bg-zinc-800 p-4 rounded">
                <span class="text-sm text-zinc-400">Dólar Oficial</span>
                <div class="text-xl font-bold text-zinc-300">$<?php echo number_format($oficial, 2); ?></div>
            </div>

            <div class="bg-zinc-800 p-4 rounded">
                <span class="text-sm text-zinc-400">Bitcoin P2P</span>
                <div class="text-xl font-bold text-amber-500">$<?php echo number_format($btc_ars, 0, ',', '.'); ?></div>
            </div>
        </div>

        <div class="bg-zinc-800 p-6 rounded max-w-sm">
            <h2 class="font-bold mb-4">Pasar pesos a Blue</h2>
            
            <form method="POST">
                <input type="number" name="pesos" value="<?php echo $pesos; ?>" placeholder="Cantidad de pesos" class="w-full p-2 bg-zinc-700 rounded mb-4 text-white">
                <button type="submit" name="calcular" class="w-full bg-amber-500 text-black p-2 rounded font-bold">Calcular</button>
            </form>

            <?php if ($resultado > 0): ?>
                <div class="mt-4 p-2 bg-zinc-700 text-center rounded">
                    <span class="text-sm text-zinc-400">Son más o menos:</span>
                    <div class="text-lg font-bold text-amber-400">US$ <?php echo number_format($resultado, 2); ?></div>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>