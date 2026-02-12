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

/* admin/reports.html.twig */
class __TwigTemplate_1f3518fa93e98e8d22c6ed543960eedf extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/reports.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/reports.html.twig"));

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

        yield "Performance Reports";
        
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
            <h1 class=\"font-bold text-2xl mb-1\">Global Performance Reports</h1>
        </div>
    </div>

    <div class=\"bg-white border-2 border-black rounded-lg overflow-hidden shadow-brutal\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full text-left border-collapse\">
                <thead class=\"bg-gray-50 border-b-2 border-black\">
                    <tr>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Student</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Lesson</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Score</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Status</th>
                    </tr>
                </thead>
                <tbody class=\"divide-y divide-gray-200\">
                    ";
        // line 24
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["reports"]) || array_key_exists("reports", $context) ? $context["reports"] : (function () { throw new RuntimeError('Variable "reports" does not exist.', 24, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["report"]) {
            // line 25
            yield "                        <tr class=\"hover:bg-gray-50 transition-colors\">
                            <td class=\"p-4\">
                                <div class=\"font-bold\">";
            // line 27
            yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["report"], "student", [], "any", false, true, false, 27), "user", [], "any", false, true, false, 27), "name", [], "any", true, true, false, 27) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["report"], "student", [], "any", false, false, false, 27), "user", [], "any", false, false, false, 27), "name", [], "any", false, false, false, 27)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["report"], "student", [], "any", false, false, false, 27), "user", [], "any", false, false, false, 27), "name", [], "any", false, false, false, 27), "html", null, true)) : ("Unknown Student"));
            yield "</div>
                                <div class=\"text-xs text-muted\">Grade: ";
            // line 28
            yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["report"], "student", [], "any", false, true, false, 28), "grade", [], "any", true, true, false, 28) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["report"], "student", [], "any", false, false, false, 28), "grade", [], "any", false, false, false, 28)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["report"], "student", [], "any", false, false, false, 28), "grade", [], "any", false, false, false, 28), "html", null, true)) : ("N/A"));
            yield "</div>
                            </td>
                            <td class=\"p-4\">";
            // line 30
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["report"], "lesson", [], "any", false, false, false, 30), "title", [], "any", false, false, false, 30), "html", null, true);
            yield "</td>
                            <td class=\"p-4\">
                                ";
            // line 32
            if ((($tmp =  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["report"], "quizScore", [], "any", false, false, false, 32))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 33
                yield "                                    <span class=\"font-bold ";
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["report"], "quizScore", [], "any", false, false, false, 33) >= 80)) ? ("text-green-600") : ("text-orange-600"));
                yield "\">
                                        ";
                // line 34
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["report"], "quizScore", [], "any", false, false, false, 34), "html", null, true);
                yield "%
                                    </span>
                                ";
            } else {
                // line 37
                yield "                                    <span class=\"text-muted\">-</span>
                                ";
            }
            // line 39
            yield "                            </td>
                            <td class=\"p-4\">
                                ";
            // line 41
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["report"], "masteryStatus", [], "any", false, false, false, 41) == "MASTERED")) {
                // line 42
                yield "                                    <span class=\"px-2 py-1 text-xs font-bold rounded bg-green-100 text-green-700\">MASTERED</span>
                                ";
            } else {
                // line 44
                yield "                                    <span class=\"px-2 py-1 text-xs font-bold rounded bg-orange-100 text-orange-700\">IN PROGRESS</span>
                                ";
            }
            // line 46
            yield "                            </td>
                        </tr>
                    ";
            $context['_iterated'] = true;
        }
        // line 48
        if (!$context['_iterated']) {
            // line 49
            yield "                        <tr>
                            <td colspan=\"4\" class=\"p-8 text-center text-muted\">No performance reports found yet.</td>
                        </tr>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['report'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 53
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
        return "admin/reports.html.twig";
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
        return array (  191 => 53,  182 => 49,  180 => 48,  174 => 46,  170 => 44,  166 => 42,  164 => 41,  160 => 39,  156 => 37,  150 => 34,  145 => 33,  143 => 32,  138 => 30,  133 => 28,  129 => 27,  125 => 25,  120 => 24,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base.html.twig' %}

{% block title %}Performance Reports{% endblock %}

{% block body %}
    <div class=\"mb-6 flex justify-between items-center\">
        <div>
            <h1 class=\"font-bold text-2xl mb-1\">Global Performance Reports</h1>
        </div>
    </div>

    <div class=\"bg-white border-2 border-black rounded-lg overflow-hidden shadow-brutal\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full text-left border-collapse\">
                <thead class=\"bg-gray-50 border-b-2 border-black\">
                    <tr>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Student</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Lesson</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Score</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Status</th>
                    </tr>
                </thead>
                <tbody class=\"divide-y divide-gray-200\">
                    {% for report in reports %}
                        <tr class=\"hover:bg-gray-50 transition-colors\">
                            <td class=\"p-4\">
                                <div class=\"font-bold\">{{ report.student.user.name ?? 'Unknown Student' }}</div>
                                <div class=\"text-xs text-muted\">Grade: {{ report.student.grade ?? 'N/A' }}</div>
                            </td>
                            <td class=\"p-4\">{{ report.lesson.title }}</td>
                            <td class=\"p-4\">
                                {% if report.quizScore is not null %}
                                    <span class=\"font-bold {{ report.quizScore >= 80 ? 'text-green-600' : 'text-orange-600' }}\">
                                        {{ report.quizScore }}%
                                    </span>
                                {% else %}
                                    <span class=\"text-muted\">-</span>
                                {% endif %}
                            </td>
                            <td class=\"p-4\">
                                {% if report.masteryStatus == 'MASTERED' %}
                                    <span class=\"px-2 py-1 text-xs font-bold rounded bg-green-100 text-green-700\">MASTERED</span>
                                {% else %}
                                    <span class=\"px-2 py-1 text-xs font-bold rounded bg-orange-100 text-orange-700\">IN PROGRESS</span>
                                {% endif %}
                            </td>
                        </tr>
                    {% else %}
                        <tr>
                            <td colspan=\"4\" class=\"p-8 text-center text-muted\">No performance reports found yet.</td>
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>
    </div>
{% endblock %}
", "admin/reports.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\admin\\reports.html.twig");
    }
}
