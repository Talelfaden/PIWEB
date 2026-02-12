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

/* security/login.html.twig */
class __TwigTemplate_812301513f62e507b56dfea126727653 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/login.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/login.html.twig"));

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

        yield "Login - StudyCompanion+";
        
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
                Welcome <span class=\"text-indigo-600\">Back</span>
            </h2>
            <p class=\"mt-2 text-sm text-gray-600\">
                Log in to access your customized learning space.
            </p>
        </div>

        <div class=\"card p-8 bg-white border-4 border-black shadow-brutal animate-slide-up\">
            <form action=\"";
        // line 18
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
        yield "\" method=\"post\">
                ";
        // line 19
        if ((($tmp = (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 19, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 20
            yield "                    <div class=\"mb-4 p-4 bg-red-100 border-2 border-red-400 text-red-700 font-bold\">
                        ";
            // line 21
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 21, $this->source); })()), "messageKey", [], "any", false, false, false, 21), CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 21, $this->source); })()), "messageData", [], "any", false, false, false, 21), "security"), "html", null, true);
            yield "
                    </div>
                ";
        }
        // line 24
        yield "
                <input type=\"hidden\" name=\"_csrf_token\" value=\"";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("authenticate"), "html", null, true);
        yield "\">

                <div class=\"space-y-6\">
                    <div>
                        <label for=\"inputEmail\" class=\"block text-sm font-bold text-gray-700 uppercase tracking-tight\">Email Address</label>
                        <input type=\"email\" value=\"";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["last_username"]) || array_key_exists("last_username", $context) ? $context["last_username"] : (function () { throw new RuntimeError('Variable "last_username" does not exist.', 30, $this->source); })()), "html", null, true);
        yield "\" name=\"_username\" id=\"inputEmail\" class=\"mt-1 block w-full px-4 py-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-indigo-600 transition-colors\" autocomplete=\"email\" required autofocus>
                    </div>

                    <div>
                        <label for=\"inputPassword\" class=\"block text-sm font-bold text-gray-700 uppercase tracking-tight\">Password</label>
                        <input type=\"password\" name=\"_password\" id=\"inputPassword\" class=\"mt-1 block w-full px-4 py-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-indigo-600 transition-colors\" autocomplete=\"current-password\" required>
                    </div>

                    <div class=\"flex items-center justify-between\">
                        <div class=\"flex items-center\">
                            <input id=\"remember_me\" name=\"_remember_me\" type=\"checkbox\" class=\"h-4 w-4 text-indigo-600 focus:ring-black border-2 border-black rounded-none\">
                            <label for=\"remember_me\" class=\"ml-2 block text-sm text-gray-900 font-medium\">
                                Remember me
                            </label>
                        </div>
                    </div>

                    <div>
                        <button type=\"submit\" class=\"w-full btn border-4 border-black bg-indigo-600 text-white hover:bg-black hover:text-white transform transition-transform hover:-translate-y-1 active:translate-y-0 shadow-brutal flex items-center justify-center gap-2 py-4\">
                            <span>🚀</span> Sign In
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <p class=\"text-center text-sm text-gray-600 mt-8\">
            Don't have an account? 
            <a href=\"";
        // line 58
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register");
        yield "\" class=\"font-bold text-indigo-600 underline decoration-2 underline-offset-4 hover:bg-yellow-300 transition-colors px-1\">Sign up here</a>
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
        return "security/login.html.twig";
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
        return array (  171 => 58,  140 => 30,  132 => 25,  129 => 24,  123 => 21,  120 => 20,  118 => 19,  114 => 18,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Login - StudyCompanion+{% endblock %}

{% block body %}
<div class=\"min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8\">
    <div class=\"max-w-md w-full space-y-8\">
        <div class=\"text-center\">
            <h2 class=\"mt-6 text-4xl font-extrabold text-gray-900 font-display\">
                Welcome <span class=\"text-indigo-600\">Back</span>
            </h2>
            <p class=\"mt-2 text-sm text-gray-600\">
                Log in to access your customized learning space.
            </p>
        </div>

        <div class=\"card p-8 bg-white border-4 border-black shadow-brutal animate-slide-up\">
            <form action=\"{{ path('app_login') }}\" method=\"post\">
                {% if error %}
                    <div class=\"mb-4 p-4 bg-red-100 border-2 border-red-400 text-red-700 font-bold\">
                        {{ error.messageKey|trans(error.messageData, 'security') }}
                    </div>
                {% endif %}

                <input type=\"hidden\" name=\"_csrf_token\" value=\"{{ csrf_token('authenticate') }}\">

                <div class=\"space-y-6\">
                    <div>
                        <label for=\"inputEmail\" class=\"block text-sm font-bold text-gray-700 uppercase tracking-tight\">Email Address</label>
                        <input type=\"email\" value=\"{{ last_username }}\" name=\"_username\" id=\"inputEmail\" class=\"mt-1 block w-full px-4 py-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-indigo-600 transition-colors\" autocomplete=\"email\" required autofocus>
                    </div>

                    <div>
                        <label for=\"inputPassword\" class=\"block text-sm font-bold text-gray-700 uppercase tracking-tight\">Password</label>
                        <input type=\"password\" name=\"_password\" id=\"inputPassword\" class=\"mt-1 block w-full px-4 py-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-indigo-600 transition-colors\" autocomplete=\"current-password\" required>
                    </div>

                    <div class=\"flex items-center justify-between\">
                        <div class=\"flex items-center\">
                            <input id=\"remember_me\" name=\"_remember_me\" type=\"checkbox\" class=\"h-4 w-4 text-indigo-600 focus:ring-black border-2 border-black rounded-none\">
                            <label for=\"remember_me\" class=\"ml-2 block text-sm text-gray-900 font-medium\">
                                Remember me
                            </label>
                        </div>
                    </div>

                    <div>
                        <button type=\"submit\" class=\"w-full btn border-4 border-black bg-indigo-600 text-white hover:bg-black hover:text-white transform transition-transform hover:-translate-y-1 active:translate-y-0 shadow-brutal flex items-center justify-center gap-2 py-4\">
                            <span>🚀</span> Sign In
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <p class=\"text-center text-sm text-gray-600 mt-8\">
            Don't have an account? 
            <a href=\"{{ path('app_register') }}\" class=\"font-bold text-indigo-600 underline decoration-2 underline-offset-4 hover:bg-yellow-300 transition-colors px-1\">Sign up here</a>
        </p>
    </div>
</div>
{% endblock %}
", "security/login.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\security\\login.html.twig");
    }
}
