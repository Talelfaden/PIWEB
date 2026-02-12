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

/* admin/groups.html.twig */
class __TwigTemplate_f7ad4a603d24dd6f3dbcda33e620922a extends Template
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
        return "admin/base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/groups.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/groups.html.twig"));

        $this->parent = $this->load("admin/base.html.twig", 1);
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

        yield "Manage Groups";
        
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
        yield "    <div class=\"mb-6 flex justify-between items-center\">
        <div>
            <h1 class=\"font-bold text-2xl mb-1\">Groups Management</h1>
        </div>
        <a href=\"";
        // line 10
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_group_new");
        yield "\" class=\"btn-primary\">
            <span>👥</span> New Group
        </a>
    </div>

    <div class=\"bg-white border-2 border-black rounded-lg overflow-hidden shadow-brutal\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full text-left border-collapse\">
                <thead class=\"bg-gray-50 border-b-2 border-black\">
                    <tr>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">ID</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Group Name</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Teacher</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider text-right\">Students</th>
                    </tr>
                </thead>
                <tbody class=\"divide-y divide-gray-200\">
                    ";
        // line 27
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["groups"]) || array_key_exists("groups", $context) ? $context["groups"] : (function () { throw new RuntimeError('Variable "groups" does not exist.', 27, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["group"]) {
            // line 28
            yield "                        <tr class=\"hover:bg-gray-50 transition-colors\">
                            <td class=\"p-4 text-sm font-mono text-muted\">#";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["group"], "id", [], "any", false, false, false, 29), "html", null, true);
            yield "</td>
                            <td class=\"p-4 font-bold\">";
            // line 30
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["group"], "name", [], "any", false, false, false, 30), "html", null, true);
            yield "</td>
                            <td class=\"p-4\">
                                ";
            // line 32
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["group"], "teacher", [], "any", false, false, false, 32)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 33
                yield "                                    <div class=\"flex items-center gap-2\">
                                        <div class=\"w-6 h-6 rounded-full bg-pink-100 flex items-center justify-center text-xs font-bold text-pink-600\">
                                            ";
                // line 35
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["group"], "teacher", [], "any", false, false, false, 35), "user", [], "any", false, false, false, 35), "name", [], "any", false, false, false, 35)), "html", null, true);
                yield "
                                        </div>
                                        <span>";
                // line 37
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["group"], "teacher", [], "any", false, false, false, 37), "user", [], "any", false, false, false, 37), "name", [], "any", false, false, false, 37), "html", null, true);
                yield "</span>
                                    </div>
                                ";
            } else {
                // line 40
                yield "                                    <span class=\"text-muted italic\">Unassigned</span>
                                ";
            }
            // line 42
            yield "                            </td>
                            <td class=\"p-4 text-right\">
                                <span class=\"px-2 py-1 rounded bg-gray-100 font-bold text-xs\">";
            // line 44
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["group"], "students", [], "any", false, false, false, 44)), "html", null, true);
            yield " students</span>
                            </td>
                        </tr>
                    ";
            $context['_iterated'] = true;
        }
        // line 47
        if (!$context['_iterated']) {
            // line 48
            yield "                        <tr>
                            <td colspan=\"4\" class=\"p-8 text-center text-muted\">No groups created functionality yet.</td>
                        </tr>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['group'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 52
        yield "                </tbody>
            </table>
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
        return "admin/groups.html.twig";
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
        return array (  187 => 52,  178 => 48,  176 => 47,  168 => 44,  164 => 42,  160 => 40,  154 => 37,  149 => 35,  145 => 33,  143 => 32,  138 => 30,  134 => 29,  131 => 28,  126 => 27,  106 => 10,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base.html.twig' %}

{% block title %}Manage Groups{% endblock %}

{% block body %}
    <div class=\"mb-6 flex justify-between items-center\">
        <div>
            <h1 class=\"font-bold text-2xl mb-1\">Groups Management</h1>
        </div>
        <a href=\"{{ path('admin_group_new') }}\" class=\"btn-primary\">
            <span>👥</span> New Group
        </a>
    </div>

    <div class=\"bg-white border-2 border-black rounded-lg overflow-hidden shadow-brutal\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full text-left border-collapse\">
                <thead class=\"bg-gray-50 border-b-2 border-black\">
                    <tr>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">ID</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Group Name</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Teacher</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider text-right\">Students</th>
                    </tr>
                </thead>
                <tbody class=\"divide-y divide-gray-200\">
                    {% for group in groups %}
                        <tr class=\"hover:bg-gray-50 transition-colors\">
                            <td class=\"p-4 text-sm font-mono text-muted\">#{{ group.id }}</td>
                            <td class=\"p-4 font-bold\">{{ group.name }}</td>
                            <td class=\"p-4\">
                                {% if group.teacher %}
                                    <div class=\"flex items-center gap-2\">
                                        <div class=\"w-6 h-6 rounded-full bg-pink-100 flex items-center justify-center text-xs font-bold text-pink-600\">
                                            {{ group.teacher.user.name|first }}
                                        </div>
                                        <span>{{ group.teacher.user.name }}</span>
                                    </div>
                                {% else %}
                                    <span class=\"text-muted italic\">Unassigned</span>
                                {% endif %}
                            </td>
                            <td class=\"p-4 text-right\">
                                <span class=\"px-2 py-1 rounded bg-gray-100 font-bold text-xs\">{{ group.students|length }} students</span>
                            </td>
                        </tr>
                    {% else %}
                        <tr>
                            <td colspan=\"4\" class=\"p-8 text-center text-muted\">No groups created functionality yet.</td>
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>
    </div>
{% endblock %}
", "admin/groups.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\admin\\groups.html.twig");
    }
}
