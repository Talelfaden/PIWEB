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

/* student/index.html.twig */
class __TwigTemplate_ec5b63fb6314cea951e86c7ac3225ee9 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "student/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "student/index.html.twig"));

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

        yield "Student Dashboard - StudyCompanion+";
        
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
    <div class=\"mb-12 flex justify-between items-end\">
        <div>
            <h1 class=\"text-5xl font-black font-display tracking-tight mb-4\">Hello, <span class=\"text-indigo-600\">Student</span>!</h1>
            <p class=\"text-xl text-muted max-w-2xl\">Ready to continue your AI-powered learning journey today?</p>
        </div>
        <div class=\"bg-indigo-600 text-white p-4 font-bold border-4 border-black shadow-brutal transform rotate-3 hidden md:block\">
            Level 1 Explorer
        </div>
    </div>

    <div class=\"grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12\">
        <div class=\"card p-6 bg-white border-2 border-black shadow-brutal flex flex-col items-center gap-4 hover-lift\">
            <span class=\"text-4xl\">📚</span>
            <span class=\"font-bold text-sm tracking-tighter uppercase\">Resume Lesson</span>
        </div>
        <div class=\"card p-6 bg-white border-2 border-black shadow-brutal flex flex-col items-center gap-4 hover-lift\">
            <span class=\"text-4xl\">📝</span>
            <span class=\"font-bold text-sm tracking-tighter uppercase\">Next Quiz</span>
        </div>
        <!-- AI Study Assistant Card -->
        <div class=\"card p-6 bg-indigo-50 border-4 border-black shadow-brutal flex flex-col gap-4\">
            <div class=\"flex items-center gap-3\">
                <span class=\"text-3xl\">🤖</span>
                <div>
                    <h3 class=\"font-black text-xl leading-none\">Smart Assistant</h3>
                    <p class=\"text-xs font-bold uppercase tracking-wider text-indigo-600\">Educational Fact of the Day</p>
                </div>
            </div>
            <div class=\"p-4 bg-white border-2 border-black rounded-xl\">
                <p class=\"text-sm font-medium italic\">\"";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["eduFact"]) || array_key_exists("eduFact", $context) ? $context["eduFact"] : (function () { throw new RuntimeError('Variable "eduFact" does not exist.', 36, $this->source); })()), "html", null, true);
        yield "\"</p>
            </div>
            <div class=\"flex gap-2\">
                <span class=\"px-2 py-1 bg-indigo-200 border-2 border-black text-[10px] font-black uppercase\">Real-time API</span>
                <span class=\"px-2 py-1 bg-indigo-200 border-2 border-black text-[10px] font-black uppercase\">AI Powered</span>
            </div>
        </div>
        <a href=\"";
        // line 43
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_new");
        yield "\" class=\"card p-6 bg-white border-2 border-black shadow-brutal flex flex-col items-center gap-4 hover-lift\">
            <span class=\"text-4xl\">➕</span>
            <span class=\"font-bold text-sm tracking-tighter uppercase\">Add Lesson</span>
        </a>
        <div class=\"card p-6 bg-white border-2 border-black shadow-brutal flex flex-col items-center gap-4 hover-lift\">
            <span class=\"text-4xl\">🔥</span>
            <span class=\"font-bold text-sm tracking-tighter uppercase\">5 Day Streak</span>
        </div>
    </div>

    <div class=\"grid lg:grid-cols-3 gap-8\">
        <div class=\"lg:col-span-2 space-y-8\">
            <h2 class=\"text-3xl font-black font-display\">My <span class=\"bg-indigo-600 text-white px-2\">Lessons</span></h2>
            <div class=\"grid md:grid-cols-2 gap-6\">
                ";
        // line 57
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["lessons"]) || array_key_exists("lessons", $context) ? $context["lessons"] : (function () { throw new RuntimeError('Variable "lessons" does not exist.', 57, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["lesson"]) {
            // line 58
            yield "                    <div class=\"card p-6 bg-white border-4 border-black shadow-brutal\">
                        <div class=\"h-40 bg-gray-100 mb-4 border-2 border-black flex items-center justify-center\">
                            <span class=\"text-4xl\">📄</span>
                        </div>
                        <h3 class=\"font-bold text-xl mb-1\">";
            // line 62
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["lesson"], "title", [], "any", false, false, false, 62), "html", null, true);
            yield "</h3>
                        <p class=\"text-xs font-bold uppercase text-indigo-600 mb-2\">";
            // line 63
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["lesson"], "subject", [], "any", false, false, false, 63), "html", null, true);
            yield "</p>
                        <p class=\"text-sm text-muted mb-4\">Difficulty: ";
            // line 64
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["lesson"], "difficulty", [], "any", false, false, false, 64), "html", null, true);
            yield "/5</p>
                        <a href=\"";
            // line 65
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["lesson"], "id", [], "any", false, false, false, 65)]), "html", null, true);
            yield "\" class=\"w-full py-2 bg-black text-white font-bold text-center block\">VIEW</a>
                    </div>
                ";
            $context['_iterated'] = true;
        }
        // line 67
        if (!$context['_iterated']) {
            // line 68
            yield "                    <div class=\"col-span-2 card p-12 bg-gray-50 border-4 border-dashed border-gray-300 text-center\">
                        <p class=\"text-muted font-bold\">You haven't added any lessons yet.</p>
                        <a href=\"";
            // line 70
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_new");
            yield "\" class=\"text-indigo-600 underline font-bold mt-2 inline-block\">Upload your first lesson</a>
                    </div>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['lesson'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 73
        yield "            </div>
        </div>
        <div class=\"space-y-8\">
            <h2 class=\"text-3xl font-black font-display\">My <span class=\"text-orange-600\">Progress</span></h2>
            <div class=\"card p-6 bg-white border-4 border-black shadow-brutal\">
                <div class=\"space-y-4\">
                    <div>
                        <div class=\"flex justify-between text-sm font-bold mb-1\">
                            <span>Python Basics</span>
                            <span>80%</span>
                        </div>
                        <div class=\"h-4 border-2 border-black bg-gray-100\">
                            <div class=\"h-full bg-indigo-600\" style=\"width: 80%\"></div>
                        </div>
                    </div>
                    <div>
                        <div class=\"flex justify-between text-sm font-bold mb-1\">
                            <span>NLP Specialist</span>
                            <span>15%</span>
                        </div>
                        <div class=\"h-4 border-2 border-black bg-gray-100\">
                            <div class=\"h-full bg-pink-600\" style=\"width: 15%\"></div>
                        </div>
                    </div>
                </div>
            </div>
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
        return "student/index.html.twig";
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
        return array (  204 => 73,  195 => 70,  191 => 68,  189 => 67,  182 => 65,  178 => 64,  174 => 63,  170 => 62,  164 => 58,  159 => 57,  142 => 43,  132 => 36,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Student Dashboard - StudyCompanion+{% endblock %}

{% block body %}
<div class=\"layout-full px-6 py-8\">
    <div class=\"mb-12 flex justify-between items-end\">
        <div>
            <h1 class=\"text-5xl font-black font-display tracking-tight mb-4\">Hello, <span class=\"text-indigo-600\">Student</span>!</h1>
            <p class=\"text-xl text-muted max-w-2xl\">Ready to continue your AI-powered learning journey today?</p>
        </div>
        <div class=\"bg-indigo-600 text-white p-4 font-bold border-4 border-black shadow-brutal transform rotate-3 hidden md:block\">
            Level 1 Explorer
        </div>
    </div>

    <div class=\"grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12\">
        <div class=\"card p-6 bg-white border-2 border-black shadow-brutal flex flex-col items-center gap-4 hover-lift\">
            <span class=\"text-4xl\">📚</span>
            <span class=\"font-bold text-sm tracking-tighter uppercase\">Resume Lesson</span>
        </div>
        <div class=\"card p-6 bg-white border-2 border-black shadow-brutal flex flex-col items-center gap-4 hover-lift\">
            <span class=\"text-4xl\">📝</span>
            <span class=\"font-bold text-sm tracking-tighter uppercase\">Next Quiz</span>
        </div>
        <!-- AI Study Assistant Card -->
        <div class=\"card p-6 bg-indigo-50 border-4 border-black shadow-brutal flex flex-col gap-4\">
            <div class=\"flex items-center gap-3\">
                <span class=\"text-3xl\">🤖</span>
                <div>
                    <h3 class=\"font-black text-xl leading-none\">Smart Assistant</h3>
                    <p class=\"text-xs font-bold uppercase tracking-wider text-indigo-600\">Educational Fact of the Day</p>
                </div>
            </div>
            <div class=\"p-4 bg-white border-2 border-black rounded-xl\">
                <p class=\"text-sm font-medium italic\">\"{{ eduFact }}\"</p>
            </div>
            <div class=\"flex gap-2\">
                <span class=\"px-2 py-1 bg-indigo-200 border-2 border-black text-[10px] font-black uppercase\">Real-time API</span>
                <span class=\"px-2 py-1 bg-indigo-200 border-2 border-black text-[10px] font-black uppercase\">AI Powered</span>
            </div>
        </div>
        <a href=\"{{ path('lesson_new') }}\" class=\"card p-6 bg-white border-2 border-black shadow-brutal flex flex-col items-center gap-4 hover-lift\">
            <span class=\"text-4xl\">➕</span>
            <span class=\"font-bold text-sm tracking-tighter uppercase\">Add Lesson</span>
        </a>
        <div class=\"card p-6 bg-white border-2 border-black shadow-brutal flex flex-col items-center gap-4 hover-lift\">
            <span class=\"text-4xl\">🔥</span>
            <span class=\"font-bold text-sm tracking-tighter uppercase\">5 Day Streak</span>
        </div>
    </div>

    <div class=\"grid lg:grid-cols-3 gap-8\">
        <div class=\"lg:col-span-2 space-y-8\">
            <h2 class=\"text-3xl font-black font-display\">My <span class=\"bg-indigo-600 text-white px-2\">Lessons</span></h2>
            <div class=\"grid md:grid-cols-2 gap-6\">
                {% for lesson in lessons %}
                    <div class=\"card p-6 bg-white border-4 border-black shadow-brutal\">
                        <div class=\"h-40 bg-gray-100 mb-4 border-2 border-black flex items-center justify-center\">
                            <span class=\"text-4xl\">📄</span>
                        </div>
                        <h3 class=\"font-bold text-xl mb-1\">{{ lesson.title }}</h3>
                        <p class=\"text-xs font-bold uppercase text-indigo-600 mb-2\">{{ lesson.subject }}</p>
                        <p class=\"text-sm text-muted mb-4\">Difficulty: {{ lesson.difficulty }}/5</p>
                        <a href=\"{{ path('lesson_show', {'id': lesson.id}) }}\" class=\"w-full py-2 bg-black text-white font-bold text-center block\">VIEW</a>
                    </div>
                {% else %}
                    <div class=\"col-span-2 card p-12 bg-gray-50 border-4 border-dashed border-gray-300 text-center\">
                        <p class=\"text-muted font-bold\">You haven't added any lessons yet.</p>
                        <a href=\"{{ path('lesson_new') }}\" class=\"text-indigo-600 underline font-bold mt-2 inline-block\">Upload your first lesson</a>
                    </div>
                {% endfor %}
            </div>
        </div>
        <div class=\"space-y-8\">
            <h2 class=\"text-3xl font-black font-display\">My <span class=\"text-orange-600\">Progress</span></h2>
            <div class=\"card p-6 bg-white border-4 border-black shadow-brutal\">
                <div class=\"space-y-4\">
                    <div>
                        <div class=\"flex justify-between text-sm font-bold mb-1\">
                            <span>Python Basics</span>
                            <span>80%</span>
                        </div>
                        <div class=\"h-4 border-2 border-black bg-gray-100\">
                            <div class=\"h-full bg-indigo-600\" style=\"width: 80%\"></div>
                        </div>
                    </div>
                    <div>
                        <div class=\"flex justify-between text-sm font-bold mb-1\">
                            <span>NLP Specialist</span>
                            <span>15%</span>
                        </div>
                        <div class=\"h-4 border-2 border-black bg-gray-100\">
                            <div class=\"h-full bg-pink-600\" style=\"width: 15%\"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}
", "student/index.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\student\\index.html.twig");
    }
}
