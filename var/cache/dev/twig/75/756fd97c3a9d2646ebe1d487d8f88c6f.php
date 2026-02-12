<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* base.html.twig */
class __TwigTemplate_934d3adf7559bb521f4bd75b4e806ed0 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'layout' => [$this, 'block_layout'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"en\" data-theme=\"light\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
    <title>";
        // line 6
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>

    ";
        // line 9
        yield "    <link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">
    <link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>
    <link href=\"https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@300;400;500;600;700&display=swap\" rel=\"stylesheet\">

    <style>
        :root {
            /* Light mode colors (HSL) */
            --color-bg: hsl(0 0% 100%);
            --color-fg: hsl(0 0% 0%);
            --color-primary: hsl(0 0% 0%);
            --color-secondary: hsl(0 0% 96%);
            --color-muted-bg: hsl(0 0% 96%);
            --color-muted-fg: hsl(0 0% 45%);
            --color-accent: hsl(0 0% 90%);
            --color-success: hsl(158 64% 52%);
            --color-warning: hsl(38 92% 50%);
            --color-destructive: hsl(0 84% 60%);
            --color-border: hsl(0 0% 0%);

            /* Dark mode colors */
            --color-bg-dark: hsl(0 0% 0%);
            --color-fg-dark: hsl(0 0% 100%);
            --color-muted-fg-dark: hsl(0 0% 65%);
            --color-border-dark: hsl(0 0% 100%);

            /* Gradients */
            --gradient-primary: linear-gradient(135deg, hsl(245 58% 51%), hsl(280 60% 55%));
            --gradient-accent: linear-gradient(135deg, hsl(12 85% 62%), hsl(330 80% 60%));
            --gradient-success: linear-gradient(135deg, hsl(158 64% 52%), hsl(180 60% 50%));
            --gradient-hero: linear-gradient(135deg, indigo, purple, coral);

            /* Shadows (neo‑brutalist, hard offsets) */
            --shadow-sm: 3px 3px 0px 0px #000;
            --shadow-md: 8px 8px 0px 0px #000;
            --shadow-lg: 12px 12px 0px 0px #000;

            /* Spacing scale (0.25rem base) */
            --space-1: 0.25rem;
            --space-2: 0.5rem;
            --space-3: 0.75rem;
            --space-4: 1rem;
            --space-5: 1.25rem;
            --space-6: 1.5rem;
            --space-8: 2rem;
            --space-10: 2.5rem;
            --space-12: 3rem;

            /* Typography */
            --font-body: \"Plus Jakarta Sans\", system-ui, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif;
            --font-display: \"Space Grotesk\", system-ui, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif;

            /* Border radius (neo‑brutalist: 0) */
            --radius-none: 0rem;
        }

        html[data-theme=\"light\"] {
            color-scheme: light;
            --app-bg: var(--color-bg);
            --app-fg: var(--color-fg);
            --app-border: var(--color-border);
            --app-shadow-color: #000;
        }

        html[data-theme=\"dark\"] {
            color-scheme: dark;
            --app-bg: var(--color-bg-dark);
            --app-fg: var(--color-fg-dark);
            --app-border: var(--color-border-dark);
            --app-shadow-color: #fff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background-color: var(--app-bg);
            color: var(--app-fg);
            font-family: var(--font-body);
            font-size: 16px;
            line-height: 1.6;
        }

        a {
            color: var(--color-primary);
            text-decoration: none;
            border-bottom: 2px solid var(--color-primary);
        }

        a:hover {
            background-color: var(--color-accent);
        }

        .page {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .page-header {
            border-bottom: 2px solid var(--app-border);
            background-color: var(--color-secondary);
            box-shadow: var(--shadow-sm);
            padding: var(--space-4) var(--space-6);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: var(--space-4);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: var(--space-3);
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-none);
            background-image: var(--gradient-primary);
            border: 2px solid var(--app-border);
            box-shadow: var(--shadow-md);
        }

        .brand-text {
            font-family: var(--font-display);
            font-weight: 700;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .brand-subtitle {
            display: block;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: none;
        }

        .page-main {
            flex: 1;
            padding: var(--space-6);
        }

        .layout-grid {
            max-width: 1120px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr);
            gap: var(--space-6);
        }

        .layout-full {
            max-width: 1120px;
            margin: 0 auto;
        }

        .hero-card {
            border-radius: var(--radius-none);
            border: 2px solid var(--app-border);
            background-image: var(--gradient-hero);
            color: #fff;
            padding: var(--space-6);
            box-shadow: var(--shadow-lg);
        }

        .hero-title {
            font-family: var(--font-display);
            font-size: 2rem;
            line-height: 1.1;
            margin: 0 0 var(--space-3);
        }

        .hero-subtitle {
            font-size: 0.95rem;
            max-width: 36rem;
            margin: 0 0 var(--space-4);
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: var(--space-3);
            font-size: 0.8rem;
        }

        .pill {
            padding: var(--space-2) var(--space-3);
            border-radius: var(--radius-none);
            border: 2px solid #000;
            background-color: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(4px);
        }

        .card {
            border-radius: var(--radius-none);
            border: 2px solid var(--app-border);
            background-color: var(--color-secondary);
            padding: var(--space-4);
            box-shadow: var(--shadow-md);
        }

        .card-muted {
            background-color: var(--color-muted-bg);
            color: var(--color-muted-fg);
        }

        .card-title {
            font-family: var(--font-display);
            font-size: 1rem;
            margin: 0 0 var(--space-3);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: var(--space-2);
            font-size: 0.75rem;
            padding: var(--space-1) var(--space-3);
            border-radius: var(--radius-none);
            border: 2px solid var(--app-border);
            background-color: var(--color-accent);
            box-shadow: var(--shadow-sm);
        }

        .badge-success {
            background-image: var(--gradient-success);
            color: #002218;
        }

        .badge-warning {
            background-color: var(--color-warning);
            color: #3a2200;
        }

        .badge-destructive {
            background-color: var(--color-destructive);
            color: #3a0000;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-2);
            padding: var(--space-3) var(--space-4);
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            border-radius: var(--radius-none);
            border: 2px solid var(--app-border);
            background-color: var(--color-primary);
            color: var(--color-bg);
            box-shadow: var(--shadow-md);
            cursor: pointer;
        }

        .btn:hover {
            background-color: var(--color-bg);
            color: var(--color-primary);
        }

        .btn-ghost {
            background-color: var(--color-secondary);
            color: var(--color-fg);
        }

        .btn-ghost:hover {
            background-color: var(--color-accent);
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            padding: 0;
            border-radius: 999px;
            border-radius: var(--radius-none);
        }

        .page-footer {
            border-top: 2px solid var(--app-border);
            padding: var(--space-3) var(--space-6);
            font-size: 0.8rem;
            background-color: var(--color-secondary);
            display: flex;
            justify-content: space-between;
            gap: var(--space-3);
        }

        .muted {
            color: var(--color-muted-fg);
        }

        .theme-toggle {
            display: inline-flex;
            align-items: center;
            gap: var(--space-2);
            font-size: 0.75rem;
        }

        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .layout-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .page-main {
                padding: var(--space-4);
            }

            .page-footer {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <link rel=\"stylesheet\" href=\"";
        // line 333
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/dashboard.css"), "html", null, true);
        yield "\">
    ";
        // line 334
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 335
        yield "</head>
<body>
    <div class=\"page min-h-screen bg-background\">
        <!-- New Sticky Header -->
        <header class=\"sticky top-0 z-50 h-16 w-full border-b backdrop-blur-xl animate-slide-down\" style=\"border-bottom: 1px solid rgba(0,0,0,0.1);\">
            <div class=\"layout-full h-full flex items-center justify-between px-6\">
                <!-- Left: Logo -->
                <a href=\"/\" class=\"flex items-center gap-2\" style=\"border:none;\">
                    <div style=\"width:32px; height:32px; background: var(--gradient-primary); border-radius: 8px;\"></div>
                    <div class=\"flex flex-col\">
                        <span class=\"font-bold text-lg leading-none\">StudyCompanion<span class=\"text-gradient\">+</span></span>
                        <span class=\"text-xs text-muted leading-none\">AI-Powered Learning</span>
                    </div>
                </a>

                <!-- Center: Nav (Desktop) -->
                <nav class=\"hidden md:flex items-center gap-1\">
                    <a href=\"#\" class=\"nav-link\">Dashboard</a>
                    <a href=\"";
        // line 353
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_index");
        yield "\" class=\"nav-link active\">Lessons</a>
                    <a href=\"#\" class=\"nav-link\">Flashcards</a>
                    <a href=\"#\" class=\"nav-link\">Analytics</a>
                </nav>

                <!-- Right: Actions -->
                <div class=\"flex items-center gap-4\">
                    ";
        // line 360
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 360, $this->source); })()), "user", [], "any", false, false, false, 360)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 361
            yield "                        <a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
            yield "\" class=\"text-xs font-bold uppercase tracking-wider text-red-600 hover:text-red-800 transition-colors\" style=\"border:none;\">
                            Logout
                        </a>
                    ";
        }
        // line 365
        yield "                    
                    <button class=\"btn-icon btn-ghost\" aria-label=\"Notifications\">
                        🔔
                        <span class=\"absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full border border-white\"></span>
                    </button>
                    
                    <button class=\"hidden md:flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold bg-black text-white\" style=\"border:none;\">
                        ✨ Pro
                    </button>

                    <div class=\"w-8 h-8 rounded-full bg-gradient-to-r from-pink-500 to-orange-500\" style=\"background: var(--gradient-accent);\"></div>
                </div>
            </div>
        </header>

        <main class=\"page-main w-full\">
            ";
        // line 381
        yield from $this->unwrap()->yieldBlock('layout', $context, $blocks);
        // line 386
        yield "        </main>

        <footer class=\"page-footer\">
            <span class=\"muted\">StudyCompanion+ · Group project template</span>
            <span class=\"muted\">Neo‑brutalist · HSL‑driven design system</span>
        </footer>
    </div>

    <script>
        (function () {
            const root = document.documentElement;
            const toggle = document.getElementById('theme-toggle');
            if (!toggle) return;

            const stored = localStorage.getItem('sc-theme');
            if (stored === 'dark' || stored === 'light') {
                root.setAttribute('data-theme', stored);
            }

            function updateIcon(theme) {
                toggle.textContent = theme === 'dark' ? '☾' : '☼';
            }

            updateIcon(root.getAttribute('data-theme') || 'light');

            toggle.addEventListener('click', function () {
                const current = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
                const next = current === 'dark' ? 'light' : 'dark';
                root.setAttribute('data-theme', next);
                localStorage.setItem('sc-theme', next);
                updateIcon(next);
            });
        })();
    </script>

    ";
        // line 421
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 422
        yield "</body>
