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

/* teacher/index.html.twig */
class __TwigTemplate_d19171facb3a94db3abc374c4bc400d8 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "teacher/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "teacher/index.html.twig"));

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

        yield "Teacher Dashboard - StudyCompanion+";
        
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
        yield "<div class=\"layout-full px-6 py-8\">
    <div class=\"mb-12\">
        <h1 class=\"text-5xl font-black font-display tracking-tight mb-4\">Teacher <span class=\"text-pink-600\">Dashboard</span></h1>
        <p class=\"text-xl text-muted max-w-2xl\">Manage your students, track their progress, and create engaging lessons for your groups.</p>
    </div>

    <div class=\"grid md:grid-cols-3 gap-8\">
        <a href=\"";
        // line 13
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_teacher_groups");
        yield "\" class=\"card bg-yellow-400 p-8 border-4 border-black shadow-brutal hover-lift cursor-pointer block no-underline\">
            <span class=\"text-5xl mb-4 block\">👥</span>
            <h2 class=\"text-2xl font-bold mb-2\">My Groups</h2>
            <p class=\"font-medium text-black/70\">Check in on your assigned student cohorts.</p>
            <div class=\"mt-6 flex justify-end\">
                <span class=\"text-3xl\">→</span>
            </div>
        </a>

        <a href=\"";
        // line 22
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_teacher_lessons");
        yield "\" class=\"card bg-indigo-400 p-8 border-4 border-black shadow-brutal hover-lift cursor-pointer block no-underline\">
            <span class=\"text-5xl mb-4 block\">📚</span>
            <h2 class=\"text-2xl font-bold mb-2\">Manage Lessons</h2>
            <p class=\"font-medium text-black/70\">Create, edit, and curate content for your students.</p>
            <div class=\"mt-6 flex justify-end\">
                <span class=\"text-3xl\">→</span>
            </div>
        </a>

        <a href=\"";
        // line 31
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_teacher_insights");
        yield "\" class=\"card bg-green-400 p-8 border-4 border-black shadow-brutal hover-lift cursor-pointer block no-underline\">
            <span class=\"text-5xl mb-4 block\">📈</span>
            <h2 class=\"text-2xl font-bold mb-2\">Student Insights</h2>
            <p class=\"font-medium text-black/70\">Deep dive into performance metrics and feedback.</p>
            <div class=\"mt-6 flex justify-end\">
                <span class=\"text-3xl\">→</span>
            </div>
        </a>

        <a href=\"";
        // line 40
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_teacher_account");
        yield "\" class=\"card p-8 border-4 border-black shadow-brutal hover-lift cursor-pointer block no-underline\" style=\"background: #fb923c;\">
            <span class=\"text-5xl mb-4 block\">⚙️</span>
            <h2 class=\"text-2xl font-bold mb-2\">Edit Account</h2>
            <p class=\"font-medium text-black/70\">Update your profile, email, and password.</p>
            <div class=\"mt-6 flex justify-end\">
                <span class=\"text-3xl\">→</span>
            </div>
        </a>
    </div>

    <div class=\"mt-12 bg-white card p-8 border-4 border-black shadow-brutal\">
        <h2 class=\"text-2xl font-bold mb-6 flex items-center gap-3\">
             <span class=\"bg-black text-white px-2 py-1\">!</span> Latest Feedback
        </h2>
        ";
        // line 54
        if ((array_key_exists("latestComments", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["latestComments"]) || array_key_exists("latestComments", $context) ? $context["latestComments"] : (function () { throw new RuntimeError('Variable "latestComments" does not exist.', 54, $this->source); })())))) {
            // line 55
            yield "            <div style=\"display: flex; flex-direction: column; gap: 1rem;\">
                ";
            // line 56
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["latestComments"]) || array_key_exists("latestComments", $context) ? $context["latestComments"] : (function () { throw new RuntimeError('Variable "latestComments" does not exist.', 56, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["c"]) {
                // line 57
                yield "                    <div style=\"display: flex; align-items: flex-start; gap: 1rem; padding: 1rem; border: 2px solid #000; box-shadow: 3px 3px 0 #000; background: white;\" class=\"hover-lift\">
                        <div style=\"width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #f43f5e, #fb923c); display: flex; align-items: center; justify-content: center; color: white; font-weight: 800; font-size: 0.9rem; flex-shrink: 0;\">
                            ";
                // line 59
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["c"], "student", [], "any", false, false, false, 59), "user", [], "any", false, false, false, 59), "name", [], "any", false, false, false, 59))), "html", null, true);
                yield "
                        </div>
                        <div style=\"flex: 1; min-width: 0;\">
                            <div style=\"display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.25rem;\">
                                <span style=\"font-weight: 700;\">";
                // line 63
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["c"], "student", [], "any", false, false, false, 63), "user", [], "any", false, false, false, 63), "name", [], "any", false, false, false, 63), "html", null, true);
                yield "</span>
                                <span style=\"font-size: 0.75rem; color: var(--text-muted);\">";
                // line 64
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["c"], "createdAt", [], "any", false, false, false, 64)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "createdAt", [], "any", false, false, false, 64), "M d, Y H:i"), "html", null, true)) : (""));
                yield "</span>
                            </div>
                            <p style=\"margin: 0; font-size: 0.9rem; color: var(--text-muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;\">
                                ";
                // line 67
                yield (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["c"], "content", [], "any", false, false, false, 67)) > 120)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["c"], "content", [], "any", false, false, false, 67), 0, 120) . "…"), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "content", [], "any", false, false, false, 67), "html", null, true)));
                yield "
                            </p>
                        </div>
                    </div>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['c'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 72
            yield "            </div>
            <div style=\"margin-top: 1.5rem; text-align: center;\">
                <a href=\"";
            // line 74
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_teacher_insights");
            yield "\" class=\"btn btn-ghost\" style=\"display: inline-flex; text-decoration: none;\">View All Insights →</a>
            </div>
        ";
        } else {
            // line 77
            yield "            <div class=\"text-muted text-center py-12 border-2 border-dashed border-gray-300\" style=\"border: 2px dashed #d1d5db; padding: 3rem; text-align: center;\">
                <span style=\"font-size: 2.5rem; display: block; margin-bottom: 0.75rem;\">💬</span>
                <p style=\"margin: 0; font-weight: 600;\">No recent comments to show.</p>
                <p style=\"margin: 0.5rem 0 0; font-size: 0.875rem; color: var(--text-muted);\">Visit Student Insights to leave feedback on your students.</p>
                <a href=\"";
            // line 81
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_teacher_insights");
            yield "\" class=\"btn\" style=\"margin-top: 1rem; display: inline-flex; text-decoration: none;\">Go to Insights →</a>
            </div>
        ";
        }
        // line 84
        yield "    </div>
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
        return "teacher/index.html.twig";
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
        return array (  225 => 84,  219 => 81,  213 => 77,  207 => 74,  203 => 72,  192 => 67,  186 => 64,  182 => 63,  175 => 59,  171 => 57,  167 => 56,  164 => 55,  162 => 54,  145 => 40,  133 => 31,  121 => 22,  109 => 13,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Teacher Dashboard - StudyCompanion+{% endblock %}

{% block body %}
<div class=\"layout-full px-6 py-8\">
    <div class=\"mb-12\">
        <h1 class=\"text-5xl font-black font-display tracking-tight mb-4\">Teacher <span class=\"text-pink-600\">Dashboard</span></h1>
        <p class=\"text-xl text-muted max-w-2xl\">Manage your students, track their progress, and create engaging lessons for your groups.</p>
    </div>

    <div class=\"grid md:grid-cols-3 gap-8\">
        <a href=\"{{ path('app_teacher_groups') }}\" class=\"card bg-yellow-400 p-8 border-4 border-black shadow-brutal hover-lift cursor-pointer block no-underline\">
            <span class=\"text-5xl mb-4 block\">👥</span>
            <h2 class=\"text-2xl font-bold mb-2\">My Groups</h2>
            <p class=\"font-medium text-black/70\">Check in on your assigned student cohorts.</p>
            <div class=\"mt-6 flex justify-end\">
                <span class=\"text-3xl\">→</span>
            </div>
        </a>

        <a href=\"{{ path('app_teacher_lessons') }}\" class=\"card bg-indigo-400 p-8 border-4 border-black shadow-brutal hover-lift cursor-pointer block no-underline\">
            <span class=\"text-5xl mb-4 block\">📚</span>
            <h2 class=\"text-2xl font-bold mb-2\">Manage Lessons</h2>
            <p class=\"font-medium text-black/70\">Create, edit, and curate content for your students.</p>
            <div class=\"mt-6 flex justify-end\">
                <span class=\"text-3xl\">→</span>
            </div>
        </a>

        <a href=\"{{ path('app_teacher_insights') }}\" class=\"card bg-green-400 p-8 border-4 border-black shadow-brutal hover-lift cursor-pointer block no-underline\">
            <span class=\"text-5xl mb-4 block\">📈</span>
            <h2 class=\"text-2xl font-bold mb-2\">Student Insights</h2>
            <p class=\"font-medium text-black/70\">Deep dive into performance metrics and feedback.</p>
            <div class=\"mt-6 flex justify-end\">
                <span class=\"text-3xl\">→</span>
            </div>
        </a>

        <a href=\"{{ path('app_teacher_account') }}\" class=\"card p-8 border-4 border-black shadow-brutal hover-lift cursor-pointer block no-underline\" style=\"background: #fb923c;\">
            <span class=\"text-5xl mb-4 block\">⚙️</span>
            <h2 class=\"text-2xl font-bold mb-2\">Edit Account</h2>
            <p class=\"font-medium text-black/70\">Update your profile, email, and password.</p>
            <div class=\"mt-6 flex justify-end\">
                <span class=\"text-3xl\">→</span>
            </div>
        </a>
    </div>

    <div class=\"mt-12 bg-white card p-8 border-4 border-black shadow-brutal\">
        <h2 class=\"text-2xl font-bold mb-6 flex items-center gap-3\">
             <span class=\"bg-black text-white px-2 py-1\">!</span> Latest Feedback
        </h2>
        {% if latestComments is defined and latestComments is not empty %}
            <div style=\"display: flex; flex-direction: column; gap: 1rem;\">
                {% for c in latestComments %}
                    <div style=\"display: flex; align-items: flex-start; gap: 1rem; padding: 1rem; border: 2px solid #000; box-shadow: 3px 3px 0 #000; background: white;\" class=\"hover-lift\">
                        <div style=\"width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #f43f5e, #fb923c); display: flex; align-items: center; justify-content: center; color: white; font-weight: 800; font-size: 0.9rem; flex-shrink: 0;\">
                            {{ c.student.user.name|first|upper }}
                        </div>
                        <div style=\"flex: 1; min-width: 0;\">
                            <div style=\"display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.25rem;\">
                                <span style=\"font-weight: 700;\">{{ c.student.user.name }}</span>
                                <span style=\"font-size: 0.75rem; color: var(--text-muted);\">{{ c.createdAt ? c.createdAt|date('M d, Y H:i') : '' }}</span>
                            </div>
                            <p style=\"margin: 0; font-size: 0.9rem; color: var(--text-muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;\">
                                {{ c.content|length > 120 ? c.content|slice(0, 120) ~ '…' : c.content }}
                            </p>
                        </div>
                    </div>
                {% endfor %}
            </div>
            <div style=\"margin-top: 1.5rem; text-align: center;\">
                <a href=\"{{ path('app_teacher_insights') }}\" class=\"btn btn-ghost\" style=\"display: inline-flex; text-decoration: none;\">View All Insights →</a>
            </div>
        {% else %}
            <div class=\"text-muted text-center py-12 border-2 border-dashed border-gray-300\" style=\"border: 2px dashed #d1d5db; padding: 3rem; text-align: center;\">
                <span style=\"font-size: 2.5rem; display: block; margin-bottom: 0.75rem;\">💬</span>
                <p style=\"margin: 0; font-weight: 600;\">No recent comments to show.</p>
                <p style=\"margin: 0.5rem 0 0; font-size: 0.875rem; color: var(--text-muted);\">Visit Student Insights to leave feedback on your students.</p>
                <a href=\"{{ path('app_teacher_insights') }}\" class=\"btn\" style=\"margin-top: 1rem; display: inline-flex; text-decoration: none;\">Go to Insights →</a>
            </div>
        {% endif %}
    </div>
</div>
{% endblock %}
", "teacher/index.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\teacher\\index.html.twig");
    }
}
