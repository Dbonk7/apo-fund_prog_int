<?php
    $filename = isset($_GET['file']) ? basename($_GET['file']) : null;
    $filepath = 'temp/' . $filename;

    if (!$filename || !file_exists($filepath)) {
        die("Arquivo não encontrado.");
    }

    $download_name = str_replace('curriculo_', 'Meu_Curriculo_', $filename);
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Visualizar Currículo</title>
        <style>
            body { font-family: Arial, sans-serif; text-align: center; margin: 20px; }
            .btn_baixar { margin-bottom: 20px; }
            .btn_baixar button, .btn_baixar a {
                padding: 10px 20px;
                font-size: 16px;
                cursor: pointer;
                margin: 0 10px;
                border: none;
                border-radius: 5px;
                text-decoration: none;
                display: inline-block;
            }
            .download-btn { background-color: #4CAF50; color: white; }
            .btn-imprimir { background-color: #008CBA; color: white; }
            .pdf-viewer { width: 80%; height: 80vh; margin: 0 auto; border: 1px solid #ccc; }
        </style>
    </head>

    <body>
        <h1>Seu Currículo foi Gerado com Sucesso!</h1>

        <div class="btn_baixar">
            <a href="<?php echo $filepath; ?>" download="<?php echo $download_name; ?>" class="download-btn">Baixar PDF</a>
            <button class="btn-imprimir" onclick="imprimirPDF()">Imprimir</button>
        </div>

        <iframe id="pdfViewer" class="pdf-viewer" src="<?php echo $filepath; ?>"></iframe>

        <script>
            function imprimirPDF() {
                try {
                    var iframe = document.getElementById('pdfViewer');
                    iframe.contentWindow.focus();
                    iframe.contentWindow.print();
                } catch (e) {
                    console.log('Método 1 falhou, tentando método alternativo...');
                    window.open('<?php echo $filepath; ?>', '_blank');
                }
            }
        </script>
    </body>
</html>
