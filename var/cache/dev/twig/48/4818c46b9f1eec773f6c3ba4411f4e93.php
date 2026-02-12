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

/* admin/quizzes.html.twig */
class __TwigTemplate_176f94df8683d7bb2dfde21a4b5944d9 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/quizzes.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/quizzes.html.twig"));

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

        yield "Manage Quizzes";
        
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
            <h1 class=\"font-bold text-2xl mb-1\">Quizzes Management</h1>
        </div>
    </div>

    <div class=\"bg-white border-2 border-black rounded-lg overflow-hidden shadow-brutal\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full text-left border-collapse\">
                <thead class=\"bg-gray-50 border-b-2 border-black\">
                    <tr>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">ID</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Lesson</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Difficulty</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider text-right\">Questions</th>
                    </tr>
                </thead>
                <tbody class=\"divide-y divide-gray-200\">
                    ";
        // line 24
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["quizzes"]) || array_key_exists("quizzes", $context) ? $context["quizzes"] : (function () { throw new RuntimeError('Variable "quizzes" does not exist.', 24, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["quiz"]) {
            // line 25
            yield "                        <tr class=\"hover:bg-gray-50 transition-colors\">
                            <td class=\"p-4 text-sm font-mono text-muted\">#";
            // line 26
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["quiz"], "id", [], "any", false, false, false, 26), "html", null, true);
            yield "</td>
                            <td class=\"p-4\">
                                <span class=\"font-bold\">";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["quiz"], "lesson", [], "any", false, false, false, 28), "title", [], "any", false, false, false, 28), "html", null, true);
            yield "</span>
                                <div class=\"text-xs text-muted\">";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["quiz"], "lesson", [], "any", false, false, false, 29), "subject", [], "any", false, false, false, 29), "html", null, true);
            yield "</div>
                            </td>
                            <td class=\"p-4\">
                                <span class=\"px-2 py-1 rounded text-xs font-bold 
                                    ";
            // line 33
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["quiz"], "difficulty", [], "any", false, false, false, 33) <= 2)) ? ("bg-green-100 text-green-700") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["quiz"], "difficulty", [], "any", false, false, false, 33) >= 4)) ? ("bg-red-100 text-red-700") : ("bg-yellow-100 text-yellow-700"))));
            yield "\">
                                    Level ";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["quiz"], "difficulty", [], "any", false, false, false, 34), "html", null, true);
            yield "
                                </span>
                            </td>
                            <td class=\"p-4 text-right\">
                                <span class=\"font-mono mr-4\">";
            // line 38
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["quiz"], "questions", [], "any", false, false, false, 38)), "html", null, true);
            yield " Qs</span>
                                <a href=\"";
            // line 39
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_quiz_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["quiz"], "id", [], "any", false, false, false, 39)]), "html", null, true);
            yield "\" class=\"btn-ghost px-3 py-1 text-sm rounded\">View</a>
                            </td>
                        </tr>
                    ";
            $context['_iterated'] = true;
        }
        // line 42
        if (!$context['_iterated']) {
            // line 43
            yield "                        <tr>
                            <td colspan=\"4\" class=\"p-8 text-center text-muted\">No quizzes found.</td>
                        </tr>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['quiz'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 47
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
        return "admin/quizzes.html.twig";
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
        return array (  178 => 47,  169 => 43,  167 => 42,  159 => 39,  155 => 38,  148 => 34,  144 => 33,  137 => 29,  133 => 28,  128 => 26,  125 => 25,  120 => 24,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base.html.twig' %}

{% block title %}Manage Quizzes{% endblock %}

{% block body %}
    <div class=\"mb-6 flex justify-between items-center\">
        <div>
            <h1 class=\"font-bold text-2xl mb-1\">Quizzes Management</h1>
        </div>
    </div>

    <div class=\"bg-white border-2 border-black rounded-lg overflow-hidden shadow-brutal\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full text-left border-collapse\">
                <thead class=\"bg-gray-50 border-b-2 border-black\">
                    <tr>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">ID</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Lesson</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Difficulty</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider text-right\">Questions</th>
                    </tr>
                </thead>
                <tbody class=\"divide-y divide-gray-200\">
                    {% for quiz in quizzes %}
                        <tr class=\"hover:bg-gray-50 transition-colors\">
                            <td class=\"p-4 text-sm font-mono text-muted\">#{{ quiz.id }}</td>
                            <td class=\"p-4\">
                                <span class=\"font-bold\">{{ quiz.lesson.title }}</span>
                                <div class=\"text-xs text-muted\">{{ quiz.lesson.subject }}</div>
                            </td>
                            <td class=\"p-4\">
                                <span class=\"px-2 py-1 rounded text-xs font-bold 
                                    {{ quiz.difficulty <= 2 ? 'bg-green-100 text-green-700' : (quiz.difficulty >= 4 ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}\">
                                    Level {{ quiz.difficulty }}
                                </span>
                            </td>
                            <td class=\"p-4 text-right\">
                                <span class=\"font-mono mr-4\">{{ quiz.questions|length }} Qs</span>
                                <a href=\"{{ path('admin_quiz_show', {'id': quiz.id}) }}\" class=\"btn-ghost px-3 py-1 text-sm rounded\">View</a>
                            </td>
                        </tr>
                    {% else %}
                        <tr>
                            <td colspan=\"4\" class=\"p-8 text-center text-muted\">No quizzes found.</td>
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>
    </div>
{% endblock %}
", "admin/quizzes.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\admin\\quizzes.html.twig");
    }
}
