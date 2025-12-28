<?php
// Lê o arquivo JSON com os links
$linksFile = __DIR__ . '/links.json';
$links = [];

if (file_exists($linksFile)) {
    $json = file_get_contents($linksFile);
    $decoded = json_decode($json, true);
    if (is_array($decoded)) {
        $links = $decoded;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neverland</title>
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');

        :root {
            --bg-color: #0f172a;
            --card-bg: rgba(30, 41, 59, 0.7);
            --card-border: rgba(148, 163, 184, 0.1);
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --accent-color: #3b82f6;
            --accent-hover: #2563eb;
            --header-bg: rgba(15, 23, 42, 0.8);
        }

        body {
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--bg-color);
            background-image: 
                radial-gradient(at 0% 0%, rgba(56, 189, 248, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(124, 58, 237, 0.15) 0px, transparent 50%);
            color: var(--text-primary);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            line-height: 1.6;
        }

        header {
            background: var(--header-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--card-border);
            padding: 20px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .titulo {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(to right, #60a5fa, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.025em;
        }

        .relogio {
            font-family: 'Inter', monospace;
            font-variant-numeric: tabular-nums;
            font-size: 1.125rem;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-primary);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        main {
            flex: 1;
            padding: 48px 24px;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            box-sizing: border-box;
        }

        .hero {
            text-align: center;
            margin-bottom: 64px;
            animation: fadeIn 0.8s ease-out;
        }

        h1 {
            margin: 0 0 16px 0;
            font-size: 3rem;
            font-weight: 800;
            letter-spacing: -0.05em;
            line-height: 1.1;
        }

        p.descricao {
            margin: 0 auto;
            max-width: 600px;
            font-size: 1.125rem;
            color: var(--text-secondary);
        }

        .lista-links {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
            animation: slideUp 0.8s ease-out 0.2s backwards;
        }

        .card-link {
            background: var(--card-bg);
            border-radius: 16px;
            border: 1px solid var(--card-border);
            backdrop-filter: blur(12px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .card-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.03), transparent);
            transform: translateX(-100%);
            transition: 0.5s;
        }

        .card-link:hover::before {
            transform: translateX(100%);
        }

        .card-link:hover {
            transform: translateY(-4px);
            border-color: rgba(96, 165, 250, 0.3);
            box-shadow: 0 20px 40px -5px rgba(0, 0, 0, 0.3);
            background: rgba(30, 41, 59, 0.9);
        }

        .card-link a {
            color: var(--text-primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px;
            height: 100%;
            box-sizing: border-box;
        }

        .card-content {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .card-link span.nome {
            font-size: 1.125rem;
            font-weight: 600;
            color: #fff;
        }

        .card-link span.url {
            font-size: 0.875rem;
            color: var(--text-secondary);
            transition: color 0.2s;
        }

        .card-link:hover span.url {
            color: var(--accent-color);
        }

        .icon-wrapper {
            background: rgba(59, 130, 246, 0.1);
            padding: 10px;
            border-radius: 10px;
            color: var(--accent-color);
            transition: all 0.3s ease;
        }

        .card-link:hover .icon-wrapper {
            background: var(--accent-color);
            color: white;
            transform: scale(1.1) rotate(5deg);
        }

        .sem-links {
            text-align: center;
            color: var(--text-secondary);
            font-size: 1.1rem;
            padding: 48px;
            background: rgba(255,255,255,0.02);
            border-radius: 16px;
            border: 1px dashed var(--card-border);
        }

        footer {
            text-align: center;
            padding: 32px;
            font-size: 0.875rem;
            color: var(--text-secondary);
            border-top: 1px solid var(--card-border);
            margin-top: auto;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 640px) {
            h1 { font-size: 2rem; }
            header { 
                padding: 16px; 
                flex-direction: column;
                gap: 12px;
                align-items: stretch;
            }
            main { padding: 32px 16px; }
            .titulo { 
                font-size: 1.25rem; 
                text-align: center;
            }
            .relogio {
                text-align: center;
                font-size: 0.9rem;
                padding: 6px 12px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="titulo">Neverland</div>
        <div class="relogio" id="relogio">--:--:--</div>
    </header>

    <main>
        <div class="hero">
            <h1>Bem-vindo ao Neverland</h1>
            <p class="descricao">
                Este é o painel inicial do servidor Neverland da sua casa.
                Aqui você encontra atalhos rápidos para controlar lâmpadas, dispositivos
                e acessar serviços importantes da sua residência.
            </p>
        </div>

        <?php if (empty($links)): ?>
            <p class="sem-links">Nenhum link configurado ainda. Adicione itens em <code>links.json</code>.</p>
        <?php else: ?>
            <section class="lista-links" aria-label="Links úteis para controle da casa">
                <?php foreach ($links as $link): 
                    $nome = isset($link['nome']) ? $link['nome'] : ($link['title'] ?? 'Sem título');
                    $url = isset($link['url']) ? $link['url'] : ($link['href'] ?? '#');
                ?>
                    <article class="card-link">
                        <a href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                            <div class="card-content">
                                <span class="nome"><?php echo htmlspecialchars($nome, ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="url"><?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="icon-wrapper">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 13v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                                    <polyline points="15 3 21 3 21 9" />
                                    <line x1="10" y1="14" x2="21" y2="3" />
                                </svg>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>

    <footer>
        Feito em <?php echo date('Y'); ?> por <?php $desenvolvedor = "Iago Filgueiras Chiapetta "; echo htmlspecialchars($desenvolvedor, ENT_QUOTES, 'UTF-8'); ?>. Todos os direitos reservados. 
    </footer>

    <script>
        function atualizarRelogio() {
            const agora = new Date();
            
            // Opções para a data
            const opcoesData = { 
                weekday: 'short', 
                day: 'numeric', 
                month: 'short' 
            };
            
            // Opções para a hora
            const opcoesHora = {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };

            const dataFormatada = agora.toLocaleDateString('pt-BR', opcoesData);
            const horaFormatada = agora.toLocaleTimeString('pt-BR', opcoesHora);
            
            // Remove pontos abreviados se desejar, ex: "seg." -> "seg"
            // dataFormatada = dataFormatada.replace(/\./g, '');

            const elemento = document.getElementById('relogio');
            if (elemento) {
                // Exibe: "seg., 27 de nov. - 14:30:00"
                elemento.textContent = `${dataFormatada} - ${horaFormatada}`;
            }
        }

        atualizarRelogio();
        setInterval(atualizarRelogio, 1000);
    </script>
</body>
</html>