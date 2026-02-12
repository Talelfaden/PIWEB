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

/* admin/index.html.twig */
class __TwigTemplate_68a9f0c5aa465ca7f32d3c0054e35404 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/index.html.twig"));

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

        yield "Admin Dashboard";
        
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
        yield "    <div class=\"mb-6\">
        <h1 class=\"font-bold text-3xl mb-2\">Admin Dashboard</h1>
        <p class=\"text-muted\">Platform Overview & Management</p>
    </div>

    <!-- Stats Grid -->
    <div class=\"grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8\">
        <div class=\"card p-4 hover-lift transition-transform shadow-brutal bg-white\">
            <div class=\"flex justify-between items-start mb-2\">
                <span class=\"text-2xl\">👤</span>
                <a href=\"";
        // line 16
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_users");
        yield "\" class=\"text-xs font-bold text-indigo-600 hover:underline\">VIEW ALL</a>
            </div>
            <div class=\"text-sm text-muted mb-1\">Total Users</div>
            <div class=\"text-2xl font-bold\">";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 19, $this->source); })()), "users", [], "any", false, false, false, 19), "html", null, true);
        yield "</div>
        </div>
        <div class=\"card p-4 hover-lift transition-transform shadow-brutal bg-white\">
            <div class=\"flex justify-between items-start mb-2\">
                <span class=\"text-2xl\">🎓</span>
                <span class=\"text-xs font-bold text-indigo-600\">STUDENTS</span>
            </div>
            <div class=\"text-sm text-muted mb-1\">Students</div>
            <div class=\"text-2xl font-bold text-indigo-600\">";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 27, $this->source); })()), "students", [], "any", false, false, false, 27), "html", null, true);
        yield "</div>
        </div>
        <div class=\"card p-4 hover-lift transition-transform shadow-brutal bg-white\">
            <div class=\"flex justify-between items-start mb-2\">
                <span class=\"text-2xl\">👨‍🏫</span>
                <span class=\"text-xs font-bold text-pink-600\">TEACHERS</span>
            </div>
            <div class=\"text-sm text-muted mb-1\">Teachers</div>
            <div class=\"text-2xl font-bold text-pink-600\">";
        // line 35
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 35, $this->source); })()), "teachers", [], "any", false, false, false, 35), "html", null, true);
        yield "</div>
        </div>
        <div class=\"card p-4 hover-lift transition-transform shadow-brutal bg-white\">
             <div class=\"flex justify-between items-start mb-2\">
                <span class=\"text-2xl\">📚</span>
                <a href=\"";
        // line 40
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_lessons");
        yield "\" class=\"text-xs font-bold text-orange-600 hover:underline\">VIEW ALL</a>
            </div>
            <div class=\"text-sm text-muted mb-1\">Lessons</div>
            <div class=\"text-2xl font-bold text-orange-600\">";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 43, $this->source); })()), "lessons", [], "any", false, false, false, 43), "html", null, true);
        yield "</div>
        </div>
        <div class=\"card p-4 hover-lift transition-transform shadow-brutal bg-white\">
            <div class=\"flex justify-between items-start mb-2\">
                <span class=\"text-2xl\">📝</span>
                <a href=\"";
        // line 48
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_quizzes");
        yield "\" class=\"text-xs font-bold text-teal-600 hover:underline\">VIEW ALL</a>
            </div>
            <div class=\"text-sm text-muted mb-1\">Quizzes</div>
            <div class=\"text-2xl font-bold text-teal-600\">";
        // line 51
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 51, $this->source); })()), "quizzes", [], "any", false, false, false, 51), "html", null, true);
        yield "</div>
        </div>
        <div class=\"card p-4 hover-lift transition-transform shadow-brutal bg-white\">
            <div class=\"flex justify-between items-start mb-2\">
                <span class=\"text-2xl\">⭐</span>
                <span class=\"text-xs font-bold text-purple-600\">AVERAGE</span>
            </div>
            <div class=\"text-sm text-muted mb-1\">Avg Score</div>
            <div class=\"text-2xl font-bold text-purple-600\">";
        // line 59
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 59, $this->source); })()), "avgScore", [], "any", false, false, false, 59), "html", null, true);
        yield "%</div>
        </div>
    </div>

    <div class=\"grid lg:grid-cols-2 gap-8\">
        <!-- Dashboard Left Col: Activity & Feedback -->
        <div class=\"space-y-8\">
            <!-- Recent Activity -->
            <div>
                <h3 class=\"font-bold text-xl mb-4 flex items-center gap-2\">
                    <span>🔔</span> Recent Activity
                </h3>
                <div class=\"card p-6 bg-white shadow-brutal border-2 border-black\">
                    <div class=\"space-y-4\">
                        ";
        // line 73
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["recent"]) || array_key_exists("recent", $context) ? $context["recent"] : (function () { throw new RuntimeError('Variable "recent" does not exist.', 73, $this->source); })()), "users", [], "any", false, false, false, 73));
        foreach ($context['_seq'] as $context["_key"] => $context["user"]) {
            // line 74
            yield "                            <div class=\"flex items-center justify-between border-b pb-2 last:border-0 last:pb-0\">
                                <div class=\"flex items-center gap-3\">
                                    <div class=\"w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-sm font-bold border border-black\">
                                        ";
            // line 77
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["user"], "name", [], "any", false, false, false, 77), 0, 1), "html", null, true);
            yield "
                                    </div>
                                    <div class=\"flex flex-col\">
                                        <span class=\"font-bold text-sm leading-none\">";
            // line 80
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "name", [], "any", false, false, false, 80), "html", null, true);
            yield "</span>
                                        <span class=\"text-xs text-muted\">User joined</span>
                                    </div>
                                </div>
                                <span class=\"text-[10px] font-bold px-2 py-0.5 border border-black rounded bg-gray-100 uppercase\">";
            // line 84
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "role", [], "any", false, false, false, 84), ["ROLE_" => ""]), "html", null, true);
            yield "</span>
                            </div>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['user'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 87
        yield "                    </div>
                </div>
            </div>

            <!-- Latest Feedback -->
            <div>
                <h2 class=\"font-bold text-xl mb-4 flex items-center gap-2\">
                    <span>💬</span> Latest Feedback
                </h2>
                <div class=\"card p-6 bg-white shadow-brutal border-2 border-black\">
                    <div class=\"space-y-4\">
                        ";
        // line 98
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["recent"]) || array_key_exists("recent", $context) ? $context["recent"] : (function () { throw new RuntimeError('Variable "recent" does not exist.', 98, $this->source); })()), "comments", [], "any", false, false, false, 98));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["comment"]) {
            // line 99
            yield "                            <div class=\"border-l-4 border-black pl-4 py-1\">
                                <p class=\"text-sm italic mb-1\">\"";
            // line 100
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["comment"], "content", [], "any", false, false, false, 100), 0, 80), "html", null, true);
            yield "...\"</p>
                                <div class=\"flex justify-between items-center\">
                                    <span class=\"text-xs font-bold\">";
            // line 102
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["comment"], "teacher", [], "any", false, false, false, 102), "user", [], "any", false, false, false, 102), "name", [], "any", false, false, false, 102), "html", null, true);
            yield "</span>
                                    <span class=\"text-[10px] text-muted\">";
            // line 103
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["comment"], "createdAt", [], "any", false, false, false, 103), "M d"), "html", null, true);
            yield "</span>
                                </div>
                            </div>
                        ";
            $context['_iterated'] = true;
        }
        // line 106
        if (!$context['_iterated']) {
            // line 107
            yield "                            <p class=\"text-sm text-muted\">No recent feedback.</p>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['comment'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 109
        yield "                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Right Col: Quick Actions & Status -->
        <div class=\"space-y-8\">
             <!-- Quick Actions -->
            <div>
                <h2 class=\"font-bold text-xl mb-4 flex items-center gap-2\">
                    <span>⚡</span> Quick Actions
                </h2>
                <div class=\"grid grid-cols-2 gap-4\">
                    <a href=\"";
        // line 122
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_user_new");
        yield "\" class=\"card p-6 flex flex-col items-center justify-center gap-3 hover-lift border-2 border-black shadow-brutal bg-yellow-400\">
                        <span class=\"text-3xl text-black\">👤+</span>
                        <span class=\"font-bold text-black uppercase tracking-tight text-sm\">New User</span>
                    </a>
                    <a href=\"";
        // line 126
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_group_new");
        yield "\" class=\"card p-6 flex flex-col items-center justify-center gap-3 hover-lift border-2 border-black shadow-brutal bg-blue-400\">
                        <span class=\"text-3xl text-black\">👥+</span>
                        <span class=\"font-bold text-black uppercase tracking-tight text-sm\">New Group</span>
                    </a>
                    <a href=\"";
        // line 130
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("lesson_new");
        yield "\" class=\"card p-6 flex flex-col items-center justify-center gap-3 hover-lift border-2 border-black shadow-brutal bg-green-400\">
                        <span class=\"text-3xl text-black\">📚+</span>
                        <span class=\"font-bold text-black uppercase tracking-tight text-sm\">New Lesson</span>
                    </a>
                    <a href=\"";
        // line 134
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_reports");
        yield "\" class=\"card p-6 flex flex-col items-center justify-center gap-3 hover-lift border-2 border-black shadow-brutal bg-purple-400\">
                        <span class=\"text-3xl text-black\">📈</span>
                        <span class=\"font-bold text-black uppercase tracking-tight text-sm\">Analytics</span>
                    </a>
                </div>
            </div>

            <!-- System Status -->
            <div>
                <h3 class=\"font-bold text-lg mb-4\">System Health</h3>
                <div class=\"card p-6 bg-white shadow-brutal border-2 border-black space-y-4\">
                    <div class=\"flex items-center justify-between p-3 bg-green-100 border border-green-600 rounded\">
                        <div class=\"flex items-center gap-3\">
                            <span class=\"w-3 h-3 rounded-full bg-green-600 animate-pulse\"></span>
                            <span class=\"font-bold text-green-800 text-xs uppercase\">Server Status: Online</span>
                        </div>
                        <span class=\"text-[10px] font-mono text-green-700\">100% Up</span>
                    </div>
                    <div class=\"flex items-center justify-between p-3 bg-gray-50 border border-gray-300 rounded\">
                        <span class=\"text-xs font-bold text-gray-700 uppercase\">Database: Connected</span>
                        <span class=\"text-[10px] font-mono text-gray-500\">Doctrine ORM</span>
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
        return "admin/index.html.twig";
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
        return array (  310 => 134,  303 => 130,  296 => 126,  289 => 122,  274 => 109,  267 => 107,  265 => 106,  257 => 103,  253 => 102,  248 => 100,  245 => 99,  240 => 98,  227 => 87,  218 => 84,  211 => 80,  205 => 77,  200 => 74,  196 => 73,  179 => 59,  168 => 51,  162 => 48,  154 => 43,  148 => 40,  140 => 35,  129 => 27,  118 => 19,  112 => 16,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base.html.twig' %}

{% block title %}Admin Dashboard{% endblock %}

{% block body %}
    <div class=\"mb-6\">
        <h1 class=\"font-bold text-3xl mb-2\">Admin Dashboard</h1>
        <p class=\"text-muted\">Platform Overview & Management</p>
    </div>

    <!-- Stats Grid -->
    <div class=\"grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8\">
        <div class=\"card p-4 hover-lift transition-transform shadow-brutal bg-white\">
            <div class=\"flex justify-between items-start mb-2\">
                <span class=\"text-2xl\">👤</span>
                <a href=\"{{ path('admin_users') }}\" class=\"text-xs font-bold text-indigo-600 hover:underline\">VIEW ALL</a>
            </div>
            <div class=\"text-sm text-muted mb-1\">Total Users</div>
            <div class=\"text-2xl font-bold\">{{ stats.users }}</div>
        </div>
        <div class=\"card p-4 hover-lift transition-transform shadow-brutal bg-white\">
            <div class=\"flex justify-between items-start mb-2\">
                <span class=\"text-2xl\">🎓</span>
                <span class=\"text-xs font-bold text-indigo-600\">STUDENTS</span>
            </div>
            <div class=\"text-sm text-muted mb-1\">Students</div>
            <div class=\"text-2xl font-bold text-indigo-600\">{{ stats.students }}</div>
        </div>
        <div class=\"card p-4 hover-lift transition-transform shadow-brutal bg-white\">
            <div class=\"flex justify-between items-start mb-2\">
                <span class=\"text-2xl\">👨‍🏫</span>
                <span class=\"text-xs font-bold text-pink-600\">TEACHERS</span>
            </div>
            <div class=\"text-sm text-muted mb-1\">Teachers</div>
            <div class=\"text-2xl font-bold text-pink-600\">{{ stats.teachers }}</div>
        </div>
        <div class=\"card p-4 hover-lift transition-transform shadow-brutal bg-white\">
             <div class=\"flex justify-between items-start mb-2\">
                <span class=\"text-2xl\">📚</span>
                <a href=\"{{ path('admin_lessons') }}\" class=\"text-xs font-bold text-orange-600 hover:underline\">VIEW ALL</a>
            </div>
            <div class=\"text-sm text-muted mb-1\">Lessons</div>
            <div class=\"text-2xl font-bold text-orange-600\">{{ stats.lessons }}</div>
        </div>
        <div class=\"card p-4 hover-lift transition-transform shadow-brutal bg-white\">
            <div class=\"flex justify-between items-start mb-2\">
                <span class=\"text-2xl\">📝</span>
                <a href=\"{{ path('admin_quizzes') }}\" class=\"text-xs font-bold text-teal-600 hover:underline\">VIEW ALL</a>
            </div>
            <div class=\"text-sm text-muted mb-1\">Quizzes</div>
            <div class=\"text-2xl font-bold text-teal-600\">{{ stats.quizzes }}</div>
        </div>
        <div class=\"card p-4 hover-lift transition-transform shadow-brutal bg-white\">
            <div class=\"flex justify-between items-start mb-2\">
                <span class=\"text-2xl\">⭐</span>
                <span class=\"text-xs font-bold text-purple-600\">AVERAGE</span>
            </div>
            <div class=\"text-sm text-muted mb-1\">Avg Score</div>
            <div class=\"text-2xl font-bold text-purple-600\">{{ stats.avgScore }}%</div>
        </div>
    </div>

    <div class=\"grid lg:grid-cols-2 gap-8\">
        <!-- Dashboard Left Col: Activity & Feedback -->
        <div class=\"space-y-8\">
            <!-- Recent Activity -->
            <div>
                <h3 class=\"font-bold text-xl mb-4 flex items-center gap-2\">
                    <span>🔔</span> Recent Activity
                </h3>
                <div class=\"card p-6 bg-white shadow-brutal border-2 border-black\">
                    <div class=\"space-y-4\">
                        {% for user in recent.users %}
                            <div class=\"flex items-center justify-between border-b pb-2 last:border-0 last:pb-0\">
                                <div class=\"flex items-center gap-3\">
                                    <div class=\"w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-sm font-bold border border-black\">
                                        {{ user.name|slice(0, 1) }}
                                    </div>
                                    <div class=\"flex flex-col\">
                                        <span class=\"font-bold text-sm leading-none\">{{ user.name }}</span>
                                        <span class=\"text-xs text-muted\">User joined</span>
                                    </div>
                                </div>
                                <span class=\"text-[10px] font-bold px-2 py-0.5 border border-black rounded bg-gray-100 uppercase\">{{ user.role|replace({'ROLE_': ''}) }}</span>
                            </div>
                        {% endfor %}
                    </div>
                </div>
            </div>

            <!-- Latest Feedback -->
            <div>
                <h2 class=\"font-bold text-xl mb-4 flex items-center gap-2\">
                    <span>💬</span> Latest Feedback
                </h2>
                <div class=\"card p-6 bg-white shadow-brutal border-2 border-black\">
                    <div class=\"space-y-4\">
                        {% for comment in recent.comments %}
                            <div class=\"border-l-4 border-black pl-4 py-1\">
                                <p class=\"text-sm italic mb-1\">\"{{ comment.content|slice(0, 80) }}...\"</p>
                                <div class=\"flex justify-between items-center\">
                                    <span class=\"text-xs font-bold\">{{ comment.teacher.user.name }}</span>
                                    <span class=\"text-[10px] text-muted\">{{ comment.createdAt|date('M d') }}</span>
                                </div>
                            </div>
                        {% else %}
                            <p class=\"text-sm text-muted\">No recent feedback.</p>
                        {% endfor %}
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Right Col: Quick Actions & Status -->
        <div class=\"space-y-8\">
             <!-- Quick Actions -->
            <div>
                <h2 class=\"font-bold text-xl mb-4 flex items-center gap-2\">
                    <span>⚡</span> Quick Actions
                </h2>
                <div class=\"grid grid-cols-2 gap-4\">
                    <a href=\"{{ path('admin_user_new') }}\" class=\"card p-6 flex flex-col items-center justify-center gap-3 hover-lift border-2 border-black shadow-brutal bg-yellow-400\">
                        <span class=\"text-3xl text-black\">👤+</span>
                        <span class=\"font-bold text-black uppercase tracking-tight text-sm\">New User</span>
                    </a>
                    <a href=\"{{ path('admin_group_new') }}\" class=\"card p-6 flex flex-col items-center justify-center gap-3 hover-lift border-2 border-black shadow-brutal bg-blue-400\">
                        <span class=\"text-3xl text-black\">👥+</span>
                        <span class=\"font-bold text-black uppercase tracking-tight text-sm\">New Group</span>
                    </a>
                    <a href=\"{{ path('lesson_new') }}\" class=\"card p-6 flex flex-col items-center justify-center gap-3 hover-lift border-2 border-black shadow-brutal bg-green-400\">
                        <span class=\"text-3xl text-black\">📚+</span>
                        <span class=\"font-bold text-black uppercase tracking-tight text-sm\">New Lesson</span>
                    </a>
                    <a href=\"{{ path('admin_reports') }}\" class=\"card p-6 flex flex-col items-center justify-center gap-3 hover-lift border-2 border-black shadow-brutal bg-purple-400\">
                        <span class=\"text-3xl text-black\">📈</span>
                        <span class=\"font-bold text-black uppercase tracking-tight text-sm\">Analytics</span>
                    </a>
                </div>
            </div>

            <!-- System Status -->
            <div>
                <h3 class=\"font-bold text-lg mb-4\">System Health</h3>
                <div class=\"card p-6 bg-white shadow-brutal border-2 border-black space-y-4\">
                    <div class=\"flex items-center justify-between p-3 bg-green-100 border border-green-600 rounded\">
                        <div class=\"flex items-center gap-3\">
                            <span class=\"w-3 h-3 rounded-full bg-green-600 animate-pulse\"></span>
                            <span class=\"font-bold text-green-800 text-xs uppercase\">Server Status: Online</span>
                        </div>
                        <span class=\"text-[10px] font-mono text-green-700\">100% Up</span>
                    </div>
                    <div class=\"flex items-center justify-between p-3 bg-gray-50 border border-gray-300 rounded\">
                        <span class=\"text-xs font-bold text-gray-700 uppercase\">Database: Connected</span>
                        <span class=\"text-[10px] font-mono text-gray-500\">Doctrine ORM</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
{% endblock %}
", "admin/index.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\admin\\index.html.twig");
    }
}
