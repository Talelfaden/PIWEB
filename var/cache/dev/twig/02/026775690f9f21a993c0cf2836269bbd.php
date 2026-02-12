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

/* registration/register.html.twig */
class __TwigTemplate_7c9ab99f26c2df7aaed1939e5b8dd18d extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/register.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/register.html.twig"));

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

        yield "Register - StudyCompanion+";
        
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
        yield "<div class=\"min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8\">
    <div class=\"max-w-md w-full space-y-8\">
        <div class=\"text-center\">
            <h2 class=\"mt-6 text-4xl font-extrabold text-gray-900 font-display\">
                Level <span class=\"text-indigo-600\">Up</span>
            </h2>
            <p class=\"mt-2 text-sm text-gray-600\">
                Create your account and start your learning adventure.
            </p>
        </div>

        <div class=\"card p-8 bg-white border-4 border-black shadow-brutal animate-slide-up\">
            ";
        // line 18
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 18, $this->source); })()), 'form_start');
        yield "
                <div class=\"space-y-6\">
                    <div>
                        ";
        // line 21
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 21, $this->source); })()), "name", [], "any", false, false, false, 21), 'label', ["label_attr" => ["class" => "block text-sm font-bold text-gray-700 uppercase tracking-tight"]]);
        yield "
                        ";
        // line 22
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 22, $this->source); })()), "name", [], "any", false, false, false, 22), 'widget', ["attr" => ["class" => "mt-1 block w-full px-4 py-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-indigo-600 transition-colors"]]);
        yield "
                        ";
        // line 23
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 23, $this->source); })()), "name", [], "any", false, false, false, 23), 'errors');
        yield "
                    </div>

                    <div>
                        ";
        // line 27
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 27, $this->source); })()), "email", [], "any", false, false, false, 27), 'label', ["label_attr" => ["class" => "block text-sm font-bold text-gray-700 uppercase tracking-tight"]]);
        yield "
                        ";
        // line 28
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 28, $this->source); })()), "email", [], "any", false, false, false, 28), 'widget', ["attr" => ["class" => "mt-1 block w-full px-4 py-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-indigo-600 transition-colors"]]);
        yield "
                        ";
        // line 29
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 29, $this->source); })()), "email", [], "any", false, false, false, 29), 'errors');
        yield "
                    </div>

                    <div>
                         ";
        // line 33
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 33, $this->source); })()), "role", [], "any", false, false, false, 33), 'label', ["label_attr" => ["class" => "block text-sm font-bold text-gray-700 uppercase tracking-tight mb-2"]]);
        yield "
                         <div class=\"grid grid-cols-2 gap-4\">
                            ";
        // line 35
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 35, $this->source); })()), "role", [], "any", false, false, false, 35));
        foreach ($context['_seq'] as $context["_key"] => $context["child"]) {
            // line 36
            yield "                                <div class=\"relative\">
                                    ";
            // line 37
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock($context["child"], 'widget', ["attr" => ["class" => "peer absolute opacity-0 w-0 h-0"]]);
            yield "
                                    <label for=\"";
            // line 38
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 38), "id", [], "any", false, false, false, 38), "html", null, true);
            yield "\" class=\"flex items-center justify-center p-3 border-2 border-black cursor-pointer hover:bg-indigo-50 transition-colors peer-checked:bg-indigo-600 peer-checked:text-white font-bold h-full\">
                                        ";
            // line 39
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 39), "label", [], "any", false, false, false, 39), "html", null, true);
            yield "
                                    </label>
                                </div>
                            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['child'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 43
        yield "                         </div>
                         ";
        // line 44
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 44, $this->source); })()), "role", [], "any", false, false, false, 44), 'errors');
        yield "
                    </div>

                    <div>
                        ";
        // line 48
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 48, $this->source); })()), "plainPassword", [], "any", false, false, false, 48), 'label', ["label_attr" => ["class" => "block text-sm font-bold text-gray-700 uppercase tracking-tight"]]);
        yield "
                        ";
        // line 49
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 49, $this->source); })()), "plainPassword", [], "any", false, false, false, 49), 'widget', ["attr" => ["class" => "mt-1 block w-full px-4 py-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-indigo-600 transition-colors"]]);
        yield "
                        ";
        // line 50
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 50, $this->source); })()), "plainPassword", [], "any", false, false, false, 50), 'errors');
        yield "
                    </div>

                    <div>
                        <button type=\"submit\" class=\"w-full btn border-4 border-black bg-indigo-600 text-white hover:bg-black hover:text-white transform transition-transform hover:-translate-y-1 active:translate-y-0 shadow-brutal flex items-center justify-center gap-2 py-4\">
                            <span>✨</span> Create Account
                        </button>
                    </div>
                </div>
            ";
        // line 59
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 59, $this->source); })()), 'form_end');
        yield "
        </div>

        <p class=\"text-center text-sm text-gray-600 mt-8\">
            Already have an account? 
            <a href=\"";
        // line 64
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
        yield "\" class=\"font-bold text-indigo-600 underline decoration-2 underline-offset-4 hover:bg-yellow-300 transition-colors px-1\">Sign in instead</a>
        </p>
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
        return "registration/register.html.twig";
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
        return array (  218 => 64,  210 => 59,  198 => 50,  194 => 49,  190 => 48,  183 => 44,  180 => 43,  170 => 39,  166 => 38,  162 => 37,  159 => 36,  155 => 35,  150 => 33,  143 => 29,  139 => 28,  135 => 27,  128 => 23,  124 => 22,  120 => 21,  114 => 18,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Register - StudyCompanion+{% endblock %}

{% block body %}
<div class=\"min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8\">
    <div class=\"max-w-md w-full space-y-8\">
        <div class=\"text-center\">
            <h2 class=\"mt-6 text-4xl font-extrabold text-gray-900 font-display\">
                Level <span class=\"text-indigo-600\">Up</span>
            </h2>
            <p class=\"mt-2 text-sm text-gray-600\">
                Create your account and start your learning adventure.
            </p>
        </div>

        <div class=\"card p-8 bg-white border-4 border-black shadow-brutal animate-slide-up\">
            {{ form_start(registrationForm) }}
                <div class=\"space-y-6\">
                    <div>
                        {{ form_label(registrationForm.name, null, {'label_attr': {'class': 'block text-sm font-bold text-gray-700 uppercase tracking-tight'}}) }}
                        {{ form_widget(registrationForm.name, {'attr': {'class': 'mt-1 block w-full px-4 py-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-indigo-600 transition-colors'}}) }}
                        {{ form_errors(registrationForm.name) }}
                    </div>

                    <div>
                        {{ form_label(registrationForm.email, null, {'label_attr': {'class': 'block text-sm font-bold text-gray-700 uppercase tracking-tight'}}) }}
                        {{ form_widget(registrationForm.email, {'attr': {'class': 'mt-1 block w-full px-4 py-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-indigo-600 transition-colors'}}) }}
                        {{ form_errors(registrationForm.email) }}
                    </div>

                    <div>
                         {{ form_label(registrationForm.role, null, {'label_attr': {'class': 'block text-sm font-bold text-gray-700 uppercase tracking-tight mb-2'}}) }}
                         <div class=\"grid grid-cols-2 gap-4\">
                            {% for child in registrationForm.role %}
                                <div class=\"relative\">
                                    {{ form_widget(child, {'attr': {'class': 'peer absolute opacity-0 w-0 h-0'}}) }}
                                    <label for=\"{{ child.vars.id }}\" class=\"flex items-center justify-center p-3 border-2 border-black cursor-pointer hover:bg-indigo-50 transition-colors peer-checked:bg-indigo-600 peer-checked:text-white font-bold h-full\">
                                        {{ child.vars.label }}
                                    </label>
                                </div>
                            {% endfor %}
                         </div>
                         {{ form_errors(registrationForm.role) }}
                    </div>

                    <div>
                        {{ form_label(registrationForm.plainPassword, null, {'label_attr': {'class': 'block text-sm font-bold text-gray-700 uppercase tracking-tight'}}) }}
                        {{ form_widget(registrationForm.plainPassword, {'attr': {'class': 'mt-1 block w-full px-4 py-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-indigo-600 transition-colors'}}) }}
                        {{ form_errors(registrationForm.plainPassword) }}
                    </div>

                    <div>
                        <button type=\"submit\" class=\"w-full btn border-4 border-black bg-indigo-600 text-white hover:bg-black hover:text-white transform transition-transform hover:-translate-y-1 active:translate-y-0 shadow-brutal flex items-center justify-center gap-2 py-4\">
                            <span>✨</span> Create Account
                        </button>
                    </div>
                </div>
            {{ form_end(registrationForm) }}
        </div>

        <p class=\"text-center text-sm text-gray-600 mt-8\">
            Already have an account? 
            <a href=\"{{ path('app_login') }}\" class=\"font-bold text-indigo-600 underline decoration-2 underline-offset-4 hover:bg-yellow-300 transition-colors px-1\">Sign in instead</a>
        </p>
    </div>
</div>
{% endblock %}
", "registration/register.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\registration\\register.html.twig");
    }
}
