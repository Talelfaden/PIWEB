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

/* admin/user_form.html.twig */
class __TwigTemplate_c5e41344e98d7a3c6460124b9cf28207 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/user_form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/user_form.html.twig"));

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

        yield "Create User";
        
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
        yield "    <div class=\"max-w-2xl mx-auto\">
        <div class=\"mb-6 flex justify-between items-center\">
            <div>
                <a href=\"";
        // line 9
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_users");
        yield "\" class=\"text-sm text-muted hover:text-primary mb-2 inline-block\">← Back to Users</a>
                <h1 class=\"font-bold text-2xl\">Create New User</h1>
            </div>
            <a href=\"";
        // line 12
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_dashboard");
        yield "\" class=\"btn-ghost text-xs border-2 border-black shadow-brutal px-3 py-1 flex items-center gap-2\">
                🏠 Back to Dashboard
            </a>
        </div>

        <div class=\"card p-6 bg-white\">
            ";
        // line 18
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 18, $this->source); })()), 'form_start');
        yield "
                
                ";
        // line 20
        if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 20, $this->source); })()), "vars", [], "any", false, false, false, 20), "valid", [], "any", false, false, false, 20)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 21
            yield "                    <div class=\"mb-4 p-4 bg-red-100 border-2 border-red-400 text-red-700 font-bold rounded\">
                        ";
            // line 22
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 22, $this->source); })()), 'errors');
            yield "
                    </div>
                ";
        }
        // line 25
        yield "                <div class=\"mb-4\">
                    ";
        // line 26
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 26, $this->source); })()), "name", [], "any", false, false, false, 26), 'label', ["label_attr" => ["class" => "block font-bold mb-1 text-sm"]]);
        yield "
                    ";
        // line 27
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 27, $this->source); })()), "name", [], "any", false, false, false, 27), 'widget', ["attr" => ["class" => "w-full p-2 border-2 border-gray-200 rounded focus:border-black outline-none transition-colors"]]);
        yield "
                    ";
        // line 28
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 28, $this->source); })()), "name", [], "any", false, false, false, 28), 'errors');
        yield "
                </div>

                <div class=\"mb-4\">
                    ";
        // line 32
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 32, $this->source); })()), "email", [], "any", false, false, false, 32), 'label', ["label_attr" => ["class" => "block font-bold mb-1 text-sm"]]);
        yield "
                    ";
        // line 33
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 33, $this->source); })()), "email", [], "any", false, false, false, 33), 'widget', ["attr" => ["class" => "w-full p-2 border-2 border-gray-200 rounded focus:border-black outline-none transition-colors"]]);
        yield "
                    ";
        // line 34
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 34, $this->source); })()), "email", [], "any", false, false, false, 34), 'errors');
        yield "
                </div>

                <div class=\"grid md:grid-cols-2 gap-4 mb-6\">
                    <div>
                        ";
        // line 39
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 39, $this->source); })()), "plainPassword", [], "any", false, false, false, 39), 'label', ["label_attr" => ["class" => "block font-bold mb-1 text-sm"]]);
        yield "
                        ";
        // line 40
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 40, $this->source); })()), "plainPassword", [], "any", false, false, false, 40), 'widget', ["attr" => ["class" => "w-full p-2 border-2 border-gray-200 rounded focus:border-black outline-none transition-colors"]]);
        yield "
                        ";
        // line 41
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 41, $this->source); })()), "plainPassword", [], "any", false, false, false, 41), 'errors');
        yield "
                        <div class=\"text-xs text-muted mt-1\">";
        // line 42
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 42, $this->source); })()), "plainPassword", [], "any", false, false, false, 42), 'help');
        yield "</div>
                    </div>
                    <div>
                        ";
        // line 45
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 45, $this->source); })()), "role", [], "any", false, false, false, 45), 'label', ["label_attr" => ["class" => "block font-bold mb-1 text-sm"]]);
        yield "
                        ";
        // line 46
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 46, $this->source); })()), "role", [], "any", false, false, false, 46), 'widget', ["attr" => ["class" => "w-full p-2 border-2 border-gray-200 rounded focus:border-black outline-none transition-colors"]]);
        yield "
                        ";
        // line 47
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 47, $this->source); })()), "role", [], "any", false, false, false, 47), 'errors');
        yield "
                    </div>
                </div>

                <div class=\"flex justify-end gap-3 pt-4 border-t\">
                    <a href=\"";
        // line 52
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_users");
        yield "\" class=\"btn-ghost px-4 py-2 rounded\">Cancel</a>
                    <button class=\"btn-primary\">Create User</button>
                </div>

            ";
        // line 56
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 56, $this->source); })()), 'form_end');
        yield "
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
        return "admin/user_form.html.twig";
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
        return array (  211 => 56,  204 => 52,  196 => 47,  192 => 46,  188 => 45,  182 => 42,  178 => 41,  174 => 40,  170 => 39,  162 => 34,  158 => 33,  154 => 32,  147 => 28,  143 => 27,  139 => 26,  136 => 25,  130 => 22,  127 => 21,  125 => 20,  120 => 18,  111 => 12,  105 => 9,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base.html.twig' %}

{% block title %}Create User{% endblock %}

{% block body %}
    <div class=\"max-w-2xl mx-auto\">
        <div class=\"mb-6 flex justify-between items-center\">
            <div>
                <a href=\"{{ path('admin_users') }}\" class=\"text-sm text-muted hover:text-primary mb-2 inline-block\">← Back to Users</a>
                <h1 class=\"font-bold text-2xl\">Create New User</h1>
            </div>
            <a href=\"{{ path('admin_dashboard') }}\" class=\"btn-ghost text-xs border-2 border-black shadow-brutal px-3 py-1 flex items-center gap-2\">
                🏠 Back to Dashboard
            </a>
        </div>

        <div class=\"card p-6 bg-white\">
            {{ form_start(form) }}
                
                {% if not form.vars.valid %}
                    <div class=\"mb-4 p-4 bg-red-100 border-2 border-red-400 text-red-700 font-bold rounded\">
                        {{ form_errors(form) }}
                    </div>
                {% endif %}
                <div class=\"mb-4\">
                    {{ form_label(form.name, null, {'label_attr': {'class': 'block font-bold mb-1 text-sm'}}) }}
                    {{ form_widget(form.name, {'attr': {'class': 'w-full p-2 border-2 border-gray-200 rounded focus:border-black outline-none transition-colors'}}) }}
                    {{ form_errors(form.name) }}
                </div>

                <div class=\"mb-4\">
                    {{ form_label(form.email, null, {'label_attr': {'class': 'block font-bold mb-1 text-sm'}}) }}
                    {{ form_widget(form.email, {'attr': {'class': 'w-full p-2 border-2 border-gray-200 rounded focus:border-black outline-none transition-colors'}}) }}
                    {{ form_errors(form.email) }}
                </div>

                <div class=\"grid md:grid-cols-2 gap-4 mb-6\">
                    <div>
                        {{ form_label(form.plainPassword, null, {'label_attr': {'class': 'block font-bold mb-1 text-sm'}}) }}
                        {{ form_widget(form.plainPassword, {'attr': {'class': 'w-full p-2 border-2 border-gray-200 rounded focus:border-black outline-none transition-colors'}}) }}
                        {{ form_errors(form.plainPassword) }}
                        <div class=\"text-xs text-muted mt-1\">{{ form_help(form.plainPassword) }}</div>
                    </div>
                    <div>
                        {{ form_label(form.role, null, {'label_attr': {'class': 'block font-bold mb-1 text-sm'}}) }}
                        {{ form_widget(form.role, {'attr': {'class': 'w-full p-2 border-2 border-gray-200 rounded focus:border-black outline-none transition-colors'}}) }}
                        {{ form_errors(form.role) }}
                    </div>
                </div>

                <div class=\"flex justify-end gap-3 pt-4 border-t\">
                    <a href=\"{{ path('admin_users') }}\" class=\"btn-ghost px-4 py-2 rounded\">Cancel</a>
                    <button class=\"btn-primary\">Create User</button>
                </div>

            {{ form_end(form) }}
        </div>
    </div>
{% endblock %}
", "admin/user_form.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\admin\\user_form.html.twig");
    }
}
