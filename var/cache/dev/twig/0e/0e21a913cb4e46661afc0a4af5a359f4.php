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

/* admin/base.html.twig */
class __TwigTemplate_cb74edfde55c654e98257fb274ac05da extends Template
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
            'layout' => [$this, 'block_layout'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/base.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/base.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        // line 4
        yield "<div class=\"flex min-h-[calc(100vh-64px)]\">
    <!-- Admin Sidebar -->
    <aside class=\"w-64 bg-white border-r-2 border-gray-200 hidden md:block\">
        <div class=\"p-6\">
            <h2 class=\"font-bold text-xs uppercase tracking-wider text-muted mb-4\">Back Office</h2>
            <nav class=\"flex flex-col gap-1\">
                <a href=\"";
        // line 10
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_dashboard");
        yield "\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 ";
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 10, $this->source); })()), "request", [], "any", false, false, false, 10), "attributes", [], "any", false, false, false, 10), "get", ["_route"], "method", false, false, false, 10) == "admin_dashboard")) ? ("bg-gray-100 font-bold") : (""));
        yield "\">
                    <span>📊</span> Dashboard
                </a>
                <a href=\"";
        // line 13
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_users");
        yield "\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 ";
        yield (((is_string($_v0 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 13, $this->source); })()), "request", [], "any", false, false, false, 13), "attributes", [], "any", false, false, false, 13), "get", ["_route"], "method", false, false, false, 13)) && is_string($_v1 = "admin_user") && str_starts_with($_v0, $_v1))) ? ("bg-gray-100 font-bold") : (""));
        yield "\">
                    <span>👥</span> Users
                </a>
                <a href=\"";
        // line 16
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_groups");
        yield "\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 ";
        yield (((is_string($_v2 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 16, $this->source); })()), "request", [], "any", false, false, false, 16), "attributes", [], "any", false, false, false, 16), "get", ["_route"], "method", false, false, false, 16)) && is_string($_v3 = "admin_group") && str_starts_with($_v2, $_v3))) ? ("bg-gray-100 font-bold") : (""));
        yield "\">
                    <span>🏫</span> Groups
                </a>
                <a href=\"";
        // line 19
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_lessons");
        yield "\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 ";
        yield (((is_string($_v4 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 19, $this->source); })()), "request", [], "any", false, false, false, 19), "attributes", [], "any", false, false, false, 19), "get", ["_route"], "method", false, false, false, 19)) && is_string($_v5 = "admin_lesson") && str_starts_with($_v4, $_v5))) ? ("bg-gray-100 font-bold") : (""));
        yield "\">
                    <span>📚</span> Lessons
                </a>
                <a href=\"";
        // line 22
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_quizzes");
        yield "\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 ";
        yield (((is_string($_v6 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 22, $this->source); })()), "request", [], "any", false, false, false, 22), "attributes", [], "any", false, false, false, 22), "get", ["_route"], "method", false, false, false, 22)) && is_string($_v7 = "admin_quizz") && str_starts_with($_v6, $_v7))) ? ("bg-gray-100 font-bold") : (""));
        yield "\">
                    <span>📝</span> Quizzes
                </a>
                <a href=\"";
        // line 25
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_reports");
        yield "\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 ";
        yield (((is_string($_v8 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 25, $this->source); })()), "request", [], "any", false, false, false, 25), "attributes", [], "any", false, false, false, 25), "get", ["_route"], "method", false, false, false, 25)) && is_string($_v9 = "admin_report") && str_starts_with($_v8, $_v9))) ? ("bg-gray-100 font-bold") : (""));
        yield "\">
                    <span>📈</span> Reports
                </a>
                <a href=\"";
        // line 28
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_comments");
        yield "\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 ";
        yield (((is_string($_v10 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 28, $this->source); })()), "request", [], "any", false, false, false, 28), "attributes", [], "any", false, false, false, 28), "get", ["_route"], "method", false, false, false, 28)) && is_string($_v11 = "admin_comment") && str_starts_with($_v10, $_v11))) ? ("bg-gray-100 font-bold") : (""));
        yield "\">
                    <span>💬</span> Feedback
                </a>
            </nav>

            <h2 class=\"font-bold text-xs uppercase tracking-wider text-muted mb-4 mt-8\">System</h2>
            <nav class=\"flex flex-col gap-1\">
                <a href=\"#\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100\">
                    <span>⚙️</span> Settings
                </a>
                <a href=\"/\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 text-red-600\">
                    <span>🚪</span> Exit Admin
                </a>
            </nav>
        </div>
    </aside>

    <!-- Admin Content -->
    <main class=\"flex-1 p-6 bg-gray-50\">
        ";
        // line 48
        yield "        ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 48, $this->source); })()), "flashes", [], "any", false, false, false, 48));
        foreach ($context['_seq'] as $context["label"] => $context["messages"]) {
            // line 49
            yield "            ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["messages"]);
            foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                // line 50
                yield "                <div class=\"mb-4 p-4 border-2 border-black shadow-brutal ";
                if (($context["label"] == "success")) {
                    yield "bg-green-400";
                } else {
                    yield "bg-red-400";
                }
                yield " font-bold\">
                    ";
                // line 51
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
                yield "
                </div>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 54
            yield "        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['messages'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 55
        yield "
        ";
        // line 56
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 57
        yield "    </main>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 56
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

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/base.html.twig";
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
        return array (  209 => 56,  196 => 57,  194 => 56,  191 => 55,  185 => 54,  176 => 51,  167 => 50,  162 => 49,  157 => 48,  133 => 28,  125 => 25,  117 => 22,  109 => 19,  101 => 16,  93 => 13,  85 => 10,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block layout %}
<div class=\"flex min-h-[calc(100vh-64px)]\">
    <!-- Admin Sidebar -->
    <aside class=\"w-64 bg-white border-r-2 border-gray-200 hidden md:block\">
        <div class=\"p-6\">
            <h2 class=\"font-bold text-xs uppercase tracking-wider text-muted mb-4\">Back Office</h2>
            <nav class=\"flex flex-col gap-1\">
                <a href=\"{{ path('admin_dashboard') }}\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 {{ app.request.attributes.get('_route') == 'admin_dashboard' ? 'bg-gray-100 font-bold' : '' }}\">
                    <span>📊</span> Dashboard
                </a>
                <a href=\"{{ path('admin_users') }}\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 {{ app.request.attributes.get('_route') starts with 'admin_user' ? 'bg-gray-100 font-bold' : '' }}\">
                    <span>👥</span> Users
                </a>
                <a href=\"{{ path('admin_groups') }}\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 {{ app.request.attributes.get('_route') starts with 'admin_group' ? 'bg-gray-100 font-bold' : '' }}\">
                    <span>🏫</span> Groups
                </a>
                <a href=\"{{ path('admin_lessons') }}\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 {{ app.request.attributes.get('_route') starts with 'admin_lesson' ? 'bg-gray-100 font-bold' : '' }}\">
                    <span>📚</span> Lessons
                </a>
                <a href=\"{{ path('admin_quizzes') }}\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 {{ app.request.attributes.get('_route') starts with 'admin_quizz' ? 'bg-gray-100 font-bold' : '' }}\">
                    <span>📝</span> Quizzes
                </a>
                <a href=\"{{ path('admin_reports') }}\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 {{ app.request.attributes.get('_route') starts with 'admin_report' ? 'bg-gray-100 font-bold' : '' }}\">
                    <span>📈</span> Reports
                </a>
                <a href=\"{{ path('admin_comments') }}\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 {{ app.request.attributes.get('_route') starts with 'admin_comment' ? 'bg-gray-100 font-bold' : '' }}\">
                    <span>💬</span> Feedback
                </a>
            </nav>

            <h2 class=\"font-bold text-xs uppercase tracking-wider text-muted mb-4 mt-8\">System</h2>
            <nav class=\"flex flex-col gap-1\">
                <a href=\"#\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100\">
                    <span>⚙️</span> Settings
                </a>
                <a href=\"/\" class=\"flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100 text-red-600\">
                    <span>🚪</span> Exit Admin
                </a>
            </nav>
        </div>
    </aside>

    <!-- Admin Content -->
    <main class=\"flex-1 p-6 bg-gray-50\">
        {# Flash Messages #}
        {% for label, messages in app.flashes %}
            {% for message in messages %}
                <div class=\"mb-4 p-4 border-2 border-black shadow-brutal {% if label == 'success' %}bg-green-400{% else %}bg-red-400{% endif %} font-bold\">
                    {{ message }}
                </div>
            {% endfor %}
        {% endfor %}

        {% block body %}{% endblock %}
    </main>
</div>
{% endblock %}
", "admin/base.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\admin\\base.html.twig");
    }
}
