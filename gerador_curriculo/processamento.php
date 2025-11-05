<?php

    require_once __DIR__ . '/vendor/autoload.php';
    use Mpdf\Mpdf;

    function get_post_data($key) {
        return isset($_POST[$key]) ? htmlspecialchars(trim($_POST[$key])) : '';
    }

    function collect_dynamic_data($base_names) {
        $data = [];
        $i = 1;
        while (true) {
            $item_data = [];
            $has_data = false;
            
            foreach ($base_names as $base_name) {
                $key = $base_name . $i;
                $value = get_post_data($key);
                $item_data[$base_name] = $value;
                if (!empty($value)) {
                    $has_data = true;
                }
            }

            if (!$has_data && $i > 1) {
                break;
            }

            if ($i === 1 && !$has_data) {
                break;
            }
            
            if ($has_data) {
                $data[] = $item_data;
            }

            $i++;
            if ($i > 50) break;
        }
        return $data;
    }

    $estados_map = [
        '1' => 'Acre', '2' => 'Alagoas', '3' => 'Amapá', '4' => 'Amazonas', '5' => 'Bahia',
        '6' => 'Ceará', '7' => 'Distrito Federal', '8' => 'Espírito Santo', '9' => 'Goiás',
        '10' => 'Maranhão', '11' => 'Mato Grosso', '12' => 'Mato Grosso do Sul',
        '13' => 'Minas Gerais', '14' => 'Pará', '15' => 'Paraíba', '16' => 'Paraná',
        '17' => 'Pernambuco', '18' => 'Piauí', '19' => 'Rio de Janeiro', '20' => 'Rio Grande do Norte',
        '21' => 'Rio Grande do Sul', '22' => 'Rondônia', '23' => 'Roraima', '24' => 'Santa Catarina',
        '25' => 'São Paulo', '26' => 'Sergipe', '27' => 'Tocantins'
    ];

    $estado_civil_map = [
        '1' => 'Solteiro(a)', '2' => 'Casado(a)', '3' => 'União Estável',
        '4' => 'Separado(a)', '5' => 'Divorciado(a)', '6' => 'Viúvo(a)'
    ];

    $filhos_map = [
        'N' => 'Não', 'S' => 'Sim'
    ];

    $status_curso_map = [
        'concluido' => 'Concluído', 'em_andamento' => 'Em andamento'
    ];

    $nome = get_post_data('name');
    $idade = get_post_data('idade');
    $email = get_post_data('email');
    $telefone = get_post_data('number');
    $nacionalidade = get_post_data('nac');
    $sexo = get_post_data('sex');
    $cidade = get_post_data('city');

    $estado_val = get_post_data('estado');
    $estado = isset($estados_map[$estado_val]) ? $estados_map[$estado_val] : 'Não Informado';

    $estado_civil_val = get_post_data('estado_civil');
    $estado_civil = isset($estado_civil_map[$estado_civil_val]) ? $estado_civil_map[$estado_civil_val] : 'Não Informado';

    $tem_filhos_val = get_post_data('filhos');
    $tem_filhos = isset($filhos_map[$tem_filhos_val]) ? $filhos_map[$tem_filhos_val] : 'Não Informado';

    $foto_final = null;
    $erro = null; 
    $foto_link_enviado = !empty($_POST['foto_link']);

    if ($foto_link_enviado) {
        $link_sanitizado = filter_var($_POST['foto_link'], FILTER_SANITIZE_URL);
        if (filter_var($link_sanitizado, FILTER_VALIDATE_URL)) {
            $foto_final = $link_sanitizado;
        }
    }

    $formacao_academica = collect_dynamic_data([
        'curso', 'instituicao', 'statusCurso', 'anoConclusao'
    ]);

    $experiencia_profissional = collect_dynamic_data([
        'empresa', 'empresaCargo', 'empresaEntrada', 'empresaSaida', 'empresaAtividades'
    ]);

    $qualificacoes_cursos = collect_dynamic_data([
        'addCurso', 'addCursoLocal', 'addCursoano'
    ]);

    $addHabilidades = get_post_data('addHabilidades');

    $html = '
    <!DOCTYPE html>
    <html>
        <head>
            <title>Currículo de ' . $nome . '</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 0; padding: 0; font-size: 12pt; }
                .container { width: 100%; margin: 0 auto; padding: 20px; }
                h1 { text-align: center; color: #333; margin-bottom: 5px; font-size: 18pt; }
                h2 { border-bottom: 2px solid #ccc; padding-bottom: 5px; margin-top: 20px; color: #555; font-size: 14pt; }
                p { margin: 2px 0; }
                .section-content { margin-left: 15px; }
                .header-info { text-align: center; margin-bottom: 15px; font-size: 10pt; }
                .experience-item, .education-item { margin-bottom: 10px; }
                .experience-item strong, .education-item strong { display: block; margin-bottom: 3px; font-size: 12pt; }
                .experience-item em { font-style: normal; color: #777; }

                .photo-wrapper {
                    text-align: center; 
                    margin-bottom: 15px; 
                }
            
                .profile-photo {
                    display: inline-block; 
                    width: 100px; 
                    height: 100px;
                    object-fit: cover; 
                    border-radius: 50%; 
                    border: 2px solid #ccc;
                }
            </style>
        </head>
        <body>
            <div class="container">';

            if (!empty($foto_final)) {
                $html .= '<div class="photo-wrapper">';
                $html .= '<img src="' . htmlspecialchars($foto_final) . '" alt="Foto de Perfil" class="profile-photo">';
                $html .= '</div>';
            }

            $html .= '
                <h1>' . strtoupper($nome) . '</h1>
                <div class="header-info">
                    Telefone: ' . $telefone . ' | E-mail: ' . $email . '
                </div>
                
                <h2>INFORMAÇÕES PESSOAIS</h2>
                <div class="section-content education-item">
                    <p>Idade: <em>' . $idade . '</em> Anos</p>
                    <p>Estado Civil: <em>' . $estado_civil . '</em></p>
                    <p>Tem Filhos: <em>' . $tem_filhos . '</em></p>
                    <p>Nacionalidade: <em>' . $nacionalidade . '</em></p>
                    <p>Cidade: <em>' . ($cidade . '/' . $estado) .  '</em></p>
                </div>
                
                <h2>FORMAÇÃO ACADÊMICA</h2>';
                
                if (!empty($formacao_academica)) {
                    foreach ($formacao_academica as $item) {
                        $statusCurso = isset($status_curso_map[$item['statusCurso']]) ? $status_curso_map[$item['statusCurso']] : 'Não Informado';
                        $html .= '
                            <div class="section-content education-item">
                                <strong>' . $item['curso'] . '</strong>
                                <em> - ' . $item['instituicao'] . '</em>
                                <p>' . $statusCurso . ' - Conclusão: ' . $item['anoConclusao'] . '</p>
                            </div>';
                    }
                } else {
                    $html .= '<div class="section-content"><p>Nenhuma formação acadêmica informada.</p></div>';
                }

                if (!empty($experiencia_profissional)) {
                    $html .= '<h2>EXPERIÊNCIA PROFISSIONAL</h2>';
                    foreach ($experiencia_profissional as $item) {
                        $html .= '
                            <div class="section-content experience-item">
                                <strong>' . $item['empresaCargo'] . '</strong>
                                <em> - ' . $item['empresa'] . ' (' . $item['empresaEntrada'] . ' - ' . $item['empresaSaida'] . ')</em>
                                <p><strong>Principais Atividades:</strong> ' . $item['empresaAtividades'] . '</p>
                            </div>';
                    }
                }

                if (!empty($qualificacoes_cursos)) {
                    $html .= '<h2>QUALIFICAÇÕES E CURSOS ADICIONAIS</h2>';
                    foreach ($qualificacoes_cursos as $item) {
                        $html .= '
                            <div class="section-content experience-item">
                                <strong>' . $item['addCurso'] . '</strong>
                                <em> - ' . $item['addCursoLocal'] . '</em>
                                <p>Conclusão: ' . $item['addCursoano'] . '</p>
                            </div>';
                    }
                }

                if (!empty($addHabilidades)) {
                    $html .= '
                            <h2>HABILIDADES E CONHECIMENTOS ADICIONAIS</h2>
                            <div class="section-content">
                                <strong>' . $addHabilidades . '</strong>
                            </div>';
                }

                $html .= '
            </div>
        </body>
    </html>';

    try {
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 15,
            'margin_bottom' => 15,
        ]);

        $mpdf->WriteHTML($html);
        $filename = 'curriculo_' . str_replace(' ', '_', strtolower($nome)) . '.pdf';
        $filepath = 'temp/' . $filename;

        if (!is_dir('temp')) {
            mkdir('temp');
        }

        $mpdf->Output($filepath, 'F');
        header('Location: final_entrega.php?file=' . urlencode($filename));
        exit;

    } catch (\Exception $e) {
        echo "<script>
            alert('Erro: " . addslashes($e->getMessage()) . "');
            window.history.back();
        </script>";
        exit;
    }
?>
