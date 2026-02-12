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

/* teacher/account.html.twig */
class __TwigTemplate_2cb6bca999a8e86bbe8dcf8b480a0a97 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "teacher/account.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "teacher/account.html.twig"));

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

        yield "Edit Account - StudyCompanion+";
        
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
        yield "<div class=\"layout-full px-6 py-8\" style=\"max-width: 800px; margin: 0 auto;\">
    <div class=\"mb-8\">
        <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_teacher_dashboard");
        yield "\" class=\"text-sm font-semibold\" style=\"border:none; color: var(--text-muted); text-decoration: none;\">← Back to Dashboard</a>
        <h1 class=\"text-4xl font-black font-display tracking-tight mb-2\" style=\"margin-top: 1rem;\">
            ⚙️ Edit <span style=\"color: #6366f1;\">Account</span>
        </h1>
        <p class=\"text-muted\" style=\"font-size: 1.1rem;\">Update your personal information and password.</p>
    </div>

    ";
        // line 15
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 15, $this->source); })()), "flashes", ["success"], "method", false, false, false, 15));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 16
            yield "        <div class=\"card p-4 mb-6\" style=\"background-color: #d1fae5; border: 2px solid #065f46; color: #065f46;\">
            ✅ ";
            // line 17
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 20
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 20, $this->source); })()), "flashes", ["error"], "method", false, false, false, 20));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 21
            yield "        <div class=\"card p-4 mb-6\" style=\"background-color: #fee2e2; border: 2px solid #991b1b; color: #991b1b;\">
            ❌ ";
            // line 22
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 25
        yield "
    ";
        // line 27
        yield "    <div class=\"card border-4 border-black shadow-brutal mb-8\" style=\"padding: 0; overflow: hidden;\">
        <div style=\"padding: 1.5rem 2rem; background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); color: white;\">
            <div style=\"display: flex; align-items: center; gap: 1.25rem;\">
                <div style=\"width: 64px; height: 64px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.75rem; font-weight: 800; border: 3px solid rgba(255,255,255,0.5);\">
                    ";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 31, $this->source); })()), "name", [], "any", false, false, false, 31))), "html", null, true);
        yield "
                </div>
                <div>
                    <h2 style=\"font-size: 1.5rem; font-weight: 800; margin: 0;\">";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 34, $this->source); })()), "name", [], "any", false, false, false, 34), "html", null, true);
        yield "</h2>
                    <div style=\"display: flex; align-items: center; gap: 1rem; font-size: 0.9rem; opacity: 0.9; margin-top: 0.25rem;\">
                        <span>📧 ";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 36, $this->source); })()), "email", [], "any", false, false, false, 36), "html", null, true);
        yield "</span>
                        <span style=\"background: rgba(255,255,255,0.25); padding: 0.15rem 0.6rem; border-radius: 2px; font-weight: 700; font-size: 0.75rem; text-transform: uppercase;\">";
        // line 37
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 37, $this->source); })()), "role", [], "any", false, false, false, 37), "html", null, true);
        yield "</span>
                    </div>
                </div>
            </div>
        </div>
        <div style=\"padding: 1rem 2rem; display: flex; gap: 2rem; background: #f9fafb; border-top: 2px solid #000;\">
            ";
        // line 43
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 43, $this->source); })()), "teacherProfile", [], "any", false, false, false, 43)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 44
            yield "                <div style=\"text-align: center; flex: 1;\">
                    <div style=\"font-size: 1.75rem; font-weight: 800;\">";
            // line 45
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 45, $this->source); })()), "teacherProfile", [], "any", false, false, false, 45), "groups", [], "any", false, false, false, 45)), "html", null, true);
            yield "</div>
                    <div style=\"font-size: 0.8rem; color: var(--text-muted); font-weight: 600;\">Groups</div>
                </div>
                <div style=\"width: 2px; background: #e5e7eb;\"></div>
                <div style=\"text-align: center; flex: 1;\">
                    <div style=\"font-size: 1.75rem; font-weight: 800;\">";
            // line 50
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 50, $this->source); })()), "teacherProfile", [], "any", false, false, false, 50), "comments", [], "any", false, false, false, 50)), "html", null, true);
            yield "</div>
                    <div style=\"font-size: 0.8rem; color: var(--text-muted); font-weight: 600;\">Comments</div>
                </div>
                <div style=\"width: 2px; background: #e5e7eb;\"></div>
                <div style=\"text-align: center; flex: 1;\">
                    <div style=\"font-size: 1.75rem; font-weight: 800;\">";
            // line 55
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 55, $this->source); })()), "teacherProfile", [], "any", false, false, false, 55), "createdAt", [], "any", false, false, false, 55)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 55, $this->source); })()), "teacherProfile", [], "any", false, false, false, 55), "createdAt", [], "any", false, false, false, 55), "M Y"), "html", null, true)) : ("—"));
            yield "</div>
                    <div style=\"font-size: 0.8rem; color: var(--text-muted); font-weight: 600;\">Member Since</div>
                </div>
            ";
        }
        // line 59
        yield "        </div>
    </div>

    ";
        // line 63
        yield "    <form method=\"post\" action=\"";
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_teacher_account");
        yield "\">
        <input type=\"hidden\" name=\"_token\" value=\"";
        // line 64
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("teacher_account"), "html", null, true);
        yield "\">
        <input type=\"hidden\" name=\"form_type\" value=\"profile\">

        <div class=\"card border-4 border-black shadow-brutal mb-8\" style=\"padding: 2rem;\">
            <h3 style=\"font-size: 1.25rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;\">
                👤 Personal Information
            </h3>

            <div style=\"display: flex; flex-direction: column; gap: 1.25rem;\">
                <div>
                    <label for=\"name\" style=\"display: block; font-weight: 700; margin-bottom: 0.4rem; font-size: 0.9rem;\">Full Name</label>
                    <input type=\"text\" id=\"name\" name=\"name\" value=\"";
        // line 75
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 75, $this->source); })()), "name", [], "any", false, false, false, 75), "html", null, true);
        yield "\" required
                        style=\"width: 100%; padding: 0.75rem; border: 2px solid #000; font-family: var(--font-body); font-size: 1rem; box-sizing: border-box;\">
                </div>

                <div>
                    <label for=\"email\" style=\"display: block; font-weight: 700; margin-bottom: 0.4rem; font-size: 0.9rem;\">Email Address</label>
                    <input type=\"email\" id=\"email\" name=\"email\" value=\"";
        // line 81
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 81, $this->source); })()), "email", [], "any", false, false, false, 81), "html", null, true);
        yield "\" required
                        style=\"width: 100%; padding: 0.75rem; border: 2px solid #000; font-family: var(--font-body); font-size: 1rem; box-sizing: border-box;\">
                </div>
            </div>

            <div style=\"margin-top: 1.5rem;\">
                <button type=\"submit\" class=\"btn\" style=\"font-weight: 700;\">
                    💾 Save Changes
                </button>
            </div>
        </div>
    </form>

    ";
        // line 95
        yield "    <form method=\"post\" action=\"";
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_teacher_account");
        yield "\">
        <input type=\"hidden\" name=\"_token\" value=\"";
        // line 96
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("teacher_account"), "html", null, true);
        yield "\">
        <input type=\"hidden\" name=\"form_type\" value=\"password\">

        <div class=\"card border-4 border-black shadow-brutal\" style=\"padding: 2rem;\">
            <h3 style=\"font-size: 1.25rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;\">
                🔒 Change Password
            </h3>

            <div style=\"display: flex; flex-direction: column; gap: 1.25rem;\">
                <div>
                    <label for=\"current_password\" style=\"display: block; font-weight: 700; margin-bottom: 0.4rem; font-size: 0.9rem;\">Current Password</label>
                    <input type=\"password\" id=\"current_password\" name=\"current_password\" required
                        style=\"width: 100%; padding: 0.75rem; border: 2px solid #000; font-family: var(--font-body); font-size: 1rem; box-sizing: border-box;\">
                </div>

                <div style=\"display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;\">
                    <div>
                        <label for=\"new_password\" style=\"display: block; font-weight: 700; margin-bottom: 0.4rem; font-size: 0.9rem;\">New Password</label>
                        <input type=\"password\" id=\"new_password\" name=\"new_password\" required minlength=\"8\"
                            style=\"width: 100%; padding: 0.75rem; border: 2px solid #000; font-family: var(--font-body); font-size: 1rem; box-sizing: border-box;\">
                    </div>
                    <div>
                        <label for=\"confirm_password\" style=\"display: block; font-weight: 700; margin-bottom: 0.4rem; font-size: 0.9rem;\">Confirm New Password</label>
                        <input type=\"password\" id=\"confirm_password\" name=\"confirm_password\" required minlength=\"8\"
                            style=\"width: 100%; padding: 0.75rem; border: 2px solid #000; font-family: var(--font-body); font-size: 1rem; box-sizing: border-box;\">
                    </div>
                </div>

                <p style=\"margin: 0; font-size: 0.8rem; color: var(--text-muted);\">Password must be at least 8 characters long.</p>
            </div>

            <div style=\"margin-top: 1.5rem;\">
                <button type=\"submit\" class=\"btn\" style=\"font-weight: 700; background: #ef4444; color: white;\">
                    🔑 Update Password
                </button>
            </div>
        </div>
    </form>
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
        return "teacher/account.html.twig";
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
        return array (  262 => 96,  257 => 95,  241 => 81,  232 => 75,  218 => 64,  213 => 63,  208 => 59,  201 => 55,  193 => 50,  185 => 45,  182 => 44,  180 => 43,  171 => 37,  167 => 36,  162 => 34,  156 => 31,  150 => 27,  147 => 25,  138 => 22,  135 => 21,  130 => 20,  121 => 17,  118 => 16,  114 => 15,  104 => 8,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Edit Account - StudyCompanion+{% endblock %}

{% block body %}
<div class=\"layout-full px-6 py-8\" style=\"max-width: 800px; margin: 0 auto;\">
    <div class=\"mb-8\">
        <a href=\"{{ path('app_teacher_dashboard') }}\" class=\"text-sm font-semibold\" style=\"border:none; color: var(--text-muted); text-decoration: none;\">← Back to Dashboard</a>
        <h1 class=\"text-4xl font-black font-display tracking-tight mb-2\" style=\"margin-top: 1rem;\">
            ⚙️ Edit <span style=\"color: #6366f1;\">Account</span>
        </h1>
        <p class=\"text-muted\" style=\"font-size: 1.1rem;\">Update your personal information and password.</p>
    </div>

    {% for message in app.flashes('success') %}
        <div class=\"card p-4 mb-6\" style=\"background-color: #d1fae5; border: 2px solid #065f46; color: #065f46;\">
            ✅ {{ message }}
        </div>
    {% endfor %}
    {% for message in app.flashes('error') %}
        <div class=\"card p-4 mb-6\" style=\"background-color: #fee2e2; border: 2px solid #991b1b; color: #991b1b;\">
            ❌ {{ message }}
        </div>
    {% endfor %}

    {# Account Overview #}
    <div class=\"card border-4 border-black shadow-brutal mb-8\" style=\"padding: 0; overflow: hidden;\">
        <div style=\"padding: 1.5rem 2rem; background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); color: white;\">
            <div style=\"display: flex; align-items: center; gap: 1.25rem;\">
                <div style=\"width: 64px; height: 64px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.75rem; font-weight: 800; border: 3px solid rgba(255,255,255,0.5);\">
                    {{ user.name|first|upper }}
                </div>
                <div>
                    <h2 style=\"font-size: 1.5rem; font-weight: 800; margin: 0;\">{{ user.name }}</h2>
                    <div style=\"display: flex; align-items: center; gap: 1rem; font-size: 0.9rem; opacity: 0.9; margin-top: 0.25rem;\">
                        <span>📧 {{ user.email }}</span>
                        <span style=\"background: rgba(255,255,255,0.25); padding: 0.15rem 0.6rem; border-radius: 2px; font-weight: 700; font-size: 0.75rem; text-transform: uppercase;\">{{ user.role }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div style=\"padding: 1rem 2rem; display: flex; gap: 2rem; background: #f9fafb; border-top: 2px solid #000;\">
            {% if user.teacherProfile %}
                <div style=\"text-align: center; flex: 1;\">
                    <div style=\"font-size: 1.75rem; font-weight: 800;\">{{ user.teacherProfile.groups|length }}</div>
                    <div style=\"font-size: 0.8rem; color: var(--text-muted); font-weight: 600;\">Groups</div>
                </div>
                <div style=\"width: 2px; background: #e5e7eb;\"></div>
                <div style=\"text-align: center; flex: 1;\">
                    <div style=\"font-size: 1.75rem; font-weight: 800;\">{{ user.teacherProfile.comments|length }}</div>
                    <div style=\"font-size: 0.8rem; color: var(--text-muted); font-weight: 600;\">Comments</div>
                </div>
                <div style=\"width: 2px; background: #e5e7eb;\"></div>
                <div style=\"text-align: center; flex: 1;\">
                    <div style=\"font-size: 1.75rem; font-weight: 800;\">{{ user.teacherProfile.createdAt ? user.teacherProfile.createdAt|date('M Y') : '—' }}</div>
                    <div style=\"font-size: 0.8rem; color: var(--text-muted); font-weight: 600;\">Member Since</div>
                </div>
            {% endif %}
        </div>
    </div>

    {# Personal Information Form #}
    <form method=\"post\" action=\"{{ path('app_teacher_account') }}\">
        <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('teacher_account') }}\">
        <input type=\"hidden\" name=\"form_type\" value=\"profile\">

        <div class=\"card border-4 border-black shadow-brutal mb-8\" style=\"padding: 2rem;\">
            <h3 style=\"font-size: 1.25rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;\">
                👤 Personal Information
            </h3>

            <div style=\"display: flex; flex-direction: column; gap: 1.25rem;\">
                <div>
                    <label for=\"name\" style=\"display: block; font-weight: 700; margin-bottom: 0.4rem; font-size: 0.9rem;\">Full Name</label>
                    <input type=\"text\" id=\"name\" name=\"name\" value=\"{{ user.name }}\" required
                        style=\"width: 100%; padding: 0.75rem; border: 2px solid #000; font-family: var(--font-body); font-size: 1rem; box-sizing: border-box;\">
                </div>

                <div>
                    <label for=\"email\" style=\"display: block; font-weight: 700; margin-bottom: 0.4rem; font-size: 0.9rem;\">Email Address</label>
                    <input type=\"email\" id=\"email\" name=\"email\" value=\"{{ user.email }}\" required
                        style=\"width: 100%; padding: 0.75rem; border: 2px solid #000; font-family: var(--font-body); font-size: 1rem; box-sizing: border-box;\">
                </div>
            </div>

            <div style=\"margin-top: 1.5rem;\">
                <button type=\"submit\" class=\"btn\" style=\"font-weight: 700;\">
                    💾 Save Changes
                </button>
            </div>
        </div>
    </form>

    {# Password Change Form #}
    <form method=\"post\" action=\"{{ path('app_teacher_account') }}\">
        <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('teacher_account') }}\">
        <input type=\"hidden\" name=\"form_type\" value=\"password\">

        <div class=\"card border-4 border-black shadow-brutal\" style=\"padding: 2rem;\">
            <h3 style=\"font-size: 1.25rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;\">
                🔒 Change Password
            </h3>

            <div style=\"display: flex; flex-direction: column; gap: 1.25rem;\">
                <div>
                    <label for=\"current_password\" style=\"display: block; font-weight: 700; margin-bottom: 0.4rem; font-size: 0.9rem;\">Current Password</label>
                    <input type=\"password\" id=\"current_password\" name=\"current_password\" required
                        style=\"width: 100%; padding: 0.75rem; border: 2px solid #000; font-family: var(--font-body); font-size: 1rem; box-sizing: border-box;\">
                </div>

                <div style=\"display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;\">
                    <div>
                        <label for=\"new_password\" style=\"display: block; font-weight: 700; margin-bottom: 0.4rem; font-size: 0.9rem;\">New Password</label>
                        <input type=\"password\" id=\"new_password\" name=\"new_password\" required minlength=\"8\"
                            style=\"width: 100%; padding: 0.75rem; border: 2px solid #000; font-family: var(--font-body); font-size: 1rem; box-sizing: border-box;\">
                    </div>
                    <div>
                        <label for=\"confirm_password\" style=\"display: block; font-weight: 700; margin-bottom: 0.4rem; font-size: 0.9rem;\">Confirm New Password</label>
                        <input type=\"password\" id=\"confirm_password\" name=\"confirm_password\" required minlength=\"8\"
                            style=\"width: 100%; padding: 0.75rem; border: 2px solid #000; font-family: var(--font-body); font-size: 1rem; box-sizing: border-box;\">
                    </div>
                </div>

                <p style=\"margin: 0; font-size: 0.8rem; color: var(--text-muted);\">Password must be at least 8 characters long.</p>
            </div>

            <div style=\"margin-top: 1.5rem;\">
                <button type=\"submit\" class=\"btn\" style=\"font-weight: 700; background: #ef4444; color: white;\">
                    🔑 Update Password
                </button>
            </div>
        </div>
    </form>
</div>
{% endblock %}
", "teacher/account.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\teacher\\account.html.twig");
    }
}