</html>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "StudyCompanion+";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 334
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 381
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_layout(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "layout"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "layout"));

        // line 382
        yield "                <div class=\"layout-full\">
                    ";
        // line 383
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 384
        yield "                </div>
            ";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 383
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 421
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "base.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  606 => 421,  584 => 383,  572 => 384,  570 => 383,  567 => 382,  554 => 381,  532 => 334,  509 => 6,  496 => 422,  494 => 421,  457 => 386,  455 => 381,  437 => 365,  429 => 361,  427 => 360,  417 => 353,  397 => 335,  395 => 334,  391 => 333,  65 => 9,  60 => 6,  53 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"en\" data-theme=\"light\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
    <title>{% block title %}StudyCompanion+{% endblock %}</title>

    {# Typography: Plus Jakarta Sans + Space Grotesk #}
    <link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">
    <link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>
    <link href=\"https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@300;400;500;600;700&display=swap\" rel=\"stylesheet\">

    <style>
        :root {
            /* Light mode colors (HSL) */
            --color-bg: hsl(0 0% 100%);
            --color-fg: hsl(0 0% 0%);
            --color-primary: hsl(0 0% 0%);
            --color-secondary: hsl(0 0% 96%);
            --color-muted-bg: hsl(0 0% 96%);
            --color-muted-fg: hsl(0 0% 45%);
            --color-accent: hsl(0 0% 90%);
            --color-success: hsl(158 64% 52%);
            --color-warning: hsl(38 92% 50%);
            --color-destructive: hsl(0 84% 60%);
            --color-border: hsl(0 0% 0%);

            /* Dark mode colors */
            --color-bg-dark: hsl(0 0% 0%);
            --color-fg-dark: hsl(0 0% 100%);
            --color-muted-fg-dark: hsl(0 0% 65%);
            --color-border-dark: hsl(0 0% 100%);

            /* Gradients */
            --gradient-primary: linear-gradient(135deg, hsl(245 58% 51%), hsl(280 60% 55%));
            --gradient-accent: linear-gradient(135deg, hsl(12 85% 62%), hsl(330 80% 60%));
            --gradient-success: linear-gradient(135deg, hsl(158 64% 52%), hsl(180 60% 50%));
            --gradient-hero: linear-gradient(135deg, indigo, purple, coral);

            /* Shadows (neo‑brutalist, hard offsets) */
            --shadow-sm: 3px 3px 0px 0px #000;
            --shadow-md: 8px 8px 0px 0px #000;
            --shadow-lg: 12px 12px 0px 0px #000;

            /* Spacing scale (0.25rem base) */
            --space-1: 0.25rem;
            --space-2: 0.5rem;
            --space-3: 0.75rem;
            --space-4: 1rem;
            --space-5: 1.25rem;
            --space-6: 1.5rem;
            --space-8: 2rem;
            --space-10: 2.5rem;
            --space-12: 3rem;

            /* Typography */
            --font-body: \"Plus Jakarta Sans\", system-ui, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif;
            --font-display: \"Space Grotesk\", system-ui, -apple-system, BlinkMacSystemFont, \"Segoe UI\", sans-serif;

            /* Border radius (neo‑brutalist: 0) */
            --radius-none: 0rem;
        }

        html[data-theme=\"light\"] {
            color-scheme: light;
            --app-bg: var(--color-bg);
            --app-fg: var(--color-fg);
            --app-border: var(--color-border);
            --app-shadow-color: #000;
        }

        html[data-theme=\"dark\"] {
            color-scheme: dark;
            --app-bg: var(--color-bg-dark);
            --app-fg: var(--color-fg-dark);
            --app-border: var(--color-border-dark);
            --app-shadow-color: #fff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background-color: var(--app-bg);
            color: var(--app-fg);
            font-family: var(--font-body);
            font-size: 16px;
            line-height: 1.6;
        }

        a {
            color: var(--color-primary);
            text-decoration: none;
            border-bottom: 2px solid var(--color-primary);
        }

        a:hover {
            background-color: var(--color-accent);
        }

        .page {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .page-header {
            border-bottom: 2px solid var(--app-border);
            background-color: var(--color-secondary);
            box-shadow: var(--shadow-sm);
            padding: var(--space-4) var(--space-6);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: var(--space-4);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: var(--space-3);
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-none);
            background-image: var(--gradient-primary);
            border: 2px solid var(--app-border);
            box-shadow: var(--shadow-md);
        }

        .brand-text {
            font-family: var(--font-display);
            font-weight: 700;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .brand-subtitle {
            display: block;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: none;
        }

        .page-main {
            flex: 1;
            padding: var(--space-6);
        }

        .layout-grid {
            max-width: 1120px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr);
            gap: var(--space-6);
        }

        .layout-full {
            max-width: 1120px;
            margin: 0 auto;
        }

        .hero-card {
            border-radius: var(--radius-none);
            border: 2px solid var(--app-border);
            background-image: var(--gradient-hero);
            color: #fff;
            padding: var(--space-6);
            box-shadow: var(--shadow-lg);
        }

        .hero-title {
            font-family: var(--font-display);
            font-size: 2rem;
            line-height: 1.1;
            margin: 0 0 var(--space-3);
        }

        .hero-subtitle {
            font-size: 0.95rem;
            max-width: 36rem;
            margin: 0 0 var(--space-4);
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: var(--space-3);
            font-size: 0.8rem;
        }

        .pill {
            padding: var(--space-2) var(--space-3);
            border-radius: var(--radius-none);
            border: 2px solid #000;
            background-color: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(4px);
        }

        .card {
            border-radius: var(--radius-none);
            border: 2px solid var(--app-border);
            background-color: var(--color-secondary);
            padding: var(--space-4);
            box-shadow: var(--shadow-md);
        }

        .card-muted {
            background-color: var(--color-muted-bg);
            color: var(--color-muted-fg);
        }

        .card-title {
            font-family: var(--font-display);
            font-size: 1rem;
            margin: 0 0 var(--space-3);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: var(--space-2);
            font-size: 0.75rem;
            padding: var(--space-1) var(--space-3);
            border-radius: var(--radius-none);
            border: 2px solid var(--app-border);
            background-color: var(--color-accent);
            box-shadow: var(--shadow-sm);
        }

        .badge-success {
            background-image: var(--gradient-success);
            color: #002218;
        }

        .badge-warning {
            background-color: var(--color-warning);
            color: #3a2200;
        }

        .badge-destructive {
            background-color: var(--color-destructive);
            color: #3a0000;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-2);
            padding: var(--space-3) var(--space-4);
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            border-radius: var(--radius-none);
            border: 2px solid var(--app-border);
            background-color: var(--color-primary);
            color: var(--color-bg);
            box-shadow: var(--shadow-md);
            cursor: pointer;
        }

        .btn:hover {
            background-color: var(--color-bg);
            color: var(--color-primary);
        }

        .btn-ghost {
            background-color: var(--color-secondary);
            color: var(--color-fg);
        }

        .btn-ghost:hover {
            background-color: var(--color-accent);
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            padding: 0;
            border-radius: 999px;
            border-radius: var(--radius-none);
        }

        .page-footer {
            border-top: 2px solid var(--app-border);
            padding: var(--space-3) var(--space-6);
            font-size: 0.8rem;
            background-color: var(--color-secondary);
            display: flex;
            justify-content: space-between;
            gap: var(--space-3);
        }

        .muted {
            color: var(--color-muted-fg);
        }

        .theme-toggle {
            display: inline-flex;
            align-items: center;
            gap: var(--space-2);
            font-size: 0.75rem;
        }

        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .layout-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .page-main {
                padding: var(--space-4);
            }

            .page-footer {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <link rel=\"stylesheet\" href=\"{{ asset('css/dashboard.css') }}\">
    {% block stylesheets %}{% endblock %}
</head>
<body>
    <div class=\"page min-h-screen bg-background\">
        <!-- New Sticky Header -->
        <header class=\"sticky top-0 z-50 h-16 w-full border-b backdrop-blur-xl animate-slide-down\" style=\"border-bottom: 1px solid rgba(0,0,0,0.1);\">
            <div class=\"layout-full h-full flex items-center justify-between px-6\">
                <!-- Left: Logo -->
                <a href=\"/\" class=\"flex items-center gap-2\" style=\"border:none;\">
                    <div style=\"width:32px; height:32px; background: var(--gradient-primary); border-radius: 8px;\"></div>
                    <div class=\"flex flex-col\">
                        <span class=\"font-bold text-lg leading-none\">StudyCompanion<span class=\"text-gradient\">+</span></span>
                        <span class=\"text-xs text-muted leading-none\">AI-Powered Learning</span>
                    </div>
                </a>

                <!-- Center: Nav (Desktop) -->
                <nav class=\"hidden md:flex items-center gap-1\">
                    <a href=\"#\" class=\"nav-link\">Dashboard</a>
                    <a href=\"{{ path('lesson_index') }}\" class=\"nav-link active\">Lessons</a>
                    <a href=\"#\" class=\"nav-link\">Flashcards</a>
                    <a href=\"#\" class=\"nav-link\">Analytics</a>
                </nav>

                <!-- Right: Actions -->
                <div class=\"flex items-center gap-4\">
                    {% if app.user %}
                        <a href=\"{{ path('app_logout') }}\" class=\"text-xs font-bold uppercase tracking-wider text-red-600 hover:text-red-800 transition-colors\" style=\"border:none;\">
                            Logout
                        </a>
                    {% endif %}
                    
                    <button class=\"btn-icon btn-ghost\" aria-label=\"Notifications\">
                        🔔
                        <span class=\"absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full border border-white\"></span>
                    </button>
                    
                    <button class=\"hidden md:flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold bg-black text-white\" style=\"border:none;\">
                        ✨ Pro
                    </button>

                    <div class=\"w-8 h-8 rounded-full bg-gradient-to-r from-pink-500 to-orange-500\" style=\"background: var(--gradient-accent);\"></div>
                </div>
            </div>
        </header>

        <main class=\"page-main w-full\">
            {% block layout %}
                <div class=\"layout-full\">
                    {% block body %}{% endblock %}
                </div>
            {% endblock %}
        </main>

        <footer class=\"page-footer\">
            <span class=\"muted\">StudyCompanion+ · Group project template</span>
            <span class=\"muted\">Neo‑brutalist · HSL‑driven design system</span>
        </footer>
    </div>

    <script>
        (function () {
            const root = document.documentElement;
            const toggle = document.getElementById('theme-toggle');
            if (!toggle) return;

            const stored = localStorage.getItem('sc-theme');
            if (stored === 'dark' || stored === 'light') {
                root.setAttribute('data-theme', stored);
            }

            function updateIcon(theme) {
                toggle.textContent = theme === 'dark' ? '☾' : '☼';
            }

            updateIcon(root.getAttribute('data-theme') || 'light');

            toggle.addEventListener('click', function () {
                const current = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
                const next = current === 'dark' ? 'light' : 'dark';
                root.setAttribute('data-theme', next);
                localStorage.setItem('sc-theme', next);
                updateIcon(next);
            });
        })();
    </script>

    {% block javascripts %}{% endblock %}
</body>
</html>
", "base.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\base.html.twig");
    }
}
