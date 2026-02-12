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

/* user/index.html.twig */
class __TwigTemplate_a6959c4354fd8f769120de5130030559 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "user/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "user/index.html.twig"));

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

        yield "Users";
        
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
        yield "    <div class=\"card\">
        <div style=\"display:flex;justify-content:space-between;align-items:center;margin-bottom:var(--space-3);\">
            <h1 class=\"card-title\">Users</h1>
            <a href=\"";
        // line 9
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("user_new");
        yield "\" class=\"btn\">New user</a>
        </div>

        ";
        // line 12
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["users"]) || array_key_exists("users", $context) ? $context["users"] : (function () { throw new RuntimeError('Variable "users" does not exist.', 12, $this->source); })()))) {
            // line 13
            yield "            <p class=\"muted\">No users yet.</p>
        ";
        } else {
            // line 15
            yield "            <table style=\"width:100%;border-collapse:collapse;\">
                <thead>
                <tr>
                    <th style=\"text-align:left;border-bottom:2px solid var(--app-border);padding:0.5rem;\">ID</th>
                    <th style=\"text-align:left;border-bottom:2px solid var(--app-border);padding:0.5rem;\">Name</th>
                    <th style=\"text-align:left;border-bottom:2px solid var(--app-border);padding:0.5rem;\">Email</th>
                    <th style=\"text-align:left;border-bottom:2px solid var(--app-border);padding:0.5rem;\">Role</th>
                    <th style=\"text-align:right;border-bottom:2px solid var(--app-border);padding:0.5rem;\">Actions</th>
                </tr>
                </thead>
                <tbody>
                ";
            // line 26
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["users"]) || array_key_exists("users", $context) ? $context["users"] : (function () { throw new RuntimeError('Variable "users" does not exist.', 26, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["user"]) {
                // line 27
                yield "                    <tr>
                        <td style=\"padding:0.5rem;border-bottom:1px solid var(--app-border);\">";
                // line 28
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "id", [], "any", false, false, false, 28), "html", null, true);
                yield "</td>
                        <td style=\"padding:0.5rem;border-bottom:1px solid var(--app-border);\">";
                // line 29
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "name", [], "any", false, false, false, 29), "html", null, true);
                yield "</td>
                        <td style=\"padding:0.5rem;border-bottom:1px solid var(--app-border);\">";
                // line 30
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "email", [], "any", false, false, false, 30), "html", null, true);
                yield "</td>
                        <td style=\"padding:0.5rem;border-bottom:1px solid var(--app-border);\">
                            <span class=\"badge\">";
                // line 32
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "role", [], "any", false, false, false, 32), "html", null, true);
                yield "</span>
                        </td>
                        <td style=\"padding:0.5rem;border-bottom:1px solid var(--app-border);text-align:right;\">
                            <a href=\"";
                // line 35
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("user_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["user"], "id", [], "any", false, false, false, 35)]), "html", null, true);
                yield "\" class=\"btn btn-ghost\">View</a>
                            <a href=\"";
                // line 36
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("user_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["user"], "id", [], "any", false, false, false, 36)]), "html", null, true);
                yield "\" class=\"btn btn-ghost\">Edit</a>
                        </td>
                    </tr>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['user'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 40
            yield "                </tbody>
            </table>
        ";
        }
        // line 43
        yield "    </div>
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
        return "user/index.html.twig";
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
        return array (  175 => 43,  170 => 40,  160 => 36,  156 => 35,  150 => 32,  145 => 30,  141 => 29,  137 => 28,  134 => 27,  130 => 26,  117 => 15,  113 => 13,  111 => 12,  105 => 9,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Users{% endblock %}

{% block body %}
    <div class=\"card\">
        <div style=\"display:flex;justify-content:space-between;align-items:center;margin-bottom:var(--space-3);\">
            <h1 class=\"card-title\">Users</h1>
            <a href=\"{{ path('user_new') }}\" class=\"btn\">New user</a>
        </div>

        {% if users is empty %}
            <p class=\"muted\">No users yet.</p>
        {% else %}
            <table style=\"width:100%;border-collapse:collapse;\">
                <thead>
                <tr>
                    <th style=\"text-align:left;border-bottom:2px solid var(--app-border);padding:0.5rem;\">ID</th>
                    <th style=\"text-align:left;border-bottom:2px solid var(--app-border);padding:0.5rem;\">Name</th>
                    <th style=\"text-align:left;border-bottom:2px solid var(--app-border);padding:0.5rem;\">Email</th>
                    <th style=\"text-align:left;border-bottom:2px solid var(--app-border);padding:0.5rem;\">Role</th>
                    <th style=\"text-align:right;border-bottom:2px solid var(--app-border);padding:0.5rem;\">Actions</th>
                </tr>
                </thead>
                <tbody>
                {% for user in users %}
                    <tr>
                        <td style=\"padding:0.5rem;border-bottom:1px solid var(--app-border);\">{{ user.id }}</td>
                        <td style=\"padding:0.5rem;border-bottom:1px solid var(--app-border);\">{{ user.name }}</td>
                        <td style=\"padding:0.5rem;border-bottom:1px solid var(--app-border);\">{{ user.email }}</td>
                        <td style=\"padding:0.5rem;border-bottom:1px solid var(--app-border);\">
                            <span class=\"badge\">{{ user.role }}</span>
                        </td>
                        <td style=\"padding:0.5rem;border-bottom:1px solid var(--app-border);text-align:right;\">
                            <a href=\"{{ path('user_show', {id: user.id}) }}\" class=\"btn btn-ghost\">View</a>
                            <a href=\"{{ path('user_edit', {id: user.id}) }}\" class=\"btn btn-ghost\">Edit</a>
                        </td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
        {% endif %}
    </div>
{% endblock %}

", "user/index.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\user\\index.html.twig");
    }
}
