<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NovaWeb | Soluções Digitais Modernas</title>
    <!-- Importação da fonte Inter do Google Fonts para uma tipografia limpa e legível -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ==========================================================================
           VARIÁVEIS E CONFIGURAÇÕES GERAIS (DESIGN TOKENS)
           ========================================================================== */
        :root {
            --primary-color: #2563eb;       /* Azul vibrante e confiável */
            --primary-hover: #1d4ed8;       /* Azul mais escuro para hover */
            --secondary-color: #0f172a;     /* Azul ardósia escuro para textos principais */
            --text-muted: #475569;          /* Cinza azulado para textos secundários */
            --bg-light: #f8fafc;            /* Fundo suave para alternância de seções */
            --bg-white: #ffffff;            /* Branco puro */
            --border-color: #e2e8f0;        /* Cor sutil para bordas */
            --success-color: #10b981;       /* Verde para feedback positivo */
            --radius: 12px;                 /* Arredondamento padrão */
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.08), 0 2px 4px -1px rgba(0, 0, 0, 0.04);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
            --transition: all 0.3s ease;
        }

        /* Reset básico para consistência entre navegadores */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth; /* Rolagem suave ao clicar nos links do menu */
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--secondary-color);
            background-color: var(--bg-white);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Container centralizado para alinhar todo o conteúdo */
        .container {
            width: 100%;
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Estilos padrão de botões */
        .btn {
            display: inline-block;
            padding: 14px 28px;
            background-color: var(--primary-color);
            color: var(--bg-white);
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            border-radius: var(--radius);
            border: none;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .btn:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Cabeçalhos de seção */
        .section-header {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 56px auto;
        }

        .section-tag {
            display: inline-block;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--primary-color);
            margin-bottom: 8px;
        }

        .section-title {
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--secondary-color);
            margin-bottom: 16px;
            line-height: 1.2;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: var(--text-muted);
        }

        /* ==========================================================================
           CABEÇALHO E NAVEGAÇÃO
           ========================================================================== */
        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border-color);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--secondary-color);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo span {
            color: var(--primary-color);
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 32px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .nav-links a:hover {
            color: var(--primary-color);
        }

        /* Botão do menu mobile (escondido em telas grandes) */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
            color: var(--secondary-color);
        }

        /* ==========================================================================
           SEÇÃO HERO
           ========================================================================== */
        .hero {
            padding: 100px 0;
            background: linear-gradient(135deg, #f0f7ff 0%, #ffffff 100%);
            border-bottom: 1px solid var(--border-color);
        }

        .hero-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 48px;
        }

        .hero-text {
            flex: 1;
            max-width: 580px;
        }

        .hero-badge {
            display: inline-block;
            background-color: #dbeafe;
            color: var(--primary-color);
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .hero-title {
            font-size: 3.25rem;
            font-weight: 700;
            line-height: 1.15;
            margin-bottom: 24px;
            color: var(--secondary-color);
            letter-spacing: -0.02em;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: var(--text-muted);
            margin-bottom: 36px;
        }

        .hero-visual {
            flex: 1;
            display: flex;
            justify-content: center;
        }

        /* Cartão ilustrativo moderno em CSS puro */
        .hero-card {
            width: 100%;
            max-width: 440px;
            background: var(--bg-white);
            border-radius: 20px;
            padding: 32px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
        }

        .hero-card-header {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }
        .dot.red { background-color: #ef4444; }
        .dot.yellow { background-color: #f59e0b; }
        .dot.green { background-color: #10b981; }

        .skeleton-line {
            height: 14px;
            background-color: #f1f5f9;
            border-radius: 6px;
            margin-bottom: 14px;
        }

        .skeleton-line.short { width: 60%; }
        .skeleton-line.accent { background-color: #dbeafe; height: 48px; margin-top: 24px; }

        /* ==========================================================================
           SEÇÃO SOBRE NÓS
           ========================================================================== */
        .about {
            padding: 100px 0;
            background-color: var(--bg-white);
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 64px;
            align-items: center;
        }

        .about-image {
            background-color: var(--bg-light);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .stat-box {
            background: var(--bg-white);
            padding: 20px 24px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-number {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .stat-label {
            font-weight: 500;
            color: var(--text-muted);
        }

        .about-text h2 {
            font-size: 2.25rem;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .about-text p {
            color: var(--text-muted);
            margin-bottom: 20px;
            font-size: 1.05rem;
        }

        /* ==========================================================================
           SEÇÃO SERVIÇOS (3 CARDS EM GRID)
           ========================================================================== */
        .services {
            padding: 100px 0;
            background-color: var(--bg-light);
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .service-card {
            background-color: var(--bg-white);
            padding: 40px 32px;
            border-radius: var(--radius);
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .service-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-lg);
            border-color: #bfdbfe;
        }

        .service-icon {
            width: 56px;
            height: 56px;
            background-color: #eff6ff;
            color: var(--primary-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
        }

        .service-card h3 {
            font-size: 1.35rem;
            margin-bottom: 12px;
            color: var(--secondary-color);
        }

        .service-card p {
            color: var(--text-muted);
            font-size: 0.98rem;
        }

        /* ==========================================================================
           SEÇÃO DE CONTATO
           ========================================================================== */
        .contact {
            padding: 100px 0;
            background-color: var(--bg-white);
        }

        .contact-wrapper {
            max-width: 640px;
            margin: 0 auto;
            background-color: var(--bg-white);
            padding: 48px;
            border-radius: 20px;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-md);
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 8px;
            color: var(--secondary-color);
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            font-family: inherit;
            font-size: 1rem;
            color: var(--secondary-color);
            transition: var(--transition);
            background-color: var(--bg-light);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            background-color: var(--bg-white);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 130px;
        }

        .btn-full {
            width: 100%;
            text-align: center;
        }

        /* Caixa de feedback do formulário (substitui o alert) */
        .form-feedback {
            display: none;
            margin-top: 20px;
            padding: 16px;
            border-radius: var(--radius);
            background-color: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            font-weight: 500;
            text-align: center;
        }

        /* ==========================================================================
           RODAPÉ (FOOTER)
           ========================================================================== */
        footer {
            background-color: var(--secondary-color);
            color: #94a3b8;
            padding: 60px 0 30px 0;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 40px;
            border-bottom: 1px solid #1e293b;
            flex-wrap: wrap;
            gap: 24px;
        }

        .footer-logo {
            color: var(--bg-white);
            font-size: 1.5rem;
            font-weight: 700;
            text-decoration: none;
        }

        .footer-logo span {
            color: var(--primary-color);
        }

        .footer-links {
            display: flex;
            gap: 24px;
            list-style: none;
        }

        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--bg-white);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            font-size: 0.9rem;
        }

        /* ==========================================================================
           RESPONSIVIDADE (TABLETS E CELULARES)
           ========================================================================== */
        @media (max-width: 968px) {
            .hero-content {
                flex-direction: column;
                text-align: center;
            }

            .hero-text {
                max-width: 100%;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .about-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .services-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }

            .nav-links {
                position: absolute;
                top: 80px;
                left: 0;
                width: 100%;
                background-color: var(--bg-white);
                flex-direction: column;
                align-items: center;
                padding: 24px 0;
                gap: 20px;
                border-bottom: 1px solid var(--border-color);
                box-shadow: var(--shadow-md);
                display: none; /* Oculto por padrão no mobile */
            }

            .nav-links.active {
                display: flex; /* Exibido quando ativado via JS */
            }

            .contact-wrapper {
                padding: 32px 20px;
            }

            .footer-content {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <!-- ======================================================================
         CABEÇALHO E BARRA DE NAVEGAÇÃO
         ====================================================================== -->
    <header>
        <div class="container navbar">
            <a href="#inicio" class="logo">Nova<span>Web</span></a>
            
            <!-- Botão Hambúrguer para dispositivos móveis -->
            <button class="menu-toggle" id="menuToggle" aria-label="Abrir menu de navegação">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>

            <nav>
                <ul class="nav-links" id="navLinks">
                    <li><a href="#inicio">Início</a></li>
                    <li><a href="#sobre">Sobre</a></li>
                    <li><a href="#servicos">Serviços</a></li>
                    <li><a href="#contato">Contato</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- ======================================================================
         SEÇÃO HERO (DESTAQUE PRINCIPAL)
         ====================================================================== -->
    <section id="inicio" class="hero">
        <div class="container hero-content">
            <div class="hero-text">
                <span class="hero-badge">Inovação & Design Digital</span>
                <h1 class="hero-title">Transformamos suas ideias em experiências digitais incríveis.</h1>
                <p class="hero-subtitle">Criamos sites modernos, rápidos e focados em resultados para impulsionar o crescimento do seu negócio na internet.</p>
                <a href="#contato" class="btn">Começar um Projeto</a>
            </div>
            
            <div class="hero-visual">
                <!-- Ilustração abstrata feita com CSS puro -->
                <div class="hero-card">
                    <div class="hero-card-header">
                        <div class="dot red"></div>
                        <div class="dot yellow"></div>
                        <div class="dot green"></div>
                    </div>
                    <div class="skeleton-line"></div>
                    <div class="skeleton-line short"></div>
                    <div class="skeleton-line"></div>
                    <div class="skeleton-line accent"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================================================================
         SEÇÃO SOBRE NÓS
         ====================================================================== -->
    <section id="sobre" class="about">
        <div class="container about-grid">
            <div class="about-image">
                <div class="stat-box">
                    <span class="stat-label">Projetos Entregues</span>
                    <span class="stat-number">+150</span>
                </div>
                <div class="stat-box">
                    <span class="stat-label">Clientes Satisfeitos</span>
                    <span class="stat-number">99%</span>
                </div>
                <div class="stat-box">
                    <span class="stat-label">Anos de Experiência</span>
                    <span class="stat-number">8+</span>
                </div>
            </div>

            <div class="about-text">
                <span class="section-tag">Sobre Nós</span>
                <h2>Compromisso com a excelência e simplicidade.</h2>
                <p>Somos uma equipe apaixonada por tecnologia e design. Acreditamos que um bom site não precisa ser complicado; ele deve ser claro, rápido e agradável de navegar em qualquer dispositivo.</p>
                <p>Trabalhamos lado a lado com nossos clientes para entender suas reais necessidades e entregar soluções sob medida que geram valor real desde o primeiro dia.</p>
            </div>
        </div>
    </section>

    <!-- ======================================================================
         SEÇÃO SERVIÇOS (3 CARDS EM GRID)
         ====================================================================== -->
    <section id="servicos" class="services">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Nossos Serviços</span>
                <h2 class="section-title">Soluções pensadas para o seu sucesso</h2>
                <p class="section-subtitle">Oferecemos tudo o que você precisa para construir uma presença digital sólida e profissional.</p>
            </div>

            <div class="services-grid">
                <!-- Card 1 -->
                <div class="service-card">
                    <div class="service-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <line x1="8" y1="21" x2="16" y2="21"></line>
                            <line x1="12" y1="17" x2="12" y2="21"></line>
                        </svg>
                    </div>
                    <h3>Web Design Responsivo</h3>
                    <p>Layouts modernos e adaptáveis que funcionam perfeitamente em computadores, tablets e smartphones, garantindo a melhor experiência ao usuário.</p>
                </div>

                <!-- Card 2 -->
                <div class="service-card">
                    <div class="service-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="16 18 22 12 16 6"></polyline>
                            <polyline points="8 6 2 12 8 18"></polyline>
                        </svg>
                    </div>
                    <h3>Desenvolvimento Limpo</h3>
                    <p>Código otimizado seguindo as melhores práticas da web para garantir carregamento ultrarrápido, segurança e fácil manutenção.</p>
                </div>

                <!-- Card 3 -->
                <div class="service-card">
                    <div class="service-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                        </svg>
                    </div>
                    <h3>Otimização SEO</h3>
                    <p>Estruturação semântica preparada para os motores de busca, ajudando sua empresa a ser encontrada com mais facilidade no Google.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ======================================================================
         SEÇÃO CONTATO (FORMULÁRIO SIMPLES)
         ====================================================================== -->
    <section id="contato" class="contact">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Contato</span>
                <h2 class="section-title">Vamos conversar sobre o seu projeto?</h2>
                <p class="section-subtitle">Preencha o formulário abaixo e nossa equipe entrará em contato o mais breve possível.</p>
            </div>

            <div class="contact-wrapper">
                <form id="contactForm">
                    <div class="form-group">
                        <label for="nome">Nome Completo</label>
                        <input type="text" id="nome" class="form-control" placeholder="Digite seu nome" required>
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" class="form-control" placeholder="seuemail@exemplo.com" required>
                    </div>

                    <div class="form-group">
                        <label for="mensagem">Mensagem</label>
                        <textarea id="mensagem" class="form-control" placeholder="Conte-nos um pouco sobre o que você precisa..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-full">Enviar Mensagem</button>

                    <!-- Mensagem amigável de confirmação -->
                    <div id="formFeedback" class="form-feedback">
                        Obrigado pelo contato! Sua mensagem foi enviada com sucesso.
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- ======================================================================
         RODAPÉ
         ====================================================================== -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <a href="#inicio" class="footer-logo">Nova<span>Web</span></a>
                
                <ul class="footer-links">
                    <li><a href="#inicio">Início</a></li>
                    <li><a href="#sobre">Sobre</a></li>
                    <li><a href="#servicos">Serviços</a></li>
                    <li><a href="#contato">Contato</a></li>
                </ul>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2026 NovaWeb Soluções Digitais. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- ======================================================================
         JAVASCRIPT PARA INTERATIVIDADE (MENU MOBILE E FORMULÁRIO)
         ====================================================================== -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Controle do menu responsivo em dispositivos móveis
            const menuToggle = document.getElementById('menuToggle');
            const navLinks = document.getElementById('navLinks');
            const links = navLinks.querySelectorAll('a');

            menuToggle.addEventListener('click', () => {
                navLinks.classList.toggle('active');
            });

            // Fecha o menu automaticamente ao clicar em um link no celular
            links.forEach(link => {
                link.addEventListener('click', () => {
                    navLinks.classList.remove('active');
                });
            });

            // Simulação de envio do formulário com feedback visual
            const contactForm = document.getElementById('contactForm');
            const formFeedback = document.getElementById('formFeedback');

            contactForm.addEventListener('submit', (event) => {
                event.preventDefault(); // Evita o recarregamento da página
                
                // Exibe a caixa de sucesso e limpa os campos
                formFeedback.style.display = 'block';
                contactForm.reset();

                // Oculta a mensagem após 5 segundos
                setTimeout(() => {
                    formFeedback.style.display = 'none';
                }, 5000);
            });
        });
    </script>
</body>
</html>
