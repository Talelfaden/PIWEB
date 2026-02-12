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

/* admin/quiz_show.html.twig */
class __TwigTemplate_0aec1daa2841f013c80c1b549dc58ce9 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/quiz_show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/quiz_show.html.twig"));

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

        yield "Quiz Details";
        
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
            <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_quizzes");
        yield "\" class=\"text-sm text-muted hover:text-primary mb-2 inline-block\">← Back to Quizzes</a>
            <h1 class=\"font-bold text-2xl\">Quiz Details</h1>
        </div>
        <div class=\"flex gap-2\">
            <span class=\"px-3 py-1 bg-gray-100 rounded-full text-sm font-bold\">ID: #";
        // line 12
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["quiz"]) || array_key_exists("quiz", $context) ? $context["quiz"] : (function () { throw new RuntimeError('Variable "quiz" does not exist.', 12, $this->source); })()), "id", [], "any", false, false, false, 12), "html", null, true);
        yield "</span>
            <span class=\"px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm font-bold\">Lesson: ";
        // line 13
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["quiz"]) || array_key_exists("quiz", $context) ? $context["quiz"] : (function () { throw new RuntimeError('Variable "quiz" does not exist.', 13, $this->source); })()), "lesson", [], "any", false, false, false, 13), "title", [], "any", false, false, false, 13), "html", null, true);
        yield "</span>
        </div>
    </div>

    <!-- Questions List -->
    <div class=\"space-y-6\">
        ";
        // line 19
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["quiz"]) || array_key_exists("quiz", $context) ? $context["quiz"] : (function () { throw new RuntimeError('Variable "quiz" does not exist.', 19, $this->source); })()), "questions", [], "any", false, false, false, 19));
        $context['_iterated'] = false;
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
        foreach ($context['_seq'] as $context["_key"] => $context["question"]) {
            // line 20
            yield "            <div class=\"card p-6 bg-white\">
                <div class=\"flex items-start gap-4\">
                    <div class=\"w-8 h-8 rounded-full bg-black text-white flex items-center justify-center font-bold flex-shrink-0\">
                        ";
            // line 23
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 23), "html", null, true);
            yield "
                    </div>
                    <div class=\"flex-1\">
                        <h3 class=\"font-bold text-lg mb-4\">";
            // line 26
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["question"], "text", [], "any", false, false, false, 26), "html", null, true);
            yield "</h3>
                        
                        <div class=\"grid md:grid-cols-2 gap-4\">
                            <div class=\"bg-gray-50 p-4 rounded border\">
                                <span class=\"text-xs uppercase font-bold text-muted block mb-2\">Options</span>
                                <div class=\"font-mono text-sm whitespace-pre-wrap\">";
            // line 31
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["question"], "options", [], "any", false, false, false, 31), "html", null, true);
            yield "</div>
                            </div>
                            <div class=\"bg-green-50 p-4 rounded border border-green-200\">
                                <span class=\"text-xs uppercase font-bold text-green-700 block mb-2\">Correct Answer</span>
                                <div class=\"font-bold text-green-800\">";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["question"], "correctAnswer", [], "any", false, false, false, 35), "html", null, true);
            yield "</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        ";
            $context['_iterated'] = true;
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        // line 41
        if (!$context['_iterated']) {
            // line 42
            yield "            <div class=\"p-12 text-center border-2 border-dashed border-gray-300 rounded-lg\">
                <p class=\"text-muted\">No questions found in this quiz.</p>
            </div>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['question'], $context['_parent'], $context['_iterated'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 46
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
        return "admin/quiz_show.html.twig";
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
        return array (  198 => 46,  189 => 42,  187 => 41,  168 => 35,  161 => 31,  153 => 26,  147 => 23,  142 => 20,  124 => 19,  115 => 13,  111 => 12,  104 => 8,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base.html.twig' %}

{% block title %}Quiz Details{% endblock %}

{% block body %}
    <div class=\"mb-6 flex justify-between items-center\">
        <div>
            <a href=\"{{ path('admin_quizzes') }}\" class=\"text-sm text-muted hover:text-primary mb-2 inline-block\">← Back to Quizzes</a>
            <h1 class=\"font-bold text-2xl\">Quiz Details</h1>
        </div>
        <div class=\"flex gap-2\">
            <span class=\"px-3 py-1 bg-gray-100 rounded-full text-sm font-bold\">ID: #{{ quiz.id }}</span>
            <span class=\"px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm font-bold\">Lesson: {{ quiz.lesson.title }}</span>
        </div>
    </div>

    <!-- Questions List -->
    <div class=\"space-y-6\">
        {% for question in quiz.questions %}
            <div class=\"card p-6 bg-white\">
                <div class=\"flex items-start gap-4\">
                    <div class=\"w-8 h-8 rounded-full bg-black text-white flex items-center justify-center font-bold flex-shrink-0\">
                        {{ loop.index }}
                    </div>
                    <div class=\"flex-1\">
                        <h3 class=\"font-bold text-lg mb-4\">{{ question.text }}</h3>
                        
                        <div class=\"grid md:grid-cols-2 gap-4\">
                            <div class=\"bg-gray-50 p-4 rounded border\">
                                <span class=\"text-xs uppercase font-bold text-muted block mb-2\">Options</span>
                                <div class=\"font-mono text-sm whitespace-pre-wrap\">{{ question.options }}</div>
                            </div>
                            <div class=\"bg-green-50 p-4 rounded border border-green-200\">
                                <span class=\"text-xs uppercase font-bold text-green-700 block mb-2\">Correct Answer</span>
                                <div class=\"font-bold text-green-800\">{{ question.correctAnswer }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        {% else %}
            <div class=\"p-12 text-center border-2 border-dashed border-gray-300 rounded-lg\">
                <p class=\"text-muted\">No questions found in this quiz.</p>
            </div>
        {% endfor %}
    </div>
{% endblock %}
", "admin/quiz_show.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\admin\\quiz_show.html.twig");
    }
}
