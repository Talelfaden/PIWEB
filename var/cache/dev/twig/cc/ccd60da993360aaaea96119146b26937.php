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

/* admin/lessons.html.twig */
class __TwigTemplate_5da8dad688cd47fc72a60dd975abe2ef extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/lessons.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/lessons.html.twig"));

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

        yield "Manage Lessons";
        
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
        <div class=\"flex items-center gap-4\">
            <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_dashboard");
        yield "\" class=\"btn-ghost text-sm font-bold uppercase\" style=\"border:none;\">
                ← Back
            </a>
            <div>
                <h1 class=\"font-bold text-2xl mb-1\">Lesson Management</h1>
            </div>
        </div>
        <a href=\"";
        // line 15
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_new");
        yield "\" class=\"btn-primary\">
            <span>📚</span> New Lesson
        </a>
    </div>

    <div class=\"bg-white border-2 border-black rounded-lg overflow-hidden shadow-brutal\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full text-left border-collapse\">
                <thead class=\"bg-gray-50 border-b-2 border-black\">
                    <tr>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">ID</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Title</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Subject</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Difficulty</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider text-right\">Actions</th>
                    </tr>
                </thead>
                <tbody class=\"divide-y divide-gray-200\">
                    ";
        // line 33
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["lessons"]) || array_key_exists("lessons", $context) ? $context["lessons"] : (function () { throw new RuntimeError('Variable "lessons" does not exist.', 33, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["lesson"]) {
            // line 34
            yield "                        <tr class=\"hover:bg-gray-50 transition-colors\">
                            <td class=\"p-4 text-sm font-mono text-muted\">#";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["lesson"], "id", [], "any", false, false, false, 35), "html", null, true);
            yield "</td>
                            <td class=\"p-4 font-bold\">";
            // line 36
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["lesson"], "title", [], "any", false, false, false, 36), "html", null, true);
            yield "</td>
                            <td class=\"p-4\">
                                <span class=\"px-2 py-1 text-xs font-bold rounded bg-indigo-100 text-indigo-700\">
                                    ";
            // line 39
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["lesson"], "subject", [], "any", false, false, false, 39), "html", null, true);
            yield "
                                </span>
                            </td>
                            <td class=\"p-4\">
                                <div class=\"flex text-yellow-400\">
                                    ";
            // line 44
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(range(1, CoreExtension::getAttribute($this->env, $this->source, $context["lesson"], "difficulty", [], "any", false, false, false, 44)));
            foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                yield "★";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['i'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 45
            yield "                                    ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["lesson"], "difficulty", [], "any", false, false, false, 45) < 5)) {
                // line 46
                yield "                                        ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(range((CoreExtension::getAttribute($this->env, $this->source, $context["lesson"], "difficulty", [], "any", false, false, false, 46) + 1), 5));
                foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                    yield "<span class=\"text-gray-200\">★</span>";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['i'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 47
                yield "                                    ";
            }
            // line 48
            yield "                                </div>
                            </td>
                            <td class=\"p-4 text-right space-x-2\">
                                <a href=\"";
            // line 51
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["lesson"], "id", [], "any", false, false, false, 51)]), "html", null, true);
            yield "\" class=\"text-indigo-600 hover:text-indigo-800 font-bold text-sm\">View</a>
                                <a href=\"";
            // line 52
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["lesson"], "id", [], "any", false, false, false, 52)]), "html", null, true);
            yield "\" class=\"text-gray-600 hover:text-black font-bold text-sm\">Edit</a>
                            </td>
                        </tr>
                    ";
            $context['_iterated'] = true;
        }
        // line 55
        if (!$context['_iterated']) {
            // line 56
            yield "                        <tr>
                            <td colspan=\"5\" class=\"p-8 text-center text-muted\">No lessons found.</td>
                        </tr>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['lesson'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 60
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
        return "admin/lessons.html.twig";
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
        return array (  214 => 60,  205 => 56,  203 => 55,  195 => 52,  191 => 51,  186 => 48,  183 => 47,  173 => 46,  170 => 45,  161 => 44,  153 => 39,  147 => 36,  143 => 35,  140 => 34,  135 => 33,  114 => 15,  104 => 8,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base.html.twig' %}

{% block title %}Manage Lessons{% endblock %}

{% block body %}
    <div class=\"mb-6 flex justify-between items-center\">
        <div class=\"flex items-center gap-4\">
            <a href=\"{{ path('admin_dashboard') }}\" class=\"btn-ghost text-sm font-bold uppercase\" style=\"border:none;\">
                ← Back
            </a>
            <div>
                <h1 class=\"font-bold text-2xl mb-1\">Lesson Management</h1>
            </div>
        </div>
        <a href=\"{{ path('lesson_new') }}\" class=\"btn-primary\">
            <span>📚</span> New Lesson
        </a>
    </div>

    <div class=\"bg-white border-2 border-black rounded-lg overflow-hidden shadow-brutal\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full text-left border-collapse\">
                <thead class=\"bg-gray-50 border-b-2 border-black\">
                    <tr>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">ID</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Title</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Subject</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Difficulty</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider text-right\">Actions</th>
                    </tr>
                </thead>
                <tbody class=\"divide-y divide-gray-200\">
                    {% for lesson in lessons %}
                        <tr class=\"hover:bg-gray-50 transition-colors\">
                            <td class=\"p-4 text-sm font-mono text-muted\">#{{ lesson.id }}</td>
                            <td class=\"p-4 font-bold\">{{ lesson.title }}</td>
                            <td class=\"p-4\">
                                <span class=\"px-2 py-1 text-xs font-bold rounded bg-indigo-100 text-indigo-700\">
                                    {{ lesson.subject }}
                                </span>
                            </td>
                            <td class=\"p-4\">
                                <div class=\"flex text-yellow-400\">
                                    {% for i in 1..lesson.difficulty %}★{% endfor %}
                                    {% if lesson.difficulty < 5 %}
                                        {% for i in lesson.difficulty+1..5 %}<span class=\"text-gray-200\">★</span>{% endfor %}
                                    {% endif %}
                                </div>
                            </td>
                            <td class=\"p-4 text-right space-x-2\">
                                <a href=\"{{ path('lesson_show', {'id': lesson.id}) }}\" class=\"text-indigo-600 hover:text-indigo-800 font-bold text-sm\">View</a>
                                <a href=\"{{ path('lesson_edit', {'id': lesson.id}) }}\" class=\"text-gray-600 hover:text-black font-bold text-sm\">Edit</a>
                            </td>
                        </tr>
                    {% else %}
                        <tr>
                            <td colspan=\"5\" class=\"p-8 text-center text-muted\">No lessons found.</td>
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>
    </div>
{% endblock %}
", "admin/lessons.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\admin\\lessons.html.twig");
    }
}
