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

/* teacher/insights.html.twig */
class __TwigTemplate_37c27bd2cd96a265104bb30d7d210d53 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "teacher/insights.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "teacher/insights.html.twig"));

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

        yield "Student Insights - StudyCompanion+";
        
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
        <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_teacher_dashboard");
        yield "\" class=\"text-sm font-semibold\" style=\"border:none; color: var(--text-muted);\">← Back to Dashboard</a>
        <h1 class=\"text-5xl font-black font-display tracking-tight mb-4\" style=\"margin-top: 1rem;\">Student <span style=\"color: #4ade80;\">Insights</span></h1>
        <p class=\"text-xl text-muted\" style=\"max-width: 40rem;\">Deep dive into student performance, enrolled courses, and provide personal feedback.</p>
    </div>

    ";
        // line 13
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 13, $this->source); })()), "flashes", ["success"], "method", false, false, false, 13));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 14
            yield "        <div class=\"card p-4 mb-6\" style=\"background-color: #d1fae5; border: 2px solid #065f46; color: #065f46;\">
            ✅ ";
            // line 15
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 18
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 18, $this->source); })()), "flashes", ["error"], "method", false, false, false, 18));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 19
            yield "        <div class=\"card p-4 mb-6\" style=\"background-color: #fee2e2; border: 2px solid #991b1b; color: #991b1b;\">
            ❌ ";
            // line 20
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 23
        yield "
    ";
        // line 24
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["students"]) || array_key_exists("students", $context) ? $context["students"] : (function () { throw new RuntimeError('Variable "students" does not exist.', 24, $this->source); })()))) {
            // line 25
            yield "        <div class=\"card p-8 border-4 border-black shadow-brutal\" style=\"text-align: center;\">
            <span style=\"font-size: 4rem;\">📭</span>
            <h2 class=\"text-2xl font-bold\" style=\"margin-top: 1rem;\">No Students Yet</h2>
            <p class=\"text-muted\" style=\"margin-top: 0.5rem;\">Assign students to your groups to start tracking their progress.</p>
            <a href=\"";
            // line 29
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_teacher_groups");
            yield "\" class=\"btn\" style=\"margin-top: 1.5rem; display: inline-flex; text-decoration: none;\">
                Go to Groups →
            </a>
        </div>
    ";
        } else {
            // line 34
            yield "        <div style=\"display: flex; flex-direction: column; gap: 2rem;\">
            ";
            // line 35
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["students"]) || array_key_exists("students", $context) ? $context["students"] : (function () { throw new RuntimeError('Variable "students" does not exist.', 35, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["entry"]) {
                // line 36
                yield "                ";
                $context["s"] = CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "profile", [], "any", false, false, false, 36);
                // line 37
                yield "                ";
                $context["sid"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 37, $this->source); })()), "id", [], "any", false, false, false, 37);
                // line 38
                yield "                ";
                $context["studentReports"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["reportsByStudent"] ?? null), (isset($context["sid"]) || array_key_exists("sid", $context) ? $context["sid"] : (function () { throw new RuntimeError('Variable "sid" does not exist.', 38, $this->source); })()), [], "array", true, true, false, 38)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["reportsByStudent"]) || array_key_exists("reportsByStudent", $context) ? $context["reportsByStudent"] : (function () { throw new RuntimeError('Variable "reportsByStudent" does not exist.', 38, $this->source); })()), (isset($context["sid"]) || array_key_exists("sid", $context) ? $context["sid"] : (function () { throw new RuntimeError('Variable "sid" does not exist.', 38, $this->source); })()), [], "array", false, false, false, 38), [])) : ([]));
                // line 39
                yield "                ";
                $context["studentComments"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["commentsByStudent"] ?? null), (isset($context["sid"]) || array_key_exists("sid", $context) ? $context["sid"] : (function () { throw new RuntimeError('Variable "sid" does not exist.', 39, $this->source); })()), [], "array", true, true, false, 39)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["commentsByStudent"]) || array_key_exists("commentsByStudent", $context) ? $context["commentsByStudent"] : (function () { throw new RuntimeError('Variable "commentsByStudent" does not exist.', 39, $this->source); })()), (isset($context["sid"]) || array_key_exists("sid", $context) ? $context["sid"] : (function () { throw new RuntimeError('Variable "sid" does not exist.', 39, $this->source); })()), [], "array", false, false, false, 39), [])) : ([]));
                // line 40
                yield "
                <div class=\"card border-4 border-black shadow-brutal\" style=\"padding: 0; overflow: hidden;\">
                    ";
                // line 43
                yield "                    <div style=\"display: flex; align-items: center; gap: 1.5rem; padding: 1.5rem 2rem; background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); color: white;\">
                        <div style=\"width: 56px; height: 56px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 800; border: 3px solid rgba(255,255,255,0.5);\">
                            ";
                // line 45
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 45, $this->source); })()), "user", [], "any", false, false, false, 45), "name", [], "any", false, false, false, 45))), "html", null, true);
                yield "
                        </div>
                        <div style=\"flex: 1;\">
                            <h2 style=\"font-size: 1.5rem; font-weight: 800; margin: 0;\">";
                // line 48
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 48, $this->source); })()), "user", [], "any", false, false, false, 48), "name", [], "any", false, false, false, 48), "html", null, true);
                yield "</h2>
                            <div style=\"display: flex; align-items: center; gap: 1rem; margin-top: 0.25rem; font-size: 0.875rem; opacity: 0.9;\">
                                <span>📧 ";
                // line 50
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 50, $this->source); })()), "user", [], "any", false, false, false, 50), "email", [], "any", false, false, false, 50), "html", null, true);
                yield "</span>
                                <span>👥 ";
                // line 51
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "groupName", [], "any", false, false, false, 51), "html", null, true);
                yield "</span>
                                ";
                // line 52
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 52, $this->source); })()), "grade", [], "any", false, false, false, 52)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 53
                    yield "                                    <span>🎓 Grade: ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 53, $this->source); })()), "grade", [], "any", false, false, false, 53), "html", null, true);
                    yield "</span>
                                ";
                }
                // line 55
                yield "                            </div>
                        </div>
                    </div>

                    <div style=\"padding: 1.5rem 2rem;\">
                        ";
                // line 61
                yield "                        <h3 style=\"font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;\">
                            📊 Enrolled Courses & Performance
                        </h3>

                        ";
                // line 65
                if (Twig\Extension\CoreExtension::testEmpty((isset($context["studentReports"]) || array_key_exists("studentReports", $context) ? $context["studentReports"] : (function () { throw new RuntimeError('Variable "studentReports" does not exist.', 65, $this->source); })()))) {
                    // line 66
                    yield "                            <div style=\"padding: 1rem; border: 2px dashed #d1d5db; color: var(--text-muted); text-align: center; margin-bottom: 1.5rem;\">
                                No performance reports yet for this student.
                            </div>
                        ";
                } else {
                    // line 70
                    yield "                            <div style=\"display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;\">
                                ";
                    // line 71
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable((isset($context["studentReports"]) || array_key_exists("studentReports", $context) ? $context["studentReports"] : (function () { throw new RuntimeError('Variable "studentReports" does not exist.', 71, $this->source); })()));
                    foreach ($context['_seq'] as $context["_key"] => $context["r"]) {
                        // line 72
                        yield "                                    <div style=\"border: 2px solid #000; padding: 1rem; box-shadow: 3px 3px 0 #000; background: white;\">
                                        <div style=\"font-weight: 700; font-size: 1rem; margin-bottom: 0.5rem;\">
                                            📚 ";
                        // line 74
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["r"], "lesson", [], "any", false, false, false, 74), "title", [], "any", false, false, false, 74), "html", null, true);
                        yield "
                                        </div>
                                        <div style=\"font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.75rem;\">
                                            ";
                        // line 77
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["r"], "lesson", [], "any", false, false, false, 77), "subject", [], "any", false, false, false, 77), "html", null, true);
                        yield " · Difficulty ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["r"], "lesson", [], "any", false, false, false, 77), "difficulty", [], "any", false, false, false, 77), "html", null, true);
                        yield "/5
                                        </div>
                                        <div style=\"display: flex; gap: 0.75rem; flex-wrap: wrap;\">
                                            ";
                        // line 80
                        if ((($tmp =  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["r"], "quizScore", [], "any", false, false, false, 80))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 81
                            yield "                                                <span class=\"badge ";
                            if ((CoreExtension::getAttribute($this->env, $this->source, $context["r"], "quizScore", [], "any", false, false, false, 81) >= 80)) {
                                yield "badge-success";
                            } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["r"], "quizScore", [], "any", false, false, false, 81) >= 50)) {
                                yield "badge-warning";
                            } else {
                                yield "badge-destructive";
                            }
                            yield "\" style=\"font-size: 0.8rem;\">
                                                    Score: ";
                            // line 82
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "quizScore", [], "any", false, false, false, 82), "html", null, true);
                            yield "%
                                                </span>
                                            ";
                        }
                        // line 85
                        yield "                                            ";
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["r"], "masteryStatus", [], "any", false, false, false, 85)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 86
                            yield "                                                <span class=\"badge\" style=\"font-size: 0.8rem; background-color:
                                                    ";
                            // line 87
                            if ((CoreExtension::getAttribute($this->env, $this->source, $context["r"], "masteryStatus", [], "any", false, false, false, 87) == "Mastered")) {
                                yield "#4ade80
                                                    ";
                            } elseif ((CoreExtension::getAttribute($this->env, $this->source,                             // line 88
$context["r"], "masteryStatus", [], "any", false, false, false, 88) == "In Progress")) {
                                yield "#facc15
                                                    ";
                            } else {
                                // line 89
                                yield "#f87171
                                                    ";
                            }
                            // line 90
                            yield ";\">
                                                    ";
                            // line 91
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "masteryStatus", [], "any", false, false, false, 91), "html", null, true);
                            yield "
                                                </span>
                                            ";
                        }
                        // line 94
                        yield "                                        </div>
                                        ";
                        // line 95
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["r"], "weakTopics", [], "any", false, false, false, 95)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 96
                            yield "                                            <div style=\"margin-top: 0.75rem; font-size: 0.85rem; color: #991b1b; background: #fee2e2; padding: 0.4rem 0.6rem; border: 1px solid #fca5a5;\">
                                                ⚠️ Weak topics: ";
                            // line 97
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "weakTopics", [], "any", false, false, false, 97), "html", null, true);
                            yield "
                                            </div>
                                        ";
                        }
                        // line 100
                        yield "                                    </div>
                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['r'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 102
                    yield "                            </div>
                        ";
                }
                // line 104
                yield "
                        ";
                // line 106
                yield "                        <h3 style=\"font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;\">
                            💬 Your Feedback
                        </h3>

                        ";
                // line 110
                if (Twig\Extension\CoreExtension::testEmpty((isset($context["studentComments"]) || array_key_exists("studentComments", $context) ? $context["studentComments"] : (function () { throw new RuntimeError('Variable "studentComments" does not exist.', 110, $this->source); })()))) {
                    // line 111
                    yield "                            <div style=\"padding: 0.75rem 1rem; border: 2px dashed #d1d5db; color: var(--text-muted); text-align: center; margin-bottom: 1.5rem; font-size: 0.9rem;\">
                                No feedback given yet. Use the form below to add your first comment.
                            </div>
                        ";
                } else {
                    // line 115
                    yield "                            <div style=\"display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 1.5rem; max-height: 250px; overflow-y: auto; padding-right: 0.5rem;\">
                                ";
                    // line 116
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable((isset($context["studentComments"]) || array_key_exists("studentComments", $context) ? $context["studentComments"] : (function () { throw new RuntimeError('Variable "studentComments" does not exist.', 116, $this->source); })()));
                    foreach ($context['_seq'] as $context["_key"] => $context["c"]) {
                        // line 117
                        yield "                                    <div style=\"padding: 0.75rem 1rem; background: #f3f4f6; border-left: 4px solid #6366f1; font-size: 0.9rem;\">
                                        <div style=\"color: var(--text-muted); font-size: 0.75rem; margin-bottom: 0.25rem;\">
                                            ";
                        // line 119
                        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["c"], "createdAt", [], "any", false, false, false, 119)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "createdAt", [], "any", false, false, false, 119), "M d, Y \\a\\t H:i"), "html", null, true)) : (""));
                        yield "
                                        </div>
                                        ";
                        // line 121
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "content", [], "any", false, false, false, 121), "html", null, true);
                        yield "
                                    </div>
                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['c'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 124
                    yield "                            </div>
                        ";
                }
                // line 126
                yield "
                        ";
                // line 128
                yield "                        <div style=\"border-top: 2px solid #e5e7eb; padding-top: 1.25rem;\">
                            <h4 style=\"font-size: 0.95rem; font-weight: 700; margin-bottom: 0.75rem;\">✏️ Add Feedback</h4>
                            <form method=\"post\" action=\"";
                // line 130
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_teacher_add_comment");
                yield "\" style=\"display: flex; gap: 0.75rem; align-items: flex-start;\">
                                <input type=\"hidden\" name=\"_token\" value=\"";
                // line 131
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("add_comment"), "html", null, true);
                yield "\">
                                <input type=\"hidden\" name=\"student_id\" value=\"";
                // line 132
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["sid"]) || array_key_exists("sid", $context) ? $context["sid"] : (function () { throw new RuntimeError('Variable "sid" does not exist.', 132, $this->source); })()), "html", null, true);
                yield "\">
                                <textarea name=\"content\" required rows=\"2\"
                                    placeholder=\"Write your feedback about ";
                // line 134
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["s"]) || array_key_exists("s", $context) ? $context["s"] : (function () { throw new RuntimeError('Variable "s" does not exist.', 134, $this->source); })()), "user", [], "any", false, false, false, 134), "name", [], "any", false, false, false, 134), "html", null, true);
                yield "…\"
                                    style=\"flex: 1; padding: 0.75rem; border: 2px solid #000; font-family: var(--font-body); font-size: 0.9rem; resize: vertical; min-height: 48px;\"></textarea>
                                <button type=\"submit\" class=\"btn\" style=\"white-space: nowrap; height: fit-content;\">
                                    Send 📤
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['entry'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 144
            yield "        </div>
    ";
        }
        // line 146
        yield "</div>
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
        return "teacher/insights.html.twig";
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
        return array (  422 => 146,  418 => 144,  402 => 134,  397 => 132,  393 => 131,  389 => 130,  385 => 128,  382 => 126,  378 => 124,  369 => 121,  364 => 119,  360 => 117,  356 => 116,  353 => 115,  347 => 111,  345 => 110,  339 => 106,  336 => 104,  332 => 102,  325 => 100,  319 => 97,  316 => 96,  314 => 95,  311 => 94,  305 => 91,  302 => 90,  298 => 89,  293 => 88,  289 => 87,  286 => 86,  283 => 85,  277 => 82,  266 => 81,  264 => 80,  256 => 77,  250 => 74,  246 => 72,  242 => 71,  239 => 70,  233 => 66,  231 => 65,  225 => 61,  218 => 55,  212 => 53,  210 => 52,  206 => 51,  202 => 50,  197 => 48,  191 => 45,  187 => 43,  183 => 40,  180 => 39,  177 => 38,  174 => 37,  171 => 36,  167 => 35,  164 => 34,  156 => 29,  150 => 25,  148 => 24,  145 => 23,  136 => 20,  133 => 19,  128 => 18,  119 => 15,  116 => 14,  112 => 13,  104 => 8,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Student Insights - StudyCompanion+{% endblock %}

{% block body %}
<div class=\"layout-full px-6 py-8\">
    <div class=\"mb-12\">
        <a href=\"{{ path('app_teacher_dashboard') }}\" class=\"text-sm font-semibold\" style=\"border:none; color: var(--text-muted);\">← Back to Dashboard</a>
        <h1 class=\"text-5xl font-black font-display tracking-tight mb-4\" style=\"margin-top: 1rem;\">Student <span style=\"color: #4ade80;\">Insights</span></h1>
        <p class=\"text-xl text-muted\" style=\"max-width: 40rem;\">Deep dive into student performance, enrolled courses, and provide personal feedback.</p>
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

    {% if students is empty %}
        <div class=\"card p-8 border-4 border-black shadow-brutal\" style=\"text-align: center;\">
            <span style=\"font-size: 4rem;\">📭</span>
            <h2 class=\"text-2xl font-bold\" style=\"margin-top: 1rem;\">No Students Yet</h2>
            <p class=\"text-muted\" style=\"margin-top: 0.5rem;\">Assign students to your groups to start tracking their progress.</p>
            <a href=\"{{ path('app_teacher_groups') }}\" class=\"btn\" style=\"margin-top: 1.5rem; display: inline-flex; text-decoration: none;\">
                Go to Groups →
            </a>
        </div>
    {% else %}
        <div style=\"display: flex; flex-direction: column; gap: 2rem;\">
            {% for entry in students %}
                {% set s = entry.profile %}
                {% set sid = s.id %}
                {% set studentReports = reportsByStudent[sid] | default([]) %}
                {% set studentComments = commentsByStudent[sid] | default([]) %}

                <div class=\"card border-4 border-black shadow-brutal\" style=\"padding: 0; overflow: hidden;\">
                    {# Student Header #}
                    <div style=\"display: flex; align-items: center; gap: 1.5rem; padding: 1.5rem 2rem; background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); color: white;\">
                        <div style=\"width: 56px; height: 56px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 800; border: 3px solid rgba(255,255,255,0.5);\">
                            {{ s.user.name|first|upper }}
                        </div>
                        <div style=\"flex: 1;\">
                            <h2 style=\"font-size: 1.5rem; font-weight: 800; margin: 0;\">{{ s.user.name }}</h2>
                            <div style=\"display: flex; align-items: center; gap: 1rem; margin-top: 0.25rem; font-size: 0.875rem; opacity: 0.9;\">
                                <span>📧 {{ s.user.email }}</span>
                                <span>👥 {{ entry.groupName }}</span>
                                {% if s.grade %}
                                    <span>🎓 Grade: {{ s.grade }}</span>
                                {% endif %}
                            </div>
                        </div>
                    </div>

                    <div style=\"padding: 1.5rem 2rem;\">
                        {# Performance Reports / Enrolled Courses #}
                        <h3 style=\"font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;\">
                            📊 Enrolled Courses & Performance
                        </h3>

                        {% if studentReports is empty %}
                            <div style=\"padding: 1rem; border: 2px dashed #d1d5db; color: var(--text-muted); text-align: center; margin-bottom: 1.5rem;\">
                                No performance reports yet for this student.
                            </div>
                        {% else %}
                            <div style=\"display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;\">
                                {% for r in studentReports %}
                                    <div style=\"border: 2px solid #000; padding: 1rem; box-shadow: 3px 3px 0 #000; background: white;\">
                                        <div style=\"font-weight: 700; font-size: 1rem; margin-bottom: 0.5rem;\">
                                            📚 {{ r.lesson.title }}
                                        </div>
                                        <div style=\"font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.75rem;\">
                                            {{ r.lesson.subject }} · Difficulty {{ r.lesson.difficulty }}/5
                                        </div>
                                        <div style=\"display: flex; gap: 0.75rem; flex-wrap: wrap;\">
                                            {% if r.quizScore is not null %}
                                                <span class=\"badge {% if r.quizScore >= 80 %}badge-success{% elseif r.quizScore >= 50 %}badge-warning{% else %}badge-destructive{% endif %}\" style=\"font-size: 0.8rem;\">
                                                    Score: {{ r.quizScore }}%
                                                </span>
                                            {% endif %}
                                            {% if r.masteryStatus %}
                                                <span class=\"badge\" style=\"font-size: 0.8rem; background-color:
                                                    {% if r.masteryStatus == 'Mastered' %}#4ade80
                                                    {% elseif r.masteryStatus == 'In Progress' %}#facc15
                                                    {% else %}#f87171
                                                    {% endif %};\">
                                                    {{ r.masteryStatus }}
                                                </span>
                                            {% endif %}
                                        </div>
                                        {% if r.weakTopics %}
                                            <div style=\"margin-top: 0.75rem; font-size: 0.85rem; color: #991b1b; background: #fee2e2; padding: 0.4rem 0.6rem; border: 1px solid #fca5a5;\">
                                                ⚠️ Weak topics: {{ r.weakTopics }}
                                            </div>
                                        {% endif %}
                                    </div>
                                {% endfor %}
                            </div>
                        {% endif %}

                        {# Existing Feedback #}
                        <h3 style=\"font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;\">
                            💬 Your Feedback
                        </h3>

                        {% if studentComments is empty %}
                            <div style=\"padding: 0.75rem 1rem; border: 2px dashed #d1d5db; color: var(--text-muted); text-align: center; margin-bottom: 1.5rem; font-size: 0.9rem;\">
                                No feedback given yet. Use the form below to add your first comment.
                            </div>
                        {% else %}
                            <div style=\"display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 1.5rem; max-height: 250px; overflow-y: auto; padding-right: 0.5rem;\">
                                {% for c in studentComments %}
                                    <div style=\"padding: 0.75rem 1rem; background: #f3f4f6; border-left: 4px solid #6366f1; font-size: 0.9rem;\">
                                        <div style=\"color: var(--text-muted); font-size: 0.75rem; margin-bottom: 0.25rem;\">
                                            {{ c.createdAt ? c.createdAt|date('M d, Y \\\\a\\\\t H:i') : '' }}
                                        </div>
                                        {{ c.content }}
                                    </div>
                                {% endfor %}
                            </div>
                        {% endif %}

                        {# Add Feedback Form #}
                        <div style=\"border-top: 2px solid #e5e7eb; padding-top: 1.25rem;\">
                            <h4 style=\"font-size: 0.95rem; font-weight: 700; margin-bottom: 0.75rem;\">✏️ Add Feedback</h4>
                            <form method=\"post\" action=\"{{ path('app_teacher_add_comment') }}\" style=\"display: flex; gap: 0.75rem; align-items: flex-start;\">
                                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('add_comment') }}\">
                                <input type=\"hidden\" name=\"student_id\" value=\"{{ sid }}\">
                                <textarea name=\"content\" required rows=\"2\"
                                    placeholder=\"Write your feedback about {{ s.user.name }}…\"
                                    style=\"flex: 1; padding: 0.75rem; border: 2px solid #000; font-family: var(--font-body); font-size: 0.9rem; resize: vertical; min-height: 48px;\"></textarea>
                                <button type=\"submit\" class=\"btn\" style=\"white-space: nowrap; height: fit-content;\">
                                    Send 📤
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            {% endfor %}
        </div>
    {% endif %}
</div>
{% endblock %}
", "teacher/insights.html.twig", "C:\\Users\\Zouhaier\\Desktop\\PIWEB-main\\templates\\teacher\\insights.html.twig");
    }
}
