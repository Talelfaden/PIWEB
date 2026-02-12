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

/* lesson/index.html.twig */
class __TwigTemplate_23c4e6138a149f6a1de343791832c059 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "lesson/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "lesson/index.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        yield "Lessons";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "    <!-- Hero Section -->
    <div class=\"hero-card mb-6 animate-fade-up\">
        <div class=\"grid md:grid-cols-2 gap-6 items-center\">
            <!-- Left: Greeting & CTA -->
            <div>
                <h1 class=\"hero-title\">Welcome back, ";
        // line 11
        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 11, $this->source); })()), "user", [], "any", false, false, false, 11)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 11, $this->source); })()), "user", [], "any", false, false, false, 11), "name", [], "any", false, false, false, 11), "html", null, true)) : ("there"));
        yield "! 👋</h1>
                <p class=\"hero-subtitle text-white/90\">Ready to master something new today? You're on a 5-day streak!</p>
                
                <div class=\"flex flex-wrap gap-4\">
                    <a href=\"";
        // line 15
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home_redirect");
        yield "\" class=\"btn-outline bg-white/10 text-white border-white/20 hover:bg-white/20\">
                        <span>🏠</span> Back to Dashboard
                    </a>
                    <a href=\"";
        // line 18
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_new");
        yield "\" class=\"btn-primary\">
                        <span>🚀</span> Upload New Lesson
                    </a>
                </div>
            </div>

            <!-- Right: Stats Cards (Real Data) -->
            <div class=\"grid grid-cols-3 gap-4\">
                <div class=\"p-4 rounded-xl bg-white-10 backdrop-blur-sm border border-white/20 text-center animate-fade-up stagger-1\">
                    <div class=\"text-2xl mb-1\">🏆</div>
                    <div class=\"font-bold text-xl\">";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 28, $this->source); })()), "mastered", [], "any", false, false, false, 28), "html", null, true);
        yield "</div>
                    <div class=\"text-xs text-white/80\">Lessons Mastered</div>
                </div>
                <div class=\"p-4 rounded-xl bg-white-10 backdrop-blur-sm border border-white/20 text-center animate-fade-up stagger-2\">
                    <div class=\"text-2xl mb-1\">⚡</div>
                    <div class=\"font-bold text-xl\">";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 33, $this->source); })()), "avgScore", [], "any", false, false, false, 33), "html", null, true);
        yield "%</div>
                    <div class=\"text-xs text-white/80\">Average Score</div>
                </div>
                <div class=\"p-4 rounded-xl bg-white-10 backdrop-blur-sm border border-white/20 text-center animate-fade-up stagger-3\">
                    <div class=\"text-2xl mb-1\">📈</div>
                    <div class=\"font-bold text-xl\">5.2h</div>
                    <div class=\"text-xs text-white/80\">Study Time</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Layout -->
    <div class=\"grid lg:grid-cols-3 gap-6\">
        <!-- Left Column: Lessons Grid (2/3) -->
        <div class=\"lg:col-span-2\">
            <!-- Search & Filter Bar -->
            <div class=\"card mb-6 bg-white border-2 border-black shadow-brutal p-4 animate-fade-up\">
                <form action=\"";
        // line 51
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_index");
        yield "\" method=\"get\" class=\"grid md:grid-cols-4 gap-4 items-end\">
                    <div class=\"md:col-span-2\">
                        <label class=\"block text-xs font-bold uppercase mb-1\">Search Lessons</label>
                        <input type=\"text\" name=\"q\" value=\"";
        // line 54
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 54, $this->source); })()), "request", [], "any", false, false, false, 54), "query", [], "any", false, false, false, 54), "get", ["q"], "method", false, false, false, 54), "html", null, true);
        yield "\" placeholder=\"Title or subject...\" 
                               class=\"w-full px-3 py-2 border-2 border-black focus:ring-2 focus:ring-indigo-500 outline-none\">
                    </div>
                    <div>
                        <label class=\"block text-xs font-bold uppercase mb-1\">Sort By</label>
                        <select name=\"sortBy\" class=\"w-full px-3 py-2 border-2 border-black outline-none bg-white\">
                            <option value=\"id\" ";
        // line 60
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 60, $this->source); })()), "request", [], "any", false, false, false, 60), "query", [], "any", false, false, false, 60), "get", ["sortBy"], "method", false, false, false, 60) == "id")) ? ("selected") : (""));
        yield ">Recently Added</option>
                            <option value=\"title\" ";
        // line 61
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 61, $this->source); })()), "request", [], "any", false, false, false, 61), "query", [], "any", false, false, false, 61), "get", ["sortBy"], "method", false, false, false, 61) == "title")) ? ("selected") : (""));
        yield ">Alphabetical</option>
                            <option value=\"difficulty\" ";
        // line 62
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 62, $this->source); })()), "request", [], "any", false, false, false, 62), "query", [], "any", false, false, false, 62), "get", ["sortBy"], "method", false, false, false, 62) == "difficulty")) ? ("selected") : (""));
        yield ">Difficulty</option>
                        </select>
                    </div>
                    <div>
                        <button type=\"submit\" class=\"w-full py-2 bg-black text-white font-bold uppercase hover:bg-gray-800 transition-colors\">
                            Filter
                        </button>
                    </div>
                    <input type=\"hidden\" name=\"filter\" value=\"";
        // line 70
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["filter"]) || array_key_exists("filter", $context) ? $context["filter"] : (function () { throw new RuntimeError('Variable "filter" does not exist.', 70, $this->source); })()), "html", null, true);
        yield "\">
                </form>
            </div>

            <div class=\"flex items-center justify-between mb-4 animate-fade-up stagger-1\">
                <h2 class=\"font-bold text-xl\">Your Lessons</h2>
                <div class=\"flex gap-2\">
                    <a href=\"";
        // line 77
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_index", ["filter" => "all", "q" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 77, $this->source); })()), "request", [], "any", false, false, false, 77), "query", [], "any", false, false, false, 77), "get", ["q"], "method", false, false, false, 77), "sortBy" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 77, $this->source); })()), "request", [], "any", false, false, false, 77), "query", [], "any", false, false, false, 77), "get", ["sortBy"], "method", false, false, false, 77)]), "html", null, true);
        yield "\" class=\"chip ";
        yield ((((isset($context["filter"]) || array_key_exists("filter", $context) ? $context["filter"] : (function () { throw new RuntimeError('Variable "filter" does not exist.', 77, $this->source); })()) == "all")) ? ("chip-active") : ("chip-ghost"));
        yield "\">All</a>
                    <a href=\"";
        // line 78
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_index", ["filter" => "in_progress", "q" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 78, $this->source); })()), "request", [], "any", false, false, false, 78), "query", [], "any", false, false, false, 78), "get", ["q"], "method", false, false, false, 78), "sortBy" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 78, $this->source); })()), "request", [], "any", false, false, false, 78), "query", [], "any", false, false, false, 78), "get", ["sortBy"], "method", false, false, false, 78)]), "html", null, true);
        yield "\" class=\"chip ";
        yield ((((isset($context["filter"]) || array_key_exists("filter", $context) ? $context["filter"] : (function () { throw new RuntimeError('Variable "filter" does not exist.', 78, $this->source); })()) == "in_progress")) ? ("chip-active") : ("chip-ghost"));
        yield "\">In Progress</a>
                    <a href=\"";
        // line 79
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_index", ["filter" => "mastered", "q" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 79, $this->source); })()), "request", [], "any", false, false, false, 79), "query", [], "any", false, false, false, 79), "get", ["q"], "method", false, false, false, 79), "sortBy" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 79, $this->source); })()), "request", [], "any", false, false, false, 79), "query", [], "any", false, false, false, 79), "get", ["sortBy"], "method", false, false, false, 79)]), "html", null, true);
        yield "\" class=\"chip ";
        yield ((((isset($context["filter"]) || array_key_exists("filter", $context) ? $context["filter"] : (function () { throw new RuntimeError('Variable "filter" does not exist.', 79, $this->source); })()) == "mastered")) ? ("chip-active") : ("chip-ghost"));
        yield "\">Mastered</a>
                </div>
            </div>

            ";
        // line 83
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["lessonsData"]) || array_key_exists("lessonsData", $context) ? $context["lessonsData"] : (function () { throw new RuntimeError('Variable "lessonsData" does not exist.', 83, $this->source); })()))) {
            // line 84
            yield "                <div class=\"p-6 text-center border-2 border-dashed border-gray-300 rounded-xl\">
                    <p class=\"text-muted mb-4\">No lessons found for this filter. Start your journey today!</p>
                    <a href=\"";
            // line 86
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_new");
            yield "\" class=\"btn-primary\">Create Lesson</a>
                </div>
            ";
        } else {
            // line 89
            yield "                <div class=\"grid md:grid-cols-2 gap-4\">
                    ";
            // line 90
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["lessonsData"]) || array_key_exists("lessonsData", $context) ? $context["lessonsData"] : (function () { throw new RuntimeError('Variable "lessonsData" does not exist.', 90, $this->source); })()));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 91
                yield "                        ";
                $context["lesson"] = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "lesson", [], "any", false, false, false, 91);
                // line 92
                yield "                        ";
                $context["status"] = (((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "masteryStatus", [], "any", true, true, false, 92) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["item"], "masteryStatus", [], "any", false, false, false, 92)))) ? (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "masteryStatus", [], "any", false, false, false, 92)) : (null));
                // line 93
                yield "                        ";
                $context["score"] = (((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quizScore", [], "any", true, true, false, 93) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quizScore", [], "any", false, false, false, 93)))) ? (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quizScore", [], "any", false, false, false, 93)) : (null));
                // line 94
                yield "                        
                        <div class=\"lesson-card animate-fade-up relative overflow-hidden\" style=\"animation-delay: ";
                // line 95
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index0", [], "any", false, false, false, 95) * 100), "html", null, true);
                yield "ms\">
                            <!-- Status Badge -->
                            ";
                // line 97
                if (((isset($context["status"]) || array_key_exists("status", $context) ? $context["status"] : (function () { throw new RuntimeError('Variable "status" does not exist.', 97, $this->source); })()) == "MASTERED")) {
                    // line 98
                    yield "                                <div class=\"absolute top-0 right-0 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-bl-lg\">
                                    ✓ MASTERED
                                </div>
                            ";
                } elseif ((($tmp =                 // line 101
(isset($context["status"]) || array_key_exists("status", $context) ? $context["status"] : (function () { throw new RuntimeError('Variable "status" does not exist.', 101, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 102
                    yield "                                <div class=\"absolute top-0 right-0 bg-orange-400 text-white text-xs font-bold px-2 py-1 rounded-bl-lg\">
                                    ↻ IN PROGRESS
                                </div>
                            ";
                }
                // line 106
                yield "
                            <div class=\"flex justify-between items-start mb-3\">
                                <span class=\"px-2 py-1 rounded text-xs font-bold bg-indigo-100 text-indigo-700\" style=\"background:#e0e7ff; color:#4338ca;\">
                                    ";
                // line 109
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["lesson"]) || array_key_exists("lesson", $context) ? $context["lesson"] : (function () { throw new RuntimeError('Variable "lesson" does not exist.', 109, $this->source); })()), "subject", [], "any", false, false, false, 109), "html", null, true);
                yield "
                                </span>
                                <div class=\"flex gap-1\">
                                    <a href=\"";
                // line 112
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["lesson"]) || array_key_exists("lesson", $context) ? $context["lesson"] : (function () { throw new RuntimeError('Variable "lesson" does not exist.', 112, $this->source); })()), "id", [], "any", false, false, false, 112)]), "html", null, true);
                yield "\" class=\"text-muted hover:text-primary\">✏️</a>
                                </div>
                            </div>
                            
                            <h3 class=\"font-bold text-lg mb-2 leading-tight\">";
                // line 116
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["lesson"]) || array_key_exists("lesson", $context) ? $context["lesson"] : (function () { throw new RuntimeError('Variable "lesson" does not exist.', 116, $this->source); })()), "title", [], "any", false, false, false, 116), "html", null, true);
                yield "</h3>
                            
                            <div class=\"flex items-center gap-2 mb-4\">
                                <span class=\"text-xs text-muted\">Difficulty:</span>
                                <div class=\"flex\">
                                    ";
                // line 121
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(range(1, 5));
                foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                    // line 122
                    yield "                                        <span style=\"color: ";
                    yield ((($context["i"] <= CoreExtension::getAttribute($this->env, $this->source, (isset($context["lesson"]) || array_key_exists("lesson", $context) ? $context["lesson"] : (function () { throw new RuntimeError('Variable "lesson" does not exist.', 122, $this->source); })()), "difficulty", [], "any", false, false, false, 122))) ? ("#fbbf24") : ("#e5e7eb"));
                    yield "\">★</span>
                                    ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['i'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 124
                yield "                                </div>
                                ";
                // line 125
                if ((($tmp = (isset($context["score"]) || array_key_exists("score", $context) ? $context["score"] : (function () { throw new RuntimeError('Variable "score" does not exist.', 125, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 126
                    yield "                                    <span class=\"ml-auto text-sm font-bold ";
                    yield ((((isset($context["score"]) || array_key_exists("score", $context) ? $context["score"] : (function () { throw new RuntimeError('Variable "score" does not exist.', 126, $this->source); })()) >= 80)) ? ("text-green-600") : ("text-orange-500"));
                    yield "\">
                                        Score: ";
                    // line 127
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["score"]) || array_key_exists("score", $context) ? $context["score"] : (function () { throw new RuntimeError('Variable "score" does not exist.', 127, $this->source); })()), "html", null, true);
                    yield "%
                                    </span>
                                ";
                }
                // line 130
                yield "                            </div>

                            <div class=\"flex justify-between items-center mt-auto\">
                                <a href=\"";
                // line 133
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["lesson"]) || array_key_exists("lesson", $context) ? $context["lesson"] : (function () { throw new RuntimeError('Variable "lesson" does not exist.', 133, $this->source); })()), "id", [], "any", false, false, false, 133)]), "html", null, true);
                yield "\" class=\"text-sm font-semibold text-indigo-600 hover:text-indigo-800\">
                                    Start Lesson →
                                </a>
                                ";
                // line 136
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["lesson"]) || array_key_exists("lesson", $context) ? $context["lesson"] : (function () { throw new RuntimeError('Variable "lesson" does not exist.', 136, $this->source); })()), "filePath", [], "any", false, false, false, 136)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 137
                    yield "                                    <span class=\"text-xs text-muted\" title=\"File available\">📎</span>
                                ";
                }
                // line 139
                yield "                            </div>
                        </div>
                    ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 142
            yield "                </div>
            ";
        }
        // line 144
        yield "        </div>

        <!-- Right Column: Sidebar (1/3) -->
        <div class=\"space-y-6 animate-fade-up stagger-2\">
            <!-- Subject Progress Card -->
            <div class=\"bg-card border rounded-2xl p-4 shadow-sm\">
                <h3 class=\"font-bold mb-4\">Subject Progress</h3>
                <div class=\"space-y-4\">
                    <!-- Mock Data -->
                    <div>
                        <div class=\"flex justify-between text-sm mb-1\">
                            <span class=\"font-medium\">Mathematics</span>
                            <span class=\"text-muted\">8/12</span>
                        </div>
                        <div class=\"progress-bar\">
                            <div class=\"progress-value\" style=\"width: 65%; background: var(--gradient-primary);\"></div>
                        </div>
                    </div>
                    <div>
                        <div class=\"flex justify-between text-sm mb-1\">
                            <span class=\"font-medium\">Physics</span>
                            <span class=\"text-muted\">4/10</span>
                        </div>
                        <div class=\"progress-bar\">
                            <div class=\"progress-value\" style=\"width: 40%; background: var(--gradient-accent);\"></div>
                        </div>
                    </div>
                    <div>
                        <div class=\"flex justify-between text-sm mb-1\">
                            <span class=\"font-medium\">History</span>
                            <span class=\"text-muted\">2/15</span>
                        </div>
                        <div class=\"progress-bar\">
                            <div class=\"progress-value\" style=\"width: 15%; background: #10b981;\"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Study Tips Card (AI Assistant) -->
            <div class=\"bg-card border-2 border-black rounded-2xl p-5 shadow-brutal animate-fade-up stagger-3\" style=\"background: #fffbef;\">
                <h3 class=\"font-bold mb-3 flex items-center gap-2\">
                    <span class=\"text-xl\">💡</span> Study Assistant
                </h3>
                <div class=\"p-3 bg-white border border-black rounded-lg text-sm italic mb-4\">
                    \"";
        // line 189
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["studyTip"]) || array_key_exists("studyTip", $context) ? $context["studyTip"] : (function () { throw new RuntimeError('Variable "studyTip" does not exist.', 189, $this->source); })()), "html", null, true);
        yield "\"
                </div>
                <ul class=\"space-y-2 text-xs font-bold uppercase tracking-tighter\">
                    <li class=\"flex gap-2 items-center text-indigo-600\">
                        <span>•</span> TAKE BREAKS EVERY 25 MINS
                    </li>
                    <li class=\"flex gap-2 items-center text-pink-600\">
                        <span>•</span> REVIEW NOTES BEFORE SLEEP
                    </li>
                </ul>
            </div>
        </div>
    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "lesson/index.html.twig";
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
        return array (  430 => 189,  383 => 144,  379 => 142,  363 => 139,  359 => 137,  357 => 136,  351 => 133,  346 => 130,  340 => 127,  335 => 126,  333 => 125,  330 => 124,  321 => 122,  317 => 121,  309 => 116,  302 => 112,  296 => 109,  291 => 106,  285 => 102,  283 => 101,  278 => 98,  276 => 97,  271 => 95,  268 => 94,  265 => 93,  262 => 92,  259 => 91,  242 => 90,  239 => 89,  233 => 86,  229 => 84,  227 => 83,  218 => 79,  212 => 78,  206 => 77,  196 => 70,  185 => 62,  181 => 61,  177 => 60,  168 => 54,  162 => 51,  141 => 33,  133 => 28,  120 => 18,  114 => 15,  107 => 11,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Lessons{% endblock %}

{% block body %}
    <!-- Hero Section -->
    <div class=\"hero-card mb-6 animate-fade-up\">
        <div class=\"grid md:grid-cols-2 gap-6 items-center\">
            <!-- Left: Greeting & CTA -->
            <div>
                <h1 class=\"hero-title\">Welcome back, {{ app.user ? app.user.name : 'there' }}! 👋</h1>
                <p class=\"hero-subtitle text-white/90\">Ready to master something new today? You're on a 5-day streak!</p>
                
                <div class=\"flex flex-wrap gap-4\">
                    <a href=\"{{ path('app_home_redirect') }}\" class=\"btn-outline bg-white/10 text-white border-white/20 hover:bg-white/20\">
                        <span>🏠</span> Back to Dashboard
                    </a>
                    <a href=\"{{ path('lesson_new') }}\" class=\"btn-primary\">
                        <span>🚀</span> Upload New Lesson
                    </a>
                </div>
            </div>

            <!-- Right: Stats Cards (Real Data) -->
            <div class=\"grid grid-cols-3 gap-4\">
                <div class=\"p-4 rounded-xl bg-white-10 backdrop-blur-sm border border-white/20 text-center animate-fade-up stagger-1\">
                    <div class=\"text-2xl mb-1\">🏆</div>
                    <div class=\"font-bold text-xl\">{{ stats.mastered }}</div>
                    <div class=\"text-xs text-white/80\">Lessons Mastered</div>
                </div>
                <div class=\"p-4 rounded-xl bg-white-10 backdrop-blur-sm border border-white/20 text-center animate-fade-up stagger-2\">
                    <div class=\"text-2xl mb-1\">⚡</div>
                    <div class=\"font-bold text-xl\">{{ stats.avgScore }}%</div>
                    <div class=\"text-xs text-white/80\">Average Score</div>
                </div>
                <div class=\"p-4 rounded-xl bg-white-10 backdrop-blur-sm border border-white/20 text-center animate-fade-up stagger-3\">
                    <div class=\"text-2xl mb-1\">📈</div>
                    <div class=\"font-bold text-xl\">5.2h</div>
                    <div class=\"text-xs text-white/80\">Study Time</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Layout -->
    <div class=\"grid lg:grid-cols-3 gap-6\">
        <!-- Left Column: Lessons Grid (2/3) -->
        <div class=\"lg:col-span-2\">
            <!-- Search & Filter Bar -->
            <div class=\"card mb-6 bg-white border-2 border-black shadow-brutal p-4 animate-fade-up\">
                <form action=\"{{ path('lesson_index') }}\" method=\"get\" class=\"grid md:grid-cols-4 gap-4 items-end\">
                    <div class=\"md:col-span-2\">
                        <label class=\"block text-xs font-bold uppercase mb-1\">Search Lessons</label>
                        <input type=\"text\" name=\"q\" value=\"{{ app.request.query.get('q') }}\" placeholder=\"Title or subject...\" 
                               class=\"w-full px-3 py-2 border-2 border-black focus:ring-2 focus:ring-indigo-500 outline-none\">
                    </div>
                    <div>
                        <label class=\"block text-xs font-bold uppercase mb-1\">Sort By</label>
                        <select name=\"sortBy\" class=\"w-full px-3 py-2 border-2 border-black outline-none bg-white\">
                            <option value=\"id\" {{ app.request.query.get('sortBy') == 'id' ? 'selected' }}>Recently Added</option>
                            <option value=\"title\" {{ app.request.query.get('sortBy') == 'title' ? 'selected' }}>Alphabetical</option>
                            <option value=\"difficulty\" {{ app.request.query.get('sortBy') == 'difficulty' ? 'selected' }}>Difficulty</option>
                        </select>
                    </div>
                    <div>
                        <button type=\"submit\" class=\"w-full py-2 bg-black text-white font-bold uppercase hover:bg-gray-800 transition-colors\">
                            Filter
                        </button>
                    </div>
                    <input type=\"hidden\" name=\"filter\" value=\"{{ filter }}\">
                </form>
            </div>

            <div class=\"flex items-center justify-between mb-4 animate-fade-up stagger-1\">
                <h2 class=\"font-bold text-xl\">Your Lessons</h2>
                <div class=\"flex gap-2\">
                    <a href=\"{{ path('lesson_index', {filter: 'all', q: app.request.query.get('q'), sortBy: app.request.query.get('sortBy')}) }}\" class=\"chip {{ filter == 'all' ? 'chip-active' : 'chip-ghost' }}\">All</a>
                    <a href=\"{{ path('lesson_index', {filter: 'in_progress', q: app.request.query.get('q'), sortBy: app.request.query.get('sortBy')}) }}\" class=\"chip {{ filter == 'in_progress' ? 'chip-active' : 'chip-ghost' }}\">In Progress</a>
                    <a href=\"{{ path('lesson_index', {filter: 'mastered', q: app.request.query.get('q'), sortBy: app.request.query.get('sortBy')}) }}\" class=\"chip {{ filter == 'mastered' ? 'chip-active' : 'chip-ghost' }}\">Mastered</a>
                </div>
            </div>

            {% if lessonsData is empty %}
                <div class=\"p-6 text-center border-2 border-dashed border-gray-300 rounded-xl\">
                    <p class=\"text-muted mb-4\">No lessons found for this filter. Start your journey today!</p>
                    <a href=\"{{ path('lesson_new') }}\" class=\"btn-primary\">Create Lesson</a>
                </div>
            {% else %}
                <div class=\"grid md:grid-cols-2 gap-4\">
                    {% for item in lessonsData %}
                        {% set lesson = item.lesson %}
                        {% set status = item.masteryStatus ?? null %}
                        {% set score = item.quizScore ?? null %}
                        
                        <div class=\"lesson-card animate-fade-up relative overflow-hidden\" style=\"animation-delay: {{ loop.index0 * 100 }}ms\">
                            <!-- Status Badge -->
                            {% if status == 'MASTERED' %}
                                <div class=\"absolute top-0 right-0 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-bl-lg\">
                                    ✓ MASTERED
                                </div>
                            {% elseif status %}
                                <div class=\"absolute top-0 right-0 bg-orange-400 text-white text-xs font-bold px-2 py-1 rounded-bl-lg\">
                                    ↻ IN PROGRESS
                                </div>
                            {% endif %}

                            <div class=\"flex justify-between items-start mb-3\">
                                <span class=\"px-2 py-1 rounded text-xs font-bold bg-indigo-100 text-indigo-700\" style=\"background:#e0e7ff; color:#4338ca;\">
                                    {{ lesson.subject }}
                                </span>
                                <div class=\"flex gap-1\">
                                    <a href=\"{{ path('lesson_edit', {id: lesson.id}) }}\" class=\"text-muted hover:text-primary\">✏️</a>
                                </div>
                            </div>
                            
                            <h3 class=\"font-bold text-lg mb-2 leading-tight\">{{ lesson.title }}</h3>
                            
                            <div class=\"flex items-center gap-2 mb-4\">
                                <span class=\"text-xs text-muted\">Difficulty:</span>
                                <div class=\"flex\">
                                    {% for i in 1..5 %}
                                        <span style=\"color: {{ i <= lesson.difficulty ? '#fbbf24' : '#e5e7eb' }}\">★</span>
                                    {% endfor %}
                                </div>
                                {% if score %}
                                    <span class=\"ml-auto text-sm font-bold {{ score >= 80 ? 'text-green-600' : 'text-orange-500' }}\">
                                        Score: {{ score }}%
                                    </span>
                                {% endif %}
                            </div>

                            <div class=\"flex justify-between items-center mt-auto\">
                                <a href=\"{{ path('lesson_show', {id: lesson.id}) }}\" class=\"text-sm font-semibold text-indigo-600 hover:text-indigo-800\">
                                    Start Lesson →
                                </a>
                                {% if lesson.filePath %}
                                    <span class=\"text-xs text-muted\" title=\"File available\">📎</span>
                                {% endif %}
                            </div>
                        </div>
                    {% endfor %}
                </div>
            {% endif %}
        </div>

        <!-- Right Column: Sidebar (1/3) -->
        <div class=\"space-y-6 animate-fade-up stagger-2\">
            <!-- Subject Progress Card -->
            <div class=\"bg-card border rounded-2xl p-4 shadow-sm\">
                <h3 class=\"font-bold mb-4\">Subject Progress</h3>
                <div class=\"space-y-4\">
                    <!-- Mock Data -->
                    <div>
                        <div class=\"flex justify-between text-sm mb-1\">
                            <span class=\"font-medium\">Mathematics</span>
                            <span class=\"text-muted\">8/12</span>
                        </div>
                        <div class=\"progress-bar\">
                            <div class=\"progress-value\" style=\"width: 65%; background: var(--gradient-primary);\"></div>
                        </div>
                    </div>
                    <div>
                        <div class=\"flex justify-between text-sm mb-1\">
                            <span class=\"font-medium\">Physics</span>
                            <span class=\"text-muted\">4/10</span>
                        </div>
                        <div class=\"progress-bar\">
                            <div class=\"progress-value\" style=\"width: 40%; background: var(--gradient-accent);\"></div>
                        </div>
                    </div>
                    <div>
                        <div class=\"flex justify-between text-sm mb-1\">
                            <span class=\"font-medium\">History</span>
                            <span class=\"text-muted\">2/15</span>
                        </div>
                        <div class=\"progress-bar\">
                            <div class=\"progress-value\" style=\"width: 15%; background: #10b981;\"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Study Tips Card (AI Assistant) -->
            <div class=\"bg-card border-2 border-black rounded-2xl p-5 shadow-brutal animate-fade-up stagger-3\" style=\"background: #fffbef;\">
                <h3 class=\"font-bold mb-3 flex items-center gap-2\">
                    <span class=\"text-xl\">💡</span> Study Assistant
                </h3>
                <div class=\"p-3 bg-white border border-black rounded-lg text-sm italic mb-4\">
                    \"{{ studyTip }}\"
                </div>
                <ul class=\"space-y-2 text-xs font-bold uppercase tracking-tighter\">
                    <li class=\"flex gap-2 items-center text-indigo-600\">
                        <span>•</span> TAKE BREAKS EVERY 25 MINS
                    </li>
                    <li class=\"flex gap-2 items-center text-pink-600\">
                        <span>•</span> REVIEW NOTES BEFORE SLEEP
                    </li>
                </ul>
            </div>
        </div>
    </div>
{% endblock %}

", "lesson/index.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\lesson\\index.html.twig");
    }
}
