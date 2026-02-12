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

/* admin/users.html.twig */
class __TwigTemplate_c0dd326354c0542f67f253ca69830968 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/users.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/users.html.twig"));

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

        yield "Manage Users";
        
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
        yield "    <div class=\"mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4\">
        <div class=\"flex items-center gap-4\">
            <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_dashboard");
        yield "\" class=\"btn-ghost text-sm font-bold uppercase\" style=\"border:none;\">
                ← Back
            </a>
            <div>
                <h1 class=\"font-bold text-2xl mb-1\">User Management</h1>
                <p class=\"text-sm text-muted\">Manage system access and roles</p>
            </div>
        </div>
        <a href=\"";
        // line 16
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_user_new");
        yield "\" class=\"btn-primary\">
            <span>👤</span> New User
        </a>
    </div>

    <!-- Advanced Search & Filter -->
    <div class=\"card mb-6 bg-white border-2 border-black shadow-brutal p-4\">
        <form action=\"";
        // line 23
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_users");
        yield "\" method=\"get\" class=\"grid md:grid-cols-4 gap-4 items-end\">
            <div class=\"md:col-span-2\">
                <label class=\"block text-xs font-bold uppercase mb-1\">Search Users</label>
                <input type=\"text\" name=\"q\" value=\"";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["currentTerm"]) || array_key_exists("currentTerm", $context) ? $context["currentTerm"] : (function () { throw new RuntimeError('Variable "currentTerm" does not exist.', 26, $this->source); })()), "html", null, true);
        yield "\" placeholder=\"Name or email...\" 
                       class=\"w-full px-3 py-2 border-2 border-black focus:ring-2 focus:ring-purple-500 outline-none\">
            </div>
            <div>
                <label class=\"block text-xs font-bold uppercase mb-1\">Role</label>
                <select name=\"role\" class=\"w-full px-3 py-2 border-2 border-black outline-none bg-white\">
                    <option value=\"\">All Roles</option>
                    <option value=\"ROLE_STUDENT\" ";
        // line 33
        yield ((((isset($context["currentRole"]) || array_key_exists("currentRole", $context) ? $context["currentRole"] : (function () { throw new RuntimeError('Variable "currentRole" does not exist.', 33, $this->source); })()) == "ROLE_STUDENT")) ? ("selected") : (""));
        yield ">Student</option>
                    <option value=\"ROLE_TEACHER\" ";
        // line 34
        yield ((((isset($context["currentRole"]) || array_key_exists("currentRole", $context) ? $context["currentRole"] : (function () { throw new RuntimeError('Variable "currentRole" does not exist.', 34, $this->source); })()) == "ROLE_TEACHER")) ? ("selected") : (""));
        yield ">Teacher</option>
                    <option value=\"ROLE_ADMIN\" ";
        // line 35
        yield ((((isset($context["currentRole"]) || array_key_exists("currentRole", $context) ? $context["currentRole"] : (function () { throw new RuntimeError('Variable "currentRole" does not exist.', 35, $this->source); })()) == "ROLE_ADMIN")) ? ("selected") : (""));
        yield ">Admin</option>
                </select>
            </div>
            <div>
                <button type=\"submit\" class=\"w-full py-2 bg-black text-white font-bold uppercase hover:bg-gray-800 transition-colors\">
                    Search
                </button>
            </div>
        </form>
    </div>

    <div class=\"bg-white border-2 border-black rounded-lg overflow-hidden shadow-brutal\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full text-left border-collapse\">
                <thead class=\"bg-gray-50 border-b-2 border-black\">
                    <tr>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">ID</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">User</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Role</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider text-right\">Actions</th>
                    </tr>
                </thead>
                <tbody class=\"divide-y divide-gray-200\">
                    ";
        // line 58
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["users"]) || array_key_exists("users", $context) ? $context["users"] : (function () { throw new RuntimeError('Variable "users" does not exist.', 58, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["user"]) {
            // line 59
            yield "                        <tr class=\"hover:bg-gray-50 transition-colors\">
                            <td class=\"p-4 text-sm font-mono text-muted\">#";
            // line 60
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "id", [], "any", false, false, false, 60), "html", null, true);
            yield "</td>
                            <td class=\"p-4\">
                                <div class=\"font-bold\">";
            // line 62
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "name", [], "any", false, false, false, 62), "html", null, true);
            yield "</div>
                                <div class=\"text-xs text-muted\">";
            // line 63
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "email", [], "any", false, false, false, 63), "html", null, true);
            yield "</div>
                            </td>
                            <td class=\"p-4\">
                                <span class=\"px-2 py-1 text-xs font-bold rounded border border-black shadow-sm
                                    ";
            // line 67
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["user"], "role", [], "any", false, false, false, 67) == "ROLE_ADMIN")) {
                yield " bg-purple-100 text-purple-700
                                    ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 68
$context["user"], "role", [], "any", false, false, false, 68) == "ROLE_TEACHER")) {
                yield " bg-pink-100 text-pink-700
                                    ";
            } else {
                // line 69
                yield " bg-blue-100 text-blue-700 ";
            }
            yield "\">
                                    ";
            // line 70
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "role", [], "any", false, false, false, 70), ["ROLE_" => ""]), "html", null, true);
            yield "
                                </span>
                            </td>
                            <td class=\"p-4 text-right\">
                                <form method=\"post\" action=\"";
            // line 74
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_user_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["user"], "id", [], "any", false, false, false, 74)]), "html", null, true);
            yield "\" onsubmit=\"return confirm('Are you sure you want to delete this user?');\" class=\"inline-block\">
                                    <input type=\"hidden\" name=\"_token\" value=\"";
            // line 75
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete" . CoreExtension::getAttribute($this->env, $this->source, $context["user"], "id", [], "any", false, false, false, 75))), "html", null, true);
            yield "\">
                                    <button class=\"text-red-600 hover:text-red-800 font-bold text-sm\">Delete</button>
                                </form>
                            </td>
                        </tr>
                    ";
            $context['_iterated'] = true;
        }
        // line 80
        if (!$context['_iterated']) {
            // line 81
            yield "                        <tr>
                            <td colspan=\"4\" class=\"p-8 text-center text-muted\">No users found.</td>
                        </tr>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['user'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 85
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
        return "admin/users.html.twig";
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
        return array (  245 => 85,  236 => 81,  234 => 80,  224 => 75,  220 => 74,  213 => 70,  208 => 69,  203 => 68,  199 => 67,  192 => 63,  188 => 62,  183 => 60,  180 => 59,  175 => 58,  149 => 35,  145 => 34,  141 => 33,  131 => 26,  125 => 23,  115 => 16,  104 => 8,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base.html.twig' %}

{% block title %}Manage Users{% endblock %}

{% block body %}
    <div class=\"mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4\">
        <div class=\"flex items-center gap-4\">
            <a href=\"{{ path('admin_dashboard') }}\" class=\"btn-ghost text-sm font-bold uppercase\" style=\"border:none;\">
                ← Back
            </a>
            <div>
                <h1 class=\"font-bold text-2xl mb-1\">User Management</h1>
                <p class=\"text-sm text-muted\">Manage system access and roles</p>
            </div>
        </div>
        <a href=\"{{ path('admin_user_new') }}\" class=\"btn-primary\">
            <span>👤</span> New User
        </a>
    </div>

    <!-- Advanced Search & Filter -->
    <div class=\"card mb-6 bg-white border-2 border-black shadow-brutal p-4\">
        <form action=\"{{ path('admin_users') }}\" method=\"get\" class=\"grid md:grid-cols-4 gap-4 items-end\">
            <div class=\"md:col-span-2\">
                <label class=\"block text-xs font-bold uppercase mb-1\">Search Users</label>
                <input type=\"text\" name=\"q\" value=\"{{ currentTerm }}\" placeholder=\"Name or email...\" 
                       class=\"w-full px-3 py-2 border-2 border-black focus:ring-2 focus:ring-purple-500 outline-none\">
            </div>
            <div>
                <label class=\"block text-xs font-bold uppercase mb-1\">Role</label>
                <select name=\"role\" class=\"w-full px-3 py-2 border-2 border-black outline-none bg-white\">
                    <option value=\"\">All Roles</option>
                    <option value=\"ROLE_STUDENT\" {{ currentRole == 'ROLE_STUDENT' ? 'selected' }}>Student</option>
                    <option value=\"ROLE_TEACHER\" {{ currentRole == 'ROLE_TEACHER' ? 'selected' }}>Teacher</option>
                    <option value=\"ROLE_ADMIN\" {{ currentRole == 'ROLE_ADMIN' ? 'selected' }}>Admin</option>
                </select>
            </div>
            <div>
                <button type=\"submit\" class=\"w-full py-2 bg-black text-white font-bold uppercase hover:bg-gray-800 transition-colors\">
                    Search
                </button>
            </div>
        </form>
    </div>

    <div class=\"bg-white border-2 border-black rounded-lg overflow-hidden shadow-brutal\">
        <div class=\"overflow-x-auto\">
            <table class=\"w-full text-left border-collapse\">
                <thead class=\"bg-gray-50 border-b-2 border-black\">
                    <tr>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">ID</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">User</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider\">Role</th>
                        <th class=\"p-4 font-bold text-sm uppercase tracking-wider text-right\">Actions</th>
                    </tr>
                </thead>
                <tbody class=\"divide-y divide-gray-200\">
                    {% for user in users %}
                        <tr class=\"hover:bg-gray-50 transition-colors\">
                            <td class=\"p-4 text-sm font-mono text-muted\">#{{ user.id }}</td>
                            <td class=\"p-4\">
                                <div class=\"font-bold\">{{ user.name }}</div>
                                <div class=\"text-xs text-muted\">{{ user.email }}</div>
                            </td>
                            <td class=\"p-4\">
                                <span class=\"px-2 py-1 text-xs font-bold rounded border border-black shadow-sm
                                    {% if user.role == 'ROLE_ADMIN' %} bg-purple-100 text-purple-700
                                    {% elseif user.role == 'ROLE_TEACHER' %} bg-pink-100 text-pink-700
                                    {% else %} bg-blue-100 text-blue-700 {% endif %}\">
                                    {{ user.role|replace({'ROLE_': ''}) }}
                                </span>
                            </td>
                            <td class=\"p-4 text-right\">
                                <form method=\"post\" action=\"{{ path('admin_user_delete', {'id': user.id}) }}\" onsubmit=\"return confirm('Are you sure you want to delete this user?');\" class=\"inline-block\">
                                    <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('delete' ~ user.id) }}\">
                                    <button class=\"text-red-600 hover:text-red-800 font-bold text-sm\">Delete</button>
                                </form>
                            </td>
                        </tr>
                    {% else %}
                        <tr>
                            <td colspan=\"4\" class=\"p-8 text-center text-muted\">No users found.</td>
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>
    </div>
{% endblock %}
", "admin/users.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\admin\\users.html.twig");
    }
}
